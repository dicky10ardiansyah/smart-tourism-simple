<?= $this->extend('layouts/template/apps') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h5>Edit Kategori</h5>
            </div>
            <div class="card-body">
                <form action="/category/update/<?= $category['id'] ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">

                    <div class="form-group">
                        <label for="name">Nama Kategori</label>
                        <input type="text" class="form-control <?= session('validation') && session('validation')->hasError('name') ? 'is-invalid' : '' ?>" name="name" id="name" value="<?= old('name', $category['name']) ?>" required>
                        <?php if (session('validation') && session('validation')->hasError('name')) : ?>
                            <div class="invalid-feedback">
                                <?= session('validation')->getError('name') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <button type="submit" class="btn btn-success">Update</button>
                    <a href="/category" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>