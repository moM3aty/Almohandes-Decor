<?php
// admin/gallery.php
$pageTitle    = 'إدارة معرض الأعمال والفلاتر';
$pageSubtitle = 'رفع جماعي بالسحب والإفلات، فلترة فورية، وإدارة تصنيفات المعرض';
require_once __DIR__ . '/includes/header.php';

$categories = $pdo->query("
    SELECT c.*, COUNT(g.id) AS photos_count
    FROM gallery_categories c
    LEFT JOIN gallery g ON g.category_slug = c.slug
    GROUP BY c.id
    ORDER BY c.sort_order ASC, c.id ASC
")->fetchAll();

$catMap = [];
foreach ($categories as $c) {
    $catMap[$c['slug']] = $c['name'];
}

$photos = $pdo->query("SELECT * FROM gallery ORDER BY sort_order ASC, id DESC")->fetchAll();

$totalPhotos  = count($photos);
$activePhotos = 0;
foreach ($photos as $p) {
    if ((int)$p['is_active'] === 1) $activePhotos++;
}
$hiddenPhotos = $totalPhotos - $activePhotos;
$autoOpenUpload = isset($_GET['open']) && $_GET['open'] === 'upload';
?>

<!-- شريط الإحصائيات والأزرار العلوية -->
<section class="panel-card anim-up" style="--delay: 0.05s">
    <div class="panel-head wrap-head" style="margin-bottom: 16px;">
        <div>
            <h2><i class="fa-solid fa-camera-retro text-gold"></i> مكتبة أعمال ومشاريع المهندس</h2>
            <p>إجمالي الصور: <b><?= $totalPhotos ?></b> • المعروض بالموقع: <b class="text-gold"><?= $activePhotos ?></b> • المخفي: <b><?= $hiddenPhotos ?></b></p>
        </div>
        <div class="head-actions">
            <button type="button" class="btn-ghost btn-sm" onclick="openModal('categoriesModal')">
                <i class="fa-solid fa-tags text-gold"></i>
                <span>إدارة الفلاتر (<?= count($categories) ?>)</span>
            </button>
            <button type="button" class="btn-gold btn-sm" onclick="openModal('uploadModal')">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                <span>رفع صور جديدة</span>
            </button>
        </div>
    </div>

    <!-- الفلاتر الفورية والبحث -->
    <div class="toolbar" style="margin-bottom: 14px;">
        <div class="filter-pills" id="galleryCatFilters">
            <button type="button" class="pill active" data-cat="all">
                الكل <span><?= $totalPhotos ?></span>
            </button>
            <?php foreach ($categories as $cat): ?>
                <button type="button" class="pill" data-cat="<?= e($cat['slug']) ?>">
                    <?= e($cat['name']) ?> <span><?= (int)$cat['photos_count'] ?></span>
                </button>
            <?php endforeach; ?>
            <button type="button" class="pill" data-cat="__hidden">
                المخفي فقط <span><?= $hiddenPhotos ?></span>
            </button>
        </div>

        <div class="search-and-select">
            <div class="search-box">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" id="gallerySearchInput" placeholder="ابحث بعنوان الصورة أو رقمها...">
            </div>
        </div>
    </div>

    <!-- شريط التحديد الجماعي -->
    <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:12px; padding-top:4px;">
        <label style="display:inline-flex; align-items:center; gap:8px; cursor:pointer; font-size:0.88rem; color:var(--muted);">
            <input type="checkbox" id="selectAllVisible" style="width:18px; height:18px; accent-color:var(--gold); cursor:pointer;">
            <span>تحديد كل الصور المعروضة أمامك</span>
        </label>

        <div id="bulkActionBar" style="display:none; align-items:center; gap:10px; flex-wrap:wrap; background:var(--surface-2); padding:8px 14px; border-radius:14px; border:1px solid var(--border-gold);">
            <span style="font-size:0.85rem; font-weight:700; color:var(--gold);">تم تحديد <b id="selectedCountBadge">0</b> صورة:</span>
            <select id="bulkCategorySelect" class="form-control sm" style="width:auto;">
                <option value="">نقل إلى فلتر...</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <button type="button" class="btn-outline-gold btn-sm" onclick="applyBulkCategory()">تطبيق النقل</button>
            <button type="button" class="btn-danger btn-sm" onclick="applyBulkDelete()">
                <i class="fa-regular fa-trash-can"></i> حذف المحدد
            </button>
        </div>
    </div>
</section>

<!-- شبكة عرض الصور -->
<section class="anim-up" style="--delay: 0.12s">
    <div class="admin-gallery-grid" id="adminGalleryGrid">
        <?php foreach ($photos as $p):
            $isActive = (int)$p['is_active'] === 1;
            $catName  = $catMap[$p['category_slug']] ?? $p['category_slug'];
            $itemJson = htmlspecialchars(json_encode($p, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
        ?>
        <div class="g-admin-card <?= $isActive ? '' : 'inactive' ?>"
             id="g-card-<?= (int)$p['id'] ?>"
             data-id="<?= (int)$p['id'] ?>"
             data-cat="<?= e($p['category_slug']) ?>"
             data-active="<?= $isActive ? '1' : '0' ?>"
             data-search="<?= e(mb_strtolower($p['title'] . ' ' . $catName . ' ' . $p['image_path'])) ?>">

            <input type="checkbox" class="g-check photo-checkbox" value="<?= (int)$p['id'] ?>">

            <div class="g-thumb-wrap" onclick="previewAdminImage('../<?= e($p['image_path']) ?>', '<?= e($p['title'] ?: $catName) ?>')" style="cursor:zoom-in;">
                <img src="../<?= e($p['image_path']) ?>" loading="lazy" alt="<?= e($p['title']) ?>">
                <span class="g-cat-badge"><?= e($catName) ?></span>
                <span style="position:absolute; top:10px; left:10px; background:rgba(0,0,0,0.72); color:#fff; font-size:0.72rem; padding:2px 8px; border-radius:12px;">
                    #<?= (int)$p['sort_order'] ?>
                </span>
            </div>

            <div class="g-card-body">
                <h4 title="<?= e($p['title']) ?>"><?= e($p['title'] ?: 'بدون عنوان') ?></h4>
                <div class="g-card-actions">
                    <label class="switch-row" title="إظهار / إخفاء في الموقع">
                        <input type="checkbox" <?= $isActive ? 'checked' : '' ?>
                               onchange="toggleGalleryPhoto(<?= (int)$p['id'] ?>, this.checked)">
                    </label>

                    <div class="action-btns">
                        <button type="button" class="icon-btn" title="تعديل الصورة"
                                data-item="<?= $itemJson ?>"
                                onclick="openEditPhotoModal(this)">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </button>
                        <button type="button" class="icon-btn danger" title="حذف الصورة"
                                onclick="deleteSinglePhoto(<?= (int)$p['id'] ?>)">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="panel-card empty-state" id="galleryEmptyState" style="<?= empty($photos) ? '' : 'display:none;' ?>">
        <div class="empty-icon"><i class="fa-regular fa-images"></i></div>
        <h3>لا توجد صور مطابقة للفلتر الحالي</h3>
        <p>يمكنك تغيير الفلتر أو رفع صور مشاريع جديدة بالضغط على زر "رفع صور جديدة".</p>
    </div>
</section>

<!-- نافذة رفع صور جديدة (متعددة + سحب وإفلات) -->
<div class="modal-backdrop" id="uploadModal">
    <div class="modal-box lg">
        <div class="modal-header">
            <h3><i class="fa-solid fa-cloud-arrow-up text-gold"></i> رفع صور مشاريع جديدة للمعرض</h3>
            <button type="button" class="modal-close" onclick="closeModal('uploadModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="uploadGalleryForm" onsubmit="submitGalleryUpload(event)">
            <div class="modal-body">
                <div class="upload-dropzone" id="dropZone" onclick="document.getElementById('galleryFilesInput').click()">
                    <i class="fa-solid fa-images"></i>
                    <h3>اسحب الصور وأفلتها هنا أو اضغط للاختيار</h3>
                    <p class="text-muted">يمكنك اختيار صورة واحدة أو عشرات الصور معاً (JPG, PNG, WEBP — حتى 12MB للصورة)</p>
                    <input type="file" id="galleryFilesInput" name="images[]" accept="image/*" multiple style="display:none;">
                </div>

                <div id="uploadCountInfo" style="margin-top:10px; font-size:0.86rem; color:var(--gold); font-weight:700; display:none;"></div>
                <div class="preview-thumbs" id="uploadPreviewGrid"></div>

                <div class="form-grid-2" style="margin-top: 18px;">
                    <div class="form-group">
                        <label>التصنيف (الفلتر) *</label>
                        <select name="category_slug" class="form-control" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>عنوان العمل (يظهر عند تمرير الماوس)</label>
                        <input type="text" name="title" class="form-control" placeholder="اتركه فارغاً ليأخذ اسم التصنيف تلقائياً">
                    </div>
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>ترتيب الظهور الابتدائي</label>
                        <input type="number" name="sort_order" class="form-control" value="<?= $totalPhotos + 1 ?>">
                    </div>
                    <div class="form-group" style="display:flex; align-items:center; padding-top:26px;">
                        <label class="switch-row">
                            <input type="checkbox" name="is_active" value="1" checked>
                            <span>نشر وإظهار الصور مباشرة في الموقع</span>
                        </label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-ghost" onclick="closeModal('uploadModal')">إلغاء</button>
                <button type="submit" class="btn-gold" id="uploadSubmitBtn">
                    <i class="fa-solid fa-upload"></i> بدء رفع وحفظ الصور
                </button>
            </div>
        </form>
    </div>
</div>

<!-- نافذة تعديل صورة موجودة -->
<div class="modal-backdrop" id="editPhotoModal">
    <div class="modal-box">
        <div class="modal-header">
            <h3><i class="fa-regular fa-pen-to-square text-gold"></i> تعديل بيانات الصورة</h3>
            <button type="button" class="modal-close" onclick="closeModal('editPhotoModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <form id="editPhotoForm" onsubmit="submitEditPhoto(event)">
            <input type="hidden" name="id" id="edit_photo_id">
            <div class="modal-body">
                <div style="text-align:center; margin-bottom:16px;">
                    <img id="edit_photo_preview" src="" alt="" style="max-height:190px; border-radius:14px; border:1px solid var(--border-gold);">
                </div>

                <div class="form-grid-2">
                    <div class="form-group">
                        <label>التصنيف (الفلتر) *</label>
                        <select name="category_slug" id="edit_photo_cat" class="form-control" required>
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>ترتيب الظهور</label>
                        <input type="number" name="sort_order" id="edit_photo_order" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>العنوان التوضيحي على الصورة</label>
                    <input type="text" name="title" id="edit_photo_title" class="form-control" placeholder="مثال: غرفة نوم ماستر">
                </div>

                <div class="form-group">
                    <label>استبدال ملف الصورة (اختياري)</label>
                    <input type="file" name="replacement_image" id="edit_photo_file" accept="image/*" class="form-control">
                </div>

                <div class="form-group">
                    <label class="switch-row">
                        <input type="checkbox" name="is_active" id="edit_photo_active" value="1">
                        <span>معروضة في الموقع</span>
                    </label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-ghost" onclick="closeModal('editPhotoModal')">إلغاء</button>
                <button type="submit" class="btn-gold">
                    <i class="fa-solid fa-floppy-disk"></i> حفظ التعديلات
                </button>
            </div>
        </form>
    </div>
</div>

<!-- نافذة إدارة الفلاتر (التصنيفات) -->
<div class="modal-backdrop" id="categoriesModal">
    <div class="modal-box lg">
        <div class="modal-header">
            <h3><i class="fa-solid fa-tags text-gold"></i> إدارة فلاتر معرض الأعمال</h3>
            <button type="button" class="modal-close" onclick="closeModal('categoriesModal')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="modal-body">
            <form id="categoryForm" onsubmit="submitCategoryForm(event)" style="background:var(--surface-2); padding:16px; border-radius:16px; border:1px solid var(--border); margin-bottom:20px;">
                <input type="hidden" name="id" id="cat_id" value="0">
                <h4 id="catFormHeading" style="margin-bottom:12px; color:var(--gold); font-size:0.96rem;">+ إضافة فلتر جديد</h4>
                <div class="form-grid-3">
                    <div class="form-group" style="margin-bottom:10px;">
                        <label>اسم الفلتر بالعربية *</label>
                        <input type="text" name="name" id="cat_name" class="form-control sm" placeholder="مثال: مجالس عربية" required>
                    </div>
                    <div class="form-group" style="margin-bottom:10px;">
                        <label>الكود الإنجليزي (Slug)</label>
                        <input type="text" name="slug" id="cat_slug" class="form-control sm" dir="ltr" placeholder="مثال: majales">
                    </div>
                    <div class="form-group" style="margin-bottom:10px;">
                        <label>الترتيب</label>
                        <input type="number" name="sort_order" id="cat_order" class="form-control sm" value="<?= count($categories) + 1 ?>">
                    </div>
                </div>
                <div style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; margin-top:6px;">
                    <label class="switch-row">
                        <input type="checkbox" name="is_active" id="cat_active" value="1" checked>
                        <span style="font-size:0.86rem;">إظهار زر الفلتر في الموقع</span>
                    </label>
                    <div style="display:flex; gap:8px;">
                        <button type="button" class="btn-ghost btn-sm" id="catResetBtn" style="display:none;" onclick="resetCategoryForm()">إلغاء التعديل</button>
                        <button type="submit" class="btn-gold btn-sm">
                            <i class="fa-solid fa-check"></i> حفظ الفلتر
                        </button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="luxury-table" style="min-width:520px;">
                    <thead>
                        <tr>
                            <th>الترتيب</th>
                            <th>اسم الفلتر</th>
                            <th>الكود (Slug)</th>
                            <th>عدد الصور</th>
                            <th>الحالة</th>
                            <th>إجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($categories as $cat):
                            $catJson = htmlspecialchars(json_encode($cat, JSON_UNESCAPED_UNICODE), ENT_QUOTES, 'UTF-8');
                        ?>
                        <tr>
                            <td>#<?= (int)$cat['sort_order'] ?></td>
                            <td><strong><?= e($cat['name']) ?></strong></td>
                            <td dir="ltr"><span class="tag-chip"><?= e($cat['slug']) ?></span></td>
                            <td><?= (int)$cat['photos_count'] ?> صورة</td>
                            <td>
                                <?php if ((int)$cat['is_active'] === 1): ?>
                                    <span style="color:var(--green); font-weight:700; font-size:0.82rem;">نشط</span>
                                <?php else: ?>
                                    <span style="color:var(--muted); font-size:0.82rem;">مخفي</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <button type="button" class="icon-btn" title="تعديل"
                                            data-cat="<?= $catJson ?>"
                                            onclick="editCategoryRow(this)">
                                        <i class="fa-regular fa-pen-to-square"></i>
                                    </button>
                                    <button type="button" class="icon-btn danger" title="حذف"
                                            onclick="deleteCategoryRow(<?= (int)$cat['id'] ?>)">
                                        <i class="fa-regular fa-trash-can"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php
$extraScripts = <<<'HTML'
<script>
// فلترة وبحث فوري داخل المعرض
let currentGalleryCat = 'all';
const galleryCatFilters = document.getElementById('galleryCatFilters');
const gallerySearchInput = document.getElementById('gallerySearchInput');

function filterAdminGallery() {
    const cards = document.querySelectorAll('.g-admin-card');
    const empty = document.getElementById('galleryEmptyState');
    const q = gallerySearchInput.value.trim().toLowerCase();
    let visible = 0;

    cards.forEach(card => {
        const cat = card.dataset.cat;
        const active = card.dataset.active;
        const search = card.dataset.search || '';

        let matchCat = true;
        if (currentGalleryCat === '__hidden') {
            matchCat = (active === '0');
        } else if (currentGalleryCat !== 'all') {
            matchCat = (cat === currentGalleryCat);
        }

        const matchSearch = (q === '' || search.includes(q));
        const show = matchCat && matchSearch;
        card.style.display = show ? '' : 'none';
        if (show) visible++;
    });

    if (empty) empty.style.display = visible === 0 ? '' : 'none';
    updateBulkBar();
}

galleryCatFilters.querySelectorAll('.pill').forEach(btn => {
    btn.addEventListener('click', () => {
        galleryCatFilters.querySelectorAll('.pill').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentGalleryCat = btn.dataset.cat;
        document.getElementById('selectAllVisible').checked = false;
        filterAdminGallery();
    });
});
gallerySearchInput.addEventListener('input', filterAdminGallery);

// التحديد الجماعي للصور
const selectAllVisible = document.getElementById('selectAllVisible');
function getSelectedPhotoIds() {
    return Array.from(document.querySelectorAll('.photo-checkbox:checked')).map(cb => cb.value);
}

function updateBulkBar() {
    const ids = getSelectedPhotoIds();
    const bar = document.getElementById('bulkActionBar');
    document.getElementById('selectedCountBadge').textContent = ids.length;
    bar.style.display = ids.length > 0 ? 'flex' : 'none';
}

document.querySelectorAll('.photo-checkbox').forEach(cb => {
    cb.addEventListener('change', updateBulkBar);
});

selectAllVisible.addEventListener('change', () => {
    const checked = selectAllVisible.checked;
    document.querySelectorAll('.g-admin-card').forEach(card => {
        if (card.style.display !== 'none') {
            const cb = card.querySelector('.photo-checkbox');
            if (cb) cb.checked = checked;
        }
    });
    updateBulkBar();
});

// معاينة الصورة بالحجم الكامل
function previewAdminImage(src, title) {
    SwalGold.fire({
        title: title,
        imageUrl: src,
        imageAlt: title,
        showConfirmButton: false,
        showCloseButton: true,
        width: 'auto'
    });
}

// السحب والإفلات ومعاينة الصور قبل الرفع
const dropZone = document.getElementById('dropZone');
const filesInput = document.getElementById('galleryFilesInput');
const previewGrid = document.getElementById('uploadPreviewGrid');
const countInfo = document.getElementById('uploadCountInfo');

function renderSelectedPreviews(files) {
    previewGrid.innerHTML = '';
    if (!files || !files.length) {
        countInfo.style.display = 'none';
        return;
    }
    let totalMB = 0;
    Array.from(files).forEach(f => totalMB += f.size / (1024 * 1024));
    countInfo.style.display = 'block';
    countInfo.textContent = `تم اختيار ${files.length} صورة (الحجم الإجمالي: ${totalMB.toFixed(2)} MB)`;

    Array.from(files).slice(0, 24).forEach(file => {
        const reader = new FileReader();
        reader.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            previewGrid.appendChild(img);
        };
        reader.readAsDataURL(file);
    });
}

filesInput.addEventListener('change', () => renderSelectedPreviews(filesInput.files));

['dragenter', 'dragover'].forEach(ev => {
    dropZone.addEventListener(ev, e => {
        e.preventDefault();
        dropZone.classList.add('dragover');
    });
});
['dragleave', 'drop'].forEach(ev => {
    dropZone.addEventListener(ev, e => {
        e.preventDefault();
        dropZone.classList.remove('dragover');
    });
});
dropZone.addEventListener('drop', e => {
    if (e.dataTransfer.files && e.dataTransfer.files.length) {
        filesInput.files = e.dataTransfer.files;
        renderSelectedPreviews(filesInput.files);
    }
});

// إرسال نموذج رفع الصور
async function submitGalleryUpload(e) {
    e.preventDefault();
    if (!filesInput.files.length) {
        Toast.fire({ icon: 'warning', title: 'اختر صورة واحدة على الأقل أولاً' });
        return;
    }
    const btn = document.getElementById('uploadSubmitBtn');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> جاري رفع الصور...';

    try {
        const fd = new FormData(e.target);
        if (!fd.has('is_active')) fd.append('is_active', '0');
        const res = await apiRequest('upload_gallery', fd);
        closeModal('uploadModal');
        await SwalGold.fire({ icon: 'success', title: 'تم الرفع بنجاح!', text: res.message, timer: 1500, showConfirmButton: false });
        window.location.href = 'gallery.php';
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'تعذر الرفع', text: err.message });
        btn.disabled = false;
        btn.innerHTML = orig;
    }
}

