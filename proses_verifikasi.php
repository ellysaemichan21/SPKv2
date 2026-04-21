<?php
// proses_verifikasi.php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $npm = $_POST['npm'];
    $input_pin = $_POST['p1'].$_POST['p2'].$_POST['p3'].$_POST['p4'].$_POST['p5'].$_POST['p6'];

    // 1. Check if the session exists
    if (isset($_SESSION['temp_pin'])) {
        
        // 2. Compare the input to the session PIN
        if ($input_pin === $_SESSION['temp_pin']) {
            
            // SUCCESS!
            $_SESSION['voter_npm'] = $npm;
            $_SESSION['status'] = 'authenticated';
            
            // Optional: Clear the temp pin now that it's used
            unset($_SESSION['temp_pin']);

            header("Location: ballot.php");
            exit();
        } else {
            // WRONG PIN
            header("Location: verify.php?npm=$npm&status=wrong");
            exit();
        }
    } else {
        // Session expired or bypassed the register page
        header("Location: login.php?error=expired");
        exit();
    }
}