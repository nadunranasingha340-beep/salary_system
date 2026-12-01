<?php
require_once '../../config/database.php';
header('Content-Type: application/json');

$id = $_POST['id'] ?? 0;
$employee_id = $_POST['employee_id'] ?? 0;
$month_year = $_POST['month_year'] ?? '';
if ($month_year) $month_year .= '-01';
$basic = $_POST['basic'] ?? 0;
$ot_rate = $_POST['ot_rate'] ?? 0;
$ot_hours = $_POST['ot_hours'] ?? 0;
$allowances = $_POST['allowances'] ?? 0;

if (!$id || !$employee_id || !$month_year || $basic <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'All required fields missing.']);
    exit;
}

$total_earnings = $basic + ($ot_rate * $ot_hours) + $allowances;
$epf = $basic * 0.08;
$etf = $basic * 0.03;
$gross = $total_earnings - $epf - $etf;

// Check duplicate month excluding self
$check = $conn->query("SELECT id FROM salaries WHERE employee_id = $employee_id AND month_year = '$month_year' AND id != $id");
if ($check->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Salary for this month already exists for this employee.']);
    exit;
}

$stmt = $conn->prepare("UPDATE salaries SET employee_id=?, month_year=?, basic=?, ot_rate=?, ot_hours=?, allowances=?, epf=?, etf=?, gross=? WHERE id=?");
$stmt->bind_param("isdddidddi", $employee_id, $month_year, $basic, $ot_rate, $ot_hours, $allowances, $epf, $etf, $gross, $id);
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Salary record updated.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Update failed: ' . $stmt->error]);
}
