#!/usr/bin/env python3
"""
Pengujian black-box otomatis JobConnect (end-to-end lewat HTTP).

Cara pakai (database harus baru di-seed):
    php artisan migrate:fresh --seed
    php artisan serve            # atau: php -S 127.0.0.1:8000 -t public
    pip install requests
    python tests/blackbox/blackbox_test.py http://127.0.0.1:8000

Hasil: tabel di terminal + file hasil_pengujian.md di folder ini.
"""
import datetime
import html
import re
import sys
import time
from pathlib import Path

import requests

BASE = (sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8000").rstrip("/")
PASSWORD = "Password123"
RESULTS = []
STAMP = str(int(time.time()))[-6:]
FUTURE = (datetime.date.today() + datetime.timedelta(days=90)).isoformat()  # batas lamaran valid (< 1 tahun)
INTERVIEW = (datetime.date.today() + datetime.timedelta(days=7)).isoformat() + "T10:00"


class Client:
    def __init__(self):
        self.s = requests.Session()
        self.s.trust_env = False  # abaikan proxy sistem

    def get(self, path, **kw):
        return self.s.get(BASE + path, **kw)

    def token(self, path="/login"):
        r = self.get(path)
        m = re.search(r'name="csrf-token" content="([^"]+)"', r.text) or re.search(r'name="_token" value="([^"]+)"', r.text)
        return m.group(1) if m else ""

    def post(self, path, data=None, files=None, page="/", method=None, follow=True):
        data = dict(data or {})
        data["_token"] = self.token(page)
        if method:
            data["_method"] = method
        return self.s.post(BASE + path, data=data, files=files, allow_redirects=follow)

    def login(self, email, password=PASSWORD):
        return self.post("/login", {"email": email, "password": password}, page="/login")


def text(r):
    """Ambil teks yang terlihat (alert, pesan validasi) dari HTML."""
    return html.unescape(re.sub(r"<[^>]+>", " ", r.text))


def path_of(r):
    return r.url.replace(BASE, "") or "/"


def check(tid, module, scenario, expected, ok, actual=""):
    RESULTS.append((tid, module, scenario, expected, "Berhasil" if ok else "GAGAL", actual))
    print(f"[{'PASS' if ok else 'FAIL'}] {tid} {scenario}" + ("" if ok else f"  -> {actual}"))


def find_slug(r, pattern):
    m = re.search(r'href="' + re.escape(BASE) + r'/lowongan/([a-z0-9-]*' + pattern + r'[a-z0-9-]*)"', r.text)
    return m.group(1) if m else None


def first_app_id(r, prefix):
    m = re.search(re.escape(BASE) + prefix + r"/(\d+)", r.text)
    return m.group(1) if m else None


PDF = b"%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Kids[]/Count 0>>endobj\ntrailer<</Root 1 0 R>>\n%%EOF\n"

def options(html_text, name):
    """Ambil opsi <select name=...> → {teks: value}."""
    m = re.search(r'<select[^>]*name="' + re.escape(name) + r'"[^>]*>(.*?)</select>', html_text, re.S)
    return {html.unescape(t.strip()): v for v, t in re.findall(r'<option value="([^"]+)"[^>]*>([^<]+)</option>', m.group(1))} if m else {}


def ids_from(r, prefix):
    return re.findall(re.escape(BASE) + prefix + r"/(\d+)\"", r.text)


# =====================================================================
# 1. Autentikasi (A1, US1)
# =====================================================================
g = Client()
r = g.get("/pencari-kerja/dashboard")
check("AUTH-01", "Autentikasi", "Tamu membuka dashboard pencari kerja", "Diarahkan ke halaman login", path_of(r) == "/login", path_of(r))
r = g.login("najwa@mail.test", "salah123")
check("AUTH-02", "Autentikasi", "Login dengan password salah (US1)", "Muncul pesan 'Email atau password salah'", "Email atau password salah" in text(r), path_of(r))
r = g.post("/login", {"email": "bukan-email", "password": ""}, page="/login")
check("AUTH-03", "Validasi", "Login dengan format email salah & password kosong", "Pesan validasi berbahasa Indonesia", "wajib diisi" in text(r), path_of(r))
b = Client()
for _ in range(6):
    r = b.login("brute@mail.test", "tebak123")
check("AUTH-04", "Keamanan", "6x login gagal berturut-turut (brute force)", "Login diblokir sementara (rate limit)", "Terlalu banyak percobaan" in text(r), text(r)[:80])
r = g.s.post(BASE + "/login", data={"email": "najwa@mail.test", "password": PASSWORD})
check("AUTH-05", "Keamanan", "POST login tanpa token CSRF", "Ditolak dengan HTTP 419", r.status_code == 419, r.status_code)

reg = Client()
r = reg.post("/register", {"role": "seeker", "name": "Tes", "email": "tes@mail", "phone": "123", "password": "abc", "password_confirmation": "xyz"}, page="/register")
t = text(r).lower()
check("AUTH-06", "Validasi", "Registrasi: HP salah, password < 8 karakter & beda konfirmasi, S&K tidak dicentang (US1)", "Pesan validasi per field", all(k in t for k in ["format nomor hp", "konfirmasi password", "syarat"]), "")
r = reg.post("/register", {"role": "seeker", "name": "Achmad Najwa", "email": "najwa@mail.test", "phone": "081234567890", "password": "Rahasia123", "password_confirmation": "Rahasia123", "terms": "1"}, page="/register")
check("AUTH-07", "Validasi", "Registrasi dengan email yang sudah terdaftar (US1: email unik)", "Pesan 'Email sudah terdaftar'", "sudah terdaftar" in text(r), path_of(r))
seeker_email = f"pelamar{STAMP}@mail.test"
new = Client()
r = new.post("/register", {"role": "seeker", "name": "=HYPERLINK(\"http://evil.test\")", "email": seeker_email, "phone": "081298765432", "password": "Rahasia123", "password_confirmation": "Rahasia123", "terms": "1"}, page="/register")
check("AUTH-08", "Registrasi", "Registrasi pencari kerja dengan data valid", "Akun dibuat, otomatis login, ke halaman Profil & Skill", path_of(r) == "/pencari-kerja/profil" and "Registrasi berhasil" in text(r), path_of(r))
comp_email = f"hr{STAMP}@perusahaan.test"
nc = Client()
r = nc.post("/register", {"role": "company", "name": "Rina HRD", "email": comp_email, "phone": "081211112222", "password": "Rahasia123", "password_confirmation": "Rahasia123", "terms": "1"}, page="/register")
check("AUTH-09", "Validasi", "Registrasi perusahaan tanpa nama, industri, kota", "Pesan wajib diisi untuk data perusahaan", all(k in text(r).lower() for k in ["nama perusahaan wajib", "industri wajib", "kota wajib"]), "")
regpage = nc.get("/register?role=company").text
ind, cit = options(regpage, "industry_id"), options(regpage, "city_id")
r = nc.post("/register", {"role": "company", "name": "Rina HRD", "email": comp_email, "phone": "081211112222", "password": "Rahasia123", "password_confirmation": "Rahasia123", "terms": "1",
                          "company_name": f"PT Uji Coba {STAMP}", "industry_id": ind["Teknologi Informasi"], "city_id": cit["Surabaya"]}, page="/register")
check("AUTH-10", "Registrasi", "Registrasi perusahaan dengan data valid", "Akun dibuat, status menunggu verifikasi", path_of(r) == "/perusahaan/profil" and "Menunggu verifikasi" in text(r), path_of(r))
r = g.post("/register", {"role": "admin", "name": "Hacker", "email": f"x{STAMP}@mail.test", "phone": "081200000000", "password": "Rahasia123", "password_confirmation": "Rahasia123", "terms": "1"}, page="/register")
check("AUTH-11", "Keamanan", "Registrasi dengan role=admin (manipulasi form)", "Ditolak validasi", "/admin" not in path_of(r) and "tidak valid" in text(r), path_of(r))

fp = Client()
r = fp.post("/lupa-password", {"email": "budi.wibowo@mail.test"}, page="/lupa-password")
r = fp.post("/lupa-password", {"email": seeker_email}, page="/lupa-password")
link = re.search(r'href="([^"]*/reset-password/[^"]+)"', r.text)
check("AUTH-12", "Reset Password", "Minta tautan reset password (A1)", "Pesan terkirim + tautan reset (mode pengembangan)", "tautan reset password telah dikirim" in text(r) and link is not None, "")
if link:
    rp = html.unescape(link.group(1)).replace(BASE, "")
    token = re.search(r"/reset-password/([^?]+)", rp).group(1)
    r = fp.post("/reset-password", {"token": token, "email": seeker_email, "password": "BaruSekali99", "password_confirmation": "BaruSekali99"}, page=rp)
    r2 = Client().login(seeker_email, "BaruSekali99")
    check("AUTH-13", "Reset Password", "Simpan password baru lewat tautan reset", "Password berubah, bisa login dengan password baru", "berhasil direset" in text(r) and path_of(r2) == "/pencari-kerja/dashboard", path_of(r2))
    r = fp.post("/reset-password", {"token": token, "email": seeker_email, "password": "LagiLagi123", "password_confirmation": "LagiLagi123"}, page=rp)
    check("AUTH-14", "Keamanan", "Memakai ulang tautan reset yang sudah dipakai", "Ditolak: tautan tidak valid", "tidak valid" in text(r), "")
    new = Client(); new.login(seeker_email, "BaruSekali99")

# =====================================================================
# 2. Hak akses (A2)
# =====================================================================
s1 = Client(); s1.login("najwa@mail.test")
co = Client(); co.login("hr@nusantaradigital.test")
ad = Client(); ad.login("admin@jobconnect.test")
s2 = Client(); s2.login("hendra.setiawan@mail.test")
r = s1.get("/admin/dashboard")
check("ROLE-01", "Hak Akses", "Pencari kerja membuka /admin/dashboard", "Ditolak, kembali ke dashboard sendiri + pesan", path_of(r) == "/pencari-kerja/dashboard" and "tidak memiliki akses" in text(r), path_of(r))
r = co.get("/pencari-kerja/lamaran")
check("ROLE-02", "Hak Akses", "Perusahaan membuka menu pencari kerja", "Ditolak, kembali ke dashboard perusahaan", path_of(r) == "/perusahaan/dashboard", path_of(r))
r = s1.get("/admin/master/skill")
check("ROLE-03", "Hak Akses", "Pencari kerja membuka data master admin", "Ditolak", path_of(r) == "/pencari-kerja/dashboard", path_of(r))
own_id = ids_from(s1.get("/pencari-kerja/lamaran"), "/pencari-kerja/lamaran")[0]
other_id = ids_from(s2.get("/pencari-kerja/lamaran"), "/pencari-kerja/lamaran")[0]
r = s1.get(f"/pencari-kerja/lamaran/{other_id}")
check("ROLE-04", "Keamanan (IDOR)", "Pencari kerja membuka lamaran orang lain dengan mengganti ID di URL", "HTTP 403", r.status_code == 403, r.status_code)
r = s1.get(f"/cv/lamaran/{other_id}")
check("ROLE-05", "Keamanan (IDOR)", "Pencari kerja mengunduh CV pelamar lain", "HTTP 403", r.status_code == 403, r.status_code)
r = s1.get(f"/cv/lamaran/{own_id}")
check("ROLE-06", "Hak Akses", "Pencari kerja mengunduh CV lamarannya sendiri", "HTTP 200, file PDF", r.status_code == 200 and r.headers.get("content-type", "").startswith("application/pdf"), r.headers.get("content-type"))
co_ids = set(ids_from(co.get("/perusahaan/lamaran"), "/perusahaan/lamaran"))
foreign = next(i for i in ids_from(ad.get("/admin/lamaran"), "/admin/lamaran") if i not in co_ids)
r = co.get(f"/perusahaan/lamaran/{foreign}")
check("ROLE-07", "Keamanan (IDOR)", "Perusahaan membuka lamaran untuk lowongan perusahaan lain", "HTTP 403", r.status_code == 403, foreign)
other_slug = find_slug(g.get("/lowongan?q=Data+Engineer"), "data-engineer")
r = co.get(f"/perusahaan/lowongan/{other_slug}/edit")
check("ROLE-08", "Keamanan (IDOR)", "Perusahaan membuka form edit lowongan perusahaan lain", "HTTP 403", r.status_code == 403, r.status_code)
r = co.get(f"/perusahaan/lowongan/{other_slug}/kandidat")
check("ROLE-10", "Keamanan (IDOR)", "Perusahaan membuka rekomendasi kandidat untuk lowongan perusahaan lain", "HTTP 403", r.status_code == 403, r.status_code)
r = g.get("/storage/cvs/contoh-achmad-najwa-1.pdf")
check("ROLE-09", "Keamanan", "Mengakses file CV langsung lewat URL /storage", "Tidak ditemukan (CV di disk privat)", r.status_code == 404, r.status_code)

# =====================================================================
# 3. Pencarian lowongan (A7)
# =====================================================================
jobs_page = g.get("/lowongan").text
cities = options(jobs_page, "city")
r = g.get("/lowongan?q=Kotlin")
check("PUB-01", "Pencarian", "Cari lowongan dengan kata kunci 'Kotlin'", "Lowongan Mobile Developer tampil, lowongan Data tidak", (lambda L: L and all("mobile" in x for x in L))(set(re.findall(re.escape(BASE) + r"/lowongan/([a-z0-9-]+)\"", r.text))), "")
r = g.get(f"/lowongan?city={cities['Surabaya']}")
cards = re.findall(r'bi-geo-alt"></i> ([^<]+)</span>', r.text)
check("PUB-02", "Pencarian", "Filter kota = Surabaya", "Semua hasil berlokasi di Surabaya", cards and all(c.strip() == "Surabaya" for c in cards), set(cards))
r = g.get("/lowongan?type=internship")
check("PUB-03", "Pencarian", "Filter tipe kerja = Magang", "Semua hasil bertipe Magang", "Magang" in r.text and "Penuh Waktu</span>" not in r.text, "")
r = g.get("/lowongan?salary=15.000.000")
sal = [int(x.replace('.', '')) for x in re.findall(r'– Rp([\d.]+)</div>', r.text)]
check("PUB-04", "Pencarian", "Filter gaji minimal Rp15.000.000", "Gaji maksimal semua hasil ≥ Rp15.000.000", sal and min(sal) >= 15000000, sal[:5])
r = g.get("/lowongan?category=data-scientist&mode=remote")
check("PUB-05", "Pencarian", "Filter kategori pekerjaan + sistem kerja", "Halaman tampil tanpa error", r.status_code == 200, r.status_code)
r = g.get("/lowongan?q=%27+OR+1%3D1+--")
check("PUB-06", "Keamanan (SQLi)", "Pencarian dengan payload ' OR 1=1 --", "Tidak error, 0 hasil", r.status_code == 200 and "Lowongan tidak ditemukan" in r.text, r.status_code)
r = g.get("/lowongan?city=99999")
check("PUB-07", "Validasi", "Parameter kota yang tidak ada (city=99999)", "Ditolak validasi, tidak error 500", r.status_code != 500, r.status_code)
r = g.get("/daftar-perusahaan/pt-startup-baru-sejahtera")
check("PUB-08", "Hak Akses", "Halaman perusahaan belum terverifikasi dibuka publik", "HTTP 404", r.status_code == 404, r.status_code)

# =====================================================================
# 4. Pencari kerja: profil, skill, lamaran (A6, A8, US2, US5)
# =====================================================================
slug_open = find_slug(g.get("/lowongan?q=Backend"), "backend-developer-pt-nusantara")
r = new.get(f"/pencari-kerja/lowongan/{slug_open}/lamar")
check("SEEK-01", "Lamaran", "Pencari kerja baru (profil kosong) mencoba melamar", "Diarahkan ke profil + pesan 'Lengkapi profil'", path_of(r) == "/pencari-kerja/profil" and "Lengkapi profil" in text(r), path_of(r))
prof_page = new.get("/pencari-kerja/profil").text
edus, pcities = options(prof_page, "education_id"), options(prof_page, "city_id")
skills = options(prof_page, "skills[__I__][skill_id]")
prof = {"headline": "", "city_id": pcities["Surabaya"], "education_id": edus["S1 Teknik Informatika"], "seeker_type": "fresh_graduate", "years_experience": "0", "gpa": "4,50"}
r = new.post("/pencari-kerja/profil", prof, page="/pencari-kerja/profil", method="PUT")
check("SEEK-02", "Validasi", "Simpan profil tanpa judul profil dan IPK 4,50", "Pesan judul wajib diisi & IPK antara 0–4", "judul profil wajib" in text(r).lower() and "IPK harus antara" in text(r), "")
prof.update({"headline": "Junior Backend Developer", "gpa": "3,65", "graduation_year": "2026", "expected_salary": "6.000.000"})
r = new.post("/pencari-kerja/profil", prof, files={"cv": ("cv.pdf", b"<?php system($_GET['c']); ?>", "application/pdf")}, page="/pencari-kerja/profil", method="PUT")
check("SEEK-03", "Keamanan (Upload)", "Unggah file PHP yang dinamai cv.pdf", "Ditolak (isi file bukan PDF)", "Profil berhasil disimpan" not in text(r), "")
r = new.post("/pencari-kerja/profil", prof, files={"cv": ("CV Saya.pdf", PDF, "application/pdf")}, page="/pencari-kerja/profil", method="PUT")
check("SEEK-04", "Profil", "Simpan profil lengkap (kota, pendidikan, IPK, gaji) + CV PDF (A6)", "Profil tersimpan, CV tampil", "Profil berhasil disimpan" in text(r) and "CV Saya.pdf" in r.text, "")
r = new.post("/pencari-kerja/profil/skill", {"skills[0][skill_id]": skills["PHP"], "skills[0][level]": "6", "skills[1][skill_id]": skills["PHP"], "skills[1][level]": "3"}, page="/pencari-kerja/profil", method="PUT")
check("SEEK-05", "Validasi", "Simpan skill dengan level 6 dan skill ganda (US2)", "Pesan level 1–5 & skill dipilih lebih dari sekali", "Level skill harus 1 sampai 5" in text(r) and "lebih dari sekali" in text(r), "")
r = new.post("/pencari-kerja/profil/skill", {"skills[0][skill_id]": "99999", "skills[0][level]": "3"}, page="/pencari-kerja/profil", method="PUT")
check("SEEK-06", "Validasi", "Simpan skill yang tidak ada di data master (US2)", "Ditolak: skill tidak valid", "skill yang dipilih tidak valid" in text(r).lower(), "")
data = {}
for i, (nm, lv) in enumerate([("PHP", 4), ("Laravel", 3), ("SQL", 3), ("REST API", 3), ("Git", 3)]):
    data[f"skills[{i}][skill_id]"] = skills[nm]; data[f"skills[{i}][level]"] = str(lv)
r = new.post("/pencari-kerja/profil/skill", data, page="/pencari-kerja/profil", method="PUT")
check("SEEK-07", "Profil", "Simpan 5 skill dari daftar master beserta level (US2)", "5 skill tersimpan", "5 skill berhasil disimpan" in text(r), "")
r = new.post(f"/pencari-kerja/lowongan/{slug_open}/lamar", {"cover_letter": "Saya tertarik.", "cv_source": "profile"}, page=f"/pencari-kerja/lowongan/{slug_open}/lamar")
check("SEEK-08", "Validasi", "Kirim lamaran dengan surat lamaran < 50 karakter", "Pesan minimal 50 karakter", "50 karakter" in text(r), "")
letter = "Dengan hormat, saya ingin melamar posisi ini karena memiliki pengalaman membangun REST API menggunakan Laravel dan MySQL."
r = new.post(f"/pencari-kerja/lowongan/{slug_open}/lamar", {"cover_letter": letter, "cv_source": "profile"}, page=f"/pencari-kerja/lowongan/{slug_open}/lamar")
new_app_id = path_of(r).rsplit("/", 1)[-1]
check("SEEK-09", "Lamaran", "Kirim lamaran valid memakai CV profil (A8)", "Lamaran tersimpan, status Dikirim + kode", "Lamaran berhasil dikirim" in text(r) and "Dikirim" in text(r), path_of(r))
r = new.post(f"/pencari-kerja/lowongan/{slug_open}/lamar", {"cover_letter": letter, "cv_source": "profile"}, page=f"/pencari-kerja/lowongan/{slug_open}/lamar")
check("SEEK-10", "Lamaran", "Melamar lowongan yang sama dua kali (US5)", "Ditolak: 'Anda sudah melamar'", "sudah melamar" in text(r), path_of(r))
r = new.get("/pencari-kerja/dashboard")
check("SEEK-11", "Dashboard", "Status lamaran terbaru tampil di dashboard (US5, A9)", "Lamaran baru tampil berstatus Dikirim", "Backend Developer" in r.text and "Dikirim" in text(r), "")
closed_slug = find_slug(ad.get("/admin/lowongan?status=closed"), "")
r = new.get(f"/pencari-kerja/lowongan/{closed_slug}/lamar")
check("SEEK-12", "Lamaran", "Melamar lowongan yang sudah ditutup", "Ditolak: 'tidak menerima lamaran'", "tidak menerima lamaran" in text(r), path_of(r))
r = new.post(f"/pencari-kerja/lowongan/{slug_open}/simpan", page="/lowongan")
check("SEEK-13", "Simpan Lowongan", "Simpan lowongan ke daftar", "Lowongan muncul di menu Tersimpan", "Lowongan disimpan" in text(r) and "Backend Developer" in new.get("/pencari-kerja/tersimpan").text, "")
r = new.post(f"/pencari-kerja/lowongan/{slug_open}/simpan", page="/lowongan")
check("SEEK-14", "Simpan Lowongan", "Klik simpan sekali lagi (toggle)", "Lowongan dihapus dari daftar", "dihapus dari daftar" in text(r), "")

# =====================================================================
# 5. Perusahaan: lowongan & seleksi (A5, A8, US7, US8)
# =====================================================================
page = f"/perusahaan/lamaran/{new_app_id}"
r = co.get(page)
check("COMP-01", "Notifikasi", "Perusahaan menerima notifikasi lamaran baru", "Notifikasi 'Lamaran baru masuk' tampil", "Lamaran baru masuk" in co.get("/notifikasi").text and r.status_code == 200, r.status_code)
r = co.post(f"{page}/status", {"status": "diterima"}, page=page, method="PATCH")
check("COMP-02", "Status Lamaran", "Ubah status Dikirim → Diterima (melompati tahap)", "Ditolak: tidak diizinkan", "tidak diizinkan" in text(r), "")
r = co.post(f"{page}/status", {"status": "diproses", "note": "Berkas sedang kami pelajari."}, page=page, method="PATCH")
check("COMP-03", "Status Lamaran", "Ubah status Dikirim → Diproses (US8)", "Berhasil, riwayat bertambah", "Status lamaran diubah menjadi Diproses" in text(r), "")
r = co.post(f"{page}/status", {"status": "wawancara"}, page=page, method="PATCH")
check("COMP-04", "Validasi", "Ubah ke Wawancara tanpa jadwal & lokasi", "Pesan 'Jadwal wawancara wajib diisi'", "Jadwal wawancara wajib" in text(r), "")
r = co.post(f"{page}/status", {"status": "ditolak"}, page=page, method="PATCH")
check("COMP-05", "Validasi", "Menolak lamaran tanpa catatan", "Pesan 'Catatan wajib diisi saat menolak'", "Catatan wajib diisi" in text(r), "")
r = co.post(f"{page}/status", {"status": "wawancara", "interview_at": INTERVIEW, "interview_location": "Google Meet", "note": "Silakan hadir tepat waktu."}, page=page, method="PATCH")
check("COMP-06", "Status Lamaran", "Ubah ke Wawancara dengan jadwal valid", "Berhasil, jadwal tersimpan", "Wawancara" in text(r) and "Google Meet" in text(r), "")
r = new.get(f"/pencari-kerja/lamaran/{new_app_id}")
check("COMP-07", "Status Lamaran", "Pelamar melihat perubahan status & jadwal (US8)", "Status Wawancara + riwayat + undangan", "Undangan wawancara" in text(r) and text(r).count("oleh ") >= 3, "")
r = co.post(f"/perusahaan/lowongan/{slug_open}", page="/perusahaan/lowongan", method="DELETE")
check("COMP-08", "Integritas Data", "Hapus lowongan yang sudah punya pelamar", "Ditolak, sarankan tutup lowongan", "tidak dapat dihapus" in text(r), "")
form = co.get("/perusahaan/lowongan/create").text
cats, pc = options(form, "job_category_id"), options(form, "city_id")
psk = options(form, "skills[__I__][skill_id]")
cat_qa = next(v for k, v in cats.items() if k.startswith("QA Engineer"))
vac = {"title": "QA Engineer", "job_category_id": cat_qa, "city_id": pc["Surabaya"], "work_type": "full_time", "work_mode": "hybrid", "min_experience": "1",
       "salary_min": "9.000.000", "salary_max": "7.000.000", "quota": "1", "description": "Pendek", "deadline": "2020-01-01", "status": "open",
       "skills[0][skill_id]": psk["Software Testing"], "skills[0][is_required]": "0", "skills[0][min_level]": "3"}
r = co.post("/perusahaan/lowongan", vac, page="/perusahaan/lowongan/create")
t = text(r).lower()
check("COMP-09", "Validasi", "Buat lowongan: gaji maks < min, deadline lampau, deskripsi pendek, tanpa skill wajib (US7)", "Pesan validasi tiap aturan termasuk 'minimal 1 skill wajib'", all(k in t for k in ["gaji maksimal harus", "batas lamaran tidak boleh", "deskripsi minimal", "minimal 1 skill wajib"]), "")
vac.update({"salary_min": "7.500.000", "salary_max": "10.000.000", "description": "Menguji aplikasi web dan mobile secara manual maupun otomatis.", "deadline": FUTURE,
            "skills[0][is_required]": "1", "skills[1][skill_id]": psk["Git"], "skills[1][is_required]": "0", "skills[1][min_level]": "2"})
r = co.post("/perusahaan/lowongan", vac, page="/perusahaan/lowongan/create")
check("COMP-10", "CRUD Lowongan", "Buat lowongan valid + 1 skill wajib & 1 opsional (A5)", "Tersimpan, gaji Rp7.500.000 – Rp10.000.000, skill tampil", "Lowongan berhasil dibuat" in text(r) and "Rp7.500.000" in text(r) and "Software Testing" in text(r), "")
qa_path = path_of(r)
r = co.post(qa_path, {**vac, "title": "QA Engineer (Automation)"}, page=qa_path + "/edit", method="PUT")
check("COMP-11", "CRUD Lowongan", "Edit judul lowongan", "Judul berubah", "QA Engineer (Automation)" in text(r) and "diperbarui" in text(r), "")
r = co.post(qa_path + "/status", {"status": "closed"}, page=qa_path, method="PATCH")
check("COMP-12", "CRUD Lowongan", "Tutup lowongan", "Status Ditutup", "Ditutup" in text(r), "")
r = co.post(qa_path, page="/perusahaan/lowongan", method="DELETE")
check("COMP-13", "CRUD Lowongan", "Hapus lowongan tanpa pelamar", "Lowongan terhapus", "berhasil dihapus" in text(r), "")
r = nc.post("/perusahaan/lowongan", vac, page="/perusahaan/lowongan/create")
check("COMP-14", "Verifikasi", "Perusahaan belum terverifikasi membuka lowongan (US9)", "Disimpan sebagai Draf", "disimpan sebagai draf" in text(r), "")
cprof = nc.get("/perusahaan/profil").text
base_prof = {"name": f"PT Uji Coba {STAMP}", "industry_id": options(cprof, "industry_id")["Teknologi Informasi"], "city_id": options(cprof, "city_id")["Surabaya"], "size": "startup",
             "founded_year": "2024", "description": "<script>alert('xss')</script> Perusahaan uji."}
r = nc.post("/perusahaan/profil", base_prof, files={"logo": ("logo.svg", b"<svg xmlns='http://www.w3.org/2000/svg' onload='alert(1)'/>", "image/svg+xml")}, page="/perusahaan/profil", method="PUT")
check("COMP-15", "Keamanan (Upload)", "Unggah logo SVG (berpotensi XSS)", "Ditolak, hanya JPG/PNG/WEBP", "Profil perusahaan berhasil disimpan" not in text(r), "")
r = nc.post("/perusahaan/profil", {**base_prof, "founded_year": "2999"}, page="/perusahaan/profil", method="PUT")
check("COMP-16", "Validasi", "Tahun berdiri di masa depan", "Pesan validasi tahun berdiri", "tahun berdiri" in text(r).lower() and "berhasil disimpan" not in text(r), "")
r = nc.post("/perusahaan/profil", base_prof, page="/perusahaan/profil", method="PUT")
check("COMP-17", "Profil", "Simpan profil perusahaan (industri, kota, skala) (A4)", "Tersimpan", "berhasil disimpan" in text(r), "")
r = co.get("/perusahaan/laporan")
check("COMP-18", "Laporan", "Perusahaan membuka laporan miliknya (A10)", "Rekap status & pelamar per lowongan", "Pelamar per lowongan" in r.text and r.status_code == 200, r.status_code)
r = co.get("/perusahaan/laporan/unduh/pdf")
check("COMP-19", "Laporan", "Unduh laporan perusahaan format PDF", "File PDF", r.headers.get("content-type") == "application/pdf" and r.content[:4] == b"%PDF", r.headers.get("content-type"))

# =====================================================================
# 6. Admin (A3, A4, A10, US9, US10)
# =====================================================================
r = ad.get("/admin/perusahaan?status=pending")
m = re.search(re.escape(BASE) + r"/admin/perusahaan/(pt-uji-coba-" + STAMP + r"[a-z0-9-]*)", r.text)
cslug = m.group(1) if m else ""
r = ad.post(f"/admin/perusahaan/{cslug}/verifikasi", page="/admin/perusahaan", method="PATCH")
check("ADM-01", "Verifikasi", "Admin memverifikasi perusahaan baru (US9)", "Terverifikasi + perusahaan diberi notifikasi", "berhasil diverifikasi" in text(r) and "Perusahaan terverifikasi" in nc.get("/notifikasi").text, cslug)
r = g.get(f"/daftar-perusahaan/{cslug}")
check("ADM-02", "Keamanan (XSS)", "Deskripsi berisi <script> tampil di halaman publik", "Di-escape, tidak dieksekusi", "<script>alert('xss')</script>" not in r.text and "&lt;script&gt;" in r.text, r.status_code)

# Data master: 7 jenis (A3)
r = ad.post("/admin/master/industri", {"name": "Teknologi Informasi", "sector": "Teknologi"}, page="/admin/master/industri/tambah")
check("MST-01", "Data Master", "Tambah industri dengan nama yang sudah ada", "Pesan 'sudah terdaftar'", "sudah terdaftar" in text(r), "")
r = ad.post("/admin/master/industri", {"name": f"Agritech {STAMP}", "sector": "Pertanian"}, page="/admin/master/industri/tambah")
check("MST-02", "Data Master", "Tambah industri baru", "Tersimpan", "Industri berhasil ditambahkan" in text(r), "")
r = ad.post("/admin/master/kota", {"name": f"Kota Uji {STAMP}", "province": "Jawa Timur", "island": "Atlantis"}, page="/admin/master/kota/tambah")
check("MST-03", "Validasi", "Tambah kota dengan pulau di luar pilihan", "Ditolak validasi", "tidak valid" in text(r), "")
r = ad.post("/admin/master/kota", {"name": f"Kota Uji {STAMP}", "province": "Jawa Timur", "island": "Jawa"}, page="/admin/master/kota/tambah")
check("MST-04", "Data Master", "Tambah kota baru", "Tersimpan", "Kota berhasil ditambahkan" in text(r), "")
r = ad.post("/admin/master/pendidikan", {"name": f"S1 Data Science {STAMP}", "level": "S1"}, page="/admin/master/pendidikan/tambah")
check("MST-05", "Data Master", "Tambah pendidikan baru", "Tersimpan", "Pendidikan berhasil ditambahkan" in text(r), "")
skf = ad.get("/admin/master/skill/tambah").text
sk_opts = options(skf, "links[__I__][id]")
r = ad.post("/admin/master/skill", {"name": f"Rust {STAMP}", "type": "soft", "category": "programming"}, page="/admin/master/skill/tambah")
check("MST-06", "Validasi", "Tambah skill: tipe soft tetapi kategori Programming", "Pesan konsistensi tipe & kategori", "Soft skill harus berkategori" in text(r), "")
r = ad.post("/admin/master/skill", {"name": f"Rust {STAMP}", "type": "hard", "category": "programming", "links[0][id]": sk_opts["Git"]}, page="/admin/master/skill/tambah")
check("MST-07", "Data Master", "Tambah skill + prasyarat (Git)", "Tersimpan", "Skill berhasil ditambahkan" in text(r), "")
rust_id = re.search(r'/admin/master/skill/(\d+)/edit"[^>]*>', ad.get(f"/admin/master/skill?q=Rust+{STAMP}").text)
rust_id = rust_id.group(1) if rust_id else "0"
r = ad.post(f"/admin/master/skill/{rust_id}", {"name": f"Rust {STAMP}", "type": "hard", "category": "programming", "links[0][id]": rust_id}, page=f"/admin/master/skill/{rust_id}/edit", method="PUT")
check("MST-08", "Validasi", "Skill dijadikan prasyarat dirinya sendiri", "Ditolak", "prasyarat bagi dirinya sendiri" in text(r), rust_id)
cf = ad.get("/admin/master/kursus/tambah").text
r = ad.post("/admin/master/kursus", {"name": f"Rust untuk Pemula {STAMP}", "provider": "Udemy", "type": "online", "price": "149.000", "duration_hours": "12", "rating": "6",
                                      "links[0][id]": options(cf, "links[__I__][id]")["Git"], "links[0][result_level]": "3"}, page="/admin/master/kursus/tambah")
check("MST-09", "Validasi", "Tambah kursus dengan rating 6", "Pesan rating antara 0–5", "rating" in text(r).lower() and "berhasil" not in text(r), "")
r = ad.post("/admin/master/kursus", {"name": f"Rust untuk Pemula {STAMP}", "provider": "Udemy", "type": "online", "price": "149.000", "duration_hours": "12", "rating": "4.5",
                                      "links[0][id]": options(cf, "links[__I__][id]")["Git"], "links[0][result_level]": "3"}, page="/admin/master/kursus/tambah")
check("MST-10", "Data Master", "Tambah kursus (harga format 149.000) + skill yang diajarkan", "Tersimpan, harga Rp149.000", "Kursus berhasil ditambahkan" in text(r) and "Rp149.000" in text(ad.get(f"/admin/master/kursus?q=Rust+untuk+Pemula+{STAMP}")), "")
r = ad.post("/admin/master/sertifikasi", {"name": f"Sertifikat Uji {STAMP}", "issuer": "BNSP", "validity_years": "3", "links[0][id]": options(ad.get("/admin/master/sertifikasi/tambah").text, "links[__I__][id]")["PHP"]}, page="/admin/master/sertifikasi/tambah")
check("MST-11", "Data Master", "Tambah sertifikasi + skill yang divalidasi", "Tersimpan", "Sertifikasi berhasil ditambahkan" in text(r), "")
kf = ad.get("/admin/master/kategori-pekerjaan/tambah").text
r = ad.post("/admin/master/kategori-pekerjaan", {"name": f"Rust Engineer {STAMP}", "career_level": "mid", "icon": "cpu", "links[0][id]": rust_id, "links[0][type]": "essential"}, page="/admin/master/kategori-pekerjaan/tambah")
check("MST-12", "Data Master", "Tambah kategori pekerjaan + skill essential", "Tersimpan", "Kategori Pekerjaan berhasil ditambahkan" in text(r), "")
r = ad.get("/admin/master/industri")
first_ind = re.search(r'/admin/master/industri/(\d+)"', r.text).group(1)
r = ad.post("/admin/master/skill/1", page="/admin/master/skill", method="DELETE")
check("MST-13", "Integritas Data", "Hapus skill yang masih dipakai lowongan & pencari kerja", "Ditolak", "tidak dapat dihapus" in text(r), "")
r = ad.post(f"/admin/master/kategori-pekerjaan/{re.search(r'/admin/master/kategori-pekerjaan/(\d+)/edit', ad.get('/admin/master/kategori-pekerjaan?q=Rust').text).group(1)}", page="/admin/master/kategori-pekerjaan", method="DELETE")
check("MST-14", "Data Master", "Hapus kategori pekerjaan yang belum dipakai", "Terhapus", "berhasil dihapus" in text(r), "")
r = ad.get("/admin/master/skill?q=Kotlin")
check("MST-16", "Data Riil", "Data master skill menampilkan sumber ESCO & persentil permintaan O*NET", "Kolom ESCO = broader, permintaan global terisi", "broader" in text(r) and "Permintaan global" in r.text, "")
r = ad.get("/admin/master/tidak-ada")
check("MST-15", "Keamanan", "Membuka jenis data master yang tidak terdaftar", "HTTP 404", r.status_code == 404, r.status_code)

uemail = f"staf{STAMP}@jobconnect.test"
r = ad.post("/admin/pengguna", {"name": "Staf Admin", "email": uemail, "role": "admin", "password": "Rahasia123", "password_confirmation": "Rahasia123", "is_active": "1"}, page="/admin/pengguna/create")
check("ADM-03", "CRUD Pengguna", "Admin menambah pengguna (role admin)", "Tersimpan", "berhasil ditambahkan" in text(r), "")
uid = re.search(r"/admin/pengguna/(\d+)/edit", ad.get(f"/admin/pengguna?q={uemail}").text).group(1)
r = ad.post(f"/admin/pengguna/{uid}", {"name": "Staf Admin Dua", "email": uemail, "phone": "081277778888", "is_active": "1"}, page=f"/admin/pengguna/{uid}/edit", method="PUT")
check("ADM-04", "CRUD Pengguna", "Edit nama & no. HP pengguna", "Data berubah", "berhasil diperbarui" in text(r) and "Staf Admin Dua" in text(r), "")
r = ad.post(f"/admin/pengguna/{uid}/aktif", page="/admin/pengguna", method="PATCH")
rx = Client().login(uemail, "Rahasia123")
check("ADM-05", "Autentikasi", "Akun dinonaktifkan admin mencoba login", "Login ditolak", "dinonaktifkan" in text(r) and "akun dinonaktifkan" in text(rx), path_of(rx))
r = ad.post(f"/admin/pengguna/{uid}", page="/admin/pengguna", method="DELETE")
check("ADM-06", "CRUD Pengguna", "Hapus pengguna", "Terhapus", "berhasil dihapus" in text(r), "")
r = ad.post("/admin/pengguna/1", page="/admin/pengguna", method="DELETE")
check("ADM-07", "Hak Akses", "Admin menghapus akunnya sendiri", "Ditolak", "tidak dapat menghapus akun Anda sendiri" in text(r), "")
r = ad.get("/admin/laporan?from=2026-12-31&to=2026-01-01")
check("ADM-08", "Laporan", "Filter laporan: tanggal akhir < tanggal awal", "Pesan validasi tanggal", "harus setelah tanggal awal" in text(r), path_of(r))
r = ad.get("/admin/laporan?from=2026-01-01&to=2026-12-31")
check("ADM-09", "Laporan", "Laporan per periode (US10)", "Lowongan aktif, lamaran per status, pelamar per perusahaan", all(k in r.text for k in ["Lamaran per status", "Pelamar per perusahaan", "Lowongan aktif pada periode"]), r.status_code)
r = ad.get("/admin/laporan/unduh/pdf?from=2026-01-01&to=2026-12-31")
check("ADM-10", "Laporan", "Unduh laporan PDF (US10)", "File PDF valid", r.content[:4] == b"%PDF", r.headers.get("content-type"))
r = ad.get("/admin/laporan/unduh/xlsx?from=2026-01-01&to=2026-12-31")
check("ADM-11", "Laporan", "Unduh laporan Excel (US10)", "File .xlsx dengan 3 sheet", r.content[:2] == b"PK" and "spreadsheetml" in r.headers.get("content-type", ""), r.headers.get("content-type"))
import io, zipfile
try:
    z = zipfile.ZipFile(io.BytesIO(r.content))
    blob = "".join(z.read(n).decode("utf-8", "ignore") for n in z.namelist() if n.startswith("xl/worksheets/"))
    check("ADM-12", "Keamanan (CSV/Formula Injection)", "Nama pelamar diawali '=' muncul di Excel", "Diberi awalan ' (tidak dieksekusi)", "=HYPERLINK" not in blob.replace("'=HYPERLINK", ""), "")
except Exception as e:
    check("ADM-12", "Keamanan (CSV/Formula Injection)", "Nama pelamar diawali '=' muncul di Excel", "Diberi awalan '", False, str(e))

# =====================================================================
# 7. Modul B saat Neo4j mati (kebutuhan non-fungsional: ketahanan)
# =====================================================================
if "--neo4j-off" in sys.argv:
    r = s1.get("/pencari-kerja/rekomendasi")
    check("RES-01", "Ketahanan", "Neo4j mati → buka halaman Rekomendasi", "Pesan 'layanan rekomendasi tidak tersedia'", r.status_code == 200 and "tidak tersedia" in text(r), r.status_code)
    r = ad.get("/admin/pasar-kerja")
    check("RES-02", "Ketahanan", "Neo4j mati → buka Dashboard Pasar Kerja", "Halaman tampil dengan pesan, tidak error", r.status_code == 200 and "tidak tersedia" in text(r), r.status_code)
    r = co.get(f"/perusahaan/lowongan/{slug_open}/kandidat")
    check("RES-04", "Ketahanan", "Neo4j mati → perusahaan membuka Kandidat Terbaik", "Halaman tampil dengan pesan, tidak error", r.status_code == 200 and "tidak tersedia" in text(r), r.status_code)
    r = s1.get(f"/lowongan/{slug_open}")
    check("RES-03", "Ketahanan", "Neo4j mati → detail lowongan (Modul A) tetap berjalan", "Halaman tampil normal", r.status_code == 200 and "Skill yang dibutuhkan" in r.text, r.status_code)

# =====================================================================
# 8. Pembatalan & logout
# =====================================================================
r = new.post(f"/pencari-kerja/lamaran/{new_app_id}/batal", page=f"/pencari-kerja/lamaran/{new_app_id}")
check("SEEK-15", "Status Lamaran", "Pelamar membatalkan lamaran", "Status Dibatalkan, perusahaan diberi notifikasi", "berhasil dibatalkan" in text(r) and "Lamaran dibatalkan" in co.get("/notifikasi").text, "")
r = co.post(f"/perusahaan/lamaran/{new_app_id}/status", {"status": "diterima"}, page=f"/perusahaan/lamaran/{new_app_id}", method="PATCH")
check("SEEK-16", "Status Lamaran", "Perusahaan mengubah lamaran yang sudah dibatalkan", "Ditolak (status final)", "tidak diizinkan" in text(r), "")
s1.post("/logout", page="/pencari-kerja/dashboard")
r2 = s1.get("/pencari-kerja/dashboard")
check("AUTH-15", "Autentikasi", "Logout", "Sesi berakhir", path_of(r2) == "/login", path_of(r2))

# =====================================================================
passed = sum(1 for x in RESULTS if x[4] == "Berhasil")
print(f"\nTotal: {len(RESULTS)} skenario, {passed} berhasil, {len(RESULTS) - passed} gagal")
lines = ["| No | ID | Modul | Skenario | Hasil yang diharapkan | Hasil |", "|---|---|---|---|---|---|"]
for i, (tid, mod, sc, exp, res, _) in enumerate(RESULTS, 1):
    lines.append(f"| {i} | {tid} | {mod} | {sc.replace('|', '/')} | {exp} | {'✅ ' if res == 'Berhasil' else '❌ '}{res} |")
lines.append(f"\n**Total: {len(RESULTS)} skenario — {passed} berhasil, {len(RESULTS) - passed} gagal.**")
Path(__file__).with_name("hasil_pengujian.md").write_text("\n".join(lines), encoding="utf-8")
sys.exit(0 if passed == len(RESULTS) else 1)
