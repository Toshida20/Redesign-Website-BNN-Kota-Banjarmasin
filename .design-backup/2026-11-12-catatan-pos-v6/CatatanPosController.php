<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleNote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatatanPosController extends Controller
{
    /**
     * Hanya admin yang boleh menulis catatan revisi; author & editor membaca saja.
     */
    public function store(Request $request, Article $article): JsonResponse
    {
        $validated = $request->validate([
            'body' => 'required|string|max:2000',
            'quote' => 'nullable|string|max:1000',
            'mark_start' => 'nullable|integer|min:0',
            'mark_end' => 'nullable|integer|min:1',
        ]);

        $adaTanda = isset($validated['mark_start'], $validated['mark_end']);
        if ($adaTanda && $validated['mark_end'] <= $validated['mark_start']) {
            return response()->json(['message' => 'Rentang tanda tidak valid.'], 422);
        }

        $note = ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'quote' => $adaTanda ? ($validated['quote'] ?? null) : null,
            'mark_start' => $adaTanda ? $validated['mark_start'] : null,
            'mark_end' => $adaTanda ? $validated['mark_end'] : null,
        ]);

        $note->load('user.role');

        return response()->json([
            'ok' => true,
            'note' => [
                'id' => $note->id,
                'body' => $note->body,
                'quote' => $note->quote,
                'mark_start' => $note->mark_start,
                'mark_end' => $note->mark_end,
                'author_label' => self::labelPeran($note->user),
                'avatar_url' => asset('images/assets/public/logo/logo-bnn-kota-new.avif'),
            ],
        ], 201);
    }

    public static function labelPeran($user): string
    {
        $peran = ucfirst(strtolower($user?->role?->name ?? 'staf'));

        return $peran . ' BNNK';
    }

    /**
     * Menghapus tanda revisi milik sebuah catatan; isi catatannya sendiri tetap ada.
     */
    public function destroyTanda(Article $article, ArticleNote $note): JsonResponse
    {
        abort_unless($note->article_id === $article->id, 404);

        $note->update([
            'quote' => null,
            'mark_start' => null,
            'mark_end' => null,
        ]);

        return response()->json(['ok' => true]);
    }

    /**
     * Menghapus seluruh chat catatan beserta tandanya pada isi berita.
     */
    public function destroy(Article $article, ArticleNote $note): JsonResponse
    {
        abort_unless($note->article_id === $article->id, 404);

        $note->delete();

        return response()->json(['ok' => true]);
    }
}