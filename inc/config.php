<?php

$conn = mysqli_connect('localhost' , 'root' , '' , 'Store');

if(!$conn){
    die("connection failed");
}
header("Content-Type: application/json ; charset=UTF-8 " );