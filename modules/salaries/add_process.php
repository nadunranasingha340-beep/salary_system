<?php
require_once '../../config/database.php';
header('Content-Type: application/json');

$employee_id = $_POST['employee_id'] ?? 0;
$month_year = $_POST['month_year'] ?? '';
if ($month_year) $month_year .= '-01'; // make it first day
$basic = $_POST['basic'] ?? 0;
$ot_rate = $_POST['ot_rate'] ?? 0;
$ot_hours = $_POST['ot_hours'] ?? 0;
$allowances = $_POST['allowances'] ?? 0;

if (!$employee_id || !$month_year || $basic <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Employee, Month, and Basic salary required.']);
    exit;
}

$total_earnings = $basic + ($ot_rate * $ot_hours) + $allowances;
$epf = $basic * 0.08;
$etf = $basic * 0.03;
$gross = $total_earnings - $epf - $etf;

// Check duplicate month for same employee
$check = $conn->query("SELECT id FROM salaries WHERE employee_id = $employee_id AND month_year = '$month_year'");
if ($check->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Salary for this month already exists.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO salaries (employee_id, month_year, basic, ot_rate, ot_hours, allowances, epf, etf, gross) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isdddiddd", $employee_id, $month_year, $basic, $ot_rate, $ot_hours, $allowances, $epf, $etf, $gross);
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Salary record saved.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
}
?>