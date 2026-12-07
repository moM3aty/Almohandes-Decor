<?php
// admin/settings.php
$pageTitle    = 'إعدادات الموقع وحساب المدير';
$pageSubtitle = 'تحكم في الهيرو، نبذة من أنا، عضوية الهيئة، أرقام التواصل والسوشيال، وبيانات الدخول';
require_once __DIR__ . '/includes/header.php';

$adminStmt = $pdo->prepare("SELECT id, username, full_name, email, last_login FROM admins WHERE id = ? LIMIT 1");
$adminStmt->execute([$_SESSION['admin_id']]);
$currentAdmin = $adminStmt->fetch();
?>

<div class="tabs-bar anim-up" id="settingsTabsBar">
    <button type="button" class="tab-btn active" data-tab="hero" onclick="switchSettingsTab('hero')">
        <i class="fa-solid fa-sparkles"></i> <span>الواجهة العلوية والشريط المتحرك</span>
    </button>
    <button type="button" class="tab-btn" data-tab="about" onclick="switchSettingsTab('about')">
        <i class="fa-solid fa-id-card"></i> <span>من أنا وعضوية المهندسين</span>
    </button>
    <button type="button" class="tab-btn" data-tab="contact" onclick="switchSettingsTab('contact')">
        <i class="fa-brands fa-whatsapp"></i> <span>التواصل والسوشيال ميديا</span>
    </button>
    <button type="button" class="tab-btn" data-tab="seo" onclick="switchSettingsTab('seo')">
        <i class="fa-solid fa-globe"></i> <span>الهوية والـ SEO والفوتر</span>
    </button>
    <button type="button" class="tab-btn" data-tab="account" onclick="switchSettingsTab('account')">
        <i class="fa-solid fa-shield-halved"></i> <span>حساب المدير والأمان</span>
    </button>
</div>

<!-- 1. تبويب الهيرو والشريط المتحرك -->
<div class="tab-pane active" id="set-pane-hero">
    <form class="panel-card" onsubmit="submitSettingsGroup(event)">
        <div class="panel-head">
            <div>
                <h2><i class="fa-solid fa-star text-gold"></i> إعدادات قسم الاستقبال (Hero Section)</h2>
                <p>النصوص الرئيسية والكتابة التلقائية المتحركة وشريط الخدمات الذهبي</p>
            </div>
            <button type="submit" class="btn-gold btn-sm"><i class="fa-solid fa-floppy-disk"></i> حفظ التغييرات</button>
        </div>

        <div class="form-group">
            <label>الشارة العلوية (Tag)</label>
            <input type="text" name="settings[hero_tag]" class="form-control" value="<?= e(s($adminSettings, 'hero_tag')) ?>">
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>العنوان الرئيسي (قبل الكلمة الذهبية)</label>
                <input type="text" name="settings[hero_title_before]" class="form-control" value="<?= e(s($adminSettings, 'hero_title_before')) ?>">
            </div>
            <div class="form-group">
                <label>الكلمة المميزة باللون الذهبي المتحرك</label>
                <input type="text" name="settings[hero_title_gold]" class="form-control" value="<?= e(s($adminSettings, 'hero_title_gold')) ?>">
            </div>
        </div>

        <div class="form-group">
            <label>الجمل المتبدلة بتأثير الآلة الكاتبة (افصل بين كل جملة وأخرى بعلامة <code>|</code>)</label>
            <input type="text" name="settings[hero_typed_words]" class="form-control" value="<?= e(s($adminSettings, 'hero_typed_words')) ?>">
            <small class="form-hint">مثال: أثاث بتصميم يشبهك|ديكور يعكس شخصيتك|تفاصيل تصنع الفرق</small>
        </div>

        <div class="form-group">
            <label>الفقرة التوضيحية أسفل العنوان</label>
            <textarea name="settings[hero_sub]" class="form-control" rows="3"><?= e(s($adminSettings, 'hero_sub')) ?></textarea>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>نص الزر الأول (الذهبي)</label>
                <input type="text" name="settings[hero_btn1_text]" class="form-control" value="<?= e(s($adminSettings, 'hero_btn1_text')) ?>">
            </div>
            <div class="form-group">
                <label>نص الزر الثاني (الشفاف)</label>
                <input type="text" name="settings[hero_btn2_text]" class="form-control" value="<?= e(s($adminSettings, 'hero_btn2_text')) ?>">
            </div>
        </div>

        <div class="form-group">
            <label>عناصر الشريط الذهبي المتحرك Marquee (افصل بين الكلمات بعلامة <code>|</code>)</label>
            <textarea name="settings[marquee_items]" class="form-control" rows="2"><?= e(s($adminSettings, 'marquee_items')) ?></textarea>
        </div>
    </form>
