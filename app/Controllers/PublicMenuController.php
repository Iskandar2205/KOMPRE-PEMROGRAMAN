<?php

namespace App\Controllers;

class PublicMenuController extends BaseController
{
    // Menampilkan halaman beranda pelanggan
    public function index()
    {
        $data = [
            'title' => 'Beranda | KantinKu',
            'activeMenu' => 'home'
        ];

        return view('customer/home', $data);
    }

    // Menampilkan halaman daftar menu pelanggan
    public function menu()
    {
        $data = [
            'title' => 'Daftar Menu | KantinKu',
            'activeMenu' => 'menu'
        ];

        return view('customer/menu', $data);
    }
}
