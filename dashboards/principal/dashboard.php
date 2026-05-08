<?php

require_once "../../includes/role_check.php";
checkRole(['Principal']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE CONFIGURATION
====================================== */

$page_title = "Principal Dashboard";

$breadcrumb_title = "Principal Dashboard";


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
    "returned" => 0,
    "rejected" => 0,
    "completion_pending" => 0,
    "closed" => 0

];

$recentTickets = [];

$searchResults = [];

$searchKeyword =
    trim($_GET['search'] ?? '');

$statusFilter =
    trim($_GET['status_filter'] ?? '');

$roleFilter =
    trim($_GET['role_filter'] ?? '');


/* ======================================
FETCH DASHBOARD DATA
====================================== */

try {

    $response = callAPI(

        FETCH_API,
        "GET",
        [
            "action" => "principal_dashboard",

            "status_filter" =>
                $statusFilter,

            "role_filter" =>
                $roleFilter
        ]

    );


    if (

        isset($response['status']) &&
        $response['status'] === "success"

    ) {

        $summary =
            array_merge(

                $summary,

                $response['summary'] ?? []

            );

        $recentTickets =
            $response['recent_tickets'] ?? [];

    }

}

catch (Exception $e) {

}


/* ======================================
SEARCH CONSOLE
====================================== */

