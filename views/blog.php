<section class="page-head"><div class="wrap"><h1>Blog</h1></div></section>
<section class="section"><div class="wrap">
<?php if (!$posts): ?><p>Henüz yazı yayımlanmadı.</p><?php else: ?>
<div class="grid g3">
<?php foreach ($posts as $p): ?>
  <article class="card">
    <?php if ($p['image']): ?><a href="<?= e(url('blog/' . $p['slug'])) ?>"><img src="<?= e(img($p['image'])) ?>" alt="" loading="lazy"></a><?php endif; ?>
    <time datetime="<?= e(substr($p['created_at'], 0, 10)) ?>"><?= e(date('d.m.Y', strtotime($p['created_at']))) ?></time>
    <h3><a href="<?= e(url('blog/' . $p['slug'])) ?>"><?= e($p['title']) ?></a></h3>
    <p><?= e($p['excerpt']) ?></p>
  </article>
<?php endforeach; ?>
</div><?php endif; ?>
</div></section>
