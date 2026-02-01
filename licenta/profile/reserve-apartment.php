<?php

session_start();

require_once('../config/db.php');
require_once('../config/constants.php');

if (!$_SESSION['user']) {
    throw new Exception('You do not have access to this resource.', 403);
}

$id = $_GET['id'];

$action = $_GET['r'] === 'reserve' ? 1 : 0;

$pdo->query("UPDATE apartment SET is_reserved=$action WHERE id='$id'");

header("refresh:0; url=" . BASE_URL . '/profile/view-apartment.php?id=' . $id);
