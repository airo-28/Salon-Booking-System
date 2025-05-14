<?php
session_start();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "Services";
$headerPath = __DIR__ . '/assets/partials/header.php';

if (file_exists($headerPath)) {
    include $headerPath;
} else {
    die('Header file not found!');
}

// Database connection
include 'db_conn.php';

// Fetch services by category
function getServicesByCategory($conn, $category)
{
    $stmt = $conn->prepare("SELECT * FROM services WHERE category = ? ORDER BY name");
    $stmt->bind_param("s", $category);
    $stmt->execute();
    $result = $stmt->get_result();
    $services = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    return $services;
}

// Get services for each category
$hairServices = getServicesByCategory($conn, 'Hair Services');
$nailServices = getServicesByCategory($conn, 'Nail Services');
$massageServices = getServicesByCategory($conn, 'Massage & Body Care');

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?> – Gwen's Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Merriweather:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --primary: #4A148C;
            --secondary: #7B1FA2;
            --accent: #E040FB;
            --gold: #FFD700;
        }

        /* Header Styles */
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
            transition: all 0.3s ease;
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
            background: var(--primary);
            border-color: var(--primary);
            padding: 0.5rem 1.5rem;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: var(--secondary);
            border-color: var(--secondary);
            transform: translateY(-2px);
        }

        @media (max-width: 991px) {
            .navbar-collapse {
                background: rgba(255, 255, 255, 0.98);
                padding: 1rem;
                margin-top: 1rem;
                border-radius: 10px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .nav-item {
                margin: 0.5rem 0;
            }
        }

        body {
            font-family: 'Lato', sans-serif;
            background: #fafafa;
        }

        .highlight {
            color: var(--gold);
            font-style: italic;
        }

        .emphasize {
            color: var(--accent);
            font-weight: 700;
        }

        .service-hero {
            height: 60vh;
            min-height: 500px;
            background: linear-gradient(45deg, rgba(74, 20, 140, 0.9), rgba(123, 31, 162, 0.9)),
                url('assets/images/services/hero-bg.jpg') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .service-hero::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.1));
        }

        .hero-content {
            z-index: 2;
            text-align: center;
            color: #fff;
            max-width: 800px;
            padding: 2rem;
        }

        .elegant-heading {
            font-family: 'Merriweather', serif;
            font-weight: 400;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.1);
        }

        .service-card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s;
            position: relative;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-card img {
            height: 400px;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .service-card:hover img {
            transform: scale(1.05);
        }

        .card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 2rem;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
            color: #fff;
        }

        .price-badge {
            position: absolute;
            right: 20px;
            background: var(--gold);
            color: var(--primary);
            padding: 4px 10px;
            border-radius: 30px;
            font-weight: 700;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .btn-premium {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: #fff !important;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            border: 2px solid var(--gold);
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .modal-service-card {
            border: 2px solid var(--gold);
            border-radius: 15px;
            padding: 1rem;
            position: relative;
            transition: all 0.3s;
            margin-bottom: 1.5rem;
        }

        .modal-service-card img {
            width: 100%;
            height: 250px;
            /* Adjust height as needed */
            object-fit: cover;
            border-radius: 10px;
            display: block;
            margin-bottom: 1rem;
        }

        .modal-service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .modal.fade .modal-dialog {
            transition: transform 0.3s ease-out;
            transform: translate(0, -50px);
        }

        .modal.show .modal-dialog {
            transform: none;
        }

        [aos] {
            transition-duration: 800ms;
            will-change: transform, opacity;
        }

        .service-card,
        .modal-service-card {
            transform: translateZ(0);
            backface-visibility: hidden;
        }

        .default-service-img {
            background-color: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
            font-size: 1.5rem;
        }
    </style>
</head>

<body>
    <main>
        <section class="service-hero">
            <div class="hero-content" data-aos="fade-up">
                <h1 class="elegant-heading display-3 mb-4">Our <span class="highlight">Signature Services</span></h1>
                <p class="lead fs-3">Experience beauty crafted with <span class="emphasize">precision</span> and <span
                        class="emphasize">artistry</span></p>
            </div>
        </section>

        <section id="hairServices" class="py-5">
            <div class="container py-5">
                <div class="text-center mb-5" data-aos="fade-down">
                    <h2 class="elegant-heading display-5 mb-3">Hair <span class="highlight">Services</span>
                    </h2>
                    <p class="lead text-muted">Transformative looks with <span class="emphasize">master
                            craftsmanship</span></p>
                </div>

                <div class="row g-4">
                    <?php foreach (array_slice($hairServices, 0, 3) as $i => $service): ?>
                        <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="<?= $i * 100 ?>">
                            <div class="service-card h-100">
                                <div class="position-relative">
                                    <?php if (!empty($service['image'])): ?>
                                        <img src="employee/uploads/services/<?= htmlspecialchars($service['image']) ?>"
                                            class="card-img-top" alt="<?= htmlspecialchars($service['name']) ?>">
                                    <?php else: ?>
                                        <div class="card-img-top default-service-img" style="height: 400px;">
                                            <i class="fas fa-cut"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="price-badge">₱<?= number_format($service['price'], 2) ?></div>
                                </div>
                                <div class="card-overlay">
                                    <h3 class="elegant-heading mb-2"><?= htmlspecialchars($service['name']) ?></h3>
                                    <p class="mb-0"><?= htmlspecialchars($service['description']) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($hairServices) > 3): ?>
                    <div class="text-center mt-5" data-aos="fade-up">
                        <button class="btn-premium" data-bs-toggle="modal" data-bs-target="#hairstyleModal">
                            Explore All <i class="fas fa-chevron-right ms-2"></i>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="nailServices" class="py-5 bg-light">
            <div class="container py-5">
                <div class="text-center mb-5" data-aos="fade-down">
                    <h2 class="elegant-heading display-5 mb-3">Nail<span class="highlight">Services</span></h2>
                    <p class="lead text-muted">Experience <span class="emphasize">flawless smoothness</span> that lasts
                    </p>
                </div>

                <div class="row g-4">
                    <?php foreach (array_slice($nailServices, 0, 3) as $i => $service): ?>
                        <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="<?= $i * 100 ?>">
                            <div class="service-card h-100">
                                <div class="position-relative">
                                    <?php if (!empty($service['image'])): ?>
                                        <img src="employee/uploads/services/<?= htmlspecialchars($service['image']) ?>"
                                            class="card-img-top" alt="<?= htmlspecialchars($service['name']) ?>">
                                    <?php else: ?>
                                        <div class="card-img-top default-service-img" style="height: 400px;">
                                            <i class="fas fa-spa"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="price-badge">₱<?= number_format($service['price'], 2) ?></div>
                                </div>
                                <div class="card-overlay">
                                    <h3 class="elegant-heading mb-2"><?= htmlspecialchars($service['name']) ?></h3>
                                    <p class="mb-0"><?= htmlspecialchars($service['description']) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($nailServices) > 3): ?>
                    <div class="text-center mt-5" data-aos="fade-up">
                        <button class="btn-premium" data-bs-toggle="modal" data-bs-target="#waxingModal">
                            Explore All <i class="fas fa-chevron-right ms-2"></i>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section id="massageServices" class="py-5">
            <div class="container py-5">
                <div class="text-center mb-5" data-aos="fade-down">
                    <h2 class="elegant-heading display-5 mb-3">Massage &<span class="highlight">Body Care</span> Therapy
                    </h2>
                    <p class="lead text-muted">Reveal your <span class="emphasize">natural radiance</span></p>
                </div>

                <div class="row g-4">
                    <?php foreach (array_slice($massageServices, 0, 3) as $i => $service): ?>
                        <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="<?= $i * 100 ?>">
                            <div class="service-card h-100">
                                <div class="position-relative">
                                    <?php if (!empty($service['image'])): ?>
                                        <img src="employee/uploads/services/<?= htmlspecialchars($service['image']) ?>"
                                            class="card-img-top" alt="<?= htmlspecialchars($service['name']) ?>">
                                    <?php else: ?>
                                        <div class="card-img-top default-service-img" style="height: 400px;">
                                            <i class="fas fa-leaf"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="price-badge">₱<?= number_format($service['price'], 2) ?></div>
                                </div>
                                <div class="card-overlay">
                                    <h3 class="elegant-heading mb-2"><?= htmlspecialchars($service['name']) ?></h3>
                                    <p class="mb-0"><?= htmlspecialchars($service['description']) ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (count($massageServices) > 3): ?>
                    <div class="text-center mt-5" data-aos="fade-up">
                        <button class="btn-premium" data-bs-toggle="modal" data-bs-target="#skincareModal">
                            Explore All <i class="fas fa-chevron-right ms-2"></i>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- Modals for full service listings -->
        <div class="modal fade" id="hairstyleModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="elegant-heading">Complete Hair Services</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row row-cols-1 row-cols-md-2 g-4">
                            <?php foreach ($hairServices as $service): ?>
                                <div class="col">
                                    <div class="modal-service-card p-3 h-100">
                                        <div class="row g-3 align-items-center">
                                            <div class="col-md-4">
                                                <?php if (!empty($service['image'])): ?>
                                                    <img src="employee/uploads/services/<?= htmlspecialchars($service['image']) ?>"
                                                        class="img-fluid rounded"
                                                        alt="<?= htmlspecialchars($service['name']) ?>">
                                                <?php else: ?>
                                                    <div class="img-fluid rounded default-service-img"
                                                        style="height: 150px; width: 100%;">
                                                        <i class="fas fa-cut"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class="elegant-heading"><?= htmlspecialchars($service['name']) ?></h4>
                                                <p class="text-muted mb-2"><?= htmlspecialchars($service['description']) ?>
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span
                                                        class="price-badge">₱<?= number_format($service['price'], 2) ?></span>
                                                    <a href="booking.php?service=<?= urlencode($service['name']) ?>&price=<?= urlencode($service['price']) ?>"
                                                        class="btn-premium btn-sm">
                                                        Book Now
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="waxingModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="elegant-heading">Complete Nail Services</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row row-cols-1 row-cols-md-2 g-4">
                            <?php foreach ($nailServices as $service): ?>
                                <div class="col">
                                    <div class="modal-service-card p-3 h-100">
                                        <div class="row g-3 align-items-center">
                                            <div class="col-md-4">
                                                <?php if (!empty($service['image'])): ?>
                                                    <img src="employee/uploads/services/<?= htmlspecialchars($service['image']) ?>"
                                                        class="img-fluid rounded"
                                                        alt="<?= htmlspecialchars($service['name']) ?>">
                                                <?php else: ?>
                                                    <div class="img-fluid rounded default-service-img"
                                                        style="height: 150px; width: 100%;">
                                                        <i class="fas fa-spa"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class="elegant-heading"><?= htmlspecialchars($service['name']) ?></h4>
                                                <p class="text-muted mb-2"><?= htmlspecialchars($service['description']) ?>
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span
                                                        class="price-badge">₱<?= number_format($service['price'], 2) ?></span>
                                                    <a href="booking.php?service=<?= urlencode($service['name']) ?>&price=<?= urlencode($service['price']) ?>"
                                                        class="btn-premium btn-sm">
                                                        Book Now
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="skincareModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="elegant-heading">Complete Massage and Body Care Services</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row row-cols-1 row-cols-md-2 g-4">
                            <?php foreach ($massageServices as $service): ?>
                                <div class="col">
                                    <div class="modal-service-card p-3 h-100">
                                        <div class="row g-3 align-items-center">
                                            <div class="col-md-4">
                                                <?php if (!empty($service['image'])): ?>
                                                    <img src="employee/uploads/services/<?= htmlspecialchars($service['image']) ?>"
                                                        class="img-fluid rounded"
                                                        alt="<?= htmlspecialchars($service['name']) ?>">
                                                <?php else: ?>
                                                    <div class="img-fluid rounded default-service-img"
                                                        style="height: 150px; width: 100%;">
                                                        <i class="fas fa-leaf"></i>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class="elegant-heading"><?= htmlspecialchars($service['name']) ?></h4>
                                                <p class="text-muted mb-2"><?= htmlspecialchars($service['description']) ?>
                                                </p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span
                                                        class="price-badge">₱<?= number_format($service['price'], 2) ?></span>
                                                    <a href="booking.php?service=<?= urlencode($service['name']) ?>&price=<?= urlencode($service['price']) ?>"
                                                        class="btn-premium btn-sm">
                                                        Book Now
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <?php include __DIR__ . '/assets/partials/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            AOS.init({
                duration: 800,
                once: false,
                offset: 120,
                debounceDelay: 50,
                throttleDelay: 99,
                mirror: true,
                easing: 'ease-out-quad'
            });
            window.addEventListener('load', function () {
                AOS.refreshHard();
            });

            let lastScroll = 0;
            window.addEventListener('scroll', function () {
                const currentScroll = window.pageYOffset;
                if (Math.abs(currentScroll - lastScroll) > 50) {
                    AOS.refresh();
                    lastScroll = currentScroll;
                }
            });
        });
    </script>
    <script>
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