@extends('layouts.app')
@section('title', 'Halaman Dashboard')

@section('konten')
<h1 class="mt-4 fw-bold text-dark">Dashboard</h1>
<ol class="breadcrumb mb-4 bg-light p-2 rounded shadow-sm">
    <li class="breadcrumb-item active">Dashboard</li>
</ol>

<div class="row">
    <!-- Total Pelanggan -->
    <div class="col-xl-3 col-md-6">
        <div class="card text-white bg-primary mb-4 shadow-sm hover-shadow">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-0">{{ $totalPelanggan }}</h5>
                    <small>Total Pelanggan</small>
                </div>
                <i class="fas fa-users fa-2x opacity-75"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link fw-bold" href="#">View Details</a>
                <i class="fas fa-angle-right"></i>
            </div>
        </div>
    </div>

    <!-- Total Produk -->
    <div class="col-xl-3 col-md-6">
        <div class="card text-white bg-warning mb-4 shadow-sm hover-shadow">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-0">{{ $totalProduk }}</h5>
                    <small>Total Produk</small>
                </div>
                <i class="fas fa-box-open fa-2x opacity-75"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link fw-bold" href="#">View Details</a>
                <i class="fas fa-angle-right"></i>
            </div>
        </div>
    </div>

    <!-- Total Penjualan -->
    <div class="col-xl-3 col-md-6">
        <div class="card text-white bg-success mb-4 shadow-sm hover-shadow">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-0">{{ $totalPenjualan }}</h5>
                    <small>Total Penjualan</small>
                </div>
                <i class="fas fa-shopping-cart fa-2x opacity-75"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link fw-bold" href="#">View Details</a>
                <i class="fas fa-angle-right"></i>
            </div>
        </div>
    </div>

    <!-- Total User -->
    <div class="col-xl-3 col-md-6">
        <div class="card text-white bg-danger mb-4 shadow-sm hover-shadow">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="mb-0">{{ $totalUser }}</h5>
                    <small>Total User</small>
                </div>
                <i class="fas fa-user-shield fa-2x opacity-75"></i>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <a class="small text-white stretched-link fw-bold" href="#">View Details</a>
                <i class="fas fa-angle-right"></i>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .hover-shadow:hover {
        transform: translateY(-3px);
        transition: 0.3s;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15) !important;
    }
</style>
@endpush