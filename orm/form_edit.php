<?php
require_once 'orm/TransaksiORM.php';
require_once 'orm/LayananORM.php';

$id = $_GET['id'];

$transaksi = TransaksiORM::findOne($id);

$list_layanan = LayananORM::findMany();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pasien</title>
    <script src="https://cdn.jsdelivr.net/npm/pikaday/pikaday.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/pikaday/css/pikaday.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-mask-plugin@1.14.16/dist/jquery.mask.min.js"></script>
</head>
<body>
    Silahkan isikan form data anda
    <form method="POST" action="http://localhost/php/orm/save.php">
        <input type="hidden" name="id" value="<?= $transaksi->id ?>">
        <label>No RM : <input type="text" name="no_rm" placeholder="000000" value="<?= $transaksi->no_rm ?>"></label>
        <label>Tanggal : <input type="text" name="tanggal" id="datepicker" placeholder="Tanggal Bayar"></label>
        <label>Nama : <input type="text" name="nama" placeholder="nama lengkap" value="<?= $transaksi->nama ?>"></label>
        <label>No HP : <input type="text" name="no_hp" placeholder="0812345678910" value="<?= $transaksi->no_hp ?>"></label>
        <label>Keterangan: <input type="text" name="keterangan" placeholder="keterangan" value="<?= $transaksi->keterangan ?>"></label>
        <label>Jumlah: <input type="text" name="jumlah" placeholder="jumlah bayar" class="money" value="<?= $transaksi->jumlah ?>"></label>

        <div style="margin-top: 1em">
            <label><b>Layanan Gigi : </b></label>
                <span style="margin-top: 0">
                    <select name="layanan_id" required>
                        <?php foreach($list_layanan as $layanan): ?>
                            <option value="<?= $layanan->id ?>" <?= ($layanan->id == $transaksi->layanan_id) ? 'checked' : '' ?>>
                                <?= $layanan->nama; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </span>
        </div>

        <div style="margin-top: 1em"><b>Status Pembayaran : </b></div>

        <div style="margin-top: 0; float:left">
            <span>
                <input type="radio" name="status_kredit" value="0" id="tunai" <?=(!$transaksi->status_kredit) ? 'checked' : ''; ?>>
                <label for="tunai">Tunai</label><br>
            </span>
            <span>
                <input type="radio" name="status_kredit" value="1" id="kredit" <?=($transaksi->status_kredit) ? 'checked' : ''; ?>>
                <label for="kredit">Kredit</label><br>
            </span>
        </div>
        <div style="clear:both"></div>
        <button type="submit" style="margin-top: 20px">Simpan</button>
    </form>
    <br>
    <button><a href="http://localhost/php/orm/show_transaksi.php?id=<?= $id ?>">Kembali</a></button>
</body>

<script>
    var picker = new Pikaday({
        field: document.getElementById('datepicker'),
        format: 'D/M/YYYY',
        toString(date, format) {
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            return `${day}-${month}-${year}`;
        },
        parse(dateString, format) {
            const parts = dateString.split('/');
            const day = parseInt(parts[0], 10);
            const month = parseInt(parts[1], 10) - 1;
            const year = parseInt(parts[2], 10);
            return new Date(year, month, day);
        }
    });

    picker.setDate(new Date('<?= $transaksi->tanggal; ?>'));
</script>
<script>
    $('.money').mask('000.000.000', {
    reverse: true
    });

    console.log('Jquery Mask Plugin is working');
</script>

</html>