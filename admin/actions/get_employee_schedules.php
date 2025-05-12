<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['employee_id'])) {
    $employee_id = intval($_GET['employee_id']);
    
    $query = "SELECT * FROM employee_schedules 
              WHERE employee_id = $employee_id 
              ORDER BY work_date DESC";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $day = date('l', strtotime($row['work_date']));
            $status_class = $row['status'] === 'Available' ? 'text-success' : 
                          ($row['status'] === 'Unavailable' ? 'text-danger' : 'text-warning');
            
            echo "<tr>
                    <td>{$row['work_date']}</td>
                    <td>$day</td>
                    <td>{$row['start_time']}</td>
                    <td>{$row['end_time']}</td>
                    <td class='$status_class'>{$row['status']}</td>
                    <td>
                        <button class='btn btn-sm btn-outline-danger delete-schedule' 
                                data-id='{$row['id']}'>
                            <i class='fas fa-trash'></i>
                        </button>
                    </td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='6' class='text-center'>No schedules found</td></tr>";
    }
}

$conn->close();
?>