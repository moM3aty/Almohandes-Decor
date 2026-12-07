<?php
// admin/sections.php
$pageTitle    = 'إدارة أقسام ومحتوى الموقع';
$pageSubtitle = 'تحكم كامل في الخدمات، الباقات، الأنماط، الخامات، خطوات العمل، الإحصائيات، الآراء والأسئلة';
require_once __DIR__ . '/includes/header.php';

// جلب بيانات الأقسام التسعة
$sectionsData = [
    'services'      => $pdo->query("SELECT * FROM services ORDER BY sort_order ASC, id ASC")->fetchAll(),
    'packages'      => $pdo->query("SELECT * FROM packages ORDER BY sort_order ASC, id ASC")->fetchAll(),
    'decor_styles'  => $pdo->query("SELECT * FROM decor_styles ORDER BY sort_order ASC, id ASC")->fetchAll(),
    'materials'     => $pdo->query("SELECT * FROM materials ORDER BY sort_order ASC, id ASC")->fetchAll(),
    'process_steps' => $pdo->query("SELECT * FROM process_steps ORDER BY sort_order ASC, id ASC")->fetchAll(),
    'why_us'        => $pdo->query("SELECT * FROM why_us ORDER BY sort_order ASC, id ASC")->fetchAll(),
    'stats'         => $pdo->query("SELECT * FROM stats ORDER BY sort_order ASC, id ASC")->fetchAll(),
    'testimonials'  => $pdo->query("SELECT * FROM testimonials ORDER BY sort_order ASC, id ASC")->fetchAll(),
    'faqs'          => $pdo->query("SELECT * FROM faqs ORDER BY sort_order ASC, id ASC")->fetchAll(),
];

$tabsMeta = [
    'services'      => ['label' => 'الخدمات',          'icon' => 'fa-wand-magic-sparkles', 'title_key' => 'services_title',     'lead_key' => 'services_lead'],
    'packages'      => ['label' => 'باقات الخدمة',     'icon' => 'fa-crown',               'title_key' => 'packages_title',     'lead_key' => 'packages_lead'],
    'decor_styles'  => ['label' => 'أنماط الديكور',    'icon' => 'fa-palette',             'title_key' => 'styles_title',       'lead_key' => 'styles_lead'],
    'materials'     => ['label' => 'الخامات',          'icon' => 'fa-cubes-stacked',       'title_key' => 'materials_title',    'lead_key' => 'materials_lead'],
    'process_steps' => ['label' => 'خطوات العمل',      'icon' => 'fa-list-ol',             'title_key' => 'process_title',      'lead_key' => 'process_lead'],
    'why_us'        => ['label' => 'ليه تختارنا؟',     'icon' => 'fa-circle-check',        'title_key' => 'why_title',          'lead_key' => ''],
    'stats'         => ['label' => 'عدادات الإحصائيات', 'icon' => 'fa-chart-line',          'title_key' => '',                   'lead_key' => ''],
    'testimonials'  => ['label' => 'آراء العملاء',     'icon' => 'fa-quote-right',         'title_key' => 'testimonials_title', 'lead_key' => 'testimonials_note'],
    'faqs'          => ['label' => 'الأسئلة الشائعة',  'icon' => 'fa-circle-question',     'title_key' => 'faq_title',          'lead_key' => ''],
];

$requestedTab = $_GET['tab'] ?? 'services';
if (!isset($tabsMeta[$requestedTab])) {
    $requestedTab = 'services';
}

$styleGradients = [
    's1' => 'linear-gradient(135deg, #2b2b2b, #555)',
    's2' => 'linear-gradient(135deg, #5a3a1a, #b8893f)',
    's3' => 'linear-gradient(135deg, #3f3a33, #a89a85)',
    's4' => 'linear-gradient(135deg, #4a4a48, #d8d3c8)',
    's5' => 'linear-gradient(135deg, #2a1f18, #7a4a2a)',
    's6' => 'linear-gradient(135deg, #6f7a73, #d9d4c2)',
];
?>

