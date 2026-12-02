# Panduan Penggunaan MBG NutriView
**Portal Menu, Gizi, dan Alur Dapur SPPG Ujung Lare, Kota Parepare**

Panduan ini membantu **Orang Tua/Masyarakat**, **Admin SPPG**, dan **Ahli Gizi** memakai aplikasi MBG NutriView.

---

## Ringkasan 3 Peran Pengguna

| Peran | Perlu Login? | Tugas Utama |
| :--- | :---: | :--- |
| **Orang Tua / Sekolah / Masyarakat** | Tidak | Membaca menu hari ini, mengecek gizi Porsi Besar dan Porsi Kecil, melihat asal bahan baku, dan memantau alur dapur lewat web atau scan QR. |
| **Admin SPPG** | Ya | Mengelola data menu, stok bahan baku, penerima dan porsi, jadwal produksi, pencatatan waktu dapur real-time WITA, prediksi risiko, KPI mingguan, dan akun petugas. |
| **Ahli Gizi** | Ya | Mengelola master nilai gizi TKPI, mengisi nilai gizi per keseluruhan Porsi Besar dan Porsi Kecil, memvalidasi menu sesuai AKG, dan mempublikasikan menu ke portal publik. |

---

## 1. Portal Publik (Orang Tua, Sekolah, dan Masyarakat)

Anda bisa membuka Portal Publik tanpa login lewat alamat utama website atau dengan memindai Kode QR pada kotak makanan.

### A. Melihat Menu dan Nilai Gizi Hari Ini
1. Buka halaman utama **Portal Publik**.
2. Jika lebih dari satu menu sedang tayang, pilih menu lewat daftar **Pilih menu terpublikasi lain** di bagian atas.
3. Pada kartu utama, Anda akan melihat nama menu, tanggal sajian, sasaran penerima, foto menu, jumlah **Porsi Besar** dan **Porsi Kecil**, batas konsumsi aman (maksimal 4 jam setelah matang), serta **Kode QR**.
4. Gulir ke bagian **Kandungan Gizi per 1 Sajian (Keseluruhan Porsi)**. Klik tombol **Porsi Besar** atau **Porsi Kecil** untuk melihat nilai **Energi (kkal)**, **Protein**, **Lemak Sehat**, **Karbohidrat**, dan **Serat Pangan**.
5. Gulir ke bagian **Bahan Baku Makanan** untuk melihat daftar bahan dan pemasok yang dipakai dapur SPPG.

### B. Memantau Alur Dapur dan Pengantaran
1. Klik **Alur Dapur**, **Pantau Dapur →**, atau **Lihat rincian ketertelusuran alur**.
2. Anda akan melihat persentase progres dapur dan status 4 tahap:
   - **1. Penerimaan Bahan Baku**: petugas memeriksa mutu bahan, lot pemasok, dan tanggal kedaluwarsa.
   - **2. Pengolahan Makanan (Memasak)**: tim dapur memasak nasi, lauk, dan sayur hingga matang.
   - **3. Pemorsian & Pengemasan**: tim menata makanan ke wadah tertutup sesuai porsi Besar dan Kecil.
   - **4. Pengantaran ke Sekolah Sasaran**: kurir mengantar makanan ke sekolah sebelum batas aman 4 jam.
3. Arti status tahap:
   - **Selesai Dicatat**: tahap selesai tepat waktu.
   - **Sedang Berlangsung**: tim dapur sedang mengerjakan tahap ini.
   - **Menunggu Pelaksanaan**: tahap belum dimulai.
   - **Selesai Terlambat**: tahap selesai melewati jadwal rencana.
4. Di bawahnya, tabel **Jadwal Produksi & Pengantaran** menampilkan jam rencana, target tiba di sekolah, dan nama petugas.
5. Klik **← Kembali ke Menu** untuk balik ke halaman utama.

> **Catatan QR Code:** Jika Anda memindai QR yang rusak atau bukan QR resmi SPPG Ujung Lare, halaman menampilkan pesan **Kode QR Tidak Dikenali** dan tombol **Buka Beranda Portal Publik**.

