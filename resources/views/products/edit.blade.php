
@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="container py-4">

    <h3 class="fw-bold mb-4">Edit Produk</h3>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <form action="{{ route('products.update', $product) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKU</label>
                        <input name="sku" class="form-control"
                               value="{{ old('sku', $product->sku) }}" required>
                        @error('sku')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input name="name" class="form-control"
                               value="{{ old('name', $product->name) }}" required>
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category_id" class="form-select">
                            <option value="">Tanpa kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}"
                                    @selected(old('category_id', $product->category_id) == $category->id)>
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
                                    @selected(old('unit', $product->unit) == $unit)>
                                    {{ $unit }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Modal</label>
                        <input type="number" name="cost_price"
                               class="form-control" min="0" step="0.01"
                               value="{{ old('cost_price', $product->cost_price) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga Jual</label>
                        <input type="number" name="selling_price"
                               class="form-control" min="0" step="0.01"
                               value="{{ old('selling_price', $product->selling_price) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock"
                               class="form-control" min="0"
                               value="{{ old('stock', $product->stock) }}"
                               required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Minimal Stok</label>
                        <input type="number" name="min_stock"
                               class="form-control" min="0"
                               value="{{ old('min_stock', $product->min_stock) }}"
                               required>
                    </div>

                </div>

                <button class="btn btn-primary">Update Produk</button>

                <a href="{{ route('products.index') }}"
                   class="btn btn-secondary">Kembali</a>

            </form>

        </div>
    </div>
</div>
@endsection
