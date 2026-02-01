<?php
require_once('./includes/functions/transactions.php');
function send_email($to, $subject, $message) {
    $headers = 'From: alin_florin_ungureanu_2010@yahoo.com' . "\r\n" .
        'Reply-To: alin_florin_ungureanu_2010@yahoo.com' . "\r\n" .
        'MIME-Version: 1.0' . "\r\n" .
        'Content-Type: text/html; charset=UTF-8' . "\r\n" .
        'X-Mailer: PHP/' . phpversion();

    $user_count = getCountUser();
    $booking_count = getCountBooking();
    $apartament_count = getCountApartment();
    $message = preg_replace('/utilizatori/', $user_count, $message);
    $message = preg_replace('/rezervari/', $booking_count, $message);
    $message = preg_replace('/anunturi/', $apartament_count, $message);

    return mail($to, $subject, $message, $headers);
}

function send_email_reserved($to, $message)
{
    $subject = 'Rezervare noua';

    $template = file_get_contents('mail_templates/sign_up.html');
    $template = preg_replace('/mesajul/', $message, $template);

    return send_email($to, $subject, $template);
}
function send_email_confirmation($to)
{
    $subject = 'Confirmare cont';
    $message = 'Ai reusit sa iti creezi un cont nou.';

    $template = file_get_contents('mail_templates/sign_up.html');
    $template = preg_replace('/mesajul/', $message, $template);

    return send_email($to, $subject, $template);
}
