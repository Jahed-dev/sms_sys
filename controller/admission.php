<?php
session_start();

//super global variable $_get, $_post, $_request, $_files, $_cookie, $_session, $_server, $_env


// echo"<pre>";
// print_r($_REQUEST);

$studentName = $_REQUEST['studentName'];
$email = $_REQUEST['email'];
$age = $_REQUEST['age'];
$dob = $_REQUEST['dob'];
$address = $_REQUEST['address'];
$phone = $_REQUEST['phone'];
$paymentGateway = $_REQUEST['paymentGateway'] ?? 'caseh';
$transactionId = $_REQUEST["transactionId"];
$errors = [];


//name validation
if(empty($studentName)){
    $errors['name_err'] = "Student name is required";
}
else if(is_numeric($studentName)){
  $errors['name_err'] = "student name should be string";
}
else if(strlen($studentName)<4){
         $errors['name_err'] = "student name should be at least 4 characters";
    }
else if(strlen($studentName)>30){
        $errors['name_err'] = "student name should be at most 30 characters";
    }

 //email validation
 
if(empty($email)){
     $errors['email_err'] =  "email is required";
}  
else if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
    $errors['email_err'] =  "invalid email";
} 

//age validation
if(empty($age)){
    $errors['age_err'] = "age is required";
}  
else if(!is_numeric($age)){
    $errors['age_err'] = "age should be a number";
} 
else if($age<10 || $age>75){
    $errors['age_err'] = "age should be between 10 and 75";
}

//date of birth validation


if(empty($dob)){
    $errors['dob_err'] = "date of birth is required";
}  
else if(strtotime($dob) > time()){
    $errors['dob_err'] = "date of birth cannot be in the future";
}

//address validation
if(empty($address)){
    $errors['address_err'] = "address is required";
}  
else if(strlen($address)<10){
    $errors['address_err'] = "address should be at least 10 characters";
} 
else if(strlen($address)>100){
    $errors['address_err'] = "address should be at most 100 characters";
}

//phone validation
if(empty($phone)){
    $errors['phone_err'] = "phone number is required";
}
else if(!preg_match("/^01[3-9][0-9]{8}$/",$phone)){
    $errors['phone_err'] = "invalid phone number";
}
else if(strlen($phone)!=11){
    $errors['phone_err'] = "phone number should be 11 digits";
}

// echo"<pre>";
// print_r($errors);

if(count($errors)>0){
    $_SESSION['form_errors'] = $errors;
    header("location: ../index.php");
  
}
