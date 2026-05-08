<?php

require_once "../../includes/role_check.php";
checkRole(['HOD']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Approve Requests";
require_once "../../includes/breadcrumb.php";


/* ======================================
FETCH PENDING REQUESTS
====================================== */

$tickets = [];

try {

$response = callAPI(

FETCH_API,
"GET",

[
"action" => "fetch_hod_pending",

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
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/approve_requests.css">



<div class="container-fluid approve-requests-page">



<!-- ======================================
PAGE HEADER
====================================== -->

<div class="page-header">

<h2>

<i class="fa-solid fa-list-check"></i>

Approve Requests

</h2>

<p class="text-muted">

Review and approve student/faculty activities.

</p>

</div>



<!-- ======================================
REQUEST TABLE
====================================== -->

<div class="card">

<div class="card-body">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light">

<tr>

<th>#</th>
<th>Student</th>
<th>Activity</th>
<th>Event</th>
<th>College</th>
<th>Dates</th>
<th>Status</th>
<th>Action</th>

</tr>

</thead>

<tbody>

<?php if (!empty($tickets)): ?>

<?php

$count = 1;

foreach ($tickets as $ticket):


$event_type =
$ticket['event_type'] ?? '-';

$event_name =
$ticket['event_name'] ?? '-';

$college =
$ticket['college_name'] ?? '-';

$status =
$ticket['status'] ?? '-';

$student =
$ticket['student_name'] ?? '-';


$start =
!empty($ticket['start_date'])
? date(
"d M Y",
strtotime($ticket['start_date'])
)
: "-";


$end =
!empty($ticket['end_date'])
? date(
"d M Y",
strtotime($ticket['end_date'])
)
: "-";

?>

<tr>

<td>

<?php echo $count++; ?>

</td>

<td>

<?php echo htmlspecialchars($student); ?>

</td>

<td>

<?php echo htmlspecialchars($event_type); ?>

</td>

<td>

<?php echo htmlspecialchars($event_name); ?>

</td>

<td>

<?php echo htmlspecialchars($college); ?>

</td>

<td>

<?php echo $start; ?> — <?php echo $end; ?>

</td>

<td>

<span class="badge bg-warning">

Pending

</span>

</td>

<td>

<button

class="btn btn-sm btn-primary"

data-bs-toggle="modal"

data-bs-target="#ticketModal<?php echo $ticket['ticket_id']; ?>">

<i class="fa-solid fa-eye"></i>

</button>

</td>

</tr>



<!-- ======================================
APPROVAL MODAL
====================================== -->

<div class="modal fade"

id="ticketModal<?php echo $ticket['ticket_id']; ?>">

<div class="modal-dialog modal-lg">

<div class="modal-content">

<form method="POST"

action="<?php echo BASE_URL; ?>/dashboards/hod/process_action.php">



<div class="modal-header">

<h5>

Review Ticket

</h5>

<button

type="button"

class="btn-close"

data-bs-dismiss="modal">

</button>

</div>



<div class="modal-body">


<input type="hidden"

name="ticket_id"

value="<?php echo $ticket['ticket_id']; ?>">


<p>

<strong>Student:</strong>

<?php echo htmlspecialchars($student); ?>

</p>


<p>

<strong>Activity:</strong>

<?php echo htmlspecialchars($event_type); ?>

</p>


<p>

<strong>Event:</strong>

<?php echo htmlspecialchars($event_name); ?>

</p>


<p>

<strong>College:</strong>

<?php echo htmlspecialchars($college); ?>

</p>


<p>

<strong>Duration:</strong>

<?php echo $start; ?> — <?php echo $end; ?>

</p>



<div class="mt-3">

<label class="form-label">

Remarks

</label>

<textarea

name="remarks"

class="form-control"

rows="3"

required>

</textarea>

</div>

</div>



<div class="modal-footer">

<button

type="submit"

name="action"

value="approve"

class="btn btn-success">

<i class="fa-solid fa-check"></i>

Approve

</button>


<button

type="submit"

name="action"

value="return"

class="btn btn-warning">

<i class="fa-solid fa-rotate-left"></i>

Return

</button>


<button

type="submit"

name="action"

value="reject"

class="btn btn-danger">

<i class="fa-solid fa-xmark"></i>

Reject

</button>

</div>


</form>

</div>

</div>

</div>



<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="8"

class="text-center text-muted">

No pending requests.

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