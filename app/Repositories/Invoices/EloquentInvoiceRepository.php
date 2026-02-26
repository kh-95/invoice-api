<?php

namespace App\Repositories\Invoices;

use App\Models\Invoice;
use Illuminate\Support\Collection;

class EloquentInvoiceRepository implements InvoiceRepositoryInterface
{
    public function findById(int $id): ?Invoice
    {
        return Invoice::with('payments')->find($id);
    }

    public function create(array $data): Invoice
    {
        return Invoice::create($data);
    }

    public function getByContractId(int $contractId): Collection
    {
        return Invoice::where('contract_id', $contractId)->get();
    }

    public function getLastInvoiceForTenant(int $tenantId): ?Invoice
    {
        return Invoice::where('tenant_id', $tenantId)
            ->latest('id')
            ->first();
    }

    public function save(Invoice $invoice): void
    {
        $invoice->save();
    }
}
