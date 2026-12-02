<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    // Nama tabel database
    protected $table = 'categories';

    // Primary Key
    protected $primaryKey = 'id';

    // Menggunakan Auto Increment
    protected $useAutoIncrement = true;

    // Hasil query berbentuk array
    protected $returnType = 'array';

    // Kolom yang boleh diisi
    protected $allowedFields = [
        'name'
    ];

    // Mengaktifkan timestamp otomatis
    protected $useTimestamps = true;

    protected $dateFormat = 'datetime';

    protected $createdField = 'created_at';

    protected $updatedField = 'updated_at';

    // Validasi data kategori
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[50]'
    ];

    // Pesan kesalahan
    protected $validationMessages = [
        'name' => [
            'required' => 'Nama kategori wajib diisi.',
            'min_length' => 'Nama kategori minimal 2 karakter.',
            'max_length' => 'Nama kategori maksimal 50 karakter.'
        ]
    ];
}
