<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title><?= esc($title) ?></title>
    <link rel="icon" href="<?= base_url('landings') ?>/assets/img/favicons/favicon.ico" type="image/x-icon">
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .kop-surat {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }

        .kop-surat img {
            width: 70px;
        }

        .kop-surat .kolom {
            display: table-cell;
            vertical-align: middle;
            text-align: center;
        }

        .kop-surat .kolom-kiri {
            width: 70px;
            text-align: left;
        }

        .kop-surat .kolom-tengah {
            font-size: 16px;
            font-weight: bold;
        }

        .kop-surat .kolom-kanan {
            width: 70px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11px;
        }

        table,
        th,
        td {
            border: 1px solid #333;
            padding: 6px;
        }

        th {
            background-color: #eee;
        }
    </style>
</head>

<body>

    <div class="kop-surat">
        <div class="kolom kolom-kiri">
            <img src="<?= $base64Logo ?>" alt="Logo" style="width: 70px;">
        </div>
        <div class="kolom kolom-tengah">
            <?= esc($title) ?><br>
            PT. Diki Travel Bintan<br>
        </div>
        <div class="kolom kolom-kanan">
            <!-- Kosong / bisa isi QR / barcode -->
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Email</th>
                <th>Tanggal Subscribe</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($subscribes)) : ?>
                <tr>
                    <td colspan="3" style="text-align:center;">Tidak ada data.</td>
                </tr>
            <?php else : ?>
                <?php $no = 1; ?>
                <?php foreach ($subscribes as $row) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= esc($row['email']) ?></td>
                        <td><?= date('d-m-Y H:i', strtotime($row['created_at'])) ?></td>
                    </tr>
                <?php endforeach ?>
            <?php endif ?>
        </tbody>
    </table>

</body>

</html>