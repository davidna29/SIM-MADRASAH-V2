<?php

namespace App\Http\Controllers\Publik;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\MediaAlbum;
use App\Models\PublicPage;
use App\Models\SchoolAchievement;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $contentLastmod = Carbon::parse(
            collect([
                PublicPage::max('updated_at'),
                Article::max('updated_at'),
                MediaAlbum::max('updated_at'),
                SchoolAchievement::max('updated_at'),
            ])->filter()->max() ?? now()
        );

        $urls = collect([
            ['loc' => route('publik.beranda'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.berita.index'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.agenda.index'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.kalender'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.galeri.index'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.video'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.profil'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.kehidupan'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.prestasi'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.sambutan'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.sejarah'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.visi-misi'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.struktur'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.guru'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.sarpras'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.kontak'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('publik.privasi'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('ppdb.form'), 'lastmod' => $contentLastmod->toAtomString()],
            ['loc' => route('pindahan.form'), 'lastmod' => $contentLastmod->toAtomString()],
        ]);

        $canonicalSlugs = ['beranda', 'profil', 'sambutan', 'sejarah', 'visi-misi', 'kontak', 'kebijakan-privasi', 'sarana-prasarana'];
        $urls = $urls->merge(PublicPage::published()->whereNotIn('slug', $canonicalSlugs)->get(['slug', 'updated_at'])->map(fn (PublicPage $page) => [
            'loc' => route('publik.halaman', $page),
            'lastmod' => $page->updated_at?->toAtomString(),
        ]));

        $urls = $urls->merge(Article::query()
            ->where('status', Article::PUBLISH)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->get(['slug', 'updated_at'])
            ->map(fn (Article $article) => [
                'loc' => route('publik.berita.show', $article),
                'lastmod' => $article->updated_at?->toAtomString(),
            ]));

        $urls = $urls->merge(MediaAlbum::query()
            ->where('status', 'publik')
            ->whereHas('items', fn ($query) => $query->whereNotNull('publication_approved_at')->where(fn ($items) => $items->where('tipe', 'video')->orWhere(fn ($photos) => $photos->where('tipe', 'foto')->where('file_path', 'not like', '%demo-%'))))
            ->get(['slug', 'updated_at'])
            ->map(fn (MediaAlbum $album) => [
                'loc' => route('publik.galeri.show', $album),
                'lastmod' => $album->updated_at?->toAtomString(),
            ]));

        return response()->view('pages.publik.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
