<?php require_once '../../config/database.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="bi bi-cash-stack"></i> Salary Records</h4>
        <button class="btn btn-primary" onclick="openSalaryModal('add')">
            <i class="bi bi-plus-circle"></i> Add Salary
        </button>
    </div>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr><th>#</th><th>Employee</th><th>Month</th><th>Basic</th><th>OT</th><th>Allow.</th><th>EPF (8%)</th><th>ETF (3%)</th><th>Gross</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php
                    $sql = "SELECT s.*, e.name FROM salaries s JOIN employees e ON s.employee_id = e.id ORDER BY s.id DESC";
                    $result = $conn->query($sql);
                    while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= date('M Y', strtotime($row['month_year'])) ?></td>
                        <td><?= number_format($row['basic'], 2) ?></td>
                        <td><?= number_format($row['ot_rate'] * $row['ot_hours'], 2) ?></td>
                        <td><?= number_format($row['allowances'], 2) ?></td>
                        <td><?= number_format($row['epf'], 2) ?></td>
                        <td><?= number_format($row['etf'], 2) ?></td>
                        <td><strong><?= number_format($row['gross'], 2) ?></strong></td>
                        <td>
                            <a class="btn btn-sm btn-info" href="modules/salaries/slip.php?id=<?= $row['id'] ?>" target="_blank" title="Payment Slip"><i class="bi bi-receipt"></i></a>
                            <button class="btn btn-sm btn-outline-primary" onclick="openSalaryModal('edit', <?= $row['id'] ?>)"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger delete-salary" data-id="<?= $row['id'] ?>"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>