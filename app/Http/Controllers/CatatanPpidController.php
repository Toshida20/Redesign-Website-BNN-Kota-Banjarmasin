<?php

namespace App\Http\Controllers;

use App\Models\PpidNote;
use App\Models\PpidReport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CatatanPpidController extends Controller
{
    public function store(Request $request, PpidReport $report): JsonResponse
    {
        $validated = $request->validate([
            'body' => 'required|string|max:2000',
            'quote' => 'nullable|required_with:mark_start,mark_end|string|max:1000',
            'mark_start' => 'nullable|required_with:quote,mark_end|integer|min:0',
            'mark_end' => 'nullable|required_with:quote,mark_start|integer|min:1',
            'mark_target' => 'nullable|string|in:body',
        ]);

        $adaTanda = isset($validated['quote'], $validated['mark_start'], $validated['mark_end']);
        if ($adaTanda && $validated['mark_end'] <= $validated['mark_start']) {
            return response()->json(['message' => 'Rentang tanda tidak valid.'], 422);
        }

        $note = PpidNote::create([
            'ppid_report_id' => $report->id,
            'user_id' => Auth::id(),
            'body' => $validated['body'],
            'quote' => $adaTanda ? $validated['quote'] : null,
            'mark_start' => $adaTanda ? $validated['mark_start'] : null,
            'mark_end' => $adaTanda ? $validated['mark_end'] : null,
            'mark_target' => 'body',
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
                'mark_image' => null,
                'mark_active' => $note->tandaAktif($report),
                'time' => $note->created_at?->toIso8601String(),
                'resolved' => $note->resolved_at !== null,
                'author_name' => $note->user?->name,
                'author_label' => CatatanPosController::labelPeran($note->user),
                'avatar_url' => asset('images/assets/public/logo/bnn-250x250.avif'),
            ],
        ], 201);
    }

    public function selesai(PpidReport $report, PpidNote $note): JsonResponse
    {
        abort_unless($note->ppid_report_id === $report->id, 404);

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

    public function update(Request $request, PpidReport $report, PpidNote $note): JsonResponse
    {
        abort_unless($note->ppid_report_id === $report->id, 404);

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $note->update([
            'body' => $validated['body'],
        ]);

        return response()->json([
            'ok' => true,
            'body' => $note->body,
        ]);
    }

    public function destroy(PpidReport $report, PpidNote $note): JsonResponse
    {
        abort_unless($note->ppid_report_id === $report->id, 404);

        $note->delete();

        return response()->json(['ok' => true]);
    }
}
