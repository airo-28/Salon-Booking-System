<?php 
$pageTitle = "Home";
$rootPath = "./";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> - Gwen's Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css">
    <style>
        :root {
            --primary: #4A148C;
            --secondary: #7B1FA2;
            --accent: #E040FB;
            --gold: #FFD700;
        }

        body {
            font-family: 'Lato', sans-serif;
            background: #fafafa;
        }

        .navbar {
            background: rgba(255, 255, 255, 0.98)!important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-family: 'Great Vibes', cursive;
            font-size: 2.5rem;
            color: var(--primary)!important;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        .nav-link {
            color: var(--primary)!important;
            position: relative;
            margin: 0 1rem!important;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--gold);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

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
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(0,0,0,0.4), rgba(0,0,0,0.1));
        }

        .slide-content {
            z-index: 2;
            position: relative;
            color: white;
            text-align: center;
        }

        .highlight {
            color: var(--gold);
            font-style: italic;
        }

        .btn-premium {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: white!important;
            padding: 1rem 2.5rem;
            border-radius: 50px;
            border: 2px solid var(--gold);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .service-card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease;
            position: relative;
            height: 100%;
        }

        .service-card:hover {
            transform: translateY(-10px);
        }

        .service-card img {
            height: 400px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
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
            background: linear-gradient(transparent, rgba(0,0,0,0.8));
            color: white;
        }

        .emphasize {
            color: var(--accent);
            font-weight: 700;
        }

        .story-section {
            background: linear-gradient(45deg, #ffffff 0%, #f8f5ff 100%);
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

        .swiper-button-next,
        .swiper-button-prev {
            color: var(--gold)!important;
        }

        .swiper-pagination-bullet-active {
            background: var(--gold)!important;
        }

        .row-eq-height {
            display: flex;
            flex-wrap: wrap;
        }

        .row-eq-height > [class*='col-'] {
            display: flex;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">Gwen's Salon</a>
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
        <!-- Hero Carousel -->
        <section class="hero-section">
            <div class="swiper hero-swiper">
                <div class="swiper-wrapper">
                    <div class="swiper-slide" style="background-image: url('assets/images/gallery/slide1.png')">
                        <div class="slide-content container">
                            <h1 class="display-3 mb-4">Experience <span class="highlight">Luxury Beauty</span></h1>
                            <p class="lead mb-4">Where <span class="emphasize">artistry</span> meets <span class="emphasize">innovation</span></p>
                            <button class="btn btn-premium">
                                <i class="fas fa-calendar-check me-2"></i>Book Appointment
                            </button>
                        </div>
                    </div>
                    <div class="swiper-slide" style="background-image: url('assets/images/gallery/second.png')">
                        <div class="slide-content container">
                            <h1 class="display-3 mb-4">Premium <span class="highlight">Wellness</span> Care</h1>
                            <p class="lead mb-4">Reveal your <span class="emphasize">true radiance</span></p>
                            <button class="btn btn-premium">
                                <i class="fas fa-calendar-check me-2"></i>Book Appointment
                            </button>
                        </div>
                    </div>
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
        </section>

        <!-- Services -->
        <section class="py-5">
            <div class="container py-5">
                <div class="text-center mb-5">
                    <h2 class="display-5 mb-3">Signature <span class="highlight">Services</span></h2>
                    <p class="lead text-muted">Experience in our expertly crafted beauty treatments, delivered with <span class="emphasize">precision and care</span> by dedicated professionals</p>
                </div>

                <div class="row g-4 row-eq-height">
                    <div class="col-md-4">
                        <div class="service-card">
                            <img src="assets/images/services/buhok.png" class="img-fluid" alt="Luxury Hair Care">
                            <div class="card-overlay">
                                <h3>Coiffure <span class="highlight">Excellence</span></h3>
                                <p>Precision cutting • Color mastery • Extension artistry</p>
                                <a href="#" class="btn btn-premium btn-sm">Explore</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="service-card">
                            <img src="assets/images/services/wax.png" class="img-fluid" alt="Professional Waxing">
                            <div class="card-overlay">
                                <h3>Silk<span class="highlight">Skin</span> Waxing</h3>
                                <p>Expert techniques • Premium products • Lasting smoothness</p>
                                <a href="#" class="btn btn-premium btn-sm">Explore</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="service-card">
                            <img src="assets/images/services/skincare.png" class="img-fluid" alt="Advanced Skincare">
                            <div class="card-overlay">
                                <h3>Derma<span class="highlight">Glow</span> Therapy</h3>
                                <p>Refreshing facials • Personalized skincare • Nourishing treatments</p>
                                <a href="#" class="btn btn-premium btn-sm">Explore</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Story -->
        <section class="story-section">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 mb-5 mb-lg-0">
                        <div class="frame-decoration">
                            <img src="assets/images/about/salon.png" class="img-fluid rounded-3" alt="Salon Interior">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <h2 class="display-5 mb-4">Our <span class="highlight">Legacy</span></h2>
                        <p class="lead text-muted">Established in 2010 by Master Stylist Gwendolyn Peralta, our salon has evolved from a quaint atelier to a <span class="emphasize">AAA-rated beauty destination</span>, recognized by Vogue Beauty Awards for three consecutive years.</p>
                        <p class="text-muted">Our team of <span class="emphasize">4 certified experts</span> combines cutting-edge techniques with timeless traditions, delivering personalized beauty solutions in our 5,000 sq ft luxury space.</p>
                        <a href="#" class="btn btn-premium">
                            <i class="fas fa-history me-2"></i>Discover More
                        </a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="bg-dark text-light py-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h4>Gwen's Salon</h4>
                    <p>123 Beauty Avenue<br>New York, NY 10001</p>
                </div>
                <div class="col-md-4">
                    <h4>Contact</h4>
                    <p>Phone: (212) 555-1234<br>Email: contact@gwensalon.com</p>
                </div>
                <div class="col-md-4">
                    <h4>Follow Us</h4>
                    <div class="social-links">
                        <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-light me-3"><i class="fab fa-tiktok"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
    <script>
        // Initialize Swiper
        const swiper = new Swiper('.hero-swiper', {
            effect: 'coverflow',
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: 'auto',
            coverflowEffect: {
                rotate: 20,
                stretch: 0,
                depth: 300,
                modifier: 1,
                slideShadows: true,
            },
            pagination: {
                el: '.swiper-pagination',
                clickable: true,
            },
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            autoplay: {
                delay: 5000,
                disableOnInteraction: false,
            },
            loop: true,
            speed: 1000,
        });
    </script>
</body>
</html>