<?php require_once '../../config/database.php'; ?>
<div class="container-fluid">
    <h4><i class="bi bi-file-earmark-bar-graph"></i> Salary Reports</h4>
    <div class="card shadow mb-4">
        <div class="card-body">
            <form id="reportFilter" class="row g-3">
                <div class="col-md-2">
                    <label>From</label>
                    <input type="date" name="from_date" class="form-control" value="<?= htmlspecialchars($_GET['from_date'] ?? '') ?>">
                </div>
                <div class="col-md-2">
                    <label>To</label>
                    <input type="date" name="to_date" class="form-control" value="<?= htmlspecialchars($_GET['to_date'] ?? '') ?>">
                </div>
                <div class="col-md-3">
                    <label>Employee</label>
                    <select name="employee_id" class="form-select">
                        <option value="">All Employees</option>
                        <?php
                        $emps = $conn->query("SELECT id, name FROM employees ORDER BY name");
                        while($e = $emps->fetch_assoc()):
                        ?>
                        <option value="<?= $e['id'] ?>" <?= ($_GET['employee_id'] ?? '') == $e['id'] ? 'selected' : '' ?>><?= htmlspecialchars($e['name']) ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Generate</button>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" class="btn btn-success" id="exportExcelBtn"><i class="bi bi-file-earmark-excel"></i> Export Excel</button>
                </div>
            </form>
        </div>
    </div>

    <div id="reportResult">
        <form id="exportExcelForm" method="GET" action="modules/reports/export.php" style="display:none;">
            <input type="hidden" name="from_date" value="<?= htmlspecialchars($_GET['from_date'] ?? '') ?>">
            <input type="hidden" name="to_date" value="<?= htmlspecialchars($_GET['to_date'] ?? '') ?>">
            <input type="hidden" name="employee_id" value="<?= htmlspecialchars($_GET['employee_id'] ?? '') ?>">
        </form>
        <?php
        $from_date = $_GET['from_date'] ?? '';
        $to_date = $_GET['to_date'] ?? '';
        $emp_id = $_GET['employee_id'] ?? '';

        if ($from_date && $to_date) {
            $where = "month_year BETWEEN '$from_date' AND '$to_date'";
            $reportTitle = 'Report from ' . date('d M Y', strtotime($from_date)) . ' to ' . date('d M Y', strtotime($to_date));
        } else {
            $month = ($_GET['month'] ?? date('Y-m')) . '-01';
            $where = "month_year = '$month'";
            $reportTitle = 'Report for ' . date('F Y', strtotime($month));
        }
        if ($emp_id) $where .= " AND employee_id = " . (int)$emp_id;
        $result = $conn->query("SELECT s.*, e.name FROM salaries s JOIN employees e ON s.employee_id = e.id WHERE $where");
        $total = 0; $count = 0;
        ?>
        <div class="card shadow">
            <div class="card-body">
                <h6><?= htmlspecialchars($reportTitle) ?></h6>
                <table class="table table-bordered">
                    <thead><tr><th>Employee</th><th>Month/Year</th><th>Basic</th><th>OT</th><th>Allow.</th><th>EPF</th><th>ETF</th><th>Gross</th></tr></thead>
                    <tbody>
                        <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= date('F Y', strtotime($row['month_year'])) ?></td>
                            <td><?= number_format($row['basic'], 2) ?></td>
                            <td><?= number_format($row['ot_rate']*$row['ot_hours'], 2) ?></td>
                            <td><?= number_format($row['allowances'], 2) ?></td>
                            <td><?= number_format($row['epf'], 2) ?></td>
                            <td><?= number_format($row['etf'], 2) ?></td>
                            <td><strong><?= number_format($row['gross'], 2) ?></strong></td>
                        </tr>
                        <?php $total += $row['gross']; $count++; endwhile; ?>
                        <?php if ($count == 0): ?>
                        <tr><td colspan="8" class="text-center">No records found</td></tr>
                        <?php endif; ?>
                    </tbody>
                    <tfoot>
                        <tr><th colspan="7">Total Salary</th><th><?= number_format($total, 2) ?></th></tr>
                        <tr><th colspan="7">Average</th><th><?= $count ? number_format($total/$count, 2) : '0.00' ?></th></tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
</div>

