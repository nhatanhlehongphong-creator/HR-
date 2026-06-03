<?php
include('../includes/db.php');
include('../includes/header.php');

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // dùng null coalescing operator để tránh undefined index
    $Title = trim($_POST['Title'] ?? '');
    $Description = trim($_POST['Description'] ?? '');
    $Department = trim($_POST['Department'] ?? '');
    // nếu user để trống salary/bonus, ta gán null hoặc 0 tùy ý; ở đây dùng null-safe float
    $Salary = isset($_POST['Salary']) && $_POST['Salary'] !== '' ? (float)$_POST['Salary'] : 0.0;
    $Bonus = isset($_POST['Bonus']) && $_POST['Bonus'] !== '' ? (float)$_POST['Bonus'] : 0.0;
    $RequiredExperience = isset($_POST['RequiredExperience']) && $_POST['RequiredExperience'] !== '' ? (int)$_POST['RequiredExperience'] : 0;
    $RequiredSkills = trim($_POST['RequiredSkills'] ?? '');
    $WorkType = trim($_POST['WorkType'] ?? '');
    $JobType = trim($_POST['JobType'] ?? ''); // <-- đây sẽ không còn warning
    $JobLevel = trim($_POST['JobLevel'] ?? '');

    // VALIDATION ví dụ
    if ($Title === '') {
        $errors[] = 'Title is required.';
    }
    if ($Department === '') {
        $errors[] = 'Department is required.';
    }
    // bạn có thể thêm validation khác nếu cần

    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO Job (Title, Description, Department, Salary, Bonus, RequiredExperience, RequiredSkills, WorkType, JobType, JobLevel)
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            $errors[] = 'Prepare failed: ' . $conn->error;
        } else {
            // kiểu tham số: s = string, d = double, i = integer
            $stmt->bind_param("sssddissss", $Title, $Description, $Department, $Salary, $Bonus, $RequiredExperience, $RequiredSkills, $WorkType, $JobType, $JobLevel);

            if ($stmt->execute()) {
                $success = "Job added successfully.";
            } else {
                $errors[] = "Failed to add job: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>


<div class="container mt-5">
    <h2 class="mb-4">Add Job</h2>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <?= implode('<br>', $errors) ?>
        </div>
    <?php elseif ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" name="Title" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Department</label>
                <input type="text" name="Department" class="form-control" required>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="Description" class="form-control" rows="3"></textarea>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Salary</label>
                <input type="number" step="0.01" name="Salary" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Bonus</label>
                <input type="number" step="0.01" name="Bonus" class="form-control">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="form-label">Required Experience (years)</label>
                <input type="number" name="RequiredExperience" class="form-control">
            </div>
            <div class="row mb-3">
    <div class="col-md-4">
        <label class="form-label">Required Experience (years)</label>
        <input type="number" name="RequiredExperience" class="form-control">
    </div>
    <div class="col-md-4">
        <label class="form-label">Work Type</label>
        <input type="text" name="WorkType" class="form-control" required>
    </div>
    <div class="col-md-4">
        <label class="form-label">Job Type</label>
        <select name="JobType" class="form-select" required>
            <option value="" selected disabled>Select Job Type</option>
            <option value="Full-time">Full-time</option>
            <option value="Part-time">Part-time</option>
        </select>
    </div>
</div>
        <div class="mb-3">
            <label class="form-label">Job Level</label>
            <select name="JobLevel" class="form-select" required>
                    <option value="" selected disabled>Select Level</option>
                    <option value="Junior">Junior</option>
                    <option value="Mid">Mid</option>
                    <option value="Senior">Senior</option>
                </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Required Skills</label>
            <textarea name="RequiredSkills" class="form-control" rows="2"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Add Job</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
