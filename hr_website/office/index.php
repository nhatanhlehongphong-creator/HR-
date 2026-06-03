<?php
require_once('../includes/db.php');

$sql = "SELECT * FROM Office ORDER BY OfficeID ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Office List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .table thead th a { text-decoration: none; color: #000; }
        .table thead th a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Office Management</h2>
    <a href="add.php" class="btn btn-primary mb-3">+ Add Office</a>
    <div class="table-responsive shadow-sm">
        <table class="table table-striped table-bordered align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Location</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Employees</th>
                    <th>Opening Date</th>
                    <th>Type</th>
                    <th>Working Hours</th>
                    <th>Floor Area</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo '<tr>';
                        echo '<td>' . $row['OfficeID'] . '</td>';
                        echo '<td>' . htmlspecialchars($row['OfficeName']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['Location']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['PhoneNumber']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['Email']) . '</td>';
                        echo '<td>' . $row['NumberOfEmployees'] . '</td>';
                        echo '<td>' . $row['OpeningDate'] . '</td>';
                        echo '<td>' . htmlspecialchars($row['OfficeType']) . '</td>';
                        echo '<td>' . htmlspecialchars($row['WorkingHours']) . '</td>';
                        echo '<td>' . $row['FloorArea'] . '</td>';
                        echo '<td class="text-center">';
                        echo '<a href="edit.php?id=' . $row['OfficeID'] . '" class="btn btn-sm btn-primary">Edit</a> ';
                        echo '<a href="delete.php?id=' . $row['OfficeID'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Delete this office?\');">Delete</a>';
                        echo '</td>';
                        echo '</tr>';
                    }
                } else {
                    echo '<tr><td colspan="11" class="text-center">No office found.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= $row['OfficeID'] ?></td>
                            <td><?= htmlspecialchars($row['OfficeName']) ?></td>
                            <td><?= htmlspecialchars($row['Location']) ?></td>
                            <td><?= htmlspecialchars($row['PhoneNumber']) ?></td>
                            <td><?= htmlspecialchars($row['Email']) ?></td>
                            <td><?= $row['NumberOfEmployees'] ?></td>
                            <td><?= $row['OpeningDate'] ?></td>
                            <td><?= htmlspecialchars($row['OfficeType']) ?></td>
                            <td><?= htmlspecialchars($row['WorkingHours']) ?></td>
                            <td><?= $row['FloorArea'] ?></td>
                            <td>
                                <a href="edit.php?id=<?= $row['OfficeID'] ?>" class="btn btn-sm btn-primary">Edit</a>
                                <a href="delete.php?id=<?= $row['OfficeID'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this office?');">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php
                if (!$result || $result->num_rows == 0) {
                    echo '<tr><td colspan="11" class="text-center">No offices found.</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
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
