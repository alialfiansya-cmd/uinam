<?php
require_once __DIR__ . '/../../includes/functions.php';
require_login();
if(!is_admin()) { header('Location: ../login.php'); exit; }
global $pdo;
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT r.*, u.name as requester FROM requests r JOIN users u ON u.id=r.user_id WHERE r.id = ?');
$stmt->execute([$id]);
$r = $stmt->fetch();
if(!$r){ die('Request tidak ditemukan'); }

if($_SERVER['REQUEST_METHOD']=='POST'){
  $status = $_POST['status'] ?? 'Pending';
  $score = $_POST['similarity_score'] ?? null;
  $notes = $_POST['admin_notes'] ?? null;
  if(isset($_FILES['report']) && $_FILES['report']['error']===0){
    $ext = pathinfo($_FILES['report']['name'], PATHINFO_EXTENSION);
    $rn = 'report_'.time().'_'.bin2hex(random_bytes(4)).'.'.$ext;
    if(!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    move_uploaded_file($_FILES['report']['tmp_name'], UPLOAD_DIR . $rn);
    $report_path = 'uploads/'.$rn;
    $stmt = $pdo->prepare('UPDATE requests SET status=?, similarity_score=?, report_path=?, admin_notes=? WHERE id=?');
    $stmt->execute([$status, $score, $report_path, $notes, $id]);
  } else {
    $stmt = $pdo->prepare('UPDATE requests SET status=?, similarity_score=?, admin_notes=? WHERE id=?');
    $stmt->execute([$status, $score, $notes, $id]);
  }
  header('Location: index.php?updated=1'); exit;
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Proses Request</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"></head><body>
<div class="container py-4">
  <a href="index.php" class="btn btn-link">&larr; Kembali</a>
  <h4>Proses Permintaan #<?=intval($r['id'])?></h4>
  <table class="table"><tr><th>Judul</th><td><?=htmlspecialchars($r['title'])?></td></tr>
  <tr><th>Pengaju</th><td><?=htmlspecialchars($r['requester'])?></td></tr>
  <tr><th>File</th><td><a href="../<?=htmlspecialchars($r['file_path'])?>" target="_blank">Download</a></td></tr>
  </table>

  <form method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-select">
        <option <?php if($r['status']=='Pending') echo 'selected';?>>Pending</option>
        <option <?php if($r['status']=='In Progress') echo 'selected';?>>In Progress</option>
        <option <?php if($r['status']=='Completed') echo 'selected';?>>Completed</option>
        <option <?php if($r['status']=='Rejected') echo 'selected';?>>Rejected</option>
      </select>
    </div>

    <div class="mb-3"><label class="form-label">Upload Report (PDF)</label><input type="file" name="report" class="form-control"></div>
    <div class="mb-3"><label class="form-label">Catatan Admin</label><textarea name="admin_notes" class="form-control"><?=htmlspecialchars($r['admin_notes'])?></textarea></div>
    <div><button class="btn btn-primary">Simpan</button></div>
  </form>
</div>
</body></html>
