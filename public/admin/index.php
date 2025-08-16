<?php
require_once __DIR__ . '/../../includes/functions.php';
require_login();
if(!is_admin()) { header('Location: ../login.php'); exit; }
global $pdo;
$stmt = $pdo->query('SELECT r.*, u.name as requester FROM requests r JOIN users u ON u.id=r.user_id ORDER BY r.submitted_at DESC');
$rows = $stmt->fetchAll();
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin - Requests</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Semua Permintaan</h4>
    <div><a href="../logout.php" class="btn btn-sm btn-outline-secondary">Logout</a></div>
  </div>
  <?php if(empty($rows)): ?><div class="alert alert-info">Belum ada permintaan.</div><?php else: ?>
  <table class="table table-striped"><thead><tr><th>No</th><th>Judul</th><th>Pengaju</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead><tbody>
  <?php foreach($rows as $r): ?>
    <tr>
      <td><?=intval($r['id'])?></td>
      <td><?=htmlspecialchars($r['title'])?></td>
      <td><?=htmlspecialchars($r['requester'])?></td>
      <td><?=htmlspecialchars($r['submitted_at'])?></td>
      <td><?=htmlspecialchars($r['status'])?></td>
      <td><a href="view_request.php?id=<?=intval($r['id'])?>" class="btn btn-sm btn-primary">Proses</a></td>
    </tr>
  <?php endforeach; ?>
  </tbody></table>
  <?php endif; ?>
</div>
</body></html>
