#!/usr/bin/env python3
"""Generator Laporan Final Project JobConnect (HTML -> Paged.js -> PDF).
Ubah anggota.json lalu jalankan:  python3 build.py && node render.js $PWD/laporan.html Laporan_Final_Project.pdf
"""
import html, json, re
from pathlib import Path

FP = Path('/home/claude/repo/Final-Project/FINAL_PROJECT_WEB_FRAMEWORK')
SRC = FP / '01_SOURCE_CODE/jobconnect'
SS = FP / '03_DOKUMENTASI/Screenshot'
CFG = json.loads(Path(__file__).with_name('anggota.json').read_text())
E = html.escape

def img(path):
    return 'file://' + str(path)

FIG = [0]; TAB = [0]
def figure(path, caption, width='100%', fid=None):
    FIG[0] += 1
    fid = fid or f'gbr{FIG[0]}'
    return f'<figure id="{fid}"><img src="{img(path)}" style="width:{width}"><figcaption>Gambar {FIG[0]}. {caption}</figcaption></figure>'

def table(head, rows, caption, cls='', widths=None):
    TAB[0] += 1
    cols = ''.join(f'<col style="width:{w}">' for w in widths) if widths else ''
    th = ''.join(f'<th>{h}</th>' for h in head)
    tr = ''.join('<tr>' + ''.join(f'<td>{c}</td>' for c in r) + '</tr>' for r in rows)
    return f'<div class="tbl" id="tab{TAB[0]}"><div class="tcap">Tabel {TAB[0]}. {caption}</div><table class="{cls}"><colgroup>{cols}</colgroup><thead><tr>{th}</tr></thead><tbody>{tr}</tbody></table></div>'

def snip(rel, start, end=None, lines=None, title=None):
    """Ambil potongan kode asli dari source code (agar laporan sesuai implementasi)."""
    text = (SRC / rel).read_text().splitlines()
    i = next(k for k, l in enumerate(text) if start in l)
    if end:
        j = next(k for k in range(i + 1, len(text)) if end in text[k]) + 1
    else:
        j = i + (lines or 15)
    code = '\n'.join(text[i:j])
    # rapikan indentasi
    ind = min((len(l) - len(l.lstrip()) for l in code.splitlines() if l.strip()), default=0)
    code = '\n'.join(l[ind:] for l in code.splitlines())
    return f'<div class="code"><div class="cfile">{E(title or rel)}</div><pre>{E(code)}</pre></div>'

A = CFG['anggota']

# ------------------------------------------------------------------ hasil uji
rows = []
for line in (SRC / 'tests/blackbox/hasil_pengujian.md').read_text().splitlines():
    if line.startswith('| ') and not line.startswith('| No') and '---' not in line:
        c = [x.strip() for x in line.strip('|').split('|')]
        rows.append([c[0], c[1], E(c[2]), E(c[3]), E(c[4]), '<span class="ok">Berhasil</span>' if 'Berhasil' in c[5] else '<span class="bad">Gagal</span>'])
N_TEST = len(rows); N_PASS = sum(1 for r in rows if 'ok' in r[5])

# ------------------------------------------------------------------ dokumen
H = []
H.append(f'''
<section class="cover">
  <div class="c1">LAPORAN FINAL PROJECT</div>
  <div class="c2">PEMROGRAMAN BERBASIS KERANGKA KERJA</div>
  <div class="c3">({E(CFG['kelas'])})</div>
  <div class="ctitle">JobConnect</div>
  <div class="csub">Sistem Informasi Lowongan Kerja Berbasis Framework Laravel</div>
  <div class="cmark"><div class="cicon">J</div></div>
  <div class="cby">Disusun oleh:</div>
  <table class="cmem">{''.join(f"<tr><td>{E(a['nama'])}</td><td>{E(a['nim'])}</td></tr>" for a in A)}</table>
  <div class="cdos">Dosen Pengampu:<br><b>{E(CFG['dosen'])}</b></div>
  <div class="cinst">DEPARTEMEN TEKNIK INFORMATIKA<br>FAKULTAS TEKNOLOGI ELEKTRO DAN INFORMATIKA CERDAS<br>INSTITUT TEKNOLOGI SEPULUH NOPEMBER<br>SURABAYA<br>{E(CFG['tahun'])}</div>
</section>
''')

H.append('''<section class="front">
<h1 class="nonum">KATA PENGANTAR</h1>
<p>Puji syukur kami panjatkan ke hadirat Tuhan Yang Maha Esa karena atas rahmat-Nya laporan Final Project mata kuliah Pemrograman Berbasis Kerangka Kerja yang berjudul <b>“JobConnect: Sistem Informasi Lowongan Kerja Berbasis Framework Laravel”</b> dapat diselesaikan dengan baik.</p>
<p>Laporan ini disusun sebagai dokumentasi tugas akhir mata kuliah dengan pendekatan <i>Project Based Learning</i> (PBL). Di dalamnya diuraikan proses pengembangan aplikasi mulai dari analisis kebutuhan, perancangan sistem (use case, activity diagram, ERD, dan antarmuka), implementasi menggunakan framework Laravel, MySQL, dan Bootstrap 5, hingga pengujian fungsional aplikasi.</p>
<p>Kami mengucapkan terima kasih kepada dosen pengampu mata kuliah atas bimbingan selama perkuliahan, serta kepada semua pihak yang telah membantu penyelesaian proyek ini. Kami menyadari laporan dan aplikasi ini masih memiliki kekurangan, sehingga kritik dan saran yang membangun sangat kami harapkan.</p>
<p class="sign">Surabaya, Desember ''' + E(CFG['tahun']) + '''<br><br>Tim Penyusun</p>
</section>
<section class="front">
<h1 class="nonum">DAFTAR ISI</h1>
<nav class="toc" id="toc"></nav>
</section>
<section class="front">
<h1 class="nonum">DAFTAR GAMBAR</h1>
<nav class="tof" id="tof"></nav>
<h1 class="nonum" style="margin-top:28pt">DAFTAR TABEL</h1>
<nav class="tof" id="tot"></nav>
</section>''')

