<?php

function apiresponse($message = "success", $data = null, $status = 200)
{
    http_response_code($status);
    echo json_encode([
        "message" => $message,
        "data" => $data
    ]);
    exit();
}

function requestmethod($method = "GET")
{
    if ($_SERVER['REQUEST_METHOD'] !== strtoupper($method)) {
        apiresponse("method not allowed", null, 405);
    }
}