<?php
$pageTitle = "About";
include __DIR__ . '/assets/partials/header.php';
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
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Merriweather:wght@400;700&family=Lato:wght@300;400;700&display=swap"
        rel="stylesheet">
    <style>
        /* inline same core styles from index */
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

        .section-title {
            font-family: 'Great Vibes', cursive;
            font-size: 2.5rem;
            color: var(--primary);
        }

        .highlight {
            color: var(--gold);
        }

        .btn-premium {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: #fff !important;
            padding: .75rem 1.5rem;
            border-radius: 50px;
            border: 2px solid var(--gold);
            transition: .3s;
        }

        .btn-premium:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
        }

        .history-img,
        .team-img {
            width: 100%;
            height: 300px;
            object-fit: cover;
            border-radius: 8px;
        }

        .ceo-img {
            width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
        }


        .highlight-gold {
            color: var(--gold);
            font-weight: 600;
            font-style: italic;
            display: inline-block;
        }

        .highlight-purple {
            color: var(--primary);
            font-weight: bold;
            font-style: normal;
            display: inline-block;
        }

        .text-gold {
            color: #FFD700;
        }

        .text-purple {
            color: #7B1FA2;
        }
    </style>
</head>

<body>

    <main class="mt-5 pt-5">
        <!-- Our Legacy -->
        <section class="py-5 text-center" data-aos="fade-up">
            <h1 class="section-title mb-4">Our <span class="highlight">Legacy</span></h1>
            <div class="container px-4">
                <p class="lead mb-3" data-aos="fade-up" data-aos-delay="100">
                    Since <span class="text-gold fw-semibold" data-aos="zoom-in" data-aos-delay="200">2010</span>,
                    Gwen’s Salon has evolved into a premier destination for beauty and self-care. We’ve been recognized
                    by the <span class="text-purple fst-italic" data-aos="fade-in" data-aos-delay="250">Vogue Beauty
                        Awards</span> for our commitment to both style and purpose.
                </p>
                <p data-aos="fade-up" data-aos-delay="300">
                    Our signature approach blends <span class="text-gold fw-semibold fst-italic" data-aos="zoom-in"
                        data-aos-delay="350">artistry</span> and <span class="text-purple fw-bold" data-aos="zoom-in"
                        data-aos-delay="400">eco-conscious beauty</span>, building confidence through sustainable
                    elegance.
                </p>
                <div class="row g-4 mt-4">
                    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="500"><img src="assets/images/history/1.png"
                            alt="2010 Opening" class="history-img"></div>
                    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="600"><img src="assets/images/history/2.png"
                            alt="2015 Expansion" class="history-img"></div>
                    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="700"><img src="assets/images/history/3.png"
                            alt="2023 Awards" class="history-img"></div>
                </div>
            </div>
        </section>

        <!-- CEO Profile -->
        <section class="py-5 bg-light" data-aos="fade-up">
            <div class="container d-flex flex-wrap align-items-center">
                <div class="col-lg-5 mb-4" data-aos="fade-right">
                    <img src="assets/images/teams/ceo.jpg" alt="Gwen Peralta" class="ceo-img">
                </div>
                <div class="col-lg-7 ps-lg-5" data-aos="fade-left">
                    <h2 class="section-title">Gwen <span class="highlight">Peralta</span></h2>
                    <p class="lead mb-3 text-purple" data-aos="fade-up" data-aos-delay="100">Founder & Master Stylist
                    </p>
                    <ul class="list-unstyled mt-3 fs-5">
                        <li data-aos="fade-up" data-aos-delay="150">
                            <i class="fas fa-scissors me-2 text-danger"></i>
                            <span class="fw-semibold text-gold">15+ years</span> of cutting-edge style and precision
                            artistry.
                        </li>
                        <li data-aos="fade-up" data-aos-delay="250">
                            <i class="fas fa-award me-2 text-warning"></i>
                            <span class="text-purple fst-italic fw-bold">Community Impact Award</span> for empowering
                            women through charitable beauty programs.
                        </li>
                        <li data-aos="fade-up" data-aos-delay="350">
                            <i class="fas fa-leaf me-2 text-success"></i>
                            Champion of <span class="fw-semibold text-gold">green beauty</span> with cruelty-free,
                            sustainable practices.
                        </li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Meet Our Team -->
        <section class="py-5 text-center" data-aos="fade-up">
            <h2 class="section-title mb-4">Meet Our <span class="highlight">Team</span></h2>
            <p class="lead mb-5" data-aos="fade-up" data-aos-delay="100">
                Each member brings <span class="text-gold fw-semibold">expertise</span> and <span
                    class="text-purple fst-italic">passion</span> to every service.
            </p>
            <div class="container px-4">
                <div class="row g-4">
                    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="150">
                        <img src="assets/images/teams/hairstylist.jpg" alt="Airo Parondo" class="team-img mb-3">
                        <h5 class="fw-bold">Airo Parondo</h5>
                        <p class="text-muted">Hairstyle Specialist — <span class="text-purple">precise cuts,
                            </span>layered color, and <span class="text-gold">vibrant results</span>.
                        </p>
                    </div>
                    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                        <img src="assets/images/teams/wax.png" alt="Dranreb Arzadon" class="team-img mb-3">
                        <h5 class="fw-bold">Dranreb Arzadon</h5>
                        <p class="text-muted">Waxing Expert — gentle technique, <span class="text-purple">flawless
                                smoothness</span>.</p>
                    </div>
                    <div class="col-md-4" data-aos="zoom-in" data-aos-delay="450">
                        <img src="assets/images/teams/skincare.png" alt="Tristhan Pintor" class="team-img mb-3">
                        <h5 class="fw-bold">Tristhan Pintor</h5>
                        <p class="text-muted">Skincare Guru — custom facials for a <span class="text-gold">radiant
                                glow</span>.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>



    <!-- JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        window.addEventListener('load', () => AOS.init({ once: true, duration: 800 }));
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