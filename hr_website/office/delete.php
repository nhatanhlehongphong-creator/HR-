<?php
include('../includes/db.php');

$id = $_GET['id'] ?? null;
if ($id) {
    // Xóa tất cả employee liên quan trước
    $stmtEmp = $conn->prepare("DELETE FROM Employee WHERE OfficeID = ?");
    $stmtEmp->bind_param("i", $id);
    $stmtEmp->execute();
    $stmtEmp->close();
    $stmt = $conn->prepare("DELETE FROM Office WHERE OfficeID = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: index.php");
exit;
?>