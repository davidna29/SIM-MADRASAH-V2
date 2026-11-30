<x-layouts.publik
    :title="$article->title"
    :description="$article->summary ?: $article->excerpt()"
    :image="$article->featured_image ? url(\Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image)) : null">
    <article class="mx-auto max-w-4xl">
        <x-ui.breadcrumb :items="[['label' => 'Beranda', 'href' => route('publik.beranda')], ['label' => 'Berita', 'href' => route('publik.berita.index')], ['label' => $article->title]]" />

        <header class="mt-8 border-b border-rule-strong/70 pb-6">
            @if ($article->category)<x-ui.badge variant="primary" :dot="false">{{ $article->category }}</x-ui.badge>@endif
            <h1 class="mt-4 text-3xl font-extrabold leading-tight tracking-tight text-ink sm:text-4xl lg:text-5xl">{{ $article->title }}</h1>
            <div class="mt-5 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs text-ink-faint">
                <span class="font-semibold text-ink-soft">{{ $article->author?->name ?: 'Redaksi Madrasah' }}</span>
                <span aria-hidden="true">·</span>
                <time class="font-mono" datetime="{{ $article->published_at?->toDateString() }}">{{ $article->published_at?->isoFormat('D MMMM YYYY') }}</time>
            </div>
        </header>

        @if ($article->featured_image)
            @php($featuredImageUrl = \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image))
            <div x-data="{ zoom: false }" x-effect="document.body.classList.toggle('overflow-hidden', zoom)">
                <figure class="mt-7 overflow-hidden rounded-sheet bg-paper-deep shadow-sheet ring-1 ring-inset ring-rule/60">
                    <a href="{{ $featuredImageUrl }}" target="_blank" rel="noopener noreferrer" x-ref="trigger"
                        @click.prevent="zoom = true; $nextTick(() => $refs.close.focus())"
                        class="group relative block w-full cursor-zoom-in focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary"
                        aria-label="Perbesar foto: {{ $article->title }}" aria-haspopup="dialog">
                        <img src="{{ $featuredImageUrl }}" alt="{{ $article->title }}" class="max-h-[38rem] w-full object-cover transition duration-500 group-hover:scale-[1.01]" fetchpriority="high">
                        <span class="absolute bottom-3 right-3 inline-flex items-center gap-1.5 rounded-control bg-board-deep/80 px-3 py-1.5 text-xs font-semibold text-board-ink shadow-sheet ring-1 ring-inset ring-white/15 backdrop-blur-[2px]">
                            <x-svg-arrows-pointing-out class="size-3.5" aria-hidden="true" />
                            Perbesar
                        </span>
                    </a>
                </figure>

                <div x-show="zoom" x-cloak x-transition.opacity
                    @keydown.escape.window="zoom = false; $nextTick(() => $refs.trigger.focus())"
                    class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-8"
                    role="dialog" aria-modal="true" aria-label="Foto: {{ $article->title }}">
                    <div class="absolute inset-0 bg-board-deep/90 backdrop-blur-[2px]"
                        @click="zoom = false; $nextTick(() => $refs.trigger.focus())"></div>
                    <figure class="relative z-10 flex max-h-[92vh] max-w-[92vw] flex-col items-center gap-3">
                        <img src="{{ $featuredImageUrl }}" alt="{{ $article->title }}"
                            class="max-h-[80vh] max-w-[92vw] rounded-control object-contain shadow-sheet-raised">
                        <figcaption class="flex max-w-[92vw] items-center gap-3 rounded-control bg-board-deep/80 px-4 py-2 text-xs font-semibold text-board-ink ring-1 ring-inset ring-white/15">
                            <span class="min-w-0 truncate">{{ $article->title }}</span>
                            <button type="button" x-ref="close"
                                @click="zoom = false; $nextTick(() => $refs.trigger.focus())"
                                class="shrink-0 rounded-md p-1 transition hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-board-ink"
                                aria-label="Tutup foto">
                                <x-svg-x-mark class="size-4" aria-hidden="true" />
                            </button>
                        </figcaption>
                    </figure>
                </div>
            </div>
        @endif

        <div class="mx-auto mt-8 max-w-[70ch]" data-reveal>
            @if ($article->summary)
                <p class="border-b border-rule/70 pb-6 text-lg font-semibold leading-relaxed text-ink-soft">{{ $article->summary }}</p>
            @endif
            <div class="whitespace-pre-line py-6 text-[15px] leading-8 text-ink">{{ $article->body }}</div>
            @if ($article->tags)
                <div class="flex flex-wrap gap-2 border-t border-rule/70 pt-5">
                    @foreach (explode(',', $article->tags) as $tag)
                        <x-ui.badge variant="neutral" :dot="false">#{{ trim($tag) }}</x-ui.badge>
                    @endforeach
                </div>
            @endif
        </div>
    </article>

    @if ($lainnya->isNotEmpty())
        <section class="mt-16 border-t border-rule-strong/70 pt-8" aria-labelledby="berita-lainnya-heading">
            <div class="flex items-end justify-between gap-4">
                <h2 id="berita-lainnya-heading" class="text-xl font-extrabold tracking-tight text-ink">Berita lainnya</h2>
                <a href="{{ route('publik.berita.index') }}" class="text-sm font-bold text-primary-strong hover:underline">Semua berita</a>
            </div>
            <div class="mt-4 grid grid-cols-1 gap-x-8 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($lainnya as $item)
                    <a href="{{ route('publik.berita.show', $item) }}" class="group border-b border-rule/70 py-5">
                        @if ($item->category)<p class="text-xs font-bold text-primary-strong">{{ $item->category }}</p>@endif
                        <h3 class="mt-1 text-base font-bold leading-snug text-ink group-hover:text-primary-strong">{{ $item->title }}</h3>
                        <time class="mt-2 block font-mono text-xs text-ink-faint" datetime="{{ $item->published_at?->toDateString() }}">{{ $item->published_at?->isoFormat('D MMM YYYY') }}</time>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.publik>
