<?php

require_once "../../includes/role_check.php";
checkRole(['Principal']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE TITLE & BREADCRUMB
====================================== */

$page_title = "Total Requests";

$breadcrumb_title = "Total Requests";


/* ======================================
FETCH ALL REQUESTS
====================================== */

$tickets = [];

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [
            "action" => "fetch_all_requests"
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

    <!--?php require_once "../../includes/breadcrumb.php"; ?>-->



    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">

        <h2 class="dashboard-title">

            <i class="fa-solid fa-ticket"></i>

            Total Requests

        </h2>

        <p class="dashboard-subtitle">

            View and monitor all activity requests
            submitted across the institution.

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

                    Institutional Request Records

                </h5>


                <span class="badge bg-primary px-3 py-2">

                    Total Requests:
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

                                        <a href="student_history_p.php?user_id=<?php echo urlencode($ticket['user_id']); ?>"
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



                                    <!-- COLLEGE -->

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

                                        <?php

                                        $status =
                                            $ticket['status'] ?? '';

                                        $badgeClass =
                                            "secondary";

                                        if ($status === "Approved") {

                                            $badgeClass = "success";

                                        }

                                        elseif ($status === "Rejected") {

                                            $badgeClass = "danger";

                                        }

                                        elseif ($status === "Pending Approval") {

                                            $badgeClass = "warning text-dark";

                                        }

                                        elseif ($status === "Closed") {

                                            $badgeClass = "dark";

                                        }

                                        elseif ($status === "Returned") {

                                            $badgeClass = "info text-dark";

                                        }

                                        elseif ($status === "Completion Pending") {

                                            $badgeClass = "primary";

                                        }

                                        ?>

                                        <span class="badge bg-<?php echo $badgeClass; ?> px-3 py-2">

                                            <?php echo htmlspecialchars($status); ?>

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

                                        <i class="fa-solid fa-folder-open fa-3x mb-3"></i>

                                        <h5 class="mb-2">

                                            No Requests Found

                                        </h5>

                                        <p class="mb-0">

                                            No activity requests are available currently.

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