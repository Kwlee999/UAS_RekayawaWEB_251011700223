@extends('layouts.public')

@section('content')
    <section class="container py-5">
        <a href="{{ route('aplikasi.index') }}" class="btn btn-outline-primary mb-4">
            Kembali ke Katalog Aplikasi
        </a>

        <div class="card shadow-sm overflow-hidden">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="{{ $aplikasiMobile->gambar_url }}" class="img-fluid h-100" style="object-fit: cover; min-height: 260px;" alt="{{ $aplikasiMobile->nama_aplikasi }}">
                </div>
                <div class="col-md-8">
                    <div class="card-body p-4">
                        <span class="badge bg-primary mb-2">Versi {{ $aplikasiMobile->versi }}</span>
                        <h1 class="fw-bold">{{ $aplikasiMobile->nama_aplikasi }}</h1>
                        <p class="text-muted">
                            {{ $aplikasiMobile->developer }}
                            &middot; ID Aplikasi: {{ $aplikasiMobile->id_aplikasi }}
                        </p>
                        <h6 class="fw-bold mt-4">Deskripsi</h6>
                        <p class="text-muted">{{ $aplikasiMobile->deskripsi }}</p>
                        @auth
                            <a href="{{ route('aplikasi-mobile.edit', $aplikasiMobile) }}" class="btn btn-warning mt-3">
                                Kelola Data Ini
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary mt-3">
                                Login untuk Mengelola Data
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
