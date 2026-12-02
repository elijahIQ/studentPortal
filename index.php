<?php
require_once __DIR__ . '/config/database.php';
$total = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$admitted = (int)$pdo->query("SELECT COUNT(*) FROM students WHERE admission_status='admitted'")->fetchColumn();
$undecided = $total - $admitted;
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Student Portal</title><link rel="stylesheet" href="assets/css/style.css"></head>
<body>
<nav class="navbar"><a class="brand" href="index.php"><span class="brand-mark">SP</span> Student Portal</a><div class="nav-links"><a class="active" href="index.php">Home</a><a href="register.php">Register</a><a href="dashboard.php">Dashboard</a></div></nav>
<main class="container">
<section class="hero">
  <div class="hero-copy"><span class="eyebrow">STUDENT RECORD MANAGEMENT</span><h1>Welcome to the<br><span>Student Portal</span></h1><p>A simple, organised place to register students, manage their information and keep admission records up to date.</p><div class="hero-actions"><a class="btn btn-primary" href="register.php">Register a student <span>→</span></a><a class="btn btn-light" href="dashboard.php">View dashboard</a></div></div>
  <div class="hero-art"><div class="art-circle">✦</div><div class="art-card"><div class="art-icon">🎓</div><h3>Student records</h3><p>All your student information in one place.</p><div class="art-line"></div><div class="art-line short"></div></div><div class="floating-tag">✓ Easy to manage</div></div>
</section>
<section class="stats-grid">
 <div class="stat-card"><span class="stat-icon blue">♙</span><div><small>Total students</small><strong><?= $total ?></strong></div></div>
 <div class="stat-card"><span class="stat-icon green">✓</span><div><small>Admitted</small><strong><?= $admitted ?></strong></div></div>
 <div class="stat-card"><span class="stat-icon amber">◷</span><div><small>Undecided</small><strong><?= $undecided ?></strong></div></div>
</section>
<section class="intro-row"><div><span class="eyebrow">GET STARTED</span><h2>Everything you need to manage student records</h2></div><p>Register a new student or open the dashboard to search, filter and view submitted records.</p></section>
<div class="feature-grid"><a class="feature-card" href="register.php"><span class="feature-symbol">＋</span><h3>Student registration</h3><p>Capture personal, contact and academic information, including a profile photo.</p><span class="feature-link">Open registration →</span></a><a class="feature-card" href="dashboard.php"><span class="feature-symbol">▦</span><h3>Student dashboard</h3><p>Browse all records and filter by name, admission status, gender or JAMB score.</p><span class="feature-link">Open dashboard →</span></a></div>
<footer class="footer">Student Portal · Student Record Management</footer>
</main></body></html>