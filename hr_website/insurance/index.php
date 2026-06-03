<?php
include('../includes/db.php');
include('../includes/header.php');

$sort_column = $_GET['sort'] ?? 'InsuranceID';
$sort_order = $_GET['order'] ?? 'ASC';
$allowed_columns = ['InsuranceID', 'ProviderName', 'CoverageAmount', 'StartDate', 'ExpiryDate', 'TaxBenefit', 'EmployeeShare', 'CompanyShare', 'PolicyNumber', 'HealthCoverageDetails'];
$allowed_order = ['ASC', 'DESC'];

if (!in_array($sort_column, $allowed_columns)) $sort_column = 'ProviderName';
if (!in_array(strtoupper($sort_order), $allowed_order)) $sort_order = 'ASC';

// Fetch all data for client-side filtering and initial display
$sql = "SELECT * FROM Insurance ORDER BY $sort_column $sort_order";
$result = $conn->query($sql);

function sort_icon_ins($column, $current, $order) {
    if ($column !== $current) return '';
    return $order === 'ASC' ? ' ▲' : ' ▼';
}
?>
<div class="container mt-5">
    <h2 class="mb-4 text-center">Insurance Policies</h2>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Insurance</h2>
        <a href="add.php" class="btn btn-primary">+ Add Insurance</a>
    </div>
    <div class="mb-3">
        <input type="text" id="searchInput" class="form-control" placeholder="Search insurance policies...">
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th><a href="?sort=InsuranceID&order=<?= $sort_column === 'InsuranceID' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">ID<?= sort_icon_ins('InsuranceID', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=ProviderName&order=<?= $sort_column === 'ProviderName' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Provider<?= sort_icon_ins('ProviderName', $sort_column, $sort_order) ?></a></th>
                    <th>Policy Number</th>
                    <th><a href="?sort=TaxBenefit&order=<?= $sort_column === 'TaxBenefit' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Tax Benefit<?= sort_icon_ins('TaxBenefit', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=CoverageAmount&order=<?= $sort_column === 'CoverageAmount' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Coverage<?= sort_icon_ins('CoverageAmount', $sort_column, $sort_order) ?></a></th>
                    <th>Health Coverage Details</th>
                    <th><a href="?sort=StartDate&order=<?= $sort_column === 'StartDate' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Start<?= sort_icon_ins('StartDate', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=ExpiryDate&order=<?= $sort_column === 'ExpiryDate' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Expiry<?= sort_icon_ins('ExpiryDate', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=EmployeeShare&order=<?= $sort_column === 'EmployeeShare' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Employee Share<?= sort_icon_ins('EmployeeShare', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=CompanyShare&order=<?= $sort_column === 'CompanyShare' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Company Share<?= sort_icon_ins('CompanyShare', $sort_column, $sort_order) ?></a></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['InsuranceID'] ?></td>
                        <td><?= $row['ProviderName'] ?></td>
                        <td><?= $row['PolicyNumber'] ?></td>
                        <td><?= $row['TaxBenefit'] ?></td>
                        <td><?= $row['CoverageAmount'] ?></td>
                        <td><?= $row['HealthCoverageDetails'] ?></td>
                        <td><?= $row['StartDate'] ?></td>
                        <td><?= $row['ExpiryDate'] ?></td>
                        <td><?= $row['EmployeeShare'] ?></td>
                        <td><?= $row['CompanyShare'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['InsuranceID'] ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="delete.php?id=<?= $row['InsuranceID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this insurance?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll('#tableBody tr');

    rows.forEach(row => {
        let text = row.innerText.toLowerCase();
        row.style.display = text.includes(filter) ? '' : 'none';
    });
});
</script>

<?php include('../includes/footer.php'); ?>