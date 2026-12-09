<?php

namespace App\Payments;

// STRATEGY (Somut Strateji 1): Kredi kartı için 50.000 TL limit kontrolü ve %2.5 komisyon uygular
class CreditCardPayment implements PaymentStrategy
{
    public function pay(float $amount): array
    {
        if ($amount > 50000) {
            return [
                'success' => false,
                'fee' => 0,
                'method' => 'Kredi Kartı',
                'message' => 'Kart limiti aşıldı (Maksimum 50.000 TL).'
            ];
        }

        $fee = round($amount * 0.025, 2);
        return [
            'success' => true,
            'fee' => $fee,
            'method' => 'Kredi Kartı',
            'message' => "Kredi kartı ile ödendi (Komisyon: {$fee} TL)."
        ];
    }
}
