<x-layouts.page :title="$headmaster->exists ? 'Ubah Kepala Madrasah' : 'Tambah Kepala Madrasah'" :roleLabel="$roleLabel" :breadcrumb="$breadcrumb" active-route="headmaster.index">
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">{{ $headmaster->exists ? 'Ubah Kepala Madrasah' : 'Tambah Kepala Madrasah' }}</h1>

        <x-ui.sheet class="mt-6">
            <form method="POST" action="{{ $headmaster->exists ? route('cms.headmaster.update', $headmaster) : route('cms.headmaster.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @if ($headmaster->exists) @method('PUT') @endif

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <x-ui.field label="Nama lengkap" required :error="$errors->first('name')">
                            <x-ui.input name="name" :value="old('name', $headmaster->name)" required />
                        </x-ui.field>
                    </div>
                    <x-ui.field label="Tahun mulai" required :error="$errors->first('period_start')">
                        <x-ui.input type="number" name="period_start" min="1900" max="{{ now()->year + 1 }}" :value="old('period_start', $headmaster->period_start)" required />
                    </x-ui.field>
                    <x-ui.field label="Tahun selesai" hint="Kosongkan untuk kepala madrasah saat ini." :error="$errors->first('period_end')">
                        <x-ui.input type="number" name="period_end" min="1900" max="{{ now()->year + 1 }}" :value="old('period_end', $headmaster->period_end)" />
                    </x-ui.field>
                    <x-ui.field label="Diangkat oleh" required :error="$errors->first('appointed_by')">
                        <x-ui.select name="appointed_by" :options="$appointedByOptions" :selected="old('appointed_by', $headmaster->appointed_by)" required />
                    </x-ui.field>
                    <x-ui.field label="Foto" hint="JPG/PNG/WebP, maks 2 MB." :error="$errors->first('photo')">
                        <div class="flex items-center gap-3">
                            @if ($headmaster->photoUrl())
                                <img src="{{ $headmaster->photoUrl() }}" alt="" class="size-14 rounded-full object-cover ring-1 ring-inset ring-rule/70">
                            @endif
                            <input type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                                class="w-full rounded-[var(--radius-control)] bg-sheet px-3.5 py-2.5 text-sm text-ink ring-1 ring-inset ring-rule-strong file:mr-3 file:rounded-md file:border-0 file:bg-primary-soft file:px-3 file:py-1 file:text-xs file:font-semibold file:text-primary-strong">
                        </div>
                        @if ($headmaster->photo_path)
                            <label class="mt-2 flex items-center gap-2 text-xs font-medium text-ink-soft">
                                <input type="checkbox" name="remove_photo" value="1" class="size-4 rounded border-rule-strong text-primary focus:ring-primary"> Hapus foto saat menyimpan
                            </label>
                        @endif
                    </x-ui.field>
                    <div class="sm:col-span-2">
                        <x-ui.field label="Deskripsi / jejak kepemimpinan" :error="$errors->first('description')">
                            <textarea name="description" rows="4" class="w-full rounded-[var(--radius-control)] bg-sheet px-3.5 py-2.5 text-sm text-ink ring-1 ring-inset ring-rule-strong placeholder:text-ink-faint focus:outline-none focus:ring-2 focus:ring-primary">{{ old('description', $headmaster->description) }}</textarea>
                        </x-ui.field>
                    </div>
                </div>

                <div class="flex flex-wrap gap-5 border-t border-rule/60 pt-5">
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-ink">
                        <input type="checkbox" name="is_current" value="1" @checked(old('is_current', $headmaster->is_current)) class="size-4 rounded border-rule-strong text-primary focus:ring-primary"> Kepala madrasah saat ini
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-semibold text-ink">
                        <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $headmaster->is_published ?? true)) class="size-4 rounded border-rule-strong text-primary focus:ring-primary"> Publikasikan
                    </label>
                </div>

                <div class="flex items-center justify-end gap-2 border-t border-rule/60 pt-5">
                    <x-ui.button variant="ghost" href="{{ route('cms.headmaster.index') }}">Batal</x-ui.button>
                    <x-ui.button type="submit" variant="primary">{{ $headmaster->exists ? 'Simpan Perubahan' : 'Simpan' }}</x-ui.button>
                </div>
            </form>
        </x-ui.sheet>
    </div>
</x-layouts.page>
