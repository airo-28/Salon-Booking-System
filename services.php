<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$pageTitle = "Services";
$headerPath = __DIR__ . '/assets/partials/header.php';

if (file_exists($headerPath)) {
    include $headerPath;
} else {
    die('Header file not found!');
}

// Service Data
$hairstyles = [
<<<<<<< Updated upstream
    ['img' => 'buhok1.png', 'title' => 'Premium Coloring', 'price' => '₱2,500', 'desc' => 'Expert color transformation'],
    ['img' => 'buhok2.png', 'title' => 'Bridal Styling', 'price' => '₱5,000', 'desc' => 'Complete bridal package'],
    ['img' => 'buhok3.png', 'title' => "Men's Grooming", 'price' => '₱800', 'desc' => 'Modern barbering'],
    ['img' => 'buhok4.png', 'title' => 'Keratin Treatment', 'price' => '₱4,500', 'desc' => 'Smoothing therapy'],
    ['img' => 'buhok5.png', 'title' => 'Hair Extensions', 'price' => '₱7,000', 'desc' => 'Premium installations'],
    ['img' => 'buhok6.png', 'title' => 'Root Touch-Up', 'price' => '₱1,200', 'desc' => 'Color maintenance'],
];

$waxing = [
    ['img' => 'waxing1.png', 'title' => 'Full Body Wax', 'price' => '₱2,800', 'desc' => 'Complete hair removal'],
    ['img' => 'waxing2.png', 'title' => 'Brazilian Wax', 'price' => '₱1,500', 'desc' => 'Professional service'],
    ['img' => 'waxing3.png', 'title' => 'Facial Waxing', 'price' => '₱800', 'desc' => 'Precision shaping'],
    ['img' => 'waxing4.png', 'title' => 'Underarm Wax', 'price' => '₱600', 'desc' => 'Quick & smooth'],
    ['img' => 'waxing5.png', 'title' => "Men's Back Wax", 'price' => '₱1,200', 'desc' => 'Male grooming'],
    ['img' => 'waxing6.png', 'title' => 'Leg Wax Package', 'price' => '₱1,800', 'desc' => 'Full leg treatment'],
=======
    ['img' => 'color.png', 'title' => 'Premium Coloring', 'price' => '₱2,500', 'desc' => 'Expert color transformation'],
    ['img' => 'bridal.png', 'title' => 'Bridal Styling', 'price' => '₱5,000', 'desc' => 'Complete bridal package'],
    ['img' => 'mens.png', 'title' => "Men's Grooming", 'price' => '₱800', 'desc' => 'Modern barbering'],
    ['img' => 'keratin.png', 'title' => 'Keratin Treatment', 'price' => '₱4,500', 'desc' => 'Smoothing therapy'],
    ['img' => 'extension.png', 'title' => 'Hair Extensions', 'price' => '₱7,000', 'desc' => 'Premium installations'],
    ['img' => 'root.png', 'title' => 'Root Touch-Up', 'price' => '₱1,200', 'desc' => 'Color maintenance'],
];

$waxing = [
    ['img' => 'full.png', 'title' => 'Full Body Wax', 'price' => '₱2,800', 'desc' => 'Complete hair removal'],
    ['img' => 'brazilian.png', 'title' => 'Brazilian Wax', 'price' => '₱1,500', 'desc' => 'Professional service'],
    ['img' => 'facial.png', 'title' => 'Facial Waxing', 'price' => '₱800', 'desc' => 'Precision shaping'],
    ['img' => 'underarm.png', 'title' => 'Underarm Wax', 'price' => '₱600', 'desc' => 'Quick & smooth'],
    ['img' => 'back.png', 'title' => "Men's Back Wax", 'price' => '₱1,200', 'desc' => 'Male grooming'],
    ['img' => 'leg.png', 'title' => 'Leg Wax Package', 'price' => '₱1,800', 'desc' => 'Full leg treatment'],
>>>>>>> Stashed changes
];

