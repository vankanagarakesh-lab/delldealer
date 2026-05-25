<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'src/Exception.php';
require 'src/PHPMailer.php';
require 'src/SMTP.php';

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

/* SAVE TO DATABASE */

$sql = "INSERT INTO contacts(name,email,message)
VALUES('$name','$email','$message')";

mysqli_query($conn,$sql);

/* SEND EMAIL */

$mail = new PHPMailer(true);

try {

$mail->isSMTP();

$mail->Host = 'smtp.gmail.com';

$mail->SMTPAuth = true;

$mail->Username = 'vankarajesh41@gmail.com';

/* REMOVE SPACES FROM APP PASSWORD */

$mail->Password = 'gubiproxwsnasjms';

$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

$mail->Port = 587;

$mail->setFrom(
'vankarajesh41@gmail.com',
'Dell Dealer Website'
);

$mail->addAddress(
'vankarajesh41@gmail.com'
);

$mail->Subject = 'New Customer Message';

$mail->Body = "

New message received from website.

Customer Name: $name

Customer Email: $email

Message:
$message

";

$mail->send();

echo "

<script>

alert('Message Sent Successfully');

window.location.href='contact.php';

</script>

";

}

catch (Exception $e) {

echo "

<h2 style='color:red;font-family:Arial'>

Mail Not Sent

</h2>

";

echo $mail->ErrorInfo;

}

?>