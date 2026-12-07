<?php
// admin/includes/header.php
require_once __DIR__ . '/../../config.php';
require_admin_login();

$adminSettings = get_all_settings($pdo);
$brandTitle    = s($adminSettings, 'nav_brand', 'المهندس للأثاث والديكور');
$currentPage   = basename($_SERVER['PHP_SELF']);
$currentTab    = $_GET['tab'] ?? '';

// عدادات سريعة للقائمة الجانبية
$navNewLeadsCount = (int)$pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn();
$navGalleryCount  = (int)$pdo->query("SELECT COUNT(*) FROM gallery WHERE is_active = 1")->fetchColumn();

$sectionsSubmenu = [
    'services'      => ['label' => 'الخدمات',            'icon' => 'fa-wand-magic-sparkles'],
    'packages'      => ['label' => 'باقات الخدمة',       'icon' => 'fa-crown'],
    'decor_styles'  => ['label' => 'أنماط الديكور',      'icon' => 'fa-palette'],
    'materials'     => ['label' => 'الخامات',            'icon' => 'fa-cubes-stacked'],
    'process_steps' => ['label' => 'خطوات العمل',        'icon' => 'fa-list-ol'],
    'why_us'        => ['label' => 'ليه تختارنا؟',       'icon' => 'fa-circle-check'],
    'stats'         => ['label' => 'عدادات الإحصائيات',  'icon' => 'fa-chart-line'],
    'testimonials'  => ['label' => 'آراء العملاء',       'icon' => 'fa-quote-right'],
    'faqs'          => ['label' => 'الأسئلة الشائعة',    'icon' => 'fa-circle-question'],
];

$settingsSubmenu = [
    'hero'    => ['label' => 'الواجهة والشريط المتحرك', 'icon' => 'fa-star'],
    'about'   => ['label' => 'من أنا وعضوية الهيئة',   'icon' => 'fa-id-card'],
    'contact' => ['label' => 'التواصل والسوشيال',      'icon' => 'fa-brands fa-whatsapp'],
    'seo'     => ['label' => 'الهوية والـ SEO',        'icon' => 'fa-globe'],
    'account' => ['label' => 'حساب المدير والأمان',     'icon' => 'fa-shield-halved'],
];

$isSectionsPage = ($currentPage === 'sections.php');
$isSettingsPage = ($currentPage === 'settings.php');

$activeSecTab = $isSectionsPage ? ($currentTab !== '' ? $currentTab : 'services') : '';
$activeSetTab = $isSettingsPage ? ($currentTab !== '' ? $currentTab : 'hero') : '';

$pageTitle    = $pageTitle ?? 'لوحة التحكم';
$pageSubtitle = $pageSubtitle ?? 'إدارة شاملة ومباشرة لمحتوى وأعمال الموقع';

// رقم إصدار تلقائي لكسر الكاش فور تحديث ملفات CSS/JS
$cssVersion = @filemtime(__DIR__ . '/../assets/admin.css') ?: time();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(csrf_token()) ?>">
    <title><?= e($pageTitle) ?> | <?= e($brandTitle) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="assets/admin.css?v=<?= $cssVersion ?>">
