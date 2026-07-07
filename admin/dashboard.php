<?php
$adminTitle = 'ໜ້າຫຼັກ';
require_once __DIR__ . '/_header.php';

$stats = [
    'projects' => db()->query("SELECT COUNT(*) FROM projects")->fetchColumn(),
    'services' => db()->query("SELECT COUNT(*) FROM services")->fetchColumn(),
    'news' => db()->query("SELECT COUNT(*) FROM news")->fetchColumn(),
    'messages' => db()->query("SELECT COUNT(*) FROM messages")->fetchColumn(),
    'unread' => db()->query("SELECT COUNT(*) FROM messages WHERE is_read=0")->fetchColumn(),
    'views' => db()->query("SELECT SUM(views) FROM news")->fetchColumn(),
];
$recent_msg = db()->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
$recent_news = db()->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 5")->fetchAll();
?>

<div class="dash-stats">
  <div class="stat-box"><div class="sb-icon bg1"><i class="fa-solid fa-building"></i></div><div><div class="sb-num"><?= $stats['projects'] ?></div><div class="sb-label">ໂຄງການທັງໝົດ</div></div></div>
  <div class="stat-box"><div class="sb-icon bg2"><i class="fa-solid fa-briefcase"></i></div><div><div class="sb-num"><?= $stats['services'] ?></div><div class="sb-label">ບໍລິການ</div></div></div>
  <div class="stat-box"><div class="sb-icon bg3"><i class="fa-solid fa-newspaper"></i></div><div><div class="sb-num"><?= $stats['news'] ?></div><div class="sb-label">ຂ່າວສານ</div></div></div>
  <div class="stat-box"><div class="sb-icon bg4"><i class="fa-solid fa-envelope"></i></div><div><div class="sb-num"><?= $stats['messages'] ?></div><div class="sb-label">ຂໍ້ຄວາມ (<?= $stats['unread'] ?> ໃໝ່)</div></div></div>
  <div class="stat-box"><div class="sb-icon bg5"><i class="fa-solid fa-eye"></i></div><div><div class="sb-num"><?= (int)$stats['views'] ?></div><div class="sb-label">ຍອດເບິ່ງຂ່າວ</div></div></div>
</div>

<div class="dash-grid">
  <div class="panel">
    <div class="panel-h"><h3><i class="fa-solid fa-envelope"></i> ຂໍ້ຄວາມລ່າສຸດ</h3><a href="messages.php" class="btn-sm">ເບິ່ງທັງໝົດ</a></div>
    <table class="tbl">
      <thead><tr><th>ຊື່</th><th>ຫົວຂໍ້</th><th>ວັນທີ</th><th>ສະຖານະ</th></tr></thead>
      <tbody>
      <?php foreach($recent_msg as $m): ?>
        <tr><td><?= e($m['name']) ?></td><td><?= e(truncate($m['subject']?:$m['message'], 40)) ?></td><td><?= time_ago($m['created_at']) ?></td><td><?php if($m['is_read']): ?><span class="pill pill-ok">ອ່ານແລ້ວ</span><?php else: ?><span class="pill pill-new">ໃໝ່</span><?php endif; ?></td></tr>
      <?php endforeach; ?>
      <?php if(empty($recent_msg)): ?><tr><td colspan="4" class="empty-cell">ຍັງບໍ່ມີຂໍ້ຄວາມ</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <div class="panel">
    <div class="panel-h"><h3><i class="fa-solid fa-newspaper"></i> ຂ່າວລ່າສຸດ</h3><a href="news.php" class="btn-sm">ຈັດການ</a></div>
    <table class="tbl">
      <thead><tr><th>ຫົວຂໍ້</th><th>ຍອດເບິ່ງ</th><th>ວັນທີ</th></tr></thead>
      <tbody>
      <?php foreach($recent_news as $n): ?>
        <tr><td><?= e(truncate($n['title'], 40)) ?></td><td><?= (int)$n['views'] ?></td><td><?= time_ago($n['created_at']) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="quick-actions">
  <h3>ການດຳເນີນການດ່ວນ</h3>
  <div class="qa-grid">
    <a href="projects.php?action=new" class="qa"><i class="fa-solid fa-plus"></i><span>ເພີ່ມໂຄງການ</span></a>
    <a href="news.php?action=new" class="qa"><i class="fa-solid fa-plus"></i><span>ຂຽນຂ່າວ</span></a>
    <a href="services.php?action=new" class="qa"><i class="fa-solid fa-plus"></i><span>ເພີ່ມບໍລິການ</span></a>
    <a href="settings.php" class="qa"><i class="fa-solid fa-gear"></i><span>ຕັ້ງຄ່າ</span></a>
  </div>
</div>

<?php require __DIR__ . '/_footer.php'; ?>
