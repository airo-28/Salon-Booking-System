<?php
  // assets/partials/footer.php
  // Renders the footer and closes the HTML document
?>
<footer class="bg-dark text-light py-4 text-center">
  <div class="container">
    <div class="row">
      <div class="col-md-3">
        <h5>About Gwen's</h5>
        <p>Luxury salon since 2010. AAA-rated beauty destination.</p>
      </div>
      <div class="col-md-3">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="index.php" class="text-light">Home</a></li>
          <li><a href="services.php" class="text-light">Services</a></li>
          <li><a href="about.php" class="text-light">About</a></li>
          <li><a href="contact.php" class="text-light">Contact</a></li>
        </ul>
      </div>
      <div class="col-md-3">
        <h5>Contact</h5>
        <p>123 Beauty Avenue<br>New York, NY 10001</p>
        <p>Phone: (212) 555-1234<br>Email: contact@gwensalon.com</p>
      </div>
      <div class="col-md-3">
        <h5>Newsletter</h5>
        <form>
          <input type="email" class="form-control mb-2" placeholder="Email address">
          <button type="submit" class="btn btn-premium btn-sm w-100">Subscribe</button>
        </form>
        <div class="social-links mt-3">
          <a href="#" class="text-light me-3"><i class="fab fa-instagram"></i></a>
          <a href="#" class="text-light me-3"><i class="fab fa-facebook"></i></a>
          <a href="#" class="text-light me-3"><i class="fab fa-tiktok"></i></a>
        </div>
      </div>
    </div>
    <small class="d-block mt-3">&copy; <?php echo date('Y'); ?> Gwen's Salon. All Rights Reserved.</small>
  </div>
</footer>
</body>
</html>
