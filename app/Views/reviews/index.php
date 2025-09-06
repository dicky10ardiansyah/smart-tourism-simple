<?= $this->extend('layouts/template/apps') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col">
        <div class="card">
            <div class="card-header d-flex align-items-center w-100">
                <h5 class="mb-0"><?= $title ?></h5>
                <div class="d-flex ml-auto">
                    <a href="/reviews/create" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Review
                    </a>
                </div>
            </div>
            <div class="card-body">
                <form method="get" class="mb-4">
                    <div class="form-row">
                        <div class="col">
                            <input type="text" name="search" value="<?= esc($search) ?>" class="form-control" placeholder="Cari Nama User / Destinasi / Komentar">
                        </div>
                        <div class="col-auto">
                            <button type="submit" class="btn btn-primary">Cari</button>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="thead-dark">
                            <tr>
                                <th>#</th>
                                <th>User</th>
                                <th>Destinasi</th>
                                <th>Rating</th>
                                <th>Komentar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($reviews)) : ?>
                                <?php $no = 1 + ($pager->getCurrentPage() - 1) * $pager->getPerPage(); ?>
                                <?php foreach ($reviews as $review) : ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= esc($review['user_name']) ?></td>
                                        <td><?= esc($review['destination_name']) ?></td>
                                        <td><?= esc($review['rating']) ?></td>
                                        <td><?= esc($review['comment']) ?></td>
                                        <td>
                                            <div class="d-flex justify-content-center">
                                                <a href="/reviews/edit/<?= $review['id'] ?>" class="btn btn-sm btn-warning mr-2">
                                                    Edit
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete(<?= $review['id'] ?>)">
                                                    Hapus
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada review ditemukan.</td>
                                </tr>
                            <?php endif ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <?= custom_pagination_with_query(
                        $pager,
                        ['search' => $search ?? ''],
                        'destination',
                        'bootstrap_full'
                    ) ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function confirmDelete(id) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: "Review tidak dapat dikembalikan!",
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
                form.action = '/reviews/delete/' + id;

                // Tambahkan CSRF token
                const csrfToken = '<?= csrf_hash() ?>';
                const csrfName = '<?= csrf_token() ?>';

                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = csrfName;
                input.value = csrfToken;
                form.appendChild(input);

                document.body.appendChild(form);
                form.submit();
            }
        });
    }
</script>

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

<?= $this->endSection() ?>