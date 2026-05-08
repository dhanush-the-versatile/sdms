<?php

require_once "../../includes/role_check.php";
checkRole(['Faculty']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE CONFIGURATION
====================================== */

$page_title = "Faculty Dashboard";

$breadcrumb_title = "Faculty Dashboard";


/* ======================================
LOAD BREADCRUMB
====================================== */

require_once "../../includes/breadcrumb.php";


/* ======================================
DEFAULT STATS
====================================== */

$stats = [

    "total" => 0,
    "pending" => 0,
    "approved" => 0,
    "completion_pending" => 0,
    "closed" => 0

];


/* ======================================
FETCH FACULTY STATS
====================================== */

try {

    $response = callAPI(

        FETCH_API,
        "GET",
        [

            "action" => "student_ticket_stats",

            "user_id" => $_SESSION['user_id']

        ]

    );


    if (

        isset($response['status']) &&
        $response['status'] === "success"

    ) {

        $stats =
            array_merge(

                $stats,

                $response['stats'] ?? []

            );

    }

}

catch (Exception $e) {

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/student1.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/dashboard.css">


<div class="container-fluid py-4 faculty-dashboard-page">


    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">

        <div>

            <h2 class="dashboard-title">

                <i class="fa-solid fa-chalkboard-user"></i>

                Faculty Dashboard

            </h2>

            <p class="dashboard-subtitle">

                Manage FDP, Conference, Workshop,
                and faculty development activity requests.

            </p>

        </div>

    </div>



    <!-- ======================================
    STATS CARDS
    ====================================== -->

    <div class="row g-4 mb-4">


        <!-- TOTAL -->

        <div class="col-xl-3 col-md-6">

            <a href="my_requests.php"
            class="stats-card total-card text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-layer-group stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['total']; ?>

                    </h3>

                    <span>Total Requests</span>

                </div>

            </a>

        </div>



        <!-- PENDING -->

        <div class="col-xl-3 col-md-6">

            <a href="my_requests.php?status=Pending Approval"
            class="stats-card pending text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-clock stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['pending']; ?>

                    </h3>

                    <span>Pending Approval</span>

                </div>

            </a>

        </div>



        <!-- APPROVED -->

        <div class="col-xl-3 col-md-6">

            <a href="my_requests.php?status=Approved"
            class="stats-card approved text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-circle-check stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['approved']; ?>

                    </h3>

                    <span>Approved</span>

                </div>

            </a>

        </div>



        <!-- CLOSED -->

        <div class="col-xl-3 col-md-6">

            <a href="my_requests.php?status=Closed"
            class="stats-card closed text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-lock stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['closed']; ?>

                    </h3>

                    <span>Closed</span>

                </div>

            </a>

        </div>

    </div>



    <!-- ======================================
    SECONDARY STATS
    ====================================== -->

    <div class="row g-4 mb-4">


        <!-- COMPLETION PENDING -->

        <div class="col-xl-6 col-md-6">

            <a href="my_requests.php?status=Completion Pending"
            class="stats-card approved text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-file-circle-check stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['completion_pending']; ?>

                    </h3>

                    <span>Completion Pending</span>

                </div>

            </a>

        </div>



        <!-- APPLY ACTIVITY -->

        <div class="col-xl-6 col-md-6">

            <a href="apply_activity.php"
            class="stats-card total-card text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-plus stats-icon"></i>

                </div>

                <div>

                    <h3>

                        New

                    </h3>

                    <span>Apply Activity</span>

                </div>

            </a>

        </div>

    </div>



    <!-- ======================================
    QUICK ACTIONS
    ====================================== -->

    <div class="row g-4">


        <!-- APPLY -->

        <div class="col-lg-4">

            <a href="apply_activity.php"
            class="dashboard-card text-decoration-none h-100">

                <div class="card-icon-wrapper">

                    <i class="fa-solid fa-file-circle-plus card-icon"></i>

                </div>

                <div>

                    <h5>

                        Apply Activity

                    </h5>

                    <p class="mb-0">

                        Submit new FDP, Workshop,
                        Conference, or faculty event requests.

                    </p>

                </div>

            </a>

        </div>



        <!-- MY REQUESTS -->

        <div class="col-lg-4">

            <a href="my_requests.php"
            class="dashboard-card text-decoration-none h-100">

                <div class="card-icon-wrapper">

                    <i class="fa-solid fa-list-check card-icon"></i>

                </div>

                <div>

                    <h5>

                        My Requests

                    </h5>

                    <p class="mb-0">

                        View submitted requests,
                        approval status, and workflow progress.

                    </p>

                </div>

            </a>

        </div>



        <!-- COMPLETION -->

        <div class="col-lg-4">

            <a href="my_requests.php?status=Completion Pending"
            class="dashboard-card text-decoration-none h-100">

                <div class="card-icon-wrapper">

                    <i class="fa-solid fa-upload card-icon"></i>

                </div>

                <div>

                    <h5>

                        Upload Completion

                    </h5>

                    <p class="mb-0">

                        Upload certificates and
                        completion proof for approved activities.

                    </p>

                </div>

            </a>

        </div>

    </div>



    <!-- ======================================
    WORKFLOW INFORMATION
    ====================================== -->

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body">

            <h5 class="mb-3">

                <i class="fa-solid fa-circle-info me-2"></i>

                Faculty Activity Workflow

            </h5>

            <div class="row g-4">


                <div class="col-md-3">

                    <div class="workflow-step">

                        <div class="workflow-badge pending">

                            1

                        </div>

                        <h6 class="mt-3">

                            Submit Request

                        </h6>

                        <p class="text-muted small mb-0">

                            Faculty submits FDP,
                            Conference, or Workshop request.

                        </p>

                    </div>

                </div>



                <div class="col-md-3">

                    <div class="workflow-step">

                        <div class="workflow-badge approved">

                            2

                        </div>

                        <h6 class="mt-3">

                            HOD Review

                        </h6>

                        <p class="text-muted small mb-0">

                            HOD reviews and processes
                            the submitted faculty request.

                        </p>

                    </div>

                </div>



                <div class="col-md-3">

                    <div class="workflow-step">

                        <div class="workflow-badge approved">

                            3

                        </div>

                        <h6 class="mt-3">

                            Completion Pending

                        </h6>

                        <p class="text-muted small mb-0">

                            Upload certificates and
                            event completion documents.

                        </p>

                    </div>

                </div>



                <div class="col-md-3">

                    <div class="workflow-step">

                        <div class="workflow-badge closed">

                            4

                        </div>

                        <h6 class="mt-3">

                            Ticket Closed

                        </h6>

                        <p class="text-muted small mb-0">

                            Activity workflow is completed
                            and archived successfully.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<?php require_once "../../includes/footer.php"; ?>