<?php

require_once 'orm/TransaksiORM.php';

$id = $_GET['id'];

$transaksi = TransaksiORM::findOne($id);
$transaksi->delete();

echo "Deleted is succesfull" . '<br>';
echo '<button><a href="http://localhost/php/orm/list_transaksi.php">Daftar Pasien</a></button>';
?>