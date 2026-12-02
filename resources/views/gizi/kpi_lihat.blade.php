@extends('layouts.app')

@section('title', 'KPI Mingguan (Hanya Lihat)')

@section('content')
@php
    $w = config('mbg.kpi.weights', [
        'sr' => 0.10, 'sx' => 0.15, 'sp' => 0.10, 'sq' => 0.15, 'sk' => 0.25, 'sw' => 0.15, 'sb' => 0.10
    ]);

    $rows = [
        ['kode' => 'Sr', 'nama' => 'Terima bahan tepat waktu',     'bobot' => $w['sr'], 'val' => $rekapMinggu['skor_sr']],
        ['kode' => 'Sx', 'nama' => 'Kesegaran & kedaluwarsa bahan', 'bobot' => $w['sx'], 'val' => $rekapMinggu['skor_sx']],
        ['kode' => 'Sp', 'nama' => 'Mulai memasak sesuai jadwal',   'bobot' => $w['sp'], 'val' => $rekapMinggu['skor_sp']],
        ['kode' => 'Sq', 'nama' => 'Ketepatan pengemasan',          'bobot' => $w['sq'], 'val' => $rekapMinggu['skor_sq']],
        ['kode' => 'Sk', 'nama' => 'Kecukupan jumlah porsi',        'bobot' => $w['sk'], 'val' => $rekapMinggu['skor_sk']],
        ['kode' => 'Sw', 'nama' => 'Ketepatan waktu antar sekolah', 'bobot' => $w['sw'], 'val' => $rekapMinggu['skor_sw']],
        ['kode' => 'Sb', 'nama' => 'Batas aman konsumsi 4 jam',     'bobot' => $w['sb'], 'val' => $rekapMinggu['skor_sb']],
    ];

    $sumPoin = 0.0;
    $hasNilai = false;
    foreach ($rows as $idx => $r) {
        $poin = $r['val'] !== null ? round((float)$r['val'] * (float)$r['bobot'], 2) : null;
        $rows[$idx]['poin'] = $poin;
        if ($poin !== null) {
            $sumPoin += $poin;
            $hasNilai = true;
        }
    }

    $saranList = [];
    if ($hasNilai) {
        if ($rekapMinggu['is_warning_kedaluwarsa'] || ($rekapMinggu['skor_sx'] !== null && $rekapMinggu['skor_sx'] < 100)) {
            $saranList[] = ['prioritas' => 'Penting', 'teks' => 'Koordinasi dengan Admin gudang untuk memisahkan bahan yang mendekati atau melewati kedaluwarsa sebelum dimasak.'];
        }
        if ($rekapMinggu['skor_sk'] !== null && $rekapMinggu['skor_sk'] < 95) {
            $saranList[] = ['prioritas' => 'Perbaikan', 'teks' => 'Pastikan jumlah porsi terkemas sesuai total kebutuhan Porsi Besar dan Porsi Kecil.'];
        }
        if ($rekapMinggu['skor_sw'] !== null && $rekapMinggu['skor_sw'] < 85) {
            $saranList[] = ['prioritas' => 'Perbaikan', 'teks' => 'Evaluasi jam berangkat kurir agar makanan sampai di sekolah sesuai jadwal.'];
        }
        if ($rekapMinggu['skor_sb'] !== null && $rekapMinggu['skor_sb'] < 100) {
            $saranList[] = ['prioritas' => 'Penting', 'teks' => 'Percepat jeda antara masakan matang dan pengantaran agar batas aman 4 jam selalu terpenuhi.'];
        }
    }
@endphp

