<?php

namespace App\Notifications;

use InvalidArgumentException;

// FACTORY METHOD (Fabrika Sınıfı): Seçilen kanala göre uygun bildirim nesnesini tek merkezden üretir
class NotifierFactory
{
    public static function create(string $channel): NotifierInterface
    {
        return match ($channel) {
            'email' => new EmailNotifier(),
            'sms'   => new SmsNotifier(),
            default => throw new InvalidArgumentException("Geçersiz bildirim kanalı: {$channel}"),
        };
    }
}
