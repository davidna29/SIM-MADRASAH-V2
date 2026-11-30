@php
    use App\Models\Setting;
    use Illuminate\Support\Facades\Storage;

    $schoolName = Setting::get('madrasah_name', 'Madrasah');
    $home = url('/');
    $logoPath = Setting::get('madrasah_logo');
    $logoUrl = $logoPath && Storage::disk('public')->exists($logoPath)
        ? Storage::disk('public')->url($logoPath)
        : (file_exists(public_path('storage/settings/favicon.png')) ? asset('storage/settings/favicon.png') : null);
    $imagePath = Setting::get('beranda_hero_group');
    $imageUrl = $imagePath && Storage::disk('public')->exists($imagePath)
        ? Storage::disk('public')->url($imagePath)
        : $logoUrl;

    $sameAs = collect([
        Setting::get('madrasah_instagram'),
        Setting::get('madrasah_facebook'),
        Setting::get('madrasah_youtube'),
        Setting::get('madrasah_tiktok'),
    ])->filter()->values()->all();

    $schema = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => ['School', 'EducationalOrganization'],
                '@id' => $home.'#school',
                'name' => $schoolName,
                'alternateName' => [
                    'MIS NU Palangka Raya',
                    'MI NU Palangka Raya',
                    'MI Nahdlatul Ulama Palangka Raya',
                ],
                'url' => $home,
                'logo' => $logoUrl,
                'image' => $imageUrl,
                'description' => Setting::get('madrasah_tagline') ?: 'Madrasah Ibtidaiyah Nahdlatul Ulama Palangka Raya.',
                'telephone' => Setting::get('madrasah_phone'),
                'email' => Setting::get('madrasah_email'),
                'foundingDate' => Setting::get('madrasah_tahun_berdiri', '1975'),
                'address' => [
                    '@type' => 'PostalAddress',
                    'streetAddress' => Setting::get('madrasah_jalan'),
                    'addressLocality' => Setting::get('madrasah_kabupaten'),
                    'addressRegion' => Setting::get('madrasah_provinsi'),
                    'postalCode' => Setting::get('madrasah_kode_pos'),
                    'addressCountry' => 'ID',
                ],
                'identifier' => collect([
                    Setting::get('madrasah_nsm') ? ['@type' => 'PropertyValue', 'propertyID' => 'NSM', 'value' => Setting::get('madrasah_nsm')] : null,
                    Setting::get('madrasah_npsn') ? ['@type' => 'PropertyValue', 'propertyID' => 'NPSN', 'value' => Setting::get('madrasah_npsn')] : null,
                ])->filter()->values()->all(),
                'sameAs' => $sameAs,
                'parentOrganization' => [
                    '@type' => 'Organization',
                    'name' => Setting::get('madrasah_nama_yayasan') ?: Setting::get('madrasah_naungan'),
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $home.'#website',
                'url' => $home,
                'name' => $schoolName,
                'inLanguage' => 'id-ID',
                'publisher' => ['@id' => $home.'#school'],
            ],
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
