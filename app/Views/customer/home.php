<?= $this->extend('layouts/public') ?>

<?= $this->section('content') ?>


<!-- HERO SECTION -->
<section class="hero-section">

    <div class="container">

        <div class="row align-items-center g-4">


            <!-- HERO TEXT -->
            <div class="col-lg-7">

                <p class="hero-label mb-3">

                    SELAMAT DATANG DI KANTINKU

                </p>

                <h1 class="hero-title mb-4">

                    Makanan Enak,<br>

                    Harga Bersahabat.

                </h1>

                <p class="hero-description mb-4">

                    Temukan berbagai pilihan makanan dan minuman
                    favorit Anda dengan mudah. Lihat informasi
                    harga dan ketersediaan menu dalam satu tempat.

                </p>

                <a href="<?= site_url('menu') ?>"
                   class="btn btn-green btn-lg px-4 py-3">

                    Lihat Daftar Menu

                    <i class="bi bi-arrow-right ms-2"></i>

                </a>

            </div>


            <!-- HERO ILLUSTRATION -->
            <div class="col-lg-5">

                <div class="hero-illustration">

                    <svg viewBox="0 0 300 300"
                         xmlns="http://www.w3.org/2000/svg"
                         role="img"
                         aria-label="Ilustrasi makanan kantin">

                        <circle cx="150" cy="150" r="145"
                                fill="#D3E7D8"/>

                        <circle cx="150" cy="150" r="115"
                                fill="#FFFFFF"
                                stroke="#BCD2C2"
                                stroke-width="3"/>

                        <circle cx="150" cy="150" r="92"
                                fill="#F0EAD9"/>

                        <!-- NASI -->
                        <ellipse cx="145" cy="160"
                                 rx="72" ry="62"
                                 fill="#C69A60"/>

                        <?php for ($i = 0; $i < 48; $i++): ?>

                            <?php
                            $angle = $i * 2.4;
                            $radius = 12 + ($i % 7) * 8;
                            $x = 145 + cos($angle) * $radius;
                            $y = 160 + sin($angle) * $radius;
                            ?>

                            <ellipse
                                cx="<?= $x ?>"
                                cy="<?= $y ?>"
                                rx="9"
                                ry="4"
                                fill="<?= $i % 2 === 0
                                    ? '#E3BB80' : '#AC7A40' ?>"
                            />

                        <?php endfor; ?>


                        <!-- SAYURAN -->
                        <ellipse cx="85" cy="112"
                                 rx="18" ry="37"
                                 transform="rotate(35 85 112)"
                                 fill="#669B55"/>

                        <ellipse cx="215" cy="182"
                                 rx="16" ry="34"
                                 transform="rotate(-45 215 182)"
                                 fill="#83AD68"/>


                        <!-- TELUR -->
                        <path
                            d="M143 65
                               C165 51 194 71 193 95
                               C213 124 170 141 143 125
                               C119 133 110 91 143 65Z"
                            fill="#FFFDF4"
                        />

                        <circle cx="159" cy="97" r="20"
                                fill="#EDB239"/>


                        <!-- TOMAT -->
                        <circle cx="96" cy="201" r="21"
                                fill="#CB5D48"/>

                        <circle cx="96" cy="201" r="14"
                                fill="#EC947D"/>

                        <circle cx="115" cy="220" r="15"
                                fill="#D36C52"/>

                    </svg>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- CATEGORY SECTION -->
<section class="section-padding">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title mb-2">

                Pilihan Menu KantinKu

            </h2>

            <p class="text-secondary mb-0">

                Temukan makanan dan minuman sesuai selera Anda.

            </p>

        </div>


        <div class="row g-4 justify-content-center">


            <!-- MAKANAN -->
            <div class="col-md-6 col-lg-5">

                <div class="category-card h-100 p-4">

                    <div class="category-icon mb-4">

                        <i class="bi bi-fork-knife"></i>

                    </div>

                    <h3 class="h4 fw-bold">

                        Makanan

                    </h3>

                    <p class="text-secondary mb-4">

                        Berbagai pilihan makanan lezat
                        untuk menemani aktivitas Anda.

                    </p>

                    <a href="<?= site_url('menu') ?>?category=Makanan"
                       class="category-link">

                        Lihat Makanan

                        <i class="bi bi-arrow-right ms-1"></i>

                    </a>

                </div>

            </div>


            <!-- MINUMAN -->
            <div class="col-md-6 col-lg-5">

                <div class="category-card h-100 p-4">

                    <div class="category-icon mb-4">

                        <i class="bi bi-cup-straw"></i>

                    </div>

                    <h3 class="h4 fw-bold">

                        Minuman

                    </h3>

                    <p class="text-secondary mb-4">

                        Nikmati pilihan minuman segar
                        dengan harga yang terjangkau.

                    </p>

                    <a href="<?= site_url('menu') ?>?category=Minuman"
                       class="category-link">

                        Lihat Minuman

                        <i class="bi bi-arrow-right ms-1"></i>

                    </a>

                </div>

            </div>

        </div>

    </div>

</section>



<!-- INFORMATION SECTION -->
<section class="section-padding bg-white">

    <div class="container">

        <div class="text-center mb-5">

            <h2 class="section-title">

                Kemudahan Menggunakan KantinKu

            </h2>

            <p class="text-secondary">

                Informasi menu kantin dalam satu tempat.

            </p>

        </div>


        <div class="row g-4">


            <div class="col-md-4">

                <div class="info-card h-100 p-4 text-center">

                    <i class="bi bi-journal-text info-icon"></i>

                    <h3 class="h6 fw-bold mt-3">

                        Informasi Menu

                    </h3>

                    <p class="text-secondary small mb-0">

                        Lihat daftar makanan dan minuman
                        beserta deskripsinya.

                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="info-card h-100 p-4 text-center">

                    <i class="bi bi-wallet2 info-icon"></i>

                    <h3 class="h6 fw-bold mt-3">

                        Informasi Harga

                    </h3>

                    <p class="text-secondary small mb-0">

                        Ketahui harga setiap menu
                        sebelum datang ke kantin.

                    </p>

                </div>

            </div>


            <div class="col-md-4">

                <div class="info-card h-100 p-4 text-center">

                    <i class="bi bi-check-circle info-icon"></i>

                    <h3 class="h6 fw-bold mt-3">

                        Status Ketersediaan

                    </h3>

                    <p class="text-secondary small mb-0">

                        Ketahui menu yang tersedia
                        maupun yang sudah habis.

                    </p>

                </div>

            </div>


        </div>

    </div>

</section>


<?= $this->endSection() ?>
