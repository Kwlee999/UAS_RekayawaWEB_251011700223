@extends('layouts.app')

@section('content')
    <div class="mb-4">
        <h1 class="fw-bold mb-1">Detail Data Aplikasi Mobile</h1>
    </div>

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <div class="row">
                <div class="col-md-3 text-center mb-3 mb-md-0">
                    <img src="{{ $aplikasiMobile->gambar_url }}" alt="{{ $aplikasiMobile->nama_aplikasi }}" class="rounded border" width="180" height="180" style="object-fit: cover;">
                </div>
                <div class="col-md-9">
                    <table class="table table-borderless mb-0">
                        <tr>
                            <th style="width: 180px;">ID Aplikasi</th>
                            <td>: {{ $aplikasiMobile->id_aplikasi }}</td>
                        </tr>
                        <tr>
                            <th>Nama Aplikasi</th>
                            <td>: {{ $aplikasiMobile->nama_aplikasi }}</td>
                        </tr>
                        <tr>
                            <th>Developer</th>
                            <td>: {{ $aplikasiMobile->developer }}</td>
                        </tr>
                        <tr>
                            <th>Versi</th>
                            <td>: {{ $aplikasiMobile->versi }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>: {{ $aplikasiMobile->deskripsi }}</td>
                        </tr>
                        <tr>
                            <th>Gambar</th>
                            <td>: {{ $aplikasiMobile->gambar ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <hr>
            <a href="{{ route('aplikasi-mobile.edit', $aplikasiMobile) }}" class="btn btn-warning">
                Edit
            </a>
            <a href="{{ route('aplikasi-mobile.index') }}" class="btn btn-secondary">
                Kembali
            </a>
            <form action="{{ route('aplikasi-mobile.destroy', $aplikasiMobile) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    Hapus
                </button>
            </form>
        </div>
    </div>
@endsection
