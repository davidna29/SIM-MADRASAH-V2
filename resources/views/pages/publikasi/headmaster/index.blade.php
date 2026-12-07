<x-layouts.page :title="'Kepala Madrasah'" :roleLabel="$roleLabel" :breadcrumb="$breadcrumb" active-route="headmaster.index">
    <div class="mx-auto max-w-6xl">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Kepala Madrasah</h1>
                <p class="mt-1.5 max-w-prose text-sm leading-relaxed text-ink-soft">Periodesasi kepala madrasah yang tampil pada timeline halaman Sejarah.</p>
            </div>
            <x-ui.button variant="secondary" icon="plus" href="{{ route('cms.headmaster.create') }}">Tambah</x-ui.button>
        </div>

        @if (session('status'))
            <div class="mt-6"><x-ui.alert variant="success" dismissible>{{ session('status') }}</x-ui.alert></div>
        @endif

        <x-ui.sheet class="mt-6" :padding="false">
            <x-ui.table :headers="['Foto', 'Nama', 'Periode', 'Era', 'Status', '']">
                <x-slot name="emptySlot">Belum ada data kepala madrasah.</x-slot>
                <x-slot>
                    @foreach ($headmasters as $headmaster)
                        <tr class="transition hover:bg-paper/60">
                            <td class="px-4 py-3">
                                @if ($headmaster->photoUrl())
                                    <img src="{{ $headmaster->photoUrl() }}" alt="{{ $headmaster->name }}" class="size-12 rounded-full object-cover ring-1 ring-inset ring-rule/70">
                                @else
                                    <span class="flex size-12 items-center justify-center rounded-full bg-primary-soft text-sm font-extrabold text-primary-strong">{{ $headmaster->initials() }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-semibold text-ink">{{ $headmaster->name }}</td>
                            <td class="tabular whitespace-nowrap px-4 py-3 font-mono text-xs text-ink-soft">{{ $headmaster->periodLabel() }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs text-ink-soft">{{ $headmaster->eraLabel() }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @if ($headmaster->is_current)<x-ui.badge variant="success" :dot="false">Saat ini</x-ui.badge>@endif
                                    @if ($headmaster->is_published)
                                        <x-ui.badge variant="info" :dot="false">Publik</x-ui.badge>
                                    @else
                                        <x-ui.badge variant="neutral" :dot="false">Draf</x-ui.badge>
                                    @endif
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <x-ui.button size="sm" variant="ghost" icon="pencil-square" href="{{ route('cms.headmaster.edit', $headmaster) }}">Ubah</x-ui.button>
                                    <form method="POST" action="{{ route('cms.headmaster.destroy', $headmaster) }}" onsubmit="return confirm('Hapus data kepala madrasah ini?')">
                                        @csrf @method('DELETE')
                                        <x-ui.button type="submit" size="sm" variant="ghost" icon="trash">Hapus</x-ui.button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-slot>
            </x-ui.table>
        </x-ui.sheet>
    </div>
</x-layouts.page>
