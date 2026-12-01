<?php require_once '../../config/database.php'; ?>
<form id="employeeForm">
    <input type="hidden" name="action" value="add">
    <div class="mb-3">
        <label>Employee ID</label>
        <input type="text" name="emp_id" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>NIC</label>
        <input type="text" name="nic" class="form-control" required pattern="^(\d{9}[VvXx]|\d{12})$" title="NIC must be 9 digits + V/X or 12 digits">
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" pattern="^0\d{9}$" title="Phone must be exactly 10 digits starting with 0">
    </div>
    <div class="mb-3">
        <label>Job</label>
        <select name="job" class="form-select" required>
            <option value="Other" selected>Other</option>
            <option value="Finance & Accounting">Finance & Accounting</option>
            <option value="Marketing">Marketing</option>
            <option value="Sales">Sales</option>
            <option value="Operations">Operations</option>
            <option value="HR">HR</option>
            <option value="IT">IT</option>
            <option value="Customer Service">Customer Service</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control" rows="2"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Save Employee</button>
</form>