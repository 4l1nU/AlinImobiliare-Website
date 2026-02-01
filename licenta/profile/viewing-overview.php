<?php

session_start();

require_once('../config/db.php');
require_once('../config/constants.php');
require_once('../includes/functions/transactions.php');

if (!isset($_SESSION['user'])) {
    header("refresh:0; url=" . BASE_URL . '/authentication.php');
}

$user = $_SESSION['user'];

$bookings = getBookingsForUser($user->id)['entries'];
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
            <h1>Profilul tău</h1>
            <h3><?= $user->first_name . ' ' . $user->last_name ?></h3>
        </div>

        <div class="current-apartments mt-5">
            <h2>Vizionarile primite</h2>

            <table class="table">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Titlu</th>
                        <th scope="col">Preț</th>
                        <th scope="col">Rezervat</th>
                        <th scope="col">Cine a rezervat</th>
                        <th scope="col">Data și ora</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $i = 0;
                    foreach ($bookings as $booking) :
                        $i++;
                    ?>
                        <tr>
                            <th scope="row"><?= $i ?></th>
                            <td><?= $booking['apartment_title'] ?></td>
                            <td><?= $booking['price'] ?></td>
                            <td><?= $booking['is_reserved'] ? 'Reserved' : 'Not reserved' ?></td>
                            <td><?= $booking['bookee_f_name'] . ' ' . $booking['bookee_l_name'] ?></td>
                            <td><?= str_replace("T", " ", $booking['scheduled_time']) ?></td>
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