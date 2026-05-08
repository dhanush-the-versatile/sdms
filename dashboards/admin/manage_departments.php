<?php

require_once "../../includes/role_check.php";
checkRole(['Admin']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Departments";
require_once "../../includes/breadcrumb.php";


$message = "";
$messageType = "success";


/* ======================================
HANDLE ADD
====================================== */

if (
    isset($_POST['action']) &&
    $_POST['action'] === "add_department"
) {

    try {

        $response = callAPI(
            FETCH_API,
            "POST",
            [
                "action" => "insert_department",
                "dept_name" =>
                    trim($_POST['dept_name']),
                "dept_code" =>
                    strtoupper(
                        trim($_POST['dept_code'])
                    )
            ]
        );

        if ($response['status'] === "success") {

            $message =
                "Department added successfully.";

        } else {

            $message =
                $response['message'];

            $messageType = "danger";

        }

    } catch (Exception $e) {

        $message = "API Error";
        $messageType = "danger";

    }

}



/* ======================================
HANDLE UPDATE
====================================== */

if (
    isset($_POST['action']) &&
    $_POST['action'] === "edit_department"
) {

    try {

        $response = callAPI(
            FETCH_API,
            "POST",
            [
                "action" => "update_department",
                "dept_id" =>
                    $_POST['dept_id'],

                "dept_name" =>
                    trim($_POST['dept_name']),

                "dept_code" =>
                    strtoupper(
                        trim($_POST['dept_code'])
                    ),

                "email" =>
                    trim($_POST['email']),

                "password" =>
                    trim($_POST['password'])
            ]
        );

        if ($response['status'] === "success") {

            $message =
                "Department updated successfully.";

        } else {

            $message =
                $response['message'];

            $messageType = "danger";

        }

    } catch (Exception $e) {

        $message = "Update failed";
        $messageType = "danger";

    }

}



/* ======================================
HANDLE DELETE
====================================== */

if (isset($_GET['delete'])) {

    try {

        $response = callAPI(
            FETCH_API,
            "POST",
            [
                "action" => "delete_department",
                "dept_id" =>
                    $_GET['delete']
            ]
        );

        if ($response['status'] === "success") {

            $message =
                "Department deleted successfully.";

        } else {

            $message =
                $response['message'];

            $messageType = "danger";

        }

    } catch (Exception $e) {

        $message = "Delete failed";
        $messageType = "danger";

    }

}



/* ======================================
FETCH DATA
====================================== */

$departments = [];

$response = callAPI(
    FETCH_API,
    "GET",
    ["action" => "departments"]
);

if ($response['status'] === "success") {

    $departments =
        $response['departments'];

}

?>


<!-- CSS -->

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/admin/assets/admin1.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/admin/assets/manage_departments.css">



<div class="manage-departments container-fluid">



<!-- ======================================
HEADER SECTION
====================================== -->

<div class="page-header 
            d-flex 
            justify-content-between 
            align-items-center">

<div>

<h2>

<i class="fa-solid fa-building"></i>

Manage Departments

</h2>

<p class="text-muted">

Create, update and remove departments.

</p>

</div>


<button
class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#addDepartmentModal">

<i class="fa-solid fa-plus"></i>

Add Department

</button>

</div>



<!-- ======================================
MESSAGE
====================================== -->

<?php if (!empty($message)): ?>

<div class="alert alert-<?php echo $messageType; ?> mt-3">

<?php echo htmlspecialchars($message); ?>

</div>

<?php endif; ?>



<!-- ======================================
TABLE
====================================== -->

<div class="card department-table-card mt-3">

<div class="table-responsive">

<table class="table table-hover align-middle">

<thead class="table-light">

<tr>

<th>#</th>
<th>Name</th>
<th>Code</th>

<th class="text-center">

Actions

</th>

</tr>

</thead>

<tbody>

<?php
$count = 1;

foreach ($departments as $dept):
?>

<tr>

<td>

<?php echo $count++; ?>

</td>


<td>

<?php echo htmlspecialchars(
$dept['dept_name']
); ?>

</td>


<td>

<span class="badge bg-secondary">

<?php echo htmlspecialchars(
$dept['dept_code']
); ?>

</span>

</td>


<td class="text-center">


<!-- EDIT -->

<button
class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#editModal<?php echo $dept['dept_id']; ?>">

<i class="fa-solid fa-pen"></i>

</button>


<!-- DELETE -->

<a
href="?delete=<?php echo $dept['dept_id']; ?>"
class="btn btn-danger btn-sm delete-btn">

<i class="fa-solid fa-trash"></i>

</a>


</td>

</tr>



<!-- ======================================
EDIT MODAL
====================================== -->

<div class="modal fade"
id="editModal<?php echo $dept['dept_id']; ?>"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<input type="hidden"
name="action"
value="edit_department">

<input type="hidden"
name="dept_id"
value="<?php echo $dept['dept_id']; ?>">



<div class="modal-header">

<h5 class="modal-title">

Edit Department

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

Department Name

</label>

<input type="text"
name="dept_name"
value="<?php echo $dept['dept_name']; ?>"
class="form-control"
required>

</div>



<div class="mb-3">

<label class="form-label">

Department Code

</label>

<input type="text"
name="dept_code"
value="<?php echo $dept['dept_code']; ?>"
class="form-control"
required>

</div>



<div class="mb-3">

<label>Email</label>

<input type="email"
name="email"
class="form-control">

</div>



<div class="mb-3">

<label>Password</label>

<input type="password"
name="password"
class="form-control">

</div>



</div>



<div class="modal-footer">

<button
type="submit"
class="btn btn-success">

<i class="fa-solid fa-save"></i>

Save Changes

</button>

</div>

</form>

</div>

</div>

</div>



<?php endforeach; ?>

</tbody>

</table>

</div>

</div>

</div>



<!-- ======================================
ADD MODAL
====================================== -->

<div class="modal fade"
id="addDepartmentModal"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<input type="hidden"
name="action"
value="add_department">



<div class="modal-header">

<h5 class="modal-title">

Add Department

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

Department Name

</label>

<input type="text"
name="dept_name"
class="form-control"
required>

</div>



<div class="mb-3">

<label class="form-label">

Department Code

</label>

<input type="text"
name="dept_code"
class="form-control"
required>

</div>


</div>



<div class="modal-footer">

<button
type="submit"
class="btn btn-success">

<i class="fa-solid fa-save"></i>

Add Department

</button>

</div>

</form>

</div>

</div>

</div>



<?php require_once "../../includes/footer.php"; ?>



<!-- ======================================
DELETE CONFIRMATION SCRIPT
====================================== -->

<script>

document.querySelectorAll(".delete-btn")
.forEach(btn => {

    btn.addEventListener("click", function(e) {

        if (!confirm(
            "Are you sure you want to delete this department?"
        )) {

            e.preventDefault();

        }

    });

});

</script>