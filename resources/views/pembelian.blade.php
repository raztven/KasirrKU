@extends('layouts.app')
@section('title', 'Halaman Penjualan ')
@section('konten')

<h3 class="mt-4 mb-3 fw-bold">
    <i class="bi bi-people-fill me-2"></i> Penjualan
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

        {{-- Tabel Pembelian --}}
        <div class="table-responsive">
            <table class="table table-bordered table-striped table-hover align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Pembelian</th>
                        <th>Total Harga</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembelian as $data)
                    <tr>
                        <td>{{ $data->nama_pelanggan }}</td>
                        <td>{{ \Carbon\Carbon::parse($data->tanggal_penjualan)->format('d-m-Y H:i') }}</td>
                        <td>Rp{{ number_format($data->total_harga, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                {{-- Tombol Detail --}}
                                <a href="/pembelian/detail/{{ $data->id }}" class="btn btn-info btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>

                                {{-- Tombol Hapus --}}
                                <form action="/pembelian/hapus/{{ $data->id }}" method="post"
                                    onsubmit="return confirm('Yakin ingin hapus data ini?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Data pembelian belum ada</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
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
                    <form id="formku" action="/pembelian/submit" method="post">
                        @csrf
                        <table class="table table-bordered">
                            <tr>
                                <td width="200">Nama Pelanggan</td>
                                <td width="1">:</td>
                                <td>
                                    <select name="id_pelanggan" class="form-control form-select" id="">
                                        <option value="" disabled>-- Pilih Pelanggan --</option>
                                        @foreach ($pelanggan as $p)
                                        <option value="{{ $p->id }}">{{ $p->nama_pelanggan }}</option>
                                        @endforeach
                                    </select>
                                </td>
                            </tr>
                            @foreach ($produk as $pr )
                            <tr>
                                <td>{{ $pr->nama_produk }} (Stock : {{ $pr->stok }})</td>
                                <td>:</td>
                                <td><input type="number" name="produk[{{ $pr->id }}]"
                                        class="form-control" max="{{ $pr->stok }}" value="0">
                                </td>
                                <td></td>
                            </tr>
                            @endforeach
                            <tr>
                                <td></td>
                                <td></td>
                                <td>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                    <button type="button" class="btn btn-danger" onclick="document.getElementById('formku').reset()">Reset</button>
                                </td>
                            </tr>
                        </table>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Modal Tambah --}}

        @endsection