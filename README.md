# ບໍລິສັດ ກໍ່ສ້າງລາວ ພັດທະນາ - Website + CMS

ເວັບໄຊບໍລິສັດພ້ອມລະບົບ CMS ຄົບຖ້ວນ ສຳລັບບໍລິສັດກໍ່ສ້າງເຄຫາ ແລະ ຂົວທາງ

## ຄຸນສົມບັດ

**Frontend (ເວັບໄຊ)**
- ໜ້າຫຼັກ ພ້ອມ Slider, ສະຖິຕິ, ບໍລິການ, ໂຄງການເດັ່ນ, ຄຳຮັບຮອງ, ຂ່າວ
- ໜ້າກ່ຽວກັບເຮົາ (ວິໄສທັດ, ພັນທະກິດ, ທີມງານ)
- ໜ້າບໍລິການ
- ໜ້າໂຄງການ (ພ້ອມ filter ໝວດ + ໜ້າລາຍລະອຽດ)
- ໜ້າຂ່າວສານ (ພ້ອມໜ້າລາຍລະອຽດ + share social)
- ໜ້າຕິດຕໍ່ (ຟອມສົ່ງຂໍ້ຄວາມ + ແຜນທີ່)
- Responsive ໃຊ້ໄດ້ທຸກຂະໜາດໜ້າຈໍ (desktop, tablet, mobile)
- Font: **Noto Sans Lao Looped**
- ໄອຄອນ: **FontAwesome 6**

**Admin CMS**
- Dashboard ພ້ອມສະຖິຕິ
- ຈັດການ: ສະໄລ້, ບໍລິການ, ໂຄງການ, ຂ່າວ, ທີມງານ, ຄຳຮັບຮອງ, ຄູ່ຮ່ວມງານ, ໜ້າ static
- ຂໍ້ຄວາມຈາກລູກຄ້າ
- ຕັ້ງຄ່າທົ່ວໄປ (ຂໍ້ມູນບໍລິສັດ, ຕິດຕໍ່, ສີສັນ ແລະ ອື່ນໆ)
- ຈັດການຜູ້ໃຊ້ admin
- Upload ຮູບພາບ
- CSRF protection

## ຄວາມຕ້ອງການລະບົບ
- PHP 7.4+ (ພ້ອມ PDO SQLite extension)
- Apache/Nginx web server
- ບໍ່ຕ້ອງໃຊ້ MySQL — ໃຊ້ SQLite ໃນຕົວ

## ວິທີຕິດຕັ້ງ

1. Extract ໄຟລ ZIP ໄປໃນ web root (ເຊັ່ນ `htdocs/`, `www/`, `public_html/`)
2. ໃຫ້ສິດຂຽນແກ່ໂຟນເດີ `data/` ແລະ `assets/uploads/`:
   ```
   chmod 777 data assets/uploads
   ```
3. ເປີດ browser ໄປທີ່ URL ຂອງເວັບໄຊ - ລະບົບຈະສ້າງ database ອັດຕະໂນມັດ
4. ເຂົ້າ admin panel ທີ່ `/admin/`

## ຂໍ້ມູນເຂົ້າ Admin ເລີ່ມຕົ້ນ

- **URL:** `http://your-domain/admin/`
- **Username:** `admin`
- **Password:** `admin123`

⚠️ **ຄວນປ່ຽນລະຫັດຜ່ານທັນທີຫລັງຈາກຕິດຕັ້ງຄັ້ງທຳອິດ**

## ໂຄງສ້າງໂຟນເດີ

```
company-website/
├── index.php          # Router ຫຼັກ
├── config.php         # ຄ່າ config
├── install.php        # ສ້າງ DB ອັດຕະໂນມັດ
├── admin/             # Admin CMS
├── pages/             # ໜ້າຕ່າງໆ
├── includes/          # header, footer, functions
├── assets/
│   ├── css/          # CSS files
│   ├── js/           # JavaScript
│   ├── images/       # Static images
│   └── uploads/      # ຮູບທີ່ upload
└── data/
    └── cms.db        # SQLite database (auto-created)
```

## ໝາຍເຫດ
- ໄອຄອນ FontAwesome ໃນຟອມ services ໃຫ້ໃສ່ class ຂອງ FontAwesome ໂດຍກົງ (ເຊັ່ນ `fa-solid fa-house`)
- ດູລາຍການໄອຄອນທັງໝົດທີ່ https://fontawesome.com/icons
- ຮູບພາບ upload ໄດ້: jpg, jpeg, png, gif, webp, svg
