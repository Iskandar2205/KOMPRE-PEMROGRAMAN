<?php

namespace App\Controllers;

use App\Models\MenuModel;
use App\Models\CategoryModel;

class DashboardController extends BaseController
{
    public function index()
    {
        // Mengambil jumlah seluruh menu
        $totalMenus = (new MenuModel())->countAllResults();

        // Mengambil jumlah kategori
        $totalCategories = (new CategoryModel())->countAllResults();

        // Menghitung menu yang tersedia
        $availableMenus = (new MenuModel())
            ->where('availability', 'available')
            ->countAllResults();

        // Menghitung menu yang habis
        $soldOutMenus = (new MenuModel())
            ->where('availability', 'sold_out')
            ->countAllResults();

        // Mengirim data ke halaman Dashboard
        $data = [
            'title' => 'Dashboard | KantinKu',
            'totalMenus' => $totalMenus,
            'totalCategories' => $totalCategories,
            'availableMenus' => $availableMenus,
            'soldOutMenus' => $soldOutMenus
        ];

        $html = view('admin/dashboard', $data);

return view('admin/dashboard', $data);
    }
}
