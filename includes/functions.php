<?php
function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

function setting($key, $default = '') {
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        foreach (db()->query("SELECT key, value FROM settings")->fetchAll() as $r) {
            $cache[$r['key']] = $r['value'];
        }
    }
    return $cache[$key] ?? $default;
}

function url($path = '') { return BASE_URL . '/' . ltrim($path, '/'); }

function asset($p) { return url('assets/' . ltrim($p, '/')); }

function upload_url($p) {
    if (!$p) return asset('images/placeholder.svg');
    if (strpos($p, 'http') === 0) return $p;
    return url('assets/uploads/' . ltrim($p, '/'));
}

function is_logged_in() { return isset($_SESSION['user_id']); }

function require_login() {
    if (!is_logged_in()) {
        header('Location: ' . url('admin/'));
        exit;
    }
}

function current_user() {
    if (!is_logged_in()) return null;
    static $u = null;
    if ($u === null) {
        $stmt = db()->prepare("SELECT * FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $u = $stmt->fetch();
    }
    return $u;
}

function flash($msg = null, $type = 'success') {
    if ($msg !== null) {
        $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
        return;
    }
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function csrf_token() {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}

function verify_csrf() {
    $t = $_POST['csrf'] ?? '';
    if (!$t || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        flash('ໂທເຄັນຄວາມປອດໄພບໍ່ຖືກຕ້ອງ', 'error');
        header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? url('admin/')));
        exit;
    }
}

function upload_file($file, $subdir = 'projects') {
    if (empty($file['tmp_name']) || $file['error'] !== UPLOAD_ERR_OK) return null;
    $allowed = ['jpg','jpeg','png','gif','webp','svg'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed)) return null;
    $dir = UPLOAD_PATH . '/' . $subdir;
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $name = uniqid() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file['name']);
    if (move_uploaded_file($file['tmp_name'], $dir . '/' . $name)) {
        return $subdir . '/' . $name;
    }
    return null;
}

function time_ago($ts) {
    $t = strtotime($ts);
    $diff = time() - $t;
    if ($diff < 60) return 'ດຽວນີ້';
    if ($diff < 3600) return floor($diff/60) . ' ນາທີກ່ອນ';
    if ($diff < 86400) return floor($diff/3600) . ' ຊົ່ວໂມງກ່ອນ';
    if ($diff < 2592000) return floor($diff/86400) . ' ວັນກ່ອນ';
    return date('d/m/Y', $t);
}

function lao_date($ts) {
    $months = ['', 'ມັງກອນ','ກຸມພາ','ມີນາ','ເມສາ','ພຶດສະພາ','ມິຖຸນາ','ກໍລະກົດ','ສິງຫາ','ກັນຍາ','ຕຸລາ','ພະຈິກ','ທັນວາ'];
    $t = strtotime($ts);
    return date('d', $t) . ' ' . $months[(int)date('n', $t)] . ' ' . date('Y', $t);
}

function truncate($s, $len = 150) {
    $s = strip_tags($s ?? '');
    if (function_exists('mb_strlen')) {
        if (mb_strlen($s) <= $len) return $s;
        return mb_substr($s, 0, $len) . '...';
    }
    // Fallback UTF-8-safe truncation
    if (strlen($s) <= $len) return $s;
    $out = ''; $count = 0; $i = 0; $bytes = strlen($s);
    while ($i < $bytes && $count < $len) {
        $c = ord($s[$i]);
        if ($c < 0x80) $step = 1;
        elseif (($c & 0xE0) === 0xC0) $step = 2;
        elseif (($c & 0xF0) === 0xE0) $step = 3;
        elseif (($c & 0xF8) === 0xF0) $step = 4;
        else $step = 1;
        $out .= substr($s, $i, $step);
        $i += $step; $count++;
    }
    return $out . ($i < $bytes ? '...' : '');
}
