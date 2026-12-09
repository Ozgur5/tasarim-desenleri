<?php

namespace App\Observers;

use App\Notifications\NotifierFactory;

// OBSERVER PATTERN: Sipariş tamamlandığında tetiklenerek bildirim ve log işlemlerini yürütür
class OrderObserver
{
    public function onOrderCompleted(array $order): string
    {
        // Factory Method desenini kullanarak seçilen kanala uygun bildirim nesnesini üretir
        $notifier = NotifierFactory::create($order['channel']);

        return $notifier->send(
            $order['customer'],
            "#{$order['id']} numaralı ({$order['amount']} TL) siparişiniz onaylandı."
        );
    }
}
