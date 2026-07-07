<?php
$adminTitle = 'ຄຳຮັບຮອງ';
require_once __DIR__ . '/_header.php';
$action = $_GET['action'] ?? 'list'; $id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf(); $act = $_POST['act'] ?? '';
    if ($act === 'save') {
        $data = [trim($_POST['name']), trim($_POST['position']), trim($_POST['content']), (int)$_POST['rating'], (int)!empty($_POST['active'])];
        if ($id) { $data[] = $id; db()->prepare("UPDATE testimonials SET name=?,position=?,content=?,rating=?,active=? WHERE id=?")->execute($data); }
        else db()->prepare("INSERT INTO testimonials (name,position,content,rating,active) VALUES (?,?,?,?,?)")->execute($data);
        flash('ບັນທຶກແລ້ວ'); header('Location: testimonials.php'); exit;
    } elseif ($act === 'delete') { db()->prepare("DELETE FROM testimonials WHERE id=?")->execute([$id]); flash('ລຶບແລ້ວ'); header('Location: testimonials.php'); exit; }
}

if ($action === 'new' || $action === 'edit'):
    $item = ['name'=>'','position'=>'','content'=>'','rating'=>5,'active'=>1];
    if ($id) { $s = db()->prepare("SELECT * FROM testimonials WHERE id=?"); $s->execute([$id]); $item = $s->fetch()?:$item; }
?>
<div class="page-head"><h2><?= $id?'ແກ້ໄຂ':'ເພີ່ມ' ?> ຄຳຮັບຮອງ</h2><a href="testimonials.php" class="btn-sec"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a></div>
<form method="post" class="admin-form">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="save">
<div class="form-grid">
  <div class="form-group"><label>ຊື່ *</label><input type="text" name="name" value="<?= e($item['name']) ?>" required></div>
  <div class="form-group"><label>ຕຳແໜ່ງ</label><input type="text" name="position" value="<?= e($item['position']) ?>"></div>
  <div class="form-group"><label>ຄະແນນ</label>
    <select name="rating"><?php for($i=5;$i>=1;$i--):?><option value="<?= $i ?>" <?= $item['rating']==$i?'selected':'' ?>><?= $i ?> ດາວ</option><?php endfor; ?></select>
  </div>
  <div class="form-group"><label><input type="checkbox" name="active" value="1" <?= $item['active']?'checked':'' ?>> ເປີດໃຊ້</label></div>
  <div class="form-group full"><label>ຂໍ້ຄວາມ</label><textarea name="content" rows="4"><?= e($item['content']) ?></textarea></div>
</div>
<button class="btn-primary"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
</form>
<?php else: $items = db()->query("SELECT * FROM testimonials ORDER BY id DESC")->fetchAll(); ?>
<div class="page-head"><h2>ຄຳຮັບຮອງ (<?= count($items) ?>)</h2><a href="?action=new" class="btn-primary"><i class="fa-solid fa-plus"></i> ເພີ່ມ</a></div>
<div class="tbl-wrap"><table class="tbl">
<thead><tr><th>ຊື່</th><th>ຕຳແໜ່ງ</th><th>ຄະແນນ</th><th>ຂໍ້ຄວາມ</th><th>ສະຖານະ</th><th width="120">ຈັດການ</th></tr></thead><tbody>
<?php foreach($items as $t): ?>
<tr><td><?= e($t['name']) ?></td><td><?= e($t['position']) ?></td><td><?php for($i=0;$i<$t['rating'];$i++)echo '<i class="fa-solid fa-star" style="color:#ffc107"></i>'; ?></td>
<td><?= e(truncate($t['content'], 60)) ?></td>
<td><?= $t['active']?'<span class="pill pill-ok">ເປີດ</span>':'<span class="pill pill-off">ປິດ</span>' ?></td>
<td class="actions">
<a href="?action=edit&id=<?= $t['id'] ?>" class="btn-ic"><i class="fa-solid fa-pen"></i></a>
<form method="post" style="display:inline" onsubmit="return confirm('ລຶບ?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $t['id'] ?>"><button class="btn-ic btn-del"><i class="fa-solid fa-trash"></i></button></form>
</td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
