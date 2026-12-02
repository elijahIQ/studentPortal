<?php
require_once __DIR__ . '/config/database.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) { http_response_code(400); exit('Invalid student ID. <a href="dashboard.php">Return to dashboard</a>'); }
$stmt = $pdo->prepare("SELECT * FROM students WHERE id=:id"); $stmt->execute([':id'=>$id]); $s = $stmt->fetch();
if (!$s) { http_response_code(404); exit('Student record not found. <a href="dashboard.php">Return to dashboard</a>'); }
$fullName = trim($s['first_name'].' '.$s['middle_name'].' '.$s['last_name']);
$photo = 'uploads/' . rawurlencode($s['profile_image']);
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= h($fullName) ?> · Student Profile</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<nav class="navbar"><a class="brand" href="index.php"><span class="brand-mark">SP</span> Student Portal</a><div class="nav-links"><a href="index.php">Home</a><a href="register.php">Register</a><a class="active" href="dashboard.php">Dashboard</a></div></nav>
<main class="container"><div class="page-heading dashboard-heading"><div><span class="eyebrow">STUDENT PROFILE</span><h1>Student details</h1><p>Complete information submitted during registration.</p></div><a class="btn btn-light" href="dashboard.php">← Back to dashboard</a></div>
<div class="profile-layout"><aside class="profile-card"><img class="profile-photo" src="<?= h($photo) ?>" alt="<?= h($fullName) ?> profile photo" onerror="this.src='assets/images/avatar.svg'"><h2><?= h($fullName) ?></h2><span class="status <?= $s['admission_status']==='admitted'?'admitted':'undecided' ?>"><?= ucfirst(h($s['admission_status'])) ?></span><div class="profile-id">Student ID: #<?= (int)$s['id'] ?></div></aside>
<div class="details-content"><section class="detail-section"><h2>Personal Information</h2><div class="detail-grid">
<div><small>Email</small><strong><?= h($s['email']) ?></strong></div><div><small>Gender</small><strong><?= h($s['gender']) ?></strong></div><div><small>Phone number</small><strong><?= h($s['phone']) ?></strong></div><div><small>Date of birth</small><strong><?= h($s['date_of_birth']) ?></strong></div><div class="wide"><small>Address</small><strong><?= nl2br(h($s['address'])) ?></strong></div>
</div></section>
<section class="detail-section"><h2>Other Information</h2><div class="detail-grid"><div><small>State of origin</small><strong><?= h($s['state_of_origin']) ?></strong></div><div><small>Local government</small><strong><?= h($s['local_government']) ?></strong></div></div></section>
<section class="detail-section"><h2>Academics Related Information</h2><div class="detail-grid"><div><small>Next of kin</small><strong><?= h($s['next_of_kin']) ?></strong></div><div><small>JAMB score</small><strong><?= (int)$s['jamb_score'] ?></strong></div><div><small>Admission status</small><strong><?= ucfirst(h($s['admission_status'])) ?></strong></div></div>
<form class="status-form" action="actions/update_admission.php" method="post"><input type="hidden" name="id" value="<?= (int)$s['id'] ?>"><label for="admission_status">Change status</label><select id="admission_status" name="admission_status"><option value="undecided" <?= $s['admission_status']==='undecided'?'selected':'' ?>>Undecided</option><option value="admitted" <?= $s['admission_status']==='admitted'?'selected':'' ?>>Admitted</option></select><button class="btn btn-primary" type="submit">Save status</button></form>
</section></div></div><footer class="footer"><a href="dashboard.php">Back to dashboard</a> · <a href="register.php">Register a student</a></footer></main></body></html>