<?php
$adminTitle = 'ຈັດການສະໄລ້';
require_once __DIR__ . '/_header.php';
$action = $_GET['action'] ?? 'list'; $id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $act = $_POST['act'] ?? '';
    if ($act === 'save') {
        $img = upload_file($_FILES['image'] ?? [], 'sliders');
        $data = [trim($_POST['title']), trim($_POST['subtitle']), trim($_POST['button_text']), trim($_POST['button_link']), (int)$_POST['sort_order'], (int)!empty($_POST['active'])];
        if ($id) {
            if ($img) { $data[] = $img; $data[] = $id; db()->prepare("UPDATE sliders SET title=?,subtitle=?,button_text=?,button_link=?,sort_order=?,active=?,image=? WHERE id=?")->execute($data); }
            else { $data[] = $id; db()->prepare("UPDATE sliders SET title=?,subtitle=?,button_text=?,button_link=?,sort_order=?,active=? WHERE id=?")->execute($data); }
        } else {
            $data[] = $img;
            db()->prepare("INSERT INTO sliders (title,subtitle,button_text,button_link,sort_order,active,image) VALUES (?,?,?,?,?,?,?)")->execute($data);
        }
        flash('ບັນທຶກແລ້ວ');
        header('Location: sliders.php'); exit;
    } elseif ($act === 'delete') {
        db()->prepare("DELETE FROM sliders WHERE id=?")->execute([$id]); flash('ລຶບແລ້ວ');
        header('Location: sliders.php'); exit;
    }
}

if ($action === 'new' || $action === 'edit'):
    $item = ['title'=>'','subtitle'=>'','button_text'=>'','button_link'=>'','sort_order'=>0,'active'=>1,'image'=>''];
    if ($id) { $s = db()->prepare("SELECT * FROM sliders WHERE id=?"); $s->execute([$id]); $item = $s->fetch()?:$item; }
?>
<div class="page-head"><h2><?= $id?'ແກ້ໄຂ':'ເພີ່ມ' ?> ສະໄລ້</h2><a href="sliders.php" class="btn-sec"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a></div>
<form method="post" enctype="multipart/form-data" class="admin-form">
<input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="save">
<div class="form-grid">
  <div class="form-group full"><label>ຫົວຂໍ້ຫຼັກ</label><input type="text" name="title" value="<?= e($item['title']) ?>"></div>
  <div class="form-group full"><label>ຫົວຂໍ້ຮອງ</label><input type="text" name="subtitle" value="<?= e($item['subtitle']) ?>"></div>
  <div class="form-group"><label>ຂໍ້ຄວາມປຸ່ມ</label><input type="text" name="button_text" value="<?= e($item['button_text']) ?>"></div>
  <div class="form-group"><label>ລິ້ງປຸ່ມ</label><input type="text" name="button_link" value="<?= e($item['button_link']) ?>" placeholder="?page=contact"></div>
  <div class="form-group"><label>ລຳດັບ</label><input type="number" name="sort_order" value="<?= (int)$item['sort_order'] ?>"></div>
  <div class="form-group"><label><input type="checkbox" name="active" value="1" <?= $item['active']?'checked':'' ?>> ເປີດໃຊ້</label></div>
  <div class="form-group full"><label>ຮູບພື້ນຫຼັງ</label>
    <?php if($item['image']): ?><div class="cur-img"><img src="<?= upload_url($item['image']) ?>" style="max-width:300px;border-radius:8px"></div><?php endif; ?>
    <input type="file" name="image" accept="image/*"><small>ຂະໜາດແນະນຳ: 1920x1080px</small>
  </div>
</div>
<button class="btn-primary"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
</form>
<?php else:
$items = db()->query("SELECT * FROM sliders ORDER BY sort_order")->fetchAll();
?>
<div class="page-head"><h2>ສະໄລ້ໜ້າຫຼັກ</h2><a href="?action=new" class="btn-primary"><i class="fa-solid fa-plus"></i> ເພີ່ມ</a></div>
<div class="tbl-wrap"><table class="tbl">
<thead><tr><th width="120">ຮູບ</th><th>ຫົວຂໍ້</th><th>ຫົວຂໍ້ຮອງ</th><th>ລຳດັບ</th><th>ສະຖານະ</th><th width="120">ຈັດການ</th></tr></thead>
<tbody>
<?php foreach($items as $s): ?>
<tr>
  <td><div class="thumb wide" style="background-image:url('<?= $s['image']?upload_url($s['image']):asset('images/hero-bg.svg') ?>')"></div></td>
  <td><?= e($s['title']) ?></td><td><?= e(truncate($s['subtitle'], 50)) ?></td><td><?= $s['sort_order'] ?></td>
  <td><?= $s['active']?'<span class="pill pill-ok">ເປີດ</span>':'<span class="pill pill-off">ປິດ</span>' ?></td>
  <td class="actions">
    <a href="?action=edit&id=<?= $s['id'] ?>" class="btn-ic"><i class="fa-solid fa-pen"></i></a>
    <form method="post" style="display:inline" onsubmit="return confirm('ລຶບ?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $s['id'] ?>"><button class="btn-ic btn-del"><i class="fa-solid fa-trash"></i></button></form>
  </td>
</tr>
<?php endforeach; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