# ================= BAB I
team_rows = [[str(i + 1), E(a['nama']), E(a['nim']), E(a['peran']), E(a['tugas'])] for i, a in enumerate(A)]
H.append(f'''<section class="bab first">
<h1><span>BAB I</span>PENDAHULUAN</h1>
<h2>1.1 Latar Belakang</h2>
<p>Proses rekrutmen tenaga kerja pada banyak perusahaan, terutama usaha kecil dan menengah, masih dilakukan secara terpisah-pisah: lowongan disebarkan melalui media sosial atau grup percakapan, berkas lamaran dikirim lewat surel, dan status seleksi tidak tercatat dengan rapi. Akibatnya pencari kerja tidak mengetahui perkembangan lamaran yang telah dikirim, sedangkan perusahaan kesulitan mengelola berkas pelamar yang menumpuk.</p>
<p>Di sisi lain, informasi lowongan yang beredar bebas juga rawan disalahgunakan, misalnya lowongan palsu yang meminta data pribadi atau biaya pendaftaran. Diperlukan sebuah platform terpusat yang tidak hanya mempertemukan pencari kerja dengan perusahaan, tetapi juga memastikan perusahaan yang memasang lowongan telah diverifikasi, berkas pelamar terlindungi, serta setiap perubahan status lamaran tercatat dan diinformasikan kepada pelamar.</p>
<p>Berdasarkan permasalahan tersebut, kami membangun <b>JobConnect</b>, sistem informasi lowongan kerja berbasis web menggunakan framework <b>Laravel</b> dengan basis data <b>MySQL</b> dan antarmuka <b>Bootstrap 5</b>. Penggunaan framework dipilih karena menyediakan struktur MVC, ORM, sistem autentikasi, validasi, dan perlindungan keamanan bawaan sehingga pengembangan lebih cepat, terstruktur, dan mudah dipelihara.</p>
<h2>1.2 Rumusan Masalah</h2>
<ol>
<li>Bagaimana merancang sistem informasi lowongan kerja yang melayani tiga peran pengguna, yaitu admin, perusahaan, dan pencari kerja?</li>
<li>Bagaimana mengimplementasikan fitur CRUD perusahaan dan lowongan, registrasi pencari kerja, lamaran kerja, serta status lamaran menggunakan framework Laravel dan MySQL?</li>
<li>Bagaimana menerapkan autentikasi, otorisasi berbasis peran, dan validasi data agar sistem aman dari penyalahgunaan?</li>
<li>Bagaimana menyajikan dashboard dan laporan yang membantu admin memantau aktivitas rekrutmen?</li>
</ol>
<h2>1.3 Tujuan</h2>
<ol>
<li>Membangun aplikasi web JobConnect berbasis Laravel 13 yang responsif di perangkat desktop maupun mobile.</li>
<li>Menyediakan alur rekrutmen yang lengkap: pemasangan lowongan, pelamaran dengan CV, seleksi berjenjang, hingga keputusan akhir yang tercatat riwayatnya.</li>
<li>Menerapkan praktik keamanan aplikasi web (OWASP) seperti hashing password, proteksi CSRF, pencegahan IDOR, validasi unggahan, dan rate limiting.</li>
<li>Menyediakan dashboard statistik dan laporan periodik yang dapat dicetak serta diekspor ke CSV.</li>
</ol>
<h2>1.4 Batasan Masalah</h2>
<ul>
<li>Aplikasi berbasis web dan diakses melalui peramban; tidak dibuat aplikasi mobile native.</li>
<li>Notifikasi dikirim di dalam aplikasi (<i>in-app notification</i>), belum melalui surel atau WhatsApp.</li>
<li>Berkas CV yang diterima hanya berformat PDF dengan ukuran maksimal 2 MB; logo perusahaan berformat JPG/PNG/WEBP maksimal 1 MB.</li>
<li>Verifikasi perusahaan dilakukan manual oleh admin berdasarkan data profil yang diisi perusahaan.</li>
<li>Data yang digunakan pada demo merupakan data contoh (<i>seeder</i>), bukan data perusahaan sebenarnya.</li>
</ul>
<h2>1.5 Manfaat</h2>
<ul>
<li><b>Pencari kerja:</b> mencari lowongan dari perusahaan terverifikasi, melamar dengan cepat menggunakan CV di profil, serta memantau status dan jadwal wawancara.</li>
<li><b>Perusahaan:</b> mengelola lowongan dan menyeleksi pelamar dalam satu dashboard beserta riwayat keputusan.</li>
<li><b>Admin:</b> menjaga kualitas platform melalui verifikasi perusahaan, moderasi lowongan, dan laporan aktivitas.</li>
<li><b>Tim pengembang:</b> menerapkan konsep framework (MVC, ORM, middleware, policy) dalam studi kasus nyata.</li>
</ul>
<h2>1.6 Anggota dan Pembagian Tugas</h2>
<p>Proyek dikerjakan secara berkelompok. Pembagian tugas setiap anggota ditunjukkan pada Tabel {TAB[0] + 1}.</p>
{table(['No', 'Nama', 'NIM', 'Peran', 'Kontribusi'], team_rows, 'Pembagian tugas anggota kelompok', widths=['6%', '20%', '15%', '19%', '40%'])}
</section>''')

