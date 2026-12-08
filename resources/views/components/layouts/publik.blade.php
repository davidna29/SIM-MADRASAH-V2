@props(['title' => null, 'description' => null, 'image' => null, 'canonical' => null])

@php
    $schoolName = $siteSettings->get('madrasah_name') ?: config('app.name', 'Madrasah');
    $siteMarkUrl = file_exists(public_path('storage/settings/favicon.png'))
        ? asset('storage/settings/favicon.png')
        : $siteLogoUrl;
    $shareImage = $image;
    if (! $shareImage) {
        $heroGroup = $siteSettings->get('beranda_hero_group');
        $shareImage = $heroGroup && \Illuminate\Support\Facades\Storage::disk('public')->exists($heroGroup)
            ? \Illuminate\Support\Facades\Storage::disk('public')->url($heroGroup)
            : $siteLogoUrl;
    }
    $canonicalUrl = $canonical ?? url()->current();
    $pageNumber = request()->integer('page');
    if (! $canonical && $pageNumber > 1) {
        $canonicalUrl .= '?page='.$pageNumber;
    }
    $address = collect([
        $siteSettings->get('madrasah_jalan'),
        $siteSettings->get('madrasah_desa'),
        $siteSettings->get('madrasah_kecamatan'),
        $siteSettings->get('madrasah_kabupaten'),
        $siteSettings->get('madrasah_provinsi'),
    ])->filter()->implode(', ');
@endphp

