<?php
require_once __DIR__ . '/../includes/functions.php';
require_login();
global $pdo;
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT r.*, u.name as requester FROM requests r JOIN users u ON u.id=r.user_id WHERE r.id = ?');
$stmt->execute([$id]);
$r = $stmt->fetch();
if(!$r){ die('Request tidak ditemukan'); }
?>
<!doctype html><html><head><meta charset="utf-8"><title>Detail Request</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4">
  <a href="dashboard.php" class="btn btn-link">&larr; Kembali</a>
  <h4>Detail Permintaan #<?=htmlspecialchars($r['id'])?></h4>
  <table class="table"><tr><th>Judul</th><td><?=htmlspecialchars($r['title'])?></td></tr>
  <tr><th>Pengaju</th><td><?=htmlspecialchars($r['requester'])?></td></tr>
   <tr><th>Deskripsi</th><td><?=nl2br(htmlspecialchars($r['description']))?></td></tr>
  <tr><th>File</th><td><a href="<?=htmlspecialchars($r['file_path'])?>" target="_blank">Download</a></td></tr>
  <tr><th>Status</th><td><?=htmlspecialchars($r['status'])?></td></tr>
  <tr><th>Report</th><td><?php if($r['report_path']): ?><a href="<?=htmlspecialchars($r['report_path'])?>" target="_blank">Lihat Laporan</a><?php else: ?>-<?php endif; ?></td></tr>
  </table>
</div>
</body></html>
