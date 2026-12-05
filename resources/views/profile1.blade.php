
@extends('layouts.app')

@section('title', 'Profil - Salesly')
@section('heading', 'Pengaturan Profil')

@section('content')

<div class="row g-3">

    <div class="col-12 col-lg-4">
        <div class="content-card text-center">
            <div class="avatar mx-auto mb-3"
                 style="width:90px;height:90px;font-size:30px;">
                A
            </div>

            <h5 class="fw-bold">Administrator</h5>
            <p class="muted">admin@salesly.com</p>

            <span class="badge text-bg-primary">Administrator</span>
        </div>
    </div>

    <div class="col-12 col-lg-8">
        <div class="content-card">
            <h5 class="fw-bold mb-4">Informasi Akun</h5>

            <form>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control"
                           value="Administrator">
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control"
                           value="admin@salesly.com">
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor Telepon</label>
                    <input type="text" class="form-control"
                           placeholder="Masukkan nomor telepon">
                </div>

                <button type="button" class="btn btn-primary">
                    Simpan Perubahan
                </button>
            </form>
        </div>
    </div>

</div>

@endsection
