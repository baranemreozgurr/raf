<section class="page-head"><div class="wrap"><h1><?= e($post['title']) ?></h1><p><?= e(date('d.m.Y', strtotime($post['created_at']))) ?></p></div></section>
<section class="section"><div class="wrap narrow">
  <?php if ($post['image']): ?><img class="cover" src="<?= e(img($post['image'])) ?>" alt=""><?php endif; ?>
  <div class="prose"><?= $post['content'] /* yönetici tarafından girilen HTML */ ?></div>
  <p><a href="<?= e(url('blog')) ?>">← Tüm yazılar</a></p>
</div></section>