// إظهار / إخفاء صورة فوري
async function toggleGalleryPhoto(id, checked) {
    try {
        const res = await apiRequest('toggle_gallery_item', { id, is_active: checked ? 1 : 0 });
        const card = document.getElementById(`g-card-${id}`);
        if (card) {
            card.classList.toggle('inactive', !checked);
            card.dataset.active = checked ? '1' : '0';
        }
        Toast.fire({ icon: 'success', title: res.message });
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
    }
}

// فتح نافذة تعديل الصورة
function openEditPhotoModal(btn) {
    const item = JSON.parse(btn.dataset.item);
    document.getElementById('edit_photo_id').value = item.id;
    document.getElementById('edit_photo_preview').src = '../' + item.image_path;
    document.getElementById('edit_photo_cat').value = item.category_slug;
    document.getElementById('edit_photo_order').value = item.sort_order;
    document.getElementById('edit_photo_title').value = item.title || '';
    document.getElementById('edit_photo_active').checked = parseInt(item.is_active, 10) === 1;
    document.getElementById('edit_photo_file').value = '';
    openModal('editPhotoModal');
}

document.getElementById('edit_photo_file').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => document.getElementById('edit_photo_preview').src = e.target.result;
        reader.readAsDataURL(this.files[0]);
    }
});

