<?php

require_once "../../includes/role_check.php";
checkRole(['Admin']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
INITIALIZE VARIABLES
====================================== */

$total_users = 0;
$total_departments = 0;
$total_activity_types = 0;
$total_tickets = 0;

$pending_tickets = 0;
$approved_tickets = 0;
$closed_tickets = 0;

$dashboard_error = false;


/* ======================================
FETCH DEPARTMENTS COUNT
====================================== */

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [
            "action" => "departments"
        ]
    );

    if (
        isset($response['status']) &&
        $response['status'] === "success"
    ) {

        $total_departments =
            count($response['departments'] ?? []);

    }

} catch (Exception $e) {

    $dashboard_error = true;

}


/* ======================================
FETCH USERS COUNT
====================================== */

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [
            "action" => "fetch_users"
        ]
    );

    if (
        isset($response['status']) &&
        $response['status'] === "success"
    ) {

        $total_users =
            count($response['users'] ?? []);

    }

} catch (Exception $e) {

    $dashboard_error = true;

}


/* ======================================
FETCH ACTIVITY TYPES COUNT
====================================== */

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [
            "action" => "fetch_ticket_types"
        ]
    );

    if (
        isset($response['status']) &&
        $response['status'] === "success"
    ) {

        $total_activity_types =
            count($response['types'] ?? []);

    }

} catch (Exception $e) {

    $dashboard_error = true;

}


