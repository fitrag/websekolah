<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CommentController extends Controller
{
    private const DISPOSABLE_DOMAINS = [
        'example.com', 'example.org', 'example.net', 'test.com', 'localhost',
        'mailinator.com', 'guerrillamail.com', 'tempmail.com', '10minutemail.com',
        'yopmail.com', 'trashmail.com', 'fakeinbox.com', 'sharklasers.com',
    ];

    public function store(Request $request, $berita_id)
    {
        $validator = Validator::make($request->all(), [
            'nama'      => 'required|string|max:255',
            'email'     => ['required', 'string', 'max:255', 'email:rfc,dns', function ($attr, $value, $fail) {
                if ($err = $this->extraEmailError($value)) {
                    $fail($err);
                }
            }],
            'komentar'  => 'required|string|max:2000',
            'parent_id' => 'nullable|integer|exists:comments,id',
        ], [
            'nama.required'     => 'Nama wajib diisi.',
            'nama.max'          => 'Nama maksimal 255 karakter.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Email tidak valid atau domain email tidak aktif/tidak ditemukan.',
            'email.max'         => 'Email maksimal 255 karakter.',
            'komentar.required' => 'Komentar wajib diisi.',
            'komentar.max'      => 'Komentar maksimal 2000 karakter.',
        ]);

        if ($validator->fails()) {
            $anchor = $request->filled('parent_id')
                ? '#comment-' . (int) $request->input('parent_id')
                : '#komentar-form';

            return redirect()->to(url('show/' . $berita_id) . $anchor)
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();

        $comment = Comment::create([
            'berita_id' => $berita_id,
            'parent_id' => $data['parent_id'] ?? null,
            'nama'      => trim($data['nama']),
            'email'     => strtolower(trim($data['email'])),
            'komentar'  => trim($data['komentar']),
        ]);

        return redirect()->to(url('show/' . $berita_id) . '#comment-' . $comment->id)
            ->with('success', 'Komentar Anda telah dikirim.')
            ->with('new_comment_id', $comment->id);
    }

    /**
     * Cek keaslian/validitas email secara real-time (format RFC + domain aktif DNS).
     */
    public function checkEmail(Request $request): JsonResponse
    {
        $email = trim((string) $request->input('email', ''));
        if ($email === '') {
            return response()->json(['valid' => false, 'message' => 'Email wajib diisi.']);
        }

        $validator = Validator::make(['email' => $email], [
            'email' => ['required', 'string', 'max:255', 'email:rfc,dns'],
        ], [
            'email.email' => 'Format email salah atau domain email tidak ditemukan.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'message' => $validator->errors()->first('email'),
            ]);
        }

        if ($err = $this->extraEmailError($email)) {
            return response()->json(['valid' => false, 'message' => $err]);
        }

        return response()->json(['valid' => true, 'message' => 'Email valid dan domain aktif.']);
    }

    private function extraEmailError(string $email): ?string
    {
        $email = strtolower(trim($email));
        $atPos = strrpos($email, '@');
        if ($atPos === false) {
            return 'Format email tidak valid.';
        }

        $domain = substr($email, $atPos + 1);
        if (!str_contains($domain, '.') || strlen($domain) < 4) {
            return 'Domain email tidak valid.';
        }

        if (in_array($domain, self::DISPOSABLE_DOMAINS, true)) {
            return 'Gunakan alamat email asli (bukan email contoh atau sementara).';
        }

        return null;
    }
}
