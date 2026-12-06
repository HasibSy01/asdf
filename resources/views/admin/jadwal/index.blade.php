@extends('layouts.app')

@section('title', 'Jadwal & Pencatatan Tahap')

@section('content')
@php
    $canWriteJadwal = auth()->user()->canWriteModule('jadwal_tahap');
    $alurTerima = $alurs->get('terima_bahan');
    $alurOlah   = $alurs->get('pengolahan');
    $alurKemas  = $alurs->get('pengemasan');
    $alurDist   = $alurs->get('pengantaran');

    $tahapRows = [
        ['key' => 'terima_bahan', 'label' => 'Terima bahan', 'alur' => $alurTerima],
        ['key' => 'pengolahan',   'label' => 'Olah',         'alur' => $alurOlah],
        ['key' => 'pengemasan',   'label' => 'Kemas',        'alur' => $alurKemas],
        ['key' => 'pengantaran',  'label' => 'Distribusi',   'alur' => $alurDist],
    ];

    $mNasi  = $alurOlah?->waktu_matang_nasi  ? \Carbon\Carbon::parse($alurOlah->waktu_matang_nasi)  : null;
    $mLauk  = $alurOlah?->waktu_matang_lauk  ? \Carbon\Carbon::parse($alurOlah->waktu_matang_lauk)  : null;
    $mSayur = $alurOlah?->waktu_matang_sayur ? \Carbon\Carbon::parse($alurOlah->waktu_matang_sayur) : null;
    $komponenRows = [
        ['key' => 'nasi',  'label' => 'Nasi',  'dt' => $mNasi],
        ['key' => 'lauk',  'label' => 'Lauk',  'dt' => $mLauk],
        ['key' => 'sayur', 'label' => 'Sayur', 'dt' => $mSayur],
    ];
@endphp

