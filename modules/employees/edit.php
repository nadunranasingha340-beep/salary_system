<?php
require_once '../../config/database.php';
$id = $_GET['id'] ?? 0;
$row = $conn->query("SELECT * FROM employees WHERE id = $id")->fetch_assoc();
if (!$row) { echo '<p class="text-danger">Employee not found</p>'; exit; }
?>
<form id="employeeForm">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="mb-3">
        <label>Employee ID</label>
        <input type="text" name="emp_id" class="form-control" value="<?= htmlspecialchars($row['emp_id']) ?>" required>
    </div>
    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($row['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label>NIC</label>
        <input type="text" name="nic" class="form-control" value="<?= htmlspecialchars($row['nic']) ?>" required pattern="^(\d{9}[VvXx]|\d{12})$" title="NIC must be 9 digits + V/X or 12 digits">
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($row['phone']) ?>" pattern="^0\d{9}$" title="Phone must be exactly 10 digits starting with 0">
    </div>
    <div class="mb-3">
        <label>Job</label>
        <select name="job" class="form-select" required>
            <option value="Other" <?= $row['job']=='Other'?'selected':'' ?>>Other</option>
            <option value="Finance & Accounting" <?= $row['job']=='Finance & Accounting'?'selected':'' ?>>Finance & Accounting</option>
            <option value="Marketing" <?= $row['job']=='Marketing'?'selected':'' ?>>Marketing</option>
            <option value="Sales" <?= $row['job']=='Sales'?'selected':'' ?>>Sales</option>
            <option value="Operations" <?= $row['job']=='Operations'?'selected':'' ?>>Operations</option>
            <option value="HR" <?= $row['job']=='HR'?'selected':'' ?>>HR</option>
            <option value="IT" <?= $row['job']=='IT'?'selected':'' ?>>IT</option>
            <option value="Customer Service" <?= $row['job']=='Customer Service'?'selected':'' ?>>Customer Service</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control" rows="2"><?= htmlspecialchars($row['address']) ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Update Employee</button>
</form>