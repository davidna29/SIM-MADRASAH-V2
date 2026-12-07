<x-layouts.publik
    :title="'Kehidupan Madrasah'"
    :description="'Kurikulum Berbasis Cinta, program unggulan, pembiasaan 6T/9K, ekstrakurikuler, tata tertib, sarana, beasiswa, dan kemitraan MIS NU Palangka Raya.'">
    <div class="mx-auto max-w-6xl">
        <x-ui.breadcrumb :items="[['label' => 'Beranda', 'href' => route('publik.beranda')], ['label' => 'Profil', 'href' => route('publik.profil')], ['label' => 'Kehidupan Madrasah']]" />

        <header class="mt-8 border-b border-rule-strong/70 pb-8" data-hero-enter>
            <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-primary-strong">Bukan sekadar belajar</p>
            <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Kehidupan Madrasah</h1>
            <p class="mt-2 max-w-prose text-sm leading-relaxed text-ink-soft">
                Cara kami menumbuhkan iman, ilmu, dan akhlak — dari kurikulum, pembiasaan harian, ekstrakurikuler, hingga tata tertib dan kemitraan dengan keluarga.
            </p>
            <div class="mt-5 flex flex-wrap gap-1.5">
                @foreach ([
                    ['#kurikulum', 'Kurikulum'],
                    ['#program', 'Program'],
                    ['#pembiasaan', 'Pembiasaan'],
                    ['#ekstrakurikuler', 'Ekstrakurikuler'],
                    ['#tata-tertib', 'Tata Tertib'],
                    ['#sarana', 'Sarana'],
                    ['#beasiswa', 'Beasiswa'],
                    ['#kemitraan', 'Kemitraan'],
                ] as [$href, $label])
                    <a href="{{ $href }}" class="rounded-full bg-paper px-3 py-1.5 text-xs font-bold text-ink-soft ring-1 ring-inset ring-rule/60 transition hover:bg-paper-deep hover:text-ink">{{ $label }}</a>
                @endforeach
            </div>
        </header>

        <section id="kurikulum" class="mt-10 scroll-mt-24" aria-labelledby="kurikulum-heading" data-reveal>
            <h2 id="kurikulum-heading" class="text-2xl font-extrabold tracking-tight text-ink">Kurikulum Berbasis Cinta</h2>
            <p class="mt-2 max-w-prose text-sm leading-relaxed text-ink-soft">
                Kurikulum Merdeka yang dipadukan dengan Kurikulum Berbasis Cinta: pembelajaran aktif, kontekstual, dan berpusat pada murid, dengan nilai Aswaja sebagai fondasi.
            </p>
            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-4" data-reveal-group="up">
                @foreach ([
                    ['Cinta Agama', 'Iman, ibadah, dan akhlak dibiasakan setiap hari — bukan hanya dihafal.'],
                    ['Cinta Ilmu', 'Literasi, numerasi, dan rasa ingin tahu ditumbuhkan lewat pertanyaan dan proyek.'],
                    ['Cinta Sesama', 'Empati, gotong royong, dan adab kepada guru, teman, serta orang tua.'],
                    ['Cinta Lingkungan & Tanah Air', 'Kebersihan, kepedulian, dan kebanggaan sebagai anak Indonesia.'],
                ] as [$title, $text])
                    <article class="rounded-sheet bg-sheet p-5 shadow-sheet ring-1 ring-inset ring-rule/60">
                        <h3 class="text-sm font-extrabold text-ink">{{ $title }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-ink-soft">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="program" class="mt-12 scroll-mt-24" aria-labelledby="program-heading" data-reveal>
            <h2 id="program-heading" class="text-2xl font-extrabold tracking-tight text-ink">Program Unggulan</h2>
            <div class="mt-5 grid gap-3 sm:grid-cols-2 lg:grid-cols-3" data-reveal-group="up">
                @foreach ([
                    ['Tahfidz Al-Qur’an', 'Hafalan juz 30 dengan pembinaan bertahap dan munaqasah kelas VI.'],
                    ['Praktek Pengamalan Ibadah (PPI)', 'Wudu, salat, doa, dan ibadah harian dinilai dan dibimbing.'],
                    ['English Morning', 'Pembiasaan bahasa Inggris ringan di pagi hari.'],
                    ['Aswaja & Ke-NU-an', 'Tawassuth, tawazun, tasamuh, dan i’tidal dalam kehidupan sehari-hari.'],
                    ['Literasi & Numerasi', 'Membaca, menulis, bercerita, dan berhitung dalam konteks nyata.'],
                    ['Kecakapan Digital', 'Penggunaan teknologi yang bijak, aman, dan bertanggung jawab.'],
                ] as [$title, $text])
                    <article class="rounded-sheet bg-sheet p-5 shadow-sheet ring-1 ring-inset ring-rule/60">
                        <h3 class="text-sm font-extrabold text-ink">{{ $title }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-ink-soft">{{ $text }}</p>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="pembiasaan" class="mt-12 scroll-mt-24" aria-labelledby="pembiasaan-heading" data-reveal>
            <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                <div>
                    <h2 id="pembiasaan-heading" class="text-2xl font-extrabold tracking-tight text-ink">Pembiasaan & Budaya Madrasah</h2>
                    <p class="mt-2 max-w-prose text-sm leading-relaxed text-ink-soft">
                        Pembiasaan berulang membentuk karakter. Setiap hari siswa dibimbing untuk tertib, bersih, dan mencintai ibadah.
                    </p>
                    <ul class="mt-4 space-y-2 text-sm leading-relaxed text-ink-soft">
                        <li>Salat Dhuha dan Zuhur berjamaah sesuai jadwal.</li>
                        <li>Istighasah, salawat, dan pembacaan Aqidatul Awam.</li>
                        <li>Upacara bendera, senam pagi, dan kegiatan PHBI/PHBN.</li>
                        <li>Piket kebersihan dan pemeliharaan 9K.</li>
                    </ul>
                </div>
                <div class="rounded-sheet bg-board p-5 text-board-ink shadow-sheet sm:p-6">
                    <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-board-ink/65">Budaya kerja & belajar</p>
                    <div class="mt-3 grid grid-cols-2 gap-2">
                        @foreach (['Tertib Waktu', 'Tertib Administrasi', 'Tertib Belajar', 'Tertib Mengajar', 'Tertib Lingkungan', 'Tertib Beribadah'] as $item)
                            <span class="rounded-control bg-board-soft/40 px-3 py-2 text-xs font-bold text-board-ink ring-1 ring-inset ring-board-ink/10">{{ $item }}</span>
                        @endforeach
                    </div>
                    <p class="mt-4 text-xs leading-relaxed text-board-ink/70">Dikenal sebagai <strong class="text-white">6T</strong>, dilengkapi budaya <strong class="text-white">9K</strong>: keamanan, kebersihan, ketertiban, keindahan, kekeluargaan, kerindangan, kesehatan, keterbukaan, dan keteladanan.</p>
                </div>
            </div>
        </section>

        <section id="ekstrakurikuler" class="mt-12 scroll-mt-24" aria-labelledby="ekskul-heading" data-reveal>
            <h2 id="ekskul-heading" class="text-2xl font-extrabold tracking-tight text-ink">Ekstrakurikuler</h2>
            <p class="mt-2 text-sm text-ink-soft">Minimal satu kegiatan dipilih setiap siswa, maksimal dua.</p>
            <div class="mt-4 flex flex-wrap gap-2">
                @foreach (['Tahfidz Al-Qur’an', 'Tilawah', 'Pramuka', 'LKBB', 'Seni Habsy', 'Seni Tari', 'Sains IPAS', 'Sains Matematika', 'Pencak Silat'] as $item)
                    <span class="rounded-full bg-primary-soft px-3 py-1.5 text-xs font-bold text-primary-strong">{{ $item }}</span>
                @endforeach
            </div>
        </section>

        <section id="tata-tertib" class="mt-12 scroll-mt-24" aria-labelledby="tata-tertib-heading" data-reveal>
            <h2 id="tata-tertib-heading" class="text-2xl font-extrabold tracking-tight text-ink">Tata Tertib Ringkas</h2>
            <div class="mt-5 grid gap-4 md:grid-cols-2">
                <article class="rounded-sheet bg-sheet p-5 shadow-sheet ring-1 ring-inset ring-rule/60">
                    <h3 class="text-sm font-extrabold text-ink">Kehadiran</h3>
                    <ul class="mt-3 space-y-1.5 text-xs leading-relaxed text-ink-soft">
                        <li>Hadir paling lambat pukul <strong>06.30 WIB</strong>; petugas piket pukul 06.15 WIB.</li>
                        <li>Terlambat menunggu di pos satpam; masuk setelah upacara/senam selesai.</li>
                        <li>Izin sakit/keperluan harus dikabarkan kepada wali kelas/guru piket.</li>
                        <li>Tidak hadir tanpa kabar 16 hari dalam satu semester menjadi pertimbangan kenaikan kelas.</li>
                    </ul>
                </article>
                <article class="rounded-sheet bg-sheet p-5 shadow-sheet ring-1 ring-inset ring-rule/60">
                    <h3 class="text-sm font-extrabold text-ink">Seragam</h3>
                    <ul class="mt-3 space-y-1.5 text-xs leading-relaxed text-ink-soft">
                        <li>Senin: putih–hijau, topi/dasi (putra), jilbab/topi (putri).</li>
                        <li>Selasa: putih–hijau. Rabu–Kamis: batik–hijau, jilbab putih (putri).</li>
                        <li>Jumat: pakaian olahraga. Sabtu: pakaian pramuka.</li>
                        <li>Sepatu hitam, kaos kaki putih (Sabtu: kaos kaki hitam).</li>
                    </ul>
                </article>
                <article class="rounded-sheet bg-sheet p-5 shadow-sheet ring-1 ring-inset ring-rule/60">
                    <h3 class="text-sm font-extrabold text-ink">Etika & larangan</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-soft">Menjunjung adab, jujur, menghormati guru dan orang tua, menjaga nama baik madrasah, serta memelihara 9K.</p>
                    <p class="mt-2 text-xs leading-relaxed text-ink-soft">Dilarang membawa senjata/benda berbahaya, rokok, minuman keras, obat terlarang, mainan, HP, kendaraan bermotor, atau barang yang tidak berkaitan dengan belajar; mencoret fasilitas; berkelahi; mencuri; dan melanggar norma.</p>
                </article>
                <article class="rounded-sheet bg-sheet p-5 shadow-sheet ring-1 ring-inset ring-rule/60">
                    <h3 class="text-sm font-extrabold text-ink">Sanksi mendidik</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-soft">Sanksi diberikan bijaksana sesuai usia, kelas, kesehatan, dan bobot pelanggaran: peringatan lisan/tertulis, tugas mendidik, hingga pengembalian kepada orang tua. Sanksi bukan sekadar hukuman, tetapi kesempatan memperbaiki diri.</p>
                </article>
            </div>
        </section>

        <section id="sarana" class="mt-12 scroll-mt-24" aria-labelledby="sarana-heading" data-reveal>
            <h2 id="sarana-heading" class="text-2xl font-extrabold tracking-tight text-ink">Sarana & Prasarana</h2>
            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                @foreach ([
                    ['5.000 m²', 'Luas tanah'],
                    ['1.025 m²', 'Luas bangunan'],
                    ['22', 'Ruang'],
                    ['41', 'Item inventaris'],
                ] as [$value, $label])
                    <div class="rounded-sheet bg-sheet px-4 py-4 shadow-sheet ring-1 ring-inset ring-rule/60">
                        <p class="font-mono text-xl font-extrabold tabular text-ink">{{ $value }}</p>
                        <p class="mt-1 text-[10px] font-bold uppercase tracking-[0.08em] text-ink-faint">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
            <x-ui.button variant="secondary" class="mt-4" :href="route('publik.sarpras')">Lihat sarana & prasarana</x-ui.button>
        </section>

        <section id="beasiswa" class="mt-12 scroll-mt-24" aria-labelledby="beasiswa-heading" data-reveal>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <h2 id="beasiswa-heading" class="text-2xl font-extrabold tracking-tight text-ink">Beasiswa & Pembiayaan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                        Pembiayaan madrasah bersumber dari Bantuan Operasional Sekolah (BOS), iuran komite, hibah/donasi, dan kerja sama. Dukungan diberikan bagi siswa berprestasi dan keluarga yang membutuhkan sesuai kebijakan madrasah.
                    </p>
                    <p class="mt-2 text-xs leading-relaxed text-ink-faint">Untuk informasi beasiswa dan keringanan, silakan hubungi tata usaha madrasah.</p>
                </div>
                <div class="rounded-sheet bg-paper-deep p-5 ring-1 ring-inset ring-rule/60">
                    <h3 class="text-sm font-extrabold text-ink">Transparansi</h3>
                    <p class="mt-2 text-xs leading-relaxed text-ink-soft">Pengelolaan BOS dan iuran komite dilaporkan melalui mekanisme madrasah dan yayasan. Orang tua dapat menyampaikan pertanyaan melalui komite atau tata usaha.</p>
                </div>
            </div>
        </section>

        <section id="kemitraan" class="mt-12 scroll-mt-24" aria-labelledby="kemitraan-heading" data-reveal>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <h2 id="kemitraan-heading" class="text-2xl font-extrabold tracking-tight text-ink">Komite & Kemitraan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">
                        Madrasah tumbuh bersama keluarga. Komite madrasah, wali murid, Yayasan Al-Ma’arif NU Kalimantan Tengah, dan Kementerian Agama Kota Palangka Raya bekerja bersama mendukung pembelajaran.
                    </p>
                </div>
                <div class="rounded-sheet bg-sheet p-5 shadow-sheet ring-1 ring-inset ring-rule/60">
                    <h3 class="text-sm font-extrabold text-ink">Alumni</h3>
                    <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                        @foreach ([['95', '2024'], ['93', '2023'], ['79', '2022']] as [$count, $year])
                            <div class="rounded-control bg-paper px-2 py-3">
                                <p class="font-mono text-lg font-extrabold tabular text-ink">{{ $count }}</p>
                                <p class="text-[10px] font-bold uppercase tracking-wide text-ink-faint">{{ $year }}</p>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-3 text-xs leading-relaxed text-ink-soft">Alumni tersebar di sekolah lanjutan dan pesantren. Data lengkap hanya tersedia untuk keperluan internal madrasah.</p>
                </div>
            </div>
        </section>

        <section class="mt-12 rounded-sheet bg-board p-6 text-board-ink shadow-sheet sm:p-8" data-reveal>
            <div class="flex flex-wrap items-center justify-between gap-5">
                <div>
                    <h2 class="text-xl font-extrabold tracking-tight text-white">Ingin melihat langsung?</h2>
                    <p class="mt-1 text-sm text-board-ink/75">Silakan berkunjung atau hubungi madrasah untuk informasi PPDB dan layanan.</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    <x-ui.button variant="secondary" :href="route('publik.kontak')">Hubungi madrasah</x-ui.button>
                    <x-ui.button variant="primary" :href="route('ppdb.form')">Informasi PPDB</x-ui.button>
                </div>
            </div>
        </section>
    </div>
</x-layouts.publik>
