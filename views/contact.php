<section class="page-head"><div class="wrap"><h1>İletişim</h1><p><?= e(setting('contact_sub')) ?></p></div></section>
<section class="section"><div class="wrap split">
  <div>
    <h2><?= e(setting('contact_title')) ?></h2>
    <p><a href="<?= e(setting('map_url')) ?>" target="_blank" rel="noopener"><?= e(setting('address')) ?></a></p>
    <p><a href="tel:<?= e(preg_replace('/[^+0-9]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
    <p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
    <?php if (setting('whatsapp')): ?><p><a class="btn" href="<?= e(setting('whatsapp')) ?>" target="_blank" rel="noopener">WhatsApp’tan yazın</a></p><?php endif; ?>
  </div>
  <div><?php include __DIR__ . '/contact_form.php'; ?></div>
</div></section>
