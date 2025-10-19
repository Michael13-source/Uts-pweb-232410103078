<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; // Penting: untuk mengelola Request

class PageController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function login()
    {
        return view('login');
    }

    /**
     * Memproses data login (Syarat Khusus 1).
     */
    public function handleLogin(Request $request)
    {
        // Ambil username dari input form
        $username = $request->input('username');

        // Redirect ke halaman Dashboard dengan membawa username
        // sebagai query parameter (?username=xxx)
        return redirect()->route('dashboard', ['username' => $username]);
    }

    /**
     * Menampilkan halaman dashboard.
     */
    public function dashboard(Request $request)
    {
        // Ambil username dari query parameter
        $username = $request->query('username', 'Guest'); // Default 'Guest' jika tidak ada

        // Kirim data username ke view
        return view('dashboard', ['username' => $username]);
    }

    /**
     * Menampilkan halaman profile.
     */
    public function profile(Request $request)
    {
        // Ambil username dari query parameter
        $username = $request->query('username', 'Guest');

        // Kirim data username ke view
        return view('profile', ['username' => $username]);
    }

    /**
     * Menampilkan halaman pengelolaan data (Syarat Khusus 2).
     */
    public function pengelolaan(Request $request)
    {
        // Syarat Khusus 2: List Data (contoh array data) harus berada di Controller
        $data_pengelolaan = [
            ['id' => 'P001', 'nama' => 'Buku Laravel 11', 'stok' => 20, 'harga' => 150000],
            ['id' => 'P002', 'nama' => 'Mouse Gaming', 'stok' => 50, 'harga' => 300000],
            ['id' => 'P003', 'nama' => 'Keyboard Mechanical', 'stok' => 15, 'harga' => 750000],
            ['id' => 'P004', 'nama' => 'Monitor Ultrawide', 'stok' => 5, 'harga' => 2500000],
        ];

        // Ambil username agar link di navbar tetap konsisten
        $username = $request->query('username', 'Guest');

        // Kirim data ke view
        return view('pengelolaan', [
            'list_produk' => $data_pengelolaan,
            'username' => $username // Kirim username juga untuk navbar
        ]);
    }
}