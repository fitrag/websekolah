<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\Berita;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\Eskul;
use App\Models\Ivent;
use App\Models\Jurusan;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user && $user->isAdmin()) {
            return view('admin.home', $this->dashboardData());
        }

        if ($user && $user->isUserJurusan()) {
            return redirect()->route('admin.jurusan.index');
        }

        abort(403, 'Akun Anda belum memiliki level akses yang valid.');
    }

    private function dashboardData(): array
    {
        $stats = [
            'berita'   => Berita::count(),
            'publish'  => Berita::where('status', 'publish')->count(),
            'pending'  => Berita::where('status', 'pending')->count(),
            'views'    => (int) Berita::sum('views'),
            'likes'    => (int) Berita::sum('likes'),
            'event'    => Ivent::count(),
            'eskul'    => Eskul::count(),
            'alumni'   => Alumni::count(),
            'jurusan'  => Jurusan::count(),
            'komentar' => Comment::count(),
            'pesan'    => Contact::count(),
        ];

        // Berita per bulan (6 bulan terakhir)
        $start = Carbon::now()->startOfMonth()->subMonths(5);
        $perBulan = Berita::where('created_at', '>=', $start)
            ->get(['created_at'])
            ->groupBy(fn ($b) => $b->created_at->format('Y-m'));

        $chartBulanLabel = [];
        $chartBulanData  = [];
        for ($i = 0; $i < 6; $i++) {
            $m = $start->copy()->addMonths($i);
            $chartBulanLabel[] = $m->translatedFormat('M Y');
            $chartBulanData[]  = isset($perBulan[$m->format('Y-m')]) ? $perBulan[$m->format('Y-m')]->count() : 0;
        }

        // Berita per kategori
        $kategori = Category::withCount('berita')->orderByDesc('berita_count')->get();
        $chartKategoriLabel = $kategori->pluck('name')->values();
        $chartKategoriData  = $kategori->pluck('berita_count')->values();

        $beritaPopuler = Berita::with('kategori')->orderByDesc('views')->take(5)->get();
        $pesanTerbaru  = Contact::latest()->take(5)->get();
        $eventMendatang = Ivent::where('status', 'publish')
            ->where('tgl', '>=', Carbon::now()->startOfDay())
            ->orderBy('tgl')->take(4)->get();
        $komentarTerbaru = Comment::with('berita')->latest()->take(5)->get();

        return compact(
            'stats',
            'chartBulanLabel',
            'chartBulanData',
            'chartKategoriLabel',
            'chartKategoriData',
            'beritaPopuler',
            'pesanTerbaru',
            'eventMendatang',
            'komentarTerbaru'
        );
    }
}
