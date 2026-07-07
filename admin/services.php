<?php
$adminTitle = 'ຈັດການບໍລິການ';
require_once __DIR__ . '/_header.php';

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $act = $_POST['act'] ?? '';
    if ($act === 'save') {
        $data = [trim($_POST['title']), trim($_POST['icon']), trim($_POST['short_desc']), trim($_POST['description']), (int)$_POST['sort_order'], (int)!empty($_POST['active'])];
        if ($id) {
            $data[] = $id;
            db()->prepare("UPDATE services SET title=?,icon=?,short_desc=?,description=?,sort_order=?,active=? WHERE id=?")->execute($data);
            flash('ອັບເດດແລ້ວ');
        } else {
            db()->prepare("INSERT INTO services (title,icon,short_desc,description,sort_order,active) VALUES (?,?,?,?,?,?)")->execute($data);
            flash('ເພີ່ມແລ້ວ');
        }
        header('Location: services.php'); exit;
    } elseif ($act === 'delete') {
        db()->prepare("DELETE FROM services WHERE id=?")->execute([$id]);
        flash('ລຶບແລ້ວ');
        header('Location: services.php'); exit;
    }
}

if ($action === 'new' || $action === 'edit'):
    $item = ['title'=>'','icon'=>'fa-solid fa-hammer','short_desc'=>'','description'=>'','sort_order'=>0,'active'=>1];
    if ($id) { $stmt = db()->prepare("SELECT * FROM services WHERE id=?"); $stmt->execute([$id]); $item = $stmt->fetch()?:$item; }
?>
<div class="page-head"><h2><?= $id?'ແກ້ໄຂ':'ເພີ່ມ' ?> ບໍລິການ</h2><a href="services.php" class="btn-sec"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a></div>
<form method="post" class="admin-form">
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="save">
  <div class="form-grid">
    <div class="form-group full"><label>ຫົວຂໍ້ *</label><input type="text" name="title" value="<?= e($item['title']) ?>" required></div>
    <div class="form-group"><label>ໄອຄອນ (FontAwesome class)</label><input type="text" name="icon" value="<?= e($item['icon']) ?>" placeholder="fa-solid fa-hammer"><small>ເບິ່ງໄອຄອນທັງໝົດ: <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com/icons</a></small><div class="icon-prev"><i class="<?= e($item['icon']) ?>"></i></div></div>
    <div class="form-group"><label>ລຳດັບ</label><input type="number" name="sort_order" value="<?= (int)$item['sort_order'] ?>"></div>
    <div class="form-group full"><label>ຄຳອະທິບາຍສັ້ນ</label><input type="text" name="short_desc" value="<?= e($item['short_desc']) ?>"></div>
    <div class="form-group full"><label>ລາຍລະອຽດ</label><textarea name="description" rows="5"><?= e($item['description']) ?></textarea></div>
    <div class="form-group full"><label><input type="checkbox" name="active" value="1" <?= $item['active']?'checked':'' ?>> ເປີດໃຊ້ງານ</label></div>
  </div>
  <button class="btn-primary"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
</form>
<?php else:
    $items = db()->query("SELECT * FROM services ORDER BY sort_order")->fetchAll();
?>
<div class="page-head"><h2>ບໍລິການທັງໝົດ (<?= count($items) ?>)</h2><a href="?action=new" class="btn-primary"><i class="fa-solid fa-plus"></i> ເພີ່ມບໍລິການ</a></div>
<div class="tbl-wrap">
<table class="tbl">
<thead><tr><th width="60">ໄອຄອນ</th><th>ຫົວຂໍ້</th><th>ຄຳອະທິບາຍ</th><th>ລຳດັບ</th><th>ສະຖານະ</th><th width="120">ຈັດການ</th></tr></thead>
<tbody>
<?php foreach($items as $s): ?>
<tr>
  <td><div class="ic-cell"><i class="<?= e($s['icon']) ?>"></i></div></td>
  <td><?= e($s['title']) ?></td>
  <td><?= e(truncate($s['short_desc'], 60)) ?></td>
  <td><?= $s['sort_order'] ?></td>
  <td><?= $s['active']?'<span class="pill pill-ok">ເປີດ</span>':'<span class="pill pill-off">ປິດ</span>' ?></td>
  <td class="actions">
    <a href="?action=edit&id=<?= $s['id'] ?>" class="btn-ic"><i class="fa-solid fa-pen"></i></a>
    <form method="post" style="display:inline" onsubmit="return confirm('ຢືນຢັນລຶບ?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button type="submit" class="btn-ic btn-del"><i class="fa-solid fa-trash"></i></button></form>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
