<?php
require_once '../../config/database.php';
$emps = $conn->query("SELECT id, emp_id, name FROM employees ORDER BY name");
?>
<form id="salaryForm">
    <input type="hidden" name="action" value="add">
    <div class="mb-3">
        <label>Employee</label>
        <select name="employee_id" class="form-select" required>
            <option value="">Select Employee</option>
            <?php while($e = $emps->fetch_assoc()): ?>
                <option value="<?= $e['id'] ?>"><?= htmlspecialchars($e['name']) . ' (' . htmlspecialchars($e['emp_id']) . ')' ?></option>
            <?php endwhile; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Month (YYYY-MM)</label>
        <input type="month" name="month_year" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Basic Salary (LKR)</label>
        <input type="number" step="0.01" name="basic" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Overtime Rate (LKR/hour)</label>
        <input type="number" step="0.01" name="ot_rate" class="form-control" value="0">
    </div>
    <div class="mb-3">
        <label>Overtime Hours</label>
        <input type="number" step="0.5" name="ot_hours" class="form-control" value="0">
    </div>
    <div class="mb-3">
        <label>Allowances (LKR)</label>
        <input type="number" step="0.01" name="allowances" class="form-control" value="0">
    </div>
    <div class="alert alert-info">
        <small>EPF = 8% of Basic | ETF = 3% of Basic</small>
    </div>
    <button type="submit" class="btn btn-primary">Save Salary</button>
</form>