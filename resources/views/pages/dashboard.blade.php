@extends('layouts')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard">
        <div class="dashboard-header-wrap">
            <div class="dashboard-header">
                <h1>Selamat datang, <span>{{ auth()->user()->name ?? 'Guest' }}</span>.</h1>
                <h2>{{ now()->translatedFormat('l, d F Y') }}</h2>
            </div>
            {{-- <button class="btn-header">
                <i class="bx bx-dots-horizontal-rounded"> </i>
            </button> --}}
        </div>
        <div class="dashboard-card">
            <div class="card">
                <p class="card-label">Penjualan hari ini</p>
                <div class="card-value">
                    <p>Coming Soon.</p>
                </div>
                <div class="card-status">
                </div>
            </div>
            <div class="card">
                <p class="card-label">Transaksi</p>
                <div class="card-value">
                    <p>Coming Soon.</p>
                </div>
                <div class="card-status">
                </div>
            </div>
            <div class="card">
                <p class="card-label">Stok Menipis</p>
                <div class="card-value">
                    <p>{{ $stokMenipis->count() }}</p>
                </div>
                <div class="card-status">
                    @if ($stokMenipis->count() > 0)
                        <p>Perlu restock!</p>
                    @else
                        <p>Stock aman.</p>
                    @endif
                </div>
            </div>
            <div class="card">
                <p class="card-label">Jumlah Produk Terjual</p>
                <div class="card-value">
                    <p>Coming Soon.</p>
                </div>
                <div class="card-status">
                </div>
            </div>
        </div>
        <div class="dashboard-table">
            <h1>Produk terlaris hari ini</h1>
            <div class="dashboard-table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Terjual</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-empty-dashboard">Coming Soon.</td>
                        </tr>
                        {{-- @forelse ($collection as $item)
                            <tr>
                                <td></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="table-empty">Belum ada transaksi hari ini.</td>
                            </tr>
                        @endforelse --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
