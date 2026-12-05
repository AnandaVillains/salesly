<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesTransaction;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date
            ? Carbon::parse($request->start_date)->startOfDay()
            : now()->startOfMonth();

        $endDate = $request->end_date
            ? Carbon::parse($request->end_date)->endOfDay()
            : now()->endOfMonth();

        $transactions = SalesTransaction::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest()
            ->get();

        $grossIncome = $transactions->sum('total');

        $totalTransactions = $transactions->count();

        return view('reports.index', compact(
            'transactions',
            'grossIncome',
            'totalTransactions',
            'startDate',
            'endDate'
        ));
    }
}
