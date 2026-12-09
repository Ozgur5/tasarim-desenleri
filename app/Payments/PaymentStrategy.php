<?php

namespace App\Payments;

// STRATEGY PATTERN: Tüm ödeme yöntemlerinin uyması gereken ortak sözleşme (arayüz)
interface PaymentStrategy
{
    public function pay(float $amount): array;
}
