<?php

require_once "../../includes/role_check.php";
checkRole(['HOD']);

require_once "../../includes/api_helper.php";
require_once "../../email/send_mail.php";


/* ======================================
VALIDATE INPUT
====================================== */

if (!isset($_POST['ticket_id'])) {

    $_SESSION['error'] =
        "Invalid request.";

    header("Location: completion_reviews.php");
    exit;

}


$ticket_id =
    $_POST['ticket_id'];


/* ======================================
CALL API TO CLOSE TICKET
====================================== */

try {

    $response = callAPI(

        FETCH_API,

        "POST",

        [

            "action" => "close_ticket",

            "ticket_id" =>
                $ticket_id

        ]

    );


    if (

        isset($response['status']) &&
        $response['status'] === "success"

    ) {

        $_SESSION['success'] =
            "Ticket closed successfully.";

        /* ======================================
        SEND CONGRATULATIONS EMAIL
        ====================================== */

        if (isset($response['user'])) {

            $user = $response['user'];

            $name = $user['name'] ?? '';
            $email = $user['email'] ?? '';
            $event = $user['event_name'] ?? 'Activity';

            if (!empty($email)) {

                $subject =
                    "🎉 Congratulations! Activity Completion Verified";

                $message = "

<table width='100%' cellpadding='0' cellspacing='0' 
style='background:#f5f7fa;padding:30px 10px;font-family:Segoe UI,Arial,sans-serif;'>

<tr>

<td align='center' style='padding:0;'>

<table width='600' cellpadding='0' cellspacing='0' 
style='background:#ffffff;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.1);'>

<!-- HEADER -->

<tr>

<td style='background:linear-gradient(135deg, #10b981 0%, #059669 100%);
padding:40px 20px;text-align:center;border-radius:8px 8px 0 0;'>

<h1 style='color:#ffffff;margin:0;font-size:28px;'>
🎉 Congratulations!
</h1>

</td>

</tr>

<!-- CONTENT -->

<tr>

<td style='padding:40px;'>

<p style='font-size:16px;color:#333;line-height:1.6;margin-top:0;'>

Hello <strong>" . htmlspecialchars($name) . "</strong>,

</p>

<p style='font-size:16px;color:#333;line-height:1.6;'>

We are delighted to inform you that your activity participation has been verified and completed!

</p>

<div style='background:#ecfdf5;border-left:4px solid #10b981;padding:15px;margin:20px 0;'>

<p style='margin:0;color:#047857;font-weight:500;'>

<strong>Activity:</strong> " . htmlspecialchars($event) . "

</p>

</div>

<p style='font-size:16px;color:#333;line-height:1.6;'>

Your skill development certificate and completion letter have been generated. You can download them from your student dashboard.

</p>

<p style='font-size:16px;color:#333;line-height:1.6;'>

<strong>What's Next?</strong>

</p>

<ul style='font-size:16px;color:#333;line-height:1.8;'>

<li>Visit your <a href='" . BASE_URL . "/dashboards/student/my_tickets.php' 
style='color:#10b981;text-decoration:none;font-weight:500;'>My Tickets</a> section to view your completion details</li>

<li>Download your skill development certificate</li>

<li>Share your achievement with your mentors</li>

<li>Continue participating in more skill development activities</li>

</ul>

<p style='font-size:16px;color:#333;line-height:1.6;margin-bottom:0;'>

Keep up the excellent work! Your dedication to skill development is commendable.

</p>

<p style='font-size:14px;color:#666;'>

Best regards,<br>
<strong>SDMS Team</strong>

</p>

</td>

</tr>

<!-- FOOTER -->

<tr>

<td style='background:#f9fafb;padding:20px;text-align:center;border-radius:0 0 8px 8px;border-top:1px solid #e5e7eb;'>

<p style='font-size:12px;color:#999;margin:0;'>

This is an automated email from SDMS. Please do not reply to this email.

</p>

</td>

</tr>

</table>

</td>

</tr>

</table>

";

                sendEmail($email, $name, $subject, $message);

            }

        }

    }

    else {

        $_SESSION['error'] =
            "Failed to close ticket.";

    }

}

catch (Exception $e) {

    $_SESSION['error'] =
        "Server error occurred.";

}


/* ======================================
REDIRECT BACK
====================================== */

header("Location: completion_reviews.php");

exit;

?>
