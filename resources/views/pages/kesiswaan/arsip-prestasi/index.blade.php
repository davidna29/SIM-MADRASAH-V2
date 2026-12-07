<x-layouts.page :title="'Arsip Prestasi'" :roleLabel="$roleLabel" :breadcrumb="$breadcrumb" active-route="arsip-prestasi.index">
    <div class="mx-auto max-w-7xl">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Arsip Prestasi</h1>
                <p class="mt-1.5 max-w-prose text-sm leading-relaxed text-ink-soft">
                    Data prestasi historis madrasah (siswa, guru, kelompok, lembaga) yang tampil di halaman publik Prestasi.
                </p>
            </div>
            <x-ui.button variant="secondary" icon="plus" href="{{ route('arsip-prestasi.create') }}">Tambah Prestasi</x-ui.button>
        </div>

        @if (session('status'))
            <div class="mt-6"><x-ui.alert variant="success" dismissible>{{ session('status') }}</x-ui.alert></div>
        @endif

        <form method="GET" action="{{ route('arsip-prestasi.index') }}" class="mt-6 rounded-sheet bg-sheet p-4 shadow-sheet ring-1 ring-inset ring-rule/60">
            <div class="flex flex-wrap items-end gap-3">
                <x-ui.field label="Tahun">
                    <x-ui.select name="tahun" :full="false" class="w-32" :options="$years->mapWithKeys(fn ($y) => [$y => $y])->all()" :selected="request('tahun')" placeholder="Semua" />
                </x-ui.field>
                <x-ui.field label="Peserta">
                    <x-ui.select name="peserta" :full="false" class="w-40" :options="$participantTypes" :selected="request('peserta')" placeholder="Semua" />
                </x-ui.field>
                <x-ui.field label="Kategori">
                    <x-ui.select name="kategori" :full="false" class="w-40" :options="$categories" :selected="request('kategori')" placeholder="Semua" />
                </x-ui.field>
                <x-ui.field label="Tingkat">
                    <x-ui.select name="tingkat" :full="false" class="w-44" :options="$levels" :selected="request('tingkat')" placeholder="Semua" />
                </x-ui.field>
                <x-ui.field label="Cari" class="min-w-48">
                    <x-ui.input name="q" :value="request('q')" placeholder="Kegiatan / nama / penyelenggara" />
                </x-ui.field>
                <x-ui.button type="submit" variant="secondary">Terapkan</x-ui.button>
                @if (request()->except('page'))
                    <x-ui.button variant="ghost" href="{{ route('arsip-prestasi.index') }}">Hapus filter</x-ui.button>
                @endif
            </div>
        </form>

        <x-ui.sheet class="mt-4" :padding="false">
            <x-ui.table :headers="['Tahun', 'Kegiatan', 'Peserta', 'Kategori', 'Tingkat', 'Peringkat', 'Status', '']">
                <x-slot name="emptySlot">Belum ada data arsip prestasi.</x-slot>
                <x-slot>
                    @foreach ($achievements as $achievement)
                        <tr class="transition hover:bg-paper/60">
                            <td class="tabular px-4 py-3 font-mono text-xs font-bold text-ink">{{ $achievement->year }}</td>
                            <td class="max-w-[280px] px-4 py-3">
                                <p class="truncate text-[13px] font-semibold text-ink">{{ $achievement->activity }}</p>
                                @if ($achievement->organizer)
                                    <p class="mt-0.5 truncate text-[11px] text-ink-faint">{{ $achievement->organizer }}</p>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-ink-soft">
                                <p class="max-w-[180px] truncate font-semibold text-ink">{{ $achievement->participantLabel() }}</p>
                                <p class="mt-0.5 text-[11px] text-ink-faint">{{ $participantTypes[$achievement->participant_type] ?? $achievement->participant_type }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3"><x-ui.badge :dot="false">{{ $achievement->categoryLabel() }}</x-ui.badge></td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs text-ink-soft">{{ $achievement->levelLabel() }}</td>
                            <td class="whitespace-nowrap px-4 py-3 text-xs font-semibold text-ink">{{ $achievement->rank ?: '—' }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @if ($achievement->is_featured)<x-ui.badge variant="warning" :dot="false">Sorotan</x-ui.badge>@endif
                                    @if ($achievement->is_published)
                                        <x-ui.badge variant="success" :dot="false">Publik</x-ui.badge>
                                    @else
                                        <x-ui.badge variant="neutral" :dot="false">Draf</x-ui.badge>
                                    @endif
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-3 text-right">
                                <div class="flex items-center justify-end gap-1">
                                    <x-ui.button size="sm" variant="ghost" icon="pencil-square" href="{{ route('arsip-prestasi.edit', $achievement) }}">Ubah</x-ui.button>
                                    <form method="POST" action="{{ route('arsip-prestasi.destroy', $achievement) }}" onsubmit="return confirm('Hapus prestasi ini dari arsip?')">
                                        @csrf
                                        @method('DELETE')
                                        <x-ui.button type="submit" size="sm" variant="ghost" icon="trash">Hapus</x-ui.button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </x-slot>
            </x-ui.table>
        </x-ui.sheet>

        <div class="mt-4"><x-ui.pagination :current="$achievements->currentPage()" :last="$achievements->lastPage()" /></div>
    </div>
</x-layouts.page>