# ================= BAB II
fr = [
 ('F-01', 'Registrasi akun', 'Tamu dapat mendaftar sebagai pencari kerja atau perusahaan. Peran admin tidak dapat didaftarkan dari halaman publik.'),
 ('F-02', 'Login & logout', 'Login dengan email dan password, dibatasi 5 percobaan gagal per menit; akun nonaktif ditolak.'),
 ('F-03', 'Hak akses berbasis peran', 'Setiap peran hanya dapat membuka menu dan data miliknya (admin, perusahaan, pencari kerja).'),
 ('F-04', 'Pencarian lowongan', 'Pencarian berdasarkan kata kunci, kategori, lokasi, tipe pekerjaan, sistem kerja, serta pengurutan.'),
 ('F-05', 'Detail lowongan & profil perusahaan', 'Halaman publik yang hanya menampilkan lowongan dibuka milik perusahaan terverifikasi.'),
 ('F-06', 'Profil & CV pencari kerja', 'Mengelola data diri, pendidikan, keahlian, dan mengunggah CV PDF yang disimpan secara privat.'),
 ('F-07', 'Melamar lowongan', 'Mengirim surat lamaran dengan CV profil atau CV baru; satu pelamar hanya dapat melamar satu kali per lowongan.'),
 ('F-08', 'Status & riwayat lamaran', 'Pelamar melihat progres dan riwayat status, serta dapat membatalkan lamaran yang belum final.'),
 ('F-09', 'Simpan lowongan', 'Pencari kerja menyimpan lowongan untuk dilamar nanti.'),
 ('F-10', 'Profil perusahaan', 'Perusahaan mengelola informasi dan logo perusahaan.'),
 ('F-11', 'CRUD lowongan', 'Perusahaan membuat, melihat, mengubah, menghapus, membuka, dan menutup lowongan. Perusahaan belum terverifikasi hanya dapat menyimpan draf.'),
 ('F-12', 'Seleksi pelamar', 'Perusahaan meninjau profil dan CV, lalu mengubah status sesuai alur (Terkirim → Direview → Wawancara → Diterima/Ditolak) beserta jadwal wawancara.'),
 ('F-13', 'Notifikasi', 'Sistem mengirim notifikasi saat ada lamaran baru, perubahan status, verifikasi, dan moderasi.'),
 ('F-14', 'Kelola pengguna', 'Admin menambah, mengubah, menghapus, serta mengaktifkan/menonaktifkan akun.'),
 ('F-15', 'Verifikasi perusahaan', 'Admin memverifikasi atau mencabut verifikasi perusahaan.'),
 ('F-16', 'Kelola kategori', 'Admin mengelola kategori lowongan (CRUD).'),
 ('F-17', 'Moderasi & pemantauan', 'Admin menutup/membuka/menghapus lowongan dan memantau seluruh data lamaran.'),
 ('F-18', 'Dashboard', 'Dashboard statistik yang berbeda untuk setiap peran, termasuk grafik.'),
 ('F-19', 'Laporan', 'Laporan rekrutmen per periode: rekap status, kategori, perusahaan & lowongan teratas; dapat dicetak (PDF) dan diekspor ke CSV.'),
]
nfr = [
 ('NF-01', 'Keamanan', 'Password di-hash bcrypt, proteksi CSRF, output Blade di-escape (XSS), query terparameter (SQL injection), policy untuk mencegah IDOR, CV di disk privat, validasi MIME unggahan, rate limiting.'),
 ('NF-02', 'Responsif', 'Tampilan menyesuaikan layar desktop, tablet, dan ponsel (Bootstrap 5 grid, sidebar off-canvas).'),
 ('NF-03', 'Integritas data', 'Foreign key, unique constraint, dan transaksi database untuk proses lamaran & perubahan status.'),
 ('NF-04', 'Kegunaan', 'Antarmuka berbahasa Indonesia, pesan validasi per isian, konfirmasi sebelum aksi berbahaya.'),
 ('NF-05', 'Kinerja', 'Paginasi pada daftar data dan eager loading relasi untuk menghindari masalah N+1 query.'),
 ('NF-06', 'Pemeliharaan', 'Struktur MVC, Form Request, Service class, dan Policy sehingga logika tidak menumpuk di controller.'),
 ('NF-07', 'Kompatibilitas', 'Berjalan pada PHP 8.3+, MySQL 8 / MariaDB 10.4+, dan peramban modern.'),
]
H.append(f'''<section class="bab">
<h1><span>BAB II</span>ANALISIS KEBUTUHAN DAN LANDASAN TEORI</h1>
<h2>2.1 Analisis Kebutuhan</h2>
<h3>2.1.1 Identifikasi Aktor</h3>
{table(['Aktor', 'Deskripsi'], [
 ['Tamu', 'Pengunjung yang belum login. Dapat mencari lowongan, melihat profil perusahaan, dan mendaftar.'],
 ['Pencari Kerja', 'Pengguna yang mencari pekerjaan. Mengelola profil & CV, melamar, menyimpan lowongan, dan memantau status lamaran.'],
 ['Perusahaan', 'Pihak perekrut. Mengelola profil perusahaan dan lowongan, serta menyeleksi pelamar.'],
 ['Admin', 'Pengelola platform. Mengelola pengguna, kategori, verifikasi perusahaan, moderasi lowongan, dan laporan.'],
], 'Aktor sistem JobConnect', widths=['22%', '78%'])}
<h3>2.1.2 Kebutuhan Fungsional</h3>
{table(['Kode', 'Kebutuhan', 'Keterangan'], [[a, b, c] for a, b, c in fr], 'Kebutuhan fungsional', widths=['10%', '25%', '65%'])}
<h3>2.1.3 Kebutuhan Non-Fungsional</h3>
{table(['Kode', 'Aspek', 'Keterangan'], [[a, b, c] for a, b, c in nfr], 'Kebutuhan non-fungsional', widths=['10%', '18%', '72%'])}
<h2>2.2 Landasan Teori</h2>
<h3>2.2.1 Framework dan Pola MVC</h3>
<p><i>Framework</i> adalah kerangka kerja berisi kumpulan pustaka dan aturan struktur kode yang dapat digunakan ulang sehingga pengembang tidak perlu membangun fungsi dasar dari awal. Kebanyakan framework web menerapkan pola <b>Model–View–Controller (MVC)</b>: <i>Model</i> merepresentasikan data dan aturan bisnis, <i>View</i> menangani tampilan, sedangkan <i>Controller</i> menerima permintaan pengguna, memanggil model, lalu memilih view yang ditampilkan. Pemisahan ini membuat kode lebih terorganisasi, mudah diuji, dan dapat dikerjakan paralel oleh anggota tim.</p>
<h3>2.2.2 Laravel</h3>
<p>Laravel adalah framework PHP sumber terbuka yang menerapkan MVC dan menyediakan banyak komponen siap pakai. Komponen yang digunakan pada proyek ini antara lain:</p>
<ul>
<li><b>Routing</b> – memetakan URL dan metode HTTP ke controller, termasuk <i>resource route</i> untuk CRUD dan <i>route model binding</i>.</li>
<li><b>Middleware</b> – lapisan penyaring permintaan, misalnya <code>auth</code>, <code>guest</code>, <code>throttle</code>, serta middleware kustom <code>role</code>.</li>
<li><b>Eloquent ORM</b> – pemetaan tabel ke kelas model beserta relasi (<code>hasOne</code>, <code>hasMany</code>, <code>belongsTo</code>, <code>belongsToMany</code>, <code>hasManyThrough</code>).</li>
<li><b>Migration & Seeder</b> – mendefinisikan skema database dalam kode PHP yang dapat dijalankan ulang, serta mengisi data contoh.</li>
<li><b>Blade</b> – templating engine dengan pewarisan layout, komponen, dan <i>auto-escaping</i> output.</li>
<li><b>Validation & Form Request</b> – validasi input deklaratif dengan pesan kesalahan yang dapat diterjemahkan.</li>
<li><b>Authorization (Gate & Policy)</b> – aturan hak akses terhadap objek data tertentu.</li>
<li><b>Filesystem</b> – abstraksi penyimpanan berkas, dengan disk privat (<code>local</code>) dan publik (<code>public</code>).</li>
</ul>
<h3>2.2.3 Bootstrap 5</h3>
<p>Bootstrap adalah framework CSS untuk membangun antarmuka responsif dengan sistem grid 12 kolom, komponen siap pakai (navbar, card, modal, form, tabel), dan utilitas. Bootstrap 5 tidak lagi bergantung pada jQuery sehingga interaksi menggunakan JavaScript murni.</p>
<h3>2.2.4 MySQL</h3>
<p>MySQL adalah sistem manajemen basis data relasional (RDBMS) yang menyimpan data dalam tabel dan menggunakan SQL. Fitur yang dimanfaatkan antara lain <i>foreign key constraint</i> untuk menjaga integritas relasi, indeks unik, tipe ENUM, dan transaksi (InnoDB) agar beberapa operasi dijalankan secara atomik.</p>
<h3>2.2.5 Autentikasi, Otorisasi, dan RBAC</h3>
<p>Autentikasi adalah proses memastikan identitas pengguna (misalnya login dengan email dan password), sedangkan otorisasi menentukan apa yang boleh dilakukan pengguna tersebut. <i>Role-Based Access Control</i> (RBAC) mengelompokkan hak akses berdasarkan peran. Pada JobConnect, otorisasi diterapkan dua lapis: middleware peran untuk membatasi kelompok halaman, dan policy untuk membatasi akses ke data milik pengguna lain.</p>
<h3>2.2.6 Keamanan Aplikasi Web (OWASP Top 10)</h3>
<p>OWASP Top 10 adalah daftar risiko keamanan aplikasi web yang paling kritis. Risiko yang ditangani pada proyek ini meliputi <i>Broken Access Control</i> (termasuk IDOR), <i>Injection</i> (SQL injection dan XSS), <i>Identification and Authentication Failures</i> (brute force), dan <i>Security Misconfiguration</i> (berkas sensitif yang dapat diakses publik).</p>
<h3>2.2.7 Pengujian Black-Box</h3>
<p>Pengujian black-box menguji fungsionalitas berdasarkan masukan dan keluaran tanpa melihat struktur kode internal. Setiap skenario memiliki masukan, hasil yang diharapkan, dan hasil aktual. Pada proyek ini pengujian black-box diotomasi dengan skrip yang mengirim permintaan HTTP seperti pengguna sungguhan.</p>
</section>''')

