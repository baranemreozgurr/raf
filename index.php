<?php
require __DIR__ . '/includes/helpers.php';

$route = trim($_GET['route'] ?? '', '/');
$route = preg_replace('#^index\.php/?#', '', $route);

function render($view, $vars = []) {
    extract($vars);
    $route = $GLOBALS['route'];
    include __DIR__ . '/views/header.php';
    include __DIR__ . '/views/' . $view . '.php';
    include __DIR__ . '/views/footer.php';
}

function handle_contact($route) {
    csrf_check();
    $back = url($route) . '#iletisim-form';
    if (!empty($_POST['website'])) redirect($back);              // bot tuzağı (honeypot)
    if (time() - ($_SESSION['last_msg'] ?? 0) < 30) { flash('Lütfen bir dakika sonra tekrar deneyin.', 'err'); redirect($back); }
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? ''); $body = trim($_POST['body'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '') {
        flash('Lütfen adınızı, geçerli bir e-posta adresini ve konuyu girin.', 'err'); redirect($back);
    }
    $name = mb_substr($name, 0, 120); $subject = mb_substr($subject, 0, 200); $body = mb_substr($body, 0, 5000);
    db()->prepare('INSERT INTO messages(name,email,subject,body,created_at) VALUES(?,?,?,?,?)')
        ->execute([$name, $email, $subject, $body, date('Y-m-d H:i:s')]);
    $_SESSION['last_msg'] = time();
    $to = setting('notify_email');
    if ($to && filter_var($to, FILTER_VALIDATE_EMAIL)) {
        $hdr = 'From: ' . $to . "\r\nReply-To: " . str_replace(["\r", "\n"], '', $email) . "\r\nContent-Type: text/plain; charset=UTF-8";
        @mail($to, '=?UTF-8?B?' . base64_encode('Web sitesi: ' . $subject) . '?=', "Ad: $name\nE-posta: $email\n\n$body", $hdr);
    }
    flash('Mesajınız alındı. En kısa sürede dönüş yapacağız.');
    redirect($back);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($route === 'iletisim' || $route === '')) handle_contact($route);

if ($route === '') {
    render('home', [
        'page_title' => setting('site_name') . ' – ' . setting('tagline'),
        'slides' => db()->query('SELECT * FROM slides ORDER BY sort, id')->fetchAll(),
        'services' => db()->query('SELECT * FROM services ORDER BY sort, id')->fetchAll(),
        'projects' => db()->query('SELECT * FROM projects ORDER BY sort, id')->fetchAll(),
        'testimonials' => db()->query('SELECT * FROM testimonials ORDER BY sort, id')->fetchAll(),
    ]);
} elseif ($route === 'hizmetlerimiz') {
    render('services', ['page_title' => 'Hizmetlerimiz – ' . setting('site_name'),
        'services' => db()->query('SELECT * FROM services ORDER BY sort, id')->fetchAll()]);
} elseif ($route === 'hakkimizda') {
    render('about', ['page_title' => 'Hakkımızda – ' . setting('site_name')]);
} elseif ($route === 'blog') {
    render('blog', ['page_title' => 'Blog – ' . setting('site_name'),
        'posts' => db()->query('SELECT * FROM posts WHERE published = 1 ORDER BY created_at DESC, id DESC')->fetchAll()]);
} elseif (preg_match('#^blog/([a-z0-9-]+)$#', $route, $m)) {
    $st = db()->prepare('SELECT * FROM posts WHERE slug = ? AND published = 1');
    $st->execute([$m[1]]);
    $post = $st->fetch();
    if ($post) render('post', ['page_title' => $post['title'] . ' – ' . setting('site_name'), 'page_desc' => $post['excerpt'], 'post' => $post]);
    else { http_response_code(404); render('404', ['page_title' => 'Sayfa bulunamadı']); }
} elseif ($route === 'iletisim') {
    render('contact', ['page_title' => 'İletişim – ' . setting('site_name')]);
} else {
    http_response_code(404);
    render('404', ['page_title' => 'Sayfa bulunamadı – ' . setting('site_name')]);
}
