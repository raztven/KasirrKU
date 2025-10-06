@extends('layouts.app')
@section('title', 'Halaman Pelanggan')
@section('konten')

<h3 class="mt-4 mb-3 fw-bold">
    <i class="bi bi-people-fill me-2"></i> Pelanggan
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

        {{-- Tabel --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>Alamat</th>
                        <th>No Telepon</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pelanggan as $data)
                    <tr>
                        <td>{{ $data->nama_pelanggan }}</td>
                        <td>{{ $data->alamat }}</td>
                        <td>{{ $data->no_telepon }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                {{-- Tombol Edit --}}
                                <a href="#" class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalEdit{{ $data->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="/hapus/pelanggan/{{ $data->id }}" method="post"
                                    onsubmit="return confirm('Yakin ingin hapus data ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>

                    {{-- Modal Edit --}}
                    <div class="modal fade" id="modalEdit{{ $data->id }}" tabindex="-1"
                        aria-labelledby="modalEditLabel{{ $data->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <div class="modal-content rounded-3 shadow">
                                <div class="modal-header bg-warning">
                                    <h5 class="modal-title">
                                        <i class="bi bi-pencil-square"></i> Edit Pelanggan
                                    </h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="/pelanggan/update/{{ $data->id }}" method="POST">
                                    @csrf
                                    <div class="modal-body">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nama Pelanggan</label>
                                            <input type="text" class="form-control" name="nama_pelanggan"
                                                value="{{ $data->nama_pelanggan }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Alamat</label>
                                            <textarea name="alamat" rows="3" class="form-control" required>{{ $data->alamat }}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">No. Telepon</label>
                                            <input type="text" class="form-control" name="no_telepon"
                                                value="{{ $data->no_telepon }}" required>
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
                    {{-- End Modal Edit --}}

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

{{-- Modal Tambah --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content rounded-3 shadow">
            <div class="modal-header bg-light">
                <h5 class="modal-title">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Pelanggan
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="/pelanggan/submit" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Pelanggan</label>
                        <input type="text" class="form-control" name="nama_pelanggan" placeholder="Masukkan nama pelanggan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Alamat</label>
                        <textarea name="alamat" rows="3" class="form-control" placeholder="Masukkan alamat pelanggan" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">No. Telepon</label>
                        <input type="text" class="form-control" name="no_telepon" placeholder="Masukkan nomor telepon" required>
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
{{-- End Modal Tambah --}}

@endsection