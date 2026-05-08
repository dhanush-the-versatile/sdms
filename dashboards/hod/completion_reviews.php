<?php

require_once "../../includes/role_check.php";
checkRole(['HOD']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";

/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Completion Reviews";
require_once "../../includes/breadcrumb.php";

/* ======================================
FETCH COMPLETION PENDING
====================================== */

$tickets = [];

try {

    $response = callAPI(

        FETCH_API,

        "GET",

        [

            "action" => "fetch_completion_pending",

            "department_id" =>
                $_SESSION['department_id']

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

?>

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/hod.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/completion_reviews.css">

<div class="container-fluid completion-page">

<!-- ======================================
PAGE HEADER
====================================== -->

<div class="page-header">

<h2>

<i class="fa-solid fa-file-circle-check"></i>

Completion Reviews

</h2>

<p class="text-muted">

Verify uploaded reflections/certificates and close activities.

</p>

</div>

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

<th>User</th>

<th>Activity</th>

<th>Event</th>

<th>Certificate</th>

<th>Type</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php if (!empty($tickets)): ?>

<?php

$count = 1;

foreach ($tickets as $ticket):

/* ======================================
SAFE FIELD MAPPING
====================================== */

$student =
    $ticket['student_name'] ?? '-';

$role =
    $ticket['role'] ?? 'Student';

$event =
    $ticket['event_name'] ?? '-';

$type =
    $ticket['event_type'] ?? '-';

$certificate =
    $ticket['certificate_path'] ?? '';

$certificate_type =
    $ticket['certificate_type'] ?? '-';

?>

<tr>

<td>

<?php echo $count++; ?>

</td>

<td>

<?php echo htmlspecialchars($student); ?>

<br>

<span class="badge bg-secondary">

<?php echo htmlspecialchars($role); ?>

</span>

</td>

<td>

<?php echo htmlspecialchars($type); ?>

</td>

<td>

<?php echo htmlspecialchars($event); ?>

</td>

<td>

<?php if ($certificate): ?>

<a

href="<?php echo BASE_URL . "/" . $certificate; ?>"

target="_blank"

class="btn btn-sm btn-outline-primary">

<i class="fa-solid fa-eye"></i>

View

</a>

<?php else: ?>

<span class="text-muted">

Not Uploaded

</span>

<?php endif; ?>

</td>

<td>

<span class="badge bg-info">

<?php echo htmlspecialchars($certificate_type); ?>

</span>

</td>

<td>

<form

method="POST"

action="<?php echo BASE_URL; ?>/dashboards/hod/close_ticket.php">

<input

type="hidden"

name="ticket_id"

value="<?php echo $ticket['ticket_id']; ?>">

<button

type="submit"

class="btn btn-success btn-sm"

onclick="return confirm('Close this activity after verification?');">

<i class="fa-solid fa-check"></i>

Close

</button>

</form>

</td>

</tr>

<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="7"

class="text-center text-muted py-4">

<i class="fa-solid fa-inbox fa-2x mb-2"></i>

<br>

No completion requests found.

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