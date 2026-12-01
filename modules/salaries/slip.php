<?php
require_once '../../config/database.php';
$id = $_GET['id'] ?? 0;
$row = $conn->query("SELECT s.*, e.name, e.emp_id, e.nic, e.address FROM salaries s JOIN employees e ON s.employee_id = e.id WHERE s.id = $id")->fetch_assoc();
if (!$row) { echo '<p class="text-danger">Slip not found.</p>'; exit; }

$basic = $row['basic'];
$ot = $row['ot_rate'] * $row['ot_hours'];
$allowances = $row['allowances'];
$total_earnings = $basic + $ot + $allowances;
$epf = $row['epf'];
$etf = $row['etf'];
$net = $row['gross'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Slip</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { background: #f0f2f5; margin: 0; padding: 30px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .slip-page { max-width: 700px; margin: 0 auto; }
        .slip-card { background: #ffffff; border-radius: 10px; padding: 35px 40px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); }
        .slip-header { text-align: center; margin-bottom: 25px; padding-bottom: 20px; border-bottom: 2px dashed #dee2e6; }
        .slip-header h2 { margin: 0 0 10px; color: #0d6efd; font-size: 1.6rem; font-weight: 700; letter-spacing: 1px; }
        .info-row { display: flex; justify-content: center; gap: 15px 30px; flex-wrap: wrap; margin: 8px 0; }
        .info-row span { color: #495057; font-size: 0.95rem; }
        .info-row strong { color: #212529; }
        .section-title { font-size: 0.9rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: #6c757d; margin-bottom: 10px; padding-bottom: 6px; border-bottom: 2px solid #e9ecef; }
        .slip-table { width: 100%; border-collapse: collapse; }
        .slip-table td { padding: 9px 6px; font-size: 0.92rem; border-bottom: 1px dotted #dee2e6; }
        .slip-table td:last-child { text-align: right; font-variant-numeric: tabular-nums; }
        .slip-table th { padding: 10px 6px; font-size: 0.88rem; font-weight: 700; text-transform: uppercase; color: #495057; border-bottom: 2px solid #dee2e6; }
        .slip-table th:last-child { text-align: right; }
        .slip-table tr.total td { border-top: 2px solid #212529; border-bottom: none; font-weight: 700; color: #212529; }
        .slip-table tr.total td:last-child { color: #212529; }
        .net-section { background: #f8f9fa; border-radius: 8px; padding: 18px 15px; margin-top: 10px; text-align: center; }
        .net-section .net-label { font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px; color: #6c757d; margin-bottom: 4px; }
        .net-section .net-amount { font-size: 2rem; font-weight: 700; color: #198754; margin: 0; line-height: 1.2; }
        .action-bar { display: flex; gap: 12px; justify-content: center; margin-top: 30px; padding-top: 20px; border-top: 2px dashed #dee2e6; }
        .action-bar a, .action-bar button { display: inline-flex; align-items: center; gap: 7px; padding: 9px 18px; border-radius: 6px; font-size: 0.9rem; font-weight: 600; text-decoration: none; border: 1px solid transparent; cursor: pointer; transition: transform .15s ease, box-shadow .15s ease, opacity .15s ease; }
        .action-bar a:hover, .action-bar button:hover { transform: translateY(-1px); box-shadow: 0 6px 14px rgba(0,0,0,0.08); opacity: .95; }
        .btn-print { background: #0d6efd; color: #ffffff; border-color: #0d6efd; }
        .btn-print:hover { background: #0b5ed7; color: #ffffff; border-color: #0a58ca; box-shadow: 0 6px 14px rgba(13, 110, 253, 0.25); }
        .btn-action-close { background: #ffffff; color: #495057; border-color: #adb5bd; }
        .btn-action-close:hover { background: #f8f9fa; color: #212529; border-color: #6c757d; box-shadow: 0 6px 14px rgba(108, 117, 125, 0.15); }
        @media print {
            body { padding: 0; background: #ffffff; }
            .slip-card { box-shadow: none; border-radius: 0; padding: 0; }
            .slip-header { border-bottom: 2px dashed #dee2e6; }
            .action-bar { display: none !important; }
            .slip-table td { border-bottom: 1px dotted #ccc; }
            .net-section { background: #f8f9fa; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }
    </style>
</head>
<body>
    <div class="slip-page">
        <div class="slip-card">
            <div class="slip-container">
                <div class="slip-header">
                    <h2>PAYMENT SLIP</h2>
                    <div class="info-row">
                        <span><strong>Employee:</strong> <?= htmlspecialchars($row['name']) ?> (<?= $row['emp_id'] ?>)</span>
                        <span><strong>NIC:</strong> <?= $row['nic'] ?></span>
                        <span><strong>Month:</strong> <?= date('F Y', strtotime($row['month_year'])) ?></span>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="section-title">Earnings</div>
                        <table class="slip-table table-borderless">
                            <tr><td>Basic Salary</td><td class="text-end"><?= number_format($basic, 2) ?></td></tr>
                            <tr><td>Overtime (<?= $row['ot_hours'] ?> hrs @ <?= number_format($row['ot_rate'], 2) ?>)</td><td class="text-end"><?= number_format($ot, 2) ?></td></tr>
                            <tr><td>Allowances</td><td class="text-end"><?= number_format($allowances, 2) ?></td></tr>
                            <tr class="total"><td>Total Earnings</td><td class="text-end"><?= number_format($total_earnings, 2) ?></td></tr>
                        </table>
                    </div>
                    <div class="col-6">
                        <div class="section-title">Deductions</div>
                        <table class="slip-table table-borderless">
                            <tr><td>EPF (8% of Basic)</td><td class="text-end"><?= number_format($epf, 2) ?></td></tr>
                            <tr><td>ETF (3% of Basic)</td><td class="text-end"><?= number_format($etf, 2) ?></td></tr>
                            <tr class="total"><td>Total Deductions</td><td class="text-end"><?= number_format($epf + $etf, 2) ?></td></tr>
                        </table>
                    </div>
                </div>
                <div class="net-section">
                    <div class="net-label">Net Pay</div>
                    <p class="net-amount">LKR <?= number_format($net, 2) ?></p>
                </div>
            </div>
            <div class="action-bar">
                <button class="btn btn-print" onclick="window.print()">
                    <i class="bi bi-printer"></i> Print
                </button>
                <button class="btn btn-action-close" onclick="window.close()">
                    <i class="bi bi-x-circle"></i> Close
                </button>
            </div>
        </div>
    </div>
</body>
</html>
