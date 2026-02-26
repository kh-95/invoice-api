<?php

namespace App\DTOs;

use App\Http\Requests\StoreInvoiceRequest;

final class CreateInvoiceDTO
{
    public function __construct(
        public readonly int $contractId,
        public readonly int $tenantId,
        public readonly string $dueDate,
    ) {}

    public static function fromRequest(StoreInvoiceRequest $request): self
    {
        return new self(
            contractId: $request->validated('contract_id'),
            tenantId: $request->user()->tenant_id,
            dueDate: $request->validated('due_date'),
        );
    }
}
