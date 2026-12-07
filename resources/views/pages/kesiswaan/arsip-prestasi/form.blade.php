<x-layouts.page :title="$achievement->exists ? 'Ubah Prestasi' : 'Tambah Prestasi'" :roleLabel="$roleLabel" :breadcrumb="$breadcrumb" active-route="arsip-prestasi.index">
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">{{ $achievement->exists ? 'Ubah Prestasi' : 'Tambah Prestasi' }}</h1>

        <x-ui.sheet class="mt-6">
            <form method="POST" action="{{ $achievement->exists ? route('arsip-prestasi.update', $achievement) : route('arsip-prestasi.store') }}" class="space-y-6">
                @csrf
                @if ($achievement->exists) @method('PUT') @endif

                <div class="grid gap-5 sm:grid-cols-2">
                    <x-ui.field label="Tahun" required :error="$errors->first('year')">
                        <x-ui.input type="number" name="year" min="1900" max="{{ now()->year + 1 }}" :value="old('year', $achievement->year)" required />
                    </x-ui.field>
                    <x-ui.field label="Kelas (opsional)" :error="$errors->first('class_name')">
                        <x-ui.input name="class_name" :value="old('class_name', $achievement->class_name)" placeholder="Contoh: 6-B" />
                    </x-ui.field>
                    <div class="sm:col-span-2">
                        <x-ui.field label="Nama kegiatan" required :error="$errors->first('activity')">
                            <x-ui.input name="activity" :value="old('activity', $achievement->activity)" required />
                        </x-ui.field>
                    </div>
                    <x-ui.field label="Nama peserta/tim" :error="$errors->first('participant_name')">
                        <x-ui.input name="participant_name" :value="old('participant_name', $achievement->participant_name)" placeholder="Kosongkan untuk kelompok/tim madrasah" />
                    </x-ui.field>
                    <x-ui.field label="Jenis peserta" required :error="$errors->first('participant_type')">
                        <x-ui.select name="participant_type" :options="$participantTypes" :selected="old('participant_type', $achievement->participant_type)" required />
                    </x-ui.field>
                    <x-ui.field label="Kategori" required :error="$errors->first('category')">
                        <x-ui.select name="category" :options="$categories" :selected="old('category', $achievement->category)" required />
                    </x-ui.field>
                    <x-ui.field label="Tingkat" required :error="$errors->first('level')">
                        <x-ui.select name="level" :options="$levels" :selected="old('level', $achievement->level)" required />
                    </x-ui.field>
                    <x-ui.field label="Tingkat (teks asli)" :error="$errors->first('level_raw')">
                        <x-ui.input name="level_raw" :value="old('level_raw', $achievement->level_raw)" placeholder="Contoh: Kota P.Raya / Se-Kalimantan" />
                    </x-ui.field>
                    <x-ui.field label="Peringkat" :error="$errors->first('rank')">
                        <x-ui.input name="rank" :value="old('rank', $achievement->rank)" placeholder="Juara I / Medali Emas" />
                    </x-ui.field>
                    <x-ui.field label="Kelompok peringkat" :error="$errors->first('rank_group')">
                        <x-ui.select name="rank_group" :options="$rankGroups" :selected="old('rank_group', $achievement->rank_group)" placeholder="Tidak diatur" />
                    </x-ui.field>
                    <x-ui.field label="Penyelenggara" :error="$errors->first('organizer')">
                        <x-ui.input name="organizer" :value="old('organizer', $achievement->organizer)" />
                    </x-ui.field>
                    <div class="sm:col-span-2">
                        <x-ui.field label="Catatan" :error="$errors->first('notes')">
                            <x-ui.input name="notes" :value="old('notes', $achievement->notes)" placeholder="Opsional" />
                        </x-ui.field>
                    </div>
                </div>

                <div class="flex flex-wrap gap-5 border-t border-rule/60 pt-5">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-ink">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $achievement->is_featured)) class="size-4 rounded border-rule-strong text-primary focus:ring-primary">
                        Tampilkan sebagai prestasi sorotan
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-ink">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $achievement->is_published ?? true)) class="size-4 rounded border-rule-strong text-primary focus:ring-primary">
                        Publikasikan di halaman Prestasi
                    </label>
                </div>

                <div class="flex flex-wrap items-center justify-end gap-2 border-t border-rule/60 pt-5">
                    <x-ui.button variant="ghost" href="{{ route('arsip-prestasi.index') }}">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">{{ $achievement->exists ? 'Simpan Perubahan' : 'Simpan Prestasi' }}</x-ui.button>
                </div>
            </form>
        </x-ui.sheet>
    </div>
</x-layouts.page>
