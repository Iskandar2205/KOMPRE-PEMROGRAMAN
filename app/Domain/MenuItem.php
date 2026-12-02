<?php

namespace App\Domain;

abstract class MenuItem
{
    // Atribut private (Encapsulation)
    private string $name;

    private ?string $description;

    private string $price;

    private string $availability;

    // Constructor
    public function __construct(
        string $name,
        ?string $description,
        string $price,
        string $availability = 'available'
    ) {
        $this->setName($name);
        $this->setDescription($description);
        $this->setPrice($price);
        $this->setAvailability($availability);
    }

    // Mengatur nama menu
    public function setName(string $name): void
    {
        $name = trim($name);

        if ($name === '') {
            throw new \InvalidArgumentException(
                'Nama menu tidak boleh kosong.'
            );
        }

        $this->name = $name;
    }

    // Mengambil nama menu
    public function getName(): string
    {
        return $this->name;
    }

    // Mengatur deskripsi
    public function setDescription(?string $description): void
    {
        $this->description = $description;
    }

    // Mengambil deskripsi
    public function getDescription(): ?string
    {
        return $this->description;
    }

    // Mengatur harga
    public function setPrice(string $price): void
    {
        if (!is_numeric($price) || (float) $price <= 0) {
            throw new \InvalidArgumentException(
                'Harga harus lebih dari 0.'
            );
        }

        $this->price = $price;
    }

    // Mengambil harga
    public function getPrice(): string
    {
        return $this->price;
    }

    // Mengatur ketersediaan
    public function setAvailability(string $availability): void
    {
        if (!in_array($availability, ['available', 'sold_out'], true)) {
            throw new \InvalidArgumentException(
                'Status ketersediaan tidak valid.'
            );
        }

        $this->availability = $availability;
    }

    // Mengambil status ketersediaan
    public function getAvailability(): string
    {
        return $this->availability;
    }

    // Memeriksa apakah menu tersedia
    public function isAvailable(): bool
    {
        return $this->availability === 'available';
    }

    // Method abstrak untuk jenis menu
    abstract public function getMenuType(): string;

    // Mengubah objek menjadi array
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'availability' => $this->availability,
            'menu_type' => $this->getMenuType()
        ];
    }
}