<div class="space-y-6">
    <!-- Header & Aksi Utama -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Jadwal &amp; Pencatatan Tahap</h1>
            <p class="text-xs text-slate-400 mt-1">
                Atur rencana jadwal dan rekam jam kerja dapur real-time WITA dalam satu halaman.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <div class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-[#FFFFFF] border border-[#CBD5E1] text-xs font-mono font-bold text-[#164863] whitespace-nowrap">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span id="realtime-clock-wita">{{ now()->format('H.i.s') }} WITA</span>
            </div>
            @if($canWriteJadwal)
            <button type="button" onclick="openJadwalModalCreate()" class="gizi-btn-primary whitespace-nowrap">
                + Tambah Rencana Jadwal
            </button>
            @endif
            @if(auth()->user()->canAccessModule('prediksi_risiko'))
            <a href="{{ (auth()->user()->isAdmin() || auth()->user()->canWriteModule('prediksi_risiko')) ? route('admin.prediksi.index', ['menu_id' => $activeMenu?->id, 'batch_no' => $batchNo]) : route('gizi.prediksi.lihat', ['menu_id' => $activeMenu?->id, 'batch_no' => $batchNo]) }}" class="gizi-btn-secondary inline-flex items-center whitespace-nowrap">
                Prediksi Risiko &rarr;
            </a>
            @endif
        </div>
    </div>

    <!-- Filter Ringkas Menu -->
    <form method="GET" action="{{ route('admin.jadwal.index') }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
        <div class="w-full sm:max-w-md">
            <label class="gizi-field-label">Menu &amp; Tanggal</label>
            <select name="menu_id" onchange="this.form.submit()" class="gizi-input">
                @foreach($menus as $m)
                    <option value="{{ $m->id }}" {{ $activeMenu && $activeMenu->id === $m->id ? 'selected' : '' }}>
                        {{ $m->nama_menu }} &middot; {{ optional($m->tanggal_penyajian)->format('d M Y') }}
                    </option>
                @endforeach
            </select>
        </div>
        @if(request('menu_id') || request('tanggal'))
            <a href="{{ route('admin.jadwal.index') }}" class="gizi-btn-secondary inline-flex items-center">Reset Filter</a>
        @endif
    </form>

    <!-- BAGIAN 1: Pencatatan Cepat Waktu Tahapan + Waktu Matang Komponen -->
    <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold text-white">Pencatatan Cepat Tahapan Dapur</h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Status <strong>Tepat waktu</strong> atau <strong>Terlambat</strong> ditentukan langsung dari jam selesai pada <strong>Rencana Jadwal Produksi</strong> di bawah.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-[#1f3056]">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#182645] text-slate-300 font-semibold border-b border-[#1f3056]">
                        <th class="py-3 px-4">Tahap</th>
                        <th class="py-3 px-4">Target Rencana Jadwal</th>
                        <th class="py-3 px-4">Mulai aktual</th>
                        <th class="py-3 px-4">Selesai &amp; Durasi</th>
                        <th class="py-3 px-4">Petugas &amp; Porsi</th>
                        <th class="py-3 px-4">Keputusan / Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1f3056]/60 text-slate-300">
                    @foreach($tahapRows as $tr)
                        @php
                            $al = $tr['alur'];
                            $acuan = $jadwalAcuanMap[$tr['key']] ?? ['has_jadwal' => false, 'mulai_rencana' => null, 'selesai_rencana' => null, 'target_selesai' => null, 'petugas_rencana' => null];
                            $mulaiCarbon = $al?->waktu_mulai_aktual ? \Carbon\Carbon::parse($al->waktu_mulai_aktual) : null;
                            $selesaiCarbon = $al?->waktu_selesai_aktual ? \Carbon\Carbon::parse($al->waktu_selesai_aktual) : null;
                            $mulaiStr = $mulaiCarbon ? $mulaiCarbon->format('H.i') : '';
                            $selesaiStr = $selesaiCarbon ? $selesaiCarbon->format('H.i') : '';
                            $durasiMenit = ($mulaiCarbon && $selesaiCarbon && $selesaiCarbon->gte($mulaiCarbon))
                                ? (int) round($mulaiCarbon->diffInMinutes($selesaiCarbon))
                                : null;
                            $rowStatus = $al?->status_tahap ?? 'belum_mulai';

                            $selisihTerlambat = 0;
                            if ($selesaiCarbon && $acuan['target_selesai']) {
                                $tglAcuan = optional($al->tanggal)->format('Y-m-d') ?? optional($activeMenu?->tanggal_penyajian)->format('Y-m-d') ?? date('Y-m-d');
                                $targetBase = \Carbon\Carbon::parse($tglAcuan . ' ' . substr((string)$acuan['target_selesai'], 0, 5) . ':00');
                                if ($rowStatus === 'terlambat' && $selesaiCarbon->gt($targetBase)) {
                                    $selisihTerlambat = max(1, (int) round($targetBase->diffInMinutes($selesaiCarbon)));
                                }
                            }
                        @endphp
                        <tr class="hover:bg-[#182747]/40">
                            <td class="py-3.5 px-4 font-semibold text-white">{{ $tr['label'] }}</td>
                            <td class="py-3.5 px-4 font-mono">
                                @if($acuan['has_jadwal'])
                                    <div class="font-semibold text-[#164863]">
                                        {{ str_replace(':', '.', $acuan['mulai_rencana']) }} &ndash; {{ str_replace(':', '.', $acuan['selesai_rencana']) }} WITA
                                    </div>
                                    <div class="text-[10px] font-sans font-semibold text-emerald-400">Terhubung Rencana Jadwal</div>
                                @else
                                    <div class="text-slate-400">
                                        Batas standar &le; {{ $acuan['target_selesai'] ? str_replace(':', '.', substr($acuan['target_selesai'], 0, 5)) . ' WITA' : '-' }}
                                    </div>
                                    <button type="button" onclick="openJadwalModalForStage('{{ $tr['label'] }}')" class="text-[10px] font-sans font-bold text-[#164863] underline bg-transparent border-0 p-0 cursor-pointer mt-0.5">
                                        + Atur di Rencana Jadwal
                                    </button>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-mono">
                                {{ $mulaiStr ? $mulaiStr . ' WITA' : 'Belum mulai' }}
                            </td>
                            <td class="py-3.5 px-4 font-mono">
                                @if($selesaiStr)
                                    <div class="font-semibold text-white">{{ $selesaiStr }} WITA</div>
                                    @if($durasiMenit !== null)
                                        <span class="inline-block mt-0.5 px-2 py-0.5 rounded-full bg-emerald-950 text-[10px] font-bold">
                                            Durasi: {{ $durasiMenit }} menit
                                        </span>
                                    @endif
                                @elseif($rowStatus === 'berlangsung')
                                    <span class="text-sky-300 font-semibold">Sedang berjalan...</span>
                                    @if($mulaiCarbon)
                                        <div class="text-[11px] font-mono text-slate-400 mt-0.5 live-elapsed" data-mulai-iso="{{ $mulaiCarbon->toIso8601String() }}">
                                            Menghitung durasi...
                                        </div>
                                    @endif
                                @else
                                    <span>Belum selesai</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                {{ $al?->petugas_aktual ?: ($acuan['petugas_rencana'] ?? '-') }}
                                @if($al?->porsi_terkemas)
                                    <span class="text-[11px] text-sky-300">({{ $al->porsi_terkemas }} porsi)</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    @if($activeMenu)
                                        @if($rowStatus === 'belum_mulai')
                                            @if($canWriteJadwal)
                                            <form method="POST" action="{{ route('admin.tahap.quick') }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="menu_id" value="{{ $activeMenu->id }}">
                                                <input type="hidden" name="batch_no" value="{{ $batchNo }}">
                                                <input type="hidden" name="tahap" value="{{ $tr['key'] }}">
                                                <input type="hidden" name="aksi" value="mulai">
                                                <button type="submit" class="gizi-tbl-btn">Mulai</button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.tahap.quick') }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="menu_id" value="{{ $activeMenu->id }}">
                                                <input type="hidden" name="batch_no" value="{{ $batchNo }}">
                                                <input type="hidden" name="tahap" value="{{ $tr['key'] }}">
                                                <input type="hidden" name="aksi" value="selesai">
                                                <button type="submit" class="gizi-btn-primary" style="height:28px;padding:0 11px;font-size:11.5px;">Selesai Sekarang</button>
                                            </form>
                                            @else
                                            <span class="badge badge-warning">Belum mulai</span>
                                            @endif
                                        @elseif($rowStatus === 'berlangsung')
                                            <span class="badge badge-info">Berlangsung</span>
                                            @if($canWriteJadwal)
                                            <form method="POST" action="{{ route('admin.tahap.quick') }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="menu_id" value="{{ $activeMenu->id }}">
                                                <input type="hidden" name="batch_no" value="{{ $batchNo }}">
                                                <input type="hidden" name="tahap" value="{{ $tr['key'] }}">
                                                <input type="hidden" name="aksi" value="selesai">
                                                <button type="submit" class="gizi-btn-primary" style="height:28px;padding:0 11px;font-size:11.5px;">✓ Selesai Sekarang</button>
                                            </form>
                                            @endif
                                        @else
                                            <span class="badge {{ $rowStatus === 'terlambat' ? 'badge-danger' : 'badge-success' }}">
                                                @if($rowStatus === 'terlambat')
                                                    Terlambat{{ $selisihTerlambat > 0 ? ' (+' . $selisihTerlambat . ' mnt)' : '' }}
                                                @else
                                                    ✓ Tepat waktu
                                                @endif
                                            </span>
                                            @if($canWriteJadwal)
                                            <form method="POST" action="{{ route('admin.tahap.quick') }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="menu_id" value="{{ $activeMenu->id }}">
                                                <input type="hidden" name="batch_no" value="{{ $batchNo }}">
                                                <input type="hidden" name="tahap" value="{{ $tr['key'] }}">
                                                <input type="hidden" name="aksi" value="mulai">
                                                <button type="submit" class="gizi-tbl-btn">Mulai Ulang</button>
                                            </form>
                                            @endif
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Baris Ringkas Waktu Matang Komponen (Batas Aman 4 Jam) -->
        @if($activeMenu)
            <div class="pt-2 border-t border-[#1f3056] space-y-2.5">
                <div class="text-xs font-bold text-white">Waktu matang per komponen (batas aman 4 jam)</div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    @foreach($komponenRows as $kr)
                        <div class="p-3.5 rounded-xl bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-between gap-3">
                            <div class="space-y-0.5">
                                <div class="text-xs font-bold text-[#0F172A]">{{ $kr['label'] }}</div>
                                <div class="text-[11px] font-mono text-[#475569]">
                                    Matang: <strong class="text-[#0F172A]">{{ $kr['dt'] ? $kr['dt']->format('H.i') . ' WITA' : '-' }}</strong>
                                </div>
                                <div class="text-[11px] font-mono text-[#0F766E] font-semibold">
                                    Aman &le; {{ $kr['dt'] ? $kr['dt']->copy()->addHours(4)->format('H.i') . ' WITA' : '--' }}
                                </div>
                            </div>
                            @if($canWriteJadwal)
                            <form method="POST" action="{{ route('admin.tahap.quick') }}" class="inline shrink-0">
                                @csrf
                                <input type="hidden" name="menu_id" value="{{ $activeMenu->id }}">
                                <input type="hidden" name="batch_no" value="{{ $batchNo }}">
                                <input type="hidden" name="tahap" value="pengolahan">
                                <input type="hidden" name="aksi" value="komponen">
                                <input type="hidden" name="komponen" value="{{ $kr['key'] }}">
                                <button type="submit" class="gizi-tbl-btn">
                                    {{ $kr['dt'] ? 'Perbarui' : 'Matang' }}
                                </button>
                            </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- BAGIAN 2: Rencana Jadwal Produksi -->
    <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-white">Rencana Jadwal Produksi</h2>
                <p class="text-xs text-slate-400 mt-0.5">Jadwal petugas olah, kemas, dan distribusi. Petugas yang sama tidak bisa bentrok di jam beririsan.</p>
            </div>
            @if($canWriteJadwal)
            <button type="button" onclick="openJadwalModalCreate()" class="gizi-btn-primary whitespace-nowrap">
                + Tambah Rencana Jadwal
            </button>
            @endif
        </div>

        @if(!empty($bentrokIds))
            <div class="p-3 bg-rose-950/40 border border-rose-800/60 rounded-xl text-xs text-rose-300">
                Terdeteksi {{ count($bentrokIds) }} jadwal bentrok petugas di hari dan jam yang beririsan. Sesuaikan jadwal yang ditandai.
            </div>
        @endif

        <div class="overflow-x-auto rounded-xl border border-[#1f3056]">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#182645] text-slate-300 font-semibold border-b border-[#1f3056]">
                        <th class="py-3 px-4">Tanggal</th>
                        <th class="py-3 px-4">Tahap &amp; Menu</th>
                        <th class="py-3 px-4">Jam Rencana</th>
                        <th class="py-3 px-4">Petugas &amp; Sasaran</th>
                        <th class="py-3 px-4">Status / Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1f3056]/60 text-slate-300">
                    @forelse($jadwalList as $j)
                        @php $isBentrok = in_array($j->id, $bentrokIds); @endphp
                        <tr class="hover:bg-[#182747]/40 {{ $isBentrok ? 'bg-rose-950/20' : '' }}">
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-white">{{ optional($j->tanggal)->format('d M Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-semibold text-white">{{ $j->tahap }}</div>
                                <div class="text-[11px] text-slate-400">{{ $j->menu?->nama_menu ?? '-' }}</div>
                            </td>
                            <td class="py-3.5 px-4 font-mono">
                                {{ substr($j->waktu_mulai_rencana, 0, 5) }} &ndash; {{ substr($j->waktu_selesai_rencana, 0, 5) }} WITA
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="text-white">{{ $j->petugas_rencana }}</div>
                                <div class="text-[11px] text-slate-400">{{ $j->kelompokPenerima?->nama_kelompok ?? '-' }} ({{ $j->porsi_target }} porsi)</div>
                                @if($isBentrok)
                                    <span class="badge badge-danger mt-1">Bentrok petugas</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="mb-1.5">
                                    <span class="badge {{ $j->status === 'Terlambat' ? 'badge-danger' : ($j->status === 'Selesai' ? 'badge-success' : 'badge-info') }}">{{ $j->status }}</span>
                                </div>
                                @if($canWriteJadwal)
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick='fillJadwalEdit(@json($j))' class="gizi-tbl-btn">Ubah</button>
                                    <form method="POST" action="{{ route('admin.jadwal.destroy', $j->id) }}" class="inline" onsubmit="return mbgConfirmForm(event, 'Hapus baris jadwal {{ addslashes($j->tahap) }}?', 'Hapus Jadwal Produksi?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="gizi-tbl-btn-danger">Hapus</button>
                                    </form>
                                </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-6 text-center text-slate-400">Belum ada rencana jadwal terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- BAGIAN 3: Realisasi Pengantaran per Sekolah (Hanya tampil jika tahap Distribusi sudah berjalan/selesai) -->
    @if($titiks->isNotEmpty())
        <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-4">
            <h2 class="text-sm font-bold text-white">Realisasi Pengantaran per Sekolah</h2>

            <div class="overflow-x-auto rounded-xl border border-[#1f3056]">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#182645] text-slate-300 font-semibold border-b border-[#1f3056]">
                            <th class="py-3 px-4">Sekolah / Kurir</th>
                            <th class="py-3 px-4">Porsi Besar &amp; Kecil</th>
                            <th class="py-3 px-4">Berangkat / Tiba</th>
                            <th class="py-3 px-4">Penerima &amp; Status</th>
                            <th class="py-3 px-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1f3056]/60 text-slate-300">
                        @foreach($titiks as $t)
                            <form method="POST" action="{{ route('admin.tahap.titik.update', $t->id) }}">
                                @csrf
                                <tr class="hover:bg-[#182747]/40">
                                    <td class="py-3 px-4 font-semibold text-white">
                                        {{ $t->kelompokPenerima?->nama_kelompok ?? 'Titik #' . $t->id }}
                                        <input type="text" name="petugas_antar" value="{{ $t->petugas_antar }}" placeholder="Petugas antar"
                                               class="gizi-input mt-1 text-xs" style="height:30px;">
                                    </td>
                                    <td class="py-3 px-4 space-y-1">
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-[10px] text-slate-400 w-10">Besar</span>
                                            <input type="number" name="porsi_besar_dikirim" value="{{ $t->porsi_besar_dikirim ?: $t->porsi_dikirim }}" min="0"
                                                   class="gizi-input w-20 text-xs" style="height:28px;">
                                        </div>
                                        <div class="flex items-center gap-1.5">
                                            <span class="text-[10px] text-slate-400 w-10">Kecil</span>
                                            <input type="number" name="porsi_kecil_dikirim" value="{{ $t->porsi_kecil_dikirim ?? 0 }}" min="0"
                                                   class="gizi-input w-20 text-xs" style="height:28px;">
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 space-y-1">
                                        <div class="flex items-center gap-1">
                                            <span class="text-[10px] text-slate-400 w-12">Berangkat</span>
                                            <input type="time" name="waktu_berangkat_aktual"
                                                   value="{{ $t->waktu_berangkat_aktual ? \Carbon\Carbon::parse($t->waktu_berangkat_aktual)->format('H:i') : '' }}"
                                                   class="gizi-input font-mono text-xs" style="height:28px;width:108px;">
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <span class="text-[10px] text-slate-400 w-12">Tiba</span>
                                            <input type="time" name="waktu_tiba_aktual"
                                                   value="{{ $t->waktu_tiba_aktual ? \Carbon\Carbon::parse($t->waktu_tiba_aktual)->format('H:i') : '' }}"
                                                   class="gizi-input font-mono text-xs" style="height:28px;width:108px;">
                                        </div>
                                    </td>
                                    <td class="py-3 px-4 space-y-1">
                                        <input type="text" name="petugas_penerima" value="{{ $t->petugas_penerima }}" placeholder="Nama penerima di sekolah"
                                               class="gizi-input text-xs" style="height:28px;">
                                        <select name="status_antar" class="gizi-input text-xs" style="height:28px;">
                                            @foreach(['Belum distribusi', 'Dikirim', 'Diterima'] as $sa)
                                                <option value="{{ $sa }}" {{ $t->status_antar === $sa ? 'selected' : '' }}>{{ $sa }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="py-3 px-4">
                                        @if($canWriteJadwal)
                                        <button type="submit" class="gizi-btn-primary" style="height:30px;padding:0 12px;font-size:11.5px;">
                                            Simpan
                                        </button>
                                        @else
                                        <span class="badge badge-info">Baca</span>
                                        @endif
                                    </td>
                                </tr>
                            </form>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

<!-- Popup Modal: Tambah / Ubah Rencana Jadwal -->
<div id="jadwal-modal" class="gizi-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="jadwal-form-title">
    <div class="gizi-modal-dialog gizi-modal-dialog-wide" style="max-width: 740px;" onclick="event.stopPropagation()">
        <div class="gizi-modal-header">
            <div>
                <h2 class="gizi-modal-title" id="jadwal-form-title">Tambah Rencana Jadwal</h2>
                <p class="gizi-modal-subtitle" id="jadwal-form-subtitle">
                    Atur menu, kelompok sasaran, petugas, dan rentang jam kerja dapur.
                </p>
            </div>
            <button type="button" class="gizi-modal-close" onclick="closeJadwalModal()" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form id="jadwal-form" method="POST" action="{{ route('admin.jadwal.store') }}">
            @csrf
            <input type="hidden" name="batch_no" id="input-jadwal-batch" value="Tahap 1">

            <div class="gizi-modal-body">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="gizi-field-label" for="input-jadwal-menu">Menu<span class="req">*</span></label>
                        <select name="menu_id" id="input-jadwal-menu" required class="gizi-input">
                            @foreach($menus as $m)
                                <option value="{{ $m->id }}" {{ (string)old('menu_id', $activeMenu?->id) === (string)$m->id ? 'selected' : '' }}>
                                    {{ $m->nama_menu }} ({{ optional($m->tanggal_penyajian)->format('d M') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="gizi-field-label" for="input-jadwal-kel">Kelompok sasaran<span class="req">*</span></label>
                        <select name="kelompok_penerima_id" id="input-jadwal-kel" required class="gizi-input">
                            @foreach($kelompoks as $kel)
                                <option value="{{ $kel->id }}" {{ (string)old('kelompok_penerima_id') === (string)$kel->id ? 'selected' : '' }}>
                                    {{ $kel->nama_kelompok }} ({{ $kel->jumlah_penerima }} porsi)
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="gizi-section-box">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <div class="gizi-section-label">Detail Tahap &amp; Jam Rencana (WITA)</div>
                        <div class="flex items-center gap-2">
                            <span id="jadwal-realtime-clock" class="text-[11px] font-mono font-bold text-[#164863]">
                                {{ now()->format('H.i.s') }} WITA
                            </span>
                            <button type="button" onclick="applyRealtimeJadwal()" class="gizi-tbl-btn" style="padding:2px 8px;font-size:11px;">
                                Pakai Jam Sekarang
                            </button>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div>
                            <label class="gizi-field-label" for="input-jadwal-tanggal">Tanggal<span class="req">*</span></label>
                            <input type="date" name="tanggal" id="input-jadwal-tanggal" value="{{ old('tanggal', now()->format('Y-m-d')) }}" required class="gizi-input">
                        </div>
                        <div>
                            <label class="gizi-field-label" for="input-tahap">Tahap / komponen<span class="req">*</span></label>
                            <input type="text" name="tahap" id="input-tahap" list="daftar-tahap-dapur" value="{{ old('tahap', 'Olah · Nasi') }}" required placeholder="Contoh: Olah · Sayur" class="gizi-input">
                            <datalist id="daftar-tahap-dapur">
                                <option value="Terima bahan">
                                <option value="Olah · Nasi">
                                <option value="Olah · Lauk & Sayur">
                                <option value="Kemas · Pemorsian">
                                <option value="Distribusi · Armada 1">
                            </datalist>
                        </div>
                        <div>
                            <label class="gizi-field-label" for="input-petugas">Petugas rencana<span class="req">*</span></label>
                            <input type="text" name="petugas_rencana" id="input-petugas" value="{{ old('petugas_rencana', 'Tim Olah Sayur') }}" required class="gizi-input">
                        </div>
                        <div>
                            <label class="gizi-field-label" for="input-porsi-target">Porsi target<span class="req">*</span></label>
                            <div class="gizi-input-group">
                                <input type="number" min="1" name="porsi_target" id="input-porsi-target" value="{{ old('porsi_target', $activeMenu?->jumlah_porsi_rencana ?? 300) }}" required class="gizi-input">
                                <span class="gizi-input-unit">prs</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="gizi-field-label" for="input-mulai">Waktu mulai (WITA)<span class="req">*</span></label>
                            <input type="time" name="waktu_mulai_rencana" id="input-mulai" value="{{ old('waktu_mulai_rencana', now()->format('H:i')) }}" required class="gizi-input font-mono">
                        </div>
                        <div>
                            <label class="gizi-field-label" for="input-selesai">Waktu selesai (WITA)<span class="req">*</span></label>
                            <input type="time" name="waktu_selesai_rencana" id="input-selesai" value="{{ old('waktu_selesai_rencana', now()->addHour()->format('H:i')) }}" required class="gizi-input font-mono">
                        </div>
                        <div>
                            <label class="gizi-field-label" for="input-jadwal-status">Status jadwal</label>
                            <select name="status" id="input-jadwal-status" class="gizi-input">
                                <option value="Direncanakan">Direncanakan</option>
                                <option value="Berlangsung">Berlangsung</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="gizi-modal-footer">
                <button type="button" onclick="closeJadwalModal()" class="gizi-btn-secondary">Batal</button>
                <button type="submit" id="btn-submit-jadwal" class="gizi-btn-primary">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<script>
    const jadwalModal = document.getElementById('jadwal-modal');
    const jadwalStoreUrl = "{{ route('admin.jadwal.store') }}";
    const defaultPorsiTarget = {{ $activeMenu?->jumlah_porsi_rencana ?? 300 }};
    const fmtJadwalWita = new Intl.DateTimeFormat('en-GB', {
        timeZone: 'Asia/Makassar',
        year: 'numeric',
        month: '2-digit',
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: false
    });

    function getWitaParts(dateObj) {
        const parts = fmtJadwalWita.formatToParts(dateObj);
        const get = (type) => parts.find(p => p.type === type)?.value ?? '00';
        return {
            date: get('year') + '-' + get('month') + '-' + get('day'),
            hm: get('hour') + ':' + get('minute'),
            hmsDot: get('hour') + '.' + get('minute') + '.' + get('second')
        };
    }

    function applyRealtimeJadwal() {
        const now = new Date();
        const later = new Date(now.getTime() + 60 * 60 * 1000);
        const nowParts = getWitaParts(now);
        const laterParts = getWitaParts(later);
        document.getElementById('input-jadwal-tanggal').value = nowParts.date;
        document.getElementById('input-mulai').value = nowParts.hm;
        document.getElementById('input-selesai').value = laterParts.hm;
    }

    function tickAllClocks() {
        const now = new Date();
        const textWita = getWitaParts(now).hmsDot + ' WITA';
        const mainClock = document.getElementById('realtime-clock-wita');
        const modalClock = document.getElementById('jadwal-realtime-clock');
        if (mainClock) mainClock.textContent = textWita;
        if (modalClock) modalClock.textContent = textWita;

        document.querySelectorAll('.live-elapsed').forEach(function (el) {
            const startMs = Date.parse(el.getAttribute('data-mulai-iso'));
            if (!isNaN(startMs)) {
                const diffSec = Math.max(0, Math.floor((now.getTime() - startMs) / 1000));
                const hrs = Math.floor(diffSec / 3600);
                const mins = Math.floor((diffSec % 3600) / 60);
                const secs = diffSec % 60;
                el.textContent = hrs > 0
                    ? 'Berjalan: ' + hrs + 'j ' + mins + 'm ' + secs + 'd'
                    : 'Berjalan: ' + mins + 'm ' + secs + 'd';
            }
        });
    }
    tickAllClocks();
    setInterval(tickAllClocks, 1000);

    function openJadwalModal() {
        jadwalModal.classList.add('open');
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
            const el = document.getElementById('input-tahap');
            if (el) el.focus();
        }, 80);
    }

    function closeJadwalModal() {
        jadwalModal.classList.remove('open');
        document.body.style.overflow = '';
    }

    function openJadwalModalCreate() {
        resetJadwalForm();
        openJadwalModal();
    }

    function openJadwalModalForStage(stageLabel) {
        resetJadwalForm();
        document.getElementById('input-tahap').value = stageLabel;
        openJadwalModal();
    }

    function fillJadwalEdit(item) {
        document.getElementById('jadwal-form-title').innerText = 'Ubah Jadwal · ' + (item.tahap || '');
        document.getElementById('jadwal-form-subtitle').innerText = 'Perbarui jam rencana, petugas, atau status jadwal produksi.';
        document.getElementById('btn-submit-jadwal').innerText = 'Simpan Perubahan';

        document.getElementById('input-jadwal-menu').value = item.menu_id;
        document.getElementById('input-jadwal-kel').value = item.kelompok_penerima_id;
        document.getElementById('input-jadwal-batch').value = item.batch_no || 'Tahap 1';
        if (item.tanggal) document.getElementById('input-jadwal-tanggal').value = item.tanggal.substring(0, 10);
        document.getElementById('input-tahap').value = item.tahap || '';
        document.getElementById('input-mulai').value = (item.waktu_mulai_rencana || '').substring(0, 5);
        document.getElementById('input-selesai').value = (item.waktu_selesai_rencana || '').substring(0, 5);
        document.getElementById('input-petugas').value = item.petugas_rencana || '';
        document.getElementById('input-porsi-target').value = item.porsi_target ?? defaultPorsiTarget;
        document.getElementById('input-jadwal-status').value = item.status || 'Direncanakan';
        document.getElementById('jadwal-form').action = '/admin/jadwal-produksi/' + item.id + '/update';
        openJadwalModal();
    }

    function resetJadwalForm() {
        document.getElementById('jadwal-form-title').innerText = 'Tambah Rencana Jadwal';
        document.getElementById('jadwal-form-subtitle').innerText = 'Atur menu, kelompok sasaran, petugas, dan rentang jam kerja dapur.';
        document.getElementById('btn-submit-jadwal').innerText = 'Simpan Jadwal';
        document.getElementById('jadwal-form').reset();
        document.getElementById('input-tahap').value = 'Olah · Nasi';
        document.getElementById('input-petugas').value = 'Tim Olah Sayur';
        document.getElementById('input-porsi-target').value = defaultPorsiTarget;
        applyRealtimeJadwal();
        document.getElementById('jadwal-form').action = jadwalStoreUrl;
    }

    jadwalModal.addEventListener('click', function (e) {
        if (e.target === jadwalModal) closeJadwalModal();
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && jadwalModal.classList.contains('open')) closeJadwalModal();
    });

    @if($errors->any() || session('error'))
        openJadwalModal();
    @endif
</script>
@endsection
