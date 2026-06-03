<?php
include('../includes/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and retrieve POST data
    $FullName     = $conn->real_escape_string($_POST['FullName']);
    $Gender       = $conn->real_escape_string($_POST['Gender']);
    $DateOfBirth  = $_POST['DateOfBirth'];
    $Email        = $conn->real_escape_string($_POST['Email']);
    $PhoneNumber  = $conn->real_escape_string($_POST['PhoneNumber']);
    $Address      = $conn->real_escape_string($_POST['Address']);
    $OfficeID     = (int) $_POST['OfficeID'];
    $DateHired    = $_POST['DateHired'];
    $Status       = $conn->real_escape_string($_POST['Status']);

    //Job Info
    $JobTitle       = $conn->real_escape_string($_POST['JobTitle']);
    $Description = $conn->real_escape_string($_POST['Description']);
    $Department = $conn->real_escape_string($_POST['Department']);
    $Salary = (float) $_POST['Salary'];
    $Bonus = (float) $_POST['Bonus'];
    $RequiredExperience = (int) $_POST['RequiredExperience'];
    $RequiredSkills = $conn->real_escape_string($_POST['RequiredSkills']);
    $WorkType = $conn->real_escape_string($_POST['WorkType']);
    $JobType = $conn->real_escape_string($_POST['JobType']);
    $JobLevel = $conn->real_escape_string($_POST['JobLevel']);

    // Insurance Info
    $ProviderName = $conn->real_escape_string($_POST['ProviderName']);
    $PolicyNumber = $conn->real_escape_string($_POST['PolicyNumber']);
    $TaxBenefit = (float) $_POST['TaxBenefit'];
    $CoverageAmount = (float) ($_POST['CoverageAmount']);
    $HealthCoverageDetails = $conn->real_escape_string($_POST['HealthCoverageDetails']);
    $ExpiryDate = $_POST['ExpiryDate'];
    $StartDate = $_POST['StartDate'];
    $EmployeeShare = (float) $_POST['EmployeeShare'];
    $CompanyShare = (float) $_POST['CompanyShare'];

    // SQL Insert
    // Insert Job
    $stmtJob = $conn->prepare("INSERT INTO Job (Title, Description, Department, Salary, Bonus, RequiredExperience, RequiredSkills, WorkType, JobType, JobLevel) VALUES 
                (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmtJob->bind_param("sssddissss", $JobTitle, $Description, $Department, $Salary, $Bonus, $RequiredExperience, $RequiredSkills, $WorkType, $JobType, $JobLevel);
    if (!$stmtJob->execute()) {
        echo "Error inserting Job: " . $stmtJob->error;
        exit();
    }
    $JobID = $stmtJob->insert_id;
    $stmtJob->close();

    // Insert Insurance
    $stmtInsurance = $conn->prepare("INSERT INTO Insurance (ProviderName, PolicyNumber, TaxBenefit, CoverageAmount, HealthCoverageDetails, ExpiryDate, StartDate, EmployeeShare, CompanyShare) 
                        VALUES
                        (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmtInsurance->bind_param("ssddsssdd", $ProviderName, $PolicyNumber, $TaxBenefit, $CoverageAmount, $HealthCoverageDetails, $ExpiryDate, $StartDate, $EmployeeShare, $CompanyShare);
    if (!$stmtInsurance->execute()) {
        echo "Error inserting Insurance: " . $stmtInsurance->error;
        exit();
    }
    $InsuranceID = $stmtInsurance->insert_id;
    $stmtInsurance->close();
    
    // Insert Employee
    $stmtEmployee = $conn->prepare("INSERT INTO Employee 
            (FullName, Gender, DateOfBirth, Email, PhoneNumber, Address, OfficeID, JobID, InsuranceID, DateHired, Status)
            VALUES 
            ('$FullName', '$Gender', '$DateOfBirth', '$Email', '$PhoneNumber', '$Address',
             $OfficeID, $JobID, $InsuranceID, '$DateHired', '$Status')");
    if ($stmtEmployee->execute()) {
        $success = "Employee added successfully!";
    } else {
        echo "Error inserting Employee: " . $conn->error;
        exit();
    }
    header("Location: index.php");
}
?>
