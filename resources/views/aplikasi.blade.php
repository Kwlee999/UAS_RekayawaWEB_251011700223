@extends('layouts.public')

@section('content')
    <section class="container py-5" id="aplikasi">
        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <p class="text-primary fw-semibold text-uppercase mb-1" style="letter-spacing: 2px;">Katalog Aplikasi</p>
                <h1 class="fw-bold mb-1">Daftar Aplikasi Mobile</h1>
                <p class="text-muted mb-0">Cari berdasarkan nama aplikasi atau developer, lalu klik Detail untuk melihat informasi lengkapnya.</p>
            </div>
            <div class="col-md-6 mt-3 mt-md-0">
                <div class="input-group">
                    
                    <input type="text" id="searchAplikasi" class="form-control" placeholder="Cari aplikasi / developer...">
                </div>
            </div>
        </div>

        @if ($aplikasiMobiles->count())
            <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            @foreach ($aplikasiMobiles as $aplikasi)
                <div class="col aplikasi-item" data-search="{{ strtolower($aplikasi->nama_aplikasi.' '.$aplikasi->developer) }}">
                    <div class="card h-100 shadow-sm card-aplikasi">
                        <img src="{{ $aplikasi->gambar_url }}" class="card-img-top" alt="{{ $aplikasi->nama_aplikasi }}">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <h5 class="card-title fw-bold mb-0">{{ $aplikasi->nama_aplikasi }}</h5>
                                <span class="badge bg-primary">v{{ $aplikasi->versi }}</span>
                            </div>
                            <p class="text-muted small mb-2">
                                {{ $aplikasi->developer }}
                            </p>
                            <p class="card-text text-muted">{{ \Illuminate\Support\Str::limit($aplikasi->deskripsi, 110) }}</p>
                        </div>
                        <div class="card-footer bg-white border-0 d-flex justify-content-between align-items-center pb-3">
                            <span class="text-muted small">ID Aplikasi: {{ $aplikasi->id_aplikasi }}</span>
                            <a href="{{ route('aplikasi.show', $aplikasi) }}" class="btn btn-primary btn-sm">
                                Detail 
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
            </div>
        @else
            <div class="alert alert-info" role="alert">
                Belum ada data aplikasi mobile.
            </div>
        @endif

        @if ($aplikasiMobiles->hasPages())
            <div class="d-flex justify-content-center mt-5">
                {{ $aplikasiMobiles->links('pagination::bootstrap-5') }}
            </div>
        @endif

        <p id="tidakDitemukan" class="alert alert-warning d-none mt-4" role="alert">
            Tidak ada aplikasi yang cocok dengan kata kunci.
        </p>
    </section>
@endsection

@push('scripts')
    <script>
        document.getElementById('searchAplikasi').addEventListener('keyup', function () {
            var keyword = this.value.toLowerCase();
            var visible = 0;
            document.querySelectorAll('.aplikasi-item').forEach(function (item) {
                var match = item.getAttribute('data-search').includes(keyword);
                item.classList.toggle('d-none', !match);
                if (match) {
                    visible++;
                }
            });
            document.getElementById('tidakDitemukan').classList.toggle('d-none', visible > 0);
        });
    </script>
@endpush
