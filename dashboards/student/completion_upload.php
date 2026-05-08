<?php

require_once "../../includes/role_check.php";
checkRole(['Student']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Upload Completion";
require_once "../../includes/breadcrumb.php";


$message = "";
$message_type = "success";


/* ======================================
HANDLE MODAL FILE UPLOAD
====================================== */

if (
    isset($_POST['upload_certificate']) &&
    isset($_POST['ticket_id']) &&
    isset($_FILES['certificate_file'])
) {

    $ticket_id =
        trim($_POST['ticket_id']);

    $completion_notes =
        trim($_POST['completion_notes'] ?? '');

    $uploadPath =
        "../../uploads/certificates/";

    if (!file_exists($uploadPath)) {

        mkdir(
            $uploadPath,
            0777,
            true
        );

    }


    /* ======================================
    FILE VALIDATION
    ====================================== */

    $allowedTypes =
        [
            "pdf",
            "jpg",
            "jpeg",
            "png",
            "doc",
            "docx"
        ];

    $fileExt =
        strtolower(
            pathinfo(
                $_FILES['certificate_file']['name'],
                PATHINFO_EXTENSION
            )
        );

    $fileSize =
        $_FILES['certificate_file']['size'];


    /* Validate file type */

    if (!in_array($fileExt, $allowedTypes)) {

        $message =
            "Invalid file type. " .
            "Allowed: PDF, JPG, PNG, DOC, DOCX";

        $message_type = "danger";

    }

    /* Validate file size (Max 10MB) */

    elseif ($fileSize > 10 * 1024 * 1024) {

        $message =
            "File size exceeds 10MB.";

        $message_type = "danger";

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
                $_FILES['certificate_file']['tmp_name'],
                $targetFile
            )
        ) {

            $filePath =
                "uploads/certificates/" . $fileName;

            /* ======================================
            UPDATE VIA API
            ====================================== */

            try {

                $response = callAPI(

                    FETCH_API,
                    "POST",

                    [

                        "action" =>
                            "update_certificate",

                        "ticket_id" => $ticket_id,

                        "certificate_file" => $filePath,

                        "completion_notes" =>
                            $completion_notes

                    ]

                );

                if (
                    isset($response['status']) &&
                    $response['status'] === "success"
                ) {

                    $message =
                        "Certificate uploaded successfully!";

                    $message_type = "success";

                    /* ======================================
                    REDIRECT AFTER SUCCESS
                    ====================================== */

                    $_SESSION['success'] =
                        "Certificate uploaded successfully!";

                    header("Location: my_tickets.php");
                    exit;

                }

                else {

                    $message =
                        $response['message'] ??
                        "Failed to update certificate.";

                    $message_type = "danger";

                }

            }

            catch (Exception $e) {

                $message =
                    "System error occurred.";

                $message_type = "danger";

            }

        }

        else {

            $message =
                "Failed to upload certificate.";

            $message_type = "danger";

        }

    }

}


/* ======================================
FETCH APPROVED TICKETS
====================================== */

$tickets = [];

$response = callAPI(
    FETCH_API,
    "GET",
    [

        "action" => "fetch_approved_tickets",

        "user_id" =>
            $_SESSION['user_id']

    ]

);

if (
    isset($response['status']) &&
    $response['status'] === "success"
) {

    $tickets =
        $response['tickets'];

}



/* ======================================
HANDLE FILE UPLOAD
====================================== */

