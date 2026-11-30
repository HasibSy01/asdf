@extends('layouts.app')

@section('title', 'Data Menu')

@section('content')
@php
    $isCreateMode = request()->boolean('create') || !$editingMenu;
    $activeFormMenu = $isCreateMode ? null : $editingMenu;
@endphp
<div class="space-y-6">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Data Menu / Tambah atau Ubah Menu</h1>
        <p class="page-subtitle">
            Admin mengelola menu, komposisi dan porsi. Nilai gizi, validasi serta publikasi ditangani Ahli Gizi.
        </p>
    </div>

    <!-- Tempat Notifikasi Revisi dari Ahli Gizi -->
    @if(isset($revisiMenus) && $revisiMenus->isNotEmpty())
        <div class="bg-[#FFF1F2] border border-[#FDA4AF] rounded-xl p-4 sm:p-5 space-y-3 shadow-sm">
            <div class="flex items-center justify-between flex-wrap gap-2 border-b border-[#FECDD3] pb-2.5">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-6 h-6 rounded-full bg-[#DC2626] text-white text-xs font-extrabold">
                        {{ $revisiMenus->count() }}
                    </span>
                    <h2 class="text-sm font-bold text-[#881337]">Notifikasi Revisi dari Ahli Gizi</h2>
                </div>
                <span class="text-[11px] font-semibold text-[#9F1239]">Perbaiki menu lalu ajukan validasi ulang agar notifikasi selesai</span>
            </div>

            <div class="space-y-2.5">
                @foreach($revisiMenus as $rm)
                    @php
                        $rmPayload = [
                            'id' => $rm->id,
                            'nama_menu' => $rm->nama_menu,
                            'tanggal_penyajian' => optional($rm->tanggal_penyajian)->format('Y-m-d') ?? date('Y-m-d'),
                            'jenis_makanan' => $rm->jenis_makanan ?? 'Makanan lengkap',
                            'porsi_besar_rencana' => $rm->porsi_besar_rencana ?? 190,
                            'porsi_kecil_rencana' => $rm->porsi_kecil_rencana ?? 110,
                            'kelompok_penerima_id' => $rm->kelompok_penerima_id ? (string)$rm->kelompok_penerima_id : '',
                            'status' => $rm->status ?? 'draft',
                            'catatan_revisi' => $rm->catatan_revisi ?? '',
                            'foto_url' => ($rm->foto_menu && file_exists(public_path($rm->foto_menu))) ? asset($rm->foto_menu) : '',
                            'update_url' => route('admin.menu.update', $rm->id),
                            'bahans' => $rm->menuBahans->map(function ($mb) {
                                return [
                                    'bahan_baku_id' => (string)$mb->bahan_baku_id,
                                    'jumlah_batch' => $mb->jumlah_batch,
                                    'satuan' => $mb->satuan,
                                    'komponen' => $mb->komponen,
                                    'berat_porsi_besar' => $mb->berat_porsi_besar_gram > 0 ? $mb->berat_porsi_besar_gram : $mb->berat_per_sajian_gram,
                                    'berat_porsi_kecil' => $mb->berat_porsi_kecil_gram > 0 ? $mb->berat_porsi_kecil_gram : round($mb->berat_per_sajian_gram * 0.68, 1),
                                ];
                            })->values()->all(),
                        ];
                    @endphp
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-lg bg-white border border-[#FECDD3]">
                        <div class="space-y-1 min-w-0">
                            <div class="text-xs font-bold text-[#0F172A]">
                                {{ $rm->nama_menu }}
                                <span class="font-normal text-[#64748B]">&middot; {{ optional($rm->tanggal_penyajian)->format('d M Y') }}</span>
                            </div>
                            <div class="text-xs text-[#1E293B] leading-relaxed">
                                <span class="font-semibold text-[#9F1239]">Catatan Ahli Gizi:</span> {{ $rm->catatan_revisi }}
                            </div>
                        </div>
                        <button type="button" onclick='openMenuModalEdit(@json($rmPayload))' class="gizi-btn-primary shrink-0 text-xs" style="height:34px;padding:0 14px;">
                            Perbaiki Sekarang
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Section 1: Daftar Menu -->
    <div class="card">
        <h2 class="card-title">Daftar menu</h2>

        <form method="GET" action="{{ route('admin.menu.index') }}" class="flex flex-col sm:flex-row sm:flex-wrap sm:items-center gap-3 mb-4">
            <div class="w-full sm:flex-1 sm:min-w-[200px]">
                <input type="text" name="search" value="{{ request('search') }}" class="form-input" placeholder="Cari nama menu...">
            </div>
            <div class="w-full sm:w-48">
                <select name="status" class="form-select">
                    <option value="">Semua status</option>
                    <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="menunggu_validasi" {{ request('status') === 'menunggu_validasi' ? 'selected' : '' }}>Menunggu validasi</option>
                    <option value="tervalidasi" {{ request('status') === 'tervalidasi' ? 'selected' : '' }}>Tervalidasi</option>
                    <option value="terpublikasi" {{ request('status') === 'terpublikasi' ? 'selected' : '' }}>Terpublikasi</option>
                </select>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <button type="submit" class="gizi-btn-secondary">Cari</button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.menu.index') }}" class="gizi-btn-secondary inline-flex items-center">Reset</a>
                @endif
                <button type="button" onclick="openMenuModalCreate()" class="gizi-btn-primary">
                    + Tambah Menu
                </button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Menu / tanggal</th>
                        <th>Kelompok</th>
                        <th>Status</th>
                        <th>Tindakan Admin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($menus as $m)
                        @php
                            $statusLabel = match($m->status) {
                                'draft' => 'Draft',
                                'menunggu_validasi' => 'Menunggu validasi',
                                'tervalidasi' => 'Tervalidasi',
                                'terpublikasi' => 'Terpublikasi',
                                default => ucfirst($m->status),
                            };
                            $menuPayload = [
                                'id' => $m->id,
                                'nama_menu' => $m->nama_menu,
                                'tanggal_penyajian' => optional($m->tanggal_penyajian)->format('Y-m-d') ?? date('Y-m-d'),
                                'jenis_makanan' => $m->jenis_makanan ?? 'Makanan lengkap',
                                'ukuran_porsi_besar_gram' => $m->ukuran_porsi_besar_gram ?: ($m->ukuran_porsi_gram ?: 450),
                                'ukuran_porsi_kecil_gram' => $m->ukuran_porsi_kecil_gram ?: 300,
                                'porsi_besar_rencana' => $m->porsi_besar_rencana ?? 190,
                                'porsi_kecil_rencana' => $m->porsi_kecil_rencana ?? 110,
                                'kelompok_penerima_id' => $m->kelompok_penerima_id ? (string)$m->kelompok_penerima_id : '',
                                'status' => $m->status ?? 'draft',
                                'catatan_revisi' => $m->catatan_revisi ?? '',
                                'foto_url' => ($m->foto_menu && file_exists(public_path($m->foto_menu))) ? asset($m->foto_menu) : '',
                                'update_url' => route('admin.menu.update', $m->id),
                                'bahans' => $m->menuBahans->map(function ($mb) {
                                    return [
                                        'bahan_baku_id' => (string)$mb->bahan_baku_id,
                                        'jumlah_batch' => $mb->jumlah_batch,
                                        'satuan' => $mb->satuan,
                                        'komponen' => $mb->komponen,
                                        'berat_porsi_besar' => $mb->berat_porsi_besar_gram > 0 ? $mb->berat_porsi_besar_gram : $mb->berat_per_sajian_gram,
                                        'berat_porsi_kecil' => $mb->berat_porsi_kecil_gram > 0 ? $mb->berat_porsi_kecil_gram : round($mb->berat_per_sajian_gram * 0.68, 1),
                                    ];
                                })->values()->all(),
                            ];
                        @endphp
                        <tr>
                            <td class="font-medium text-white">
                                {{ $m->nama_menu }} &middot; {{ optional($m->tanggal_penyajian)->format('d M Y') }}
                                <div class="text-[11px] text-slate-400 font-normal">
                                    {{ $m->jenis_makanan }} &bull; Porsi Besar: {{ $m->porsi_besar_rencana }} &bull; Porsi Kecil: {{ $m->porsi_kecil_rencana }} (Total {{ $m->jumlah_porsi_rencana }} porsi)
                                </div>
                            </td>
                            <td class="text-slate-300">{{ $m->kelompokPenerima?->nama_kelompok ?? 'Semua kelompok' }}</td>
                            <td class="text-slate-300">
                                <div class="flex flex-wrap items-center gap-1.5">
                                    <span class="badge {{ $m->status === 'terpublikasi' ? 'badge-success' : ($m->status === 'tervalidasi' ? 'badge-info' : 'badge-warning') }}">
                                        {{ $statusLabel }}
                                    </span>
                                    @if($m->catatan_revisi)
                                        <span class="badge badge-danger">Perlu Revisi</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="flex flex-wrap items-center gap-1.5 text-xs">
                                    <button type="button" onclick='openMenuModalEdit(@json($menuPayload))' class="gizi-tbl-btn">
                                        Lihat / Ubah
                                    </button>
                                    @if($m->status === 'draft')
                                        <form method="POST" action="{{ route('admin.menu.kirim_validasi', $m->id) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="gizi-tbl-btn">
                                                Ajukan Validasi
                                            </button>
                                        </form>
                                    @endif
                                    @if($m->status !== 'terpublikasi')
                                        <form method="POST" action="{{ route('admin.menu.destroy', $m->id) }}" style="display:inline;" onsubmit="return mbgConfirmForm(event, 'Hapus menu {{ addslashes($m->nama_menu) }}? Data riwayat yang terkait akan ikut diperiksa.', 'Hapus Data Menu?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="gizi-tbl-btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-slate-400 py-6">Tidak ada data menu ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($menus->hasPages())
            <div class="mt-4 text-xs text-slate-300">
                {{ $menus->links() }}
            </div>
        @endif
    </div>

    <!-- Section 2: 2 Bottom Cards -->
    <div class="grid-2">
        <!-- Nilai Gizi · Hanya Baca -->
        <div class="card flex flex-col justify-between">
            <div>
                <h3 class="card-title">Nilai gizi &middot; hanya baca {{ $activeFormMenu ? '(' . $activeFormMenu->nama_menu . ')' : '' }}</h3>
                
                @if($activeFormMenu && $editingGizi)
                    <div class="space-y-2 mb-3 text-xs text-slate-300 leading-relaxed">
                        <div>
                            <span class="badge badge-info mb-1">Porsi Besar</span><br>
                            <strong class="text-white">Energi {{ number_format($editingGizi['energi_kkal'], 1) }} kkal</strong> &bull;
                            Protein {{ number_format($editingGizi['protein_g'], 1) }} g &bull;
                            Lemak {{ number_format($editingGizi['lemak_g'], 1) }} g &bull;
                            Karbo {{ number_format($editingGizi['karbohidrat_g'], 1) }} g &bull;
                            Serat {{ number_format($editingGizi['serat_g'], 1) }} g.
                        </div>
                        @if(!empty($editingGiziKecil))
                            <div class="pt-1 border-t border-[#213359]">
                                <span class="badge badge-amber mb-1">Porsi Kecil</span><br>
                                <strong class="text-white">Energi {{ number_format($editingGiziKecil['energi_kkal'], 1) }} kkal</strong> &bull;
                                Protein {{ number_format($editingGiziKecil['protein_g'], 1) }} g &bull;
                                Lemak {{ number_format($editingGiziKecil['lemak_g'], 1) }} g &bull;
                                Karbo {{ number_format($editingGiziKecil['karbohidrat_g'], 1) }} g &bull;
                                Serat {{ number_format($editingGiziKecil['serat_g'], 1) }} g.
                            </div>
                        @endif
                    </div>
                    @if(!$editingGizi['is_complete'])
                        <div class="p-3 rounded-lg bg-amber-950/40 border border-amber-800/50 text-xs text-amber-300 mb-3">
                            Data gizi belum lengkap untuk bahan: {{ implode(', ', $editingGizi['missing_data']) }}. Hubungi Ahli Gizi untuk melengkapi Data Gizi.
                        </div>
                    @endif
                @else
                    <p class="text-xs text-slate-300 leading-relaxed mb-3">
                        Tambahkan komposisi bahan per sajian agar sistem menghitung estimasi gizi otomatis untuk ditinjau Ahli Gizi.
                    </p>
                @endif

                <p class="text-xs text-slate-400 leading-relaxed mb-3">
                    Hanya Ahli Gizi dapat mengubah master nilai gizi, memvalidasi kelayakan AKG, dan mempublikasikan menu ke portal publik.
                </p>
            </div>

            <div class="text-[11px] text-slate-400 pt-3 border-t border-[#213359]">
                Alur status: Draft &rarr; Menunggu validasi &rarr; Tervalidasi &rarr; Terpublikasi.
            </div>
        </div>

        <!-- Catatan Integritas & Aturan -->
        <div class="card flex flex-col justify-between">
            <div>
                <h3 class="card-title">Aturan integritas data</h3>
                
                <p class="text-xs text-slate-300 leading-relaxed mb-4">
                    Menu yang sudah berstatus <strong>Tervalidasi</strong> atau <strong>Terpublikasi</strong> dilindungi dari penghapusan langsung dan tidak bisa berubah komposisinya tanpa validasi ulang Ahli Gizi.
                </p>
            </div>

            <div class="pt-3 border-t border-[#213359] text-[11px] text-slate-400">
                Data historis yang terkait dengan KPI dan penelusuran alur terlindungi dari penghapusan tidak sengaja. Setiap perubahan dicatat ke Audit Log.
            </div>
        </div>
    </div>
</div>

<!-- Popup Modal: Tambah / Ubah Data Menu -->
<div id="menu-modal" class="gizi-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="menu-modal-title">
    <div class="gizi-modal-dialog gizi-modal-dialog-wide" onclick="event.stopPropagation()">
        <div class="gizi-modal-header">
            <div>
                <h2 class="gizi-modal-title" id="menu-modal-title">
                    {{ $activeFormMenu ? 'Ubah Menu · ' . $activeFormMenu->nama_menu : 'Tambah Menu Baru' }}
                </h2>
                <p class="gizi-modal-subtitle" id="menu-modal-subtitle">
                    Atur detail menu, target Porsi Besar &amp; Porsi Kecil, foto, dan komposisi bahan baku.
                </p>
            </div>
            <button type="button" class="gizi-modal-close" onclick="closeMenuModal()" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form id="menu-form" method="POST" action="{{ $activeFormMenu ? route('admin.menu.update', $activeFormMenu->id) : route('admin.menu.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="gizi-modal-body">
                <!-- Catatan Revisi (jika ada) -->
                <div id="menu-modal-revisi-box" class="p-3 rounded-lg bg-rose-50 border border-rose-200 text-xs text-rose-800 {{ ($activeFormMenu && $activeFormMenu->catatan_revisi) ? '' : 'hidden' }}">
                    <strong class="block mb-0.5">Catatan Revisi dari Ahli Gizi:</strong>
                    <span id="menu-modal-revisi-text">{{ $activeFormMenu?->catatan_revisi ?? '' }}</span>
                </div>

                <!-- Grid Info Utama & Foto -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                    <!-- Kiri: Identitas & Porsi -->
                    <div class="lg:col-span-8 space-y-3.5">
                        <div>
                            <label class="gizi-field-label" for="input-menu-nama">Nama menu<span class="req">*</span></label>
                            <input type="text" id="input-menu-nama" name="nama_menu"
                                   value="{{ old('nama_menu', $activeFormMenu?->nama_menu ?? '') }}" required
                                   class="gizi-input" placeholder="Contoh: Paket Nasi Ayam Semur & Tempe">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <div>
                                <label class="gizi-field-label" for="input-menu-tanggal">Tanggal penyajian<span class="req">*</span></label>
                                <input type="date" id="input-menu-tanggal" name="tanggal_penyajian"
                                       value="{{ old('tanggal_penyajian', optional($activeFormMenu?->tanggal_penyajian)->format('Y-m-d') ?? date('Y-m-d')) }}" required
                                       class="gizi-input">
                            </div>
                            <div>
                                <label class="gizi-field-label" for="input-menu-jenis">Jenis makanan<span class="req">*</span></label>
                                @php $jenisVal = old('jenis_makanan', $activeFormMenu?->jenis_makanan ?? 'Makanan lengkap'); @endphp
                                <select id="input-menu-jenis" name="jenis_makanan" class="gizi-input">
                                    <option value="Makanan lengkap" {{ $jenisVal === 'Makanan lengkap' ? 'selected' : '' }}>Makanan lengkap</option>
                                    <option value="Kudapan bergizi" {{ $jenisVal === 'Kudapan bergizi' ? 'selected' : '' }}>Kudapan bergizi</option>
                                </select>
                            </div>
                        </div>

                        @php
                            $allBesar = (int) $kelompoks->sum('penerima_porsi_besar');
                            $allKecil = (int) $kelompoks->sum('penerima_porsi_kecil');
                            $defBesar = old('porsi_besar_rencana', $activeFormMenu?->porsi_besar_rencana ?? ($allBesar > 0 ? $allBesar : 190));
                            $defKecil = old('porsi_kecil_rencana', $activeFormMenu?->porsi_kecil_rencana ?? ($allKecil > 0 ? $allKecil : 110));
                        @endphp
                        <div>
                            <label class="gizi-field-label" for="input-menu-kelompok">Kelompok penerima (otomatis sinkron porsi)</label>
                            @php $kelVal = old('kelompok_penerima_id', $activeFormMenu?->kelompok_penerima_id); @endphp
                            <select id="input-menu-kelompok" name="kelompok_penerima_id" onchange="syncPorsiDariKelompok()" class="gizi-input">
                                <option value="" data-besar="{{ $allBesar > 0 ? $allBesar : 190 }}" data-kecil="{{ $allKecil > 0 ? $allKecil : 110 }}">
                                    Semua kelompok ({{ $allBesar }} Besar · {{ $allKecil }} Kecil)
                                </option>
                                @foreach($kelompoks as $kel)
                                    <option value="{{ $kel->id }}"
                                            data-besar="{{ (int) $kel->penerima_porsi_besar }}"
                                            data-kecil="{{ (int) $kel->penerima_porsi_kecil }}"
                                            {{ (string)$kelVal === (string)$kel->id ? 'selected' : '' }}>
                                        {{ $kel->kategori }} &middot; {{ $kel->nama_kelompok }} ({{ (int) $kel->penerima_porsi_besar }} Besar · {{ (int) $kel->penerima_porsi_kecil }} Kecil)
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="gizi-section-box">
                            <div class="flex items-center justify-between gap-2">
                                <div class="gizi-section-label">Target Porsi</div>
                                <span id="menu-total-porsi-badge" class="text-[11px] font-bold text-[#164863]">
                                    Total: {{ (int)$defBesar + (int)$defKecil }} porsi
                                </span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="gizi-field-label" for="input-menu-target-besar">Porsi Besar<span class="req">*</span></label>
                                    <div class="gizi-input-group">
                                        <input type="number" id="input-menu-target-besar" name="porsi_besar_rencana" min="0"
                                               value="{{ $defBesar }}" required oninput="updateTotalPorsiLabel()"
                                               class="gizi-input" placeholder="190">
                                        <span class="gizi-input-unit">porsi</span>
                                    </div>
                                </div>
                                <div>
                                    <label class="gizi-field-label" for="input-menu-target-kecil">Porsi Kecil<span class="req">*</span></label>
                                    <div class="gizi-input-group">
                                        <input type="number" id="input-menu-target-kecil" name="porsi_kecil_rencana" min="0"
                                               value="{{ $defKecil }}" required oninput="updateTotalPorsiLabel()"
                                               class="gizi-input" placeholder="110">
                                        <span class="gizi-input-unit">porsi</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kanan: Foto & Status -->
                    <div class="lg:col-span-4 flex flex-col justify-between gap-3">
                        <div>
                            <label class="gizi-field-label">Foto menu</label>
                            <div id="foto-preview-box" class="w-full h-40 rounded-lg border border-dashed border-slate-300 bg-slate-50 flex flex-col items-center justify-center text-slate-500 text-xs mb-2.5 overflow-hidden">
                                @if($activeFormMenu && $activeFormMenu->foto_menu && file_exists(public_path($activeFormMenu->foto_menu)))
                                    <img id="foto-preview-img" src="{{ asset($activeFormMenu->foto_menu) }}" alt="{{ $activeFormMenu->nama_menu }}" class="w-full h-full object-cover">
                                    <div id="foto-placeholder" class="flex flex-col items-center text-center px-3" style="display:none;">
                                        <span class="text-xl mb-1 text-slate-400">+</span>
                                        <span>Unggah foto (JPG/PNG, maks 2 MB)</span>
                                    </div>
                                @else
                                    <img id="foto-preview-img" src="" alt="" class="w-full h-full object-cover" style="display:none;">
                                    <div id="foto-placeholder" class="flex flex-col items-center text-center px-3">
                                        <span class="text-xl mb-1 text-slate-400">+</span>
                                        <span>Unggah foto (JPG/PNG, maks 2 MB)</span>
                                    </div>
                                @endif
                            </div>
                            <input type="file" id="foto_menu_input" name="foto_menu" accept="image/jpeg,image/png,image/webp" class="hidden" onchange="previewMenuPhoto(this)">
                            <button type="button" onclick="document.getElementById('foto_menu_input').click()" class="gizi-btn-secondary w-full text-xs">
                                Unggah / Ganti Foto
                            </button>
                        </div>

                        <div class="p-3 rounded-lg bg-slate-50 border border-slate-200 space-y-1.5">
                            @php $currStatus = $activeFormMenu?->status ?? 'draft'; @endphp
                            <span id="menu-modal-status-badge" class="badge badge-amber">
                                Status: {{ ucfirst(str_replace('_', ' ', $currStatus)) }}
                            </span>
                            <div id="menu-modal-status-note" class="text-[11px] text-slate-600 leading-relaxed">
                                @if($currStatus === 'terpublikasi' || $currStatus === 'tervalidasi')
                                    Mengubah komposisi bahan akan otomatis mengembalikan status ke <strong>Menunggu Validasi</strong> agar ditinjau ulang Ahli Gizi.
                                @else
                                    Status diteruskan ke Ahli Gizi untuk validasi AKG sebelum tayang di portal publik.
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Komposisi Bahan -->
                <div class="gizi-section-box">
                    <div class="flex items-center justify-between flex-wrap gap-2">
                        <div class="gizi-section-label">Komposisi Bahan &amp; Takaran per Porsi</div>
                        <button type="button" onclick="tambahBarisBahan()" class="gizi-tbl-btn">
                            + Tambah Bahan
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Bahan terkait stok gudang</th>
                                    <th style="width: 88px;">Batch</th>
                                    <th style="width: 72px;">Satuan</th>
                                    <th style="width: 110px;">Komponen</th>
                                    <th style="width: 96px;">Gram Besar</th>
                                    <th style="width: 96px;">Gram Kecil</th>
                                    <th style="width: 68px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="menu-bahan-rows">
                                @php
                                    $existingBahans = $activeFormMenu?->menuBahans ?? collect();
                                @endphp
                                @if($existingBahans->isNotEmpty())
                                    @foreach($existingBahans as $mb)
                                        <tr class="bahan-row">
                                            <td>
                                                <select name="bahan_ids[]" class="gizi-input text-xs">
                                                    <option value="">-- Pilih bahan baku --</option>
                                                    @foreach($bahanBakus as $b)
                                                        <option value="{{ $b->id }}" {{ (string)$mb->bahan_baku_id === (string)$b->id ? 'selected' : '' }}>
                                                            {{ $b->nama_bahan }}{{ $b->tanggal_kedaluwarsa && $b->tanggal_kedaluwarsa->lt(\Carbon\Carbon::today()) ? ' · KEDALUWARSA!' : '' }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td><input type="number" step="0.1" name="jumlah_batch[]" value="{{ $mb->jumlah_batch }}" class="gizi-input text-xs"></td>
                                            <td><input type="text" name="satuan[]" value="{{ $mb->satuan }}" class="gizi-input text-xs"></td>
                                            <td><input type="text" name="komponen[]" value="{{ $mb->komponen }}" class="gizi-input text-xs" placeholder="Nasi / Lauk"></td>
                                            <td><input type="number" step="0.1" name="berat_porsi_besar[]" value="{{ $mb->berat_porsi_besar_gram > 0 ? $mb->berat_porsi_besar_gram : $mb->berat_per_sajian_gram }}" class="gizi-input text-xs"></td>
                                            <td><input type="number" step="0.1" name="berat_porsi_kecil[]" value="{{ $mb->berat_porsi_kecil_gram > 0 ? $mb->berat_porsi_kecil_gram : round($mb->berat_per_sajian_gram * 0.68, 1) }}" class="gizi-input text-xs"></td>
                                            <td>
                                                <button type="button" onclick="hapusBarisBahan(this)" class="gizi-tbl-btn-danger">Hapus</button>
                                            </td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr class="bahan-row">
                                        <td>
                                            <select name="bahan_ids[]" class="gizi-input text-xs">
                                                <option value="">-- Pilih bahan baku --</option>
                                                @foreach($bahanBakus as $b)
                                                    <option value="{{ $b->id }}">
                                                        {{ $b->nama_bahan }}{{ $b->tanggal_kedaluwarsa && $b->tanggal_kedaluwarsa->lt(\Carbon\Carbon::today()) ? ' · KEDALUWARSA!' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="number" step="0.1" name="jumlah_batch[]" value="20" class="gizi-input text-xs"></td>
                                        <td><input type="text" name="satuan[]" value="kg" class="gizi-input text-xs"></td>
                                        <td><input type="text" name="komponen[]" value="Nasi" class="gizi-input text-xs"></td>
                                        <td><input type="number" step="0.1" name="berat_porsi_besar[]" value="80" class="gizi-input text-xs"></td>
                                        <td><input type="number" step="0.1" name="berat_porsi_kecil[]" value="55" class="gizi-input text-xs"></td>
                                        <td>
                                            <button type="button" onclick="hapusBarisBahan(this)" class="gizi-tbl-btn-danger">Hapus</button>
                                        </td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="gizi-modal-footer flex-wrap">
                <button type="button" onclick="closeMenuModal()" class="gizi-btn-secondary">
                    Batal
                </button>
                <button type="submit" id="btn-menu-simpan" name="action_type" value="simpan" class="gizi-btn-secondary">
                    {{ $activeFormMenu ? 'Simpan Perubahan Menu' : 'Simpan sebagai Draft' }}
                </button>
                <button type="submit" name="action_type" value="kirim_validasi" class="gizi-btn-primary">
                    Simpan &amp; Ajukan Validasi Ahli Gizi
                </button>
            </div>
        </form>
    </div>
</div>

<template id="bahan-row-template">
    <tr class="bahan-row">
        <td>
            <select name="bahan_ids[]" class="gizi-input text-xs">
                <option value="">-- Pilih bahan baku --</option>
                @foreach($bahanBakus as $b)
                    <option value="{{ $b->id }}">
                        {{ $b->nama_bahan }}{{ $b->tanggal_kedaluwarsa && $b->tanggal_kedaluwarsa->lt(\Carbon\Carbon::today()) ? ' · KEDALUWARSA!' : '' }}
                    </option>
                @endforeach
            </select>
        </td>
        <td><input type="number" step="0.1" name="jumlah_batch[]" value="10" class="gizi-input text-xs"></td>
        <td><input type="text" name="satuan[]" value="kg" class="gizi-input text-xs"></td>
        <td><input type="text" name="komponen[]" value="Lauk" class="gizi-input text-xs"></td>
        <td><input type="number" step="0.1" name="berat_porsi_besar[]" value="50" class="gizi-input text-xs"></td>
        <td><input type="number" step="0.1" name="berat_porsi_kecil[]" value="35" class="gizi-input text-xs"></td>
        <td>
            <button type="button" onclick="hapusBarisBahan(this)" class="gizi-tbl-btn-danger">Hapus</button>
        </td>
    </tr>
</template>

@push('scripts')
<script>
const menuModal = document.getElementById('menu-modal');
const menuStoreUrl = "{{ route('admin.menu.store') }}";
const todayIso = "{{ date('Y-m-d') }}";

function openMenuModal() {
    menuModal.classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(function () {
        var namaEl = document.getElementById('input-menu-nama');
        if (namaEl) namaEl.focus();
    }, 80);
}

function closeMenuModal() {
    menuModal.classList.remove('open');
    document.body.style.overflow = '';
}

function createBahanRow(data) {
    var tpl = document.getElementById('bahan-row-template');
    var frag = tpl.content.cloneNode(true);
    var tr = frag.querySelector('tr');
    if (data) {
        tr.querySelector('select[name="bahan_ids[]"]').value = data.bahan_baku_id || '';
        tr.querySelector('input[name="jumlah_batch[]"]').value = data.jumlah_batch ?? 10;
        tr.querySelector('input[name="satuan[]"]').value = data.satuan || 'kg';
        tr.querySelector('input[name="komponen[]"]').value = data.komponen || 'Lauk';
        tr.querySelector('input[name="berat_porsi_besar[]"]').value = data.berat_porsi_besar ?? 50;
        tr.querySelector('input[name="berat_porsi_kecil[]"]').value = data.berat_porsi_kecil ?? 35;
    }
    return frag;
}

function setMenuPhotoPreview(url) {
    var img = document.getElementById('foto-preview-img');
    var ph = document.getElementById('foto-placeholder');
    var fileInput = document.getElementById('foto_menu_input');
    if (fileInput) fileInput.value = '';
    if (url) {
        img.src = url;
        img.style.display = 'block';
        if (ph) ph.style.display = 'none';
    } else {
        img.src = '';
        img.style.display = 'none';
        if (ph) ph.style.display = 'flex';
    }
}

function updateTotalPorsiLabel() {
    var b = parseInt(document.getElementById('input-menu-target-besar').value || '0', 10);
    var k = parseInt(document.getElementById('input-menu-target-kecil').value || '0', 10);
    var badge = document.getElementById('menu-total-porsi-badge');
    if (badge) {
        badge.innerText = 'Total: ' + ((isNaN(b) ? 0 : b) + (isNaN(k) ? 0 : k)) + ' porsi';
    }
}

function syncPorsiDariKelompok() {
    var sel = document.getElementById('input-menu-kelompok');
    if (!sel) return;
    var opt = sel.options[sel.selectedIndex];
    if (!opt) return;
    var besar = opt.getAttribute('data-besar');
    var kecil = opt.getAttribute('data-kecil');
    if (besar !== null) document.getElementById('input-menu-target-besar').value = besar;
    if (kecil !== null) document.getElementById('input-menu-target-kecil').value = kecil;
    updateTotalPorsiLabel();
}

function openMenuModalCreate() {
    document.getElementById('menu-modal-title').innerText = 'Tambah Menu Baru';
    document.getElementById('menu-modal-subtitle').innerText = 'Lengkapi detail menu, target Porsi Besar & Kecil, foto, dan komposisi bahan baku.';
    document.getElementById('menu-form').action = menuStoreUrl;
    document.getElementById('btn-menu-simpan').innerText = 'Simpan sebagai Draft';

    document.getElementById('input-menu-nama').value = '';
    document.getElementById('input-menu-tanggal').value = todayIso;
    document.getElementById('input-menu-jenis').value = 'Makanan lengkap';
    document.getElementById('input-menu-kelompok').value = '';
    syncPorsiDariKelompok();
    setMenuPhotoPreview('');

    document.getElementById('menu-modal-revisi-box').classList.add('hidden');
    document.getElementById('menu-modal-status-badge').innerText = 'Status: Draft';
    document.getElementById('menu-modal-status-note').innerText = 'Status diteruskan ke Ahli Gizi untuk validasi AKG sebelum tayang di portal publik.';

    var tbody = document.getElementById('menu-bahan-rows');
    tbody.innerHTML = '';
    tbody.appendChild(createBahanRow({
        bahan_baku_id: '',
        jumlah_batch: 20,
        satuan: 'kg',
        komponen: 'Nasi',
        berat_porsi_besar: 80,
        berat_porsi_kecil: 55
    }));

    openMenuModal();
}

function openMenuModalEdit(item) {
    document.getElementById('menu-modal-title').innerText = 'Ubah Menu · ' + (item.nama_menu || '');
    document.getElementById('menu-modal-subtitle').innerText = 'Perbarui informasi menu, porsi, dan komposisi bahan baku.';
    document.getElementById('menu-form').action = item.update_url;
    document.getElementById('btn-menu-simpan').innerText = 'Simpan Perubahan Menu';

    document.getElementById('input-menu-nama').value = item.nama_menu || '';
    document.getElementById('input-menu-tanggal').value = item.tanggal_penyajian || todayIso;
    document.getElementById('input-menu-jenis').value = item.jenis_makanan || 'Makanan lengkap';
    document.getElementById('input-menu-kelompok').value = item.kelompok_penerima_id || '';
    document.getElementById('input-menu-target-besar').value = item.porsi_besar_rencana ?? 190;
    document.getElementById('input-menu-target-kecil').value = item.porsi_kecil_rencana ?? 110;
    updateTotalPorsiLabel();
    setMenuPhotoPreview(item.foto_url || '');

    var revisiBox = document.getElementById('menu-modal-revisi-box');
    var revisiText = document.getElementById('menu-modal-revisi-text');
    if (item.catatan_revisi) {
        revisiText.innerText = item.catatan_revisi;
        revisiBox.classList.remove('hidden');
    } else {
        revisiBox.classList.add('hidden');
    }

    var stLabel = (item.status || 'draft').replace(/_/g, ' ');
    stLabel = stLabel.charAt(0).toUpperCase() + stLabel.slice(1);
    document.getElementById('menu-modal-status-badge').innerText = 'Status: ' + stLabel;
    if (item.status === 'terpublikasi' || item.status === 'tervalidasi') {
        document.getElementById('menu-modal-status-note').innerHTML = 'Mengubah komposisi bahan akan otomatis mengembalikan status ke <strong>Menunggu Validasi</strong> agar ditinjau ulang Ahli Gizi.';
    } else {
        document.getElementById('menu-modal-status-note').innerText = 'Status diteruskan ke Ahli Gizi untuk validasi AKG sebelum tayang di portal publik.';
    }

    var tbody = document.getElementById('menu-bahan-rows');
    tbody.innerHTML = '';
    if (item.bahans && item.bahans.length > 0) {
        item.bahans.forEach(function (b) {
            tbody.appendChild(createBahanRow(b));
        });
    } else {
        tbody.appendChild(createBahanRow({
            bahan_baku_id: '',
            jumlah_batch: 20,
            satuan: 'kg',
            komponen: 'Nasi',
            berat_porsi_besar: 80,
            berat_porsi_kecil: 55
        }));
    }

    openMenuModal();
}

function tambahBarisBahan() {
    var tbody = document.getElementById('menu-bahan-rows');
    if (tbody) {
        tbody.appendChild(createBahanRow(null));
    }
}

function hapusBarisBahan(btn) {
    var tbody = document.getElementById('menu-bahan-rows');
    if (tbody.querySelectorAll('.bahan-row').length > 1) {
        btn.closest('tr').remove();
    } else {
        mbgAlert('Minimal sisakan 1 baris atau kosongkan pilihan bahan.', 'Baris Minimal Bahan');
    }
}

function previewMenuPhoto(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var img = document.getElementById('foto-preview-img');
            var ph = document.getElementById('foto-placeholder');
            img.src = e.target.result;
            img.style.display = 'block';
            if (ph) ph.style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

menuModal.addEventListener('click', function (e) {
    if (e.target === menuModal) {
        closeMenuModal();
    }
});

document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && menuModal.classList.contains('open')) {
        closeMenuModal();
    }
});

@if($errors->any() || ((request()->boolean('create') || request()->filled('edit')) && !session('success')))
    openMenuModal();
@endif
</script>
@endpush
@endsection
