// admin/assets/admin.js

// إعدادات SweetAlert2 الفاخرة
const Toast = Swal.mixin({
    toast: true,
    position: 'top-start',
    showConfirmButton: false,
    timer: 2800,
    timerProgressBar: true,
    didOpen: (toast) => {
        toast.addEventListener('mouseenter', Swal.stopTimer);
        toast.addEventListener('mouseleave', Swal.resumeTimer);
    }
});

const SwalGold = Swal.mixin({
    confirmButtonColor: '#d4a85f',
    cancelButtonColor: '#2b241d',
    confirmButtonText: 'تأكيد',
    cancelButtonText: 'إلغاء'
});

// ======================================================
// مكتبة ومكون اختيار الأيقونات التفاعلي (Icon Selection)
// ======================================================
const ICON_LIBRARY = [
    // أثاث وديكور (decor)
    { icon: '🛋️', label: 'كنب وركنات', cat: 'decor' },
    { icon: '🪟', label: 'ستائر ونوافذ', cat: 'decor' },
    { icon: '🏛️', label: 'مجالس عربية', cat: 'decor' },
    { icon: '🏠', label: 'ديكور داخلي', cat: 'decor' },
    { icon: '🛏️', label: 'غرف نوم', cat: 'decor' },
    { icon: '🪑', label: 'سفرة وكراسي', cat: 'decor' },
    { icon: '🚪', label: 'أبواب وخشبيات', cat: 'decor' },
    { icon: '🪞', label: 'مرايا وكونسول', cat: 'decor' },
    { icon: '🖼️', label: 'لوحات وجداريات', cat: 'decor' },
    { icon: '💡', label: 'إضاءة LED', cat: 'decor' },
    { icon: '🕯️', label: 'إضاءة دافئة', cat: 'decor' },
    { icon: '🪴', label: 'نباتات زينة', cat: 'decor' },
    { icon: '🍽️', label: 'مطابخ وطعام', cat: 'decor' },
    { icon: '🛁', label: 'حمامات ومغاسل', cat: 'decor' },
    { icon: '🏢', label: 'مكاتب وشركات', cat: 'decor' },
    { icon: '🏰', label: 'فيلات وقصور', cat: 'decor' },
    { icon: '🕌', label: 'طراز عربي', cat: 'decor' },
    { icon: '🎐', label: 'ستائر رول وويفي', cat: 'decor' },

    // خامات وتصميم وتنفيذ (craft)
    { icon: '🪵', label: 'خشب طبيعي', cat: 'craft' },
    { icon: '🧱', label: 'MDF و HDF', cat: 'craft' },
    { icon: '✨', label: 'أكريليك وهاي جلوس', cat: 'craft' },
    { icon: '🪨', label: 'رخام وكوارتز', cat: 'craft' },
    { icon: '🧵', label: 'أقمشة وتنجيد', cat: 'craft' },
    { icon: '📐', label: 'تصميم 3D ومقاسات', cat: 'craft' },
    { icon: '📏', label: 'معاينة ومخططات', cat: 'craft' },
    { icon: '🎨', label: 'ألوان ودهانات', cat: 'craft' },
    { icon: '🖌️', label: 'تشطيبات فنية', cat: 'craft' },
    { icon: '🪚', label: 'تصنيع ونجارة', cat: 'craft' },
    { icon: '🔨', label: 'تنفيذ وتركيب', cat: 'craft' },
    { icon: '🛠️', label: 'صيانة وتجديد', cat: 'craft' },
    { icon: '⚙️', label: 'ستائر كهربائية', cat: 'craft' },
    { icon: '💎', label: 'خامات فاخرة', cat: 'craft' },
    { icon: '🧶', label: 'مخمل ومنسوجات', cat: 'craft' },
    { icon: '🧩', label: 'استغلال مساحات', cat: 'craft' },

    // جودة ومميزات (quality)
    { icon: '✔', label: 'علامة صح ذهبية', cat: 'quality' },
    { icon: '✅', label: 'اعتماد وجودة', cat: 'quality' },
    { icon: '⭐', label: 'نجمة تميز', cat: 'quality' },
    { icon: '🌟', label: 'تقييم ممتاز', cat: 'quality' },
    { icon: '🛡️', label: 'ضمان شامل', cat: 'quality' },
    { icon: '⏱️', label: 'التزام بالمواعيد', cat: 'quality' },
    { icon: '⚡', label: 'سرعة الإنجاز', cat: 'quality' },
    { icon: '🎯', label: 'دقة التنفيذ', cat: 'quality' },
    { icon: '💯', label: 'رضا 100%', cat: 'quality' },
    { icon: '💰', label: 'أسعار شفافة', cat: 'quality' },
    { icon: '🤝', label: 'ثقة وتعامل راقٍ', cat: 'quality' },
    { icon: '📞', label: 'متابعة وخدمة', cat: 'quality' },
    { icon: '🚚', label: 'توريد وتركيب', cat: 'quality' },
    { icon: '🔒', label: 'أمان ومصداقية', cat: 'quality' },
    { icon: '👑', label: 'فخامة ملكية', cat: 'quality' },
    { icon: '🔥', label: 'الأكثر طلباً', cat: 'quality' },

    // أختام واعتمادات (awards)
    { icon: '🏅', label: 'ميدالية عضوية', cat: 'awards' },
    { icon: '🎖️', label: 'وسام هندسي', cat: 'awards' },
    { icon: '🏆', label: 'كأس التميز', cat: 'awards' },
    { icon: '📜', label: 'شهادة معتمدة', cat: 'awards' },
    { icon: '🎓', label: 'خبرة هندسية', cat: 'awards' },
    { icon: '🪪', label: 'هوية عضوية', cat: 'awards' },
    { icon: '⚜️', label: 'ختم ملكي فاخر', cat: 'awards' },
    { icon: '🎗️', label: 'شارة اعتماد', cat: 'awards' }
];

