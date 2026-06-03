<?php
include('../includes/db.php');
include('../includes/header.php');

$offices = $conn->query("SELECT OfficeID, OfficeName FROM Office");
$jobs = $conn->query("SELECT JobID, Title FROM Job");
$insurances = $conn->query("SELECT InsuranceID, ProviderName FROM Insurance");
?>

<div class="container mt-5">
    <h2 class="mb-4 text-center">Add New Employee</h2>
    <form action="create.php" method="POST">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="FullName" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">Gender</label>
                <select name="Gender" class="form-select" required>
                    <option value="" selected disabled>Select</option>
                    <option value="Male">Male</option>
                    <option value="Female">Female</option>
                    <option value="Other">Other</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="DateOfBirth" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="Email" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Phone Number</label>
                <input type="text" name="PhoneNumber" class="form-control" required>
            </div>
            <div class="col-md-12">
                <label class="form-label">Address</label>
                <input type="text" name="Address" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Office</label>
                <select name="OfficeID" class="form-select" required>
                    <option value="" selected disabled>Select Office</option>
                    <?php while($row = $offices->fetch_assoc()): ?>
                        <option value="<?= $row['OfficeID'] ?>"><?= $row['OfficeName'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Date Hired</label>
                <input type="date" name="DateHired" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="Status" class="form-select" required>
                    <option value="" selected disabled>Select Status</option>
                    <option value="Active">Active</option>
                    <option value="Resigned">Resigned</option>
                    <option value="On Leave">On Leave</option>
                </select>
            </div>
        </div>

    
        <div class="row g-3">
            <h4 class="mt-4">Job Information</h4>
            <div class="col-md-4">
                <label class="form-label">Job Title</label>
                <input type="text" name="JobTitle" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label">Department</label>
                <input type="text" name="Department" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Salary</label>
                <input type="number" step="0.01" name="Salary" class="form-control">
            </div>
            <div class="col-md-12">
                <label class="form-label">Description</label>
                <input type="text" name="Description" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Bonus</label>
                <input type="number" step="0.01" name="Bonus" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Required Experience</label>
                <input type="number" name="RequiredExperience" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Required Skills</label>
                <input type="text" name="RequiredSkills" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Job Type</label>
                <input type="text" name="JobType" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">Work Type</label>
                <select name="WorkType" class="form-select" required>
                    <option value="" selected disabled>Select Work Type</option>
                    <option value="Full-time">Full-time</option>
                    <option value="Part-time">Part-time</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Job Level</label>
                <select name="JobLevel" class="form-select" required>
                    <option value="" selected disabled>Select Level</option>
                    <option value="Junior">Junior</option>
                    <option value="Mid">Mid</option>
                    <option value="Senior">Senior</option>
                </select>
            </div>
        </div>

            
        <div class="row g-3">
            <h4 class="mt-4">Insurance Information</h4>
            <div class="col-md-6">
                <label class="form-label">Provider Name</label>
                <input type="text" name="ProviderName" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Policy Number</label>
                <input type="text" name="PolicyNumber" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tax Benefit</label>
                <input type="number" step="0.01" name="TaxBenefit" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label">Coverage Amount</label>
                <input type="number" name="CoverageAmount" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Health Coverage Details</label>
                <input type="text" name="HealthCoverageDetails" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Start Date</label>
                <input type="date" name="StartDate" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Expiry Date</label>
                <input type="date" name="ExpiryDate" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Employee Share</label>
                <input type="number" step="0.01" name="EmployeeShare" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Company Share</label>
                <input type="number" step="0.01" name="CompanyShare" class="form-control">
            </div>
        </div>

        <div class="mt-4 text-center">
            <button type="submit" class="btn btn-success">Save Employee</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php include('../includes/footer.php'); ?>
