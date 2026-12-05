
@extends('layouts.app')

@section('title', 'Produk - Salesly')
@section('heading', 'Manajemen Produk')

@section('content')

<div class="content-card">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <div>
            <h5 class="fw-bold mb-1">Daftar Produk</h5>
            <p class="muted mb-0">Kelola produk yang kamu jual</p>
        </div>

        <button class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Produk
        </button>
    </div>

    <div class="mb-3">
        <input type="search" class="form-control"
               placeholder="Cari nama produk...">
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>SKU</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="fw-semibold">{{ $product['name'] }}</td>
                        <td>{{ $product['sku'] }}</td>
                        <td>{{ $product['category'] }}</td>
                        <td>Rp{{ number_format($product['price'], 0, ',', '.') }}</td>
                        <td>{{ $product['stock'] }}</td>
                        <td>
                            <button class="btn btn-sm btn-light">
                                <i class="bi bi-pencil"></i>
                            </button>

                            <button class="btn btn-sm btn-light text-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            Belum ada produk.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
