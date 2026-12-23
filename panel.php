<?php
require 'ortak.php';
$u = giris_gerekli();
$rol = $u['rol'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $islem = post('islem'); $id = (int)post('id');

    if ($rol === 'ogrenci' && $islem === 'kaydet') {
        $hoca = (int)post('hoca'); $konu = post('konu');
        $t = DateTime::createFromFormat('Y-m-d\TH:i', post('tarih'));
        if (!$t || $t->format('Y-m-d\TH:i') !== post('tarih') || $t <= new DateTime()) git('panel.php', 'Gelecekte geçerli bir tarih seçin.');
        if (mb_strlen($konu) < 3 || mb_strlen($konu) > 200) git('panel.php', 'Konu 3-200 karakter olmalı.');
        if (!q('SELECT 1 FROM kullanicilar WHERE id = ? AND rol = "hoca"', [$hoca])->fetch()) git('panel.php', 'Geçersiz hoca.');
        $zaman = $t->format('Y-m-d H:i:00');
        if (q('SELECT 1 FROM randevular WHERE hoca_id = ? AND tarih = ? AND durum <> "reddedildi" AND id <> ?', [$hoca, $zaman, $id])->fetch())
            git('panel.php', 'Bu saat dolu, başka bir saat seçin.');
        if ($id) {
            $n = q('UPDATE randevular SET hoca_id = ?, tarih = ?, konu = ? WHERE id = ? AND ogrenci_id = ? AND durum = "bekliyor"', [$hoca, $zaman, $konu, $id, $u['id']])->rowCount();
            git('panel.php', $n ? 'Randevu güncellendi.' : 'Değişiklik yapılmadı.');
        }
        q('INSERT INTO randevular (ogrenci_id, hoca_id, tarih, konu) VALUES (?, ?, ?, ?)', [$u['id'], $hoca, $zaman, $konu]);
        git('panel.php', 'Randevu talebi oluşturuldu.');
    }
    if ($islem === 'sil' && $rol === 'ogrenci') {
        q('DELETE FROM randevular WHERE id = ? AND ogrenci_id = ? AND durum = "bekliyor"', [$id, $u['id']]);
        git('panel.php', 'Randevu silindi.');
    }
    if ($islem === 'sil' && $rol === 'admin') {
        q('DELETE FROM randevular WHERE id = ?', [$id]);
        git('panel.php', 'Randevu silindi.');
    }
    if ($rol === 'hoca') {
        if (!q('SELECT 1 FROM randevular WHERE id = ? AND hoca_id = ?', [$id, $u['id']])->fetch()) git('panel.php', 'Yetkisiz işlem.');
        if ($islem === 'durum' && in_array(post('durum'), ['onaylandi', 'reddedildi'], true)) {
            q('UPDATE randevular SET durum = ? WHERE id = ? AND durum = "bekliyor"', [post('durum'), $id]);
            git('panel.php', 'Durum güncellendi.');
        }
        if ($islem === 'not') {
            $not = post('not');
            if (!q('SELECT 1 FROM randevular WHERE id = ? AND durum = "onaylandi"', [$id])->fetch()) git('panel.php', 'Not yalnızca onaylı randevuya eklenir.');
            if (mb_strlen($not) > 2000) git('panel.php', 'Not en fazla 2000 karakter olabilir.');
            if ($not === '') { q('DELETE FROM gorusme_notlari WHERE randevu_id = ?', [$id]); git('panel.php', 'Not silindi.'); }
            q('INSERT INTO gorusme_notlari (randevu_id, icerik) VALUES (?, ?) ON DUPLICATE KEY UPDATE icerik = ?', [$id, $not, $not]);
            git('panel.php', 'Not kaydedildi.');
        }
    }
    git('panel.php', 'Geçersiz işlem.');
}

$durum = is_string($_GET['durum'] ?? null) ? $_GET['durum'] : '';
$ara = is_string($_GET['ara'] ?? null) ? trim($_GET['ara']) : '';
$sql = 'SELECT r.*, o.ad AS ogrenci, h.ad AS hoca, n.icerik FROM randevular r
        JOIN kullanicilar o ON o.id = r.ogrenci_id JOIN kullanicilar h ON h.id = r.hoca_id
        LEFT JOIN gorusme_notlari n ON n.randevu_id = r.id WHERE 1=1';
