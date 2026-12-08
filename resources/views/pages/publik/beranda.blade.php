<x-layouts.publik
    :title="$homePage?->title && $homePage->title !== 'Beranda' ? $homePage->title : ($siteSettings->get('madrasah_name') ?: 'Madrasah')"
    :description="$homePage?->meta_description ?: $homePage?->summary ?: $siteSettings->get('madrasah_tagline')"
    :image="$homePage?->featured_image ? url(\Illuminate\Support\Facades\Storage::disk('public')->url($homePage->featured_image)) : null">
    @php
        $schoolName = $siteSettings->get('madrasah_name') ?: 'Madrasah';
        $heroTitle = $homePage?->title && $homePage->title !== 'Beranda' ? $homePage->title : $schoolName;
        $heroText = $homePage?->subtitle ?: $siteSettings->get('madrasah_tagline') ?: 'Berita, agenda, dan informasi resmi madrasah untuk keluarga dan masyarakat.';
    @endphp

    <section class="relative overflow-hidden rounded-sheet bg-board text-board-ink shadow-sheet-raised">
        <div class="grid min-h-[420px] grid-cols-1 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="flex flex-col justify-center px-5 py-7 sm:px-10 sm:py-14 lg:px-14" data-hero-enter>
                <h1 class="max-w-3xl text-[1.75rem] font-extrabold leading-[1.1] tracking-tight text-white sm:text-5xl sm:leading-[1.06] lg:text-6xl">{{ $heroTitle }}</h1>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-board-ink/85 sm:mt-5 sm:text-lg">{{ $heroText }}</p>
                @if ($homePage?->body)
                    <p class="mt-3 hidden max-w-2xl whitespace-pre-line text-sm leading-relaxed text-board-ink/75 sm:block">{{ \Illuminate\Support\Str::limit($homePage->body, 260) }}</p>
                @endif
                <div class="mt-6 flex flex-wrap items-center gap-2 sm:mt-8 sm:gap-3">
                    <x-ui.button variant="primary" size="md" class="sm:h-12 sm:px-5" icon="academic-cap" :href="route('ppdb.form')">
                        {{ $ppdbOpen ? 'Daftar PPDB' : 'Informasi PPDB' }}
                    </x-ui.button>
                    <x-ui.button variant="secondary" size="md" class="sm:h-12 sm:px-5" icon="newspaper" :href="route('publik.berita.index')">Baca berita</x-ui.button>
                </div>
                <div class="mt-4 flex flex-wrap gap-x-4 gap-y-1 text-xs font-semibold text-board-ink/80 sm:mt-7 sm:gap-x-5 sm:gap-y-2 sm:text-sm">
                    <span class="hidden items-center gap-2 sm:inline-flex"><span class="pin-dot size-2 bg-success"></span>Berita dan agenda madrasah</span>
                    <a href="{{ route('publik.kontak') }}" class="underline decoration-board-ink/40 underline-offset-4 hover:text-white">Hubungi madrasah</a>
                </div>
            </div>

            <div class="relative min-h-[18rem] overflow-hidden bg-board-deep/50 sm:min-h-[26rem] lg:min-h-full"
                x-data="heroSlider({{ $heroSlides->count() }})"
                @mouseenter="pause()" @mouseleave="resume()"
                @focusin="pause()" @focusout="resume()"
                @keydown.left="prev()" @keydown.right="next()"
                tabindex="0" role="region" aria-roledescription="carousel" aria-label="Sorotan madrasah">

                @if ($heroSlides->isNotEmpty())
                    <div class="pointer-events-none absolute inset-0">
                        @foreach ($heroSlides as $index => $slide)
                            <div x-show="active === {{ $index }}" x-cloak
                                x-transition:enter="transition ease-[cubic-bezier(0.16,1,0.3,1)] duration-700 motion-reduce:transition-none"
                                x-transition:enter-start="opacity-0 translate-y-2 scale-[1.03] motion-reduce:opacity-100 motion-reduce:translate-y-0 motion-reduce:scale-100"
                                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                                x-transition:leave="transition ease-in duration-500 motion-reduce:transition-none"
                                x-transition:leave-start="opacity-100 translate-y-0 scale-100"
                                x-transition:leave-end="opacity-0 scale-[0.99]"
                                class="absolute inset-0 flex items-center justify-center px-4 py-5 sm:px-8 sm:py-16"
                                role="group" aria-roledescription="slide"
                                aria-label="Slide {{ $index + 1 }} dari {{ $heroSlides->count() }}">

                                @if (in_array($slide['variant'], ['kamad', 'group'], true))
                                    <figure class="flex max-h-full w-full flex-col overflow-hidden rounded-sheet bg-white p-2.5 shadow-sheet-raised ring-1 ring-white/25 dark:bg-[#f4eee1] dark:ring-white/10 {{ $slide['variant'] === 'group' ? 'max-w-2xl' : 'max-w-xs' }}">
                                        <img src="{{ $slide['url'] }}" alt="{{ $slide['alt'] }}"
                                            class="w-full rounded-control object-contain {{ $slide['variant'] === 'group' ? 'max-h-[9rem] sm:max-h-[13rem]' : 'max-h-[12rem] sm:max-h-[22rem]' }}"
                                            @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif decoding="async">
                                        <figcaption class="px-2 pb-1 pt-3 text-center text-sm font-extrabold tracking-tight text-ink">{{ $slide['caption'] }}</figcaption>
                                    </figure>
                                @else
                                    <img src="{{ $slide['url'] }}" alt="{{ $slide['alt'] }}"
                                        :class="active === {{ $index }} ? 'hero-drift' : ''"
                                        class="max-h-[14rem] max-w-full rounded-sheet object-contain shadow-sheet-raised sm:max-h-[26rem] lg:max-h-[30rem]"
                                        loading="lazy" decoding="async">
                                    @if ($slide['caption'])
                                        <p class="absolute inset-x-0 bottom-14 bg-gradient-to-t from-board-deep/85 to-transparent px-6 pb-4 pt-14 text-center text-sm font-bold text-white">{{ $slide['caption'] }}</p>
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </div>

                        <div class="absolute inset-x-0 bottom-0 z-20 flex items-center justify-between gap-3 bg-gradient-to-t from-board-deep/90 via-board-deep/35 to-transparent px-4 pb-4 pt-10 sm:pt-12">
                        <span class="font-mono text-xs font-semibold text-board-ink/80"><span x-text="active + 1">1</span> / {{ $heroSlides->count() }}</span>

                        <div class="flex max-w-[55%] flex-wrap items-center justify-center gap-1.5">
                            @foreach ($heroSlides as $index => $slide)
                                <button type="button" @click="go({{ $index }})"
                                    class="size-1.5 rounded-full transition dark:size-2"
                                    :class="active === {{ $index }} ? 'bg-white dark:bg-board-ink' : 'bg-white/35 hover:bg-white/60 dark:bg-white/50 dark:hover:bg-white/70'"
                                    aria-label="Tampilkan slide {{ $index + 1 }}"></button>
                            @endforeach
                        </div>

                        <div class="flex items-center gap-1.5">
                            <button type="button" @click="prev()" class="flex size-8 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-inset ring-white/20 transition hover:bg-white/20 dark:size-10 dark:bg-white/15 dark:hover:bg-white/25" aria-label="Slide sebelumnya">
                                <x-svg-arrow-right class="size-4 rotate-180" aria-hidden="true" />
                            </button>
                            <button type="button" @click="next()" class="flex size-8 items-center justify-center rounded-full bg-white/10 text-white ring-1 ring-inset ring-white/20 transition hover:bg-white/20 dark:size-10 dark:bg-white/15 dark:hover:bg-white/25" aria-label="Slide berikutnya">
                                <x-svg-arrow-right class="size-4" aria-hidden="true" />
                            </button>
                        </div>
                    </div>

                @elseif ($homePage?->featured_image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($homePage->featured_image) }}"
                        alt="{{ $homePage->image_alt ?: $schoolName }}" class="absolute inset-0 size-full object-cover" fetchpriority="high">
                    <div class="absolute inset-0 bg-gradient-to-t from-board-deep/55 via-transparent to-transparent" aria-hidden="true"></div>
                @elseif ($agenda->isNotEmpty())
                    <div class="paper-grain flex h-full min-h-64 items-center justify-center p-6 sm:p-10">
                        <article class="w-full max-w-md rotate-1 rounded-sheet bg-sheet p-6 text-ink shadow-sheet-raised ring-1 ring-inset ring-rule/60 sm:p-8">
                            <div class="flex items-center justify-between gap-4 border-b border-rule/70 pb-4">
                                <span class="text-sm font-extrabold tracking-tight">Agenda terdekat</span>
                                <x-ui.badge variant="info">{{ $agenda->first()->jenis === 'pengumuman' ? 'Pengumuman' : 'Agenda' }}</x-ui.badge>
                            </div>
                            <p class="mt-5 text-2xl font-extrabold leading-tight tracking-tight sm:text-3xl">{{ $agenda->first()->title }}</p>
                            <p class="mt-3 text-sm font-semibold text-ink-soft">
                                {{ $agenda->first()->tanggal?->isoFormat('dddd, D MMMM YYYY') ?: 'Tanggal menyusul' }}
                                @if ($agenda->first()->waktu) · {{ $agenda->first()->waktu->format('H:i') }} WIB @endif
                            </p>
                            @if ($agenda->first()->lokasi)
                                <p class="mt-1 text-sm text-ink-faint">{{ $agenda->first()->lokasi }}</p>
                            @endif
                            <a href="{{ route('publik.agenda.index') }}" class="mt-6 inline-flex items-center gap-2 text-sm font-bold text-primary-strong hover:underline">
                                Lihat semua agenda <x-svg-arrow-right class="size-4" aria-hidden="true" />
                            </a>
                        </article>
                    </div>
                @else
                    <div class="board-face flex h-full min-h-64 items-center justify-center p-8 text-center lg:min-h-full">
                        <div class="max-w-xs rounded-sheet bg-board-deep/45 px-6 py-8 ring-1 ring-inset ring-board-ink/15">
                            <x-svg-academic-cap class="mx-auto size-12 text-board-ink/85" aria-hidden="true" />
                            <p class="mt-4 text-lg font-extrabold text-white">{{ $schoolName }}</p>
                            <p class="mt-2 text-sm leading-relaxed text-board-ink/75">Ruang informasi madrasah dan kegiatan belajar.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    @if ($homeVideo)
        <section class="mt-12 sm:mt-16" aria-labelledby="video-heading" data-reveal>
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-primary-strong">Sorotan video</p>
                    <h2 id="video-heading" class="mt-1 text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Video Madrasah</h2>
                    <p class="mt-2 max-w-prose text-sm leading-relaxed text-ink-soft">Tontonan singkat tentang kegiatan dan wajah madrasah.</p>
                </div>
                <x-ui.button variant="outline" iconRight="arrow-right" :href="route('publik.video')">Semua video</x-ui.button>
            </div>

            <div class="mt-5 overflow-hidden rounded-sheet bg-board text-board-ink shadow-sheet-raised" x-data="{ playing: false }">
                <div class="grid lg:grid-cols-[1.35fr_1fr]">
                    <div class="relative aspect-video bg-board-deep">
                        <button type="button" x-show="!playing" @click="playing = true"
                            class="group absolute inset-0 flex items-center justify-center overflow-hidden focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-board-ink"
                            aria-label="Putar video: {{ $homeVideo['title'] }}">
                            <img src="{{ $homeVideo['thumbnail_url'] }}" alt="{{ $homeVideo['title'] }}"
                                class="absolute inset-0 size-full object-cover opacity-85 transition duration-500 group-hover:scale-[1.02] group-hover:opacity-100"
                                loading="lazy" decoding="async"
                                onerror="this.onerror=null;this.src='{{ $homeVideo['thumbnail_fallback_url'] }}'">
                            <span class="relative flex size-16 items-center justify-center rounded-full bg-white/95 text-primary-strong shadow-sheet-raised transition group-hover:scale-105">
                                <x-svg-play-circle class="size-9" aria-hidden="true" />
                            </span>
                        </button>

                        <template x-if="playing">
                            <iframe :src="'{{ $homeVideo['embed_url'] }}?autoplay=1&rel=0'"
                                title="{{ $homeVideo['title'] }}" class="absolute inset-0 size-full"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture; web-share"
                                allowfullscreen></iframe>
                        </template>
                    </div>

                    <div class="flex flex-col justify-between gap-6 p-6 sm:p-8">
                        <div>
                            <x-ui.badge variant="info" :dot="false">Video sorotan</x-ui.badge>
                            <h3 class="mt-3 text-xl font-extrabold leading-tight text-white sm:text-2xl">{{ $homeVideo['title'] }}</h3>
                            @if ($homeVideo['caption'])
                                <p class="mt-2 text-sm leading-relaxed text-board-ink/80">{{ $homeVideo['caption'] }}</p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 text-sm font-bold">
                            <a href="{{ $homeVideo['watch_url'] }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-board-ink hover:text-white hover:underline">
                                Buka di YouTube <x-svg-arrow-up-right class="size-4" aria-hidden="true" />
                            </a>
                            @if ($homeVideo['album'])
                                <span class="text-xs font-semibold text-board-ink/60">{{ $homeVideo['album'] }}</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        @php
            $videoSchema = array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'VideoObject',
                'name' => $homeVideo['title'],
                'description' => $homeVideo['caption'] ?: $homeVideo['title'],
                'thumbnailUrl' => [$homeVideo['thumbnail_url'], $homeVideo['thumbnail_fallback_url']],
                'uploadDate' => $homeVideo['upload_date'],
                'embedUrl' => $homeVideo['embed_url'],
                'contentUrl' => $homeVideo['watch_url'],
                'publisher' => ['@type' => 'Organization', 'name' => $siteSettings->get('madrasah_name')],
            ]);
        @endphp
        <script type="application/ld+json">{!! json_encode($videoSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @endif

    @if ($articles->isNotEmpty())
        <section class="mt-16 sm:mt-20" aria-labelledby="berita-heading">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 id="berita-heading" class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Kabar dari Madrasah</h2>
                    <p class="mt-2 max-w-prose text-sm leading-relaxed text-ink-soft">Informasi dan cerita terbaru yang telah dipublikasikan.</p>
                </div>
                <x-ui.button variant="outline" iconRight="arrow-right" :href="route('publik.berita.index')">Semua berita</x-ui.button>
            </div>

            <div class="mt-7 grid grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4" data-reveal-group="up">
                @foreach ($articles as $article)
                    <a href="{{ route('publik.berita.show', $article) }}" data-news-card
                        class="group flex items-center gap-3 rounded-sheet bg-sheet p-3 shadow-sheet ring-1 ring-inset ring-rule/60 hover:-translate-y-0.5 hover:shadow-sheet-raised">
                        <div class="relative h-20 w-24 shrink-0 overflow-hidden rounded-control bg-paper-deep sm:h-24 sm:w-28">
                            @if ($article->featured_image)
                                <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image) }}" alt="{{ $article->title }}"
                                    class="size-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy" decoding="async">
                            @else
                                <div class="board-face flex size-full items-center justify-center text-board-ink/80">
                                    <x-svg-newspaper class="size-6" aria-hidden="true" />
                                </div>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            @if ($article->category)
                                <p class="text-[11px] font-bold text-primary-strong">{{ $article->category }}</p>
                            @endif
                            <h3 class="mt-0.5 line-clamp-2 text-sm font-extrabold leading-snug text-ink transition-colors group-hover:text-primary-strong">{{ $article->title }}</h3>
                            <time class="mt-1 block font-mono text-[11px] text-ink-faint" datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->isoFormat('D MMM YYYY') }}</time>
                        </div>
                        <x-svg-arrow-up-right class="size-4 shrink-0 text-ink-faint transition group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-primary" aria-hidden="true" />
                    </a>
                @endforeach
            </div>
        </section>
    @else
        <section class="mt-16 rounded-sheet bg-sheet p-7 shadow-sheet ring-1 ring-inset ring-rule/60 sm:mt-20 sm:p-10">
            <h2 class="text-2xl font-extrabold tracking-tight text-ink">Kabar Madrasah</h2>
            <p class="mt-2 text-sm leading-relaxed text-ink-soft">Belum ada berita yang dipublikasikan. Informasi akan ditambahkan oleh tim madrasah.</p>
        </section>
    @endif

    @if ($agenda->isNotEmpty())
        <section class="mt-16 sm:mt-20" aria-labelledby="agenda-heading">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 id="agenda-heading" class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Agenda Mendatang</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">Jadwal dan pengumuman yang sedang berlaku.</p>
                </div>
                <a href="{{ route('publik.agenda.index') }}" class="inline-flex min-h-11 items-center gap-2 text-sm font-bold text-primary-strong hover:underline">Lihat agenda <x-svg-arrow-right class="size-4" aria-hidden="true" /></a>
            </div>
            <div class="mt-6 divide-y divide-rule-strong/70 border-y border-rule-strong/70" data-reveal-group="left">
                @foreach ($agenda as $item)
                    <article class="grid grid-cols-[4.5rem_1fr] items-start gap-4 py-5 hover:bg-paper-deep/40 sm:grid-cols-[5.5rem_1fr_auto] sm:items-center sm:gap-6">
                        <div class="rounded-control bg-primary-soft px-2 py-3 text-center text-primary-strong">
                            <span class="block font-mono text-2xl font-extrabold tabular">{{ $item->tanggal?->format('d') ?: '—' }}</span>
                            <span class="mt-1 block text-xs font-bold uppercase">{{ $item->tanggal?->isoFormat('MMM') ?: 'Info' }}</span>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <x-ui.badge :variant="$item->jenis === 'agenda' ? 'info' : 'warning'">{{ $item->jenis === 'agenda' ? 'Agenda' : 'Pengumuman' }}</x-ui.badge>
                                @if ($item->waktu)<span class="text-xs font-semibold text-ink-faint">{{ $item->waktu->format('H:i') }} WIB</span>@endif
                            </div>
                            <h3 class="mt-2 text-base font-bold leading-snug text-ink">{{ $item->title }}</h3>
                            @if ($item->isi)<p class="mt-1 line-clamp-2 text-sm leading-relaxed text-ink-soft">{{ $item->isi }}</p>@endif
                        </div>
                        @if ($item->lokasi)
                            <p class="col-start-2 inline-flex items-center gap-1.5 text-xs font-semibold text-ink-faint sm:col-start-auto"><x-svg-map-pin class="size-4" aria-hidden="true" />{{ $item->lokasi }}</p>
                        @endif
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    @if ($photos->isNotEmpty())
        <section class="mt-16 sm:mt-20" aria-labelledby="galeri-heading">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 id="galeri-heading" class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Potret Kegiatan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-soft">Dokumentasi yang dibagikan melalui galeri madrasah.</p>
                </div>
                <x-ui.button variant="secondary" icon="photo" :href="route('publik.galeri.index')">Buka galeri</x-ui.button>
            </div>
            <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4" data-reveal-group="photo">
                @foreach ($photos as $photo)
                    <a href="{{ route('publik.galeri.show', $photo->album) }}" data-photo-print
                        class="group block rounded-sheet bg-white p-2 shadow-sheet ring-1 ring-inset ring-rule/60 hover:-translate-y-1 hover:shadow-sheet-raised dark:bg-[#f4eee1]">
                        <div class="aspect-[4/5] overflow-hidden rounded-control bg-paper-deep">
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photo->file_path) }}" alt="{{ $photo->caption ?: $photo->album->title }}"
                                class="size-full object-cover transition duration-500 group-hover:scale-[1.03]" loading="lazy" decoding="async">
                        </div>
                        <div class="px-1 pb-1 pt-2">
                            <p class="line-clamp-1 text-xs font-extrabold leading-snug text-ink">{{ $photo->caption ?: $photo->album->title }}</p>
                            @if ($photo->caption && $photo->caption !== $photo->album->title)
                                <p class="mt-0.5 line-clamp-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-ink-faint">{{ $photo->album->title }}</p>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <section class="mt-16 overflow-hidden rounded-sheet bg-paper-deep sm:mt-20">
        <div class="grid gap-8 px-6 py-8 sm:px-10 sm:py-10 lg:grid-cols-[1fr_auto] lg:items-center lg:px-14">
            <div>
                <h2 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Informasi penerimaan peserta didik</h2>
                <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-soft">Lihat jadwal, persyaratan, dan informasi pendaftaran PPDB maupun siswa pindahan.</p>
            </div>
            <div class="flex flex-wrap gap-3">
                <x-ui.button variant="primary" icon="academic-cap" :href="route('ppdb.form')">{{ $ppdbOpen ? 'Daftar PPDB' : 'Informasi PPDB' }}</x-ui.button>
                <x-ui.button variant="secondary" icon="arrow-right-start-on-rectangle" :href="route('pindahan.form')">{{ $mutasiOpen ? 'Daftar Pindahan' : 'Info Pindahan' }}</x-ui.button>
            </div>
        </div>
    </section>
</x-layouts.publik>
