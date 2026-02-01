<?php

session_start();

require_once('../config/db.php');
require_once('../config/constants.php');

if (!$_SESSION['user']) {
    throw new Exception('Nu ai acces.', 403);
}

$id = $_GET['id'];

$pdo->query("DELETE FROM apartment WHERE id='$id'");
$pdo->query("DELETE FROM apartment_gallery WHERE apartment_id='$id'");
$pdo->query("DELETE FROM bookings WHERE apartment_id='$id'");

header("refresh:0; url=" . BASE_URL . '/profile/delete-posts.php');
