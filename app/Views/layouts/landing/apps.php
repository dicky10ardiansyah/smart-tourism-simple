<!DOCTYPE html>
<html lang="en-US" dir="ltr">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">


    <!-- ===============================================-->
    <!--    Document Title-->
    <!-- ===============================================-->
    <title>Diki | <?= $title ?? 'CodeIgniter 4' ?></title>

    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url('landings') ?>/assets/img/favicons/favicon.ico">
    <link rel="manifest" href="<?= base_url('landings') ?>/assets/img/favicons/manifest.json">
    <meta name="theme-color" content="#ffffff">
    <!-- ===============================================-->
    <!--    Stylesheets-->
    <!-- ===============================================-->
    <link href="<?= base_url('landings') ?>/assets/css/theme.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>


<body>

    <!-- ===============================================-->
    <!--    Main Content-->
    <!-- ===============================================-->
    <main class="main" id="top">
        <nav class="navbar navbar-expand-lg navbar-light fixed-top py-5 d-block" data-navbar-on-scroll="data-navbar-on-scroll">
            <div class="container"><a class="navbar-brand" href="<?= site_url('/') ?>"><img src="<?= base_url('landings') ?>/assets/img/logo.svg" height="34" alt="logo" /></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation"><span class="navbar-toggler-icon"> </span></button>
                <div class="collapse navbar-collapse border-top border-lg-0 mt-4 mt-lg-0" id="navbarSupportedContent">
                    <ul class="navbar-nav ms-auto pt-2 pt-lg-0 font-base align-items-lg-center align-items-start">
                        <a class="nav-item px-3 px-xl-4" href="<?= site_url('/') ?>#service">Service</a>
                        <li class="nav-item px-3 px-xl-4"><a class="nav-link fw-medium" aria-current="page" href="<?= site_url('destination/landing') ?>">Destination</a></li>
                        <li class="nav-item px-3 px-xl-4"><a class="nav-link fw-medium" aria-current="page" href="<?= site_url('/develop') ?>">Booking</a></li>
                        <li class="nav-item px-3 px-xl-4"><a class="nav-link fw-medium" aria-current="page" href="<?= site_url('/develop') ?>">Testimonial</a></li>
                        <?php if (session()->get('isLoggedIn')): ?>
                            <!-- Jika sudah login, arahkan ke dashboard -->
                            <li class="nav-item px-3 px-xl-4">
                                <a class="nav-link fw-medium" href="<?= site_url('profile') ?>">Dashboard</a>
                            </li>
                        <?php else: ?>
                            <!-- Jika belum login, tampilkan Login dan Sign Up -->
                            <li class="nav-item px-3 px-xl-4">
                                <a class="nav-link fw-medium" href="<?= site_url('login') ?>">Login</a>
                            </li>
                            <li class="nav-item px-3 px-xl-4">
                                <a class="btn btn-outline-dark order-1 order-lg-0 fw-medium" href="<?= site_url('register') ?>">Sign Up</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>

        <?php echo $this->renderSection('content'); ?>

        <!-- ============================================-->
        <!-- <section> begin ============================-->
        <section class="pb-0 pb-lg-4">

            <div class="container">
                <div class="row">
                    <div class="col-lg-3 col-md-7 col-12 mb-4 mb-md-6 mb-lg-0 order-0">
                        <img class="mb-4" src="<?= base_url('landings') ?>/assets/img/logo.svg" width="150" alt="Bintan Travel" />
                        <p class="fs--1 text-secondary mb-0 fw-medium">
                            Jelajahi keindahan alam dan budaya Bintan, Kepulauan Riau – rencanakan liburan impianmu bersama kami!
                        </p>
                    </div>
                    <div class="col-lg-2 col-md-4 mb-4 mb-lg-0 order-lg-1 order-md-2">
                    </div>
                    <div class="col-lg-2 col-md-4 mb-4 mb-lg-0 order-lg-2 order-md-3">
                    </div>
                    <div class="col-lg-2 col-md-4 mb-4 mb-lg-0 order-lg-3 order-md-4">
                    </div>
                    <div class="col-lg-3 col-md-5 col-12 mb-4 mb-md-6 mb-lg-0 order-lg-4 order-md-1">
                        <div class="icon-group mb-4">
                            <a class="text-decoration-none icon-item shadow-social" id="facebook" href="#!"><i class="fab fa-facebook-f"> </i></a>
                            <a class="text-decoration-none icon-item shadow-social" id="instagram" href="#!"><i class="fab fa-instagram"> </i></a>
                            <a class="text-decoration-none icon-item shadow-social" id="twitter" href="#!"><i class="fab fa-twitter"> </i></a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end of .container-->

        </section>
        <!-- <section> close ============================-->
        <!-- ============================================-->


        <div class="py-5 text-center">
            <p class="mb-0 text-secondary fs--1 fw-medium">All rights reserved@diki.co </p>
        </div>
    </main>
    <!-- ===============================================-->
    <!--    End of Main Content-->
    <!-- ===============================================-->




    <!-- ===============================================-->
    <!--    JavaScripts-->
    <!-- ===============================================-->
    <script src="<?= base_url('landings') ?>/vendors/@popperjs/popper.min.js"></script>
    <script src="<?= base_url('landings') ?>/vendors/bootstrap/bootstrap.min.js"></script>
    <script src="<?= base_url('landings') ?>/vendors/is/is.min.js"></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=window.scroll"></script>
    <script src="<?= base_url('landings') ?>/vendors/fontawesome/all.min.js"></script>
    <script src="<?= base_url('landings') ?>/assets/js/theme.js"></script>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&amp;family=Volkhov:wght@700&amp;display=swap" rel="stylesheet">
</body>

</html>