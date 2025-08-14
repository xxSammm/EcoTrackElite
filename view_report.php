<?php
require_once __DIR__ . '/db.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM reports WHERE id = ?');
$stmt->execute([$id]);
$report = $stmt->fetch();
if (!$report) {
    http_response_code(404);
    echo 'Laporan tidak ditemukan.';
    exit;
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= htmlspecialchars($report['title']) ?> — EcoTrack</title>
  <link rel="stylesheet" href="styles.css">
</head>
<body>
  <header class="site-header">
    <div class="container">
      <h1 class="brand">EcoTrack</h1>
      <nav>
        <a href="index.php">Beranda</a>
        <a href="create_report.php">Laporkan</a>
        <a href="list_reports.php">Daftar Laporan</a>
      </nav>
    </div>
  </header>

  <main class="container detail">
    <article>
      <h2><?= htmlspecialchars($report['title']) ?></h2>
      <p class="meta"><?= htmlspecialchars($report['category']) ?> • <?= htmlspecialchars($report['location']) ?> • <?= date('d M Y H:i', strtotime($report['created_at'])) ?></p>
      <div class="content">
        <?= nl2br(htmlspecialchars($report['description'])) ?>
      </div>
      <p><a class="btn btn-ghost" href="index.php">Kembali ke Beranda</a></p>
    </article>
  </main>

  <footer class="site-footer">
    <div class="container">© <?= date('Y') ?> EcoTrack</div>
  </footer>
</body>
</html>