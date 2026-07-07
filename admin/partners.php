<?php
$adminTitle = 'ຄູ່ຮ່ວມງານ';
require_once __DIR__ . '/_header.php';
$action = $_GET['action'] ?? 'list'; $id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $act = $_POST['act'] ?? '';
    if ($act === 'save') {
        $img = upload_file($_FILES['logo'] ?? [], 'partners');
        $data = [trim($_POST['name']), trim($_POST['url']), (int)$_POST['sort_order']];
        if ($id) {
            if ($img) { $data[] = $img; $data[] = $id; db()->prepare("UPDATE partners SET name=?,url=?,sort_order=?,logo=? WHERE id=?")->execute($data); }
            else { $data[] = $id; db()->prepare("UPDATE partners SET name=?,url=?,sort_order=? WHERE id=?")->execute($data); }
        } else {
            $data[] = $img;
            db()->prepare("INSERT INTO partners (name,url,sort_order,logo) VALUES (?,?,?,?)")->execute($data);
        }
        flash('ບັນທຶກແລ້ວ'); header('Location: partners.php'); exit;
    } elseif ($act === 'delete') { db()->prepare("DELETE FROM partners WHERE id=?")->execute([$id]); flash('ລຶບແລ້ວ'); header('Location: partners.php'); exit; }
}

if ($action === 'new' || $action === 'edit'):
    $item = ['name'=>'','url'=>'','sort_order'=>0,'logo'=>''];
    if ($id) { $s = db()->prepare("SELECT * FROM partners WHERE id=?"); $s->execute([$id]); $item = $s->fetch()?:$item; }
?>
<div class="page-head"><h2><?= $id?'ແກ້ໄຂ':'ເພີ່ມ' ?> ຄູ່ຮ່ວມງານ</h2><a href="partners.php" class="btn-sec"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a></div>
<form method="post" enctype="multipart/form-data" class="admin-form">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="save">
<div class="form-grid">
  <div class="form-group full"><label>ຊື່ *</label><input type="text" name="name" value="<?= e($item['name']) ?>" required></div>
  <div class="form-group"><label>ເວັບໄຊ</label><input type="text" name="url" value="<?= e($item['url']) ?>"></div>
  <div class="form-group"><label>ລຳດັບ</label><input type="number" name="sort_order" value="<?= (int)$item['sort_order'] ?>"></div>
  <div class="form-group full"><label>ໂລໂກ້</label>
    <?php if($item['logo']): ?><div class="cur-img"><img src="<?= upload_url($item['logo']) ?>" style="max-width:150px"></div><?php endif; ?>
    <input type="file" name="logo" accept="image/*">
  </div>
</div>
<button class="btn-primary"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
</form>
<?php else: $items = db()->query("SELECT * FROM partners ORDER BY sort_order")->fetchAll(); ?>
<div class="page-head"><h2>ຄູ່ຮ່ວມງານ</h2><a href="?action=new" class="btn-primary"><i class="fa-solid fa-plus"></i> ເພີ່ມ</a></div>
<div class="tbl-wrap"><table class="tbl">
<thead><tr><th>ຊື່</th><th>ລິ້ງ</th><th>ລຳດັບ</th><th width="120">ຈັດການ</th></tr></thead><tbody>
<?php foreach($items as $p): ?>
<tr><td><?= e($p['name']) ?></td><td><?= e($p['url']) ?></td><td><?= $p['sort_order'] ?></td>
<td class="actions">
<a href="?action=edit&id=<?= $p['id'] ?>" class="btn-ic"><i class="fa-solid fa-pen"></i></a>
<form method="post" style="display:inline" onsubmit="return confirm('ລຶບ?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><button class="btn-ic btn-del"><i class="fa-solid fa-trash"></i></button></form>
</td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
