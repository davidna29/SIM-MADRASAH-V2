<x-layouts.page
    :title="'Pengaturan Sistem'"
    :roleLabel="$roleLabel"
    :breadcrumb="$breadcrumb"
    active-route="pengaturan.index">

    <div class="mx-auto max-w-4xl">
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Pengaturan Sistem</h1>
            <p class="mt-1.5 max-w-prose text-sm leading-relaxed text-ink-soft">
                Kelola identitas dan pengaturan lembaga madrasah. Perubahan berlaku di seluruh sistem.
            </p>
        </div>

        @if (session('status'))
            <div class="mt-6">
                <x-ui.alert variant="success" dismissible>{{ session('status') }}</x-ui.alert>
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-6">
                <x-ui.alert variant="danger" dismissible>
                    {{ $errors->first() }}
                </x-ui.alert>
            </div>
        @endif

        <form method="POST" action="{{ route('pengaturan.update') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
            @csrf
            @method('PUT')

            {{-- Data Utama --}}
            <x-ui.sheet title="Data Utama" subtitle="Identitas dasar madrasah" pinned ruled>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.field label="Nama Madrasah" :error="$errors->first('madrasah_name')" required>
                        <x-ui.input name="madrasah_name" :value="old('madrasah_name', $settings->get('madrasah_name', ''))" placeholder="MTs Al-Ikhlas Mulia" required />
                    </x-ui.field>

                    <x-ui.field label="NSM (Nomor Statistik Madrasah)" :error="$errors->first('madrasah_nsm')">
                        <x-ui.input name="madrasah_nsm" :value="old('madrasah_nsm', $settings->get('madrasah_nsm', ''))" placeholder="11111111" />
                    </x-ui.field>

                    <x-ui.field label="NPSN" :error="$errors->first('madrasah_npsn')">
                        <x-ui.input name="madrasah_npsn" :value="old('madrasah_npsn', $settings->get('madrasah_npsn', ''))" placeholder="12345678" />
                    </x-ui.field>

                    <x-ui.field label="Jenjang" :error="$errors->first('madrasah_jenjang')" required>
                        <x-ui.select name="madrasah_jenjang" :full="true"
                            :options="['RA' => 'RA (Raudhatul Athfal)', 'MI' => 'MI (Madrasah Ibtidaiyah)', 'MTs' => 'MTs (Madrasah Tsanawiyah)', 'MA' => 'MA (Madrasah Aliyah)']"
                            :selected="old('madrasah_jenjang', $settings->get('madrasah_jenjang', 'MTs'))" />
                    </x-ui.field>

                    <x-ui.field label="Status" :error="$errors->first('madrasah_status')" required>
                        <x-ui.select name="madrasah_status" :full="true"
                            :options="['negeri' => 'Negeri', 'swasta' => 'Swasta']"
                            :selected="old('madrasah_status', $settings->get('madrasah_status', 'swasta'))" />
                    </x-ui.field>

                    <x-ui.field label="Tahun Berdiri" :error="$errors->first('madrasah_tahun_berdiri')">
                        <x-ui.input name="madrasah_tahun_berdiri" :value="old('madrasah_tahun_berdiri', $settings->get('madrasah_tahun_berdiri', ''))" placeholder="2000" maxlength="4" />
                    </x-ui.field>
                </div>
            </x-ui.sheet>

            {{-- Alamat & Lokasi --}}
            <x-ui.sheet title="Alamat & Lokasi" subtitle="Alamat lengkap dan koordinat madrasah" pinned ruled>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <x-ui.field label="Jalan" :error="$errors->first('madrasah_jalan')">
                            <x-ui.input name="madrasah_jalan" :value="old('madrasah_jalan', $settings->get('madrasah_jalan', ''))" placeholder="Jl. Pendidikan No. 123" />
                        </x-ui.field>
                    </div>

                    <x-ui.field label="Desa / Kelurahan" :error="$errors->first('madrasah_desa')">
                        <x-ui.input name="madrasah_desa" :value="old('madrasah_desa', $settings->get('madrasah_desa', ''))" placeholder="Kel. Ilmu" />
                    </x-ui.field>

                    <x-ui.field label="Kecamatan" :error="$errors->first('madrasah_kecamatan')">
                        <x-ui.input name="madrasah_kecamatan" :value="old('madrasah_kecamatan', $settings->get('madrasah_kecamatan', ''))" placeholder="Kec. Semangat" />
                    </x-ui.field>

                    <x-ui.field label="Kabupaten / Kota" :error="$errors->first('madrasah_kabupaten')">
                        <x-ui.input name="madrasah_kabupaten" :value="old('madrasah_kabupaten', $settings->get('madrasah_kabupaten', ''))" placeholder="Kota Cerdas" />
                    </x-ui.field>

                    <x-ui.field label="Provinsi" :error="$errors->first('madrasah_provinsi')">
                        <x-ui.input name="madrasah_provinsi" :value="old('madrasah_provinsi', $settings->get('madrasah_provinsi', ''))" placeholder="Jawa Barat" />
                    </x-ui.field>

                    <x-ui.field label="Kode Pos" :error="$errors->first('madrasah_kode_pos')">
                        <x-ui.input name="madrasah_kode_pos" :value="old('madrasah_kode_pos', $settings->get('madrasah_kode_pos', ''))" placeholder="40123" maxlength="5" />
                    </x-ui.field>

                    <x-ui.field label="Latitude (Lintang)" :error="$errors->first('madrasah_latitude')">
                        <x-ui.input name="madrasah_latitude" :value="old('madrasah_latitude', $settings->get('madrasah_latitude', ''))" placeholder="-6.9175" />
                    </x-ui.field>

                    <x-ui.field label="Longitude (Bujur)" :error="$errors->first('madrasah_longitude')">
                        <x-ui.input name="madrasah_longitude" :value="old('madrasah_longitude', $settings->get('madrasah_longitude', ''))" placeholder="107.6191" />
                    </x-ui.field>
                </div>
            </x-ui.sheet>

            {{-- Kontak --}}
            <x-ui.sheet title="Kontak" subtitle="Nomor telepon, email, dan website" pinned ruled>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.field label="Nomor Telepon" :error="$errors->first('madrasah_phone')">
                        <x-ui.input name="madrasah_phone" :value="old('madrasah_phone', $settings->get('madrasah_phone', ''))" placeholder="(022) 1234567" />
                    </x-ui.field>

                    <x-ui.field label="Email" :error="$errors->first('madrasah_email')">
                        <x-ui.input name="madrasah_email" type="email" :value="old('madrasah_email', $settings->get('madrasah_email', ''))" placeholder="info@alikhlas.sch.id" />
                    </x-ui.field>

                    <div class="sm:col-span-2">
                        <x-ui.field label="Website" :error="$errors->first('madrasah_website')">
                            <x-ui.input name="madrasah_website" type="url" :value="old('madrasah_website', $settings->get('madrasah_website', ''))" placeholder="https://alikhlas.sch.id" />
                        </x-ui.field>
                    </div>
                </div>
            </x-ui.sheet>

            <x-ui.sheet title="Website Publik" subtitle="Pengantar, jam layanan, dan tautan resmi media sosial" pinned ruled>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <x-ui.field label="Kalimat pengantar" hint="Opsional. Gunakan informasi yang sudah dikonfirmasi." :error="$errors->first('madrasah_tagline')">
                            <x-ui.input name="madrasah_tagline" :value="old('madrasah_tagline', $settings->get('madrasah_tagline', ''))" maxlength="180" placeholder="Kalimat singkat tentang madrasah" />
                        </x-ui.field>
                    </div>
                    <x-ui.field label="WhatsApp" hint="Nomor resmi, format internasional." :error="$errors->first('madrasah_whatsapp')">
                        <x-ui.input name="madrasah_whatsapp" :value="old('madrasah_whatsapp', $settings->get('madrasah_whatsapp', ''))" placeholder="62812…" maxlength="20" />
                    </x-ui.field>
                    <x-ui.field label="Jam layanan" :error="$errors->first('madrasah_jam_layanan')">
                        <x-ui.input name="madrasah_jam_layanan" :value="old('madrasah_jam_layanan', $settings->get('madrasah_jam_layanan', ''))" placeholder="Senin–Jumat, 08.00–14.00 WIB" maxlength="100" />
                    </x-ui.field>
                    <x-ui.field label="Facebook resmi" :error="$errors->first('madrasah_facebook')">
                        <x-ui.input type="url" name="madrasah_facebook" :value="old('madrasah_facebook', $settings->get('madrasah_facebook', ''))" placeholder="https://facebook.com/…" />
                    </x-ui.field>
                    <x-ui.field label="Instagram resmi" :error="$errors->first('madrasah_instagram')">
                        <x-ui.input type="url" name="madrasah_instagram" :value="old('madrasah_instagram', $settings->get('madrasah_instagram', ''))" placeholder="https://instagram.com/…" />
                    </x-ui.field>
                    <x-ui.field label="YouTube resmi" :error="$errors->first('madrasah_youtube')">
                        <x-ui.input type="url" name="madrasah_youtube" :value="old('madrasah_youtube', $settings->get('madrasah_youtube', ''))" placeholder="https://youtube.com/@…" />
                    </x-ui.field>
                    <x-ui.field label="TikTok resmi" :error="$errors->first('madrasah_tiktok')">
                        <x-ui.input type="url" name="madrasah_tiktok" :value="old('madrasah_tiktok', $settings->get('madrasah_tiktok', ''))" placeholder="https://tiktok.com/@…" />
                    </x-ui.field>
                </div>
            </x-ui.sheet>

            {{-- Legalitas --}}
            <x-ui.sheet title="Legalitas" subtitle="SK pendirian dan izin operasional" pinned ruled>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <x-ui.field label="No. SK Pendirian" :error="$errors->first('madrasah_sk_pendirian')">
                        <x-ui.input name="madrasah_sk_pendirian" :value="old('madrasah_sk_pendirian', $settings->get('madrasah_sk_pendirian', ''))" placeholder="001/SK/2000" />
                    </x-ui.field>

                    <x-ui.field label="Tanggal SK Pendirian" :error="$errors->first('madrasah_tgl_sk_pendirian')">
                        <input type="date" name="madrasah_tgl_sk_pendirian"
                            value="{{ old('madrasah_tgl_sk_pendirian', $settings->get('madrasah_tgl_sk_pendirian', '')) }}"
                            class="w-full rounded-[var(--radius-control)] bg-sheet px-3.5 py-2.5 text-sm text-ink ring-1 ring-inset ring-rule-strong transition focus:outline-none focus:ring-2 focus:ring-primary">
                    </x-ui.field>

                    <div class="sm:col-span-2">
                        <x-ui.field label="SK Izin Operasional" :error="$errors->first('madrasah_sk_operasional')">
                            <x-ui.input name="madrasah_sk_operasional" :value="old('madrasah_sk_operasional', $settings->get('madrasah_sk_operasional', ''))" placeholder="002/SK/2000" />
                        </x-ui.field>
                    </div>

                    <x-ui.field label="Nama Yayasan / Badan Hukum" :error="$errors->first('madrasah_nama_yayasan')">
                        <x-ui.input name="madrasah_nama_yayasan" :value="old('madrasah_nama_yayasan', $settings->get('madrasah_nama_yayasan', ''))" placeholder="Yayasan Al-Ma'arif Nahdlatul Ulama Kalimantan Tengah" />
                    </x-ui.field>
                    <x-ui.field label="Nomor Akta Notaris" :error="$errors->first('madrasah_nomor_akta')">
                        <x-ui.input name="madrasah_nomor_akta" :value="old('madrasah_nomor_akta', $settings->get('madrasah_nomor_akta', ''))" placeholder="45" />
                    </x-ui.field>
                    <x-ui.field label="Tanggal Akta Notaris" :error="$errors->first('madrasah_tanggal_akta')">
                        <x-ui.input type="date" name="madrasah_tanggal_akta" :value="old('madrasah_tanggal_akta', $settings->get('madrasah_tanggal_akta', ''))" />
                    </x-ui.field>
                    <x-ui.field label="Nomor SK Kemenkumham" :error="$errors->first('madrasah_nomor_sk_kemenkumham')">
                        <x-ui.input name="madrasah_nomor_sk_kemenkumham" :value="old('madrasah_nomor_sk_kemenkumham', $settings->get('madrasah_nomor_sk_kemenkumham', ''))" placeholder="AHU-0035440.AH.01.04.Tahun 2016" />
                    </x-ui.field>
                    <x-ui.field label="Tanggal SK Kemenkumham" :error="$errors->first('madrasah_tanggal_sk_kemenkumham')">
                        <x-ui.input type="date" name="madrasah_tanggal_sk_kemenkumham" :value="old('madrasah_tanggal_sk_kemenkumham', $settings->get('madrasah_tanggal_sk_kemenkumham', ''))" />
                    </x-ui.field>
                    <x-ui.field label="Nomor Piagam NSM" :error="$errors->first('madrasah_nomor_nsm')">
                        <x-ui.input name="madrasah_nomor_nsm" :value="old('madrasah_nomor_nsm', $settings->get('madrasah_nomor_nsm', ''))" placeholder="179/Kw.15.2/2-e/PP.00.4/04/2018" />
                    </x-ui.field>
                    <x-ui.field label="Tanggal Piagam NSM" :error="$errors->first('madrasah_tanggal_nsm')">
                        <x-ui.input type="date" name="madrasah_tanggal_nsm" :value="old('madrasah_tanggal_nsm', $settings->get('madrasah_tanggal_nsm', ''))" />
                    </x-ui.field>
                    <x-ui.field label="Nomor Izin Operasional" :error="$errors->first('madrasah_nomor_ijop')">
                        <x-ui.input name="madrasah_nomor_ijop" :value="old('madrasah_nomor_ijop', $settings->get('madrasah_nomor_ijop', ''))" placeholder="398/Kw.15.2/2-e/PP.00.4/04/2018" />
                    </x-ui.field>
                    <x-ui.field label="Tanggal Izin Operasional" :error="$errors->first('madrasah_tanggal_ijop')">
                        <x-ui.input type="date" name="madrasah_tanggal_ijop" :value="old('madrasah_tanggal_ijop', $settings->get('madrasah_tanggal_ijop', ''))" />
                    </x-ui.field>
                    <x-ui.field label="Masa Berlaku Izin Operasional" :error="$errors->first('madrasah_masa_berlaku_ijop')">
                        <x-ui.input name="madrasah_masa_berlaku_ijop" :value="old('madrasah_masa_berlaku_ijop', $settings->get('madrasah_masa_berlaku_ijop', ''))" placeholder="Berlaku sejak 9 April 2018" />
                    </x-ui.field>
                    <x-ui.field label="Nomor Sertifikat Akreditasi" :error="$errors->first('madrasah_nomor_akreditasi')">
                        <x-ui.input name="madrasah_nomor_akreditasi" :value="old('madrasah_nomor_akreditasi', $settings->get('madrasah_nomor_akreditasi', ''))" placeholder="PA.00183/62/2024" />
                    </x-ui.field>
                    <x-ui.field label="Tanggal Akreditasi" :error="$errors->first('madrasah_tanggal_akreditasi')">
                        <x-ui.input type="date" name="madrasah_tanggal_akreditasi" :value="old('madrasah_tanggal_akreditasi', $settings->get('madrasah_tanggal_akreditasi', ''))" />
                    </x-ui.field>
                    <x-ui.field label="Berlaku Sampai" :error="$errors->first('madrasah_berlaku_akreditasi')">
                        <x-ui.input type="date" name="madrasah_berlaku_akreditasi" :value="old('madrasah_berlaku_akreditasi', $settings->get('madrasah_berlaku_akreditasi', ''))" />
                    </x-ui.field>
                </div>
            </x-ui.sheet>

            {{-- Akreditasi & Naungan --}}
            <x-ui.sheet title="Akreditasi & Naungan" subtitle="Status akreditasi dan lembaga naungan" pinned ruled>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    <x-ui.field label="Status Akreditasi" :error="$errors->first('madrasah_akreditasi')" required>
                        <x-ui.select name="madrasah_akreditasi" :full="true"
                            :options="['terakreditasi' => 'Terakreditasi', 'belum' => 'Belum Terakreditasi']"
                            :selected="old('madrasah_akreditasi', $settings->get('madrasah_akreditasi', 'belum'))" />
                    </x-ui.field>

                    <x-ui.field label="Nilai Akreditasi" :error="$errors->first('madrasah_nilai_akreditasi')">
                        <x-ui.select name="madrasah_nilai_akreditasi" :full="true"
                            :options="['' => '—', 'A' => 'A', 'B' => 'B', 'C' => 'C']"
                            :selected="old('madrasah_nilai_akreditasi', $settings->get('madrasah_nilai_akreditasi', ''))" />
                    </x-ui.field>

                    <x-ui.field label="Naungan" :error="$errors->first('madrasah_naungan')">
                        <x-ui.input name="madrasah_naungan" :value="old('madrasah_naungan', $settings->get('madrasah_naungan', ''))" placeholder="Kementerian Agama" />
                    </x-ui.field>
                </div>
            </x-ui.sheet>

            {{-- Dokumen Legalitas --}}
            <x-ui.sheet title="Dokumen Legalitas" subtitle="Unggah PDF akreditasi, SK pendirian, dan izin operasional" pinned ruled>
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                    @foreach ([
                        'madrasah_file_akreditasi' => ['slug' => 'akreditasi', 'label' => 'Sertifikat Akreditasi', 'hint' => 'Sertifikat BAN-PDM yang berlaku.'],
                        'madrasah_file_nsm' => ['slug' => 'nsm', 'label' => 'Piagam NSM', 'hint' => 'Piagam pendirian madrasah & NSM.'],
                        'madrasah_file_ijop' => ['slug' => 'ijop', 'label' => 'Surat Izin Operasional', 'hint' => 'Izin pendirian/operasional dari Kemenag.'],
                        'madrasah_file_sk_pendirian' => ['slug' => 'sk-pendirian', 'label' => 'SK Pendirian', 'hint' => 'Piagam/surat keputusan pendirian madrasah.'],
                        'madrasah_file_akta_kemenkumham' => ['slug' => 'akta-kemenkumham', 'label' => 'Akta Notaris & SK Kemenkumham', 'hint' => 'Dokumen badan hukum yayasan penyelenggara.'],
                    ] as $key => $document)
                        @php($existing = $settings->get($key))
                        <div class="space-y-2">
                            <x-ui.field :label="$document['label']" :hint="$document['hint']" :error="$errors->first($key)">
                                <input type="file" name="{{ $key }}" accept="application/pdf"
                                    class="w-full rounded-[var(--radius-control)] bg-sheet px-3.5 py-2.5 text-sm text-ink ring-1 ring-inset ring-rule-strong transition file:mr-3 file:rounded-md file:border-0 file:bg-primary-soft file:px-3 file:py-1 file:text-xs file:font-semibold file:text-primary-strong hover:ring-ink-faint/60 focus:outline-none focus:ring-2 focus:ring-primary">
                            </x-ui.field>
                            @if ($existing && \Illuminate\Support\Facades\Storage::disk('local')->exists($existing))
                                <a href="{{ route('legalitas.unduh', $document['slug']) }}" target="_blank" rel="noopener"
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-primary hover:underline">
                                    <x-svg-document-text class="size-3.5" aria-hidden="true" /> Lihat berkas saat ini
                                </a>
                            @else
                                <p class="text-xs text-ink-faint">Belum ada berkas.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
                <p class="mt-4 text-xs leading-relaxed text-ink-faint">Format PDF, maksimal 10 MB per berkas. Dokumen disimpan privat dan hanya dapat diunduh setelah login — dipakai juga untuk verifikasi Google Workspace for Education.</p>
            </x-ui.sheet>

            {{-- Foto Hero Beranda --}}
            <x-ui.sheet title="Foto Hero Beranda" subtitle="Foto kepala madrasah dan guru bersama pada sorotan beranda" pinned ruled>
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    @foreach ([
                        'beranda_hero_kamad' => ['label' => 'Foto Kepala Madrasah', 'hint' => 'Disarankan portrait. Caption: “Kepala Madrasah”.'],
                        'beranda_hero_group' => ['label' => 'Foto Guru Bersama', 'hint' => 'Disarankan landscape. Caption: “Guru & Tenaga Kependidikan”.'],
                    ] as $key => $hero)
                        @php($existing = $settings->get($key))
                        <div class="space-y-2">
                            <x-ui.field :label="$hero['label']" :hint="$hero['hint']" :error="$errors->first($key)">
                                <input type="file" name="{{ $key }}" accept="image/jpeg,image/png,image/webp"
                                    class="w-full rounded-[var(--radius-control)] bg-sheet px-3.5 py-2.5 text-sm text-ink ring-1 ring-inset ring-rule-strong transition file:mr-3 file:rounded-md file:border-0 file:bg-primary-soft file:px-3 file:py-1 file:text-xs file:font-semibold file:text-primary-strong hover:ring-ink-faint/60 focus:outline-none focus:ring-2 focus:ring-primary">
                            </x-ui.field>
                            @if ($existing && \Illuminate\Support\Facades\Storage::disk('public')->exists($existing))
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($existing) }}" alt="{{ $hero['label'] }}" class="h-40 w-full rounded-control bg-white object-contain ring-1 ring-inset ring-rule/60">
                            @else
                                <p class="text-xs text-ink-faint">Belum ada foto.</p>
                            @endif
                        </div>
                    @endforeach
                </div>
                <p class="mt-4 text-xs text-ink-faint">Slide album “Sorotan Madrasah” (Kelola Galeri) tampil setelah dua foto ini. Format JPG/PNG/WebP, maks 4 MB.</p>
            </x-ui.sheet>

            {{-- Video Beranda --}}
            <x-ui.sheet title="Video Beranda" subtitle="Video YouTube yang tampil di landing page" pinned ruled>
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-[1.2fr_0.8fr]">
                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                        <x-ui.field label="Mode video" :error="$errors->first('beranda_video_mode')">
                            <x-ui.select name="beranda_video_mode"
                                :options="['latest' => 'Video publik terbaru (otomatis)', 'manual' => 'Video pilihan (manual)']"
                                :selected="old('beranda_video_mode', $settings->get('beranda_video_mode', 'latest'))" />
                        </x-ui.field>
                        <x-ui.field label="URL YouTube" hint="Wajib untuk mode manual. Contoh: https://youtu.be/…" :error="$errors->first('beranda_video_url')">
                            <x-ui.input name="beranda_video_url" :value="old('beranda_video_url', $settings->get('beranda_video_url', ''))" placeholder="https://www.youtube.com/watch?v=…" />
                        </x-ui.field>
                        <x-ui.field label="Judul tampilan" hint="Kosongkan untuk memakai judul video/album." :error="$errors->first('beranda_video_title')">
                            <x-ui.input name="beranda_video_title" :value="old('beranda_video_title', $settings->get('beranda_video_title', ''))" placeholder="Profil Madrasah" />
                        </x-ui.field>
                        <x-ui.field label="Caption" :error="$errors->first('beranda_video_caption')">
                            <x-ui.input name="beranda_video_caption" :value="old('beranda_video_caption', $settings->get('beranda_video_caption', ''))" placeholder="Deskripsi singkat video" />
                        </x-ui.field>
                    </div>

                    <div class="rounded-sheet bg-paper-deep p-4 ring-1 ring-inset ring-rule/60">
                        <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-ink-faint">Pratinjau</p>
                        @if ($homeVideo)
                            <img src="{{ $homeVideo['thumbnail_url'] }}" alt="{{ $homeVideo['title'] }}"
                                class="mt-2 aspect-video w-full rounded-control object-cover"
                                onerror="this.onerror=null;this.src='{{ $homeVideo['thumbnail_fallback_url'] }}'">
                            <p class="mt-2 line-clamp-2 text-sm font-extrabold text-ink">{{ $homeVideo['title'] }}</p>
                            <p class="mt-1 text-xs text-ink-faint">Sumber: {{ $homeVideo['source'] === 'manual' ? 'manual' : 'video terbaru' }}@if($homeVideo['album']) · {{ $homeVideo['album'] }}@endif</p>
                        @else
                            <div class="mt-2 flex aspect-video items-center justify-center rounded-control bg-sheet text-center text-xs text-ink-faint ring-1 ring-inset ring-rule/60">
                                Belum ada video YouTube publik.
                            </div>
                        @endif
                        <p class="mt-3 text-xs leading-relaxed text-ink-faint">Video dimuat setelah pengunjung menekan tombol putar (click-to-play), memakai YouTube No-Cookie.</p>
                    </div>
                </div>
            </x-ui.sheet>

            {{-- Logo --}}
            <x-ui.sheet title="Logo Madrasah" subtitle="Logo tampil di sistem dan website publik" pinned ruled>
                <div class="flex flex-wrap items-start gap-6">
                    <div class="flex-1 min-w-[200px]">
                        <label for="madrasah_logo" class="block pb-1.5 text-xs font-bold text-ink">Upload Logo</label>
                        <input type="file" name="madrasah_logo" id="madrasah_logo" accept="image/png,image/jpeg"
                            class="w-full rounded-[var(--radius-control)] bg-sheet px-3.5 py-2.5 text-sm text-ink ring-1 ring-inset ring-rule-strong transition file:mr-3 file:rounded-[var(--radius-control)] file:border-0 file:bg-primary-soft file:px-3 file:py-1 file:text-xs file:font-semibold file:text-primary hover:file:bg-primary/20 focus:outline-none focus:ring-2 focus:ring-primary">
                        <p class="mt-1 text-xs text-ink-faint">Format: JPG/PNG, maks 2MB.</p>
                    </div>

                    @if ($logoUrl)
                        <div class="flex flex-col items-center gap-2">
                            <div class="size-24 overflow-hidden rounded-[var(--radius-control)] ring-1 ring-inset ring-rule-strong">
                                <img src="{{ $logoUrl }}" alt="Logo madrasah"
                                    class="size-full object-contain">
                            </div>
                            <span class="text-xs text-ink-faint">Logo saat ini</span>
                        </div>
                    @endif
                </div>
            </x-ui.sheet>

            {{-- Submit --}}
            <div class="flex justify-end gap-3">
                <x-ui.button type="submit" variant="primary" size="lg" icon="check-circle">Simpan Pengaturan</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.page>
