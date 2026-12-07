<x-layouts.publik
    :title="'Prestasi Madrasah'"
    :description="'Arsip prestasi siswa, guru, kelompok, dan lembaga MIS NU Palangka Raya dari tahun 1980 hingga sekarang — keagamaan, akademik, seni, olahraga, dan kepramukaan.'">
    <div class="mx-auto max-w-6xl">
        <x-ui.breadcrumb :items="[['label' => 'Beranda', 'href' => route('publik.beranda')], ['label' => 'Profil', 'href' => route('publik.profil')], ['label' => 'Prestasi']]" />

        <header class="mt-8 border-b border-rule-strong/70 pb-8" data-hero-enter>
            <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-primary-strong">Jejak langkah</p>
            <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">Prestasi Madrasah</h1>
            <p class="mt-2 max-w-prose text-sm leading-relaxed text-ink-soft">
                Arsip prestasi siswa, guru, kelompok, dan lembaga dari {{ $stats['years'][1] ?: '—' }} hingga kini — dari MTQ dan tahfidz, olimpiade, seni, olahraga, hingga kepramukaan.
            </p>

            <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4" data-reveal-group="up">
                <div class="rounded-sheet bg-board px-4 py-4 text-board-ink shadow-sheet">
                    <p class="font-mono text-2xl font-extrabold tabular">{{ $stats['total'] }}</p>
                    <p class="mt-1 text-[11px] font-bold uppercase tracking-[0.08em] text-board-ink/65">Prestasi tercatat</p>
                </div>
                <div class="rounded-sheet bg-sheet px-4 py-4 shadow-sheet ring-1 ring-inset ring-rule/60">
                    <p class="font-mono text-2xl font-extrabold tabular text-ink">{{ $stats['years'][0] ?: '—' }}–{{ $stats['years'][1] ?: '—' }}</p>
                    <p class="mt-1 text-[11px] font-bold uppercase tracking-[0.08em] text-ink-faint">Rentang tahun</p>
                </div>
                <div class="rounded-sheet bg-sheet px-4 py-4 shadow-sheet ring-1 ring-inset ring-rule/60">
                    <p class="font-mono text-2xl font-extrabold tabular text-ink">{{ $stats['nasional'] }}</p>
                    <p class="mt-1 text-[11px] font-bold uppercase tracking-[0.08em] text-ink-faint">Nasional/internasional</p>
                </div>
                <div class="rounded-sheet bg-sheet px-4 py-4 shadow-sheet ring-1 ring-inset ring-rule/60">
                    <p class="font-mono text-2xl font-extrabold tabular text-ink">{{ $stats['medali'] }}</p>
                    <p class="mt-1 text-[11px] font-bold uppercase tracking-[0.08em] text-ink-faint">Medali</p>
                </div>
            </div>
        </header>

        @if (! $hasFilter && $featured->isNotEmpty())
            <section class="mt-10" aria-labelledby="prestasi-sorotan-heading" data-reveal>
                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <h2 id="prestasi-sorotan-heading" class="text-xl font-extrabold tracking-tight text-ink">Prestasi Sorotan</h2>
                        <p class="mt-1 text-sm text-ink-soft">Pencapaian terbaru tingkat nasional dan provinsi.</p>
                    </div>
                    <x-ui.badge variant="info" :dot="false">Terbaru</x-ui.badge>
                </div>

                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3" data-reveal-group="up">
                    @foreach ($featured as $item)
                        <article class="relative overflow-hidden rounded-sheet bg-sheet p-5 shadow-sheet ring-1 ring-inset ring-rule/60">
                            <span class="pin-dot absolute right-4 top-4 size-2 bg-primary" aria-hidden="true"></span>
                            <p class="text-[11px] font-bold uppercase tracking-[0.08em] text-primary-strong">{{ $item->year }} · {{ $item->categoryLabel() }}</p>
                            <h3 class="mt-2 line-clamp-2 text-sm font-extrabold leading-snug text-ink">{{ $item->activity }}</h3>
                            <p class="mt-1 line-clamp-1 text-xs text-ink-soft">{{ $item->participantLabel() }}</p>
                            <div class="mt-3 flex flex-wrap items-center gap-2">
                                @if ($item->rank)<x-ui.badge :variant="$item->badgeVariant()" :dot="false">{{ $item->rank }}</x-ui.badge>@endif
                                <span class="text-[11px] font-semibold text-ink-faint">{{ $item->levelLabel() }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="mt-10" aria-labelledby="daftar-prestasi-heading">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 id="daftar-prestasi-heading" class="text-xl font-extrabold tracking-tight text-ink">Daftar Prestasi</h2>
                    <p class="mt-1 text-sm text-ink-soft">{{ $achievements->count() }} prestasi ditampilkan, terbaru di atas.</p>
                </div>
            </div>

            <form method="GET" action="{{ route('publik.prestasi') }}" class="mt-4 rounded-sheet bg-sheet p-4 shadow-sheet ring-1 ring-inset ring-rule/60">
                <div class="flex flex-wrap items-end gap-3">
                    <div>
                        <label for="tahun" class="block pb-1.5 text-xs font-bold text-ink">Tahun</label>
                        <select id="tahun" name="tahun" class="w-32 rounded-[var(--radius-control)] bg-sheet px-3 py-2 text-sm text-ink ring-1 ring-inset ring-rule-strong focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">Semua</option>
                            @foreach ($years as $year)
                                <option value="{{ $year }}" @selected((string) request('tahun') === (string) $year)>{{ $year }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="peserta" class="block pb-1.5 text-xs font-bold text-ink">Peserta</label>
                        <select id="peserta" name="peserta" class="w-40 rounded-[var(--radius-control)] bg-sheet px-3 py-2 text-sm text-ink ring-1 ring-inset ring-rule-strong focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">Semua</option>
                            @foreach ($participantTypes as $value => $label)
                                <option value="{{ $value }}" @selected(request('peserta') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="tingkat" class="block pb-1.5 text-xs font-bold text-ink">Tingkat</label>
                        <select id="tingkat" name="tingkat" class="w-44 rounded-[var(--radius-control)] bg-sheet px-3 py-2 text-sm text-ink ring-1 ring-inset ring-rule-strong focus:outline-none focus:ring-2 focus:ring-primary">
                            <option value="">Semua</option>
                            @foreach ($levels as $value => $label)
                                <option value="{{ $value }}" @selected(request('tingkat') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="min-w-48 flex-1">
                        <label for="q" class="block pb-1.5 text-xs font-bold text-ink">Cari</label>
                        <input id="q" name="q" value="{{ request('q') }}" placeholder="Kegiatan, nama, penyelenggara"
                            class="w-full rounded-[var(--radius-control)] bg-sheet px-3.5 py-2.5 text-sm text-ink ring-1 ring-inset ring-rule-strong placeholder:text-ink-faint focus:outline-none focus:ring-2 focus:ring-primary">
                    </div>
                    <x-ui.button type="submit" variant="primary">Terapkan</x-ui.button>
                    @if ($hasFilter)
                        <x-ui.button variant="ghost" :href="route('publik.prestasi')">Hapus filter</x-ui.button>
                    @endif
                </div>

                <div class="mt-4 flex flex-wrap gap-1.5 border-t border-rule/60 pt-3">
                    <a href="{{ route('publik.prestasi', request()->except('kategori', 'page')) }}"
                        class="rounded-full px-3 py-1.5 text-xs font-bold transition {{ request('kategori') ? 'bg-paper text-ink-soft ring-1 ring-inset ring-rule/60 hover:bg-paper-deep' : 'bg-board text-board-ink' }}">
                        Semua ({{ $stats['total'] }})
                    </a>
                    @foreach ($categories as $value => $label)
                        @if (($categoryCounts[$value] ?? 0) > 0)
                            <a href="{{ route('publik.prestasi', ['kategori' => $value] + request()->except('kategori', 'page')) }}"
                                class="rounded-full px-3 py-1.5 text-xs font-bold transition {{ request('kategori') === $value ? 'bg-board text-board-ink' : 'bg-paper text-ink-soft ring-1 ring-inset ring-rule/60 hover:bg-paper-deep' }}">
                                {{ $label }} ({{ $categoryCounts[$value] }})
                            </a>
                        @endif
                    @endforeach
                </div>
            </form>

            @if ($grouped->isEmpty())
                <div class="mt-6 rounded-sheet bg-sheet p-7 text-center shadow-sheet ring-1 ring-inset ring-rule/60">
                    <p class="font-bold text-ink">Tidak ada prestasi yang cocok.</p>
                    <p class="mt-1 text-sm text-ink-soft">Coba ubah filter atau kata kunci pencarian.</p>
                </div>
            @else
                <div class="mt-6 space-y-8">
                    @foreach ($grouped as $year => $items)
                        <section aria-labelledby="tahun-{{ $year }}">
                            <div class="flex items-center gap-3">
                                <h3 id="tahun-{{ $year }}" class="font-mono text-lg font-extrabold tabular text-primary-strong">{{ $year }}</h3>
                                <span class="h-px flex-1 bg-rule-strong/60" aria-hidden="true"></span>
                                <span class="text-xs font-semibold text-ink-faint">{{ $items->count() }} prestasi</span>
                            </div>
                            <ul class="mt-2 divide-y divide-rule/60 border-b border-rule/60">
                                @foreach ($items as $item)
                                    <li class="grid gap-2 py-4 sm:grid-cols-[minmax(0,1.4fr)_minmax(0,1fr)_auto] sm:items-center sm:gap-4">
                                        <div class="min-w-0">
                                            <p class="text-sm font-extrabold leading-snug text-ink">{{ $item->activity }}</p>
                                            <p class="mt-0.5 text-xs text-ink-soft">
                                                {{ $item->participantLabel() }}
                                                @if ($item->class_name) · Kelas {{ $item->class_name }} @endif
                                            </p>
                                        </div>
                                        <div class="text-xs text-ink-faint">
                                            <p class="font-semibold text-ink-soft">{{ $item->levelLabel() }}</p>
                                            @if ($item->organizer)<p class="mt-0.5 line-clamp-1">{{ $item->organizer }}</p>@endif
                                        </div>
                                        <div class="flex flex-wrap items-center gap-2 sm:justify-end">
                                            @if ($item->rank)<x-ui.badge :variant="$item->badgeVariant()" :dot="false">{{ $item->rank }}</x-ui.badge>@endif
                                            <span class="text-[10px] font-bold uppercase tracking-[0.08em] text-ink-faint">{{ $item->categoryLabel() }}</span>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </section>
                    @endforeach
                </div>
            @endif
        </section>

        @php
            $prestasiSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'CollectionPage',
                'name' => 'Prestasi Madrasah',
                'description' => 'Arsip prestasi MIS NU Palangka Raya.',
                'mainEntity' => [
                    '@type' => 'ItemList',
                    'numberOfItems' => $achievements->count(),
                    'itemListElement' => $achievements->take(50)->values()->map(fn ($item, $index) => [
                        '@type' => 'ListItem',
                        'position' => $index + 1,
                        'item' => [
                            '@type' => 'Award',
                            'name' => $item->activity,
                            'description' => trim($item->participantLabel().' · '.$item->levelLabel().' · '.($item->rank ?: '')),
                        ],
                    ])->all(),
                ],
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($prestasiSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    </div>
</x-layouts.publik>
