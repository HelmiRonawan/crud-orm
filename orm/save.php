<?php

require_once (__DIR__ . '/orm/TransaksiORM.php');

$post = (object) $_POST;

$transaksi = (isset($post->id)) ? TransaksiORM::findOne($post->id) : TransaksiORM::create();

$transaksi->no_rm = $post->no_rm;
$transaksi->nama = $post->nama;
$transaksi->no_hp = $post->no_hp;
$transaksi->layanan_id = $post->layanan_id;
$transaksi->keterangan = $post->keterangan;
$transaksi->tanggal = date("Y-m-d", strtotime($post->tanggal));
$transaksi->jumlah = str_replace('.', '', $post->jumlah);
$transaksi->status_kredit = $post->status_kredit;

$transaksi->save();
echo "Saving is succesfully" . '<br>';
echo '<button><a href="http://localhost/php/orm/list_transaksi.php">Daftar Pasien</a></button>';

?>