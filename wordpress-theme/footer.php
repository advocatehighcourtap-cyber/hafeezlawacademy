<?php if (!defined('ABSPATH')) exit; ?>
<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <div class="footer-brand">NLAC</div>
      <p class="footer-text">National Law Academy Center. Founded by Advocate Hafeez Mohammed, B.Com., B.L. Chambers: Hafeez Law Associates, Chinna Bazar, Nellore, Andhra Pradesh 524001.</p>
      <div class="footer-links">
        <a href="mailto:info@nlac.in">✉ info@nlac.in</a>
        <a href="https://www.youtube.com/@advocatehafeez1" target="_blank" rel="noopener">▶ @advocatehafeez1</a>
        <a href="https://wa.me/917997660786" target="_blank" rel="noopener">WhatsApp +91 79976 60786</a>
      </div>
    </div>
    <div>
      <div class="footer-label">Desk</div>
      <div class="footer-links" style="margin-top:12px">
        <a href="<?php echo esc_url(home_url('/section/supreme-court/')); ?>">Supreme Court</a>
        <a href="<?php echo esc_url(home_url('/section/high-court/')); ?>">High Courts</a>
        <a href="<?php echo esc_url(home_url('/section/criminal/')); ?>">Criminal</a>
        <a href="<?php echo esc_url(home_url('/section/constitutional/')); ?>">Constitutional</a>
        <a href="<?php echo esc_url(home_url('/section/tax/')); ?>">Tax</a>
        <a href="<?php echo esc_url(home_url('/section/civil/')); ?>">Civil</a>
        <a href="<?php echo esc_url(home_url('/section/opinions/')); ?>">Opinions</a>
        <a href="<?php echo esc_url(home_url('/videos/')); ?>">Videos</a>
        <a href="<?php echo esc_url(home_url('/about/')); ?>">About</a>
      </div>
    </div>
    <div>
      <div class="footer-label">Academy briefing</div>
      <p class="footer-text">Holdings and lectures. One letter, weekdays.</p>
      <form class="newsletter" action="#" method="post">
        <input type="email" required placeholder="you@chambers.in" aria-label="Email">
        <button type="submit">Subscribe</button>
      </form>
    </div>
  </div>
  <div class="copyright">© <?php echo esc_html(date('Y')); ?> National Law Academy Center. Independent academy. Not legal advice.</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
