<?php

include('../includes/db.php');
include('../includes/header.php');

$sort_column = $_GET['sort'] ?? 'JobID';
$sort_order = $_GET['order'] ?? 'ASC';
$allowed_columns = ['JobID', 'Title', 'Salary','Bonus', 'Department', 'RequiredExperience', 'WorkType', 'JobLevel', 'RequiredSkills', 'JobType'];
$allowed_order = ['ASC', 'DESC'];

if (!in_array($sort_column, $allowed_columns)) $sort_column = 'JobID';
if (!in_array(strtoupper($sort_order), $allowed_order)) $sort_order = 'ASC';

$sql = "SELECT * FROM Job ORDER BY $sort_column $sort_order";
$result = $conn->query($sql);

function sort_icon($column, $current, $order) {
    if ($column !== $current) return '';
    return $order === 'ASC' ? ' ▲' : ' ▼';
}
?>
<div class="container mt-5">
    <h2 class="mb-4 text-center">Job Roles</h2>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Jobs</h2>
        <div class="d-flex">
            <input class="form-control me-2" type="text" id="searchInput" placeholder="Search..." aria-label="Search">
            <a href="add.php" class="btn btn-primary">+ Add Job</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped">
            <thead class="table-dark">
                <tr>
                    <th><a href="?sort=JobID&order=<?= $sort_column === 'JobID' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">ID<?= sort_icon('JobID', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=Title&order=<?= $sort_column === 'Title' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Title<?= sort_icon('Title', $sort_column, $sort_order) ?></a></th>
                    <th>Description</th>
                    <th><a href="?sort=Department&order=<?= $sort_column === 'Department' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Department<?= sort_icon('Department', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=Salary&order=<?= $sort_column === 'Salary' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Salary<?= sort_icon('Salary', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=Bonus&order=<?= $sort_column === 'Bonus' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Bonus<?= sort_icon('Bonus', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=RequiredExperience&order=<?= $sort_column === 'RequiredExperience' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Experience<?= sort_icon('RequiredExperience', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=RequiredSkills&order=<?= $sort_column === 'RequiredSkills' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Skills<?= sort_icon('RequiredSkills', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=WorkType&order=<?= $sort_column === 'WorkType' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Work Type<?= sort_icon('WorkType', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=JobType&order=<?= $sort_column === 'JobType' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Job Type<?= sort_icon('JobType', $sort_column, $sort_order) ?></a></th>
                    <th><a href="?sort=JobLevel&order=<?= $sort_column === 'JobLevel' && $sort_order === 'ASC' ? 'DESC' : 'ASC' ?>">Job Level<?= sort_icon('JobLevel', $sort_column, $sort_order) ?></a></th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['JobID'] ?></td>
                        <td><?= $row['Title'] ?></td>
                        <td><?= $row['Description'] ?></td>
                        <td><?= $row['Department'] ?></td>
                        <td><?= $row['Salary'] ?></td>
                        <td><?= $row['Bonus'] ?></td>
                        <td><?= $row['RequiredExperience'] ?></td>
                        <td><?= $row['RequiredSkills'] ?></td>
                        <td><?= $row['WorkType'] ?></td>
                        <td><?= $row['JobType'] ?></td>
                        <td><?= $row['JobLevel'] ?></td>
                        <td>
                            <a href="edit.php?id=<?= $row['JobID'] ?>" class="btn btn-sm btn-primary">Edit</a>
                            <a href="delete.php?id=<?= $row['JobID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this job?');">Delete</a>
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