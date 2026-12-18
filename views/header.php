<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title ?? setting('site_name')) ?></title>
<meta name="description" content="<?= e($page_desc ?? setting('meta_desc')) ?>">
<?php if (setting('logo')): ?><link rel="icon" href="<?= e(img(setting('logo'))) ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@500;600;700&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
<style>:root{--primary:<?= e(setting('color_primary', '#f26a21')) ?>;--dark:<?= e(setting('color_dark', '#16306b')) ?>}</style>
</head>
<body>
<div class="topbar"><div class="wrap">
  <span><?= e(setting('address')) ?></span>
  <a href="tel:<?= e(preg_replace('/[^+0-9]/', '', setting('phone'))) ?>"><?= e(setting('phone')) ?></a>
</div></div>
<header class="site-header"><div class="wrap">
  <a class="brand" href="<?= e(url()) ?>">
    <?php if (setting('logo')): ?><img src="<?= e(img(setting('logo'))) ?>" alt="<?= e(setting('site_name')) ?>"><?php else: ?><?= e(setting('site_name')) ?><?php endif; ?>
  </a>
  <button class="nav-toggle" aria-label="Menüyü aç" aria-expanded="false" aria-controls="nav"><span></span><span></span><span></span></button>
  <nav id="nav">
    <?php foreach (['' => 'Anasayfa', 'hizmetlerimiz' => 'Hizmetlerimiz', 'hakkimizda' => 'Hakkımızda', 'blog' => 'Blog', 'iletisim' => 'İletişim'] as $r => $label): ?>
      <a href="<?= e(url($r)) ?>" <?= ($route === $r || ($r === 'blog' && strpos($route, 'blog/') === 0)) ? 'class="active"' : '' ?>><?= e($label) ?></a>
    <?php endforeach; ?>
  </nav>
</div></header>
<main>
