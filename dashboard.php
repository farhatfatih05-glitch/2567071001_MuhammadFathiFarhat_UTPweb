<?php
require 'koneksi.php'; cek();
$t = mysqli_fetch_row(mysqli_query($conn, 'SELECT COUNT(*), COALESCE(SUM(jumlah),0) FROM peminjaman'));
$kal = mysqli_fetch_row(mysqli_query($conn, "SELECT COUNT(*) FROM peminjaman WHERE kondisi='Perlu Kalibrasi'"));
head('Dashboard'); navbar();
?>
<main class="wrap">
  <section class="intro">
    <h1>Halo, <?= h($_SESSION['nama']) ?></h1>
    <p>Kelola peminjaman alat praktikum. Baca <a href="#tata-tertib">tata tertib</a> sebelum mencatat peminjaman.</p>
  </section>

  <section class="stats">
    <div class="card stat"><span class="badge">Total</span><h3>Transaksi</h3><p class="angka"><?= $t[0] ?></p></div>
    <div class="card stat"><span class="badge">Unit</span><h3>Unit Dipinjam</h3><p class="angka"><?= $t[1] ?></p></div>
    <div class="card stat"><span class="badge warn">Cek</span><h3>Perlu Kalibrasi</h3><p class="angka"><?= $kal[0] ?></p></div>
  </section>

  <aside id="tata-tertib" class="card box">
    <h2>Tata Tertib Peminjaman</h2>
    <ol>
      <li>Peminjam wajib dicatat oleh asisten lab.</li>
      <li>Periksa kondisi alat sebelum dibawa.</li>
      <li>Kembalikan alat dalam keadaan lengkap.</li>
    </ol>
  </aside>
  <aside class="card box">
    <h2>Kategori Alat</h2>
    <ul>
      <?php foreach ($KATEGORI as $k): ?><li><?= $k ?></li><?php endforeach; ?>
    </ul>
  </aside>

  <article class="card jadwal">
    <h2>Jadwal Piket Asisten</h2>
    <div class="scroll">
    <table>
      <thead>
        <tr><th rowspan="2">Hari</th><th colspan="2">Sesi</th><th rowspan="2">Penanggung Jawab</th></tr>
        <tr><th>Sesi Pagi</th><th>Sesi Siang</th></tr>
      </thead>
      <tbody>
        <tr><td>Senin - Rabu</td><td>08:00 - 11:30 WIB</td><td>13:00 - 16:00 WIB</td><td>Asisten Divisi Jaringan</td></tr>
        <tr><td>Kamis - Jumat</td><td>08:00 - 11:00 WIB</td><td>13:30 - 16:00 WIB</td><td>Asisten Divisi Pemrograman</td></tr>
      </tbody>
      <tfoot><tr><td colspan="4">Catatan: Peminjaman di luar jam operasional wajib izin Kepala Lab.</td></tr></tfoot>
    </table>
    </div>
  </article>
</main>
<?php foot(); ?>