function escapeAttr(val) {
    return String(val ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function buildIconSelector(fieldName, currentVal = '🛋️', defaultCat = 'all') {
    const cleanVal = String(currentVal || '').trim() || '🛋️';
    const list = ICON_LIBRARY.slice();

    let matched = list.find(i => i.icon === cleanVal);
    if (!matched) {
        matched = { icon: cleanVal, label: 'الأيقونة الحالية', cat: defaultCat !== 'all' ? defaultCat : 'decor' };
        list.unshift(matched);
    }

    const activeCat = ['all', 'decor', 'craft', 'quality', 'awards'].includes(defaultCat) ? defaultCat : 'all';

    const cats = [
        { key: 'all',     name: 'الكل' },
        { key: 'decor',   name: 'أثاث وديكور' },
        { key: 'craft',   name: 'خامات وتصميم' },
        { key: 'quality', name: 'مميزات وجودة' },
        { key: 'awards',  name: 'أختام وشهادات' }
    ];

    const tabsHtml = cats.map(c => `
        <button type="button" class="icon-cat-tab ${activeCat === c.key ? 'active' : ''}" data-icat="${c.key}">
            ${c.name}
        </button>
    `).join('');

    const optionsHtml = list.map(item => {
        const isSel = item.icon === cleanVal;
        const hideByCat = (activeCat !== 'all' && item.cat !== activeCat) ? 'style="display:none;"' : '';
        return `
            <button type="button"
                    class="icon-option ${isSel ? 'selected' : ''}"
                    data-icon="${escapeAttr(item.icon)}"
                    data-label="${escapeAttr(item.label)}"
                    data-icat="${escapeAttr(item.cat)}"
                    title="${escapeAttr(item.label)}"
                    ${hideByCat}>
                <span class="ico">${escapeAttr(item.icon)}</span>
                <span class="lbl">${escapeAttr(item.label)}</span>
            </button>
        `;
    }).join('');

    return `
        <div class="icon-selector" data-active-cat="${escapeAttr(activeCat)}">
            <input type="hidden" name="${escapeAttr(fieldName)}" value="${escapeAttr(cleanVal)}" required>
            <button type="button" class="icon-selector-trigger" aria-expanded="false">
                <span class="icon-preview-box">${escapeAttr(matched.icon)}</span>
                <span class="icon-preview-meta">
                    <strong class="icon-preview-name">${escapeAttr(matched.label)}</strong>
                    <small>اضغط لاختيار أيقونة من القائمة</small>
                </span>
                <i class="fa-solid fa-chevron-down icon-chevron"></i>
            </button>

            <div class="icon-selector-dropdown">
                <div class="icon-cat-tabs">${tabsHtml}</div>
                <div class="icon-search-wrap">
                    <i class="fa-solid fa-magnifying-glass"></i>
                    <input type="text" class="icon-search-input" placeholder="ابحث عن أيقونة (مثال: كنب، ستائر، خشب، صح، ميدالية)...">
                </div>
                <div class="icon-options-grid">${optionsHtml}</div>
                <div class="icon-empty-msg" style="display:none;">لا توجد أيقونة مطابقة لبحثك</div>
            </div>
        </div>
    `;
}

function filterIconSelectorOptions(selectorEl) {
    const activeCat = selectorEl.dataset.activeCat || 'all';
    const searchInput = selectorEl.querySelector('.icon-search-input');
    const query = searchInput ? searchInput.value.trim().toLowerCase() : '';
    const emptyMsg = selectorEl.querySelector('.icon-empty-msg');
    let visibleCount = 0;

    selectorEl.querySelectorAll('.icon-option').forEach(opt => {
        const cat = opt.dataset.icat || '';
        const lbl = (opt.dataset.label || '').toLowerCase();
        const ico = opt.dataset.icon || '';

        const matchCat = (activeCat === 'all' || cat === activeCat);
        const matchSearch = (query === '' || lbl.includes(query) || ico.includes(query));
        const show = matchCat && matchSearch;

        opt.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });

    if (emptyMsg) {
        emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
    }
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.js-icon-selector').forEach(holder => {
        const name = holder.dataset.name || 'icon';
        const val  = holder.dataset.value || '🏅';
        const cat  = holder.dataset.cat || 'all';
        holder.innerHTML = buildIconSelector(name, val, cat);
    });

    // تفعيل تبويب الإعدادات إذا تم فتح الرابط عبر ?tab=... من السايدبار
    const urlParams = new URLSearchParams(window.location.search);
    const tabParam = urlParams.get('tab');
    if (tabParam && typeof switchSettingsTab === 'function') {
        const targetBtn = document.querySelector(`#settingsTabsBar .tab-btn[data-tab="${tabParam}"]`);
        if (targetBtn) switchSettingsTab(tabParam);
    }
});

