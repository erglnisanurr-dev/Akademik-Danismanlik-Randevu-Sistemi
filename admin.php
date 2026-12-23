<?php
require 'ortak.php';
$u = giris_gerekli('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)post('id');
    if (post('islem') === 'sil') {
        if ($id === (int)$u['id']) git('admin.php', 'Kendi hesabınızı silemezsiniz.');
        q('DELETE FROM kullanicilar WHERE id = ?', [$id]);
        git('admin.php', 'Kullanıcı silindi.');
    }
    $ad = post('ad'); $eposta = post('eposta'); $sifre = (string)($_POST['sifre'] ?? ''); $rol = post('rol');
    if ($h = kullanici_hatasi($ad, $eposta, $sifre, !$id)) git('admin.php', $h);
    if (q('SELECT 1 FROM kullanicilar WHERE eposta = ? AND id <> ?', [$eposta, $id])->fetch()) git('admin.php', 'Bu e-posta zaten kayıtlı.');
    if ($id) {
        q('UPDATE kullanicilar SET ad = ?, eposta = ? WHERE id = ?', [$ad, $eposta, $id]);
        if ($sifre !== '') q('UPDATE kullanicilar SET sifre = ? WHERE id = ?', [password_hash($sifre, PASSWORD_DEFAULT), $id]);
        git('admin.php', 'Kullanıcı güncellendi.');
    }
    if (!in_array($rol, ['admin', 'hoca', 'ogrenci'], true)) git('admin.php', 'Geçersiz rol.');
    q('INSERT INTO kullanicilar (ad, eposta, sifre, rol) VALUES (?, ?, ?, ?)', [$ad, $eposta, password_hash($sifre, PASSWORD_DEFAULT), $rol]);
    git('admin.php', 'Kullanıcı eklendi.');
}
$d = q('SELECT * FROM kullanicilar WHERE id = ?', [(int)($_GET['duzenle'] ?? 0)])->fetch() ?: null;
ust('Kullanıcılar', $u);
?>
<form method="post" action="admin.php" class="kart"><?= csrf() ?><input type="hidden" name="id" value="<?= e($d['id'] ?? 0) ?>">
  <label>Ad soyad <input name="ad" required value="<?= e($d['ad'] ?? '') ?>"></label>
  <label>E-posta <input type="email" name="eposta" required value="<?= e($d['eposta'] ?? '') ?>"></label>
  <label>Şifre <?= $d ? '(boşsa değişmez)' : '' ?> <input type="password" name="sifre" <?= $d ? '' : 'required' ?> minlength="8"></label>
  <?php if (!$d): ?><label>Rol <select name="rol"><option>ogrenci</option><option>hoca</option><option>admin</option></select></label><?php endif ?>
  <button><?= $d ? 'Güncelle' : 'Ekle' ?></button>
</form>
<table><tr><th>Ad</th><th>E-posta</th><th>Rol</th><th>İşlem</th></tr>
<?php foreach (q('SELECT * FROM kullanicilar ORDER BY rol, ad') as $k): ?>
<tr><td><?= e($k['ad']) ?></td><td><?= e($k['eposta']) ?></td><td><?= e($k['rol']) ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= e($k['id']) ?>"><a href="?duzenle=<?= e($k['id']) ?>">Düzenle</a> <button name="islem" value="sil" onclick="return confirm('Kullanıcı ve randevuları silinsin mi?')">Sil</button></form></td></tr>
<?php endforeach ?>
</table>
<?php alt();
