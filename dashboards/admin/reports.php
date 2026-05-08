<?php

require_once "../../includes/role_check.php";
checkRole(['Admin']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE CONFIGURATION
====================================== */

$page_title = "Reports & Analytics";

$breadcrumb_title = "Reports & Analytics";


/* ======================================
DEFAULT VALUES
====================================== */

$summary = [

    "total" => 0,
    "pending" => 0,
    "approved" => 0,
    "completion_pending" => 0,
    "closed" => 0,
    "rejected" => 0,
    "returned" => 0

];

$activityLabels = [];
$activityCounts = [];

$departmentLabels = [];
$departmentCounts = [];

$statusLabels = [];
$statusCounts = [];

$searchStudent = "";

$studentDetails = [];
$studentHistory = [];

$searchPerformed = false;


/* ======================================
FETCH REPORTS DATA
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


        $summary['total'] =
            $data['total'] ?? 0;

        $summary['pending'] =
            $data['pending'] ?? 0;

        $summary['approved'] =
            $data['approved'] ?? 0;

        $summary['completion_pending'] =
            $data['completion_pending'] ?? 0;

        $summary['closed'] =
            $data['closed'] ?? 0;

        $summary['rejected'] =
            $data['rejected'] ?? 0;

        $summary['returned'] =
            $data['returned'] ?? 0;


        $activityLabels =
            $data['activity_labels'] ?? [];

        $activityCounts =
            $data['activity_counts'] ?? [];


        $departmentLabels =
            $data['department_labels'] ?? [];

        $departmentCounts =
            $data['department_counts'] ?? [];


        $statusLabels =
            $data['status_labels'] ?? [];

        $statusCounts =
            $data['status_counts'] ?? [];

    }

}

catch (Exception $e) {

}


/* ======================================
SEARCH USER
====================================== */

if (isset($_POST['search_student'])) {

    $searchStudent =
        trim($_POST['search_student']);

    $searchPerformed = true;


    try {

        $response = callAPI(

            FETCH_API,
            "GET",
            [

                "action" => "fetch_single_user",
                "search" => $searchStudent

            ]

        );


        if (

            isset($response['status']) &&
            $response['status'] === "success"

        ) {

            $studentDetails =
                $response['user'] ?? [];


            if (!empty($studentDetails)) {

                $history = callAPI(

                    FETCH_API,
                    "GET",
                    [

                        "action" => "fetch_user_history",

                        "user_id" =>
                            $studentDetails['user_id']

                    ]

                );


                if (

                    isset($history['status']) &&
                    $history['status'] === "success"

                ) {

                    $studentHistory =
                        $history['history'] ?? [];

                }

            }

        }

    }

    catch (Exception $e) {

    }

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/admin/assets/admin1.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/admin/assets/reports.css">

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


<div class="container-fluid py-4 reports-page">


    <!-- ======================================
    BREADCRUMB
    ====================================== -->

    <?php require_once "../../includes/breadcrumb.php"; ?>



    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">

        <h2 class="dashboard-title">

            <i class="fa-solid fa-chart-line"></i>

            Reports & Analytics

        </h2>

        <p class="dashboard-subtitle">

            Centralized institutional analytics,
            reports and monitoring dashboard.

        </p>

    </div>



    <!-- ======================================
    KPI CARDS
    ====================================== -->

    <div class="row g-4 mb-4">


        <div class="col-xl-3 col-md-6">

            <a href="total_requests.php"
            class="stats-card total-card text-decoration-none">

                <div class="stats-icon">

                    <i class="fa-solid fa-layer-group"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $summary['total']; ?>

                    </h3>

                    <span>Total Requests</span>

                </div>

            </a>

        </div>


        <div class="col-xl-3 col-md-6">

            <a href="pending_requests.php"
            class="stats-card pending-card text-decoration-none">

                <div class="stats-icon">

                    <i class="fa-solid fa-clock"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $summary['pending']; ?>

                    </h3>

                    <span>Pending Requests</span>

                </div>

            </a>

        </div>


        <div class="col-xl-3 col-md-6">

            <a href="approved_requests.php"
            class="stats-card approved-card text-decoration-none">

                <div class="stats-icon">

                    <i class="fa-solid fa-circle-check"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $summary['approved']; ?>

                    </h3>

                    <span>Approved Requests</span>

                </div>

            </a>

        </div>


        <div class="col-xl-3 col-md-6">

            <a href="closed_requests.php"
            class="stats-card closed-card text-decoration-none">

                <div class="stats-icon">

                    <i class="fa-solid fa-lock"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $summary['closed']; ?>

                    </h3>

                    <span>Closed Requests</span>

                </div>

            </a>

        </div>

    </div>



    <!-- ======================================
    SECONDARY KPI CARDS
    ====================================== -->

    <div class="row g-4 mb-4">


        <div class="col-xl-4 col-md-6">

            <div class="stats-card completion-card">

                <div class="stats-icon">

                    <i class="fa-solid fa-file-circle-check"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $summary['completion_pending']; ?>

                    </h3>

                    <span>Completion Pending</span>

                </div>

            </div>

        </div>


        <div class="col-xl-4 col-md-6">

            <div class="stats-card rejected-card">

                <div class="stats-icon">

                    <i class="fa-solid fa-circle-xmark"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $summary['rejected']; ?>

                    </h3>

                    <span>Rejected Requests</span>

                </div>

            </div>

        </div>


        <div class="col-xl-4 col-md-6">

            <div class="stats-card returned-card">

                <div class="stats-icon">

                    <i class="fa-solid fa-rotate-left"></i>

                </div>

                <div>

                    <h3>

                        <?php echo $summary['returned']; ?>

                    </h3>

                    <span>Returned Requests</span>

                </div>

            </div>

        </div>

    </div>



    <!-- ======================================
    SEARCH SECTION
    ====================================== -->

    <div class="card admin-card border-0 shadow-sm mb-4">

        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">

                <div>

                    <h5 class="section-title mb-1">

                        <i class="fa-solid fa-magnifying-glass-chart me-2"></i>

                        Search Console

                    </h5>

                    <p class="text-muted mb-0 small">

                        Search student or faculty records using name, roll number or email address.

                    </p>

                </div>

            </div>


            <form method="POST" autocomplete="off">

                <div class="row g-3 align-items-center">

                    <div class="col-lg-10">

                        <div class="input-group">

                            <span class="input-group-text bg-white">

                                <i class="fa-solid fa-user-group"></i>

                            </span>

                            <input type="text"
                            name="search_student"
                            class="form-control"
                            placeholder="Search by Name / Roll Number / Email"
                            value="<?php echo htmlspecialchars($searchStudent); ?>"
                            required>

                        </div>

                    </div>


                    <div class="col-lg-2">

                        <button type="submit"
                        class="btn btn-primary w-100">

                            <i class="fa-solid fa-magnifying-glass me-1"></i>

                            Search

                        </button>

                    </div>

                </div>

            </form>


            <?php if ($searchPerformed && empty($studentDetails)): ?>

                <div class="alert alert-warning mt-4 mb-0">

                    <i class="fa-solid fa-circle-exclamation me-2"></i>

                    No student or faculty record found.

                </div>

            <?php endif; ?>

        </div>

    </div>
<?php if ($searchPerformed): ?>

    <div class="card admin-card border-0 shadow-sm mb-4">

        <div class="card-body">


            <?php if (!empty($studentDetails)): ?>

                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">


                    <!-- USER DETAILS -->

                    <div>

                        <h5 class="mb-1 fw-semibold">

                            <?php echo htmlspecialchars($studentDetails['name']); ?>

                        </h5>

                        <div class="text-muted small">

                            <?php echo htmlspecialchars($studentDetails['email']); ?>

                        </div>

                        <div class="text-muted small">

                            Roll No:
                            <?php echo htmlspecialchars($studentDetails['roll_number'] ?? '-'); ?>

                        </div>

                    </div>



                    <!-- ACTION BUTTON -->

                    <div>

                        <a href="student_history.php?user_id=<?php echo urlencode($studentDetails['user_id']); ?>"
                        class="btn btn-primary">

                            <i class="fa-solid fa-clock-rotate-left me-1"></i>

                            View Complete History

                        </a>

                    </div>

                </div>

            <?php else: ?>

                <div class="alert alert-warning mb-0">

                    <i class="fa-solid fa-circle-exclamation me-2"></i>

                    No student or faculty record found.

                </div>

            <?php endif; ?>

        </div>

    </div>

<?php endif; ?>


    


    <!-- ======================================
    CHARTS SECTION
    ====================================== -->

    <div class="row g-4 mb-4">


        <div class="col-xl-6">

            <div class="card admin-card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h5 class="section-title mb-3">

                        Activity Distribution

                    </h5>

                    <div style="height: 350px;">

                        <canvas id="activityChart"></canvas>

                    </div>

                </div>

            </div>

        </div>


        <div class="col-xl-6">

            <div class="card admin-card border-0 shadow-sm h-100">

                <div class="card-body">

                    <h5 class="section-title mb-3">

                        Department Participation

                    </h5>

                    <div style="height: 350px;">

                        <canvas id="departmentChart"></canvas>

                    </div>

                </div>

            </div>

        </div>

    </div>



    <!-- ======================================
    STATUS ANALYTICS
    ====================================== -->

    <div class="card admin-card border-0 shadow-sm mb-4">

        <div class="card-body">

            <h5 class="section-title mb-3">

                Workflow Status Analytics

            </h5>

            <div style="height: 400px;">

                <canvas id="statusChart"></canvas>

            </div>

        </div>

    </div>

</div>


<?php require_once "../../includes/footer.php"; ?>


<script>

/* ======================================
ACTIVITY DISTRIBUTION CHART
====================================== */

new Chart(

    document.getElementById("activityChart"),

    {

        type: "bar",

        data: {

            labels:
            <?php echo json_encode($activityLabels); ?>,

            datasets: [{

                label: "Activities",

                data:
                <?php echo json_encode($activityCounts); ?>,

                borderWidth: 1

            }]

        },

        options: {

            responsive: true,
            maintainAspectRatio: false,

            scales: {

                y: {

                    beginAtZero: true

                }

            }

        }

    }

);


/* ======================================
DEPARTMENT PARTICIPATION CHART
====================================== */

new Chart(

    document.getElementById("departmentChart"),

    {

        type: "doughnut",

        data: {

            labels:
            <?php echo json_encode($departmentLabels); ?>,

            datasets: [{

                data:
                <?php echo json_encode($departmentCounts); ?>,

                borderWidth: 1

            }]

        },

        options: {

            responsive: true,
            maintainAspectRatio: false

        }

    }

);


/* ======================================
STATUS ANALYTICS CHART
====================================== */

new Chart(

    document.getElementById("statusChart"),

    {

        type: "bar",

        data: {

            labels:
            <?php echo json_encode($statusLabels); ?>,

            datasets: [{

                label: "Requests",

                data:
                <?php echo json_encode($statusCounts); ?>,

                borderWidth: 1

            }]

        },

        options: {

            responsive: true,
            maintainAspectRatio: false,

            plugins: {

                legend: {

                    display: false

                }

            },

            scales: {

                y: {

                    beginAtZero: true

                }

            }

        }

    }

);

</script>
