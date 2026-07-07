<?php
// Install / Initialize DB
if (!defined('DB_PATH')) {
    require_once __DIR__ . '/config.php';
}

$pdo = db();

$pdo->exec("
CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    fullname TEXT,
    email TEXT,
    role TEXT DEFAULT 'admin',
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS settings (
    key TEXT PRIMARY KEY,
    value TEXT
);

CREATE TABLE IF NOT EXISTS pages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug TEXT UNIQUE NOT NULL,
    title TEXT NOT NULL,
    content TEXT,
    updated_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS services (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    icon TEXT DEFAULT 'fa-solid fa-hammer',
    short_desc TEXT,
    description TEXT,
    image TEXT,
    sort_order INTEGER DEFAULT 0,
    active INTEGER DEFAULT 1,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS projects (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    category TEXT,
    location TEXT,
    client TEXT,
    year TEXT,
    description TEXT,
    image TEXT,
    gallery TEXT,
    status TEXT DEFAULT 'completed',
    featured INTEGER DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS news (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL,
    slug TEXT,
    excerpt TEXT,
    content TEXT,
    image TEXT,
    author TEXT,
    published INTEGER DEFAULT 1,
    views INTEGER DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    email TEXT,
    phone TEXT,
    subject TEXT,
    message TEXT,
    is_read INTEGER DEFAULT 0,
    created_at TEXT DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS team (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    position TEXT,
    bio TEXT,
    image TEXT,
    facebook TEXT,
    linkedin TEXT,
    email TEXT,
    sort_order INTEGER DEFAULT 0
);

CREATE TABLE IF NOT EXISTS partners (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    logo TEXT,
    url TEXT,
    sort_order INTEGER DEFAULT 0
);

CREATE TABLE IF NOT EXISTS testimonials (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    position TEXT,
    content TEXT,
    image TEXT,
    rating INTEGER DEFAULT 5,
    active INTEGER DEFAULT 1
);

CREATE TABLE IF NOT EXISTS sliders (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT,
    subtitle TEXT,
    button_text TEXT,
    button_link TEXT,
    image TEXT,
    sort_order INTEGER DEFAULT 0,
    active INTEGER DEFAULT 1
);
");

// Seed default admin
$stmt = $pdo->query("SELECT COUNT(*) as c FROM users");
if ($stmt->fetch()['c'] == 0) {
    $pw = password_hash('admin123', PASSWORD_DEFAULT);
    $pdo->prepare("INSERT INTO users (username, password, fullname, email, role) VALUES (?, ?, ?, ?, ?)")
        ->execute(['admin', $pw, 'ຜູ້ດູແລລະບົບ', 'admin@company.la', 'super']);
}

// Seed settings
$settings = [
    'site_name' => 'ບໍລິສັດ ກໍ່ສ້າງລາວ ພັດທະນາ',
    'site_name_en' => 'Lao Development Construction Co., Ltd',
    'site_tagline' => 'ຜູ້ນຳດ້ານກໍ່ສ້າງເຄຫາ ແລະ ຂົວທາງ',
    'site_description' => 'ບໍລິສັດຂອງພວກເຮົາໃຫ້ບໍລິການດ້ານການອອກແບບ ແລະ ກໍ່ສ້າງໂຄງການເຄຫາ, ຂົວທາງ, ອາຄານພາຍໃນ ສ.ປ.ປ ລາວ ດ້ວຍປະສົບການຫຼາຍກວ່າ 15 ປີ',
    'contact_phone' => '+856 20 5555 1234',
    'contact_email' => 'info@lao-dev.la',
    'contact_address' => 'ບ້ານ ໂພນທັນ, ເມືອງ ຈັນທະບູລີ, ນະຄອນຫຼວງວຽງຈັນ, ສ.ປ.ປ ລາວ',
    'facebook' => 'https://facebook.com/',
    'youtube' => 'https://youtube.com/',
    'whatsapp' => '+8562055551234',
    'primary_color' => '#c8102e',
    'secondary_color' => '#1a3d5c',
    'about_short' => 'ພວກເຮົາເປັນບໍລິສັດກໍ່ສ້າງຊັ້ນນຳໃນ ສ.ປ.ປ ລາວ ດຳເນີນທຸລະກິດຕັ້ງແຕ່ປີ 2010 ໂດຍໄດ້ຮັບຄວາມໄວ້ວາງໃຈຈາກລູກຄ້າຫຼາຍພັນລາຍ',
    'about_content' => 'ບໍລິສັດ ກໍ່ສ້າງລາວ ພັດທະນາ ໄດ້ຮັບການສ້າງຕັ້ງຂຶ້ນໃນປີ 2010 ດ້ວຍວິໄສທັດທີ່ຈະເປັນຜູ້ນຳດ້ານການກໍ່ສ້າງເຄຫາ ແລະ ຂົວທາງ ໃນປະເທດລາວ. ພວກເຮົາໃຫ້ຄວາມສຳຄັນກັບຄຸນນະພາບ, ຄວາມປອດໄພ ແລະ ຄວາມພໍໃຈຂອງລູກຄ້າ. ດ້ວຍທີມງານວິສະວະກອນທີ່ມີປະສົບການ ແລະ ອຸປະກອນທີ່ທັນສະໄໝ ພວກເຮົາພ້ອມທີ່ຈະສະໜອງໂຄງການໃນທຸກຂະໜາດ.',
    'vision' => 'ເປັນບໍລິສັດກໍ່ສ້າງອັນດັບໜຶ່ງໃນ ສ.ປ.ປ ລາວ ພາຍໃນປີ 2030',
    'mission' => 'ສະໜອງບໍລິການກໍ່ສ້າງທີ່ມີຄຸນນະພາບສູງ, ປອດໄພ ແລະ ຮັກສາສິ່ງແວດລ້ອມ',
    'stats_projects' => '250',
    'stats_clients' => '180',
    'stats_engineers' => '45',
    'stats_years' => '15',
    'footer_text' => '© 2026 ບໍລິສັດ ກໍ່ສ້າງລາວ ພັດທະນາ ຈຳກັດ. ສະຫງວນລິຂະສິດ.',
    'map_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15618.87!2d102.63!3d17.97!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2sVientiane!5e0!3m2!1sen!2sla!4v1234567890" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>'
];
$stmt = $pdo->prepare("INSERT OR IGNORE INTO settings (key, value) VALUES (?, ?)");
foreach ($settings as $k => $v) $stmt->execute([$k, $v]);

// Seed services
$services = [
    ['ກໍ່ສ້າງເຄຫາ', 'fa-solid fa-house-chimney', 'ອອກແບບ ແລະ ກໍ່ສ້າງບ້ານພັກອາໄສທຸກຮູບແບບ', 'ໃຫ້ບໍລິການອອກແບບ ແລະ ກໍ່ສ້າງເຄຫາທຸກປະເພດ ທັງບ້ານດ່ຽວ, ວິນລ້າ, ອາຄານທີ່ຢູ່ອາໄສ ດ້ວຍທີມສະຖາປະນິກທີ່ມີປະສົບການ.'],
    ['ກໍ່ສ້າງຂົວທາງ', 'fa-solid fa-road-bridge', 'ໂຄງການຂົວທາງທຸກຂະໜາດ', 'ຮັບເໝົາກໍ່ສ້າງຂົວທາງລະຫວ່າງເມືອງ, ຂົວແມ່ນ້ຳ ແລະ ຂົວທາງດ່ວນ ດ້ວຍມາດຕະຖານສາກົນ.'],
    ['ອາຄານພານິດ', 'fa-solid fa-building', 'ອາຄານພານິດ ແລະ ອຸດສາຫະກຳ', 'ອອກແບບ ແລະ ກໍ່ສ້າງອາຄານພານິດ, ໂຮງແຮມ, ຫ້າງສັບພະສິນຄ້າ ແລະ ໂຮງງານອຸດສາຫະກຳ.'],
    ['ອອກແບບໂຄງສ້າງ', 'fa-solid fa-compass-drafting', 'ວິສະວະກຳໂຄງສ້າງມືອາຊີບ', 'ໃຫ້ບໍລິການອອກແບບໂຄງສ້າງ, ຄິດໄລ່ຄວາມແຂງແຮງ ໂດຍວິສະວະກອນໃບອະນຸຍາດ.'],
    ['ປັບປຸງແຕ່ງເຕີມ', 'fa-solid fa-paint-roller', 'ຕົກແຕ່ງພາຍໃນ ແລະ ພາຍນອກ', 'ຮັບຕົກແຕ່ງພາຍໃນ, ປັບປຸງບ້ານເກົ່າ, ຕໍ່ເຕີມອາຄານ ໃນຮູບແບບທີ່ທັນສະໄໝ.'],
    ['ທີ່ປຶກສາໂຄງການ', 'fa-solid fa-clipboard-check', 'ຄຸ້ມຄອງ ແລະ ໃຫ້ຄຳປຶກສາ', 'ໃຫ້ຄຳປຶກສາຄຸ້ມຄອງໂຄງການ, ຄວບຄຸມງບປະມານ, ຄຸນນະພາບ ແລະ ຄວາມປອດໄພ.'],
];
$stmt = $pdo->prepare("INSERT INTO services (title, icon, short_desc, description, sort_order) VALUES (?, ?, ?, ?, ?)");
foreach ($services as $i => $s) $stmt->execute([$s[0], $s[1], $s[2], $s[3], $i]);

// Seed projects
$projects = [
    ['ໂຄງການບ້ານພັກ ໂພນທັນ ວິນລ້າ', 'ເຄຫາ', 'ນະຄອນຫຼວງວຽງຈັນ', 'ບໍລິສັດ ພັດທະນາເຄຫາ', '2024', 'ໂຄງການວິນລ້າຫລູຫຼາ 50 ຫລັງ ໃນເນື້ອທີ່ 12 ເຮັກຕາ', 'completed', 1],
    ['ຂົວຂ້າມແມ່ນ້ຳຂອງ ປາກເຊ', 'ຂົວທາງ', 'ແຂວງ ຈຳປາສັກ', 'ກະຊວງໂຍທາທິການ', '2023', 'ຂົວຄອນກຣີດເສີມເຫຼັກ ຄວາມຍາວ 850 ແມັດ', 'completed', 1],
    ['ອາຄານສຳນັກງານ ITECC', 'ອາຄານພານິດ', 'ນະຄອນຫຼວງວຽງຈັນ', 'ITECC Group', '2024', 'ອາຄານສຳນັກງານ 15 ຊັ້ນ ພ້ອມທີ່ຈອດລົດໃຕ້ດິນ', 'completed', 1],
    ['ໂຮງແຮມ ຫຼວງພະບາງ ຣີສອດ', 'ອາຄານພານິດ', 'ຫຼວງພະບາງ', 'Luxury Hotels Ltd', '2025', 'ໂຮງແຮມ 5 ດາວ 120 ຫ້ອງພັກ ພ້ອມສະລອຍນ້ຳ', 'in-progress', 1],
    ['ທາງຫຼວງ ວຽງຈັນ-ວັງວຽງ ໄລຍະ 2', 'ຂົວທາງ', 'ແຂວງ ວຽງຈັນ', 'ລັດຖະບານລາວ', '2025', 'ທາງດ່ວນ 4 ຊ່ອງຈາລະຈອນ ຄວາມຍາວ 45 ກມ', 'in-progress', 0],
    ['ໝູ່ບ້ານຈັດສັນ ດົງໂດກ', 'ເຄຫາ', 'ນະຄອນຫຼວງວຽງຈັນ', 'ບໍລິສັດ ດົງໂດກ ພັດທະນາ', '2022', 'ໝູ່ບ້ານຈັດສັນ 120 ຫລັງ', 'completed', 0],
];
$stmt = $pdo->prepare("INSERT INTO projects (title, category, location, client, year, description, status, featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
foreach ($projects as $p) $stmt->execute($p);

// Seed news
$news = [
    ['ບໍລິສັດເຮົາໄດ້ຮັບລາງວັນຜູ້ຮັບເໝົາດີເດັ່ນ 2025', 'ໃນງານມອບລາງວັນປະຈຳປີຂອງສະມາຄົມຜູ້ຮັບເໝົາລາວ', 'ບໍລິສັດຂອງພວກເຮົາຮູ້ສຶກເປັນກຽດຢ່າງຍິ່ງທີ່ໄດ້ຮັບລາງວັນ "ຜູ້ຮັບເໝົາດີເດັ່ນປະຈຳປີ 2025" ຈາກສະມາຄົມຜູ້ຮັບເໝົາລາວ. ລາງວັນນີ້ເປັນການຢືນຢັນຄຸນນະພາບ ແລະ ຄວາມຕັ້ງໃຈຂອງທີມງານທຸກຄົນ.'],
    ['ເລີ່ມກໍ່ສ້າງໂຄງການທາງດ່ວນສາຍໃໝ່', 'ໂຄງການທາງດ່ວນ ວຽງຈັນ-ວັງວຽງ ໄລຍະ 2 ໄດ້ຖືກເປີດຢ່າງເປັນທາງການ', 'ພິທີວາງສີລາລິດເລີ່ມການກໍ່ສ້າງໂຄງການທາງດ່ວນ ວຽງຈັນ-ວັງວຽງ ໄລຍະ 2 ໄດ້ຈັດຂຶ້ນເມື່ອວັນທີ 15 ກຸມພາ 2026. ໂຄງການມີມູນຄ່າ 250 ລ້ານໂດລາ ຄາດວ່າຈະສຳເລັດພາຍໃນປີ 2028.'],
    ['ເປີດຮັບສະໝັກວິສະວະກອນ ແລະ ຊ່າງເຕັກນິກ', 'ຂະຫຍາຍທີມງານເພື່ອຮອງຮັບໂຄງການໃໝ່', 'ບໍລິສັດຂອງພວກເຮົາກຳລັງເປີດຮັບສະໝັກວິສະວະກອນໂຍທາ, ສະຖາປະນິກ ແລະ ຊ່າງເຕັກນິກ ຫຼາຍຕຳແໜ່ງ. ຜູ້ສົນໃຈສາມາດສົ່ງໃບສະໝັກໄດ້ທີ່ອີເມວຂອງບໍລິສັດ.'],
    ['ເຕັກໂນໂລຢີ BIM ໃນການອອກແບບໂຄງການ', 'ບໍລິສັດເຮົານຳໃຊ້ BIM ເພື່ອຍົກລະດັບຄຸນນະພາບ', 'ພວກເຮົາໄດ້ນຳໃຊ້ເຕັກໂນໂລຢີ Building Information Modeling (BIM) ໃນທຸກໂຄງການໃໝ່ ເພື່ອຫຼຸດຜ່ອນຄວາມຜິດພາດ ແລະ ປະຢັດງບປະມານໃຫ້ລູກຄ້າ.'],
];
$stmt = $pdo->prepare("INSERT INTO news (title, slug, excerpt, content, author) VALUES (?, ?, ?, ?, ?)");
foreach ($news as $i => $n) {
    $slug = 'news-' . ($i+1);
    $stmt->execute([$n[0], $slug, $n[1], $n[2], 'ຝ່າຍປະຊາສຳພັນ']);
}

// Seed sliders
$sliders = [
    ['ຜູ້ນຳດ້ານກໍ່ສ້າງເຄຫາ ແລະ ຂົວທາງ', 'ດ້ວຍປະສົບການຫຼາຍກວ່າ 15 ປີ ພວກເຮົາພ້ອມສ້າງສັນທຸກໂຄງການ', 'ເບິ່ງຜົນງານ', '?page=projects'],
    ['ຄຸນນະພາບ ແລະ ຄວາມປອດໄພ ເປັນຫົວໃຈ', 'ທຸກໂຄງການຕ້ອງໄດ້ມາດຕະຖານສາກົນ', 'ບໍລິການຂອງເຮົາ', '?page=services'],
    ['ທີມງານວິສະວະກອນມືອາຊີບ', 'ພ້ອມໃຫ້ຄຳປຶກສາ ແລະ ບໍລິການ', 'ຕິດຕໍ່ພວກເຮົາ', '?page=contact'],
];
$stmt = $pdo->prepare("INSERT INTO sliders (title, subtitle, button_text, button_link, sort_order) VALUES (?, ?, ?, ?, ?)");
foreach ($sliders as $i => $s) $stmt->execute([$s[0], $s[1], $s[2], $s[3], $i]);

// Seed team
$team = [
    ['ທ່ານ ສົມສັກ ວົງພະຈັນ', 'ປະທານບໍລິສັດ', 'ວິສະວະກອນໂຍທາ ປະສົບການຫຼາຍກວ່າ 25 ປີ'],
    ['ນາງ ຈັນທະລີ ພົມມະຈັນ', 'ຮອງປະທານ', 'ຜູ້ຊ່ຽວຊານດ້ານການບໍລິຫານໂຄງການ'],
    ['ທ່ານ ວິໄລ ສີສະຫວັດ', 'ຫົວໜ້າວິສະວະກອນ', 'ຜູ້ຊ່ຽວຊານດ້ານໂຄງສ້າງຂົວທາງ'],
    ['ນາງ ມະນີວັນ ແກ້ວດວງ', 'ຫົວໜ້າສະຖາປະນິກ', 'ຮັບຜິດຊອບການອອກແບບເຄຫາທັງໝົດ'],
];
$stmt = $pdo->prepare("INSERT INTO team (name, position, bio, sort_order) VALUES (?, ?, ?, ?)");
foreach ($team as $i => $t) $stmt->execute([$t[0], $t[1], $t[2], $i]);

// Seed testimonials
$testi = [
    ['ທ່ານ ບຸນມີ ພັນທະວົງ', 'ເຈົ້າຂອງໂຄງການ', 'ພໍໃຈຫຼາຍກັບຄຸນນະພາບການກໍ່ສ້າງ ແລະ ການສົ່ງມອບຕົງເວລາ. ຂໍແນະນຳໃຫ້ໝູ່ເພື່ອນທຸກຄົນ.', 5],
    ['ນາງ ດາວັນ ໄຊຍະວົງ', 'ຜູ້ຈັດການທົ່ວໄປ', 'ທີມງານມືອາຊີບຫຼາຍ ໃຫ້ຄຳປຶກສາດີ ແລະ ເຮັດວຽກປານີດ. ຈະຮ່ວມງານກັນຕໍ່ໄປແນ່ນອນ.', 5],
    ['ທ່ານ ຄຳຫຼ້າ ວົງສີ', 'ວິສະວະກອນທີ່ປຶກສາ', 'ບໍລິສັດນີ້ມີມາດຕະຖານສູງ, ຄວາມປອດໄພດີເລີດ, ເປັນຕົວຢ່າງໃນວົງການ.', 5],
];
$stmt = $pdo->prepare("INSERT INTO testimonials (name, position, content, rating) VALUES (?, ?, ?, ?)");
foreach ($testi as $t) $stmt->execute($t);

// Seed partners
$partners = [
    ['ກະຊວງໂຍທາທິການ ແລະ ຂົນສົ່ງ', '', '#'],
    ['ບໍລິສັດ ຊີເມັນລາວ', '', '#'],
    ['ທະນາຄານພັດທະນາລາວ', '', '#'],
    ['ITECC Group', '', '#'],
    ['ບໍລິສັດ ເຫຼັກລາວ', '', '#'],
    ['Luxury Hotels Ltd', '', '#'],
];
$stmt = $pdo->prepare("INSERT INTO partners (name, logo, url, sort_order) VALUES (?, ?, ?, ?)");
foreach ($partners as $i => $p) $stmt->execute([$p[0], $p[1], $p[2], $i]);

// Seed pages
$pages_seed = [
    ['privacy', 'ນະໂຍບາຍຄວາມເປັນສ່ວນຕົວ', '<p>ບໍລິສັດຂອງພວກເຮົາໃຫ້ຄວາມສຳຄັນຕໍ່ຄວາມເປັນສ່ວນຕົວຂອງທ່ານ...</p>'],
    ['terms', 'ຂໍ້ກຳນົດການບໍລິການ', '<p>ໂດຍການໃຊ້ບໍລິການຂອງພວກເຮົາ ທ່ານຕົກລົງກັບຂໍ້ກຳນົດຕໍ່ໄປນີ້...</p>'],
];
$stmt = $pdo->prepare("INSERT OR IGNORE INTO pages (slug, title, content) VALUES (?, ?, ?)");
foreach ($pages_seed as $p) $stmt->execute($p);
