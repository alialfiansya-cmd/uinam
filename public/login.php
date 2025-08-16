<?php
require_once __DIR__ . '/../includes/functions.php';
if(session_status() === PHP_SESSION_NONE) session_start();
$error = '';
if($_SERVER['REQUEST_METHOD']=='POST'){
  $u = $_POST['username'] ?? '';
  $p = $_POST['password'] ?? '';
  $user = find_user_by_username($u);
  if($user && password_verify($p, $user['password'])){
    unset($user['password']);
    $_SESSION['user'] = $user;
    if($user['role']=='admin') header('Location: admin/index.php');
    else header('Location: dashboard.php');
    exit;
  } else {
    $error = 'Login gagal — periksa username/password';
  }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Login - Turnitin Request</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-sm">
        <div class="card-body">
			<table width="100%" height="100%">
				<tr>
					<td align="center" valign="middle">
						<img src="image/logo.png" alt="Logo" width="150">
					</td>
				</tr>
			</table>		
          <?php if($error): ?>
            <div class="alert alert-danger"><?=htmlspecialchars($error)?></div>
          <?php endif; ?>
          <form method="post" novalidate>
            <div class="mb-3"><label class="form-label">Username</label><input name="username" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input name="password" type="password" class="form-control" required></div>
            <div class="d-flex justify-content-between align-items-center">
              <a href="register.php">Daftar</a>
              <button class="btn btn-success">Masuk</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