<x-layouts.root
    :title="$title"
    :description="$description"
    :image="$shareImage"
    :site-name="$schoolName"
    :canonical="$canonicalUrl">
    <x-slot:head>
        <x-seo.school />
    </x-slot:head>
    <div class="flex min-h-screen flex-col bg-paper" x-data="{ mobileOpen: false }">
        <a href="#konten" class="sr-only z-50 rounded-control bg-sheet px-4 py-3 font-semibold text-ink focus:not-sr-only focus:fixed focus:left-4 focus:top-4">
            Lewati ke konten
        </a>

        <header class="board-face sticky top-0 z-30 text-board-ink shadow-sheet">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-3 sm:px-6 lg:px-8">
                <a href="{{ route('publik.beranda') }}" class="flex min-w-0 items-center gap-3 rounded-control focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-board-ink">
                    @if ($siteMarkUrl)
                        <img src="{{ $siteMarkUrl }}" alt="Logo {{ $schoolName }}" class="size-11 shrink-0 rounded-control bg-white object-contain p-1.5">
                    @else
                        <span class="flex size-11 shrink-0 items-center justify-center rounded-control bg-board-ink text-board">
                            <x-svg-academic-cap class="size-6" aria-hidden="true" />
                        </span>
                    @endif
                    <span class="min-w-0">
                        <span class="block truncate text-sm font-extrabold tracking-tight sm:text-base">{{ $schoolName }}</span>
                        <span class="hidden truncate text-[11px] text-board-ink/75 sm:block">{{ $siteSettings->get('madrasah_jenjang') ?: 'Madrasah' }} · Informasi resmi</span>
                    </span>
                </a>

                <nav aria-label="Navigasi utama" class="hidden items-center gap-1 lg:flex">
                    <a href="{{ route('publik.beranda') }}" @class(['rounded-control px-3 py-2 text-sm font-semibold transition hover:bg-board-soft/50 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-board-ink', 'bg-board-soft/60 text-white' => request()->routeIs('publik.beranda'), 'text-board-ink/85' => ! request()->routeIs('publik.beranda')])>Beranda</a>
                    <details class="group relative">
                        <summary class="flex cursor-pointer list-none items-center gap-1 rounded-control px-3 py-2 text-sm font-semibold text-board-ink/85 transition hover:bg-board-soft/50 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-board-ink">
                            Profil <x-svg-chevron-down class="size-4 transition group-open:rotate-180" aria-hidden="true" />
                        </summary>
                        <div class="absolute left-0 top-full z-40 mt-2 w-64 rounded-sheet bg-sheet p-2 text-ink shadow-sheet-raised ring-1 ring-rule/70">
                            <a href="{{ route('publik.profil') }}" class="block rounded-control px-3 py-2 text-sm font-semibold hover:bg-paper">Profil Madrasah</a>
                            <a href="{{ route('publik.sambutan') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Sambutan Kepala Madrasah</a>
                            <a href="{{ route('publik.sejarah') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Sejarah</a>
                            <a href="{{ route('publik.visi-misi') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Visi & Misi</a>
                            <a href="{{ route('publik.kehidupan') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Kehidupan Madrasah</a>
                            <a href="{{ route('publik.struktur') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Struktur Organisasi</a>
                            <a href="{{ route('publik.guru') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Guru & Tenaga Kependidikan</a>
                            <a href="{{ route('publik.prestasi') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Prestasi</a>
                            <a href="{{ route('publik.sarpras') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Sarana & Prasarana</a>
                        </div>
                    </details>
                    <details class="group relative">
                        <summary class="flex cursor-pointer list-none items-center gap-1 rounded-control px-3 py-2 text-sm font-semibold text-board-ink/85 transition hover:bg-board-soft/50 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-board-ink">
                            Berita & Kegiatan <x-svg-chevron-down class="size-4 transition group-open:rotate-180" aria-hidden="true" />
                        </summary>
                        <div class="absolute left-0 top-full z-40 mt-2 w-60 rounded-sheet bg-sheet p-2 text-ink shadow-sheet-raised ring-1 ring-rule/70">
                            <a href="{{ route('publik.berita.index') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Berita</a>
                            <a href="{{ route('publik.agenda.index') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Agenda & Pengumuman</a>
                            <a href="{{ route('publik.kalender') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Kalender Pendidikan</a>
                            <a href="{{ route('publik.galeri.index') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Galeri</a>
                            <a href="{{ route('publik.video') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Video</a>
                        </div>
                    </details>
                    <details class="group relative">
                        <summary class="flex cursor-pointer list-none items-center gap-1 rounded-control px-3 py-2 text-sm font-semibold text-board-ink/85 transition hover:bg-board-soft/50 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-board-ink">
                            Penerimaan <x-svg-chevron-down class="size-4 transition group-open:rotate-180" aria-hidden="true" />
                        </summary>
                        <div class="absolute left-0 top-full z-40 mt-2 w-52 rounded-sheet bg-sheet p-2 text-ink shadow-sheet-raised ring-1 ring-rule/70">
                            <a href="{{ route('ppdb.form') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">PPDB</a>
                            <a href="{{ route('pindahan.form') }}" class="block rounded-control px-3 py-2 text-sm hover:bg-paper">Siswa Pindahan</a>
                        </div>
                    </details>
                    <a href="{{ route('publik.kontak') }}" @class(['rounded-control px-3 py-2 text-sm font-semibold transition hover:bg-board-soft/50 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-board-ink', 'bg-board-soft/60 text-white' => request()->routeIs('publik.kontak'), 'text-board-ink/85' => ! request()->routeIs('publik.kontak')])>Kontak</a>
                    <x-ui.theme-toggle variant="board" class="ml-1" />
                    <a href="{{ route('login') }}" class="ml-1 inline-flex min-h-10 items-center justify-center rounded-control bg-board-ink px-4 text-sm font-bold text-board transition hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-board-ink">Masuk</a>
                </nav>

                <div class="flex items-center gap-1 lg:hidden">
                    <x-ui.theme-toggle variant="board" class="inline-flex min-h-11 min-w-11 items-center justify-center" />
                    <button type="button" class="inline-flex min-h-11 items-center gap-2 rounded-control px-3 text-sm font-bold text-board-ink ring-1 ring-inset ring-board-ink/30 transition hover:bg-board-soft/40 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-board-ink"
                        aria-controls="publik-mobile-nav" :aria-expanded="mobileOpen.toString()" @click="mobileOpen = !mobileOpen">
                        <x-svg-bars-3 class="size-5" aria-hidden="true" />
                        <span>Menu</span>
                    </button>
                </div>
            </div>

            <nav id="publik-mobile-nav" aria-label="Navigasi utama" x-cloak x-show="mobileOpen" x-transition @keydown.escape.window="mobileOpen = false"             class="border-t border-board-ink/15 px-4 pb-4 pt-2 dark:border-board-ink/25 lg:hidden">
                <div class="mx-auto grid max-w-7xl gap-1 sm:px-2">
                    <a @click="mobileOpen = false" href="{{ route('publik.beranda') }}" class="rounded-control px-3 py-3 text-sm font-semibold hover:bg-board-soft/40">Beranda</a>
                    <details class="rounded-control px-3 py-2 open:bg-board-soft/25">
                        <summary class="cursor-pointer py-1 text-sm font-bold">Profil Madrasah</summary>
                        <div class="grid gap-1 pb-2 pt-2 pl-3">
                            <a @click="mobileOpen = false" href="{{ route('publik.profil') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Profil</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.sambutan') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Sambutan Kepala Madrasah</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.sejarah') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Sejarah</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.visi-misi') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Visi & Misi</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.kehidupan') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Kehidupan Madrasah</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.struktur') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Struktur Organisasi</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.guru') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Guru & Tenaga Kependidikan</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.prestasi') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Prestasi</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.sarpras') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Sarana & Prasarana</a>
                        </div>
                    </details>
                    <details class="rounded-control px-3 py-2 open:bg-board-soft/25">
                        <summary class="cursor-pointer py-1 text-sm font-bold">Berita & Kegiatan</summary>
                        <div class="grid gap-1 pb-2 pt-2 pl-3">
                            <a @click="mobileOpen = false" href="{{ route('publik.berita.index') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Berita</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.agenda.index') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Agenda & Pengumuman</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.kalender') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Kalender Pendidikan</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.galeri.index') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Galeri</a>
                            <a @click="mobileOpen = false" href="{{ route('publik.video') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Video</a>
                        </div>
                    </details>
                    <details class="rounded-control px-3 py-2 open:bg-board-soft/25">
                        <summary class="cursor-pointer py-1 text-sm font-bold">Penerimaan</summary>
                        <div class="grid gap-1 pb-2 pt-2 pl-3">
                            <a @click="mobileOpen = false" href="{{ route('ppdb.form') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">PPDB</a>
                            <a @click="mobileOpen = false" href="{{ route('pindahan.form') }}" class="rounded-control px-3 py-2 text-sm hover:bg-board-soft/40">Siswa Pindahan</a>
                        </div>
                    </details>
                    <a @click="mobileOpen = false" href="{{ route('publik.kontak') }}" class="rounded-control px-3 py-3 text-sm font-semibold hover:bg-board-soft/40">Kontak</a>
                    <div class="flex items-center justify-between rounded-control px-3 py-2">
                        <span class="text-sm font-bold">Tampilan: <span x-text="$store.theme.mode === 'dark' ? 'Gelap' : 'Terang'"></span></span>
                        <x-ui.theme-toggle variant="board" class="inline-flex min-h-11 min-w-11 items-center justify-center" />
                    </div>
                    <a href="{{ route('login') }}" class="mt-2 inline-flex min-h-11 items-center justify-center rounded-control bg-board-ink px-4 text-sm font-bold text-board">Masuk ke SIM Madrasah</a>
                </div>
            </nav>
        </header>

        <main id="konten" class="flex-1 px-4 py-7 sm:px-6 sm:py-9 lg:px-8 lg:py-12">
            <div class="mx-auto max-w-7xl" data-page-enter>
                {{ $slot }}
            </div>
        </main>

        <footer class="border-t border-rule-strong/70 bg-sheet">
            <div class="mx-auto grid max-w-7xl gap-6 px-4 py-6 sm:grid-cols-2 sm:gap-9 sm:px-6 sm:py-9 lg:grid-cols-4 lg:px-8 lg:py-12">
                <div class="sm:col-span-2">
                    <a href="{{ route('publik.beranda') }}" class="inline-flex items-center gap-2.5 text-ink sm:gap-3">
                        @if ($siteMarkUrl)
                            <span class="flex size-9 items-center justify-center rounded-control bg-white p-1 sm:size-10">
                                <img src="{{ $siteMarkUrl }}" alt="Logo {{ $schoolName }}" class="size-full object-contain">
                            </span>
                        @else
                            <span class="flex size-9 items-center justify-center rounded-control bg-board text-board-ink sm:size-10">
                                <x-svg-academic-cap class="size-5" aria-hidden="true" />
                            </span>
                        @endif
                        <span class="text-sm font-extrabold tracking-tight sm:text-base">{{ $schoolName }}</span>
                    </a>
                    @if ($address !== '')
                        <p class="mt-3 max-w-md text-xs leading-relaxed text-ink-soft sm:mt-4 sm:text-sm">{{ $address }}</p>
                    @endif
                    @if ($siteSettings->get('madrasah_tagline'))
                        <p class="mt-2 hidden max-w-md text-sm leading-relaxed text-ink-faint sm:block">{{ $siteSettings->get('madrasah_tagline') }}</p>
                    @endif

                    @php
                        $socialLinks = array_values(array_filter([
                            ['label' => 'Facebook', 'icon' => 'facebook', 'url' => $siteSettings->get('madrasah_facebook')],
                            ['label' => 'TikTok', 'icon' => 'tiktok', 'url' => $siteSettings->get('madrasah_tiktok')],
                            ['label' => 'Instagram', 'icon' => 'instagram', 'url' => $siteSettings->get('madrasah_instagram')],
                            ['label' => 'YouTube', 'icon' => 'youtube', 'url' => $siteSettings->get('madrasah_youtube')],
                        ], fn (array $link) => filled($link['url'])));
                    @endphp

                    @if ($socialLinks !== [])
                        <div class="mt-4 flex flex-wrap items-center gap-2" role="group" aria-label="Media sosial resmi">
                            @foreach ($socialLinks as $link)
                                <a href="{{ $link['url'] }}" target="_blank" rel="noopener noreferrer" data-social-icon
                                    aria-label="{{ $link['label'] }} madrasah" title="{{ $link['label'] }} madrasah"
                                    class="inline-flex size-9 items-center justify-center rounded-full bg-white text-primary-strong shadow-sheet ring-2 ring-amber-200/80 transition duration-200 hover:-translate-y-0.5 hover:text-primary hover:ring-amber-300 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary dark:bg-board-soft dark:text-board-ink dark:ring-white/15 dark:hover:text-board-ink sm:size-10">
                                    <x-dynamic-component :component="'svg-'.$link['icon']" class="size-[18px]" aria-hidden="true" />
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    <h2 class="text-xs font-extrabold text-ink sm:text-sm">Jelajahi</h2>
                    <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-ink-soft sm:mt-3 sm:block sm:space-y-2 sm:text-sm">
                        <li><a href="{{ route('publik.profil') }}" class="transition-colors hover:text-primary-strong">Profil Madrasah</a></li>
                        <li><a href="{{ route('publik.berita.index') }}" class="transition-colors hover:text-primary-strong">Berita</a></li>
                        <li><a href="{{ route('publik.agenda.index') }}" class="transition-colors hover:text-primary-strong">Agenda</a></li>
                        <li><a href="{{ route('publik.galeri.index') }}" class="transition-colors hover:text-primary-strong">Galeri</a></li>
                        <li><a href="{{ route('publik.prestasi') }}" class="transition-colors hover:text-primary-strong">Prestasi</a></li>
                        <li><a href="{{ route('publik.kehidupan') }}" class="transition-colors hover:text-primary-strong">Kehidupan Madrasah</a></li>
                        <li><a href="{{ route('publik.privasi') }}" class="transition-colors hover:text-primary-strong">Kebijakan Privasi</a></li>
                    </ul>
                </div>

                <div>
                    <h2 class="text-xs font-extrabold text-ink sm:text-sm">Hubungi Madrasah</h2>
                    <ul class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-xs text-ink-soft sm:mt-3 sm:block sm:space-y-2 sm:text-sm">
                        @if ($siteSettings->get('madrasah_phone'))
                            <li><a href="tel:{{ preg_replace('/\D+/', '', $siteSettings->get('madrasah_phone')) }}" class="transition-colors hover:text-primary-strong">Telepon: {{ $siteSettings->get('madrasah_phone') }}</a></li>
                        @endif
                        @if ($siteSettings->get('madrasah_email'))
                            <li><a href="mailto:{{ $siteSettings->get('madrasah_email') }}" class="break-all hover:text-primary-strong">{{ $siteSettings->get('madrasah_email') }}</a></li>
                        @endif
                        @if ($siteSettings->get('madrasah_whatsapp'))
                            <li><a href="https://wa.me/{{ preg_replace('/\D+/', '', $siteSettings->get('madrasah_whatsapp')) }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-primary-strong">WhatsApp madrasah</a></li>
                        @endif
                        <li><a href="{{ route('publik.kontak') }}" class="font-semibold text-primary-strong hover:underline">Lihat kontak & lokasi</a></li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-rule/70 px-4 py-3 text-center text-[11px] leading-relaxed text-ink-faint sm:px-6 sm:py-4 sm:text-xs">
                © {{ date('Y') }} {{ $schoolName }}<span class="hidden sm:inline"> · Informasi resmi madrasah</span>
            </div>
        </footer>

        <div x-data x-show="$store.lightbox.open" x-cloak x-transition.opacity
            @keydown.escape.window="$store.lightbox.close()"
            x-effect="if ($store.lightbox.open) $nextTick(() => $refs.closeBtn?.focus())"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-8"
            role="dialog" aria-modal="true" :aria-label="$store.lightbox.alt || 'Foto'">
            <div class="absolute inset-0 bg-board-deep/90 backdrop-blur-[2px]" @click="$store.lightbox.close()"></div>
            <figure class="relative z-10 flex max-h-[92vh] max-w-[92vw] flex-col items-center gap-3">
                <img :src="$store.lightbox.src" :alt="$store.lightbox.alt"
                    class="max-h-[80vh] max-w-[92vw] rounded-control object-contain shadow-sheet-raised">
                <figcaption class="flex max-w-[92vw] items-center gap-3 rounded-control bg-board-deep/80 px-4 py-2 text-xs font-semibold text-board-ink ring-1 ring-inset ring-white/15">
                    <span class="min-w-0 truncate" x-text="$store.lightbox.caption || $store.lightbox.alt"></span>
                    <button type="button" x-ref="closeBtn" @click="$store.lightbox.close()"
                        class="shrink-0 rounded-md p-1 transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-board-ink"
                        aria-label="Tutup foto">
                        <x-svg-x-mark class="size-4" aria-hidden="true" />
                    </button>
                </figcaption>
            </figure>
        </div>
    </div>
</x-layouts.root>
