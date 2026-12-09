<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Tasarım Desenleri - Laravel Sipariş Uygulaması</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #fff7ed; color: #1e293b; margin: 0; padding: 30px; }
        .container { max-width: 960px; margin: auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.06); border-top: 5px solid #d95d1e; }
        h1 { color: #9a3412; margin-top: 0; font-size: 22px; }
        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px; margin-bottom: 15px; }
        label { display: block; font-weight: 600; margin-bottom: 5px; font-size: 14px; }
        input, select { width: 100%; padding: 9px; border: 1px solid #fdba74; border-radius: 6px; box-sizing: border-box; }
        button { background: #d95d1e; color: #fff; border: none; padding: 11px 22px; border-radius: 6px; font-weight: bold; cursor: pointer; }
        button:hover { background: #b44614; }
        .alert { background: #ffedd5; border-left: 4px solid #d95d1e; padding: 10px 15px; margin-bottom: 15px; font-weight: 600; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th { background: #d95d1e; color: #fff; text-align: left; padding: 10px; }
        td { padding: 10px; border-bottom: 1px solid #fed7aa; }
        tr:nth-child(even) { background: #fff7ed; }
        .badge-ok { background: #dcfce7; color: #166534; padding: 3px 8px; border-radius: 4px; font-weight: 600; }
        .badge-err { background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 4px; font-weight: 600; }
    </style>
</head>
<body>
<div class="container">
    <h1>Laravel Sipariş Sistemi (Strategy + Factory Method + Observer)</h1>

    @if(session('status_msg'))
        <div class="alert">{{ session('status_msg') }}</div>
    @endif

    <form method="POST" action="/orders">
        @csrf
        <div class="grid">
            <div>
                <label>Müşteri Adı Soyadı</label>
                <input type="text" name="customer" placeholder="Örn: Özgür Aslan" required>
            </div>
            <div>
                <label>Sipariş Tutarı (TL)</label>
                <input type="number" step="0.01" name="amount" placeholder="Örn: 1500" required>
            </div>
            <div>
                <label>Ödeme Yöntemi (Strategy Pattern)</label>
                <select name="payment">
                    <option value="credit_card">Kredi Kartı (%2.5 Komisyon - Max 50.000 TL)</option>
                    <option value="bank_transfer">Havale / EFT (Komisyonsuz)</option>
                    <option value="wallet">Dijital Cüzdan (%1.5 Komisyon)</option>
                </select>
            </div>
            <div>
                <label>Bildirim Kanalı (Factory Method + Observer)</label>
                <select name="channel">
                    <option value="email">E-posta Bildirimi</option>
                    <option value="sms">SMS Bildirimi</option>
                </select>
            </div>
        </div>
        <button type="submit">Siparişi Tamamla</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Müşteri</th>
                <th>Tutar</th>
                <th>Komisyon</th>
                <th>Ödeme (Strategy)</th>
                <th>Durum</th>
                <th>Observer & Factory Çıktısı</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $o)
                <tr>
                    <td>{{ $o['id'] }}</td>
                    <td>{{ $o['customer'] }}</td>
                    <td>{{ number_format($o['amount'], 2) }} TL</td>
                    <td>{{ number_format($o['fee'], 2) }} TL</td>
                    <td>{{ $o['method'] }}</td>
                    <td>
                        <span class="{{ $o['status'] === 'Ödendi' ? 'badge-ok' : 'badge-err' }}">
                            {{ $o['status'] }}
                        </span>
                    </td>
                    <td>{{ $o['notification'] }}</td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;">Henüz sipariş oluşturulmadı. Yukarıdaki formdan test siparişi girebilirsiniz.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
