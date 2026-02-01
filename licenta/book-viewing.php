<?php

session_start();

require_once('./config/db.php');
require_once('./config/constants.php');
require_once('./includes/functions/transactions.php');
require_once('./includes/functions/mail.php');

$user = null;

if (isset($_SESSION['user'])) {
    $user = $_SESSION['user'];
}

if (!isset($_GET['id']) || !getApartmentById($_GET['id'])['entry']) {
    throw new Exception('Apartment not found.', 404);
}

$apartment = getApartmentById($_GET['id'])['entry'];
$possessor = getApartmentById($_GET['id'])['possessor_user'];
?>

<!DOCTYPE html>
<html lang="ro">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vizionare</title>

    <?php require_once('./includes/bootstrap.css.php') ?>
</head>

<body>
    <?php require_once("./templates/nav.php") ?>

    <div class="container mt-5 mb-5">
        <div class="jumbotron">
            <h1>Imobil: <?= $apartment->title ?></h1>
            <h3>Proprietar: <?= $possessor->first_name . ' ' . $possessor->last_name ?></h3>
        </div>

        <div class="row  mt-5">
            <div class="current-apartments col-md-6">
                <h4>Descriere: <?= $apartment->description ?></h4>
                <h4>Caracteristici: <?= $apartment->features ?></h4>
            </div>

            <div class="col-md-6">
                <h4>Preț: <?= $apartment->price ?> EUR</h4>
                <h4>Tip anunț: <?= $apartment->sale_type ?></h4>
                <h4>Rezervat: <?= $apartment->is_reserved ? 'Da' : 'Nu' ?></h4>
            </div>
        </div>

        <?php
        if (!$auth) {
            echo '<h2 style="color: red;">Trebuie să te loghezi pentru a face o rezervare!</h2>';
        } else {
        ?>
            <form action="#" method="POST" class="mt-5">
                <h3 class="mb-3">Rezervă o vizionare</h3>
                <div class="form-floating mb-3">
                    <input type="datetime-local" class="form-control" id="floatingInput" name="date_time" required>
                    <label for="floatingInput">Data și ora rezervării</label>
                </div>

                <button type="submit" name="submit_booking" class="btn btn-success">Trimitere</button>
            </form>
        <?php } ?>

        <div class="mt-4">
            <?php
            if (isset($_POST['submit_booking'])) {
                $result = insertBooking($user->id, $_GET['id'], $_POST['date_time']);

                $message = $result['message'];
                if ($result['status']) {
                    echo '<h3 style="color: green;">Rezervare realizată cu succes!</h3>';
                    $date = str_replace("T", " ", $_POST['date_time']);
                    $email_message = "Ai o nouă rezervare în data de $date pentru apartamentul $apartment->title";
                    $mail_result = send_email_reserved($possessor->email, $email_message);
                    if ($mail_result) {
                        echo '<h3 style="color: green"> Mail trimis cu succes. </h3>';
                    } else {
                        echo '<h3 style="color: red;"> Nu s-a trimis mail e confirmare. </h3>';
                    }
                } else {
                    echo "<h3 style='color: red;'> $message </h3>";
                }
            }
            ?>
        </div>
    </div>

    <?php
    require_once('./templates/footer.php');
    require_once('./includes/bootstrap.js.php');
    ?>
</body>

</html>