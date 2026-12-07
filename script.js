// script.js
const SITE_CFG = window.SITE_CONFIG || {};
const photos = Array.isArray(SITE_CFG.photos) ? SITE_CFG.photos : [];
const g = document.getElementById('g'),
      lb = document.getElementById('lb'),
      lbi = document.getElementById('lbi'),
      bar = document.getElementById('bar');
const cats = Array.isArray(SITE_CFG.cats) && SITE_CFG.cats.length ? SITE_CFG.cats : ["bed", "kit", "liv", "off"];
const items = photos.slice();

while (items.length < 8) items.push({ empty: true, cat: cats[items.length % cats.length] });

items.forEach((p, i) => {
    const d = document.createElement('div');
    d.className = 'ph reveal';
    d.dataset.cat = p.cat;
    if (!p.empty) {
        d.innerHTML = `<img src="${p.src}" loading="lazy" alt="${p.title || ''}"><div class="cap">${p.title || ''}</div>`;
        d.onclick = () => {
            lbi.src = p.src;
            lb.classList.add('on');
        };
    } else {
        d.classList.add('empty');
        if (i % 3 === 0) d.classList.add('tall');
        d.textContent = 'مكان صورتك رقم ' + (i + 1);
    }
    g.appendChild(d);
    d.addEventListener('mousemove', e => {
        const r = d.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5,
              y = (e.clientY - r.top) / r.height - 0.5;
        d.style.transform = `perspective(700px) rotateY(${x * 12}deg) rotateX(${-y * 12}deg) scale(1.03)`;
    });
    d.addEventListener('mouseleave', () => d.style.transform = '');
});

lb.onclick = () => lb.classList.remove('on');

document.querySelectorAll('.filters button').forEach(b => b.onclick = () => {
    document.querySelectorAll('.filters button').forEach(x => x.classList.remove('on'));
    b.classList.add('on');
    document.querySelectorAll('.ph').forEach(p => p.classList.toggle('hide', b.dataset.f !== 'all' && p.dataset.cat !== b.dataset.f));
});

const words = Array.isArray(SITE_CFG.words) && SITE_CFG.words.length
    ? SITE_CFG.words
    : ["أثاث بتصميم يشبهك", "ديكور يعكس شخصيتك", "تفاصيل تصنع الفرق", "راحة وجمال في كل ركن"];

let w = 0, c = 0, del = false;
const t = document.getElementById('typed');
(function type() {
    const s = words[w];
    if (!del) {
        c++;
        t.textContent = s.slice(0, c) + '|';
        if (c === s.length) {
            del = true;
            return setTimeout(type, 1500);
        }
    } else {
        c--;
        t.textContent = s.slice(0, c) + '|';
        if (c === 0) {
            del = false;
            w = (w + 1) % words.length;
        }
    }
    setTimeout(type, del ? 40 : 90);
})();

const io = new IntersectionObserver(es => es.forEach(e => {
    if (e.isIntersecting) {
        e.target.classList.add('show');
        e.target.querySelectorAll('[data-n]').forEach(b => {
            if (b.done) return;
            b.done = 1;
            let n = 0;
            const m = +b.dataset.n;
            const k = setInterval(() => {
                n += Math.ceil(m / 50);
                if (n >= m) {
                    n = m;
                    clearInterval(k);
                }
                b.textContent = n;
            }, 30);
        });
    }
}), { threshold: 0.15 });

document.querySelectorAll('.reveal').forEach(e => io.observe(e));

addEventListener('scroll', () => {
    const total = document.body.scrollHeight - innerHeight;
    bar.style.width = (total > 0 ? (scrollY / total) * 100 : 0) + '%';
});

const WA = SITE_CFG.wa || "966509268142";
const nm = document.getElementById('nm'),
      ph = document.getElementById('ph'),
      tp = document.getElementById('tp'),
      ms = document.getElementById('ms');

document.getElementById('form').onsubmit = e => {
    e.preventDefault();

    const fd = new FormData();
    fd.append('name', nm.value.trim());
    fd.append('phone', ph.value.trim());
    fd.append('service_type', tp.value);
    fd.append('message', ms.value.trim());

    if (navigator.sendBeacon) {
        navigator.sendBeacon('save_lead.php', fd);
    } else {
        fetch('save_lead.php', { method: 'POST', body: fd, keepalive: true }).catch(() => {});
    }

    const m = `مرحباً م. محمود%0Aالاسم: ${encodeURIComponent(nm.value)}%0Aالهاتف: ${encodeURIComponent(ph.value)}%0Aالطلب: ${encodeURIComponent(tp.value)}%0A${encodeURIComponent(ms.value)}`;
    open(`https://wa.me/${WA}?text=${m}`, '_blank');
};

const burger = document.getElementById('burger'),
      menu = document.getElementById('menu');
const closeMenu = () => {
    burger.classList.remove('open');
    menu.classList.remove('open');
    burger.setAttribute('aria-expanded', 'false');
};
burger.onclick = () => {
    const o = menu.classList.toggle('open');
    burger.classList.toggle('open', o);
    burger.setAttribute('aria-expanded', o);
};
menu.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));
addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        closeMenu();
        lb.classList.remove('on');
    }
});