# ================= BAB III
uc_rows = [
 ['UC-01', 'Registrasi akun', 'Tamu', 'Memilih peran, mengisi data diri (dan data perusahaan bila perusahaan), menyetujui S&amp;K. Sistem memvalidasi lalu membuat akun & profil.'],
 ['UC-02', 'Login', 'Semua pengguna terdaftar', 'Mengisi email & password. Sistem memeriksa kredensial, status akun, dan batas percobaan lalu mengarahkan ke dashboard sesuai peran.'],
 ['UC-03', 'Mencari lowongan', 'Tamu, Pencari Kerja', 'Mengisi kata kunci dan filter. Sistem menampilkan lowongan terbuka milik perusahaan terverifikasi dengan paginasi.'],
 ['UC-04', 'Melamar lowongan', 'Pencari Kerja', 'Mengisi surat lamaran dan memilih CV. «include» memilih/unggah CV. Sistem menyimpan lamaran, riwayat, dan notifikasi dalam satu transaksi.'],
 ['UC-05', 'Membatalkan lamaran', 'Pencari Kerja', 'Hanya untuk lamaran berstatus Terkirim, Direview, atau Wawancara.'],
 ['UC-06', 'Kelola lowongan', 'Perusahaan', 'Membuat, mengubah, membuka/menutup, dan menghapus lowongan miliknya. Lowongan berpelamar tidak dapat dihapus.'],
 ['UC-07', 'Mengubah status lamaran', 'Perusahaan', 'Memilih status berikutnya yang diizinkan; «extend» menjadwalkan wawancara; «include» mengirim notifikasi ke pelamar.'],
 ['UC-08', 'Verifikasi perusahaan', 'Admin', 'Meninjau profil perusahaan, lalu memverifikasi atau mencabut verifikasi (lowongan dibuka otomatis ditutup bila dicabut).'],
 ['UC-09', 'Melihat & ekspor laporan', 'Admin', 'Memilih periode, melihat rekap, mencetak ke PDF, atau mengekspor CSV.'],
]
dd = [
 ['users', 'Akun semua pengguna dan perannya', 'id (PK), email (UQ), role, is_active', '1:1 companies / seeker_profiles; 1:N applications, saved_jobs, user_notifications'],
 ['companies', 'Profil perusahaan', 'id, user_id (FK, UQ), slug (UQ), is_verified', 'N:1 users; 1:N job_vacancies'],
 ['seeker_profiles', 'Profil & CV pencari kerja', 'id, user_id (FK, UQ), cv_path', 'N:1 users'],
 ['job_categories', 'Kategori lowongan', 'id, name (UQ), slug (UQ)', '1:N job_vacancies'],
 ['job_vacancies', 'Data lowongan kerja', 'id, company_id (FK), job_category_id (FK), slug (UQ), status, deadline', 'N:1 companies, job_categories; 1:N applications'],
 ['applications', 'Lamaran kerja', 'id, code (UQ), job_vacancy_id (FK), user_id (FK), status; UQ(job_vacancy_id, user_id)', 'N:1 job_vacancies, users; 1:N application_status_histories'],
 ['application_status_histories', 'Riwayat (audit trail) status lamaran', 'id, application_id (FK), status, changed_by (FK users)', 'N:1 applications, users'],
 ['saved_jobs', 'Pivot lowongan tersimpan', 'id, user_id (FK), job_vacancy_id (FK); UQ(user_id, job_vacancy_id)', 'Many-to-many users ↔ job_vacancies'],
 ['user_notifications', 'Notifikasi di dalam aplikasi', 'id, user_id (FK), title, read_at', 'N:1 users'],
]
H.append(f'''<section class="bab">
<h1><span>BAB III</span>PERANCANGAN SISTEM</h1>
<h2>3.1 Arsitektur Sistem</h2>
<p>JobConnect menggunakan arsitektur MVC Laravel. Permintaan dari peramban masuk melalui <i>router</i>, melewati middleware (sesi, CSRF, autentikasi, peran, rate limit), kemudian ditangani controller. Controller memanggil Form Request untuk validasi, Policy untuk otorisasi, Service untuk logika bisnis yang melibatkan beberapa tabel, dan Model Eloquent untuk akses database. Hasilnya dirender oleh view Blade menggunakan Bootstrap 5.</p>
<div class="arch">
 <div class="ab">Browser<br><small>HTML5 · Bootstrap 5 · JS</small></div><div class="aa">→</div>
 <div class="ab">Route + Middleware<br><small>auth · role · throttle · CSRF</small></div><div class="aa">→</div>
 <div class="ab">Controller<br><small>Form Request · Policy</small></div><div class="aa">→</div>
 <div class="ab">Service &amp; Model<br><small>ApplicationService · Eloquent</small></div><div class="aa">→</div>
 <div class="ab">MySQL<br><small>9 tabel aplikasi</small></div>
</div>
<p class="center small">Gambar arsitektur: alur permintaan pada aplikasi JobConnect (view Blade dikembalikan ke browser).</p>
<h2>3.2 Use Case Diagram</h2>
<p>Use case diagram pada Gambar {FIG[0] + 1} menggambarkan interaksi empat aktor dengan sistem. Aktor <i>Pencari Kerja</i>, <i>Perusahaan</i>, dan <i>Admin</i> merupakan generalisasi dari <i>Pengguna Terdaftar</i> sehingga mewarisi use case login, logout, kelola akun, dan notifikasi.</p>
{figure(FP / '03_DOKUMENTASI/UseCase.png', 'Use case diagram JobConnect')}
{table(['Kode', 'Use Case', 'Aktor', 'Deskripsi Singkat'], uc_rows, 'Deskripsi use case utama', widths=['9%', '20%', '17%', '54%'])}
<h2>3.3 Activity Diagram</h2>
<p>Gambar {FIG[0] + 1} menunjukkan alur utama sistem, yaitu proses melamar pekerjaan hingga keputusan akhir yang melibatkan pencari kerja, sistem, dan perusahaan. Gambar {FIG[0] + 2} menunjukkan alur verifikasi perusahaan dan publikasi lowongan yang melibatkan admin.</p>
{figure(FP / '03_DOKUMENTASI/ActivityDiagram.png', 'Activity diagram proses melamar pekerjaan hingga keputusan', '88%')}
{figure(FP / '03_DOKUMENTASI/ActivityDiagram_Lowongan.png', 'Activity diagram verifikasi perusahaan dan publikasi lowongan', '88%')}
<h2>3.4 Entity Relationship Diagram (ERD)</h2>
<p>Basis data terdiri atas 9 tabel aplikasi (di luar tabel sistem Laravel seperti <code>sessions</code>, <code>cache</code>, dan <code>jobs</code>), melebihi syarat minimal 5 tabel berelasi. ERD ditunjukkan pada Gambar {FIG[0] + 1}, sedangkan ringkasan kamus data pada Tabel {TAB[0] + 1}.</p>
{figure(FP / '02_DATABASE/ERD.png', 'Entity Relationship Diagram JobConnect')}
{table(['Tabel', 'Fungsi', 'Kolom Kunci', 'Relasi'], dd, 'Ringkasan kamus data', 'small', widths=['20%', '22%', '30%', '28%'])}
<h2>3.5 Alur Status Lamaran</h2>
<p>Status lamaran dirancang sebagai <i>state machine</i> sederhana agar perusahaan tidak dapat melompati tahap seleksi (misalnya langsung dari Terkirim ke Diterima). Aturan transisi disimpan pada konstanta <code>Application::TRANSITIONS</code> dan diperiksa di server.</p>
{table(['Status saat ini', 'Status berikutnya yang diizinkan', 'Pelaku'], [
 ['Terkirim (submitted)', 'Direview, Ditolak', 'Perusahaan'], ['Direview (reviewed)', 'Wawancara, Diterima, Ditolak', 'Perusahaan'],
 ['Wawancara (interview)', 'Diterima, Ditolak', 'Perusahaan'], ['Terkirim / Direview / Wawancara', 'Dibatalkan (withdrawn)', 'Pencari kerja'],
 ['Diterima, Ditolak, Dibatalkan', '— (status final)', '—']], 'Transisi status lamaran', widths=['32%', '43%', '25%'])}
<h2>3.6 Perancangan Antarmuka (UI/UX)</h2>
<p>Antarmuka dirancang dengan prinsip konsistensi, kejelasan status, dan kemudahan pada layar kecil. Warna utama <i>teal</i> (#0D9488) dipadukan dengan biru gelap (#0F172A) untuk kesan profesional dan tepercaya. Status lamaran diberi warna konsisten di seluruh halaman (abu-abu = Terkirim, biru = Direview, kuning = Wawancara, hijau = Diterima, merah = Ditolak).</p>
<ul>
<li><b>Layout publik</b> – navbar atas, hero dengan kotak pencarian, kartu lowongan dalam grid, dan footer.</li>
<li><b>Layout panel</b> – sidebar menu berbeda untuk setiap peran, topbar dengan lonceng notifikasi dan menu akun; di ponsel sidebar berubah menjadi menu geser.</li>
<li><b>Umpan balik</b> – alert sukses/gagal, pesan validasi di bawah setiap isian, penanda isian wajib (*), konfirmasi sebelum menghapus, dan tombol yang dinonaktifkan saat formulir dikirim.</li>
</ul>
{table(['Peran', 'Menu'], [
 ['Pencari Kerja', 'Dashboard · Profil &amp; CV · Cari Lowongan · Lamaran Saya · Lowongan Tersimpan · Notifikasi · Pengaturan Akun'],
 ['Perusahaan', 'Dashboard · Profil Perusahaan · Lowongan Saya · Pelamar · Notifikasi · Pengaturan Akun'],
 ['Admin', 'Dashboard · Pengguna · Perusahaan · Kategori · Lowongan · Lamaran · Laporan · Notifikasi · Pengaturan Akun']], 'Struktur menu per peran', widths=['22%', '78%'])}
</section>''')

