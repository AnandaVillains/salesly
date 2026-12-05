
@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="container py-4">

    <h3 class="fw-bold mb-4">Tambah Produk</h3>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('products.store') }}"
                  method="POST">

                @csrf

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKU Produk</label>
                        <input type="text"
                               name="sku"
                               class="form-control"
                               value="{{ old('sku') }}"
                               required>
                        @error('sku')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ old('name') }}"
                               required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select">
                            <option value="">Pilih kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id') == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Satuan</label>
                        <select name="unit" class="form-select" required>
                            @foreach(['pcs', 'kg', 'liter', 'pack', 'dus', 'botol'] as $unit)
                                <option value="{{ $unit }}"
                                    @selected(old('unit', 'pcs') == $unit)>
                                    {{ $unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Modal</label>
                        <input type="number"
                               name="cost_price"
                               class="form-control"
                               min="0"
                               step="0.01"
                               value="{{ old('cost_price', 0) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number"
                               name="selling_price"
                               class="form-control"
                               min="0"
                               step="0.01"
                               value="{{ old('selling_price', 0) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok Awal</label>
                        <input type="number"
                               name="stock"
                               class="form-control"
                               min="0"
                               value="{{ old('stock', 0) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Minimal Stok</label>
                        <input type="number"
                               name="min_stock"
                               class="form-control"
                               min="0"
                               value="{{ old('min_stock', 5) }}"
                               required>
                    </div>

                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Produk
                </button>

                <a href="{{ route('products.index') }}"
                   class="btn btn-secondary">
                    Kembali
                </a>

            </form>

        </div>
    </div>
</div>
@endsection
