<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Memeriksa apakah kategori sudah tersedia
        $count = $this->db
            ->table('categories')
            ->countAllResults();

        // Mencegah data kategori menjadi duplikat
        if ($count > 0) {
            echo "Kategori sudah tersedia.\n";
            return;
        }

        // Data kategori awal
        $data = [
            [
                'name' => 'Makanan'
            ],
            [
                'name' => 'Minuman'
            ]
        ];

        // Memasukkan data ke database
        $this->db
            ->table('categories')
            ->insertBatch($data);

        echo "Kategori berhasil ditambahkan.\n";
    }
}
