<?php $f = flash(); ?>
<form method="post" action="<?= e(url('iletisim')) ?>" id="iletisim-form" class="form">
  <?php if ($f): ?><p class="notice <?= $f[1] === 'err' ? 'err' : 'ok' ?>" role="status"><?= e($f[0]) ?></p><?php endif; ?>
  <?= csrf_field() ?>
  <div class="hp" aria-hidden="true"><label>Web sitesi <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
  <label>Adınız <input type="text" name="name" required maxlength="120"></label>
  <label>E-posta adresiniz <input type="email" name="email" required></label>
  <label>Konu <input type="text" name="subject" required maxlength="200"></label>
  <label>İletiniz (isteğe bağlı) <textarea name="body" rows="5" maxlength="5000"></textarea></label>
  <button class="btn" type="submit">Mesajı gönder</button>
</form>
