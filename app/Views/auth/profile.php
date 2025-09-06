<?= $this->extend('layouts/template/apps') ?>

<?= $this->section('content') ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">About Me</h3>
                </div>
                <!-- /.card-header -->

                <div class="card-body">
                    <strong><i class="fas fa-user mr-1"></i> Name</strong>
                    <p class="text-muted"><?= esc(session()->get('user_name')) ?></p>

                    <hr>

                    <strong><i class="fas fa-envelope mr-1"></i> Email</strong>
                    <p class="text-muted"><?= esc(session()->get('user_email')) ?></p>

                    <hr>

                    <strong><i class="fas fa-user-tag mr-1"></i> Role</strong>
                    <p class="text-muted"><?= esc(session()->get('user_role')) ?></p>

                    <hr>

                    <a href="<?= base_url('logout') ?>" class="btn btn-danger float-end">Logout</a>
                </div>
                <!-- /.card-body -->
            </div>
            <!-- /.card -->

        </div>
    </div>
</div>

<?= $this->endSection() ?>