$p = [];
if ($rol !== 'admin') { $sql .= $rol === 'hoca' ? ' AND r.hoca_id = ?' : ' AND r.ogrenci_id = ?'; $p[] = $u['id']; }
if ($durum !== '') { $sql .= ' AND r.durum = ?'; $p[] = $durum; }
if ($ara !== '') { $sql .= ' AND r.konu LIKE ?'; $p[] = "%$ara%"; }
$liste = q("$sql ORDER BY r.tarih", $p)->fetchAll();

ust('Randevular', $u);
if ($rol === 'ogrenci') {
    $d = q('SELECT * FROM randevular WHERE id = ? AND ogrenci_id = ? AND durum = "bekliyor"', [(int)($_GET['duzenle'] ?? 0), $u['id']])->fetch() ?: null; ?>
<form method="post" action="panel.php" class="kart"><?= csrf() ?><input type="hidden" name="islem" value="kaydet"><input type="hidden" name="id" value="<?= e($d['id'] ?? 0) ?>">
  <label>Hoca <select name="hoca" required><?php foreach (q('SELECT id, ad FROM kullanicilar WHERE rol = "hoca" ORDER BY ad') as $h): ?>
    <option value="<?= e($h['id']) ?>" <?= ($d['hoca_id'] ?? 0) == $h['id'] ? 'selected' : '' ?>><?= e($h['ad']) ?></option><?php endforeach ?></select></label>
  <label>Tarih ve saat <input type="datetime-local" name="tarih" required value="<?= $d ? e(date('Y-m-d\TH:i', strtotime($d['tarih']))) : '' ?>"></label>
  <label>Konu <input name="konu" required minlength="3" maxlength="200" value="<?= e($d['konu'] ?? '') ?>"></label>
  <button><?= $d ? 'Güncelle' : 'Randevu al' ?></button>
</form>
<?php } ?>
<form class="filtre">
  <input name="ara" placeholder="Konu ara" value="<?= e($ara) ?>">
  <select name="durum"><option value="">Tüm durumlar</option><?php foreach (['bekliyor','onaylandi','reddedildi'] as $s): ?>
    <option <?= $durum === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?></select>
  <button>Filtrele</button>
</form>
<table><tr><th>Tarih</th><th>Öğrenci</th><th>Hoca</th><th>Konu</th><th>Durum</th><th>Görüşme notu</th><th>İşlem</th></tr>
<?php foreach ($liste as $r): ?>
<tr><td><?= e(date('d.m.Y H:i', strtotime($r['tarih']))) ?></td><td><?= e($r['ogrenci']) ?></td><td><?= e($r['hoca']) ?></td><td><?= e($r['konu']) ?></td>
<td class="<?= e($r['durum']) ?>"><?= e($r['durum']) ?></td>
<td><?php if ($rol === 'hoca' && $r['durum'] === 'onaylandi'): ?>
  <form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= e($r['id']) ?>"><textarea name="not" maxlength="2000"><?= e($r['icerik']) ?></textarea><button name="islem" value="not">Notu kaydet</button></form>
<?php else: echo nl2br(e($r['icerik'])); endif ?></td>
<td><form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= e($r['id']) ?>">
<?php if ($rol === 'hoca' && $r['durum'] === 'bekliyor'): ?><input type="hidden" name="islem" value="durum"><button name="durum" value="onaylandi">Onayla</button> <button name="durum" value="reddedildi">Reddet</button>
<?php elseif ($rol === 'admin' || ($rol === 'ogrenci' && $r['durum'] === 'bekliyor')): ?>
<?php if ($rol === 'ogrenci'): ?><a href="?duzenle=<?= e($r['id']) ?>">Düzenle</a> <?php endif ?><button name="islem" value="sil" onclick="return confirm('Silinsin mi?')">Sil</button>
<?php endif ?></form></td></tr>
<?php endforeach ?>
<?php if (!$liste): ?><tr><td colspan="7">Kayıt bulunamadı.</td></tr><?php endif ?>
</table>
<?php alt();
