<?= $this->extend('layouts/template/apps') ?>

<?= $this->section('content') ?>

<div class="container mt-5">
    <div class="card shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Daftar Subscriber</h4>
        </div>
        <div class="card-body">
            <p class="text-muted">
                Pilih bulan untuk mencetak atau mengunduh daftar subscriber dalam format PDF atau Excel.
            </p>

            <div class="row">
                <!-- Form PDF -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Cetak PDF</h5>
                            <form action="<?= base_url('print-subscribe/pdf') ?>" method="get" target="_blank">
                                <div class="form-group">
                                    <label for="month">Pilih Bulan</label>
                                    <select name="month" id="month" class="form-control" required>
                                        <option value="">-- Pilih Bulan --</option>
                                        <?php
                                        for ($m = 1; $m <= 12; $m++):
                                            $val = str_pad($m, 2, '0', STR_PAD_LEFT);
                                            $name = date('F', mktime(0, 0, 0, $m, 1));
                                            echo "<option value=\"$val\">$name</option>";
                                        endfor;
                                        ?>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block mt-3">Cetak PDF</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Form Excel -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">Export Excel</h5>
                            <form action="<?= base_url('print-subscribe/excel') ?>" method="get" target="_blank">
                                <input type="hidden" name="month" value="" id="month_excel">
                                <button type="submit" class="btn btn-success btn-block mt-4">Export Excel</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                // Sinkronkan pilihan bulan dengan form Excel
                document.getElementById('month').addEventListener('change', function() {
                    document.getElementById('month_excel').value = this.value;
                });
            </script>
        </div>
    </div>
</div>

<?= $this->endSection() ?>