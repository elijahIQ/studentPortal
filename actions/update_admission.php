<?php
require_once __DIR__ . '/../config/database.php';
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$status = $_POST['admission_status'] ?? '';
if (!$id || !in_array($status, ['admitted','undecided'], true)) { http_response_code(400); exit('Invalid admission status request.'); }
$stmt = $pdo->prepare("UPDATE students SET admission_status=:status WHERE id=:id");
$stmt->execute([':status'=>$status, ':id'=>$id]);
header('Location: ../view.php?id=' . $id . '&updated=1'); exit;