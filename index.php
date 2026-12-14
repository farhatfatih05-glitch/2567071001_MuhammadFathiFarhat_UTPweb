<?php
require 'koneksi.php'; cek();
$cari = trim($_GET['cari'] ?? ''); $kat = $_GET['kategori'] ?? '';
$like = '%' . $cari . '%';
$sql = 'SELECT * FROM peminjaman WHERE (kode_alat LIKE ? OR nama_alat LIKE ?)';
if ($kat !== '') {
  $s = mysqli_prepare($conn, $sql . ' AND kategori = ? ORDER BY id DESC');
  mysqli_stmt_bind_param($s, 'sss', $like, $like, $kat);
} else {
  $s = mysqli_prepare($conn, $sql . ' ORDER BY id DESC');
  mysqli_stmt_bind_param($s, 'ss', $like, $like);
}
mysqli_stmt_execute($s); $hasil = mysqli_stmt_get_result($s);
head('Data Peminjaman'); navbar();
?>
<main class="wrap">
  <section class="card">
    <h1>Data Peminjaman</h1>
    <form method="GET" class="cari">
      <fieldset><legend>Pencarian &amp; Filter</legend>
        <input type="search" name="cari" placeholder="Cari kode / nama alat" value="<?= h($cari) ?>">
        <select name="kategori">
          <option value="">Semua kategori</option>
          <?php foreach ($KATEGORI as $k): ?><option value="<?= $k ?>" <?= $kat === $k ? 'selected' : '' ?>><?= $k ?></option><?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Cari</button>
        <a class="btn ghost" href="index.php">Reset</a>
      </fieldset>
    </form>
    <div class="scroll">
    <table>
      <thead><tr><th>No</th><th>Kode</th><th>Nama Alat</th><th>Kategori</th><th>Jml</th><th>Kondisi</th><th>Perlengkapan</th><th>Tanggal</th><th>Jam</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php while ($r = mysqli_fetch_assoc($hasil)): ?>
        <tr>
          <td><?= nomorStatic() ?></td><td><?= h($r['kode_alat']) ?></td><td><?= h($r['nama_alat']) ?></td>
          <td><?= h($r['kategori']) ?></td><td><?= $r['jumlah'] ?></td><td><?= h($r['kondisi']) ?></td>
          <td><?= h($r['perlengkapan']) ?></td><td><?= $r['tanggal_pinjam'] ?></td><td><?= substr($r['jam_pinjam'], 0, 5) ?></td>
          <td class="aksi"><a href="edit.php?id=<?= $r['id'] ?>">Edit</a>
              <a class="hapus" href="hapus.php?id=<?= $r['id'] ?>">Hapus</a></td>
        </tr>
      <?php endwhile; ?>
      <?php if (nomorGlobal() && $no_global === 1 && !mysqli_num_rows($hasil)): ?>
        <tr><td colspan="10" class="kosong">Data tidak ditemukan.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
    </div>
  </section>
</main>
<?php foot(); ?>
