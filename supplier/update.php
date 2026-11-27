<?php

require "../inc/config.php";
require "../inc/functions.php";
requestmethod("POST");

$id         = (int)($_POST['id'] ?? 0);
$name       = $_POST['name'] ?? '';
$phone      = $_POST['phone'] ?? '';
$email      = $_POST['email'] ?? '';
$birth_date = $_POST['birth_date'] ?? null;

if ($id == 0 || $name == '' || $phone == '' || $email == '') {
    apiresponse("missing fields", null, 400);
}

$stmt = mysqli_prepare($conn,
  "UPDATE supplier SET name=?, phone=?, email=?, birth_date=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "ssssi", $name, $phone, $email, $birth_date, $id);

if (!mysqli_stmt_execute($stmt)) {
    apiresponse("failed", null, 400);
}
apiresponse("updated");