# ================= BAB IV
crud = [
 ['Pengguna', 'Admin', '/admin/pengguna', '✓', '✓', '✓', '✓'],
 ['Perusahaan (profil & verifikasi)', 'Registrasi, Perusahaan, Admin', '/register, /perusahaan/profil, /admin/perusahaan', '✓', '✓', '✓', '✓ <small>(via hapus pengguna)</small>'],
 ['Kategori', 'Admin', '/admin/kategori', '✓', '✓', '✓', '✓'],
 ['Lowongan', 'Perusahaan, Admin', '/perusahaan/lowongan, /admin/lowongan', '✓', '✓', '✓', '✓'],
 ['Profil pencari kerja', 'Registrasi, Pencari kerja', '/register, /pencari-kerja/profil', '✓', '✓', '✓', '—'],
 ['Lamaran', 'Pencari kerja, Perusahaan', '/pencari-kerja/lamaran, /perusahaan/lamaran', '✓', '✓', '✓ <small>(status)</small>', '✓ <small>(batal)</small>'],
 ['Lowongan tersimpan', 'Pencari kerja', '/pencari-kerja/tersimpan', '✓', '✓', '—', '✓'],
 ['Notifikasi', 'Sistem, semua pengguna', '/notifikasi', '✓', '✓', '✓ <small>(dibaca)</small>', '—'],
]
sec = [
 ['Password', 'Disimpan dengan hash bcrypt melalui cast <code>hashed</code>; aturan minimal 8 karakter berisi huruf dan angka.'],
 ['Brute force', 'RateLimiter: 5 percobaan gagal per kombinasi email + IP per menit, serta limiter terpisah untuk login dan registrasi.'],
 ['Session fixation', 'Session ID diganti setelah login (<code>session()->regenerate()</code>) dan dihapus saat logout.'],
 ['CSRF', 'Semua formulir POST/PUT/PATCH/DELETE memakai token <code>@csrf</code>; permintaan tanpa token ditolak (HTTP 419).'],
 ['XSS', 'Seluruh output menggunakan <code>{{ }}</code> Blade yang otomatis di-escape; logo SVG ditolak karena dapat memuat skrip.'],
 ['SQL injection', 'Query memakai Eloquent/Query Builder dengan parameter binding; parameter filter divalidasi terhadap daftar nilai yang diizinkan.'],
 ['IDOR / Broken Access Control', 'Policy memeriksa kepemilikan data pada setiap akses lamaran, CV, dan lowongan; middleware peran membatasi kelompok halaman.'],
 ['Mass assignment', 'Model memakai <code>$fillable</code>; peran tidak dapat diubah setelah akun dibuat, dan role admin tidak dapat dipilih saat registrasi.'],
 ['Unggah berkas', 'Validasi ekstensi dan MIME asli (<code>mimetypes:application/pdf</code>), batas ukuran, nama berkas diacak; CV disimpan di disk privat dan hanya dikirim setelah lolos policy.'],
 ['Open redirect', 'Tautan notifikasi hanya diizinkan berupa path internal yang diawali "/".'],
 ['CSV / formula injection', 'Sel ekspor CSV yang diawali =, +, -, @ diberi awalan tanda kutip agar tidak dieksekusi sebagai rumus oleh Excel.'],
]
H.append(f'''<section class="bab">
<h1><span>BAB IV</span>IMPLEMENTASI SISTEM</h1>
<h2>4.1 Lingkungan dan Teknologi</h2>
{table(['Komponen', 'Teknologi'], [
 ['Framework backend', 'Laravel 13.35 (PHP 8.3)'], ['Basis data', 'MySQL 8 / MariaDB 10.11 (diuji), SQLite untuk pengembangan cepat'],
 ['Frontend', 'HTML5, CSS3, Bootstrap 5.3, Bootstrap Icons, JavaScript (vanilla), Chart.js 4'],
 ['Templating', 'Blade (layout publik, panel, dan autentikasi)'], ['Server pengembangan', 'php artisan serve / PHP built-in server'],
 ['Pengujian', f'Skrip black-box Python (requests) — {N_TEST} skenario'], ['Pengelolaan versi', 'Git &amp; GitHub']], 'Lingkungan pengembangan', widths=['30%', '70%'])}
<p>Secara keseluruhan aplikasi terdiri atas 64 route, 21 controller, 8 model, 9 migration, dan 54 view Blade, dengan sekitar 3.100 baris kode PHP dan 2.100 baris Blade.</p>
<h2>4.2 Struktur Proyek</h2>
<div class="code"><div class="cfile">Struktur folder utama (01_SOURCE_CODE/jobconnect)</div><pre>app/
├── Http/Controllers/        PublicController, AuthController, AccountController, CvController,
│   ├── Admin/               Dashboard, User, Company, Category, Vacancy, Application, Report
│   ├── Company/             Dashboard, Profile, Vacancy, Application
│   └── Seeker/              Dashboard, Profile, Application, SavedJob
├── Http/Middleware/EnsureRole.php     middleware peran
├── Http/Requests/VacancyRequest.php   Form Request lowongan
├── Models/                  User, Company, SeekerProfile, JobCategory, JobVacancy,
│                            Application, ApplicationStatusHistory, UserNotification
├── Policies/                ApplicationPolicy, JobVacancyPolicy
└── Services/ApplicationService.php    logika lamaran & status (transaksi)
database/migrations/         9 file migration
database/seeders/            DatabaseSeeder, SampleFilesSeeder, SamplePdf
resources/views/             layouts, partials, public, auth, seeker, company, admin, errors
routes/web.php               definisi route + grup middleware
tests/blackbox/              skrip pengujian black-box otomatis</pre></div>
<h2>4.3 Implementasi Database</h2>
<p>Skema dibuat menggunakan migration sehingga dapat dibuat ulang di MySQL dengan perintah <code>php artisan migrate</code>. Contoh migration tabel <code>applications</code> berikut menunjukkan penggunaan foreign key, ENUM status, dan <i>composite unique key</i> yang mencegah pelamar melamar dua kali pada lowongan yang sama.</p>
{snip('database/migrations/2026_11_01_000005_create_applications_table.php', "Schema::create('applications'", "$table->index('status');", title='database/migrations/..._create_applications_table.php')}
<p>Relasi antartabel didefinisikan pada model Eloquent. Model <code>JobVacancy</code> juga memiliki <i>query scope</i> <code>published()</code> yang memastikan halaman publik hanya menampilkan lowongan berstatus dibuka, belum melewati batas waktu, dan milik perusahaan terverifikasi.</p>
{snip('app/Models/JobVacancy.php', 'public function scopePublished', '    }', title='app/Models/JobVacancy.php')}
<p>Data contoh dibuat oleh <code>DatabaseSeeder</code> tanpa Faker agar relevan dengan konteks Indonesia: 1 admin, 6 perusahaan (5 terverifikasi), 8 pencari kerja beserta CV PDF, 8 kategori, 18 lowongan, 22 lamaran dengan 51 riwayat status, dan notifikasi. Hasil ekspor skema dan data tersedia pada berkas <code>02_DATABASE/database.sql</code>.</p>
<h2>4.4 Implementasi Backend</h2>
<h3>4.4.1 Route dan Middleware Peran</h3>
<p>Route dikelompokkan per peran dengan prefix dan middleware. Middleware <code>role</code> (kelas <code>EnsureRole</code>) menolak pengguna yang perannya tidak sesuai dan mengembalikannya ke dashboard miliknya.</p>
{snip('routes/web.php', "Route::middleware(['auth', 'role:company'])", 'Route::patch(\'/lamaran/{application}/status\'', title='routes/web.php (grup perusahaan)')}
{snip('app/Http/Middleware/EnsureRole.php', 'public function handle', '    }', title='app/Http/Middleware/EnsureRole.php')}
<h3>4.4.2 Autentikasi</h3>
{snip('app/Http/Controllers/AuthController.php', '// Batasi 5 percobaan', '$request->session()->regenerate();', title='app/Http/Controllers/AuthController.php (login)')}
<h3>4.4.3 Otorisasi dengan Policy</h3>
<p>Policy mencegah IDOR, yaitu upaya membuka data orang lain hanya dengan mengganti ID pada URL. Perusahaan hanya boleh mengakses lamaran untuk lowongan miliknya, dan pencari kerja hanya lamarannya sendiri.</p>
{snip('app/Policies/ApplicationPolicy.php', 'private function ownsVacancy', 'public function withdraw', title='app/Policies/ApplicationPolicy.php')}
<h3>4.4.4 Service dan Transaksi Database</h3>
<p>Proses perubahan status melibatkan tiga tabel (lamaran, riwayat, notifikasi), sehingga dijalankan di dalam <code>DB::transaction</code>. Jika salah satu langkah gagal, seluruh perubahan dibatalkan. Transisi yang tidak diizinkan ditolak sebelum transaksi dimulai.</p>
{snip('app/Services/ApplicationService.php', 'public function changeStatus', "            $vacancy = $application->vacancy()", title='app/Services/ApplicationService.php')}
<h3>4.4.5 Validasi dengan Form Request</h3>
<p>Validasi lowongan dipisahkan ke <code>VacancyRequest</code>. Sebelum validasi, format gaji seperti “7.500.000” dinormalisasi menjadi angka. Aturan <code>gte:salary_min</code> memastikan gaji maksimal tidak lebih kecil dari gaji minimal.</p>
{snip('app/Http/Requests/VacancyRequest.php', 'public function rules', '    }', title='app/Http/Requests/VacancyRequest.php')}
<h2>4.5 Implementasi CRUD</h2>
<p>Seluruh fitur CRUD terhubung langsung ke database MySQL melalui Eloquent. Tabel {TAB[0] + 1} merangkum operasi CRUD yang tersedia.</p>
{table(['Entitas', 'Pengguna', 'URL', 'C', 'R', 'U', 'D'], crud, 'Ringkasan operasi CRUD', 'small center-last', widths=['20%', '20%', '32%', '7%', '7%', '7%', '7%'])}
<h2>4.6 Implementasi Frontend</h2>
<p>View disusun dengan pewarisan layout Blade: <code>layouts/public</code> untuk halaman publik, <code>layouts/panel</code> untuk dashboard, dan <code>layouts/auth</code> untuk login/registrasi. Komponen berulang seperti kartu lowongan, badge status, timeline riwayat, dan logo perusahaan dibuat sebagai <i>partial</i>. Bootstrap 5 dipakai untuk grid responsif, sedangkan berkas <code>app.js</code> menangani konfirmasi hapus, validasi sisi klien, pencegahan submit ganda, penghitung karakter, format rupiah, pratinjau unggahan, dan menu sidebar di ponsel. Grafik dashboard dan laporan dibuat dengan Chart.js.</p>
<h2>4.7 Penerapan Keamanan</h2>
{table(['Ancaman', 'Penanganan pada JobConnect'], sec, 'Penerapan keamanan aplikasi', widths=['24%', '76%'])}
<h2>4.8 Tampilan Aplikasi</h2>
<h3>4.8.1 Halaman Publik</h3>
{figure(SS / '01-beranda.png', 'Halaman beranda', '92%')}
{figure(SS / '02-cari-lowongan.png', 'Halaman pencarian lowongan dengan filter', '92%')}
{figure(SS / '03-detail-lowongan.png', 'Halaman detail lowongan', '88%')}
{figure(SS / '07-registrasi.png', 'Halaman registrasi (pilihan peran perusahaan)', '88%')}
<h3>4.8.2 Pencari Kerja</h3>
{figure(SS / '10-seeker-dashboard.png', 'Dashboard pencari kerja', '88%')}
{figure(SS / '11-seeker-profil-cv.png', 'Halaman profil dan unggah CV', '88%')}
{figure(SS / '12-seeker-form-lamaran.png', 'Formulir lamaran kerja', '88%')}
{figure(SS / '14-seeker-detail-lamaran.png', 'Detail lamaran dengan progres, undangan wawancara, dan riwayat status', '88%')}
<h3>4.8.3 Perusahaan</h3>
{figure(SS / '20-company-dashboard.png', 'Dashboard perusahaan', '88%')}
{figure(SS / '22-company-lowongan.png', 'Daftar lowongan milik perusahaan', '88%')}
{figure(SS / '23-company-form-lowongan.png', 'Formulir tambah lowongan', '88%')}
{figure(SS / '26-company-jadwal-wawancara.png', 'Peninjauan lamaran dan perubahan status ke tahap wawancara', '88%')}
<h3>4.8.4 Admin</h3>
{figure(SS / '30-admin-dashboard.png', 'Dashboard admin dengan grafik', '88%')}
{figure(SS / '31-admin-pengguna.png', 'Kelola pengguna', '88%')}
{figure(SS / '34-admin-verifikasi-perusahaan.png', 'Verifikasi perusahaan', '88%')}
{figure(SS / '35-admin-kategori.png', 'Kelola kategori', '88%')}
{figure(SS / '38-admin-laporan.png', 'Halaman laporan dengan ekspor CSV dan cetak', '88%')}
</section>''')

