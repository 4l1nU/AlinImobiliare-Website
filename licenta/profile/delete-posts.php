<?php

session_start();

require_once('../config/db.php');
require_once('../config/constants.php');
require_once('../includes/functions/transactions.php');

if (!isset($_SESSION['user'])) {
    header("refresh:0; url=" . BASE_URL . '/authentication.php');
}

$user = $_SESSION['user'];

$user_apartments = getUserApartments($user->id);
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>

    <?php require_once('../includes/bootstrap.css.php') ?>
</head>

<body>
    <?php require_once("../templates/nav.php") ?>

    <div class="container mt-5 mb-5">
        <div class="jumbotron">
            <h1>Ștergere postări</h1>
            <h3><?= $user->first_name . ' ' . $user->last_name ?></h3>
        </div>

        <div class="current-apartments mt-5">
            <h2>Postările tale</h2>

            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Titlu</th>
                        <th scope="col">Preț</th>
                        <th scope="col">Rezervat</th>
                        <td scope="col">Gestionare</td>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($user_apartments['entries'] as $apartment) : ?>
                        <tr>
                            <th scope="row"><?= $apartment['id'] ?></th>
                            <td><?= $apartment['title'] ?></td>
                            <td><?= $apartment['price'] ?> EUR</td>
                            <td><?= $apartment['is_reserved'] ? 'Reserved' : 'Not Reserved' ?></td>
                            <td>
                                <a href="<?= BASE_URL ?>/profile/delete-apartment.php?id=<?= $apartment['id'] ?>">
                                    <button class="btn btn-danger">Delete</button>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <?php
    require_once('../templates/footer.php');
    require_once('../includes/bootstrap.js.php');
    ?>
</body>

</html>