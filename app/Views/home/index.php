<?= $this->extend('layouts/landing/apps') ?>

<?= $this->section('content') ?>

<section style="padding-top: 7rem;">
    <div class="bg-holder" style="background-image:url(<?= base_url('landings') ?>/assets/img/hero/hero-bg.svg);">
    </div>
    <!--/.bg-holder-->

    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-5 col-lg-6 order-0 order-md-1 text-end">
                <img class="pt-7 pt-md-0 hero-img" src="<?= base_url('landings') ?>/assets/img/hero/hero-img.png" alt="hero-header" />
            </div>
            <div class="col-md-7 col-lg-6 text-md-start text-center py-6">
                <h4 class="fw-bold text-danger mb-3">Destinasi Terbaik di Pulau Bintan</h4>
                <h1 class="hero-title">Nikmati liburan seru di Bintan</h1>
                <p class="mb-4 fw-medium">
                    Temukan berbagai destinasi menarik di Pulau Bintan.<br class="d-none d-xl-block" />
                    Mulai dari pantai eksotis hingga tempat wisata budaya<br class="d-none d-xl-block" />
                    yang menakjubkan, semua bisa kamu eksplor di sini.
                </p>
                <div class="text-center text-md-start">
                    <a class="btn btn-primary btn-lg me-md-4 mb-3 mb-md-0 border-0 primary-btn-shadow" href="<?= base_url('destination/landing') ?>" role="button">Cari tahu lebih lanjut</a>
                    <div class="w-100 d-block d-md-none"></div>
                    <a href="#!" role="button" data-bs-toggle="modal" data-bs-target="#popupVideo">
                        <span class="btn btn-danger round-btn-lg rounded-circle me-3 danger-btn-shadow">
                            <img src="<?= base_url('landings') ?>/assets/img/hero/play.svg" width="15" alt="play" />
                        </span>
                    </a>
                    <span class="fw-medium">Tonton Video</span>
                    <div class="modal fade" id="popupVideo" tabindex="-1" aria-labelledby="popupVideo" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content">
                                <iframe width="853" height="480" src="https://www.youtube.com/embed/eaB4fYBZzeE" title="JELAJAH KEPRI - Bintan Eps.5 Treasure Bay Lagoi Bay Bintan" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pt-5 pt-md-9" id="service">
    <div class="container">
        <div class="position-absolute z-index--1 end-0 d-none d-lg-block">
            <img src="<?= base_url('landings') ?>/assets/img/category/shape.svg" style="max-width: 200px" alt="service" />
        </div>
        <div class="mb-7 text-center">
            <h2 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">
                Temukan Destinasi Terpopuler di Pulau Bintan
            </h2>
            <p class="lead text-muted">
                Jelajahi tempat-tempat ikonik dan menarik di Bintan, Kepulauan Riau, Indonesia
            </p>
        </div>
        <div class="row">
            <div class="col-lg-3 col-sm-6 mb-6">
                <div class="card service-card shadow-hover rounded-3 text-center align-items-center">
                    <div class="card-body p-xxl-5 p-4">
                        <i class="bi bi-sunset" style="font-size: 3rem; color: #f5a623;"></i>
                        <h4 class="mb-3 mt-3">Pantai Indah</h4>
                        <p class="mb-0 fw-medium">Santai di pantai pasir putih yang memukau dengan air laut yang jernih.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 mb-6">
                <div class="card service-card shadow-hover rounded-3 text-center align-items-center">
                    <div class="card-body p-xxl-5 p-4">
                        <i class="bi bi-egg-fried" style="font-size: 3rem; color: #ff6f61;"></i>
                        <h4 class="mb-3 mt-3">Kuliner Lokal</h4>
                        <p class="mb-0 fw-medium">Cicipi sajian khas Bintan yang autentik dan hidangan laut segar.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 mb-6">
                <div class="card service-card shadow-hover rounded-3 text-center align-items-center">
                    <div class="card-body p-xxl-5 p-4">
                        <i class="bi bi-bank" style="font-size: 3rem; color: #5c6bc0;"></i>
                        <h4 class="mb-3 mt-3">Warisan Budaya</h4>
                        <p class="mb-0 fw-medium">Kunjungi kuil bersejarah dan rasakan kekayaan tradisi lokal.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-sm-6 mb-6">
                <div class="card service-card shadow-hover rounded-3 text-center align-items-center">
                    <div class="card-body p-xxl-5 p-4">
                        <i class="bi bi-tree-fill" style="font-size: 3rem; color: #28a745;"></i>
                        <h4 class="mb-3 mt-3">Petualangan Alam</h4>
                        <p class="mb-0 fw-medium">Jelajahi hutan hijau, danau indah, dan keajaiban alam tersembunyi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="booking">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="mb-4 text-start">
                    <h5 class="text-secondary">Mudah dan Cepat</h5>
                    <h3 class="fs-xl-10 fs-lg-8 fs-7 fw-bold font-cursive text-capitalize">Pesan perjalanan ke Bintan dalam 3 langkah mudah</h3>
                </div>
                <div class="d-flex align-items-start mb-5">
                    <div class="bg-primary me-sm-4 me-3 p-3" style="border-radius: 13px"> <img src="<?= base_url('landings') ?>/assets/img/steps/selection.svg" width="22" alt="steps" /></div>
                    <div class="flex-1">
                        <h5 class="text-secondary fw-bold fs-0">Pilih Destinasi di Bintan</h5>
                        <p>Pilih tempat favoritmu di Bintan, Kepulauan Riau, Indonesia. <br class="d-none d-sm-block"> Nikmati keindahan pulau dan pantainya.</p>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-5">
                    <div class="bg-danger me-sm-4 me-3 p-3" style="border-radius: 13px"> <img src="<?= base_url('landings') ?>/assets/img/steps/water-sport.svg" width="22" alt="steps" /></div>
                    <div class="flex-1">
                        <h5 class="text-secondary fw-bold fs-0">Lakukan Pembayaran</h5>
                        <p>Setelah menentukan destinasi, lakukan pembayaran <br class="d-none d-sm-block"> dan siap-siap menikmati liburan seru di Bintan.</p>
                    </div>
                </div>
                <div class="d-flex align-items-start mb-5">
                    <div class="bg-info me-sm-4 me-3 p-3" style="border-radius: 13px"> <img src="<?= base_url('landings') ?>/assets/img/steps/taxi.svg" width="22" alt="steps" /></div>
                    <div class="flex-1">
                        <h5 class="text-secondary fw-bold fs-0">Tiba di Bandara pada Tanggal yang Dipilih</h5>
                        <p>Datang tepat waktu ke bandara dan nikmati perjalananmu <br class="d-none d-sm-block"> menuju keindahan Bintan, Kepulauan Riau.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-flex justify-content-center align-items-start">
                <div class="card position-relative shadow" style="max-width: 370px;">
                    <div class="position-absolute z-index--1 me-10 me-xxl-0" style="right:-160px;top:-210px;"> <img src="<?= base_url('landings') ?>/assets/img/steps/bg.png" style="max-width:550px;" alt="shape" /></div>
                </div>
            </div>
        </div>
    </div><!-- end of .container-->
