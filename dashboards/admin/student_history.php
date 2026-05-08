<?php

require_once "../../includes/role_check.php";
checkRole(['Admin','Principal']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE TITLE
====================================== */

$page_title = "Student Activity History";

$breadcrumb_parent = "Pending Requests";

$breadcrumb_title = "Student History";


/* ======================================
VALIDATE USER ID
====================================== */

$user_id =
    $_GET['user_id'] ?? '';

if (empty($user_id)) {

    echo "

    <div class='container py-5'>

        <div class='alert alert-danger shadow-sm'>

            <i class='fa-solid fa-triangle-exclamation me-2'></i>

            Invalid user request.

        </div>

    </div>

    ";

    require_once "../../includes/footer.php";

    exit;

}


/* ======================================
FETCH USER HISTORY
====================================== */

$user = [];
$history = [];

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [
            "action" => "fetch_user_history",
            "user_id" => $user_id
        ]
    );

    if (
        isset($response['status']) &&
        $response['status'] === "success"
    ) {

        $user =
            $response['user'] ?? [];

        $history =
            $response['history'] ?? [];

    }

}

catch (Exception $e) {

    $history = [];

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

            <i class="fa-solid fa-clock-rotate-left"></i>

            Activity History

        </h2>

        <p class="dashboard-subtitle">

            Complete activity request history
            of the selected student/faculty.

        </p>

    </div>



    <!-- ======================================
    USER PROFILE CARD
    ====================================== -->

    <div class="card admin-card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="row g-4">


                <!-- FULL NAME -->

                <div class="col-lg-4 col-md-6">

                    <div class="border rounded-3 p-3 h-100">

                        <small class="text-muted d-block mb-1">

                            Full Name

                        </small>

                        <h5 class="mb-0 fw-semibold">

                            <?php echo htmlspecialchars($user['name'] ?? 'N/A'); ?>

                        </h5>

                    </div>

                </div>



                <!-- EMAIL -->

                <div class="col-lg-4 col-md-6">

                    <div class="border rounded-3 p-3 h-100">

                        <small class="text-muted d-block mb-1">

                            Email Address

                        </small>

                        <h6 class="mb-0">

                            <?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?>

                        </h6>

                    </div>

                </div>



                <!-- DEPARTMENT -->

                <div class="col-lg-4 col-md-6">

                    <div class="border rounded-3 p-3 h-100">

                        <small class="text-muted d-block mb-1">

                            Department

                        </small>

                        <h6 class="mb-0">

                            <?php echo htmlspecialchars($user['dept_name'] ?? 'N/A'); ?>

                        </h6>

                    </div>

                </div>



                <!-- SECTION -->

                <div class="col-lg-4 col-md-6">

                    <div class="border rounded-3 p-3 h-100">

                        <small class="text-muted d-block mb-1">

                            Section

                        </small>

                        <h6 class="mb-0">

                            <?php echo htmlspecialchars($user['section'] ?? 'N/A'); ?>

                        </h6>

                    </div>

                </div>



                <!-- ROLL NUMBER -->

                <div class="col-lg-4 col-md-6">

                    <div class="border rounded-3 p-3 h-100">

                        <small class="text-muted d-block mb-1">

                            Roll Number

                        </small>

                        <h6 class="mb-0">

                            <?php echo htmlspecialchars($user['roll_number'] ?? 'N/A'); ?>

                        </h6>

                    </div>

                </div>



                <!-- TOTAL ACTIVITIES -->

                <div class="col-lg-4 col-md-6">

                    <div class="border rounded-3 p-3 h-100">

                        <small class="text-muted d-block mb-1">

                            Total Activities

                        </small>

                        <h5 class="mb-0 fw-semibold">

                            <?php echo count($history); ?>

                        </h5>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- ======================================
    HISTORY TABLE CARD
    ====================================== -->

    <div class="card admin-card border-0 shadow-sm">

        <div class="card-body">


            <!-- ======================================
            TABLE HEADER
            ====================================== -->

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <h5 class="mb-0">

                    Activity Records

                </h5>


                <span class="badge bg-primary px-3 py-2">

                    Total Records:
                    <?php echo count($history); ?>

                </span>

            </div>



            <!-- ======================================
            HISTORY TABLE
            ====================================== -->

            <div class="table-responsive">

                <table class="table admin-table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">

                                #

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

                            <th width="180">

                                Status

                            </th>

                            <th width="180">

                                Certificate

                            </th>

                            <th width="180">

                                Duration

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php if (!empty($history)): ?>

                            <?php foreach ($history as $index => $row): ?>

                                <tr>


                                    <!-- SERIAL NUMBER -->

                                    <td>

                                        <strong>

                                            <?php echo $index + 1; ?>

                                        </strong>

                                    </td>



                                    <!-- EVENT -->

                                    <td>

                                        <div class="fw-semibold">

                                            <?php echo htmlspecialchars($row['event_name'] ?? 'N/A'); ?>

                                        </div>

                                    </td>



                                    <!-- COLLEGE -->

                                    <td>

                                        <?php echo htmlspecialchars($row['college_name'] ?? 'N/A'); ?>

                                    </td>



                                    <!-- ACTIVITY TYPE -->

                                    <td>

                                        <span class="badge bg-info text-dark px-3 py-2">

                                            <?php echo htmlspecialchars($row['event_type'] ?? 'N/A'); ?>

                                        </span>

                                    </td>



                                    <!-- STATUS -->

                                    <td>

                                        <?php

                                        $status =
                                            $row['status'] ?? '';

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

                                        ?>

                                        <span class="badge bg-<?php echo $badgeClass; ?> px-3 py-2">

                                            <?php echo htmlspecialchars($status); ?>

                                        </span>

                                    </td>



                                    <!-- CERTIFICATE -->

                                    <td>

                                        <?php if (!empty($row['certificate'])): ?>

                                            <a href="<?php echo htmlspecialchars($row['certificate']); ?>"
                                            target="_blank"
                                            class="btn btn-sm btn-outline-primary">

                                                <i class="fa-solid fa-file-pdf me-1"></i>

                                                View

                                            </a>

                                        <?php else: ?>

                                            <span class="text-muted">

                                                Not Uploaded

                                            </span>

                                        <?php endif; ?>

                                    </td>



                                    <!-- DURATION -->

                                    <td>

                                        <small class="text-muted">

                                            <i class="fa-solid fa-calendar-days me-1"></i>

                                            <?php echo htmlspecialchars($row['start_date'] ?? ''); ?>

                                            <br>

                                            <span class="ms-4">

                                                to

                                            </span>

                                            <br>

                                            <i class="fa-solid fa-calendar-days me-1"></i>

                                            <?php echo htmlspecialchars($row['end_date'] ?? ''); ?>

                                        </small>

                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <!-- EMPTY STATE -->

                            <tr>

                                <td colspan="7"
                                class="text-center py-5 text-muted">

                                    <div class="d-flex flex-column align-items-center">

                                        <i class="fa-solid fa-folder-open fa-3x mb-3"></i>

                                        <h5 class="mb-2">

                                            No Activity History

                                        </h5>

                                        <p class="mb-0">

                                            No activity records found for this user.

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