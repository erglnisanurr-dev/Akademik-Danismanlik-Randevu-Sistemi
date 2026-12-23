<?php
require 'ortak.php';
if (isset($_SESSION['uid'])) git('panel.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eposta = post('eposta'); $sifre = (string)($_POST['sifre'] ?? '');
    if (post('islem') === 'kayit') {
        $ad = post('ad');
        if ($h = kullanici_hatasi($ad, $eposta, $sifre)) git('index.php', $h);
        if (q('SELECT 1 FROM kullanicilar WHERE eposta = ?', [$eposta])->fetch()) git('index.php', 'Bu e-posta zaten kayıtlı.');
        q('INSERT INTO kullanicilar (ad, eposta, sifre, rol) VALUES (?, ?, ?, "ogrenci")', [$ad, $eposta, password_hash($sifre, PASSWORD_DEFAULT)]);
        git('index.php', 'Kayıt başarılı, giriş yapabilirsiniz.');
    }
    $k = q('SELECT id, sifre FROM kullanicilar WHERE eposta = ?', [$eposta])->fetch();
    if ($k && password_verify($sifre, $k['sifre'])) {
        session_regenerate_id(true);
        $_SESSION['uid'] = $k['id'];
        git('panel.php');
    }
    git('index.php', 'E-posta veya şifre hatalı.');
}
ust('Giriş');
?>
<form method="post" class="kart"><?= csrf() ?>
  <label>E-posta <input type="email" name="eposta" required></label>
  <label>Şifre <input type="password" name="sifre" required></label>
  <button>Giriş yap</button>
</form>
<h2>Öğrenci kaydı</h2>
<form method="post" class="kart"><?= csrf() ?><input type="hidden" name="islem" value="kayit">
  <label>Ad soyad <input name="ad" required minlength="3" maxlength="100"></label>
  <label>E-posta <input type="email" name="eposta" required maxlength="150"></label>
  <label>Şifre (en az 8) <input type="password" name="sifre" required minlength="8"></label>
  <button>Kayıt ol</button>
</form>
<?php alt();