async function submitEditPhoto(e) {
    e.preventDefault();
    const fd = new FormData(e.target);
    if (!document.getElementById('edit_photo_active').checked) {
        fd.set('is_active', '0');
    }
    try {
        const res = await apiRequest('update_gallery_item', fd);
        closeModal('editPhotoModal');
        await SwalGold.fire({ icon: 'success', title: 'تم التحديث', text: res.message, timer: 1200, showConfirmButton: false });
        window.location.reload();
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
    }
}

// حذف صورة مفردة
function deleteSinglePhoto(id) {
    SwalGold.fire({
        icon: 'warning',
        title: 'حذف هذه الصورة؟',
        text: 'سيتم حذف الصورة من معرض الأعمال نهائياً.',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'نعم، احذفها'
    }).then(async (res) => {
        if (!res.isConfirmed) return;
        try {
            await apiRequest('delete_gallery_item', { id, delete_file: 1 });
            const card = document.getElementById(`g-card-${id}`);
            if (card) card.remove();
            filterAdminGallery();
            Toast.fire({ icon: 'success', title: 'تم حذف الصورة' });
        } catch (err) {
            SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
        }
    });
}

// العمليات الجماعية (نقل التصنيف أو الحذف الجماعي)
async function applyBulkCategory() {
    const ids = getSelectedPhotoIds();
    const cat = document.getElementById('bulkCategorySelect').value;
    if (!ids.length || !cat) {
        Toast.fire({ icon: 'info', title: 'اختر التصنيف الجديد أولاً' });
        return;
    }
    try {
        const res = await apiRequest('bulk_category_gallery', { ids, category_slug: cat });
        await SwalGold.fire({ icon: 'success', title: 'تم النقل', text: res.message, timer: 1300, showConfirmButton: false });
        window.location.reload();
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
    }
}

