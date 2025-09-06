<?= $this->extend('layouts/landing/apps') ?>

<?= $this->section('content') ?>
<div class="container content-wrapper">
    <h2 class="text-center mb-4"><?= esc($title) ?></h2>

    <?php if (empty($destinations)) : ?>
        <div class="text-center empty-message">
            <i class="bi bi-geo-alt-fill" style="font-size: 3rem; color: #ccc;"></i>
            <p class="mt-3">Belum ada destinasi tersedia.</p>
        </div>
    <?php else : ?>
        <div class="row justify-content-center mb-4">
            <div class="col-md-6">
                <form action="<?= base_url('/landing') ?>" method="get" class="input-group">
                    <input type="text" name="keyword" class="form-control" placeholder="Cari destinasi..." value="<?= esc($keyword) ?>">
                    <button class="btn btn-warning" type="submit">Cari</button>
                </form>
            </div>
        </div>
        <div class="row justify-content-center">
            <?php foreach ($destinations as $destination) : ?>
                <div class="col-md-6 col-lg-4 mb-4 d-flex">
                    <div class="custom-card shadow position-relative d-flex flex-column h-100 w-100">
                        <img class="card-img-top rounded-top"
                            src="<?= base_url('uploads/images/' . $destination['first_image']) ?>"
                            alt="<?= esc($destination['name']) ?>">
                        <div class="card-body px-4 pt-3 pb-4 d-flex flex-column">
                            <h5 class="fw-bold mb-2 text-dark"><?= esc($destination['name']) ?></h5>
                            <span class="text-muted small mb-3 d-block"><?= esc($destination['location']) ?></span>
                            <p class="text-muted small mb-0 flex-grow-1"><?= word_limiter(strip_tags($destination['description']), 20) ?></p>
                            <a class="stretched-link mt-3" href="<?= base_url('/destination/show/' . $destination['id']) ?>"></a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (!empty($destinations)) : ?>
                <div class="mt-3">
                    <?= custom_pagination_with_query(
                        $pager,
                        ['keyword' => $keyword ?? ''],
                        'landing',
                        'bootstrap_full'
                    ) ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif ?>
</div>

<style>
    body {
        padding-top: 80px;
        padding-bottom: 100px;
        background-color: #f8f9fa;
    }

    .content-wrapper {
        min-height: 70vh;
    }

    .empty-message {
        font-size: 1.2rem;
        color: #6c757d;
    }

    .custom-card {
        border-radius: 30px;
        overflow: hidden;
        background-color: #fff;
        transition: transform 0.2s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
    }

    .custom-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        cursor: pointer;
    }

    .custom-card:hover .card-body h5,
    .custom-card:hover .card-body span.text-muted {
        color: #fdbd0dff !important;
        transition: color 0.3s ease;
    }

    .custom-card .card-img-top {
        height: 220px;
        object-fit: cover;
        width: 100%;
    }

    .custom-card .card-body {
        background-color: #fff;
        border-radius: 0 0 30px 30px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .custom-card .card-body p {
        flex-grow: 1;
    }

    .custom-card .card-body a {
        color: inherit;
    }

    .custom-card .card-body a:hover {
        color: #fdbd0dff;
    }

    @media (max-width: 576px) {
        .custom-card {
            border-radius: 20px;
        }

        .custom-card .card-img-top {
            height: 180px;
        }
    }
</style>

<?= $this->endSection() ?>