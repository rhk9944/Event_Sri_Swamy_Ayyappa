<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$date = $_POST['event_date'];
$guests = $_POST['guests'];
$food = $_POST['food'];
$message = $_POST['message'];

try {

$mail->isSMTP();
$mail->Host = 'smtp.gmail.com';
$mail->SMTPAuth = true;
$mail->Username = 'yourgmail@gmail.com';
$mail->Password = 'your_app_password';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

$mail->setFrom('yourgmail@gmail.com','Catering Website');

$mail->addAddress('yourgmail@gmail.com');

$mail->Subject = "New Catering Booking";

$mail->Body = "
New Booking Received

Name: $name
Email: $email
Phone: $phone
Event Date: $date
Guests: $guests
Food Type: $food

Message:
$message
";

$mail->send();


/* Auto reply to customer */

$reply = new PHPMailer(true);

$reply->isSMTP();
$reply->Host = 'smtp.gmail.com';
$reply->SMTPAuth = true;
$reply->Username = 'yourgmail@gmail.com';
$reply->Password = 'your_app_password';
$reply->SMTPSecure = 'tls';
$reply->Port = 587;

$reply->setFrom('yourgmail@gmail.com','Royal Catering');
$reply->addAddress($email);

$reply->Subject = "Booking Received";

$reply->Body = "
Dear $name,

Thank you for booking our catering service.

Event Date: $date
Guests: $guests

Our team will contact you soon.

Regards
Royal Catering Team
";

$reply->send();

echo "<script>alert('Booking Submitted Successfully'); window.location='booking.html';</script>";

} catch (Exception $e) {
echo "Error: {$mail->ErrorInfo}";
}

?>