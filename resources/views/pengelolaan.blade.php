@extends('layouts.app')

@section('title', 'Pengelolaan Data')

@section('content')
    <h1>Pengelolaan Data Produk</h1>
    <p>Berikut adalah daftar data yang diambil dari controller.</p>

    <div class="card shadow-sm">
        <div class="card-header">
            Daftar Produk
        </div>
        <div class="card-body">
            <table class="table table-hover table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID Produk</th>
                        <th>Nama Produk</th>
                        <th>Stok</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($list_produk as $produk)
                        <tr>
                            <td>{{ $produk['id'] }}</td>
                            <td>{{ $produk['nama'] }}</td>
                            <td>{{ $produk['stok'] }} unit</td>
                            <td>Rp {{ number_format($produk['harga'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">
                                Tidak ada data untuk ditampilkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection