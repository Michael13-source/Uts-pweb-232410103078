@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @if(isset($username) && $username !== 'Guest')
        <div class="alert alert-success" role="alert">
            <h4 class="alert-heading">Selamat Datang, <strong>{{ $username }}</strong>!</h4>
            <p>Anda berhasil login ke sistem Mini Projek UTS PWEB.</p>
        </div>
    @else
         <h1>Dashboard</h1>
         <p>Selamat datang, Tamu!</p>
    @endif


    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Ini Halaman Dashboard</h5>
            <p class="card-text">
                Ini adalah konten utama dari halaman dashboard. 
                Anda bisa menavigasi ke halaman lain menggunakan navbar di atas.
            </p>
        </div>
    </div>
@endsection