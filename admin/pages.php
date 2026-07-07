<?php
$adminTitle = 'ໜ້າ static';
require_once __DIR__ . '/_header.php';
$id = (int)($_GET['id'] ?? 0); $action = $_GET['action'] ?? 'list';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    db()->prepare("UPDATE pages SET title=?, content=?, updated_at=CURRENT_TIMESTAMP WHERE id=?")->execute([trim($_POST['title']), $_POST['content'], $id]);
    flash('ບັນທຶກແລ້ວ');
    header('Location: pages.php'); exit;
}

if ($action === 'edit' && $id):
    $s = db()->prepare("SELECT * FROM pages WHERE id=?"); $s->execute([$id]); $p = $s->fetch();
?>
<div class="page-head"><h2>ແກ້ໄຂ: <?= e($p['title']) ?></h2><a href="pages.php" class="btn-sec"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a></div>
<form method="post" class="admin-form">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>">
<div class="form-grid">
  <div class="form-group full"><label>ຫົວຂໍ້</label><input type="text" name="title" value="<?= e($p['title']) ?>" required></div>
  <div class="form-group full"><label>ເນື້ອຫາ (HTML)</label><textarea name="content" rows="15"><?= e($p['content']) ?></textarea></div>
</div>
<button class="btn-primary"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
</form>
<?php else:
$items = db()->query("SELECT * FROM pages")->fetchAll();
?>
<div class="page-head"><h2>ໜ້າຄົງທີ່</h2></div>
<div class="tbl-wrap"><table class="tbl">
<thead><tr><th>Slug</th><th>ຫົວຂໍ້</th><th>ອັບເດດ</th><th width="100">ຈັດການ</th></tr></thead><tbody>
<?php foreach($items as $p): ?>
<tr><td><code><?= e($p['slug']) ?></code></td><td><?= e($p['title']) ?></td><td><?= time_ago($p['updated_at']) ?></td>
<td class="actions"><a href="?action=edit&id=<?= $p['id'] ?>" class="btn-ic"><i class="fa-solid fa-pen"></i></a></td></tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
