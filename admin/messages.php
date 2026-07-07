<?php
$adminTitle = 'ຂໍ້ຄວາມຈາກລູກຄ້າ';
require_once __DIR__ . '/_header.php';
$id = (int)($_GET['id'] ?? 0); $action = $_GET['action'] ?? 'list';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    if (($_POST['act'] ?? '') === 'delete') { db()->prepare("DELETE FROM messages WHERE id=?")->execute([$id]); flash('ລຶບແລ້ວ'); header('Location: messages.php'); exit; }
}

if ($action === 'view' && $id):
    $s = db()->prepare("SELECT * FROM messages WHERE id=?"); $s->execute([$id]); $m = $s->fetch();
    if ($m && !$m['is_read']) db()->prepare("UPDATE messages SET is_read=1 WHERE id=?")->execute([$id]);
?>
<div class="page-head"><h2>ລາຍລະອຽດຂໍ້ຄວາມ</h2><a href="messages.php" class="btn-sec"><i class="fa-solid fa-arrow-left"></i> ກັບຄືນ</a></div>
<div class="msg-view">
  <div class="mv-row"><label>ຊື່:</label><strong><?= e($m['name']) ?></strong></div>
  <div class="mv-row"><label>ອີເມວ:</label><a href="mailto:<?= e($m['email']) ?>"><?= e($m['email']) ?></a></div>
  <div class="mv-row"><label>ໂທລະສັບ:</label><?= e($m['phone']) ?></div>
  <div class="mv-row"><label>ຫົວຂໍ້:</label><?= e($m['subject']) ?></div>
  <div class="mv-row"><label>ວັນທີ:</label><?= lao_date($m['created_at']) ?></div>
  <div class="mv-msg"><label>ຂໍ້ຄວາມ:</label><div class="msg-body"><?= nl2br(e($m['message'])) ?></div></div>
  <form method="post" onsubmit="return confirm('ລຶບຂໍ້ຄວາມ?')">
    <input type="hidden" name="csrf" value="<?= csrf_token() ?>"><input type="hidden" name="act" value="delete"><input type="hidden" name="id" value="<?= $m['id'] ?>">
    <button class="btn-del-lg"><i class="fa-solid fa-trash"></i> ລຶບຂໍ້ຄວາມ</button>
  </form>
</div>
<?php else: $items = db()->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll(); ?>
<div class="page-head"><h2>ຂໍ້ຄວາມທັງໝົດ (<?= count($items) ?>)</h2></div>
<div class="tbl-wrap"><table class="tbl">
<thead><tr><th>ຊື່</th><th>ອີເມວ</th><th>ຫົວຂໍ້</th><th>ວັນທີ</th><th>ສະຖານະ</th><th width="120">ຈັດການ</th></tr></thead><tbody>
<?php foreach($items as $m): ?>
<tr class="<?= !$m['is_read']?'unread':'' ?>">
  <td><strong><?= e($m['name']) ?></strong></td><td><?= e($m['email']) ?></td>
  <td><?= e(truncate($m['subject']?:$m['message'], 50)) ?></td>
  <td><?= time_ago($m['created_at']) ?></td>
  <td><?= $m['is_read']?'<span class="pill pill-ok">ອ່ານແລ້ວ</span>':'<span class="pill pill-new">ໃໝ່</span>' ?></td>
  <td class="actions">
    <a href="?action=view&id=<?= $m['id'] ?>" class="btn-ic"><i class="fa-solid fa-eye"></i></a>
  </td>
</tr>
<?php endforeach; ?>
<?php if(empty($items)): ?><tr><td colspan="6" class="empty-cell">ຍັງບໍ່ມີຂໍ້ຄວາມ</td></tr><?php endif; ?>
</tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>
