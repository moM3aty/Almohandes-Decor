<?php
// admin/api.php
declare(strict_types=1);

require_once __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=utf-8');

function json_out(string $status, string $message, array $extra = [], int $code = 200): never {
    http_response_code($code);
    echo json_encode(array_merge([
        'status'  => $status,
        'message' => $message,
    ], $extra), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_out('error', 'طريقة الطلب غير مسموحة.', [], 405);
}

// التحقق من تجاوز حجم الملفات المرفوعة لحد السيرفر
if (empty($_POST) && empty($_FILES) && !empty($_SERVER['CONTENT_LENGTH']) && (int)$_SERVER['CONTENT_LENGTH'] > 0) {
    json_out('error', 'حجم الصور المرفوعة كبير جداً ويتجاوز الحد المسموح به على الاستضافة. ارفع عدداً أقل في المرة الواحدة.', [], 413);
}

if (!is_admin_logged_in()) {
    json_out('error', 'انتهت جلسة تسجيل الدخول، يرجى إعادة تسجيل الدخول.', [], 401);
}

if (!verify_csrf($_POST['csrf_token'] ?? '')) {
    json_out('error', 'رمز الحماية (CSRF) غير صالح، يرجى تحديث الصفحة والمحاولة مرة أخرى.', [], 403);
}

$action = trim((string)($_POST['action'] ?? ''));

$allowedSectionTables = [
    'stats',
    'services',
    'decor_styles',
    'materials',
    'process_steps',
    'why_us',
    'packages',
    'testimonials',
    'faqs',
];

/**
 * رفع صورة بأمان إلى مجلد imgs/
 */
function upload_single_image(array $fileArr): string {
    if (($fileArr['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        throw new RuntimeException('تعذر رفع ملف الصورة (رمز الخطأ: ' . ($fileArr['error'] ?? -1) . ').');
    }

    $maxBytes = 12 * 1024 * 1024; // 12MB للصورة الواحدة
    if (($fileArr['size'] ?? 0) > $maxBytes) {
        throw new RuntimeException('حجم الصورة يتجاوز 12 ميجابايت: ' . ($fileArr['name'] ?? ''));
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($fileArr['tmp_name']);
    $allowedMimes = [
        'image/jpeg' => 'jpeg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];

    if (!isset($allowedMimes[$mime])) {
        throw new RuntimeException('صيغة الملف غير مدعومة (' . ($fileArr['name'] ?? '') . '). الصيغ المسموحة: JPG, PNG, WEBP, GIF.');
    }

    $uploadDir = dirname(__DIR__) . '/imgs';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        throw new RuntimeException('تعذر إنشاء مجلد الصور imgs/ على الاستضافة.');
    }

    $ext      = $allowedMimes[$mime];
    $fileName = 'work_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $destPath = $uploadDir . '/' . $fileName;

    if (!move_uploaded_file($fileArr['tmp_name'], $destPath)) {
        throw new RuntimeException('فشل حفظ الصورة داخل مجلد imgs/. تأكد من صلاحيات المجلد (755).');
    }

    return 'imgs/' . $fileName;
}

/**
 * حذف ملف الصورة من السيرفر بأمان إذا لم يكن مستخدماً في سجل آخر
 */
function safe_unlink_gallery_image(PDO $pdo, string $imagePath, int $excludeId = 0): void {
    $imagePath = trim($imagePath);
    if ($imagePath === '' || str_contains($imagePath, '..') || !str_starts_with($imagePath, 'imgs/')) {
        return;
    }
    $chk = $pdo->prepare("SELECT COUNT(*) FROM gallery WHERE image_path = ? AND id != ?");
    $chk->execute([$imagePath, $excludeId]);
    if ((int)$chk->fetchColumn() > 0) {
        return;
    }
    $fullPath = dirname(__DIR__) . '/' . $imagePath;
    if (is_file($fullPath)) {
        @unlink($fullPath);
    }
}

try {
    switch ($action) {

        // ======================================================
        // 1. إدارة الطلبات والزيارات (Dashboard & Leads)
        // ======================================================
        case 'update_lead_status': {
            $id     = (int)($_POST['id'] ?? 0);
            $status = (string)($_POST['status'] ?? 'new');
            $valid  = ['new', 'contacted', 'completed', 'archived'];
            if ($id <= 0 || !in_array($status, $valid, true)) {
                json_out('error', 'بيانات حالة الطلب غير صالحة.', [], 422);
            }
            $stmt = $pdo->prepare("UPDATE leads SET status = ? WHERE id = ?");
            $stmt->execute([$status, $id]);
            json_out('success', 'تم تحديث حالة الطلب بنجاح.');
        }

        case 'add_lead': {
            $name   = trim((string)($_POST['client_name'] ?? ''));
            $phone  = trim((string)($_POST['phone'] ?? ''));
            $srv    = trim((string)($_POST['service_type'] ?? ''));
            $status = trim((string)($_POST['status'] ?? 'new'));
            $msg    = trim((string)($_POST['message'] ?? ''));
            $valid  = ['new', 'contacted', 'completed', 'archived'];

            if ($name === '' || $phone === '') {
                json_out('error', 'يرجى إدخال اسم العميل ورقم الجوال.', [], 422);
            }
            if (!in_array($status, $valid, true)) {
                $status = 'new';
            }

            $stmt = $pdo->prepare("
                INSERT INTO leads (client_name, phone, service_type, message, status, ip_address)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                mb_substr($name, 0, 150),
                mb_substr($phone, 0, 50),
                mb_substr($srv, 0, 100),
                mb_substr($msg, 0, 2000),
                $status,
                $_SERVER['REMOTE_ADDR'] ?? null
            ]);
            json_out('success', 'تم تسجيل الطلب بنجاح.');
        }

        case 'delete_lead': {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                json_out('error', 'معرّف الطلب غير صالح.', [], 422);
            }
            $stmt = $pdo->prepare("DELETE FROM leads WHERE id = ?");
            $stmt->execute([$id]);
            json_out('success', 'تم حذف الطلب بنجاح.');
        }

        case 'reset_views': {
            $stmt = $pdo->prepare("
                INSERT INTO settings (setting_key, setting_value)
                VALUES ('site_views', '0')
                ON DUPLICATE KEY UPDATE setting_value = '0'
            ");
            $stmt->execute();
            json_out('success', 'تم تصفير عداد الزيارات.');
        }

        // ======================================================
        // 2. إدارة معرض الأعمال والفلاتر (Gallery & Categories)
        // ======================================================
        case 'upload_gallery': {
            $categorySlug = trim((string)($_POST['category_slug'] ?? ''));
            $title        = trim((string)($_POST['title'] ?? ''));
            $sortOrder    = (int)($_POST['sort_order'] ?? 0);
            $isActive     = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1;

            if ($categorySlug === '') {
                json_out('error', 'يرجى اختيار التصنيف (الفلتر) أولاً.', [], 422);
            }

            // إذا تُرك العنوان فارغاً، نضع اسم التصنيف تلقائياً
            if ($title === '') {
                $cStmt = $pdo->prepare("SELECT name FROM gallery_categories WHERE slug = ? LIMIT 1");
                $cStmt->execute([$categorySlug]);
                $title = (string)($cStmt->fetchColumn() ?: '');
            }

            if (empty($_FILES['images']) || empty($_FILES['images']['name'][0])) {
                json_out('error', 'يرجى اختيار صورة واحدة على الأقل للرفع.', [], 422);
            }

            if ($sortOrder <= 0) {
                $maxOrder  = (int)$pdo->query("SELECT COALESCE(MAX(sort_order), 0) FROM gallery")->fetchColumn();
                $sortOrder = $maxOrder + 1;
            }

            $files = $_FILES['images'];
            $count = count($files['name']);
            $uploadedCount = 0;

            $ins = $pdo->prepare("
                INSERT INTO gallery (image_path, category_slug, title, sort_order, is_active)
                VALUES (?, ?, ?, ?, ?)
            ");

            for ($i = 0; $i < $count; $i++) {
                if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $single = [
                    'name'     => $files['name'][$i],
                    'type'     => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error'    => $files['error'][$i],
                    'size'     => $files['size'][$i],
                ];
                $relPath = upload_single_image($single);
                $ins->execute([
                    $relPath,
                    $categorySlug,
                    mb_substr($title, 0, 200),
                    $sortOrder + $uploadedCount,
                    $isActive ? 1 : 0
                ]);
                $uploadedCount++;
            }

            if ($uploadedCount === 0) {
                json_out('error', 'لم يتم رفع أي صورة.', [], 422);
            }

            json_out('success', "تم رفع وإضافة {$uploadedCount} صورة إلى المعرض بنجاح.");
        }

        case 'update_gallery_item': {
            $id           = (int)($_POST['id'] ?? 0);
            $categorySlug = trim((string)($_POST['category_slug'] ?? ''));
            $title        = trim((string)($_POST['title'] ?? ''));
            $sortOrder    = (int)($_POST['sort_order'] ?? 0);
            $isActive     = isset($_POST['is_active']) ? (int)$_POST['is_active'] : 0;

            if ($id <= 0 || $categorySlug === '') {
                json_out('error', 'بيانات الصورة غير مكتملة.', [], 422);
            }

            $cur = $pdo->prepare("SELECT image_path FROM gallery WHERE id = ?");
            $cur->execute([$id]);
            $row = $cur->fetch();
            if (!$row) {
                json_out('error', 'الصورة غير موجودة.', [], 404);
            }

            $newPath = $row['image_path'];
            if (!empty($_FILES['replacement_image']['name']) && $_FILES['replacement_image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $newPath = upload_single_image($_FILES['replacement_image']);
                safe_unlink_gallery_image($pdo, $row['image_path'], $id);
            }

            $upd = $pdo->prepare("
                UPDATE gallery
                SET image_path = ?, category_slug = ?, title = ?, sort_order = ?, is_active = ?
                WHERE id = ?
            ");
            $upd->execute([
                $newPath,
                $categorySlug,
                mb_substr($title, 0, 200),
                $sortOrder,
                $isActive ? 1 : 0,
                $id
            ]);

            json_out('success', 'تم حفظ تعديلات الصورة بنجاح.');
        }

        case 'toggle_gallery_item': {
            $id       = (int)($_POST['id'] ?? 0);
            $isActive = (int)($_POST['is_active'] ?? 0) ? 1 : 0;
            if ($id <= 0) {
                json_out('error', 'معرّف الصورة غير صالح.', [], 422);
            }
            $stmt = $pdo->prepare("UPDATE gallery SET is_active = ? WHERE id = ?");
            $stmt->execute([$isActive, $id]);
            json_out('success', $isActive ? 'تم إظهار الصورة في الموقع.' : 'تم إخفاء الصورة من الموقع.');
        }

        case 'delete_gallery_item': {
            $id         = (int)($_POST['id'] ?? 0);
            $deleteFile = (int)($_POST['delete_file'] ?? 1) === 1;
            if ($id <= 0) {
                json_out('error', 'معرّف الصورة غير صالح.', [], 422);
            }
            $cur = $pdo->prepare("SELECT image_path FROM gallery WHERE id = ?");
            $cur->execute([$id]);
            $row = $cur->fetch();
            if ($row) {
                $del = $pdo->prepare("DELETE FROM gallery WHERE id = ?");
                $del->execute([$id]);
                if ($deleteFile) {
                    safe_unlink_gallery_image($pdo, $row['image_path'], $id);
                }
            }
            json_out('success', 'تم حذف الصورة من المعرض.');
        }

        case 'bulk_delete_gallery': {
            $ids        = array_filter(array_map('intval', (array)($_POST['ids'] ?? [])));
            $deleteFile = (int)($_POST['delete_file'] ?? 1) === 1;
            if (empty($ids)) {
                json_out('error', 'لم يتم تحديد أي صور.', [], 422);
            }

            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $sel = $pdo->prepare("SELECT id, image_path FROM gallery WHERE id IN ($placeholders)");
            $sel->execute(array_values($ids));
            $rows = $sel->fetchAll();

            $del = $pdo->prepare("DELETE FROM gallery WHERE id IN ($placeholders)");
            $del->execute(array_values($ids));

            if ($deleteFile) {
                foreach ($rows as $r) {
                    safe_unlink_gallery_image($pdo, $r['image_path'], (int)$r['id']);
                }
            }
            json_out('success', 'تم حذف الصور المحددة (' . count($rows) . ' صورة) بنجاح.');
        }

        case 'bulk_category_gallery': {
            $ids          = array_filter(array_map('intval', (array)($_POST['ids'] ?? [])));
            $categorySlug = trim((string)($_POST['category_slug'] ?? ''));
            if (empty($ids) || $categorySlug === '') {
                json_out('error', 'يرجى تحديد الصور والتصنيف الجديد.', [], 422);
            }
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $params = array_merge([$categorySlug], array_values($ids));
            $upd = $pdo->prepare("UPDATE gallery SET category_slug = ? WHERE id IN ($placeholders)");
            $upd->execute($params);
            json_out('success', 'تم نقل الصور المحددة إلى التصنيف الجديد.');
        }

        case 'save_gallery_category': {
            $id        = (int)($_POST['id'] ?? 0);
            $name      = trim((string)($_POST['name'] ?? ''));
            $slug      = strtolower(trim((string)($_POST['slug'] ?? '')));
            $slug      = preg_replace('/[^a-z0-9_-]/', '', $slug);
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            $isActive  = isset($_POST['is_active']) ? ((int)$_POST['is_active'] ? 1 : 0) : 1;

            if ($name === '') {
                json_out('error', 'يرجى كتابة اسم الفلتر بالعربية.', [], 422);
            }
            if ($slug === '' || $slug === 'all') {
                $slug = 'cat_' . substr(md5($name . microtime()), 0, 6);
            }

            if ($id > 0) {
                $oldStmt = $pdo->prepare("SELECT slug FROM gallery_categories WHERE id = ?");
                $oldStmt->execute([$id]);
                $oldSlug = (string)$oldStmt->fetchColumn();

                $dup = $pdo->prepare("SELECT id FROM gallery_categories WHERE slug = ? AND id != ?");
                $dup->execute([$slug, $id]);
                if ($dup->fetch()) {
                    json_out('error', 'الكود الإنجليزي (Slug) مستخدم بالفعل لفلتر آخر.', [], 422);
                }

                $pdo->beginTransaction();
                $upd = $pdo->prepare("UPDATE gallery_categories SET slug = ?, name = ?, sort_order = ?, is_active = ? WHERE id = ?");
                $upd->execute([$slug, mb_substr($name, 0, 150), $sortOrder, $isActive, $id]);

                if ($oldSlug !== '' && $oldSlug !== $slug) {
                    $cascade = $pdo->prepare("UPDATE gallery SET category_slug = ? WHERE category_slug = ?");
                    $cascade->execute([$slug, $oldSlug]);
                }
                $pdo->commit();
                json_out('success', 'تم تحديث الفلتر بنجاح.');
            } else {
                $dup = $pdo->prepare("SELECT id FROM gallery_categories WHERE slug = ?");
                $dup->execute([$slug]);
                if ($dup->fetch()) {
                    json_out('error', 'الكود الإنجليزي (Slug) مستخدم بالفعل، اختر كوداً آخر.', [], 422);
                }
                $ins = $pdo->prepare("INSERT INTO gallery_categories (slug, name, sort_order, is_active) VALUES (?, ?, ?, ?)");
                $ins->execute([$slug, mb_substr($name, 0, 150), $sortOrder, $isActive]);
                json_out('success', 'تمت إضافة الفلتر الجديد بنجاح.');
            }
        }

        case 'delete_gallery_category': {
            $id = (int)($_POST['id'] ?? 0);
            if ($id <= 0) {
                json_out('error', 'معرّف الفلتر غير صالح.', [], 422);
            }
            $cStmt = $pdo->prepare("SELECT slug, name FROM gallery_categories WHERE id = ?");
            $cStmt->execute([$id]);
            $cat = $cStmt->fetch();
            if (!$cat) {
                json_out('error', 'الفلتر غير موجود.', [], 404);
            }
            $cntStmt = $pdo->prepare("SELECT COUNT(*) FROM gallery WHERE category_slug = ?");
            $cntStmt->execute([$cat['slug']]);
            $usedCount = (int)$cntStmt->fetchColumn();
            if ($usedCount > 0) {
                json_out('error', "لا يمكن حذف فلتر ({$cat['name']}) لأنه يحتوي على {$usedCount} صورة. انقل الصور لفلتر آخر أولاً أو قم بإخفاء الفلتر.", [], 422);
            }
            $del = $pdo->prepare("DELETE FROM gallery_categories WHERE id = ?");
            $del->execute([$id]);
            json_out('success', 'تم حذف الفلتر بنجاح.');
        }

        // ======================================================
        // 3. إدارة أقسام الموقع الـ 9 (Dynamic Sections)
        // ======================================================
        case 'save_section_item': {
            $table     = trim((string)($_POST['table'] ?? ''));
            $id        = (int)($_POST['id'] ?? 0);
            $sortOrder = (int)($_POST['sort_order'] ?? 1);
            $isActive  = isset($_POST['is_active']) ? ((int)$_POST['is_active'] ? 1 : 0) : 1;

            if (!in_array($table, $allowedSectionTables, true)) {
                json_out('error', 'القسم المطلوب غير صالح.', [], 422);
            }

            switch ($table) {
                case 'stats': {
                    $numVal = (int)($_POST['number_val'] ?? 0);
                    $label  = trim((string)($_POST['label'] ?? ''));
                    if ($label === '') json_out('error', 'يرجى إدخال وصف الإحصائية.', [], 422);
                    if ($id > 0) {
                        $q = $pdo->prepare("UPDATE stats SET number_val=?, label=?, sort_order=?, is_active=? WHERE id=?");
                        $q->execute([$numVal, $label, $sortOrder, $isActive, $id]);
                    } else {
                        $q = $pdo->prepare("INSERT INTO stats (number_val, label, sort_order, is_active) VALUES (?, ?, ?, ?)");
                        $q->execute([$numVal, $label, $sortOrder, $isActive]);
                    }
                    break;
                }

                case 'services': {
                    $icon   = trim((string)($_POST['icon'] ?? '✨'));
                    $title  = trim((string)($_POST['title'] ?? ''));
                    $desc   = trim((string)($_POST['description'] ?? ''));
                    $isMain = isset($_POST['is_main']) && (int)$_POST['is_main'] === 1 ? 1 : 0;
                    if ($title === '' || $desc === '') json_out('error', 'يرجى إدخال عنوان ووصف الخدمة.', [], 422);
                    if ($id > 0) {
                        $q = $pdo->prepare("UPDATE services SET icon=?, title=?, description=?, is_main=?, sort_order=?, is_active=? WHERE id=?");
                        $q->execute([$icon, $title, $desc, $isMain, $sortOrder, $isActive, $id]);
                    } else {
                        $q = $pdo->prepare("INSERT INTO services (icon, title, description, is_main, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?)");
                        $q->execute([$icon, $title, $desc, $isMain, $sortOrder, $isActive]);
                    }
                    break;
                }

                case 'decor_styles': {
                    $title      = trim((string)($_POST['title'] ?? ''));
                    $desc       = trim((string)($_POST['description'] ?? ''));
                    $styleClass = trim((string)($_POST['style_class'] ?? 's1'));
                    if (!in_array($styleClass, ['s1', 's2', 's3', 's4', 's5', 's6'], true)) {
                        $styleClass = 's1';
                    }
                    if ($title === '' || $desc === '') json_out('error', 'يرجى إدخال اسم ووصف النمط.', [], 422);
                    if ($id > 0) {
                        $q = $pdo->prepare("UPDATE decor_styles SET title=?, description=?, style_class=?, sort_order=?, is_active=? WHERE id=?");
                        $q->execute([$title, $desc, $styleClass, $sortOrder, $isActive, $id]);
                    } else {
                        $q = $pdo->prepare("INSERT INTO decor_styles (title, description, style_class, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
                        $q->execute([$title, $desc, $styleClass, $sortOrder, $isActive]);
                    }
                    break;
                }

                case 'materials':
                case 'why_us': {
                    $defaultIcon = $table === 'why_us' ? '✔' : '🪵';
                    $icon  = trim((string)($_POST['icon'] ?? $defaultIcon)) ?: $defaultIcon;
                    $title = trim((string)($_POST['title'] ?? ''));
                    $desc  = trim((string)($_POST['description'] ?? ''));
                    if ($title === '' || $desc === '') json_out('error', 'يرجى إدخال العنوان والوصف.', [], 422);
                    if ($id > 0) {
                        $q = $pdo->prepare("UPDATE {$table} SET icon=?, title=?, description=?, sort_order=?, is_active=? WHERE id=?");
                        $q->execute([$icon, $title, $desc, $sortOrder, $isActive, $id]);
                    } else {
                        $q = $pdo->prepare("INSERT INTO {$table} (icon, title, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
                        $q->execute([$icon, $title, $desc, $sortOrder, $isActive]);
                    }
                    break;
                }

                case 'process_steps': {
                    $stepNum = trim((string)($_POST['step_num'] ?? '01'));
                    $title   = trim((string)($_POST['title'] ?? ''));
                    $desc    = trim((string)($_POST['description'] ?? ''));
                    if ($title === '' || $desc === '') json_out('error', 'يرجى إدخال عنوان ووصف الخطوة.', [], 422);
                    if ($id > 0) {
                        $q = $pdo->prepare("UPDATE process_steps SET step_num=?, title=?, description=?, sort_order=?, is_active=? WHERE id=?");
                        $q->execute([$stepNum, $title, $desc, $sortOrder, $isActive, $id]);
                    } else {
                        $q = $pdo->prepare("INSERT INTO process_steps (step_num, title, description, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
                        $q->execute([$stepNum, $title, $desc, $sortOrder, $isActive]);
                    }
                    break;
                }

                case 'packages': {
                    $title     = trim((string)($_POST['title'] ?? ''));
                    $features  = trim((string)($_POST['features'] ?? ''));
                    $isHot     = isset($_POST['is_hot']) && (int)$_POST['is_hot'] === 1 ? 1 : 0;
                    $badgeText = trim((string)($_POST['badge_text'] ?? ''));
                    $btnText   = trim((string)($_POST['btn_text'] ?? 'اطلب العرض')) ?: 'اطلب العرض';
                    if ($title === '' || $features === '') json_out('error', 'يرجى إدخال اسم الباقة ومميزاتها.', [], 422);
                    if ($isHot && $badgeText === '') $badgeText = 'الأكثر طلباً';
                    if ($id > 0) {
                        $q = $pdo->prepare("UPDATE packages SET title=?, features=?, is_hot=?, badge_text=?, btn_text=?, sort_order=?, is_active=? WHERE id=?");
                        $q->execute([$title, $features, $isHot, $badgeText, $btnText, $sortOrder, $isActive, $id]);
                    } else {
                        $q = $pdo->prepare("INSERT INTO packages (title, features, is_hot, badge_text, btn_text, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)");
                        $q->execute([$title, $features, $isHot, $badgeText, $btnText, $sortOrder, $isActive]);
                    }
                    break;
                }

                case 'testimonials': {
                    $quoteText  = trim((string)($_POST['quote_text'] ?? ''));
                    $clientName = trim((string)($_POST['client_name'] ?? ''));
                    if ($quoteText === '' || $clientName === '') json_out('error', 'يرجى إدخال نص التقييم واسم/وصف العميل.', [], 422);
                    if ($id > 0) {
                        $q = $pdo->prepare("UPDATE testimonials SET quote_text=?, client_name=?, sort_order=?, is_active=? WHERE id=?");
                        $q->execute([$quoteText, $clientName, $sortOrder, $isActive, $id]);
                    } else {
                        $q = $pdo->prepare("INSERT INTO testimonials (quote_text, client_name, sort_order, is_active) VALUES (?, ?, ?, ?)");
                        $q->execute([$quoteText, $clientName, $sortOrder, $isActive]);
                    }
                    break;
                }

                case 'faqs': {
                    $question = trim((string)($_POST['question'] ?? ''));
                    $answer   = trim((string)($_POST['answer'] ?? ''));
                    if ($question === '' || $answer === '') json_out('error', 'يرجى إدخال السؤال والإجابة.', [], 422);
                    if ($id > 0) {
                        $q = $pdo->prepare("UPDATE faqs SET question=?, answer=?, sort_order=?, is_active=? WHERE id=?");
                        $q->execute([$question, $answer, $sortOrder, $isActive, $id]);
                    } else {
                        $q = $pdo->prepare("INSERT INTO faqs (question, answer, sort_order, is_active) VALUES (?, ?, ?, ?)");
                        $q->execute([$question, $answer, $sortOrder, $isActive]);
                    }
                    break;
                }
            }

            json_out('success', $id > 0 ? 'تم حفظ التعديلات بنجاح.' : 'تمت الإضافة بنجاح.');
        }

        case 'toggle_section_item': {
            $table    = trim((string)($_POST['table'] ?? ''));
            $id       = (int)($_POST['id'] ?? 0);
            $isActive = (int)($_POST['is_active'] ?? 0) ? 1 : 0;

            if (!in_array($table, $allowedSectionTables, true) || $id <= 0) {
                json_out('error', 'بيانات العنصر غير صالحة.', [], 422);
            }
            $stmt = $pdo->prepare("UPDATE {$table} SET is_active = ? WHERE id = ?");
            $stmt->execute([$isActive, $id]);
            json_out('success', $isActive ? 'تم إظهار العنصر في الموقع.' : 'تم إخفاء العنصر مؤقتاً.');
        }

        case 'delete_section_item': {
            $table = trim((string)($_POST['table'] ?? ''));
            $id    = (int)($_POST['id'] ?? 0);

            if (!in_array($table, $allowedSectionTables, true) || $id <= 0) {
                json_out('error', 'بيانات العنصر غير صالحة.', [], 422);
            }
            $stmt = $pdo->prepare("DELETE FROM {$table} WHERE id = ?");
            $stmt->execute([$id]);
            json_out('success', 'تم حذف العنصر نهائياً.');
        }

        // ======================================================
        // 4. حفظ الإعدادات وحساب المدير (Settings & Profile)
        // ======================================================
        case 'save_settings': {
            $postedSettings = $_POST['settings'] ?? [];
            if (!is_array($postedSettings) || empty($postedSettings)) {
                json_out('error', 'لا توجد إعدادات لحفظها.', [], 422);
            }

            $pdo->beginTransaction();
            $stmt = $pdo->prepare("
                INSERT INTO settings (setting_key, setting_value)
                VALUES (:k, :v)
                ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
            ");

            foreach ($postedSettings as $key => $val) {
                $cleanKey = preg_replace('/[^a-zA-Z0-9_]/', '', (string)$key);
                if ($cleanKey === '' || $cleanKey === 'site_views') {
                    continue;
                }
                $stmt->execute([
                    ':k' => $cleanKey,
                    ':v' => trim((string)$val),
                ]);
            }
            $pdo->commit();
            json_out('success', 'تم حفظ التعديلات وتحديث الموقع بنجاح.');
        }

        case 'update_admin_profile': {
            $adminId     = (int)($_SESSION['admin_id'] ?? 0);
            $fullName    = trim((string)($_POST['full_name'] ?? ''));
            $username    = trim((string)($_POST['username'] ?? ''));
            $email       = trim((string)($_POST['email'] ?? ''));
            $currentPass = (string)($_POST['current_password'] ?? '');
            $newPass     = (string)($_POST['new_password'] ?? '');
            $confirmPass = (string)($_POST['confirm_password'] ?? '');

            if ($fullName === '' || $username === '') {
                json_out('error', 'الاسم الكامل واسم المستخدم مطلوبان.', [], 422);
            }
            if ($currentPass === '') {
                json_out('error', 'يرجى إدخال كلمة المرور الحالية لتأكيد التعديل.', [], 422);
            }

            $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = ? LIMIT 1");
            $stmt->execute([$adminId]);
            $admin = $stmt->fetch();

            if (!$admin || !password_verify($currentPass, $admin['password_hash'])) {
                json_out('error', 'كلمة المرور الحالية غير صحيحة.', [], 403);
            }

            $dup = $pdo->prepare("SELECT id FROM admins WHERE username = ? AND id != ?");
            $dup->execute([$username, $adminId]);
            if ($dup->fetch()) {
                json_out('error', 'اسم المستخدم مستخدم بالفعل.', [], 422);
            }

            if ($newPass !== '') {
                if (mb_strlen($newPass) < 6) {
                    json_out('error', 'كلمة المرور الجديدة يجب ألا تقل عن 6 أحرف.', [], 422);
                }
                if ($newPass !== $confirmPass) {
                    json_out('error', 'كلمة المرور الجديدة وتأكيدها غير متطابقين.', [], 422);
                }
                $newHash = password_hash($newPass, PASSWORD_DEFAULT);
                $upd = $pdo->prepare("UPDATE admins SET full_name = ?, username = ?, email = ?, password_hash = ? WHERE id = ?");
                $upd->execute([$fullName, $username, $email, $newHash, $adminId]);
            } else {
                $upd = $pdo->prepare("UPDATE admins SET full_name = ?, username = ?, email = ? WHERE id = ?");
                $upd->execute([$fullName, $username, $email, $adminId]);
            }

            $_SESSION['admin_username'] = $username;
            $_SESSION['admin_name']     = $fullName;

            json_out('success', 'تم تحديث بيانات حساب المدير بنجاح.');
        }

        default:
            json_out('error', 'الإجراء المطلوب غير معروف.', [], 400);
    }
} catch (RuntimeException $re) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_out('error', $re->getMessage(), [], 422);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_out('error', 'حدث خطأ غير متوقع في الخادم: ' . $e->getMessage(), [], 500);
}