function applyBulkDelete() {
    const ids = getSelectedPhotoIds();
    if (!ids.length) return;
    SwalGold.fire({
        icon: 'warning',
        title: `حذف ${ids.length} صورة محددة؟`,
        text: 'لا يمكن التراجع عن هذا الإجراء بعد التأكيد.',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'نعم، احذف المحدد'
    }).then(async (res) => {
        if (!res.isConfirmed) return;
        try {
            const out = await apiRequest('bulk_delete_gallery', { ids, delete_file: 1 });
            await SwalGold.fire({ icon: 'success', title: 'تم الحذف', text: out.message, timer: 1300, showConfirmButton: false });
            window.location.reload();
        } catch (err) {
            SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
        }
    });
}

// إدارة الفلاتر (التصنيفات)
function editCategoryRow(btn) {
    const cat = JSON.parse(btn.dataset.cat);
    document.getElementById('catFormHeading').textContent = 'تعديل الفلتر: ' + cat.name;
    document.getElementById('cat_id').value = cat.id;
    document.getElementById('cat_name').value = cat.name;
    document.getElementById('cat_slug').value = cat.slug;
    document.getElementById('cat_order').value = cat.sort_order;
    document.getElementById('cat_active').checked = parseInt(cat.is_active, 10) === 1;
    document.getElementById('catResetBtn').style.display = '';
}

