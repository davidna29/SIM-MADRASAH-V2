<?php

namespace Tests\Feature;

use App\Models\SchoolAchievement;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MisnuSchoolAchievementImportTest extends TestCase
{
    use RefreshDatabase;

    protected function csv(string $contents): string
    {
        $path = tempnam(sys_get_temp_dir(), 'prestasi').'.csv';
        file_put_contents($path, $contents);

        return $path;
    }

    public function test_import_normalizes_deduplicates_and_is_idempotent(): void
    {
        $path = $this->csv("tahun,nama_siswa,kelas,kegiatan,tingkat,peringkat,penyelenggara\n".
            "Tahun 2023,Aqila Mutammima,,Tahfidz Juz 30,Provinsi Kalimantan Tengah,Juara 1,Gema Ramadhan\n".
            "Tahun 2023,Aqila Mutammima,,Tahfidz Juz 30,Provinsi Kalimantan Tengah,Juara 1,Gema Ramadhan Lain\n".
            "1980,Kelompok,,Nasyid,Kota P.Raya,Juara I,\n".
            "2024,\"Erna,S.AgSiti Istikharoh,S.Pd\",,Penilaian Pengelolaan BOS,MI Se-Kota Palangka Raya,Terbaik I,Kemenag\n"
        );

        $this->artisan('misnu:import-prestasi-arsip', ['--file' => $path])->assertSuccessful();

        $this->assertSame(3, SchoolAchievement::count());

        $aqila = SchoolAchievement::where('year', 2023)->firstOrFail();
        $this->assertSame('Aqila Mutammima', $aqila->participant_name);
        $this->assertSame('Juara I', $aqila->rank);
        $this->assertSame('keagamaan', $aqila->category);
        $this->assertSame('provinsi', $aqila->level);
        $this->assertSame('juara_1', $aqila->rank_group);

        $kelompok = SchoolAchievement::where('year', 1980)->firstOrFail();
        $this->assertNull($kelompok->participant_name);
        $this->assertSame('kelompok', $kelompok->participant_type);
        $this->assertSame('seni', $kelompok->category);

        $guru = SchoolAchievement::where('year', 2024)->firstOrFail();
        $this->assertSame('guru', $guru->participant_type);
        $this->assertStringContainsString('S.Ag.', $guru->participant_name);
        $this->assertStringContainsString('S.Pd.', $guru->participant_name);

        $this->artisan('misnu:import-prestasi-arsip', ['--file' => $path])->assertSuccessful();
        $this->assertSame(3, SchoolAchievement::count());
    }

    public function test_dry_run_does_not_write(): void
    {
        $path = $this->csv("tahun,nama_siswa,kelas,kegiatan,tingkat,peringkat,penyelenggara\n".
            "2024,Siswa,,Olimpiade IPA,Nasional,Medali Emas,KTON\n");

        $this->artisan('misnu:import-prestasi-arsip', ['--file' => $path, '--dry-run' => true])->assertSuccessful();

        $this->assertSame(0, SchoolAchievement::count());
    }
}
