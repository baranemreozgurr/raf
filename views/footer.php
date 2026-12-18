</main>
<footer class="site-footer"><div class="wrap cols">
  <div>
    <?php if (setting('logo')): ?><img class="flogo" src="<?= e(img(setting('logo'))) ?>" alt=""><?php endif; ?>
    <p><?= e(setting('tagline')) ?></p>
  </div>
  <div>
    <h4>İletişim</h4>
    <p><a href="<?= e(setting('map_url')) ?>" target="_blank" rel="noopener"><?= e(setting('address')) ?></a></p>
    <p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
    <p><a href="tel:<?= e(preg_replace('/[^+0-9]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
  </div>
  <div>
    <h4>Sayfalar</h4>
    <p><a href="<?= e(url()) ?>">Anasayfa</a></p>
    <p><a href="<?= e(url('hizmetlerimiz')) ?>">Hizmetlerimiz</a></p>
    <p><a href="<?= e(url('hakkimizda')) ?>">Hakkımızda</a></p>
    <p><a href="<?= e(url('iletisim')) ?>">İletişim</a></p>
  </div>
  <div>
    <h4>Sosyal medya</h4>
    <?php if (setting('instagram')): ?><p><a href="<?= e(setting('instagram')) ?>" target="_blank" rel="noopener">Instagram</a></p><?php endif; ?>
    <?php if (setting('whatsapp')): ?><p><a href="<?= e(setting('whatsapp')) ?>" target="_blank" rel="noopener">WhatsApp</a></p><?php endif; ?>
  </div>
</div>
<div class="wrap copy"><?= e(setting('footer_text')) ?></div>
</footer>
<script src="<?= e(url('assets/js/site.js')) ?>"></script>
</body>
</html>
