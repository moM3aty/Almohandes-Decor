<?php
// admin/index.php
$pageTitle    = 'لوحة الإحصائيات وطلبات العملاء';
$pageSubtitle = 'متابعة فورية لزيارات الموقع وطلبات الاستشارات والواتساب';
require_once __DIR__ . '/includes/header.php';

// جلب إحصائيات الكروت العلوية
$siteViews       = (int)s($adminSettings, 'site_views', '0');
$totalLeads      = (int)$pdo->query("SELECT COUNT(*) FROM leads")->fetchColumn();
$newLeads        = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn();
$activeGallery   = (int)$pdo->query("SELECT COUNT(*) FROM gallery WHERE is_active = 1")->fetchColumn();
$activeServices  = (int)$pdo->query("SELECT COUNT(*) FROM services WHERE is_active = 1")->fetchColumn();
$activePackages  = (int)$pdo->query("SELECT COUNT(*) FROM packages WHERE is_active = 1")->fetchColumn();

// إحصائيات حالات الطلبات للفلاتر
$statusCounts = [
    'all'       => $totalLeads,
    'new'       => 0,
    'contacted' => 0,
    'completed' => 0,
    'archived'  => 0,
];
$stQuery = $pdo->query("SELECT status, COUNT(*) AS cnt FROM leads GROUP BY status");
while ($r = $stQuery->fetch()) {
    if (isset($statusCounts[$r['status']])) {
        $statusCounts[$r['status']] = (int)$r['cnt'];
    }
}

