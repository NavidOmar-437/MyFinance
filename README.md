# MyFinance

MyFinance adalah aplikasi pengelolaan keuangan pribadi berbasis Laravel 13. Aplikasi membantu mencatat transaksi, memantau saldo akun, mengatur anggaran dan target tabungan, mencatat utang/tagihan/langganan, serta melihat aset dan laporan.

> **Penting:** data transaksi, utang, dan saldo adalah catatan keuangan pengguna. Lakukan backup database dan berkas bukti transaksi secara berkala. Jangan menjalankan `php artisan migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus seluruh tabel.

## Daftar isi

- [Fitur](#fitur)
- [Kebutuhan](#kebutuhan)
- [Instalasi lokal](#instalasi-lokal)
- [Alur penggunaan](#alur-penggunaan)
- [Arti dan dampak pencatatan](#arti-dan-dampak-pencatatan)
- [Menjalankan tes](#menjalankan-tes)
- [Pemecahan masalah](#pemecahan-masalah)
- [Keamanan dan backup](#keamanan-dan-backup)

## Fitur

- Registrasi, login, dan onboarding profil keuangan.
- Dashboard ringkasan saldo, pemasukan, pengeluaran, tabungan, anggaran, arus kas, dan transaksi terbaru.
- Pengelolaan akun dan kategori transaksi.
- Pencatatan pemasukan, pengeluaran, transfer, dan transaksi tabungan.
- Anggaran berdasarkan kategori dan rentang tanggal.
- Target tabungan, setoran/penarikan, serta tantangan saving streak.
- Pencatatan utang, pembayaran utang, dan tagihan.
- Pelacakan aset, liabilitas, dan net worth.
- Pencatatan biaya berulang/langganan.
- Analytics, notifikasi, serta laporan yang dapat diunduh sebagai PDF atau XLSX.
- Data keuangan dibatasi menurut pengguna yang sedang login.

## Kebutuhan

- PHP **8.3 atau lebih baru** dan ekstensi PHP yang dibutuhkan Laravel serta PhpSpreadsheet.
- Composer.
- MySQL yang berjalan secara lokal atau dapat diakses dari aplikasi.
- Laragon atau web server PHP lain.
- Koneksi internet di browser untuk memuat beberapa aset frontend dari CDN (Tailwind CSS, Chart.js, ikon Lucide, dan font).

Antarmuka menggunakan Blade, CSS, dan JavaScript. Tidak ada proses build frontend berbasis Node.js yang diperlukan untuk menjalankan aplikasi.

## Instalasi lokal

### 1. Siapkan project dan dependency

Buka PowerShell/terminal pada direktori project, lalu jalankan:

```powershell
composer install
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
```

Jika file `.env` sudah tersedia, **jangan menimpanya**. File tersebut berisi konfigurasi lokal dan tidak boleh dibagikan atau dimasukkan ke Git.

### 2. Buat database MySQL

Pastikan MySQL aktif di Laragon. Buat database kosong melalui HeidiSQL atau tool database pilihan Anda, misalnya dengan nama `myfinance`.

Atur konfigurasi database di `.env` agar sesuai dengan MySQL lokal:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nama_database
DB_USERNAME=nama_user_database
DB_PASSWORD=password_database
```

Gunakan nama database, username, dan password milik lingkungan Anda sendiri. Jangan menyalin kredensial pribadi ke README atau membagikan file `.env`.

### 3. Siapkan aplikasi dan schema

Pada instalasi baru, buat application key lalu jalankan migrasi dan seeder:

```powershell
php artisan key:generate
php artisan migrate --seed
```

Seeder menyiapkan kategori umum dan achievement awal; seeder **tidak** membuat akun demo yang dapat dipakai untuk login. Buat akun sendiri melalui halaman pendaftaran.

Untuk project yang sudah memiliki data, jalankan `php artisan migrate` hanya setelah memastikan konfigurasi database benar dan backup tersedia. Hindari `migrate:fresh`, `migrate:refresh`, atau perintah lain yang menghapus/membangun ulang seluruh tabel.

### 4. Jalankan aplikasi

Pilih salah satu cara berikut:

