<?php

namespace App\Domain;

class FoodMenu extends MenuItem
{
    // Menentukan jenis menu sebagai Makanan
    public function getMenuType(): string
    {
        return 'Makanan';
    }
}
