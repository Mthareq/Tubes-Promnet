@extends('layouts.dosen')

@section('title', 'Profil Dosen Validator')

@section('content')
@php
    $initial = collect(explode(' ', trim($nama)))
        ->filter()
        ->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))
        ->implode('');
@endphp

<div class="min-h-screen bg-cream">
    {{-- Header --}}
    <header class="flex flex-wrap items-center gap-4 bg-white px-6 py-5 lg:px-10">
        <div class="mr-auto">
            <p class="text-[11px] font-medium text-muted">SIPKPM / Dosen / Profil Dosen</p>
            <h1 class="font-display text-2xl font-bold tracking-tight text-brand">Pengaturan Profil Dosen Validator</h1>
        </div>

        <button type="submit" form="form-profil-dosen"
                class="flex h-10 items-center gap-2 rounded-xl bg-brand px-4 text-xs font-semibold text-white transition hover:bg-brand-dark">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m5 12 4 4L19 6"/>
            </svg>
            Simpan Perubahan
        </button>
    </header>

    <div class="space-y-6 px-6 py-6 lg:px-10">
        @if ($dbError)
            <div class="rounded-xl border border-gold bg-white px-4 py-3 text-xs text-ink">
                Database belum dapat diakses. Perubahan profil tidak dapat disimpan saat ini.
            </div>
        @endif

        @if (session('status'))
            <div class="rounded-xl border border-sky bg-white px-4 py-3 text-xs font-medium text-brand">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-300 bg-red-50 px-4 py-3 text-xs text-red-700">
                <ul class="list-disc space-y-1 pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
            {{-- Left Column: Editable Dosen Profile Form --}}
            <form id="form-profil-dosen" method="POST" action="{{ route('dosen.profil.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                {{-- Section 1: Identitas & Informasi Akademik --}}
                <section class="rounded-card border border-line bg-white p-6 shadow-card">
                    <h2 class="font-display text-base font-bold text-ink">Identitas &amp; Informasi Akademik</h2>

                    <div class="mt-4 flex flex-wrap items-center gap-4">
                        <div class="relative grid h-20 w-20 shrink-0 place-items-center overflow-hidden rounded-full border-4 border-gold bg-ice font-display text-xl font-bold text-brand">
                            <img id="form-avatar-img"
                                 src="{{ $fotoProfilUrl ?? '' }}"
                                 alt="Foto profil {{ $nama }}"
                                 class="{{ $fotoProfilUrl ? '' : 'hidden' }} h-full w-full object-cover">
                            <span id="form-avatar-initial" class="{{ $fotoProfilUrl ? 'hidden' : '' }}">{{ $initial ?: 'DS' }}</span>
                        </div>
                        <div class="flex-1 text-xs text-muted">
                            <p class="font-semibold text-ink">{{ $nama }}</p>
                            <p class="mt-0.5">Identitas dosen validator Program Studi Pendidikan Ilmu Komputer.</p>
                            <div class="mt-2.5 flex flex-wrap items-center gap-3">
                                <label for="foto_profil"
                                       class="inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg border border-brand bg-white px-3 text-[11px] font-semibold text-brand transition hover:bg-ice/50">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                                    </svg>
                                    Upload Foto Profil
                                </label>
                                <input id="foto_profil" type="file" name="foto_profil" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="bukaModalCrop(this, 'foto')">
                                @if ($fotoProfilUrl)
                                    <label class="inline-flex cursor-pointer items-center gap-1.5 text-[11px] text-red-600">
                                        <input type="checkbox" name="hapus_foto_profil" value="1" class="rounded border-line text-red-600 focus:ring-red-400">
                                        Hapus foto
                                    </label>
                                @endif
                            </div>
                            <p class="mt-1 text-[10px] text-muted">Format JPG, PNG, WebP (maks. 2 MB).</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label for="banner_profil" class="block text-xs font-semibold text-ink">Banner Profil</label>
                            @if ($bannerProfilUrl)
                                <label class="inline-flex cursor-pointer items-center gap-1.5 text-[11px] text-red-600">
                                    <input type="checkbox" name="hapus_banner_profil" value="1" class="rounded border-line text-red-600 focus:ring-red-400">
                                    Hapus banner
                                </label>
                            @endif
                        </div>
                        <div class="relative mt-2 h-24 w-full overflow-hidden rounded-xl border border-line bg-gradient-to-r from-brand to-sky">
                            <img id="form-banner-img"
                                 src="{{ $bannerProfilUrl ?? '' }}"
                                 alt="Banner profil {{ $nama }}"
                                 class="{{ $bannerProfilUrl ? '' : 'hidden' }} h-full w-full object-cover">
                            <label for="banner_profil"
                                   class="absolute bottom-2.5 right-2.5 inline-flex h-8 cursor-pointer items-center gap-1.5 rounded-lg bg-white/95 px-3 text-[11px] font-semibold text-brand shadow-sm transition hover:bg-white">
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/>
                                </svg>
                                Ganti Banner
                            </label>
                            <input id="banner_profil" type="file" name="banner_profil" accept="image/png,image/jpeg,image/webp" class="hidden" onchange="bukaModalCrop(this, 'banner')">
                        </div>
                        <p class="mt-1 text-[10px] text-muted">Disarankan rasio lebar 3:1, format JPG, PNG, WebP (maks. 4 MB).</p>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand">Username: {{ '@' . $username }}</span>
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand">NIP: {{ $nip }}</span>
                        <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-medium text-brand">Prodi: Pendidikan Ilmu Komputer</span>
                    </div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="nama_lengkap" class="block text-xs font-semibold text-ink">Nama Lengkap &amp; Gelar <span class="text-red-500">*</span></label>
                            <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $nama) }}" required
                                   oninput="document.getElementById('preview-nama-dosen').textContent = this.value || 'Dosen Validator'"
                                   placeholder="Contoh: Dr. Harsa Wara Prabawa, S.Si., M.Pd."
                                   class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                        </div>

                        <div>
                            <label for="nip" class="block text-xs font-semibold text-ink">NIP <span class="text-red-500">*</span></label>
                            <input id="nip" type="text" name="nip" value="{{ old('nip', $nip === '-' ? '' : $nip) }}" required
                                   oninput="document.getElementById('preview-nip-dosen').textContent = 'NIP. ' + (this.value || '-')"
                                   placeholder="Contoh: 198204152008011012"
                                   class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                        </div>
                    </div>

                    <div class="mt-4">
                        <label for="jabatan" class="block text-xs font-semibold text-ink">Jabatan Akademik / Fungsional</label>
                        <input id="jabatan" type="text" name="jabatan" value="{{ old('jabatan', $jabatan) }}"
                               oninput="document.getElementById('preview-jabatan-dosen').textContent = this.value || 'Dosen Validator'"
                               placeholder="Contoh: Lektor Kepala • Pendidikan Ilmu Komputer"
                               class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                    </div>
                </section>

                {{-- Section 2: Kontak & Email Institusi --}}
                <section class="rounded-card border border-line bg-white p-6 shadow-card">
                    <h2 class="font-display text-base font-bold text-ink">Kontak &amp; Notifikasi Validasi</h2>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="email_institusi" class="block text-xs font-semibold text-ink">Email Institusi <span class="text-red-500">*</span></label>
                            <input id="email_institusi" type="email" name="email_institusi" value="{{ old('email_institusi', $email === '-' ? '' : $email) }}" required
                                   placeholder="nama@upi.edu"
                                   class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                        </div>

                        <div>
                            <label for="no_telepon" class="block text-xs font-semibold text-ink">Nomor WhatsApp / Telepon</label>
                            <input id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon', $no_telepon) }}"
                                   placeholder="Contoh: +62 812-3456-7890"
                                   class="mt-1.5 h-10 w-full rounded-xl border border-line px-3 text-xs text-ink outline-none focus:border-brand focus:ring-2 focus:ring-sky/40">
                        </div>
                    </div>
                </section>
                </div>
            </form>

            {{-- Right Column: Sticky Live Preview Card --}}
            <aside class="space-y-6 lg:sticky lg:top-6">
                <section class="overflow-hidden rounded-card border border-line bg-white shadow-card">
                    <div class="relative h-24 overflow-hidden bg-gradient-to-r from-brand to-sky p-4">
                        <img id="preview-banner-img"
                             src="{{ $bannerProfilUrl ?? '' }}"
                             alt="Pratinjau banner"
                             class="{{ $bannerProfilUrl ? '' : 'hidden' }} absolute inset-0 h-full w-full object-cover">
                        <span class="relative z-10 inline-flex rounded-full bg-white/90 px-2.5 py-0.5 text-[10px] font-semibold text-brand">
                            Kartu Dosen Validator
                        </span>
                    </div>

                    <div class="relative z-10 -mt-10 px-5 pb-5 text-center">
                        <div class="mx-auto grid h-20 w-20 place-items-center overflow-hidden rounded-full border-4 border-gold bg-white font-display text-xl font-bold text-brand shadow-card">
                            <img id="preview-avatar-img"
                                 src="{{ $fotoProfilUrl ?? '' }}"
                                 alt="Pratinjau foto profil"
                                 class="{{ $fotoProfilUrl ? '' : 'hidden' }} h-full w-full object-cover">
                            <span id="preview-avatar-initial" class="{{ $fotoProfilUrl ? 'hidden' : '' }}">{{ $initial ?: 'DS' }}</span>
                        </div>

                        <h3 id="preview-nama-dosen" class="mt-3 font-display text-base font-bold text-ink">{{ $nama }}</h3>
                        <p id="preview-nip-dosen" class="mt-0.5 text-[11px] font-medium text-brand">NIP. {{ $nip }}</p>

                        <p id="preview-jabatan-dosen" class="mt-2.5 text-xs text-muted">
                            {{ $jabatan ?: 'Dosen Validator • Pendidikan Ilmu Komputer' }}
                        </p>

                        <div class="mt-4 flex flex-wrap items-center justify-center gap-2 border-t border-line pt-4">
                            <span class="rounded-full bg-gold px-3 py-1 text-[11px] font-bold text-[#271900]">
                                {{ $tervalidasi }} Tervalidasi
                            </span>
                            <span class="rounded-full bg-ice px-3 py-1 text-[11px] font-semibold text-brand">
                                {{ $menunggu }} Menunggu
                            </span>
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</div>