document.addEventListener('click', (e) => {
    const trigger = e.target.closest('.icon-selector-trigger');
    if (trigger) {
        e.preventDefault();
        const wrapper = trigger.closest('.icon-selector');
        const willOpen = !wrapper.classList.contains('open');

        document.querySelectorAll('.icon-selector.open').forEach(s => {
            s.classList.remove('open');
            const t = s.querySelector('.icon-selector-trigger');
            if (t) t.setAttribute('aria-expanded', 'false');
        });

        wrapper.classList.toggle('open', willOpen);
        trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        if (willOpen) {
            const searchInp = wrapper.querySelector('.icon-search-input');
            if (searchInp) setTimeout(() => searchInp.focus(), 80);
        }
        return;
    }

    const catTab = e.target.closest('.icon-cat-tab');
    if (catTab) {
        e.preventDefault();
        const wrapper = catTab.closest('.icon-selector');
        wrapper.querySelectorAll('.icon-cat-tab').forEach(b => b.classList.remove('active'));
        catTab.classList.add('active');
        wrapper.dataset.activeCat = catTab.dataset.icat;
        filterIconSelectorOptions(wrapper);
        return;
    }

    const option = e.target.closest('.icon-option');
    if (option) {
        e.preventDefault();
        const wrapper = option.closest('.icon-selector');
        const chosenIcon  = option.dataset.icon;
        const chosenLabel = option.dataset.label;

        wrapper.querySelector('input[type="hidden"]').value = chosenIcon;

        const previewBox = wrapper.querySelector('.icon-preview-box');
        previewBox.textContent = chosenIcon;
        previewBox.classList.remove('pop');
        void previewBox.offsetWidth;
        previewBox.classList.add('pop');

        wrapper.querySelector('.icon-preview-name').textContent = chosenLabel;

        wrapper.querySelectorAll('.icon-option').forEach(o => o.classList.remove('selected'));
        option.classList.add('selected');

        wrapper.classList.remove('open');
        const trig = wrapper.querySelector('.icon-selector-trigger');
        if (trig) trig.setAttribute('aria-expanded', 'false');
        return;
    }

    if (!e.target.closest('.icon-selector')) {
        document.querySelectorAll('.icon-selector.open').forEach(s => {
            s.classList.remove('open');
            const t = s.querySelector('.icon-selector-trigger');
            if (t) t.setAttribute('aria-expanded', 'false');
        });
    }
});