function resetCategoryForm() {
    document.getElementById('catFormHeading').textContent = '+ إضافة فلتر جديد';
    document.getElementById('cat_id').value = '0';
    document.getElementById('cat_name').value = '';
    document.getElementById('cat_slug').value = '';
    document.getElementById('cat_active').checked = true;
    document.getElementById('catResetBtn').style.display = 'none';
}

async function submitCategoryForm(e) {
    e.preventDefault();
    const fd = new FormData(e.target);
    if (!document.getElementById('cat_active').checked) {
        fd.set('is_active', '0');
    }
    try {
        const res = await apiRequest('save_gallery_category', fd);
        await SwalGold.fire({ icon: 'success', title: 'تم الحفظ', text: res.message, timer: 1200, showConfirmButton: false });
        window.location.href = 'gallery.php';
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'تنبيه', text: err.message });
    }
}

function deleteCategoryRow(id) {
    SwalGold.fire({
        icon: 'warning',
        title: 'حذف هذا الفلتر؟',
        text: 'يمكن حذف الفلتر فقط إذا كان فارغاً من الصور.',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'حذف الفلتر'
    }).then(async (res) => {
        if (!res.isConfirmed) return;
        try {
            const out = await apiRequest('delete_gallery_category', { id });
            await SwalGold.fire({ icon: 'success', title: 'تم الحذف', text: out.message, timer: 1200, showConfirmButton: false });
            window.location.reload();
        } catch (err) {
            SwalGold.fire({ icon: 'error', title: 'تعذر الحذف', text: err.message });
        }
    });
}
</script>
HTML;

if ($autoOpenUpload) {
    $extraScripts .= "<script>document.addEventListener('DOMContentLoaded', () => openModal('uploadModal'));</script>";
}

require_once __DIR__ . '/includes/footer.php';
?>