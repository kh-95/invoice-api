<?php

namespace App\Repositories\Invoices;

use App\Models\Invoice;
use Illuminate\Support\Collection;

interface InvoiceRepositoryInterface
{
    public function findById(int $id): ?Invoice;

    public function create(array $data): Invoice;

    public function getByContractId(int $contractId): Collection;

    public function getLastInvoiceForTenant(int $tenantId): ?Invoice;

    public function save(Invoice $invoice): void;
}
