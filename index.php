<?php
$pageTitle = "Home";
include __DIR__ . '/assets/partials/header.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?> – Gwendolyn's Salon</title>
    <!-- CSS Libraries -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:wght@700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/swiper@8/swiper-bundle.min.css">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Merriweather:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
    <style>
        /* Core Styles */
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

        .decor {
            position: absolute;
            opacity: 0.2;
            max-width: 200px;
            pointer-events: none;
            z-index: 1;
            transition: opacity 1s ease;
        }

        .decor-top-left {
            top: 5%;
            left: 3%;
            transform: rotate(-15deg);
        }

        .decor-bottom-right {
            bottom: 5%;
            right: 3%;
            transform: rotate(15deg);
        }
    </style>
</head>

<body>
    <main>
        <!-- Hero -->
        <section class="hero-section">
            <div class="swiper hero-swiper" data-aos="fade-up">
                <div class="swiper-wrapper">

                    <!-- Slide 1: Hairstyle -->
                    <div class="swiper-slide" style="background-image:url('assets/images/gallery/slide1.png')">
                        <div class="slide-content" data-aos="fade-down" data-aos-delay="200">
                            <h1 class="display-1 elegant-heading">Elegant <span class="highlight">Hairstyles</span></h1>
                            <p class="lead fs-3 fw-light mb-3">Crafted with <span class="emphasize">artistry</span> and
                                <span class="emphasize">refinement</span>
                            </p>
                            <p class="text-light fs-4">From timeless classics to bold modern looks, we bring your vision
                                to life.</p>
                        </div>
                    </div>

                    <!-- Slide 2: Wax -->
                    <div class="swiper-slide" style="background-image:url('assets/images/gallery/second.png')">
                        <div class="slide-content" data-aos="fade-up" data-aos-delay="200">
                            <h1 class="display-1 elegant-heading">Smooth <span class="highlight">Wax Services</span>
                            </h1>
                            <p class="lead fs-3 fw-light mb-3">Embrace <span class="emphasize">confidence</span> in
                                every touch</p>
                            <p class="text-light fs-4">Our waxing treatments offer a silky-smooth finish that lasts
                                longer.</p>
                        </div>
                    </div>

                    <!-- Slide 3: Skincare -->
                    <div class="swiper-slide" style="background-image:url('assets/images/gallery/third.png')">
                        <div class="slide-content" data-aos="fade-left" data-aos-delay="200">
                            <h1 class="display-1 elegant-heading">Radiant <span class="highlight">Skincare</span></h1>
                            <p class="lead fs-3 fw-light mb-3">Reveal your <span class="emphasize">natural beauty</span>
                            </p>
                            <p class="text-light fs-4">Tailored facial treatments to rejuvenate, restore, and renew.</p>
                        </div>
                    </div>

                </div>

                <!-- Swiper Buttons -->
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>

            <!-- Hero Extra Styles -->
            <style>
                /* Elegant Font */
                @import url('https://fonts.googleapis.com/css2?family=Merriweather:wght@400&family=Open+Sans:wght@300&display=swap');

                .elegant-heading {
                    font-family: 'Merriweather', serif;
                    font-weight: 400;
                    /* Non-bold for a more elegant feel */
                    text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.1);
                }

                .swiper-slide .slide-content {
                    max-width: 750px;
                    /* Wider content area */
                    padding: 3rem;
                    /* More padding */
                    background: rgba(0, 0, 0, 0.2);
                    /* Weakened background blur */
                    border-radius: 30px;
                    /* More rounded corners */
                    backdrop-filter: blur(2px);
                    /* Weakened blur effect */
                    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
                    /* Stronger shadow */
                }

                .slide-content p {
                    margin-bottom: 0.75rem;
                    /* Slightly larger spacing */
                }

                .swiper-button-next,
                .swiper-button-prev {
                    color: #9c27b0;
                    /* Primary color */
                }

                .swiper-pagination-bullet-active {
                    background-color: #9c27b0;
                    /* Primary color */
                }

                /* Text Size Adjustments */
                .display-1 {
                    font-size: 4.5rem;
                    /* Larger heading */
                }

                .fs-3 {
                    font-size: 1.5rem;
                    /* Larger subheading */
                }

                .fs-4 {
                    font-size: 1.25rem;
                    /* Larger body text */
                }
            </style>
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
                </div>
              </div>
            </div>";
                    }
                    ?>
                </div>

                <!-- Add this new button section -->
                <div class="text-center mt-5" data-aos="fade-up" data-aos-delay="400">
                    <a href="services.php" class="btn btn-premium btn-lg">
                        <i class="fas fa-spa me-2"></i>View All Services
                    </a>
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
                        <a href="about.php" class="btn btn-premium" data-aos="flip-up" data-aos-delay="400"><i
                                class="fas fa-history me-2" href='about.php'></i>Discover More</a>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- JS Libraries -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/swiper@8/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        window.addEventListener('load', () => { AOS.init({ once: true, duration: 800 }); });
        new Swiper('.hero-swiper', { effect: 'coverflow', grabCursor: true, centeredSlides: true, slidesPerView: 'auto', coverflowEffect: { rotate: 20, stretch: 0, depth: 300, modifier: 1, slideShadows: true }, pagination: { el: '.swiper-pagination', clickable: true }, navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' }, autoplay: { delay: 5000, disableOnInteraction: false }, loop: true, speed: 1000 });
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

<?php include __DIR__ . '/assets/partials/footer.php'; ?>

</html>