<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    // Nama tabel database
    protected $table = 'menus';

    // Primary Key
    protected $primaryKey = 'id';

    // Menggunakan Auto Increment
    protected $useAutoIncrement = true;

    // Hasil query berbentuk array
    protected $returnType = 'array';

    // Kolom yang boleh diisi
    protected $allowedFields = [
        'category_id',
        'name',
        'description',
        'price',
        'availability'
    ];

    // Mengaktifkan timestamp otomatis
    protected $useTimestamps = true;

    protected $dateFormat = 'datetime';

    protected $createdField = 'created_at';

    protected $updatedField = 'updated_at';

    // Aturan validasi data menu
    protected $validationRules = [
        'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
        'name' => 'required|min_length[2]|max_length[150]',
        'description' => 'permit_empty|max_length[1000]',
        'price' => 'required|numeric|greater_than[0]',
        'availability' => 'required|in_list[available,sold_out]'
    ];

    // Pesan kesalahan validasi
    protected $validationMessages = [
        'category_id' => [
            'required' => 'Kategori wajib dipilih.',
            'is_not_unique' => 'Kategori tidak ditemukan.'
        ],

        'name' => [
            'required' => 'Nama menu wajib diisi.',
            'min_length' => 'Nama menu minimal 2 karakter.',
            'max_length' => 'Nama menu maksimal 150 karakter.'
        ],

        'price' => [
            'required' => 'Harga menu wajib diisi.',
            'numeric' => 'Harga harus berupa angka.',
            'greater_than' => 'Harga harus lebih dari 0.'
        ],


        'availability' => [
            'required' => 'Status ketersediaan wajib dipilih.',
            'in_list' => 'Status ketersediaan tidak valid.'
        ]
    ];

    // Mengambil seluruh menu beserta kategori
    public function getMenusWithCategory()
    {
        return $this->select(
                'menus.*, categories.name AS category_name'
            )
            ->join(
                'categories',
                'categories.id = menus.category_id'
            )
            ->orderBy('menus.id', 'DESC')
            ->findAll();
    }

    // Mengambil detail menu beserta kategori
    public function getMenuWithCategory($id)
    {
        return $this->select(
                'menus.*, categories.name AS category_name'
            )
            ->join(
                'categories',
                'categories.id = menus.category_id'
            )
            ->where('menus.id', $id)
            ->first();
    }
}
