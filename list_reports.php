<?php
require_once __DIR__ . '/db.php';

// Simple pagination
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 8;
$offset = ($page - 1) * $perPage;

$total = $pdo->query('SELECT COUNT(*) FROM reports')->fetchColumn();
$stmt = $pdo->prepare('SELECT id, title, category, location, created_at FROM reports ORDER BY created_at DESC LIMIT :l OFFSET :o');
$stmt->bindValue(':l', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':o', $offset, PDO::PARAM_INT);
$stmt->execute();
$reports = $stmt->fetchAll();
$totalPages = (int)ceil($total / $perPage);
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Daftar Laporan — EcoTrack</title>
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
    <h2>Daftar Laporan</h2>
    <?php if ($reports): ?>
      <ul class="list-reports">
        <?php foreach ($reports as $r): ?>
          <li>
            <a href="view_report.php?id=<?= $r['id'] ?>"><?= htmlspecialchars($r['title']) ?></a>
            <span class="meta"><?= htmlspecialchars($r['category']) ?> • <?= date('d M Y', strtotime($r['created_at'])) ?></span>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="pagination">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <a class="page" href="?page=<?= $i ?>"<?= $i === $page ? ' aria-current="true"' : '' ?>><?= $i ?></a>
        <?php endfor; ?>
      </div>
    <?php else: ?>
      <p>Belum ada laporan.</p>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <div class="container">© <?= date('Y') ?> EcoTrack</div>
  </footer>
</body>
</html>