<?php

require_once "../../includes/role_check.php";
checkRole(['Student']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "My Tickets";
require_once "../../includes/breadcrumb.php";


/* ======================================
FETCH STUDENT TICKETS
====================================== */

$tickets = [];

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [

            "action" => "fetch_student_tickets",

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


<!-- ======================================
LOAD CSS
====================================== -->

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/student1.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/my_tickets1.css">



<div class="container-fluid my-tickets-page">


<!-- ======================================
PAGE HEADER
====================================== -->

<div class="page-header">

<h2>

<i class="fa-solid fa-list-check"></i>

My Tickets

</h2>

<p class="text-muted">

Track status of submitted activities.

</p>

</div>



<!-- ======================================
TICKETS TABLE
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

<th>Actions</th>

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

$event_type =
$ticket['event_type'] ?? '-';

$event_name =
$ticket['event_name'] ?? '-';

$college_name =
$ticket['college_name'] ?? '-';

$status =
$ticket['status'] ?? '-';


/* FORMAT DATES */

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


/* ======================================
FORMAT STATUS BADGE
====================================== */

$status =
$ticket['status'];

$badge = "secondary";

switch ($status) {

    case "Pending Approval":
        $badge = "warning";
        break;

    case "Approved":
        $badge = "primary";
        break;

    case "Completion Pending":
        $badge = "info";
        break;

    case "Closed":
        $badge = "success";
        break;

    case "Rejected":
        $badge = "danger";
        break;

}


/* ======================================
FORMAT DATES
====================================== */

$start =
!empty($ticket['start_date'])
? date("d M Y",
strtotime($ticket['start_date'] ?? ''))
: "-";

$end =
!empty($ticket['end_date'])
? date("d M Y",
strtotime($ticket['end_date'] ?? ''))
: "-";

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



<td class="text-nowrap">

<!-- VIEW BUTTON -->
<button
class="btn btn-sm btn-outline-primary"
data-bs-toggle="modal"
data-bs-target="#viewTicket<?php echo $ticket['ticket_id']; ?>">

<i class="fa-solid fa-eye"></i>

</button>



<!-- APPROVAL LETTER BUTTON -->

<?php if ($status === "Approved"): ?>

<a href="<?php echo BASE_URL; ?>/templates/generate_approval_letter.php?ticket_id=<?php echo $ticket['ticket_id']; ?>"

class="btn btn-sm btn-outline-success"

target="_blank"

title="Download Approval Letter">

<i class="fa-solid fa-file-pdf"></i>

</a>

<?php endif; ?>



<!-- PROOF DOWNLOAD -->

<?php if (!empty($ticket['proof_file'])): ?>

<a href="<?php echo BASE_URL . "/" . $ticket['proof_file']; ?>"

class="btn btn-sm btn-outline-secondary"

target="_blank"

title="Download Proof">

<i class="fa-solid fa-file"></i>

</a>

<?php endif; ?>

</td>


</td>

</tr>



<!-- ======================================
VIEW MODAL
====================================== -->

<div class="modal fade"
id="viewTicket<?php echo $ticket['ticket_id']; ?>"
tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

<div class="modal-content">

<div class="modal-header">

<h5 class="modal-title">

<i class="fa-solid fa-ticket"></i>

Ticket Details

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

<?php echo htmlspecialchars(
$ticket['event_type']
); ?>

</p>


<p>

<strong>Event Name:</strong><br>

<?php echo htmlspecialchars(
$ticket['event_name']
); ?>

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


<?php if (!empty($ticket['proof_file'])): ?>

<p>

<strong>Proof File:</strong><br>

<a href="<?php echo BASE_URL . "/" . $ticket['proof_file']; ?>"
target="_blank"
class="btn btn-sm btn-outline-secondary mt-1">

<i class="fa-solid fa-download"></i>

Download Proof

</a>

</p>

<?php endif; ?>

<?php if ($status === "Approved"): ?>

<p>

<strong>Approval Letter:</strong><br>

<a href="<?php echo BASE_URL; ?>/letters/generate_approval_letter.php?ticket_id=<?php echo $ticket['ticket_id']; ?>"

target="_blank"

class="btn btn-sm btn-success mt-1">

<i class="fa-solid fa-file-pdf"></i>

Download Approval Letter

</a>

</p>

<?php endif; ?>


</div>

</div>

</div>

</div>



<?php endforeach; ?>



<?php else: ?>

<tr>

<td colspan="7"
class="text-center text-muted py-4">

<i class="fa-solid fa-inbox fa-2x mb-2"></i>

<br>

No tickets submitted yet.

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