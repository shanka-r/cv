<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

require __DIR__ . '/php_mailer/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//  Get JSON data
$data = json_decode(file_get_contents("php://input"), true);

//  Fields
$first_name   = $data['first_name'] ?? '';
$last_name    = $data['last_name'] ?? '';
$email        = $data['email'] ?? '';
$company      = $data['company'] ?? '';
$project_type = $data['project_type'] ?? '';
$budget       = $data['budget'] ?? '';
$message      = $data['message'] ?? '';

//  Validation
if (!$email || !$message) {
    echo json_encode([
        "status" => "error",
        "msg" => "Email and Message are required"
    ]);
    exit;
}

// ==========================
//  ADMIN MAIL
// ==========================

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'gvtsnu@gmail.com';
    $mail->Password = 'rpgkzvybquhkwmhg'; // ⚠️ change later
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;

    $mail->setFrom('gvtsnu@gmail.com', 'Website Form');
    $mail->addAddress('gvtsnu@gmail.com');

    //  CC
    // $mail->addCC('manager1@gmail.com');
    // $mail->addCC('manager2@gmail.com');

    //  BCC
    // $mail->addBCC('hr1@gmail.com');
    // $mail->addBCC('hr2@gmail.com');

    $mail->isHTML(true);
    $mail->Subject = "New Project Inquiry";

    $mail->Body = "
        <h2>New Form Submission</h2>

        <b>First Name:</b> $first_name <br>
        <b>Last Name:</b> $last_name <br>
        <b>Email:</b> $email <br>
        <b>Company:</b> $company <br>
        <b>Project Type:</b> $project_type <br>
        <b>Budget:</b> $budget <br>
        <b>Message:</b> $message
    ";

    //  Send admin mail
    if (!$mail->send()) {
        echo json_encode([
            "status" => "error",
            "msg" => $mail->ErrorInfo
        ]);
        exit;
    }

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "msg" => $mail->ErrorInfo
    ]);
    exit;
}


// ==========================
//  AUTO REPLY MAIL
// ==========================

try {
    $replyMail = new PHPMailer(true);

    $replyMail->isSMTP();
    $replyMail->Host = 'smtp.gmail.com';
    $replyMail->SMTPAuth = true;
    $replyMail->Username = 'gvtsnu@gmail.com';
    $replyMail->Password = 'rpgkzvybquhkwmhg';
    $replyMail->SMTPSecure = 'tls';
    $replyMail->Port = 587;

    $replyMail->setFrom('gvtsnu@gmail.com', 'Support Team');
    $replyMail->addAddress($email, $first_name . ' ' . $last_name);

    $replyMail->isHTML(true);
    $replyMail->Subject = "We received your message ";

    $replyMail->Body = "
        <h3>Hi $first_name,</h3>

        <p>Thank you for contacting us.</p>

        <p>We have received your inquiry regarding <b>$project_type</b>.</p>

        <p>Our team will get back to you shortly.</p>

        <br>

        <p>Best Regards,<br>Support Team</p>
    ";

    $replyMail->send();

} catch (Exception $e) {
    // optional: log error
}


// ==========================
//  FINAL RESPONSE
// ==========================

echo json_encode([
    "status" => "success",
    "msg" => "Mail sent successfully"
]);