<?php
include('../includes/db.php');
include('../includes/header.php');

$jobID = $_GET['id'] ?? null;

if (!$jobID) {
    echo "Job ID missing.";
    exit;
}


$stmt = $conn->prepare("SELECT * FROM Job WHERE JobID = ?");
$stmt->bind_param("i", $jobID);
$stmt->execute();
$result = $stmt->get_result();
$job = $result->fetch_assoc();

if (!$job) {
    echo "Job not found.";
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $Title = $_POST['Title'];
    $Description = $_POST['Description'];
    $Department = $_POST['Department'];
    $Salary = $_POST['Salary'];
    $Bonus = $_POST['Bonus'];
    $RequiredExperience = $_POST['RequiredExperience'];
    $RequiredSkills = $_POST['RequiredSkills'];
    $WorkType = $_POST['WorkType'];
    $JobType = $_POST['JobType'];
    $JobLevel = $_POST['JobLevel'];

    $update = $conn->prepare("UPDATE Job SET Title=?, Description=?, Department=?, Salary=?, Bonus=?, RequiredExperience=?, RequiredSkills=?, WorkType=?, JobType=?, JobLevel=? WHERE JobID=?");
    $update->bind_param("sssddissssi", $Title, $Description, $Department, $Salary, $Bonus, $RequiredExperience, $RequiredSkills, $WorkType, $JobType, $JobLevel, $jobID);

    if ($update->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $update->error;
    }
}
?>

<div class="container mt-5">
    <h2 class="mb-4">Edit Job</h2>
    <form method="POST">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" name="Title" class="form-control" value="<?= htmlspecialchars($job['Title']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Department</label>
                <input type="text" name="Department" class="form-control" value="<?= htmlspecialchars($job['Department']) ?>" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="Description" class="form-control"><?= htmlspecialchars($job['Description']) ?></textarea>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Salary</label>
                <input type="number" step="0.01" name="Salary" class="form-control" value="<?= $job['Salary'] ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Bonus</label>
                <input type="number" step="0.01" name="Bonus" class="form-control" value="<?= $job['Bonus'] ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Experience (years)</label>
                <input type="number" name="RequiredExperience" class="form-control" value="<?= $job['RequiredExperience'] ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Work Type</label>
                <input type="text" name="JobType" class="form-control" value="<?= htmlspecialchars($job['JobType']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Job Type</label>
                <select name="WorkType" class="form-select" required>
                    <option value="" disabled>Select Job Type</option>
                    <option value="Full-time" <?= $job['WorkType'] == 'Full-time' ? 'selected' : '' ?>>Full-time</option>
                    <option value="Part-time" <?= $job['WorkType'] == 'Part-time' ? 'selected' : '' ?>>Part-time</option>
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Job Level</label>
            <select name="JobLevel" class="form-select" required>
                <option value="" disabled>Select Level</option>
                <option value="Junior" <?= $job['JobLevel'] == 'Junior' ? 'selected' : '' ?>>Junior</option>
                <option value="Mid" <?= $job['JobLevel'] == 'Mid' ? 'selected' : '' ?>>Mid</option>
                <option value="Senior" <?= $job['JobLevel'] == 'Senior' ? 'selected' : '' ?>>Senior</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Required Skills</label>
            <textarea name="RequiredSkills" class="form-control"><?= htmlspecialchars($job['RequiredSkills']) ?></textarea>
        </div>
        <button type="submit" class="btn btn-success">Update Job</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
