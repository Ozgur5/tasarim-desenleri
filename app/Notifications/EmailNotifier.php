<?php

namespace App\Notifications;

use Illuminate\Support\Facades\Log;

// FACTORY PRODUCT 1: E-posta bildirimini hazırlar ve Laravel sistem loguna kaydeder
class EmailNotifier implements NotifierInterface
{
    public function send(string $customer, string $message): string
    {
        $logText = "[E-POSTA] Sayın {$customer}: {$message}";
        Log::info($logText);
        return $logText;
    }
}