document.addEventListener('input', (e) => {
    if (e.target.classList.contains('icon-search-input')) {
        const wrapper = e.target.closest('.icon-selector');
        if (wrapper) filterIconSelectorOptions(wrapper);
    }
});

// جلب رمز الحماية CSRF
function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.getAttribute('content') : '';
}

// دالة موحدة لإرسال طلبات AJAX إلى api.php
async function apiRequest(action, payload = {}) {
    let fd;
    if (payload instanceof FormData) {
        fd = payload;
    } else {
        fd = new FormData();
        Object.keys(payload).forEach(k => {
            if (Array.isArray(payload[k])) {
                payload[k].forEach(val => fd.append(`${k}[]`, val));
            } else if (payload[k] !== undefined && payload[k] !== null) {
                fd.append(k, payload[k]);
            }
        });
    }
    if (!fd.has('action')) fd.append('action', action);
    if (!fd.has('csrf_token')) fd.append('csrf_token', getCsrfToken());

    const res = await fetch('api.php', {
        method: 'POST',
        body: fd
    });
    const data = await res.json();
    if (!res.ok || data.status !== 'success') {
        throw new Error(data.message || 'حدث خطأ أثناء تنفيذ العملية');
    }
    return data;
}

// ======================================================
// إدارة القائمة الجانبية (Sidebar: Mobile, Collapse, Submenus, Tooltips)
// ======================================================
const sidebar            = document.getElementById('sidebar');
const sidebarOverlay     = document.getElementById('sidebarOverlay');
const menuToggle         = document.getElementById('menuToggle');
const closeSidebarBtn    = document.getElementById('closeSidebarBtn');
const collapseSidebarBtn = document.getElementById('collapseSidebarBtn');

function toggleSidebar(forceState) {
    if (!sidebar) return;
    const isOpen = typeof forceState === 'boolean' ? forceState : !sidebar.classList.contains('open');
    sidebar.classList.toggle('open', isOpen);
    if (sidebarOverlay) sidebarOverlay.classList.toggle('show', isOpen);
    if (window.innerWidth <= 900) {
        document.body.style.overflow = isOpen ? 'hidden' : '';
    }
}

if (menuToggle) menuToggle.addEventListener('click', () => toggleSidebar(true));
if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', () => toggleSidebar(false));
if (sidebarOverlay) sidebarOverlay.addEventListener('click', () => toggleSidebar(false));

