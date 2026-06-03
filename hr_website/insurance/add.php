<?php
include('../includes/db.php');
include('../includes/header.php');

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ProviderName = $_POST['ProviderName'];
    $PolicyNumber = $_POST['PolicyNumber'];
    $TaxBenefit = $_POST['TaxBenefit'];
    $CoverageAmount = $_POST['CoverageAmount'];
    $HealthCoverageDetails = $_POST['HealthCoverageDetails'];
    $ExpiryDate = $_POST['ExpiryDate'];
    $StartDate = $_POST['StartDate'];
    $EmployeeShare = $_POST['EmployeeShare'];
    $CompanyShare = $_POST['CompanyShare'];

    $stmt = $conn->prepare("INSERT INTO Insurance (ProviderName, PolicyNumber, TaxBenefit, CoverageAmount, HealthCoverageDetails, ExpiryDate, StartDate, EmployeeShare, CompanyShare)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssddsssdd", $ProviderName, $PolicyNumber, $TaxBenefit, $CoverageAmount, $HealthCoverageDetails, $ExpiryDate, $StartDate, $EmployeeShare, $CompanyShare);

    if ($stmt->execute()) {
        $success = "Office added successfully.";
    } else {
        $errors[] = "Failed to add office: " . $stmt->error;
    }
    $stmt->close();
}
?>

<div class="container mt-5">
    <h2 class="mb-4">Add Insurance</h2>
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
                <label class="form-label">Provider Name</label>
                <input type="text" name="ProviderName" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Policy Number</label>
                <input type="text" name="PolicyNumber" class="form-control" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Tax Benefit</label>
                <input type="number" step="0.01" name="TaxBenefit" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Coverage Amount</label>
                <input type="number" step="0.01" name="CoverageAmount" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Health Coverage Details</label>
            <textarea name="HealthCoverageDetails" class="form-control" rows="3"></textarea>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="date" name="StartDate" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Expiry Date</label>
                <input type="date" name="ExpiryDate" class="form-control">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Employee Share</label>
                <input type="number" step="0.01" name="EmployeeShare" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Company Share</label>
                <input type="number" step="0.01" name="CompanyShare" class="form-control">
            </div>
        </div>
        <button type="submit" class="btn btn-success">Add Insurance</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
