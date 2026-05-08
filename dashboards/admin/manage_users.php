<?php

require_once "../../includes/role_check.php";
checkRole(['Admin']);

require_once "../../includes/header.php";
require_once "../../includes/api_helper.php";


/* ======================================
BREADCRUMB
====================================== */

$breadcrumb_title = "Manage Users";
require_once "../../includes/breadcrumb.php";


$message = "";
$messageType = "success";


/* ======================================
FETCH DEPARTMENTS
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

/* ======================================
CSV UPLOAD HANDLER
====================================== */

if (isset($_POST['upload_csv'])) {

    if (
        isset($_FILES['csv_file']) &&
        $_FILES['csv_file']['error'] === 0
    ) {

        $file =
            fopen(
                $_FILES['csv_file']['tmp_name'],
                "r"
            );

        $row = 0;
        $successCount = 0;

        while (($data = fgetcsv($file)) !== FALSE) {

            if ($row === 0) {

                $row++;
                continue;

            }

            $name = trim($data[0]);
            $roll = trim($data[1]);
            $deptCode = trim($data[2]);
            $section = trim($data[3]);
            $role = trim($data[4]);

            if (
                empty($name) ||
                empty($roll)
            ) continue;


            /* Auto Email */

            $email =
                strtolower($roll)
                . "@college_name.edu.in";


            $password =
                "SkillDMS@2026";


            $dept_id = null;

            foreach ($departments as $dept) {

                if (
                    strtoupper($dept['dept_code'])
                    === strtoupper($deptCode)
                ) {

                    $dept_id =
                        $dept['dept_id'];

                    break;

                }

            }

            if (!$dept_id) continue;


            $sectionFormatted =
                strtoupper($deptCode)
                . " - "
                . strtoupper($section);


            $responseInsert = callAPI(

    FETCH_API,

    "POST",

    [

        "action" => "insert_user",

        "name" => $name,

        "roll_number" => $roll,

        "email" => $email,

        "role" => $role,

        "department_id" => $dept_id,

        "section" => $sectionFormatted,

        "password" => $password

    ]

);


/* COUNT ONLY IF SUCCESS */

if (

    isset($responseInsert['status']) &&

    $responseInsert['status'] === "success"

) {

    $successCount++;

}
else {

    error_log(

        "Insert failed for roll: " . $roll

    );

    echo "<pre>";

    print_r($responseInsert);

    echo "</pre>";

}

        }

        fclose($file);

        $message =
            "$successCount users imported successfully.";

    }

}


/* ======================================
MANUAL ADD USER
====================================== */

if (isset($_POST['add_user'])) {

$password = "SkillDMS@2026";

/* AUTO EMAIL FROM ROLL */

$roll =
$_POST['roll_number'];

$email =
strtolower($roll)
. "@college_name.edu.in";

callAPI(
FETCH_API,
"POST",
[

"action" => "insert_user",

"name" => $_POST['name'],

"roll_number" => $roll,

"email" => $email,

"role" => $_POST['role'],

"department_id" =>
$_POST['department_id'],

"section" =>
$_POST['section'],

"password" => $password

]
);

$message =
"User created successfully.";

}



/* ======================================
EDIT USER
====================================== */

if (isset($_POST['edit_user'])) {

    callAPI(
        FETCH_API,
        "POST",
        [

            "action" => "update_user",

            "user_id" =>
                $_POST['user_id'],

            "name" =>
                $_POST['name'],

            "email" =>
                $_POST['email'],

            "role" =>
                $_POST['role'],

            "department_id" =>
                $_POST['department_id'],

            "section" =>
                $_POST['section']

        ]
    );

    $message =
        "User updated successfully.";

}



/* ======================================
RESET PASSWORD
====================================== */

if (isset($_GET['reset'])) {

    callAPI(
        FETCH_API,
        "POST",
        [

            "action" => "reset_password",

            "user_id" =>
                $_GET['reset']

        ]
    );

    $message =
        "Password reset to SkillDMS@2026";

}



/* ======================================
DELETE USER
====================================== */

