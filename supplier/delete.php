<?php

require "../inc/config.php";
require "../inc/functions.php";
requestmethod("POST");

$id = (int)($_POST['id'] ?? 0);
if ($id == 0) {
    apiresponse("id required", null, 400);
}

$stmt = mysqli_prepare($conn, "DELETE FROM supplier WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);

if (!mysqli_stmt_execute($stmt)) {
    apiresponse("cannot delete (supplier has products)", null, 400);
}
if (mysqli_stmt_affected_rows($stmt) == 0) {
    apiresponse("not found", null, 404);
}
apiresponse("deleted");