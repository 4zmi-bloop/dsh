# UGM Digital Services Hub — XAMPP Ready (v1.2)

Fitur baru v1.2:
- **Layanan dikelompokkan per Dharma (cluster)** di user view, sambil tetap mendukung **Search** & **Filter Dharma**.
- **Footer kontak** kaya informasi (telepon, email, WA, jam layanan, alamat, tautan).
- **Icon pada kartu layanan** (konfigurable dari Admin). Pilihan: globe, book, graduation, flask, users, cog, bot, mail, map, shield.
- **Admin:** field **Icon** ditambahkan pada form & list; **CSV** kini `id,name,dharma,tag,description,url,accent,icon`.
- V1.1 tetap: Login admin (session), CRUD Services & FAQ, Import/Export CSV, FAQ dinamis di user view.

## Deploy XAMPP
1. Start Apache & MySQL.
2. phpMyAdmin → Import `schema.sql` → Go.
3. Salin folder ini ke `htdocs`, contoh `C:\xampp\htdocs\ugm-dsh`.
4. (Opsional) Edit kredensial DB di `db.php`, ganti password admin di `config.php`.
5. Buka:
   - User: `http://localhost/ugm-dsh/index.php`
   - Admin: `http://localhost/ugm-dsh/login.php` (default **admin/admin123**)

## CSV Format
- Services: `id,name,dharma,tag,description,url,accent,icon`
- FAQ: `id,question,answer,category`

> Catatan: produksi sebaiknya menambah CSRF token, rate limit, dan role-based auth.