window.addEventListener('resize', () => {
    if (window.innerWidth > 900) {
        document.body.style.overflow = '';
        if (sidebar && sidebar.classList.contains('open')) {
            sidebar.classList.remove('open');
            if (sidebarOverlay) sidebarOverlay.classList.remove('show');
        }
    }
});

// طي وتوسيع السايدبار على الديسكتوب مع الحفظ في localStorage
if (collapseSidebarBtn) {
    collapseSidebarBtn.addEventListener('click', () => {
        const collapsed = document.body.classList.toggle('sidebar-collapsed');
        try {
            localStorage.setItem('jk_sidebar_collapsed', collapsed ? '1' : '0');
        } catch (e) {}
        hideSidebarTooltip();
    });
}

// فتح وإغلاق القوائم الفرعية المنسدلة (Accordion)
function toggleSidebarSubmenu(groupId) {
    if (document.body.classList.contains('sidebar-collapsed') && window.innerWidth > 900) {
        document.body.classList.remove('sidebar-collapsed');
        try { localStorage.setItem('jk_sidebar_collapsed', '0'); } catch (e) {}
    }
    const group = document.getElementById(groupId);
    if (!group) return;
    const willOpen = !group.classList.contains('open');
    document.querySelectorAll('.nav-has-sub.open').forEach(g => {
        if (g.id !== groupId) g.classList.remove('open');
    });
    group.classList.toggle('open', willOpen);
}

// تبديل التبويبات لحظياً عند الضغط على الروابط الفرعية في نفس الصفحة بدون إعادة تحميل
document.querySelectorAll('.sub-nav-item[data-sec-tab]').forEach(link => {
    link.addEventListener('click', (e) => {
        if (typeof switchSectionTab === 'function') {
            e.preventDefault();
            const tabKey = link.dataset.secTab;
            switchSectionTab(tabKey);
            document.querySelectorAll('.sub-nav-item[data-sec-tab]').forEach(a => {
                a.classList.toggle('active', a.dataset.secTab === tabKey);
            });
            if (window.innerWidth <= 900) toggleSidebar(false);
        }
    });
});

document.querySelectorAll('.sub-nav-item[data-set-tab]').forEach(link => {
    link.addEventListener('click', (e) => {
        if (typeof switchSettingsTab === 'function') {
            e.preventDefault();
            const tabKey = link.dataset.setTab;
            switchSettingsTab(tabKey);
            const url = new URL(window.location);
            url.searchParams.set('tab', tabKey);
            window.history.replaceState({}, '', url);
            document.querySelectorAll('.sub-nav-item[data-set-tab]').forEach(a => {
                a.classList.toggle('active', a.dataset.setTab === tabKey);
            });
            if (window.innerWidth <= 900) toggleSidebar(false);
        }
    });
});

// تلميحات عائمة (Floating Tooltips) عند طي السايدبار على الديسكتوب
let sidebarTooltipEl = null;
function ensureSidebarTooltip() {
    if (!sidebarTooltipEl) {
        sidebarTooltipEl = document.createElement('div');
        sidebarTooltipEl.className = 'sidebar-floating-tooltip';
        document.body.appendChild(sidebarTooltipEl);
    }
    return sidebarTooltipEl;
}

function hideSidebarTooltip() {
    if (sidebarTooltipEl) sidebarTooltipEl.classList.remove('visible');
}

