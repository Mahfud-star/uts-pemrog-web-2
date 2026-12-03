# LAPORAN AUDIT SISTEM "KATALOGKU"
**Sistem Informasi Inventaris Gudang Tekstil & E-Katalog Publik**  
*Auditor: Senior Full-Stack Engineer (PHP 8.2, CodeIgniter 4, MySQL, Vanilla HTML/CSS/JS)*  
*Tanggal: 8 November 2026*  

---

## 1. RINGKASAN EKSEKUTIF
Audit menyeluruh telah dilakukan terhadap seluruh file statis (`login.html`, `dashboard.html`, `layout.html`, `index.html`, `katalog.html`, `produk-list.html`, `produk-form.html`, `roll-list.html`, `transaksi-form.html`), stylesheet `assets/css/style.css`, skema & trigger `database.sql`, serta struktur awal framework CodeIgniter 4.

Ditemukan beberapa kelemahan kritis yang mencakup:
1. **Keamanan**: Pengiriman kredensial via GET, ketiadaan mekanisme autentikasi dan session filter pada rute admin, password hash database tidak kompatibel dengan `password_verify()`, ketiadaan CSRF protection, dan potensi kerentanan DOM XSS.
2. **Database & Logika**: Inkonsistensi perhitungan stok trigger vs seed/HTML, benturan UNIQUE key pada nomor transaksi, pengubahan langsung sisa meter melewati riwayat audit transaksi, dan adanya perintah destruktif `DROP DATABASE`.
3. **Frontend & Integrasi**: Form upload produk tanpa `multipart/form-data`, benturan filter & search pada daftar produk, variabel CSS hilang, dan duplikasi kode sidebar di setiap halaman.

---

## 2. DETAIL TEMUAN AUDIT

### A. KEAMANAN

| ID | Lokasi | Tingkat Keparahan | Deskripsi Masalah | Usulan Perbaikan |
|---|---|---|---|---|
| SEC-01 | `login.html:37` | **Kritis** | Form login menggunakan `method="GET"`. Kredensial password dikirimkan melalui URL query string (`?email=...&password=...`), tercatat di riwayat browser dan access log server. | Ubah menjadi `method="POST"`, arahkan aksi ke rute backend `/login`, dan amankan pengiriman payload. |
| SEC-02 | `login.html:44, 53` | **Sedang** | Kredensial email dan password demo terpasang secara hardcoded pada atribut `value="..."` di HTML input form. | Hapus atribut `value` hardcoded pada input password, sediakan teks petunjuk akun demo di luar form input jika dibutuhkan untuk lingkungan dev. |
| SEC-03 | Seluruh halaman admin (`dashboard`, `produk-*`, `roll-list`, `transaksi-form`) | **Kritis** | Halaman manajemen gudang dapat diakses langsung tanpa autentikasi/sesi aktif. File HTML statis duplikat di folder `public/` dapat dibuka langsung tanpa filter. | Buat Auth Filter (`AuthFilter.php`) di CI4 untuk melindungi semua route admin. Hapus file HTML statis dari direktori `public/`. |
| SEC-04 | `katalog.html:73-82, 94-98, 328-333` | **Tinggi** | Halaman e-katalog publik menggunakan layout admin gudang (terdapat nama "Admin Gudang", tombol "Keluar", tombol "Tambah Produk Baru", serta link modal internal gudang "Lihat Daftar Roll" & "Buat Transaksi"). | Pisahkan layout publik dengan layout admin gudang. Halaman publik hanya menampilkan navbar publik tanpa tombol/informasi operasional gudang. |
| SEC-05 | `produk-form.html:232`, `transaksi-form.html:210`, `roll-list.html:329` | **Tinggi** | Penggunaan `innerHTML` dengan memasukkan input mentah dari user (`nama`, `kode`, `noTrx`, dll.) tanpa sanitasi/escaping, membuka celah DOM-based Cross-Site Scripting (XSS). | Gunakan `textContent`, template DOM yang aman, atau fungsi escape HTML sebelum dirender ke DOM. |
| SEC-06 | `database.sql:185-186` | **Kritis** | Seed data password menggunakan fungsi MySQL `SHA2('admin123', 256)`. Backend PHP CI4 mengandalkan `password_verify()` yang membutuhkan format hash standar (Bcrypt/Argon2). Login dipastikan selalu gagal. | Perbarui seed database dengan string hash yang dihasilkan oleh fungsi PHP `password_hash('password', PASSWORD_BCRYPT)`. |
| SEC-07 | Seluruh file form (`login.html`, `produk-form.html`, `transaksi-form.html`) | **Tinggi** | Seluruh form belum memiliki token proteksi Cross-Site Request Forgery (CSRF). Filter CSRF di `app/Config/Filters.php` juga belum diaktifkan. | Tambahkan `<?= csrf_field() ?>` pada semua form POST dan aktifkan proteksi CSRF di CI4. |

