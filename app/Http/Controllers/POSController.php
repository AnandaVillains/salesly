<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\SalesTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class POSController extends Controller
{
    public function index()
    {
        $products = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->with('category')
            ->orderBy('name')
            ->get();

        return view('pos.index', compact('products'));
    }


public function store(Request $request)
{
    $validated = $request->validate([
        'items' => ['required', 'array', 'min:1'],
        'items.*.product_id' => ['required', 'integer', 'distinct'],
        'items.*.quantity' => ['required', 'integer', 'min:1'],
        'payment_method' => ['required', 'in:cash,qris'],
        'paid' => ['nullable', 'numeric', 'min:0'],
    ]);

    $newTransaction = DB::transaction(function () use ($validated) {

        $products = [];
        $total = 0;

        // Periksa produk dan stok
        foreach ($validated['items'] as $item) {
            $product = Product::whereKey($item['product_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->first();

            if (!$product) {
                throw ValidationException::withMessages([
                    'items' => 'Produk tidak ditemukan atau tidak aktif.',
                ]);
            }

            $quantity = (int) $item['quantity'];

            if ($product->stock < $quantity) {
                throw ValidationException::withMessages([
                    'items' => "Stok {$product->name} tidak mencukupi.",
                ]);
            }

            $subtotal = (float) $product->selling_price * $quantity;
            $total += $subtotal;

            $products[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        // Periksa pembayaran
        $paymentMethod = $validated['payment_method'];

        $paid = $paymentMethod === 'qris'
            ? $total
            : (float) ($validated['paid'] ?? 0);

        if ($paid < $total) {
            throw ValidationException::withMessages([
                'paid' => 'Uang pembayaran masih kurang.',
            ]);
        }

        // Buat transaksi utama
        $newTransaction = SalesTransaction::create([
            'user_id' => auth()->id(),
            'invoice_number' => 'SLY-' .
                now()->format('YmdHis') . '-' .
                strtoupper(Str::random(4)),
            'total' => $total,
            'paid' => $paid,
            'change' => $paymentMethod === 'cash'
                ? $paid - $total
                : 0,
            'payment_method' => $paymentMethod,
            'status' => 'completed',
        ]);

        // Simpan detail dan kurangi stok
        foreach ($products as $item) {
            $product = $item['product'];

            $newTransaction->details()->create([
    'product_id' => $product->id,
    'product_name' => $product->name,
    'quantity' => $item['quantity'],
    'cost_price' => $product->cost_price,
    'selling_price' => $product->selling_price,
    'subtotal' => $item['subtotal'],
]);

            $product->decrement('stock', $item['quantity']);
        }

        return $newTransaction;
    });

    return redirect()
        ->route('pos.receipt', $newTransaction->id)
        ->with('success', 'Transaksi berhasil disimpan.');
}


    public function receipt(SalesTransaction $transaction)
    {
        $transaction->load(['user', 'details']);

        return view('pos.receipt', compact('transaction'));
    }
}