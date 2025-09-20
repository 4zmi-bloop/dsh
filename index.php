<?php /* index.php — User view v1.2 */ ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>UGM Digital Services Hub</title>
  <meta name="description" content="Akses layanan digital UGM dalam satu portal." />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    :root{ --ugm-maroon:#7C0000; --ugm-gold:#C8A951; --accent-1:#2563eb; --accent-2:#0ea5e9; --accent-3:#10b981; --accent-4:#f59e0b; --accent-5:#ef4444; --ink:#0f172a; }
    html{scroll-behavior:smooth} body{font-family:'Inter',system-ui,-apple-system,Segoe UI,Roboto,'Helvetica Neue',Arial,'Noto Sans';}
    .vibrant-hero{background:radial-gradient(1200px 600px at 20% 10%, rgba(37,99,235,.25), transparent 60%), radial-gradient(900px 500px at 80% -10%, rgba(14,165,233,.25), transparent 60%), radial-gradient(800px 500px at 50% 120%, rgba(16,185,129,.25), transparent 60%), linear-gradient(135deg, var(--ugm-maroon) 0%, #a81818 40%, var(--ugm-gold) 100%);}    
    .card{transition:transform .35s cubic-bezier(.2,.8,.2,1), box-shadow .35s ease, background .3s ease; will-change:transform}
    .card:hover{transform:translateY(-6px) scale(1.01); box-shadow:0 18px 40px rgba(2,8,23,.12)}
    .chip{border:1px solid rgba(15,23,42,.12)}
    .chip[data-cat="Pendidikan"]{background:linear-gradient(90deg, rgba(37,99,235,.12), rgba(14,165,233,.12)); color:#1e3a8a}
    .chip[data-cat="Penelitian"]{background:linear-gradient(90deg, rgba(16,185,129,.12), rgba(245,158,11,.12)); color:#065f46}
    .chip[data-cat="Pengabdian"]{background:linear-gradient(90deg, rgba(239,68,68,.12), rgba(245,158,11,.12)); color:#7c2d12}
    .chip[data-cat="Pendukung"]{background:linear-gradient(90deg, rgba(99,102,241,.12), rgba(16,185,129,.12)); color:#3730a3}
    .section{scroll-margin-top:90px}
  </style>
</head>
<body class="bg-slate-50 text-slate-900">
  <header class="sticky top-0 z-40 bg-white/80 backdrop-blur border-b border-slate-200/60">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-xl ring-2 ring-[var(--ugm-gold)] grid place-items-center bg-white">
            <svg viewBox="0 0 64 64" class="w-8 h-8"><circle cx="32" cy="32" r="12" fill="var(--ugm-gold)"/></svg>
          </div>
          <div>
            <p class="text-xs tracking-wider text-slate-500">Universitas Gadjah Mada</p>
            <h1 class="text-base sm:text-lg font-bold">Digital Services Hub</h1>
          </div>
        </div>
        <nav class="hidden md:flex items-center gap-6 text-sm font-semibold">
          <a href="#beranda" class="hover:text-[var(--ugm-maroon)]">Beranda</a>
          <a href="#layanan" class="hover:text-[var(--ugm-maroon)]">Layanan</a>
          <a href="#tentang" class="hover:text-[var(--ugm-maroon)]">Tentang</a>
          <a href="#faq" class="hover:text-[var(--ugm-maroon)]">FAQ</a>
          <a href="login.php" class="text-[var(--accent-3)]">Admin</a>
        </nav>
      </div>
    </div>
  </header>

  <section id="beranda" class="section vibrant-hero text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
      <h2 class="text-4xl md:text-6xl font-bold">UGM Digital Services Hub</h2>
      <p class="mt-3 text-white/95">Akses mudah ke seluruh layanan digital kampus.</p>
      <div class="mt-8 max-w-3xl mx-auto grid sm:grid-cols-[1fr,180px] gap-3">
        <input id="searchInput" type="text" class="w-full rounded-xl px-5 py-4 text-slate-900" placeholder="Cari layanan… (mis. SIMASTER, eLOK)"/>
        <select id="filterDharma" class="rounded-xl px-3 py-2 text-sm text-slate-900 w-full">
          <option value="all">Semua Dharma</option><option value="Pendidikan">Pendidikan</option><option value="Penelitian">Penelitian</option><option value="Pengabdian">Pengabdian</option><option value="Pendukung">Pendukung</option>
        </select>
      </div>
      <div id="activeFilters" class="mt-4 flex flex-wrap justify-center gap-2"></div>
    </div>
  </section>

  <section id="layanan" class="section py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <header class="text-center max-w-3xl mx-auto mb-8">
        <h3 class="text-3xl md:text-4xl font-extrabold">Layanan Digital UGM</h3>
        <p class="mt-3 text-slate-600">Mendukung Pendidikan, Penelitian, dan Pengabdian.</p>
      </header>
      <div id="servicesGrid" class="space-y-8"></div>
      <div id="emptyState" class="hidden col-span-full text-center p-10 text-slate-500">Tidak ada layanan yang cocok.</div>
    </div>
  </section>

  <section id="tentang" class="section py-16 bg-white">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <h3 class="text-3xl md:text-4xl font-extrabold">Transformasi Digital UGM</h3>
      <p class="mt-3 text-slate-600 max-w-3xl">UGM berkomitmen mengintegrasikan layanan digital untuk efisiensi dan kemudahan akses.</p>
    </div>
  </section>

  <section id="faq" class="section py-16 bg-slate-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <header class="text-center mb-8">
        <h3 class="text-3xl md:text-4xl font-extrabold">Frequently Asked Questions</h3>
      </header>
      <div id="faqList" class="space-y-4"></div>
    </div>
  </section>

  <footer class="bg-[var(--ugm-maroon)] text-white py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="grid md:grid-cols-4 gap-8">
        <div>
          <h5 class="font-semibold">Kontak IT Support</h5>
          <ul class="mt-3 space-y-2 text-yellow-50/90 text-sm">
            <li>📞 (0274) 588-688 ext. IT</li>
            <li>✉️ it-support@ugm.ac.id</li>
            <li>💬 WhatsApp Helpdesk: +62-8xx-xxxx-xxxx</li>
            <li>🕘 Jam Layanan: Senin–Jumat 08.00–16.00 WIB</li>
          </ul>
        </div>
        <div>
          <h5 class="font-semibold">Alamat</h5>
          <p class="mt-3 text-yellow-50/90 text-sm">Kantor Pusat UGM<br>Bulaksumur, Sleman, DI Yogyakarta 55281</p>
        </div>
        <div>
          <h5 class="font-semibold">Tautan Terkait</h5>
          <ul class="mt-3 space-y-2 text-yellow-50/90 text-sm">
            <li><a class="hover:underline" href="https://ugm.ac.id" target="_blank" rel="noopener">Website UGM</a></li>
            <li><a class="hover:underline" href="https://services.ugm.ac.id" target="_blank" rel="noopener">Portal Layanan</a></li>
            <li><a class="hover:underline" href="https://search.ugm.ac.id" target="_blank" rel="noopener">UGM Search (AI)</a></li>
          </ul>
        </div>
        <div>
          <h5 class="font-semibold">Kebijakan</h5>
          <ul class="mt-3 space-y-2 text-yellow-50/90 text-sm">
            <li>Kebijakan Privasi</li>
            <li>Syarat Layanan</li>
            <li>Pernyataan Aksesibilitas</li>
          </ul>
        </div>
      </div>
      <div class="mt-8 pt-6 border-t border-white/20 text-center text-yellow-100 text-sm">© 2025 Universitas Gadjah Mada</div>
    </div>
  </footer>

<script>
// Icon factory
function iconSVG(key){
  const base='w-9 h-9 rounded-xl ring-1 ring-slate-200 grid place-items-center bg-slate-50';
  const map={
    globe:`<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg>`,
    book:`<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M4 4v15.5A2.5 2.5 0 0 1 6.5 22H20V6a2 2 0 0 0-2-2H6"/></svg>`,
    graduation:`<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><path d="m12 3 10 6-10 6L2 9l10-6z"/><path d="M22 9v6"/><path d="M6 10v6a6 6 0 0 0 12 0v-6"/></svg>`,
    flask:`<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><path d="M10 2v7L4 20h16l-6-11V2"/><path d="M9 9h6"/></svg>`,
    users:`<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>`,
    cog:`<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><path d="M12 15a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09a1.65 1.65 0 0 0 1.51-1 1.65 1.65 0 0 0-.33-1.82l-.06-.06A2 2 0 1 1 7.04 3.7l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V2a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51h.08a1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c0 .67.27 1.3.73 1.77.47.46 1.1.73 1.77.73H22a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>`,
    bot:`<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><rect x="3" y="8" width="18" height="10" rx="2"/><path d="M12 8V4"/><circle cx="9" cy="13" r="1"/><circle cx="15" cy="13" r="1"/></svg>`,
    mail:`<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><path d="M4 4h16v16H4z"/><path d="m22 6-10 7L2 6"/></svg>`,
    map:`<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><path d="M1 6l7-3 8 3 7-3v15l-7 3-8-3-7 3z"/><path d="M8 3v15M16 6v15"/></svg>`,
    shield:`<svg viewBox="0 0 24 24" class="w-5 h-5" fill="none" stroke="currentColor"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>`
  };
  const svg = map[key] || map['globe'];
  return `<div class="${base}">${svg}</div>`;
}

const servicesGrid = document.getElementById('servicesGrid');
const searchInput = document.getElementById('searchInput');
const filterDharma = document.getElementById('filterDharma');
const activeFilters = document.getElementById('activeFilters');
const emptyState = document.getElementById('emptyState');
const dhOrder=["Pendidikan","Penelitian","Pengabdian","Pendukung"];
let allServices = [];

function accentColorClass(accent){
  switch(accent){ case 'accent-1': return 'text-[var(--accent-1)]'; case 'accent-2': return 'text-[var(--accent-2)]'; case 'accent-3': return 'text-[var(--accent-3)]'; case 'accent-4': return 'text-[var(--accent-4)]'; case 'accent-5': return 'text-[var(--accent-5)]'; default: return 'text-[var(--accent-1)]'; }
}
function renderCards(list){
  servicesGrid.innerHTML='';
  if(!list.length){ emptyState.classList.remove('hidden'); return; }
  emptyState.classList.add('hidden');
  const groups = dhOrder.map(dh=>({dh, items:list.filter(x=>x.dharma===dh)})).filter(g=>g.items.length);
  groups.forEach(g=>{
    const section = document.createElement('section');
    section.className='mb-8';
    section.innerHTML = `<h4 class="text-xl font-extrabold mb-4">${g.dh}</h4>`;
    const grid = document.createElement('div');
    grid.className = 'grid sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6';
    g.items.forEach(s=>{
      const aClass = accentColorClass(s.accent||'accent-1');
      const chip = `<span class="text-[11px] px-2 py-1 rounded-full chip" data-cat="${s.dharma}">${s.dharma}</span>`;
      const tag = s.tag ? `<span class="text-[11px] px-2 py-1 rounded-full border" style="background:linear-gradient(90deg,#e0e7ff,#d1fae5);color:#1e293b;border:1px solid rgba(15,23,42,.06)">${s.tag}</span>` : '';
      const icon = s.icon || 'globe';
      const card = document.createElement('article');
      card.className='card bg-white rounded-2xl border border-slate-200 p-6';
      card.innerHTML=`
        <div class="flex items-center justify-between">${chip}${tag}</div>
        <div class="mt-3 flex items-center gap-3">
          ${iconSVG(icon)}
          <div>
            <h4 class="font-semibold text-lg">${s.name}</h4>
            <p class="text-slate-600 text-sm">${s.description||''}</p>
          </div>
        </div>
        ${s.url ? `<a class="mt-4 inline-flex items-center gap-2 font-semibold ${aClass}" href="${s.url}" target="_blank" rel="noopener">Buka Layanan
          <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5h6m0 0v6m0-6L10 14"/></svg></a>` : ''}
      `;
      grid.appendChild(card);
    });
    section.appendChild(grid);
    servicesGrid.appendChild(section);
  });
}
function applyFilters(){
  const q = (searchInput.value||'').trim().toLowerCase(); const dh = filterDharma.value;
  activeFilters.innerHTML=''; if(dh && dh!=='all') activeFilters.innerHTML+=`<span class="text-xs px-2 py-1 rounded-full border border-slate-200 bg-white/70">Dharma: ${dh}</span>`; if(q) activeFilters.innerHTML+=`<span class="text-xs px-2 py-1 rounded-full border border-slate-200 bg-white/70">Kata kunci: ${q}</span>`;
  const filtered = allServices.filter(s=>{ const passQ = !q || (s.name?.toLowerCase().includes(q) || s.description?.toLowerCase().includes(q) || (s.tag||'').toLowerCase().includes(q)); const passD = dh==='all' || s.dharma===dh; return passQ && passD; });
  renderCards(filtered);
}
async function loadServices(){
  try{ const res=await fetch('api.php?action=list'); const json=await res.json(); if(!json.ok) throw new Error(json.error||'Gagal memuat data'); allServices=json.data||[]; applyFilters(); }
  catch(err){ console.error(err); servicesGrid.innerHTML='<div class="col-span-full text-center text-red-600">Gagal memuat layanan dari server.</div>'; }
}
searchInput.addEventListener('input', applyFilters);
filterDharma.addEventListener('change', applyFilters);
loadServices();

// Public FAQ
async function loadFAQPublic(){
  try{ const res=await fetch('api.php?action=faq_list'); const json=await res.json(); if(!json.ok) throw new Error(json.error||'Gagal memuat FAQ'); const wrap=document.getElementById('faqList'); wrap.innerHTML=''; json.data.forEach(f=>{ const el=document.createElement('details'); el.className='group bg-white border border-slate-200 rounded-2xl p-5'; el.innerHTML=`<summary class="flex items-center justify-between cursor-pointer list-none"><span class="font-semibold">${f.question}</span><svg class="w-5 h-5 transition group-open:rotate-180" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg></summary><p class="mt-3 text-slate-600">${f.answer}</p>`; wrap.appendChild(el); }); } catch(e){ console.error(e); }
}
loadFAQPublic();
</script>
</body>
</html>