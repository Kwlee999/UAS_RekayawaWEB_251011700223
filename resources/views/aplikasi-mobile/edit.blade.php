@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Edit Data Aplikasi Mobile</h1>
        <p class="text-muted mb-0">ID Aplikasi: {{ $aplikasiMobile->id_aplikasi }} &mdash; {{ $aplikasiMobile->nama_aplikasi }}</p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('aplikasi-mobile.update', $aplikasiMobile) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nama_aplikasi" class="form-label">Nama Aplikasi <span class="text-danger">*</span></label>
                    <input type="text" name="nama_aplikasi" id="nama_aplikasi" value="{{ old('nama_aplikasi', $aplikasiMobile->nama_aplikasi) }}"
                           class="form-control @error('nama_aplikasi') is-invalid @enderror" placeholder="Contoh: WhatsApp Messenger" required>
                    @error('nama_aplikasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="developer" class="form-label">Developer <span class="text-danger">*</span></label>
                    <input type="text" name="developer" id="developer" value="{{ old('developer', $aplikasiMobile->developer) }}"
                           class="form-control @error('developer') is-invalid @enderror" placeholder="Contoh: Meta Platforms" required>
                    @error('developer')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="versi" class="form-label">Versi <span class="text-danger">*</span></label>
                    <input type="text" name="versi" id="versi" value="{{ old('versi', $aplikasiMobile->versi) }}"
                           class="form-control @error('versi') is-invalid @enderror" placeholder="Contoh: 2.25.1" required>
                    @error('versi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                    <textarea name="deskripsi" id="deskripsi" rows="4"
                              class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Jelaskan fungsi aplikasi..." required>{{ old('deskripsi', $aplikasiMobile->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="gambar" class="form-label">Gambar</label>
                    @if ($aplikasiMobile->gambar)
                        <div class="mb-2">
                            <img src="{{ $aplikasiMobile->gambar_url }}" alt="{{ $aplikasiMobile->nama_aplikasi }}" width="120" height="120" class="rounded border" style="object-fit: cover;">
                            <div class="form-text">Gambar saat ini. Unggah gambar baru untuk menggantinya, atau biarkan kosong.</div>
                        </div>
                    @endif
                    <input type="file" name="gambar" id="gambar" accept="image/*"
                           class="form-control @error('gambar') is-invalid @enderror">
                    <div class="form-text">Format JPG, JPEG, PNG, GIF, atau WEBP. Ukuran maksimal 2 MB.</div>
                    @error('gambar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">
                    Simpan Perubahan
                </button>
                <a href="{{ route('aplikasi-mobile.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </div>
@endsection
