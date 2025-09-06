<?= $this->extend('layouts/template/apps') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-header d-flex align-items-center w-100">
                <h5 class="mb-0">Daftar Destinasi</h5>
                <a href="/destination/create" class="btn btn-primary ml-auto">
                    <i class="fas fa-plus"></i> Tambah Destinasi
                </a>
            </div>

            <div class="card-body">
                <form action="<?= base_url('destination') ?>" method="get" class="form-inline mb-3">
                    <input type="text" name="keyword" class="form-control mr-2" placeholder="Cari destinasi..." value="<?= esc($keyword ?? '') ?>">
                    <button type="submit" class="btn btn-outline-primary">Cari</button>
                </form>

                <div class="table-responsive">
                    <?php
                    $imageModel = new \App\Models\ImageModel();
                    ?>

                    <table class="table table-bordered table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>Gambar</th>
                                <th>Nama</th>
                                <th>Lokasi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($destinations)) : ?>
                                <?php
                                $no = 1 + (5 * ($pager->getCurrentPage('destination') - 1));
                                foreach ($destinations as $destination) :
                                    // Ambil semua gambar untuk destinasi ini
                                    $images = $imageModel->where('destination_id', $destination['id'])->findAll();
                                ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <?php if (!empty($images)) : ?>
                                                <div class="d-flex flex-wrap" style="gap: 5px;">
                                                    <?php foreach ($images as $img) : ?>
                                                        <img src="<?= base_url('uploads/images/' . $img['image']) ?>" alt="Gambar" style="width: 60px; height: auto; border-radius: 4px;">
                                                    <?php endforeach ?>
                                                </div>
                                            <?php else : ?>
                                                <span class="text-muted">Tidak ada gambar</span>
                                            <?php endif ?>
                                        </td>
                                        <td><?= esc($destination['name']) ?></td>
                                        <td><?= esc($destination['location']) ?></td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="/destination/edit/<?= $destination['id'] ?>" class="btn btn-sm btn-warning mr-2">Edit</a>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $destination['id'] ?>)">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada destinasi ditemukan.</td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <?= custom_pagination_with_query(
                        $pager,
                        ['keyword' => $keyword ?? ''],
                        'destination',
                        'bootstrap_full'
                    ) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SweetAlert2 for delete confirmation -->
<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Data destinasi tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                const form = document.createElement('form');
                form.method = 'post';
                form.action = '/destination/delete/' + id;

                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '<?= csrf_token() ?>';
                csrf.value = '<?= csrf_hash() ?>';

                form.appendChild(csrf);
                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>

<!-- SweetAlert2 for flash success -->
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

<!-- SweetAlert2 for flash error -->
<?php if (session()->getFlashdata('error')) : ?>
    <script>
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: '<?= session()->getFlashdata('error') ?>',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
        });
    </script>
<?php endif ?>

<?= $this->endSection() ?>