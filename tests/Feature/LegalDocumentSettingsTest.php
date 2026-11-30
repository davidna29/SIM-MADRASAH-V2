<?php

namespace Tests\Feature;

use App\Models\PublicPage;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LegalDocumentSettingsTest extends TestCase
{
    use RefreshDatabase;

    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'madrasah_name' => 'Madrasah Ibtidaiyah Nahdlatul Ulama',
            'madrasah_jenjang' => 'MI',
            'madrasah_status' => 'swasta',
            'madrasah_akreditasi' => 'terakreditasi',
            'madrasah_nilai_akreditasi' => 'A',
        ], $overrides);
    }

    public function test_admin_uploads_legal_pdfs_to_private_disk(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($admin)
            ->put(route('pengaturan.update'), $this->payload([
                'madrasah_file_akreditasi' => UploadedFile::fake()->create('akreditasi.pdf', 300, 'application/pdf'),
                'madrasah_file_nsm' => UploadedFile::fake()->create('nsm.pdf', 200, 'application/pdf'),
                'madrasah_file_ijop' => UploadedFile::fake()->create('ijop.pdf', 200, 'application/pdf'),
                'madrasah_file_akta_kemenkumham' => UploadedFile::fake()->create('akta.pdf', 7000, 'application/pdf'),
            ]))
            ->assertRedirect();

        Storage::disk('local')->assertExists('legalitas/sertifikat-akreditasi.pdf');
        Storage::disk('local')->assertExists('legalitas/piagam-nsm.pdf');
        Storage::disk('local')->assertExists('legalitas/izin-operasional.pdf');
        Storage::disk('local')->assertExists('legalitas/akta-notaris-sk-kemenkumham.pdf');
        $this->assertSame('legalitas/piagam-nsm.pdf', Setting::get('madrasah_file_nsm'));
    }

    public function test_legal_documents_require_login_to_download(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('legalitas/piagam-nsm.pdf', '%PDF-1.4 test');
        Setting::set('madrasah_file_nsm', 'legalitas/piagam-nsm.pdf');

        $this->get(route('legalitas.unduh', 'nsm'))->assertRedirect(route('login'));

        $user = User::factory()->create(['role' => 'guru']);
        $response = $this->actingAs($user)->get(route('legalitas.unduh', 'nsm'));

        $response->assertOk();
        $this->assertStringContainsString('attachment', (string) $response->headers->get('content-disposition'));
    }

    public function test_profil_shows_legal_identity_and_gated_documents(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('legalitas/sertifikat-akreditasi.pdf', '%PDF-1.4 test');
        Setting::set('madrasah_file_akreditasi', 'legalitas/sertifikat-akreditasi.pdf');
        Setting::set('madrasah_nomor_akreditasi', 'PA.00183/62/2024');
        Setting::set('madrasah_berlaku_akreditasi', '2029-12-31');
        Setting::set('madrasah_email', 'misnu381@gmail.com');
        Setting::set('madrasah_nsm', '111262710006');
        Setting::set('madrasah_npsn', '60722774');

        PublicPage::create([
            'slug' => 'profil',
            'title' => 'Profil Madrasah',
            'body' => 'Profil singkat.',
            'status' => PublicPage::PUBLISHED,
        ]);

        $this->get(route('publik.profil'))
            ->assertOk()
            ->assertSee('Dokumen Legalitas')
            ->assertSee('Sertifikat Akreditasi')
            ->assertSee('PA.00183/62/2024')
            ->assertSee('Masuk untuk mengunduh')
            ->assertSee('misnu381@gmail.com')
            ->assertSee(route('legalitas.unduh', 'akreditasi'), false);
    }

    public function test_non_pdf_document_is_rejected_and_replacement_deletes_old_file(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($admin)
            ->put(route('pengaturan.update'), $this->payload([
                'madrasah_file_akreditasi' => UploadedFile::fake()->image('akreditasi.jpg'),
            ]))
            ->assertSessionHasErrors('madrasah_file_akreditasi');

        $this->actingAs($admin)->put(route('pengaturan.update'), $this->payload([
            'madrasah_file_akreditasi' => UploadedFile::fake()->create('lama.pdf', 100, 'application/pdf'),
        ]));

        $this->actingAs($admin)->put(route('pengaturan.update'), $this->payload([
            'madrasah_file_akreditasi' => UploadedFile::fake()->create('baru.pdf', 100, 'application/pdf'),
        ]));

        $this->assertCount(1, Storage::disk('local')->files('legalitas'));
    }

    public function test_admin_uploads_hero_photos(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($admin)
            ->put(route('pengaturan.update'), $this->payload([
                'beranda_hero_kamad' => UploadedFile::fake()->image('kamad.jpg', 400, 600),
                'beranda_hero_group' => UploadedFile::fake()->image('guru.jpg', 1200, 500),
            ]))
            ->assertRedirect();

        Storage::disk('public')->assertExists('settings/beranda/kepala-madrasah.jpg');
        Storage::disk('public')->assertExists('settings/beranda/guru-bersama.jpg');
    }
}
