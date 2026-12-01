<?php
require_once '../../config/database.php';
header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="salary_report_' . date('Ymd_His') . '.xls"');

$from_date = $_GET['from_date'] ?? '';
$to_date = $_GET['to_date'] ?? '';
$emp_id = $_GET['employee_id'] ?? '';

if ($from_date && $to_date) {
    $where = "month_year BETWEEN '$from_date' AND '$to_date'";
    $duration = 'Duration: ' . date('d M Y', strtotime($from_date)) . ' to ' . date('d M Y', strtotime($to_date));
} else {
    $month = ($_GET['month'] ?? date('Y-m')) . '-01';
    $where = "month_year = '$month'";
    $duration = 'Duration: ' . date('F Y', strtotime($month));
}
if ($emp_id) {
    $where .= " AND employee_id = " . (int)$emp_id;
    $empRow = $conn->query("SELECT name FROM employees WHERE id = " . (int)$emp_id)->fetch_assoc();
    $employeeLabel = 'Employee: ' . ($empRow['name'] ?? 'Unknown');
} else {
    $employeeLabel = 'Employee: All';
}

$result = $conn->query("SELECT s.*, e.name FROM salaries s JOIN employees e ON s.employee_id = e.id WHERE $where");
?>
<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="application/vnd.ms-excel; charset=utf-8">
    <style>
        .title { font-size: 16pt; font-weight: bold; color: #1F4E78; }
        .meta { font-size: 11pt; color: #333; }
        th { background-color: #4472C4; color: #fff; font-weight: bold; border: 1px solid #000; padding: 6px; text-align: center; }
        td { border: 1px solid #000; padding: 5px; }
        .number { text-align: right; }
        table { border-collapse: collapse; }
    </style>
</head>
<body>
<table>
    <tr><td class="title" colspan="8">Salary Report</td></tr>
    <tr><td class="meta" colspan="8"><?= htmlspecialchars($duration) ?></td></tr>
    <tr><td class="meta" colspan="8"><?= htmlspecialchars($employeeLabel) ?></td></tr>
    <tr><td class="meta" colspan="8">Generated: <?= date('d M Y H:i') ?></td></tr>
    <tr><td colspan="8">&nbsp;</td></tr>
    <tr>
        <th>Employee</th>
        <th>Month/Year</th>
        <th class="number">Basic</th>
        <th class="number">OT</th>
        <th class="number">Allow.</th>
        <th class="number">EPF</th>
        <th class="number">ETF</th>
        <th class="number">Gross</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= date('F Y', strtotime($row['month_year'])) ?></td>
        <td class="number"><?= number_format($row['basic'], 2) ?></td>
        <td class="number"><?= number_format($row['ot_rate']*$row['ot_hours'], 2) ?></td>
        <td class="number"><?= number_format($row['allowances'], 2) ?></td>
        <td class="number"><?= number_format($row['epf'], 2) ?></td>
        <td class="number"><?= number_format($row['etf'], 2) ?></td>
        <td class="number"><strong><?= number_format($row['gross'], 2) ?></strong></td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
<?php exit; ?>