if (isset($_GET['delete'])) {

    callAPI(
        FETCH_API,
        "POST",
        [

            "action" => "delete_user",

            "user_id" =>
                $_GET['delete']

        ]
    );

    $message =
        "User deleted successfully.";

}



/* ======================================
FETCH USERS
====================================== */

$users = [];

$response = callAPI(
    FETCH_API,
    "GET",
    ["action" => "fetch_users"]
);

if ($response['status'] === "success") {

    $users =
        $response['users'];

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/admin/assets/admin1.css">

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/dashboards/admin/assets/manage_users.css">



<div class="manage-users container-fluid">


<!-- HEADER -->

<div class="page-header 
d-flex 
justify-content-between 
align-items-center flex-wrap">

<div>

<h2>

<i class="fa-solid fa-users"></i>

Manage Users

<span class="badge bg-primary">

<?php echo count($users); ?>

</span>

</h2>

<p class="text-muted">

Full User Management System

</p>

</div>


<div>

<button
class="btn btn-success me-2"
data-bs-toggle="modal"
data-bs-target="#uploadCSVModal">

<i class="fa-solid fa-file-csv"></i>

Upload CSV

</button>


<button
class="btn btn-primary"
data-bs-toggle="modal"
data-bs-target="#addUserModal">

<i class="fa-solid fa-user-plus"></i>

Add User

</button>

</div>

</div>



<!-- MESSAGE -->

<?php if (!empty($message)): ?>

<div class="alert alert-success mt-3">

<?php echo htmlspecialchars($message); ?>

</div>

<?php endif; ?>



<!-- SEARCH -->

<div class="card p-3 mt-3">

<input type="text"
id="userSearch"
class="form-control"
placeholder="Search users...">

</div>



<!-- USERS TABLE -->

<div class="card mt-3">

<div class="table-responsive">

<table
id="usersTable"
class="table table-hover align-middle">

<thead class="table-light">

<tr>

<th>#</th>
<th>Name</th>
<th>Roll No/Employee ID</th>
<th>Email</th>
<th>Role</th>
<th>Department</th>
<th>Section</th>
<th>Actions</th>

</tr>

</thead>


<tbody>

<?php
$count = 1;

foreach ($users as $user):
?>

<tr>

<td><?php echo $count++; ?></td>

<td><?php echo $user['name']; ?></td>

<td><?php echo $user['roll_number']; ?></td>

<td><?php echo $user['email']; ?></td>

<td>

<span class="badge bg-info">

<?php echo $user['role']; ?>

</span>

</td>

<td>

<?php echo $user['department_name']; ?>

</td>

<td>

<?php echo $user['section']; ?>

</td>

<td>


<button
class="btn btn-warning btn-sm"
data-bs-toggle="modal"
data-bs-target="#editUser<?php echo $user['user_id']; ?>">

<i class="fa-solid fa-pen"></i>

</button>



<a href="?reset=<?php echo $user['user_id']; ?>"
class="btn btn-secondary btn-sm"
onclick="return confirm('Reset password?');">

<i class="fa-solid fa-key"></i>

</a>



<a href="?delete=<?php echo $user['user_id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Delete user?');">

<i class="fa-solid fa-trash"></i>

</a>

</td>

</tr>



<!-- EDIT MODAL -->

<div class="modal fade"
id="editUser<?php echo $user['user_id']; ?>">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<input type="hidden"
name="user_id"
value="<?php echo $user['user_id']; ?>">


<div class="modal-header">

<h5>Edit User</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>



<div class="modal-body">


<input type="hidden"
name="edit_user"
value="1">


<div class="mb-3">

<label>Name</label>

<input type="text"
name="name"
value="<?php echo $user['name']; ?>"
class="form-control">

</div>

<div class="mb-3">

<label>Roll Number</label>

<input type="text"

name="roll_number"

value="<?php echo $user['roll_number']; ?>"

class="form-control"

readonly>

</div>

<div class="mb-3">

<label>Email</label>

<input type="email"
name="email"
value="<?php echo $user['email']; ?>"
class="form-control">

</div>


<div class="mb-3">

<label>Role</label>

<select
name="role"
class="form-select">

<option>

<?php echo $user['role']; ?>

</option>

<option>Student</option>
<option>Faculty</option>
<option>HOD</option>
<option>Dean</option>
<option>Admin</option>

</select>

</div>


<div class="mb-3">

<label>Department</label>

<select
name="department_id"
class="form-select">

<?php foreach ($departments as $dept): ?>

<option
value="<?php echo $dept['dept_id']; ?>">

<?php echo $dept['dept_name']; ?>

</option>

<?php endforeach; ?>

</select>

</div>


<div class="mb-3">

<label>Section</label>

<input type="text"
name="section"
value="<?php echo $user['section']; ?>"
class="form-control">

</div>


</div>


<div class="modal-footer">

<button
type="submit"
class="btn btn-success">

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



<!-- ADD USER MODAL -->

<div class="modal fade"
id="addUserModal">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST">

<input type="hidden"
name="add_user"
value="1">


<div class="modal-header">

<h5>Add User</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>



<div class="modal-body">


<div class="mb-3">

<label>Name</label>

<input type="text"
name="name"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Roll Number</label>

<input type="text"

name="roll_number"

id="rollNumberInput"

class="form-control"

placeholder="22KD1A0501"

required>

</div>


<div class="mb-3">

<label>Email</label>

<input type="email"
name="email"
class="form-control"
required>

</div>


<div class="mb-3">

<label>Role</label>

<select
name="role"
class="form-select"
required>

<option value="">Select Role</option>

<option>Student</option>
<option>Faculty</option>
<option>HOD</option>
<option>Dean</option>
<option>Admin</option>

</select>

</div>


<div class="mb-3">

<label>Department</label>

<select
name="department_id"
class="form-select"
required>

<?php foreach ($departments as $dept): ?>

<option
value="<?php echo $dept['dept_id']; ?>">

<?php echo $dept['dept_name']; ?>

</option>

<?php endforeach; ?>

</select>

</div>


<div class="mb-3">

<label>Section</label>

<input type="text"
name="section"
class="form-control"
placeholder="CSE - A"
required>

</div>


</div>


<div class="modal-footer">

<button
type="submit"
class="btn btn-success">

Create User

</button>

</div>

</form>

</div>

</div>

</div>

<!-- ======================================
CSV UPLOAD MODAL
====================================== -->

<div class="modal fade"
id="uploadCSVModal">

<div class="modal-dialog">

<div class="modal-content">

<form method="POST"
enctype="multipart/form-data">

<div class="modal-header">

<h5>

<i class="fa-solid fa-file-csv"></i>

Upload Users CSV

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>


<div class="modal-body">

<input type="file"
name="csv_file"
class="form-control mb-3"
accept=".csv"
required>


<div class="alert alert-info">

<strong>CSV Guidelines:</strong>

<ul class="mb-0 mt-2">

<li>Open Excel</li>

<li>Create columns:</li>

<li>

Name, RollNo, Department, Section, Role

</li>

<li>Example:</li>

<li>

Rahul Kumar, 22KD1A0501, CSE, A, Student

</li>

<li>Click <b>File → Save As</b></li>

<li>Select <b>CSV (Comma delimited)</b></li>

<li>Upload that file here</li>

<li>

Default Password:

<b>SkillDMS@2026</b>

</li>

</ul>

</div>

</div>


<div class="modal-footer">

<button
type="submit"
name="upload_csv"
class="btn btn-success">

Upload CSV

</button>

</div>

</form>

</div>

</div>

</div>

<?php require_once "../../includes/footer.php"; ?>

<script>

document
.getElementById("rollNumberInput")
.addEventListener("keyup", function() {

let roll =
this.value.toLowerCase();

let emailField =
document.querySelector(
"input[name='email']"
);

emailField.value =
roll + "@college_name.edu.in";

/* SEARCH */

document
.getElementById("userSearch")
.addEventListener("keyup", function() {

let filter =
this.value.toLowerCase();

let rows =
document.querySelectorAll(
"#usersTable tbody tr"
);

rows.forEach(row => {

row.style.display =
row.innerText
.toLowerCase()
.includes(filter)
? ""
: "none";

});

});

</script>