# Laravel 12 Sipariş ve Ödeme Sistemi (Design Patterns Uygulaması)

**Ders:** TBP3002 – İnternet Programcılığı  
**Hazırlayan:** Özgür Aslan (2500004284)  
**Kurum:** İstanbul Kültür Üniversitesi – Bilgisayar Programcılığı Programı  

## Proje Hakkında
Bu proje; Nesne Yönelimli Programlama (OOP) tasarım desenlerinin (Design Patterns) **Laravel 12** çatısı altında birlikte nasıl çalıştığını göstermek amacıyla geliştirilmiş bir **Sipariş ve Ödeme Yönetim Sistemi** uygulamasıdır.

## Uygulanan Tasarım Desenleri
* **Strategy Pattern (`app/Payments/`):** Farklı ödeme yöntemlerinin (Kredi Kartı, Havale/EFT, Dijital Cüzdan) komisyon ve limit kurallarını ayrı sınıflara kapsüller.
* **Factory Method Pattern (`app/Notifications/`):** Seçilen iletişim kanalına (`email`, `sms`) göre uygun bildirim nesnesini çalışma anında dinamik olarak üretir.
* **Observer Pattern (`app/Observers/`):** Ödeme onaylandığında tetiklenerek müşteri bildirimini gönderir ve `storage/logs/laravel.log` dosyasına kayıt düşer.

## Klasör Yapısı
```text
app/
├── Http/Controllers/
│   └── OrderController.php        # Sipariş akışı ve desenlerin koordinasyonu
├── Notifications/                 # Factory Method Pattern
│   ├── NotifierInterface.php
│   ├── EmailNotifier.php
│   ├── SmsNotifier.php
│   └── NotifierFactory.php
├── Observers/                     # Observer Pattern
│   └── OrderObserver.php
└── Payments/                      # Strategy Pattern
    ├── PaymentStrategy.php
    ├── CreditCardPayment.php
    ├── BankTransferPayment.php
    └── DigitalWalletPayment.php
