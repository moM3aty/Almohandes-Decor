<?php
// index.php
require_once __DIR__ . '/config.php';

// تسجيل زيارة جديدة للموقع (مرة واحدة لكل جلسة تصفح)
if (empty($_SESSION['site_visited'])) {
    $_SESSION['site_visited'] = true;
    try {
        $pdo->exec("UPDATE settings SET setting_value = CAST(setting_value AS UNSIGNED) + 1 WHERE setting_key = 'site_views'");
    } catch (Throwable $e) {}
}

// جلب الإعدادات وكافة الأقسام النشطة مرتبة
$settings     = get_all_settings($pdo);
$stats        = $pdo->query("SELECT * FROM stats WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$services     = $pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$decorStyles  = $pdo->query("SELECT * FROM decor_styles WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$materials    = $pdo->query("SELECT * FROM materials WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$processSteps = $pdo->query("SELECT * FROM process_steps WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$whyUs        = $pdo->query("SELECT * FROM why_us WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$galleryCats  = $pdo->query("SELECT * FROM gallery_categories WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$galleryItems = $pdo->query("SELECT image_path AS src, category_slug AS cat, title FROM gallery WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$packages     = $pdo->query("SELECT * FROM packages WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$testimonials = $pdo->query("SELECT * FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();
$faqs         = $pdo->query("SELECT * FROM faqs WHERE is_active = 1 ORDER BY sort_order ASC, id ASC")->fetchAll();

// تجهيز مصفوفات الشريط المتحرك والكلمات المتحركة وخيارات التواصل
$marqueeRaw   = s($settings, 'marquee_items', 'ستاير ويفى وكهربائيه|كنب|مجالس عربية|مجالس أرضية|ستاير ويفى وكهربائيه رول|ستاير ويفى وكهربائيه مخمل|تنجيد|ديكور داخلي');
$marqueeItems = array_values(array_filter(array_map('trim', explode('|', $marqueeRaw))));

$typedRaw     = s($settings, 'hero_typed_words', 'أثاث بتصميم يشبهك|ديكور يعكس شخصيتك|تفاصيل تصنع الفرق|راحة وجمال في كل ركن');
$typedWords   = array_values(array_filter(array_map('trim', explode('|', $typedRaw))));

$contactRaw   = s($settings, 'contact_options', 'غرفة نوم|مطبخ|ريسبشن|شقة كاملة|مكتب / محل|أخرى');
$contactOpts  = array_values(array_filter(array_map('trim', explode('|', $contactRaw))));

$catSlugs     = array_map(fn($c) => $c['slug'], $galleryCats);
$waNumber     = preg_replace('/[^0-9]/', '', s($settings, 'whatsapp_number', '966509268142'));
$phoneIntl    = s($settings, 'phone_intl', '+966509268142');
$phoneDisplay = s($settings, 'phone_display', '0509268142');

$jsConfig = [
    'photos' => $galleryItems,
    'cats'   => $catSlugs ?: ['bed', 'kit', 'liv', 'off'],
    'words'  => $typedWords ?: ['أثاث بتصميم يشبهك'],
    'wa'     => $waNumber,
];
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e(s($settings, 'page_title', 'المهندس محمود هاشم رشوان | تصميم أثاث وديكور داخلي')) ?></title>
    <meta name="description" content="<?= e(s($settings, 'meta_desc', 'تصميم وتنفيذ الأثاث والديكور الداخلي للشقق والفيلات والمحلات والمكاتب.')) ?>">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;500;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div id="bar"></div>
    <nav>
        <b><?= e(s($settings, 'nav_brand', 'المهندس للأثاث والديكور')) ?></b>
        <button id="burger" aria-label="القائمة" aria-expanded="false"><span></span><span></span><span></span></button>
        <div class="menu" id="menu">
            <a href="#about">من أنا</a>
            <a href="#services">خدماتي</a>
            <a href="#styles">الأنماط</a><a href="#process">خطوات العمل</a>
            <a href="#gallery">أعمالي</a>
            <a href="#packages">الباقات</a><a href="#faq">أسئلة</a>
            <a href="#contact" class="navbtn">تواصل</a>
        </div>
    </nav>
    <header class="hero">
        <div class="blob b1"></div>
        <div class="blob b2"></div>
        <div class="grain"></div>
        <div class="hero-in">
            <span class="tag"><?= e(s($settings, 'hero_tag', 'مهندس ديكور وأثاث | ستاير ويفى وكهربائيه • كنب • مجالس')) ?></span>
            <h1><?= e(s($settings, 'hero_title_before', 'نحوّل مساحتك إلى')) ?> <span class="gold"><?= e(s($settings, 'hero_title_gold', 'تحفة فنية')) ?></span></h1>
            <p id="typed"></p>
            <p class="sub"><?= e(s($settings, 'hero_sub')) ?></p>

            <div class="cta"><a class="btn fill" href="#contact"><?= e(s($settings, 'hero_btn1_text', 'احجز استشارتك')) ?></a><a class="btn" href="#gallery"><?= e(s($settings, 'hero_btn2_text', 'شاهد أعمالنا')) ?></a></div>
        </div>
        <a href="#about" class="scroll"><span></span></a>
    </header>

    <?php if (!empty($marqueeItems)): ?>
    <div class="marquee">
        <div>
            <?php for ($r = 0; $r < 2; $r++): ?>
                <?php foreach ($marqueeItems as $mItem): ?>
                    <span><?= e($mItem) ?></span>
                <?php endforeach; ?>
            <?php endfor; ?>
        </div>
    </div>
    <?php endif; ?>

    <section id="about">
        <div class="split">
            <div class="reveal">
                <h2 class="left"><?= e(s($settings, 'about_title', 'من أنا')) ?></h2>
                <?php if (s($settings, 'about_p1') !== ''): ?>
                    <p><?= e(s($settings, 'about_p1')) ?></p>
                <?php endif; ?>
                <?php if (s($settings, 'about_p2') !== ''): ?>
                    <p><?= e(s($settings, 'about_p2')) ?></p>
                <?php endif; ?>
                <?php if (s($settings, 'about_p3') !== ''): ?>
                    <p><?= e(s($settings, 'about_p3')) ?></p>
                <?php endif; ?>
            </div>
            <div class="about-box reveal">
                <?php foreach ($stats as $st): ?>
                    <div class="stat"><b data-n="<?= (int)$st['number_val'] ?>">0</b><small><?= e($st['label']) ?></small></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <?php if (s($settings, 'member_show', '1') === '1'): ?>
    <section class="member">
        <div class="member-box reveal">
            <div class="seal"><?= e(s($settings, 'member_icon', '🏅')) ?></div>
            <div>
                <h3><?= e(s($settings, 'member_title', 'عضو الهيئة السعودية للمهندسين')) ?></h3>
                <p><?= e(s($settings, 'member_label', 'رقم العضوية:')) ?> <b><?= e(s($settings, 'member_number', '93,0037')) ?></b></p>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section id="services" class="alt">
        <h2 class="reveal"><?= e(s($settings, 'services_title', 'خدماتنا')) ?></h2>
        <p class="lead reveal"><?= e(s($settings, 'services_lead', 'كل ما تحتاجه لمكان متكامل، تحت إشراف مهندس واحد.')) ?></p>
        <div class="grid">
            <?php foreach ($services as $srv): ?>
            <div class="card reveal<?= (int)$srv['is_main'] === 1 ? ' main' : '' ?>"><i><?= e($srv['icon']) ?></i>
                <h3><?= e($srv['title']) ?></h3>
                <p><?= e($srv['description']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="styles">
        <h2 class="reveal"><?= e(s($settings, 'styles_title', 'أنماط الديكور')) ?></h2>
        <p class="lead reveal"><?= e(s($settings, 'styles_lead', 'اختار الستايل اللي يشبهك، ولو مش متأكد هنساعدك تحدده.')) ?></p>
        <div class="styles">
            <?php foreach ($decorStyles as $sty): ?>
            <div class="sty reveal <?= e($sty['style_class']) ?>">
                <h3><?= e($sty['title']) ?></h3>
                <p><?= e($sty['description']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="materials" class="alt">
        <h2 class="reveal"><?= e(s($settings, 'materials_title', 'الخامات اللي بنشتغل بيها')) ?></h2>
        <p class="lead reveal"><?= e(s($settings, 'materials_lead', 'نختار الخامة المناسبة لاستخدامك وميزانيتك، ونوضح لك الفرق بصراحة.')) ?></p>
        <div class="grid small">
            <?php foreach ($materials as $mat): ?>
            <div class="why reveal"><b><?= e($mat['icon']) ?></b>
                <div>
                    <h4><?= e($mat['title']) ?></h4>
                    <p><?= e($mat['description']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="process">
        <h2 class="reveal"><?= e(s($settings, 'process_title', 'إزاي بنشتغل؟')) ?></h2>
        <p class="lead reveal"><?= e(s($settings, 'process_lead', 'خطوات واضحة من أول تواصل لحد التسليم.')) ?></p>
        <div class="steps">
            <?php foreach ($processSteps as $step): ?>
            <div class="step reveal"><em><?= e($step['step_num']) ?></em>
                <h3><?= e($step['title']) ?></h3>
                <p><?= e($step['description']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="cta-band">
        <div class="reveal">
            <h2><?= e(s($settings, 'cta_band_title', 'عندك فكرة؟ خلينا نحولها لواقع')) ?></h2>
            <p><?= e(s($settings, 'cta_band_sub', 'ابعت مقاسات مكانك أو صورة له، وهنرجعلك بتصور مبدئي.')) ?></p><a class="btn fill" href="#contact"><?= e(s($settings, 'cta_band_btn', 'ابدأ الآن')) ?></a>
        </div>
    </section>

    <section class="alt">
        <h2 class="reveal"><?= e(s($settings, 'why_title', 'ليه تختارنا؟')) ?></h2>
        <div class="grid small">
            <?php foreach ($whyUs as $w): ?>
            <div class="why reveal"><b><?= e($w['icon']) ?></b>
                <div>
                    <h4><?= e($w['title']) ?></h4>
                    <p><?= e($w['description']) ?></p>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="gallery">
        <h2 class="reveal"><?= e(s($settings, 'gallery_title', 'معرض الأعمال')) ?></h2>
        <p class="lead reveal"><?= e(s($settings, 'gallery_lead', 'نماذج من مشاريعنا. اضغط على أي صورة لعرضها بالحجم الكامل.')) ?></p>
        <div class="filters reveal">
            <button class="on" data-f="all">الكل</button>
            <?php foreach ($galleryCats as $cat): ?>
                <button data-f="<?= e($cat['slug']) ?>"><?= e($cat['name']) ?></button>
            <?php endforeach; ?>
        </div>
        <div class="gallery" id="g"></div>
    </section>

    <section id="packages">
        <h2 class="reveal"><?= e(s($settings, 'packages_title', 'باقات الخدمة')) ?></h2>
        <p class="lead reveal"><?= e(s($settings, 'packages_lead', 'الأسعار حسب المساحة والخامات، تواصل معنا لعرض سعر دقيق.')) ?></p>
        <div class="grid">
            <?php foreach ($packages as $pkg):
                $isHot = (int)$pkg['is_hot'] === 1;
                $pkgFeatures = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string)$pkg['features']))));
            ?>
            <div class="pkg<?= $isHot ? ' hot' : '' ?> reveal">
                <?php if ($isHot && trim((string)$pkg['badge_text']) !== ''): ?>
                    <span class="badge"><?= e($pkg['badge_text']) ?></span>
                <?php endif; ?>
                <h3><?= e($pkg['title']) ?></h3>
                <ul>
                    <?php foreach ($pkgFeatures as $feat): ?>
                        <li><?= e($feat) ?></li>
                    <?php endforeach; ?>
                </ul><a class="btn<?= $isHot ? ' fill' : '' ?>" href="#contact"><?= e($pkg['btn_text'] ?: 'اطلب العرض') ?></a>
            </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section class="alt">
        <h2 class="reveal"><?= e(s($settings, 'testimonials_title', 'آراء عملائنا')) ?></h2>
        <div class="grid">
            <?php foreach ($testimonials as $qt): ?>
            <div class="quote reveal">
                <p>"<?= e(trim($qt['quote_text'], '"«»')) ?>"</p><b><?= e($qt['client_name']) ?></b>
            </div>
            <?php endforeach; ?>
        </div>
        <?php if (trim((string)($settings['testimonials_note'] ?? '')) !== ''): ?>
            <p class="note"><?= e($settings['testimonials_note']) ?></p>
        <?php endif; ?>
    </section>

    <section id="faq">
        <h2 class="reveal"><?= e(s($settings, 'faq_title', 'أسئلة شائعة')) ?></h2>
        <div class="faq">
            <?php foreach ($faqs as $fq): ?>
            <details class="reveal">
                <summary><?= e($fq['question']) ?></summary>
                <p><?= e($fq['answer']) ?></p>
            </details>
            <?php endforeach; ?>
        </div>
    </section>

    <section id="contact" class="contact">
        <h2 class="reveal"><?= e(s($settings, 'contact_title', 'ابدأ مشروعك الآن')) ?></h2>
        <p class="lead reveal"><?= e(s($settings, 'contact_lead', 'ابعت لي تفاصيل مشروعك وهرد عليك في أقرب وقت.')) ?></p>
        <form id="form" class="reveal">
            <input id="nm" placeholder="الاسم" required>
            <input id="ph" placeholder="رقم الهاتف" required>
            <select id="tp">
                <?php foreach ($contactOpts as $opt): ?>
                    <option><?= e($opt) ?></option>
                <?php endforeach; ?>
            </select>
            <textarea id="ms" rows="4" placeholder="اكتب تفاصيل طلبك"></textarea>
            <button class="btn fill" type="submit">أرسل عبر واتساب</button>
        </form>
        <div class="contact-info reveal">
            <a class="call" href="tel:<?= e($phoneIntl) ?>">📞 <?= e($phoneDisplay) ?></a>
            <a class="wa" href="https://wa.me/<?= e($waNumber) ?>" target="_blank" rel="noopener">💬 واتساب</a>
        </div>
        <div class="links reveal">
            <?php if (s($settings, 'instagram_url') !== ''): ?>
                <a class="ig" href="<?= e(s($settings, 'instagram_url')) ?>" target="_blank" rel="noopener">📸 إنستغرام</a>
            <?php endif; ?>
            <?php if (s($settings, 'tiktok_url') !== ''): ?>
                <a class="tt" href="<?= e(s($settings, 'tiktok_url')) ?>" target="_blank" rel="noopener">🎵 تيك توك</a>
            <?php endif; ?>
            <?php if (s($settings, 'snapchat_url') !== ''): ?>
                <a class="sc" href="<?= e(s($settings, 'snapchat_url')) ?>" target="_blank" rel="noopener">👻 سناب شات</a>
            <?php endif; ?>
            <?php if (s($settings, 'map_url') !== ''): ?>
                <a class="web" href="<?= e(s($settings, 'map_url')) ?>" target="_blank" rel="noopener">🌐 الموقع</a>
            <?php endif; ?>
        </div>
    </section>

    <footer><?= e(s($settings, 'footer_copy', '© جميع الحقوق محفوظة - المهندس محمود هاشم رشوان')) ?>
        <p class="designer-credit">
            تصميم وتنفيذ
            <a href="<?= e(s($settings, 'designer_url', 'https://www.facebook.com/share/199H6ZiBeM/')) ?>" target="_blank" style="text-decoration: none;">
                <span class="gmt-text" style="color: var(--gold); font-weight: bold;"><?= e(s($settings, 'designer_name', 'GMT Web')) ?></span>
            </a>
        </p>
    </footer>
    <div id="lb"><span id="x">✕</span><img id="lbi" alt=""></div>
    <script>
        window.SITE_CONFIG = <?= json_encode($jsConfig, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
    </script>
    <script src="script.js"></script>
    <div class="float">
        <a href="tel:<?= e($phoneIntl) ?>" class="f-call" aria-label="اتصال">📞</a>
        <a href="https://wa.me/<?= e($waNumber) ?>" target="_blank" rel="noopener" class="f-wa" aria-label="واتساب">💬</a>
    </div>
</body>

</html>