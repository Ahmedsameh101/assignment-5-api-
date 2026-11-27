<?php

require "../inc/config.php";
require "../inc/functions.php";
requestmethod("GET");

$id = (int)($_GET['id'] ?? 0);

$result = mysqli_query($conn, "SELECT * FROM products WHERE id = $id");
$row = mysqli_fetch_assoc($result);

if (!$row) {
    apiresponse("not found", null, 404);
}
apiresponse("success", $row);