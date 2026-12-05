
@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
        <div>
            <h3 class="fw-bold mb-1">Dashboard Salesly</h3>
            <p class="text-muted mb-0">
                Monitoring penjualan dan performa toko
            </p>
        </div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('products.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle"></i>
                Tambah Produk
            </a>
        @endif
    </div>

    {{-- FILTER TANGGAL --}}

{{-- TOMBOL LAPORAN --}}
<div class="d-flex justify-content-end mb-4">
    <a href="{{ route('reports.index') }}"
       class="btn btn-outline-primary">
        <i class="bi bi-file-earmark-bar-graph me-2"></i>
        Laporan Penjualan
    </a>
</div>


    {{-- STATISTIK --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Pendapatan Kotor
                    </div>
                    <h4 class="fw-bold text-primary">
                        Rp {{ number_format($grossIncome, 0, ',', '.') }}
                    </h4>
                    <small class="text-muted">Total penjualan</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Pendapatan Bersih
                    </div>
                    <h4 class="fw-bold text-success">
                        Rp {{ number_format($netIncome, 0, ',', '.') }}
                    </h4>
                    <small class="text-muted">Setelah dikurangi HPP</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Total Transaksi
                    </div>
                    <h4 class="fw-bold">
                        {{ number_format($totalTransactions) }}
                    </h4>
                    <small class="text-muted">Transaksi berhasil/tidak batal</small>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted mb-2">
                        Total Produk
                    </div>
                    <h4 class="fw-bold">
                        {{ number_format($totalProducts) }}
                    </h4>
                    <small class="text-muted">Produk terdaftar</small>
                </div>
            </div>
        </div>

    </div>

    {{-- RINGKASAN KEUNTUNGAN --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Ringkasan Keuangan</h5>

            <div class="d-flex justify-content-between mb-2">
                <span>Pendapatan kotor</span>
                <strong>
                    Rp {{ number_format($grossIncome, 0, ',', '.') }}
                </strong>
            </div>

            <div class="d-flex justify-content-between mb-2">
                <span>Total HPP</span>
                <strong class="text-danger">
                    - Rp {{ number_format($totalCost, 0, ',', '.') }}
                </strong>
            </div>

            <hr>

            <div class="d-flex justify-content-between">
                <strong>Pendapatan bersih setelah HPP</strong>
                <strong class="text-success">
                    Rp {{ number_format($netIncome, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

    {{-- RIWAYAT TRANSAKSI --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3
                    d-flex justify-content-between align-items-center">

            <h5 class="fw-bold mb-0">Riwayat Transaksi</h5>

            <a href="{{ route('pos.index') }}"
               class="btn btn-sm btn-outline-primary">
                Buka Kasir
            </a>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Kasir</th>
                        <th>Pembayaran</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($transactions as $transaction)
                        <tr>
                            <td class="fw-semibold">
                                {{ $transaction->invoice_number }}
                            </td>

                            <td>
                                {{ $transaction->user->name ?? '-' }}
                            </td>

                            <td>
                                {{ strtoupper($transaction->payment_method ?? '-') }}
                            </td>

                            <td class="fw-semibold">
                                Rp {{ number_format($transaction->total, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="badge bg-success">
                                    {{ $transaction->status }}
                                </span>
                            </td>

                            <td>
                                {{ $transaction->created_at->format('d/m/Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="text-center text-muted py-4">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- MENU ADMIN --}}
    @if(auth()->user()->role === 'admin')
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold mb-3">Manajemen Produk</h5>

                <p class="text-muted">
                    Kelola katalog produk toko melalui menu berikut.
                </p>

                <a href="{{ route('products.create') }}"
                   class="btn btn-primary me-2">
                    <i class="bi bi-plus-circle"></i>
                    Tambah Produk Baru
                </a>

                <a href="{{ route('products.index') }}"
                   class="btn btn-outline-secondary">
                    Kelola Semua Produk
                </a>
            </div>
        </div>
    @endif

</div>

@endsection
