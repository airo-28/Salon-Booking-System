<?php
session_start();
include 'db_conn.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        // Check admins table
        $stmt = $conn->prepare("SELECT id, username, password, full_name, role FROM admins WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if ($password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['is_admin'] = true;
                header("Location: admin/index.php");
                exit();
            }
        }
        
        // Check employees table if admin login failed
        $stmt = $conn->prepare("SELECT id, username, password, full_name, role FROM employees WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if ($password === $user['password']) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['full_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['is_employee'] = true;
                header("Location: employee/index.php");
                exit();
            }
        }
        
        // If both checks fail
        header("Location: login.php?error=1");
        exit();
        
    } finally {
        // Close statements but not the connection
        if (isset($stmt)) {
            $stmt->close();
        }
    }
}
?>