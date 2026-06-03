<?php
include('../includes/db.php');
include('../includes/header.php');

$id = $_GET['id'] ?? null;
if (!$id) {
    echo "<p>Invalid employee ID.</p>";
    exit;
}

// Fetch existing data (JOIN đúng tên bảng)
$sql = "SELECT e.*, 
               j.Title AS JobTitle, j.Description, j.Department, j.Salary, j.Bonus, j.RequiredExperience, 
               j.RequiredSkills, j.JobType, j.WorkType, j.JobLevel,
               i.ProviderName, i.PolicyNumber, i.TaxBenefit, i.CoverageAmount, 
               i.HealthCoverageDetails, i.StartDate, i.ExpiryDate, i.EmployeeShare, i.CompanyShare
        FROM employees e
        JOIN jobs j ON e.JobID = j.JobID
        JOIN insurances i ON e.InsuranceID = i.InsuranceID
        WHERE e.StaffID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

// Update when form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Employee
    $FullName    = $_POST['FullName'];
    $Gender      = $_POST['Gender'];
    $DateOfBirth = $_POST['DateOfBirth'];
    $Email       = $_POST['Email'];
    $PhoneNumber = $_POST['PhoneNumber'];
    $Address     = $_POST['Address'];
    $OfficeID    = (int)$_POST['OfficeID'];
    $DateHired   = $_POST['DateHired'];
    $Status      = $_POST['Status'];

    // Job
    $JobTitle            = $_POST['JobTitle'];
    $Description         = $_POST['Description'];
    $Department          = $_POST['Department'];
    $Salary              = (float)$_POST['Salary'];
    $Bonus               = (float)$_POST['Bonus'];
    $RequiredExperience  = (int)$_POST['RequiredExperience'];
    $RequiredSkills      = $_POST['RequiredSkills'];
    $JobType             = $_POST['JobType'];
    $WorkType            = $_POST['WorkType'];
    $JobLevel            = $_POST['JobLevel'];

    // Insurance
    $ProviderName         = $_POST['ProviderName'];
    $PolicyNumber         = $_POST['PolicyNumber'];
    $TaxBenefit           = (float)$_POST['TaxBenefit'];
    $CoverageAmount       = (float)$_POST['CoverageAmount'];
    $HealthCoverageDetails= $_POST['HealthCoverageDetails'];
    $StartDate            = $_POST['StartDate'];
    $ExpiryDate           = $_POST['ExpiryDate'];
    $EmployeeShare        = (float)$_POST['EmployeeShare'];
    $CompanyShare         = (float)$_POST['CompanyShare'];

    // Update Job
    $stmtJob = $conn->prepare("UPDATE jobs
                               SET Title=?, Description=?, Department=?, Salary=?, Bonus=?, RequiredExperience=?, 
                                   RequiredSkills=?, JobType=?, WorkType=?, JobLevel=?
                               WHERE JobID=?");
    $stmtJob->bind_param("sssddissssi", $JobTitle, $Description, $Department, $Salary, $Bonus, 
                         $RequiredExperience, $RequiredSkills, $JobType, $WorkType, $JobLevel, 
                         $data['JobID']);
    $stmtJob->execute();
    $stmtJob->close();

    // Update Insurance
    $stmtInsurance = $conn->prepare("UPDATE insurances
                                     SET ProviderName=?, PolicyNumber=?, TaxBenefit=?, CoverageAmount=?, 
                                         HealthCoverageDetails=?, StartDate=?, ExpiryDate=?, 
                                         EmployeeShare=?, CompanyShare=?
                                     WHERE InsuranceID=?");
    $stmtInsurance->bind_param("ssddsssddi", $ProviderName, $PolicyNumber, $TaxBenefit, $CoverageAmount,
                               $HealthCoverageDetails, $StartDate, $ExpiryDate, 
                               $EmployeeShare, $CompanyShare, $data['InsuranceID']);
    $stmtInsurance->execute();
    $stmtInsurance->close();

    // Update Employee
    $stmtEmployee = $conn->prepare("UPDATE employees
                                    SET FullName=?, Gender=?, DateOfBirth=?, Email=?, PhoneNumber=?, 
                                        Address=?, OfficeID=?, DateHired=?, Status=?
                                    WHERE StaffID=?");
    $stmtEmployee->bind_param("ssssssissi", $FullName, $Gender, $DateOfBirth, $Email, 
                              $PhoneNumber, $Address, $OfficeID, $DateHired, $Status, $id);
    $stmtEmployee->execute();
    $stmtEmployee->close();

    header("Location: index.php");
    exit();
}
?>
