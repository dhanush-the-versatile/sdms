<?php

require_once "../../includes/role_check.php";
checkRole(['HOD']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE CONFIGURATION
====================================== */

$page_title = "Department Reports";

$breadcrumb_title = "Department Reports";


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
    "returned" => 0,
    "rejected" => 0,
    "completion_pending" => 0,
    "closed" => 0

];


/* ======================================
FETCH REPORT DATA
====================================== */

try {

    $response = callAPI(

        FETCH_API,
        "GET",
        [

            "action" => "hod_reports",

            "department_id" =>
                $_SESSION['department_id']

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
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/hod.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/dashboard.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/reports.css">


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<div class="container-fluid py-4 hod-reports-page">


    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">

        <div>

            <h2 class="dashboard-title">

                <i class="fa-solid fa-chart-line"></i>

                Department Reports

            </h2>

            <p class="dashboard-subtitle">

                Monitor departmental approvals,
                workflow progress, and activity analytics.

            </p>

        </div>

    </div>



    <!-- ======================================
    PRIMARY STATS
    ====================================== -->

    <div class="row g-4 mb-4">


        <!-- TOTAL -->

        <div class="col-xl-3 col-md-6">

            <div class="stats-card total-card">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-layer-group stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php

                        echo
                        (int)$stats['total'];

                        ?>

                    </h3>

                    <span>

                        Total Requests

                    </span>

                </div>

            </div>

        </div>



        <!-- PENDING -->

        <div class="col-xl-3 col-md-6">

            <div class="stats-card pending">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-clock stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php

                        echo
                        (int)$stats['pending'];

                        ?>

                    </h3>

                    <span>

                        Pending Requests

                    </span>

                </div>

            </div>

        </div>



        <!-- APPROVED -->

        <div class="col-xl-3 col-md-6">

            <div class="stats-card approved">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-circle-check stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php

                        echo
                        (int)$stats['approved'];

                        ?>

                    </h3>

                    <span>

                        Approved Requests

                    </span>

                </div>

            </div>

        </div>



        <!-- CLOSED -->

        <div class="col-xl-3 col-md-6">

            <div class="stats-card closed">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-lock stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php

                        echo
                        (int)$stats['closed'];

                        ?>

                    </h3>

                    <span>

                        Closed Requests

                    </span>

                </div>

            </div>

        </div>

    </div>



    <!-- ======================================
    SECONDARY STATS
    ====================================== -->

    <div class="row g-4 mb-4">


        <!-- RETURNED -->

        <div class="col-xl-4 col-md-6">

            <div class="stats-card returned">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-rotate-left stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php

                        echo
                        (int)$stats['returned'];

                        ?>

                    </h3>

                    <span>

                        Returned Requests

                    </span>

                </div>

            </div>

        </div>



        <!-- REJECTED -->

        <div class="col-xl-4 col-md-6">

            <div class="stats-card rejected">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-circle-xmark stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php

                        echo
                        (int)$stats['rejected'];

                        ?>

                    </h3>

                    <span>

                        Rejected Requests

                    </span>

                </div>

            </div>

        </div>



        <!-- COMPLETION PENDING -->

        <div class="col-xl-4 col-md-6">

            <div class="stats-card pending">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-file-circle-check stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php

                        echo
                        (int)$stats['completion_pending'];

                        ?>

                    </h3>

                    <span>

                        Completion Pending

                    </span>

                </div>

            </div>

        </div>

    </div>



    <!-- ======================================
    CHARTS SECTION
    ====================================== -->

    <div class="row g-4">


        <!-- BAR CHART -->

        <div class="col-lg-8">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <div class="d-flex justify-content-between align-items-center mb-4">

                        <h5 class="mb-0">

                            Activity Status Overview

                        </h5>

                        <span class="badge bg-primary px-3 py-2">

                            Department Analytics

                        </span>

                    </div>

                    <canvas id="statusChart"
                    height="120"></canvas>

                </div>

            </div>

        </div>



        <!-- QUICK SUMMARY -->

        <div class="col-lg-4">

            <div class="card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h5 class="mb-4">

                        Workflow Summary

                    </h5>

                    <div class="report-summary-list">


                        <div class="summary-item">

                            <div>

                                <i class="fa-solid fa-clock text-warning me-2"></i>

                                Pending Reviews

                            </div>

                            <strong>

                                <?php echo (int)$stats['pending']; ?>

                            </strong>

                        </div>



                        <div class="summary-item">

                            <div>

                                <i class="fa-solid fa-circle-check text-success me-2"></i>

                                Approved Activities

                            </div>

                            <strong>

                                <?php echo (int)$stats['approved']; ?>

                            </strong>

                        </div>



                        <div class="summary-item">

                            <div>

                                <i class="fa-solid fa-file-circle-check text-info me-2"></i>

                                Completion Pending

                            </div>

                            <strong>

                                <?php echo (int)$stats['completion_pending']; ?>

                            </strong>

                        </div>



                        <div class="summary-item">

                            <div>

                                <i class="fa-solid fa-lock text-dark me-2"></i>

                                Closed Requests

                            </div>

                            <strong>

                                <?php echo (int)$stats['closed']; ?>

                            </strong>

                        </div>



                        <div class="summary-item">

                            <div>

                                <i class="fa-solid fa-rotate-left text-warning me-2"></i>

                                Returned Requests

                            </div>

                            <strong>

                                <?php echo (int)$stats['returned']; ?>

                            </strong>

                        </div>



                        <div class="summary-item border-0">

                            <div>

                                <i class="fa-solid fa-circle-xmark text-danger me-2"></i>

                                Rejected Requests

                            </div>

                            <strong>

                                <?php echo (int)$stats['rejected']; ?>

                            </strong>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- ======================================
    WORKFLOW INFO
    ====================================== -->

    <div class="card border-0 shadow-sm mt-4">

        <div class="card-body">

            <h5 class="mb-3">

                <i class="fa-solid fa-circle-info me-2"></i>

                Department Workflow Insights

            </h5>

            <div class="row g-4">


                <div class="col-md-3">

                    <div class="workflow-step">

                        <div class="workflow-badge pending">

                            1

                        </div>

                        <h6 class="mt-3">

                            Submission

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

                            HOD Approval

                        </h6>

                        <p class="text-muted small mb-0">

                            Department approval workflow is processed.

                        </p>

                    </div>

                </div>



                <div class="col-md-3">

                    <div class="workflow-step">

                        <div class="workflow-badge pending">

                            3

                        </div>

                        <h6 class="mt-3">

                            Completion Review

                        </h6>

                        <p class="text-muted small mb-0">

                            Certificates and proofs are reviewed.

                        </p>

                    </div>

                </div>



                <div class="col-md-3">

                    <div class="workflow-step">

                        <div class="workflow-badge closed">

                            4

                        </div>

                        <h6 class="mt-3">

                            Closure

                        </h6>

                        <p class="text-muted small mb-0">

                            Activity ticket is archived successfully.

                        </p>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



<!-- ======================================
CHART SCRIPT
====================================== -->

<script>

const ctx =
document.getElementById(
    'statusChart'
).getContext('2d');


new Chart(ctx, {

    type: 'bar',

    data: {

        labels: [

            'Pending',
            'Approved',
            'Returned',
            'Rejected',
            'Completion Pending',
            'Closed'

        ],

        datasets: [

            {

                label: 'Department Activities',

                data: [

                    <?php echo (int)$stats['pending']; ?>,
                    <?php echo (int)$stats['approved']; ?>,
                    <?php echo (int)$stats['returned']; ?>,
                    <?php echo (int)$stats['rejected']; ?>,
                    <?php echo (int)$stats['completion_pending']; ?>,
                    <?php echo (int)$stats['closed']; ?>

                ],

                borderWidth: 1,
                borderRadius: 8

            }

        ]

    },

    options: {

        responsive: true,

        plugins: {

            legend: {

                display: false

            }

        },

        scales: {

            y: {

                beginAtZero: true,
                ticks: {

                    precision: 0

                }

            }

        }

    }

});

</script>


<?php require_once "../../includes/footer.php"; ?>