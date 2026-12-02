<?php
require_once __DIR__ . '/../config/database.php';
function fail($message) {
    $_SESSION['form_error'] = $message;
    $_SESSION['old_student'] = $_POST;
    header('Location: ../register.php'); exit;
}
$required = ['first_name','last_name','email','date_of_birth','gender','phone','address','state_of_origin','local_government','next_of_kin','jamb_score'];
foreach ($required as $key) if (!isset($_POST[$key]) || trim((string)$_POST[$key]) === '') fail('Please complete all required fields.');
if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) fail('Please enter a valid email address.');
if (!in_array($_POST['gender'], ['Male','Female'], true)) fail('Please select a valid gender.');
$score = filter_var($_POST['jamb_score'], FILTER_VALIDATE_INT);
if ($score === false || $score < 0 || $score > 400) fail('JAMB score must be a whole number between 0 and 400.');
$dob = DateTime::createFromFormat('Y-m-d', $_POST['date_of_birth']);
if (!$dob || $dob->format('Y-m-d') !== $_POST['date_of_birth'] || $dob > new DateTime('today')) fail('Please enter a valid date of birth.');
if (!isset($_FILES['profile_image']) || $_FILES['profile_image']['error'] !== UPLOAD_ERR_OK) fail('Please select a profile image.');
$file = $_FILES['profile_image'];
if ($file['size'] > 2 * 1024 * 1024) fail('The profile image must be 2 MB or smaller.');
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);
$allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) fail('Upload a valid JPG, PNG or WEBP image.');
$uploadDir = __DIR__ . '/../uploads/';
if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) fail('Could not create the uploads folder.');
$filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) fail('Image upload failed. Please try again.');
try {
    $sql = "INSERT INTO students (profile_image, first_name, middle_name, last_name, email, date_of_birth, gender, phone, address, state_of_origin, local_government, next_of_kin, jamb_score) VALUES (:profile_image,:first_name,:middle_name,:last_name,:email,:date_of_birth,:gender,:phone,:address,:state_of_origin,:local_government,:next_of_kin,:jamb_score)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':profile_image'=>$filename, ':first_name'=>trim($_POST['first_name']), ':middle_name'=>trim($_POST['middle_name'] ?? ''),
        ':last_name'=>trim($_POST['last_name']), ':email'=>trim($_POST['email']), ':date_of_birth'=>$_POST['date_of_birth'],
        ':gender'=>$_POST['gender'], ':phone'=>trim($_POST['phone']), ':address'=>trim($_POST['address']),
        ':state_of_origin'=>trim($_POST['state_of_origin']), ':local_government'=>trim($_POST['local_government']),
        ':next_of_kin'=>trim($_POST['next_of_kin']), ':jamb_score'=>$score
    ]);
    unset($_SESSION['old_student']);
    header('Location: ../register.php?success=1'); exit;
} catch (PDOException $e) {
    @unlink($uploadDir . $filename);
    if ($e->getCode() === '23000') fail('That email address is already registered.');
    fail('The record could not be saved. Please check your database and try again.');
}