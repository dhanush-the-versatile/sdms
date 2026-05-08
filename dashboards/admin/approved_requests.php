<?php

require_once "../../includes/role_check.php";
checkRole(['Admin']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE TITLE & BREADCRUMB
====================================== */

$page_title = "Approved Requests";

$breadcrumb_title = "Approved Requests";


/* ======================================
FETCH APPROVED REQUESTS
====================================== */

$tickets = [];

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [
            "action" => "fetch_requests_by_status",
            "status" => "Approved"
        ]
    );

    if (
        isset($response['status']) &&
        $response['status'] === "success"
    ) {

        $tickets =
            $response['tickets'] ?? [];

    }

}

catch (Exception $e) {

    $tickets = [];

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/admin/assets/admin1.css">


<div class="container-fluid py-4">


    <!-- ======================================
    BREADCRUMB
    ====================================== -->

    <?php require_once "../../includes/breadcrumb.php"; ?>



    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">

        <h2 class="dashboard-title">

            <i class="fa-solid fa-circle-check"></i>

            Approved Requests

        </h2>

        <p class="dashboard-subtitle">

            View and monitor all approved
            institutional activity requests.

        </p>

    </div>



    <!-- ======================================
    REQUEST TABLE CARD
    ====================================== -->

    <div class="card admin-card border-0 shadow-sm">

        <div class="card-body">


            <!-- ======================================
            TABLE HEADER
            ====================================== -->

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <h5 class="mb-0">

                    Approved Activity Records

                </h5>


                <span class="badge bg-success px-3 py-2">

                    Total Approved:
                    <?php echo count($tickets); ?>

                </span>

            </div>



            <!-- ======================================
            REQUEST TABLE
            ====================================== -->

            <div class="table-responsive">

                <table class="table admin-table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">

                                #

                            </th>

                            <th>

                                Student / Faculty

                            </th>

                            <th>

                                Event

                            </th>

                            <th>

                                College / Company

                            </th>

                            <th>

                                Activity Type

                            </th>

                            <th>

                                Department

                            </th>

                            <th width="180">

                                Status

                            </th>

                            <th width="180">

                                Duration

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if (!empty($tickets)): ?>

                            <?php foreach ($tickets as $index => $ticket): ?>

                                <tr>


                                    <!-- SERIAL NUMBER -->

                                    <td>

                                        <strong>

                                            <?php echo $index + 1; ?>

                                        </strong>

                                    </td>



                                    <!-- USER -->

                                    <td>

                                        <a href="student_history.php?user_id=<?php echo urlencode($ticket['user_id']); ?>"
                                        class="fw-semibold text-decoration-none">

                                            <i class="fa-solid fa-user me-1"></i>

                                            <?php echo htmlspecialchars($ticket['student_name'] ?? 'N/A'); ?>

                                        </a>

                                    </td>



                                    <!-- EVENT -->

                                    <td>

                                        <div class="fw-semibold">

                                            <?php echo htmlspecialchars($ticket['event_name'] ?? 'N/A'); ?>

                                        </div>

                                    </td>



                                    <!-- COLLEGE / COMPANY -->

                                    <td>

                                        <?php echo htmlspecialchars($ticket['college_name'] ?? 'N/A'); ?>

                                    </td>



                                    <!-- ACTIVITY TYPE -->

                                    <td>

                                        <span class="badge bg-info text-dark px-3 py-2">

                                            <?php echo htmlspecialchars($ticket['event_type'] ?? 'N/A'); ?>

                                        </span>

                                    </td>



                                    <!-- DEPARTMENT -->

                                    <td>

                                        <?php echo htmlspecialchars($ticket['dept_name'] ?? 'N/A'); ?>

                                    </td>



                                    <!-- STATUS -->

                                    <td>

                                        <span class="badge bg-success px-3 py-2">

                                            <i class="fa-solid fa-circle-check me-1"></i>

                                            <?php echo htmlspecialchars($ticket['status'] ?? 'N/A'); ?>

                                        </span>

                                    </td>



                                    <!-- DURATION -->

                                    <td>

                                        <small class="text-muted">

                                            <i class="fa-solid fa-calendar-days me-1"></i>

                                            <?php echo htmlspecialchars($ticket['start_date'] ?? ''); ?>

                                            <br>

                                            <span class="ms-4">

                                                to

                                            </span>

                                            <br>

                                            <i class="fa-solid fa-calendar-days me-1"></i>

                                            <?php echo htmlspecialchars($ticket['end_date'] ?? ''); ?>

                                        </small>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <!-- EMPTY STATE -->

                            <tr>

                                <td colspan="8"
                                class="text-center py-5 text-muted">

                                    <div class="d-flex flex-column align-items-center">

                                        <i class="fa-solid fa-circle-check fa-3x mb-3"></i>

                                        <h5 class="mb-2">

                                            No Approved Requests

                                        </h5>

                                        <p class="mb-0">

                                            No approved activity requests found currently.

                                        </p>

                                    </div>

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