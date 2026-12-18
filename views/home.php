<?php if ($slides): ?>
<section class="slider" aria-roledescription="carousel" aria-label="Öne çıkanlar">
  <?php foreach ($slides as $i => $s): ?>
  <div class="slide<?= $i === 0 ? ' on' : '' ?>" style="background-image:url('<?= e(img($s['image'])) ?>')">
    <div class="wrap">
      <?php if ($s['subtitle']): ?><p class="kicker"><?= e($s['subtitle']) ?></p><?php endif; ?>
      <h2><?= e($s['title']) ?></h2>
      <?php if ($s['button_text']): ?><a class="btn" href="<?= e(preg_match('#^https?://#', $s['button_link']) ? $s['button_link'] : url($s['button_link'])) ?>"><?= e($s['button_text']) ?></a><?php endif; ?>
    </div>
  </div>
  <?php endforeach; ?>
  <?php if (count($slides) > 1): ?><div class="dots"><?php foreach ($slides as $i => $s): ?><button type="button" aria-label="Slayt <?= $i + 1 ?>"<?= $i === 0 ? ' class="on"' : '' ?>></button><?php endforeach; ?></div><?php endif; ?>
</section>
<?php endif; ?>

<section class="section intro"><div class="wrap split">
  <div>
    <h1 class="h-beam"><?= e(setting('intro_title')) ?></h1>
    <h2 class="sub"><?= e(setting('services_title')) ?></h2>
    <p><?= e(setting('services_sub')) ?></p>
    <ul class="checks"><?php foreach ($services as $s): ?><li><?= e($s['title']) ?></li><?php endforeach; ?></ul>
    <a class="btn" href="<?= e(url('hizmetlerimiz')) ?>">Hizmetlerimiz</a>
  </div>
  <?php if (setting('intro_image')): ?><img class="cover" src="<?= e(img(setting('intro_image'))) ?>" alt="" loading="lazy"><?php endif; ?>
</div></section>

<?php if ($testimonials): ?>
<section class="section alt"><div class="wrap">
  <h2 class="h-beam"><?= e(setting('testimonials_title')) ?></h2>
  <div class="grid g3">
  <?php foreach ($testimonials as $t): ?>
    <figure class="quote">
      <blockquote>“<?= e($t['body']) ?>”</blockquote>
      <figcaption>
        <?php if ($t['image']): ?><img src="<?= e(img($t['image'])) ?>" alt="" loading="lazy"><?php endif; ?>
        <span><strong><?= e($t['name']) ?></strong><br><?= e($t['company']) ?></span>
      </figcaption>
    </figure>
  <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<?php if ($projects): ?>
<section class="section"><div class="wrap">
  <h2 class="h-beam"><?= e(setting('projects_title')) ?></h2>
  <div class="gallery">
  <?php foreach ($projects as $p): ?>
    <a href="<?= e(img($p['image'])) ?>" data-lightbox><img src="<?= e(img($p['image'])) ?>" alt="<?= e($p['title']) ?>" loading="lazy"></a>
  <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<section class="section dark"><div class="wrap split">
  <div>
    <h2 class="h-beam"><?= e(setting('contact_title')) ?></h2>
    <p><?= e(setting('contact_sub')) ?></p>
    <p><a href="<?= e(setting('map_url')) ?>" target="_blank" rel="noopener"><?= e(setting('address')) ?></a></p>
    <p><a href="tel:<?= e(preg_replace('/[^+0-9]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a></p>
    <p><a href="mailto:<?= e(setting('email')) ?>"><?= e(setting('email')) ?></a></p>
    <p class="tag">“<?= e(setting('tagline')) ?>”</p>
  </div>
  <div><?php include __DIR__ . '/contact_form.php'; ?></div>
</div></section>
