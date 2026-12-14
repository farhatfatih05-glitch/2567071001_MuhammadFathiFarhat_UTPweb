<?php
require 'koneksi.php'; cek();
$id = (int)($_GET['id'] ?? 0);

// Konfirmasi diterima (form POST) -> hapus data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $s = mysqli_prepare($conn, 'DELETE FROM peminjaman WHERE id = ?');
  mysqli_stmt_bind_param($s, 'i', $id); mysqli_stmt_execute($s);
  header('Location: index.php');
  exit;
}

// Tampilkan data yang akan dihapus
$s = mysqli_prepare($conn, 'SELECT kode_alat, nama_alat FROM peminjaman WHERE id = ?');
mysqli_stmt_bind_param($s, 'i', $id); mysqli_stmt_execute($s);
$r = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$r) { header('Location: index.php'); exit; }

head('Hapus Data'); navbar();
?>
<main class="wrap">
  <section class="card">
    <h2>Hapus Data Peminjaman</h2>
    <p>Yakin ingin menghapus <strong><?= h($r['nama_alat']) ?></strong> (<?= h($r['kode_alat']) ?>)? Data yang dihapus tidak dapat dikembalikan.</p>
    <form method="post" action="hapus.php?id=<?= $id ?>">
      <button type="submit" class="btn">Ya, Hapus</button>
      <a href="index.php" class="btn ghost">Batal</a>
    </form>
  </section>
</main>
<?php foot(); ?>
