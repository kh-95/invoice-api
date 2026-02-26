<?php

namespace App\Repositories\Payments;

use App\Models\Payment;

interface PaymentRepositoryInterface
{
    public function create(array $data): Payment;

    public function getTotalPaidForInvoice(int $invoiceId): float;
}
