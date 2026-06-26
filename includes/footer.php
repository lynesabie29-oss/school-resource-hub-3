</main>
<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div>
        <h4><?= e(setting('site_name', SITE_NAME)) ?></h4>
        <p style="margin:0;max-width:340px"><?= e(setting('site_tagline','A modern hub for students and teachers to share academic resources.')) ?></p>
      </div>
      <div>
        <h4>Explore</h4>
        <ul>
          <li><a href="<?= SITE_URL ?>/resources.php">All resources</a></li>
          <li><a href="<?= SITE_URL ?>/resources.php?type=notes">Notes</a></li>
          <li><a href="<?= SITE_URL ?>/resources.php?type=past_paper">Past papers</a></li>
        </ul>
      </div>
      <div>
        <h4>Account</h4>
        <ul>
          <li><a href="<?= SITE_URL ?>/login.php">Login</a></li>
          <li><a href="<?= SITE_URL ?>/register.php">Register</a></li>
          <li><a href="<?= SITE_URL ?>/forgot-password.php">Forgot password</a></li>
        </ul>
      </div>
      <div>
        <h4>Support</h4>
        <ul>
          <li><a href="<?= SITE_URL ?>/contact.php">Contact</a></li>
        </ul>
      </div>
    </div>
    <div class="footer-bottom">© <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</div>
  </div>
</footer>
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
