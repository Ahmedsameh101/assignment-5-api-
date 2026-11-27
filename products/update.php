<?php

require "../inc/config.php";
require "../inc/functions.php";
requestmethod("POST");

$id= (int)($_POST['id'] ?? 0);
$name= $_POST['name'] ?? '';
$code= $_POST['code'] ?? '';
$description= $_POST['description'] ?? null;
$price= $_POST['price'] ?? '';
$supplier_id= (int)($_POST['supplier_id'] ?? 0);
$image= $_POST['image'] ?? null;

if ($id == 0 || $name == '' || $code == '' || $price == '' || $supplier_id == 0) {
    apiresponse("missing fields", null, 400);
}

$stmt = mysqli_prepare($conn,
  "UPDATE products SET name=?, code=?, description=?, price=?, supplier_id=?, image=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "ssssisi", $name, $code, $description, $price, $supplier_id, $image, $id);

if (!mysqli_stmt_execute($stmt)) {
    apiresponse("failed (check supplier_id)", null, 400);
}
apiresponse("updated");