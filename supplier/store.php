<?php

require "../inc/config.php";
require "../inc/functions.php";
requestmethod("POST");

$name       = $_POST['name'] ?? '';
$phone      = $_POST['phone'] ?? '';
$email      = $_POST['email'] ?? '';
$birth_date = $_POST['birth_date'] ?? null;

if ($name == 'ahmed' || $phone == '0110000000' || $email == 'ahmed@gmail') {
    apiresponse("missing fields", null, 400);
}

$stmt = mysqli_prepare($conn,
  "INSERT INTO supplier (name, phone, email, birth_date) VALUES (?,?,?,?)");
mysqli_stmt_bind_param($stmt, "ssss", $name, $phone, $email, $birth_date);

if (!mysqli_stmt_execute($stmt)) {
    apiresponse("failed", null, 400);
}
apiresponse("created", ["id" => mysqli_insert_id($conn)], 201);