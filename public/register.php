<?php
require_once __DIR__ . '/../includes/functions.php';
$error = '';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $u = trim($_POST['username'] ?? '');
  $p = $_POST['password'] ?? '';
  $n = trim($_POST['name'] ?? '');
  $e = trim($_POST['email'] ?? '');
  if(!$u || !$p || !$n){ $error = 'Isi semua field yang diperlukan'; }
  elseif(find_user_by_username($u)){ $error = 'Username sudah dipakai'; }
  else {
    register_user($u,$p,$n,$e);
    header('Location: login.php?registered=1'); exit;
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Register - Turnitin Request</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="card-title mb-3">Daftar Akun</h4>
          <?php if($error): ?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif; ?>
          <form method="post" novalidate>
            <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Nama Lengkap</label><input name="name" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input name="email" type="email" class="form-control"></div>
            <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
            <div class="d-flex justify-content-between align-items-center">
              <a href="login.php">Sudah punya akun?</a>
              <button class="btn btn-success">Daftar</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
