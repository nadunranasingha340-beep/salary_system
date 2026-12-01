<?php require_once '../../config/database.php'; ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4><i class="bi bi-people-fill"></i> Employee List</h4>
        <button class="btn btn-primary" onclick="openEmployeeModal('add')">
            <i class="bi bi-plus-circle"></i> Add Employee
        </button>
    </div>
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-sm table-bordered table-hover">
                <thead><tr><th>ID</th><th>Emp ID</th><th>Name</th><th>Job</th><th>NIC</th><th>Phone</th><th>Address</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php
                    $result = $conn->query("SELECT * FROM employees ORDER BY id DESC");
                    while ($row = $result->fetch_assoc()):
                    ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['emp_id']) ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['job']) ?></td>
                        <td><?= htmlspecialchars($row['nic']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td><?= htmlspecialchars($row['address']) ?></td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary" onclick="openEmployeeModal('edit', <?= $row['id'] ?>)"><i class="bi bi-pencil"></i></button>
                            <button class="btn btn-sm btn-outline-danger delete-employee" data-id="<?= $row['id'] ?>" data-name="<?= htmlspecialchars($row['name']) ?>"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>