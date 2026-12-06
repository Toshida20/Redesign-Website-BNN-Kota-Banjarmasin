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
            'mark_target' => 'nullable|string|in:body,title,image,date',
            'mark_image' => 'nullable|string|max:40',
        ]);

        $target = $validated['mark_target'] ?? 'body';
        $adaTanda = $target === 'image' || isset($validated['mark_start'], $validated['mark_end']);
        if ($target !== 'image' && $adaTanda && $validated['mark_end'] <= $validated['mark_start']) {
            return response()->json(['message' => 'Rentang tanda tidak valid.'], 422);
        }
        $tandaTeks = $adaTanda && $target !== 'image';

        $note = ArticleNote::create([
            'article_id' => $article->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'quote' => $tandaTeks ? ($validated['quote'] ?? null) : null,
            'mark_start' => $tandaTeks ? $validated['mark_start'] : null,
            'mark_end' => $tandaTeks ? $validated['mark_end'] : null,
            'mark_target' => $adaTanda ? $target : 'body',
            'mark_image' => $target === 'image' ? ($validated['mark_image'] ?? 'andalan') : null,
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
                'mark_target' => $note->mark_target,
                'mark_image' => $note->mark_image,
                'time' => $note->created_at?->toIso8601String(),
                'resolved' => $note->resolved_at !== null,
                'author_name' => $note->user?->name,
                'author_label' => self::labelPeran($note->user),
                'avatar_url' => asset('images/assets/public/logo/bnn-250x250.avif'),
            ],
        ], 201);
    }

    public static function labelPeran($user): string
    {
        $peran = ucfirst(strtolower($user?->role?->name ?? 'staf'));

        return $peran . ' BNNK';
    }

    /**
     * Konfirmasi manual author bahwa revisi yang ditandai admin sudah dikerjakan.
     * Statusnya permanen dan terlihat oleh semua peran pembuka drawer.
     */
    public function selesai(Article $article, ArticleNote $note): JsonResponse
    {
        abort_unless($note->article_id === $article->id, 404);

        if ($note->resolved_at === null) {
            $note->update([
                'resolved_at' => now(),
                'resolved_by' => Auth::id(),
            ]);
        }

        return response()->json(['ok' => true, 'resolved' => true]);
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
            'mark_target' => 'body',
            'mark_image' => null,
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