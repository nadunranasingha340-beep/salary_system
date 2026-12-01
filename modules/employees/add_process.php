<?php
require_once '../../config/database.php';
header('Content-Type: application/json');

$emp_id = $_POST['emp_id'] ?? '';
$name = $_POST['name'] ?? '';
$nic = $_POST['nic'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$job = $_POST['job'] ?? 'Staff';

if (empty($emp_id) || empty($name) || empty($nic)) {
    echo json_encode(['status' => 'error', 'message' => 'Emp ID, Name, NIC are required.']);
    exit;
}

if (!preg_match('/^(\d{9}[VvXx]|\d{12})$/', $nic)) {
    echo json_encode(['status' => 'error', 'message' => 'NIC must be 9 digits + V/X or 12 digits.']);
    exit;
}

if (!empty($phone) && !preg_match('/^0\d{9}$/', $phone)) {
    echo json_encode(['status' => 'error', 'message' => 'Phone must be exactly 10 digits starting with 0.']);
    exit;
}

$check = $conn->query("SELECT id FROM employees WHERE emp_id = '$emp_id'");
if ($check->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Employee ID already exists.']);
    exit;
}

$check = $conn->query("SELECT id FROM employees WHERE nic = '$nic'");
if ($check->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'NIC already exists.']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO employees (emp_id, name, nic, phone, address, job) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssss", $emp_id, $name, $nic, $phone, $address, $job);
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Employee added successfully.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $stmt->error]);
}
?>