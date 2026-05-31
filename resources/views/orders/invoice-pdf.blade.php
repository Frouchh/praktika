<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Накладная {{ $order->order_number }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        h1 { font-size: 20px; margin: 0 0 6px; }
        h2 { font-size: 14px; margin: 16px 0 8px; }
        .muted { color: #555; }
        .row { margin-bottom: 4px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f3f4f6; }
        .right { text-align: right; }
        .total { font-weight: bold; font-size: 14px; }
    </style>
</head>
<body>
    <h1>Накладная № {{ $order->order_number }}</h1>
    <div class="muted">Дата: {{ $order->created_at->format('d.m.Y H:i') }}</div>

    <h2>Покупатель</h2>
    <div class="row"><strong>{{ $order->customer_name }}</strong></div>
    <div class="row">Телефон: {{ $order->phone }}</div>
    <div class="row">Email: {{ $order->email }}</div>
    <div class="row">Адрес: {{ $order->address }}</div>
    @if($order->comment)
        <div class="row">Комментарий: {{ $order->comment }}</div>
    @endif

    <h2>Состав заказа</h2>
    <table>
        <thead>
            <tr>
                <th>Товар</th>
                <th class="right">Цена</th>
                <th class="right">Кол-во</th>
                <th class="right">Сумма</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->product_name }} ({{ $item->unit }})</td>
                    <td class="right">{{ number_format($item->price, 2, ',', ' ') }} ₽</td>
                    <td class="right">{{ $item->quantity }}</td>
                    <td class="right">{{ number_format($item->line_total, 2, ',', ' ') }} ₽</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="right total">Итого: {{ number_format($order->total_amount, 2, ',', ' ') }} ₽</p>
    <p class="muted">Статус: {{ $order->status->name }}</p>
</body>
</html>