- **Laragon:** aktifkan web server dan MySQL, lalu buka host lokal yang dikonfigurasi untuk folder project.
- **Artisan development server:**

  ```powershell
  php artisan serve
  ```

  Buka `http://127.0.0.1:8000`. Untuk menghentikan server yang dijalankan di terminal, tekan `Ctrl+C`.

### 5. Buat akun

Buka halaman aplikasi, pilih **Daftar**, lalu masukkan nama, email yang valid, password minimal 8 karakter, dan konfirmasi password. Email harus unik. Setelah registrasi, aplikasi akan langsung masuk ke tahap onboarding.

Login menggunakan email dan password yang didaftarkan. Tidak ada akun demo bawaan, dan saat ini tidak tersedia fitur lupa/reset password melalui email. Simpan password dengan aman.

## Alur penggunaan

### 1. Lengkapi onboarding dan pengaturan

Setelah registrasi, isi profil awal:

1. Nama.
2. Mata uang profil.
3. Zona waktu, misalnya `Asia/Jakarta`.
4. Pendapatan bulanan dan target tabungan jika ingin digunakan.
5. Tujuan keuangan (opsional).

Simpan untuk membuka Dashboard. Pengaturan lain dapat diperbarui melalui **Settings**, termasuk mata uang, format tanggal, tema, dan nilai minimum setoran untuk saving streak.

### 2. Siapkan akun keuangan

Buka **Accounts** dan tambahkan akun yang akan dipakai untuk mencatat transaksi, misalnya Cash, Bank, E-Wallet, Deposit, atau Investment.

- Masukkan nama, tipe, mata uang, dan saldo awal.
- Saldo awal menjadi titik awal perhitungan akun.
- Untuk mengubah informasi akun gunakan **Edit**. Saldo tidak diedit langsung; saldo diperbarui melalui transaksi agar riwayat tetap konsisten.
- Akun yang sudah dipakai dalam transaksi akan diarsipkan saat dihapus. Riwayat dan saldo historisnya dipertahankan. Akun yang belum digunakan dapat dihapus.

Sebaiknya siapkan akun sebelum membuat transaksi agar pilihan akun tersedia pada formulir transaksi.

### 3. Siapkan kategori

Buka **Categories** untuk melihat kategori umum yang disediakan aplikasi dan menambah kategori pribadi.

- Tentukan jenis kategori: **Income** atau **Expense**.
- Pilih warna untuk membedakannya.
- Kategori bawaan tersedia untuk digunakan tetapi tidak dapat diedit atau dihapus dari halaman ini.
- Gunakan kategori yang konsisten agar laporan per kategori mudah dibaca.

Kategori bersifat opsional pada transaksi; anggaran kategori hanya dapat memilih kategori pengeluaran.

### 4. Catat transaksi

Pilih **Transactions → Add Transaction** atau tombol **Quick Add** dari Dashboard. Isi:

1. Nama transaksi.
2. Jenis: **Income**, **Expense**, **Transfer**, atau **Savings**.
3. Nominal lebih besar dari nol.
4. Akun yang terlibat.
5. Akun tujuan jika jenisnya Transfer (harus berbeda dari akun asal).
6. Kategori, tanggal, dan informasi opsional seperti waktu, metode pembayaran, tags, catatan, atau lampiran.

Lampiran yang didukung adalah JPG, JPEG, PNG, atau PDF dengan ukuran maksimum 2 MB. Tags dapat dipisahkan dengan koma.

Setelah disimpan, transaksi terlihat pada daftar dan ikut memengaruhi saldo akun sesuai jenisnya. Pada daftar transaksi, gunakan pencarian/filter jenis, pilih **Edit** untuk memperbarui, atau **Hapus** untuk menghapus. Perubahan dan penghapusan transaksi akan menyesuaikan kembali saldo akun terkait.

### 5. Pantau Dashboard dan Analytics

- **Dashboard** memberikan ringkasan saldo akun, pemasukan, pengeluaran, tabungan, sisa anggaran, saving rate, grafik arus kas bulanan, progres target tabungan, dan transaksi terbaru.
- **Analytics** menampilkan pemasukan, pengeluaran, dan tabungan untuk rentang tanggal yang dipilih, termasuk grafik harian dan pengeluaran berdasarkan kategori.
- Gunakan rentang tanggal di Analytics untuk mempersempit periode analisis.

### 6. Buat dan pantau anggaran