# ================= BAB V
H.append(f'''<section class="bab">
<h1><span>BAB V</span>PENGUJIAN SISTEM</h1>
<h2>5.1 Metode Pengujian</h2>
<p>Pengujian menggunakan metode <b>black-box</b>. Agar dapat diulang secara konsisten, skenario uji dituangkan dalam skrip <code>tests/blackbox/blackbox_test.py</code> yang berperan sebagai pengguna: membuka halaman, mengambil token CSRF, mengirim formulir (termasuk unggah berkas), lalu memeriksa halaman hasil, pesan, dan kode status HTTP. Skrip juga menyertakan skenario keamanan seperti percobaan IDOR, SQL injection, XSS, unggah berkas berbahaya, brute force, dan CSV injection.</p>
{table(['Aspek', 'Keterangan'], [
 ['Lingkungan', 'PHP 8.3, Laravel 13.35, MariaDB 10.11 (kompatibel MySQL), Google Chrome'],
 ['Data awal', 'php artisan migrate:fresh --seed (data contoh)'],
 ['Cara menjalankan', 'python tests/blackbox/blackbox_test.py http://127.0.0.1:8000'],
 ['Jumlah skenario', f'{N_TEST} skenario: autentikasi, hak akses, pencarian, lamaran, lowongan, status, admin, laporan, keamanan'],
 ['Uji tampilan', 'Pemeriksaan manual di Chrome pada lebar 1366 px (desktop) dan 390 px (ponsel)']], 'Lingkungan pengujian', widths=['25%', '75%'])}
<h2>5.2 Skenario dan Hasil Pengujian</h2>
{table(['No', 'ID', 'Modul', 'Skenario', 'Hasil yang Diharapkan', 'Hasil'], rows, 'Hasil pengujian black-box', 'small test', widths=['5%', '10%', '13%', '33%', '29%', '10%'])}
<p>Seluruh <b>{N_PASS} dari {N_TEST} skenario</b> (100%) memberikan hasil sesuai harapan. Pengujian dijalankan dua kali, yaitu dengan basis data SQLite dan MariaDB/MySQL, dan keduanya lulus seluruhnya.</p>
<h2>5.3 Pengujian Validasi dan Hak Akses</h2>
{figure(SS / '27-company-validasi-lowongan.png', 'Pesan validasi saat data lowongan tidak sesuai aturan', '85%')}
{figure(SS / '17-akses-ditolak-role.png', 'Pencari kerja yang membuka halaman admin dikembalikan ke dashboard dengan pesan', '85%')}
{figure(SS / '18-akses-ditolak-idor.png', 'Halaman 403 saat mencoba membuka lamaran milik pengguna lain (IDOR)', '70%')}
<h2>5.4 Pengujian Responsif</h2>
<p>Tampilan diuji pada lebar layar ponsel (390 px). Grid kartu berubah menjadi satu kolom, formulir pencarian bertumpuk, dan sidebar panel berubah menjadi menu geser yang dibuka melalui tombol menu.</p>
<div class="row4">
<figure><img src="{img(SS / '40-mobile-beranda.png')}"><figcaption>Gambar {FIG[0] + 1}. Beranda (ponsel)</figcaption></figure>
<figure><img src="{img(SS / '41-mobile-lowongan.png')}"><figcaption>Gambar {FIG[0] + 2}. Pencarian (ponsel)</figcaption></figure>
<figure><img src="{img(SS / '42-mobile-dashboard.png')}"><figcaption>Gambar {FIG[0] + 3}. Dashboard (ponsel)</figcaption></figure>
<figure><img src="{img(SS / '43-mobile-menu.png')}"><figcaption>Gambar {FIG[0] + 4}. Menu geser (ponsel)</figcaption></figure>
</div>
<h2>5.5 Pembahasan</h2>
<p>Hasil pengujian menunjukkan bahwa seluruh kebutuhan fungsional F-01 sampai F-19 telah terpenuhi. Beberapa temuan selama pengembangan diperbaiki sebelum pengujian akhir, di antaranya: (1) pembatas percobaan login dan registrasi semula berbagi kuota yang sama karena middleware <code>throttle</code> bawaan menggunakan kunci IP saja, sehingga dipisah menjadi limiter bernama <code>login</code> dan <code>register</code>; (2) pesan penolakan akses hilang akibat dua kali pengalihan halaman, sehingga middleware diubah agar langsung mengarahkan ke dashboard peran; dan (3) URL logo perusahaan bergantung pada konfigurasi <code>APP_URL</code>, sehingga diganti menjadi URL relatif terhadap host yang sedang diakses.</p>
</section>''')
FIG[0] += 4

