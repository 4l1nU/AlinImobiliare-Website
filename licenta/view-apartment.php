<?php

session_start();

require_once('./config/db.php');
require_once('./config/constants.php');
require_once('./includes/functions/transactions.php');

$user = null;

if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
}

if (!isset($_GET['id']) || !getApartmentById($_GET['id'])['entry']) {
    throw new Exception('Apartament negăsit.', 404);
}

$apartment = getApartmentById($_GET['id'])['entry'];
$photos = getPhotosForApartment($_GET['id'])['entries'];
$feedback = getFeedback($_GET['id'])['entries'];
$ratingMean = fetchRatingMean($_GET['id']);
$possessor = getUserOfApartment($_GET['id'])['entry'];
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagina imobil</title>

    <?php require_once('./includes/bootstrap.css.php') ?>
    <?php require_once('./includes/leaflet.php') ?>
    <style>
        .carousel-item > img {
            max-width: 55%;
            margin-left: 15%;
        }
        
        .label-details {
            
            color: gray;
            display: flex;
            align-items: center;

        }
        .content-details {
            font-weight: normal;
            line-height: 1.3;
            margin: 0;
            color: #242424;
        }
    </style>

</head>

<body>
    <?php require_once("./templates/nav.php") ?>

    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <?php
            $i = 0;
            foreach ($photos as $photo) :
            ?>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="<?= $i ?>" class="active" aria-current="<?= $i === 1 ? 'true' : 'false' ?>" aria-label="Slide 1"></button>
            <?php
                $i++;
            endforeach; ?>
        </div>
        <div class="carousel-inner">
            <?php
            $i = 0;
            foreach ($photos as $photo) :
                $i++;
            ?>
                <div class="carousel-item <?= $i === 1 ? 'active' : '' ?>">
                    <img src="<?= UPLOADS ?>/<?= $photo['img'] ?>" class="d-block w-100" alt="poză apartament ">
                </div>
            <?php endforeach; ?>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <div class="container mt-5 mb-5">
        <div class="jumbotron">
            <h1><div class="label-details">Imobil:</div><div class="content-details"> <?= $apartment->title ?></div></h1>
            <h3><div class="label-details">Proprietar:</div><div class="content-details"> <?= $possessor->first_name . ' ' . $possessor->last_name ?></div></h3>
        </div>

        <div class="row  mt-5">
            <div class="current-apartments col-md-6">
                <h4><div class="label-details">Descriere:</div><div class="content-details"> <?= $apartment->description ?></div></h4>
                <h4><div class="label-details">Caracteristici:</div><div class="content-details"> <?= $apartment->features ?></div></h4>
            </div>

            <div class="col-md-6">
                <h4><div class="label-details">Preț:</div><div class="content-details"> <?= $apartment->price ?> EUR</div></h4>
                <h4><div class="label-details">Tip anunț:</div><div class="content-details"> <?= $apartment->sale_type ?></div></h4>
                <h4><div class="label-details">Rezervat:</div><div class="content-details"> <?= $apartment->is_reserved ? 'Da' : 'Nu' ?></div></h4>
            </div>
        </div>

        <div class="mt-4">
            <?php if ($user) { ?>
                <a href="<?= BASE_URL ?>/book-viewing.php?id=<?= $_GET['id'] ?>">
                    <button class="btn btn-primary">Programează o vizionare</button>
                </a>
            <?php } else { ?>
                <a href="<?= BASE_URL ?>/authentication.php">
                    <button class="btn btn-info">Înregistreză-te pentru a programa o vizionare</button>
                </a>
            <?php } ?>
        </div>
    </div>

    <div id="map" style="height: 400px;"></div>

    <div class="container feedback">
        <div class="row pb-5">
            <p>Nota: <?= $ratingMean ?></p>

            <div class="row mb-5">
                <h2 class="page-header">Scrie propria recenzie</h2>

                <form action="#" method="POST">
                    <div class="form-outline mb-4">
                        <input type="text" id="message" class="form-control" name="message" />
                        <label class="form-label" for="message">Mesaj</label>
                    </div>

                    <h4>Selectează nota</h4>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="rating" id="inlineRadio1" value="1" />
                        <label class="form-check-label" for="inlineRadio1">1</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="rating" id="inlineRadio2" value="2" />
                        <label class="form-check-label" for="inlineRadio2">2</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="rating" id="inlineRadio2" value="3" />
                        <label class="form-check-label" for="inlineRadio2">3</label>
                    </div>

                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="radio" name="rating" id="inlineRadio2" value="4" />
                        <label class="form-check-label" for="inlineRadio2">4</label>
                    </div>

                    <div class="form-check form-check-inline mb-5">
                        <input class="form-check-input" type="radio" name="rating" id="inlineRadio2" value="5" />
                        <label class="form-check-label" for="inlineRadio2">5</label>
                    </div>

                    <?php if ($user) { ?>
                        <button type="submit" class="btn btn-primary btn-block mb-4" name="submit_entry">Trimite</button>
                    <?php } else { ?>
                        <a href="<?= BASE_URL ?>/authentication.php" class="btn btn-info btn-block mb-4" name="submit_entry">Intră în cont pentru a trimite</a>
                    <?php } ?>

                    <div class="mt-2">
                        <?php
                        if (isset($_POST['submit_entry'])) {
                            $result = insertFeedback($_GET['id'], $_POST['rating'], $_POST['message'], $user->id);

                            $message = $result['message'];
                            if ($result['status']) {
                                echo '<h3 style="color: green;">Recenzia a fost înregistrată.</h3>';
                                echo "<meta http-equiv='refresh' content='0'>";
                            } else {
                                echo "<h3 style='color: red;'> $message </h3>";
                            }
                        }
                        ?>
                    </div>
                </form>
            </div>

            <?php foreach ($feedback as $entry) : ?>
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">Recenzia lui <?= $entry['first_name'] . ' ' . $entry['last_name'] ?></h5>
                            <p class="card-text"><?= $entry['message'] ?></p>
                            <p>Nota: <?= $entry['rating'] ?></p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php
    require_once('./templates/footer.php');
    require_once('./includes/bootstrap.js.php');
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