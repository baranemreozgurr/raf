<section class="page-head"><div class="wrap"><h1>Hizmetlerimiz</h1><p><?= e(setting('services_sub')) ?></p></div></section>
<section class="section"><div class="wrap grid g3">
<?php foreach ($services as $s): ?>
  <article class="card">
    <?php if ($s['image']): ?><img src="<?= e(img($s['image'])) ?>" alt="" loading="lazy"><?php endif; ?>
    <h3><?= e($s['title']) ?></h3>
    <p><?= e($s['description']) ?></p>
  </article>
<?php endforeach; ?>
</div>
<div class="wrap center"><a class="btn" href="<?= e(url('iletisim')) ?>">Teklif isteyin</a></div></section>
