<?php

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");

// sanitize input
function clean($data){
    return htmlspecialchars(trim($data));
}

$full_name   = clean($_POST['full_name'] ?? '');
$email       = clean($_POST['email'] ?? '');
$phone       = clean($_POST['phone'] ?? '');
$location    = clean($_POST['location'] ?? '');
$experience  = clean($_POST['experience'] ?? '');
$position    = clean($_POST['position'] ?? '');
$portfolio   = clean($_POST['portfolio'] ?? '');
$cover_letter= clean($_POST['cover_letter'] ?? '');

// validation
if(!$full_name || !$email){
    echo json_encode(["status"=>"error","msg"=>"Name & Email required"]);
    exit;
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo json_encode(["status"=>"error","msg"=>"Invalid email"]);
    exit;
}

// ================= FILE UPLOAD (optional save) =================
$uploadPath = "uploads/";
$fileName = "";

if(isset($_FILES['resume']) && $_FILES['resume']['error'] == 0){

    $allowed = ['pdf','doc','docx'];
    $ext = strtolower(pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION));

    if(in_array($ext, $allowed)){

        if(!is_dir($uploadPath)){
            mkdir($uploadPath, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES['resume']['name']);
        move_uploaded_file($_FILES['resume']['tmp_name'], $uploadPath . $fileName);

    }
}

// ================= MAIL =================
$to = "gvtsnu@gmail.com";
$subject = "Test Application";

$message = "
Full Name: $full_name
Email: $email
Phone: $phone
Location: $location
Experience: $experience
Position: $position
Portfolio: $portfolio
Resume: $fileName

Cover Letter:
$cover_letter
";

$headers = "From: no-reply@localhost\r\n";
$headers .= "Reply-To: $email\r\n";

// $mail = mail($to, $subject, $message, $headers);
$mail = true; // fake success

// ================= RESPONSE =================
if($mail){
    echo json_encode(["status"=>"success","msg"=>"Form submitted"]);
}else{
    echo json_encode(["status"=>"error","msg"=>"Mail failed (xampp issue?)"]);
}