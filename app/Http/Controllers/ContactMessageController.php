<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use Illuminate\Http\Request;

/**
 * CRUD pesan dari form kontak di halaman publik.
 * Dipisah dari MessageController (komentar berita).
 */
class ContactMessageController extends Controller
{
    public function index(Request $request)
    {
        $status = (string) $request->query('status', 'semua');
        $q = trim((string) $request->query('q', ''));

        $messages = Contact::query()
            ->when($status === 'belum', fn ($query) => $query->whereNull('read_at'))
            ->when($status === 'dibaca', fn ($query) => $query->whereNotNull('read_at'))
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('email', 'like', "%{$q}%")
                        ->orWhere('subject', 'like', "%{$q}%")
                        ->orWhere('message', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        $unread = Contact::whereNull('read_at')->count();
        $total = Contact::count();

        return view('admin.pesan-kontak.index', compact('messages', 'unread', 'total', 'status', 'q'));
    }

    public function show($id)
    {
        $message = Contact::findOrFail($id);

        if (!$message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return view('admin.pesan-kontak.show', compact('message'));
    }

    public function toggleRead($id)
    {
        $message = Contact::findOrFail($id);
        $message->update(['read_at' => $message->read_at ? null : now()]);

        return redirect()
            ->back()
            ->with('success', $message->read_at ? 'Pesan ditandai sudah dibaca.' : 'Pesan ditandai belum dibaca.');
    }

    public function markAllRead()
    {
        $updated = Contact::whereNull('read_at')->update(['read_at' => now()]);

        return redirect()
            ->route('admin.pesan-kontak.index')
            ->with('success', "{$updated} pesan kontak ditandai sudah dibaca.");
    }

    public function destroy($id)
    {
        Contact::findOrFail($id)->delete();

        return redirect()
            ->route('admin.pesan-kontak.index')
            ->with('success', 'Pesan kontak berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:contacts,id',
        ], [
            'ids.required' => 'Pilih minimal satu pesan yang ingin dihapus.',
            'ids.min' => 'Pilih minimal satu pesan yang ingin dihapus.',
        ]);

        $deleted = Contact::whereIn('id', $data['ids'])->delete();

        return redirect()
            ->route('admin.pesan-kontak.index')
            ->with('success', "{$deleted} pesan kontak berhasil dihapus.");
    }
}
