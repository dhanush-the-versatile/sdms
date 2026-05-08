<?php

require_once "../../includes/role_check.php";
checkRole(['Dean']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE CONFIGURATION
====================================== */

$page_title = "Dean Dashboard";
$breadcrumb_title = "Dean Dashboard";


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

$pendingRequests = [];


/* ======================================
FETCH DEAN DASHBOARD DATA
====================================== */

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [
            "action" => "fetch_dean_dashboard"
        ]
    );

    if (
        isset($response['status']) &&
        $response['status'] === "success"
    ) {

        $data = $response['data'] ?? [];

        $summary = array_merge($summary, $data['summary'] ?? []);
        $pendingRequests = $data['pending_requests'] ?? [];
    }

} catch (Exception $e) {
    // Keep defaults
}

?>

<link rel="stylesheet" href="<?php echo BASE_URL; ?>/dashboards/dean/assets/dean.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/dashboards/hod/assets/hod.css">
<link rel="stylesheet" href="<?php echo BASE_URL; ?>/dashboards/hod/assets/dashboard.css">

<div class="container-fluid py-4 dean-dashboard">

    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">
        <div>
            <h2 class="dashboard-title">
                <i class="fa-solid fa-user-tie"></i>
                Dean Dashboard
            </h2>

            <p class="dashboard-subtitle">
                Final approval desk for Dean-routed institutional activity requests.
            </p>
        </div>
    </div>

    <!-- ======================================
    STATS CARDS
    ====================================== -->

    <div class="row g-4 mb-4">

        <!-- TOTAL -->
        <div class="col-xl-3 col-md-6">
            <a href="<?php echo BASE_URL; ?>/dashboards/dean/reports.php"
               class="stats-card pending text-decoration-none">
                <div class="stats-icon-wrapper">
                    <i class="fa-solid fa-layer-group stats-icon"></i>
                </div>
                <div>
                    <h3><?php echo (int)$summary['total']; ?></h3>
                    <span>Total Requests</span>
                </div>
            </a>
        </div>

        <!-- PENDING -->
        <div class="col-xl-3 col-md-6">
            <a href="<?php echo BASE_URL; ?>/dashboards/dean/approve_requests.php"
               class="stats-card approved text-decoration-none">
                <div class="stats-icon-wrapper">
                    <i class="fa-solid fa-clock stats-icon"></i>
                </div>
                <div>
                    <h3><?php echo (int)$summary['pending']; ?></h3>
                    <span>Pending Requests</span>
                </div>
            </a>
        </div>

        <!-- APPROVED -->
        <div class="col-xl-3 col-md-6">
            <a href="<?php echo BASE_URL; ?>/dashboards/dean/reports.php"
               class="stats-card approved text-decoration-none">
                <div class="stats-icon-wrapper">
                    <i class="fa-solid fa-circle-check stats-icon"></i>
                </div>
                <div>
                    <h3><?php echo (int)$summary['approved']; ?></h3>
                    <span>Approved Requests</span>
                </div>
            </a>
        </div>

        <!-- REJECTED -->
        <div class="col-xl-3 col-md-6">
            <a href="<?php echo BASE_URL; ?>/dashboards/dean/reports.php"
               class="stats-card rejected text-decoration-none">
                <div class="stats-icon-wrapper">
                    <i class="fa-solid fa-circle-xmark stats-icon"></i>
                </div>
                <div>
                    <h3><?php echo (int)$summary['rejected']; ?></h3>
                    <span>Rejected Requests</span>
                </div>
            </a>
        </div>

        <!-- RETURNED -->
        <div class="col-xl-4 col-md-6">
            <a href="<?php echo BASE_URL; ?>/dashboards/dean/reports.php"
               class="stats-card pending text-decoration-none">
                <div class="stats-icon-wrapper">
                    <i class="fa-solid fa-rotate-left stats-icon"></i>
                </div>
                <div>
                    <h3><?php echo (int)$summary['returned']; ?></h3>
                    <span>Returned Requests</span>
                </div>
            </a>
        </div>

        <!-- COMPLETION PENDING -->
        <div class="col-xl-4 col-md-6">
            <a href="<?php echo BASE_URL; ?>/dashboards/dean/reports.php"
               class="stats-card approved text-decoration-none">
                <div class="stats-icon-wrapper">
                    <i class="fa-solid fa-file-circle-check stats-icon"></i>
                </div>
                <div>
                    <h3><?php echo (int)$summary['completion_pending']; ?></h3>
                    <span>Completion Pending</span>
                </div>
            </a>
        </div>

        <!-- CLOSED -->
        <div class="col-xl-4 col-md-6">
            <a href="<?php echo BASE_URL; ?>/dashboards/dean/reports.php"
               class="stats-card closed text-decoration-none">
                <div class="stats-icon-wrapper">
                    <i class="fa-solid fa-lock stats-icon"></i>
                </div>
                <div>
                    <h3><?php echo (int)$summary['closed']; ?></h3>
                    <span>Closed Requests</span>
                </div>
            </a>
        </div>

    </div>

    <!-- ======================================
    QUICK ACTIONS
    ====================================== -->

    <div class="row g-4">

        <div class="col-lg-6">
            <a href="<?php echo BASE_URL; ?>/dashboards/dean/approve_requests.php"
               class="dashboard-card text-decoration-none h-100">
                <div class="card-icon-wrapper">
                    <i class="fa-solid fa-list-check card-icon"></i>
                </div>
                <div>
                    <h5>Approve Requests</h5>
                    <p class="mb-0">
                        Review Dean-routed requests and take approval action.
                    </p>
                </div>
            </a>
        </div>

        <div class="col-lg-6">
            <a href="<?php echo BASE_URL; ?>/dashboards/dean/reports.php"
               class="dashboard-card text-decoration-none h-100">
                <div class="card-icon-wrapper">
                    <i class="fa-solid fa-chart-line card-icon"></i>
                </div>
                <div>
                    <h5>Reports & Analytics</h5>
                    <p class="mb-0">
                        Monitor Dean-level approvals, trends, and summaries.
                    </p>
                </div>
            </a>
        </div>

    </div>

    <!-- ======================================
    PENDING REQUESTS TABLE
    ====================================== -->

    <div class="card border-0 shadow-sm mt-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
                <h5 class="mb-0">
                    Pending Dean Requests
                </h5>

                <span class="badge bg-primary px-3 py-2">
                    Total:
                    <?php echo count($pendingRequests); ?>
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Student / Faculty</th>
                            <th>Event</th>
                            <th>Activity Type</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Duration</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($pendingRequests)): ?>
                            <?php foreach ($pendingRequests as $index => $ticket): ?>
                                <tr>
                                    <td><?php echo $index + 1; ?></td>
                                    <td>
                                        <div class="fw-semibold">
                                            <?php echo htmlspecialchars($ticket['student_name'] ?? 'N/A'); ?>
                                        </div>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($ticket['event_name'] ?? 'N/A'); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark px-3 py-2">
                                            <?php echo htmlspecialchars($ticket['event_type'] ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php echo htmlspecialchars($ticket['dept_name'] ?? 'N/A'); ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-warning text-dark px-3 py-2">
                                            <?php echo htmlspecialchars($ticket['status'] ?? 'N/A'); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?php echo htmlspecialchars($ticket['start_date'] ?? ''); ?>
                                            <br>
                                            to
                                            <br>
                                            <?php echo htmlspecialchars($ticket['end_date'] ?? ''); ?>
                                        </small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    No pending dean requests found.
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