<?php
require_once __DIR__ . '/../config.php';
if (is_logged_in()) { header('Location: ' . url('admin/dashboard.php')); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    $stmt = db()->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$u]);
    $user = $stmt->fetch();
    if ($user && password_verify($p, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header('Location: ' . url('admin/dashboard.php'));
        exit;
    } else {
        $err = 'ຊື່ຜູ້ໃຊ້ ຫຼື ລະຫັດຜ່ານບໍ່ຖືກຕ້ອງ';
    }
}
?>
<!DOCTYPE html>
<html lang="lo">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ເຂົ້າສູ່ລະບົບ CMS</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Lao+Looped:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
*{box-sizing:border-box;margin:0;padding:0;font-family:'Noto Sans Lao Looped',sans-serif}
body{background:linear-gradient(135deg,#1a3d5c,#0d2035);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.login-box{background:#fff;border-radius:16px;box-shadow:0 20px 60px rgba(0,0,0,.3);padding:40px;width:100%;max-width:420px}
.logo{text-align:center;margin-bottom:30px}
.logo-icon{width:70px;height:70px;background:linear-gradient(135deg,#c8102e,#e63946);color:#fff;border-radius:16px;display:inline-flex;align-items:center;justify-content:center;font-size:2rem;margin-bottom:15px}
.logo h1{color:#1a3d5c;font-size:1.4rem}
.logo p{color:#888;font-size:.9rem;margin-top:5px}
.form-group{margin-bottom:18px}
.form-group label{display:block;margin-bottom:8px;color:#1a3d5c;font-weight:600;font-size:.9rem}
.input-wrap{position:relative}
.input-wrap i{position:absolute;left:15px;top:50%;transform:translateY(-50%);color:#888}
.form-group input{width:100%;padding:12px 15px 12px 45px;border:2px solid #e5e9ef;border-radius:10px;font-size:1rem;transition:.2s}
.form-group input:focus{outline:none;border-color:#c8102e}
.btn-login{width:100%;padding:14px;background:linear-gradient(135deg,#c8102e,#a10d24);color:#fff;border:none;border-radius:10px;font-size:1rem;font-weight:600;cursor:pointer;transition:.2s;font-family:inherit}
.btn-login:hover{transform:translateY(-2px);box-shadow:0 10px 25px rgba(200,16,46,.3)}
.err{background:#fef2f3;color:#c8102e;padding:12px 15px;border-radius:8px;margin-bottom:18px;font-size:.9rem;border-left:4px solid #c8102e}
.hint{text-align:center;margin-top:20px;color:#888;font-size:.85rem;background:#f6f8fb;padding:12px;border-radius:8px}
.back{text-align:center;margin-top:20px}
.back a{color:#888;text-decoration:none;font-size:.9rem}
.back a:hover{color:#c8102e}
</style>
</head>
<body>
<div class="login-box">
  <div class="logo">
    <div class="logo-icon"><i class="fa-solid fa-helmet-safety"></i></div>
    <h1>ລະບົບຈັດການເນື້ອຫາ</h1>
    <p>ເຂົ້າສູ່ລະບົບເພື່ອຄຸ້ມຄອງເວັບໄຊ</p>
  </div>
  <?php if($err): ?><div class="err"><i class="fa-solid fa-triangle-exclamation"></i> <?= e($err) ?></div><?php endif; ?>
  <form method="post">
    <div class="form-group">
      <label>ຊື່ຜູ້ໃຊ້</label>
      <div class="input-wrap"><i class="fa-solid fa-user"></i><input type="text" name="username" required autofocus></div>
    </div>
    <div class="form-group">
      <label>ລະຫັດຜ່ານ</label>
      <div class="input-wrap"><i class="fa-solid fa-lock"></i><input type="password" name="password" required></div>
    </div>
    <button type="submit" class="btn-login"><i class="fa-solid fa-right-to-bracket"></i> ເຂົ້າສູ່ລະບົບ</button>
  </form>
  <div class="hint"><i class="fa-solid fa-circle-info"></i> ຄ່າເລີ່ມຕົ້ນ: <strong>admin</strong> / <strong>admin123</strong></div>
  <div class="back"><a href="<?= url() ?>"><i class="fa-solid fa-arrow-left"></i> ກັບໄປໜ້າຫຼັກ</a></div>
</div>
</body>
</html>
