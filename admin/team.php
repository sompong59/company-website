<?php
$adminTitle = 'ຈັດການທີມງານ';
require_once __DIR__ . '/_header.php';
$action = $_GET['action'] ?? 'list'; $id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $act = $_POST['act'] ?? '';
    if ($act === 'save') {
        $img = upload_file($_FILES['image'] ?? [], 'team');
        $data = [trim($_POST['name']), trim($_POST['position']), trim($_POST['bio']), trim($_POST['facebook']), trim($_POST['linkedin']), trim($_POST['email']), (int)$_POST['sort_order']];
        if ($id) {
            if ($img) { $data[] = $img; $data[] = $id; db()->prepare("UPDATE team SET name=?,position=?,bio=?,facebook=?,linkedin=?,email=?,sort_order=?,image=? WHERE id=?")->execute($data); }
            else { $data[] = $id; db()->prepare("UPDATE team SET name=?,position=?,bio=?,facebook=?,linkedin=?,email=?,sort_order=? WHERE id=?")->execute($data); }
        } else {
            $data[] = $img;
            db()->prepare("INSERT INTO team (name,position,bio,facebook,linkedin,email,sort_order,image) VALUES (?,?,?,?,?,?,?,?)")->execute($data);
        }
        flash('ບັນທຶກແລ້ວ'); header('Location: team.php'); exit;
    } elseif ($act === 'delete') { db()->prepare("DELETE FROM team WHERE id=?")->execute([$id]); flash('ລຶບແລ້ວ'); header('Location: team.php'); exit; }
}

if ($action === 'new' || $action === 'edit'):
    $item = ['name'=>'','position'=>'','bio'=>'','facebook'=>'','linkedin'=>'','email'=>'','sort_order'=>0,'image'=>''];
    if ($id) { $s = db()->prepare("SELECT * FROM team WHERE id=?"); $s->execute([$id]); $item = $s->fetch()?:$item; }
?>
<div class="page-head"><h2><?= $id?'ແກ້ໄຂ':'ເພີ່ມ' ?> ສະມາຊິກ</h2><a href="team.php" class="btn-sec"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a></div>
<form method="post" enctype="multipart/form-data" class="admin-form">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="save">
<div class="form-grid">
  <div class="form-group"><label>ຊື່ *</label><input type="text" name="name" value="<?= e($item['name']) ?>" required></div>
  <div class="form-group"><label>ຕຳແໜ່ງ</label><input type="text" name="position" value="<?= e($item['position']) ?>"></div>
  <div class="form-group full"><label>ຊີວະປະຫວັດ</label><textarea name="bio" rows="3"><?= e($item['bio']) ?></textarea></div>
  <div class="form-group"><label>Facebook</label><input type="text" name="facebook" value="<?= e($item['facebook']) ?>"></div>
  <div class="form-group"><label>LinkedIn</label><input type="text" name="linkedin" value="<?= e($item['linkedin']) ?>"></div>
  <div class="form-group"><label>ອີເມວ</label><input type="email" name="email" value="<?= e($item['email']) ?>"></div>
  <div class="form-group"><label>ລຳດັບ</label><input type="number" name="sort_order" value="<?= (int)$item['sort_order'] ?>"></div>
  <div class="form-group full"><label>ຮູບພາບ</label>
    <?php if($item['image']): ?><div class="cur-img"><img src="<?= upload_url($item['image']) ?>" style="max-width:150px;border-radius:8px"></div><?php endif; ?>
    <input type="file" name="image" accept="image/*">
  </div>
</div>
<button class="btn-primary"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
</form>
<?php else:
$items = db()->query("SELECT * FROM team ORDER BY sort_order")->fetchAll();
?>
<div class="page-head"><h2>ທີມງານ (<?= count($items) ?>)</h2><a href="?action=new" class="btn-primary"><i class="fa-solid fa-plus"></i> ເພີ່ມ</a></div>
<div class="tbl-wrap"><table class="tbl">
<thead><tr><th>ຊື່</th><th>ຕຳແໜ່ງ</th><th>ລຳດັບ</th><th width="120">ຈັດການ</th></tr></thead><tbody>
<?php foreach($items as $t): ?>
<tr><td><?= e($t['name']) ?></td><td><?= e($t['position']) ?></td><td><?= $t['sort_order'] ?></td>
<td class="actions">
<a href="?action=edit&id=<?= $t['id'] ?>" class="btn-ic"><i class="fa-solid fa-pen"></i></a>
<form method="post" style="display:inline" onsubmit="return confirm('ລຶບ?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $t['id'] ?>"><button class="btn-ic btn-del"><i class="fa-solid fa-trash"></i></button></form>
</td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