if (sidebar) {
    sidebar.querySelectorAll('[data-tooltip]').forEach(el => {
        el.addEventListener('mouseenter', () => {
            if (window.innerWidth <= 900 || !document.body.classList.contains('sidebar-collapsed')) return;
            const text = el.getAttribute('data-tooltip');
            if (!text) return;
            const tip = ensureSidebarTooltip();
            tip.textContent = text;
            const rect = el.getBoundingClientRect();
            const sidebarRect = sidebar.getBoundingClientRect();
            tip.style.top = `${rect.top + (rect.height / 2) - 17}px`;
            tip.style.right = `${window.innerWidth - sidebarRect.left + 12}px`;
            tip.classList.add('visible');
        });
        el.addEventListener('mouseleave', hideSidebarTooltip);
    });
    const scrollArea = sidebar.querySelector('.sidebar-scroll');
    if (scrollArea) scrollArea.addEventListener('scroll', hideSidebarTooltip);
}

// الساعة الحية بتوقيت السعودية
function updateClock() {
    const el = document.querySelector('#liveClock span');
    if (!el) return;
    const now = new Date();
    el.textContent = now.toLocaleTimeString('ar-SA', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
}
updateClock();
setInterval(updateClock, 1000);

// أنيميشن عدادات الأرقام KPI
document.querySelectorAll('[data-count]').forEach(el => {
    const target = parseInt(el.dataset.count || '0', 10);
    if (target <= 0) {
        el.textContent = '0';
        return;
    }
    let current = 0;
    const step = Math.max(1, Math.ceil(target / 40));
    const timer = setInterval(() => {
        current += step;
        if (current >= target) {
            current = target;
            clearInterval(timer);
        }
        el.textContent = current.toLocaleString('en-US');
    }, 24);
});

// إدارة النوافذ المنبثقة (Modals)
function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) modal.classList.add('open');
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove('open');
        modal.querySelectorAll('.icon-selector.open').forEach(s => s.classList.remove('open'));
    }
}

document.querySelectorAll('.modal-backdrop').forEach(backdrop => {
    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) {
            backdrop.classList.remove('open');
            backdrop.querySelectorAll('.icon-selector.open').forEach(s => s.classList.remove('open'));
        }
    });
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        document.querySelectorAll('.icon-selector.open').forEach(s => s.classList.remove('open'));
        document.querySelectorAll('.modal-backdrop.open').forEach(m => m.classList.remove('open'));
        toggleSidebar(false);
    }
});

// تأكيد تسجيل الخروج عبر SweetAlert2
function confirmLogout(e) {
    e.preventDefault();
    const url = e.currentTarget.getAttribute('href');
    SwalGold.fire({
        icon: 'question',
        title: 'تسجيل الخروج؟',
        text: 'هل تود إنهاء جلسة الإدارة الحالية؟',
        showCancelButton: true,
        confirmButtonText: 'نعم، خروج',
        cancelButtonText: 'بقاء'
    }).then(res => {
        if (res.isConfirmed) window.location.href = url;
    });
}

// نسخ نص للحافظة
function copyText(text) {
    navigator.clipboard.writeText(text).then(() => {
        Toast.fire({ icon: 'success', title: 'تم نسخ الرقم بنجاح' });
    });
}

// ==========================================
// إدارة وفلاتر طلبات العملاء (صفحة index.php)
// ==========================================
const leadStatusFilters = document.getElementById('leadStatusFilters');
const leadServiceFilter = document.getElementById('leadServiceFilter');
const leadSearchInput   = document.getElementById('leadSearchInput');

let activeLeadStatus = 'all';

