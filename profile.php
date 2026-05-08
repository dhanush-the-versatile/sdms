<?php

require_once "includes/role_check.php";
require_once "includes/header.php";
require_once "includes/api_helper.php";


/* ======================================
BREADCRUMB TITLE
====================================== */

$breadcrumb_title = "My Profile";
require_once "includes/breadcrumb.php";


$message = "";
$messageType = "success";


/* ======================================
FETCH USER PROFILE
====================================== */

$user = [];

try {

    $response = callAPI(
        FETCH_API,
        "GET",
        [
            "action" => "fetch_single_user",
            "user_id" => $_SESSION['user_id']
        ]
    );

    if (
        isset($response['status']) &&
        $response['status'] === "success"
    ) {

        $user = $response['user'];

    }

} catch (Exception $e) {}



/* ======================================
UPDATE EMAIL
====================================== */

if (isset($_POST['update_email'])) {

    $response = callAPI(
        FETCH_API,
        "POST",
        [

            "action" => "update_user_email",

            "user_id" =>
                $_SESSION['user_id'],

            "email" =>
                $_POST['email']

        ]
    );

    if ($response['status'] === "success") {

        $message =
            "Email updated successfully.";

        $messageType =
            "success";

    } else {

        $message =
            "Failed to update email.";

        $messageType =
            "danger";

    }

}



/* ======================================
CHANGE PASSWORD
====================================== */

if (isset($_POST['change_password'])) {

    $response = callAPI(
        FETCH_API,
        "POST",
        [

            "action" => "change_password",

            "user_id" =>
                $_SESSION['user_id'],

            "current_password" =>
                $_POST['current_password'],

            "new_password" =>
                $_POST['new_password']

        ]
    );

    if ($response['status'] === "success") {

        $message =
            "Password changed successfully.";

        $messageType =
            "success";

    } else {

        $message =
            "Password update failed.";

        $messageType =
            "danger";

    }

}

?>


<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/assets/css/profile.css">



<div class="container-fluid profile-page">



<!-- ======================================
PAGE HEADER
====================================== -->

<div class="page-header">

<h2>

<i class="fa-solid fa-user"></i>

My Profile

</h2>

<p class="text-muted">

Manage your account information.

</p>

</div>



<!-- MESSAGE -->

<?php if (!empty($message)): ?>

<div class="alert alert-<?php echo $messageType; ?>">

<?php echo htmlspecialchars($message); ?>

</div>

<?php endif; ?>



<div class="row g-4">



<!-- ======================================
PROFILE DETAILS
====================================== -->

<div class="col-lg-6">

<div class="card profile-card">

<div class="card-body">

<h5>

<i class="fa-solid fa-id-badge"></i>

Account Information

</h5>



<div class="profile-info">

<p>

<strong>Name:</strong>

<?php echo htmlspecialchars(
$user['name'] ?? ''
); ?>

</p>

<p>

<strong>Role:</strong>

<?php echo htmlspecialchars(
$user['role'] ?? ''
); ?>

</p>

</div>



<form method="POST">


<div class="mb-3">

<label class="form-label">

Email Address

</label>

<input type="email"
name="email"
class="form-control"
value="<?php echo htmlspecialchars(
$user['email'] ?? ''
); ?>"
required>

</div>



<button
type="submit"
name="update_email"
class="btn btn-primary">

<i class="fa-solid fa-envelope"></i>

Update Email

</button>



</form>

</div>

</div>

</div>



<!-- ======================================
CHANGE PASSWORD
====================================== -->

<div class="col-lg-6">

<div class="card profile-card">

<div class="card-body">

<h5>

<i class="fa-solid fa-key"></i>

Change Password

</h5>



<form method="POST">


<div class="mb-3">

<label class="form-label">

Current Password

</label>

<input type="password"
name="current_password"
class="form-control"
required>

</div>



<div class="mb-3">

<label class="form-label">

New Password

</label>

<input type="password"
name="new_password"
class="form-control"
required>

</div>



<button
type="submit"
name="change_password"
class="btn btn-success">

<i class="fa-solid fa-lock"></i>

Update Password

</button>



</form>

</div>

</div>

</div>



</div>



</div>



<?php require_once "includes/footer.php"; ?>