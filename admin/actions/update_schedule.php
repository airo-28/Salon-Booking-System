<?php
session_start();
include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_schedule'])) {
    $employee_id = intval($_POST['employee_id']);
    $work_date = $conn->real_escape_string($_POST['work_date']);
    $start_time = $conn->real_escape_string($_POST['start_time']);
    $end_time = $conn->real_escape_string($_POST['end_time']);
    $status = $conn->real_escape_string($_POST['status']);
    
    $check_query = "SELECT id FROM employee_schedules 
                   WHERE employee_id = $employee_id AND work_date = '$work_date'";
    $result = $conn->query($check_query);
    
    if ($result->num_rows > 0) {
        $query = "UPDATE employee_schedules SET 
                  start_time = '$start_time', 
                  end_time = '$end_time', 
                  status = '$status' 
                  WHERE employee_id = $employee_id AND work_date = '$work_date'";
    } else {
        $query = "INSERT INTO employee_schedules 
                 (employee_id, work_date, start_time, end_time, status) 
                 VALUES ($employee_id, '$work_date', '$start_time', '$end_time', '$status')";
    }
    
    if ($conn->query($query)) {
        $_SESSION['alert_message'] = "Schedule updated successfully!";
    } else {
        $_SESSION['service_message'] = "Failed to update schedule. Please try again.";
    }
    $conn->close();
    header("Location: ../index.php");
    exit();
}
?>