{{-- Tombol toggle terang/gelap --}}
@props(['variant' => 'paper'])

@php
    $toggleClass = $variant === 'board'
        ? 'rounded-control p-2 text-board-ink/80 transition duration-150 ease-out hover:bg-board-soft/50 hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-board-ink'
        : 'rounded-md p-2 text-ink-soft transition duration-150 ease-out hover:bg-paper-deep hover:text-ink';
@endphp
<button
    type="button"
    @click="$store.theme.toggle()"
    x-data
    :aria-label="$store.theme.mode === 'dark' ? 'Beralih ke mode terang' : 'Beralih ke mode gelap'"
    :aria-pressed="$store.theme.mode === 'dark'"
    :title="$store.theme.mode === 'dark' ? 'Mode terang' : 'Mode gelap'"
    {{ $attributes->merge(['class' => $toggleClass]) }}>
    <x-svg-sun x-show="$store.theme.mode === 'dark'" class="size-5" aria-hidden="true" x-cloak />
    <x-svg-moon x-show="$store.theme.mode !== 'dark'" class="size-5" aria-hidden="true" x-cloak />
</button>
