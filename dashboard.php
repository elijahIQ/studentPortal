<?php
require_once __DIR__ . '/config/database.php';
$name = trim($_GET['name'] ?? '');
$status = $_GET['status'] ?? '';
$gender = $_GET['gender'] ?? '';
$score = trim($_GET['score'] ?? '');
$sql = "SELECT id, first_name, middle_name, last_name, gender, jamb_score, admission_status, created_at FROM students WHERE 1=1";
$params = [];
if ($name !== '') { $sql .= " AND CONCAT(first_name,' ',middle_name,' ',last_name) LIKE :name"; $params[':name'] = "%{$name}%"; }
if (in_array($status, ['admitted','undecided'], true)) { $sql .= " AND admission_status=:status"; $params[':status'] = $status; }
if (in_array($gender, ['Male','Female'], true)) { $sql .= " AND gender=:gender"; $params[':gender'] = $gender; }
if ($score !== '' && ctype_digit($score) && (int)$score >= 0 && (int)$score <= 400) { $sql .= " AND jamb_score=:score"; $params[':score'] = (int)$score; }
$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $students = $stmt->fetchAll();
$total = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Student Dashboard</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<nav class="navbar"><a class="brand" href="index.php"><span class="brand-mark">SP</span> Student Portal</a><div class="nav-links"><a href="index.php">Home</a><a href="register.php">Register</a><a class="active" href="dashboard.php">Dashboard</a></div></nav>
<main class="container"><div class="page-heading dashboard-heading"><div><span class="eyebrow">RECORD MANAGEMENT</span><h1>Students Dashboard</h1><p>Search, filter and view registered student records.</p></div><a class="btn btn-primary" href="register.php">＋ Add student</a></div>
<div class="dashboard-summary"><div><small>Total records</small><strong><?= $total ?></strong></div><div><small>Matching records</small><strong><?= count($students) ?></strong></div></div>
<form class="filter-panel" method="get" action="dashboard.php">
<div class="field"><label for="name">Search by name</label><input id="name" name="name" value="<?= htmlspecialchars($name) ?>" placeholder="Search record by name only"></div>
<div class="field"><label for="status">Admission status</label><select id="status" name="status"><option value="">All statuses</option><option value="admitted" <?= $status==='admitted'?'selected':'' ?>>Admitted</option><option value="undecided" <?= $status==='undecided'?'selected':'' ?>>Undecided</option></select></div>
<div class="field"><label for="gender">Gender</label><select id="gender" name="gender"><option value="">All genders</option><option value="Male" <?= $gender==='Male'?'selected':'' ?>>Male</option><option value="Female" <?= $gender==='Female'?'selected':'' ?>>Female</option></select></div>
<div class="field"><label for="score">JAMB score</label><input id="score" type="number" min="0" max="400" name="score" value="<?= htmlspecialchars($score) ?>" placeholder="Enter score"></div>
<div class="filter-actions"><button class="btn btn-primary" type="submit">Search</button><a class="btn btn-light" href="dashboard.php">Reset</a></div>
</form>
<div class="table-card"><div class="table-top"><div><h2>All student records</h2><p>Student names, gender, JAMB score and admission status</p></div><span class="record-count"><?= count($students) ?> result(s)</span></div>
<div class="table-wrap"><table><thead><tr><th>S/N</th><th>Name</th><th>Gender</th><th>JAMB Score</th><th>Admission Status</th><th>Action</th></tr></thead><tbody>
<?php if (!$students): ?><tr><td colspan="6" class="empty-state">No student records match your filters.</td></tr><?php else: foreach ($students as $i=>$s): ?><tr><td><?= $i+1 ?></td><td class="name-cell"><?= htmlspecialchars(trim($s['first_name'].' '.$s['middle_name'].' '.$s['last_name'])) ?></td><td><?= htmlspecialchars($s['gender']) ?></td><td><?= (int)$s['jamb_score'] ?></td><td><span class="status <?= $s['admission_status']==='admitted'?'admitted':'undecided' ?>"><?= ucfirst($s['admission_status']) ?></span></td><td><a class="view-btn" href="view.php?id=<?= (int)$s['id'] ?>" aria-label="View student">View <span>↗</span></a></td></tr><?php endforeach; endif; ?>
</tbody></table></div></div><footer class="footer"><a href="index.php">Back to home</a> · <a href="register.php">Register another student</a></footer></main></body></html>