---

## 2. Login Petugas SPPG

1. Dari Portal Publik, klik **Masuk Petugas** di pojok kanan atas (atau buka `/login`).
2. Masukkan **Username** dan **Kata sandi** dari koordinator SPPG.
   - Klik **Lihat** di kolom sandi untuk mengecek ketikan Anda.
   - Jika lupa sandi, klik **Lupa kata sandi?** lalu hubungi Koordinator Admin SPPG.
3. Klik **Masuk ke Sistem**. Aplikasi akan membuka dashboard Admin atau Ahli Gizi sesuai akun Anda.
4. Setelah selesai bekerja, klik **Keluar dari akun** di bagian bawah sidebar.

---

## 3. Panduan Admin SPPG

### 1. Pantau Ringkasan di `Dashboard`
- Cek jumlah **Total penerima manfaat**, **Penerima batch Tahap 1**, dan **Porsi terkemas**.
- Periksa status batch hari ini, daftar pekerjaan yang belum selesai, dan peringatan bahan yang mendekati atau melewati kedaluwarsa.
- Perhatikan tombol lonceng **Revisi** di sidebar. Jika angka merah muncul, klik tombol itu untuk membuka daftar menu yang diminta revisi oleh Ahli Gizi.

### 2. Kelola Stok di `Bahan Baku`
1. Buka menu **Bahan Baku**.
2. Pakai kolom pencarian dan filter masa simpan (*Valid/Aman*, *Segera pakai ≤ 2 hari*, *Kedaluwarsa*) untuk memeriksa stok gudang.
3. Klik **+ Tambah Bahan** di kanan atas tabel untuk membuka popup form. Isi nama bahan, kategori, bahan utama, supplier, jumlah stok, satuan, tanggal masuk, dan tanggal kedaluwarsa, lalu klik **Simpan Bahan**.
4. Klik **Ubah** pada baris tabel jika ingin memperbarui data bahan lewat popup.
5. Jangan pakai bahan berstatus **Kedaluwarsa** ke dalam menu.

### 3. Susun Menu di `Data Menu`
1. Buka menu **Data Menu**. Jika ada catatan revisi dari Ahli Gizi, panel **Notifikasi Revisi dari Ahli Gizi** tampil di atas tabel lengkap dengan tombol **Perbaiki Sekarang**.
2. Klik **+ Tambah Menu** (atau **Lihat / Ubah** pada baris tabel) untuk membuka popup form menu.
3. Isi nama menu, tanggal sajian, jenis makanan, dan pilih **Kelompok penerima**. Angka **Porsi Besar** dan **Porsi Kecil** langsung mengikuti data kelompok penerima tersebut dan tetap bisa Anda sesuaikan.
4. Unggah foto menu (opsional) lalu lengkapi daftar bahan di tabel komposisi. Klik **+ Tambah Bahan** untuk menambah baris.
5. Pilih tombol simpan:
   - **Simpan sebagai Draft**: menyimpan menu tanpa mengirim ke Ahli Gizi dulu.
   - **Simpan & Ajukan Validasi Ahli Gizi**: mengirim menu ke antrean Ahli Gizi (sekaligus menyelesaikan notifikasi revisi jika sebelumnya diminta perbaikan).

### 4. Atur Sasaran di `Penerima dan Porsi`
1. Buka menu **Penerima dan Porsi**.
2. Tambah atau ubah kelompok penerima (nama sekolah/posyandu, kategori, titik antar, jumlah penerima Porsi Besar dan Kecil, porsi terkemas, dan estimasi waktu tempuh).
3. Cek kotak **Pemeriksaan kecukupan porsi batch** agar tidak ada sekolah yang kekurangan porsi.

### 5. Susun Rencana di `Jadwal Produksi`
1. Buka menu **Jadwal Produksi**.
2. Pilih menu, kelompok penerima, batch, tanggal, tahap, jam mulai dan selesai, target tiba, petugas, serta target porsi, lalu klik **Simpan Jadwal**.
3. Sistem menolak jadwal jika petugas yang sama punya dua jadwal pada jam yang beririsan.

