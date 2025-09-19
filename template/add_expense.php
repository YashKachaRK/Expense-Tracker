<?php
session_start();
include "db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_id  = $_SESSION['user_id'];
    $amount   = $_POST['amount'];
    $category = $_POST['category'];
    $notes    = $_POST['notes'];
    $date     = $_POST['date'];

    // Insert expense into database
    $stmt = $conn->prepare("INSERT INTO expenses (user_id, amount, category, notes, expense_date) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("idsss", $user_id, $amount, $category, $notes, $date);

    if ($stmt->execute()) {
        echo "<script>alert('✅ Expense added successfully'); window.location.href='expense.php';</script>";
    } else {
        echo "<script>alert('❌ Error: ".$conn->error."'); window.history.back();</script>";
    }

    $stmt->close();
}
$conn->close();
?>
