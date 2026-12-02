<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Services\MenuService;
use CodeIgniter\Exceptions\PageNotFoundException;

class MenuPageController extends BaseController
{
    // Menampilkan halaman daftar menu
    public function index()
    {
        $data = [
            'title' => 'Daftar Menu | KantinKu',
            'activeMenu' => 'menus'
        ];

        return view('admin/menus/index', $data);
    }

    // Menampilkan halaman tambah menu
    public function create()
    {
        $categoryModel = new CategoryModel();

        $data = [
            'title' => 'Tambah Menu | KantinKu',
            'activeMenu' => 'menus',
            'categories' => $categoryModel
                ->orderBy('name', 'ASC')
                ->findAll()
        ];

        return view('admin/menus/create', $data);
    }

    // Menampilkan halaman edit menu
    public function edit($id = null)
    {
        $menuService = new MenuService();

        $categoryModel = new CategoryModel();

        // Mengambil data berdasarkan ID
        $menu = $menuService->getMenuById((int) $id);

        // Memeriksa keberadaan menu
        if (!$menu) {
            throw PageNotFoundException::forPageNotFound(
                'Menu tidak ditemukan.'
            );
        }

        // Menyiapkan data halaman edit
        $data = [
            'title' => 'Edit Menu | KantinKu',
            'activeMenu' => 'menus',
            'menu' => $menu,
            'categories' => $categoryModel
                ->orderBy('name', 'ASC')
                ->findAll()
        ];

        return view('admin/menus/edit', $data);
    }
}
