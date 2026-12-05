
@extends('layouts.app')

@section('title', 'Pesanan - Salesly')
@section('heading', 'Manajemen Pesanan')

@section('content')

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-1">Daftar Pesanan</h5>
            <p class="muted mb-0">Pantau transaksi pelanggan</p>
        </div>

        <button class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Buat Pesanan
        </button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Pelanggan</th>
                    <th>Tanggal</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order['number'] }}</td>
                        <td>{{ $order['customer'] }}</td>
                        <td>{{ $order['date'] }}</td>
                        <td>Rp{{ number_format($order['total'], 0, ',', '.') }}</td>
                        <td>
                            <span class="badge
                                {{ $order['status'] == 'Selesai'
                                    ? 'text-bg-success'
                                    : 'text-bg-warning' }}">
                                {{ $order['status'] }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">
                            Belum ada pesanan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
