@extends('layouts.app')

@section('title', 'Dashboard Ahli Gizi / Data Gizi')

@section('content')
@php
    $canAccessDataGizi = auth()->user()->canAccessModule('data_gizi');
    $canWriteDataGizi  = auth()->user()->canWriteModule('data_gizi');
@endphp
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-white tracking-tight">Dashboard Ahli Gizi / Data Gizi</h1>
        <p class="text-xs text-slate-400 mt-1">
            Kelola master rujukan nilai gizi (TKPI), hitung komposisi menu, validasi AKG dan publikasikan ke portal publik.
        </p>
    </div>

    <!-- 3 Top Stat Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl">
            <div class="text-xs font-semibold text-slate-400">Menunggu perhitungan (Draft)</div>
            <div class="text-4xl font-extrabold text-white mt-2">{{ $menungguHitungCount }} menu</div>
            <div class="text-[11px] text-slate-400 mt-2">Disusun Admin &middot; bahan perlu diperiksa</div>
        </div>

        <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl">
            <div class="text-xs font-semibold text-slate-400">Menunggu validasi</div>
            <div class="text-4xl font-extrabold text-white mt-2">{{ $menungguValidasiCount }} menu</div>
            <div class="text-[11px] text-slate-400 mt-2">Siap dihitung &amp; divalidasi standar AKG</div>
        </div>

        <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl">
            <div class="text-xs font-semibold text-slate-400">Tervalidasi / Terpublikasi</div>
            <div class="text-4xl font-extrabold text-white mt-2">{{ $siapPublikasiCount }} / {{ $terpublikasiCount }}</div>
            <div class="text-[11px] text-slate-400 mt-2">Siap tayang / aktif di portal publik</div>
        </div>
    </div>

    <!-- Card 1: Antrean menu -->
    <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-4">
        <h2 class="text-sm font-bold text-white">Antrean menu</h2>

        <div class="overflow-x-auto rounded-xl border border-[#1f3056]">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#182645] text-slate-300 font-semibold border-b border-[#1f3056]">
                        <th class="py-3 px-4">Menu / tanggal</th>
                        <th class="py-3 px-4">Kelompok</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Tindakan Ahli Gizi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1f3056]/60 text-slate-300">
                    @forelse($antreanMenus as $m)
                        @php
                            $stBadge = match($m->status) {
                                'terpublikasi' => 'badge-success',
                                'tervalidasi' => 'badge-info',
                                default => 'badge-warning',
                            };
                            $stText = match($m->status) {
                                'draft' => 'Draft',
                                'menunggu_validasi' => 'Menunggu validasi',
                                'tervalidasi' => 'Tervalidasi (belum publikasi)',
                                'terpublikasi' => 'Terpublikasi',
                                default => ucfirst($m->status),
                            };
                        @endphp
                        <tr class="hover:bg-[#182747]/40">
                            <td class="py-3.5 px-4 font-semibold text-white">
                                {{ $m->nama_menu }} &middot; {{ optional($m->tanggal_penyajian)->format('d M Y') }}
                            </td>
                            <td class="py-3.5 px-4">{{ $m->kelompokPenerima?->nama_kelompok ?? 'Semua kelompok' }}</td>
                            <td class="py-3.5 px-4">
                                <span class="badge {{ $stBadge }}">{{ $stText }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <a href="{{ route('gizi.hitung.validasi', ['menu_id' => $m->id]) }}" class="text-sky-300 hover:text-white font-medium underline">
                                    {{ $m->status === 'tervalidasi' ? 'Tinjau & publikasikan' : ($m->status === 'terpublikasi' ? 'Lihat / Kelola Publikasi' : 'Hitung & validasi') }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-slate-400">Belum ada menu dalam antrean.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if(auth()->user()->canAccessModule('hitung_gizi') || auth()->user()->canAccessModule('validasi_menu'))
        <div>
            <a href="{{ route('gizi.hitung.validasi') }}" class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-[#192748] hover:bg-[#20335e] border border-[#2a3d69] text-xs font-semibold rounded-xl text-white transition">
                <span>Buka Hitung &amp; Validasi</span>
            </a>
        </div>
        @endif
    </div>

    @if($canAccessDataGizi)
    <!-- Card 2: Master data gizi bahan -->
    <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-4">
        <h2 class="text-sm font-bold text-white">Master data gizi bahan &middot; Rujukan TKPI</h2>

        <form method="GET" action="{{ route('gizi.dashboard') }}" class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div class="w-full sm:w-2/3 flex items-end gap-2">
                <div class="flex-1">
                    <label class="block text-xs font-semibold text-slate-300 mb-1.5">Cari bahan rujukan</label>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Ketik nama bahan (misal: Beras, Ayam, Tongkol)..."
                           class="w-full px-3.5 py-2.5 bg-[#192748] border border-[#2a3d69] rounded-xl text-xs text-white placeholder-slate-400 focus:outline-none">
                </div>
                <button type="submit" class="px-4 py-2.5 bg-[#192748] hover:bg-[#20335e] border border-[#2a3d69] text-xs font-semibold rounded-xl text-white transition cursor-pointer">
                    Cari
                </button>
                @if(request('search'))
                    <a href="{{ route('gizi.dashboard') }}" class="px-3.5 py-2.5 bg-[#192748] border border-[#2a3d69] text-xs rounded-xl text-slate-300 hover:text-white">Reset</a>
                @endif
            </div>
            @if($canWriteDataGizi)
            <div>
                <button type="button" onclick="openGiziModalCreate()" class="gizi-btn-primary whitespace-nowrap">
                    + Tambah Data Gizi
                </button>
            </div>
            @endif
        </form>

        <div class="overflow-x-auto rounded-xl border border-[#1f3056]">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#182645] text-slate-300 font-semibold border-b border-[#1f3056]">
                        <th class="py-3 px-4">Bahan / basis</th>
                        <th class="py-3 px-4">Energi</th>
                        <th class="py-3 px-4">Protein / lemak</th>
                        <th class="py-3 px-4">Karbo / serat</th>
                        <th class="py-3 px-4">Sumber / tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1f3056]/60 text-slate-300">
                    @forelse($dataGiziList as $dg)
                        <tr class="hover:bg-[#182747]/40">
                            <td class="py-3.5 px-4 font-semibold text-white">
                                {{ $dg->nama_menu ?? $dg->nama_bahan }} &middot; per {{ $dg->basis_berat_gram }} g
                                @if($dg->vitamin_mineral)
                                    <div class="text-[11px] text-slate-400 font-normal">{{ $dg->vitamin_mineral }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4">{{ number_format($dg->energi_kkal, 1) }} kkal</td>
                            <td class="py-3.5 px-4">{{ number_format($dg->protein_g, 1) }} g / {{ number_format($dg->lemak_g, 1) }} g</td>
                            <td class="py-3.5 px-4">{{ number_format($dg->karbohidrat_g, 1) }} g / {{ number_format($dg->serat_g, 1) }} g</td>
                            <td class="py-3.5 px-4 text-xs">
                                <span class="text-slate-400">{{ $dg->sumber_catatan ?: 'TKPI' }}</span>
                                @if($canWriteDataGizi)
                                <div class="mt-1.5 flex items-center gap-1.5">
                                    <button type="button" onclick='fillGiziEdit(@json($dg))' class="gizi-tbl-btn">Ubah</button>
                                    <form method="POST" action="{{ route('gizi.data.destroy', $dg->id) }}" class="inline" onsubmit="return mbgConfirmForm(event, 'Hapus data gizi {{ addslashes($dg->nama_bahan) }}?', 'Hapus Master Data Gizi?')">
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
                            <td colspan="5" class="py-6 text-center text-slate-400">Belum ada data gizi bahan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Bottom Section: 3 Info Cards in Clean Horizontal Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Card 1: Menu dan bahan · hanya lihat -->
        <div class="bg-[#131f38] border border-[#1f3056] p-5 rounded-2xl flex flex-col justify-between space-y-3">
            <div class="space-y-2">
                <h3 class="text-xs font-bold text-white">Menu dan bahan</h3>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Bahan dan porsi diisi Admin SPPG. Jika komposisi belum lengkap atau perlu disesuaikan AKG, gunakan tombol "Minta Revisi" pada halaman Hitung &amp; Validasi.
                </p>
            </div>
            @if(auth()->user()->canAccessModule('data_menu'))
            <div>
                <a href="{{ (auth()->user()->isAdmin() || auth()->user()->canWriteModule('data_menu')) ? route('admin.menu.index') : route('gizi.menu.lihat') }}" class="inline-block px-4 py-2 bg-[#192748] hover:bg-[#20335e] border border-[#2a3d69] text-xs font-semibold rounded-xl text-white transition">
                    Lihat Menu dan Bahan
                </a>
            </div>
            @endif
        </div>

        <!-- Card 2: Prediksi Risiko & KPI Mingguan · hanya lihat -->
        <div class="bg-[#131f38] border border-[#1f3056] p-5 rounded-2xl flex flex-col justify-between space-y-3">
            <div class="space-y-2">
                <h3 class="text-xs font-bold text-white">Prediksi Risiko &amp; KPI Mingguan</h3>
                <p class="text-[11px] text-slate-300 leading-relaxed">
                    Pantau prediksi kelayakan konsumsi per titik antar dan rekap 7 indikator KPI Mingguan (1x seminggu).
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                @if(auth()->user()->canAccessModule('prediksi_risiko'))
                <a href="{{ (auth()->user()->isAdmin() || auth()->user()->canWriteModule('prediksi_risiko')) ? route('admin.prediksi.index') : route('gizi.prediksi.lihat') }}" class="inline-block px-4 py-2 bg-[#192748] hover:bg-[#20335e] border border-[#2a3d69] text-xs font-semibold rounded-xl text-white transition">
                    Prediksi Risiko
                </a>
                @endif
                @if(auth()->user()->canAccessModule('kpi_mingguan'))
                <a href="{{ (auth()->user()->isAdmin() || auth()->user()->canWriteModule('kpi_mingguan')) ? route('admin.kpi.index') : route('gizi.kpi.lihat') }}" class="inline-block px-4 py-2 bg-[#192748] hover:bg-[#20335e] border border-[#2a3d69] text-xs font-semibold rounded-xl text-white transition">
                    KPI Mingguan
                </a>
                @endif
            </div>
        </div>

        <!-- Card 3: Total master gizi -->
        <div class="bg-[#131f38] border border-[#1f3056] p-5 rounded-2xl space-y-2">
            <h3 class="text-xs font-bold text-white">Cakupan tabel TKPI aktif</h3>
            <p class="text-[11px] text-slate-300 leading-relaxed">
                Tersedia <strong>{{ $dataGiziList->count() }} bahan rujukan</strong>. Samakan nama bahan di Master Data Gizi dengan nama Bahan Baku pada menu agar estimasi gizi cocok.
            </p>
        </div>
    </div>
</div>

<!-- Popup Modal: Tambah / Ubah Data Gizi Bahan -->
<div id="gizi-modal" class="gizi-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="title-gizi-form">
    <div class="gizi-modal-dialog" onclick="event.stopPropagation()">
        <div class="gizi-modal-header">
            <div>
                <h2 class="gizi-modal-title" id="title-gizi-form">
                    {{ $editingGizi ? 'Ubah Data Gizi · ' . $editingGizi->nama_bahan : 'Tambah Data Gizi Bahan' }}
                </h2>
                <p class="gizi-modal-subtitle" id="subtitle-gizi-form">
                    Isi nilai gizi rujukan berdasarkan berat bahan (standar TKPI).
                </p>
            </div>
            <button type="button" class="gizi-modal-close" onclick="closeGiziModal()" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form id="gizi-form" method="POST" action="{{ $editingGizi ? route('gizi.data.update', $editingGizi->id) : route('gizi.data.store') }}">
            @csrf
            <input type="hidden" id="gizi-edit-id" value="{{ $editingGizi?->id ?? '' }}">

            <div class="gizi-modal-body">
                <!-- Identitas Bahan -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div class="sm:col-span-2">
                        <label class="gizi-field-label" for="input-gizi-bahan">Nama bahan<span class="req">*</span></label>
                        <input type="text" name="nama_bahan" id="input-gizi-bahan" list="daftar-nama-bahan"
                               value="{{ old('nama_bahan', $editingGizi?->nama_bahan ?? '') }}" required placeholder="Contoh: Beras putih"
                               class="gizi-input">
                        <datalist id="daftar-nama-bahan">
                            @foreach(\App\Models\BahanBaku::select('nama_bahan')->distinct()->get() as $bbOpt)
                                <option value="{{ $bbOpt->nama_bahan }}">
                            @endforeach
                        </datalist>
                    </div>
                    <div>
                        <label class="gizi-field-label" for="input-gizi-basis">Basis berat<span class="req">*</span></label>
                        <div class="gizi-input-group">
                            <input type="number" step="1" min="1" name="basis_berat_gram" id="input-gizi-basis"
                                   value="{{ old('basis_berat_gram', $editingGizi?->basis_berat_gram ?? 100) }}" required
                                   class="gizi-input">
                            <span class="gizi-input-unit">gram</span>
                        </div>
                    </div>
                </div>

                <!-- Kandungan Makronutrien -->
                <div class="gizi-section-box">
                    <div class="gizi-section-label">Kandungan Makronutrien</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="gizi-field-label" for="input-gizi-energi">Energi<span class="req">*</span></label>
                            <div class="gizi-input-group">
                                <input type="number" step="0.01" min="0" name="energi_kkal" id="input-gizi-energi"
                                       value="{{ old('energi_kkal', $editingGizi?->energi_kkal ?? '') }}" required placeholder="0.0"
                                       class="gizi-input">
                                <span class="gizi-input-unit">kkal</span>
                            </div>
                        </div>
                        <div>
                            <label class="gizi-field-label" for="input-gizi-protein">Protein<span class="req">*</span></label>
                            <div class="gizi-input-group">
                                <input type="number" step="0.01" min="0" name="protein_g" id="input-gizi-protein"
                                       value="{{ old('protein_g', $editingGizi?->protein_g ?? '') }}" required placeholder="0.0"
                                       class="gizi-input">
                                <span class="gizi-input-unit">g</span>
                            </div>
                        </div>
                        <div>
                            <label class="gizi-field-label" for="input-gizi-lemak">Lemak<span class="req">*</span></label>
                            <div class="gizi-input-group">
                                <input type="number" step="0.01" min="0" name="lemak_g" id="input-gizi-lemak"
                                       value="{{ old('lemak_g', $editingGizi?->lemak_g ?? '') }}" required placeholder="0.0"
                                       class="gizi-input">
                                <span class="gizi-input-unit">g</span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="gizi-field-label" for="input-gizi-karbo">Karbohidrat<span class="req">*</span></label>
                            <div class="gizi-input-group">
                                <input type="number" step="0.01" min="0" name="karbohidrat_g" id="input-gizi-karbo"
                                       value="{{ old('karbohidrat_g', $editingGizi?->karbohidrat_g ?? '') }}" required placeholder="0.0"
                                       class="gizi-input">
                                <span class="gizi-input-unit">g</span>
                            </div>
                        </div>
                        <div>
                            <label class="gizi-field-label" for="input-gizi-serat">Serat</label>
                            <div class="gizi-input-group">
                                <input type="number" step="0.01" min="0" name="serat_g" id="input-gizi-serat"
                                       value="{{ old('serat_g', $editingGizi?->serat_g ?? 0) }}" placeholder="0.0"
                                       class="gizi-input">
                                <span class="gizi-input-unit">g</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mikronutrien & Rujukan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="gizi-field-label" for="input-gizi-vit">Vitamin / mineral</label>
                        <input type="text" name="vitamin_mineral" id="input-gizi-vit"
                               value="{{ old('vitamin_mineral', $editingGizi?->vitamin_mineral ?? '') }}" placeholder="Contoh: Fe 1.8 mg, Ca 10 mg"
                               class="gizi-input">
                    </div>
                    <div>
                        <label class="gizi-field-label" for="input-gizi-sumber">Sumber / catatan rujukan</label>
                        <input type="text" name="sumber_catatan" id="input-gizi-sumber"
                               value="{{ old('sumber_catatan', $editingGizi?->sumber_catatan ?? 'Tabel Komposisi Pangan Indonesia (TKPI)') }}"
                               class="gizi-input">
                    </div>
                </div>
            </div>

            <div class="gizi-modal-footer">
                <button type="button" onclick="closeGiziModal()" class="gizi-btn-secondary">
                    Batal
                </button>
                <button type="submit" id="btn-submit-gizi" class="gizi-btn-primary">
                    Simpan Data Gizi
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const giziModal = document.getElementById('gizi-modal');

    function openGiziModal() {
        giziModal.classList.add('open');
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
            const input = document.getElementById('input-gizi-bahan');
            if (input) input.focus();
        }, 80);
    }

    function closeGiziModal() {
        giziModal.classList.remove('open');
        document.body.style.overflow = '';
    }

    function openGiziModalCreate() {
        resetGiziForm();
        openGiziModal();
    }

    function fillGiziEdit(item) {
        document.getElementById('gizi-edit-id').value = item.id;
        document.getElementById('input-gizi-bahan').value = item.nama_bahan || '';
        document.getElementById('input-gizi-basis').value = item.basis_berat_gram || 100;
        document.getElementById('input-gizi-energi').value = item.energi_kkal ?? '';
        document.getElementById('input-gizi-protein').value = item.protein_g ?? '';
        document.getElementById('input-gizi-lemak').value = item.lemak_g ?? '';
        document.getElementById('input-gizi-karbo').value = item.karbohidrat_g ?? '';
        document.getElementById('input-gizi-serat').value = item.serat_g ?? 0;
        document.getElementById('input-gizi-vit').value = item.vitamin_mineral || '';
        document.getElementById('input-gizi-sumber').value = item.sumber_catatan || 'Tabel Komposisi Pangan Indonesia (TKPI)';
        document.getElementById('title-gizi-form').innerText = 'Ubah Data Gizi · ' + (item.nama_bahan || '');
        document.getElementById('subtitle-gizi-form').innerText = 'Perbarui nilai gizi rujukan per ' + (item.basis_berat_gram || 100) + ' gram.';
        document.getElementById('btn-submit-gizi').innerText = 'Simpan Perubahan';
        document.getElementById('gizi-form').action = '/gizi/data-gizi/' + item.id + '/update';
        openGiziModal();
    }

    function resetGiziForm() {
        document.getElementById('title-gizi-form').innerText = 'Tambah Data Gizi Bahan';
        document.getElementById('subtitle-gizi-form').innerText = 'Isi nilai gizi rujukan berdasarkan berat bahan (standar TKPI).';
        document.getElementById('btn-submit-gizi').innerText = 'Simpan Data Gizi';
        document.getElementById('gizi-edit-id').value = '';
        document.getElementById('gizi-form').reset();
        document.getElementById('input-gizi-basis').value = 100;
        document.getElementById('input-gizi-serat').value = 0;
        document.getElementById('input-gizi-sumber').value = 'Tabel Komposisi Pangan Indonesia (TKPI)';
        document.getElementById('gizi-form').action = "{{ route('gizi.data.store') }}";
    }

    giziModal.addEventListener('click', function (e) {
        if (e.target === giziModal) {
            closeGiziModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && giziModal.classList.contains('open')) {
            closeGiziModal();
        }
    });

    @if($editingGizi || $errors->any())
        openGiziModal();
    @endif
</script>
@endsection