$skincare = [
    ['img' => 'skincare1.png', 'title' => 'Luxury Facial', 'price' => '₱2,500', 'desc' => 'Anti-aging treatment'],
    ['img' => 'skincare2.png', 'title' => 'Acne Solution', 'price' => '₱1,800', 'desc' => 'Professional care'],
    ['img' => 'skincare3.png', 'title' => 'Chemical Peel', 'price' => '₱3,000', 'desc' => 'Skin renewal'],
    ['img' => 'skincare4.png', 'title' => 'Microdermabrasion', 'price' => '₱2,200', 'desc' => 'Exfoliation therapy'],
    ['img' => 'skincare5.png', 'title' => 'LED Therapy', 'price' => '₱1,500', 'desc' => 'Collagen boost'],
    ['img' => 'skincare6.png', 'title' => 'Bridal Glow', 'price' => '₱5,000', 'desc' => 'Pre-wedding package'],
];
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

        /* Mobile Menu Adjustments */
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
            top: 20px;
            right: 20px;
            background: var(--gold);
            color: var(--primary);
            padding: 8px 20px;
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

        .modal-image-container {
            height: 100%;
            width: 100%;
            overflow: hidden;
            border-radius: 12px;
            position: relative;
        }

        /* Add this to your existing CSS */
        .modal-service-card img {
            height: 250px;
            /* Fixed height */
            width: 100%;
            object-fit: cover;
            border-radius: 12px;
        }

        .modal-service-card .col-md-4 {
            height: 250px;
            /* Match image height */
            overflow: hidden;
        }
    </style>
</head>

