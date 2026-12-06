@extends('layouts.app')

@section('title', 'Hitung, Validasi dan Publikasi Gizi')

@section('content')
@php
    $canAccessHitung   = auth()->user()->canAccessModule('hitung_gizi');
    $canWriteHitung    = auth()->user()->canWriteModule('hitung_gizi');
    $canAccessValidasi = auth()->user()->canAccessModule('validasi_menu');
    $canWriteValidasi  = auth()->user()->canWriteModule('validasi_menu');
    $st = $selectedMenu?->status ?? 'draft';
    $shareUrl = $selectedMenu ? route('public.scan.qr', ['token' => 'mbg-menu-' . $selectedMenu->id]) : route('public.index');
    $qrSvg = $selectedMenu ? \App\Services\QrSvgService::renderDataUri($shareUrl) : null;
    $akgPctEnergi = ($hasilHitung && $targetAkg['energi_min'] > 0) ? round(($hasilHitung['energi_kkal'] / $targetAkg['energi_min']) * 100) : 0;
@endphp
<div class="space-y-6">
    <!-- Header + Menu Selector -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-white tracking-tight">Hitung, Validasi dan Publikasi Gizi</h1>
            <p class="text-xs text-slate-400 mt-1">
                Khusus Ahli Gizi &bull; {{ $selectedMenu ? $selectedMenu->nama_menu . ' · ' . optional($selectedMenu->tanggal_penyajian)->format('d F Y') : 'Belum ada menu' }}
            </p>
        </div>

        <form method="GET" action="{{ route('gizi.hitung.validasi') }}" class="flex items-center gap-2">
            <select name="menu_id" onchange="this.form.submit()" class="px-3.5 py-2.5 bg-[#192748] border border-[#2a3d69] rounded-xl text-xs text-white focus:outline-none">
                @foreach($menus as $m)
                    <option value="{{ $m->id }}" {{ $selectedMenu && $selectedMenu->id === $m->id ? 'selected' : '' }}>
                        {{ $m->nama_menu }} ({{ optional($m->tanggal_penyajian)->format('d M') }} &middot; {{ ucfirst(str_replace('_', ' ', $m->status)) }})
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    <!-- Stepper Pills reflecting real status -->
    <div class="flex flex-wrap items-center gap-2 text-xs">
        <span class="px-3.5 py-1.5 bg-[#192748] border {{ $st === 'draft' ? 'border-sky-500 text-white font-bold' : 'border-[#2a3d69] text-slate-300 font-semibold' }} rounded-xl flex items-center gap-1.5">
            1. Draft <span>&rarr;</span>
        </span>
        <span class="px-3.5 py-1.5 bg-[#192748] border {{ $st === 'menunggu_validasi' ? 'border-sky-500 text-white font-bold' : 'border-[#2a3d69] text-slate-300 font-semibold' }} rounded-xl flex items-center gap-1.5">
            2. Dihitung / Menunggu Validasi <span>&rarr;</span>
        </span>
        <span class="px-3.5 py-1.5 bg-[#192748] border {{ $st === 'tervalidasi' ? 'border-sky-500 text-white font-bold' : 'border-[#2a3d69] text-slate-300 font-semibold' }} rounded-xl flex items-center gap-1.5">
            3. Tervalidasi <span>&rarr;</span>
        </span>
        <span class="px-3.5 py-1.5 bg-[#192748] border {{ $st === 'terpublikasi' ? 'border-emerald-500 text-emerald-300 font-bold' : 'border-[#2a3d69] text-slate-400 font-semibold' }} rounded-xl">
            4. Terpublikasi
        </span>
    </div>

    @if($selectedMenu)
    @if($canAccessHitung)
    <!-- Card 1: Informasi Nilai Gizi per Keseluruhan Porsi (Porsi Kecil & Porsi Besar, bukan per bahan) -->
    <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold text-white">Informasi Nilai Gizi per Keseluruhan Porsi &middot; {{ $selectedMenu->nama_menu }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    Keterangan nilai gizi diinput &amp; ditampilkan per keseluruhan <strong>Porsi Kecil</strong> dan <strong>Porsi Besar</strong> (bukan per bahan).
                </p>
            </div>
            <span class="badge badge-info">
                {{ ($hasilHitung['sumber'] ?? '') === 'input_porsi' ? 'Nilai Gizi Porsi Tersimpan' : 'Estimasi Awal Otomatis' }}
            </span>
        </div>

        <form method="POST" action="{{ route('gizi.porsi.simpan', $selectedMenu->id) }}" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <!-- Porsi Kecil -->
                <div class="bg-[#192748] border border-[#2a3d69] rounded-2xl p-5 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#2a3d69] pb-2.5">
                        <div>
                            <h3 class="text-sm font-bold text-white">Porsi Kecil</h3>
                            <div class="text-[11px] text-slate-400">
                                {{ $selectedMenu->porsi_kecil_rencana }} porsi
                            </div>
                        </div>
                        <span class="badge badge-amber">PAUD / TK / SD 1-3</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start">
                        <div class="sm:col-span-5 space-y-1.5">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Porsi</div>
                            <ul class="space-y-1 text-xs text-white list-disc list-inside">
                                @forelse($selectedMenu->menuBahans as $mb)
                                    <li>{{ $mb->komponen ?: ($mb->bahanBaku?->nama_bahan ?? 'Komponen') }} ({{ $mb->bahanBaku?->nama_bahan ?? '-' }})</li>
                                @empty
                                    <li class="text-slate-400 list-none">{{ $selectedMenu->nama_menu }}</li>
                                @endforelse
                            </ul>
                        </div>

                        <div class="sm:col-span-7 space-y-2.5">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Informasi Nilai Gizi (1 Porsi Kecil)</div>
                            <div class="grid grid-cols-2 gap-2.5 text-xs">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Energi (kkal)</label>
                                    <input type="number" step="0.01" min="0" name="energi_kecil_kkal" required
                                           value="{{ old('energi_kecil_kkal', $selectedMenu->energi_kecil_kkal ?? ($hasilHitungKecil['energi_kkal'] ?? 0)) }}"
                                           class="w-full px-3 py-2 bg-[#131f38] border border-[#2a3d69] rounded-xl text-xs text-white font-mono">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Protein (gr)</label>
                                    <input type="number" step="0.01" min="0" name="protein_kecil_g" required
                                           value="{{ old('protein_kecil_g', $selectedMenu->protein_kecil_g ?? ($hasilHitungKecil['protein_g'] ?? 0)) }}"
                                           class="w-full px-3 py-2 bg-[#131f38] border border-[#2a3d69] rounded-xl text-xs text-white font-mono">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Lemak (gr)</label>
                                    <input type="number" step="0.01" min="0" name="lemak_kecil_g" required
                                           value="{{ old('lemak_kecil_g', $selectedMenu->lemak_kecil_g ?? ($hasilHitungKecil['lemak_g'] ?? 0)) }}"
                                           class="w-full px-3 py-2 bg-[#131f38] border border-[#2a3d69] rounded-xl text-xs text-white font-mono">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Karbohidrat (gr)</label>
                                    <input type="number" step="0.01" min="0" name="karbohidrat_kecil_g" required
                                           value="{{ old('karbohidrat_kecil_g', $selectedMenu->karbohidrat_kecil_g ?? ($hasilHitungKecil['karbohidrat_g'] ?? 0)) }}"
                                           class="w-full px-3 py-2 bg-[#131f38] border border-[#2a3d69] rounded-xl text-xs text-white font-mono">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Serat (gr)</label>
                                    <input type="number" step="0.01" min="0" name="serat_kecil_g" required
                                           value="{{ old('serat_kecil_g', $selectedMenu->serat_kecil_g ?? ($hasilHitungKecil['serat_g'] ?? 0)) }}"
                                           class="w-full px-3 py-2 bg-[#131f38] border border-[#2a3d69] rounded-xl text-xs text-white font-mono">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Porsi Besar -->
                <div class="bg-[#192748] border border-[#2a3d69] rounded-2xl p-5 space-y-4">
                    <div class="flex items-center justify-between border-b border-[#2a3d69] pb-2.5">
                        <div>
                            <h3 class="text-sm font-bold text-white">Porsi Besar</h3>
                            <div class="text-[11px] text-slate-400">
                                {{ $selectedMenu->porsi_besar_rencana }} porsi
                            </div>
                        </div>
                        <span class="badge badge-info">SD 4-6 / SMP / SMA</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-4 items-start">
                        <div class="sm:col-span-5 space-y-1.5">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menu Porsi</div>
                            <ul class="space-y-1 text-xs text-white list-disc list-inside">
                                @forelse($selectedMenu->menuBahans as $mb)
                                    <li>{{ $mb->komponen ?: ($mb->bahanBaku?->nama_bahan ?? 'Komponen') }} ({{ $mb->bahanBaku?->nama_bahan ?? '-' }})</li>
                                @empty
                                    <li class="text-slate-400 list-none">{{ $selectedMenu->nama_menu }}</li>
                                @endforelse
                            </ul>
                        </div>

                        <div class="sm:col-span-7 space-y-2.5">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Informasi Nilai Gizi (1 Porsi Besar)</div>
                            <div class="grid grid-cols-2 gap-2.5 text-xs">
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Energi (kkal)</label>
                                    <input type="number" step="0.01" min="0" name="energi_besar_kkal" required
                                           value="{{ old('energi_besar_kkal', $selectedMenu->energi_besar_kkal ?? ($hasilHitung['energi_kkal'] ?? 0)) }}"
                                           class="w-full px-3 py-2 bg-[#131f38] border border-[#2a3d69] rounded-xl text-xs text-white font-mono">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Protein (gr)</label>
                                    <input type="number" step="0.01" min="0" name="protein_besar_g" required
                                           value="{{ old('protein_besar_g', $selectedMenu->protein_besar_g ?? ($hasilHitung['protein_g'] ?? 0)) }}"
                                           class="w-full px-3 py-2 bg-[#131f38] border border-[#2a3d69] rounded-xl text-xs text-white font-mono">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Lemak (gr)</label>
                                    <input type="number" step="0.01" min="0" name="lemak_besar_g" required
                                           value="{{ old('lemak_besar_g', $selectedMenu->lemak_besar_g ?? ($hasilHitung['lemak_g'] ?? 0)) }}"
                                           class="w-full px-3 py-2 bg-[#131f38] border border-[#2a3d69] rounded-xl text-xs text-white font-mono">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Karbohidrat (gr)</label>
                                    <input type="number" step="0.01" min="0" name="karbohidrat_besar_g" required
                                           value="{{ old('karbohidrat_besar_g', $selectedMenu->karbohidrat_besar_g ?? ($hasilHitung['karbohidrat_g'] ?? 0)) }}"
                                           class="w-full px-3 py-2 bg-[#131f38] border border-[#2a3d69] rounded-xl text-xs text-white font-mono">
                                </div>
                                <div class="col-span-2">
                                    <label class="block text-[11px] font-semibold text-slate-300 mb-1">Serat (gr)</label>
                                    <input type="number" step="0.01" min="0" name="serat_besar_g" required
                                           value="{{ old('serat_besar_g', $selectedMenu->serat_besar_g ?? ($hasilHitung['serat_g'] ?? 0)) }}"
                                           class="w-full px-3 py-2 bg-[#131f38] border border-[#2a3d69] rounded-xl text-xs text-white font-mono">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-3 pt-1">
                @if($canWriteHitung)
                <button type="submit" class="px-5 py-2.5 bg-[#192748] hover:bg-[#20335e] border border-[#2a3d69] text-xs font-semibold rounded-xl text-white transition cursor-pointer">
                    Simpan Nilai Gizi Porsi
                </button>
                @endif
                @if(auth()->user()->canAccessModule('data_gizi'))
                <a href="{{ route('gizi.dashboard') }}#form-gizi" class="px-4 py-2.5 bg-white hover:bg-slate-100 text-[#0b1329] text-xs font-bold rounded-xl transition">
                    Kelola Master Data Gizi
                </a>
                @endif
            </div>
        </form>
    </div>
    @endif

    <!-- Middle 2 Columns: Acuan AKG & Ringkasan Validasi -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        @if($canAccessValidasi)
        <!-- Left: Validasi dan catatan revisi (approx 60%) -->
        <div class="lg:col-span-7 bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-4">
            <h2 class="text-sm font-bold text-white">Validasi dan catatan revisi</h2>

            @if($canWriteValidasi)
            <form method="POST" action="{{ route('gizi.validasi.process', $selectedMenu->id) }}" id="form-validasi" class="space-y-4">
                @csrf
                <input type="hidden" name="status" id="validasi-status" value="tervalidasi">
                <div>
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Catatan Ahli Gizi (wajib diisi apabila meminta revisi)</label>
                    <textarea name="catatan_revisi" rows="3"
                              placeholder="Contoh: Komposisi energi dan protein telah memenuhi porsi makan siang anak sekolah (Permenkes 28/2019)."
                              class="w-full px-3.5 py-2.5 bg-[#192748] border border-[#2a3d69] rounded-xl text-xs text-white focus:outline-none">{{ old('catatan_revisi', $selectedMenu->catatan_revisi) }}</textarea>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="submit"
                            class="px-5 py-2.5 bg-[#192748] hover:bg-[#20335e] border border-[#3b5791] text-xs font-semibold rounded-xl text-white transition cursor-pointer">
                        Validasi Menu (Sesuai AKG)
                    </button>
                    <button type="button" onclick="submitRevisi()" class="px-5 py-2.5 bg-white hover:bg-slate-100 text-[#0b1329] text-xs font-bold rounded-xl transition cursor-pointer">
                        Minta Revisi ke Admin
                    </button>
                </div>
            </form>
            @else
            <div class="p-3 rounded-xl bg-[#192748] border border-[#2a3d69] text-xs text-slate-300">
                Mode Hanya Baca: catatan terakhir: <strong>{{ $selectedMenu->catatan_revisi ?: 'Belum ada catatan.' }}</strong>
            </div>
            @endif

            <div class="p-4 bg-[#192748] border border-[#2a3d69] rounded-xl space-y-1">
                <h4 class="text-xs font-bold text-white">Alur kendali mutu</h4>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Menu bisa tayang di portal publik setelah Ahli Gizi menyatakan statusnya <strong>Tervalidasi</strong>. Jika Admin mengubah bahan sesudahnya, status kembali ke <strong>Menunggu Validasi</strong>.
                </p>
            </div>
        </div>
        @endif

        <!-- Right: Acuan AKG kelompok penerima (approx 40%) -->
        <div class="{{ $canAccessValidasi ? 'lg:col-span-5' : 'lg:col-span-12' }} bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-4">
            <h2 class="text-sm font-bold text-white">Acuan AKG kelompok penerima</h2>

            <div class="px-3.5 py-2.5 bg-[#192748] border border-[#2a3d69] rounded-xl text-xs text-white font-semibold">
                Kelompok sasaran: {{ $selectedMenu->kelompokPenerima?->nama_kelompok ?? 'Siswa Sekolah (Makan Siang)' }}
            </div>

            <div class="overflow-x-auto rounded-xl border border-[#1f3056]">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="bg-[#182645] text-slate-300 font-semibold border-b border-[#1f3056]">
                            <th class="py-3 px-4">Parameter</th>
                            <th class="py-3 px-4">Hasil menu</th>
                            <th class="py-3 px-4">Acuan makan siang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#1f3056]/60 text-slate-300">
                        <tr>
                            <td class="py-2.5 px-4 font-semibold text-white">Energi</td>
                            <td class="py-2.5 px-4">{{ number_format($hasilHitung['energi_kkal'] ?? 0, 1) }} kkal</td>
                            <td class="py-2.5 px-4 text-slate-400">{{ $targetAkg['energi_min'] }}&ndash;{{ $targetAkg['energi_max'] }} kkal</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-semibold text-white">Protein</td>
                            <td class="py-2.5 px-4">{{ number_format($hasilHitung['protein_g'] ?? 0, 1) }} g</td>
                            <td class="py-2.5 px-4 text-slate-400">{{ $targetAkg['protein_min'] }}&ndash;{{ $targetAkg['protein_max'] }} g</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-semibold text-white">Lemak</td>
                            <td class="py-2.5 px-4">{{ number_format($hasilHitung['lemak_g'] ?? 0, 1) }} g</td>
                            <td class="py-2.5 px-4 text-slate-400">{{ $targetAkg['lemak_min'] }}&ndash;{{ $targetAkg['lemak_max'] }} g</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-semibold text-white">Karbohidrat</td>
                            <td class="py-2.5 px-4">{{ number_format($hasilHitung['karbohidrat_g'] ?? 0, 1) }} g</td>
                            <td class="py-2.5 px-4 text-slate-400">{{ $targetAkg['karbohidrat_min'] }}&ndash;{{ $targetAkg['karbohidrat_max'] }} g</td>
                        </tr>
                        <tr>
                            <td class="py-2.5 px-4 font-semibold text-white">Serat</td>
                            <td class="py-2.5 px-4">{{ number_format($hasilHitung['serat_g'] ?? 0, 1) }} g</td>
                            <td class="py-2.5 px-4 text-slate-400">{{ $targetAkg['serat_min'] }}&ndash;{{ $targetAkg['serat_max'] }} g</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="p-4 bg-[#192748] border border-[#2a3d69] rounded-xl space-y-1">
                <h4 class="text-xs font-bold text-white">Kecukupan Energi Sajian ({{ $akgPctEnergi }}%)</h4>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Acuan mengacu standar porsi makan siang sekolah (sekitar 30&ndash;35% AKG harian Permenkes No. 28/2019).
                </p>
            </div>
        </div>
    </div>

    <!-- Card: Publikasi dan preview portal + QR Code -->
    <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-4">
        <h2 class="text-sm font-bold text-white">Publikasi portal &amp; Kode QR Transparansi Publik</h2>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
            <!-- Left: Foto Menu -->
            <div class="lg:col-span-4 bg-[#192748] border border-[#2a3d69] rounded-2xl p-5 text-center space-y-3 flex flex-col items-center justify-center min-h-[200px]">
                @if($selectedMenu->foto_menu && file_exists(public_path($selectedMenu->foto_menu)))
                    <img src="{{ asset($selectedMenu->foto_menu) }}" alt="{{ $selectedMenu->nama_menu }}" class="w-full h-36 object-cover rounded-xl">
                @else
                    <img src="{{ asset('images/logo-mbg.png') }}" alt="Logo BGN" class="w-16 h-16 object-contain">
                @endif
                <div class="text-xs font-bold text-white">{{ $selectedMenu->nama_menu }}</div>
                <p class="text-[11px] text-slate-300">
                    {{ number_format($hasilHitung['energi_kkal'] ?? 0, 0) }} kkal/sajian &bull; Status: <strong>{{ ucfirst(str_replace('_', ' ', $selectedMenu->status)) }}</strong>
                </p>
            </div>

            <!-- Middle: Status & Tombol Publikasi / Tarik Publikasi -->
            <div class="lg:col-span-5 space-y-3">
                <div class="text-xs font-bold text-white">Kendali Publikasi Portal Publik</div>

                <div class="flex flex-wrap items-center gap-2">
                    @if($canWriteValidasi)
                        @if($selectedMenu->status === 'terpublikasi' && $selectedMenu->is_published)
                            <form method="POST" action="{{ route('gizi.tarik.publikasi', $selectedMenu->id) }}" class="inline">
                                @csrf
                                <button type="submit" class="px-5 py-2.5 bg-amber-600 hover:bg-amber-500 text-white text-xs font-semibold rounded-xl cursor-pointer border-0">
                                    Tarik Publikasi
                                </button>
                            </form>
                        @else
                            <form method="POST" action="{{ route('gizi.publikasi.process', $selectedMenu->id) }}" class="inline">
                                @csrf
                                <button type="submit" {{ $selectedMenu->status === 'tervalidasi' ? '' : 'disabled' }}
                                        class="px-5 py-2.5 {{ $selectedMenu->status === 'tervalidasi' ? 'bg-blue-600 hover:bg-blue-500 text-white cursor-pointer' : 'bg-[#15223e] border border-[#2a3d69] text-slate-400 cursor-not-allowed' }} text-xs font-semibold rounded-xl border-0">
                                    Publikasikan Sekarang
                                </button>
                            </form>
                        @endif
                    @endif

                    <a href="{{ route('public.index', ['menu_id' => $selectedMenu->id]) }}" class="px-4 py-2.5 bg-white hover:bg-slate-100 text-[#0b1329] text-xs font-bold rounded-xl transition">
                        Preview Portal
                    </a>
                </div>

                <div class="p-4 bg-[#192748] border border-[#2a3d69] rounded-xl space-y-1">
                    <h4 class="text-xs font-bold text-white">Status: {{ ucfirst(str_replace('_', ' ', $selectedMenu->status)) }}</h4>
                    <p class="text-[11px] text-slate-300 leading-relaxed">
                        @if($selectedMenu->status === 'terpublikasi')
                            Menu sedang tayang di portal publik dan dapat dipindai masyarakat melalui Kode QR di samping.
                        @elseif($selectedMenu->status === 'tervalidasi')
                            Menu sudah divalidasi dan siap dipublikasikan ke portal publik.
                        @else
                            Klik "Validasi Menu" terlebih dahulu sebelum tombol Publikasikan aktif.
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <input type="text" id="public-share-link" value="{{ $shareUrl }}" readonly
                           class="flex-1 px-3 py-2 bg-[#192748] border border-[#2a3d69] rounded-xl text-[11px] text-slate-300 font-mono">
                    <button type="button" onclick="copyShareLink()" class="px-3 py-2 bg-[#192748] hover:bg-[#20335e] border border-[#2a3d69] text-white text-[11px] font-semibold rounded-xl cursor-pointer">
                        Salin Tautan
                    </button>
                </div>
            </div>

            <!-- Right: Real Offline SVG QR Code -->
            <div class="lg:col-span-3 bg-[#192748] border border-[#2a3d69] rounded-2xl p-5 text-center space-y-2.5 flex flex-col items-center justify-center min-h-[200px]">
                @if($qrSvg)
                    <div class="bg-white p-2 rounded-xl inline-block">
                        <img src="{{ $qrSvg }}" alt="QR Portal Publik {{ $selectedMenu->nama_menu }}" class="w-32 h-32">
                    </div>
                @endif
                <div class="text-xs font-bold text-white">
                    {{ ($selectedMenu->status === 'terpublikasi' && $selectedMenu->is_published) ? 'QR Code Portal Aktif' : 'Pratinjau QR Portal' }}
                </div>
                <p class="text-[11px] text-slate-400">
                    Token: <span class="font-mono text-sky-300">mbg-menu-{{ $selectedMenu->id }}</span>
                </p>
            </div>
        </div>
    </div>
    @else
        <div class="bg-[#131f38] border border-[#1f3056] p-8 rounded-2xl text-center text-slate-400 text-xs">
            Belum ada menu terdaftar untuk dihitung dan divalidasi.
        </div>
    @endif
</div>

<script>
    function submitRevisi() {
        mbgOpenModal({
            badge: 'Konfirmasi Revisi',
            title: 'Minta Revisi Komposisi?',
            message: 'Minta revisi komposisi bahan menu ke Admin SPPG?',
            variant: 'confirm',
            confirmText: 'Ya, Minta Revisi',
            onConfirm: function () {
                let f = document.getElementById('form-validasi');
                document.getElementById('validasi-status').value = 'revisi';
                f.submit();
            }
        });
    }

    function copyShareLink() {
        var inp = document.getElementById('public-share-link');
        if (!inp) return;
        inp.select();
        navigator.clipboard?.writeText(inp.value);
        mbgOpenModal({
            isAlert: true,
            badge: 'Tautan Tersalin',
            title: 'Berhasil Menyalin Tautan',
            message: 'Tautan QR portal publik disalin: ' + inp.value,
            variant: 'success',
            confirmText: 'Selesai'
        });
    }
</script>
@endsection
