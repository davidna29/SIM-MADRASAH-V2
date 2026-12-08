<x-layouts.publik :title="'Mutasi Masuk - Pendaftaran Pindahan'">
    @php
        $stepFields = [
            1 => ['name','nik','nisn','nis_asal','gender','religion','birth_place','birth_date','previous_school','child_order','sibling_count','ever_tk','ever_paud','origin_school','origin_nsm','origin_npsn','origin_address','kelas_asal'],
            2 => ['kelas_tujuan','alasan_pindah','tanggal_mutasi','residence_type','address','province','city','district','village','rt','rw','postal_code','distance','transport','commute_time','home_phone','student_phone','student_email'],
            3 => ['kk_number','kk_head_name','father_name','father_status','father_nik','father_education','father_job','father_phone','mother_name','mother_status','mother_nik','mother_education','mother_job','mother_income','mother_phone','guardian_name','guardian_nik','guardian_phone'],
            4 => ['scanned_rekomendasi','scanned_rapor','scanned_kk','scanned_kk_wali','scanned_akta','scanned_ijazah','scanned_photo','privacy_consent'],
        ];
        $firstErrorStep = 1;
        if ($errors->any()) {
            foreach ($stepFields as $s => $fields) {
                foreach ($fields as $f) {
                    if ($errors->has($f)) { $firstErrorStep = $s; break 2; }
                }
            }
        }
    @endphp
    <div class="mx-auto max-w-4xl" x-data="{ step: {{ $firstErrorStep }}, totalSteps: 4 }">

        <div class="mb-8 text-center" data-hero-enter>
            <h1 class="text-2xl font-extrabold tracking-tight text-ink sm:text-3xl">Pendaftaran Siswa Pindahan</h1>
            <p class="mt-1.5 max-w-prose text-sm leading-relaxed text-ink-soft">
                Isi formulir pendaftaran pindahan dengan lengkap. Setiap langkah ditandai bintang (<span class="text-danger">*</span>) wajib.
            </p>
            @if ($tahun)
                <p class="mt-1 text-xs font-semibold text-primary">{{ $tahun->name ?? $tahun->year ?? '' }}</p>
            @endif
        </div>

        {{-- Step Indicator --}}
        <div class="mb-6">
            <div class="flex items-center justify-between">
                <template x-for="i in totalSteps" :key="i">
                    <div class="flex flex-1 items-center">
                        <div class="flex flex-col items-center">
                            <div
                                class="flex size-8 items-center justify-center rounded-full text-xs font-bold transition duration-300"
                                :class="step === i ? 'bg-primary text-white shadow-sm' : step > i ? 'bg-success text-white dark:text-board-deep' : 'bg-paper-deep text-ink-faint ring-1 ring-inset ring-rule'"
                            >
                                <template x-if="step > i">
                                    <svg class="size-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                </template>
                                <template x-if="step <= i"><span x-text="i"></span></template>
                            </div>
                        </div>
                        <div class="mx-2 hidden h-0.5 flex-1 rounded-full transition duration-300 sm:block"
                            :class="step > i ? 'bg-success' : 'bg-paper-deep'" x-show="i < totalSteps"></div>
                    </div>
                </template>
            </div>
            <div class="mt-2 text-center" role="status" aria-live="polite">
                <span class="text-xs font-semibold text-ink-soft">Langkah <span x-text="step"></span> / <span x-text="totalSteps"></span></span>
            </div>
        </div>

        @if ($errors->any())
            <x-ui.alert variant="danger" class="mb-6">
                <p class="font-semibold">Terdapat kesalahan pada pengisian formulir.</p>
                <ul class="mt-1 list-disc list-inside text-xs">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </x-ui.alert>
        @endif

        <form method="POST" action="{{ route('pindahan.store') }}" enctype="application/x-www-form-urlencoded" novalidate>
            @csrf

            {{-- ══ STEP 1: Identitas & Asal ══ --}}
            <div x-show="step === 1" x-cloak x-transition:enter="transition ease-[cubic-bezier(0.16,1,0.3,1)] duration-300 motion-reduce:transition-none" x-transition:enter-start="opacity-0 translate-y-3 motion-reduce:opacity-100 motion-reduce:translate-y-0" x-transition:enter-end="opacity-100 translate-y-0">
                <x-ui.sheet title="A. Identitas Siswa & Asal" subtitle="Data pribadi beserta madrasah / sekolah asal">
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-ui.field label="Nama Lengkap" required :error="$errors->first('name')">
                                <x-ui.input name="name" placeholder="NAMA LENGKAP SESUAI AKTA" :value="old('name')" required maxlength="100" />
                            </x-ui.field>
                            <x-ui.field label="NIK" required hint="16 digit" :error="$errors->first('nik')">
                                <x-ui.input name="nik" placeholder="Nomor Induk Kependudukan" :value="old('nik')" required maxlength="16" />
                            </x-ui.field>
                            <x-ui.field label="NISN" :error="$errors->first('nisn')">
                                <x-ui.input name="nisn" placeholder="10 digit (opsional)" :value="old('nisn')" maxlength="10" />
                            </x-ui.field>
                            <x-ui.field label="NIS Asal" :error="$errors->first('nis_asal')">
                                <x-ui.input name="nis_asal" placeholder="NIS di madrasah asal" :value="old('nis_asal')" maxlength="20" />
                            </x-ui.field>
                            <x-ui.field label="Jenis Kelamin" required :error="$errors->first('gender')">
                                <x-ui.select name="gender" :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" :selected="old('gender')" placeholder="Pilih…" />
                            </x-ui.field>
                            <x-ui.field label="Agama" required :error="$errors->first('religion')">
                                <x-ui.select name="religion" :options="['Islam' => 'Islam', 'Kristen' => 'Kristen', 'Katolik' => 'Katolik', 'Hindu' => 'Hindu', 'Buddha' => 'Buddha', 'Khonghucu' => 'Konghucu']" :selected="old('religion', 'Islam')" />
                            </x-ui.field>
                            <x-ui.field label="Tempat Lahir" :error="$errors->first('birth_place')">
                                <x-ui.input name="birth_place" :value="old('birth_place')" maxlength="60" />
                            </x-ui.field>
                            <x-ui.field label="Tanggal Lahir" :error="$errors->first('birth_date')">
                                <x-ui.input type="date" name="birth_date" :value="old('birth_date')" />
                            </x-ui.field>
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-ui.field label="Asal Sekolah (sebelumnya)" :error="$errors->first('previous_school')">
                                <x-ui.input name="previous_school" :value="old('previous_school')" placeholder="TK/PAUD/sekolah sebelumnya" maxlength="100" />
                            </x-ui.field>
                            <x-ui.field label="Pernah Masuk TK/PAUD?" :error="$errors->first('ever_tk')">
                                <x-ui.select name="ever_tk" :options="['PERNAH' => 'PERNAH', 'TIDAK' => 'TIDAK']" :selected="old('ever_tk')" placeholder="—" />
                            </x-ui.field>
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-ui.field label="Anak Ke-" :error="$errors->first('child_order')">
                                <x-ui.input type="number" name="child_order" :value="old('child_order')" min="0" max="99" />
                            </x-ui.field>
                            <x-ui.field label="Jumlah Saudara" :error="$errors->first('sibling_count')">
                                <x-ui.input type="number" name="sibling_count" :value="old('sibling_count')" min="0" max="99" />
                            </x-ui.field>
                        </div>
                        <p class="pt-2 text-xs font-bold uppercase tracking-wide text-ink-soft">Madrasah / Sekolah Asal</p>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-ui.field label="Nama Madrasah / Sekolah Asal" required :error="$errors->first('origin_school')">
                                <x-ui.input name="origin_school" placeholder="Mis. MTs Negeri 1 Kota" :value="old('origin_school')" required maxlength="100" />
                            </x-ui.field>
                            <x-ui.field label="NSM Asal" :error="$errors->first('origin_nsm')">
                                <x-ui.input name="origin_nsm" placeholder="12 digit (opsional)" :value="old('origin_nsm')" maxlength="12" />
                            </x-ui.field>
                            <x-ui.field label="NPSN Asal" :error="$errors->first('origin_npsn')">
                                <x-ui.input name="origin_npsn" placeholder="8 digit (opsional)" :value="old('origin_npsn')" maxlength="8" />
                            </x-ui.field>
                            <x-ui.field label="Kelas Asal" required :error="$errors->first('kelas_asal')">
                                <x-ui.input name="kelas_asal" placeholder="Mis. II-A" :value="old('kelas_asal')" required maxlength="20" />
                            </x-ui.field>
                            <div class="sm:col-span-2">
                                <x-ui.field label="Alamat Madrasah Asal" :error="$errors->first('origin_address')">
                                    <x-ui.input name="origin_address" :value="old('origin_address')" maxlength="255" />
                                </x-ui.field>
                            </div>
                        </div>
                    </div>
                </x-ui.sheet>
            </div>

            {{-- ══ STEP 2: Tujuan Mutasi & Alamat ══ --}}
            <div x-show="step === 2" x-cloak x-transition:enter="transition ease-[cubic-bezier(0.16,1,0.3,1)] duration-300 motion-reduce:transition-none" x-transition:enter-start="opacity-0 translate-y-3 motion-reduce:opacity-100 motion-reduce:translate-y-0" x-transition:enter-end="opacity-100 translate-y-0">
                <x-ui.sheet title="B. Tujuan Mutasi & Alamat Tinggal">
                    <div class="space-y-5">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-ui.field label="Kelas Tujuan" required :error="$errors->first('kelas_tujuan')">
                                <x-ui.input name="kelas_tujuan" placeholder="Mis. III-A" :value="old('kelas_tujuan')" required maxlength="20" />
                            </x-ui.field>
                            <x-ui.field label="Tanggal Mutasi" :error="$errors->first('tanggal_mutasi')">
                                <x-ui.input type="date" name="tanggal_mutasi" :value="old('tanggal_mutasi')" />
                            </x-ui.field>
                        </div>
                        <x-ui.field label="Alasan Pindah" required :error="$errors->first('alasan_pindah')">
                            <textarea name="alasan_pindah" rows="3" required maxlength="1000"
                                placeholder="Jelaskan alasan pindah (mis. pindah domisili / orang tua bertugas)…"
                                class="w-full rounded-[var(--radius-control)] bg-sheet px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-faint ring-1 ring-inset ring-rule-strong transition focus:outline-none focus:ring-2 focus:ring-primary">{{ old('alasan_pindah') }}</textarea>
                        </x-ui.field>
                        <p class="pt-2 text-xs font-bold uppercase tracking-wide text-ink-soft">Alamat Tinggal Sekarang</p>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <div class="sm:col-span-2">
                                <x-ui.field label="Alamat" required :error="$errors->first('address')">
                                    <x-ui.input name="address" :value="old('address')" required maxlength="255" />
                                </x-ui.field>
                            </div>
                            <x-ui.field label="Provinsi" required :error="$errors->first('province')">
                                <x-ui.input name="province" :value="old('province')" required maxlength="60" />
                            </x-ui.field>
                            <x-ui.field label="Kota/Kabupaten" required :error="$errors->first('city')">
                                <x-ui.input name="city" :value="old('city')" required maxlength="60" />
                            </x-ui.field>
                            <x-ui.field label="Kecamatan" required :error="$errors->first('district')">
                                <x-ui.input name="district" :value="old('district')" required maxlength="60" />
                            </x-ui.field>
                            <x-ui.field label="Kelurahan/Desa" :error="$errors->first('village')">
                                <x-ui.input name="village" :value="old('village')" maxlength="60" />
                            </x-ui.field>
                            <x-ui.field label="RT" :error="$errors->first('rt')">
                                <x-ui.input name="rt" :value="old('rt')" maxlength="3" />
                            </x-ui.field>
                            <x-ui.field label="RW" :error="$errors->first('rw')">
                                <x-ui.input name="rw" :value="old('rw')" maxlength="3" />
                            </x-ui.field>
                            <x-ui.field label="Kode Pos" :error="$errors->first('postal_code')">
                                <x-ui.input name="postal_code" :value="old('postal_code')" maxlength="5" />
                            </x-ui.field>
                            <x-ui.field label="Nomor HP / WA" required :error="$errors->first('student_phone')">
                                <x-ui.input name="student_phone" placeholder="08xxxxxxxxxx" :value="old('student_phone')" required maxlength="20" />
                            </x-ui.field>
                            <x-ui.field label="Telepon Rumah" :error="$errors->first('home_phone')">
                                <x-ui.input name="home_phone" :value="old('home_phone')" maxlength="20" />
                            </x-ui.field>
                            <x-ui.field label="Email Siswa" :error="$errors->first('student_email')">
                                <x-ui.input type="email" name="student_email" :value="old('student_email')" maxlength="100" />
                            </x-ui.field>
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <x-ui.field label="Tinggal Bersama" :error="$errors->first('residence_type')">
                                <x-ui.select name="residence_type" :options="['Tinggal dgn Ortu' => 'Tinggal dgn Ortu', 'Ikut Saudara' => 'Ikut Saudara', 'Asrama' => 'Asrama', 'Kontrak' => 'Kontrak/Kost', 'Lainnya' => 'Lainnya']" :selected="old('residence_type')" />
                            </x-ui.field>
                            <x-ui.field label="Jarak ke Madrasah" :error="$errors->first('distance')">
                                <x-ui.select name="distance" :options="['<5km' => '< 5 km', '5-10km' => '5–10 km', '11-20km' => '11–20 km', '21-30km' => '21–30 km', '>30km' => '> 30 km']" :selected="old('distance')" />
                            </x-ui.field>
                            <x-ui.field label="Kendaraan" :error="$errors->first('transport')">
                                <x-ui.select name="transport" :options="['Jalan Kaki' => 'Jalan Kaki', 'Sepeda' => 'Sepeda', 'Sepeda Motor' => 'Sepeda Motor', 'Angkot' => 'Angkot', 'Lainnya' => 'Lainnya']" :selected="old('transport')" />
                            </x-ui.field>
                            <x-ui.field label="Waktu Tempuh" :error="$errors->first('commute_time')">
                                <x-ui.select name="commute_time" :options="['1-10 menit' => '1–10 mnt', '10-19 menit' => '10–19 mnt', '20-29 menit' => '20–29 mnt', '30-39 menit' => '30–39 mnt', '1-2 jam' => '1–2 jam', '>2 jam' => '> 2 jam']" :selected="old('commute_time')" />
                            </x-ui.field>
                        </div>
                    </div>
                </x-ui.sheet>
            </div>

            {{-- ══ STEP 3: Orang Tua / Wali ══ --}}
            <div x-show="step === 3" x-cloak x-transition:enter="transition ease-[cubic-bezier(0.16,1,0.3,1)] duration-300 motion-reduce:transition-none" x-transition:enter-start="opacity-0 translate-y-3 motion-reduce:opacity-100 motion-reduce:translate-y-0" x-transition:enter-end="opacity-100 translate-y-0">
                <x-ui.sheet title="C. Data Orang Tua / Wali">
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-ui.field label="No. Kartu Keluarga" :error="$errors->first('kk_number')">
                                <x-ui.input name="kk_number" :value="old('kk_number')" maxlength="16" />
                            </x-ui.field>
                            <x-ui.field label="Kepala Keluarga" :error="$errors->first('kk_head_name')">
                                <x-ui.input name="kk_head_name" :value="old('kk_head_name')" maxlength="100" />
                            </x-ui.field>
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <p class="sm:col-span-2 pt-1 text-xs font-bold uppercase tracking-wide text-ink-soft">Ayah</p>
                            <x-ui.field label="Nama Ayah" required :error="$errors->first('father_name')">
                                <x-ui.input name="father_name" :value="old('father_name')" required maxlength="100" />
                            </x-ui.field>
                            <x-ui.field label="Status" :error="$errors->first('father_status')">
                                <x-ui.select name="father_status" :options="['Masih Hidup' => 'Masih Hidup', 'Sudah Meninggal' => 'Sudah Meninggal']" :selected="old('father_status')" />
                            </x-ui.field>
                            <x-ui.field label="NIK" :error="$errors->first('father_nik')">
                                <x-ui.input name="father_nik" :value="old('father_nik')" maxlength="16" />
                            </x-ui.field>
                            <x-ui.field label="Pendidikan" :error="$errors->first('father_education')">
                                <x-ui.select name="father_education" :options="['0' => 'Tidak Sekolah', '1' => 'SD', '2' => 'SMP', '3' => 'SMA', '6' => 'D3', '7' => 'S1', '8' => 'S2']" :selected="old('father_education')" placeholder="—" />
                            </x-ui.field>
                            <x-ui.field label="Pekerjaan" :error="$errors->first('father_job')">
                                <x-ui.select name="father_job" :options="['01' => 'Tidak Bekerja', '03' => 'PNS', '04' => 'TNI/Polri', '05' => 'Guru/Dosen', '06' => 'Swasta', '07' => 'Wiraswasta', '12' => 'Pedagang', '18' => 'Lainnya']" :selected="old('father_job')" placeholder="—" />
                            </x-ui.field>
                            <x-ui.field label="HP" :error="$errors->first('father_phone')">
                                <x-ui.input name="father_phone" :value="old('father_phone')" maxlength="20" />
                            </x-ui.field>
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <p class="sm:col-span-2 pt-1 text-xs font-bold uppercase tracking-wide text-ink-soft">Ibu</p>
                            <x-ui.field label="Nama Ibu" required :error="$errors->first('mother_name')">
                                <x-ui.input name="mother_name" :value="old('mother_name')" required maxlength="100" />
                            </x-ui.field>
                            <x-ui.field label="Status" :error="$errors->first('mother_status')">
                                <x-ui.select name="mother_status" :options="['Masih Hidup' => 'Masih Hidup', 'Sudah Meninggal' => 'Sudah Meninggal']" :selected="old('mother_status')" />
                            </x-ui.field>
                            <x-ui.field label="NIK" :error="$errors->first('mother_nik')">
                                <x-ui.input name="mother_nik" :value="old('mother_nik')" maxlength="16" />
                            </x-ui.field>
                            <x-ui.field label="Pendidikan" :error="$errors->first('mother_education')">
                                <x-ui.select name="mother_education" :options="['0' => 'Tidak Sekolah', '1' => 'SD', '2' => 'SMP', '3' => 'SMA', '6' => 'D3', '7' => 'S1', '8' => 'S2']" :selected="old('mother_education')" placeholder="—" />
                            </x-ui.field>
                            <x-ui.field label="Pekerjaan" :error="$errors->first('mother_job')">
                                <x-ui.select name="mother_job" :options="['01' => 'Tidak Bekerja', '03' => 'PNS', '04' => 'TNI/Polri', '05' => 'Guru/Dosen', '06' => 'Swasta', '07' => 'Wiraswasta', '12' => 'Pedagang', '18' => 'Lainnya']" :selected="old('mother_job')" placeholder="—" />
                            </x-ui.field>
                            <x-ui.field label="Penghasilan" :error="$errors->first('mother_income')">
                                <x-ui.select name="mother_income" :options="['< Rp500rb' => '< Rp500rb', 'Rp500rb-1jt' => 'Rp500rb–1jt', 'Rp1jt-2jt' => 'Rp1jt–2jt', 'Rp2jt-3jt' => 'Rp2jt–3jt', 'Rp3jt-5jt' => 'Rp3jt–5jt', '> Rp5jt' => '> Rp5jt']" :selected="old('mother_income')" placeholder="—" />
                            </x-ui.field>
                            <x-ui.field label="HP" :error="$errors->first('mother_phone')">
                                <x-ui.input name="mother_phone" :value="old('mother_phone')" maxlength="20" />
                            </x-ui.field>
                        </div>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <p class="sm:col-span-3 pt-1 text-xs font-bold uppercase tracking-wide text-ink-soft">Wali (apabila berbeda dengan orang tua)</p>
                            <x-ui.field label="Nama Wali" :error="$errors->first('guardian_name')">
                                <x-ui.input name="guardian_name" :value="old('guardian_name')" maxlength="100" />
                            </x-ui.field>
                            <x-ui.field label="NIK Wali" :error="$errors->first('guardian_nik')">
                                <x-ui.input name="guardian_nik" :value="old('guardian_nik')" maxlength="16" />
                            </x-ui.field>
                            <x-ui.field label="Nomor HP Wali" :error="$errors->first('guardian_phone')">
                                <x-ui.input name="guardian_phone" :value="old('guardian_phone')" maxlength="20" />
                            </x-ui.field>
                        </div>
                    </div>
                </x-ui.sheet>
            </div>

            {{-- ══ STEP 4: Dokumen & Kirim ══ --}}
            <div x-show="step === 4" x-cloak x-transition:enter="transition ease-[cubic-bezier(0.16,1,0.3,1)] duration-300 motion-reduce:transition-none" x-transition:enter-start="opacity-0 translate-y-3 motion-reduce:opacity-100 motion-reduce:translate-y-0" x-transition:enter-end="opacity-100 translate-y-0">
                <x-ui.sheet title="D. Dokumen & Persetujuan" subtitle="Berikan tautan yang hanya dapat diakses panitia penerimaan">
                    <div class="space-y-5">
                        <x-ui.field label="Surat Rekomendasi Madrasah" required hint="Wajib — rekomendasi dari madrasah asal untuk siswa bersangkutan." :error="$errors->first('scanned_rekomendasi')">
                            <x-ui.input name="scanned_rekomendasi" placeholder="https://drive.google.com/…" :value="old('scanned_rekomendasi')" required maxlength="500" />
                        </x-ui.field>
                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <x-ui.field label="Rapor / Transkrip Nilai" :error="$errors->first('scanned_rapor')">
                                <x-ui.input name="scanned_rapor" placeholder="https://drive.google.com/…" :value="old('scanned_rapor')" maxlength="500" />
                            </x-ui.field>
                            <x-ui.field label="Kartu Keluarga (KK)" :error="$errors->first('scanned_kk')">
                                <x-ui.input name="scanned_kk" placeholder="https://drive.google.com/…" :value="old('scanned_kk')" maxlength="500" />
                            </x-ui.field>
                            <x-ui.field label="KK Wali (opsional)" :error="$errors->first('scanned_kk_wali')">
                                <x-ui.input name="scanned_kk_wali" placeholder="https://drive.google.com/…" :value="old('scanned_kk_wali')" maxlength="500" />
                            </x-ui.field>
                            <x-ui.field label="Akta Kelahiran" :error="$errors->first('scanned_akta')">
                                <x-ui.input name="scanned_akta" placeholder="https://drive.google.com/…" :value="old('scanned_akta')" maxlength="500" />
                            </x-ui.field>
                            <x-ui.field label="Ijazah / SKL (opsional)" :error="$errors->first('scanned_ijazah')">
                                <x-ui.input name="scanned_ijazah" placeholder="https://drive.google.com/…" :value="old('scanned_ijazah')" maxlength="500" />
                            </x-ui.field>
                            <x-ui.field label="Pas Foto" :error="$errors->first('scanned_photo')">
                                <x-ui.input name="scanned_photo" placeholder="https://drive.google.com/…" :value="old('scanned_photo')" maxlength="500" />
                            </x-ui.field>
                        </div>
                        <x-ui.field label="Persetujuan orang tua/wali" required :error="$errors->first('privacy_consent')">
                            <label class="flex items-start gap-3 rounded-control bg-paper/70 p-4 ring-1 ring-inset ring-rule-strong">
                                <input type="checkbox" name="privacy_consent" value="1" required {{ old('privacy_consent') ? 'checked' : '' }} class="mt-1 size-4 shrink-0 rounded border-rule-strong text-primary focus:ring-primary">
                                <span class="text-sm leading-relaxed text-ink">Saya orang tua/wali menyetujui penggunaan data untuk proses siswa pindahan dan telah membaca <a href="{{ route('publik.privasi') }}" target="_blank" rel="noopener" class="font-bold text-primary-strong underline underline-offset-2">Pemberitahuan Privasi</a>. Jangan gunakan tautan berkas dengan akses publik.</span>
                            </label>
                        </x-ui.field>
                    </div>
                </x-ui.sheet>
            </div>

            {{-- Navigasi langkah --}}
            <div class="sticky bottom-0 z-10 -mx-4 mt-6 flex items-center justify-between gap-3 border-t border-rule-strong/60 bg-paper/95 px-4 py-3 backdrop-blur sm:static sm:mx-0 sm:border-0 sm:bg-transparent sm:px-0 sm:py-0 sm:backdrop-blur-none">
                <x-ui.button variant="ghost" icon="arrow-left" type="button" x-show="step > 1" x-cloak @click="step--">Sebelumnya</x-ui.button>
                <x-ui.button variant="primary" icon="arrow-right" iconRight="check" type="button" x-show="step < totalSteps" x-cloak @click="step++">Lanjut</x-ui.button>
                <x-ui.button variant="success" icon="check" type="submit" x-show="step === totalSteps" x-cloak>Kirim Pendaftaran</x-ui.button>
            </div>
        </form>
    </div>
</x-layouts.publik>
