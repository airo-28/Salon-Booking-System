<?php
  // assets/partials/footer.php
?>
<footer class="bg-dark text-light pt-5 pb-3 text-center" data-aos="fade-up">
  <div class="container">
    <div class="row text-start text-md-left fw-normal">
      
      <!-- About Gwen's -->
      <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="100">
        <h5><i class="fas fa-star text-warning me-2"></i>About Gwen's</h5>
        <p>
          Founded in <strong>2010</strong>, Gwen's Salon has blossomed into a 
          <span class="text-warning">AAA-rated beauty destination</span>—blending luxury, creativity, and 
          <span class="text-purple">eco-friendly values</span> with every appointment.
        </p>
      </div>

      <!-- Quick Links -->
     <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="200">
      <h5><i class="fas fa-link text-warning me-2"></i>Quick Links</h5>
      <ul class="list-unstyled">
        <li><a href="index.php" class="text-light text-decoration-none"><i class="fas fa-home me-1"></i>Home</a></li>
        <li><a href="about.php" class="text-light text-decoration-none"><i class="fas fa-user me-1"></i>About</a></li>
        <li><a href="services.php" class="text-light text-decoration-none"><i class="fas fa-cut me-1"></i>Services</a></li>
        <li><a href="contact.php" class="text-light text-decoration-none"><i class="fas fa-envelope me-1"></i>Contact</a></li>
        <li><a href="login.php" class="text-light text-decoration-none"><i class="fas fa-user-shield me-1"></i>Admin Login</a></li>
      </ul>
    </div>


      <!-- Contact Info -->
      <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="300">
        <h5><i class="fas fa-map-marker-alt text-warning me-2"></i>Contact</h5>
        <p><i class="fas fa-map-pin me-1"></i>123 Beauty Avenue<br>New York, NY 10001</p>
        <p><i class="fas fa-phone me-1"></i>(212) 555-1234<br><i class="fas fa-envelope me-1"></i>contact@gwensalon.com</p>
      </div>

      <!-- Newsletter -->
      <div class="col-md-3 mb-4" data-aos="fade-up" data-aos-delay="400">
        <h5><i class="fas fa-paper-plane text-warning me-2"></i>Newsletter</h5>
        <form>
          <input type="email" class="form-control mb-2" placeholder="Email address">
          <button type="submit" class="btn btn-premium btn-sm w-100">Subscribe</button>
        </form>
        <div class="social-links mt-3">
          <a href="#" class="text-light fs-5 me-3"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-light fs-5 me-3"><i class="fab fa-facebook"></i></a>
          <a href="#" class="text-light fs-5 me-3"><i class="fab fa-tiktok"></i></a>
        </div>
      </div>

    </div>
    <hr class="border-light mt-4">
    <small class="d-block" data-aos="fade-in" data-aos-delay="500">
      &copy; <?php echo date('Y'); ?> Gwen's Salon. All Rights Reserved.
    </small>
  </div>

  <style>
    footer {
      font-weight: 400;
    }

    footer h5 {
      font-size: 1.1rem;
      margin-bottom: 1rem;
    }

    footer ul li {
      margin-bottom: 0.5rem;
    }

    footer a {
      transition: color 0.3s ease;
    }

    footer a:hover {
      color: var(--gold);
      text-decoration: underline;
    }

    .social-links a:hover {
      color: var(--accent);
      transform: scale(1.2);
    }

    .text-purple {
      color: var(--primary);
    }

    .btn-premium {
      background: linear-gradient(45deg, var(--primary), var(--secondary));
      color: #fff !important;
      padding: 0.5rem 1.2rem;
      border-radius: 50px;
      border: 2px solid var(--gold);
      transition: 0.3s;
    }

    .btn-premium:hover {
      transform: translateY(-2px);
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
    }
  </style>
</footer>
</body>
</html>
