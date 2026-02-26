<?php

namespace App\Services;

use App\DTOs\CreateInvoiceDTO;
use App\DTOs\RecordPaymentDTO;
use App\Enums\ContractStatus;
use App\Enums\InvoiceStatus;
use App\Repositories\Contracts\ContractRepositoryInterface;
use App\Repositories\Invoices\InvoiceRepositoryInterface;
use App\Repositories\Payments\PaymentRepositoryInterface;
use App\Services\Tax\TaxService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Exception;

class InvoiceService
{
    public function __construct(
        private ContractRepositoryInterface $contractRepo,
        private InvoiceRepositoryInterface $invoiceRepo,
        private PaymentRepositoryInterface $paymentRepo,
        private TaxService $taxService,
    ) {}

    public function createInvoice(CreateInvoiceDTO $dto)
    {
        return DB::transaction(function () use ($dto) {

            $contract = $this->contractRepo->findById($dto->contractId);

            if (!$contract || $contract->status !== ContractStatus::Active) {
                throw new Exception('Contract is not active.');
            }

            $subtotal = $contract->rent_amount;

            $taxAmount = $this->taxService->calculateTotalTax($subtotal);

            $total = $subtotal + $taxAmount;

            $invoiceNumber = $this->generateInvoiceNumber($dto->tenantId);

            return $this->invoiceRepo->create([
                'tenant_id' => $dto->tenantId,
                'contract_id' => $contract->id,
                'invoice_number' => $invoiceNumber,
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'total' => $total,
                'status' => InvoiceStatus::Pending,
                'due_date' => $dto->dueDate,
            ]);
        });
    }

    public function recordPayment(RecordPaymentDTO $dto)
    {
        return DB::transaction(function () use ($dto) {

            $invoice = $this->invoiceRepo->findById($dto->invoiceId);

            if (!$invoice) {
                throw new Exception('Invoice not found.');
            }

            if ($invoice->status === InvoiceStatus::Cancelled) {
                throw new Exception('Cannot pay a cancelled invoice.');
            }

            $totalPaid = $this->paymentRepo->getTotalPaidForInvoice($invoice->id);

            $remaining = $invoice->total - $totalPaid;

            if ($dto->amount > $remaining) {
                throw new Exception('Payment exceeds remaining balance.');
            }

            $payment = $this->paymentRepo->create([
                'tenant_id' => $dto->tenantId,
                'invoice_id' => $invoice->id,
                'amount' => $dto->amount,
                'payment_method' => $dto->paymentMethod,
                'reference_number' => $dto->referenceNumber,
                'paid_at' => now(),
            ]);

            $newTotalPaid = $totalPaid + $dto->amount;

            if ($newTotalPaid == $invoice->total) {
                $invoice->status = InvoiceStatus::Paid;
                $invoice->paid_at = now();
            } elseif ($newTotalPaid > 0) {
                $invoice->status = InvoiceStatus::PartiallyPaid;
            }

            $this->invoiceRepo->save($invoice);

            return $payment;
        });
    }

    public function getContractSummary(int $contractId): array
    {
        $invoices = $this->invoiceRepo->getByContractId($contractId);

        $totalInvoiced = $invoices->sum('total');

        $totalPaid = 0;
        foreach ($invoices as $invoice) {
            $totalPaid += $this->paymentRepo->getTotalPaidForInvoice($invoice->id);
        }

        return [
            'contract_id' => $contractId,
            'total_invoiced' => $totalInvoiced,
            'total_paid' => $totalPaid,
            'outstanding_balance' => $totalInvoiced - $totalPaid,
            'invoices_count' => $invoices->count(),
            'latest_invoice_date' => optional($invoices->sortByDesc('created_at')->first())->created_at,
        ];
    }

    private function generateInvoiceNumber(int $tenantId): string
    {
        $datePart = now()->format('Ym');

        $lastInvoice = $this->invoiceRepo->getLastInvoiceForTenant($tenantId);

        $sequence = 1;

        if ($lastInvoice) {
            $parts = explode('-', $lastInvoice->invoice_number);
            $sequence = isset($parts[3]) ? ((int)$parts[3] + 1) : 1;
        }

        return sprintf(
            'INV-%03d-%s-%04d',
            $tenantId,
            $datePart,
            $sequence
        );
    }
}
