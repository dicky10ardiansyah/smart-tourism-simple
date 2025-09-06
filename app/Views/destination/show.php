<?= $this->extend('layouts/landing/apps') ?>

<?= $this->section('content') ?>
<div class="container py-5">
    <div class="card shadow-lg border-0 overflow-hidden rounded-4">
        <div class="row g-0">
            <!-- Carousel Gambar -->
            <div class="col-md-6 overflow-hidden rounded-start">
                <div id="destinationCarousel" class="carousel slide h-100" data-bs-ride="carousel">
                    <div class="carousel-inner h-100">
                        <?php foreach ($images as $index => $image) : ?>
                            <div class="carousel-item h-100 <?= $index === 0 ? 'active' : '' ?>">
                                <img src="<?= base_url('uploads/images/' . $image['image']) ?>"
                                    class="d-block w-100 h-100 object-fit-cover rounded-start"
                                    alt="Image <?= $index + 1 ?>">
                            </div>
                        <?php endforeach ?>
                    </div>

                    <?php if (count($images) > 1) : ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#destinationCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#destinationCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Informasi Destinasi -->
            <div class="col-md-6">
                <div class="card-body d-flex flex-column h-100 p-4">
                    <h3 class="card-title fw-bold"><?= esc($destination['name']) ?></h3>
                    <h6 class="text-muted mb-3"><i class="bi bi-geo-alt"></i> <?= esc($destination['location']) ?></h6>
                    <p class="card-text mb-4"><?= esc($destination['description']) ?></p>

                    <ul class="list-group list-group-flush mb-4">
                        <li class="list-group-item border-0 px-0 py-1"><strong>Latitude:</strong> <?= esc($destination['latitude']) ?></li>
                        <li class="list-group-item border-0 px-0 py-1"><strong>Longitude:</strong> <?= esc($destination['longitude']) ?></li>
                        <li class="list-group-item border-0 px-0 py-1"><strong>Kategori:</strong> <?= isset($category['name']) ? esc($category['name']) : 'Tidak tersedia' ?></li>
                    </ul>

                    <div class="mt-auto">
                        <a href="https://www.google.com/maps?q=<?= esc($destination['latitude']) ?>,<?= esc($destination['longitude']) ?>"
                            target="_blank" class="btn btn-outline-primary w-100 mb-2">
                            <i class="bi bi-map"></i> Lihat di Google Maps
                        </a>
                        <a href="/destination/landing" class="btn btn-secondary w-100">← Kembali ke Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Section: User Reviews -->
