{{--
    Modal "Tambah Aktivitas Portofolio Baru"
    Diadaptasi dari layer FigCraft "Fitur tambah aktivitas".

    Dipakai di dashboard mahasiswa:
        <x-modal-tambah-aktivitas :dosen="$dosenList" />

    Tombol pembuka:
        <button type="button" data-buka-modal="proyek">Tambah Aktivitas</button>
--}}
@props([
    'dosen' => [],
])

@php($bukaAwal = $errors->any() ? '1' : '0')

<div id="modal-tambah-aktivitas" data-buka-awal="{{ $bukaAwal }}"
     data-kategori-awal="{{ old('kategori', 'proyek') }}" data-sub-awal="{{ old('sub_kategori') }}"
     class="fixed inset-0 z-[70] hidden items-start justify-center overflow-y-auto bg-navy/25 p-4 py-10">
    <div class="w-full max-w-[760px] overflow-hidden rounded-2xl bg-white shadow-soft" role="dialog" aria-modal="true" aria-label="Tambah aktivitas portofolio baru">
        {{-- Header --}}
        <div class="flex items-start gap-4 border-b border-line px-6 py-5">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-brand font-display text-sm font-semibold text-white">Cr</span>
            <div class="mr-auto">
                <h2 class="font-display text-lg font-bold text-ink">Tambah Aktivitas Portofolio Baru</h2>
                <p class="mt-1 text-xs leading-5 text-muted">Pilih kategori aktivitas, lengkapi detail keterlibatan, dan unggah dokumen bukti untuk proses validasi.</p>
            </div>
            <button type="button" data-tutup-modal aria-label="Tutup" class="grid h-8 w-8 place-items-center rounded-full border border-line text-muted transition hover:bg-cream hover:text-brand">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('mahasiswa.aktivitas.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="max-h-[70vh] space-y-5 overflow-y-auto px-6 py-5">
                @if ($errors->any())
                    <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Kategori --}}
                <div>
                    <p class="text-xs font-semibold text-ink">Pilih Kategori Aktivitas <span class="text-red-500">*</span></p>
                    <div class="mt-3 grid gap-3 sm:grid-cols-3">
                        @foreach ([
                            ['proyek', 'Pengalaman Proyek', 'Penelitian, Pengabdian, Mandiri'],
                            ['organisasi', 'Organisasi & Kepanitiaan', 'Kemakom, UKM, Eksternal'],
                            ['lomba', 'Lomba & Prestasi', 'Kompetisi & Penghargaan'],
                        ] as [$key, $label, $keterangan])
                            <label class="data-kategori-card flex cursor-pointer gap-2 rounded-xl border border-line p-3 transition hover:border-brand"
                                   data-kategori-card="{{ $key }}">
                                <input type="radio" name="kategori" value="{{ $key }}" class="kategori-radio mt-1 accent-brand" data-kategori="{{ $key }}" required>
                                <span class="min-w-0">
                                    <span class="block text-xs font-semibold text-ink">{{ $label }}</span>
                                    <span class="mt-1 block text-[11px] leading-4 text-muted">{{ $keterangan }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    @error('kategori') <p class="mt-2 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Judul --}}
                <div>
                    <label for="judul" class="text-xs font-semibold text-ink"><span id="judul-label">Judul Proyek / Kegiatan</span> <span class="text-red-500">*</span></label>
                    <input type="text" id="judul" name="judul" value="{{ old('judul') }}"
                           placeholder="Contoh: Pengembangan Sistem Informasi Pemantauan Prestasi Mahasiswa (SIPKPM)"
                           class="mt-2 h-11 w-full rounded-xl border border-sky bg-white px-3 text-xs outline-none transition focus:border-brand focus:ring-2 focus:ring-sky/50">
                    @error('judul') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Sub kategori + peran --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <p class="text-xs font-semibold text-ink"><span id="jenis-label">Jenis Proyek</span> <span class="text-red-500">*</span></p>
                        <input type="hidden" name="sub_kategori" id="sub-kategori" value="{{ old('sub_kategori', 'penelitian') }}">
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            @foreach ([
                                'proyek' => [['penelitian','Penelitian'],['pengabdian','Pengabdian'],['mandiri','Mandiri']],
                                'organisasi' => [['Kemakom','Kemakom'],['UKM','UKM'],['Eksternal','Eksternal']],
                                'lomba' => [['Kompetisi','Kompetisi'],['Penghargaan','Penghargaan']],
                            ] as $kategori => $opsi)
                                <div class="sub-grup flex flex-wrap gap-1.5{{ $kategori === 'proyek' ? '' : ' hidden' }}" data-sub-grup="{{ $kategori }}">
                                    @foreach ($opsi as [$nilai, $teks])
                                        <button type="button" data-sub="{{ $nilai }}"
                                                class="sub-pilih rounded-full px-3 py-1.5 text-[11px] font-semibold transition{{ $kategori === 'proyek' && $nilai === 'penelitian' ? ' bg-brand text-white' : ' bg-cream text-muted' }}">{{ $teks }}</button>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div>
                        <label for="peran" class="text-xs font-semibold text-ink"><span id="peran-label">Peran / Posisi Anda</span> <span class="text-red-500">*</span></label>
                        <input type="text" id="peran" name="peran" value="{{ old('peran') }}"
                               placeholder="Contoh: Lead Full-Stack Developer / UI/UX Designer"
                               class="mt-2 h-11 w-full rounded-xl border border-sky bg-white px-3 text-xs outline-none transition focus:border-brand focus:ring-2 focus:ring-sky/50">
                        @error('peran') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                {{-- Periode --}}
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="periode_mulai" class="text-xs font-semibold text-ink">Periode Mulai <span class="text-red-500">*</span></label>
                        <input type="text" id="periode_mulai" name="periode_mulai" value="{{ old('periode_mulai') }}" placeholder="Sep 2026"
                               class="mt-2 h-11 w-full rounded-xl border border-sky bg-white px-3 text-xs outline-none transition focus:border-brand focus:ring-2 focus:ring-sky/50">
                        @error('periode_mulai') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label for="periode_selesai" class="text-xs font-semibold text-ink">Periode Selesai</label>
                        <input type="text" id="periode_selesai" name="periode_selesai" value="{{ old('periode_selesai') }}" placeholder="Des 2026"
                               class="mt-2 h-11 w-full rounded-xl border border-sky bg-white px-3 text-xs outline-none transition focus:border-brand focus:ring-2 focus:ring-sky/50">
                        <label class="mt-2 flex items-center gap-2 text-[11px] text-muted">
                            <input type="checkbox" name="berlangsung" value="1" id="berlangsung" class="accent-brand"> <span id="berlangsung-label">Proyek masih berlangsung</span>
                        </label>
                    </div>
                </div>

                {{-- Dosen --}}
                <div id="panel-dosen" class="rounded-xl border border-sky bg-ice/30 p-4">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <p class="text-xs font-semibold text-ink">Tandai Dosen Terkait untuk Validasi <span class="font-normal text-muted">(Opsional)</span></p>
                        <label class="flex items-center gap-1.5 text-[11px] font-medium text-brand underline">
                            <input type="checkbox" name="mandiri" value="1" id="mandiri" class="accent-brand"> Atau tandai sebagai Proyek Mandiri (Validasi Admin Prodi)
                        </label>
                    </div>
                    <select name="dosen_id" id="dosen_id"
                            class="mt-3 h-11 w-full rounded-xl border border-sky bg-white px-3 text-xs outline-none focus:border-brand focus:ring-2 focus:ring-sky/50">
                        <option value="">— Pilih dosen —</option>
                        @foreach ($dosen as $id => $nama)
                            <option value="{{ $id }}" @selected(old('dosen_id') == $id)>{{ $nama }}</option>
                        @endforeach
                    </select>
                    <p class="mt-2 flex items-start gap-2 text-[11px] leading-4 text-muted">
                        <svg class="mt-0.5 h-3.5 w-3.5 shrink-0 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                        Notifikasi validasi otomatis dikirimkan ke dosen terpilih untuk memverifikasi keterlibatan Anda sebelum pengesahan poin oleh Admin.
                    </p>
                </div>

                {{-- Deskripsi --}}
                <div>
                    <div class="flex items-center justify-between gap-3">
                        <label for="deskripsi" class="text-xs font-semibold text-ink">Deskripsi Singkat &amp; Kontribusi Utama <span class="font-normal text-muted">(Tampil di Profil Publik)</span></label>
                        <span class="text-[11px] text-muted"><span id="hitung-deskripsi">0</span>/400</span>
                    </div>
                    <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="400" placeholder="Jelaskan tujuan proyek, kontribusi teknis Anda, dan hasil yang dicapai..."
                              class="mt-2 w-full rounded-xl border border-sky bg-white px-3 py-2 text-xs outline-none focus:border-brand focus:ring-2 focus:ring-sky/50">{{ old('deskripsi') }}</textarea>
                </div>

                {{-- Bukti --}}
                <div>
                    <p class="text-xs font-semibold text-ink">Unggah Dokumen Bukti <span class="font-normal text-muted">(Sertifikat / Surat Tugas / Dokumentasi)</span> <span class="text-red-500">*</span></p>
                    <label class="mt-2 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-sky bg-cream/60 px-4 py-6 text-center transition hover:bg-cream">
                        <svg class="h-6 w-6 text-brand" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V4m0 0L8 8m4-4 4 4"/><path d="M4 16v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/></svg>
                        <span class="mt-2 text-xs font-semibold text-ink">Klik untuk unggah berkas atau seret file ke sini</span>
                        <span class="mt-1 text-[11px] text-muted">Format: PDF, JPG, atau PNG (Maksimal ukuran file 5 MB).</span>
                        <input type="file" name="file_bukti" id="file-bukti" accept=".pdf,.jpg,.jpeg,.png" class="hidden" required>
                    </label>
                    <p id="nama-file" class="mt-2 hidden text-[11px] text-brand"></p>
                    @error('file_bukti') <p class="mt-1 text-[11px] text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            {{-- Footer --}}
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-6 py-4">
                <span class="inline-flex items-center gap-2 rounded-full bg-gold/35 px-3 py-1.5 text-[11px] font-semibold text-[#271900]">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    Status Awal: Menunggu Validasi Dosen
                </span>
                <div class="flex items-center gap-2">
                    <button type="button" data-tutup-modal class="rounded-xl border border-line px-4 py-2.5 text-xs font-semibold text-muted transition hover:border-brand hover:text-brand">Batal</button>
                    <button type="submit" class="flex items-center gap-2 rounded-xl bg-brand px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-brand-dark">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><path d="m5 12 5 5L20 7"/></svg>
                        Simpan &amp; Ajukan Validasi
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('modal-tambah-aktivitas');
        if (! modal) return;

        const label = {
            proyek: {
                judul: 'Judul Proyek / Kegiatan',
                placeholder: 'Contoh: Pengembangan Sistem Informasi Pemantauan Prestasi Mahasiswa (SIPKPM)',
                jenis: 'Jenis Proyek',
                peran: 'Peran / Posisi Anda',
                berlangsung: 'Proyek masih berlangsung',
                sub: 'penelitian',
            },
            organisasi: {
                judul: 'Nama Organisasi / Kepanitiaan',
                placeholder: 'Contoh: Ketua Divisi Pengembangan Komunitas Kemakom',
                jenis: 'Kategori Organisasi',
                peran: 'Jabatan / Posisi Anda',
                berlangsung: 'Masih aktif hingga sekarang',
                sub: 'Kemakom',
            },
            lomba: {
                judul: 'Nama Kompetisi / Penghargaan',
                placeholder: 'Contoh: Finalis Gemastik XVI — Divisi UI/UX',
                jenis: 'Kategori Penghargaan',
                peran: 'Peringkat / Peran Anda',
                berlangsung: 'Penghargaan masih berlaku',
                sub: 'Kompetisi',
            },
        };

        function pilihKategori(kunci) {
            const data = label[kunci];
            if (! data) return;

            modal.querySelectorAll('.kategori-radio').forEach(function (radio) {
                radio.checked = radio.dataset.kategori === kunci;
            });
            modal.querySelectorAll('.data-kategori-card').forEach(function (card) {
                card.classList.toggle('border-brand', card.dataset.kategoriCard === kunci);
                card.classList.toggle('bg-ice/30', card.dataset.kategoriCard === kunci);
            });
            modal.querySelectorAll('.sub-grup').forEach(function (grup) {
                grup.classList.toggle('hidden', grup.dataset.subGrup !== kunci);
            });

            document.getElementById('judul-label').textContent = data.judul;
            document.getElementById('judul').placeholder = data.placeholder;
            document.getElementById('jenis-label').textContent = data.jenis;
            document.getElementById('peran-label').textContent = data.peran;
            document.getElementById('berlangsung-label').textContent = data.berlangsung;
            document.getElementById('sub-kategori').value = data.sub;

            modal.querySelectorAll('.sub-pilih').forEach(function (btn) {
                const aktif = btn.dataset.sub === data.sub;
                btn.classList.toggle('bg-brand', aktif);
                btn.classList.toggle('text-white', aktif);
                btn.classList.toggle('bg-cream', ! aktif);
                btn.classList.toggle('text-muted', ! aktif);
            });

            document.getElementById('panel-dosen').classList.toggle('hidden', kunci === 'organisasi');
        }

        function buka() {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function tutup() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        document.querySelectorAll('[data-buka-modal]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const kunci = btn.getAttribute('data-buka-modal');
                if (kunci) pilihKategori(kunci);
                buka();
            });
        });
        modal.querySelectorAll('[data-tutup-modal]').forEach(function (btn) {
            btn.addEventListener('click', tutup);
        });
        modal.addEventListener('click', function (e) {
            if (e.target === modal) tutup();
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && ! modal.classList.contains('hidden')) tutup();
        });

        modal.querySelectorAll('.kategori-radio').forEach(function (radio) {
            radio.addEventListener('change', function () { pilihKategori(radio.dataset.kategori); });
        });
        modal.querySelectorAll('.sub-pilih').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const grup = btn.closest('.sub-grup');
                document.getElementById('sub-kategori').value = btn.dataset.sub;
                grup.querySelectorAll('.sub-pilih').forEach(function (saudara) {
                    const aktif = saudara === btn;
                    saudara.classList.toggle('bg-brand', aktif);
                    saudara.classList.toggle('text-white', aktif);
                    saudara.classList.toggle('bg-cream', ! aktif);
                    saudara.classList.toggle('text-muted', ! aktif);
                });
            });
        });

        const mandiri = document.getElementById('mandiri');
        const dosen = document.getElementById('dosen_id');
        mandiri.addEventListener('change', function () {
            dosen.disabled = mandiri.checked;
            if (mandiri.checked) dosen.value = '';
        });

        const deskripsi = document.getElementById('deskripsi');
        deskripsi.addEventListener('input', function () {
            document.getElementById('hitung-deskripsi').textContent = deskripsi.value.length;
        });

        const file = document.getElementById('file-bukti');
        file.addEventListener('change', function () {
            const info = document.getElementById('nama-file');
            info.textContent = file.files.length ? 'Berkas dipilih: ' + file.files[0].name : '';
            info.classList.toggle('hidden', file.files.length === 0);
        });

        pilihKategori(modal.dataset.kategoriAwal || 'proyek');
        if (modal.dataset.subAwal) {
            const sub = modal.dataset.subAwal;
            document.getElementById('sub-kategori').value = sub;
            modal.querySelectorAll('.sub-pilih').forEach(function (btn) {
                const aktif = btn.dataset.sub === sub;
                btn.classList.toggle('bg-brand', aktif);
                btn.classList.toggle('text-white', aktif);
                btn.classList.toggle('bg-cream', ! aktif);
                btn.classList.toggle('text-muted', ! aktif);
            });
        }

        if (modal.dataset.bukaAwal === '1') buka();
    })();
</script>
