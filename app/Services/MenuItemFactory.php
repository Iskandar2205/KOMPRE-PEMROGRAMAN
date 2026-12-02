<?php

namespace App\Services;

use App\Domain\FoodMenu;
use App\Domain\DrinkMenu;
use App\Domain\MenuItem;
use InvalidArgumentException;

class MenuItemFactory
{
    /**
     * Membuat objek menu berdasarkan kategori.
     */
    public function create(
        array $data,
        string $categoryName
    ): MenuItem {

        // Menentukan class berdasarkan kategori
        $menuClass = match (strtolower(trim($categoryName))) {

            'makanan' => FoodMenu::class,

            'minuman' => DrinkMenu::class,

            default => throw new InvalidArgumentException(
                'Kategori menu tidak dikenal.'
            )
        };

        // Memastikan data wajib tersedia
        if (
            !isset($data['name']) ||
            !isset($data['price'])
        ) {
            throw new InvalidArgumentException(
                'Nama dan harga menu wajib tersedia.'
            );
        }

        // Membuat objek secara otomatis
        return new $menuClass(
            (string) $data['name'],
            isset($data['description'])
                ? (string) $data['description']
                : null,
            (string) $data['price'],
            isset($data['availability'])
                ? (string) $data['availability']
                : 'available'
        );
    }
}
