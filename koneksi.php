<?php
if (session_status() === PHP_SESSION_NONE) session_start();
define('NAMA_LAB', 'SIM-LAB Ilmu Komputer');
$KATEGORI = ['Proyektor', 'Jaringan', 'Elektronik', 'Audio', 'Komputer'];
$conn = mysqli_connect('localhost', 'root', '', 'db_uap_simlab');
if (!$conn) die('Koneksi database gagal');

$no_global = 0;
function nomorGlobal() { global $no_global; return ++$no_global; }   // variable scope global
function nomorStatic() { static $n = 0; return ++$n; }               // variable scope static

function h($s) { return htmlspecialchars((string)$s); }
function cek() { if (!isset($_SESSION['id'])) { header('Location: auth.php'); exit; } }
function head($t) {
  echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>' . h($t) . ' - ' . NAMA_LAB . '</title><link rel="stylesheet" href="style.css"></head><body>';
}
function navbar() {
  $p = basename($_SERVER['PHP_SELF']); if ($p === 'edit.php') $p = 'index.php';
  $menu = ['dashboard.php' => 'Dashboard', 'index.php' => 'Data', 'tambah.php' => 'Tambah'];
  $l = '';
  foreach ($menu as $f => $n) $l .= '<a href="' . $f . '"' . ($p === $f ? ' class="active"' : '') . '>' . $n . '</a>';
  echo '<header class="top"><div class="brand"><img src="assets/logo.png" alt="Logo SIM-LAB" width="40" height="40"><span>' . NAMA_LAB . '</span></div>
  <nav>' . $l . '<a href="logout.php">Keluar (' . h($_SESSION['nama']) . ')</a></nav></header>';
}
function foot() {
  echo '<footer><p>&copy; 2026 ' . NAMA_LAB . ' &middot; <a href="https://www.unila.ac.id" target="_blank">Universitas Lampung</a></p></footer></body></html>';
}
