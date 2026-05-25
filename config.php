<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "postal_express"
);

if(!$conn){
    die("Database Connection Failed");
}

?>