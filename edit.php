<?php
require 'koneksi.php'; cek();
$id = (int)($_GET['id'] ?? 0);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode = trim($_POST['kode_alat']); $nama = trim($_POST['nama_alat']); $kat = $_POST['kategori'];
  $jml = (int)$_POST['jumlah']; $kondisi = $_POST['kondisi'];
  $perl = implode(', ', $_POST['perlengkapan'] ?? []);
  $tgl = $_POST['tanggal_pinjam']; $jam = $_POST['jam_pinjam'];
  $s = mysqli_prepare($conn, 'UPDATE peminjaman SET kode_alat=?,nama_alat=?,kategori=?,jumlah=?,kondisi=?,perlengkapan=?,tanggal_pinjam=?,jam_pinjam=? WHERE id=?');
  mysqli_stmt_bind_param($s, 'sssissssi', $kode, $nama, $kat, $jml, $kondisi, $perl, $tgl, $jam, $id);
  mysqli_stmt_execute($s);
  header('Location: index.php'); exit;
}
$s = mysqli_prepare($conn, 'SELECT * FROM peminjaman WHERE id = ?');
mysqli_stmt_bind_param($s, 'i', $id); mysqli_stmt_execute($s);
$d = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
if (!$d) { header('Location: index.php'); exit; }
$dipilih = array_map('trim', explode(',', $d['perlengkapan']));
head('Edit Data'); navbar();
?>
<main class="wrap"><section class="card"><h1>Edit Peminjaman</h1>
  <form method="POST">
    <input type="hidden" name="petugas" value="<?= h($_SESSION['nama']) ?>">
    <fieldset><legend>Data Peminjaman</legend>
      <div class="grid2">
        <label>Kode Alat
          <input type="text" name="kode_alat" list="kode" value="<?= h($d['kode_alat']) ?>" required>
          <datalist id="kode"><option value="LAB-PRJ-01"><option value="LAB-RTR-02"><option value="LAB-LAN-03"><option value="LAB-MTR-04"></datalist>
        </label>
        <label>Nama Alat <input type="text" name="nama_alat" value="<?= h($d['nama_alat']) ?>" required></label>
        <label>Kategori
          <select name="kategori" required>
            <option value="">-- Pilih --</option>
            <?php foreach ($KATEGORI as $k): ?>
              <option value="<?= $k ?>" <?= $d['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label>Jumlah Unit <input type="number" name="jumlah" min="1" value="<?= h($d['jumlah']) ?>" required></label>
        <label>Tanggal Pinjam <input type="date" name="tanggal_pinjam" value="<?= h($d['tanggal_pinjam']) ?>" required></label>
        <label>Jam Pinjam <input type="time" name="jam_pinjam" value="<?= h(substr($d['jam_pinjam'], 0, 5)) ?>" required></label>
      </div>
    </fieldset>
    <fieldset><legend>Kondisi Alat</legend>
      <label class="inline"><input type="radio" name="kondisi" value="Baik" <?= $d['kondisi'] === 'Baik' ? 'checked' : '' ?> required> Baik</label>
      <label class="inline"><input type="radio" name="kondisi" value="Perlu Kalibrasi" <?= $d['kondisi'] === 'Perlu Kalibrasi' ? 'checked' : '' ?>> Perlu Kalibrasi</label>
    </fieldset>
    <fieldset><legend>Kelengkapan Tambahan</legend>
      <label class="inline"><input type="checkbox" name="perlengkapan[]" value="Kabel Power" <?= in_array('Kabel Power', $dipilih) ? 'checked' : '' ?>> Kabel Power</label>
      <label class="inline"><input type="checkbox" name="perlengkapan[]" value="Tas/Case" <?= in_array('Tas/Case', $dipilih) ? 'checked' : '' ?>> Tas/Case</label>
      <label class="inline"><input type="checkbox" name="perlengkapan[]" value="Manual Book" <?= in_array('Manual Book', $dipilih) ? 'checked' : '' ?>> Manual Book</label>
    </fieldset>
    <button class="btn" type="submit">Simpan Perubahan</button>
    <a class="btn ghost" href="index.php">Batal</a>
  </form>
</section></main>
<?php foot(); ?>
