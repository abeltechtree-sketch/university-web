<?php 
$name = $_post['name'];
$visiter_email = $_post['email'];
$subject = $_post['subject'];
$message = $_post['message'];


$email_form = 'info@yourwebsite.com';

$email_subject = 'New Form Submission';

$email_body = "User Name: $name.\n".
               "User email: $visitor_email.\n".
                "subject: subject.\n".
                 "User message: $message.\n".


    
        

$to = 'abletechtree@gmail.com';

$headers = "From:$email_form \r\n";

$headers .="Reply-To: $vistor_email \r\n";


mail($to,$email_subject,$email_body,$headers);


header("location: contact.html");
?>