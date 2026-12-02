<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BahanBaku;
use App\Models\DataGizi;
use App\Models\KelompokPenerima;
use App\Models\Menu;
use App\Models\MenuBahan;
use App\Models\JadwalProduksi;
use App\Models\AlurOperasional;
use App\Models\PengantaranTitik;
use App\Models\KpiPrediksi;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed data awal realistis SPPG Ujung Lare, Kota Parepare.
     */
    public function run(): void
    {
        // 1. Akun Pengguna (Admin SPPG & Ahli Gizi)
        User::firstOrCreate(
            ['username' => 'admin_uji'],
            [
                'name' => 'Admin SPPG Ujung Lare',
                'email' => 'admin@mbg-nutriview.id',
                'password' => Hash::make('Admin#Uji2026'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['username' => 'gizi_uji'],
            [
                'name' => 'Ahli Gizi SPPG Parepare',
                'email' => 'gizi@mbg-nutriview.id',
                'password' => Hash::make('Gizi#Uji2026'),
                'role' => 'ahli_gizi',
            ]
        );

        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Koordinator Dapur Ujung Lare',
                'email' => 'koordinator@sppg-parepare.id',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['username' => 'gizi'],
            [
                'name' => 'Rahmawati, S.Gz',
                'email' => 'rahmawati.gizi@sppg-parepare.id',
                'password' => Hash::make('gizi123'),
                'role' => 'ahli_gizi',
            ]
        );

        // 2. Master Data Gizi Baku per 100g (Tabel Komposisi Pangan Indonesia / TKPI)
        $dataGizi = [
            [
                'nama_bahan' => 'Beras putih',
                'basis_berat_gram' => 100,
                'energi_kkal' => 360.00,
                'protein_g' => 6.80,
                'lemak_g' => 0.70,
                'karbohidrat_g' => 78.90,
                'serat_g' => 0.40,
                'vitamin_mineral' => 'Fe 1.8 mg, Ca 10 mg',
                'sumber_catatan' => 'Tabel Komposisi Pangan Indonesia (TKPI)',
            ],
            [
                'nama_bahan' => 'Daging ayam',
                'basis_berat_gram' => 100,
                'energi_kkal' => 165.00,
                'protein_g' => 31.00,
                'lemak_g' => 3.60,
                'karbohidrat_g' => 0.00,
                'serat_g' => 0.00,
                'vitamin_mineral' => 'Fe 1.5 mg, Vit A 80 µg',
                'sumber_catatan' => 'TKPI',
            ],
            [
                'nama_bahan' => 'Ikan tongkol',
                'basis_berat_gram' => 100,
                'energi_kkal' => 117.00,
                'protein_g' => 23.20,
                'lemak_g' => 2.10,
                'karbohidrat_g' => 0.00,
                'serat_g' => 0.00,
                'vitamin_mineral' => 'Omega-3, Fe 1.0 mg, Ca 20 mg',
                'sumber_catatan' => 'TKPI',
            ],
            [
                'nama_bahan' => 'Telur ayam',
                'basis_berat_gram' => 100,
                'energi_kkal' => 154.00,
                'protein_g' => 12.40,
                'lemak_g' => 10.80,
                'karbohidrat_g' => 0.70,
                'serat_g' => 0.00,
                'vitamin_mineral' => 'Vit A 140 µg, Fe 2.7 mg, Ca 54 mg',
                'sumber_catatan' => 'TKPI',
            ],
            [
                'nama_bahan' => 'Tempe kedelai',
                'basis_berat_gram' => 100,
                'energi_kkal' => 201.00,
                'protein_g' => 20.80,
                'lemak_g' => 8.80,
                'karbohidrat_g' => 13.50,
                'serat_g' => 1.40,
                'vitamin_mineral' => 'Fe 4.0 mg, Ca 155 mg',
                'sumber_catatan' => 'TKPI',
            ],
            [
                'nama_bahan' => 'Tahu putih',
                'basis_berat_gram' => 100,
                'energi_kkal' => 80.00,
                'protein_g' => 10.90,
                'lemak_g' => 4.70,
                'karbohidrat_g' => 0.80,
                'serat_g' => 0.10,
                'vitamin_mineral' => 'Ca 223 mg, Fe 3.4 mg',
                'sumber_catatan' => 'TKPI',
            ],
            [
                'nama_bahan' => 'Bayam',
                'basis_berat_gram' => 100,
                'energi_kkal' => 36.00,
                'protein_g' => 3.50,
                'lemak_g' => 0.50,
                'karbohidrat_g' => 6.50,
                'serat_g' => 2.00,
                'vitamin_mineral' => 'Vit A 250 µg, Fe 3.0 mg, Ca 120 mg',
                'sumber_catatan' => 'TKPI',
            ],
            [
                'nama_bahan' => 'Kol putih',
                'basis_berat_gram' => 100,
                'energi_kkal' => 25.00,
                'protein_g' => 1.40,
                'lemak_g' => 0.20,
                'karbohidrat_g' => 5.30,
                'serat_g' => 2.50,
                'vitamin_mineral' => 'Vit C 36 mg, Ca 46 mg',
                'sumber_catatan' => 'TKPI',
            ],
            [
                'nama_bahan' => 'Jagung manis',
                'basis_berat_gram' => 100,
                'energi_kkal' => 96.00,
                'protein_g' => 3.40,
                'lemak_g' => 1.50,
                'karbohidrat_g' => 21.00,
                'serat_g' => 2.40,
                'vitamin_mineral' => 'Vit B1 0.15 mg, Folat 46 µg',
                'sumber_catatan' => 'TKPI',
            ],
            [
                'nama_bahan' => 'Pisang raja',
                'basis_berat_gram' => 100,
                'energi_kkal' => 120.00,
                'protein_g' => 1.20,
                'lemak_g' => 0.20,
                'karbohidrat_g' => 31.80,
                'serat_g' => 2.60,
                'vitamin_mineral' => 'Vit C 10 mg, Kalium 358 mg',
                'sumber_catatan' => 'TKPI',
            ],
            [
                'nama_bahan' => 'Apel hijau',
                'basis_berat_gram' => 100,
                'energi_kkal' => 58.00,
                'protein_g' => 0.30,
                'lemak_g' => 0.40,
                'karbohidrat_g' => 14.90,
                'serat_g' => 2.60,
                'vitamin_mineral' => 'Vit C 5 mg, Kalium 107 mg',
                'sumber_catatan' => 'TKPI',
            ],
        ];

        foreach ($dataGizi as $dg) {
            DataGizi::updateOrCreate(['nama_bahan' => $dg['nama_bahan']], $dg);
        }

        // 3. Kelompok Penerima di Wilayah SPPG Ujung Lare, Kota Parepare
        $sdn1 = KelompokPenerima::updateOrCreate(
            ['nama_kelompok' => 'SDN 1 Ujung Lare'],
            [
                'kategori' => 'Siswa SD',
                'jumlah_penerima' => 180,
                'penerima_porsi_besar' => 110,
                'penerima_porsi_kecil' => 70,
                'porsi_terkemas' => 180,
                'terkemas_porsi_besar' => 110,
                'terkemas_porsi_kecil' => 70,
                'titik_antar' => 'Gerbang Utama SDN 1 Ujung Lare, Parepare',
                'estimasi_waktu_tempuh_menit' => 10,
            ]
        );

        $sdn4 = KelompokPenerima::updateOrCreate(
            ['nama_kelompok' => 'SDN 4 Parepare'],
            [
                'kategori' => 'Siswa SD',
                'jumlah_penerima' => 220,
                'penerima_porsi_besar' => 140,
                'penerima_porsi_kecil' => 80,
                'porsi_terkemas' => 220,
                'terkemas_porsi_besar' => 140,
                'terkemas_porsi_kecil' => 80,
                'titik_antar' => 'Halaman SDN 4 Kota Parepare',
                'estimasi_waktu_tempuh_menit' => 15,
            ]
        );

        $smpn2 = KelompokPenerima::updateOrCreate(
            ['nama_kelompok' => 'SMPN 2 Parepare'],
            [
                'kategori' => 'Siswa SMP',
                'jumlah_penerima' => 250,
                'penerima_porsi_besar' => 250,
                'penerima_porsi_kecil' => 0,
                'porsi_terkemas' => 250,
                'terkemas_porsi_besar' => 250,
                'terkemas_porsi_kecil' => 0,
                'titik_antar' => 'Lobby Utama SMPN 2 Parepare',
                'estimasi_waktu_tempuh_menit' => 20,
            ]
        );

        $paud = KelompokPenerima::updateOrCreate(
            ['nama_kelompok' => 'PAUD & TK Melati Ujung Lare'],
            [
                'kategori' => 'PAUD / TK',
                'jumlah_penerima' => 90,
                'penerima_porsi_besar' => 0,
                'penerima_porsi_kecil' => 90,
                'porsi_terkemas' => 90,
                'terkemas_porsi_besar' => 0,
                'terkemas_porsi_kecil' => 90,
                'titik_antar' => 'Halaman PAUD Melati, Kel. Ujung Lare',
                'estimasi_waktu_tempuh_menit' => 12,
            ]
        );

        // 4. Stok Bahan Baku Gudang Dapur (Segar & Terkelola)
        $bahanBakuData = [
            [
                'nama_bahan' => 'Beras putih',
                'kode_lot' => 'BRS-01',
                'kategori' => 'nasi',
                'stok_kg' => 80.00,
                'satuan' => 'kg',
                'is_utama' => true,
                'tanggal_masuk' => Carbon::now()->subDays(2)->setTime(9, 0),
                'tanggal_kedaluwarsa' => Carbon::now()->addMonths(6),
                'supplier' => 'UD Sumber Pangan Parepare',
            ],
            [
                'nama_bahan' => 'Daging ayam',
                'kode_lot' => 'AYM-01',
                'kategori' => 'lauk',
                'stok_kg' => 32.00,
                'satuan' => 'kg',
                'is_utama' => true,
                'tanggal_masuk' => Carbon::now()->subDay()->setTime(16, 0),
                'tanggal_kedaluwarsa' => Carbon::now()->addDays(3)->setTime(18, 0),
                'supplier' => 'Peternakan Ayam Sidrap',
            ],
            [
                'nama_bahan' => 'Ikan tongkol',
                'kode_lot' => 'IKN-01',
                'kategori' => 'lauk',
                'stok_kg' => 25.00,
                'satuan' => 'kg',
                'is_utama' => true,
                'tanggal_masuk' => Carbon::now()->setTime(2, 0),
                'tanggal_kedaluwarsa' => Carbon::now()->addDays(2)->setTime(12, 0),
                'supplier' => 'TPI Lappa Parepare',
            ],
            [
                'nama_bahan' => 'Telur ayam',
                'kode_lot' => 'TLR-01',
                'kategori' => 'lauk',
                'stok_kg' => 20.00,
                'satuan' => 'kg',
                'is_utama' => true,
                'tanggal_masuk' => Carbon::now()->subDay()->setTime(10, 0),
                'tanggal_kedaluwarsa' => Carbon::now()->addDays(10),
                'supplier' => 'Peternakan Sidrap',
            ],
            [
                'nama_bahan' => 'Tempe kedelai',
                'kode_lot' => 'TMP-01',
                'kategori' => 'lauk',
                'stok_kg' => 18.00,
                'satuan' => 'kg',
                'is_utama' => false,
                'tanggal_masuk' => Carbon::now()->subDay()->setTime(15, 30),
                'tanggal_kedaluwarsa' => Carbon::now()->addDays(3)->setTime(15, 0),
                'supplier' => 'Sentra Tempe Ujung Lare',
            ],
            [
                'nama_bahan' => 'Tahu putih',
                'kode_lot' => 'THU-01',
                'kategori' => 'lauk',
                'stok_kg' => 15.00,
                'satuan' => 'kg',
                'is_utama' => false,
                'tanggal_masuk' => Carbon::now()->subDay()->setTime(16, 0),
                'tanggal_kedaluwarsa' => Carbon::now()->addDays(2)->setTime(12, 0),
                'supplier' => 'Sentra Tahu Soreang',
            ],
            [
                'nama_bahan' => 'Bayam',
                'kode_lot' => 'BYM-01',
                'kategori' => 'sayur',
                'stok_kg' => 14.00,
                'satuan' => 'kg',
                'is_utama' => false,
                'tanggal_masuk' => Carbon::now()->setTime(1, 30),
                'tanggal_kedaluwarsa' => Carbon::now()->addDays(2)->setTime(10, 0),
                'supplier' => 'Pasar Lakessi Parepare',
            ],
            [
                'nama_bahan' => 'Kol putih',
                'kode_lot' => 'KOL-01',
                'kategori' => 'sayur',
                'stok_kg' => 12.00,
                'satuan' => 'kg',
                'is_utama' => false,
                'tanggal_masuk' => Carbon::now()->subDay()->setTime(8, 0),
                'tanggal_kedaluwarsa' => Carbon::now()->addDays(4),
                'supplier' => 'Pasar Lakessi Parepare',
            ],
            [
                'nama_bahan' => 'Jagung manis',
                'kode_lot' => 'JGG-01',
                'kategori' => 'sayur',
                'stok_kg' => 10.00,
                'satuan' => 'kg',
                'is_utama' => false,
                'tanggal_masuk' => Carbon::now()->subDay()->setTime(8, 30),
                'tanggal_kedaluwarsa' => Carbon::now()->addDays(5),
                'supplier' => 'Kelompok Tani Enrekang',
            ],
            [
                'nama_bahan' => 'Pisang raja',
                'kode_lot' => 'PSG-01',
                'kategori' => 'buah',
                'stok_kg' => 28.00,
                'satuan' => 'kg',
                'is_utama' => false,
                'tanggal_masuk' => Carbon::now()->subDay()->setTime(11, 0),
                'tanggal_kedaluwarsa' => Carbon::now()->addDays(4),
                'supplier' => 'Pasar Lakessi Parepare',
            ],
            [
                'nama_bahan' => 'Apel hijau',
                'kode_lot' => 'APL-01',
                'kategori' => 'buah',
                'stok_kg' => 22.00,
                'satuan' => 'kg',
                'is_utama' => false,
                'tanggal_masuk' => Carbon::now()->subDay()->setTime(13, 0),
                'tanggal_kedaluwarsa' => Carbon::now()->addDays(7),
                'supplier' => 'CV Buah Segar Sulawesi',
            ],
        ];

        $bbCreated = [];
        foreach ($bahanBakuData as $bb) {
            $created = BahanBaku::updateOrCreate(['kode_lot' => $bb['kode_lot']], $bb);
            $bbCreated[$bb['kode_lot']] = $created;
        }

        // 5. Data Menu Lengkap (Gizi Keseluruhan Porsi Kecil & Porsi Besar)
        $menuUtama = Menu::updateOrCreate(
            ['nama_menu' => 'Paket Nasi Ayam Semur & Tempe'],
            [
                'tanggal_penyajian' => Carbon::today(),
                'jenis_makanan' => 'Makanan lengkap',
                'ukuran_porsi_gram' => 450,
                'ukuran_porsi_besar_gram' => 450,
                'ukuran_porsi_kecil_gram' => 300,
                'jumlah_porsi_rencana' => 740,
                'porsi_besar_rencana' => 500,
                'porsi_kecil_rencana' => 240,
                'energi_kecil_kkal' => 628.50,
                'protein_kecil_g' => 23.40,
                'lemak_kecil_g' => 19.20,
                'karbohidrat_kecil_g' => 86.10,
                'serat_kecil_g' => 4.20,
                'energi_besar_kkal' => 812.40,
                'protein_besar_g' => 31.80,
                'lemak_besar_g' => 24.60,
                'karbohidrat_besar_g' => 112.50,
                'serat_besar_g' => 5.80,
                'status' => 'terpublikasi',
                'is_published' => true,
                'kelompok_penerima_id' => $sdn1->id,
            ]
        );

        $komposisiUtama = [
            ['kode_lot' => 'BRS-01', 'jumlah_batch' => 48.0, 'satuan' => 'kg', 'komponen' => 'Nasi Putih', 'besar' => 100.0, 'kecil' => 70.0],
            ['kode_lot' => 'AYM-01', 'jumlah_batch' => 28.0, 'satuan' => 'kg', 'komponen' => 'Ayam Semur', 'besar' => 60.0, 'kecil' => 45.0],
            ['kode_lot' => 'TMP-01', 'jumlah_batch' => 16.0, 'satuan' => 'kg', 'komponen' => 'Tempe Orek', 'besar' => 40.0, 'kecil' => 30.0],
            ['kode_lot' => 'BYM-01', 'jumlah_batch' => 14.0, 'satuan' => 'kg', 'komponen' => 'Sayur Bening Bayam', 'besar' => 50.0, 'kecil' => 35.0],
            ['kode_lot' => 'PSG-01', 'jumlah_batch' => 24.0, 'satuan' => 'kg', 'komponen' => 'Pisang Raja', 'besar' => 70.0, 'kecil' => 50.0],
        ];
        foreach ($komposisiUtama as $k) {
            MenuBahan::updateOrCreate(
                ['menu_id' => $menuUtama->id, 'bahan_baku_id' => $bbCreated[$k['kode_lot']]->id],
                [
                    'jumlah_batch' => $k['jumlah_batch'],
                    'satuan' => $k['satuan'],
                    'komponen' => $k['komponen'],
                    'berat_per_sajian_gram' => $k['besar'],
                    'berat_porsi_besar_gram' => $k['besar'],
                    'berat_porsi_kecil_gram' => $k['kecil'],
                ]
            );
        }

        // Menu 2: Terpublikasi Kemarin (Sesuai Data Gizi Excel)
        $menuKentucky = Menu::updateOrCreate(
            ['nama_menu' => 'Paket Nasi Ayam Kentucky & Oseng Tahu'],
            [
                'tanggal_penyajian' => Carbon::yesterday(),
                'jenis_makanan' => 'Makanan lengkap',
                'ukuran_porsi_gram' => 450,
                'ukuran_porsi_besar_gram' => 450,
                'ukuran_porsi_kecil_gram' => 300,
                'jumlah_porsi_rencana' => 740,
                'porsi_besar_rencana' => 500,
                'porsi_kecil_rencana' => 240,
                'energi_kecil_kkal' => 635.32,
                'protein_kecil_g' => 22.83,
                'lemak_kecil_g' => 38.51,
                'karbohidrat_kecil_g' => 51.81,
                'serat_kecil_g' => 1.47,
                'energi_besar_kkal' => 833.86,
                'protein_besar_g' => 29.24,
                'lemak_besar_g' => 46.54,
                'karbohidrat_besar_g' => 77.99,
                'serat_besar_g' => 2.24,
                'status' => 'terpublikasi',
                'is_published' => true,
                'kelompok_penerima_id' => $sdn4->id,
            ]
        );

        $komposisiKentucky = [
            ['kode_lot' => 'BRS-01', 'jumlah_batch' => 48.0, 'satuan' => 'kg', 'komponen' => 'Nasi Putih', 'besar' => 100.0, 'kecil' => 70.0],
            ['kode_lot' => 'AYM-01', 'jumlah_batch' => 30.0, 'satuan' => 'kg', 'komponen' => 'Ayam Kentucky', 'besar' => 65.0, 'kecil' => 45.0],
            ['kode_lot' => 'THU-01', 'jumlah_batch' => 15.0, 'satuan' => 'kg', 'komponen' => 'Oseng Tahu', 'besar' => 45.0, 'kecil' => 30.0],
            ['kode_lot' => 'KOL-01', 'jumlah_batch' => 12.0, 'satuan' => 'kg', 'komponen' => 'Tumis Kol + Jagung', 'besar' => 50.0, 'kecil' => 35.0],
            ['kode_lot' => 'APL-01', 'jumlah_batch' => 22.0, 'satuan' => 'kg', 'komponen' => 'Apel Hijau', 'besar' => 75.0, 'kecil' => 55.0],
        ];
        foreach ($komposisiKentucky as $k) {
            MenuBahan::updateOrCreate(
                ['menu_id' => $menuKentucky->id, 'bahan_baku_id' => $bbCreated[$k['kode_lot']]->id],
                [
                    'jumlah_batch' => $k['jumlah_batch'],
                    'satuan' => $k['satuan'],
                    'komponen' => $k['komponen'],
                    'berat_per_sajian_gram' => $k['besar'],
                    'berat_porsi_besar_gram' => $k['besar'],
                    'berat_porsi_kecil_gram' => $k['kecil'],
                ]
            );
        }

        // Menu 3: Tervalidasi (Besok — siap dipublikasikan Ahli Gizi)
        $menuTongkol = Menu::updateOrCreate(
            ['nama_menu' => 'Paket Ikan Tongkol Balado & Sayur Bayam'],
            [
                'tanggal_penyajian' => Carbon::tomorrow(),
                'jenis_makanan' => 'Makanan lengkap',
                'ukuran_porsi_gram' => 450,
                'ukuran_porsi_besar_gram' => 450,
                'ukuran_porsi_kecil_gram' => 300,
                'jumlah_porsi_rencana' => 740,
                'porsi_besar_rencana' => 500,
                'porsi_kecil_rencana' => 240,
                'energi_kecil_kkal' => 598.40,
                'protein_kecil_g' => 24.60,
                'lemak_kecil_g' => 16.80,
                'karbohidrat_kecil_g' => 84.50,
                'serat_kecil_g' => 4.60,
                'energi_besar_kkal' => 785.20,
                'protein_besar_g' => 33.10,
                'lemak_besar_g' => 21.40,
                'karbohidrat_besar_g' => 110.20,
                'serat_besar_g' => 6.10,
                'status' => 'tervalidasi',
                'is_published' => false,
                'kelompok_penerima_id' => $smpn2->id,
            ]
        );

        foreach ([
            ['kode_lot' => 'BRS-01', 'jumlah_batch' => 48.0, 'satuan' => 'kg', 'komponen' => 'Nasi Putih', 'besar' => 100.0, 'kecil' => 70.0],
            ['kode_lot' => 'IKN-01', 'jumlah_batch' => 24.0, 'satuan' => 'kg', 'komponen' => 'Ikan Tongkol Balado', 'besar' => 60.0, 'kecil' => 45.0],
            ['kode_lot' => 'BYM-01', 'jumlah_batch' => 14.0, 'satuan' => 'kg', 'komponen' => 'Sayur Bening Bayam', 'besar' => 50.0, 'kecil' => 35.0],
            ['kode_lot' => 'PSG-01', 'jumlah_batch' => 24.0, 'satuan' => 'kg', 'komponen' => 'Pisang Raja', 'besar' => 70.0, 'kecil' => 50.0],
        ] as $k) {
            MenuBahan::updateOrCreate(
                ['menu_id' => $menuTongkol->id, 'bahan_baku_id' => $bbCreated[$k['kode_lot']]->id],
                [
                    'jumlah_batch' => $k['jumlah_batch'],
                    'satuan' => $k['satuan'],
                    'komponen' => $k['komponen'],
                    'berat_per_sajian_gram' => $k['besar'],
                    'berat_porsi_besar_gram' => $k['besar'],
                    'berat_porsi_kecil_gram' => $k['kecil'],
                ]
            );
        }

        // Menu 4: Menunggu Validasi Ahli Gizi (Lusa)
        $menuTelur = Menu::updateOrCreate(
            ['nama_menu' => 'Paket Nasi Telur Balado & Tempe Orek'],
            [
                'tanggal_penyajian' => Carbon::today()->addDays(2),
                'jenis_makanan' => 'Makanan lengkap',
                'ukuran_porsi_gram' => 450,
                'ukuran_porsi_besar_gram' => 450,
                'ukuran_porsi_kecil_gram' => 300,
                'jumlah_porsi_rencana' => 740,
                'porsi_besar_rencana' => 500,
                'porsi_kecil_rencana' => 240,
                'status' => 'menunggu_validasi',
                'is_published' => false,
                'kelompok_penerima_id' => $paud->id,
            ]
        );

        foreach ([
            ['kode_lot' => 'BRS-01', 'jumlah_batch' => 46.0, 'satuan' => 'kg', 'komponen' => 'Nasi Putih', 'besar' => 95.0, 'kecil' => 65.0],
            ['kode_lot' => 'TLR-01', 'jumlah_batch' => 18.0, 'satuan' => 'kg', 'komponen' => 'Telur Balado', 'besar' => 55.0, 'kecil' => 40.0],
            ['kode_lot' => 'TMP-01', 'jumlah_batch' => 16.0, 'satuan' => 'kg', 'komponen' => 'Tempe Orek', 'besar' => 40.0, 'kecil' => 30.0],
            ['kode_lot' => 'JGG-01', 'jumlah_batch' => 10.0, 'satuan' => 'kg', 'komponen' => 'Tumis Jagung Manis', 'besar' => 45.0, 'kecil' => 35.0],
            ['kode_lot' => 'APL-01', 'jumlah_batch' => 20.0, 'satuan' => 'kg', 'komponen' => 'Apel Hijau', 'besar' => 70.0, 'kecil' => 50.0],
        ] as $k) {
            MenuBahan::updateOrCreate(
                ['menu_id' => $menuTelur->id, 'bahan_baku_id' => $bbCreated[$k['kode_lot']]->id],
                [
                    'jumlah_batch' => $k['jumlah_batch'],
                    'satuan' => $k['satuan'],
                    'komponen' => $k['komponen'],
                    'berat_per_sajian_gram' => $k['besar'],
                    'berat_porsi_besar_gram' => $k['besar'],
                    'berat_porsi_kecil_gram' => $k['kecil'],
                ]
            );
        }

        // 6. Jadwal Produksi Hari Ini (Tanpa Bentrok Petugas)
        $today = Carbon::today();
        $jadwals = [
            [
                'menu_id' => $menuUtama->id,
                'kelompok_penerima_id' => $sdn1->id,
                'batch_no' => 'Tahap 1',
                'tanggal' => $today,
                'tahap' => 'Olah · Nasi Putih',
                'waktu_mulai_rencana' => '02:15:00',
                'waktu_selesai_rencana' => '04:30:00',
                'petugas_rencana' => 'Tim Olah Nasi',
                'porsi_target' => 740,
                'target_tiba' => '07:45:00',
                'status' => 'Selesai',
            ],
            [
                'menu_id' => $menuUtama->id,
                'kelompok_penerima_id' => $sdn4->id,
                'batch_no' => 'Tahap 1',
                'tanggal' => $today,
                'tahap' => 'Olah · Ayam Semur & Tempe',
                'waktu_mulai_rencana' => '02:45:00',
                'waktu_selesai_rencana' => '05:15:00',
                'petugas_rencana' => 'Tim Olah Lauk',
                'porsi_target' => 740,
                'target_tiba' => '07:45:00',
                'status' => 'Selesai',
            ],
            [
                'menu_id' => $menuUtama->id,
                'kelompok_penerima_id' => $smpn2->id,
                'batch_no' => 'Tahap 1',
                'tanggal' => $today,
                'tahap' => 'Pemorsian & Pengemasan',
                'waktu_mulai_rencana' => '05:30:00',
                'waktu_selesai_rencana' => '06:45:00',
                'petugas_rencana' => 'Tim Kemas SPPG',
                'porsi_target' => 740,
                'target_tiba' => '07:45:00',
                'status' => 'Selesai',
            ],
            [
                'menu_id' => $menuUtama->id,
                'kelompok_penerima_id' => $sdn1->id,
                'batch_no' => 'Tahap 1',
                'tanggal' => $today,
                'tahap' => 'Distribusi · Armada 1',
                'waktu_mulai_rencana' => '07:00:00',
                'waktu_selesai_rencana' => '07:50:00',
                'petugas_rencana' => 'Dedi (Armada 1)',
                'porsi_target' => 740,
                'target_tiba' => '07:50:00',
                'status' => 'Selesai',
            ],
        ];

        foreach ($jadwals as $jdw) {
            JadwalProduksi::updateOrCreate(
                [
                    'menu_id' => $jdw['menu_id'],
                    'batch_no' => $jdw['batch_no'],
                    'tahap' => $jdw['tahap'],
                ],
                $jdw
            );
        }

        // 7. Alur Operasional Dapur Aktual (WITA, Tepat Waktu)
        AlurOperasional::updateOrCreate(
            ['menu_id' => $menuUtama->id, 'batch_no' => 'Tahap 1', 'tahap' => 'terima_bahan'],
            [
                'tanggal' => $today,
                'waktu_mulai_aktual' => $today->copy()->setTime(1, 30),
                'waktu_selesai_aktual' => $today->copy()->setTime(2, 0),
                'petugas_aktual' => 'Rudi · Tim Bahan',
                'status_tahap' => 'selesai',
                'porsi_terkemas' => 740,
                'catatan_kendala' => 'Seluruh bahan diterima segar dan lolos cek tanggal kedaluwarsa.',
            ]
        );

        AlurOperasional::updateOrCreate(
            ['menu_id' => $menuUtama->id, 'batch_no' => 'Tahap 1', 'tahap' => 'pengolahan'],
            [
                'tanggal' => $today,
                'waktu_mulai_aktual' => $today->copy()->setTime(2, 15),
                'waktu_selesai_aktual' => $today->copy()->setTime(5, 15),
                'petugas_aktual' => 'Budi · Tim Olah',
                'status_tahap' => 'selesai',
                'porsi_terkemas' => 740,
                'waktu_matang_nasi' => $today->copy()->setTime(4, 30),
                'waktu_matang_lauk' => $today->copy()->setTime(5, 15),
                'waktu_matang_sayur' => $today->copy()->setTime(5, 10),
                'waktu_matang_terakhir' => $today->copy()->setTime(5, 15),
            ]
        );

        AlurOperasional::updateOrCreate(
            ['menu_id' => $menuUtama->id, 'batch_no' => 'Tahap 1', 'tahap' => 'pengemasan'],
            [
                'tanggal' => $today,
                'waktu_mulai_aktual' => $today->copy()->setTime(5, 30),
                'waktu_selesai_aktual' => $today->copy()->setTime(6, 40),
                'petugas_aktual' => 'Sari · Tim Kemas',
                'status_tahap' => 'selesai',
                'porsi_terkemas' => 740,
                'catatan_kendala' => 'Terkemas lengkap 500 Porsi Besar dan 240 Porsi Kecil.',
                'waktu_matang_terakhir' => $today->copy()->setTime(5, 15),
            ]
        );

        $alurDistribusi = AlurOperasional::updateOrCreate(
            ['menu_id' => $menuUtama->id, 'batch_no' => 'Tahap 1', 'tahap' => 'pengantaran'],
            [
                'tanggal' => $today,
                'waktu_mulai_aktual' => $today->copy()->setTime(7, 0),
                'waktu_selesai_aktual' => $today->copy()->setTime(7, 45),
                'petugas_aktual' => 'Dedi · Armada 1',
                'status_tahap' => 'selesai',
                'porsi_terkemas' => 740,
                'waktu_matang_terakhir' => $today->copy()->setTime(5, 15),
            ]
        );

        // Titik pengantaran lengkap 4 sekolah
        $titikData = [
            [$sdn1, 'Dedi (Armada 1)', 'Ibu Nurhayati', 180, 110, 70, 7, 15],
            [$sdn4, 'Dedi (Armada 1)', 'Pak Herman', 220, 140, 80, 7, 25],
            [$smpn2, 'Arif (Armada 2)', 'Ibu Kartini', 250, 250, 0, 7, 35],
            [$paud, 'Arif (Armada 2)', 'Ibu Murni', 90, 0, 90, 7, 45],
        ];
        foreach ($titikData as [$kel, $kurir, $penerima, $tot, $besar, $kecil, $jamTiba, $menitTiba]) {
            PengantaranTitik::updateOrCreate(
                [
                    'alur_operasional_id' => $alurDistribusi->id,
                    'kelompok_penerima_id' => $kel->id,
                ],
                [
                    'petugas_antar' => $kurir,
                    'petugas_penerima' => $penerima,
                    'porsi_dikirim' => $tot,
                    'porsi_besar_dikirim' => $besar,
                    'porsi_kecil_dikirim' => $kecil,
                    'waktu_berangkat_aktual' => $today->copy()->setTime(7, 0),
                    'waktu_tiba_aktual' => $today->copy()->setTime($jamTiba, $menitTiba),
                    'status_antar' => 'Diterima',
                ]
            );
        }

        // 8. Prediksi Risiko Random Forest & Rekap KPI Mingguan
        KpiPrediksi::updateOrCreate(
            ['menu_id' => $menuUtama->id, 'batch_no' => 'Tahap 1'],
            [
                'tanggal' => $today,
                'kelompok_penerima_id' => $sdn1->id,
                'skor_sr' => 96.50,
                'skor_sx' => 100.00,
                'skor_sp' => 94.00,
                'skor_sq' => 95.00,
                'skor_sk' => 100.00,
                'skor_sw' => 94.00,
                'skor_sb' => 100.00,
                'skor_total' => 97.10,
                'kategori_kpi' => 'Baik',
                'kelas_prediksi' => 'Layak',
                'probabilitas_risiko' => 11.50,
                'is_warning_kedaluwarsa' => false,
                'keterangan_keputusan' => 'Seluruh tahapan selesai tepat waktu di bawah batas konsumsi aman 4 jam.',
            ]
        );

        KpiPrediksi::updateOrCreate(
            ['menu_id' => $menuKentucky->id, 'batch_no' => 'Tahap 1'],
            [
                'tanggal' => $today->copy()->subDay(),
                'kelompok_penerima_id' => $sdn4->id,
                'skor_sr' => 94.00,
                'skor_sx' => 100.00,
                'skor_sp' => 91.50,
                'skor_sq' => 92.00,
                'skor_sk' => 98.00,
                'skor_sw' => 91.00,
                'skor_sb' => 100.00,
                'skor_total' => 95.20,
                'kategori_kpi' => 'Baik',
                'kelas_prediksi' => 'Layak',
                'probabilitas_risiko' => 14.00,
                'is_warning_kedaluwarsa' => false,
                'keterangan_keputusan' => 'Distribusi ke 4 sekolah selesai sebelum pukul 08.00 WITA.',
            ]
        );
    }
}