if (!empty($searchKeyword)) {

    try {

        $searchResponse = callAPI(

            FETCH_API,
            "GET",
            [
                "action" => "principal_search",

                "search" =>
                    $searchKeyword
            ]

        );


        if (

            isset($searchResponse['status']) &&
            $searchResponse['status'] === "success"

        ) {

            $searchResults =
                $searchResponse['results'] ?? [];

        }

    }

    catch (Exception $e) {

    }

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/hod.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/dashboard.css">


<div class="container-fluid py-4 principal-dashboard-page">


    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">

        <div>

            <h2 class="dashboard-title">

                <i class="fa-solid fa-user-shield"></i>

                Principal Dashboard

            </h2>

            <p class="dashboard-subtitle">

                Institution-wide monitoring,
                analytics, approvals, reports,
                and global activity search.

            </p>

        </div>

    </div>



    <!-- ======================================
    SEARCH CONSOLE
    ====================================== -->

    <div class="card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <h5 class="mb-0">

                    Global Search Console

                </h5>

                <span class="badge bg-primary px-3 py-2">

                    Institution Access

                </span>

            </div>


            <form method="GET">

                <div class="input-group">

                    <span class="input-group-text bg-white">

                        <i class="fa-solid fa-magnifying-glass"></i>

                    </span>

                    <input
                    type="text"
                    name="search"
                    class="form-control"

                    placeholder="Search by name, email, roll number, or department"

                    value="<?php echo htmlspecialchars($searchKeyword); ?>">

                    <button
                    type="submit"
                    class="btn btn-primary px-4">

                        Search

                    </button>

                </div>

            </form>

        </div>

    </div>



    <!-- ======================================
    SEARCH RESULTS
    ====================================== -->

    <?php if (!empty($searchKeyword)): ?>

        <div class="card border-0 shadow-sm mb-4">

            <div class="card-body">

                <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                    <h5 class="mb-0">

                        Search Results

                    </h5>

                    <span class="badge bg-dark px-3 py-2">

                        Results:
                        <?php echo count($searchResults); ?>

                    </span>

                </div>


                <div class="table-responsive">

                    <table class="table table-hover align-middle">

                        <thead class="table-dark">

                            <tr>

                                <th>#</th>
                                <th>Name</th>
                                <th>Role</th>
                                <th>Department</th>
                                <th>Email</th>
                                <th>Action</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php if (!empty($searchResults)): ?>

                            <?php

                            $count = 1;

                            foreach ($searchResults as $result):

                                $role =
                                    $result['role'];

                                $roleBadge =
                                    "secondary";

                                if ($role === "Student") {

                                    $roleBadge = "primary";

                                }

                                elseif ($role === "Faculty") {

                                    $roleBadge = "dark";

                                }

                                elseif ($role === "HOD") {

                                    $roleBadge = "warning text-dark";

                                }

                            ?>

                            <tr>

                                <td>

                                    <?php echo $count++; ?>

                                </td>


                                <td>

                                    <div class="fw-semibold">

                                        <?php echo htmlspecialchars($result['name']); ?>

                                    </div>

                                </td>


                                <td>

                                    <span class="badge bg-<?php echo $roleBadge; ?> px-3 py-2">

                                        <?php echo htmlspecialchars($role); ?>

                                    </span>

                                </td>


                                <td>

                                    <?php echo htmlspecialchars($result['dept_name'] ?? '-'); ?>

                                </td>


                                <td>

                                    <?php echo htmlspecialchars($result['email']); ?>

                                </td>


                                <td>

                                    <a href="<?php echo BASE_URL; ?>/dashboards/principal/student_history_p.php?user_id=<?php echo urlencode($result['user_id']); ?>"
                                    class="btn btn-sm btn-outline-primary">

                                        <i class="fa-solid fa-eye me-1"></i>

                                        View

                                    </a>

                                </td>

                            </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>

                                <td colspan="6"
                                class="text-center py-5 text-muted">

                                    No matching records found.

                                </td>

                            </tr>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    <?php endif; ?>



    <!-- ======================================
    STATS CARDS
    ====================================== -->

    <div class="row g-4 mb-4">


        <div class="col-xl-3 col-md-6">

            <div class="stats-card total-card">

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



        <div class="col-xl-3 col-md-6">

            <div class="stats-card pending">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-clock stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$summary['pending']; ?>

                    </h3>

                    <span>Pending</span>

                </div>

            </div>

        </div>



        <div class="col-xl-3 col-md-6">

            <div class="stats-card approved">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-circle-check stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$summary['approved']; ?>

                    </h3>

                    <span>Approved</span>

                </div>

            </div>

        </div>



        <div class="col-xl-3 col-md-6">

            <div class="stats-card closed">

                <div class="stats-icon-wrapper">

                    <i class="fa-solid fa-lock stats-icon"></i>

                </div>

                <div>

                    <h3>

                        <?php echo (int)$summary['closed']; ?>

                    </h3>

                    <span>Closed</span>

                </div>

            </div>

        </div>

    </div>



    <!-- ======================================
    QUICK ACTIONS
    ====================================== -->

    <div class="row g-4 mb-4">


        <!-- REPORTS -->

        <div class="col-lg-4">

            <a href="reports.php"
            class="dashboard-card text-decoration-none h-100">

                <div class="card-icon-wrapper">

                    <i class="fa-solid fa-chart-line card-icon"></i>

                </div>

                <div>

                    <h5>

                        Institutional Reports

                    </h5>

                    <p>

                        View institution-wide analytics,
                        approval statistics, and reports.

                    </p>

                </div>

            </a>

        </div>



        <!-- SEARCH -->

        <div class="col-lg-4">

            <a href="#"
            class="dashboard-card text-decoration-none h-100">

                <div class="card-icon-wrapper">

                    <i class="fa-solid fa-magnifying-glass card-icon"></i>

                </div>

                <div>

                    <h5>

                        Search Console

                    </h5>

                    <p>

                        Search students, faculty,
                        departments, and activities globally.

                    </p>

                </div>

            </a>

        </div>



        <!-- HISTORY -->

        <div class="col-lg-4">

            <a href="<?php echo BASE_URL; ?>/dashboards/principal/total_requests.php"
            class="dashboard-card text-decoration-none h-100">

                <div class="card-icon-wrapper">

                    <i class="fa-solid fa-clock-rotate-left card-icon"></i>

                </div>

                <div>

                    <h5>

                        Activity Records

                    </h5>

                    <p>

                        Monitor institutional activity
                        workflows and histories.

                    </p>

                </div>

            </a>

        </div>

    </div>



    <!-- ======================================
    RECENT REQUESTS
    ====================================== -->

    <div class="card border-0 shadow-sm">

        <div class="card-body">


            <!-- HEADER -->

            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">

                <h5 class="mb-0">

                    Recent Institutional Requests

                </h5>

                <span class="badge bg-primary px-3 py-2">

                    Latest Activity

                </span>

            </div>



            <!-- FILTERS -->

            <form method="GET"
            class="row g-3 mb-4">

                <div class="col-md-3">

                    <select
                    name="status_filter"
                    class="form-select">

                        <option value="">
                            All Status
                        </option>

                        <option value="Pending Approval"
                        <?php echo ($statusFilter === 'Pending Approval') ? 'selected' : ''; ?>>

                            Pending

                        </option>

                        <option value="Approved"
                        <?php echo ($statusFilter === 'Approved') ? 'selected' : ''; ?>>

                            Approved

                        </option>

                        <option value="Completion Pending"
                        <?php echo ($statusFilter === 'Completion Pending') ? 'selected' : ''; ?>>

                            Completion Pending

                        </option>

                        <option value="Closed"
                        <?php echo ($statusFilter === 'Closed') ? 'selected' : ''; ?>>

                            Closed

                        </option>

                        <option value="Rejected"
                        <?php echo ($statusFilter === 'Rejected') ? 'selected' : ''; ?>>

                            Rejected

                        </option>

                    </select>

                </div>



                <div class="col-md-3">

                    <select
                    name="role_filter"
                    class="form-select">

                        <option value="">
                            All Roles
                        </option>

                        <option value="Student"
                        <?php echo ($roleFilter === 'Student') ? 'selected' : ''; ?>>

                            Student

                        </option>

                        <option value="Faculty"
                        <?php echo ($roleFilter === 'Faculty') ? 'selected' : ''; ?>>

                            Faculty

                        </option>

                    </select>

                </div>



                <div class="col-md-3">

                    <button
                    type="submit"
                    class="btn btn-primary w-100">

                        <i class="fa-solid fa-filter me-2"></i>

                        Apply Filters

                    </button>

                </div>

            </form>



            <!-- TABLE -->

            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-dark">

                        <tr>

                            <th>#</th>
                            <th>User</th>
                            <th>Role</th>
                            <th>Event</th>
                            <th>Department</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if (!empty($recentTickets)): ?>

                        <?php

                        $count = 1;

                        foreach ($recentTickets as $ticket):

                            $status =
                                $ticket['status'];

                            $badge =
                                "secondary";

                            switch ($status) {

                                case "Pending Approval":
                                    $badge = "warning text-dark";
                                    break;

                                case "Approved":
                                    $badge = "primary";
                                    break;

                                case "Completion Pending":
                                    $badge = "info text-dark";
                                    break;

                                case "Closed":
                                    $badge = "success";
                                    break;

                                case "Rejected":
                                    $badge = "danger";
                                    break;

                                case "Returned":
                                    $badge = "warning text-dark";
                                    break;

                            }


                            $role =
                                $ticket['user_role'];

                            $roleBadge =
                                "secondary";

                            if ($role === "Student") {

                                $roleBadge = "primary";

                            }

                            elseif ($role === "Faculty") {

                                $roleBadge = "dark";

                            }

                        ?>

                        <tr>

                            <td>

                                <?php echo $count++; ?>

                            </td>


                            <td>

                                <div class="fw-semibold">

                                    <?php echo htmlspecialchars($ticket['student_name']); ?>

                                </div>

                            </td>


                            <td>

                                <span class="badge bg-<?php echo $roleBadge; ?> px-3 py-2">

                                    <?php echo htmlspecialchars($role); ?>

                                </span>

                            </td>


                            <td>

                                <?php echo htmlspecialchars($ticket['event_name']); ?>

                            </td>


                            <td>

                                <?php echo htmlspecialchars($ticket['dept_name']); ?>

                            </td>


                            <td>

                                <span class="badge bg-<?php echo $badge; ?> px-3 py-2">

                                    <?php echo htmlspecialchars($status); ?>

                                </span>

                            </td>


                            <td>

                                <a href="<?php echo BASE_URL; ?>/dashboards/principal/student_history_p.php?user_id=<?php echo urlencode($ticket['user_id']); ?>"
                                class="btn btn-sm btn-outline-primary">

                                    <i class="fa-solid fa-eye me-1"></i>

                                    View

                                </a>

                            </td>

                        </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>

                            <td colspan="7"
                            class="text-center py-5 text-muted">

                                No activity records found.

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