---

### B. DATABASE DAN LOGIKA BISNIS

| ID | Lokasi | Tingkat Keparahan | Deskripsi Masalah | Usulan Perbaikan |
|---|---|---|---|---|
| DBL-01 | `database.sql:7` | **Kritis** | Skrip SQL diawali perintah `DROP DATABASE IF EXISTS katalogku;` yang destruktif dan dapat menghapus seluruh data produksi tanpa konfirmasi. | Hapus perintah `DROP DATABASE` dari skrip migrasi/impor operasional atau buat file terpisah `database_schema_safe.sql`. |
| DBL-02 | `database.sql:201, 207-209` vs HTML | **Tinggi** | Inkonsistensi perhitungan stok trigger: Roll `RLL-KTN-001` di-insert dengan `sisa_m = 85.50`. Kemudian dieksekusi transaksi masuk 10m dan keluar 12m. Trigger `trg_transaksi_after_insert` menghasilkan sisa akhir `83.50`, sedangkan di HTML statis tertulis `85.50`. | Sinkronkan seed data awal: jika sisa akhir diharapkan 85.50 m setelah transaksi (+10 m dan -12 m = netto -2 m), maka sisa awal sebelum transaksi adalah 87.50 m (atau sesuaikan tampilan agar membaca langsung nilai riil kalkulasi trigger: 83.50 m). |
| DBL-03 | `database.sql:203` vs `roll-list.html:132` | **Sedang** | Roll `RLL-LNN-005` di database memiliki `panjang_awal_m = 60.00`, namun di `roll-list.html` tertulis `50.00`. | Sinkronkan nilai `panjang_awal_m` menjadi konsisten 60.00 m di seluruh tampilan dan database. |
| DBL-04 | `katalog.html:239-276`, `roll-list.html:170` vs `database.sql` | **Sedang** | Produk kain `KTN-JPG-03` (Katun Jepang Superfine Grade A) tampil di e-katalog dan dropdown roll, namun tidak tercantum di tabel `produk` pada `database.sql`. | Tambahkan record produk `KTN-JPG-03` ke dalam seed data tabel `produk`. |
| DBL-05 | `transaksi-form.html:100, 219` | **Kritis** | Nomor transaksi di-hardcode `TRX-20261106-001` dan counter JS dimulai dari `001`. Padahal database sudah memiliki data `TRX-20261106-001` dan `TRX-20261106-002` dengan kolom `no_transaksi` berstatus `UNIQUE`. Submit transaksi baru akan menimbulkan SQL Error *Duplicate entry*. | Generate nomor transaksi di sisi server (CI4 Controller/Model) dengan format otomatis `TRX-YYYYMMDD-NNN` berbasis tanggal hari ini dan urutan transaksi terakhir pada hari bersangkutan. |
| DBL-06 | `roll-list.html:239-240` | **Tinggi** | Modal Edit Roll menyediakan input untuk mengedit `sisa_m` secara langsung. Hal ini merusak integritas data dan memutus keterlacakan riwayat pergerakan stok transaksi. | Kunci input `sisa_m` (*read-only*) pada form edit roll. Perubahan stok hanya boleh terjadi melalui transaksi masuk/keluar. **Catatan Arsitektur:** Koreksi selisih stok fisik saat ini belum memiliki jalur khusus karena skema tabel transaksi dibatasi ENUM `('masuk','keluar')`. Diusulkan penambahan tipe transaksi `'penyesuaian'` pada iterasi berikutnya tanpa mengubah skema saat ini secara diam-diam. |
| DBL-07 | `database.sql:174` (`v_dashboard_stat`) | **Sedang** | Kueri `total_roll_aktif` menggunakan `WHERE status <> 'habis'`. Akibatnya, roll dengan status `'rusak'` terhitung sebagai roll aktif, padahal kain rusak tidak dapat dipotong atau dijual. | Konfirmasi definisi bisnis: sesuaikan filter view menjadi `WHERE status = 'tersedia'` jika yang dimaksud roll aktif adalah roll yang siap operasional. |
| DBL-08 | `katalog.html:206, 217` | **Sedang** | Status "Rusak" muncul di katalog publik, padahal katalog publik pelanggan hanya boleh menampilkan status "Tersedia" atau "Habis" berdasarkan ketersediaan roll aktif di `v_katalog`. | Pastikan query e-katalog publik menggunakan view `v_katalog` yang hanya memperhitungkan roll berstatus `'tersedia'`, sehingga publik tidak melihat label status rusak. |
| DBL-09 | `dashboard.html:203-213` | **Sedang** | Roll `RLL-KTN-001` (sisa 85.50m, status tersedia) ditampilkan pada tabel "Gulungan Butuh Perhatian", padahal kriteria `v_roll_perhatian` adalah `status IN ('habis','rusak') OR sisa_m <= 10`. | Tabel dashboard harus diikat secara dinamis ke view `v_roll_perhatian` dari database, bukan hardcoded baris HTML. |
| DBL-10 | Seluruh file HTML | **Tinggi** | Semua angka statistik (total produk, roll aktif, transaksi bulanan) dan baris tabel di semua halaman masih statis / hardcoded. | Hubungkan seluruh halaman ke controller dan model CI4 yang mengambil data live dari database `katalogku`. |