<!-- شريط التبويبات -->
<div class="tabs-bar anim-up" id="sectionsTabsBar">
    <?php foreach ($tabsMeta as $tKey => $meta): ?>
        <button type="button"
                class="tab-btn <?= $requestedTab === $tKey ? 'active' : '' ?>"
                data-tab="<?= e($tKey) ?>"
                onclick="switchSectionTab('<?= e($tKey) ?>')">
            <i class="fa-solid <?= e($meta['icon']) ?>"></i>
            <span><?= e($meta['label']) ?></span>
            <small style="opacity:0.75;">(<?= count($sectionsData[$tKey]) ?>)</small>
        </button>
    <?php endforeach; ?>
</div>

<?php foreach ($tabsMeta as $tKey => $meta):
    $items = $sectionsData[$tKey];
    $nextOrder = count($items) + 1;
?>
<div class="tab-pane <?= $requestedTab === $tKey ? 'active' : '' ?>" id="pane-<?= e($tKey) ?>">

    <?php if ($meta['title_key'] !== ''): ?>
    <!-- تعديل سريع لعنوان ووصف القسم -->
    <div class="panel-card" style="padding: 18px 22px; margin-bottom: 18px;">
        <form onsubmit="saveInlineSectionHeader(event)" style="display:flex; align-items:flex-end; gap:14px; flex-wrap:wrap;">
            <div class="form-group" style="margin-bottom:0; flex:1; min-width:200px;">
                <label>عنوان القسم الرئيسي في الموقع</label>
                <input type="text" name="settings[<?= e($meta['title_key']) ?>]" class="form-control sm"
                       value="<?= e(s($adminSettings, $meta['title_key'])) ?>" required>
            </div>
            <?php if ($meta['lead_key'] !== ''): ?>
            <div class="form-group" style="margin-bottom:0; flex:2; min-width:260px;">
                <label><?= $tKey === 'testimonials' ? 'ملاحظة أسفل القسم (اتركها فارغة لإخفائها)' : 'الوصف الفرعي تحت العنوان' ?></label>
                <input type="text" name="settings[<?= e($meta['lead_key']) ?>]" class="form-control sm"
                       value="<?= e($adminSettings[$meta['lead_key']] ?? '') ?>">
            </div>
            <?php endif; ?>
            <button type="submit" class="btn-outline-gold btn-sm" style="height:38px;">
                <i class="fa-solid fa-floppy-disk"></i> حفظ العنوان
            </button>
        </form>
    </div>
    <?php endif; ?>

    <div class="panel-card">
        <div class="toolbar">
            <div class="filter-pills">
                <button type="button" class="pill active" onclick="filterSectionCards('<?= e($tKey) ?>', 'all', this)">الكل</button>
                <button type="button" class="pill" onclick="filterSectionCards('<?= e($tKey) ?>', '1', this)">المعروض فقط</button>
                <button type="button" class="pill" onclick="filterSectionCards('<?= e($tKey) ?>', '0', this)">المخفي فقط</button>
            </div>

            <div class="search-and-select">
                <div class="search-box">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" placeholder="بحث سريع في <?= e($meta['label']) ?>..."
                           oninput="searchSectionCards('<?= e($tKey) ?>', this.value)">
                </div>
                <button type="button" class="btn-gold btn-sm" onclick="openSectionItemModal('<?= e($tKey) ?>', null, <?= $nextOrder ?>)">
                    <i class="fa-solid fa-plus"></i>
                    <span>إضافة جديد</span>
                </button>
            </div>
        </div>

        <div class="items-cards-grid" id="grid-<?= e($tKey) ?>">
            <?php foreach ($items as $item):
                $isActive = (int)$item['is_active'] === 1;
                $itemJson = htmlspecialchars(json_encode($item, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                $searchStr = mb_strtolower(implode(' ', array_map('strval', array_values($item))));
            ?>
            <div class="item-box <?= $isActive ? '' : 'inactive' ?>"
                 id="sec-card-<?= e($tKey) ?>-<?= (int)$item['id'] ?>"
                 data-active="<?= $isActive ? '1' : '0' ?>"
                 data-search="<?= e($searchStr) ?>">

                <div>
                    <?php if ($tKey === 'stats'): ?>
                        <div class="item-box-head">
                            <div class="item-emoji"><i class="fa-solid fa-hashtag"></i></div>
                            <div>
                                <h4 style="font-size:1.45rem; font-weight:900;"><?= (int)$item['number_val'] ?></h4>
                                <p><?= e($item['label']) ?></p>
                            </div>
                        </div>

                    <?php elseif ($tKey === 'services'): ?>
                        <div class="item-box-head">
                            <div class="item-emoji"><?= e($item['icon']) ?></div>
                            <div>
                                <h4>
                                    <?= e($item['title']) ?>
                                    <?php if ((int)$item['is_main'] === 1): ?>
                                        <span class="tag-chip" style="font-size:0.7rem;">رئيسية</span>
                                    <?php endif; ?>
                                </h4>
                                <p><?= e($item['description']) ?></p>
                            </div>
                        </div>

                    <?php elseif ($tKey === 'decor_styles'):
                        $bgGrad = $styleGradients[$item['style_class']] ?? $styleGradients['s1'];
                    ?>
                        <div style="background: <?= e($bgGrad) ?>; padding: 16px; border-radius: 14px; margin-bottom: 8px; border:1px solid rgba(255,255,255,0.12);">
                            <span style="font-size:0.72rem; background:rgba(0,0,0,0.45); padding:2px 8px; border-radius:10px;"><?= e($item['style_class']) ?></span>
                            <h4 style="color:#fff; margin-top:6px;"><?= e($item['title']) ?></h4>
                            <p style="color:#f3ece1; opacity:0.9;"><?= e($item['description']) ?></p>
                        </div>

                    <?php elseif ($tKey === 'materials' || $tKey === 'why_us'): ?>
                        <div class="item-box-head">
                            <div class="item-emoji"><?= e($item['icon']) ?></div>
                            <div>
                                <h4><?= e($item['title']) ?></h4>
                                <p><?= e($item['description']) ?></p>
                            </div>
                        </div>

                    <?php elseif ($tKey === 'process_steps'): ?>
                        <div class="item-box-head">
                            <div class="item-emoji" style="font-weight:900;"><?= e($item['step_num']) ?></div>
                            <div>
                                <h4><?= e($item['title']) ?></h4>
                                <p><?= e($item['description']) ?></p>
                            </div>
                        </div>

                    <?php elseif ($tKey === 'packages'):
                        $feats = array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$item['features'])));
                    ?>
                        <div>
                            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:8px;">
                                <h4><?= e($item['title']) ?></h4>
                                <?php if ((int)$item['is_hot'] === 1): ?>
                                    <span class="tag-chip"><?= e($item['badge_text'] ?: 'الأكثر طلباً') ?></span>
                                <?php endif; ?>
                            </div>
                            <ul style="list-style:none; font-size:0.84rem; color:#d5cbbd; line-height:1.8;">
                                <?php foreach ($feats as $f): ?>
                                    <li><span class="text-gold">✓</span> <?= e($f) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                    <?php elseif ($tKey === 'testimonials'): ?>
                        <div>
                            <p style="font-style:italic; margin-bottom:10px;">"<?= e($item['quote_text']) ?>"</p>
                            <h4 style="font-size:0.88rem;">— <?= e($item['client_name']) ?></h4>
                        </div>

                    <?php elseif ($tKey === 'faqs'): ?>
                        <div>
                            <h4 style="margin-bottom:6px;"><span class="text-gold">س:</span> <?= e($item['question']) ?></h4>
                            <p><?= e($item['answer']) ?></p>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="item-box-foot">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <label class="switch-row" title="إظهار / إخفاء">
                            <input type="checkbox" <?= $isActive ? 'checked' : '' ?>
                                   onchange="toggleSectionItem('<?= e($tKey) ?>', <?= (int)$item['id'] ?>, this.checked)">
                        </label>
                        <small class="text-muted">ترتيب #<?= (int)$item['sort_order'] ?></small>
                    </div>

                    <div class="action-btns">
                        <button type="button" class="icon-btn" title="تعديل"
                                data-item="<?= $itemJson ?>"
                                onclick="openSectionItemModal('<?= e($tKey) ?>', this)">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                        <button type="button" class="icon-btn danger" title="حذف"
                                onclick="deleteSectionItem('<?= e($tKey) ?>', <?= (int)$item['id'] ?>)">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php endforeach; ?>

