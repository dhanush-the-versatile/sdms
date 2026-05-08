<?php

require_once "../../includes/role_check.php";
checkRole(['Dean']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE CONFIGURATION
====================================== */

$page_title = "Dean Reports";

$breadcrumb_title = "Reports & Analytics";


/* ======================================
LOAD BREADCRUMB
====================================== */

require_once "../../includes/breadcrumb.php";


/* ======================================
DEFAULT VALUES
====================================== */

$summary = [

    "total" => 0,
    "pending" => 0,
    "approved" => 0,
    "rejected" => 0,
    "returned" => 0,
    "completion_pending" => 0,
    "closed" => 0

];

$departments = [];


/* ======================================
FETCH REPORT DATA
====================================== */

try {

    $response = callAPI(

        FETCH_API,
        "GET",
        [
            "action" => "fetch_dean_reports"
        ]

    );


    if (

        isset($response['status']) &&
        $response['status'] === "success"

    ) {

        $data =
            $response['data'] ?? [];


        $summary =
            array_merge(

                $summary,

                $data['summary'] ?? []

            );


        $departments =
            $data['departments'] ?? [];

    }

}

catch (Exception $e) {

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/dean/assets/dean.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/hod.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/reports.css">


<div class="container-fluid py-4 dean-reports">


    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">

        <div>

            <h2 class="dashboard-title">

                <i class="fa-solid fa-chart-line"></i>

                Reports & Analytics

            </h2>

            <p class="dashboard-subtitle">

                Institution-wide activity monitoring,
                approvals, and department analytics.

            </p>

        </div>

    </div>



    <!-- ======================================
    STATS CARDS
    ====================================== -->

    <div class="row g-4 mb-4">


        <!-- TOTAL -->

        <div class="col-xl-3 col-md-6">

            <div class="stats-card pending">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-layer-group stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$summary['total']; ?>

                    </h3>

                    <span>Total Requests</span>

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

                        <?php echo (int)$summary['pending']; ?>

                    </h3>

                    <span>Pending Requests</span>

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

                        <?php echo (int)$summary['approved']; ?>

                    </h3>

                    <span>Approved Requests</span>

                </div>

            </div>

        </div>



        <!-- REJECTED -->

        <div class="col-xl-3 col-md-6">

            <div class="stats-card rejected">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-circle-xmark stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$summary['rejected']; ?>

                    </h3>

                    <span>Rejected Requests</span>

                </div>

            </div>

        </div>



        <!-- RETURNED -->

        <div class="col-xl-4 col-md-6">

            <div class="stats-card pending">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-rotate-left stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$summary['returned']; ?>

                    </h3>

                    <span>Returned Requests</span>

                </div>

            </div>

        </div>



        <!-- COMPLETION PENDING -->

        <div class="col-xl-4 col-md-6">

            <div class="stats-card approved">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-file-circle-check stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$summary['completion_pending']; ?>

                    </h3>

                    <span>Completion Pending</span>

                </div>

            </div>

        </div>



        <!-- CLOSED -->

        <div class="col-xl-4 col-md-6">

            <div class="stats-card closed">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-lock stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$summary['closed']; ?>

                    </h3>

                    <span>Closed Requests</span>

                </div>

            </div>

        </div>

    </div>



    <!-- ======================================
    DEPARTMENT TABLE
    ====================================== -->

    <div class="card border-0 shadow-sm">

        <div class="card-body">


            <!-- HEADER -->

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <h5 class="mb-0">

                    Department-wise Activity Summary

                </h5>

                <span class="badge bg-primary px-3 py-2">

                    Departments:
                    <?php echo count($departments); ?>

                </span>

            </div>



            <!-- TABLE -->

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">

                                #

                            </th>

                            <th>

                                Department

                            </th>

                            <th>

                                Total Requests

                            </th>

                            <th>

                                Pending

                            </th>

                            <th>

                                Approved

                            </th>

                            <th>

                                Rejected

                            </th>

                            <th>

                                Closed

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if (!empty($departments)): ?>

                            <?php

                            $count = 1;

                            foreach ($departments as $dept):

                            ?>

                            <tr>

                                <td>

                                    <strong>

                                        <?php echo $count++; ?>

                                    </strong>

                                </td>


                                <!-- DEPARTMENT -->

                                <td>

                                    <div class="fw-semibold">

                                        <?php echo htmlspecialchars(
                                            $dept['dept_name'] ?? 'N/A'
                                        ); ?>

                                    </div>

                                </td>


                                <!-- TOTAL -->

                                <td>

                                    <span class="badge bg-primary px-3 py-2">

                                        <?php echo (int)($dept['total'] ?? 0); ?>

                                    </span>

                                </td>


                                <!-- PENDING -->

                                <td>

                                    <span class="badge bg-warning text-dark px-3 py-2">

                                        <?php echo (int)($dept['pending'] ?? 0); ?>

                                    </span>

                                </td>


                                <!-- APPROVED -->

                                <td>

                                    <span class="badge bg-success px-3 py-2">

                                        <?php echo (int)($dept['approved'] ?? 0); ?>

                                    </span>

                                </td>


                                <!-- REJECTED -->

                                <td>

                                    <span class="badge bg-danger px-3 py-2">

                                        <?php echo (int)($dept['rejected'] ?? 0); ?>

                                    </span>

                                </td>


                                <!-- CLOSED -->

                                <td>

                                    <span class="badge bg-dark px-3 py-2">

                                        <?php echo (int)($dept['closed'] ?? 0); ?>

                                    </span>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="7"
                                class="text-center py-5 text-muted">

                                    <i class="fa-solid fa-folder-open fa-2x mb-3"></i>

                                    <br>

                                    No department analytics available.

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