// توزيع الصور حسب التصنيفات
$catStats = $pdo->query("
    SELECT c.name, c.slug, COUNT(g.id) AS total
    FROM gallery_categories c
    LEFT JOIN gallery g ON g.category_slug = c.slug AND g.is_active = 1
    GROUP BY c.id, c.name, c.slug
    ORDER BY c.sort_order ASC
")->fetchAll();

// جلب كافة الطلبات
$leads = $pdo->query("SELECT * FROM leads ORDER BY id DESC")->fetchAll();

// خيارات أنواع الخدمة للفلتر والإضافة اليدوية
$contactRaw  = s($adminSettings, 'contact_options', 'غرفة نوم|مطبخ|ريسبشن|شقة كاملة|مكتب / محل|أخرى');
$serviceOpts = array_values(array_filter(array_map('trim', explode('|', $contactRaw))));
?>

<!-- كروت الإحصائيات السريعة -->
<section class="stats-grid">
    <div class="kpi-card anim-up" style="--delay: 0.05s">
        <div class="kpi-icon gold">
            <i class="fa-solid fa-eye"></i>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">زيارات الموقع</span>
            <h3 class="kpi-val" data-count="<?= $siteViews ?>" id="kpiSiteViews">0</h3>
            <button type="button" class="kpi-link" onclick="resetSiteViews()">
                <i class="fa-solid fa-rotate-right"></i> تصفير العداد
            </button>
        </div>
    </div>

    <div class="kpi-card highlight anim-up" style="--delay: 0.1s">
        <div class="kpi-icon green">
            <i class="fa-solid fa-bell"></i>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">طلبات جديدة بانتظارك</span>
            <h3 class="kpi-val" data-count="<?= $newLeads ?>" id="kpiNewLeads">0</h3>
            <span class="kpi-sub">من إجمالي <b id="kpiTotalLeadsInline"><?= $totalLeads ?></b> طلب</span>
        </div>
    </div>

    <div class="kpi-card anim-up" style="--delay: 0.15s">
        <div class="kpi-icon blue">
            <i class="fa-solid fa-images"></i>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">صور المعرض المعروضة</span>
            <h3 class="kpi-val" data-count="<?= $activeGallery ?>">0</h3>
            <a href="gallery.php" class="kpi-link">إدارة المعرض <i class="fa-solid fa-arrow-left"></i></a>
        </div>
    </div>

    <div class="kpi-card anim-up" style="--delay: 0.2s">
        <div class="kpi-icon purple">
            <i class="fa-solid fa-cubes"></i>
        </div>
        <div class="kpi-info">
            <span class="kpi-label">الخدمات والباقات النشطة</span>
            <h3 class="kpi-val" data-count="<?= $activeServices + $activePackages ?>">0</h3>
            <a href="sections.php" class="kpi-link"><?= $activeServices ?> خدمات • <?= $activePackages ?> باقات</a>
        </div>
    </div>
</section>

<!-- صف الوصول السريع وتوزيع أعمال المعرض -->
<section class="dash-split anim-up" style="--delay: 0.25s">
    <div class="panel-card">
        <div class="panel-head">
            <div>
                <h2><i class="fa-solid fa-bolt text-gold"></i> اختصارات التحكم السريع</h2>
                <p>انتقل مباشرة لأكثر المهام استخداماً في الموقع</p>
            </div>
        </div>
        <div class="quick-actions-grid">
            <a href="gallery.php?open=upload" class="quick-tile">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                <strong>رفع صور جديدة</strong>
                <small>إضافة مشاريع للمعرض</small>
            </a>
            <a href="sections.php?tab=services" class="quick-tile">
                <i class="fa-solid fa-Couch"></i>
                <i class="fa-solid fa-wand-magic-sparkles"></i>
                <strong>تعديل الخدمات والباقات</strong>
                <small>تحديث العروض والأسعار</small>
            </a>
            <a href="sections.php?tab=testimonials" class="quick-tile">
                <i class="fa-solid fa-comments"></i>
                <strong>آراء العملاء والأسئلة</strong>
                <small>إضافة تقييمات حقيقية</small>
            </a>
            <a href="settings.php" class="quick-tile">
                <i class="fa-brands fa-whatsapp"></i>
                <strong>أرقام التواصل والهيرو</strong>
                <small>تعديل واتساب والسوشيال</small>
            </a>
        </div>
    </div>

    <div class="panel-card">
        <div class="panel-head">
            <div>
                <h2><i class="fa-solid fa-chart-simple text-gold"></i> توزيع معرض الأعمال</h2>
                <p>نسبة الصور المعروضة داخل كل فلتر</p>
            </div>
            <a href="gallery.php" class="btn-ghost btn-sm">فتح المعرض</a>
        </div>
        <div class="cat-bars">
            <?php foreach ($catStats as $cs):
                $pct = $activeGallery > 0 ? round(((int)$cs['total'] / $activeGallery) * 100) : 0;
            ?>
            <div class="cat-bar-item">
                <div class="cat-bar-top">
                    <span><?= e($cs['name']) ?></span>
                    <b><?= (int)$cs['total'] ?> صورة (<?= $pct ?>%)</b>
                </div>
                <div class="progress-track">
                    <div class="progress-fill" style="width: <?= $pct ?>%"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- مركز إدارة طلبات العملاء والاستشارات مع الفلاتر الفورية -->
<section class="panel-card anim-up" style="--delay: 0.3s">
    <div class="panel-head wrap-head">
        <div>
            <h2><i class="fa-solid fa-headset text-gold"></i> طلبات العملاء والاستشارات</h2>
            <p>كل عميل يملأ نموذج الواتساب في الموقع يُحفظ طلبه هنا تلقائياً لمتابعته</p>
        </div>
        <div class="head-actions">
            <button type="button" class="btn-outline-gold btn-sm" onclick="exportLeadsCSV()">
                <i class="fa-solid fa-file-csv"></i>
                <span>تصدير CSV</span>
            </button>
            <button type="button" class="btn-gold btn-sm" onclick="openModal('addLeadModal')">
                <i class="fa-solid fa-plus"></i>
                <span>تسجيل طلب يدوي</span>
            </button>
        </div>
    </div>

    <!-- شريط الفلاتر والبحث الفوري -->
    <div class="toolbar">
        <div class="filter-pills" id="leadStatusFilters">
            <button type="button" class="pill active" data-status="all">
                الكل <span id="cnt-all"><?= $statusCounts['all'] ?></span>
            </button>
            <button type="button" class="pill" data-status="new">
                جديد <span class="dot green"></span> <span id="cnt-new"><?= $statusCounts['new'] ?></span>
            </button>
            <button type="button" class="pill" data-status="contacted">
                تم التواصل <span id="cnt-contacted"><?= $statusCounts['contacted'] ?></span>
            </button>
            <button type="button" class="pill" data-status="completed">
                مكتمل <span id="cnt-completed"><?= $statusCounts['completed'] ?></span>
            </button>
            <button type="button" class="pill" data-status="archived">
                مؤرشف <span id="cnt-archived"><?= $statusCounts['archived'] ?></span>
            </button>
        </div>

        <div class="search-and-select">
            <select id="leadServiceFilter" class="form-control sm">
                <option value="all">كل أنواع الطلبات</option>
                <?php foreach ($serviceOpts as $opt): ?>
                    <option value="<?= e($opt) ?>"><?= e($opt) ?></option>
                <?php endforeach; ?>
            </select>

            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="leadSearchInput" placeholder="ابحث بالاسم، رقم الجوال، أو التفاصيل...">
            </div>
        </div>
    </div>

    <div class="table-responsive">
        <table class="luxury-table" id="leadsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>العميل</th>
                    <th>رقم الجوال</th>
                    <th>نوع الطلب</th>
                    <th>التفاصيل</th>
                    <th>التاريخ</th>
                    <th>الحالة</th>
                    <th>إجراءات سريعة</th>
                </tr>
            </thead>
            <tbody id="leadsTableBody">
                <?php foreach ($leads as $lead):
                    $leadJson = htmlspecialchars(json_encode($lead, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                ?>
                <tr class="lead-row"
                    id="lead-row-<?= (int)$lead['id'] ?>"
                    data-status="<?= e($lead['status']) ?>"
                    data-service="<?= e($lead['service_type']) ?>"
                    data-search="<?= e(mb_strtolower($lead['client_name'] . ' ' . $lead['phone'] . ' ' . $lead['service_type'] . ' ' . $lead['message'])) ?>">
                    <td class="id-col">#<?= (int)$lead['id'] ?></td>
                    <td>
                        <strong class="client-name"><?= e($lead['client_name']) ?></strong>
                    </td>
                    <td>
                        <div class="phone-cell">
                            <a href="tel:<?= e($lead['phone']) ?>" dir="ltr" class="phone-link"><?= e($lead['phone']) ?></a>
                            <button type="button" class="icon-btn tiny" title="نسخ الرقم" onclick="copyText('<?= e($lead['phone']) ?>')">
                                <i class="fa-regular fa-copy"></i>
                            </button>
                        </div>
                    </td>
                    <td>
                        <span class="tag-chip"><?= e($lead['service_type'] ?: 'عام') ?></span>
                    </td>
                    <td class="msg-col">
                        <?php if (trim((string)$lead['message']) !== ''): ?>
                            <span class="msg-preview" onclick="viewLeadDetails(<?= $leadJson ?>)">
                                <?= e(mb_strimwidth((string)$lead['message'], 0, 55, '...')) ?>
                            </span>
                        <?php else: ?>
                            <span class="text-muted">— بدون رسالة —</span>
                        <?php endif; ?>
                    </td>
                    <td class="date-col" dir="ltr">
                        <?= date('Y-m-d h:i A', strtotime($lead['created_at'])) ?>
                    </td>
                    <td>
                        <select class="status-select status-<?= e($lead['status']) ?>"
                                onchange="updateLeadStatus(<?= (int)$lead['id'] ?>, this)">
                            <option value="new" <?= $lead['status'] === 'new' ? 'selected' : '' ?>>جديد</option>
                            <option value="contacted" <?= $lead['status'] === 'contacted' ? 'selected' : '' ?>>تم التواصل</option>
                            <option value="completed" <?= $lead['status'] === 'completed' ? 'selected' : '' ?>>مكتمل</option>
                            <option value="archived" <?= $lead['status'] === 'archived' ? 'selected' : '' ?>>مؤرشف</option>
                        </select>
                    </td>
                    <td>
                        <div class="action-btns">
                            <button type="button" class="icon-btn wa" title="رد مباشر عبر واتساب"
                                    onclick="replyViaWhatsApp('<?= e($lead['phone']) ?>', '<?= e($lead['client_name']) ?>', '<?= e($lead['service_type']) ?>')">
                                <i class="fa-brands fa-whatsapp"></i>
                            </button>
                            <button type="button" class="icon-btn view" title="عرض كامل التفاصيل"
                                    onclick="viewLeadDetails(<?= $leadJson ?>)">
                                <i class="fa-regular fa-eye"></i>
                            </button>
                            <button type="button" class="icon-btn danger" title="حذف الطلب"
                                    onclick="deleteLead(<?= (int)$lead['id'] ?>)">
                                <i class="fa-regular fa-trash-can"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="empty-state" id="leadsEmptyState" style="<?= empty($leads) ? '' : 'display:none;' ?>">
            <div class="empty-icon"><i class="fa-regular fa-folder-open"></i></div>
            <h3>لا توجد طلبات مطابقة حالياً</h3>
            <p>عند إرسال أي عميل لطلب عبر نموذج الموقع سيظهر هنا فوراً مع إمكانية الرد عليه بضغطة زر.</p>
        </div>
    </div>
</section>

<!-- نافذة تسجيل طلب عميل يدوياً -->
<div class="modal-backdrop" id="addLeadModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa-solid fa-user-plus text-gold"></i> تسجيل طلب عميل جديد</h3>
            <button type="button" class="modal-close" onclick="closeModal('addLeadModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="manualLeadForm" onsubmit="submitManualLead(event)">
            <div class="modal-body">
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>اسم العميل *</label>
                        <input type="text" name="client_name" class="form-control" placeholder="مثال: أ. عبدالله القحطاني" required>
                    </div>
                    <div class="form-group">
                        <label>رقم الجوال *</label>
                        <input type="text" name="phone" class="form-control" dir="ltr" placeholder="05XXXXXXXX" required>
                    </div>
                </div>
                <div class="form-grid-2">
                    <div class="form-group">
                        <label>نوع الخدمة</label>
                        <select name="service_type" class="form-control">
                            <?php foreach ($serviceOpts as $opt): ?>
                                <option value="<?= e($opt) ?>"><?= e($opt) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>الحالة المبدئية</label>
                        <select name="status" class="form-control">
                            <option value="new">جديد</option>
                            <option value="contacted">تم التواصل</option>
                            <option value="completed">مكتمل</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>تفاصيل الطلب / ملاحظات المعاينة</label>
                    <textarea name="message" rows="3" class="form-control" placeholder="اكتب مقاسات المكان أو ملاحظات العميل..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-ghost" onclick="closeModal('addLeadModal')">إلغاء</button>
                <button type="submit" class="btn-gold">
                    <i class="fa-solid fa-check"></i> حفظ الطلب
                </button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>