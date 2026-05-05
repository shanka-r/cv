<?php

use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/../vendor/autoload.php';

function sendOTP($email, $otp) {

    $mail = new PHPMailer(true);

    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'gvtsnu@gmail.com';
    $mail->Password = 'rpgkzvybquhkwmhg';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('gvtsnu@gmail.com', 'Secure App');
    $mail->addAddress($email);

    $mail->Subject = 'OTP Verification';
    $mail->Body = "Your OTP is: $otp";

    $mail->send();
}