<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];

    // Basic validation
    if(empty($email) || empty($password) || empty($confirm_password)){
        echo "<script>
            Swal.fire({icon:'error', title:'Error', text:'All fields are required!'});
        </script>";
        exit;
    }

    if($password !== $confirm_password){
        echo "<script>
            Swal.fire({icon:'error', title:'Error', text:'Passwords do not match!'});
        </script>";
        exit;
    }

    // Check if email already exists
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if($stmt->num_rows > 0){
        echo "<script>
            Swal.fire({
                icon: 'warning',
                title: 'Oops!',
                text: 'Email is already registered!',
            });
        </script>";
        exit;
    }

    $stmt->close();

    // ❌ Don't hash the password, store as plain text
    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $password);

    if($stmt->execute()){
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: 'Account created successfully!',
                showConfirmButton: true
            }).then(() => { window.location.href='index.php'; });
        </script>";
    } else {
        echo "<script>
            Swal.fire({icon:'error', title:'Error', text:'Something went wrong!'});
        </script>";
    }

    $stmt->close();
}
$conn->close();
?>
