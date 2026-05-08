<?php

require_once "../../includes/role_check.php";
checkRole(['Dean']);

require_once "../../includes/api_helper.php";
require_once "../../email/send_mail.php";

/* ======================================
VALIDATE INPUT
====================================== */

if (

!isset($_POST['ticket_id']) ||

!isset($_POST['action']) ||

!isset($_POST['remarks'])

) {

header("Location: approve_requests.php");

exit;

}

$ticket_id =
$_POST['ticket_id'];

$action =
$_POST['action'];

$remarks =
trim($_POST['remarks']);

/* ======================================
MAP ACTION TO STATUS
====================================== */

$status = "";

switch ($action) {

case "approve":

$status = "Approved";
break;

case "return":

$status = "Returned";
break;

case "reject":

$status = "Rejected";
break;

default:

header("Location: approve_requests.php");
exit;

}

/* ======================================
CALL API
====================================== */

try {

$response = callAPI(

FETCH_API,

"POST",

[

"action" => "update_ticket_status",

"ticket_id" =>
$ticket_id,

"status" =>
$status,

"remarks" =>
$remarks

]

);

if (

isset($response['status']) &&

$response['status'] === "success"

) {

/* ======================================
SEND EMAIL
====================================== */

if (isset($response['user'])) {

$user = $response['user'];

$name =
$user['name'] ?? '';

$email =
$user['email'] ?? '';

$event =
$user['event_name'] ?? '';

$ticket_status =
$user['ticket_status'] ?? '';

if (!empty($email)) {

/* ======================================
STATUS COLOR
====================================== */

$statusColor = "#3b82f6";

if ($ticket_status === "Approved")
$statusColor = "#22c55e";

elseif ($ticket_status === "Rejected")
$statusColor = "#ef4444";

elseif ($ticket_status === "Returned")
$statusColor = "#f59e0b";

/* ======================================
APPROVAL LETTER LINK
====================================== */

$letterLink =
BASE_URL .
"/templates/generate_approval_letter.php?ticket_id=" .
$ticket_id;

/* ======================================
EMAIL TEMPLATE
====================================== */

$message = "

<table width='100%' cellpadding='0' cellspacing='0'
style='background:#f4f7fb;padding:30px 10px;font-family:Segoe UI,Arial;'>

<tr>
<td align='center'>

<table width='600' cellpadding='0' cellspacing='0'
style='background:#ffffff;border-radius:12px;overflow:hidden;
box-shadow:0 10px 30px rgba(0,0,0,0.08);'>

<!-- HEADER -->

<tr>

<td style='
background:linear-gradient(135deg,#0f172a,#1e293b);
padding:20px;
text-align:center;
color:white;
font-size:20px;
font-weight:600;
'>

<img src='https://lendinit.lendi.edu.in/sdms/assets/images/logo.png'
style='height:45px;margin-bottom:8px;display:block;margin:auto;'>

Skill Development Management System

</td>

</tr>

<!-- BODY -->

<tr>

<td style='padding:30px;'>

<p style='font-size:15px;color:#1e293b;margin-bottom:15px;'>

Hello <strong>{$name}</strong>,

</p>

<p style='font-size:14px;color:#475569;'>

Your activity request has been reviewed by the Dean.

</p>

<table width='100%' cellpadding='8' cellspacing='0'
style='margin-top:20px;border:1px solid #e2e8f0;border-radius:8px;'>

<tr>

<td style='background:#f8fafc;font-weight:600;width:150px;'>

Event Name

</td>

<td>

{$event}

</td>

</tr>

<tr>

<td style='background:#f8fafc;font-weight:600;'>

Status

</td>

<td>

<span style='
background:{$statusColor};
color:white;
padding:6px 12px;
border-radius:6px;
font-size:13px;
font-weight:600;
display:inline-block;
'>

{$ticket_status}

</span>

</td>

</tr>

<tr>

<td style='background:#f8fafc;font-weight:600;'>

Remarks

</td>

<td>

{$remarks}

</td>

</tr>

</table>
";

/* ======================================
ADD LETTER BUTTON IF APPROVED
====================================== */

if ($ticket_status === "Approved") {

$message .= "

<div style='text-align:center;margin-top:30px;'>

<a href='{$letterLink}'

style='
background:#22c55e;
color:white;
padding:14px 22px;
text-decoration:none;
border-radius:8px;
font-size:15px;
font-weight:600;
display:inline-block;
box-shadow:0 6px 18px rgba(34,197,94,0.3);
'>

Download Approval Letter

</a>

</div>

";

}

/* ======================================
LOGIN BUTTON
====================================== */

$message .= "

<div style='text-align:center;margin-top:15px;'>

<a href='https://lendinit.lendi.edu.in/sdms/'

style='
background:#3b82f6;
color:white;
padding:12px 18px;
text-decoration:none;
border-radius:8px;
font-weight:600;
display:inline-block;
'>

Login to Portal

</a>

</div>

<p style='
margin-top:35px;
font-size:13px;
color:#64748b;
'>

This is an automated message from
<strong>Skill Development Management System (SDMS)</strong>.

</p>

</td>

</tr>

<!-- FOOTER -->

<tr>

<td style='
background:#f1f5f9;
padding:18px;
text-align:center;
font-size:12px;
color:#64748b;
'>

<strong>Skill Development Management System</strong><br>

Lendi Institute of Engineering & Technology<br>

© " . date("Y") . " All Rights Reserved

</td>

</tr>

</table>

</td>

</tr>

</table>

";

/* SEND MAIL */

sendEmail(

$email,
$name,
"SDMS Final Approval Status",
$message

);

}

}

/* SUCCESS MESSAGE */

$_SESSION['success'] =
"Ticket processed successfully.";

}

else {

$_SESSION['error'] =
"Failed to update ticket.";

}

}

catch (Exception $e) {

$_SESSION['error'] =
"Server error occurred.";

}

/* ======================================
REDIRECT
====================================== */

header("Location: approve_requests.php");

exit;

?>
