<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pageTitle = "View Sales";
include '../db_conn.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

// Fetch sales data for the last 7 days
$dailySales = $conn->query("
    SELECT 
        DATE(report_date) as day,
        SUM(revenue) as total
    FROM service_reports
    WHERE report_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(report_date)
    ORDER BY day ASC
")->fetch_all(MYSQLI_ASSOC);

// Fetch top 5 services by revenue
$topServices = $conn->query("
    SELECT 
        service_name,
        SUM(revenue) as total
    FROM service_reports
    GROUP BY service_name
    ORDER BY total DESC
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);

// Fetch monthly sales for the year
$monthlySales = $conn->query("
    SELECT 
        DATE_FORMAT(report_date, '%Y-%m') as month,
        SUM(revenue) as total
    FROM service_reports
    WHERE YEAR(report_date) = YEAR(CURDATE())
    GROUP BY DATE_FORMAT(report_date, '%Y-%m')
    ORDER BY month ASC
")->fetch_all(MYSQLI_ASSOC);
?>

  <?php if (isset($_SESSION['alert_message'])): ?>
    <script>
    alert("<?= $_SESSION['alert_message'] ?>");
    </script>
    <?php 
    unset($_SESSION['alert_message']); 
    endif; 
    ?>

<div class="main-wrapper" style="margin-top: -650px;">
    <div class="main-content p-4">
        <h1 class="mb-4"><i class="fas fa-chart-line me-2"></i>Sales Overview</h1>

        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="text-muted">Today's Revenue</h5>
                        <h2 class="text-primary">
                            ₱<?= number_format($conn->query("
                                SELECT SUM(revenue) FROM service_reports 
                                WHERE DATE(report_date) = CURDATE()
                            ")->fetch_row()[0] ?? 0, 2) ?>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="text-muted">This Month</h5>
                        <h2 class="text-success">
                            ₱<?= number_format($conn->query("
                                SELECT SUM(revenue) FROM service_reports 
                                WHERE MONTH(report_date) = MONTH(CURDATE()) 
                                AND YEAR(report_date) = YEAR(CURDATE())
                            ")->fetch_row()[0] ?? 0, 2) ?>
                        </h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="text-muted">This Year</h5>
                        <h2 class="text-info">
                            ₱<?= number_format($conn->query("
                                SELECT SUM(revenue) FROM service_reports 
                                WHERE YEAR(report_date) = YEAR(CURDATE())
                            ")->fetch_row()[0] ?? 0, 2) ?>
                        </h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Weekly Sales</h5>
                        <canvas id="dailySalesChart" style="height: 300px;"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Top Services</h5>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Service</th>
                                        <th class="text-end">Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topServices as $service): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($service['service_name']) ?></td>
                                        <td class="text-end">₱<?= number_format($service['total'], 2) ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="card-title">Monthly Sales (<?= date('Y') ?>)</h5>
                <canvas id="monthlySalesChart" style="height: 300px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Include Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Daily Sales Chart
const dailyCtx = document.getElementById('dailySalesChart').getContext('2d');
new Chart(dailyCtx, {
    type: 'bar',
    data: {
        labels: [<?= implode(',', array_map(function($day) { 
            return "'" . date('D, M j', strtotime($day['day'])) . "'"; 
        }, $dailySales)) ?>],
        datasets: [{
            label: 'Daily Revenue',
            data: [<?= implode(',', array_column($dailySales, 'total')) ?>],
            backgroundColor: 'rgba(54, 162, 235, 0.7)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return '₱' + context.raw.toLocaleString();
                    }
                }
            }
        }
    }
});

// Monthly Sales Chart
const monthlyCtx = document.getElementById('monthlySalesChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: [<?= implode(',', array_map(function($month) { 
            return "'" . date('M', strtotime($month['month'] . '-01')) . "'"; 
        }, $monthlySales)) ?>],
        datasets: [{
            label: 'Monthly Revenue',
            data: [<?= implode(',', array_column($monthlySales, 'total')) ?>],
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderColor: 'rgba(75, 192, 192, 1)',
            borderWidth: 2,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '₱' + value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return '₱' + context.raw.toLocaleString();
                    }
                }
            }
        }
    }
});
</script>

<?php include 'includes/footer.php'; ?>