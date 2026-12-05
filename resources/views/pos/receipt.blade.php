
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Salesly</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            padding: 20px;
        }

        .receipt {
            background: white;
            max-width: 380px;
            margin: auto;
            padding: 25px;
            box-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        .center { text-align: center; }
        .line {
            border-top: 1px dashed #999;
            margin: 15px 0;
        }

        .item {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin: 10px 0;
        }

        .actions {
            text-align: center;
            margin-top: 20px;
        }

        button, a {
            padding: 10px 15px;
            text-decoration: none;
            border: 0;
            background: #2563eb;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }

        @media print {
            body { background: white; padding: 0; }
            .receipt { box-shadow: none; }
            .actions { display: none; }
        }
    </style>
</head>

<body>

<div class="receipt">

    <div class="center">
        <h2>SALESLY</h2>
        <p>Terima kasih sudah berbelanja</p>
    </div>

    <div class="line"></div>

    <p>Invoice: {{ $transaction->invoice_number }}</p>
    <p>Kasir: {{ $transaction->user->name }}</p>
    <p>Tanggal: {{ $transaction->created_at->format('d/m/Y H:i') }}</p>

    <div class="line"></div>

    @foreach($transaction->details as $detail)

        <div>
            <strong>{{ $detail->product_name }}</strong>

            <div class="item">
                <span>
                    {{ $detail->quantity }} x
                    {{ number_format($detail->selling_price, 0, ',', '.') }}
                </span>

                <span>
                    {{ number_format($detail->subtotal, 0, ',', '.') }}
                </span>
            </div>
        </div>

    @endforeach

    <div class="line"></div>

    <div class="item">
        <strong>Total</strong>
        <strong>Rp{{ number_format($transaction->total, 0, ',', '.') }}</strong>
    </div>

    <div class="item">
        <span>Metode Pembayaran</span>
        <strong>{{ strtoupper($transaction->payment_method) }}</strong>
    </div>

    <div class="item">
        <span>Dibayar</span>
        <strong>Rp{{ number_format($transaction->paid, 0, ',', '.') }}</strong>
    </div>

    <div class="item">
        <span>Kembalian</span>
        <strong>Rp{{ number_format($transaction->change, 0, ',', '.') }}</strong>
    </div>

    <div class="line"></div>

    <div class="center">
        <p>Terima kasih atas kunjungan Anda!</p>
    </div>

    <div class="actions">
        <button onclick="window.print()">Cetak Struk</button>

        <br><br>

        <a href="{{ route('pos.index') }}">
            Kembali ke Kasir
        </a>
    </div>

</div>

</body>
</html>
