<?php

namespace App\Payments;

// STRATEGY (Somut Strateji 3): Dijital cüzdan ödemelerinde %1.5 komisyon hesaplar
class DigitalWalletPayment implements PaymentStrategy
{
    public function pay(float $amount): array
    {
        $fee = round($amount * 0.015, 2);
        return [
            'success' => true,
            'fee' => $fee,
            'method' => 'Dijital Cüzdan',
            'message' => "Dijital cüzdan ile ödendi (Komisyon: {$fee} TL)."
        ];
    }
}
