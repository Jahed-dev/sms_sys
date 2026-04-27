<?php

//super global variable $_get, $_post, $_request, $_files, $_cookie, $_session, $_server, $_env


// echo"<pre>";
// print_r($_REQUEST);

$studentName = $_REQUEST["studentName"];
$email= $_REQUEST["email"];
$age = $_REQUEST["age"];
$dob = $_REQUEST["dob"];
$address = $_REQUEST["address"];
$phone = $_REQUEST["phone"];
$paymentGateway = $_REQUEST["paymentGateway"];
$transactionId = $_REQUEST["transactionId"];


if(empty($studentName)){
    echo "Student name is required";
}
