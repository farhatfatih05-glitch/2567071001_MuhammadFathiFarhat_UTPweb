<?php
require 'koneksi.php';
if (isset($_SESSION['id'])) { header('Location: dashboard.php'); exit; }
$mode = (($_GET['mode'] ?? '') === 'register') ? 'register' : 'login';
$err = ''; $ok = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $mode = $_POST['aksi'] === 'register' ? 'register' : 'login';
  $nama = trim($_POST['nama'] ?? ''); $pw = $_POST['password'] ?? '';
  if ($mode === 'register') {
    $email = trim($_POST['email'] ?? '');
    if ($nama === '' || $email === '' || $pw === '') $err = 'Semua kolom wajib diisi.';
    elseif (strlen($pw) < 6) $err = 'Password minimal 6 karakter.';
    else {
      $s = mysqli_prepare($conn, 'SELECT id FROM users WHERE nama = ?');
      mysqli_stmt_bind_param($s, 's', $nama); mysqli_stmt_execute($s); mysqli_stmt_store_result($s);
      if (mysqli_stmt_num_rows($s) > 0) $err = 'Nama sudah terdaftar.';
      else {
        $hash = password_hash($pw, PASSWORD_DEFAULT);
        $s = mysqli_prepare($conn, 'INSERT INTO users (nama, email, password) VALUES (?, ?, ?)');
        mysqli_stmt_bind_param($s, 'sss', $nama, $email, $hash); mysqli_stmt_execute($s);
        $ok = 'Registrasi berhasil, silakan login.'; $mode = 'login';
      }
    }
  } else {
    if ($nama === '' || $pw === '') $err = 'Nama dan password wajib diisi.';
    else {
      $s = mysqli_prepare($conn, 'SELECT id, nama, password FROM users WHERE nama = ?');
      mysqli_stmt_bind_param($s, 's', $nama); mysqli_stmt_execute($s);
      $u = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
      if ($u && password_verify($pw, $u['password'])) {
        $_SESSION['id'] = $u['id']; $_SESSION['nama'] = $u['nama'];
        header('Location: dashboard.php'); exit;
      } else $err = 'Nama atau password salah.';
    }
  }
}
head($mode === 'login' ? 'Login' : 'Registrasi');
?>
<main class="auth">
  <section class="card auth-card">
    <img src="assets/logo.png" alt="Logo SIM-LAB" width="64" height="64">
    <h1><?= NAMA_LAB ?></h1>
    <?php if ($err): ?><p class="alert err"><?= h($err) ?></p><?php endif; ?>
    <?php if ($ok): ?><p class="alert ok"><?= h($ok) ?></p><?php endif; ?>
    <form method="POST">
      <input type="hidden" name="aksi" value="<?= $mode ?>">
      <fieldset>
        <legend><?= $mode === 'login' ? 'Masuk' : 'Registrasi Asisten' ?></legend>
        <label>Nama <input type="text" name="nama" maxlength="50" required></label>
        <?php if ($mode === 'register'): ?>
          <label>Email <input type="email" name="email" maxlength="100" required></label>
        <?php endif; ?>
        <label>Password <input type="password" name="password" required></label>
      </fieldset>
      <button class="btn" type="submit"><?= $mode === 'login' ? 'Login' : 'Daftar' ?></button>
    </form>
    <p class="alt"><?= $mode === 'login' ? 'Belum punya akun? <a href="auth.php?mode=register">Registrasi</a>' : 'Sudah punya akun? <a href="auth.php">Login</a>' ?></p>
  </section>
</main>
</body></html>