---

### C. KETIDAKCOCOKAN DATA HTML VS DATABASE

| ID | Lokasi | Tingkat Keparahan | Deskripsi Masalah | Usulan Perbaikan |
|---|---|---|---|---|
| DTH-01 | `transaksi-form.html:121-128` | **Sedang** | Dropdown pilihan roll menampilkan sisa meter statis yang tidak mencerminkan data aktual database dan tidak memuat relasi ID roll secara dinamis. | Render dropdown pilihan roll dari tabel `v_roll_detail` secara dinamis dari server. |
| DTH-02 | `produk-list.html:159` | **Rendah** | Kolom spesifikasi menggabungkan lebar kain dan gramasi ("150 cm / 180 gsm"), sedangkan di DB tersimpan pada kolom terpisah `lebar_cm` dan `gramasi`. | Lakukan format penggabungan string secara aman di view CI4 `<?= esc($p['lebar_cm']) ?> cm / <?= esc($p['gramasi']) ?> gsm`. |
| DTH-03 | `produk-form.html:163` | **Sedang** | Checkbox `tampil_katalog` jika tidak dicentang (unchecked) tidak akan dikirimkan oleh browser dalam payload POST, sehingga nilai kolom DB `tampil_katalog` berpotensi salah tangkap. | Di controller CI4, tangani dengan `$tampil = $this->request->getPost('tampil_katalog') ? 1 : 0`. |

---

### D. UI, JAVASCRIPT, DAN CSS

