@extends('layouts.app')
@section('title', 'Halaman Produk')
@section('konten')

<h3 class="mt-4 mb-3 fw-bold">
    <i class="bi bi-box-seam me-2"></i> Produk
</h3>

<div class="card shadow-sm rounded-3 mb-4">
    <div class="card-body">
        {{-- Pesan sukses --}}
        @if (session('sukses'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('sukses') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Tombol Tambah --}}
        <div class="d-flex justify-content-end mb-3">
            <a href="#" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-circle me-1"></i> Tambah Data
            </a>
        </div>

        {{-- Tabel Produk --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produk as $data)
                    <tr>
                        <td>{{ $data->nama_produk }}</td>
                        <td>Rp {{ number_format($data->harga, 0, ',', '.') }}</td>
                        <td>{{ $data->stok }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                {{-- Tombol Edit --}}
                                <a href="#" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalEdit{{ $data->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="/hapus/produk/{{ $data->id }}" method="post"
                                    onsubmit="return confirm('Yakin ingin hapus produk ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- Modal Edit Produk --}}
                    <div class="modal fade" id="modalEdit{{ $data->id }}" tabindex="-1"
                        aria-labelledby="modalEditLabel{{ $data->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content rounded-3 shadow">
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title">
                                        <i class="bi bi-pencil-square"></i> Edit Produk
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="/produk/edit/submit/{{ $data->id }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nama Produk</label>
                                            <input type="text" class="form-control" name="nama_produk"
                                                value="{{ $data->nama_produk }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Harga</label>
                                            <input type="number" class="form-control" name="harga"
                                                value="{{ $data->harga }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Stok</label>
                                            <input type="number" class="form-control" name="stok"
                                                value="{{ $data->stok }}" required>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-danger btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-primary btn-sm fw-bold">Update</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    {{-- End Modal Edit Produk --}}

                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Data Belum Ada</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Modal Tambah Produk --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-3 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Produk
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/produk/submit" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Produk</label>
                        <input type="text" class="form-control" name="nama_produk" placeholder="Masukkan nama produk" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Harga</label>
                        <input type="number" class="form-control" name="harga" placeholder="Masukkan harga produk" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Stok</label>
                        <input type="number" class="form-control" name="stok" placeholder="Masukkan stok produk" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-danger btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i> Reset
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="bi bi-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
{{-- End Modal Tambah Produk --}}

@endsection