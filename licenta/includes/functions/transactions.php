<?php

function getAllApartments($is_reserved)
{
    $query = "SELECT * FROM apartment WHERE is_reserved = '$is_reserved'";

    try {
        global $pdo;
        $stmt = $pdo->query($query)->fetchAll();

        return [
            'status' => true,
            'entries' => $stmt
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function filterAllApartments($is_reserved, $sale_type, $sort_by_price) {
    $base_query = "SELECT * FROM apartment";
    $filters = array();
    $sort = '';

    if (!empty($is_reserved)) {
        $value = ($is_reserved == 'true' ? 1 : 0);
        $filters[] = "is_reserved = '$value'";
    }

    if (!empty($sale_type)) {
        $filters[] = "sale_type = '$sale_type'";
    }

    if (!empty($sort_by_price)) {
        $sort = ($sort_by_price == 'asc' ? 'ASC': 'DESC');
    }

    if (!empty($filters)) {
        $base_query .= ' WHERE ' . implode(' AND ', $filters);
    }

    if (!empty($sort)) {
        $base_query .= ' ORDER BY PRICE ' . $sort;
    }

    try {
        global $pdo;
        $stmt = $pdo->query($base_query)->fetchAll();

        return [
            'status' => true,
            'entries' => $stmt,
            'query' => $base_query,
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'query' => $base_query,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function getApartmentGallery($apartment_id)
{
    $query = "SELECT * FROM apartment_gallery WHERE apartment_id='$apartment_id'";

    try {
        global $pdo;
        $stmt = $pdo->query($query)->fetchAll();

        return [
            'status' => true,
            'entries' => $stmt
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function getUserApartments($user_id)
{
    $query = "SELECT * FROM apartment WHERE possessor_id=$user_id";

    try {
        global $pdo;
        $stmt = $pdo->query($query)->fetchAll();

        return [
            'status' => true,
            'entries' => $stmt
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function getApartmentById($id)
{
    $query = "SELECT * FROM apartment WHERE id='$id'";
    

    try {
        global $pdo;
        $stmt = $pdo->query($query)->fetchObject();
        $query_user = "SELECT id, first_name, last_name, email FROM user WHERE id='$stmt->possessor_id'";
        $possessor_user = $pdo->query($query_user)->fetchObject();

        return [
            'status' => true,
            'entry' => $stmt,
            'possessor_user' => $possessor_user
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function getBookingsForUser($user_id)
{
    $query = "SELECT bookings.id AS 'booking_id', bookings.bookee_id AS 'bookee_id', 
    scheduled_time, apartment.title AS 'apartment_title', apartment.is_reserved AS 'is_reserved',
    apartment.price AS 'price', user.first_name AS 'bookee_f_name', user.last_name AS 'bookee_l_name' 
    FROM bookings JOIN apartment ON apartment.id=bookings.apartment_id
    JOIN user ON bookings.bookee_id=user.id
    WHERE apartment.possessor_id=$user_id";

    try {
        global $pdo;
        $stmt = $pdo->query($query)->fetchAll();

        return [
            'status' => true,
            'entries' => $stmt
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function insertApartment($title, $description, $features, $price, $sale_type, $is_reserved = 0, $possessor_id, $polygon)
{
    $id = generateRandomString(32);

    $query = "INSERT INTO apartment (id, title, description, features, price, sale_type, is_reserved, possessor_id, polygon)
    VALUES ('$id', '$title', '$description', '$features', $price, '$sale_type', '$is_reserved', '$possessor_id', '$polygon')";

    try {
        global $pdo;
        $pdo->query($query);

        return [
            'status' => true,
            'message' => 'Apartament inserat cu succes.',
            'id' => $id
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function uploadPhotos($apartment_id, $photos)
{
    global $pdo;
    $target_dir = dirname(__DIR__, 2) . '/uploads/';
    $file_ary = reArrayFiles($_FILES['files']);
    foreach ($file_ary as $photo) {
        $target_file = $target_dir . basename($photo["name"]);
        $uploadOk = 1;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        if (isset($_POST["submit"])) {
            $check = getimagesize($photo["tmp_name"]);
            if ($check !== false) {
                $uploadOk = 1;
            } else {
                echo "Fisierul nu este o imagine.";
                $uploadOk = 0;
            }
        }

        if (file_exists($target_file)) {
            echo "Fisierul exista deja.";
            $uploadOk = 0;
        }

        if ($photo["size"] > 500000) {
            echo "Fisier prea mare.";
            $uploadOk = 0;
        }

        if (
            $imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg"
            && $imageFileType != "gif"
        ) {
            echo "Doar fisiere JPG, JPEG, PNG & GIF acceptate .";
            $uploadOk = 0;
        }

        if ($uploadOk == 0) {
            echo "Fisierul nu s-a incarcat.";
        } else {
            if (move_uploaded_file($photo["tmp_name"], $target_file)) {
                echo "Fișierul " . htmlspecialchars(basename($photo["name"])) . " s-a încărcat." . '<br/>';

                $name = $photo['name'];

                $pdo->query("INSERT INTO apartment_gallery (apartment_id, img) VALUES ('$apartment_id', '$name')");
            } else {
                echo "A apărut o eroare, încearcă mai târziu.";
                return [
                    'status' => false
                ];
            }
        }
    }
    return [
        'status' => true
    ];
}

function getPhotosForApartment($apartment_id)
{
    $query = "SELECT * FROM apartment_gallery WHERE apartment_id='$apartment_id'";

    global $pdo;
    $result = $pdo->query($query)->fetchAll();

    if (!$result) {
        return [
            'status' => false,
            'message' => 'Intrare negasita.'
        ];
    } else {
        return [
            'status' => true,
            'entries' => $result
        ];
    }
}

function verifyApartmentAgainstUser($user_id, $apartment_id)
{
    $query = "SELECT * FROM apartment WHERE possessor_id=$user_id AND id='$apartment_id'";

    global $pdo;
    $result = $pdo->query($query)->fetchObject();

    if (!$result) {
        return [
            'status' => false,
            'message' => 'Intrare negasita.'
        ];
    } else {
        return [
            'status' => true,
            'entry' => $result
        ];
    }
}

function generateRandomString($length = 10)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

function insertBooking($bookee_id, $apartment_id, $date_time)
{
    $query = "INSERT INTO bookings (apartment_id, bookee_id, scheduled_time) VALUES ('$apartment_id', $bookee_id, '$date_time')";
    $check_booking = "SELECT * from bookings where apartment_id = '$apartment_id' and scheduled_time = '$date_time'";

    try {
        global $pdo;
        $booking_exists = $pdo->query($check_booking)->fetchObject();

        if ($booking_exists) {
            return [
                'status' => false,
                'message' => 'Există deja o rezevare pentru această oră.'
            ];
        }

        $pdo->query($query);
        return [
            'status' => true,
            'message' => 'Confirmare rezervare.'
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function insertFeedback($apartment_id, $rating, $message, $emissioner_id)
{
    $query = "INSERT INTO feedback (apartment_id, rating, emissioner_id, message) VALUES ('$apartment_id', $rating, $emissioner_id, '$message')";
    $check_feedback = "SELECT * from feedback where apartment_id = '$apartment_id' and emissioner_id = '$emissioner_id'";

    try {
        global $pdo;
        $feedback_exists = $pdo->query($check_feedback)->fetchObject();

        if ($feedback_exists) {
            return [
                'status' => false,
                'message' => 'Ai dat deja un feedback pentru acest apartament.'
            ];
        }

        $pdo->query($query);

        return [
            'status' => true,
            'message' => 'Recenzie inserata cu succes.'
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function getFeedback($apartment_id)
{
    $query = "SELECT rating, message, first_name, last_name FROM feedback
    JOIN user ON user.id=feedback.emissioner_id WHERE apartment_id='$apartment_id'";

    try {
        global $pdo;
        $stmt = $pdo->query($query)->fetchAll();

        return [
            'status' => true,
            'entries' => $stmt
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function fetchRatingMean($apartment_id)
{
    $query = "SELECT rating FROM feedback WHERE apartment_id='$apartment_id'";

    try {
        global $pdo;
        $stmt = $pdo->query($query)->fetchAll();

        $sum = $count = 0;

        foreach ($stmt as $rating) {
            $sum += $rating['rating'];
            $count++;
        }
        if ($count) {
            return round($sum/$count, 2);
        } else {
            return 0 ;
        }

        return $sum / $count;
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function getUserOfApartment($apartment_id)
{
    $query = "SELECT first_name, last_name FROM user 
    JOIN apartment ON user.id=apartment.possessor_id
    WHERE apartment.id='$apartment_id'";

    try {
        global $pdo;
        $stmt = $pdo->query($query)->fetchObject();

        return [
            'status' => true,
            'entry' => $stmt
        ];
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function getCountUser()
{
    $query = "select count(*) from user";

    try {
        global $pdo;
        return $pdo->query($query)->fetchColumn();
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function getCountApartment()
{
    $query = "select count(*) from apartment";

    try {
        global $pdo;
        return $pdo->query($query)->fetchColumn();
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function getCountBooking()
{
    $query = "select count(*) from bookings";

    try {
        global $pdo;
        return $pdo->query($query)->fetchColumn();
    } catch (Exception $e) {
        return [
            'status' => false,
            'message' => 'A apărut o eroare, încearcă mai târziu.',
            'stackTrace' => [$e->getMessage(), $e->getCode()]
        ];
    }
}

function reArrayFiles(&$file_post) {

    $file_ary = array();
    $file_count = count($file_post['name']);
    $file_keys = array_keys($file_post);

    for ($i=0; $i<$file_count; $i++) {
        foreach ($file_keys as $key) {
            $file_ary[$i][$key] = $file_post[$key][$i];
        }
    }

    return $file_ary;
}
