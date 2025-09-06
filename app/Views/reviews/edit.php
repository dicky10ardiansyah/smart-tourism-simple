<?= $this->extend('layouts/template/apps') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-md-6 offset-md-3">
        <div class="card">
            <div class="card-header">
                <h5>Edit Review</h5>
            </div>
            <div class="card-body">
                <form action="/reviews/update/<?= $review['id'] ?>" method="post">
                    <?= csrf_field() ?>

                    <!-- Destination -->
                    <div class="form-group">
                        <label for="destination_id">Destinasi</label>
                        <select name="destination_id" id="destination_id" class="form-control <?= session('validation') && session('validation')->hasError('destination_id') ? 'is-invalid' : '' ?>" required>
                            <option value="">-- Pilih Destinasi --</option>
                            <?php foreach ($destinations as $destination): ?>
                                <option value="<?= $destination['id'] ?>" <?= old('destination_id', $review['destination_id']) == $destination['id'] ? 'selected' : '' ?>>
                                    <?= esc($destination['name']) ?>
                                </option>
                            <?php endforeach ?>
                        </select>
                        <?php if (session('validation') && session('validation')->hasError('destination_id')) : ?>
                            <div class="invalid-feedback">
                                <?= session('validation')->getError('destination_id') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Rating -->
                    <div class="form-group">
                        <label for="rating">Rating (1-5)</label>
                        <input type="number" name="rating" id="rating" class="form-control <?= session('validation') && session('validation')->hasError('rating') ? 'is-invalid' : '' ?>" value="<?= old('rating', $review['rating']) ?>" min="1" max="5" required>
                        <?php if (session('validation') && session('validation')->hasError('rating')) : ?>
                            <div class="invalid-feedback">
                                <?= session('validation')->getError('rating') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Comment -->
                    <div class="form-group">
                        <label for="comment">Komentar</label>
                        <textarea name="comment" id="comment" rows="4" class="form-control <?= session('validation') && session('validation')->hasError('comment') ? 'is-invalid' : '' ?>" required><?= old('comment', $review['comment']) ?></textarea>
                        <?php if (session('validation') && session('validation')->hasError('comment')) : ?>
                            <div class="invalid-feedback">
                                <?= session('validation')->getError('comment') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Buttons -->
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                    <a href="/reviews/admin" class="btn btn-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>