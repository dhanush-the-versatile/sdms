<?php

require_once "includes/api_helper.php";

if (!isset($_GET['ticket_id'])) {

echo "Invalid verification request.";
exit;

}

$ticket_id = $_GET['ticket_id'];

try {

$response = callAPI(

FETCH_API,
"GET",

[
"action" => "fetch_ticket_details",
"ticket_id" => $ticket_id
]

);

if (

isset($response['status']) &&
$response['status'] === "success"

) {

$ticket = $response['ticket'];

}

else {

echo "Invalid Letter.";
exit;

}

}

catch (Exception $e) {

echo "Verification Failed.";
exit;

}

?>

<!DOCTYPE html>

<html>

<head>

<title>Letter Verification</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

</head>

<body class="bg-light">

<div class="container mt-5">

<div class="card shadow">

<div class="card-body">

<h4 class="text-success">

<i class="fa-solid fa-check"></i>

Verified Approval Letter

</h4>

<hr>

<p><b>Name:</b> <?php echo $ticket['student_name']; ?></p>

<p><b>Event:</b> <?php echo $ticket['event_name']; ?></p>

<p><b>College:</b> <?php echo $ticket['college_name']; ?></p>

<p><b>Status:</b> <?php echo $ticket['status']; ?></p>

<p><b>Dates:</b>
<?php echo $ticket['start_date']; ?>
to
<?php echo $ticket['end_date']; ?>

</p>
<p>
<b>Letter Number:</b>
<?php echo $ticket['letter_number'] ?? 'Generated'; ?>
</p>

</div>

</div>

</div>

</body>

</html>