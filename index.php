<?php
require_once __DIR__ . '/db.php';

// Fetch latest 6 reports
$stmt = $pdo->query('SELECT id, title, category, location, created_at FROM reports ORDER BY created_at DESC LIMIT 6');
$reports = $stmt->fetchAll();
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>EcoTrack — Pantau Lingkungan</title>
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
    <section class="hero">
      <h2>Jaga Lingkunganmu — Laporkan Masalah Sekarang</h2>
      <p>Laporkan sampah, polusi, dan kerusakan lingkungan di sekitar kamu.</p>
      <a class="btn" href="create_report.php">Buat Laporan</a>
    </section>

    <section class="latest">
      <h3>Laporan Terbaru</h3>
      <div class="cards">
        <?php if ($reports): ?>
          <?php foreach ($reports as $r): ?>
            <article class="card">
              <h4><?= htmlspecialchars($r['title']) ?></h4>
              <p class="meta"><?= htmlspecialchars($r['category']) ?> • <?= htmlspecialchars($r['location']) ?> • <?= date('d M Y', strtotime($r['created_at'])) ?></p>
              <a class="link" href="view_report.php?id=<?= $r['id'] ?>">Lihat</a>
            </article>
          <?php endforeach; ?>
        <?php else: ?>
          <p>Belum ada laporan.</p>
        <?php endif; ?>
      </div>
    </section>
  </main>

  <footer>
    <div class="footer-container">
        <div class="about-us">
            <h3>Tentang Kami</h3>
            <p>
                EcoTrack adalah platform pelaporan masalah lingkungan yang memudahkan masyarakat untuk berpartisipasi menjaga kebersihan, 
                mengurangi polusi, dan melestarikan alam. Kami percaya bahwa perubahan besar dimulai dari langkah kecil.
            </p>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 EcoTrack. Semua Hak Dilindungi.</p>
        </div>
    </div>
</footer>

</body>
</html>