| ID | Lokasi | Tingkat Keparahan | Deskripsi Masalah | Usulan Perbaikan |
|---|---|---|---|---|
| UI-01 | `produk-list.html:249-274` | **Sedang** | Event listener input pencarian dan tombol filter kategori saling menimpa status tampilan baris tabel. Mengetik di pencarian mereset filter kategori, dan mengklik kategori mengabaikan query pencarian. | Satukan logika filter dalam satu fungsi gabungan (`filterProduk()`) yang memeriksa kondisi kategori aktif DAN teks pencarian secara bersamaan, sama seperti implementasi di `roll-list.html`. |
| UI-02 | `index.html:137` | **Sedang** | Tombol "Detail & Cek Stok" tidak memiliki event listener atau aksi apapun. Halaman `index.html` merupakan duplikasi tidak lengkap dari `katalog.html`. | Jadikan route `/` langsung mengarah ke controller E-Katalog publik yang lengkap dan fungsional. |
| UI-03 | `layout.html` | **Rendah** | File `layout.html` berukuran 11.002 byte dan isinya identik dengan `dashboard.html`, bukan template layout CI4 yang modular. | Manfaatkan template layout CI4 (`app/Views/layouts/admin.php` dan `app/Views/layouts/public.php`) dengan `renderSection('content')`. |
| UI-04 | `style.css:1312, 1318` | **Rendah** | Atribut CSS memanggil `var(--shadow-sm)` dan `var(--shadow-md)`, namun kedua variabel CSS tersebut tidak didefinisikan pada blok `:root`. | Tambahkan definisi `--shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);` dan `--shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);` pada `:root` di `style.css`. |
| UI-05 | `style.css:239-245` | **Sedang** | Kelas `.text-warning` tidak didefinisikan di `style.css`, padahal digunakan di `dashboard.html:156, 194` dan `katalog.html:217`. | Tambahkan aturan `.text-warning { color: #f59e0b; }` pada `style.css`. |
| UI-06 | `produk-form.html:70` | **Kritis** | Elemen `<form>` tidak memiliki atribut `method="POST"`, `action="..."`, dan `enctype="multipart/form-data"`. Pengunggahan foto produk tidak akan pernah terkirim ke backend. | Lengkapi form dengan atribut `method="POST" action="<?= base_url('produk/simpan') ?>" enctype="multipart/form-data"`. |
| UI-07 | Seluruh file HTML | **Rendah** | Skrip toggle sidebar diulang-ulang di setiap file HTML secara mandiri. | Pindahkan skrip toggle sidebar dan toast ke satu file JavaScript terpusat di `public/assets/js/app.js` yang di-load via layout utama. |
| UI-08 | `produk-list.html:163` | **Tinggi** | Tombol edit produk mengarah ke `produk-form.html` statis tanpa membawa parameter identifikasi produk (ID atau kode). | Ubah link menjadi `<?= base_url('produk/' . $p['id_produk'] . '/edit') ?>`. |
| UI-09 | `transaksi-form.html:131-137` | **Sedang** | Form transaksi tidak memiliki validasi client-side untuk mengecek apakah panjang potong melebihi sisa meter pada roll yang dipilih sebelum submit. | Tambahkan validasi JS saat roll dipilih untuk menampilkan sisa meter aktual dan memvalidasi `max` panjang potong secara real-time. |

---

### E. STRUKTUR DAN FRAMEWORK CODEIGNITER 4

| ID | Lokasi | Tingkat Keparahan | Deskripsi Masalah | Usulan Perbaikan |
|---|---|---|---|---|
| STR-01 | `composer.json:2` | **Sedang** | Konfigurasi composer mengacu ke `codeigniter4/framework`, bukan `codeigniter4/appstarter`. Ekstensi `ext-mysqli` belum dicantumkan secara eksplisit pada blok `require`. | Tambahkan `"ext-mysqli": "*"` pada `require` di `composer.json` untuk memastikan kompatibilitas environment production. |
| STR-02 | `app/Config/App.php:136` | **Sedang** | Pengaturan `$appTimezone` masih bernilai `'UTC'`. Waktu transaksi dan pencatatan tanggal lokal di Indonesia akan mengalami selisih 7 jam. | Konfigurasi `$appTimezone = 'Asia/Jakarta'` di `app/Config/App.php` dan set `.env`. |
| STR-03 | `.env` | **Sedang** | Belum ada file template `.env.example` yang bersih dari kredensial lokal untuk standardisasi deployment. | Buat file `.env.example` berisi variabel konfigurasi standar tanpa kredensial sensitif. |
| STR-04 | `app/Filters/` | **Kritis** | Belum ada filter autentikasi untuk membatasi hak akses role (admin vs staff) dan memverifikasi session login user. | Buat class `AuthFilter` dan registrasikan di `app/Config/Filters.php`. |
| STR-05 | `app/Models/` | **Kritis** | Folder `app/Models/` masih kosong, belum ada Model CI4 untuk mengelola tabel `produk`, `roll`, `transaksi`, `kategori`, `supplier`, dan `users`. | Buat class Model CI4 untuk setiap entitas tabel dengan validasi rule dan relasi yang tepat. |
| STR-06 | `public/` | **Tinggi** | Terdapat file HTML statis di dalam folder `public/` (`public/login.html`, `public/dashboard.html`, dll.). Web server akan langsung menyajikan file statis tersebut jika diakses via path `.html`. | Bersihkan file HTML statis dari folder `public/` agar seluruh rute dikendalikan melalui `index.php` dan router CI4. |

---

## 3. KESIMPULAN AUDIT
Aplikasi memiliki basis UI yang rapi dan skema database yang sudah dilengkapi trigger serta view yang baik. Namun, aplikasi belum terhubung ke database dan memiliki celah keamanan serta inkonsistensi data logis yang signifikan jika tidak diperbaiki sebelum implementasi backend.

