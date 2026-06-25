<?php

$first_name = $_POST['first_name'];
$last_name  = $_POST['last_name'];
$birthday        = $_POST['birthday'];
$profession = $_POST['profession'];
$email      = $_POST['emailaddress'];
$phone      = $_POST['phone'];

$to = "info@theeowl.in";
$subject = "Registration Form Submission";

$message =
"First Name: $first_name\n".
"Last Name: $last_name\n".
"birthday: $birthday\n".
"Profession: $profession\n".
"Email: $email\n".
"Phone: $phone";

$headers = "From: info@theeowl.in";

if(mail($to, $subject, $message, $headers)){
    header("Location: thankyou.html");
    exit;
}else{
    echo "Mail sending failed.";
}
?>