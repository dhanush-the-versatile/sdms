<?php

require_once "../../includes/role_check.php";
checkRole(['HOD']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Department Activities";
require_once "../../includes/breadcrumb.php";


/* ======================================
FETCH DEPARTMENT ACTIVITIES
====================================== */

$tickets = [];
$stats = [
    'total_activities' => 0,
    'student_activities' => 0,
    'faculty_activities' => 0,
    'pending' => 0,
    'approved' => 0,
    'closed' => 0
];

try {

    $response = callAPI(

        FETCH_API,
        "GET",

        [

            "action" => "fetch_department_activities",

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

        /* ======================================
        CALCULATE STATS
        ====================================== */

        $stats['total_activities'] = 
            count($tickets);

        foreach ($tickets as $ticket) {

            $role = $ticket['user_role'] ?? '';
            $status = $ticket['status'] ?? '';

            /* Count by role */

            if ($role === 'Student') {
                $stats['student_activities']++;
            } elseif ($role === 'Faculty') {
                $stats['faculty_activities']++;
            }

            /* Count by status */

            if ($status === 'Pending Approval') {
                $stats['pending']++;
            } elseif ($status === 'Approved' || 
                      $status === 'Open') {
                $stats['approved']++;
            } elseif ($status === 'Closed') {
                $stats['closed']++;
            }

        }

    }

}

catch (Exception $e) {

    $tickets = [];

}

?>


<!-- Load CSS -->

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/hod.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/department_activities.css">



<div class="container-fluid department-activities-page">


<!-- ======================================
PAGE HEADER
====================================== -->

<div class="page-header">

<h2>

<i class="fa-solid fa-building"></i>

Department Activities

</h2>

<p class="text-muted">

View all activities submitted by your department.

</p>

</div>



<!-- ======================================
STATS CARDS
====================================== -->

<div class="row g-3 mb-4">

<!-- Total Activities -->

<div class="col-md-3">

<div class="stats-card">

<i class="fa-solid fa-tasks stats-icon"></i>

<h4>

<?php echo $stats['total_activities']; ?>

</h4>

<span>Total Activities</span>

</div>

</div>

<!-- Students -->

<div class="col-md-3">

<div class="stats-card approved">

<i class="fa-solid fa-user-graduate stats-icon"></i>

<h4>

<?php echo $stats['student_activities']; ?>

</h4>

<span>Student Submissions</span>

</div>

</div>

<!-- Faculty -->

<div class="col-md-3">

<div class="stats-card pending">

<i class="fa-solid fa-chalkboard-user stats-icon"></i>

<h4>

<?php echo $stats['faculty_activities']; ?>

</h4>

<span>Faculty Submissions</span>

</div>

</div>

<!-- Pending Approval -->

<div class="col-md-3">

<div class="stats-card closed">

<i class="fa-solid fa-hourglass-end stats-icon"></i>

<h4>

<?php echo $stats['pending']; ?>

</h4>

<span>Pending Review</span>

</div>

</div>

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

<th>Student</th>

<th>Activity</th>

<th>Event</th>

<th>College</th>

<th>Dates</th>

<th>Status</th>

<th>Certificate</th>

<th>Action</th>

</tr>

</thead>

<tbody>

<?php if (!empty($tickets)): ?>

<?php

$count = 1;

foreach ($tickets as $ticket):


$student =
$ticket['student_name'] ?? '-';

$activity =
$ticket['event_type'] ?? '-';

$event =
$ticket['event_name'] ?? '-';

$college =
$ticket['college_name'] ?? '-';

$status =
$ticket['status'] ?? '-';

$certificate =
$ticket['certificate_path'] ?? null;


/* Date */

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

    case "Pending Approval":
        $badge = "warning";
        break;

    case "Approved":
        $badge = "primary";
        break;

    case "Returned":
        $badge = "warning";
        break;

    case "Rejected":
        $badge = "danger";
        break;

    case "Closed":
        $badge = "success";
        break;

}

?>


<tr>

<td>

<?php echo $count++; ?>

</td>


<td>

<?php echo htmlspecialchars($student); ?>

</td>


<td>

<?php echo htmlspecialchars($activity); ?>

</td>


<td>

<?php echo htmlspecialchars($event); ?>

</td>


<td>

<?php echo htmlspecialchars($college); ?>

</td>


<td>

<?php echo $start; ?> — <?php echo $end; ?>

</td>


<td>

<span class="badge bg-<?php echo $badge; ?>">

<?php echo htmlspecialchars($status); ?>

</span>

</td>


<td>

<?php if ($certificate): ?>

<a
href="<?php echo BASE_URL . "/" . $certificate; ?>"
target="_blank"
class="btn btn-sm btn-outline-success">

<i class="fa-solid fa-download"></i>

</a>

<?php else: ?>

<span class="text-muted">

-

</span>

<?php endif; ?>

</td>


<td>

<button
class="btn btn-sm btn-outline-primary"
data-bs-toggle="modal"
data-bs-target="#viewTicket<?php echo $ticket['ticket_id']; ?>">

<i class="fa-solid fa-eye"></i>

</button>

</td>

</tr>



<!-- ======================================
VIEW MODAL
====================================== -->

<div class="modal fade"
id="viewTicket<?php echo $ticket['ticket_id']; ?>">

<div class="modal-dialog modal-lg">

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

<strong>Student:</strong><br>

<?php echo htmlspecialchars($student); ?>

</p>


<p>

<strong>Activity:</strong><br>

<?php echo htmlspecialchars($activity); ?>

</p>


<p>

<strong>Event:</strong><br>

<?php echo htmlspecialchars($event); ?>

</p>


<p>

<strong>College:</strong><br>

<?php echo htmlspecialchars($college); ?>

</p>


<p>

<strong>Duration:</strong><br>

<?php echo $start; ?> — <?php echo $end; ?>

</p>


<p>

<strong>Status:</strong><br>

<?php echo htmlspecialchars($status); ?>

</p>


</div>

</div>

</div>

</div>


<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="9"
class="text-center text-muted">

No department activities found.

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
