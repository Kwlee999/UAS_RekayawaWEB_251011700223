@extends('layouts.app')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold mb-1">Data Aplikasi Mobile</h1>
            <p class="text-muted mb-0">Kelola data aplikasi mobile (CRUD) — hanya untuk pengguna yang sudah login.</p>
        </div>
        <div class="mt-3 mt-md-0">
            <a href="{{ route('aplikasi-mobile.export-pdf') }}" target="_blank" class="btn btn-danger me-2">
                Export PDF
            </a>
            <a href="{{ route('aplikasi-mobile.create') }}" class="btn btn-primary">
                Tambah Data
            </a>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table id="dataTable" class="table table-striped table-bordered align-middle w-100">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>ID Aplikasi</th>
                            <th>Gambar</th>
                            <th>Nama Aplikasi</th>
                            <th>Developer</th>
                            <th>Versi</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($aplikasiMobiles as $aplikasi)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $aplikasi->id_aplikasi }}</td>
                                <td>
                                    <img src="{{ $aplikasi->gambar_url }}" alt="{{ $aplikasi->nama_aplikasi }}" width="70" height="70" class="rounded" style="object-fit: cover;">
                                </td>
                                <td class="fw-semibold">{{ $aplikasi->nama_aplikasi }}</td>
                                <td>{{ $aplikasi->developer }}</td>
                                <td><span class="badge bg-primary">v{{ $aplikasi->versi }}</span></td>
                                <td>{{ \Illuminate\Support\Str::limit($aplikasi->deskripsi, 70) }}</td>
                                <td>
                                    <div class="d-flex gap-1">
                                        <a href="{{ route('aplikasi-mobile.show', $aplikasi) }}" class="btn btn-info btn-sm text-white" title="Detail">
                                            Detail
                                        </a>
                                        <a href="{{ route('aplikasi-mobile.edit', $aplikasi) }}" class="btn btn-warning btn-sm text-dark" title="Edit">
                                            Edit
                                        </a>
                                        <form action="{{ route('aplikasi-mobile.destroy', $aplikasi) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function () {
            $('#dataTable').DataTable({
                responsive: true,
                pageLength: 10,
                language: {
                    emptyTable: 'Tidak ada data aplikasi mobile.',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                    infoEmpty: 'Menampilkan 0 data',
                    lengthMenu: 'Tampilkan _MENU_ data',
                    search: 'Cari:',
                    paginate: {
                        previous: 'Sebelumnya',
                        next: 'Berikutnya'
                    }
                }
            });
        });
    </script>
@endpush
