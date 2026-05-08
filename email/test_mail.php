<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once "send_mail.php";


$to_email =
"amaradhanushkumar@gmail.com";

$to_name =
"Test User";

$subject =
"SMTP Test Mail";

$message_body = "

<h3>SMTP Test Successful</h3>

<p>Your SDMS email system is working.</p>

";


if (

sendEmail(

$to_email,
$to_name,
$subject,
$message_body

)

) {

echo "Email Sent Successfully";

}

else {

echo "Email Failed";

}

?>