<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../db_conn.php';

// Verify authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Get current employee ID from session
$employee_id = $_SESSION['user_id'];

// Fetch employee details with additional information
$employee = $conn->query("
    SELECT e.full_name, e.role, e.contact, 
           COUNT(DISTINCT b.id) as total_appointments,
           COUNT(DISTINCT CASE WHEN b.status = 'Approved' AND b.appointment_date >= CURDATE() THEN b.id END) as upcoming_appointments
    FROM employees e
    LEFT JOIN bookings b ON e.id = b.employee_id
    WHERE e.id = $employee_id
    GROUP BY e.id
")->fetch_assoc();

// Handle week navigation
$week_param = isset($_GET['week']) ? $_GET['week'] : null;
$current_week = $week_param ? date('Y-m-d', strtotime('monday this week', strtotime($week_param))) : date('Y-m-d', strtotime('monday this week'));
$end_week = date('Y-m-d', strtotime('sunday this week', strtotime($current_week)));

// Fetch current schedule with additional details
$schedule = $conn->query("
    SELECT 
        work_date,
        DATE_FORMAT(start_time, '%h:%i %p') as formatted_start_time,
        DATE_FORMAT(end_time, '%h:%i %p') as formatted_end_time,
        start_time,
        end_time,
        status,
        (SELECT COUNT(*) FROM bookings 
         WHERE employee_id = $employee_id 
         AND appointment_date = es.work_date
         AND status = 'Approved') as appointment_count
    FROM employee_schedules es
    WHERE employee_id = $employee_id
    AND work_date BETWEEN '$current_week' AND '$end_week'
    ORDER BY work_date, start_time
")->fetch_all(MYSQLI_ASSOC);

// Fetch upcoming appointments for the current week
$appointments = $conn->query("
    SELECT 
        b.id,
        b.customer_name,
        b.service_name,
        b.appointment_date,
        DATE_FORMAT(b.appointment_time, '%h:%i %p') as appointment_time,
        b.status
    FROM bookings b
    WHERE b.employee_id = $employee_id
    AND b.status = 'Approved'
    AND b.appointment_date BETWEEN '$current_week' AND '$end_week'
    ORDER BY b.appointment_date, b.appointment_time
")->fetch_all(MYSQLI_ASSOC);

$pageTitle = "My Schedule";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> - Salon System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .schedule-day {
            border-left: 4px solid #d1bfa7;
            transition: all 0.3s ease;
        }
        .today {
            background-color: rgba(13, 110, 253, 0.1);
            border-left: 4px solid #0d6efd;
        }
        .shift-card {
            transition: all 0.2s ease;
        }
        .shift-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .badge-appointments {
            background-color: #6f42c1;
        }
        .time-indicator {
            position: absolute;
            height: 2px;
            background-color: #dc3545;
            width: 100%;
            z-index: 1;
        }
        .time-indicator::after {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            background-color: #dc3545;
            border-radius: 50%;
            top: -4px;
            left: 0;
        }
        .timeline {
            position: relative;
            height: 24px;
            background: #f8f9fa;
            border-radius: 4px;
            margin-bottom: 10px;
        }
        .shift-bar {
            position: absolute;
            height: 100%;
            background-color: #0d6efd;
            border-radius: 4px;
            z-index: 2;
        }
        .current-time {
            position: absolute;
            height: 100%;
            width: 2px;
            background-color: #dc3545;
            z-index: 3;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-calendar-alt me-2"></i>My Schedule</h1>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-shrink-0">
                                <img src="../assets/default-avatar.jpg" alt="Profile" class="rounded-circle" width="80" height="80">
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="card-title mb-1">
                                    <?= htmlspecialchars($employee['full_name']) ?>
                                    <span class="badge bg-success"><?= htmlspecialchars($employee['status'] ?? 'Active') ?></span>
                                </h5>
                                <p class="text-muted mb-1">
                                    <i class="fas fa-briefcase me-1"></i> <?= htmlspecialchars($employee['role']) ?>
                                </p>
                                <p class="text-muted mb-1">
                                    <i class="fas fa-phone me-1"></i> <?= htmlspecialchars($employee['contact']) ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6">
                                <h3 class="text-primary"><?= $employee['total_appointments'] ?></h3>
                                <p class="text-muted mb-0">Total Appointments</p>
                            </div>
                            <div class="col-6">
                                <h3 class="text-success"><?= $employee['upcoming_appointments'] ?></h3>
                                <p class="text-muted mb-0">Upcoming</p>
                            </div>
                        </div>
                        <hr>
                        <p class="text-center text-muted mb-0">
                            <i class="fas fa-calendar-week me-1"></i> 
                            Week of <?= date('F j', strtotime($current_week)) ?> - <?= date('F j, Y', strtotime($end_week)) ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <?php
            // Generate week days
            $current_date = $current_week;
            while (strtotime($current_date) <= strtotime($end_week)) :
                $day_schedule = array_filter($schedule, function($item) use ($current_date) {
                    return $item['work_date'] == $current_date;
                });
                $day_appointments = array_filter($appointments, function($item) use ($current_date) {
                    return $item['appointment_date'] == $current_date;
                });
                $is_today = date('Y-m-d') == $current_date;
            ?>
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm h-100 shift-card <?= $is_today ? 'today' : '' ?>">
                    <div class="card-header schedule-day">
                        <h5 class="mb-0">
                            <?= date('l', strtotime($current_date)) ?>
                            <small class="text-muted"><?= date('M j', strtotime($current_date)) ?></small>
                            <?php if ($is_today): ?>
                                <span class="badge bg-primary ms-2">Today</span>
                            <?php endif; ?>
                            <?php if (!empty($day_schedule)): ?>
                                <span class="badge bg-info float-end">
                                    <?= count($day_schedule) ?> shift<?= count($day_schedule) > 1 ? 's' : '' ?>
                                </span>
                            <?php endif; ?>
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($day_schedule)): ?>
                            <?php foreach ($day_schedule as $shift): ?>
                                <div class="mb-3 position-relative">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <h6 class="mb-0">
                                            <i class="fas fa-clock text-muted me-2"></i>
                                            <?= $shift['formatted_start_time'] ?> - <?= $shift['formatted_end_time'] ?>
                                        </h6>
                                        <span class="badge bg-<?= 
                                            $shift['status'] == 'Available' ? 'success' : 
                                            ($shift['status'] == 'Booked' ? 'primary' : 'secondary') ?>">
                                            <?= $shift['status'] ?>
                                        </span>
                                    </div>
                                    
                                    <?php if ($is_today && time() >= strtotime($shift['start_time']) && time() <= strtotime($shift['end_time'])): ?>
                                        <div class="time-indicator"></div>
                                    <?php endif; ?>
                                    
                                    <div class="timeline">
                                        <?php
                                        $shift_start = strtotime($shift['start_time']);
                                        $shift_end = strtotime($shift['end_time']);
                                        $shift_duration = $shift_end - $shift_start;
                                        $current_time_pos = (time() - $shift_start) / $shift_duration * 100;
                                        $current_time_pos = max(0, min(100, $current_time_pos));
                                        ?>
                                        <div class="shift-bar" style="width: 100%"></div>
                                        <?php if ($is_today): ?>
                                            <div class="current-time" style="left: <?= $current_time_pos ?>%"></div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <?php if ($shift['appointment_count'] > 0): ?>
                                        <div class="d-flex justify-content-between align-items-center mt-2">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar-check me-1"></i>
                                                <?= $shift['appointment_count'] ?> appointment<?= $shift['appointment_count'] > 1 ? 's' : '' ?>
                                            </small>
                                            <button class="btn btn-sm btn-outline-purple" data-bs-toggle="collapse" 
                                                    data-bs-target="#appointments-<?= $shift['work_date'] ?>-<?= str_replace(':', '', $shift['start_time']) ?>">
                                                View
                                            </button>
                                        </div>
                                        
                                        <div class="collapse mt-2" id="appointments-<?= $shift['work_date'] ?>-<?= str_replace(':', '', $shift['start_time']) ?>">
                                            <div class="list-group">
                                                <?php foreach ($day_appointments as $appt): ?>
                                                    <div class="list-group-item">
                                                        <div class="d-flex justify-content-between">
                                                            <strong><?= htmlspecialchars($appt['customer_name']) ?></strong>
                                                            <span><?= $appt['appointment_time'] ?></span>
                                                        </div>
                                                        <small class="text-muted"><?= htmlspecialchars($appt['service_name']) ?></small>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-muted py-3">
                                <i class="fas fa-calendar-times fa-2x mb-2"></i>
                                <p>No shifts scheduled</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php
                $current_date = date('Y-m-d', strtotime($current_date . ' +1 day'));
            endwhile;
            ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
    // Week navigation
    document.getElementById('currentWeek').addEventListener('click', function() {
        window.location.href = 'my_schedule.php';
    });

    document.getElementById('prevWeek').addEventListener('click', function() {
        const currentWeek = new URLSearchParams(window.location.search).get('week');
        let prevWeek = currentWeek ? 
            new Date(new Date(currentWeek).setDate(new Date(currentWeek).getDate() - 7)) :
            new Date(new Date().setDate(new Date().getDate() - 7));
        
        window.location.href = `my_schedule.php?week=${prevWeek.toISOString().split('T')[0]}`;
    });

    document.getElementById('nextWeek').addEventListener('click', function() {
        const currentWeek = new URLSearchParams(window.location.search).get('week');
        let nextWeek = currentWeek ? 
            new Date(new Date(currentWeek).setDate(new Date(currentWeek).getDate() + 7)) :
            new Date(new Date().setDate(new Date().getDate() + 7));
        
        window.location.href = `my_schedule.php?week=${nextWeek.toISOString().split('T')[0]}`;
    });

    // Handle week parameter
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('week')) {
        document.getElementById('currentWeek').classList.remove('btn-outline-primary');
        document.getElementById('currentWeek').classList.add('btn-outline-secondary');
    }

    // Auto-update current time indicator for today's shifts
    function updateTimeIndicators() {
        const now = new Date();
        const currentHour = now.getHours();
        const currentMinute = now.getMinutes();
        const currentTime = currentHour * 60 + currentMinute;
        
        document.querySelectorAll('.timeline').forEach(timeline => {
            const shiftBar = timeline.querySelector('.shift-bar');
            if (shiftBar) {
                const currentIndicator = timeline.querySelector('.current-time');
                if (currentIndicator) {
                    const shiftStart = shiftBar.dataset.start || '00:00';
                    const shiftEnd = shiftBar.dataset.end || '23:59';
                    
                    const [startHour, startMinute] = shiftStart.split(':').map(Number);
                    const [endHour, endMinute] = shiftEnd.split(':').map(Number);
                    
                    const shiftStartMinutes = startHour * 60 + startMinute;
                    const shiftEndMinutes = endHour * 60 + endMinute;
                    const shiftDuration = shiftEndMinutes - shiftStartMinutes;
                    
                    if (currentTime >= shiftStartMinutes && currentTime <= shiftEndMinutes) {
                        const position = ((currentTime - shiftStartMinutes) / shiftDuration) * 100;
                        currentIndicator.style.left = `${position}%`;
                    }
                }
            }
        });
    }

    // Update every minute
    updateTimeIndicators();
    setInterval(updateTimeIndicators, 60000);
    </script>
</body>
</html>