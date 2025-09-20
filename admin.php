<?php require_once __DIR__.'/auth.php'; ensure_admin(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Admin — UGM Digital Services Hub</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900">
  <header class="sticky top-0 z-40 bg-white/80 backdrop-blur border-b border-slate-200/60">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <div class="flex items-center gap-3">
          <a href="index.php" class="text-sm font-semibold text-emerald-600">← Beranda</a>
          <h1 class="font-bold">Admin — Kelola Konten</h1>
        </div>
        <a href="logout.php" class="text-sm px-3 py-1.5 rounded-lg border">Logout</a>
      </div>
      <div class="pb-3 flex gap-2">
        <button id="tabServices" class="px-3 py-2 rounded-lg border bg-white">Services</button>
        <button id="tabFAQ" class="px-3 py-2 rounded-lg border">FAQ</button>
      </div>
    </div>
  </header>

  <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <!-- Services Box -->
    <div id="servicesBox">
      <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-xl font-bold">Tambah / Ubah Layanan</h2>
        <form id="serviceForm" class="grid md:grid-cols-2 gap-4 mt-4">
          <input type="hidden" id="id">
          <div><label class="text-sm font-medium">Nama Layanan</label><input id="name" class="mt-1 w-full rounded-lg border px-3 py-2" required></div>
          <div><label class="text-sm font-medium">Dharma</label><select id="dharma" class="mt-1 w-full rounded-lg border px-3 py-2" required><option value="">Pilih</option><option>Pendidikan</option><option>Penelitian</option><option>Pengabdian</option><option>Pendukung</option></select></div>
          <div><label class="text-sm font-medium">Tag</label><input id="tag" class="mt-1 w-full rounded-lg border px-3 py-2"></div>
          <div><label class="text-sm font-medium">URL</label><input id="url" class="mt-1 w-full rounded-lg border px-3 py-2" placeholder="https://..."></div>
          <div class="md:col-span-2"><label class="text-sm font-medium">Deskripsi</label><textarea id="description" class="mt-1 w-full rounded-lg border px-3 py-2" rows="3"></textarea></div>
          <div><label class="text-sm font-medium">Aksen Warna</label><select id="accent" class="mt-1 w-full rounded-lg border px-3 py-2"><option value="accent-1">accent-1</option><option value="accent-2">accent-2</option><option value="accent-3">accent-3</option><option value="accent-4">accent-4</option><option value="accent-5">accent-5</option></select></div>
          <div><label class="text-sm font-medium">Icon</label><select id="icon" class="mt-1 w-full rounded-lg border px-3 py-2">
              <option value="globe">globe</option><option value="book">book</option><option value="graduation">graduation</option><option value="flask">flask</option><option value="users">users</option><option value="cog">cog</option><option value="bot">bot</option><option value="mail">mail</option><option value="map">map</option><option value="shield">shield</option>
            </select></div>
          <div class="self-end flex gap-2"><button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-semibold">Simpan</button><button type="button" id="btnReset" class="px-4 py-2 rounded-lg border">Reset</button></div>
        </form>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200 p-6 mt-6">
        <div class="flex items-center justify-between">
          <h2 class="text-xl font-bold">Daftar Layanan</h2>
          <div class="flex gap-2">
            <input id="q" placeholder="Cari..." class="rounded-lg border px-3 py-2">
            <select id="fdharma" class="rounded-lg border px-3 py-2"><option value="all">Semua Dharma</option><option value="Pendidikan">Pendidikan</option><option value="Penelitian">Penelitian</option><option value="Pengabdian">Pengabdian</option><option value="Pendukung">Pendukung</option></select>
            <button id="btnReload" class="px-3 py-2 rounded-lg border">Reload</button>
          </div>
        </div>
        <div class="mt-4 overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-slate-100"><tr><th class="text-left p-2">#</th><th class="text-left p-2">Nama</th><th class="text-left p-2">Dharma</th><th class="text-left p-2">Tag</th><th class="text-left p-2">Icon</th><th class="text-left p-2">URL</th><th class="text-left p-2">Aksi</th></tr></thead>
            <tbody id="rows"></tbody>
          </table>
        </div>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200 p-6 mt-6" id="servicesCsvBox">
        <h2 class="text-lg font-bold">Import/Export CSV — Services</h2>
        <div class="mt-3 flex items-center gap-3">
          <form id="formImportServices" enctype="multipart/form-data" class="flex items-center gap-2">
            <input type="file" name="file" accept=".csv" class="border rounded p-1" required>
            <button class="px-3 py-2 rounded-lg border">Import</button>
          </form>
          <a href="api.php?action=services_export_csv" class="px-3 py-2 rounded-lg border">Export</a>
        </div>
        <p class="text-xs text-slate-500 mt-2">Format: id,name,dharma,tag,description,url,accent,icon</p>
      </div>
    </div>

    <!-- FAQ Box -->
    <div id="faqBox" class="hidden">
      <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <h2 class="text-xl font-bold">Kelola FAQ</h2>
        <form id="faqForm" class="grid md:grid-cols-2 gap-4 mt-4">
          <input type="hidden" id="fid">
          <div class="md:col-span-2"><label class="text-sm font-medium">Pertanyaan</label><input id="fquestion" class="mt-1 w-full rounded-lg border px-3 py-2" required></div>
          <div class="md:col-span-2"><label class="text-sm font-medium">Jawaban</label><textarea id="fanswer" class="mt-1 w-full rounded-lg border px-3 py-2" rows="3" required></textarea></div>
          <div><label class="text-sm font-medium">Kategori</label><input id="fcategory" class="mt-1 w-full rounded-lg border px-3 py-2" placeholder="Akun / Aplikasi / Akademik"></div>
          <div class="self-end flex gap-2"><button type="submit" class="px-4 py-2 rounded-lg bg-emerald-600 text-white font-semibold">Simpan</button><button type="button" id="fbtnReset" class="px-4 py-2 rounded-lg border">Reset</button></div>
        </form>
      </div>

      <div class="bg-white rounded-2xl border border-slate-200 p-6 mt-6">
        <div class="flex items-center gap-3">
          <input id="fq" placeholder="Cari FAQ..." class="rounded-lg border px-3 py-2">
          <button id="fbtnReload" class="px-3 py-2 rounded-lg border">Reload</button>
          <form id="formImportFAQ" enctype="multipart/form-data" class="flex items-center gap-2 ml-auto">
            <input type="file" name="file" accept=".csv" class="border rounded p-1" required>
            <button class="px-3 py-2 rounded-lg border">Import FAQ</button>
          </form>
          <a href="api.php?action=faq_export_csv" class="px-3 py-2 rounded-lg border">Export FAQ</a>
        </div>
        <div class="mt-4 overflow-x-auto">
          <table class="min-w-full text-sm">
            <thead class="bg-slate-100"><tr><th class="text-left p-2">#</th><th class="text-left p-2">Pertanyaan</th><th class="text-left p-2">Kategori</th><th class="text-left p-2">Aksi</th></tr></thead>
            <tbody id="frows"></tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

<script>
// Tabs
const tabServices=document.getElementById('tabServices'), tabFAQ=document.getElementById('tabFAQ');
const servicesBox=document.getElementById('servicesBox'), faqBox=document.getElementById('faqBox');
tabServices.addEventListener('click',()=>{ servicesBox.classList.remove('hidden'); faqBox.classList.add('hidden'); tabServices.classList.add('bg-white'); tabFAQ.classList.remove('bg-white'); });
tabFAQ.addEventListener('click',()=>{ faqBox.classList.remove('hidden'); servicesBox.classList.add('hidden'); tabFAQ.classList.add('bg-white'); tabServices.classList.remove('bg-white'); });

// Services CRUD
function fillForm(s){ document.getElementById('id').value=s?.id||''; document.getElementById('name').value=s?.name||''; document.getElementById('dharma').value=s?.dharma||''; document.getElementById('tag').value=s?.tag||''; document.getElementById('url').value=s?.url||''; document.getElementById('description').value=s?.description||''; document.getElementById('accent').value=s?.accent||'accent-1'; document.getElementById('icon').value=s?.icon||'globe'; }
async function loadTable(){ const q=document.getElementById('q').value||''; const dh=document.getElementById('fdharma').value||'all'; const res=await fetch(`api.php?action=list&q=${encodeURIComponent(q)}&dharma=${encodeURIComponent(dh)}`); const json=await res.json(); const tbody=document.getElementById('rows'); tbody.innerHTML=''; if(!json.ok) return; json.data.forEach((s,i)=>{ const tr=document.createElement('tr'); tr.className=i%2?'bg-white':'bg-slate-50/50'; tr.innerHTML=`<td class="p-2">${s.id}</td><td class="p-2">${s.name}</td><td class="p-2">${s.dharma}</td><td class="p-2">${s.tag||''}</td><td class="p-2">${s.icon||'globe'}</td><td class="p-2"><a class="text-blue-600 underline" href="${s.url||'#'}" target="_blank" rel="noopener">Link</a></td><td class="p-2 space-x-2"><button class="px-2 py-1 rounded border" onclick='onEdit(${JSON.stringify(s).replace(/'/g,"&#39;")})'>Edit</button><button class="px-2 py-1 rounded border" onclick='onDelete(${s.id})'>Hapus</button></td>`; tbody.appendChild(tr); }); }
function onEdit(s){ fillForm(s); window.scrollTo({top:0, behavior:'smooth'}); }
async function onDelete(id){ if(!confirm('Hapus layanan ini?')) return; const res=await fetch('api.php?action=delete',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})}); const json=await res.json(); if(json.ok){ await loadTable(); alert('Terhapus'); } else alert(json.error||'Gagal hapus'); }
document.getElementById('btnReset').addEventListener('click', ()=> fillForm(null));
document.getElementById('serviceForm').addEventListener('submit', async (e)=>{ e.preventDefault(); const payload={ id:document.getElementById('id').value||undefined, name:document.getElementById('name').value.trim(), dharma:document.getElementById('dharma').value, tag:document.getElementById('tag').value.trim(), url:document.getElementById('url').value.trim(), description:document.getElementById('description').value.trim(), accent:document.getElementById('accent').value, icon:document.getElementById('icon').value }; const action=payload.id?'update':'create'; const res=await fetch('api.php?action='+action,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)}); const json=await res.json(); if(json.ok){ fillForm(null); await loadTable(); alert('Tersimpan'); } else alert(json.error||'Gagal menyimpan'); });
document.getElementById('btnReload').addEventListener('click', loadTable);
document.getElementById('q').addEventListener('input', loadTable);
document.getElementById('fdharma').addEventListener('change', loadTable);