Buka **Budgets**, lalu buat anggaran dengan nama, nominal batas, periode, tanggal mulai/selesai, dan kategori pengeluaran (opsional).

- Pilih kategori untuk membatasi anggaran pada kategori tertentu.
- Pilih **Semua kategori** untuk memantau seluruh pengeluaran yang sesuai rentang tanggal.
- Kartu anggaran menunjukkan nilai yang sudah digunakan dan persentase terhadap batas.
- Edit atau hapus anggaran dari halaman yang sama.

Catat pengeluaran sebagai transaksi agar penggunaannya tercermin dalam perhitungan anggaran.

### 7. Buat target tabungan dan catat kontribusi

Di **Saving Goals**, buat target dengan nama, kategori, nominal target, dan tenggat waktu (opsional). Pada kartu target:

- Pilih **Setor** untuk menambah saldo target.
- Pilih **Tarik** untuk mengurangi saldo target. Penarikan yang melebihi saldo target ditolak.
- Saldo berjalan dan progres terhadap target diperbarui setelah kontribusi disimpan.
- Edit target tidak mengubah saldo kontribusi yang telah tercatat.

Setoran/penarikan pada target tabungan adalah catatan kontribusi target. Jika setoran juga perlu mengubah saldo akun, catat transaksi bertipe **Savings** secara terpisah di **Transactions**.

### 8. Jaga saving streak

Buka **Saving Streak** untuk melihat jumlah hari menabung berturut-turut, rekor terpanjang, aktivitas bulan ini, dan konsistensi.

Setoran pada target tabungan yang memenuhi atau melebihi **Minimum saving streak amount** di Settings dihitung sebagai aktivitas saving streak pada tanggal kontribusi. Ambang minimum dapat diubah dari halaman Settings.

### 9. Catat utang dan pembayaran

Di **Debts & Bills**, bagian **Utang**, tambahkan nama utang, pokok, bunga, pembayaran minimum, dan tanggal jatuh tempo bila diketahui.

- Catat pembayaran dengan nominal dan tanggal pembayaran.
- Nominal pembayaran tidak boleh melebihi sisa utang.
- Edit detail dapat memperbarui nama, bunga, pembayaran minimum, dan jatuh tempo; pokok awal serta sisa saldo dilindungi agar histori pembayaran tidak berubah.
- Utang dapat dihapus jika catatannya memang tidak lagi diperlukan.

Pembayaran utang pada halaman ini memperbarui sisa utang dan histori pembayaran. Jika pembayaran juga harus tercermin pada saldo akun, catat pengeluaran/transfer yang sesuai secara terpisah di **Transactions**.

### 10. Catat tagihan

Pada bagian **Tagihan**, tambahkan nama, nominal, tanggal jatuh tempo, kategori (opsional), dan status:

- **Belum dibayar**
- **Sudah dibayar**
- **Lewat jatuh tempo**

Gunakan tombol status untuk beralih cepat antara sudah dan belum dibayar. Pilih **Edit tagihan** untuk mengubah detail atau status; pilih **Hapus** untuk menghapus catatan.

Status tagihan adalah pelacakan tagihan, bukan transaksi pembayaran otomatis. Untuk memperbarui saldo akun dan laporan keuangan, buat transaksi pembayaran secara terpisah.

### 11. Kelola aset dan liabilitas

Buka **Assets & Net Worth** untuk mencatat nilai aset (misalnya uang tunai, rekening, investasi, emas, atau properti) serta liabilitas.

- Masukkan nama, jenis, nilai, dan tanggal penilaian.
- Total aset dikurangi total liabilitas menghasilkan net worth.
- Perubahan nilai melalui tambah, edit, atau hapus memperbarui snapshot net worth hari ini.
- Catatan aset/liabilitas adalah pelacakan nilai kekayaan dan tidak otomatis membuat atau mengubah saldo akun/transaksi.

Perbarui nilai penilaian secara berkala agar ringkasan net worth tetap relevan.

### 12. Pantau langganan berulang

Di **Subscriptions**, catat nama layanan, biaya, periode mingguan/bulanan/tahunan, tanggal jatuh tempo berikutnya, dan kategori. Ringkasan biaya bulanan/tahunan menghitung langganan yang aktif.

