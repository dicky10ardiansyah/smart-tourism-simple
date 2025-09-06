<?= $this->extend('layouts/template/apps') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header">
                <h5>Edit Destinasi</h5>
            </div>
            <div class="card-body">
                <form action="/destination/update/<?= $destination['id'] ?>" method="post" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="owner_id" value="<?= session()->get('id') ?>">

                    <!-- Nama -->
                    <div class="form-group">
                        <label for="name">Nama Destinasi</label>
                        <input
                            type="text"
                            class="form-control <?= $validation->hasError('name') ? 'is-invalid' : '' ?>"
                            name="name"
                            id="name"
                            value="<?= old('name', $destination['name']) ?>"
                            placeholder="Masukkan nama destinasi"
                            required>
                        <?php if ($validation->hasError('name')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('name') ?></div>
                        <?php endif ?>
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label for="description">Deskripsi</label>
                        <textarea
                            class="form-control <?= $validation->hasError('description') ? 'is-invalid' : '' ?>"
                            name="description"
                            id="description"
                            rows="4"
                            placeholder="Masukkan deskripsi destinasi"
                            required><?= old('description', $destination['description']) ?></textarea>
                        <?php if ($validation->hasError('description')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('description') ?></div>
                        <?php endif ?>
                    </div>

                    <!-- Lokasi -->
                    <div class="form-group">
                        <label for="location">Lokasi</label>
                        <input
                            type="text"
                            class="form-control <?= $validation->hasError('location') ? 'is-invalid' : '' ?>"
                            name="location"
                            id="location"
                            value="<?= old('location', $destination['location']) ?>"
                            placeholder="Masukkan lokasi destinasi"
                            required>
                        <?php if ($validation->hasError('location')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('location') ?></div>
                        <?php endif ?>
                    </div>

                    <div class="form-row">
                        <!-- Latitude -->
                        <div class="form-group col-md-6">
                            <label for="latitude">Latitude</label>
                            <input
                                type="text"
                                class="form-control <?= $validation->hasError('latitude') ? 'is-invalid' : '' ?>"
                                name="latitude"
                                id="latitude"
                                value="<?= old('latitude', $destination['latitude']) ?>"
                                placeholder="Masukkan latitude"
                                required>
                            <?php if ($validation->hasError('latitude')): ?>
                                <div class="invalid-feedback"><?= $validation->getError('latitude') ?></div>
                            <?php endif ?>
                        </div>

                        <!-- Longitude -->
                        <div class="form-group col-md-6">
                            <label for="longitude">Longitude</label>
                            <input
                                type="text"
                                class="form-control <?= $validation->hasError('longitude') ? 'is-invalid' : '' ?>"
                                name="longitude"
                                id="longitude"
                                value="<?= old('longitude', $destination['longitude']) ?>"
                                placeholder="Masukkan longitude"
                                required>
                            <?php if ($validation->hasError('longitude')): ?>
                                <div class="invalid-feedback"><?= $validation->getError('longitude') ?></div>
                            <?php endif ?>
                        </div>
                    </div>

                    <!-- Kategori -->
                    <div class="form-group">
                        <label for="category_id">Kategori</label>
                        <select
                            name="category_id"
                            id="category_id"
                            class="form-control <?= $validation->hasError('category_id') ? 'is-invalid' : '' ?>"
                            required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= old('category_id', $destination['category_id']) == $cat['id'] ? 'selected' : '' ?>>
                                    <?= esc($cat['name']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                        <?php if ($validation->hasError('category_id')): ?>
                            <div class="invalid-feedback"><?= $validation->getError('category_id') ?></div>
                        <?php endif ?>
                    </div>

                    <!-- Upload gambar baru -->
                    <div class="form-group">
                        <label for="images">Tambah Gambar Baru</label>
                        <input
                            type="file"
                            class="form-control-file <?= ($validation->hasError('images') || $validation->hasError('images.*')) ? 'is-invalid' : '' ?>"
                            name="images[]"
                            id="images"
                            multiple
                            accept="image/*">
                        <?php if ($validation->hasError('images')): ?>
                            <div class="invalid-feedback d-block"><?= $validation->getError('images') ?></div>
                        <?php endif ?>
                        <?php if ($validation->hasError('images.*')): ?>
                            <div class="invalid-feedback d-block"><?= $validation->getError('images.*') ?></div>
                        <?php endif ?>
                        <small class="form-text text-muted">Pilih satu atau lebih gambar untuk menambahkan ke galeri.</small>
                    </div>

                    <!-- Galeri Gambar yang Sudah Ada -->
                    <div class="form-group">
                        <label>Gambar Saat Ini:</label>
                        <div class="d-flex flex-wrap" style="gap: 1rem;">
                            <?php if (!empty($images)): ?>
                                <?php foreach ($images as $img): ?>
                                    <div class="border p-2 text-center" style="width: 150px;">
                                        <img
                                            src="<?= base_url('uploads/images/' . $img['image']) ?>"
                                            alt="Image"
                                            class="img-fluid"
                                            style="max-height: 120px; object-fit: cover;">
                                    </div>
                                <?php endforeach ?>
                            <?php else: ?>
                                <p class="text-muted">Belum ada gambar.</p>
                            <?php endif ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Update</button>
                    <a href="/destination" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>