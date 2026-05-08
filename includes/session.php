<?php
/*
========================================
SESSION SECURITY CHECK
(PRODUCTION SAFE PATH)
========================================
*/

/*
Use absolute path to config
*/

require_once __DIR__ . "/../config.php";


/*
========================================
CHECK LOGIN
========================================
*/

if (!isset($_SESSION['user_id'])) {

    header("Location: " . BASE_URL . "/index.php");

    exit;
}


/*
========================================
SESSION TIMEOUT
========================================
*/

if (isset($_SESSION['LAST_ACTIVITY'])) {

    if (
        time() - $_SESSION['LAST_ACTIVITY']
        > SESSION_TIMEOUT
    ) {

        session_unset();

        session_destroy();

        header("Location: " . BASE_URL . "/index.php");

        exit;
    }
}


/*
========================================
UPDATE ACTIVITY TIME
========================================
*/

$_SESSION['LAST_ACTIVITY'] = time();

?>