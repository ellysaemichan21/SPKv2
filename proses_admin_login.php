<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // DEBUG: Uncomment the lines below if you want to see what is being sent
    // echo "Input User: " . $user . "<br>";
    // echo "Input Pass: " . $pass . "<br>";

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
    $stmt->execute([$user]);
    $admin = $stmt->fetch();

    if ($admin) {
        // Step 1: User found, now check password
        if (password_verify($pass, $admin['password'])) {
            // SUCCESS
            $_SESSION['admin_active'] = true;
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['nama_lengkap'];
            $_SESSION['admin_role'] = $admin['role'];

            header("Location: admin_dashboard.php");
            exit();
        } else {
            // FAIL: Password mismatch
            header("Location: admin_login.php?error=wrong_password");
            exit();
        }
    } else {
        // FAIL: Username not found
        header("Location: admin_login.php?error=user_not_found");
        exit();
    }
}