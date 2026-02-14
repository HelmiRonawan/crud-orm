<?php
require_once (__DIR__ . '/orm/TransaksiORM.php');

$id = isset($_GET['id']) && is_numeric($_GET['id']) ? $_GET['id'] : 1;

$transaksi = TransaksiORM::findOne($id);

echo ORM::get_last_query();

var_dump($transaksi);
?>