<!-- نافذة ديناميكية موحدة لإضافة وتعديل عناصر أي قسم -->
<div class="modal-backdrop" id="sectionItemModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="sectionModalTitle"><i class="fa-solid fa-pen-nib text-gold"></i> إدارة العنصر</h3>
            <button type="button" class="modal-close" onclick="closeModal('sectionItemModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="sectionItemForm" onsubmit="submitSectionItem(event)">
            <input type="hidden" name="table" id="sec_form_table">
            <input type="hidden" name="id" id="sec_form_id" value="0">
            <div class="modal-body" id="sectionModalFields"></div>
            <div class="modal-footer">
                <button type="button" class="btn-ghost" onclick="closeModal('sectionItemModal')">إلغاء</button>
                <button type="submit" class="btn-gold">
                    <i class="fa-solid fa-check"></i> حفظ البيانات
                </button>
            </div>
        </form>
    </div>
</div>

<?php
$extraScripts = <<<'HTML'
<script>
// التنقل بين تبويبات الأقسام مع تحديث الرابط بدون إعادة تحميل
function switchSectionTab(tabKey) {
    document.querySelectorAll('#sectionsTabsBar .tab-btn').forEach(b => {
        b.classList.toggle('active', b.dataset.tab === tabKey);
    });
    document.querySelectorAll('.tab-pane').forEach(p => {
        p.classList.toggle('active', p.id === `pane-${tabKey}`);
    });
    const url = new URL(window.location);
    url.searchParams.set('tab', tabKey);
    window.history.replaceState({}, '', url);
}

