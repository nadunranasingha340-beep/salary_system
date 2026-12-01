<?php
require_once '../../config/database.php';
header('Content-Type: application/json');

$id = $_POST['id'] ?? 0;
$emp_id = $_POST['emp_id'] ?? '';
$name = $_POST['name'] ?? '';
$nic = $_POST['nic'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$job = $_POST['job'] ?? 'Staff';

if (!$id || empty($emp_id) || empty($name) || empty($nic)) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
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

// Check duplicate emp_id excluding self
$check = $conn->query("SELECT id FROM employees WHERE emp_id = '$emp_id' AND id != $id");
if ($check->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'Employee ID already exists.']);
    exit;
}

// Check duplicate NIC excluding self
$check = $conn->query("SELECT id FROM employees WHERE nic = '$nic' AND id != $id");
if ($check->num_rows > 0) {
    echo json_encode(['status' => 'error', 'message' => 'NIC already exists.']);
    exit;
}

$stmt = $conn->prepare("UPDATE employees SET emp_id=?, name=?, nic=?, phone=?, address=?, job=? WHERE id=?");
$stmt->bind_param("ssssssi", $emp_id, $name, $nic, $phone, $address, $job, $id);
if ($stmt->execute()) {
    echo json_encode(['status' => 'success', 'message' => 'Employee updated successfully.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Update failed: ' . $stmt->error]);
}
?>