# ================= BAB VI
H.append(f'''<section class="bab">
<h1><span>BAB VI</span>KESIMPULAN DAN SARAN</h1>
<h2>6.1 Kesimpulan</h2>
<ol>
<li>Sistem informasi lowongan kerja <b>JobConnect</b> berhasil dibangun menggunakan Laravel 13, MySQL, dan Bootstrap 5 dengan tiga peran pengguna (admin, perusahaan, pencari kerja) serta akses publik untuk tamu.</li>
<li>Seluruh fitur wajib terpenuhi: CRUD perusahaan dan lowongan, registrasi pencari kerja, lamaran kerja, status lamaran, autentikasi, role, validasi, dashboard, dan laporan. Basis data terdiri atas 9 tabel aplikasi yang saling berelasi.</li>
<li>Alur status lamaran berbentuk state machine dengan riwayat (audit trail) dan notifikasi, sehingga proses seleksi transparan bagi pelamar dan tidak dapat dilompati oleh perusahaan.</li>
<li>Penerapan keamanan berlapis (hash password, CSRF, rate limit, policy anti-IDOR, penyimpanan CV privat, validasi MIME, pencegahan XSS, SQL injection, dan CSV injection) terbukti melalui pengujian.</li>
<li>Pengujian black-box otomatis terhadap {N_TEST} skenario menghasilkan tingkat keberhasilan 100% pada SQLite maupun MySQL/MariaDB, dan tampilan berfungsi baik pada desktop maupun ponsel.</li>
</ol>
<h2>6.2 Saran</h2>
<ol>
<li>Menambahkan notifikasi melalui surel atau WhatsApp menggunakan fitur <i>queue</i> Laravel agar pelamar tidak harus membuka aplikasi.</li>
<li>Menambahkan verifikasi email dan fitur lupa password.</li>
<li>Mengembangkan rekomendasi lowongan yang lebih cerdas, misalnya pencocokan keahlian dengan persyaratan menggunakan pembobotan TF-IDF.</li>
<li>Menyediakan REST API (Laravel Sanctum) untuk pengembangan aplikasi mobile.</li>
<li>Melengkapi pengujian otomatis dengan PHPUnit (feature test) dan menjalankannya secara otomatis melalui CI/CD di GitHub Actions.</li>
</ol>
</section>''')

