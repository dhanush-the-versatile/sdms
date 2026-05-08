<?php

require_once "../../includes/role_check.php";
checkRole(['Faculty']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
PAGE CONFIGURATION
====================================== */

$page_title = "Apply Activity";

$breadcrumb_title = "Apply Activity";


/* ======================================
LOAD BREADCRUMB
====================================== */

require_once "../../includes/breadcrumb.php";


/* ======================================
FETCH ACTIVITY TYPES
====================================== */

$types = [];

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

        $types =
            $response['types'] ?? [];

    }

}

catch (Exception $e) {

    $types = [];

}


/* ======================================
FORM SUBMISSION
====================================== */

$message = "";
$messageType = "success";


if (isset($_POST['submit_activity'])) {


    /*
    ========================================
    FORM DATA
    ========================================
    */

    $type_id =
        trim($_POST['type_id'] ?? '');

    $event_name =
        trim($_POST['event_name'] ?? '');

    $college_name =
        trim($_POST['college_name'] ?? '');

    $start_date =
        trim($_POST['start_date'] ?? '');

    $end_date =
        trim($_POST['end_date'] ?? '');


    /*
    ========================================
    DATE VALIDATION
    Faculty must apply before activity date
    ========================================
    */

    $today =
        date('Y-m-d');


    if ($start_date <= $today) {

        $message =
            "Start date must be later than today.";

        $messageType =
            "danger";

    }

    elseif ($end_date < $start_date) {

        $message =
            "End date cannot be earlier than start date.";

        $messageType =
            "danger";

    }

    else {


        /*
        ========================================
        FILE UPLOAD
        ========================================
        */

        $uploadPath = "";


        if (

            isset($_FILES['proof_file']) &&
            $_FILES['proof_file']['error'] === 0

        ) {

            $allowedExtensions = [

                'pdf',
                'jpg',
                'jpeg',
                'png'

            ];

            $fileExtension =
                strtolower(

                    pathinfo(
                        $_FILES['proof_file']['name'],
                        PATHINFO_EXTENSION
                    )

                );


            if (

                in_array(
                    $fileExtension,
                    $allowedExtensions
                )

            ) {

                $uploadDir =
                    "../../uploads/proofs/";


                if (!is_dir($uploadDir)) {

                    mkdir($uploadDir, 0777, true);

                }


                $fileName =
                    time() . "_" .
                    preg_replace(

                        "/[^a-zA-Z0-9._-]/",

                        "",

                        basename(
                            $_FILES["proof_file"]["name"]
                        )

                    );


                $targetFile =
                    $uploadDir . $fileName;


                if (

                    move_uploaded_file(

                        $_FILES["proof_file"]["tmp_name"],

                        $targetFile

                    )

                ) {

                    $uploadPath =
                        "uploads/proofs/" . $fileName;

                }

            }

            else {

                $message =
                    "Only PDF, JPG, JPEG, and PNG files are allowed.";

                $messageType =
                    "danger";

            }

        }


        /*
        ========================================
        INSERT ACTIVITY
        ========================================
        */

        if (empty($message)) {

            $response = callAPI(

                FETCH_API,

                "POST",

                [

                    "action" => "insert_ticket",

                    "user_id" =>
                        $_SESSION['user_id'],

                    "department_id" =>
                        $_SESSION['department_id'],

                    "type_id" =>
                        $type_id,

                    "event_name" =>
                        $event_name,

                    "college_name" =>
                        $college_name,

                    "start_date" =>
                        $start_date,

                    "end_date" =>
                        $end_date,

                    "proof_file" =>
                        $uploadPath

                ]

            );


            if (

                isset($response['status']) &&
                $response['status'] === "success"

            ) {

                $message =
                    "Activity request submitted successfully.";

                $messageType =
                    "success";

            }

            else {

                $message =
                    "Failed to submit activity request.";

                $messageType =
                    "danger";

            }

        }

    }

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/student1.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/apply_activity.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/hod/assets/dashboard.css">


<div class="container-fluid py-4 faculty-apply-page">


    <!-- ======================================
    PAGE HEADER
    ====================================== -->

    <div class="dashboard-header mb-4">

        <div>

            <h2 class="dashboard-title">

                <i class="fa-solid fa-file-circle-plus"></i>

                Apply Activity

            </h2>

            <p class="dashboard-subtitle">

                Submit FDP, Conference,
                Workshop, and faculty development requests.

            </p>

        </div>

    </div>



    <!-- ======================================
    ALERT MESSAGE
    ====================================== -->

    <?php if (!empty($message)): ?>

        <div class="alert alert-<?php echo $messageType; ?> shadow-sm">

            <i class="fa-solid fa-circle-info me-2"></i>

            <?php echo htmlspecialchars($message); ?>

        </div>

    <?php endif; ?>



    <!-- ======================================
    APPLICATION FORM
    ====================================== -->

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form method="POST"
            enctype="multipart/form-data">


                <!-- ACTIVITY TYPE -->

                <div class="mb-4">

                    <label class="form-label fw-semibold">

                        Activity Type

                    </label>

                    <select
                    name="type_id"
                    class="form-select"
                    required>

                        <option value="">

                            Select Activity Type

                        </option>

                        <?php foreach ($types as $type): ?>

                            <option
                            value="<?php echo $type['type_id']; ?>">

                                <?php echo htmlspecialchars(
                                    $type['type_name']
                                ); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>



                <!-- EVENT NAME -->

                <div class="mb-4">

                    <label class="form-label fw-semibold">

                        Event Name

                    </label>

                    <input
                    type="text"
                    name="event_name"
                    class="form-control"
                    placeholder="Enter activity or event name"
                    required>

                </div>



                <!-- ORGANIZATION -->

                <div class="mb-4">

                    <label class="form-label fw-semibold">

                        College / Organization

                    </label>

                    <input
                    type="text"
                    name="college_name"
                    class="form-control"
                    placeholder="Enter organization or institution name"
                    required>

                </div>



                <!-- DATE SECTION -->

                <div class="row g-4">


                    <!-- START DATE -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            Start Date

                        </label>

                        <input
                        type="date"
                        name="start_date"
                        class="form-control"

                        min="<?php echo date(
                            'Y-m-d',
                            strtotime('+1 day')
                        ); ?>"

                        required>

                        <small class="text-muted">

                            Activity must be applied before the event date.

                        </small>

                    </div>



                    <!-- END DATE -->

                    <div class="col-md-6">

                        <label class="form-label fw-semibold">

                            End Date

                        </label>

                        <input
                        type="date"
                        name="end_date"
                        class="form-control"

                        min="<?php echo date(
                            'Y-m-d',
                            strtotime('+1 day')
                        ); ?>"

                        required>

                    </div>

                </div>



                <!-- FILE UPLOAD -->

                <div class="mt-4">

                    <label class="form-label fw-semibold">

                        Upload Supporting Proof

                    </label>

                    <input
                    type="file"
                    name="proof_file"
                    class="form-control"

                    accept=".pdf,.jpg,.jpeg,.png"

                    required>

                    <small class="text-muted">

                        Accepted formats:
                        PDF, JPG, JPEG, PNG

                    </small>

                </div>



                <!-- SUBMIT -->

                <div class="mt-5">

                    <button
                    type="submit"
                    name="submit_activity"
                    class="btn btn-primary w-100 py-3">

                        <i class="fa-solid fa-paper-plane me-2"></i>

                        Submit Activity Request

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


<?php require_once "../../includes/footer.php"; ?>