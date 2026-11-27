<?php

require "../inc/config.php";
require "../inc/functions.php";
requestmethod("GET");

$result = mysqli_query($conn, "SELECT * FROM supplier");
$data = mysqli_fetch_all($result, MYSQLI_ASSOC);

apiresponse("success", $data);