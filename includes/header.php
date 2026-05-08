<?php

require_once __DIR__ . "/../config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title><?php echo SITE_NAME; ?></title>


<!-- Favicon -->

<link rel="icon"
type="image/png"
href="<?php echo BASE_URL; ?>/assets/images/favicon.png">


<!-- Bootstrap -->

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">


<!-- Font Awesome -->

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
rel="stylesheet">


<!-- Header CSS -->

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/assets/css/header.css">

</head>



<body>



<!-- ======================================
MAIN HEADER
====================================== -->

<header class="main-header">


<!-- LEFT SIDE -->

<div class="header-left">

<a href="<?php echo BASE_URL; ?>/index.php"
class="logo-box">

<img src="<?php echo BASE_URL; ?>/assets/images/logo.png"
class="logo-img">

<span class="logo-text">



</span>

</a>

</div>



<!-- RIGHT SIDE -->

<div class="header-right">

<?php if (isset($_SESSION['name'])): ?>


<!-- PROFILE DROPDOWN -->

<div class="dropdown">

<button
class="profile-btn dropdown-toggle"
type="button"
data-bs-toggle="dropdown">

<i class="fa-solid fa-user-circle"></i>

<span class="profile-text">

Profile

</span>

</button>


<ul class="dropdown-menu dropdown-menu-end">


<!-- Login Stats -->

<li>

<a class="dropdown-item disabled text-muted small"
style="cursor: default;">

<i class="fa-solid fa-clock"></i>

<?php 
echo isset($_SESSION['login_date']) 
    ? "Last Login: " . 
        $_SESSION['login_date'] . " " .
        $_SESSION['login_time']
    : "Login Information";
?>

</a>

</li>

<li><hr class="dropdown-divider"></li>


<!-- Profile Page -->

<li>

<a class="dropdown-item"

href="<?php echo BASE_URL; ?>/profile.php">

<i class="fa-solid fa-id-badge"></i>

My Profile

</a>

</li>


<!-- Logout -->

<li>

<a class="dropdown-item text-danger"

href="<?php echo BASE_URL; ?>/auth/logout.php">

<i class="fa-solid fa-right-from-bracket"></i>

Logout

</a>

</li>

</ul>

</div>


<?php endif; ?>

</div>


</header>



<!-- PAGE CONTENT WRAPPER -->

<div class="page-container">