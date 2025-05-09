<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "Booking";
$headerPath = __DIR__ . '/assets/partials/header.php';

// Get selected service details
$serviceName = htmlspecialchars($_GET['service'] ?? 'Selected Service');
$servicePrice = htmlspecialchars($_GET['price'] ?? '₱0.00');

if (file_exists($headerPath)) {
    include $headerPath;
} else {
    die('Header file not found!');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> – Gwen's Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Merriweather:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Merriweather:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>




    <style>
        :root {
            --primary: #4A148C;
            --secondary: #7B1FA2;
            --accent: #E040FB;
            --gold: #FFD700;
        }

        /* Add this under your existing :root variables */
        .navbar {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-family: 'Great Vibes', cursive;
            font-size: 2.5rem;
            color: var(--primary) !important;
            letter-spacing: 2px;
        }

        .nav-link {
            color: var(--primary) !important;
            font-weight: 500;
            position: relative;
            margin: 0 1rem !important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .btn-primary {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Mobile Menu */
        @media (max-width: 991px) {
            .navbar-collapse {
                background: rgba(255, 255, 255, 0.98);
                padding: 1rem;
                margin-top: 1rem;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }
        }

        .booking-hero {
            background: linear-gradient(45deg, rgba(74, 20, 140, 0.9), rgba(123, 31, 162, 0.9));
            padding: 120px 0 80px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .booking-hero::after {
            content: '';
            position: absolute;
            bottom: -50px;
            left: 0;
            width: 100%;
            height: 100px;
            background: url('assets/images/ornament.png') repeat-x;
            opacity: 0.15;
        }

        .booking-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
            padding: 2.5rem;
            backdrop-filter: blur(10px);
            margin-top: -80px;
            position: relative;
            z-index: 2;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            padding: 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(74, 20, 140, 0.1);
        }

        .form-floating>label {
            padding: 0.8rem 1rem;
            color: #666;
        }

        .price-display {
            font-size: 2rem;
            color: var(--gold);
            font-family: 'Merriweather', serif;
            font-weight: 700;
            letter-spacing: 1px;
        }

        .elegant-heading {
            font-family: 'Merriweather', serif;
            font-weight: 400;
            letter-spacing: 0.5px;
        }

        .diamond-divider {
            margin: 1.5rem auto;
            width: 100px;
            height: 3px;
            background: var(--gold);
            position: relative;
        }

        .diamond-divider::before,
        .diamond-divider::after {
            content: '';
            position: absolute;
            width: 10px;
            height: 10px;
            background: var(--gold);
            top: -4px;
        }

        .diamond-divider::before {
            left: -15px;
        }

        .diamond-divider::after {
            right: -15px;
        }

        .time-select {
            position: relative;
        }

        .time-select::after {
            content: "\f078";
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            position: absolute;
            right: 1.5rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary);
            pointer-events: none;
        }
    </style>
</head>

<body>
    <main>
        <!-- Booking Hero Section -->
        <section class="booking-hero">
            <div class="container text-center" data-aos="fade-up">
                <h1 class="elegant-heading display-3 mb-3">Reserve Your<br><span class="highlight">Beauty
                        Experience</span></h1>
                <div class="diamond-divider"></div>
            </div>
        </section>

        <!-- Booking Form -->
        <section class="py-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="booking-card" data-aos="zoom-in">
                            <div class="text-center mb-5">
                                <h3 class="elegant-heading mb-2"><?php echo $serviceName; ?></h3>
                                <div class="price-display"><?php echo $servicePrice; ?></div>
                            </div>

                            <form action="process_booking.php" method="POST">
                                <input type="hidden" name="service_name" value="<?php echo $serviceName; ?>">
                                <input type="hidden" name="service_price" value="<?php echo $servicePrice; ?>">

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="text" class="form-control" id="name" name="name" required>
                                            <label for="name">Full Name</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="email" class="form-control" id="email" name="email" required>
                                            <label for="email">Email Address</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="tel" class="form-control" id="phone" name="phone" required>
                                            <label for="phone">Phone Number</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating">
                                            <input type="date" class="form-control" id="date" name="date" required>
                                            <label for="date">Appointment Date</label>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="form-floating time-select">
                                            <select class="form-select" id="time" name="time" required>
                                                <option value="">Select Time</option>
                                                <?php
                                                $start = strtotime('09:00');
                                                $end = strtotime('18:00');
                                                $interval = 30 * 60;

                                                for ($i = $start; $i <= $end; $i += $interval) {
                                                    echo '<option value="' . date('H:i', $i) . '">' . date('h:i A', $i) . '</option>';
                                                }
                                                ?>
                                            </select>
                                            <label for="time">Preferred Time</label>
                                        </div>
                                    </div>

                                    <div class="col-12 text-center mt-4">
                                        <button type="submit" class="btn-premium btn-lg px-5 py-3">
                                            <i class="fas fa-calendar-check me-2"></i>Confirm Reservation
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <div class="modal fade" id="bookingSuccessModal" tabindex="-1" aria-labelledby="successLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content text-center">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title w-100" id="successLabel">Booking Confirmed</h5>
            </div>
            <div class="modal-body">
                <i class="bi bi-check-circle-fill text-success fs-1"></i>
                <p class="mt-3">Thank you for booking <strong><?php echo htmlspecialchars($_GET['service'] ?? '') ?></strong>!</p>
                <p>Total: ₱<?php echo htmlspecialchars($_GET['price'] ?? '') ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success w-100" data-bs-dismiss="modal">OK</button>
            </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/assets/partials/footer.php'; ?>

    <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
        <script>
        window.addEventListener('load', function () {
            var successModal = new bootstrap.Modal(document.getElementById('bookingSuccessModal'));
            successModal.show();
        });
        </script>
    <?php endif; ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            easing: 'ease-out-quad'
        });

        // Set minimum date to today
        const dateField = document.getElementById('date');
        const today = new Date().toISOString().split('T')[0];
        dateField.min = today;

        // Header Scroll Effect
        window.addEventListener('scroll', function () {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
            } else {
                navbar.style.boxShadow = '0 2px 15px rgba(0, 0, 0, 0.1)';
            }
        });
    </script>
</body>

</html>