// CSV Import Services
document.getElementById('formImportServices').addEventListener('submit', async (e)=>{ e.preventDefault(); const fd=new FormData(e.target); const res=await fetch('api.php?action=services_import_csv',{method:'POST',body:fd}); const json=await res.json(); if(json.ok){ alert('Imported: '+json.data.imported); loadTable(); } else alert(json.error||'Gagal import'); });

// FAQ CRUD
function ffillForm(r){ document.getElementById('fid').value=r?.id||''; document.getElementById('fquestion').value=r?.question||''; document.getElementById('fanswer').value=r?.answer||''; document.getElementById('fcategory').value=r?.category||''; }
async function loadFAQ(){ const q=document.getElementById('fq').value||''; const res=await fetch('api.php?action=faq_list&q='+encodeURIComponent(q)); const json=await res.json(); const tbody=document.getElementById('frows'); tbody.innerHTML=''; if(!json.ok) return; json.data.forEach((r,i)=>{ const tr=document.createElement('tr'); tr.className=i%2?'bg-white':'bg-slate-50/50'; tr.innerHTML=`<td class="p-2">${r.id}</td><td class="p-2">${r.question}</td><td class="p-2">${r.category||''}</td><td class="p-2 space-x-2"><button class="px-2 py-1 rounded border" onclick='onFEdit(${JSON.stringify(r).replace(/'/g,"&#39;")})'>Edit</button><button class="px-2 py-1 rounded border" onclick='onFDelete(${r.id})'>Hapus</button></td>`; tbody.appendChild(tr); }); }
function onFEdit(r){ ffillForm(r); window.scrollTo({top:0, behavior:'smooth'}); }
async function onFDelete(id){ if(!confirm('Hapus FAQ ini?')) return; const res=await fetch('api.php?action=faq_delete',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({id})}); const json=await res.json(); if(json.ok){ await loadFAQ(); alert('Terhapus'); } else alert(json.error||'Gagal hapus'); }
document.getElementById('fbtnReset').addEventListener('click', ()=> ffillForm(null));
document.getElementById('faqForm').addEventListener('submit', async (e)=>{ e.preventDefault(); const payload={ id:document.getElementById('fid').value||undefined, question:document.getElementById('fquestion').value.trim(), answer:document.getElementById('fanswer').value.trim(), category:document.getElementById('fcategory').value.trim() }; const action=payload.id?'faq_update':'faq_create'; const res=await fetch('api.php?action='+action,{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(payload)}); const json=await res.json(); if(json.ok){ ffillForm(null); await loadFAQ(); alert('Tersimpan'); } else alert(json.error||'Gagal menyimpan'); });
document.getElementById('fbtnReload').addEventListener('click', loadFAQ);
document.getElementById('fq').addEventListener('input', loadFAQ);

// CSV Import FAQ
document.getElementById('formImportFAQ').addEventListener('submit', async (e)=>{ e.preventDefault(); const fd=new FormData(e.target); const res=await fetch('api.php?action=faq_import_csv',{method:'POST',body:fd}); const json=await res.json(); if(json.ok){ alert('Imported FAQ: '+json.data.imported); loadFAQ(); } else alert(json.error||'Gagal import'); });

loadTable(); loadFAQ();
</script>
</body>
</html>