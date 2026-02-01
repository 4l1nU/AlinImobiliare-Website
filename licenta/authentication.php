<!DOCTYPE html>
<html lang="ro">

<?php
ob_start();
require_once('./config/constants.php');
require_once('./config/db.php');
require_once('./includes/functions/signup.php');
require_once('./includes/functions/login.php');
require_once('./includes/functions/mail.php');
?>

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cont</title>

    <?php require_once('./includes/bootstrap.css.php') ?>

    <style>
        .page-container {
            height: 100vh;
            padding: 15px 15px;
        }

        .image-right {
            background-image: url(https://thefallofclubs.com/backend/web/uploads/1587143334.jpg);
            background-size: cover;
            background-repeat: no-repeat;
            height: 100vh;
            float: right;
        }

        .flex-container-left {
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
    </style>
</head>

<body>
    <?php require_once('./templates/nav.php') ?>

    <div class="container-fluid mt-4 page-container wrap">
        <div class="row">
            <div class="col-md-6 flex-container-left">
                
                <ul class="nav nav-pills nav-justified mb-3" id="ex1" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link active" id="tab-login" data-mdb-toggle="pill" href="#pills-login" role="tab" aria-controls="pills-login" aria-selected="true">Intră în cont</a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link" id="tab-register" data-mdb-toggle="pill" href="#pills-register" role="tab" aria-controls="pills-register" aria-selected="false">Înregistrează-te</a>
                    </li>
                </ul>
                

                
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="pills-login" role="tabpanel" aria-labelledby="tab-login">
                        <form method="POST">
                            
                            <div class="form-outline mb-4">
                                <input type="email" id="loginName" class="form-control" name="email" />
                                <label class="form-label" for="loginName">Email</label>
                            </div>

                            
                            <div class="form-outline mb-4">
                                <input type="password" id="loginPassword" class="form-control" name="password" />
                                <label class="form-label" for="loginPassword">Parola</label>
                            </div>

                            
                            <div class="row mb-4">
                                <div class="col-md-6 d-flex justify-content-center">
                                    
                                    <div class="form-check mb-3 mb-md-0">
                                        <input class="form-check-input" type="checkbox" value="" id="loginCheck" checked />
                                        <label class="form-check-label" for="loginCheck"> Ține-mă logat </label>
                                    </div>
                                </div>

                                <div class="col-md-6 d-flex justify-content-center">
                                    
                                    <a href="#!">Ai uitat parola?</a>
                                </div>
                            </div>

                            
                            <button type="submit" class="btn btn-primary btn-block mb-4" name="login_submit">Intră în cont</button>
                        </form>
                    </div>
                    <div class="tab-pane fade" id="pills-register" role="tabpanel" aria-labelledby="tab-register">
                        <form method="POST">
                            
                            <div class="form-outline mb-4">
                                <input type="text" id="registerName" class="form-control" name="first_name" required />
                                <label class="form-label" for="registerName">Prenume</label>
                            </div>

                            
                            <div class="form-outline mb-4">
                                <input type="text" id="registerName" class="form-control" name="last_name" required />
                                <label class="form-label" for="registerName">Nume</label>
                            </div>

                            
                            <div class="form-outline mb-4">
                                <input type="email" id="registerEmail" class="form-control" name="email" required />
                                <label class="form-label" for="registerEmail">Email</label>
                            </div>

                            
                            <div class="form-outline mb-4">
                                <input type="password" id="registerPassword" class="form-control" name="password" />
                                <label class="form-label" for="registerPassword">Parolă</label>
                            </div>

                            
                            <div class="form-check d-flex justify-content-center mb-4">
                                <input class="form-check-input me-2" type="checkbox" value="" id="registerCheck" checked aria-describedby="registerCheckHelpText" />
                                <label class="form-check-label" for="registerCheck">
                                    Am citit termenii și condițiile
                                </label>
                            </div>

                            
                            <button type="submit" class="btn btn-primary btn-block mb-3" name="submit">Continuă</button>
                        </form>
                    </div>
                </div>
                

                <div class="container">
                    <?php

                    if (isset($_POST['submit'])) {
                        $signup_result = signup($_POST['first_name'], $_POST['last_name'], $_POST['email'], $_POST['password']);

                        if ($signup_result['status'] === true) {
                            echo '<h3 style="color: green">' . $signup_result['message'] . '</h3>';
                            $mail_result = send_email_confirmation($_POST['email']);
                            if ($mail_result) {
                                echo '<h3 style="color: green"> Mail trimis cu succes. </h3>';
                            } else {
                                echo '<h3 style="color: red;"> Nu s-a trimis mail e confirmare. </h3>';
                            }
                        } elseif (!$signup_result['status']) {
                            echo '<h3 style="color: red;">A apărut o eroare, încearcă mai târziu!</h3>';
                        }
                    }

                    if (isset($_POST['login_submit'])) {
                        $login_result = login($_POST['email'], $_POST['password']);

                        if ($login_result) {
                            echo '<h3 style="color: green;">Logat cu succes!</h3>';
                            header("refresh:1; url=" . BASE_URL . '/profile');
                        } else {
                            echo '<h3 style="color: red;">Date introduse invalide!</h3>';
                        }
                    }

                    ?>
                </div>
            </div>

            <div class="col-md-6 image-right"></div>
        </div>

        <div class="row">
        </div>
    </div>

    <?php
    require_once('./templates/footer.php');
    require_once('./includes/jquery.php');
    require_once('./includes/bootstrap.js.php');
    ?>
    <script>
        $(document).ready(console.log('ready'))
    </script>
</body>

</html>