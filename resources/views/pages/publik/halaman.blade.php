<x-layouts.publik :title="$pageTitle" :description="$pageDescription">
    <div class="mx-auto max-w-4xl">
        <x-ui.breadcrumb :items="[['label' => 'Beranda', 'href' => route('publik.beranda')], ['label' => $pageTitle]]" />

        <header class="mt-8 border-b border-rule-strong/70 pb-7 sm:pb-9">
            <h1 class="text-3xl font-extrabold leading-tight tracking-tight text-ink sm:text-4xl">{{ $pageTitle }}</h1>
            @if ($page?->subtitle)
                <p class="mt-3 max-w-2xl text-base leading-relaxed text-ink-soft">{{ $page->subtitle }}</p>
            @elseif ($page?->summary)
                <p class="mt-3 max-w-2xl text-base leading-relaxed text-ink-soft">{{ $page->summary }}</p>
            @endif
        </header>

        @php
            $headmasterPhoto = $slug === 'sambutan' ? $page?->featured_image : null;
        @endphp

        @if ($headmasterPhoto)
            <div class="mt-8 grid gap-8 lg:grid-cols-[18rem_minmax(0,1fr)]">
                <figure class="relative self-start overflow-hidden rounded-sheet bg-white p-3 shadow-sheet ring-1 ring-inset ring-rule/60 dark:bg-[#f4eee1]" data-reveal>
                    <span class="pin-dot absolute left-1/2 top-2 size-2 -translate-x-1/2 bg-primary" aria-hidden="true"></span>
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($headmasterPhoto) }}"
                        alt="{{ $page->image_alt ?: $pageTitle }}"
                        class="w-full rounded-control object-cover" loading="lazy">
                    <figcaption class="px-2 pb-1 pt-4 text-center">
                        @if ($page->image_alt)
                            <span class="block text-sm font-extrabold text-ink">{{ $page->image_alt }}</span>
                        @endif
                        <span class="mt-1 block text-xs font-semibold uppercase tracking-[0.08em] text-ink-faint">Kepala Madrasah</span>
                    </figcaption>
                </figure>

                <div class="prose-madrasah max-w-[70ch] whitespace-pre-line text-[15px] leading-8 text-ink" data-reveal>{{ $page->body }}</div>
            </div>
        @else
            @if ($page?->featured_image)
                <figure class="mt-8 overflow-hidden rounded-sheet bg-paper-deep shadow-sheet ring-1 ring-inset ring-rule/60" data-reveal>
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($page->featured_image) }}" alt="{{ $page->image_alt ?: $pageTitle }}" class="max-h-[34rem] w-full object-cover" fetchpriority="high">
                    @if ($page->image_alt)
                        <figcaption class="px-4 py-3 text-xs text-ink-faint">{{ $page->image_alt }}</figcaption>
                    @endif
                </figure>
            @endif

            @if ($page?->body)
                <div class="prose-madrasah mt-8 max-w-[70ch] whitespace-pre-line text-[15px] leading-8 text-ink" data-reveal>{{ $page->body }}</div>
            @elseif ($slug === 'kebijakan-privasi')
                <div class="mt-8 space-y-5 rounded-sheet bg-sheet p-6 shadow-sheet ring-1 ring-inset ring-rule/60 sm:p-8" data-reveal>
                    <p class="text-sm leading-relaxed text-ink">Data yang dimasukkan pada formulir PPDB dan siswa pindahan digunakan untuk menerima pendaftaran, memeriksa kelengkapan, dan menghubungi orang tua/wali terkait proses penerimaan.</p>
                    <p class="text-sm leading-relaxed text-ink">Formulir dapat memuat data identitas, alamat, keluarga, kesehatan, serta tautan dokumen. Data tersebut bukan informasi publik dan tidak ditampilkan pada halaman website.</p>
                    <p class="text-sm leading-relaxed text-ink">Saat membagikan berkas, atur akses hanya untuk panitia atau akun resmi madrasah yang menangani pendaftaran; jangan gunakan setelan akses publik. Periode penyimpanan berkas perlu ditetapkan dan ditinjau oleh pihak madrasah.</p>
                    <p class="text-sm leading-relaxed text-ink">Untuk pertanyaan atau permintaan koreksi data pendaftaran, silakan hubungi madrasah melalui informasi pada halaman Kontak.</p>
                    <p class="border-t border-rule/70 pt-4 text-xs leading-relaxed text-ink-faint">Pemberitahuan ini perlu ditinjau oleh pengelola madrasah sebelum pendaftaran dibuka.</p>
                </div>
            @else
                <div class="mt-8 rounded-sheet bg-sheet p-7 shadow-sheet ring-1 ring-inset ring-rule/60 sm:p-10" data-reveal>
                    <p class="text-lg font-bold text-ink">Informasi sedang disiapkan.</p>
                    <p class="mt-2 max-w-prose text-sm leading-relaxed text-ink-soft">Tim madrasah sedang melengkapi halaman ini. Sementara itu, Anda dapat membaca berita terbaru atau menghubungi madrasah.</p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <x-ui.button variant="primary" :href="route('publik.berita.index')">Lihat berita</x-ui.button>
                        <x-ui.button variant="secondary" :href="route('publik.kontak')">Hubungi madrasah</x-ui.button>
                    </div>
                </div>
            @endif
        @endif

        @if ($slug === 'sejarah' && ($headmasters ?? collect())->isNotEmpty())
            @php
                $history = $headmasters ?? collect();
                $eras = [
                    'semua' => 'Semua era',
                    'yayasan_maarif' => 'Yayasan Ma’arif',
                    'kemenag' => 'Kementerian Agama',
                    'yayasan_almaarif' => 'Yayasan Al-Ma’arif',
                ];
            @endphp
            <section id="kepala-madrasah" class="mt-12 sm:mt-16" aria-labelledby="kepala-madrasah-heading"
                x-data="{ era: 'semua', active: null }" @keydown.escape.window="active = null">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-primary-strong">Periodesasi kepemimpinan</p>
                        <h2 id="kepala-madrasah-heading" class="mt-1 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Kepala Madrasah dari Masa ke Masa</h2>
                        <p class="mt-2 max-w-prose text-sm leading-relaxed text-ink-soft">
                            Jejak {{ $history->count() }} kepala madrasah dalam tiga era kepengurusan, dari Yayasan Pendidikan Ma’arif hingga Yayasan Al-Ma’arif NU Kalimantan Tengah.
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <div class="rounded-sheet bg-board px-4 py-3 text-center text-board-ink shadow-sheet">
                            <p class="font-mono text-xl font-extrabold tabular">{{ $history->count() }}</p>
                            <p class="mt-0.5 text-[10px] font-bold uppercase tracking-[0.08em] text-board-ink/65">Kepala</p>
                        </div>
                        <div class="rounded-sheet bg-sheet px-4 py-3 text-center shadow-sheet ring-1 ring-inset ring-rule/60">
                            <p class="font-mono text-xl font-extrabold tabular text-ink">3</p>
                            <p class="mt-0.5 text-[10px] font-bold uppercase tracking-[0.08em] text-ink-faint">Era</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap gap-1.5">
                    @foreach ($eras as $value => $label)
                        <button type="button" @click="era = '{{ $value }}'"
                            class="rounded-full px-3 py-1.5 text-xs font-bold transition"
                            :class="era === '{{ $value }}' ? 'bg-board text-board-ink' : 'bg-paper text-ink-soft ring-1 ring-inset ring-rule/60 hover:bg-paper-deep'">
                            {{ $label }}
                        </button>
                    @endforeach
                </div>

                <div class="relative mt-8">
                    <div class="absolute bottom-0 left-5 top-0 w-px bg-rule-strong/50 md:left-1/2" aria-hidden="true"></div>

                    <ol class="space-y-6">
                        @foreach ($history as $headmaster)
                            <li class="relative">
                                <div x-show="era === 'semua' || era === '{{ $headmaster->appointed_by }}'" x-cloak
                                    class="relative pl-14 md:grid md:grid-cols-2 md:gap-10 md:pl-0">
                                <span class="absolute left-2.5 top-6 z-10 flex size-5 items-center justify-center rounded-full border-2 border-paper bg-primary-strong shadow-sm md:left-1/2 md:-translate-x-1/2" aria-hidden="true"></span>

                                <div class="{{ $loop->even ? 'md:col-start-2 md:pl-10' : 'md:col-start-1 md:pr-10 md:text-right' }}">
                                    <article class="group rounded-sheet bg-sheet p-4 shadow-sheet ring-1 ring-inset ring-rule/60 transition hover:-translate-y-0.5 hover:shadow-sheet-raised sm:p-5">
                                        <div class="flex items-center gap-4 {{ $loop->even ? '' : 'md:flex-row-reverse' }}">
                                            <button type="button" @click="active = {{ $loop->index }}" class="relative shrink-0" aria-label="Lihat detail {{ $headmaster->name }}">
                                                @if ($headmaster->photoUrl())
                                                    <img src="{{ $headmaster->photoUrl() }}" alt="{{ $headmaster->name }}"
                                                        class="size-16 rounded-full object-cover ring-2 ring-sheet shadow-sm transition group-hover:scale-[1.03] sm:size-20" loading="lazy" decoding="async">
                                                @else
                                                    <span class="flex size-16 items-center justify-center rounded-full bg-primary-soft text-lg font-extrabold text-primary-strong sm:size-20">{{ $headmaster->initials() }}</span>
                                                @endif
                                                @if ($headmaster->is_current)
                                                    <span class="absolute -bottom-1 left-1/2 -translate-x-1/2 rounded-full bg-primary px-2 py-0.5 text-[9px] font-extrabold uppercase tracking-wide text-white">Kini</span>
                                                @endif
                                            </button>

                                            <div class="min-w-0 {{ $loop->even ? '' : 'md:text-right' }}">
                                                <p class="font-mono text-xs font-bold tabular text-primary-strong">{{ $headmaster->periodLabel() }}</p>
                                                <h3 class="mt-1 text-base font-extrabold leading-snug text-ink">{{ $headmaster->name }}</h3>
                                                <p class="mt-1 text-xs text-ink-soft">{{ $headmaster->appointedByLabel() }}</p>
                                                <div class="mt-2 flex flex-wrap gap-1 {{ $loop->even ? '' : 'md:justify-end' }}">
                                                    <x-ui.badge variant="info" :dot="false">{{ $headmaster->eraLabel() }}</x-ui.badge>
                                                    @if ($headmaster->is_current)
                                                        <x-ui.badge variant="success" :dot="false">Saat ini</x-ui.badge>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        @if ($headmaster->description)
                                            <p class="mt-3 line-clamp-2 text-xs leading-relaxed text-ink-soft {{ $loop->even ? '' : 'md:text-right' }}">{{ $headmaster->description }}</p>
                                        @endif

                                        <button type="button" @click="active = {{ $loop->index }}"
                                            class="mt-3 inline-flex items-center gap-1 text-xs font-bold text-primary-strong hover:underline {{ $loop->even ? '' : 'md:float-right' }}">
                                            Lihat detail <x-svg-arrow-right class="size-3.5" aria-hidden="true" />
                                        </button>
                                    </article>
                                </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div x-show="active !== null" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-board-deep/70 p-4 backdrop-blur-sm" @click.self="active = null" role="dialog" aria-modal="true" aria-label="Detail kepala madrasah">
                    <div class="relative max-h-[90vh] w-full max-w-lg overflow-y-auto rounded-sheet bg-sheet p-5 shadow-sheet-raised ring-1 ring-rule/60 sm:p-7">
                        <button type="button" @click="active = null" class="absolute right-3 top-3 flex size-8 items-center justify-center rounded-full bg-paper text-ink-soft hover:bg-paper-deep" aria-label="Tutup detail">
                            <x-svg-x-mark class="size-4" aria-hidden="true" />
                        </button>

                        @foreach ($history as $headmaster)
                            <div x-show="active === {{ $loop->index }}" x-cloak>
                                <div class="flex items-center gap-4 pr-8">
                                    @if ($headmaster->photoUrl())
                                        <img src="{{ $headmaster->photoUrl() }}" alt="{{ $headmaster->name }}" class="size-24 rounded-full object-cover ring-2 ring-sheet shadow-sheet">
                                    @else
                                        <span class="flex size-24 items-center justify-center rounded-full bg-primary-soft text-2xl font-extrabold text-primary-strong">{{ $headmaster->initials() }}</span>
                                    @endif
                                    <div>
                                        <p class="font-mono text-xs font-bold text-primary-strong">{{ $headmaster->periodLabel() }}</p>
                                        <h3 class="mt-1 text-xl font-extrabold leading-tight text-ink">{{ $headmaster->name }}</h3>
                                        <p class="mt-1 text-sm text-ink-soft">{{ $headmaster->appointedByLabel() }}</p>
                                    </div>
                                </div>
                                <div class="mt-4 flex flex-wrap gap-2">
                                    <x-ui.badge variant="info" :dot="false">{{ $headmaster->eraLabel() }}</x-ui.badge>
                                    @if ($headmaster->is_current)<x-ui.badge variant="success" :dot="false">Kepala Madrasah saat ini</x-ui.badge>@endif
                                </div>
                                <p class="mt-4 text-sm leading-relaxed text-ink-soft">
                                    {{ $headmaster->description ?: 'Memimpin madrasah pada periode '.$headmaster->periodLabel().' dalam era '.$headmaster->eraLabel().'.' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>

                @php
                    $headmasterSchema = [
                        '@context' => 'https://schema.org',
                        '@type' => 'ItemList',
                        'name' => 'Kepala Madrasah dari Masa ke Masa',
                        'numberOfItems' => $history->count(),
                        'itemListElement' => $history->values()->map(fn ($headmaster, $index) => [
                            '@type' => 'ListItem',
                            'position' => $index + 1,
                            'item' => [
                                '@type' => 'Person',
                                'name' => $headmaster->name,
                                'jobTitle' => 'Kepala Madrasah',
                                'description' => $headmaster->periodLabel().' · '.$headmaster->eraLabel(),
                            ],
                        ])->all(),
                    ];
                @endphp
                <script type="application/ld+json">{!! json_encode($headmasterSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
            </section>
        @endif

        @if ($slug === 'profil' && ! empty($legalDocuments))
            <section class="mt-10" aria-labelledby="legalitas-heading">
                @php
                    $nsmValue = data_get(collect($legalMetadata)->firstWhere('label', 'NSM'), 'value', '');
                    $npsnValue = data_get(collect($legalMetadata)->firstWhere('label', 'NPSN'), 'value', '');
                @endphp
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <h2 id="legalitas-heading" class="text-xl font-extrabold tracking-tight text-ink">Identitas & Dokumen Legalitas</h2>
                        <p class="mt-1 max-w-prose text-sm leading-relaxed text-ink-soft">
                            Data resmi madrasah dan dokumen yang tersedia untuk verifikasi institusional.
                        </p>
                    </div>
                    <x-ui.badge variant="info" :dot="false">Untuk verifikasi</x-ui.badge>
                </div>

                <div class="mt-5 grid gap-5 lg:grid-cols-[1.15fr_0.85fr]">
                    <x-ui.sheet :padding="false">
                        <dl class="divide-y divide-rule/60">
                            @foreach ($legalMetadata as $row)
                                <div class="grid gap-1 px-5 py-3 sm:grid-cols-[10rem_minmax(0,1fr)] sm:gap-4">
                                    <dt class="text-[11px] font-bold uppercase tracking-[0.08em] text-ink-faint">{{ $row['label'] }}</dt>
                                    <dd class="text-sm font-semibold leading-relaxed text-ink">{{ $row['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>
                    </x-ui.sheet>

                    <div class="rounded-sheet bg-board p-5 text-board-ink shadow-sheet">
                        <p class="text-xs font-bold uppercase tracking-[0.08em] text-board-ink/70">Institutional verification</p>
                        <p class="mt-3 text-sm leading-relaxed text-board-ink/90">
                            Madrasah Ibtidaiyah Nahdlatul 'Ulama Palangka Raya is a government-recognized, accredited private Islamic elementary school
                            (NSM {{ $nsmValue }}, NPSN {{ $npsnValue }}).
                        </p>
                        <p class="mt-3 text-sm leading-relaxed text-board-ink/80">
                            Official legal documents are available to signed-in verifiers. For access or verification requests,
                            contact us at the official email below.
                        </p>
                        @if ($legalEmail)
                            <a href="mailto:{{ $legalEmail }}" class="mt-4 inline-flex items-center gap-2 rounded-control bg-board-ink px-4 py-2.5 text-sm font-bold text-board transition hover:bg-white">
                                <x-svg-envelope class="size-4" aria-hidden="true" /> {{ $legalEmail }}
                            </a>
                        @endif
                        @guest
                            <p class="mt-4 text-xs leading-relaxed text-board-ink/65">Punya akun? Masuk terlebih dahulu untuk mengunduh dokumen.</p>
                        @endguest
                    </div>
                </div>

                <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3" data-reveal-group="up">
                    @foreach ($legalDocuments as $document)
                        <div class="flex flex-col rounded-sheet bg-sheet p-5 shadow-sheet ring-1 ring-inset ring-rule/60">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex size-9 items-center justify-center rounded-control bg-primary-soft text-primary-strong">
                                    <x-svg-document-text class="size-5" aria-hidden="true" />
                                </div>
                                @if ($document['available'])
                                    <x-ui.badge variant="success" :dot="false">Tersedia</x-ui.badge>
                                @else
                                    <x-ui.badge variant="warning" :dot="false">Menyusul</x-ui.badge>
                                @endif
                            </div>
                            <h3 class="mt-3 text-sm font-bold text-ink">{{ $document['label'] }}</h3>
                            <p class="mt-1 text-xs leading-relaxed text-ink-soft">{{ $document['description'] }}</p>
                            @if ($document['meta'])
                                <p class="mt-2 text-xs font-semibold leading-relaxed text-ink-faint">{{ $document['meta'] }}</p>
                            @endif

                            <div class="mt-4 pt-1">
                                @if ($document['available'])
                                    <x-ui.button variant="secondary" size="sm" icon="lock-closed" :href="$document['url']">
                                        {{ auth()->check() ? 'Unduh PDF' : 'Masuk untuk mengunduh' }}
                                    </x-ui.button>
                                @else
                                    <span class="text-xs text-ink-faint">Berkas belum diunggah.</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <p class="mt-4 text-xs leading-relaxed text-ink-faint">
                    Dokumen disimpan secara privat dan hanya dapat diunduh oleh pengguna yang sudah masuk.
                    Verifikator dapat menghubungi {{ $legalEmail ?: 'tata usaha madrasah' }} untuk bantuan akses.
                </p>
            </section>
        @endif
    </div>
</x-layouts.publik>
