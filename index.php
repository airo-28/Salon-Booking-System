<?php
// index.php (self-contained)
$pageTitle = "Home";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> – Gwen's Salon</title>
    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        /* Core Styles */
        :root {
            --primary: #4A148C;
            --secondary: #7B1FA2;
            --accent: #E040FB;
            --gold: #FFD700;
        }

        body {
            font-family: 'Lato', sans-serif;
            background: #fafafa;
            margin: 0;
            padding: 0;
        }

        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.98) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-family: 'Great Vibes', cursive;
            font-size: 2.5rem;
            color: var(--primary) !important;
            letter-spacing: 2px;
        }

        .nav-link {
            color: var(--primary) !important;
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
            transition: width .3s;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Hero */
        .hero-swiper {
            height: 100vh;
            min-height: 800px;
        }

        .swiper-slide {
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .swiper-slide::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.1));
        }

        .slide-content {
            z-index: 2;
            text-align: center;
            color: #fff;
        }

        .highlight {
            color: var(--gold);
            font-style: italic;
        }

        .btn-premium {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: #fff !important;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            border: 2px solid var(--gold);
            font-weight: 600;
            transition: all .3s;
        }

        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        /* Services */
        .service-card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform .3s;
            position: relative;
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-card img {
            height: 400px;
            width: 400px;
            object-fit: cover;
            transition: transform .3s;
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

        .emphasize {
            color: var(--accent);
            font-weight: 700;
        }

        /* Story */
        .story-section {
            background: linear-gradient(45deg, #fff 0%, #f8f5ff 100%);
            padding: 6rem 0;
        }

        .frame-decoration {
            border: 2px solid var(--gold);
            border-radius: 15px;
            padding: 1rem;
            position: relative;
        }

        .frame-decoration::after {
            content: '';
            position: absolute;
            top: -15px;
            left: -15px;
            right: -15px;
            bottom: -15px;
            border: 2px solid var(--gold);
            border-radius: 25px;
            z-index: -1;
        }

        .row-eq-height {
            display: flex;
            flex-wrap: wrap;
        }

        .row-eq-height>[class*='col-'] {
            display: flex;
        }
    </style>
</head>

<body>

    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">Gwen's Salon</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">About</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <!-- Hero -->
        <section class="hero-section">
            <div class="swiper hero-swiper" data-aos="fade-up">
                <div class="swiper-wrapper">
                    <div class="swiper-slide" style="background-image:url('assets/images/gallery/slide1.png')"
                        data-aos="zoom-in">
                        <div class="slide-content" data-aos="fade-right" data-aos-delay="200">
                            <h1 class="display-3 mb-4">Experience <span class="highlight">Luxury Beauty</span></h1>
                            <p class="lead mb-4">Where <span class="emphasize">artistry</span> meets <span
                                    class="emphasize">innovation</span></p>
                            <button class="btn btn-premium" data-aos="flip-left" data-aos-delay="400"><i
                                    class="fas fa-calendar-check me-2"></i>Book Appointment</button>
                        </div>
                    </div>
                    <div class="swiper-slide" style="background-image:url('assets/images/gallery/second.png')"
                        data-aos="zoom-in">
                        <div class="slide-content" data-aos="fade-left" data-aos-delay="200">
                            <h1 class="display-3 mb-4">Premium <span class="highlight">Wellness</span> Care</h1>
                            <p class="lead mb-4">Reveal your <span class="emphasize">true radiance</span></p>
                            <button class="btn btn-premium" data-aos="flip-right" data-aos-delay="400"><i
                                    class="fas fa-calendar-check me-2"></i>Book Appointment</button>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
        </section>

        <!-- Services -->
        <section class="py-5" data-aos="fade-up" data-aos-duration="800">
            <div class="container py-5">
                <div class="text-center mb-5" data-aos="fade-down">
                    <h2 class="display-5 mb-3">Signature <span class="highlight">Services</span></h2>
                    <p class="lead text-muted">Expertly crafted treatments delivered with <span
                            class="emphasize">precision and care</span></p>
                </div>
                <div class="row g-4 row-eq-height">
                    <?php
                    $services = [
                        ['img' => 'buhok.png', 'title' => 'Coiffure <span class="highlight">Excellence</span>', 'desc' => 'Precision cutting • Color mastery • Extension artistry'],
                        ['img' => 'wax.png', 'title' => 'Silk<span class="highlight">Skin</span> Waxing', 'desc' => 'Expert techniques • Premium products • Lasting smoothness'],
                        ['img' => 'skincare.png', 'title' => 'Derma<span class="highlight">Glow</span> Therapy', 'desc' => 'Refreshing facials • Personalized skincare • Nourishing treatments'],
                    ];
                    foreach ($services as $i => $s) {
                        echo "<div class='col-md-4' data-aos='zoom-in' data-aos-delay='" . ($i * 200) . "'>
                  <div class='service-card'>
                    <img src='assets/images/services/{$s['img']}' class='img-fluid' alt=''>
                    <div class='card-overlay'>
                      <h3>{$s['title']}</h3>
                      <p>{$s['desc']}</p>
                      <a href='#' class='btn btn-premium btn-sm'>Explore</a>
                    </div>
                  </div>
                </div>";
                    }
                    ?>
                </div>
            </div>
        </section>

        <!-- Our Story -->
        <section class="story-section" data-aos="fade-up" data-aos-duration="1000">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5" data-aos="fade-right">
                        <div class="frame-decoration">
                            <img src="assets/images/about/salon.png" class="img-fluid rounded-3" alt="Salon Interior">
                        </div>
                    </div>
                    <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
                        <h2 class="display-5 mb-4">Our <span class="highlight">Legacy</span></h2>
                        <p class="lead text-muted">Established in 2010 by Master Stylist Gwendolyn Peralta, our salon
                            evolved from a quaint atelier to a <span class="emphasize">AAA-rated beauty
                                destination</span>, recognized by Vogue Beauty Awards for three consecutive years.</p>
                        <p class="text-muted">Our team of <span class="emphasize">4 certified experts</span> combines
                            cutting-edge techniques with timeless traditions in our 5,000 sq ft luxury space.</p>
                        <a href="#" class="btn btn-premium" data-aos="flip-up" data-aos-delay="400"><i
                                class="fas fa-history me-2"></i>Discover More</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-light pt-5 pb-3">
        <div class="container">
            <div class="row">
                <div class="col-md-3" data-aos="fade-up">
                    <h5>About Gwen's</h5>
                    <p>Luxury salon since 2010. AAA-rated beauty destination.</p>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-light">Home</a></li>
                        <li><a href="#" class="text-light">Services</a></li>
                        <li><a href="#" class="text-light">Book</a></li>
                        <li><a href="#" class="text-light">Contact</a></li>
                    </ul>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
                    <h5>Contact</h5>
                    <p>123 Beauty Avenue<br>New York, NY 10001</p>
                    <p>Phone: (212) 555-1234<br>Email: contact@gwensalon.com</p>
                </div>
                <div class="col-md-3" data-aos="fade-up" data-aos-delay="600">
                    <h5>Newsletter</h5>
                    <form>
                        <div class="mb-3"><input type="email" class="form-control" placeholder="Email address"></div>
                        <button type="submit" class="btn btn-premium btn-sm w-100">Subscribe</button>
                    </form>
                    <div class="social-links mt-3">
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4"><small>&copy; <?php echo date('Y'); ?> Gwen's Salon. All Rights
                    Reserved.</small></div>
        </div>
    </footer>

    <!-- JS Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        window.addEventListener('load', () => { AOS.init({ once: true, duration: 800 }); });
        new Swiper('.hero-swiper', { effect: 'coverflow', grabCursor: true, centeredSlides: true, slidesPerView: 'auto', coverflowEffect: { rotate: 20, stretch: 0, depth: 300, modifier: 1, slideShadows: true }, pagination: { el: '.swiper-pagination', clickable: true }, navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }, autoplay: { delay: 5000, disableOnInteraction: false }, loop: true, speed: 1000 });
    </script>
</body>

</html>