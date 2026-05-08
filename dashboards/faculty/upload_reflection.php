<?php

require_once "../../includes/role_check.php";
checkRole(['Faculty']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";

/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Upload Reflection";
require_once "../../includes/breadcrumb.php";

/* ======================================
FETCH APPROVED TICKETS
====================================== */

$tickets = [];

try {

    $response = callAPI(

        FETCH_API,

        "GET",

        [

            "action" => "fetch_approved_tickets",

            "user_id" =>
                $_SESSION['user_id']

        ]

    );

    if (

        isset($response['status']) &&
        $response['status'] === "success"

    ) {

        $tickets =
            $response['tickets'];

    }

}

catch (Exception $e) {

    $tickets = [];

}

/* ======================================
UPLOAD HANDLER
====================================== */

$message = "";

if (isset($_POST['upload_reflection'])) {

    $ticket_id =
        $_POST['ticket_id'] ?? '';

    $uploadPath = "";

    if (

        isset($_FILES['certificate_file']) &&
        $_FILES['certificate_file']['error'] === 0

    ) {

        $uploadDir =
            "../../uploads/reflections/";

        if (!is_dir($uploadDir)) {

            mkdir($uploadDir, 0777, true);

        }

        $fileName =
            time() . "_" .
            basename($_FILES["certificate_file"]["name"]);

        $targetFile =
            $uploadDir . $fileName;

        move_uploaded_file(

            $_FILES["certificate_file"]["tmp_name"],
            $targetFile

        );

        $uploadPath =
            "uploads/reflections/" . $fileName;

    }

    if (!empty($uploadPath)) {

        $response = callAPI(

            FETCH_API,

            "POST",

            [

                "action" => "upload_certificate",

                "ticket_id" =>
                    $ticket_id,

                "certificate_type" =>
                    "Reflection",

                "certificate_path" =>
                    $uploadPath

            ]

        );

        if (

            isset($response['status']) &&
            $response['status'] === "success"

        ) {

            $message =
                "Reflection uploaded successfully.";

        }

        else {

            $message =
                "Upload failed.";

        }

    }

}

?>

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/student1.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/my_tickets1.css">

<div class="container-fluid">

<!-- ======================================
HEADER
====================================== -->

<div class="page-header">

<h2>

<i class="fa-solid fa-upload"></i>

Upload Reflection

</h2>

<p class="text-muted">

Upload reflection after completing activity.

</p>

</div>

<?php if (!empty($message)): ?>

<div class="alert alert-success">

<?php echo htmlspecialchars($message); ?>

</div>

<?php endif; ?>

<!-- ======================================
TABLE
====================================== -->

<div class="card">

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light">

<tr>

<th>#</th>
<th>Activity</th>
<th>Event</th>
<th>Upload</th>

</tr>

</thead>

<tbody>

<?php if (!empty($tickets)): ?>

<?php

$count = 1;

foreach ($tickets as $ticket):

?>

<tr>

<td>

<?php echo $count++; ?>

</td>

<td>

<?php echo htmlspecialchars(
$ticket['event_type'] ?? '-'
); ?>

</td>

<td>

<?php echo htmlspecialchars(
$ticket['event_name'] ?? '-'
); ?>

</td>

<td>

<form

method="POST"

enctype="multipart/form-data">

<input

type="hidden"

name="ticket_id"

value="<?php echo $ticket['ticket_id']; ?>">

<input

type="file"

name="certificate_file"

class="form-control form-control-sm mb-2"

required>

<button

type="submit"

name="upload_reflection"

class="btn btn-primary btn-sm"

onclick="return confirm('Upload reflection for this activity?');">

<i class="fa-solid fa-upload"></i>

Upload

</button>

</form>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="4"

class="text-center text-muted py-4">

<i class="fa-solid fa-inbox fa-2x mb-2"></i>

<br>

No approved activities available.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>

</div>

<?php require_once "../../includes/footer.php"; ?>