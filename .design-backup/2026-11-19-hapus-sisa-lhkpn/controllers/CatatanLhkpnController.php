<?php

namespace App\Http\Controllers;

use App\Models\ReportNote;
use App\Models\StatisticReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatatanLhkpnController extends Controller
{
    /**
     * Catatan revisi internal pada laporan LHKPN. Menulis hanya admin;
     * author & editor membuka drawer yang sama dalam mode baca.
     */
    public function store(Request $request, StatisticReport $report): JsonResponse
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
        $tandaGambar = $target === 'image';
        $adaTanda = $tandaGambar || isset($validated['mark_start'], $validated['mark_end']);
        if (!$tandaGambar && $adaTanda && $validated['mark_end'] <= $validated['mark_start']) {
            return response()->json(['message' => 'Rentang tanda tidak valid.'], 422);
        }
        $tandaTeks = $adaTanda && !$tandaGambar;
        $imageKey = $tandaGambar ? ($validated['mark_image'] ?? 'andalan') : null;
        $source = $tandaGambar ? ReportNote::sumberGambar($report, 'image', $imageKey) : null;
        if ($tandaGambar && $source === null) {
            return response()->json(['message' => 'Gambar yang ditandai tidak tersedia pada laporan ini.'], 422);
        }

        $note = ReportNote::create([
            'statistic_report_id' => $report->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'quote' => $tandaTeks ? ($validated['quote'] ?? null) : null,
            'mark_start' => $tandaTeks ? $validated['mark_start'] : null,
            'mark_end' => $tandaTeks ? $validated['mark_end'] : null,
            'mark_target' => $adaTanda ? $target : 'body',
            'mark_image' => $imageKey,
            'mark_source' => $source,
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
                'mark_active' => $note->tandaAktif($report),
                'time' => $note->created_at?->toIso8601String(),
                'resolved' => $note->resolved_at !== null,
                'author_name' => $note->user?->name,
                'author_label' => CatatanPosController::labelPeran($note->user),
                'avatar_url' => asset('images/assets/public/logo/bnn-250x250.avif'),
            ],
        ], 201);
    }

    /**
     * Konfirmasi manual author bahwa revisi yang ditandai admin sudah dikerjakan.
     */
    public function selesai(StatisticReport $report, ReportNote $note): JsonResponse
    {
        abort_unless($note->statistic_report_id === $report->id, 404);

        if ($note->resolved_at === null) {
            if (!$note->punyaTanda() || $note->tandaAktif($report)) {
                return response()->json(['message' => 'Bagian yang ditandai belum berubah. Perbaiki revisi sebelum menandainya selesai.'], 422);
            }
            $note->update([
                'resolved_at' => now(),
                'resolved_by' => Auth::id(),
            ]);
        }

        return response()->json(['ok' => true, 'resolved' => true]);
    }

    /**
     * Menghapus seluruh chat catatan beserta tandanya pada isi laporan.
     */
    public function destroy(StatisticReport $report, ReportNote $note): JsonResponse
    {
        abort_unless($note->statistic_report_id === $report->id, 404);

        $note->delete();

        return response()->json(['ok' => true]);
    }
}
