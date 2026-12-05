
@extends('layouts.app')

@section('title', 'Kasir Salesly')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Kasir</h3>
        <p class="text-muted">Buat transaksi penjualan toko.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Transaksi gagal:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pos.store') }}" method="POST" id="checkoutForm">
        @csrf

        <div class="row g-4">

            {{-- DAFTAR PRODUK --}}
            <div class="col-lg-7">

                <div class="card border-0 shadow-sm">
                    <div class="card-body">

                        <h5 class="fw-bold mb-3">Pilih Produk</h5>

                        <input type="text"
                               id="searchProduct"
                               class="form-control mb-3"
                               placeholder="Cari nama produk atau SKU...">

                        <div class="row g-3" id="productList">

                            @forelse($products as $product)

                                <div class="col-md-4 col-6 product-item"
                                     data-name="{{ strtolower($product->name) }}"
                                     data-sku="{{ strtolower($product->sku) }}">

                                    <button type="button"
                                            class="btn btn-light border w-100 text-start p-3 product-button"
                                            data-id="{{ $product->id }}"
                                            data-name="{{ $product->name }}"
                                            data-price="{{ $product->selling_price }}"
                                            data-stock="{{ $product->stock }}"
                                            data-unit="{{ $product->unit }}">

                                        <div class="fw-bold">
                                            {{ $product->name }}
                                        </div>

                                        <div class="text-primary fw-semibold mt-2">
                                            Rp{{ number_format($product->selling_price, 0, ',', '.') }}
                                        </div>

                                        <small class="text-muted">
                                            Stok: {{ $product->stock }}
                                            {{ $product->unit }}
                                        </small>

                                    </button>

                                </div>

                            @empty

                                <div class="col-12">
                                    <div class="alert alert-warning">
                                        Belum ada produk tersedia.
                                        Silakan tambahkan produk terlebih dahulu.
                                    </div>
                                </div>

                            @endforelse

                        </div>

                        <div id="emptySearch" class="text-center text-muted py-3 d-none">
                            Produk tidak ditemukan.
                        </div>

                    </div>
                </div>

            </div>

            {{-- KERANJANG --}}
            <div class="col-lg-5">

                <div class="card border-0 shadow-sm">

                    <div class="card-body">

                        <h5 class="fw-bold mb-3">
                            <i class="bi bi-cart"></i>
                            Keranjang Belanja
                        </h5>

                        <div id="cartItems">

                            <div class="text-center text-muted py-4"
                                 id="emptyCart">
                                Belum ada produk dipilih.
                            </div>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between mb-3">
                            <span class="fw-bold">Total Pembayaran</span>

                            <h4 class="fw-bold text-primary"
                                id="grandTotal">
                                Rp0
                            </h4>
                        </div>

                        {{-- INPUT PEMBAYARAN --}}
                        <label class="form-label fw-semibold">
                            Metode Pembayaran
                        </label>

                        <select name="payment_method"
                                id="paymentMethod"
                                class="form-select mb-3"
                                required>

                            <option value="cash">Tunai</option>
                            <option value="qris">QRIS</option>

                        </select>

                        <div id="cashSection">

                            <label class="form-label fw-semibold">
                                Uang Diterima
                            </label>

                            <input type="number"
                                   name="paid"
                                   id="paid"
                                   class="form-control mb-2"
                                   min="0"
                                   step="1"
                                   placeholder="Masukkan uang pelanggan"
                                   value="0">

                            <div class="d-flex justify-content-between">
                                <span>Kembalian</span>
                                <strong id="change">Rp0</strong>
                            </div>

                        </div>

                        <div id="qrisSection" class="alert alert-info d-none mt-3">
                            <strong>Pembayaran QRIS</strong>
                            <p class="mb-0 small">
                                Pastikan pembayaran telah diterima
                                melalui aplikasi merchant sebelum
                                menyelesaikan transaksi.
                            </p>
                        </div>

                        <div id="paymentError"
                             class="text-danger small mt-2"></div>

                        <button type="submit"
                                id="checkoutButton"
                                class="btn btn-primary w-100 mt-4"
                                disabled>

                            Proses Transaksi

                        </button>

                    </div>

                </div>

            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const cart = {};

    const cartItems = document.getElementById('cartItems');
    const grandTotal = document.getElementById('grandTotal');
    const paid = document.getElementById('paid');
    const change = document.getElementById('change');
    const paymentMethod = document.getElementById('paymentMethod');
    const cashSection = document.getElementById('cashSection');
    const qrisSection = document.getElementById('qrisSection');
    const checkoutButton = document.getElementById('checkoutButton');
    const checkoutForm = document.getElementById('checkoutForm');
    const paymentError = document.getElementById('paymentError');

    const rupiah = number =>
        'Rp' + Number(number).toLocaleString('id-ID');

    function getTotal() {
        return Object.values(cart).reduce((sum, item) => {
            return sum + (item.price * item.quantity);
        }, 0);
    }

    function renderCart() {

        cartItems.innerHTML = '';

        const items = Object.values(cart);
        const total = getTotal();

        if (items.length === 0) {
            cartItems.innerHTML = `
                <div class="text-center text-muted py-4">
                    Belum ada produk dipilih.
                </div>
            `;
        }

        items.forEach(item => {

            const subtotal = item.price * item.quantity;

            const element = document.createElement('div');

            element.className = 'border-bottom py-3';

            const title = document.createElement('div');
            title.className = 'fw-semibold';
            title.textContent = item.name;

            const info = document.createElement('div');
            info.className = 'small text-muted';
            info.textContent = rupiah(item.price) + ' / ' + item.unit;

            const row = document.createElement('div');
            row.className = 'd-flex align-items-center gap-2 mt-2';

            const minus = document.createElement('button');
            minus.type = 'button';
            minus.className = 'btn btn-sm btn-outline-secondary';
            minus.textContent = '-';
            minus.addEventListener('click', () => updateQuantity(item.id, -1));

            const quantity = document.createElement('strong');
            quantity.textContent = item.quantity;

            const plus = document.createElement('button');
            plus.type = 'button';
            plus.className = 'btn btn-sm btn-outline-secondary';
            plus.textContent = '+';
            plus.addEventListener('click', () => updateQuantity(item.id, 1));

            const amount = document.createElement('strong');
            amount.className = 'ms-auto';
            amount.textContent = rupiah(subtotal);

            row.append(minus, quantity, plus, amount);
            element.append(title, info, row);

            cartItems.appendChild(element);

        });

        grandTotal.textContent = rupiah(total);

        renderPayment();

        checkoutButton.disabled = items.length === 0;

    }

    function addProduct(button) {

        const id = button.dataset.id;
        const stock = Number(button.dataset.stock);

        if (cart[id]) {

            if (cart[id].quantity >= stock) {
                alert('Jumlah melebihi stok tersedia.');
                return;
            }

            cart[id].quantity++;

        } else {

            cart[id] = {
                id: id,
                name: button.dataset.name,
                price: Number(button.dataset.price),
                stock: stock,
                unit: button.dataset.unit,
                quantity: 1
            };

        }

        renderCart();

    }

    function updateQuantity(id, amount) {

        if (!cart[id]) return;

        const nextQuantity = cart[id].quantity + amount;

        if (nextQuantity > cart[id].stock) {
            alert('Stok tidak mencukupi.');
            return;
        }

        if (nextQuantity <= 0) {
            delete cart[id];
        } else {
            cart[id].quantity = nextQuantity;
        }

        renderCart();

    }

    function renderPayment() {

        const total = getTotal();
        const isCash = paymentMethod.value === 'cash';

        cashSection.classList.toggle('d-none', !isCash);
        qrisSection.classList.toggle('d-none', isCash);

        paid.required = isCash;
        paid.disabled = !isCash;

        const received = isCash ? Number(paid.value || 0) : total;

        const remaining = isCash
            ? Math.max(0, received - total)
            : 0;

        change.textContent = rupiah(remaining);

        const enoughPayment = isCash
            ? received >= total
            : true;

        paymentError.textContent = isCash && total > 0 && !enoughPayment
            ? 'Uang pembayaran belum mencukupi.'
            : '';

        checkoutButton.disabled =
            Object.keys(cart).length === 0 || !enoughPayment;

    }

    document.querySelectorAll('.product-button').forEach(button => {
        button.addEventListener('click', () => addProduct(button));
    });

    document.getElementById('searchProduct')
        .addEventListener('input', function () {

            const keyword = this.value.toLowerCase();
            let visible = 0;

            document.querySelectorAll('.product-item').forEach(item => {

                const match =
                    item.dataset.name.includes(keyword) ||
                    item.dataset.sku.includes(keyword);

                item.classList.toggle('d-none', !match);

                if (match) visible++;

            });

            document.getElementById('emptySearch')
                .classList.toggle('d-none', visible > 0);

        });

    paid.addEventListener('input', renderPayment);
    paymentMethod.addEventListener('change', renderPayment);

    checkoutForm.addEventListener('submit', function (event) {

        const items = Object.values(cart);

        if (items.length === 0) {
            event.preventDefault();
            alert('Keranjang masih kosong.');
            return;
        }

        const total = getTotal();

        if (
            paymentMethod.value === 'cash' &&
            Number(paid.value) < total
        ) {
            event.preventDefault();
            alert('Uang pembayaran belum mencukupi.');
            return;
        }

        if (
            paymentMethod.value === 'qris' &&
            !confirm('Apakah pembayaran QRIS sudah diterima?')
        ) {
            event.preventDefault();
            return;
        }

        items.forEach((item, index) => {

            const productInput = document.createElement('input');
            productInput.type = 'hidden';
            productInput.name = `items[${index}][product_id]`;
            productInput.value = item.id;

            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = `items[${index}][quantity]`;
            quantityInput.value = item.quantity;

            checkoutForm.append(productInput, quantityInput);

        });

    });

    renderCart();

});
</script>

@endsection
