<?php

require_once "../../includes/role_check.php";
checkRole(['HOD']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE CONFIGURATION
====================================== */

$page_title = "HOD Dashboard";

$breadcrumb_title = "HOD Dashboard";


/* ======================================
LOAD BREADCRUMB
====================================== */

require_once "../../includes/breadcrumb.php";


/* ======================================
DEFAULT STATS
====================================== */

$stats = [

    "pending" => 0,
    "approved" => 0,
    "returned" => 0,
    "rejected" => 0,
    "completion_pending" => 0,
    "closed" => 0

];


/* ======================================
FETCH HOD STATS
====================================== */

try {

    $response = callAPI(

        FETCH_API,
        "GET",
        [

            "action" => "hod_ticket_stats",

            "department_id" =>
                $_SESSION['department_id']

        ]

    );

    if (

        isset($response['status']) &&
        $response['status'] === "success"

    ) {

        $stats = array_merge(

            $stats,

            $response['stats'] ?? []

        );

    }

}

catch (Exception $e) {

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/hod.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/dashboard.css">


<div class="container-fluid py-4 hod-dashboard">


    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">

        <div>

            <h2 class="dashboard-title">

                <i class="fa-solid fa-user-tie"></i>

                HOD Dashboard

            </h2>

            <p class="dashboard-subtitle">

                Manage departmental activity approvals,
                completion reviews, and analytics.

            </p>

        </div>

    </div>



    <!-- ======================================
    PRIMARY STATS
    ====================================== -->

    <div class="row g-4 mb-4">


        <!-- PENDING -->

        <div class="col-xl-3 col-md-6">

            <a href="approve_requests.php"
            class="stats-card pending text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-clock stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['pending']; ?>

                    </h3>

                    <span>

                        Pending Requests

                    </span>

                </div>

            </a>

        </div>



        <!-- APPROVED -->

        <div class="col-xl-3 col-md-6">

            <a href="reports.php"
            class="stats-card approved text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-circle-check stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['approved']; ?>

                    </h3>

                    <span>

                        Approved Requests

                    </span>

                </div>

            </a>

        </div>



        <!-- RETURNED -->

        <div class="col-xl-3 col-md-6">

            <a href="reports.php"
            class="stats-card returned text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-rotate-left stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['returned']; ?>

                    </h3>

                    <span>

                        Returned Requests

                    </span>

                </div>

            </a>

        </div>



        <!-- REJECTED -->

        <div class="col-xl-3 col-md-6">

            <a href="reports.php"
            class="stats-card rejected text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-circle-xmark stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['rejected']; ?>

                    </h3>

                    <span>

                        Rejected Requests

                    </span>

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

            <a href="completion_reviews.php"
            class="stats-card approved text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-file-circle-check stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['completion_pending']; ?>

                    </h3>

                    <span>

                        Completion Pending

                    </span>

                </div>

            </a>

        </div>



        <!-- CLOSED -->

        <div class="col-xl-6 col-md-6">

            <a href="reports.php"
            class="stats-card closed text-decoration-none">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-lock stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$stats['closed']; ?>

                    </h3>

                    <span>

                        Closed Requests

                    </span>

                </div>

            </a>

        </div>

    </div>



    <!-- ======================================
    QUICK ACTIONS
    ====================================== -->

    <div class="row g-4">


        <!-- APPROVE -->

        <div class="col-lg-3 col-md-6">

            <a href="approve_requests.php"
            class="dashboard-card text-decoration-none h-100">

                <div class="card-icon-wrapper">

                    <i class="fa-solid fa-list-check card-icon"></i>

                </div>

                <div>

                    <h5>

                        Approve Requests

                    </h5>

                    <p>

                        Review pending student and faculty requests.

                    </p>

                </div>

            </a>

        </div>



        <!-- ACTIVITIES -->

        <div class="col-lg-3 col-md-6">

            <a href="department_activities.php"
            class="dashboard-card text-decoration-none h-100">

                <div class="card-icon-wrapper">

                    <i class="fa-solid fa-building card-icon"></i>

                </div>

                <div>

                    <h5>

                        Department Activities

                    </h5>

                    <p>

                        View department-wise activity submissions.

                    </p>

                </div>

            </a>

        </div>



        <!-- COMPLETION -->

        <div class="col-lg-3 col-md-6">

            <a href="completion_reviews.php"
            class="dashboard-card text-decoration-none h-100">

                <div class="card-icon-wrapper">

                    <i class="fa-solid fa-file-circle-check card-icon"></i>

                </div>

                <div>

                    <h5>

                        Completion Reviews

                    </h5>

                    <p>

                        Validate certificates and completion proofs.

                    </p>

                </div>

            </a>

        </div>



        <!-- REPORTS -->

        <div class="col-lg-3 col-md-6">

            <a href="reports.php"
            class="dashboard-card text-decoration-none h-100">

                <div class="card-icon-wrapper">

                    <i class="fa-solid fa-chart-line card-icon"></i>

                </div>

                <div>

                    <h5>

                        Department Reports

                    </h5>

                    <p>

                        Monitor analytics and departmental statistics.

                    </p>

                </div>

            </a>

        </div>

    </div>



    <!-- ======================================
    WORKFLOW
    ====================================== -->

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body">

            <h5 class="mb-3">

                <i class="fa-solid fa-circle-info me-2"></i>

                Department Workflow

            </h5>

            <div class="row g-4">


                <div class="col-md-3">

                    <div class="workflow-step">

                        <div class="workflow-badge pending">

                            1

                        </div>

                        <h6 class="mt-3">

                            Request Submitted

                        </h6>

                        <p class="text-muted small mb-0">

                            Student or faculty submits activity request.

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

                            HOD reviews and processes department requests.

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

                            Waiting for certificate and completion uploads.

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

                            Activity workflow completed successfully.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<?php require_once "../../includes/footer.php"; ?>