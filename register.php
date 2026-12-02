<?php
require_once __DIR__ . '/config/database.php';
$errors = [];
$success = isset($_GET['success']);
$old = $_SESSION['old_student'] ?? [];
unset($_SESSION['old_student']);
function val($key, $old) { return htmlspecialchars((string)($old[$key] ?? ''), ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Register Student</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<nav class="navbar"><a class="brand" href="index.php"><span class="brand-mark">SP</span> Student Portal</a><div class="nav-links"><a href="index.php">Home</a><a class="active" href="register.php">Register</a><a href="dashboard.php">Dashboard</a></div></nav>
<main class="container narrow">
<div class="page-heading"><span class="eyebrow">NEW STUDENT</span><h1>Student Portal Form</h1><p>Fill in all required information to create a student record.</p></div>
<?php if ($success): ?><div class="alert success">✓ Student information has been submitted successfully.</div><?php endif; ?>
<?php if (isset($_SESSION['form_error'])): ?><div class="alert error"><?= htmlspecialchars($_SESSION['form_error']); unset($_SESSION['form_error']); ?></div><?php endif; ?>
<form class="form-panel" action="actions/save_student.php" method="post" enctype="multipart/form-data">
<div class="form-section-title">Personal Information</div>
<div class="form-grid">
<div class="field full"><label for="profile_image">Upload Image</label><input id="profile_image" type="file" name="profile_image" accept=".jpg,.jpeg,.png,.webp" required><small>JPG, PNG or WEBP · maximum 2 MB</small></div>
<div class="field"><label for="first_name">First name *</label><input id="first_name" name="first_name" required maxlength="80" value="<?= val('first_name',$old) ?>" placeholder="Enter first name"></div>
<div class="field"><label for="middle_name">Middle name</label><input id="middle_name" name="middle_name" maxlength="80" value="<?= val('middle_name',$old) ?>" placeholder="Enter middle name"></div>
<div class="field"><label for="last_name">Last name *</label><input id="last_name" name="last_name" required maxlength="80" value="<?= val('last_name',$old) ?>" placeholder="Enter last name"></div>
<div class="field"><label for="email">Email address *</label><input id="email" type="email" name="email" required maxlength="150" value="<?= val('email',$old) ?>" placeholder="name@example.com"></div>
<div class="field"><label for="date_of_birth">Date of birth *</label><input id="date_of_birth" type="date" name="date_of_birth" required value="<?= val('date_of_birth',$old) ?>"></div>
<div class="field"><label>Gender *</label><div class="radio-line"><label><input type="radio" name="gender" value="Male" required <?= (($old['gender']??'')==='Male')?'checked':'' ?>> Male</label><label><input type="radio" name="gender" value="Female" <?= (($old['gender']??'')==='Female')?'checked':'' ?>> Female</label></div></div>
<div class="field"><label for="phone">Phone number *</label><input id="phone" name="phone" required maxlength="30" value="<?= val('phone',$old) ?>" placeholder="Enter phone number"></div>
<div class="field"><label for="address">Address *</label><textarea id="address" name="address" required rows="2" maxlength="500" placeholder="Enter residential address"><?= val('address',$old) ?></textarea></div>
<div class="field"><label for="state_of_origin">State of origin *</label><input id="state_of_origin" name="state_of_origin" required maxlength="100" value="<?= val('state_of_origin',$old) ?>" placeholder="Enter state of origin"></div>
<div class="field"><label for="local_government">Local government *</label><input id="local_government" name="local_government" required maxlength="100" value="<?= val('local_government',$old) ?>" placeholder="Enter local government"></div>
<div class="field"><label for="next_of_kin">Next of kin *</label><input id="next_of_kin" name="next_of_kin" required maxlength="150" value="<?= val('next_of_kin',$old) ?>" placeholder="Enter next of kin"></div>
</div>
<div class="form-section-title spaced">Academics Related Information</div>
<div class="form-grid"><div class="field"><label for="jamb_score">JAMB score *</label><input id="jamb_score" type="number" name="jamb_score" min="0" max="400" required value="<?= val('jamb_score',$old) ?>" placeholder="0 - 400"></div></div>
<div class="form-actions"><a class="btn btn-light" href="dashboard.php">View dashboard</a><button class="btn btn-primary" type="submit">Submit student record</button></div>
</form><footer class="footer">Student Portal · <a href="index.php">Back to home</a></footer></main><script src="assets/js/script.js"></script></body></html>