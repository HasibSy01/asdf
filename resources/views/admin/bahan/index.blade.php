@extends('layouts.app')

@section('title', 'Bahan Baku')

@section('content')
@php
    $canWriteBahan = auth()->user()->canWriteModule('bahan_baku');
@endphp
<div class="space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-white tracking-tight">Bahan Baku</h1>
        <p class="text-xs text-slate-400 mt-1">
            Kelola stok, masa simpan dan keterkaitan bahan dengan menu. Ringkasan aktif: {{ number_format($totalStokKg, 1, ',', '.') }} total unit stok &bull; {{ $kedaluwarsaCount }} kedaluwarsa &bull; {{ $mendekatiCount }} mendekati kedaluwarsa.
        </p>
    </div>

    <!-- Card: Daftar bahan -->
    <div class="bg-[#131f38] border border-[#1f3056] p-6 rounded-2xl space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <h2 class="text-sm font-bold text-white">Daftar bahan baku gudang</h2>
            @if($canWriteBahan)
            <button type="button" onclick="openBahanModalCreate()" class="gizi-btn-primary whitespace-nowrap">
                + Tambah Bahan
            </button>
            @endif
        </div>

        <!-- Filters Row -->
        <form method="GET" action="{{ route('admin.bahan.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3.5 items-end">
            <div>
                <label class="gizi-field-label">Cari bahan / supplier</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama bahan atau supplier..."
                       class="gizi-input">
            </div>
            <div>
                <label class="gizi-field-label">Masa simpan</label>
                <select name="status" onchange="this.form.submit()" class="gizi-input">
                    <option value="">Semua status</option>
                    <option value="aman" {{ request('status') == 'aman' ? 'selected' : '' }}>Valid / Aman</option>
                    <option value="mendekati" {{ request('status') == 'mendekati' ? 'selected' : '' }}>Segera pakai (&le; 2 hari)</option>
                    <option value="kedaluwarsa" {{ request('status') == 'kedaluwarsa' ? 'selected' : '' }}>Kedaluwarsa</option>
                </select>
            </div>
            <div>
                <label class="gizi-field-label">Telusuri menu terkait</label>
                <select name="menu_id" onchange="this.form.submit()" class="gizi-input">
                    @foreach($menus as $m)
                        <option value="{{ $m->id }}" {{ ($selectedTraceMenu && $selectedTraceMenu->id === $m->id) ? 'selected' : '' }}>
                            {{ $m->nama_menu }} &middot; {{ optional($m->tanggal_penyajian)->format('d M') }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="gizi-btn-secondary">
                    Filter
                </button>
                @if(request('search') || request('status'))
                    <a href="{{ route('admin.bahan.index') }}" class="gizi-btn-secondary inline-flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto rounded-xl border border-[#1f3056]">
            <table class="w-full text-left text-xs border-collapse">
                <thead>
                    <tr class="bg-[#182645] text-slate-300 font-semibold border-b border-[#1f3056]">
                        <th class="py-3 px-4">Bahan / jumlah</th>
                        <th class="py-3 px-4">Bahan utama &amp; supplier</th>
                        <th class="py-3 px-4">Tanggal masuk</th>
                        <th class="py-3 px-4">Kedaluwarsa</th>
                        <th class="py-3 px-4">Status / tindakan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#1f3056]/60">
                    @php $today = \Carbon\Carbon::today(); @endphp
                    @forelse($bahanList as $b)
                        @php
                            $isExpired = $b->tanggal_kedaluwarsa && $b->tanggal_kedaluwarsa->lt($today);
                            $hoursLeft = $b->tanggal_kedaluwarsa ? now()->diffInHours($b->tanggal_kedaluwarsa, false) : 999;
                        @endphp
                        <tr class="hover:bg-[#182747]/40 transition">
                            <td class="py-3.5 px-4 font-semibold text-white">
                                {{ $b->nama_bahan }} &middot; <span class="font-mono text-[#164863]">{{ number_format($b->stok_kg, 1) }} {{ $b->satuan }}</span>
                            </td>
                            <td class="py-3.5 px-4 text-slate-300">
                                {{ $b->is_utama ? 'Utama' : 'Pendukung' }} &middot; {{ ucfirst($b->kategori) }}
                                <div class="text-[11px] text-slate-400">{{ $b->supplier }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-slate-300 leading-tight font-mono">
                                <div>{{ optional($b->tanggal_masuk)->format('d M Y') }}</div>
                                <div class="text-[11px] text-slate-400">{{ optional($b->tanggal_masuk)->format('H.i') }}</div>
                            </td>
                            <td class="py-3.5 px-4 leading-tight font-mono">
                                <div class="{{ $isExpired ? 'text-rose-400 font-semibold' : ($hoursLeft <= 48 ? 'text-amber-400 font-semibold' : 'text-slate-300') }}">
                                    {{ optional($b->tanggal_kedaluwarsa)->format('d M Y') }}
                                </div>
                                <div class="text-[11px] text-slate-400">{{ optional($b->tanggal_kedaluwarsa)->format('H.i') }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="mb-1.5">
                                    @if($isExpired)
                                        <span class="badge badge-danger">Kedaluwarsa</span>
                                    @elseif($hoursLeft <= 48)
                                        <span class="badge badge-warning">Valid &middot; segera pakai</span>
                                    @else
                                        <span class="badge badge-success">Valid</span>
                                    @endif
                                </div>
                                @if($canWriteBahan)
                                <div class="flex items-center gap-1.5">
                                    <button type="button" onclick='fillBahanEdit(@json($b))' class="gizi-tbl-btn">Ubah</button>
                                    <form method="POST" action="{{ route('admin.bahan.destroy', $b->id) }}" class="inline" onsubmit="return mbgConfirmForm(event, 'Hapus bahan {{ addslashes($b->nama_bahan) }}? Bahan terkait menu tetap akan diperiksa.', 'Hapus Bahan Baku?')">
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
                            <td colspan="5" class="py-6 text-center text-slate-400">Belum ada data bahan baku sesuai filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($bahanList->hasPages())
            <div class="text-xs text-slate-300">{{ $bahanList->links() }}</div>
        @endif
    </div>

    <!-- Bottom 3 Cards Horizontal Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
        <!-- Card 1: Telusuri penggunaan bahan -->
        <div class="bg-[#131f38] border border-[#1f3056] p-5 rounded-2xl flex flex-col justify-between space-y-3">
            <div class="space-y-2">
                <h3 class="text-xs font-bold text-white">Telusuri penggunaan bahan</h3>
                @if($selectedTraceMenu)
                    <div class="text-xs font-bold text-white">
                        {{ $selectedTraceMenu->nama_menu }} ({{ optional($selectedTraceMenu->tanggal_penyajian)->format('d M Y') }})
                    </div>
                    <p class="text-[11px] text-slate-300 leading-relaxed">
                        Target: {{ $selectedTraceMenu->jumlah_porsi_rencana }} sajian. Bahan terkait:
                        @if($selectedTraceMenu->menuBahans->isNotEmpty())
                            {{ $selectedTraceMenu->menuBahans->map(fn($mb) => ($mb->bahanBaku?->nama_bahan ?? '-') . ' (' . $mb->jumlah_batch . ' ' . $mb->satuan . ')')->implode(', ') }}.
                        @else
                            Belum ada bahan baku ditautkan ke menu ini.
                        @endif
                    </p>
                @else
                    <p class="text-[11px] text-slate-400">Belum ada data menu untuk ditelusuri.</p>
                @endif
            </div>
            @if($selectedTraceMenu)
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <a href="{{ route('admin.menu.index', ['edit' => $selectedTraceMenu->id]) }}" class="gizi-tbl-btn">
                        Lihat Menu
                    </a>
                    <a href="{{ route('admin.tahap.index', ['menu_id' => $selectedTraceMenu->id]) }}" class="gizi-tbl-btn">
                        Lihat Catatan Tahap
                    </a>
                </div>
            @endif
        </div>

        <!-- Card 2: Batas kedaluwarsa -->
        <div class="bg-[#131f38] border border-[#1f3056] p-5 rounded-2xl space-y-2">
            <h3 class="text-xs font-bold text-white">Batas kedaluwarsa bahan</h3>
            <p class="text-[11px] text-slate-300 leading-relaxed">
                Jangan pakai bahan yang sudah kedaluwarsa. Jika tetap masuk ke menu, skor Sx pada KPI turun di bawah 100 dan peringatan muncul di laporan.
            </p>
        </div>

        <!-- Card 3: Integritas Data -->
        <div class="bg-[#131f38] border border-[#1f3056] p-5 rounded-2xl space-y-2">
            <h3 class="text-xs font-bold text-white">Riwayat perubahan stok</h3>
            <p class="text-[11px] text-slate-300 leading-relaxed">
                Sistem mencatat setiap tambah, ubah, dan hapus bahan baku bersama nama petugas dan waktunya.
            </p>
        </div>
    </div>
</div>

<!-- Popup Modal: Tambah / Ubah Bahan Baku -->
<div id="bahan-modal" class="gizi-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="form-title">
    <div class="gizi-modal-dialog" onclick="event.stopPropagation()">
        <div class="gizi-modal-header">
            <div>
                <h2 class="gizi-modal-title" id="form-title">Tambah Bahan Baku</h2>
                <p class="gizi-modal-subtitle" id="form-subtitle">
                    Catat stok bahan masuk, supplier, dan batas tanggal kedaluwarsa.
                </p>
            </div>
            <button type="button" class="gizi-modal-close" onclick="closeBahanModal()" aria-label="Tutup">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            </button>
        </div>

        <form id="bahan-form" method="POST" action="{{ route('admin.bahan.store') }}">
            @csrf
            <input type="hidden" name="id" id="edit-id">

            <div class="gizi-modal-body">
                <!-- Identitas Bahan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="gizi-field-label" for="input-nama">Nama bahan<span class="req">*</span></label>
                        <input type="text" name="nama_bahan" id="input-nama" value="{{ old('nama_bahan') }}" required placeholder="Contoh: Bayam"
                               class="gizi-input">
                    </div>
                    <div>
                        <label class="gizi-field-label" for="input-kategori">Kategori komponen<span class="req">*</span></label>
                        <select name="kategori" id="input-kategori" class="gizi-input">
                            <option value="nasi">Nasi / Karbohidrat</option>
                            <option value="lauk">Lauk hewani / nabati</option>
                            <option value="sayur" selected>Sayur</option>
                            <option value="buah">Buah</option>
                            <option value="pelengkap">Pelengkap</option>
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="gizi-field-label" for="input-utama">Bahan utama<span class="req">*</span></label>
                        <select name="is_utama" id="input-utama" class="gizi-input">
                            <option value="0">Tidak (Pendukung)</option>
                            <option value="1">Ya (Utama)</option>
                        </select>
                    </div>
                    <div>
                        <label class="gizi-field-label" for="input-supplier">Supplier<span class="req">*</span></label>
                        <input type="text" name="supplier" id="input-supplier" value="{{ old('supplier', 'UD Sumber Pangan') }}" required placeholder="UD Sumber Pangan"
                               class="gizi-input">
                    </div>
                </div>

                <!-- Stok & Masa Simpan -->
                <div class="gizi-section-box">
                    <div class="gizi-section-label">Stok &amp; Masa Simpan</div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="gizi-field-label" for="input-stok">Jumlah stok<span class="req">*</span></label>
                            <input type="number" step="0.1" min="0.1" name="stok_kg" id="input-stok" value="{{ old('stok_kg') }}" required placeholder="10"
                                   class="gizi-input" style="font-variant-numeric: tabular-nums;">
                        </div>
                        <div>
                            <label class="gizi-field-label" for="input-satuan">Satuan<span class="req">*</span></label>
                            <select name="satuan" id="input-satuan" class="gizi-input">
                                <option value="kg">kg</option>
                                <option value="gram">gram</option>
                                <option value="liter">liter</option>
                                <option value="buah">buah</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="gizi-field-label" for="input-masuk">Tanggal &amp; jam masuk<span class="req">*</span></label>
                            <input type="datetime-local" name="tanggal_masuk" id="input-masuk" value="{{ old('tanggal_masuk', date('Y-m-d\TH:i')) }}" required
                                   class="gizi-input">
                        </div>
                        <div>
                            <label class="gizi-field-label" for="input-kedaluwarsa">Tanggal &amp; jam kedaluwarsa<span class="req">*</span></label>
                            <input type="datetime-local" name="tanggal_kedaluwarsa" id="input-kedaluwarsa" value="{{ old('tanggal_kedaluwarsa', date('Y-m-d\TH:i', strtotime('+3 days'))) }}" required
                                   class="gizi-input">
                        </div>
                    </div>
                </div>
            </div>

            <div class="gizi-modal-footer justify-between">
                <div>
                    <button type="button" id="btn-hapus-bahan-modal" onclick="confirmDeleteBahan()" class="gizi-tbl-btn-danger hidden" style="height:38px;padding:0 14px;">
                        Hapus Bahan
                    </button>
                </div>
                <div class="flex items-center gap-2.5">
                    <button type="button" onclick="closeBahanModal()" class="gizi-btn-secondary">
                        Batal
                    </button>
                    <button type="submit" id="btn-submit-bahan" class="gizi-btn-primary">
                        Simpan Bahan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    const bahanModal = document.getElementById('bahan-modal');
    const defaultMasuk = "{{ date('Y-m-d\TH:i') }}";
    const defaultExp = "{{ date('Y-m-d\TH:i', strtotime('+3 days')) }}";

    function openBahanModal() {
        bahanModal.classList.add('open');
        document.body.style.overflow = 'hidden';
        setTimeout(() => {
            const el = document.getElementById('input-nama');
            if (el) el.focus();
        }, 80);
    }

    function closeBahanModal() {
        bahanModal.classList.remove('open');
        document.body.style.overflow = '';
    }

    function openBahanModalCreate() {
        resetBahanForm();
        openBahanModal();
    }

    function fillBahanEdit(item) {
        document.getElementById('form-title').innerText = 'Ubah Bahan · ' + (item.nama_bahan || '');
        document.getElementById('form-subtitle').innerText = 'Perbarui informasi stok, supplier, dan tanggal kedaluwarsa bahan.';
        document.getElementById('btn-submit-bahan').innerText = 'Simpan Perubahan';
        document.getElementById('btn-hapus-bahan-modal').classList.remove('hidden');

        document.getElementById('edit-id').value = item.id;
        document.getElementById('input-nama').value = item.nama_bahan || '';
        document.getElementById('input-stok').value = item.stok_kg ?? '';
        document.getElementById('input-satuan').value = item.satuan || 'kg';
        document.getElementById('input-utama').value = item.is_utama ? '1' : '0';
        if (item.kategori) document.getElementById('input-kategori').value = item.kategori;
        if (item.supplier) document.getElementById('input-supplier').value = item.supplier;

        if (item.tanggal_masuk) {
            document.getElementById('input-masuk').value = item.tanggal_masuk.replace(' ', 'T').substring(0, 16);
        }
        if (item.tanggal_kedaluwarsa) {
            document.getElementById('input-kedaluwarsa').value = item.tanggal_kedaluwarsa.replace(' ', 'T').substring(0, 16);
        }

        document.getElementById('bahan-form').action = '/admin/bahan-baku/' + item.id + '/update';
        openBahanModal();
    }

    function resetBahanForm() {
        document.getElementById('form-title').innerText = 'Tambah Bahan Baku';
        document.getElementById('form-subtitle').innerText = 'Catat stok bahan masuk, supplier, dan batas tanggal kedaluwarsa.';
        document.getElementById('btn-submit-bahan').innerText = 'Simpan Bahan';
        document.getElementById('btn-hapus-bahan-modal').classList.add('hidden');

        document.getElementById('edit-id').value = '';
        document.getElementById('bahan-form').reset();
        document.getElementById('input-supplier').value = 'UD Sumber Pangan';
        document.getElementById('input-masuk').value = defaultMasuk;
        document.getElementById('input-kedaluwarsa').value = defaultExp;
        document.getElementById('bahan-form').action = "{{ route('admin.bahan.store') }}";
    }

    function confirmDeleteBahan() {
        let id = document.getElementById('edit-id').value;
        if (!id) {
            mbgAlert('Pilih bahan terlebih dahulu dari daftar untuk menghapus.', 'Bahan Belum Dipilih');
            return;
        }
        closeBahanModal();
        mbgOpenModal({
            title: 'Hapus Bahan Baku?',
            message: 'Hapus bahan ini? Bahan yang terkait menu atau riwayat pemakaian tidak dihapus tanpa pemeriksaan.',
            variant: 'danger',
            onConfirm: function () {
                let f = document.createElement('form');
                f.method = 'POST';
                f.action = '/admin/bahan-baku/' + id;
                f.innerHTML = `@csrf @method('DELETE')`;
                document.body.appendChild(f);
                f.submit();
            }
        });
    }

    bahanModal.addEventListener('click', function (e) {
        if (e.target === bahanModal) {
            closeBahanModal();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && bahanModal.classList.contains('open')) {
            closeBahanModal();
        }
    });

    @if($errors->any())
        openBahanModal();
    @endif
</script>
@endsection
