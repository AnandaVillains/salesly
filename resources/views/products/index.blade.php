
@extends('layouts.app')

@section('title', 'Data Produk')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Data Produk</h3>
            <p class="text-muted">Kelola produk dan stok toko.</p>
        </div>

        <a href="{{ route('products.create') }}"
           class="btn btn-primary">
            + Tambah Produk
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            Periksa kembali data produk yang dimasukkan.
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('products.index') }}"
                  class="mb-3">

                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nama atau SKU produk..."
                           value="{{ request('search') }}">

                    <button class="btn btn-dark">
                        Cari
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>SKU</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga Modal</th>
                            <th>Harga Jual</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @forelse($products as $product)

                        <tr>
                            <td>{{ $product->sku }}</td>

                            <td class="fw-semibold">
                                {{ $product->name }}
                                @if(!$product->is_active)
                                    <span class="badge bg-secondary">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $product->category?->name ?? '-' }}
                            </td>

                            <td>
                                Rp{{ number_format($product->cost_price, 0, ',', '.') }}
                            </td>

                            <td>
                                Rp{{ number_format($product->selling_price, 0, ',', '.') }}
                            </td>

                            <td>
                                @if($product->stock <= $product->min_stock)
                                    <span class="badge bg-danger">
                                        {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                @else
                                    <span class="badge bg-success">
                                        {{ $product->stock }} {{ $product->unit }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('products.edit', $product) }}"
                                       class="btn btn-sm btn-warning">
                                        Edit
                                    </a>

                                    <form action="{{ route('products.destroy', $product) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus produk ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-sm btn-danger">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="7"
                                class="text-center py-4 text-muted">
                                Belum ada produk.
                            </td>
                        </tr>

                    @endforelse
                    </tbody>

                </table>
            </div>

            {{ $products->links() }}

        </div>
    </div>
</div>
@endsection
