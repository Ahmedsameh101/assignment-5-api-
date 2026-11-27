<?php

require "../inc/config.php";
require "../inc/functions.php";
requestmethod("POST");

$name= $_POST['name'] ?? '';
$code= $_POST['code'] ?? '';
$description = $_POST['description'] ?? null;
$price= $_POST['price'] ?? '';
$supplier_id = (int)($_POST['supplier_id'] ?? 0);
$image= $_POST['image'] ?? null;

if ($name == '' || $code == '' || $price == '' || $supplier_id == 0) {
    apiresponse("missing fields", null, 400);
}

$stmt = mysqli_prepare($conn,
  "INSERT INTO products (name, code, description, price, supplier_id, image) VALUES (?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, "ssssis", $name, $code, $description, $price, $supplier_id, $image);

if (!mysqli_stmt_execute($stmt)) {
    apiresponse("failed (check supplier_id)", null, 400);
}
apiresponse("created", ["id" => mysqli_insert_id($conn)], 201);