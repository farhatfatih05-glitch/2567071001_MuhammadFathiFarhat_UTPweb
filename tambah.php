<?php
require 'koneksi.php'; cek();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $kode = trim($_POST['kode_alat']); $nama = trim($_POST['nama_alat']); $kat = $_POST['kategori'];
  $jml = (int)$_POST['jumlah']; $kondisi = $_POST['kondisi'];
  $perl = implode(', ', $_POST['perlengkapan'] ?? []);
  $tgl = $_POST['tanggal_pinjam']; $jam = $_POST['jam_pinjam'];
  $s = mysqli_prepare($conn, 'INSERT INTO peminjaman (kode_alat,nama_alat,kategori,jumlah,kondisi,perlengkapan,tanggal_pinjam,jam_pinjam) VALUES (?,?,?,?,?,?,?,?)');
  mysqli_stmt_bind_param($s, 'sssissss', $kode, $nama, $kat, $jml, $kondisi, $perl, $tgl, $jam);
  mysqli_stmt_execute($s);
  header('Location: index.php'); exit;
}
head('Tambah Data'); navbar();
?>
<main class="wrap"><section class="card"><h1>Tambah Peminjaman</h1>
  <form method="POST">
    <input type="hidden" name="petugas" value="<?= h($_SESSION['nama']) ?>">
    <fieldset><legend>Data Peminjaman</legend>
      <div class="grid2">
        <label>Kode Alat
          <input type="text" name="kode_alat" list="kode" required>
          <datalist id="kode"><option value="LAB-PRJ-01"><option value="LAB-RTR-02"><option value="LAB-LAN-03"><option value="LAB-MTR-04"></datalist>
        </label>
        <label>Nama Alat <input type="text" name="nama_alat" required></label>
        <label>Kategori
          <select name="kategori" required>
            <option value="">-- Pilih --</option>
            <?php foreach ($KATEGORI as $k): ?><option value="<?= $k ?>"><?= $k ?></option><?php endforeach; ?>
          </select>
        </label>
        <label>Jumlah Unit <input type="number" name="jumlah" min="1" value="1" required></label>
        <label>Tanggal Pinjam <input type="date" name="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required></label>
        <label>Jam Pinjam <input type="time" name="jam_pinjam" value="<?= date('H:i') ?>" required></label>
      </div>
    </fieldset>
    <fieldset><legend>Kondisi Alat</legend>
      <label class="inline"><input type="radio" name="kondisi" value="Baik" checked required> Baik</label>
      <label class="inline"><input type="radio" name="kondisi" value="Perlu Kalibrasi"> Perlu Kalibrasi</label>
    </fieldset>
    <fieldset><legend>Kelengkapan Tambahan</legend>
      <label class="inline"><input type="checkbox" name="perlengkapan[]" value="Kabel Power"> Kabel Power</label>
      <label class="inline"><input type="checkbox" name="perlengkapan[]" value="Tas/Case"> Tas/Case</label>
      <label class="inline"><input type="checkbox" name="perlengkapan[]" value="Manual Book"> Manual Book</label>
    </fieldset>
    <button class="btn" type="submit">Simpan</button>
    <a class="btn ghost" href="index.php">Batal</a>
  </form>
</section></main>
<?php foot(); ?>
