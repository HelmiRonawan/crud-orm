<?php

require_once 'orm/TransaksiORM.php';
require_once 'orm/LayananORM.php';
require_once 'helper.php';

$id = $_GET['id'];

$transaksi = TransaksiORM::findOne($id);

if(!$transaksi) {
    echo "Data tidak ditemukan.";
    return;
}
$layanan = LayananORM::findOne($transaksi->layanan_id);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>.row{margin: 0 0 20px 10px;}</style>
    <title>Transaksi Pasien</title>
</head>
<body>
    <h1>Data Pasien</h1>

    <div class="row">
        <div>No RM</div>
        <div><?= $transaksi->no_rm; ?></div>
    </div>
    <div class="row">
        <div>Nama</div>
        <div><?= $transaksi->nama; ?></div>
    </div>
    <div class="row">
        <div>No HP</div>
        <div><?= $transaksi->no_hp; ?></div>
    </div>
    <div class="row">
        <div>Keterangan</div>
        <div><?= $transaksi->keterangan; ?></div>
    </div>
    <div class="row">
        <div>Jumlah Pembayaran</div>
        <div><?= format_uang($transaksi->jumlah); ?></div>
    </div>
    <div class="row">
        <div>Jenis</div>
        <div><?= ($transaksi->status_kredit) ? 'Kredit' : 'Tunai'; ?></div>
    </div>
    <div class="row">
        <div>Layanan</div>
        <div><?= $layanan->nama; ?></div>
    </div>

    <div style="row">
        <div style="float:left; margin-right: 20px">
            <b>
                <a href="http://localhost/php/orm/form_edit.php?id=<?= $id; ?>">
                    Edit
                </a>
            </b>
        </div>
        <div style="float:left; margin-right: 20px" onclick="return confirm('Apakah yakin ingin menghapus data <?= $transaksi->nama ?>?')">
            <b>
                <a href="http://localhost/php/orm/delete.php?id=<?= $id; ?>" style="color: red">
                    Delete
                </a>
            </b>
        </div>
        <div style="float:left;">
            <b>
                <a href="http://localhost/php/orm/list_transaksi.php">
                    Kembali
                </a>
            </b>
        </div>
    </div>
</body>
</html>