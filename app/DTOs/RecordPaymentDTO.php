<?php

namespace App\DTOs;

use App\Http\Requests\RecordPaymentRequest;

final class RecordPaymentDTO
{
    public function __construct(
        public readonly int $invoiceId,
        public readonly int $tenantId,
        public readonly float $amount,
        public readonly string $paymentMethod,
        public readonly ?string $referenceNumber,
    ) {}

    public static function fromRequest(RecordPaymentRequest $request, int $invoiceId): self
    {
        return new self(
            invoiceId: $invoiceId,
            tenantId: $request->user()->tenant_id,
            amount: (float) $request->validated('amount'),
            paymentMethod: $request->validated('payment_method'),
            referenceNumber: $request->validated('reference_number'),
        );
    }
}
