 <?php
//get data from form  
$name = $_POST['name'];
$email= $_POST['emailaddress'];
$phone= $_POST['phone'];
$subject=$_POST['subject']
$to = "info@theowlinc.in";
$subject = "Mail From The Owl Inc.";
$txt ="Name = ". $name . "\r\n  Email = " . $email . "\r\n Phone =" . $phone .
"\r\n Subject=" . $subject;
$headers = "From: noreply@theowlinc.in" . "\r\n" .
"CC: somebodyelse@example.com";
if($email!=NULL){
    mail($to,$subject,$txt,$headers);
}
//redirect
header("Location:thankyou.html");
?> 