<!-- Section: User Reviews -->
<section id="reviews" class="mt-5">
    <div class="container">
        <div class="row">
            <!-- Kiri: Judul dan deskripsi -->
            <div class="col-lg-5 text-start">
                <h5 class="text-secondary">Komentar & Ulasan</h5>
                <h3 class="fs-4 fs-lg-3 fw-bold font-cursive text-capitalize text-center text-lg-start">
                    Apa kata mereka tentang destinasi ini?
                </h3>
                <p>
                    Punya cerita seru atau pengalaman menarik di sini? Yuk, bagikan pendapatmu <a href="<?= site_url('/reviews/create') ?>">di sini</a>!
                </p>
            </div>

            <!-- Spacer -->
            <div class="col-lg-1"></div>

            <!-- Kanan: Carousel review -->
            <div class="col-lg-6">
                <?php if (count($reviews) > 0) : ?>
                    <div class="pe-2 ps-3 ps-lg-0">
                        <div class="carousel slide carousel-fade position-static" id="reviewCarousel" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <?php foreach ($reviews as $index => $review) : ?>
                                    <button type="button" data-bs-target="#reviewCarousel" data-bs-slide-to="<?= $index ?>" class="<?= $index === 0 ? 'active' : '' ?>" aria-label="Review <?= $index ?>"></button>
                                <?php endforeach ?>
                            </div>

                            <div class="carousel-inner">
                                <?php foreach ($reviews as $index => $review) : ?>
                                    <?php
                                    // Avatar icon acak dari array
                                    $icons = ['person-circle', 'emoji-smile', 'emoji-heart-eyes', 'person-fill', 'people-fill'];
                                    $icon = $icons[array_rand($icons)];
                                    ?>
                                    <div class="carousel-item position-relative <?= $index === 0 ? 'active' : '' ?>">
                                        <div class="card shadow" style="border-radius:10px;">
                                            <div class="position-absolute start-0 top-0 translate-middle bg-light rounded-circle d-flex align-items-center justify-content-center shadow" style="width: 65px; height: 65px;">
                                                <i class="bi bi-<?= $icon ?> fs-3 text-primary"></i>
                                            </div>
                                            <div class="card-body p-4">
                                                <p class="fw-medium mb-3">"<?= esc($review['comment']) ?>"</p>
                                                <h5 class="text-secondary mb-1"><?= esc($review['user_name']) ?></h5>
                                                <div class="text-warning">
                                                    <?php for ($i = 1; $i <= 5; $i++) : ?>
                                                        <i class="bi <?= $i <= $review['rating'] ? 'bi-star-fill' : 'bi-star' ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="card shadow-sm position-absolute top-0 z-index--1 mb-3 w-100 h-100" style="border-radius:10px;transform:translate(25px, 25px)"> </div>
                                    </div>
                                <?php endforeach ?>
                            </div>

                            <div class="carousel-navigation d-flex flex-column flex-between-center position-absolute end-0 top-50 translate-middle-y z-index-1 me-3" style="height:60px;width:20px;">
                                <button class="carousel-control-prev position-static" type="button" data-bs-target="#reviewCarousel" data-bs-slide="prev">
                                    <img src="<?= base_url('landings/assets/img/icons/up.svg') ?>" width="16" alt="icon" />
                                </button>
                                <button class="carousel-control-next position-static" type="button" data-bs-target="#reviewCarousel" data-bs-slide="next">
                                    <img src="<?= base_url('landings/assets/img/icons/down.svg') ?>" width="16" alt="icon" />
                                </button>
                            </div>
                        </div>
                    </div>
                <?php else : ?>
                    <div class="text-center text-muted mt-4">
                        <p class="empty-message">Belum ada ulasan untuk destinasi ini.</p>
                    </div>
                <?php endif ?>
            </div>
        </div>
    </div>
</section>

<style>
    /* Gambar dengan object-fit dan transisi lembut */
    .object-fit-cover {
        object-fit: cover;
        transition: transform 0.5s ease-in-out;
    }

    .object-fit-cover:hover {
        transform: scale(1.02);
    }

    /* Tampilan teks dalam card */
    .card-text {
        font-size: 1.05rem;
        line-height: 1.6;
    }

    /* Body styling */
    body {
        padding-top: 80px;
        /* Sesuaikan dengan tinggi navbar */
        padding-bottom: 100px;
        /* Ruang untuk footer jika ada */
        background-color: #f8f9fa;
        /* Warna latar belakang netral */
    }

    /* Wrapper konten agar tetap rapi */
    .content-wrapper {
        min-height: 70vh;
        display: flex;
        justify-content: center;
        align-items: center;
        flex-direction: column;
    }

    /* Pesan kosong */
    .empty-message {
        font-size: 1.2rem;
        color: #6c757d;
    }

    /* Kartu ulasan */
    .review-card {
        border-left: 4px solid #0d6efd;
        background-color: #f8f9fa;
    }

    /* Styling carousel image (rounded dan transisi halus) */
    .carousel-inner img {
        border-radius: 0.75rem 0 0 0.75rem;
    }

    /* List item tanpa border */
    .list-group-item {
        background-color: transparent;
        border: 0;
        padding-left: 0;
        padding-right: 0;
    }

    /* Card general styling */
    .card {
        border-radius: 1rem;
    }

    /* Button carousel bulat dan modern */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        background-color: rgba(0, 0, 0, 0.5);
        border-radius: 50%;
        padding: 10px;
    }
</style>

<?= $this->endSection() ?>