{{-- Modal Atur Posisi & Zoom Foto / Banner --}}
<div id="modal-crop-gambar" class="fixed inset-0 z-50 hidden items-center justify-center bg-navy/60 p-4 backdrop-blur-sm" role="dialog" aria-modal="true" aria-labelledby="crop-modal-title">
    <div class="w-full max-w-lg rounded-2xl border border-line bg-white p-6 shadow-2xl">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h3 id="crop-modal-title" class="font-display text-base font-bold text-ink">Atur Posisi Foto</h3>
                <p class="mt-0.5 text-xs text-muted">Geser foto dan atur zoom agar posisinya pas sebelum diunggah.</p>
            </div>
            <button type="button" onclick="batalCropGambar()" class="grid h-8 w-8 place-items-center rounded-lg text-muted hover:bg-cream hover:text-ink" aria-label="Tutup modal">&times;</button>
        </div>

        <div class="mt-4 flex justify-center rounded-xl bg-navy/90 p-4">
            <div id="crop-stage" class="relative cursor-grab overflow-hidden rounded-lg active:cursor-grabbing select-none">
                <canvas id="crop-canvas" class="block"></canvas>
                <div id="crop-circle-guide" class="pointer-events-none absolute inset-0 hidden rounded-full border-2 border-gold shadow-[0_0_0_9999px_rgba(0,52,77,0.55)]"></div>
            </div>
        </div>

        <div class="mt-4 flex items-center gap-3">
            <span class="text-xs font-semibold text-ink">Zoom</span>
            <input id="crop-zoom-range" type="range" min="1" max="3" step="0.02" value="1"
                   oninput="ubahZoomCrop(this.value)"
                   class="h-2 flex-1 cursor-pointer accent-brand">
            <button type="button" onclick="resetPosisiCrop()"
                    class="rounded-lg border border-line px-2.5 py-1 text-[11px] font-medium text-ink hover:bg-cream">
                Reset
            </button>
        </div>

        <div class="mt-5 flex justify-end gap-2.5 border-t border-line pt-4">
            <button type="button" onclick="batalCropGambar()"
                    class="h-9 rounded-xl border border-line bg-white px-4 text-xs font-semibold text-ink transition hover:bg-cream">
                Batal
            </button>
            <button type="button" onclick="terapkanCropGambar()"
                    class="h-9 rounded-xl bg-brand px-5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                Terapkan Posisi
            </button>
        </div>
    </div>
