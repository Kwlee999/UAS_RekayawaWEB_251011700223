@extends('layouts.public')

@section('content')
    <section class="bg-primary text-white py-5">
        <div class="container py-3">
            <p class="text-uppercase fw-semibold mb-2" style="letter-spacing: 2px;">UAS Rekayasa Web</p>
            <h1 class="display-5 fw-bold mb-3">Selamat Datang di Data Aplikasi Mobile</h1>
            <p class="lead mb-4">Katalog informasi aplikasi mobile beserta developer, versi, dan deskripsinya. Jelajahi daftar aplikasi pada halaman katalog, sedangkan pengelolaan data dilakukan setelah login.</p>
            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('aplikasi.index') }}" class="btn btn-light fw-semibold">
                    Jelajahi Aplikasi
                </a>
                <a href="{{ route('about') }}" class="btn btn-outline-light fw-semibold">
                    Tentang Kami
                </a>
            </div>
        </div>
    </section>

    <section class="container py-5">
        <div class="text-center mb-4">
            <h2 class="fw-bold mb-2">Fitur Aplikasi</h2>
            <p class="text-muted mb-0">Aplikasi web ini memiliki halaman publik dan halaman pengelolaan data yang dilindungi login.</p>
        </div>

        <div class="row row-cols-1 row-cols-md-3 g-4">
            <div class="col">
                <div class="card h-100 shadow-sm text-center">
                    <div class="card-body p-4">
                        
                        <h5 class="card-title fw-bold mt-3">Katalog Aplikasi Mobile</h5>
                        <p class="card-text text-muted">Lihat daftar aplikasi mobile dalam bentuk kartu beserta gambar, developer, versi, dan deskripsinya pada halaman katalog khusus.</p>
                        <a href="{{ route('aplikasi.index') }}" class="btn btn-primary btn-sm">
                            Lihat Katalog 
                        </a>
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow-sm text-center">
                    <div class="card-body p-4">
                        
                        <h5 class="card-title fw-bold mt-3">CRUD Setelah Login</h5>
                        <p class="card-text text-muted">Tambah, edit, dan hapus data aplikasi mobile melalui halaman admin dengan tabel DataTables. Akses dibatasi form login.</p>
                        @auth
                            <a href="{{ route('aplikasi-mobile.index') }}" class="btn btn-primary btn-sm">
                                Dashboard 
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                Login Admin
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            <div class="col">
                <div class="card h-100 shadow-sm text-center">
                    <div class="card-body p-4">
                        
                        <h5 class="card-title fw-bold mt-3">Export Laporan PDF</h5>
                        <p class="card-text text-muted">Unduh laporan seluruh data aplikasi mobile ke dalam format PDF lengkap dengan gambar setiap aplikasinya.</p>
                        @auth
                            <a href="{{ route('aplikasi-mobile.index') }}" class="btn btn-primary btn-sm">
                                Buka Dashboard 
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                Login Admin
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container pb-5">
        <div class="bg-primary text-white rounded p-4 p-md-5 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h3 class="fw-bold mb-1">Punya pertanyaan tentang aplikasi ini?</h3>
                <p class="mb-0">Silakan kunjungi halaman kontak kami untuk mengirim pesan.</p>
            </div>
            <a href="{{ route('contact') }}" class="btn btn-light fw-semibold">
                Hubungi Kami
            </a>
        </div>
    </section>
@endsection
