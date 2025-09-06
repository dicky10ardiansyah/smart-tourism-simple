<?= $this->extend('layouts/template/apps') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h5>Tambah Destinasi Baru</h5>
            </div>
            <div class="card-body">
                <form action="/destination/store" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <!-- OWNER ID (Hidden) -->
                    <input type="hidden" name="owner_id" value="<?= session()->get('id') ?>">

                    <div class="form-group">
                        <label for="name">Nama Destinasi</label>
                        <input
                            type="text"
                            class="form-control <?= session('errors.name') ? 'is-invalid' : '' ?>"
                            name="name"
                            id="name"
                            value="<?= old('name') ?>"
                            placeholder="Masukkan nama destinasi">
                        <?php if (session('errors.name')) : ?>
                            <div class="invalid-feedback"><?= session('errors.name') ?></div>
                        <?php endif ?>
                    </div>

                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea
                            class="form-control <?= session('errors.description') ? 'is-invalid' : '' ?>"
                            name="description"
                            id="description"
                            rows="4"
                            placeholder="Masukkan deskripsi destinasi"><?= old('description') ?></textarea>
                        <?php if (session('errors.description')) : ?>
                            <div class="invalid-feedback"><?= session('errors.description') ?></div>
                        <?php endif ?>
                    </div>

                    <div class="form-group">
                        <label for="location">Lokasi</label>
                        <input
                            type="text"
                            class="form-control <?= session('errors.location') ? 'is-invalid' : '' ?>"
                            name="location"
                            id="location"
                            value="<?= old('location') ?>"
                            placeholder="Masukkan lokasi destinasi">
                        <?php if (session('errors.location')) : ?>
                            <div class="invalid-feedback"><?= session('errors.location') ?></div>
                        <?php endif ?>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="latitude">Latitude</label>
                            <input
                                type="text"
                                class="form-control <?= session('errors.latitude') ? 'is-invalid' : '' ?>"
                                name="latitude"
                                id="latitude"
                                value="<?= old('latitude') ?>"
                                placeholder="Masukkan latitude">
                            <?php if (session('errors.latitude')) : ?>
                                <div class="invalid-feedback"><?= session('errors.latitude') ?></div>
                            <?php endif ?>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="longitude">Longitude</label>
                            <input
                                type="text"
                                class="form-control <?= session('errors.longitude') ? 'is-invalid' : '' ?>"
                                name="longitude"
                                id="longitude"
                                value="<?= old('longitude') ?>"
                                placeholder="Masukkan longitude">
                            <?php if (session('errors.longitude')) : ?>
                                <div class="invalid-feedback"><?= session('errors.longitude') ?></div>
                            <?php endif ?>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="category_id">Kategori</label>
                        <select
                            name="category_id"
                            id="category_id"
                            class="form-control <?= session('errors.category_id') ? 'is-invalid' : '' ?>">
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat) : ?>
                                <option value="<?= $cat['id'] ?>" <?= old('category_id') == $cat['id'] ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                        <?php if (session('errors.category_id')) : ?>
                            <div class="invalid-feedback"><?= session('errors.category_id') ?></div>
                        <?php endif ?>
                    </div>

                    <div class="form-group">
                        <label for="images">Gambar Destinasi</label>
                        <input
                            type="file"
                            class="form-control-file <?= session('errors.images') ? 'is-invalid' : '' ?>"
                            name="images[]"
                            id="images"
                            multiple
                            accept="image/*">
                        <?php if (session('errors.images')) : ?>
                            <div class="invalid-feedback d-block"><?= session('errors.images') ?></div>
                        <?php endif ?>
                        <small class="form-text text-muted">Bisa pilih lebih dari satu gambar sekaligus.</small>
                    </div>

                    <button type="submit" class="btn btn-success">Simpan</button>
                    <a href="/destination" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>