</section>

<div class="position-relative pt-9 pt-lg-8 pb-6 pb-lg-8">
    <div class="container">
        <div class="row row-cols-lg-5 row-cols-md-3 row-cols-2 flex-center">
            <div class="col">
                <div class="card shadow-hover mb-4" style="border-radius:10px;">
                    <div class="card-body text-center"> <img class="img-fluid" src="<?= base_url('landings') ?>/assets/img/partner/1.png" alt="" /></div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow-hover mb-4" style="border-radius:10px;">
                    <div class="card-body text-center"> <img class="img-fluid" src="<?= base_url('landings') ?>/assets/img/partner/2.png" alt="" /></div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow-hover mb-4" style="border-radius:10px;">
                    <div class="card-body text-center"> <img class="img-fluid" src="<?= base_url('landings') ?>/assets/img/partner/3.png" alt="" /></div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow-hover mb-4" style="border-radius:10px;">
                    <div class="card-body text-center"> <img class="img-fluid" src="<?= base_url('landings') ?>/assets/img/partner/4.png" alt="" /></div>
                </div>
            </div>
            <div class="col">
                <div class="card shadow-hover mb-4" style="border-radius:10px;">
                    <div class="card-body text-center"> <img class="img-fluid" src="<?= base_url('landings') ?>/assets/img/partner/5.png" alt="" /></div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="pt-6">
    <div class="container">
        <div class="py-8 px-5 position-relative text-center" style="background-color: rgba(223, 215, 249, 0.199);border-radius: 129px 20px 20px 20px;">
            <div class="position-absolute start-100 top-0 translate-middle ms-md-n3 ms-n4 mt-3"> <img src="<?= base_url('landings') ?>/assets/img/cta/send.png" style="max-width:70px;" alt="ikon kirim" /></div>
            <div class="position-absolute end-0 top-0 z-index--1"> <img src="<?= base_url('landings') ?>/assets/img/cta/shape-bg2.png" width="264" alt="cta shape" /></div>
            <div class="position-absolute start-0 bottom-0 ms-3 z-index--1 d-none d-sm-block"> <img src="<?= base_url('landings') ?>/assets/img/cta/shape-bg1.png" style="max-width: 340px;" alt="cta shape" /></div>
            <div class="row justify-content-center">
                <div class="col-lg-8 col-md-10">
                    <h2 class="text-secondary lh-1-7 mb-7">Dapatkan info dan promo terbaru wisata Bintan</h2>
                    <?php $errors = session()->getFlashdata('error'); ?>

                    <form class="row g-3 align-items-center w-lg-75 mx-auto" action="<?= base_url('home/subscribe') ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="col-sm">
                            <div class="input-group-icon">
                                <input class="form-control form-little-squirrel-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" type="email" name="email" placeholder="Masukkan email" aria-label="email" />
                                <?php if (isset($errors['email'])) : ?>
                                    <div class="invalid-feedback">
                                        <?= $errors['email'] ?>
                                    </div>
                                <?php endif ?>
                                <img class="input-box-icon" src="<?= base_url('landings') ?>/assets/img/cta/mail.svg" width="17" alt="ikon surat" />
                            </div>
                        </div>
                        <div class="col-sm-auto">
                            <button class="btn btn-danger orange-gradient-btn fs--1" type="submit">Berlangganan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div><!-- end of .container-->
</section>

<?php if (session()->getFlashdata('success')) : ?>
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: '<?= session()->getFlashdata('success') ?>',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    </script>
<?php endif ?>

<?php if (session()->getFlashdata('error')) : ?>
    <?php
    $errors = session()->getFlashdata('error');
    $htmlError = is_array($errors) ? '<ul><li>' . implode('</li><li>', $errors) . '</li></ul>' : $errors;
    ?>
    <script>
        Swal.fire({
            toast: false,
            icon: 'error',
            title: 'Validasi Gagal',
            html: `<?= $htmlError ?>`,
            showConfirmButton: true
        });
    </script>
<?php endif ?>

<?= $this->endSection() ?>