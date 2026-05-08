<?php

require_once "../../includes/role_check.php";
checkRole(['Student']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Student Dashboard";
require_once "../../includes/breadcrumb.php";


/* ======================================
INITIALIZE VALUES
====================================== */

$total_tickets = 0;
$pending_tickets = 0;
$approved_tickets = 0;
$closed_tickets = 0;


/* ======================================
FETCH STUDENT TICKET STATS
====================================== */

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [

            "action" => "student_ticket_stats",

            "user_id" =>
                $_SESSION['user_id']

        ]
    );

    if (
        isset($response['status']) &&
        $response['status'] === "success"
    ) {

        $stats =
            $response['stats'];

        $total_tickets =
            $stats['total'];

        $pending_tickets =
            $stats['pending'];

        $approved_tickets =
            $stats['approved'];

        $closed_tickets =
            $stats['closed'];

    }

}

catch (Exception $e) {}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/student1.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/dashboard1.css">



<div class="container-fluid student-dashboard">


<!-- ======================================
HEADER
====================================== -->

<div class="page-header">

<h2>

<i class="fa-solid fa-user-graduate"></i>

Student Dashboard

</h2>

<p class="text-muted">

Track your activity participation and submissions.

</p>

</div>



<!-- ======================================
STAT CARDS
====================================== -->

<div class="row g-3 mb-4">


<!-- Total -->

<div class="col-12 col-sm-6 col-lg-3">

<a href="<?php echo BASE_URL; ?>/dashboards/student/my_tickets.php"
style="text-decoration: none; color: inherit;">

<div class="stats-card"
style="cursor: pointer; transition: all 0.3s ease;"
onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 10px 30px rgba(0,0,0,0.2)';"
onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 2px 8px rgba(0,0,0,0.1)';">

<i class="fa-solid fa-ticket stats-icon"></i>

<h4>

<?php echo $total_tickets; ?>

</h4>

<span>Total Activities</span>

<small class="d-block mt-2 text-muted">
<i class="fa-solid fa-arrow-right"></i>
View Details
</small>

</div>

</a>

</div>



<!-- Pending -->

<div class="col-12 col-sm-6 col-lg-3">

<div class="stats-card pending">

<i class="fa-solid fa-clock stats-icon"></i>

<h4>

<?php echo $pending_tickets; ?>

</h4>

<span>Pending Approval</span>

</div>

</div>



<!-- Approved -->

<div class="col-12 col-sm-6 col-lg-3">

<div class="stats-card approved">

<i class="fa-solid fa-check stats-icon"></i>

<h4>

<?php echo $approved_tickets; ?>

</h4>

<span>Approved</span>

</div>

</div>



<!-- Closed -->

<div class="col-12 col-sm-6 col-lg-3">

<div class="stats-card closed">

<i class="fa-solid fa-flag-checkered stats-icon"></i>

<h4>

<?php echo $closed_tickets; ?>

</h4>

<span>Closed</span>

</div>

</div>

</div>



<!-- ======================================
ACTION CARDS
====================================== -->

<div class="row g-3">



<!-- Apply Activity -->

<div class="col-12 col-md-6 col-lg-3">

<a href="<?php echo BASE_URL; ?>/dashboards/student/apply_activity.php"
class="dashboard-card">

<i class="fa-solid fa-file-circle-plus card-icon"></i>

<h5>

Apply Activity

</h5>

<p>

Submit new activity request.

</p>

</a>

</div>



<!-- My Tickets -->

<div class="col-12 col-md-6 col-lg-3">

<a href="<?php echo BASE_URL; ?>/dashboards/student/my_tickets.php"
class="dashboard-card">

<i class="fa-solid fa-list-check card-icon"></i>

<h5>

My Tickets

</h5>

<p>

View and track submitted activities.

</p>

</a>

</div>



<!-- Upload Completion -->

<div class="col-12 col-md-6 col-lg-3">

<a href="<?php echo BASE_URL; ?>/dashboards/student/completion_upload.php"
class="dashboard-card">

<i class="fa-solid fa-upload card-icon"></i>

<h5>

Upload Completion

</h5>

<p>

Submit certificates and reports.

</p>

</a>

</div>



<!-- Activity History -->

<div class="col-12 col-md-6 col-lg-3">

<a href="<?php echo BASE_URL; ?>/dashboards/student/history.php"
class="dashboard-card">

<i class="fa-solid fa-clock-rotate-left card-icon"></i>

<h5>

Activity History

</h5>

<p>

Review past activities.

</p>

</a>

</div>



</div>



</div>



<?php require_once "../../includes/footer.php"; ?>