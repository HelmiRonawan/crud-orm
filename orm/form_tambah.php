<?php

require_once 'orm/layananORM.php';

$list_layanan = LayananORM::findMany();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Perawatan</title>
    <script src="https://cdn.jsdelivr.net/npm/pikaday/pikaday.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/pikaday/css/pikaday.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-mask-plugin@1.14.16/dist/jquery.mask.min.js"></script>

</head>
<body>
    <h1>Silahkan isikan form data anda</h1>

    <form method="POST" action="http://localhost/php/orm/save.php" autocomplete="off">
        <label>No RM : <input type="text" name="no_rm" placeholder="000000" required></label>
        <label>Tanggal : <input type="text" name="tanggal" id="datepicker" placeholder="Tanggal Bayar" required></label>
        <label>Nama : <input type="text" name="nama" placeholder="nama lengkap" required></label>
        <label>No HP : <input type="text" name="no_hp" placeholder="0812345678910" required></label>
        <label>Keterangan: <input type="text" name="keterangan" placeholder="keterangan" required></label>
        <label>Jumlah: <input type="text" name="jumlah" placeholder="jumlah bayar" class="money" required></label>

        <div style="margin-top: 1em">
            <label><b>Layanan Gigi : </b></label>
                <span style="margin-top: 0">
                    <select name="layanan_id" required>
                        <?php foreach($list_layanan as $layanan): ?>
                            <option value="<?= $layanan->id ?>">
                                <?= $layanan->nama; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </span>
        </div>

        <div style="margin-top: 1em">
            <b>
                Status Pembayaran :
            </b>
        </div>

        <div>
            <span>
                <input type="radio" name="status_kredit" value="0" id="tunai" required>
                <label for="tunai">Tunai</label>
            </span>
            <span>
                <input type="radio" name="status_kredit" value="1" id="kredit" required>
                <label for="kredit">Kredit</label>
            </span>
        </div>

        <div style="clear:both"></div>

        <button type="submit" style="margin-top: 20px">
            Simpan
        </button>
    </form>
    <br>
    <button><a href="http://localhost/php/orm/list_transaksi.php">Kembali</a></button>
</body>

<script>
    var picker = new Pikaday({
        field: document.getElementById('datepicker'),
        format: 'YYYY-MM-DD',
        toString(date, format) {
            const day = date.getDate();
            const month = date.getMonth() + 1;
            const year = date.getFullYear();
            return `${day}-${month}-${year}`;
        },
        parse(dateString, format){
            const parts = dateString.split('/');
            const day = parseInt(parts[0], 10);
            const month = parseInt(parts[1], 10) - 1;
            const year = parseInt(parts[2], 10);
            return new Date(year, month, day);
        }
    })
</script>
<script>
    $('.money').mask('000.000.000', {
    reverse: true
    });
</script>
</html>