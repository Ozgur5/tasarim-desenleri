<?php

namespace App\Notifications;

use Illuminate\Support\Facades\Log;

// FACTORY PRODUCT 2: SMS bildirimini hazırlar ve Laravel sistem loguna kaydeder
class SmsNotifier implements NotifierInterface
{
    public function send(string $customer, string $message): string
    {
        $logText = "[SMS] {$customer} numarasına gönderildi: {$message}";
        Log::info($logText);
        return $logText;
    }
}
