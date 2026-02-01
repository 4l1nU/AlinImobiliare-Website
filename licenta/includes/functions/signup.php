<?php

function signup($first_name, $last_name, $email, $password)
{
    $first_name = filter_var($first_name, FILTER_SANITIZE_ADD_SLASHES);
    $last_name = filter_var($last_name, FILTER_SANITIZE_ADD_SLASHES);
    $email = filter_var($email, FILTER_SANITIZE_EMAIL);
    $password = filter_var($password, FILTER_SANITIZE_STRING);

    if (!$first_name || !$last_name || !$email || !$password) {
        return [
            'status' => false,
            'message' => 'Verifică câmpurile formularului.'
        ];
    }

    $md5_password = md5($password);
    $query = "INSERT INTO user (first_name, last_name, email, password) VALUES ('$first_name', '$last_name', '$email', '$md5_password')";

    try {
        global $pdo;

        $pdo->query($query);

        return [
            'status' => true,
            'message' => 'Înregistrare realizată. Poți intra în cont acum'
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'Verifică câmpurile formularului.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

