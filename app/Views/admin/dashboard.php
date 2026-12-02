<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>

<?php
$totalMenus = $totalMenus ?? 0;
$totalCategories = $totalCategories ?? 0;
$availableMenus = $availableMenus ?? 0;
$soldOutMenus = $soldOutMenus ?? 0;
?>

<!-- PAGE HEADER -->
<div class="mb-4">

    <p class="small text-primary-green fw-semibold mb-2">
        RINGKASAN KANTIN
    </p>

    <h1 class="h3 fw-bold mb-1">
        Dashboard
    </h1>

    <p class="text-secondary mb-0">
        Selamat datang di sistem pengelolaan menu KantinKu.
    </p>

</div>

<!-- STATISTIC CARDS -->
<div class="row g-3">

    <!-- TOTAL MENU -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body p-4">

                <p class="text-secondary small mb-2">
                    Total Menu
                </p>

                <h2 class="display-6 fw-bold mb-2">
                    <?= number_format($totalMenus) ?>
                </h2>

                <p class="text-secondary small mb-0">
                    Seluruh menu terdaftar
                </p>

            </div>
        </div>
    </div>

    <!-- TOTAL KATEGORI -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body p-4">

                <p class="text-secondary small mb-2">
                    Total Kategori
                </p>

                <h2 class="display-6 fw-bold mb-2">
                    <?= number_format($totalCategories) ?>
                </h2>

                <p class="text-secondary small mb-0">
                    Kategori menu tersedia
                </p>

            </div>
        </div>
    </div>

    <!-- MENU TERSEDIA -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body p-4">

                <p class="text-secondary small mb-2">
                    Menu Tersedia
                </p>

                <h2 class="display-6 fw-bold text-success mb-2">
                    <?= number_format($availableMenus) ?>
                </h2>

                <p class="text-secondary small mb-0">
                    Siap ditampilkan kepada pelanggan
                </p>

            </div>
        </div>
    </div>

    <!-- MENU HABIS -->
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card stat-card h-100">
            <div class="card-body p-4">

                <p class="text-secondary small mb-2">
                    Menu Habis
                </p>

                <h2 class="display-6 fw-bold text-danger mb-2">
                    <?= number_format($soldOutMenus) ?>
                </h2>

                <p class="text-secondary small mb-0">
                    Menu tidak tersedia
                </p>

            </div>
        </div>
    </div>

</div>

<!-- WELCOME CARD -->
<div class="card stat-card mt-4">
    <div class="card-body p-4 p-md-5">

        <p class="small fw-semibold text-primary-green mb-2">
            SISTEM INFORMASI KANTIN
        </p>

        <h2 class="h4 fw-bold mb-3">
            Selamat Datang di KantinKu
        </h2>

        <p class="text-secondary mb-0">
            KantinKu merupakan sistem pengelolaan informasi menu
            kantin yang membantu administrator mengatur nama menu,
            kategori, harga, deskripsi, dan ketersediaan makanan
            maupun minuman secara terstruktur.
        </p>

    </div>
</div>

<?= $this->endSection() ?>