H.append('''<section class="bab nonumbab">
<h1 class="nonum">DAFTAR PUSTAKA</h1>
<ol class="ref">
<li>Laravel. (2026). <i>Laravel Documentation</i>. Diakses dari https://laravel.com/docs</li>
<li>Bootstrap Team. (2025). <i>Bootstrap 5.3 Documentation</i>. Diakses dari https://getbootstrap.com/docs/5.3</li>
<li>Oracle Corporation. (2025). <i>MySQL 8.0 Reference Manual</i>. Diakses dari https://dev.mysql.com/doc/refman/8.0/en/</li>
<li>OWASP Foundation. (2021). <i>OWASP Top 10:2021</i>. Diakses dari https://owasp.org/Top10/</li>
<li>OWASP Foundation. (2024). <i>OWASP Cheat Sheet Series: File Upload, CSRF, Authorization</i>. Diakses dari https://cheatsheetseries.owasp.org</li>
<li>Chart.js Contributors. (2024). <i>Chart.js Documentation</i>. Diakses dari https://www.chartjs.org/docs</li>
<li>Pressman, R. S., &amp; Maxim, B. R. (2020). <i>Software Engineering: A Practitioner's Approach</i> (9th ed.). McGraw-Hill Education.</li>
<li>Sommerville, I. (2016). <i>Software Engineering</i> (10th ed.). Pearson.</li>
<li>Fowler, M. (2004). <i>UML Distilled: A Brief Guide to the Standard Object Modeling Language</i> (3rd ed.). Addison-Wesley.</li>
</ol>
</section>''')

H.append(f'''<section class="bab nonumbab">
<h1 class="nonum">LAMPIRAN</h1>
<h2 class="nonum">A. Cara Instalasi</h2>
<div class="code"><div class="cfile">Terminal</div><pre>git clone https://github.com/AchmdNaa/Pemrograman-Berbasis-Kerangka-Kerja.git
cd Pemrograman-Berbasis-Kerangka-Kerja/Final-Project/FINAL_PROJECT_WEB_FRAMEWORK/01_SOURCE_CODE/jobconnect
composer install
cp .env.example .env          # atur DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --seed    # atau impor 02_DATABASE/database.sql
php artisan storage:link
php artisan serve             # buka http://127.0.0.1:8000</pre></div>
<h2 class="nonum">B. Akun Demo</h2>
{table(['Peran', 'Email', 'Password'], [['Admin', 'admin@jobconnect.test', 'Password123'], ['Perusahaan', 'hr@nusantaradigital.test', 'Password123'], ['Pencari kerja', 'najwa@mail.test', 'Password123']], 'Akun demo aplikasi', widths=['25%', '45%', '30%'])}
<h2 class="nonum">C. Tautan</h2>
<ul><li>Repositori: https://github.com/AchmdNaa/Pemrograman-Berbasis-Kerangka-Kerja</li><li>Video demo: [tautan video]</li></ul>
</section>''')

CSS = Path(__file__).with_name('laporan.css').read_text()
doc = f'''<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Laporan Final Project JobConnect</title>
<style>{CSS}</style>
<script>
window.PagedConfig = {{ auto: true, before: () => buildLists(), after: () => {{ window.__pagedDone = true; }} }};
// Bangun daftar isi / gambar / tabel sebelum Paged.js memecah halaman
function buildLists() {{
  let n = 0;
  const toc = document.getElementById('toc');
  document.querySelectorAll('section.bab h1, section.bab h2, section.bab h3').forEach(h => {{
    if (!h.id) h.id = 'h' + (++n);
    const a = document.createElement('a');
    a.href = '#' + h.id; a.className = 'toc-' + h.tagName.toLowerCase();
    const txt = h.tagName === 'H1' && h.querySelector('span') ? h.querySelector('span').textContent + ' ' + h.childNodes[1].textContent : h.textContent;
    a.innerHTML = '<span class="tt"></span><span class="dots"></span>'; a.firstChild.textContent = txt;
    toc.appendChild(a);
  }});
  document.querySelectorAll('figure[id]').forEach(f => {{ const a = document.createElement('a'); a.href = '#' + f.id; a.innerHTML = '<span class="tt"></span><span class="dots"></span>'; a.firstChild.textContent = f.querySelector('figcaption').textContent; document.getElementById('tof').appendChild(a); }});
  document.querySelectorAll('.row4 figure').forEach((f, i) => {{ f.id = 'gm' + i; const a = document.createElement('a'); a.href = '#' + f.id; a.innerHTML = '<span class="tt"></span><span class="dots"></span>'; a.firstChild.textContent = f.querySelector('figcaption').textContent; document.getElementById('tof').appendChild(a); }});
  document.querySelectorAll('.tbl[id]').forEach(t => {{ const a = document.createElement('a'); a.href = '#' + t.id; a.innerHTML = '<span class="tt"></span><span class="dots"></span>'; a.firstChild.textContent = t.querySelector('.tcap').textContent; document.getElementById('tot').appendChild(a); }});
}}
</script>
<script src="paged.polyfill.js"></script>
</head><body>{''.join(H)}</body></html>'''
Path(__file__).with_name('laporan.html').write_text(doc)
print('ok', 'figures', FIG[0], 'tables', TAB[0], 'tests', N_TEST, N_PASS)
