<?php
require_once __DIR__ . '/db.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');

    if ($title === '') $errors[] = 'Judul harus diisi.';
    if ($category === '') $errors[] = 'Kategori harus diisi.';

    if (!$errors) {
        $stmt = $pdo->prepare('INSERT INTO reports (title, category, description, location) VALUES (?, ?, ?, ?)');
        $stmt->execute([$title, $category, $description, $location]);
        header('Location: thank_you.php');
        exit;
    }
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Buat Laporan — EcoTrack</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
      <div class="navbar">
    <div class="logo">EcoTrack</div>
    <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="create_report.php">Buat Laporan</a></li>
        <li><a href="list_reports.php">Daftar Laporan</a></li>
    </ul>
</div>
  </header>

  <main class="container">
    <h2>Buat Laporan</h2>

    <?php if ($errors): ?>
      <div class="alert alert-error">
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" class="form">
      <label>Judul
        <input type="text" name="title" value="<?= htmlspecialchars($_POST['title'] ?? '') ?>" required>
      </label>

      <label>Kategori
        <select name="category" required>
          <option value="">-- Pilih --</option>
          <option value="Sampah">Sampah</option>
          <option value="Polusi">Polusi</option>
          <option value="Vandalisme">Vandalisme</option>
          <option value="Lainnya">Lainnya</option>
        </select>
      </label>

      <label>Lokasi
        <input type="text" name="location" value="<?= htmlspecialchars($_POST['location'] ?? '') ?>">
      </label>

      <label>Deskripsi
        <textarea name="description"><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
      </label>

      <div class="form-actions">
        <button class="btn" type="submit">Kirim Laporan</button>
        <a class="btn btn-ghost" href="index.php">Batal</a>
      </div>
    </form>
  </main>

  <footer class="site-footer">
    <div class="container">© <?= date('Y') ?> EcoTrack</div>
  </footer>
</body>
</html>