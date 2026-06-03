<?php
require_once('../includes/db.php');

// hàm icon sắp xếp
function sort_icon($column, $current_column, $current_order) {
    if ($column !== $current_column) return '';
    return $current_order === 'ASC' ? ' ▲' : ' ▼';
}

// cột hợp lệ
$allowed_columns = [
    'EmployeeID','FullName','Gender','DateOfBirth','Email',
    'PhoneNumber','OfficeName','JobTitle','InsuranceProvider'
];

// đọc giá trị sort
$sort_column = isset($_GET['sort']) && in_array($_GET['sort'], $allowed_columns)
    ? $_GET['sort']
    : 'EmployeeID';

$sort_order = isset($_GET['order']) && strtoupper($_GET['order']) === 'DESC'
    ? 'DESC'
    : 'ASC';

// query DB
$sql = "SELECT * FROM Employee ORDER BY $sort_column $sort_order";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Employee List</title>

<!-- BOOTSTRAP CSS (ĐƯỜNG DẪN ĐÚNG 100%) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body { background: #f8f9fa; }
    .table thead th a { text-decoration: none; color: #000; }
    .table thead th a:hover { text-decoration: underline; }
</style>
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4">Employee Management</h2>

    <!-- SEARCH BOX -->
    <input id="searchInput" type="text" class="form-control mb-3" placeholder="Search employees...">

    <div class="table-responsive shadow-sm">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th><a href="?sort=EmployeeID&order=<?= $sort_column==='EmployeeID' && $sort_order==='ASC'?'DESC':'ASC' ?>">ID<?= sort_icon('EmployeeID',$sort_column,$sort_order) ?></a></th>
                    <th><a href="?sort=FullName&order=<?= $sort_column==='FullName' && $sort_order==='ASC'?'DESC':'ASC' ?>">Full Name<?= sort_icon('FullName',$sort_column,$sort_order) ?></a></th>
                    <th><a href="?sort=Gender&order=<?= $sort_column==='Gender' && $sort_order==='ASC'?'DESC':'ASC' ?>">Gender<?= sort_icon('Gender',$sort_column,$sort_order) ?></a></th>
                    <th><a href="?sort=DateOfBirth&order=<?= $sort_column==='DateOfBirth' && $sort_order==='ASC'?'DESC':'ASC' ?>">Date of Birth<?= sort_icon('DateOfBirth',$sort_column,$sort_order) ?></a></th>
                    <th><a href="?sort=Email&order=<?= $sort_column==='Email' && $sort_order==='ASC'?'DESC':'ASC' ?>">Email<?= sort_icon('Email',$sort_column,$sort_order) ?></a></th>
                    <th><a href="?sort=PhoneNumber&order=<?= $sort_column==='PhoneNumber' && $sort_order==='ASC'?'DESC':'ASC' ?>">Phone<?= sort_icon('PhoneNumber',$sort_column,$sort_order) ?></a></th>
                    <th><a href="?sort=OfficeName&order=<?= $sort_column==='OfficeName' && $sort_order==='ASC'?'DESC':'ASC' ?>">Office<?= sort_icon('OfficeName',$sort_column,$sort_order) ?></a></th>
                    <th><a href="?sort=JobTitle&order=<?= $sort_column==='JobTitle' && $sort_order==='ASC'?'DESC':'ASC' ?>">Job<?= sort_icon('JobTitle',$sort_column,$sort_order) ?></a></th>
                    <th><a href="?sort=InsuranceProvider&order=<?= $sort_column==='InsuranceProvider' && $sort_order==='ASC'?'DESC':'ASC' ?>">Insurance<?= sort_icon('InsuranceProvider',$sort_column,$sort_order) ?></a></th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>

            <tbody id="tableBody">
                <?php if ($result->num_rows > 0): ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['EmployeeID'] ?></td>
                            <td><?= $row['FullName'] ?></td>
                            <td><?= $row['Gender'] ?></td>
                            <td><?= $row['DateOfBirth'] ?></td>
                            <td><?= $row['Email'] ?></td>
                            <td><?= $row['PhoneNumber'] ?></td>
                            <td><?= isset($row['OfficeID']) ? $row['OfficeID'] : '' ?></td>
                            <td></td>
                            <td></td>
                            <td class="text-center">
                                <a href="edit.php?id=<?= $row['EmployeeID'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete.php?id=<?= $row['EmployeeID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this employee?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr><td colspan="10" class="text-center">No employee records found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// SEARCH
document.getElementById('searchInput').addEventListener('keyup', function() {
    let value = this.value.toLowerCase();
    document.querySelectorAll('#tableBody tr').forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(value) ? '' : 'none';
    });
});
</script>

</body>
</html>
