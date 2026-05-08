<?php

/*
========================================
LOGIN PROCESS FILE
========================================
*/

require_once "../config.php";
require_once "../includes/api_helper.php";


/*
========================================
CHECK FORM SUBMISSION
========================================
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {


    /*
    ========================================
    FETCH INPUTS
    ========================================
    */

    $email =
        trim($_POST['email'] ?? '');

    $password =
        trim($_POST['password'] ?? '');


    /*
    ========================================
    VALIDATION
    ========================================
    */

    if (

        empty($email) ||
        empty($password)

    ) {

        $_SESSION['error'] =
            "Email and Password are required.";

        header(
            "Location: " .
            BASE_URL . "/index.php"
        );

        exit;

    }


    /*
    ========================================
    CALL LOGIN API
    ========================================
    */

    $api_url =
        FETCH_API . "?action=login";


    $response = callAPI(

        $api_url,

        "POST",

        [

            "email" =>
                $email,

            "password" =>
                $password

        ]

    );


    /*
    ========================================
    HANDLE LOGIN RESPONSE
    ========================================
    */

    if (

        isset($response['status']) &&
        $response['status'] === "success"

    ) {

        $user =
            $response['user'] ?? [];


        /*
        ====================================
        SECURITY CHECK
        ====================================
        */

        if (empty($user)) {

            $_SESSION['error'] =
                "Invalid login response.";

            header(
                "Location: " .
                BASE_URL . "/index.php"
            );

            exit;

        }


        /*
        ====================================
        CREATE SESSION
        ====================================
        */

        session_regenerate_id(true);


        $_SESSION['user_id'] =
            $user['user_id'] ?? null;

        $_SESSION['name'] =
            $user['name'] ?? '';

        $_SESSION['email'] =
            $user['email'] ?? '';

        $_SESSION['role'] =
            $user['role'] ?? '';

        $_SESSION['department_id'] =
            $user['department_id'] ?? null;

        $_SESSION['section'] =
            $user['section'] ?? null;

        $_SESSION['roll_number'] =
            $user['roll_number'] ?? null;


        /*
        ====================================
        LOGIN TRACKING
        ====================================
        */

        $_SESSION['last_login'] =
            date('Y-m-d H:i:s');

        $_SESSION['login_date'] =
            date('d M Y');

        $_SESSION['login_time'] =
            date('h:i A');


        /*
        ====================================
        ROLE BASED REDIRECTION
        ====================================
        */

        switch ($user['role']) {


            /*
            ====================================
            STUDENT
            ====================================
            */

            case ROLE_STUDENT:

                header(

                    "Location: " .
                    STUDENT_DASHBOARD

                );

                break;


            /*
            ====================================
            FACULTY
            ====================================
            */

            case ROLE_FACULTY:

                header(

                    "Location: " .
                    FACULTY_DASHBOARD

                );

                break;


            /*
            ====================================
            HOD
            ====================================
            */

            case ROLE_HOD:

                header(

                    "Location: " .
                    HOD_DASHBOARD

                );

                break;


            /*
            ====================================
            DEAN
            ====================================
            */

            case ROLE_DEAN:

                header(

                    "Location: " .
                    DEAN_DASHBOARD

                );

                break;


            /*
            ====================================
            PRINCIPAL
            ====================================
            */

            case ROLE_PRINCIPAL:

                header(

                    "Location: " .
                    PRINCIPAL_DASHBOARD

                );

                break;


            /*
            ====================================
            ADMIN
            ====================================
            */

            case ROLE_ADMIN:

                header(

                    "Location: " .
                    ADMIN_DASHBOARD

                );

                break;


            /*
            ====================================
            INVALID ROLE
            ====================================
            */

            default:

                session_unset();

                session_destroy();

                $_SESSION['error'] =
                    "Unauthorized role access.";

                header(

                    "Location: " .
                    BASE_URL . "/index.php"

                );

                exit;

        }

        exit;

    }


    /*
    ========================================
    LOGIN FAILED
    ========================================
    */

    else {

        $_SESSION['error'] =
            $response['message']
            ?? "Invalid login credentials.";

        header(

            "Location: " .
            BASE_URL . "/index.php"

        );

        exit;

    }

}


/*
========================================
INVALID ACCESS
========================================
*/

header(
    "Location: " .
    BASE_URL . "/index.php"
);

exit;

?>