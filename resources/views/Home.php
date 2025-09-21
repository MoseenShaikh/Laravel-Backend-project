<!DOCTYPE html>
<html>
<head>
    <title>Office Management System</title>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
</head>
<body>
<div class="container">
    <h2>Employee List</h2>

    <!-- Filters -->
    <div style="margin-bottom: 20px;">
        <label>Filter by Company:</label>
        <select id="filterCompany">
            <option value="">All Companies</option>
            <?php foreach($companies as $company): ?>
                <option value="<?= $company->name ?>"><?= $company->name ?></option>
            <?php endforeach; ?>
        </select>

        <label style="margin-left: 20px;">Filter by Position:</label>
        <select id="filterPosition">
            <option value="">All Positions</option>
            <?php foreach($positions as $position): ?>
                <option value="<?= $position ?>"><?= $position ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <!-- DataTable -->
    <table id="employeesTable" class="display">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Company</th>
                <th>Manager</th>
                <th>Position</th>
                <th>Country</th>
                <th>State</th>
                <th>City</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($employees as $employee): ?>
            <tr>
                <td><?= $employee->name ?></td>
                <td><?= $employee->email ?></td>
                <td><?= $employee->company->name ?></td>
                <td><?= $employee->manager ? $employee->manager->name : '-' ?></td>
                <td><?= $employee->position ?></td>
                <td><?= $employee->country ?></td>
                <td><?= $employee->state ?></td>
                <td><?= $employee->city ?></td>
                <td>
                    <a href="<?= route('employees.edit', $employee->id) ?>">Edit</a> |
                    <form action="<?= route('employees.destroy', $employee->id) ?>" method="POST" style="display:inline;">
                        <?= csrf_field() ?>
                        <?= method_field('DELETE') ?>
                        <button type="submit" style="color:red;">Delete</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script>
$(document).ready(function () {
    let table = $('#employeesTable').DataTable();

    // Company filter
    $('#filterCompany').on('change', function () {
        table.column(2).search(this.value).draw();
    });

    // Position filter
    $('#filterPosition').on('change', function () {
        table.column(4).search(this.value).draw();
    });
});
</script>
</body>
</html>