// فلترة وبحث فوري داخل كل قسم
const sectionState = {};
function applySectionFilter(table) {
    const st = sectionState[table] || { active: 'all', q: '' };
    document.querySelectorAll(`#grid-${table} .item-box`).forEach(card => {
        const matchActive = (st.active === 'all' || card.dataset.active === st.active);
        const matchQuery  = (st.q === '' || (card.dataset.search || '').includes(st.q));
        card.style.display = (matchActive && matchQuery) ? '' : 'none';
    });
}

function filterSectionCards(table, activeVal, btnEl) {
    btnEl.parentElement.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
    btnEl.classList.add('active');
    sectionState[table] = sectionState[table] || { active: 'all', q: '' };
    sectionState[table].active = activeVal;
    applySectionFilter(table);
}

function searchSectionCards(table, query) {
    sectionState[table] = sectionState[table] || { active: 'all', q: '' };
    sectionState[table].q = query.trim().toLowerCase();
    applySectionFilter(table);
}

// حفظ عنوان ووصف القسم
async function saveInlineSectionHeader(e) {
    e.preventDefault();
    const fd = new FormData(e.target);
    try {
        const res = await apiRequest('save_settings', fd);
        Toast.fire({ icon: 'success', title: res.message });
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
    }
}

// تفعيل / إخفاء عنصر
async function toggleSectionItem(table, id, checked) {
    try {
        const res = await apiRequest('toggle_section_item', { table, id, is_active: checked ? 1 : 0 });
        const card = document.getElementById(`sec-card-${table}-${id}`);
        if (card) {
            card.classList.toggle('inactive', !checked);
            card.dataset.active = checked ? '1' : '0';
        }
        Toast.fire({ icon: 'success', title: res.message });
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
    }
}

// حذف عنصر
function deleteSectionItem(table, id) {
    SwalGold.fire({
        icon: 'warning',
        title: 'حذف هذا العنصر؟',
        text: 'سيتم حذف العنصر نهائياً من الموقع.',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'نعم، احذف'
    }).then(async (res) => {
        if (!res.isConfirmed) return;
        try {
            await apiRequest('delete_section_item', { table, id });
            const card = document.getElementById(`sec-card-${table}-${id}`);
            if (card) card.remove();
            Toast.fire({ icon: 'success', title: 'تم الحذف بنجاح' });
        } catch (err) {
            SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
        }
    });
}

