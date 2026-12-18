<section class="page-head"><div class="wrap"><h1><?= e(setting('about_title')) ?></h1></div></section>
<section class="section"><div class="wrap split">
  <div class="prose"><?= setting('about_content') /* yönetici tarafından girilen HTML */ ?></div>
  <?php if (setting('about_image')): ?><img class="cover" src="<?= e(img(setting('about_image'))) ?>" alt="" loading="lazy"><?php endif; ?>
</div></section>