</head>
<body>
    <script>
        try {
            if (window.innerWidth > 900 && localStorage.getItem('jk_sidebar_collapsed') === '1') {
                document.body.classList.add('sidebar-collapsed');
            }
        } catch (e) {}
    </script>

    <div class="bg-glow glow-1"></div>
    <div class="bg-glow glow-2"></div>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <aside class="sidebar" id="sidebar">
        <!-- رأس القائمة الجانبية -->
        <div class="sidebar-brand">
            <a href="index.php" class="brand-link" title="<?= e($brandTitle) ?>">
                <div class="brand-icon">
                    <i class="fa-solid fa-compass-drafting"></i>
                </div>
                <div class="brand-meta">
                    <h2><?= e($brandTitle) ?></h2>
                    <span class="online-pill"><em class="online-dot"></em> متصل • الموقع نشط</span>
                </div>
            </a>

            <button type="button" class="collapse-sidebar-btn" id="collapseSidebarBtn" title="طي / توسيع القائمة">
                <i class="fa-solid fa-angles-right"></i>
            </button>

            <button type="button" class="close-sidebar-btn" id="closeSidebarBtn" aria-label="إغلاق القائمة">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <!-- جسم القائمة القابل للتمرير -->
        <div class="sidebar-scroll">
            <div class="nav-group-label"><span>الإدارة الأساسية</span></div>
            <nav class="sidebar-nav">
                <a href="index.php"
                   class="nav-item <?= $currentPage === 'index.php' ? 'active' : '' ?>"
                   data-tooltip="الرئيسية والطلبات">
                    <span class="nav-icon"><i class="fa-solid fa-chart-pie"></i></span>
                    <span class="nav-text">الرئيسية والطلبات</span>
                    <em class="nav-badge <?= $navNewLeadsCount > 0 ? 'pulse' : 'subtle' ?>"
                        id="sidebarLeadsBadge"
                        style="<?= $navNewLeadsCount > 0 ? '' : 'display:none;' ?>"><?= $navNewLeadsCount ?></em>
                </a>

                <a href="gallery.php"
                   class="nav-item <?= $currentPage === 'gallery.php' ? 'active' : '' ?>"
                   data-tooltip="معرض الأعمال والفلاتر">
                    <span class="nav-icon"><i class="fa-solid fa-images"></i></span>
                    <span class="nav-text">معرض الأعمال والفلاتر</span>
                    <em class="nav-badge subtle" id="sidebarGalleryBadge"><?= $navGalleryCount ?></em>
                </a>

                <!-- قائمة أقسام الموقع مع قائمة فرعية منسدلة -->
                <div class="nav-has-sub <?= $isSectionsPage ? 'open' : '' ?>" id="navGroupSections">
                    <div class="nav-split-item <?= $isSectionsPage ? 'active' : '' ?>">
                        <a href="sections.php" class="nav-item-main" data-tooltip="أقسام ومحتوى الموقع">
                            <span class="nav-icon"><i class="fa-solid fa-layer-group"></i></span>
                            <span class="nav-text">أقسام ومحتوى الموقع</span>
                        </a>
                        <button type="button" class="sub-toggle-btn" onclick="toggleSidebarSubmenu('navGroupSections')" aria-label="عرض الأقسام الفرعية">
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="nav-submenu">
                        <?php foreach ($sectionsSubmenu as $sKey => $sInfo): ?>
                            <a href="sections.php?tab=<?= e($sKey) ?>"
                               class="sub-nav-item <?= $activeSecTab === $sKey ? 'active' : '' ?>"
                               data-sec-tab="<?= e($sKey) ?>">
                                <i class="fa-solid <?= e($sInfo['icon']) ?>"></i>
                                <span><?= e($sInfo['label']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- قائمة الإعدادات مع قائمة فرعية منسدلة -->
                <div class="nav-has-sub <?= $isSettingsPage ? 'open' : '' ?>" id="navGroupSettings">
                    <div class="nav-split-item <?= $isSettingsPage ? 'active' : '' ?>">
                        <a href="settings.php" class="nav-item-main" data-tooltip="الإعدادات والهوية">
                            <span class="nav-icon"><i class="fa-solid fa-sliders"></i></span>
                            <span class="nav-text">الإعدادات والهوية</span>
                        </a>
                        <button type="button" class="sub-toggle-btn" onclick="toggleSidebarSubmenu('navGroupSettings')" aria-label="عرض تبويبات الإعدادات">
                            <i class="fa-solid fa-chevron-down"></i>
                        </button>
                    </div>
                    <div class="nav-submenu">
                        <?php foreach ($settingsSubmenu as $stKey => $stInfo):
                            $iconClass = str_starts_with($stInfo['icon'], 'fa-brands') ? $stInfo['icon'] : 'fa-solid ' . $stInfo['icon'];
                        ?>
                            <a href="settings.php?tab=<?= e($stKey) ?>"
                               class="sub-nav-item <?= $activeSetTab === $stKey ? 'active' : '' ?>"
                               data-set-tab="<?= e($stKey) ?>">
                                <i class="<?= e($iconClass) ?>"></i>
                                <span><?= e($stInfo['label']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </nav>

            <div class="nav-group-label"><span>اختصارات سريعة</span></div>
            <div class="sidebar-nav">
                <a href="gallery.php?open=upload"
                   class="nav-item"
                   data-tooltip="رفع صور جديدة للمعرض">
                    <span class="nav-icon"><i class="fa-solid fa-cloud-arrow-up"></i></span>
                    <span class="nav-text">رفع صور جديدة</span>
                </a>

                <a href="../index.php"
                   target="_blank"
                   class="nav-item external"
                   data-tooltip="معاينة الموقع المباشر">
                    <span class="nav-icon"><i class="fa-solid fa-arrow-up-right-from-square"></i></span>
                    <span class="nav-text">معاينة الموقع المباشر</span>
                </a>
            </div>
        </div>

        <!-- تذييل القائمة الجانبية الثابت -->
        <div class="sidebar-footer">
            <div class="admin-mini-card">
                <a href="settings.php?tab=account" class="admin-profile-link" data-tooltip="إعدادات حساب المدير">
                    <div class="avatar"><i class="fa-solid fa-user-tie"></i></div>
                    <div class="admin-meta-text">
                        <strong><?= e($_SESSION['admin_name'] ?? 'المدير العام') ?></strong>
                        <small>@<?= e($_SESSION['admin_username'] ?? 'admin') ?></small>
                    </div>
                </a>
                <a href="logout.php"
                   class="quick-logout-btn"
                   title="تسجيل الخروج"
                   data-tooltip="تسجيل الخروج"
                   onclick="confirmLogout(event)">
                    <i class="fa-solid fa-power-off"></i>
                </a>
            </div>
        </div>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-right">
                <button class="menu-toggle" id="menuToggle" aria-label="فتح القائمة">
                    <i class="fa-solid fa-bars-staggered"></i>
                </button>
                <div class="page-heading">
                    <h1><?= e($pageTitle) ?></h1>
                    <p><?= e($pageSubtitle) ?></p>
                </div>
            </div>

            <div class="topbar-left">
                <div class="live-clock" id="liveClock">
                    <i class="fa-regular fa-clock"></i>
                    <span>--:--</span>
                </div>
                <a href="../index.php" target="_blank" class="btn-outline-gold btn-sm">
                    <i class="fa-solid fa-eye"></i>
                    <span class="hide-xs">عرض الموقع</span>
                </a>
            </div>
        </header>

        <main class="content-area">