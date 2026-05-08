<?php

require_once "../../includes/role_check.php";
checkRole(['Student']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Activity History";
require_once "../../includes/breadcrumb.php";


/* ======================================
FETCH HISTORY TICKETS
====================================== */

$tickets = [];

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [

            "action" => "fetch_student_history",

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

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/student.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/history.css">



<div class="container-fluid history-page">


<!-- ======================================
PAGE HEADER
====================================== -->

<div class="page-header">

<h2>

<i class="fa-solid fa-clock-rotate-left"></i>

Activity History

</h2>

<p class="text-muted">

View completed and past activities.

</p>

</div>



<!-- ======================================
HISTORY TABLE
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

<th>College</th>

<th>Duration</th>

<th>Status</th>

<th>Certificate</th>

<th>Actions</th>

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

$college_name =
$ticket['college_name'] ?? '-';

$status =
$ticket['status'] ?? '-';

$certificate =
$ticket['certificate_path'] ?? null;


/* Date Formatting */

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


/* Status Badge */

$badge = "secondary";

switch ($status) {

    case "Closed":
        $badge = "success";
        break;

    case "Rejected":
        $badge = "danger";
        break;

    case "Returned":
        $badge = "warning";
        break;

    case "Completion Pending":
        $badge = "info";
        break;

}

?>


<tr>

<td>

<?php echo $count++; ?>

</td>



<td>

<?php echo htmlspecialchars($event_type); ?>

</td>



<td>

<?php echo htmlspecialchars($event_name); ?>

</td>



<td>

<?php echo htmlspecialchars($college_name); ?>

</td>



<td>

<?php echo $start; ?>

—

<?php echo $end; ?>

</td>



<td>

<span class="badge bg-<?php echo $badge; ?>">

<?php echo htmlspecialchars($status); ?>

</span>

</td>



<td>

<?php if ($certificate): ?>

<a href="<?php echo BASE_URL . "/" . $certificate; ?>"
class="btn btn-sm btn-outline-success"
target="_blank">

<i class="fa-solid fa-download"></i>

</a>

<?php else: ?>

<span class="text-muted">

Not Available

</span>

<?php endif; ?>

</td>



<td>

<button
class="btn btn-sm btn-outline-primary"
data-bs-toggle="modal"
data-bs-target="#viewHistory<?php echo $ticket['ticket_id']; ?>">

<i class="fa-solid fa-eye"></i>

</button>

</td>

</tr>



<!-- ======================================
VIEW MODAL
====================================== -->

<div class="modal fade"
id="viewHistory<?php echo $ticket['ticket_id']; ?>">

<div class="modal-dialog modal-dialog-centered">

<div class="modal-content">

<div class="modal-header">

<h5>

<i class="fa-solid fa-ticket"></i>

Activity Details

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>


<div class="modal-body">


<p>

<strong>Activity:</strong><br>

<?php echo htmlspecialchars($event_type); ?>

</p>


<p>

<strong>Event Name:</strong><br>

<?php echo htmlspecialchars($event_name); ?>

</p>


<p>

<strong>College:</strong><br>

<?php echo htmlspecialchars($college_name); ?>

</p>


<p>

<strong>Duration:</strong><br>

<?php echo $start; ?>

—

<?php echo $end; ?>

</p>


<p>

<strong>Status:</strong><br>

<span class="badge bg-<?php echo $badge; ?>">

<?php echo htmlspecialchars($status); ?>

</span>

</p>


</div>

</div>

</div>

</div>


<?php endforeach; ?>


<?php else: ?>

<tr>

<td colspan="8"
class="text-center text-muted py-4">

<i class="fa-solid fa-inbox fa-2x mb-2"></i>

<br>

No history available.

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