if (isset($_POST['upload_certificate'])) {

    $ticket_id =
        $_POST['ticket_id'] ?? '';

    $certificate_type =
        $_POST['certificate_type'] ?? '';


    if (
        empty($ticket_id) ||
        empty($certificate_type)
    ) {

        $message =
            "Please select ticket and certificate type.";

        $message_type = "danger";

    }

    else {

        /* ======================================
        FILE VALIDATION
        ====================================== */

        $allowedTypes =
        ['pdf','jpg','jpeg','png'];

        $fileName =
            $_FILES['certificate']['name'];

        $fileTmp =
            $_FILES['certificate']['tmp_name'];

        $fileSize =
            $_FILES['certificate']['size'];

        $fileExt =
            strtolower(
                pathinfo(
                    $fileName,
                    PATHINFO_EXTENSION
                )
            );


        if (!in_array(
            $fileExt,
            $allowedTypes
        )) {

            $message =
            "Invalid file type. Only PDF, JPG, PNG allowed.";

            $message_type = "danger";

        }

        elseif ($fileSize > 5 * 1024 * 1024) {

            $message =
            "File size must be less than 5MB.";

            $message_type = "danger";

        }

        else {

            /* ======================================
            SELECT FOLDER
            ====================================== */

            if (
                $certificate_type === "Participation"
            ) {

                $uploadDir =
                "../../uploads/certificates/participation/";

            }

            else {

                $uploadDir =
                "../../uploads/certificates/excellence/";

            }


            if (!file_exists($uploadDir)) {

                mkdir(
                    $uploadDir,
                    0777,
                    true
                );

            }


            /* ======================================
            GENERATE SAFE FILE NAME
            ====================================== */

            $safeName =
            time() . "_" .
            preg_replace(
                "/[^a-zA-Z0-9.]/",
                "_",
                $fileName
            );

            $targetFile =
                $uploadDir . $safeName;


            if (
                move_uploaded_file(
                    $fileTmp,
                    $targetFile
                )
            ) {

                $filePath =
                str_replace(
                    "../../",
                    "",
                    $targetFile
                );


                /* ======================================
                CALL API
                ====================================== */

                $apiResponse = callAPI(

                    FETCH_API,

                    "POST",

                    [

                        "action" =>
                        "upload_certificate",

                        "ticket_id" =>
                            $ticket_id,

                        "certificate_type" =>
                            $certificate_type,

                        "certificate_path" =>
                            $filePath

                    ]

                );


                if (
                    isset($apiResponse['status']) &&
                    $apiResponse['status'] === "success"
                ) {

                    $message =
                    "Certificate uploaded successfully.";

                    $message_type =
                    "success";

                }

                else {

                    $message =
                    $apiResponse['message']
                    ?? "Upload failed.";

                    $message_type =
                    "danger";

                }

            }

            else {

                $message =
                "Failed to upload file.";

                $message_type =
                "danger";

            }

        }

    }

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/student1.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/completion_upload1.css">



<div class="container-fluid">


<!-- ======================================
HEADER
====================================== -->

<div class="page-header">

<h2>

<i class="fa-solid fa-upload"></i>

Upload Completion

</h2>

<p class="text-muted">

Upload participation or excellence certificate.

</p>

</div>



<?php if ($message): ?>

<div class="alert alert-<?php echo $message_type; ?>">

<?php echo htmlspecialchars($message); ?>

</div>

<?php endif; ?>



<div class="card">

<div class="card-body">


<form method="POST"
enctype="multipart/form-data">


<div class="row">


<!-- Ticket Dropdown -->

<div class="col-md-6">

<label class="form-label">

Select Ticket

</label>

<select
name="ticket_id"
class="form-select"
required>

<option value="">

Select Approved Ticket

</option>

<?php foreach ($tickets as $ticket): ?>

<option
value="<?php echo $ticket['ticket_id']; ?>">

<?php echo htmlspecialchars(
($ticket['event_name'] ?? 'Event')
. " - "
. ($ticket['event_type'] ?? '')
); ?>

</option>

<?php endforeach; ?>

</select>

</div>



<!-- Certificate Type -->

<div class="col-md-6">

<label class="form-label">

Certificate Type

</label>

<select
name="certificate_type"
class="form-select"
required>

<option value="">

Select Type

</option>

<option value="Participation">

Participation Certificate

</option>

<option value="Excellence">

Certificate of Excellence

</option>

</select>

</div>



<!-- File Upload -->

<div class="col-md-12 mt-3">

<label class="form-label">

Upload Certificate

</label>

<input type="file"
name="certificate"
class="form-control"
accept=".pdf,.jpg,.jpeg,.png"
required>

<small class="text-muted">

Allowed formats: PDF, JPG, PNG (Max 5MB)

</small>

</div>


</div>


<button
type="submit"
name="upload_certificate"
class="btn btn-success mt-3">

<i class="fa-solid fa-upload"></i>

Upload Certificate

</button>


</form>


</div>

</div>

</div>



<?php require_once "../../includes/footer.php"; ?>