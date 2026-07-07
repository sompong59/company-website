<?php
$adminTitle = 'ຈັດການໂຄງການ';
require_once __DIR__ . '/_header.php';

$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $act = $_POST['act'] ?? '';
    if ($act === 'save') {
        $img = upload_file($_FILES['image'] ?? [], 'projects');
        $data = [
            trim($_POST['title']), trim($_POST['category']), trim($_POST['location']),
            trim($_POST['client']), trim($_POST['year']), trim($_POST['description']),
            $_POST['status'], (int)!empty($_POST['featured'])
        ];
        if ($id) {
            if ($img) {
                $data[] = $img; $data[] = $id;
                db()->prepare("UPDATE projects SET title=?,category=?,location=?,client=?,year=?,description=?,status=?,featured=?,image=? WHERE id=?")->execute($data);
            } else {
                $data[] = $id;
                db()->prepare("UPDATE projects SET title=?,category=?,location=?,client=?,year=?,description=?,status=?,featured=? WHERE id=?")->execute($data);
            }
            flash('ອັບເດດໂຄງການສຳເລັດ');
        } else {
            $data[] = $img;
            db()->prepare("INSERT INTO projects (title,category,location,client,year,description,status,featured,image) VALUES (?,?,?,?,?,?,?,?,?)")->execute($data);
            flash('ເພີ່ມໂຄງການສຳເລັດ');
        }
        header('Location: projects.php'); exit;
    } elseif ($act === 'delete') {
        db()->prepare("DELETE FROM projects WHERE id=?")->execute([$id]);
        flash('ລຶບໂຄງການແລ້ວ');
        header('Location: projects.php'); exit;
    }
}

if ($action === 'new' || $action === 'edit'):
    $item = ['title'=>'','category'=>'','location'=>'','client'=>'','year'=>date('Y'),'description'=>'','status'=>'completed','featured'=>0,'image'=>''];
    if ($id) {
        $stmt = db()->prepare("SELECT * FROM projects WHERE id=?");
        $stmt->execute([$id]);
        $item = $stmt->fetch() ?: $item;
    }
?>
<div class="page-head">
  <h2><?= $id?'ແກ້ໄຂ':'ເພີ່ມ' ?> ໂຄງການ</h2>
  <a href="projects.php" class="btn-sec"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a>
</div>
<form method="post" enctype="multipart/form-data" class="admin-form">
  <input type="hidden" name="csrf" value="<?= csrf_token() ?>">
  <input type="hidden" name="act" value="save">
  <div class="form-grid">
    <div class="form-group full"><label>ຊື່ໂຄງການ *</label><input type="text" name="title" value="<?= e($item['title']) ?>" required></div>
    <div class="form-group"><label>ໝວດ</label><input type="text" name="category" value="<?= e($item['category']) ?>" placeholder="ເຄຫາ / ຂົວທາງ / ອາຄານພານິດ"></div>
    <div class="form-group"><label>ສະຖານທີ່</label><input type="text" name="location" value="<?= e($item['location']) ?>"></div>
    <div class="form-group"><label>ລູກຄ້າ</label><input type="text" name="client" value="<?= e($item['client']) ?>"></div>
    <div class="form-group"><label>ປີ</label><input type="text" name="year" value="<?= e($item['year']) ?>"></div>
    <div class="form-group"><label>ສະຖານະ</label>
      <select name="status">
        <option value="completed" <?= $item['status']==='completed'?'selected':'' ?>>ສຳເລັດ</option>
        <option value="in-progress" <?= $item['status']==='in-progress'?'selected':'' ?>>ກຳລັງດຳເນີນ</option>
      </select>
    </div>
    <div class="form-group"><label><input type="checkbox" name="featured" value="1" <?= $item['featured']?'checked':'' ?>> ໂຄງການເດັ່ນ (ສະແດງໃນໜ້າຫຼັກ)</label></div>
    <div class="form-group full"><label>ລາຍລະອຽດ</label><textarea name="description" rows="5"><?= e($item['description']) ?></textarea></div>
    <div class="form-group full"><label>ຮູບພາບ</label>
      <?php if($item['image']): ?><div class="cur-img"><img src="<?= upload_url($item['image']) ?>" style="max-width:200px;border-radius:8px"></div><?php endif; ?>
      <input type="file" name="image" accept="image/*">
    </div>
  </div>
  <button class="btn-primary"><i class="fa-solid fa-save"></i> ບັນທຶກ</button>
</form>
<?php else:
    $projects = db()->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll();
?>
<div class="page-head">
  <h2>ໂຄງການທັງໝົດ (<?= count($projects) ?>)</h2>
  <a href="?action=new" class="btn-primary"><i class="fa-solid fa-plus"></i> ເພີ່ມໂຄງການ</a>
</div>
<div class="tbl-wrap">
<table class="tbl">
  <thead><tr><th width="70">ຮູບ</th><th>ຊື່</th><th>ໝວດ</th><th>ສະຖານທີ່</th><th>ປີ</th><th>ສະຖານະ</th><th>ເດັ່ນ</th><th width="120">ຈັດການ</th></tr></thead>
  <tbody>
  <?php foreach($projects as $p): ?>
    <tr>
      <td><div class="thumb" style="background-image:url('<?= $p['image']?upload_url($p['image']):asset('images/project-placeholder.svg') ?>')"></div></td>
      <td><?= e($p['title']) ?></td>
      <td><?= e($p['category']) ?></td>
      <td><?= e($p['location']) ?></td>
      <td><?= e($p['year']) ?></td>
      <td><?= $p['status']==='completed'?'<span class="pill pill-ok">ສຳເລັດ</span>':'<span class="pill pill-warn">ດຳເນີນ</span>' ?></td>
      <td><?= $p['featured']?'<i class="fa-solid fa-star" style="color:#ffc107"></i>':'-' ?></td>
      <td class="actions">
        <a href="?action=edit&id=<?= $p['id'] ?>" class="btn-ic" title="ແກ້ໄຂ"><i class="fa-solid fa-pen"></i></a>
        <form method="post" style="display:inline" onsubmit="return confirm('ຢືນຢັນລຶບ?')"><input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $p['id'] ?>"><a href="?action=delete&id=<?= $p['id'] ?>" onclick="event.preventDefault();this.closest('form').submit()" class="btn-ic btn-del"><i class="fa-solid fa-trash"></i></a></form>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
