<?php
require 'db.php';
require 'functions.php';

if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
    redirectTo("read.php");
}

$id = (int)$_GET['id'];

$stmt = $pdo->prepare("DELETE FROM transactions WHERE id = :id");
$stmt->execute([':id' => $id]);

redirectTo("read.php");
?>
