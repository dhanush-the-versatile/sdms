<?php
require_once "config.php";

/*
========================================
AUTO REDIRECT IF ALREADY LOGGED IN
========================================
*/

if (isset($_SESSION['role'])) {

    switch ($_SESSION['role']) {

        case ROLE_STUDENT:
            header("Location: " . STUDENT_DASHBOARD);
            exit;

        case ROLE_FACULTY:
            header("Location: " . FACULTY_DASHBOARD);
            exit;

        case ROLE_HOD:
            header("Location: " . HOD_DASHBOARD);
            exit;

        case ROLE_DEAN:
            header("Location: " . DEAN_DASHBOARD);
            exit;

        case ROLE_ADMIN:
            header("Location: " . ADMIN_DASHBOARD);
            exit;
    }
}

/*
========================================
DISPLAY ERROR MESSAGE
========================================
*/

$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);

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


<!-- New Login CSS -->

<link rel="stylesheet"
href="<?php echo BASE_URL; ?>/assets/css/login.css">


</head>


<body>



<div class="login-wrapper">


    <!-- LEFT SIDE -->

    <div class="login-left">

        <div class="brand-section">

            <img src="<?php echo BASE_URL; ?>/assets/images/logo.png"
                 class="brand-logo">

            <h2>

                College_name Skill Development  
                Management System

            </h2>

            <p>

                A centralized platform for managing internships,
                hackathons, workshops, and faculty development
                programs efficiently.

            </p>

        </div>

    </div>



    <!-- RIGHT SIDE -->

    <div class="login-right">

        <div class="login-card">

            <h4 class="login-title">

                System Login

            </h4>


            <?php if ($error): ?>

            <div class="alert alert-danger">

                <?php echo htmlspecialchars($error); ?>

            </div>

            <?php endif; ?>


            <form action="<?php echo BASE_URL; ?>/auth/login_process.php"
                  method="POST">

                <!-- EMAIL -->

                <div class="mb-3">

                    <label>Email Address</label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="fa-solid fa-envelope"></i>

                        </span>

                        <input type="email"
                               name="email"
                               class="form-control"
                               required>

                    </div>

                </div>


                <!-- PASSWORD -->

                <div class="mb-3">

                    <label>Password</label>

                    <div class="input-group">

                        <span class="input-group-text">

                            <i class="fa-solid fa-lock"></i>

                        </span>

                        <input type="password"
                               name="password"
                               class="form-control"
                               required>

                    </div>

                </div>


                <!-- BUTTON -->

                <button type="submit"
                        class="btn login-btn w-100">

                    <i class="fa-solid fa-right-to-bracket"></i>

                    Login

                </button>

            </form>

        </div>

    </div>


</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>