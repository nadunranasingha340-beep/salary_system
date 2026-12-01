<?php
require_once '../../config/database.php';
$id = $_GET['id'] ?? 0;
$row = $conn->query("SELECT * FROM salaries WHERE id = $id")->fetch_assoc();
if (!$row) { echo '<p class="text-danger">Record not found</p>'; exit; }
$emps = $conn->query("SELECT id, name FROM employees ORDER BY name");
?>
<form id="salaryForm">
    <input type="hidden" name="action" value="edit">
    <input type="hidden" name="id" value="<?= $id ?>">
    <div class="mb-3">
        <label>Employee</label>
        <select name="employee_id" class="form-select" required>
            <?php while($e = $emps->fetch_assoc()): ?>
                <option value="<?= $e['id'] ?>" <?= $e['id'] == $row['employee_id'] ? 'selected' : '' ?>><?= htmlspecialchars($e['name']) ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Month</label>
        <input type="month" name="month_year" class="form-control" value="<?= date('Y-m', strtotime($row['month_year'])) ?>" required>
    </div>
    <div class="mb-3">
        <label>Basic Salary</label>
        <input type="number" step="0.01" name="basic" class="form-control" value="<?= $row['basic'] ?>" required>
    </div>
    <div class="mb-3">
        <label>OT Rate</label>
        <input type="number" step="0.01" name="ot_rate" class="form-control" value="<?= $row['ot_rate'] ?>">
    </div>
    <div class="mb-3">
        <label>OT Hours</label>
        <input type="number" step="0.5" name="ot_hours" class="form-control" value="<?= $row['ot_hours'] ?>">
    </div>
    <div class="mb-3">
        <label>Allowances</label>
        <input type="number" step="0.01" name="allowances" class="form-control" value="<?= $row['allowances'] ?>">
    </div>
    <div class="alert alert-info"><small>EPF 8%, ETF 3% auto-calculated from Basic</small></div>
    <button type="submit" class="btn btn-primary">Update Salary</button>
</form>