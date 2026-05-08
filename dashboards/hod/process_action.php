<?php

require_once "../../includes/role_check.php";
checkRole(['HOD']);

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

$ticket_id = $_POST['ticket_id'];
$action    = $_POST['action'];
$remarks   = trim($_POST['remarks']);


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
"ticket_id" => $ticket_id,
"status" => $status,
"remarks" => $remarks

]

);


/* ======================================
IF SUCCESS
====================================== */

if (

isset($response['status']) &&
$response['status'] === "success"

) {

/* ======================================
SEND EMAIL
====================================== */

if (isset($response['user'])) {

$user = $response['user'];

$name  = $user['name'] ?? '';
$email = $user['email'] ?? '';
$event = $user['event_name'] ?? '';
$ticket_status = $user['ticket_status'] ?? '';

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
BASE_URL . "/templates/generate_approval_letter.php?ticket_id="
. $ticket_id;


/* ======================================
EMAIL SUBJECT
====================================== */

$subject =
"SDMS Ticket Status Update  {$ticket_status}";


/* ======================================
EMAIL BODY
====================================== */

$message = "

<table width='100%' cellpadding='0' cellspacing='0' 
style='background:#f5f7fa;padding:30px 10px;
font-family:Segoe UI,Arial,sans-serif;'>

<tr>
<td align='center'>

<table width='640' cellpadding='0' cellspacing='0'
style='
background:#ffffff;
border-radius:14px;
overflow:hidden;
border:1px solid #E1E8F0;
box-shadow:0 10px 30px rgba(0,0,0,0.06);
'>

<!-- HEADER -->

<tr>

<td style='
background:linear-gradient(135deg,#1C2A39,#328CC1);
padding:22px;
text-align:center;
color:white;
font-size:20px;
font-weight:600;
'>

Skill Development Management System

</td>

</tr>



<!-- BODY -->

<tr>

<td style='padding:30px;'>

<p style='
font-size:15px;
color:#1C2A39;
margin-bottom:15px;
'>

Hello <strong>{$name}</strong>,

</p>


<p style='
font-size:14px;
color:#6B7A8F;
margin-bottom:18px;
'>

Your submitted activity request has been reviewed by the authority.

</p>



<!-- DETAILS CARD -->

<table width='100%' cellpadding='10' cellspacing='0'

style='
margin-top:20px;
border:1px solid #E1E8F0;
border-radius:10px;
overflow:hidden;
font-size:14px;
'>

<tr>

<td style='
background:#f8fafc;
font-weight:600;
color:#1C2A39;
width:150px;
'>

Event Name

</td>

<td style='color:#1C2A39;'>

{$event}

</td>

</tr>



<tr>

<td style='
background:#f8fafc;
font-weight:600;
color:#1C2A39;
'>

Status

</td>

<td>

<span style='

background:{$statusColor};
color:white;
padding:6px 12px;
border-radius:8px;
font-size:13px;
font-weight:600;
display:inline-block;

'>

{$ticket_status}

</span>

</td>

</tr>



<tr>

<td style='
background:#f8fafc;
font-weight:600;
color:#1C2A39;
'>

Remarks

</td>

<td style='color:#6B7A8F;'>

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

background:#10b981;
color:white;
padding:14px 24px;
text-decoration:none;
border-radius:10px;
font-size:15px;
font-weight:600;
display:inline-block;
box-shadow:0 6px 16px rgba(16,185,129,0.35);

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

<a href='" . BASE_URL . "/'

style='

background:#328CC1;
color:white;
padding:12px 20px;
text-decoration:none;
border-radius:10px;
font-weight:600;
display:inline-block;

'>

Login to Portal

</a>

</div>



<p style='
margin-top:35px;
font-size:13px;
color:#6B7A8F;
text-align:center;
'>

This is an automated notification from  

<strong>Skill Development Management System (SDMS)</strong>.

</p>

</td>

</tr>



<!-- FOOTER -->

<tr>

<td style='

background:#1C2A39;
padding:18px;
text-align:center;
font-size:12px;
color:#cbd5e1;

'>

<strong>Skill Development Management System</strong><br>

College_name Institute of Engineering & Technology<br>

© " . date("Y") . " All Rights Reserved

</td>

</tr>

</table>

</td>

</tr>

</table>

";


/* ======================================
SEND EMAIL
====================================== */

sendEmail(
$email,
$name,
$subject,
$message
);

}

}


/* Success */

$_SESSION['success'] =
"Ticket updated successfully.";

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