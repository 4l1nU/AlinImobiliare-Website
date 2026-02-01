<?php

session_start();

require_once('../config/db.php');
require_once('../config/constants.php');
require_once('../includes/functions/transactions.php');

if (!isset($_SESSION['user'])) {
    header("refresh:0; url=" . BASE_URL . '/authentication.php');
}

if (!verifyApartmentAgainstUser($_SESSION['user']->id, $_GET['id'])) {
    throw new Exception('Nu s-a găsit acest apartament în contul tău');
}

$user = $_SESSION['user'];

$apartment = getApartmentById($_GET['id'])['entry'];
$photos = getPhotosForApartment($_GET['id'])['entries'];
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil</title>

    <?php require_once('../includes/bootstrap.css.php') ?>
    <?php require_once('../includes/leaflet.php') ?>
</head>

<body>
    <?php require_once("../templates/nav.php") ?>

    <div class="container mt-5 mb-5">
        <div class="jumbotron">
            <h1>Apartament: <?= $_GET['id'] ?></h1>
            <h3><?= $user->first_name . ' ' . $user->last_name ?></h3>
        </div>

        <div class="row mt-5">
            <div class="current-apartments col-md-12">
                <h2>Detalii apartament </h2>

                <h4>Titlu: <?= $apartment->title ?></h4>
                <h4>Descriere: <?= $apartment->description ?></h4>
                <h4>Caracteristici: <?= $apartment->features ?></h4>
                <h4>Preț: <?= $apartment->price ?> EUR</h4>
                <h4>Tip anunț: <?= $apartment->sale_type ?></h4>
                <h4>Rezervat: <?= $apartment->is_reserved ? 'Da' : 'Nu' ?></h4>

                <?php if (!$apartment->is_reserved) { ?>
                    <a href="<?= BASE_URL ?>/profile/reserve-apartment.php?r=reserve&id=<?= $_GET['id'] ?>">
                        <button class="btn btn-success">Marcare ca rezervat</button>
                    </a>
                <?php } else { ?>
                    <a href="<?= BASE_URL ?>/profile/reserve-apartment.php?r=unreserve&id=<?= $_GET['id'] ?>">
                        <button class="btn btn-danger">Marcare ca disponibil</button>
                    </a>
                <?php } ?>
            </div>

            <div id="map" style="height: 400px;"></div>

            <div class="photos col-md-12 mt-5">
                <?php foreach ($photos as $photo) : ?>
                    <img src="<?= BASE_URL . "/uploads/" . $photo['img'] ?>" style="height: 100px" />
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <?php
    require_once('../templates/footer.php');
    require_once('../includes/bootstrap.js.php');
    ?>

    <script>
        const map = L.map('map').setView([46.768322, 23.590221], 13);

        const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        const json = '<?php Print($apartment->polygon); ?>';
        L.geoJSON(JSON.parse(json)).addTo(map);
    </script>
</body>

</html>