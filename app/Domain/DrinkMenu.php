<?php

namespace App\Domain;

class DrinkMenu extends MenuItem
{
    // Menentukan jenis menu sebagai Minuman
    public function getMenuType(): string
    {
        return 'Minuman';
    }
}
