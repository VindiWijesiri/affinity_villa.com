<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <img src="<?= e(logoUrl()) ?>" alt="Affinity Villa Dickoya Logo">
        <p class="footer-brand-text">Affinity Villa Dikoya — exclusive 4-bedroom mountain retreat in Sri Lanka's hill country.</p>
        <div class="footer-socials">
          <a href="https://wa.me/94777554542" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
          <a href="https://www.facebook.com/p/Affinity-Villa-100088236128795/" target="_blank" rel="noopener" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="tel:+94777554542" aria-label="Phone"><i class="fa-solid fa-phone"></i></a>
        </div>
      </div>

      <div class="footer-col footer-col-explore">
        <h4 class="footer-title">Explore</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
          <li><a href="<?= e(url('villa.php')) ?>">The Villa</a></li>
          <li><a href="<?= e(url('attractions.php')) ?>">Attractions</a></li>
          <li><a href="<?= e(url('about.php')) ?>">About Us</a></li>
          <li><a href="<?= e(url('contact.php')) ?>">Contact</a></li>
          <li class="footer-mobile-extra"><a href="<?= e(url('booking.php')) ?>">Book Now</a></li>
        </ul>
      </div>

      <div class="footer-col footer-col-services">
        <h4 class="footer-title">Guest Services</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('booking.php')) ?>">Check Availability</a></li>
          <li><a href="<?= e(url('feedback.php')) ?>">Share Feedback</a></li>
          <li><a href="<?= e(url('login.php')) ?>">Guest Login</a></li>
          <li><a href="<?= e(url('register.php')) ?>">Create Account</a></li>
        </ul>
      </div>

      <div class="footer-col footer-col-contact">
        <h4 class="footer-title">Contact</h4>
        <div class="footer-contact-item">
          <i class="fa-solid fa-location-dot"></i>
          <span>Mandakini Lands, 53, Ottery Road, Dickoya, Hatton</span>
        </div>
        <div class="footer-contact-item">
          <i class="fa-solid fa-phone"></i>
          <a href="tel:+94777554542">+94 77 755 4542</a>
        </div>
        <div class="footer-contact-item footer-contact-email">
          <i class="fa-regular fa-envelope"></i>
          <a href="mailto:reservations@affinityvilla.com">reservations@affinityvilla.com</a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> Affinity Villa Dikoya</p>
      <p class="footer-credit">Developed by <a href="https://www.facebook.com/chandilagroups/" target="_blank" rel="noopener">Chandila</a></p>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp Concierge Button -->
<a href="https://wa.me/94777554542?text=Hello%20Affinity%20Villa%20Dickoya%2C%20I%20would%20like%20to%20inquire%20about%20a%20stay."
   class="whatsapp-float"
   target="_blank"
   rel="noopener"
   title="Chat on WhatsApp"
   aria-label="Chat on WhatsApp">
  <i class="fa-brands fa-whatsapp"></i>
</a>

<script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
