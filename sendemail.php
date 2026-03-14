<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$message = $_POST['message'];

$to = "yourbusiness@email.com"; // your email

$subject = "New Catering Inquiry";

$body = "
New Message from Website

Name: $name
Email: $email
Phone: $phone

Message:
$message
";

$headers = "From: $email";

mail($to,$subject,$body,$headers);


// Auto reply to customer
$customer_subject = "Thank You for Contacting Us";

$customer_body = "
Dear $name,

Thank you for contacting Royal Catering Services.

We received your message and will contact you soon.

Regards,
Royal Catering Team
";

$customer_headers = "From: yourbusiness@email.com";

mail($email,$customer_subject,$customer_body,$customer_headers);

echo "<script>alert('Message Sent Successfully'); window.location='contact.html';</script>";

}

?>