<?php
require_once '../../config/database.php';

$empCount = $conn->query("SELECT COUNT(*) AS total FROM employees")->fetch_assoc()['total'];
$currentMonth = date('Y-m-01');
$salarySum = $conn->query("SELECT SUM(gross) AS total FROM salaries WHERE month_year = '$currentMonth'")->fetch_assoc()['total'] ?? 0;
$avgSalary = $conn->query("SELECT AVG(gross) AS avg FROM salaries")->fetch_assoc()['avg'] ?? 0;

$trendMonths = [];
$trendValues = [];
$trendRes = $conn->query("SELECT DATE_FORMAT(month_year, '%b %Y') as month_label, SUM(gross) as total FROM salaries GROUP BY DATE_FORMAT(month_year, '%Y-%m'), MONTH(month_year), YEAR(month_year) ORDER BY MIN(month_year) ASC");
while ($row = $trendRes->fetch_assoc()) {
    $trendMonths[] = $row['month_label'];
    $trendValues[] = (float)$row['total'];
}

$distLabels = [];
$distValues = [];
$distRes = $conn->query("SELECT job, COUNT(*) as total FROM employees GROUP BY job ORDER BY total DESC");
while ($row = $distRes->fetch_assoc()) {
    $distLabels[] = $row['job'];
    $distValues[] = (int)$row['total'];
}
?>
<div class="container-fluid">
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-people"></i> Total Employees</h6>
                    <h2 class="display-6"><?= $empCount ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-cash"></i> This Month Salary</h6>
                    <h2 class="display-6">LKR <?= number_format($salarySum, 2) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-bar-chart"></i> Average Salary</h6>
                    <h2 class="display-6">LKR <?= number_format($avgSalary, 2) ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark shadow">
                <div class="card-body">
                    <h6 class="card-title"><i class="bi bi-calendar"></i> Current Month</h6>
                    <h2 class="display-6"><?= date('M Y') ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header bg-white fw-semibold">Monthly Salary Trend</div>
                <div class="card-body" style="height: 280px;">
                    <canvas id="salaryTrendChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow">
                <div class="card-header bg-white fw-semibold">Job Distribution</div>
                <div class="card-body" style="height: 280px;">
                    <canvas id="deptChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header bg-white fw-semibold">Recent Salary Records</div>
                <div class="card-body">
                    <table class="table table-sm table-hover">
                        <thead><tr><th>Employee</th><th>Month</th><th>Gross (LKR)</th></tr></thead>
                        <tbody>
                            <?php
                            $recent = $conn->query("SELECT s.*, e.name FROM salaries s JOIN employees e ON s.employee_id = e.id ORDER BY s.id DESC LIMIT 5");
                            while ($row = $recent->fetch_assoc()):
?>
                            <tr>
                                <td><?= htmlspecialchars($row['name']) ?></td>
                                <td><?= date('M Y', strtotime($row['month_year'])) ?></td>
                                <td><?= number_format($row['gross'], 2) ?></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
window.dashboardChartData = {
    trend: {
        labels: <?= json_encode($trendMonths, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        values: <?= json_encode($trendValues, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
    },
    distribution: {
        labels: <?= json_encode($distLabels, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>,
        values: <?= json_encode($distValues, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
    }
};
</script>
