<?php

require_once "../../includes/role_check.php";
checkRole(['Faculty']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";

/* ======================================
VALIDATE TICKET ID
====================================== */

if (!isset($_GET['ticket_id'])) {

echo "Invalid Request";
exit;

}

$ticket_id = $_GET['ticket_id'];

/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Upload Certificate";
require_once "../../includes/breadcrumb.php";

$message = "";

/* ======================================
FORM SUBMIT
====================================== */

if (isset($_POST['upload_certificate'])) {

/* Upload File */

$uploadPath = "";

if (

isset($_FILES['certificate_file']) &&
$_FILES['certificate_file']['error'] === 0

) {

$uploadDir =
"../../uploads/certificates/";

if (!is_dir($uploadDir)) {

mkdir($uploadDir, 0777, true);

}

$fileName =
"time_" . time() . "_" .
basename($_FILES["certificate_file"]["name"]);

$targetFile =
$uploadDir . $fileName;

move_uploaded_file(

$_FILES["certificate_file"]["tmp_name"],
$targetFile

);

$uploadPath =
"uploads/certificates/" . $fileName;

}


/* Call API */

$response = callAPI(

FETCH_API,

"POST",

[

"action" => "upload_certificate",

"ticket_id" => $ticket_id,

"certificate_type" =>
$_POST['certificate_type'],

"certificate_path" =>
$uploadPath

]

);


/* Response */

if (

isset($response['status']) &&
$response['status'] === "success"

) {

$message =
"Certificate uploaded successfully. Ticket closed.";

}

else {

$message =
"Upload failed.";

}

}

?>

<!-- ======================================
LOAD CSS
====================================== -->

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/student/assets/student1.css">


<div class="container-fluid">

<!-- ======================================
PAGE HEADER
====================================== -->

<div class="page-header">

<h2>
<i class="fa-solid fa-upload"></i>
Upload Completion Certificate
</h2>

<p class="text-muted">
Upload certificate to complete your activity.
</p>

</div>


<!-- MESSAGE -->

<?php if (!empty($message)): ?>

<div class="alert alert-success">

<?php echo htmlspecialchars($message); ?>

</div>

<?php endif; ?>


<!-- ======================================
FORM
====================================== -->

<div class="card">

<div class="card-body">

<form method="POST"
enctype="multipart/form-data">


<!-- CERTIFICATE TYPE -->

<div class="mb-3">

<label class="form-label">
Certificate Type
</label>

<select
name="certificate_type"
class="form-select"
required>

<option value="">
Select Certificate Type
</option>

<option value="Participation">
Participation Certificate
</option>

<option value="Completion">
Completion Certificate
</option>

<option value="Presentation">
Presentation Certificate
</option>

<option value="Achievement">
Achievement Certificate
</option>

</select>

</div>



<!-- FILE -->

<div class="mb-3">

<label class="form-label">
Upload Certificate File
</label>

<input
type="file"
name="certificate_file"
class="form-control"
required>

</div>



<!-- SUBMIT -->

<div class="mt-4">

<button
type="submit"
name="upload_certificate"
class="btn btn-success w-100">

<i class="fa-solid fa-cloud-upload-alt"></i>

Upload Certificate

</button>

</div>


</form>

</div>

</div>

</div>


<?php require_once "../../includes/footer.php"; ?>