<?php

/*
========================================
SMTP MAIL FUNCTION
========================================
*/

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


/* Load PHPMailer */

require __DIR__ . '/src/Exception.php';
require __DIR__ . '/src/PHPMailer.php';
require __DIR__ . '/src/SMTP.php';



function sendEmail(
    $to_email,
    $to_name,
    $subject,
    $message_body
) {

    $mail = new PHPMailer(true);

    try {

        /* SMTP SETTINGS */

        $mail->isSMTP();

        $mail->Host =
            "smtp.gmail.com";

        $mail->SMTPAuth = true;

        $mail->Username =
            "dean.iic@college_name.edu.in";

        $mail->Password =
            "vbuf rran osmk lbtq";

        $mail->SMTPSecure = 'tls';

        $mail->Port = 587;



        /* EMAIL CONTENT */

        $mail->setFrom(
            "dean.iic@college_name.edu.in",
            "SDMS Portal"
        );

        $mail->addAddress(
            $to_email,
            $to_name
        );

        $mail->isHTML(true);

        $mail->Subject =
            $subject;

        $mail->Body =
            $message_body;



        $mail->send();

        return true;

    }

    catch (Exception $e) {

        return false;

    }

}

?>