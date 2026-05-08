<?php

require_once "../../includes/role_check.php";
checkRole(['Student']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Apply Activity";
require_once "../../includes/breadcrumb.php";


$message = "";
$messageType = "success";


/* ======================================
FETCH ACTIVITY TYPES
====================================== */

$types = [];

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        ["action" => "fetch_ticket_types"]
    );

    if (
        isset($response['status']) &&
        $response['status'] === "success"
    ) {

        $types = $response['types'];

    }

} catch (Exception $e) {

    $types = [];

}



/* ======================================
SUBMIT ACTIVITY
====================================== */

if (isset($_POST['submit_activity'])) {

    $uploadPath =
        "../../uploads/proofs/";

    if (!file_exists($uploadPath)) {

        mkdir(
            $uploadPath,
            0777,
            true
        );

    }


    $filePath = "";


    /* ======================================
    FILE VALIDATION
    ====================================== */

    if (
        isset($_FILES['proof_file']) &&
        $_FILES['proof_file']['error'] === 0
    ) {

        $allowedTypes =
            ["pdf", "jpg", "jpeg", "png"];

        $fileExt =
            strtolower(
                pathinfo(
                    $_FILES['proof_file']['name'],
                    PATHINFO_EXTENSION
                )
            );

        $fileSize =
            $_FILES['proof_file']['size'];


        /* Validate file type */

        if (!in_array($fileExt, $allowedTypes)) {

            $message =
                "Invalid file type.";

            $messageType =
                "danger";

        }

        /* Validate file size (Max 5MB) */

        elseif ($fileSize > 5 * 1024 * 1024) {

            $message =
                "File size exceeds 5MB.";

            $messageType =
                "danger";

        }

        else {

            $fileName =
                time()
                . "_"
                . uniqid()
                . "."
                . $fileExt;

            $targetFile =
                $uploadPath . $fileName;

            if (
                move_uploaded_file(
                    $_FILES['proof_file']['tmp_name'],
                    $targetFile
                )
            ) {

                $filePath =
                    "uploads/proofs/" . $fileName;

            }

        }

    }

/* ======================================
DATE VALIDATION
Student must apply before activity date
====================================== */

$today =
    date('Y-m-d');

$startDate =
    $_POST['start_date'];

$endDate =
    $_POST['end_date'];


/* Start date must be future */

if ($startDate <= $today) {

    $message =
        "Activity must be applied before the event date.";

    $messageType =
        "danger";

}


/* End date cannot be before start */

elseif ($endDate < $startDate) {

    $message =
        "End date cannot be earlier than start date.";

    $messageType =
        "danger";

}

    /* ======================================
    INSERT TICKET
    ====================================== */

    if ($messageType !== "danger") {

        try {

            $response =
                callAPI(
                    FETCH_API,
                    "POST",
                    [

                        "action" => "insert_ticket",

                        "user_id" =>
                            $_SESSION['user_id'],

                        "department_id" =>
                            $_SESSION['department_id'],

                        "type_id" =>
                            $_POST['type_id'],

                        "event_name" =>
                            $_POST['event_name'],

                        "college_name" =>
                            $_POST['college_name'],

                        "start_date" =>
                            $_POST['start_date'],

                        "end_date" =>
                            $_POST['end_date'],

                        "proof_file" =>
                            $filePath

                    ]
                );


            if (
                isset($response['status']) &&
                $response['status'] === "success"
            ) {

                $message =
                    "Activity submitted successfully.";

                $messageType =
                    "success";

            }

            else {

                $message =
$response['message']
?? "Failed to submit activity.";

                $messageType =
                    "danger";

            }

        }

        catch (Exception $e) {

            $message =
                "System error occurred.";

            $messageType =
                "danger";

        }

    }

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/student1.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/apply_activity1.css">



<div class="container-fluid apply-activity-page">


<!-- ======================================
PAGE HEADER
====================================== -->

<div class="page-header">

<h2>

<i class="fa-solid fa-file-circle-plus"></i>

Apply for Activity

</h2>

<p class="text-muted">

Submit external activity participation request.

</p>

</div>



<!-- MESSAGE DISPLAY -->

<?php if (!empty($message)): ?>

<div class="alert alert-<?php echo $messageType; ?>">

<?php echo htmlspecialchars($message); ?>

</div>

<?php endif; ?>



<!-- ======================================
APPLICATION FORM
====================================== -->

<div class="card mt-3">

<div class="card-body">

<form method="POST"
enctype="multipart/form-data">

<div class="row g-3">


<!-- Activity Type -->

<div class="col-md-6">

<label class="form-label">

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



<!-- Event Name -->

<div class="col-md-6">

<label class="form-label">

Event Name

</label>

<input type="text"
name="event_name"
class="form-control"
placeholder="Enter event name"
required>

</div>



<!-- Institution Type -->

<div class="col-md-6">

<label class="form-label">

Institution Type <span class="text-danger">*</span>

</label>

<div class="btn-group w-100" role="group">

<input type="radio"
class="btn-check"
name="institution_type"
id="college_radio"
value="College"
required
onchange="toggleCollegeCompany()">

<label class="btn btn-outline-primary"
for="college_radio">

<i class="fa-solid fa-building"></i>
College

</label>

<input type="radio"
class="btn-check"
name="institution_type"
id="company_radio"
value="Company"
required
onchange="toggleCollegeCompany()">

<label class="btn btn-outline-primary"
for="company_radio">

<i class="fa-solid fa-briefcase"></i>
Company

</label>

</div>

</div>



<!-- College/Company Name -->

<div class="col-md-6">

<label class="form-label">

<span id="institution_label">College</span> Name <span class="text-danger">*</span>

</label>

<input type="text"
name="college_name"
id="college_name_input"
class="form-control"
placeholder="Enter college name"
required>

<small class="text-muted">

Enter the name of the <span id="institution_type_text">college</span> or organization

</small>

</div>



<!-- Start Date -->

<div class="col-md-3">

<label class="form-label">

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

</div>



<!-- End Date -->

<div class="col-md-3">

<label class="form-label">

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



<!-- Upload Proof -->

<div class="col-md-12">

<label class="form-label">

Upload Proof (PDF / Image)

</label>

<input type="file"
name="proof_file"
class="form-control"
accept=".pdf,.jpg,.jpeg,.png"
required>

<small class="text-muted">

Max file size: 5MB

</small>

</div>


</div>



<button
type="submit"
name="submit_activity"
class="btn btn-primary mt-3">

<i class="fa-solid fa-paper-plane"></i>

Submit Activity

</button>


</form>

</div>

</div>


</div>



<?php require_once "../../includes/footer.php"; ?>



<script>

/* ======================================
TOGGLE COLLEGE/COMPANY LABELS
====================================== */

function toggleCollegeCompany() {

    const collegeRadio = 
        document.getElementById('college_radio');
    
    const institutionLabel = 
        document.getElementById('institution_label');
    
    const institutionTypeText = 
        document.getElementById('institution_type_text');
    
    if (collegeRadio.checked) {
    
        institutionLabel.textContent = 'College';
        institutionTypeText.textContent = 'college';
        
        document.getElementById('college_name_input')
            .placeholder = 'Enter college name';
    
    } else {
    
        institutionLabel.textContent = 'Company';
        institutionTypeText.textContent = 'company';
        
        document.getElementById('college_name_input')
            .placeholder = 'Enter company name';
    
    }

}

/* Set default to College */

document.getElementById('college_radio')
    .checked = true;

toggleCollegeCompany();

</script>