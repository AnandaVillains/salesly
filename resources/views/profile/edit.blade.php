
@extends('layouts.app')

@section('content')

<div class="container-fluid py-4">

    <div class="mb-4">
        <h2 class="fw-bold">Pengaturan Akun</h2>
        <p class="text-muted">
            Kelola informasi pribadi dan keamanan akun Salesly.
        </p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('password_success'))
        <div class="alert alert-success">
            {{ session('password_success') }}
        </div>
    @endif

    <div class="row g-4">

        <!-- PROFILE INFORMATION -->
        <div class="col-lg-7">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <div class="mb-4">
                        <h5 class="fw-bold">Informasi Profil</h5>
                        <p class="text-muted small">
                            Perbarui informasi akun Anda.
                        </p>
                    </div>

                    <div class="d-flex align-items-center gap-3 mb-4">

                        <div class="rounded-circle bg-primary text-white
                                    d-flex align-items-center justify-content-center"
                             style="width:65px;height:65px;font-size:25px;">
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        </div>

                        <div>
                            <h6 class="fw-bold mb-1">
                                {{ $user->name }}
                            </h6>

                            <small class="text-muted">
                                Administrator Salesly
                            </small>
                        </div>

                    </div>

                    <form action="{{ route('profile.update') }}"
                          method="POST">

                        @csrf
                        @method('PATCH')

                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                Nama Lengkap
                            </label>

                            <input type="text"
                                   name="name"
                                   class="form-control"
                                   value="{{ old('name', $user->name) }}"
                                   required>

                            @error('name')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">
                                Email
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $user->email) }}"
                                   required>

                            @error('email')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <button class="btn btn-primary px-4">
                            Simpan Perubahan
                        </button>

                    </form>

                </div>
            </div>

        </div>

        <!-- PASSWORD -->
        <div class="col-lg-5">

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-2">
                        Keamanan Akun
                    </h5>

                    <p class="text-muted small mb-4">
                        Ubah password untuk menjaga keamanan akun.
                    </p>

                    <form action="{{ route('profile.password') }}"
                          method="POST">

                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">
                                Password Saat Ini
                            </label>

                            <input type="password"
                                   name="current_password"
                                   class="form-control"
                                   required>

                            @error('current_password')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Password Baru
                            </label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   required>

                            @error('password')
                                <small class="text-danger">
                                    {{ $message }}
                                </small>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label">
                                Konfirmasi Password Baru
                            </label>

                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   required>
                        </div>

                        <button class="btn btn-dark w-100">
                            Ubah Password
                        </button>

                    </form>

                </div>
            </div>

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body p-4">

                    <h6 class="fw-bold">
                        Informasi Akun
                    </h6>

                    <div class="d-flex justify-content-between mt-3">
                        <span class="text-muted">ID Pengguna</span>
                        <strong>{{ $user->id }}</strong>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Bergabung</span>
                        <strong>
                            {{ $user->created_at->format('d M Y') }}
                        </strong>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

@endsection
