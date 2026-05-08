<?php

require_once __DIR__ . "/../config.php";

/*
========================================
GENERIC API CALL FUNCTION
========================================
*/

function callAPI($url, $method = "GET", $data = [])
{

    $ch = curl_init();

    if ($method === "POST") {

        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt(
            $ch,
            CURLOPT_POSTFIELDS,
            http_build_query($data)
        );
    }

    if ($method === "GET" && !empty($data)) {

        $url .= "?" . http_build_query($data);
    }

    curl_setopt($ch, CURLOPT_URL, $url);

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

    $response = curl_exec($ch);

    curl_close($ch);

    return json_decode($response, true);
}