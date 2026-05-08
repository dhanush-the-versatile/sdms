<?php

require_once "../../includes/role_check.php";
checkRole(['Admin']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Manage Activity Types";
require_once "../../includes/breadcrumb.php";


$message = "";


/* ======================================
ADD ACTIVITY TYPE
====================================== */

if (isset($_POST['add_type'])) {

    callAPI(
        FETCH_API,
        "POST",
        [

            /* Keep API name unchanged */

            "action" => "insert_ticket_type",

            "type_name" =>
                trim($_POST['type_name']),

            "authority" =>
                trim($_POST['authority'])

        ]
    );

    $message =
        "Activity type added successfully.";

}



/* ======================================
UPDATE ACTIVITY TYPE
====================================== */

if (isset($_POST['edit_type'])) {

    callAPI(
        FETCH_API,
        "POST",
        [

            /* Keep API name unchanged */

            "action" => "update_ticket_type",

            "type_id" =>
                $_POST['type_id'],

            "type_name" =>
                trim($_POST['type_name']),

            "authority" =>
                trim($_POST['authority'])

        ]
    );

    $message =
        "Activity type updated successfully.";

}



/* ======================================
DELETE ACTIVITY TYPE
====================================== */

if (isset($_GET['delete'])) {

    callAPI(
        FETCH_API,
        "POST",
        [

            /* Keep API name unchanged */

            "action" => "delete_ticket_type",

            "type_id" =>
                $_GET['delete']

        ]
    );

    $message =
        "Activity type deleted successfully.";

}



/* ======================================
FETCH ACTIVITY TYPES
====================================== */

$types = [];

$response = callAPI(
    FETCH_API,
    "GET",
    ["action" => "fetch_ticket_types"]
);

if (
    isset($response['status']) &&
    $response['status'] === "success"
) {

    $types =
        $response['types'];

}

?>


<!-- ======================================
LOAD CSS
====================================== -->

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/admin/assets/admin.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/admin/assets/manage_activity_types.css">



<div class="container-fluid">


<!-- ======================================
PAGE HEADER
====================================== -->

<div class="page-header 
d-flex 
justify-content-between 
align-items-center flex-wrap">

<div>

<h2>

<i class="fa-solid fa-layer-group"></i>

Manage Activity Types

<span class="badge bg-primary">

<?php echo count($types); ?>

</span>

</h2>

<p class="text-muted">

Configure activity categories and approval routing workflow.

</p>

</div>


<button
class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#addTypeModal">

<i class="fa-solid fa-plus"></i>

Add Activity Type

</button>

</div>



<!-- ======================================
MESSAGE
====================================== -->

<?php if (!empty($message)): ?>

<div class="alert alert-success mt-3">

<?php echo htmlspecialchars($message); ?>

</div>

<?php endif; ?>



<!-- ======================================
TABLE
====================================== -->

<div class="card mt-3">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light">

<tr>

<th>#</th>
<th>Activity Type</th>
<th>Approval Authority</th>
<th class="text-center">

Actions

</th>

</tr>

</thead>

<tbody>

<?php if (!empty($types)): ?>

<?php
$count = 1;

foreach ($types as $type):
?>

<tr>

<td>

<?php echo $count++; ?>

</td>

<td>

<?php echo htmlspecialchars(
$type['type_name']
); ?>

</td>

<td>

<span class="badge bg-info">

<?php echo htmlspecialchars(
$type['authority']
); ?>

</span>

</td>

<td class="text-center">


<!-- EDIT -->

<button
class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#editType<?php echo $type['type_id']; ?>">

<i class="fa-solid fa-pen"></i>

</button>



<!-- DELETE -->

<a href="?delete=<?php echo $type['type_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete this activity type?');">

<i class="fa-solid fa-trash"></i>

</a>


</td>

</tr>



<!-- ======================================
EDIT MODAL
====================================== -->

<div class="modal fade"
id="editType<?php echo $type['type_id']; ?>">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<input type="hidden"
name="edit_type"
value="1">

<input type="hidden"
name="type_id"
value="<?php echo $type['type_id']; ?>">


<div class="modal-header">

<h5>

Edit Activity Type

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>


<div class="modal-body">


<div class="mb-3">

<label class="form-label">

Activity Type Name

</label>

<input type="text"
name="type_name"
value="<?php echo $type['type_name']; ?>"
class="form-control"
required>

</div>


<div class="mb-3">

<label class="form-label">

Approval Authority

</label>

<select
name="authority"
class="form-select"
required>

<option>

<?php echo $type['authority']; ?>

</option>

<option>HOD</option>
<option>Dean</option>

</select>

</div>


</div>


<div class="modal-footer">

<button
class="btn btn-success">

Update Activity Type

</button>

</div>

</form>

</div>

</div>

</div>



<?php endforeach; ?>

<?php else: ?>

<tr>

<td colspan="4"
class="text-center text-muted">

No activity types found.

</td>

</tr>

<?php endif; ?>

</tbody>

</table>

</div>

</div>

</div>



<!-- ======================================
ADD MODAL
====================================== -->

<div class="modal fade"
id="addTypeModal">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<input type="hidden"
name="add_type"
value="1">


<div class="modal-header">

<h5>

Add Activity Type

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>


<div class="modal-body">


<div class="mb-3">

<label class="form-label">

Activity Type Name

</label>

<input type="text"
name="type_name"
class="form-control"
placeholder="Example: Hackathon"
required>

</div>


<div class="mb-3">

<label class="form-label">

Approval Authority

</label>

<select
name="authority"
class="form-select"
required>

<option value="">Select Authority</option>

<option>HOD</option>
<option>Dean</option>

</select>

</div>


</div>


<div class="modal-footer">

<button
class="btn btn-success">

Create Activity Type

</button>

</div>

</form>

</div>

</div>

</div>



<?php require_once "../../includes/footer.php"; ?>