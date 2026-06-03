<?php
include('../includes/db.php');
include('../includes/header.php');

$errors = [];
$success = '';
$OfficeID = $_GET['id'] ?? null;

if (!$OfficeID || !is_numeric($OfficeID)) {
    die("Invalid Office ID.");
}


$stmt = $conn->prepare("SELECT * FROM Office WHERE OfficeID = ?");
$stmt->bind_param("i", $OfficeID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("Office not found.");
}

$office = $result->fetch_assoc();
$stmt->close();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $OfficeName = trim($_POST['OfficeName']);
    $Location = trim($_POST['Location']);
    $PhoneNumber = trim($_POST['PhoneNumber']);
    $Email = trim($_POST['Email']);
    $NumberOfEmployees = (int)$_POST['NumberOfEmployees'];
    $OpeningDate = $_POST['OpeningDate'];
    $OfficeType = trim($_POST['OfficeType']);
    $WorkingHours = trim($_POST['WorkingHours']);
    $FloorArea = (float)$_POST['FloorArea'];

    if (!$OfficeName || !$Location || !$PhoneNumber || !$Email || !$OpeningDate || !$OfficeType || !$WorkingHours) {
        $errors[] = "Please fill in all required fields.";
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE Office SET OfficeName=?, Location=?, PhoneNumber=?, Email=?, NumberOfEmployees=?, OpeningDate=?, OfficeType=?, WorkingHours=?, FloorArea=? WHERE OfficeID=?");
        $stmt->bind_param("ssssisssdi", $OfficeName, $Location, $PhoneNumber, $Email, $NumberOfEmployees, $OpeningDate, $OfficeType, $WorkingHours, $FloorArea, $OfficeID);

        if ($stmt->execute()) {
            $success = "Office updated successfully.";
        } else {
            $errors[] = "Failed to update office: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Edit Office</h2>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger"><?= implode('<br>', $errors) ?></div>
    <?php elseif ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>

    <form method="post">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Office Name</label>
                <input type="text" name="OfficeName" class="form-control" value="<?= htmlspecialchars($office['OfficeName']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Location</label>
                <input type="text" name="Location" class="form-control" value="<?= htmlspecialchars($office['Location']) ?>" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Phone Number</label>
                <input type="text" name="PhoneNumber" class="form-control" value="<?= htmlspecialchars($office['PhoneNumber']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="Email" class="form-control" value="<?= htmlspecialchars($office['Email']) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Number of Employees</label>
                <input type="number" name="NumberOfEmployees" class="form-control" value="<?= htmlspecialchars($office['NumberOfEmployees']) ?>" min="0" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Opening Date</label>
                <input type="date" name="OpeningDate" class="form-control" value="<?= $office['OpeningDate'] ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Office Type</label>
                <select name="OfficeType" class="form-select" required>
                    <option value="Headquarters" <?= $office['OfficeType'] == 'Headquarters' ? 'selected' : '' ?>>Headquarters</option>
                    <option value="Branch" <?= $office['OfficeType'] == 'Branch' ? 'selected' : '' ?>>Branch</option>
                    <option value="Remote" <?= $office['OfficeType'] == 'Remote' ? 'selected' : '' ?>>Remote</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Working Hours</label>
                <input type="text" name="WorkingHours" class="form-control" value="<?= htmlspecialchars($office['WorkingHours']) ?>" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Floor Area (sq. meters)</label>
            <input type="number" name="FloorArea" class="form-control" min="0" step="0.01" value="<?= htmlspecialchars($office['FloorArea']) ?>" required>
        </div>

        <div class="text-end">
            <button type="submit" class="btn btn-success">Update Office</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
