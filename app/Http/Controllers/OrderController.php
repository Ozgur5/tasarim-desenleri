<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Payments\CreditCardPayment;
use App\Payments\BankTransferPayment;
use App\Payments\DigitalWalletPayment;
use App\Observers\OrderObserver;

// CONTROLLER: Kullanıcı isteğini alır; Strategy, Observer ve Factory desenlerini koordine eder
class OrderController extends Controller
{
    // Ana sayfayı ve mevcut sipariş listesini görüntüler
    public function index()
    {
        $orders = session('orders', []);
        return view('order', compact('orders'));
    }

    // Yeni siparişi işler, ödemeyi tahsil eder ve başarılıysa gözlemciyi tetikler
    public function store(Request $request)
    {
        $data = $request->validate([
            'customer' => 'required|string|max:100',
            'amount'   => 'required|numeric|min:1',
            'payment'  => 'required|in:credit_card,bank_transfer,wallet',
            'channel'  => 'required|in:email,sms',
        ]);

        // 1. STRATEGY PATTERN: Seçilen ödeme yöntemine göre çalışma anında strateji belirlenir
        $strategy = match ($data['payment']) {
            'credit_card'   => new CreditCardPayment(),
            'bank_transfer' => new BankTransferPayment(),
            'wallet'        => new DigitalWalletPayment(),
        };

        $paymentResult = $strategy->pay((float) $data['amount']);

        $orders = session('orders', []);
        $orderId = count($orders) + 1;

        $order = [
            'id'           => $orderId,
            'customer'     => $data['customer'],
            'amount'       => (float) $data['amount'],
            'fee'          => $paymentResult['fee'],
            'method'       => $paymentResult['method'],
            'channel'      => $data['channel'],
            'status'       => $paymentResult['success'] ? 'Ödendi' : 'Başarısız',
            'notification' => 'Ödeme başarısız olduğu için bildirim gönderilmedi.',
        ];

        // 2. OBSERVER & FACTORY PATTERN: Ödeme onaylanırsa gözlemci otomatik bildirim gönderir
        if ($paymentResult['success']) {
            $observer = new OrderObserver();
            $order['notification'] = $observer->onOrderCompleted($order);
        }

        array_unshift($orders, $order);
        session(['orders' => $orders]);

        return redirect('/')->with('status_msg', $paymentResult['message']);
    }
}
