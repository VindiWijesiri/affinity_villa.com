<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <img src="<?= e(url('assets/images/logo.jpg')) ?>" alt="Affinity Villa Logo">
        <p>Experience the epitome of tranquility in Dickoya, Sri Lanka's mystic hill country. Up to three exclusive 4-bedroom villas for families, groups, and unforgettable retreats.</p>
        <div style="display:flex;gap:12px;">
          <a href="https://wa.me/94777554542" target="_blank" rel="noopener" aria-label="WhatsApp" style="width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,0.08);display:inline-flex;align-items:center;justify-content:center;color:#4bc437;"><i class="fa-brands fa-whatsapp"></i></a>
          <a href="https://www.facebook.com/chandilagroups/" target="_blank" rel="noopener" aria-label="Facebook" style="width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,0.08);display:inline-flex;align-items:center;justify-content:center;color:#ffffff;"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="tel:+94777554542" aria-label="Phone" style="width:38px;height:38px;border-radius:50%;background:rgba(255,255,255,0.08);display:inline-flex;align-items:center;justify-content:center;color:#ffffff;"><i class="fa-solid fa-phone"></i></a>
        </div>
      </div>

      <div>
        <h4 class="footer-title">Explore</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
          <li><a href="<?= e(url('villa.php')) ?>">The Villa</a></li>
          <li><a href="<?= e(url('attractions.php')) ?>">Attractions &amp; Facilities</a></li>
          <li><a href="<?= e(url('about.php')) ?>">About Us</a></li>
          <li><a href="<?= e(url('contact.php')) ?>">Contact Us</a></li>
        </ul>
      </div>

      <div>
        <h4 class="footer-title">Guest Services</h4>
        <ul class="footer-links">
          <li><a href="<?= e(url('booking.php')) ?>">Check Availability</a></li>
          <li><a href="<?= e(url('feedback.php')) ?>">Share Your Feedback</a></li>
          <li><a href="<?= e(url('login.php')) ?>">Guest Login</a></li>
          <li><a href="<?= e(url('register.php')) ?>">Create Account</a></li>
          <li><a href="<?= e(url('forgot-password.php')) ?>">Reset Password</a></li>
        </ul>
      </div>

      <div>
        <h4 class="footer-title">Contact Dickoya</h4>
        <div class="footer-contact-item">
          <i class="fa-solid fa-location-dot"></i>
          <span>53 Ottery Road, Dickoya, Hatton, Central Province, Sri Lanka</span>
        </div>
        <div class="footer-contact-item">
          <i class="fa-solid fa-phone"></i>
          <a href="tel:+94777554542">+94 77 755 4542</a>
        </div>
        <div class="footer-contact-item">
          <i class="fa-brands fa-whatsapp"></i>
          <a href="https://wa.me/94777554542" target="_blank" rel="noopener">WhatsApp Concierge</a>
        </div>
        <div class="footer-contact-item">
          <i class="fa-regular fa-envelope"></i>
          <a href="mailto:reservations@affinityvilla.com">reservations@affinityvilla.com</a>
        </div>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?= date('Y') ?> <strong>Affinity Villa Dickoya</strong>. All rights reserved.</p>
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