function filterLeadsTable() {
    const rows = document.querySelectorAll('.lead-row');
    const emptyState = document.getElementById('leadsEmptyState');
    if (!rows.length && !emptyState) return;

    const srvVal = leadServiceFilter ? leadServiceFilter.value : 'all';
    const query  = leadSearchInput ? leadSearchInput.value.trim().toLowerCase() : '';

    let visibleCount = 0;
    const counts = { all: 0, new: 0, contacted: 0, completed: 0, archived: 0 };

    rows.forEach(row => {
        const st  = row.dataset.status || 'new';
        const srv = row.dataset.service || '';
        const txt = row.dataset.search || '';

        counts.all++;
        if (counts[st] !== undefined) counts[st]++;

        const matchStatus  = (activeLeadStatus === 'all' || st === activeLeadStatus);
        const matchService = (srvVal === 'all' || srv === srvVal);
        const matchSearch  = (query === '' || txt.includes(query));

        const show = matchStatus && matchService && matchSearch;
        row.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });

    Object.keys(counts).forEach(k => {
        const badge = document.getElementById(`cnt-${k}`);
        if (badge) badge.textContent = counts[k];
    });

    const kpiNew = document.getElementById('kpiNewLeads');
    if (kpiNew) kpiNew.textContent = counts.new;
    const kpiTotal = document.getElementById('kpiTotalLeadsInline');
    if (kpiTotal) kpiTotal.textContent = counts.all;
    const sideBadge = document.getElementById('sidebarLeadsBadge');
    if (sideBadge) {
        sideBadge.textContent = counts.new;
        sideBadge.style.display = counts.new > 0 ? '' : 'none';
    }

    if (emptyState) {
        emptyState.style.display = visibleCount === 0 ? '' : 'none';
    }
}

if (leadStatusFilters) {
    leadStatusFilters.querySelectorAll('.pill').forEach(btn => {
        btn.addEventListener('click', () => {
            leadStatusFilters.querySelectorAll('.pill').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            activeLeadStatus = btn.dataset.status;
            filterLeadsTable();
        });
    });
}
if (leadServiceFilter) leadServiceFilter.addEventListener('change', filterLeadsTable);
if (leadSearchInput) leadSearchInput.addEventListener('input', filterLeadsTable);

// تحديث حالة الطلب عبر AJAX
async function updateLeadStatus(id, selectEl) {
    const newStatus = selectEl.value;
    selectEl.className = `status-select status-${newStatus}`;
    try {
        await apiRequest('update_lead_status', { id, status: newStatus });
        const row = document.getElementById(`lead-row-${id}`);
        if (row) row.dataset.status = newStatus;
        filterLeadsTable();
        Toast.fire({ icon: 'success', title: 'تم تحديث حالة الطلب' });
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
    }
}

// عرض تفاصيل الطلب كاملة في نافذة أنيقة
function viewLeadDetails(lead) {
    SwalGold.fire({
        title: `طلب #${lead.id} — ${lead.client_name}`,
        html: `
            <div style="text-align:right; line-height:1.9; font-size:0.95rem;">
                <p><strong style="color:#d4a85f;">📞 الجوال:</strong> <span dir="ltr">${lead.phone}</span></p>
                <p><strong style="color:#d4a85f;">🛋️ نوع الطلب:</strong> ${lead.service_type || 'غير محدد'}</p>
                <p><strong style="color:#d4a85f;">🕒 التاريخ:</strong> <span dir="ltr">${lead.created_at}</span></p>
                <hr style="border:0; border-top:1px solid rgba(255,255,255,0.1); margin:12px 0;">
                <p><strong style="color:#d4a85f;">📝 تفاصيل الرسالة:</strong></p>
                <div style="background:#100d0a; padding:14px; border-radius:12px; border:1px solid rgba(255,255,255,0.08); white-space:pre-wrap;">${lead.message || 'لا توجد تفاصيل إضافية.'}</div>
            </div>
        `,
        showCancelButton: true,
        confirmButtonText: '💬 رد عبر واتساب',
        cancelButtonText: 'إغلاق'
    }).then(res => {
        if (res.isConfirmed) {
            replyViaWhatsApp(lead.phone, lead.client_name, lead.service_type);
        }
    });
}

