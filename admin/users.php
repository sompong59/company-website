<?php
$adminTitle = 'ຈັດການຜູ້ໃຊ້';
require_once __DIR__ . '/_header.php';
$action = $_GET['action'] ?? 'list'; $id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $act = $_POST['act'] ?? '';
    if ($act === 'save') {
        $username = trim($_POST['username']);
        $fullname = trim($_POST['fullname']);
        $email = trim($_POST['email']);
        $role = $_POST['role'];
        if ($id) {
            if (!empty($_POST['password'])) {
                $pw = password_hash($_POST['password'], PASSWORD_DEFAULT);
                db()->prepare("UPDATE users SET username=?,fullname=?,email=?,role=?,password=? WHERE id=?")->execute([$username,$fullname,$email,$role,$pw,$id]);
            } else {
                db()->prepare("UPDATE users SET username=?,fullname=?,email=?,role=? WHERE id=?")->execute([$username,$fullname,$email,$role,$id]);
            }
        } else {
            if (empty($_POST['password'])) { flash('ຕ້ອງໃສ່ລະຫັດຜ່ານ','error'); header('Location: ?action=new'); exit; }
            $pw = password_hash($_POST['password'], PASSWORD_DEFAULT);
            try {
                db()->prepare("INSERT INTO users (username,fullname,email,role,password) VALUES (?,?,?,?,?)")->execute([$username,$fullname,$email,$role,$pw]);
            } catch (Exception $ex) { flash('ຊື່ຜູ້ໃຊ້ຊ້ຳກັນ','error'); header('Location: ?action=new'); exit; }
        }
        flash('ບັນທຶກແລ້ວ'); header('Location: users.php'); exit;
    } elseif ($act === 'delete') {
        if ($id != $_SESSION['user_id']) db()->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
        flash('ລຶບແລ້ວ'); header('Location: users.php'); exit;
    }
}

if ($action === 'new' || $action === 'edit'):
    $item = ['username'=>'','fullname'=>'','email'=>'','role'=>'admin'];
    if ($id) { $s = db()->prepare("SELECT * FROM users WHERE id=?"); $s->execute([$id]); $item = $s->fetch()?:$item; }
?>
<div class="page-head"><h2><?= $id?'ແກ້ໄຂ':'ເພີ່ມ' ?> ຜູ້ໃຊ້</h2><a href="users.php" class="btn-sec"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a></div>
<form method="post" class="admin-form">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="save">
<div class="form-grid">
  <div class="form-group"><label>ຊື່ຜູ້ໃຊ້ *</label><input type="text" name="username" value="<?= e($item['username']) ?>" required></div>
  <div class="form-group"><label>ຊື່ເຕັມ</label><input type="text" name="fullname" value="<?= e($item['fullname']) ?>"></div>
  <div class="form-group"><label>ອີເມວ</label><input type="email" name="email" value="<?= e($item['email']) ?>"></div>
  <div class="form-group"><label>ບົດບາດ</label>
    <select name="role">
      <option value="admin" <?= $item['role']==='admin'?'selected':'' ?>>Admin</option>
      <option value="super" <?= $item['role']==='super'?'selected':'' ?>>Super Admin</option>
    </select>
  </div>
  <div class="form-group full"><label>ລະຫັດຜ່ານ <?= $id?'(ປ່ອຍວ່າງຖ້າບໍ່ປ່ຽນ)':'*' ?></label><input type="password" name="password" <?= $id?'':'required' ?>></div>
</div>
<button class="btn-primary"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
</form>
<?php else: $items = db()->query("SELECT * FROM users ORDER BY id")->fetchAll(); ?>
<div class="page-head"><h2>ຜູ້ໃຊ້ (<?= count($items) ?>)</h2><a href="?action=new" class="btn-primary"><i class="fa-solid fa-plus"></i> ເພີ່ມຜູ້ໃຊ້</a></div>
<div class="tbl-wrap"><table class="tbl">
<thead><tr><th>ຊື່ຜູ້ໃຊ້</th><th>ຊື່ເຕັມ</th><th>ອີເມວ</th><th>ບົດບາດ</th><th width="120">ຈັດການ</th></tr></thead><tbody>
<?php foreach($items as $u): ?>
<tr><td><strong><?= e($u['username']) ?></strong></td><td><?= e($u['fullname']) ?></td><td><?= e($u['email']) ?></td>
<td><span class="pill <?= $u['role']==='super'?'pill-warn':'pill-ok' ?>"><?= e($u['role']) ?></span></td>
<td class="actions">
<a href="?action=edit&id=<?= $u['id'] ?>" class="btn-ic"><i class="fa-solid fa-pen"></i></a>
<?php if($u['id'] != $_SESSION['user_id']): ?>
<form method="post" style="display:inline" onsubmit="return confirm('ລຶບຜູ້ໃຊ້?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $u['id'] ?>"><button class="btn-ic btn-del"><i class="fa-solid fa-trash"></i></button></form>
<?php endif; ?>
</td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
