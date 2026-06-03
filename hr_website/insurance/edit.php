<?php
include('../includes/db.php');
include('../includes/header.php');

$insuranceID = $_GET['id'] ?? null;

if (!$insuranceID) {
    echo "Insurance ID missing.";
    exit;
}


$stmt = $conn->prepare("SELECT * FROM Insurance WHERE InsuranceID = ?");
$stmt->bind_param("i", $insuranceID);
$stmt->execute();
$result = $stmt->get_result();
$insurance = $result->fetch_assoc();

if (!$insurance) {
    echo "Insurance not found.";
    exit;
}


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

    $update = $conn->prepare("UPDATE Insurance SET ProviderName=?, PolicyNumber=?, TaxBenefit=?, CoverageAmount=?, HealthCoverageDetails=?, ExpiryDate=?, StartDate=?, EmployeeShare=?, CompanyShare=? WHERE InsuranceID=?");
    $update->bind_param("ssddsssddi", $ProviderName, $PolicyNumber, $TaxBenefit, $CoverageAmount, $HealthCoverageDetails, $ExpiryDate, $StartDate, $EmployeeShare, $CompanyShare, $insuranceID);

    if ($update->execute()) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $update->error;
    }
}
?>

<div class="container mt-5">
    <h2 class="mb-4">Edit Insurance</h2>
    <form method="POST">
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Provider Name</label>
                <input type="text" name="ProviderName" class="form-control" value="<?= htmlspecialchars($insurance['ProviderName']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Policy Number</label>
                <input type="text" name="PolicyNumber" class="form-control" value="<?= htmlspecialchars($insurance['PolicyNumber']) ?>" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Tax Benefit</label>
                <input type="number" step="0.01" name="TaxBenefit" class="form-control" value="<?= $insurance['TaxBenefit'] ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Coverage Amount</label>
                <input type="number" step="0.01" name="CoverageAmount" class="form-control" value="<?= $insurance['CoverageAmount'] ?>">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Health Coverage Details</label>
            <textarea name="HealthCoverageDetails" class="form-control"><?= htmlspecialchars($insurance['HealthCoverageDetails']) ?></textarea>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="date" name="StartDate" class="form-control" value="<?= $insurance['StartDate'] ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Expiry Date</label>
                <input type="date" name="ExpiryDate" class="form-control" value="<?= $insurance['ExpiryDate'] ?>">
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-6">
                <label class="form-label">Employee Share</label>
                <input type="number" step="0.01" name="EmployeeShare" class="form-control" value="<?= $insurance['EmployeeShare'] ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Company Share</label>
                <input type="number" step="0.01" name="CompanyShare" class="form-control" value="<?= $insurance['CompanyShare'] ?>">
            </div>
        </div>
        <button type="submit" class="btn btn-success">Update Insurance</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
