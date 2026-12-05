<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\SalesTransaction;
use App\Models\Product;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth();

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfMonth();

        // Transaksi yang tidak dibatalkan
        $validTransactions = SalesTransaction::query()
            ->whereNotIn('status', ['cancelled', 'canceled', 'void'])
            ->whereBetween('created_at', [$startDate, $endDate]);

        // Pendapatan kotor
        $grossIncome = (clone $validTransactions)->sum('total');

        // Jumlah transaksi
        $totalTransactions = (clone $validTransactions)->count();

        // HPP dari detail transaksi
        $details = DB::table('transaction_details')
            ->join(
                'sales_transactions',
                'transaction_details.transaction_id',
                '=',
                'sales_transactions.id'
            )
            ->whereNotIn('sales_transactions.status', [
                'cancelled', 'canceled', 'void'
            ])
            ->whereBetween('sales_transactions.created_at', [
                $startDate,
                $endDate
            ]);

        $totalCost = (clone $details)->selectRaw(
            'COALESCE(SUM(quantity * cost_price), 0) as total'
        )->value('total');

        // Pendapatan bersih setelah HPP
        $netIncome = $grossIncome - $totalCost;

        // Total produk
        $totalProducts = Product::count();

        // Riwayat transaksi
        $transactions = (clone $validTransactions)
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        // Grafik penjualan 7 hari terakhir
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);

            $chartLabels[] = $date->format('d M');

            $dailySales = SalesTransaction::query()
                ->whereNotIn('status', [
                    'cancelled', 'canceled', 'void'
                ])
                ->whereDate('created_at', $date->toDateString())
                ->sum('total');

            $chartData[] = (float) $dailySales;
        }

        return view('dashboard', compact(
            'grossIncome',
            'netIncome',
            'totalCost',
            'totalTransactions',
            'totalProducts',
            'transactions',
            'chartLabels',
            'chartData',
            'startDate',
            'endDate'
        ));
    }
}
