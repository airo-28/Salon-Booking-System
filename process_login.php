<?php
session_start();
include 'db_conn.php'; // update path if needed

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if (empty($username) || empty($password)) {
        header("Location: login.php?error=emptyfields");
        exit();
    }

    // === Try Admins Table ===
    $stmt = $conn->prepare("SELECT id, username, password, full_name FROM admins WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $adminResult = $stmt->get_result();

    if ($adminResult && $adminResult->num_rows === 1) {
        $admin = $adminResult->fetch_assoc();

        if ($password === $admin['password']) {
            $_SESSION['user_id'] = $admin['id'];
            $_SESSION['username'] = $admin['username'];
            $_SESSION['full_name'] = $admin['full_name'];
            $_SESSION['role'] = 'admin';

            header("Location: admin/dashboard.php");
            exit();
        } else {
            header("Location: login.php?error=invalidpassword");
            exit();
        }
    }
    $stmt->close();

    // === Try Employees Table ===
    $stmt = $conn->prepare("SELECT id, username, password, full_name, role FROM employees WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $empResult = $stmt->get_result();

    if ($empResult && $empResult->num_rows === 1) {
        $employee = $empResult->fetch_assoc();

        if ($password === $employee['password']) {
            $_SESSION['user_id'] = $employee['id'];
            $_SESSION['username'] = $employee['username'];
            $_SESSION['full_name'] = $employee['full_name'];
            $_SESSION['role'] = strtolower($employee['role']); // e.g., 'employee'

            header("Location: admin/dashboard.php");
            exit();
        } else {
            header("Location: login.php?error=invalidpassword");
            exit();
        }
    }

    $stmt->close();
    $conn->close();

    // === No Matching User Found ===
    header("Location: login.php?error=nouser");
    exit();
} else {
    header("Location: login.php");
    exit();
}
?>