### 6. Catat Waktu Dapur di `Pencatatan Tahap`
1. Buka menu **Pencatatan Tahap**, lalu pilih menu dan batch.
2. Pada tabel **Pencatatan Cepat Waktu Tahapan**, klik **Mulai** saat tahap dimulai dan **Selesai Sekarang** saat rampung. Jam terekam memakai waktu real-time WITA bersama durasi kerjanya.
3. Pada bagian **Waktu matang per komponen**, klik tombol komponen (*Nasi*, *Lauk*, *Sayur*) saat masakan matang untuk menghitung batas aman konsumsi 4 jam.
4. Setelah tahap distribusi dicatat, lengkapi realisasi tiap titik pengantaran pada tabel di bawahnya.

### 7. Pantau `Prediksi Risiko` dan `KPI Mingguan`
- Buka **Prediksi Risiko** untuk melihat status kelayakan konsumsi per titik antar sebelum armada berangkat.
- Buka **KPI Mingguan** untuk mengevaluasi 7 indikator kinerja mingguan (dihitung 1x seminggu).

---

## 4. Panduan Ahli Gizi

### 1. Kelola Master TKPI di `Dashboard Ahli Gizi / Data Gizi`
1. Cek jumlah menu yang menunggu perhitungan, menunggu validasi, dan siap tayang.
2. Pada tabel **Master data gizi bahan**, cari bahan rujukan TKPI.
3. Klik **+ Tambah Data Gizi** atau tombol **Ubah** pada baris bahan untuk membuka popup pengisian gizi (nama bahan, basis berat, energi, protein, lemak, karbohidrat, serat, vitamin/mineral, dan sumber rujukan), lalu klik **Simpan Data Gizi**.

### 2. Isi Gizi Porsi, Validasi, dan Publikasikan di `Hitung & Validasi`
1. Buka **Hitung & Validasi** (atau klik tautan tindakan pada **Antrean menu** di Dashboard).
2. Pilih menu yang ingin diperiksa.
3. Isi atau perbarui nilai gizi keseluruhan untuk **Porsi Kecil** dan **Porsi Besar** (Energi, Protein, Lemak, Karbohidrat, Serat), lalu klik **Simpan Nilai Gizi Porsi**.
4. Tentukan keputusan validasi:
   - Klik **Validasi Menu** jika sudah sesuai standar AKG.
   - Isi **Catatan Ahli Gizi** lalu klik **Minta Revisi** jika Admin perlu memperbaiki komposisi menu. Catatan ini langsung muncul di Notifikasi Revisi milik Admin.
5. Setelah berstatus **Tervalidasi**, klik **Publikasikan Sekarang** agar menu dan Kode QR tayang di Portal Publik.
6. Anda bisa memakai **Preview Portal**, **Salin Tautan**, atau **Tarik Publikasi** kapan saja.

### 3. Pantau Data Operasional (Hanya Lihat)
- **Menu dan Bahan**: membaca daftar menu dan bahan yang diisi Admin.
- **Prediksi Risiko** dan **KPI Mingguan**: memantau hasil prediksi kelayakan dan skor KPI mingguan tanpa mengubah data.

---

## 5. Pertanyaan Umum (FAQ)

- **Apakah orang tua perlu akun untuk melihat menu?**
  Tidak. Buka halaman utama Portal Publik atau pindai Kode QR pada kotak makanan.
- **Mengapa tombol "Publikasikan Sekarang" belum aktif?**
  Ahli Gizi perlu menekan **Validasi Menu** lebih dulu sampai status menu menjadi *Tervalidasi*.
- **Bagaimana jika tampilan belum berubah setelah ada pembaruan?**
  Tekan **Ctrl + F5** di browser untuk memuat ulang halaman.
- **Bagaimana cara membuka Portal Publik dari halaman Admin atau Ahli Gizi?**
  Klik **Portal publik** di bagian kiri bawah sidebar.
