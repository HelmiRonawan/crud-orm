<?php
require_once (__DIR__ . '/orm/TransaksiORM.php');
require_once (__DIR__ . '/orm/LayananORM.php');
require_once 'helper.php';

$search = isset($_GET['q']) ? $_GET['q'] : '';

if (!empty($search)) {
    $list = TransaksiORM::where_any_is([
        ['nama' => "%$search%"],
        ['no_rm' => "%$search%"]
    ], 'LIKE')->find_many();
} else {
    $list = TransaksiORM::findMany();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Transaksi</title>
   <style>
        table,
        th,
        td {
            border: 1px solid #b8b8b8;
            padding: 4px 10px;
            }
        table {
            border-collapse: collapse;
            }
    </style>
</head>
<body>
    <h1>Daftar Pasien</h1>

    <span><a href="http://localhost/php/orm/form_tambah.php">[+] Tambah Data</a></span>
    <br><br>

    <div class="search-box">
        <form action="" method="GET">
            <input type="text" name="q" placeholder="Cari Nama / No RM..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Cari Data</button>
            <?php if($search): ?> 
                <a href="http://localhost/php/orm/list_transaksi.php" style="margin-left:10px;">[Reset]</a> 
            <?php endif; ?>
        </form>
    </div>

    <table>
        <tr style="background-color: #fffcf5">
            <td>No</td>
            <td>No RM</td>
            <td>Nama</td>
            <td>No HP</td>
            <td>Keterangan</td>
            <td>Jumlah</td>
            <td>Jenis</td>
            <td>Layanan</td>
            <td>Action</td>
        </tr>
        <?php foreach($list as $key => $transaksi): ?>
            <tr>
                <td><?= $key + 1; ?></td>
                <td><?= $transaksi->no_rm; ?></td>
                <td><?= $transaksi->nama; ?></td>
                <td><?= $transaksi->no_hp; ?></td>
                <td><?= $transaksi->keterangan; ?></td>
                <td><?= format_rupiah($transaksi->jumlah); ?></td>
                <td><?= ($transaksi->status_kredit) ? 'Kredit' : 'Tunai' ?></td>

                <?php
                $layanan = LayananORM::findOne($transaksi->layanan_id);
                ?>

                <td>
                    <?= ($layanan) ? $layanan->nama : '<span style="color: #dbdbdb">Tidak terisi</span>'; ?>
                </td>
                <td><a href="http://localhost/php/orm/show_transaksi.php?id=<?= $transaksi->id; ?>">Detail</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>