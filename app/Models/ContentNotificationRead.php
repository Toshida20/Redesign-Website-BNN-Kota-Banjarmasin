<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContentNotificationRead extends Model
{
    protected $fillable = [
        'user_id',
        'notifiable_type',
        'notifiable_id',
        'seen_updated_at',
        'seen_published_at',
    ];

    protected function casts(): array
    {
        return [
            'seen_updated_at' => 'datetime',
            'seen_published_at' => 'datetime',
        ];
    }

    /**
     * Tandai notifikasi diperbaharui & diterbitkan sebagai sudah dilihat oleh staf.
     */
    public static function markAsSeen(?User $user, Model $item): void
    {
        if (!$user || !$user->isStaff()) {
            return;
        }

        if (!$item->notif_updated_at && !$item->notif_published_at) {
            return;
        }

        $record = static::firstOrNew([
            'user_id' => $user->id,
            'notifiable_type' => get_class($item),
            'notifiable_id' => $item->id,
        ]);

        if ($item->notif_updated_at) {
            $record->seen_updated_at = $item->notif_updated_at;
        }
        if ($item->notif_published_at) {
            $record->seen_published_at = $item->notif_published_at;
        }

        $record->save();
    }

    /**
     * Tandai seluruh notifikasi diperbaharui & diterbitkan yang aktif sebagai sudah dilihat oleh staf.
     */
    public static function markAllAsSeen(?User $user): void
    {
        if (!$user || !$user->isStaff()) {
            return;
        }

        $articles = Article::whereNotNull('notif_updated_at')
            ->orWhereNotNull('notif_published_at')
            ->get(['id', 'notif_updated_at', 'notif_published_at']);

        foreach ($articles as $article) {
            static::markAsSeen($user, $article);
        }

        $laporans = ReportBirokrasi::whereNotNull('notif_updated_at')
            ->orWhereNotNull('notif_published_at')
            ->get(['id', 'notif_updated_at', 'notif_published_at']);

        foreach ($laporans as $laporan) {
            static::markAsSeen($user, $laporan);
        }

        $ppids = PpidCategory::whereNotNull('notif_updated_at')
            ->orWhereNotNull('notif_published_at')
            ->get(['id', 'notif_updated_at', 'notif_published_at']);

        foreach ($ppids as $ppid) {
            static::markAsSeen($user, $ppid);
        }
    }

    /**
     * Pasang flag has_unseen_updated dan has_unseen_published ke koleksi item tanpa N+1.
     */
    public static function attachUnreadFlags(?User $user, iterable $items): void
    {
        $source = $items instanceof \Illuminate\Contracts\Pagination\Paginator
            ? $items->getCollection()
            : $items;
        $itemsList = collect($source)->filter(fn ($item) => $item instanceof Model);
        if ($itemsList->isEmpty()) {
            return;
        }

        $readsByKey = collect();
        if ($user) {
            $byType = $itemsList->groupBy(fn ($item) => get_class($item));
            foreach ($byType as $type => $group) {
                $ids = $group->pluck('id')->all();
                $records = static::where('user_id', $user->id)
                    ->where('notifiable_type', $type)
                    ->whereIn('notifiable_id', $ids)
                    ->get();

                foreach ($records as $rec) {
                    $readsByKey->put($type . ':' . $rec->notifiable_id, $rec);
                }
            }
        }

        foreach ($itemsList as $item) {
            $read = $readsByKey->get(get_class($item) . ':' . $item->id);

            $item->has_unseen_updated = (bool) (
                $item->notif_updated_at
                && (!$read || !$read->seen_updated_at || $read->seen_updated_at->lt($item->notif_updated_at))
            );

            $item->has_unseen_published = (bool) (
                $item->notif_published_at
                && (!$read || !$read->seen_published_at || $read->seen_published_at->lt($item->notif_published_at))
            );
        }
    }
}