</div>

<script>
    let cropState = {
        mode: 'foto',
        input: null,
        img: null,
        zoom: 1,
        offsetX: 0,
        offsetY: 0,
        dragging: false,
        startX: 0,
        startY: 0,
        canvasW: 280,
        canvasH: 280,
        exportW: 512,
        exportH: 512,
    };

    function bukaModalCrop(input, mode) {
        const file = input.files && input.files[0];
        if (!file) return;

        const reader = new FileReader();
        reader.onload = function (ev) {
            const img = new Image();
            img.onload = function () {
                cropState.mode = mode;
                cropState.input = input;
                cropState.img = img;
                cropState.zoom = 1;
                cropState.offsetX = 0;
                cropState.offsetY = 0;
                cropState.canvasW = mode === 'banner' ? 432 : 280;
                cropState.canvasH = mode === 'banner' ? 144 : 280;
                cropState.exportW = mode === 'banner' ? 1200 : 512;
                cropState.exportH = mode === 'banner' ? 400 : 512;

                document.getElementById('crop-modal-title').textContent = mode === 'banner' ? 'Atur Posisi Banner Profil' : 'Atur Posisi Foto Profil';
                document.getElementById('crop-zoom-range').value = '1';

                const guide = document.getElementById('crop-circle-guide');
                guide.classList.toggle('hidden', mode !== 'foto');

                const canvas = document.getElementById('crop-canvas');
                canvas.width = cropState.canvasW;
                canvas.height = cropState.canvasH;

                const modal = document.getElementById('modal-crop-gambar');
                modal.classList.remove('hidden');
                modal.classList.add('flex');

                gambarCanvasCrop();
            };
            img.src = ev.target.result;
        };
        reader.readAsDataURL(file);
    }

    function hitungBatasOffset() {
        const { img, zoom, canvasW, canvasH } = cropState;
        const baseScale = Math.max(canvasW / img.width, canvasH / img.height);
        const scale = baseScale * zoom;
        const drawnW = img.width * scale;
        const drawnH = img.height * scale;
        const maxX = Math.max(0, (drawnW - canvasW) / 2);
        const maxY = Math.max(0, (drawnH - canvasH) / 2);
        cropState.offsetX = Math.min(maxX, Math.max(-maxX, cropState.offsetX));
        cropState.offsetY = Math.min(maxY, Math.max(-maxY, cropState.offsetY));
        return { scale, drawnW, drawnH };
    }

    function gambarCanvasCrop() {
        if (!cropState.img) return;
        const canvas = document.getElementById('crop-canvas');
        const ctx = canvas.getContext('2d');
        const { drawnW, drawnH } = hitungBatasOffset();
        const x = (cropState.canvasW - drawnW) / 2 + cropState.offsetX;
        const y = (cropState.canvasH - drawnH) / 2 + cropState.offsetY;

        ctx.clearRect(0, 0, cropState.canvasW, cropState.canvasH);
        ctx.drawImage(cropState.img, x, y, drawnW, drawnH);
    }

    function ubahZoomCrop(val) {
        cropState.zoom = parseFloat(val) || 1;
        gambarCanvasCrop();
    }

    function resetPosisiCrop() {
        cropState.zoom = 1;
        cropState.offsetX = 0;
        cropState.offsetY = 0;
        document.getElementById('crop-zoom-range').value = '1';
        gambarCanvasCrop();
    }

    function tutupModalCrop() {
        const modal = document.getElementById('modal-crop-gambar');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function batalCropGambar() {
        if (cropState.input) {
            cropState.input.value = '';
        }
        tutupModalCrop();
    }

    function terapkanCropGambar() {
        if (!cropState.img || !cropState.input) return;

        const out = document.createElement('canvas');
        out.width = cropState.exportW;
        out.height = cropState.exportH;
        const ctx = out.getContext('2d');

        const { drawnW, drawnH } = hitungBatasOffset();
        const ratio = cropState.exportW / cropState.canvasW;
        const x = ((cropState.canvasW - drawnW) / 2 + cropState.offsetX) * ratio;
        const y = ((cropState.canvasH - drawnH) / 2 + cropState.offsetY) * ratio;

        ctx.drawImage(cropState.img, x, y, drawnW * ratio, drawnH * ratio);

        out.toBlob(function (blob) {
            if (!blob) return;
            const ext = blob.type === 'image/webp' ? 'webp' : 'jpg';
            const filename = (cropState.mode === 'banner' ? 'banner-profil.' : 'foto-profil.') + ext;
            const file = new File([blob], filename, { type: blob.type });

            const dt = new DataTransfer();
            dt.items.add(file);
            cropState.input.files = dt.files;

            const url = URL.createObjectURL(blob);
            if (cropState.mode === 'banner') {
                ['form-banner-img', 'preview-banner-img'].forEach((id) => {
                    const imgEl = document.getElementById(id);
                    if (imgEl) { imgEl.src = url; imgEl.classList.remove('hidden'); }
                });
            } else {
                ['form-avatar-img', 'preview-avatar-img'].forEach((id) => {
                    const imgEl = document.getElementById(id);
                    if (imgEl) { imgEl.src = url; imgEl.classList.remove('hidden'); }
                });
                ['form-avatar-initial', 'preview-avatar-initial'].forEach((id) => {
                    const el = document.getElementById(id);
                    if (el) el.classList.add('hidden');
                });
            }

            tutupModalCrop();
        }, 'image/webp', 0.92);
    }

    (function initCropDrag() {
        const stage = document.getElementById('crop-stage');
        if (!stage) return;

        function startDrag(clientX, clientY) {
            cropState.dragging = true;
            cropState.startX = clientX;
            cropState.startY = clientY;
        }

        function moveDrag(clientX, clientY) {
            if (!cropState.dragging) return;
            cropState.offsetX += clientX - cropState.startX;
            cropState.offsetY += clientY - cropState.startY;
            cropState.startX = clientX;
            cropState.startY = clientY;
            gambarCanvasCrop();
        }

        function endDrag() {
            cropState.dragging = false;
        }

        stage.addEventListener('mousedown', (e) => { e.preventDefault(); startDrag(e.clientX, e.clientY); });
        window.addEventListener('mousemove', (e) => moveDrag(e.clientX, e.clientY));
        window.addEventListener('mouseup', endDrag);

        stage.addEventListener('touchstart', (e) => {
            if (e.touches[0]) startDrag(e.touches[0].clientX, e.touches[0].clientY);
        }, { passive: true });
        window.addEventListener('touchmove', (e) => {
            if (cropState.dragging && e.touches[0]) moveDrag(e.touches[0].clientX, e.touches[0].clientY);
        }, { passive: true });
        window.addEventListener('touchend', endDrag);
    })();
</script>
@endsection
