<?php
// Veritabanı ayarları (XAMPP varsayılanı)
$db = new PDO('mysql:host=localhost;dbname=danismanlik;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);
$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? ''))) {
    http_response_code(403); exit('Geçersiz istek.');
}

function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function post($k) { return is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : ''; }
function csrf() { return '<input type="hidden" name="csrf" value="' . e($_SESSION['csrf']) . '">'; }
function git($url, $mesaj = '') { if ($mesaj) $_SESSION['mesaj'] = $mesaj; header("Location: $url"); exit; }
function giris_gerekli($rol = null) {
    // Rol her istekte veritabanından okunur; silinen kullanıcının oturumu düşer
    $u = q('SELECT id, ad, rol FROM kullanicilar WHERE id = ?', [$_SESSION['uid'] ?? 0])->fetch();
    if (!$u) git('index.php');
    if ($rol && $u['rol'] !== $rol) { http_response_code(403); exit('Bu sayfaya yetkiniz yok.'); }
    return $u;
}
function ust($baslik, $u = null) {
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>' . e($baslik) . '</title><link rel="stylesheet" href="style.css"></head><body><header><b>Akademik Danışmanlık Randevu Sistemi</b>';
    if ($u) {
        echo '<nav>' . e($u['ad']) . ' (' . e($u['rol']) . ') · <a href="panel.php">Randevular</a>';
        if ($u['rol'] === 'admin') echo ' · <a href="admin.php">Kullanıcılar</a>';
        echo '<form method="post" action="cikis.php">' . csrf() . '<button>Çıkış</button></form></nav>';
    }
    echo '</header><main><h1>' . e($baslik) . '</h1>';
    if (!empty($_SESSION['mesaj'])) { echo '<p class="mesaj">' . e($_SESSION['mesaj']) . '</p>'; unset($_SESSION['mesaj']); }
}
function alt() { echo '</main></body></html>'; }
function kullanici_hatasi($ad, $eposta, $sifre, $sifreZorunlu = true) {
    if (mb_strlen($ad) < 3 || mb_strlen($ad) > 100) return 'Ad soyad 3-100 karakter olmalı.';
    if (!filter_var($eposta, FILTER_VALIDATE_EMAIL) || strlen($eposta) > 150) return 'Geçerli bir e-posta girin.';
    if (($sifreZorunlu || $sifre !== '') && strlen($sifre) < 8) return 'Şifre en az 8 karakter olmalı.';
    return null;
}
