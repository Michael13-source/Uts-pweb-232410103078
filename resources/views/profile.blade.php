@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <h1>Halaman Profile</h1>
    <p>Detail informasi pengguna akan ditampilkan di sini.</p>

    <div class="card">
        <div class="card-header">
            Informasi Pengguna
        </div>
        <div class="card-body">
            @if(isset($username) && $username !== 'Guest')
                <h5 class="card-title">Username Anda: <strong>{{ $username }}</strong></h5>
                <p class="card-text">Email: {{ $username }}@example.com</p>
                <p class="card-text">Status: Aktif</p>
            @else
                <p class="card-text">Silakan login terlebih dahulu untuk melihat profile.</p>
            @endif
        </div>
    </div>
@endsection