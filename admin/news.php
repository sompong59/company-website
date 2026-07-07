<?php
$adminTitle = 'ຈັດການຂ່າວສານ';
require_once __DIR__ . '/_header.php';

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $act = $_POST['act'] ?? '';
    if ($act === 'save') {
        $img = upload_file($_FILES['image'] ?? [], 'news');
        $data = [trim($_POST['title']), 'news-' . time(), trim($_POST['excerpt']), trim($_POST['content']), trim($_POST['author']), (int)!empty($_POST['published'])];
        if ($id) {
            if ($img) { $data[] = $img; $data[] = $id; db()->prepare("UPDATE news SET title=?,slug=?,excerpt=?,content=?,author=?,published=?,image=? WHERE id=?")->execute($data); }
            else { $data[] = $id; db()->prepare("UPDATE news SET title=?,slug=?,excerpt=?,content=?,author=?,published=? WHERE id=?")->execute($data); }
            flash('ອັບເດດແລ້ວ');
        } else {
            $data[] = $img;
            db()->prepare("INSERT INTO news (title,slug,excerpt,content,author,published,image) VALUES (?,?,?,?,?,?,?)")->execute($data);
            flash('ເພີ່ມແລ້ວ');
        }
        header('Location: news.php'); exit;
    } elseif ($act === 'delete') {
        db()->prepare("DELETE FROM news WHERE id=?")->execute([$id]);
        flash('ລຶບແລ້ວ');
        header('Location: news.php'); exit;
    }
}

if ($action === 'new' || $action === 'edit'):
    $item = ['title'=>'','excerpt'=>'','content'=>'','author'=>current_user()['fullname'],'published'=>1,'image'=>''];
    if ($id) { $stmt = db()->prepare("SELECT * FROM news WHERE id=?"); $stmt->execute([$id]); $item = $stmt->fetch()?:$item; }
?>
<div class="page-head"><h2><?= $id?'ແກ້ໄຂ':'ຂຽນ' ?> ຂ່າວ</h2><a href="news.php" class="btn-sec"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a></div>
<form method="post" enctype="multipart/form-data" class="admin-form">
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="save">
  <div class="form-grid">
    <div class="form-group full"><label>ຫົວຂໍ້ *</label><input type="text" name="title" value="<?= e($item['title']) ?>" required></div>
    <div class="form-group"><label>ຜູ້ຂຽນ</label><input type="text" name="author" value="<?= e($item['author']) ?>"></div>
    <div class="form-group"><label><input type="checkbox" name="published" value="1" <?= $item['published']?'checked':'' ?>> ເຜີຍແຜ່</label></div>
    <div class="form-group full"><label>ຄຳນຳ</label><textarea name="excerpt" rows="2"><?= e($item['excerpt']) ?></textarea></div>
    <div class="form-group full"><label>ເນື້ອຫາ</label><textarea name="content" rows="10"><?= e($item['content']) ?></textarea></div>
    <div class="form-group full"><label>ຮູບພາບ</label>
      <?php if($item['image']): ?><div class="cur-img"><img src="<?= upload_url($item['image']) ?>" style="max-width:200px;border-radius:8px"></div><?php endif; ?>
      <input type="file" name="image" accept="image/*">
    </div>
  </div>
  <button class="btn-primary"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
</form>
<?php else:
    $items = db()->query("SELECT * FROM news ORDER BY created_at DESC")->fetchAll();
?>
<div class="page-head"><h2>ຂ່າວທັງໝົດ (<?= count($items) ?>)</h2><a href="?action=new" class="btn-primary"><i class="fa-solid fa-plus"></i> ຂຽນຂ່າວ</a></div>
<div class="tbl-wrap"><table class="tbl">
<thead><tr><th width="70">ຮູບ</th><th>ຫົວຂໍ້</th><th>ຜູ້ຂຽນ</th><th>ຍອດເບິ່ງ</th><th>ວັນທີ</th><th>ສະຖານະ</th><th width="120">ຈັດການ</th></tr></thead>
<tbody>
<?php foreach($items as $n): ?>
<tr>
  <td><div class="thumb" style="background-image:url('<?= $n['image']?upload_url($n['image']):asset('images/news-placeholder.svg') ?>')"></div></td>
  <td><?= e($n['title']) ?></td>
  <td><?= e($n['author']) ?></td>
  <td><?= (int)$n['views'] ?></td>
  <td><?= time_ago($n['created_at']) ?></td>
  <td><?= $n['published']?'<span class="pill pill-ok">ເຜີຍແຜ່</span>':'<span class="pill pill-off">ຮ່າງ</span>' ?></td>
  <td class="actions">
    <a href="?action=edit&id=<?= $n['id'] ?>" class="btn-ic"><i class="fa-solid fa-pen"></i></a>
    <form method="post" style="display:inline" onsubmit="return confirm('ລຶບ?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $n['id'] ?>"><button class="btn-ic btn-del"><i class="fa-solid fa-trash"></i></button></form>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
