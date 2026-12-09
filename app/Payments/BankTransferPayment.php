<?php

namespace App\Payments;

// STRATEGY (Somut Strateji 2): Havale/EFT işlemlerinde komisyon almadan ödemeyi onaylar
class BankTransferPayment implements PaymentStrategy
{
    public function pay(float $amount): array
    {
        return [
            'success' => true,
            'fee' => 0,
            'method' => 'Havale / EFT',
            'message' => 'Havale/EFT ile komisyonsuz ödendi.'
        ];
    }
}