<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">KPI Mingguan &middot; Hanya Lihat</h1>
            <p class="text-xs text-slate-400 mt-1">
                Ringkasan kinerja operasional dapur periode <strong>{{ $rekapMinggu['label_minggu'] }}</strong>.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <form method="GET" action="{{ route('gizi.kpi.lihat') }}" class="inline-flex items-center">
                <select name="week_start" onchange="this.form.submit()" class="gizi-input" style="min-width:210px;">
                    @foreach($daftarMinggu as $wm)
                        <option value="{{ $wm['week_start'] }}" {{ $rekapMinggu['week_start'] === $wm['week_start'] ? 'selected' : '' }}>
                            {{ $wm['label'] }}
                        </option>
                    @endforeach
                </select>
            </form>
            <a href="{{ route('gizi.prediksi.lihat') }}" class="gizi-btn-secondary inline-flex items-center whitespace-nowrap">
                Prediksi Risiko &rarr;
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <!-- Kiri: Tabel Sederhana 7 Aspek -->
        <div class="lg:col-span-8 bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-4">
            <div>
                <h2 class="text-sm font-bold text-white">Rincian Penilaian 7 Aspek Dapur</h2>
                <p class="text-xs text-slate-400 mt-0.5">Poin tiap aspek dihitung dari Nilai &times; Bobot, lalu dijumlahkan menjadi skor mingguan.</p>
            </div>

            <div class="overflow-x-auto rounded-xl border border-[#1f3056]">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#182645] text-slate-300 font-semibold border-b border-[#1f3056]">
                            <th class="py-3 px-4">Aspek Penilaian</th>
                            <th class="py-3 px-4">Bobot</th>
                            <th class="py-3 px-4">Nilai</th>
                            <th class="py-3 px-4">Poin</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1f3056]/60 text-slate-300">
                        @foreach($rows as $r)
                            @php
                                $v = $r['val'];
                                $statusBadge = $v === null ? 'badge-gray' : ($v >= 90 ? 'badge-success' : ($v >= 75 ? 'badge-warning' : 'badge-danger'));
                                $statusText  = $v === null ? 'Belum ada' : ($v >= 90 ? 'Baik' : ($v >= 75 ? 'Cukup' : 'Perlu diperbaiki'));
                            @endphp
                            <tr class="hover:bg-[#182747]/40">
                                <td class="py-3 px-4">
                                    <span class="font-semibold text-white">{{ $r['nama'] }}</span>
                                    <span class="text-[11px] font-mono text-slate-400 ml-1">({{ $r['kode'] }})</span>
                                </td>
                                <td class="py-3 px-4 font-mono">{{ (int) round($r['bobot'] * 100) }}%</td>
                                <td class="py-3 px-4 font-mono font-semibold text-white">
                                    {{ $v !== null ? number_format((float)$v, 1, ',', '.') . '%' : '--' }}
                                </td>
                                <td class="py-3 px-4 font-mono font-bold text-[#164863]">
                                    {{ $r['poin'] !== null ? number_format($r['poin'], 2, ',', '.') : '--' }}
                                </td>
                                <td class="py-3 px-4">
                                    <span class="badge {{ $statusBadge }}">{{ $statusText }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="bg-[#182645] border-t border-[#1f3056] font-bold">
                            <td class="py-3 px-4 text-white">Total Nilai KPI Mingguan</td>
                            <td class="py-3 px-4 font-mono">100%</td>
                            <td class="py-3 px-4">&mdash;</td>
                            <td class="py-3 px-4 font-mono text-[#5027EF]">{{ $hasNilai ? number_format($sumPoin, 1, ',', '.') . '%' : '--' }}</td>
                            <td class="py-3 px-4">
                                <span class="badge {{ ($rekapMinggu['kategori_kpi'] === 'Baik') ? 'badge-success' : (($rekapMinggu['kategori_kpi'] === 'Prioritas perbaikan') ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $rekapMinggu['kategori_kpi'] ?? 'Menunggu' }}
                                </span>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Kanan: Skor Akhir + Saran & Masukan -->
        <div class="lg:col-span-4 space-y-4">
            <div class="bg-[#131f38] border border-[#1f3056] p-5 rounded-2xl space-y-2">
                <div class="text-xs font-semibold text-slate-400">Skor KPI Mingguan</div>
                <div class="flex items-baseline justify-between gap-2">
                    <div class="text-4xl font-extrabold text-white tabular-nums">
                        {{ $rekapMinggu['skor_total'] !== null ? number_format((float)$rekapMinggu['skor_total'], 1, ',', '.') . '%' : '--' }}
                    </div>
                    <span class="badge {{ ($rekapMinggu['kategori_kpi'] === 'Baik') ? 'badge-success' : (($rekapMinggu['kategori_kpi'] === 'Prioritas perbaikan') ? 'badge-danger' : 'badge-warning') }}">
                        {{ $rekapMinggu['kategori_kpi'] ?? 'Belum direkap' }}
                    </span>
                </div>
                <div class="text-[11px] text-slate-400 pt-2 border-t border-[#1f3056]">
                    &ge;90% Baik &bull; 75&ndash;89% Perlu perbaikan &bull; &lt;75% Prioritas perbaikan.
                </div>
            </div>

            <div class="bg-[#131f38] border border-[#1f3056] p-5 rounded-2xl space-y-3">
                <h3 class="text-sm font-bold text-white">Saran &amp; Masukan Minggu Ini</h3>
                @if(!$hasNilai)
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Menunggu Admin SPPG menghitung rekap KPI untuk periode ini.
                    </p>
                @elseif(empty($saranList))
                    <div class="p-3.5 rounded-xl bg-emerald-950/30 border border-emerald-700/40 text-xs text-emerald-200 leading-relaxed">
                        Kinerja operasional dapur minggu ini sudah sangat baik. Seluruh aspek keamanan pangan, porsi, dan ketepatan antar berjalan sesuai target.
                    </div>
                @else
                    <div class="space-y-2.5">
                        @foreach($saranList as $sr)
                            <div class="p-3 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] text-xs text-[#1E293B] leading-relaxed">
                                <span class="badge {{ $sr['prioritas'] === 'Penting' ? 'badge-danger' : 'badge-warning' }} mb-1">{{ $sr['prioritas'] }}</span>
                                <div>{{ $sr['teks'] }}</div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Riwayat KPI 6 Minggu Terakhir -->
    <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-4">
        <h2 class="text-sm font-bold text-white">Riwayat KPI 6 Minggu Terakhir</h2>
        <div class="overflow-x-auto rounded-xl border border-[#1f3056]">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#182645] text-slate-300 font-semibold border-b border-[#1f3056]">
                        <th class="py-3 px-4">Periode Minggu</th>
                        <th class="py-3 px-4">Jumlah Data</th>
                        <th class="py-3 px-4">Skor Total</th>
                        <th class="py-3 px-4">Kategori</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1f3056]/60 text-slate-300">
                    @foreach($riwayatMingguan as $rw)
                        <tr class="hover:bg-[#182747]/40 cursor-pointer" onclick="window.location='{{ route('gizi.kpi.lihat', ['week_start' => $rw['week_start']]) }}'">
                            <td class="py-3 px-4 font-semibold text-white">{{ $rw['label_minggu'] }}</td>
                            <td class="py-3 px-4">{{ $rw['jumlah_batch'] }}</td>
                            <td class="py-3 px-4 font-mono font-semibold text-white">
                                {{ $rw['skor_total'] !== null ? number_format((float)$rw['skor_total'], 1, ',', '.') . '%' : '--' }}
                            </td>
                            <td class="py-3 px-4">
                                <span class="badge {{ ($rw['kategori_kpi'] === 'Baik') ? 'badge-success' : (($rw['kategori_kpi'] === 'Prioritas perbaikan') ? 'badge-danger' : 'badge-warning') }}">
                                    {{ $rw['kategori_kpi'] ?? 'Menunggu' }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