<body>
    <main>
        <!-- Hero Section -->
        <section class="service-hero">
            <div class="hero-content" data-aos="fade-up">
                <h1 class="elegant-heading display-3 mb-4">Our <span class="highlight">Signature Services</span></h1>
                <p class="lead fs-3">Experience beauty crafted with <span class="emphasize">precision</span> and <span
                        class="emphasize">artistry</span></p>
            </div>
        </section>

        <!-- Hairstyling Section -->
        <section id="hairstyling" class="py-5">
            <div class="container py-5">
                <div class="text-center mb-5" data-aos="fade-down">
                    <h2 class="elegant-heading display-5 mb-3">Hairstyling <span class="highlight">Excellence</span>
                    </h2>
                    <p class="lead text-muted">Transformative looks with <span class="emphasize">master
                            craftsmanship</span></p>
                </div>

                <div class="row g-4">
                    <?php foreach (array_slice($hairstyles, 0, 3) as $i => $s): ?>
                        <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="<?= $i * 100 ?>">
                            <div class="service-card h-100">
                                <div class="position-relative">
                                    <img src="assets/images/services/<?= $s['img'] ?>" class="card-img-top"
                                        alt="<?= $s['title'] ?>">
                                    <div class="price-badge"><?= $s['price'] ?></div>
                                </div>
                                <div class="card-overlay">
                                    <h3 class="elegant-heading mb-2"><?= $s['title'] ?></h3>
                                    <p class="mb-0"><?= $s['desc'] ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-5" data-aos="fade-up">
                    <button class="btn-premium" data-bs-toggle="modal" data-bs-target="#hairstyleModal">
                        Explore All <i class="fas fa-chevron-right ms-2"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- Waxing Section -->
        <section id="waxing" class="py-5 bg-light">
            <div class="container py-5">
                <div class="text-center mb-5" data-aos="fade-down">
                    <h2 class="elegant-heading display-5 mb-3">Silk<span class="highlight">Skin</span> Waxing</h2>
                    <p class="lead text-muted">Experience <span class="emphasize">flawless smoothness</span> that lasts
                    </p>
                </div>

                <div class="row g-4">
                    <?php foreach (array_slice($waxing, 0, 3) as $i => $s): ?>
                        <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="<?= $i * 100 ?>">
                            <div class="service-card h-100">
                                <div class="position-relative">
                                    <img src="assets/images/services/<?= $s['img'] ?>" class="card-img-top"
                                        alt="<?= $s['title'] ?>">
                                    <div class="price-badge"><?= $s['price'] ?></div>
                                </div>
                                <div class="card-overlay">
                                    <h3 class="elegant-heading mb-2"><?= $s['title'] ?></h3>
                                    <p class="mb-0"><?= $s['desc'] ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-5" data-aos="fade-up">
                    <button class="btn-premium" data-bs-toggle="modal" data-bs-target="#waxingModal">
                        Explore All <i class="fas fa-chevron-right ms-2"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- Skincare Section -->
        <section id="skincare" class="py-5">
            <div class="container py-5">
                <div class="text-center mb-5" data-aos="fade-down">
                    <h2 class="elegant-heading display-5 mb-3">Derma<span class="highlight">Glow</span> Therapy</h2>
                    <p class="lead text-muted">Reveal your <span class="emphasize">natural radiance</span></p>
                </div>

                <div class="row g-4">
                    <?php foreach (array_slice($skincare, 0, 3) as $i => $s): ?>
                        <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="<?= $i * 100 ?>">
                            <div class="service-card h-100">
                                <div class="position-relative">
                                    <img src="assets/images/services/<?= $s['img'] ?>" class="card-img-top"
                                        alt="<?= $s['title'] ?>">
                                    <div class="price-badge"><?= $s['price'] ?></div>
                                </div>
                                <div class="card-overlay">
                                    <h3 class="elegant-heading mb-2"><?= $s['title'] ?></h3>
                                    <p class="mb-0"><?= $s['desc'] ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="text-center mt-5" data-aos="fade-up">
                    <button class="btn-premium" data-bs-toggle="modal" data-bs-target="#skincareModal">
                        Explore All <i class="fas fa-chevron-right ms-2"></i>
                    </button>
                </div>
            </div>
        </section>

        <!-- Modals -->
        <!-- Hairstyling Modal -->
        <div class="modal fade" id="hairstyleModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="elegant-heading">Complete Hairstyling Services</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row row-cols-1 row-cols-md-2 g-4">
                            <?php foreach ($hairstyles as $s): ?>
                                <div class="col">
                                    <div class="modal-service-card p-3 h-100">
                                        <div class="row g-3 align-items-center">
                                            <!-- In each modal-service-card div, update the image column to: -->
                                            <div class="col-md-4">
                                                <div class="modal-image-container">
                                                    <img src="assets/images/services/<?= $s['img'] ?>"
                                                        class="img-fluid rounded" alt="<?= $s['title'] ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class="elegant-heading"><?= $s['title'] ?></h4>
                                                <p class="text-muted mb-2"><?= $s['desc'] ?></p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="price-badge"><?= $s['price'] ?></span>
                                                    <a href="booking.php?service=<?= urlencode($s['title']) ?>&price=<?= urlencode($s['price']) ?>"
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

        <!-- Waxing Modal -->
        <div class="modal fade" id="waxingModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="elegant-heading">Complete Waxing Services</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row row-cols-1 row-cols-md-2 g-4">
                            <?php foreach ($waxing as $s): ?>
                                <div class="col">
                                    <div class="modal-service-card p-3 h-100">
                                        <div class="row g-3 align-items-center">
                                            <!-- In each modal-service-card div, update the image column to: -->
                                            <div class="col-md-4">
                                                <div class="modal-image-container">
                                                    <img src="assets/images/services/<?= $s['img'] ?>"
                                                        class="img-fluid rounded" alt="<?= $s['title'] ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class="elegant-heading"><?= $s['title'] ?></h4>
                                                <p class="text-muted mb-2"><?= $s['desc'] ?></p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="price-badge"><?= $s['price'] ?></span>
                                                    <a href="booking.php?service=<?= urlencode($s['title']) ?>&price=<?= urlencode($s['price']) ?>"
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

        <!-- Skincare Modal -->
        <div class="modal fade" id="skincareModal" tabindex="-1">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h3 class="elegant-heading">Complete Skincare Services</h3>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row row-cols-1 row-cols-md-2 g-4">
                            <?php foreach ($skincare as $s): ?>
                                <div class="col">
                                    <div class="modal-service-card p-3 h-100">
                                        <div class="row g-3 align-items-center">
                                            <!-- In each modal-service-card div, update the image column to: -->
                                            <div class="col-md-4">
                                                <div class="modal-image-container">
                                                    <img src="assets/images/services/<?= $s['img'] ?>"
                                                        class="img-fluid rounded" alt="<?= $s['title'] ?>">
                                                </div>
                                            </div>
                                            <div class="col-md-8">
                                                <h4 class="elegant-heading"><?= $s['title'] ?></h4>
                                                <p class="text-muted mb-2"><?= $s['desc'] ?></p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="price-badge"><?= $s['price'] ?></span>
                                                    <a href="booking.php?service=<?= urlencode($s['title']) ?>&price=<?= urlencode($s['price']) ?>"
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
            // Initialize AOS with optimized settings
            AOS.init({
                duration: 800,
                once: false,
                offset: 120,
                debounceDelay: 50,
                throttleDelay: 99,
                mirror: true,
                easing: 'ease-out-quad'
            });

            // Refresh handler for page load
            window.addEventListener('load', function () {
                AOS.refreshHard();
            });

            // Scroll-based refresh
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