Gunakan **Edit** untuk memperbarui layanan, biaya, periode, jatuh tempo, kategori, atau status aktif. Fitur ini mencatat dan merangkum langganan; tidak membuat transaksi atau pembayaran otomatis.

### 13. Lihat notifikasi dan laporan

- **Notifications:** tandai notifikasi satu per satu atau semuanya sebagai sudah dibaca; notifikasi juga dapat dihapus.
- **Reports:** pilih tanggal mulai/selesai dan jenis transaksi untuk menyaring ringkasan serta daftar transaksi.
- Unduh hasil laporan menggunakan **Download PDF** atau **Download XLSX**. Filter yang dipilih ikut diterapkan pada ekspor.

### 14. Keluar dari aplikasi

Gunakan **Logout** di sidebar setelah selesai, terutama bila menggunakan komputer bersama.

## Arti dan dampak pencatatan

Beberapa halaman memiliki tujuan berbeda. Gunakan panduan ini agar data tidak terhitung ganda atau tampak tidak sinkron:

| Pencatatan | Dampak utama |
| --- | --- |
| Transaksi Income | Menambah saldo akun yang dipilih. |
| Transaksi Expense atau Savings | Mengurangi saldo akun yang dipilih. |
| Transaksi Transfer | Mengurangi akun asal dan menambah akun tujuan. |
| Kontribusi pada Saving Goal | Mengubah saldo target dan histori kontribusi; tidak mengubah saldo akun. |
| Pembayaran utang | Mengurangi sisa utang dan menambah histori pembayaran; tidak membuat transaksi akun. |
| Perubahan status tagihan | Mengubah status pelacakan tagihan; tidak mencatat transaksi pembayaran. |
| Perubahan nilai aset/liabilitas | Memperbarui total dan snapshot net worth; tidak mengubah saldo akun. |
| Subscriptions | Menghitung biaya langganan aktif; tidak membuat transaksi otomatis. |

Jika satu aktivitas perlu terlihat sekaligus pada buku transaksi dan pada modul khusus (misalnya kontribusi target atau pembayaran utang), catat pada kedua tempat yang sesuai. Lakukan ini hanya jika memang ingin kedua catatan tersebut tersedia; jangan menggandakan transaksi akun.

## Menjalankan tes

```powershell
php artisan test
```

Beberapa tes integrasi memerlukan database MySQL yang sudah dimigrasikan dan dapat diakses. Pastikan tes berjalan pada database pengujian/ lokal yang benar; tes integrasi menggunakan transaksi rollback untuk mengisolasi data uji.

## Pemecahan masalah

### Tidak dapat terhubung ke database

1. Pastikan layanan MySQL aktif.
2. Pastikan database sudah dibuat.
3. Cocokkan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.
4. Jika konfigurasi pernah dicache, jalankan:

   ```powershell
   php artisan config:clear
   ```

### Halaman atau kategori awal tidak tersedia

Pastikan migrasi telah dijalankan. Untuk menambahkan data awal yang belum ada, jalankan:

```powershell
php artisan db:seed
```

Seeder menggunakan data awal yang idempotent untuk kategori umum dan achievement. Jangan gunakan `migrate:fresh` sebagai jalan pintas pada database berisi data.

### Login gagal

Periksa email dan password yang digunakan saat registrasi. Email dinormalisasi menjadi huruf kecil dan spasi di awal/akhir dihapus; password tetap harus sesuai. Permintaan login dibatasi untuk membantu mencegah percobaan berulang. Fitur lupa/reset password belum tersedia.

### Aset frontend atau grafik tidak tampil

Pastikan browser memiliki akses internet karena beberapa aset frontend dan pustaka grafik dimuat melalui CDN.

## Keamanan dan backup

- Jangan commit, mengirim, atau membagikan `.env`, kredensial database, `APP_KEY`, maupun data keuangan.
- Gunakan password unik dan jangan menggunakan akun bersama.
- Backup database MySQL dan folder penyimpanan aplikasi yang berisi lampiran transaksi. Uji pemulihan backup secara berkala.
- Sebelum migrasi pada data yang sudah digunakan, buat backup dan tinjau perubahan migrasi.
- Untuk penggunaan produksi, gunakan HTTPS, konfigurasi web server yang sesuai, `APP_DEBUG=false`, serta kredensial database dengan hak akses minimum yang diperlukan.
