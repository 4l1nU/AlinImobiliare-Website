<?php

ob_start();
session_start();

require_once('../config/db.php');
require_once('../config/constants.php');
require_once('../includes/functions/transactions.php');

if (!isset($_SESSION['user'])) {
    header("refresh:0; url=" . BASE_URL . '/authentication.php');
}

if (!verifyApartmentAgainstUser($_SESSION['user']->id, $_GET['id'])) {
    throw new Exception('Nu am găsit acest apartament în contul tău ');
}
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Încărcare poze</title>
    <?php require_once('../includes/bootstrap.css.php') ?>
</head>

<body>
    <?php require_once("../templates/nav.php") ?>

    <div class="container mt-5 mb-5" style="height: 40vh;">
        <div class="jumbotron">
            <h3>Încarcă poze</h3>
        </div>

        <form method="POST" action="#" enctype="multipart/form-data">
            <label for="formFileMultiple" class="form-label">Exemplu de mai multe fisiere</label>
            <input class="form-control" type="file" id="formFileMultiple" name="files[]" multiple />

            <button class="btn btn-success mt-4" type="submit" name="photos_submit">Încarcă & Finalizează</button>
        </form>

        <div>
            <?php
            if (isset($_POST['photos_submit'])) {
                if (uploadPhotos($_GET['id'], $_FILES)['status']) {
                    echo '<h3 style="color: green;">Imagini salvate. Redirecționare...</h3>';
                    header("refresh:1; url=" . BASE_URL . '/profile');
                } else {
                    echo '<h3 style="color: red;">A apărut o eroare, încearcă mai târziu!</h3>';
                }
            }
            ?>
        </div>
    </div>

    <?php
    require_once('../templates/footer.php');
    require_once('../includes/bootstrap.js.php');
    ?>
</body>

</html>