// تنسيق رقم العميل والرد المباشر عبر واتساب
function replyViaWhatsApp(rawPhone, clientName, serviceType) {
    let digits = String(rawPhone).replace(/[^0-9]/g, '');
    if (digits.startsWith('00')) digits = digits.slice(2);
    if (digits.length === 10 && digits.startsWith('05')) {
        digits = '966' + digits.slice(1);
    } else if (digits.length === 9 && digits.startsWith('5')) {
        digits = '966' + digits;
    } else if (digits.length === 11 && digits.startsWith('01')) {
        digits = '20' + digits.slice(1);
    }
    const text = `أهلاً بك أ. ${clientName}، معك المهندس محمود هاشم رشوان بخصوص استفسارك عن (${serviceType || 'التصميم والتنفيذ'}). يسعدني خدمتك!`;
    window.open(`https://wa.me/${digits}?text=${encodeURIComponent(text)}`, '_blank');
}

// حذف طلب عميل
function deleteLead(id) {
    SwalGold.fire({
        icon: 'warning',
        title: 'حذف هذا الطلب؟',
        text: 'لن تتمكن من استرجاع بيانات هذا الطلب بعد الحذف.',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        confirmButtonText: 'نعم، احذف'
    }).then(async (res) => {
        if (!res.isConfirmed) return;
        try {
            await apiRequest('delete_lead', { id });
            const row = document.getElementById(`lead-row-${id}`);
            if (row) row.remove();
            filterLeadsTable();
            Toast.fire({ icon: 'success', title: 'تم حذف الطلب بنجاح' });
        } catch (err) {
            SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
        }
    });
}

// إضافة طلب يدوي
async function submitManualLead(e) {
    e.preventDefault();
    const form = e.target;
    const fd = new FormData(form);
    try {
        await apiRequest('add_lead', fd);
        closeModal('addLeadModal');
        await SwalGold.fire({
            icon: 'success',
            title: 'تم التسجيل',
            text: 'تمت إضافة طلب العميل بنجاح',
            timer: 1300,
            showConfirmButton: false
        });
        window.location.reload();
    } catch (err) {
        SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
    }
}

// تصدير الطلبات إلى ملف CSV يدعم العربية في Excel
function exportLeadsCSV() {
    const rows = document.querySelectorAll('.lead-row');
    if (!rows.length) {
        Toast.fire({ icon: 'info', title: 'لا توجد طلبات لتصديرها' });
        return;
    }
    let csv = '\uFEFFرقم الطلب,العميل,الجوال,نوع الطلب,التاريخ,الحالة\n';
    rows.forEach(r => {
        if (r.style.display === 'none') return;
        const id   = r.querySelector('.id-col')?.innerText.trim() || '';
        const name = r.querySelector('.client-name')?.innerText.trim() || '';
        const ph   = r.querySelector('.phone-link')?.innerText.trim() || '';
        const srv  = r.querySelector('.tag-chip')?.innerText.trim() || '';
        const dt   = r.querySelector('.date-col')?.innerText.trim() || '';
        const st   = r.querySelector('.status-select')?.selectedOptions[0]?.text || '';
        csv += `"${id}","${name}","${ph}","${srv}","${dt}","${st}"\n`;
    });

    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    link.href = URL.createObjectURL(blob);
    link.download = `jeddah-kitchens-leads-${new Date().toISOString().slice(0, 10)}.csv`;
    link.click();
    Toast.fire({ icon: 'success', title: 'تم تحميل ملف الطلبات CSV' });
}

// تصفير عداد الزيارات
function resetSiteViews() {
    SwalGold.fire({
        icon: 'question',
        title: 'تصفير عداد الزيارات؟',
        text: 'سيتم إعادة عداد زيارات الموقع إلى الصفر.',
        showCancelButton: true,
        confirmButtonText: 'نعم، تصفير'
    }).then(async (res) => {
        if (!res.isConfirmed) return;
        try {
            await apiRequest('reset_views');
            const el = document.getElementById('kpiSiteViews');
            if (el) el.textContent = '0';
            Toast.fire({ icon: 'success', title: 'تم تصفير عداد الزيارات' });
        } catch (err) {
            SwalGold.fire({ icon: 'error', title: 'خطأ', text: err.message });
        }
    });
}