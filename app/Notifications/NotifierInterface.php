<?php

namespace App\Notifications;

// FACTORY METHOD: Tüm bildirim kanallarının uygulayacağı ortak arayüz
interface NotifierInterface
{
    public function send(string $customer, string $message): string;
}