/* ======================================
FETCH REPORTS / TICKET STATS
====================================== */

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [
            "action" => "admin_reports"
        ]
    );

    if (
        isset($response['status']) &&
        $response['status'] === "success"
    ) {

        $data =
            $response['data'] ?? [];

        $total_tickets =
            $data['total'] ?? 0;

        $pending_tickets =
            $data['pending'] ?? 0;

        $approved_tickets =
            $data['approved'] ?? 0;

        $closed_tickets =
            $data['closed'] ?? 0;

    }

} catch (Exception $e) {

    $dashboard_error = true;

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/admin/assets/admin1.css">


<div class="admin-dashboard container-fluid py-3">


<!-- ======================================
PAGE HEADER
====================================== -->

<div class="dashboard-header mb-4">

    <h2 class="dashboard-title">

        <i class="fa-solid fa-user-shield"></i>

        Administrator Dashboard

    </h2>

    <p class="dashboard-subtitle">

        Centralized control panel for managing
        users, departments, activities, approvals,
        and institutional workflow operations.

    </p>

</div>


<!-- ======================================
API WARNING
====================================== -->

<?php if ($dashboard_error): ?>

<div class="alert alert-warning shadow-sm">

    <i class="fa-solid fa-triangle-exclamation me-2"></i>

    Some dashboard statistics could not be loaded properly.

</div>

<?php endif; ?>


<!-- ======================================
PRIMARY STATS
====================================== -->

<div class="row g-3 mb-4">


    <!-- Total Users -->

    <div class="col-12 col-sm-6 col-xl-3">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/manage_users.php"
        class="text-decoration-none">

            <div class="stats-card h-100">

                <div class="stats-icon">

                    <i class="fa-solid fa-users"></i>

                </div>

                <div class="stats-info">

                    <h4>

                        <?php echo $total_users; ?>

                    </h4>

                    <span>

                        Total Users

                    </span>

                </div>

            </div>

        </a>

    </div>


    <!-- Departments -->

    <div class="col-12 col-sm-6 col-xl-3">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/manage_departments.php"
        class="text-decoration-none">

            <div class="stats-card h-100">

                <div class="stats-icon">

                    <i class="fa-solid fa-building"></i>

                </div>

                <div class="stats-info">

                    <h4>

                        <?php echo $total_departments; ?>

                    </h4>

                    <span>

                        Departments

                    </span>

                </div>

            </div>

        </a>

    </div>


    <!-- Activity Types -->

    <div class="col-12 col-sm-6 col-xl-3">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/manage_activity_types.php"
        class="text-decoration-none">

            <div class="stats-card h-100">

                <div class="stats-icon">

                    <i class="fa-solid fa-layer-group"></i>

                </div>

                <div class="stats-info">

                    <h4>

                        <?php echo $total_activity_types; ?>

                    </h4>

                    <span>

                        Activity Types

                    </span>

                </div>

            </div>

        </a>

    </div>


    <!-- Total Tickets -->

    <div class="col-12 col-sm-6 col-xl-3">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/total_requests.php"
        class="text-decoration-none">

            <div class="stats-card h-100">

                <div class="stats-icon">

                    <i class="fa-solid fa-ticket"></i>

                </div>

                <div class="stats-info">

                    <h4>

                        <?php echo $total_tickets; ?>

                    </h4>

                    <span>

                        Total Requests

                    </span>

                </div>

            </div>

        </a>

    </div>

</div>


<!-- ======================================
REQUEST STATUS STATS
====================================== -->

<div class="row g-3 mb-5">


    <!-- Pending -->

    <div class="col-12 col-md-4">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/pending_requests.php"
        class="text-decoration-none">

            <div class="stats-card h-100">

                <div class="stats-icon">

                    <i class="fa-solid fa-clock"></i>

                </div>

                <div class="stats-info">

                    <h4>

                        <?php echo $pending_tickets; ?>

                    </h4>

                    <span>

                        Pending Requests

                    </span>

                </div>

            </div>

        </a>

    </div>


    <!-- Approved -->

    <div class="col-12 col-md-4">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/approved_requests.php"
        class="text-decoration-none">

            <div class="stats-card h-100">

                <div class="stats-icon">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

                <div class="stats-info">

                    <h4>

                        <?php echo $approved_tickets; ?>

                    </h4>

                    <span>

                        Approved Requests

                    </span>

                </div>

            </div>

        </a>

    </div>


    <!-- Closed -->

    <div class="col-12 col-md-4">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/closed_requests.php"
        class="text-decoration-none">

            <div class="stats-card h-100">

                <div class="stats-icon">

                    <i class="fa-solid fa-lock"></i>

                </div>

                <div class="stats-info">

                    <h4>

                        <?php echo $closed_tickets; ?>

                    </h4>

                    <span>

                        Closed Requests

                    </span>

                </div>

            </div>

        </a>

    </div>

</div>


<!-- ======================================
QUICK ACCESS MODULES
====================================== -->

<div class="dashboard-cards row g-3">


    <!-- Manage Users -->

    <div class="col-12 col-sm-6 col-lg-3">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/manage_users.php"
        class="dashboard-card">

            <div class="card-icon">

                <i class="fa-solid fa-users"></i>

            </div>

            <div class="card-title">

                Manage Users

            </div>

            <div class="card-desc">

                Create, edit, delete, and manage
                all student, faculty, and admin accounts.

            </div>

        </a>

    </div>


    <!-- Departments -->

    <div class="col-12 col-sm-6 col-lg-3">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/manage_departments.php"
        class="dashboard-card">

            <div class="card-icon">

                <i class="fa-solid fa-building"></i>

            </div>

            <div class="card-title">

                Departments

            </div>

            <div class="card-desc">

                Configure academic departments
                and institutional structure.

            </div>

        </a>

    </div>


    <!-- Activity Types -->

    <div class="col-12 col-sm-6 col-lg-3">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/manage_activity_types.php"
        class="dashboard-card">

            <div class="card-icon">

                <i class="fa-solid fa-layer-group"></i>

            </div>

            <div class="card-title">

                Activity Types

            </div>

            <div class="card-desc">

                Configure activity categories,
                workflows, and approval authorities.

            </div>

        </a>

    </div>


    <!-- Reports -->

    <div class="col-12 col-sm-6 col-lg-3">

        <a href="<?php echo BASE_URL; ?>/dashboards/admin/reports.php"
        class="dashboard-card">

            <div class="card-icon">

                <i class="fa-solid fa-chart-column"></i>

            </div>

            <div class="card-title">

                Reports & Analytics

            </div>

            <div class="card-desc">

                Monitor participation, approvals,
                department performance, and workflow statistics.

            </div>

        </a>

    </div>

</div>


</div>


<?php require_once "../../includes/footer.php"; ?>