function escHtml(v) {
    return String(v ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

// بناء حقول النموذج حسب نوع القسم (مع قائمة اختيار الأيقونات التفاعلية Selection)
function openSectionItemModal(table, btnOrNull, defaultOrder = 1) {
    const item = btnOrNull ? JSON.parse(btnOrNull.dataset.item) : null;
    document.getElementById('sec_form_table').value = table;
    document.getElementById('sec_form_id').value = item ? item.id : 0;

    const titles = {
        services: 'خدمة',
        packages: 'باقة خدمة',
        decor_styles: 'نمط ديكور',
        materials: 'خامة',
        process_steps: 'خطوة عمل',
        why_us: 'ميزة (ليه تختارنا)',
        stats: 'عداد إحصائية',
        testimonials: 'رأي عميل',
        faqs: 'سؤال شائع'
    };
    document.getElementById('sectionModalTitle').innerHTML =
        `<i class="fa-solid fa-pen-nib text-gold"></i> ${item ? 'تعديل' : 'إضافة'} ${titles[table] || 'عنصر'}`;

    const orderVal = item ? item.sort_order : defaultOrder;
    const isActive = item ? parseInt(item.is_active, 10) === 1 : true;
    let html = '';

    if (table === 'stats') {
        html += `
            <div class="form-grid-2">
                <div class="form-group">
                    <label>الرقم (عداد متحرك) *</label>
                    <input type="number" name="number_val" class="form-control" value="${escHtml(item ? item.number_val : 100)}" required>
                </div>
                <div class="form-group">
                    <label>النص أسفل الرقم *</label>
                    <input type="text" name="label" class="form-control" value="${escHtml(item ? item.label : '')}" placeholder="مثال: + مشروع منفذ" required>
                </div>
            </div>`;
    } else if (table === 'services') {
        const isMain = item && parseInt(item.is_main, 10) === 1;
        html += `
            <div class="form-group">
                <label>اختيار أيقونة الخدمة *</label>
                ${buildIconSelector('icon', item ? item.icon : '🛋️', 'all')}
            </div>
            <div class="form-group">
                <label>عنوان الخدمة *</label>
                <input type="text" name="title" class="form-control" value="${escHtml(item ? item.title : '')}" placeholder="مثال: الستاير ويفى وكهربائيه" required>
            </div>
            <div class="form-group">
                <label>وصف الخدمة *</label>
                <textarea name="description" class="form-control" rows="3" required>${escHtml(item ? item.description : '')}</textarea>
            </div>
            <div class="form-group">
                <label class="switch-row">
                    <input type="checkbox" name="is_main" value="1" ${isMain ? 'checked' : ''}>
                    <span>خدمة رئيسية مميزة (Main Card)</span>
                </label>
            </div>`;
    } else if (table === 'decor_styles') {
        const curCls = item ? item.style_class : 's1';
        const clsOpts = [
            { v: 's1', n: 's1 — رمادي مودرن داكن' },
            { v: 's2', n: 's2 — ذهبي كلاسيك دافئ' },
            { v: 's3', n: 's3 — بيج نيو كلاسيك' },
            { v: 's4', n: 's4 — حجري مينيمال فاتح' },
            { v: 's5', n: 's5 — بني خشبي صناعي' },
            { v: 's6', n: 's6 — زيتوني اسكندنافي هادئ' }
        ];
        html += `
            <div class="form-grid-2">
                <div class="form-group">
                    <label>اسم النمط *</label>
                    <input type="text" name="title" class="form-control" value="${escHtml(item ? item.title : '')}" required>
                </div>
                <div class="form-group">
                    <label>تدرج لون البطاقة</label>
                    <select name="style_class" class="form-control">
                        ${clsOpts.map(o => `<option value="${o.v}" ${curCls === o.v ? 'selected' : ''}>${o.n}</option>`).join('')}
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>وصف النمط *</label>
                <textarea name="description" class="form-control" rows="2" required>${escHtml(item ? item.description : '')}</textarea>
            </div>`;
    } else if (table === 'materials' || table === 'why_us') {
        const defIcon = table === 'why_us' ? '✔' : '🪵';
        const defCat  = table === 'why_us' ? 'quality' : 'craft';
        html += `
            <div class="form-group">
                <label>اختيار الأيقونة *</label>
                ${buildIconSelector('icon', item ? item.icon : defIcon, defCat)}
            </div>
            <div class="form-group">
                <label>العنوان *</label>
                <input type="text" name="title" class="form-control" value="${escHtml(item ? item.title : '')}" required>
            </div>
            <div class="form-group">
                <label>الوصف *</label>
                <textarea name="description" class="form-control" rows="3" required>${escHtml(item ? item.description : '')}</textarea>
            </div>`;
    } else if (table === 'process_steps') {
        const padOrder = String(orderVal).padStart(2, '0');
        html += `
            <div class="form-grid-2">
                <div class="form-group">
                    <label>رقم الخطوة المعروض *</label>
                    <input type="text" name="step_num" class="form-control" dir="ltr" value="${escHtml(item ? item.step_num : padOrder)}" required>
                </div>
                <div class="form-group">
                    <label>عنوان الخطوة *</label>
                    <input type="text" name="title" class="form-control" value="${escHtml(item ? item.title : '')}" required>
                </div>
            </div>
            <div class="form-group">
                <label>شرح الخطوة *</label>
                <textarea name="description" class="form-control" rows="3" required>${escHtml(item ? item.description : '')}</textarea>
            </div>`;
    } else if (table === 'packages') {
        const isHot = item && parseInt(item.is_hot, 10) === 1;
        html += `
            <div class="form-grid-2">
                <div class="form-group">
                    <label>اسم الباقة *</label>
                    <input type="text" name="title" class="form-control" value="${escHtml(item ? item.title : '')}" required>
                </div>
                <div class="form-group">
                    <label>نص زر الطلب</label>
                    <input type="text" name="btn_text" class="form-control" value="${escHtml(item ? item.btn_text : 'اطلب العرض')}">
                </div>
            </div>
            <div class="form-group">
                <label>مميزات الباقة (اكتب كل ميزة في سطر مستقل) *</label>
                <textarea name="features" class="form-control" rows="4" placeholder="مخططات ومقاسات&#10;تصور ثلاثي الأبعاد" required>${escHtml(item ? item.features : '')}</textarea>
            </div>
            <div class="form-grid-2">
                <div class="form-group" style="padding-top:26px;">
                    <label class="switch-row">
                        <input type="checkbox" name="is_hot" value="1" ${isHot ? 'checked' : ''}>
                        <span>تمييز الباقة بإطار ذهبي (الأكثر طلباً)</span>
                    </label>
                </div>
                <div class="form-group">
                    <label>نص الشارة العلوية (عند التمييز)</label>
                    <input type="text" name="badge_text" class="form-control" value="${escHtml(item ? item.badge_text : 'الأكثر طلباً')}">
                </div>
            </div>`;
    } else if (table === 'testimonials') {
        html += `
            <div class="form-group">
                <label>نص رأي العميل *</label>
                <textarea name="quote_text" class="form-control" rows="3" required>${escHtml(item ? item.quote_text : '')}</textarea>
            </div>
            <div class="form-group">
                <label>اسم العميل / نوع المشروع *</label>
                <input type="text" name="client_name" class="form-control" value="${escHtml(item ? item.client_name : '')}" placeholder="مثال: عميل - فيلا حي الشاطئ" required>
            </div>`;
    } else if (table === 'faqs') {
        html += `
            <div class="form-group">
                <label>السؤال *</label>
                <input type="text" name="question" class="form-control" value="${escHtml(item ? item.question : '')}" required>
            </div>
            <div class="form-group">
                <label>الإجابة *</label>
                <textarea name="answer" class="form-control" rows="3" required>${escHtml(item ? item.answer : '')}</textarea>
            </div>`;
    }

    html += `
        <div class="form-grid-2">
            <div class="form-group">
                <label>ترتيب الظهور</label>
                <input type="number" name="sort_order" class="form-control" value="${escHtml(orderVal)}">
            </div>
            <div class="form-group" style="display:flex; align-items:center; padding-top:26px;">
                <label class="switch-row">
                    <input type="checkbox" name="is_active" id="sec_modal_active" value="1" ${isActive ? 'checked' : ''}>
                    <span>إظهار في الموقع</span>
                </label>
            </div>
        </div>`;

    document.getElementById('sectionModalFields').innerHTML = html;
    openModal('sectionItemModal');
}

async function submitSectionItem(e) {
    e.preventDefault();
    const table = document.getElementById('sec_form_table').value;
    const fd = new FormData(e.target);
    if (!document.getElementById('sec_modal_active').checked) {
        fd.set('is_active', '0');
    }
    try {
        const res = await apiRequest('save_section_item', fd);
        closeModal('sectionItemModal');
        await SwalGold.fire({ icon: 'success', title: 'تم الحفظ', text: res.message, timer: 1100, showConfirmButton: false });
        window.location.href = `sections.php?tab=${encodeURIComponent(table)}`;
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'تنبيه', text: err.message });
    }
}
</script>
HTML;

require_once __DIR__ . '/includes/footer.php';
?>