<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Comment::with(['berita', 'parent'])
            ->withCount('replies')
            ->latest()
            ->get();

        $unread = $messages->whereNull('read_at')->count();

        return view('admin.pesan.index', compact('messages', 'unread'));
    }

    public function show($id)
    {
        $message = Comment::with(['berita', 'parent', 'replies.replies'])->findOrFail($id);

        if (!$message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return view('admin.pesan.show', compact('message'));
    }

    public function reply(Request $request, $id)
    {
        $parent = Comment::findOrFail($id);

        $data = $request->validate([
            'komentar' => 'required|string|max:2000',
        ], [
            'komentar.required' => 'Isi balasan wajib diisi.',
            'komentar.max' => 'Balasan maksimal 2000 karakter.',
        ]);

        Comment::create([
            'berita_id' => $parent->berita_id,
            'parent_id' => $parent->id,
            'nama' => auth()->user()->name,
            'email' => auth()->user()->email,
            'komentar' => $data['komentar'],
            'read_at' => now(),
        ]);

        if (!$parent->read_at) {
            $parent->update(['read_at' => now()]);
        }

        return redirect()->route('admin.pesan.show', ['id' => $parent->id])
            ->with('success', 'Balasan komentar berhasil dikirim.');
    }

    public function toggleRead($id)
    {
        $message = Comment::findOrFail($id);
        $message->update(['read_at' => $message->read_at ? null : now()]);

        return redirect()->route('admin.pesan.index')->with('success', 'Status komentar diperbarui.');
    }

    public function markAllRead()
    {
        Comment::whereNull('read_at')->update(['read_at' => now()]);

        return redirect()->route('admin.pesan.index')->with('success', 'Semua komentar ditandai sudah dibaca.');
    }

    public function destroy($id)
    {
        Comment::findOrFail($id)->delete();

        return redirect()->route('admin.pesan.index')->with('success', 'Komentar berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|exists:comments,id',
        ], [
            'ids.required' => 'Pilih minimal satu komentar yang ingin dihapus.',
            'ids.min' => 'Pilih minimal satu komentar yang ingin dihapus.',
        ]);

        $deleted = Comment::whereIn('id', $data['ids'])->delete();

        return redirect()->route('admin.pesan.index')->with('success', "{$deleted} komentar berhasil dihapus.");
    }
}
