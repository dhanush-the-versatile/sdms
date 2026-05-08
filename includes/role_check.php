<?php
/*
========================================
ROLE CHECK (Refactored)
Secure Role Validation + Session Safety
========================================
*/

require_once __DIR__ . "/session.php";


/*
========================================
CHECK ROLE ACCESS
========================================
*/

function checkRole($allowed_roles = [])
{

    /* ======================================
    CHECK IF USER LOGGED IN
    ====================================== */

    if (
        !isset($_SESSION['user_id']) ||
        !isset($_SESSION['role'])
    ) {

        header(
            "Location: " .
            BASE_URL . "/index.php"
        );

        exit;

    }


    /* ======================================
    VALIDATE ROLE
    ====================================== */

    if (
        !in_array(
            $_SESSION['role'],
            $allowed_roles
        )
    ) {

        header(
            "Location: " .
            BASE_URL . "/index.php"
        );

        exit;

    }

}


/*
========================================
HELPER FUNCTIONS (Future Ready)
========================================
*/


/* Get Logged User ID */

function getUserId()
{

    return $_SESSION['user_id'] ?? null;

}


/* Get Logged User Role */

function getUserRole()
{

    return $_SESSION['role'] ?? null;

}


/* Get Department ID (Important for HOD routing) */

function getDepartmentId()
{

    return $_SESSION['department_id'] ?? null;

}


/* Check Login Status */

function isLoggedIn()
{

    return isset($_SESSION['user_id']);

}

?>