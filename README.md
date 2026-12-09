# Laravel 12 Sipariş ve Ödeme Sistemi (Design Patterns Uygulaması)

**Ders:** TBP3002 – İnternet Programcılığı  
**Hazırlayan:** Özgür Aslan (2500004284)  
**Kurum:** İstanbul Kültür Üniversitesi – Bilgisayar Programcılığı 
**GitHub Deposu:** https://github.com/Ozgur5/tasarim-desenleri

## Proje Hakkında
Bu proje; Nesne Yönelimli Programlama (OOP) tasarım desenlerinin (Design Patterns) **Laravel 12** çatısı altında birlikte nasıl çalıştığını göstermek amacıyla geliştirilmiş bir **Sipariş ve Ödeme Yönetim Sistemi** uygulamasıdır.

## Uygulanan Tasarım Desenleri
* **Strategy Pattern (`app/Payments/`):** Farklı ödeme yöntemlerinin (Kredi Kartı, Havale/EFT, Dijital Cüzdan) komisyon ve limit kurallarını ayrı sınıflara kapsüller.
* **Factory Method Pattern (`app/Notifications/`):** Seçilen iletişim kanalına (`email`, `sms`) göre uygun bildirim nesnesini çalışma anında dinamik olarak üretir.
* **Observer Pattern (`app/Observers/`):** Ödeme onaylandığında tetiklenerek müşteri bildirimini gönderir ve `storage/logs/laravel.log` dosyasına kayıt düşer.

## Klasör Yapısı
* `app/Http/Controllers/OrderController.php` — Sipariş akışı ve desenlerin koordinasyonu
* `app/Notifications/NotifierInterface.php` — Bildirim sözleşmesi (Factory Method)
* `app/Notifications/EmailNotifier.php` — E-posta bildirim sınıfı
* `app/Notifications/SmsNotifier.php` — SMS bildirim sınıfı
* `app/Notifications/NotifierFactory.php` — Çalışma anında bildirim nesnesi üreten fabrika sınıfı
* `app/Observers/OrderObserver.php` — Ödeme onaylandığında tetiklenen gözlemci sınıfı (Observer)
* `app/Payments/PaymentStrategy.php` — Ödeme stratejisi arayüzü (Strategy)
* `app/Payments/CreditCardPayment.php` — Kredi Kartı ödeme stratejisi (%2,5 komisyon, 50.000 TL limit)
* `app/Payments/BankTransferPayment.php` — Havale/EFT ödeme stratejisi (Komisyonsuz)
* `app/Payments/DigitalWalletPayment.php` — Dijital Cüzdan ödeme stratejisi (%1,5 komisyon)

## Kurulum ve Çalıştırma
Projeyi yerel ortamınızda çalıştırmak için bilgisayarınızda **PHP (8.2+)** ve **Composer** kurulu olmalıdır. Terminalde sırasıyla aşağıdaki komutları çalıştırın:

1. Projeyi GitHub üzerinden klonlayın: `git clone https://github.com/Ozgur5/tasarim-desenleri.git`
2. Proje klasörüne girin: `cd tasarim-desenleri`
3. Bağımlılıkları (vendor) yükleyin: `composer install`
4. Ortam yapılandırma (.env) dosyasını oluşturun: `cp .env.example .env` *(Windows CMD için: `copy .env.example .env`)*
5. Uygulama güvenlik anahtarını (APP_KEY) üretin: `php artisan key:generate`
6. Yerel geliştirme sunucusunu başlatın: `php artisan serve`

Sunucu başladıktan sonra tarayıcınızdan http://127.0.0.1:8000 adresine giderek sipariş ve ödeme senaryolarını test edebilirsiniz.

## Test Senaryoları
* **Senaryo 1 (Kredi Kartı + E-posta):** `1500` TL tutar girildiğinde `%2,5` (`37,50 TL`) komisyon hesaplanır ve `storage/logs/laravel.log` dosyasına `[E-POSTA]` kaydı düşer.
* **Senaryo 2 (Havale/EFT + SMS):** `2500` TL tutar girildiğinde komisyon `0,00 TL` hesaplanır ve `[SMS]` bildirimi oluşturulur.
* **Senaryo 3 (Limit Kontrolü):** Kredi Kartı ile `50.000 TL` üzeri (örn. `60000` TL) işlem denendiğinde ödeme reddedilir ve bildirim tetiklenmez.


