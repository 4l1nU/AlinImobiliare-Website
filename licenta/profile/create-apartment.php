<?php

ob_start();
session_start();

require_once('../config/constants.php');

if (!isset($_SESSION['user'])) {
    header("refresh:0; url=" . BASE_URL . '/authentication.php');
}

require_once('../config/db.php');
require_once('../includes/functions/transactions.php');

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creare postare</title>

    <?php require_once('../includes/bootstrap.css.php') ?>
    <?php require_once('../includes/leaflet.php') ?>
    <?php require_once('../includes/jquery.php') ?>
</head>

<body>
    <?php require_once("../templates/nav.php") ?>

    <div class="container mt-5 mb-5">
        <div class="jumbotron">
            <h1>Crează postare</h1>
            <h3><?= $user->first_name . ' ' . $user->last_name ?></h3>
        </div>

        <div class="create-apartment">
            <form method="POST" action="#">
                <div class="form-outline mb-4">
                    <input type="text" id="loginName" class="form-control" name="title" required />
                    <label class="form-label" for="loginName">Titlu</label>
                </div>

                <div class="form-outline mb-4">
                    <input type="text" id="desc" class="form-control" name="description" required />
                    <label class="form-label" for="desc">Descriere</label>
                </div>

                <div class="form-outline mb-4">
                    <input type="text" id="features" class="form-control" name="features" required />
                    <label class="form-label" for="features">Caracteristici</label>
                </div>

                <div class="form-outline mb-4">
                    <input type="text" id="price" class="form-control" name="price" required />
                    <label class="form-label" for="price">Preț</label>
                </div>

                <div id="map" style="height: 400px;" class="form-outline mb-4"></div>
                <input id="polygon" type="hidden" class="form-control" name="polygon">

                <div class="form-check">
                    <input class="form-check-input" type="radio" name="sale" id="sale" value="vânzare" />
                    <label class="form-check-label" for="sale"> Vânzare </label>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="radio" name="lease" id="lease" value="închiriere" />
                    <label class="form-check-label" for="lease"> Închiriere </label>
                </div>

                
                <button type="submit" class="btn btn-primary btn-block mb-4" name="create_submit">Către pasul următor</button>
            </form>

            <div>
                <?php
                if (isset($_POST['create_submit'])) {
                    $type = null;

                    if (isset($_POST['sale'])) {
                        $type = $_POST['sale'];
                    }

                    if (isset($_POST['lease'])) {
                        $type = $_POST['lease'];
                    }

                    $result = insertApartment($_POST['title'], $_POST['description'], $_POST['features'], $_POST['price'], $type, 0, $_SESSION['user']->id, $_POST['polygon']);

                    if (!$result['status']) {
                        echo '<h3 style="color: red;">A aparut o eroare.</h3>';
                    } elseif ($result['status']) {
                        echo '<h3 style="color: green;">Postarea a fost salvată. Redirecționare către pasul următor ...</h3>';
                        header("refresh:2; url=" . BASE_URL . '/profile/upload-photos.php?id=' . $result['id']);
                    }
                }
                ?>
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

        var drawnItems = new L.FeatureGroup();
        map.addLayer(drawnItems);
        var drawControl = new L.Control.Draw({
            position: 'topright',
            draw: {
                polygon: false,
                polyline: false,
                circlemarker: false, //circlemarker type has been disabled.
                rect: {
                    shapeOptions: {
                        color: 'green'
                    },
                },
                circle: false,
                marker: false,
            },
            edit: {
                featureGroup: drawnItems
            }
        });
        map.addControl(drawControl);
        map.on('draw:created', function(e) {
            var type = e.layerType,
                layer = e.layer;
            drawnItems.addLayer(layer);
            $('#polygon').val(JSON.stringify(layer.toGeoJSON())); //saving the layer to the input field using jQuery
        });

    </script>
</body>

</html>