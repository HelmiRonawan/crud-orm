<?php
require_once(__DIR__ . '/../vendor/autoload.php');
ORM::configure('mysql:host=localhost;dbname=dental_care');
ORM::configure('username', 'root');
ORM::configure('password', '');
ORM::configure('logging', true);
?>