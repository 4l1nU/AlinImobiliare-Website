<?php

function login($email, $password)
{
    global $pdo;

    $md5_password = md5($password);
    $user = $pdo->query("SELECT * FROM user WHERE email='$email' AND password='$md5_password'")->fetchObject();

    if ($user) {
        $_SESSION['user'] = $user;

        return true;
    } else {
        return false;
    }
}
