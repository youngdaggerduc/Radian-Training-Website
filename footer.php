<?php
/**
 * Shared "site information board" footer — rendered on every page,
 * outside the React #root. Styled in assets/css/polish.css (rfx-*).
 */
$rfx_home = home_url( '/' );
?>
<footer class="rfx" id="site-footer">
  <div class="rfx-tape"></div>
  <div class="rfx-inner">
    <div class="rfx-grid">

      <div class="rfx-col rfx-brand">
        <a class="rfx-logo" href="<?php echo esc_url( $rfx_home ); ?>">
          <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/media/logo.png' ); ?>" alt="Radian H.A. Limited" loading="lazy" decoding="async"/>
          <span>RADIAN H.A. LIMITED</span>
        </a>
        <p class="rfx-tag">CISRS-Accredited Scaffolding and Getmie Safe Working at Height &amp; Rescue Training.
        Training Scaffolders Since 2001.</p>
        <div class="rfx-accred">CISRS OSTS Accredited Training Centre (Centre No. 9823) · Safety &amp; Access Partner · Fully Insured</div>
      </div>

      <div class="rfx-col">
        <div class="rfx-head">Training</div>
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/cisrs/' ) ); ?>">CISRS OSTS Courses</a></li>
          <li><a href="<?php echo esc_url( home_url( '/cisrs/' ) . '#sti' ); ?>">STI Scaffold Competent Person</a></li>
          <li><a href="<?php echo esc_url( home_url( '/getmie-safe/' ) ); ?>">Getmie Safe — Rescue</a></li>
          <li><a href="<?php echo esc_url( home_url( '/start-here/' ) . '#pathway' ); ?>">Career Pathway</a></li>
          <li><a href="<?php echo esc_url( $rfx_home . '#calendar' ); ?>">Training Calendar</a></li>
          <li><a href="<?php echo esc_url( home_url( '/enrol/' ) ); ?>">Enroll Now</a></li>
        </ul>
      </div>

      <div class="rfx-col">
        <div class="rfx-head">Company</div>
        <ul>
          <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Us</a></li>
          <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact Us</a></li>
          <li><a href="<?php echo esc_url( home_url( '/about/' ) . '#team' ); ?>">Our Instructors</a></li>
          <li><a href="<?php echo esc_url( home_url( '/news/' ) ); ?>">News &amp; Updates</a></li>
          <li><a href="<?php echo esc_url( home_url( '/certificate/' ) ); ?>">Verify a Certificate</a></li>
          <li><a href="<?php echo esc_url( home_url( '/start-here/' ) . '#faq' ); ?>">FAQ</a></li>
        </ul>
      </div>

      <div class="rfx-col">
        <div class="rfx-head">Site Office</div>
        <ul class="rfx-contact">
          <li><span>📍</span> Building 2, Plaisance Park Industrial Estate, Claxton Bay, Trinidad</li>
          <li><span>📞</span> <a href="tel:+18682804598">+1 (868) 280-4598</a></li>
          <li><span>✉️</span> <a href="mailto:training@rhatt.com">training@rhatt.com</a></li>
          <li><span>🕗</span> Mon – Fri · 8:00 a.m. – 4:00 p.m.</li>
        </ul>
        <div class="rfx-social">
          <a href="https://www.facebook.com/radianhaltd/" aria-label="Facebook" target="_blank" rel="noopener">f</a>
          <a href="https://www.instagram.com/radianhaltd/" aria-label="Instagram" target="_blank" rel="noopener">ig</a>
          <a href="https://tt.linkedin.com/company/radian-h-a-limited" aria-label="LinkedIn" target="_blank" rel="noopener">in</a>
          <a href="https://www.youtube.com/@RadianH.A.Limited" aria-label="YouTube" target="_blank" rel="noopener">yt</a>
        </div>
      </div>

    </div>
  </div>
  <div class="rfx-bar">
    <div class="rfx-bar-inner">
      <span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Radian H.A. Limited Training. All rights reserved.</span>
      <span class="rfx-motto">Built like a scaffold — level, braced, inspected.</span>
      <span class="rfx-credit">Website by <a href="https://piercedoman.com" target="_blank" rel="noopener noreferrer">Pierce Doman</a></span>
      <button class="rfx-top" onclick="window.scrollTo({top:0,behavior:'smooth'})">&uarr; To Base</button>
    </div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