</div>

<!-- 2. تبويب من أنا وعضوية الهيئة والشريط التحفيزي -->
<div class="tab-pane" id="set-pane-about">
    <form class="panel-card" onsubmit="submitSettingsGroup(event)">
        <div class="panel-head">
            <div>
                <h2><i class="fa-solid fa-user-tie text-gold"></i> قسم "من أنا" وعضوية الهيئة السعودية للمهندسين</h2>
                <p>السيرة التعريفية للمهندس وبيانات الاعتماد المهني</p>
            </div>
            <button type="submit" class="btn-gold btn-sm"><i class="fa-solid fa-floppy-disk"></i> حفظ التغييرات</button>
        </div>

        <div class="form-group">
            <label>عنوان قسم "من أنا"</label>
            <input type="text" name="settings[about_title]" class="form-control" value="<?= e(s($adminSettings, 'about_title')) ?>">
        </div>
        <div class="form-group">
            <label>الفقرة الأولى</label>
            <textarea name="settings[about_p1]" class="form-control" rows="2"><?= e($adminSettings['about_p1'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label>الفقرة الثانية</label>
            <textarea name="settings[about_p2]" class="form-control" rows="2"><?= e($adminSettings['about_p2'] ?? '') ?></textarea>
        </div>
        <div class="form-group">
            <label>الفقرة الثالثة</label>
            <textarea name="settings[about_p3]" class="form-control" rows="2"><?= e($adminSettings['about_p3'] ?? '') ?></textarea>
        </div>

        <hr style="border:0; border-top:1px solid var(--border); margin: 22px 0;">

        <div class="form-group">
            <input type="hidden" name="settings[member_show]" value="0">
            <label class="switch-row">
                <input type="checkbox" name="settings[member_show]" value="1" <?= s($adminSettings, 'member_show', '1') === '1' ? 'checked' : '' ?>>
                <span>إظهار بطاقة عضوية الهيئة السعودية للمهندسين في الصفحة الرئيسية</span>
            </label>
        </div>

        <div class="form-group">
            <label>اختيار أيقونة الختم / الشارة</label>
            <div class="js-icon-selector"
                 data-name="settings[member_icon]"
                 data-value="<?= e(s($adminSettings, 'member_icon', '🏅')) ?>"
                 data-cat="awards"></div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>عنوان العضوية</label>
                <input type="text" name="settings[member_title]" class="form-control" value="<?= e(s($adminSettings, 'member_title')) ?>">
            </div>
            <div class="form-group">
                <label>رقم العضوية</label>
                <input type="text" name="settings[member_number]" class="form-control" dir="ltr" value="<?= e(s($adminSettings, 'member_number')) ?>">
            </div>
        </div>

        <hr style="border:0; border-top:1px solid var(--border); margin: 22px 0;">

        <h3 style="font-size:1rem; color:var(--gold); margin-bottom:14px;">الشريط الدعائي الأوسط (CTA Band)</h3>
        <div class="form-grid-3">
            <div class="form-group">
                <label>العنوان</label>
                <input type="text" name="settings[cta_band_title]" class="form-control" value="<?= e(s($adminSettings, 'cta_band_title')) ?>">
            </div>
            <div class="form-group">
                <label>النص الفرعي</label>
                <input type="text" name="settings[cta_band_sub]" class="form-control" value="<?= e(s($adminSettings, 'cta_band_sub')) ?>">
            </div>
            <div class="form-group">
                <label>نص الزر</label>
                <input type="text" name="settings[cta_band_btn]" class="form-control" value="<?= e(s($adminSettings, 'cta_band_btn')) ?>">
            </div>
        </div>
    </form>
</div>

<!-- 3. تبويب التواصل والسوشيال ميديا -->
<div class="tab-pane" id="set-pane-contact">
    <form class="panel-card" onsubmit="submitSettingsGroup(event)">
        <div class="panel-head">
            <div>
                <h2><i class="fa-brands fa-whatsapp text-gold"></i> أرقام الاتصال والواتساب وحسابات السوشيال ميديا</h2>
                <p>تُطبّق تلقائياً على نموذج الواتساب والأزرار العائمة وروابط التواصل</p>
            </div>
            <button type="submit" class="btn-gold btn-sm"><i class="fa-solid fa-floppy-disk"></i> حفظ التغييرات</button>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>عنوان قسم التواصل</label>
                <input type="text" name="settings[contact_title]" class="form-control" value="<?= e(s($adminSettings, 'contact_title')) ?>">
            </div>
            <div class="form-group">
                <label>النص الترحيبي لقسم التواصل</label>
                <input type="text" name="settings[contact_lead]" class="form-control" value="<?= e(s($adminSettings, 'contact_lead')) ?>">
            </div>
        </div>

        <div class="form-grid-3">
            <div class="form-group">
                <label>رقم الهاتف المعروض للزوار</label>
                <input type="text" name="settings[phone_display]" class="form-control" dir="ltr" value="<?= e(s($adminSettings, 'phone_display')) ?>">
            </div>
            <div class="form-group">
                <label>رقم الاتصال الدولي (مع +)</label>
                <input type="text" name="settings[phone_intl]" class="form-control" dir="ltr" value="<?= e(s($adminSettings, 'phone_intl')) ?>">
            </div>
            <div class="form-group">
                <label>رقم الواتساب الدولي (بدون + أو 00)</label>
                <input type="text" name="settings[whatsapp_number]" class="form-control" dir="ltr" value="<?= e(s($adminSettings, 'whatsapp_number')) ?>">
                <small class="form-hint">مثال للسعودية: 966509268142</small>
            </div>
        </div>

        <div class="form-group">
            <label>خيارات القائمة المنسدلة في نموذج الطلب (افصل بينها بعلامة <code>|</code>)</label>
            <input type="text" name="settings[contact_options]" class="form-control" value="<?= e(s($adminSettings, 'contact_options')) ?>">
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>📸 رابط إنستغرام (اتركه فارغاً لإخفاء الزر)</label>
                <input type="url" name="settings[instagram_url]" class="form-control" dir="ltr" value="<?= e($adminSettings['instagram_url'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>🎵 رابط تيك توك</label>
                <input type="url" name="settings[tiktok_url]" class="form-control" dir="ltr" value="<?= e($adminSettings['tiktok_url'] ?? '') ?>">
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>👻 رابط سناب شات</label>
                <input type="url" name="settings[snapchat_url]" class="form-control" dir="ltr" value="<?= e($adminSettings['snapchat_url'] ?? '') ?>">
            </div>
            <div class="form-group">
                <label>🌐 رابط الموقع على خرائط Google</label>
                <input type="url" name="settings[map_url]" class="form-control" dir="ltr" value="<?= e($adminSettings['map_url'] ?? '') ?>">
            </div>
        </div>
    </form>
</div>

<!-- 4. تبويب الهوية والـ SEO والفوتر -->
<div class="tab-pane" id="set-pane-seo">
    <form class="panel-card" onsubmit="submitSettingsGroup(event)">
        <div class="panel-head">
            <div>
                <h2><i class="fa-solid fa-magnifying-glass-chart text-gold"></i> الهوية ومحركات البحث (SEO) والفوتر</h2>
                <p>اسم الموقع في الشريط العلوي وظهوره في نتائج بحث جوجل</p>
            </div>
            <button type="submit" class="btn-gold btn-sm"><i class="fa-solid fa-floppy-disk"></i> حفظ التغييرات</button>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>الاسم في الشريط العلوي (Navbar Brand)</label>
                <input type="text" name="settings[nav_brand]" class="form-control" value="<?= e(s($adminSettings, 'nav_brand')) ?>">
            </div>
            <div class="form-group">
                <label>عنوان تبويب المتصفح وجوجل (Page Title)</label>
                <input type="text" name="settings[page_title]" class="form-control" value="<?= e(s($adminSettings, 'page_title')) ?>">
            </div>
        </div>

        <div class="form-group">
            <label>وصف الموقع لمحركات البحث (Meta Description)</label>
            <textarea name="settings[meta_desc]" class="form-control" rows="2"><?= e(s($adminSettings, 'meta_desc')) ?></textarea>
        </div>

        <div class="form-group">
            <label>نص حقوق الملكية في الفوتر</label>
            <input type="text" name="settings[footer_copy]" class="form-control" value="<?= e(s($adminSettings, 'footer_copy')) ?>">
        </div>

        
    </form>
</div>

<!-- 5. تبويب حساب المدير والأمان -->
<div class="tab-pane" id="set-pane-account">
    <form class="panel-card" onsubmit="submitAdminProfile(event)" style="max-width: 720px;">
        <div class="panel-head">
            <div>
                <h2><i class="fa-solid fa-user-lock text-gold"></i> بيانات الدخول وأمان لوحة التحكم</h2>
                <p>تحديث اسم المستخدم أو تعيين كلمة مرور جديدة مشفرة</p>
            </div>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>الاسم الكامل للمدير *</label>
                <input type="text" name="full_name" class="form-control" value="<?= e($currentAdmin['full_name'] ?? '') ?>" required>
            </div>
            <div class="form-group">
                <label>اسم المستخدم لتسجيل الدخول *</label>
                <input type="text" name="username" class="form-control" dir="ltr" value="<?= e($currentAdmin['username'] ?? '') ?>" required>
            </div>
        </div>

        <div class="form-group">
            <label>البريد الإلكتروني</label>
            <input type="email" name="email" class="form-control" dir="ltr" value="<?= e($currentAdmin['email'] ?? '') ?>">
        </div>

        <hr style="border:0; border-top:1px solid var(--border); margin: 20px 0;">

        <div class="form-group">
            <label>كلمة المرور الحالية (مطلوبة لتأكيد أي تعديل) *</label>
            <input type="password" name="current_password" class="form-control" placeholder="أدخل كلمة المرور الحالية" required>
        </div>

        <div class="form-grid-2">
            <div class="form-group">
                <label>كلمة المرور الجديدة (اتركها فارغة إذا لا تريد تغييرها)</label>
                <input type="password" name="new_password" class="form-control" placeholder="6 أحرف أو أكثر">
            </div>
            <div class="form-group">
                <label>تأكيد كلمة المرور الجديدة</label>
                <input type="password" name="confirm_password" class="form-control" placeholder="أعد كتابة كلمة المرور الجديدة">
            </div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-top:12px;">
            <small class="text-muted">آخر تسجيل دخول: <span dir="ltr"><?= e($currentAdmin['last_login'] ?: 'الجلسة الحالية') ?></span></small>
            <button type="submit" class="btn-gold">
                <i class="fa-solid fa-shield-check"></i> تحديث بيانات الحساب
            </button>
        </div>
    </form>
</div>

<?php
$extraScripts = <<<'HTML'
<script>
function switchSettingsTab(key) {
    document.querySelectorAll('#settingsTabsBar .tab-btn').forEach(b => {
        b.classList.toggle('active', b.dataset.tab === key);
    });
    document.querySelectorAll('.tab-pane').forEach(p => {
        p.classList.toggle('active', p.id === `set-pane-${key}`);
    });
}

async function submitSettingsGroup(e) {
    e.preventDefault();
    const form = e.target;
    const btn = form.querySelector('button[type="submit"]');
    const orig = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> جاري الحفظ...';

    try {
        const fd = new FormData(form);
        const res = await apiRequest('save_settings', fd);
        Toast.fire({ icon: 'success', title: res.message });
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
    } finally {
        btn.disabled = false;
        btn.innerHTML = orig;
    }
}

async function submitAdminProfile(e) {
    e.preventDefault();
    const form = e.target;
    const fd = new FormData(form);
    try {
        const res = await apiRequest('update_admin_profile', fd);
        form.querySelector('input[name="current_password"]').value = '';
        form.querySelector('input[name="new_password"]').value = '';
        form.querySelector('input[name="confirm_password"]').value = '';
        await SwalGold.fire({
            icon: 'success',
            title: 'تم التحديث بنجاح',
            text: res.message,
            confirmButtonText: 'ممتاز'
        });
        window.location.reload();
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'تنبيه أمني', text: err.message });
    }
}
</script>
HTML;

require_once __DIR__ . '/includes/footer.php';
?>