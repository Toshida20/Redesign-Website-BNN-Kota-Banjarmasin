@php
    $badges = [];

    if (!empty($ppidEdited)) {
        $badges[] = [
            'variant' => 'diperbarui',
            'icon' => 'fa-solid fa-pen-to-square',
            'count' => null,
            'label' => 'Baru saja diedit',
            'title' => 'Isi kategori ini sudah terisi',
        ];
    } elseif (isset($item) && $item) {
        $notesCount = (int) ($item->notes_count ?? 0);
        if ($notesCount > 0) {
            $badges[] = [
                'variant' => 'catatan',
                'icon' => 'fa-solid fa-file-pen',
                'count' => $notesCount,
                'label' => 'Catatan Baru',
                'title' => $notesCount . ' catatan belum selesai direvisi',
            ];
        }

        if (isset($item->recent_tanggapan_count)) {
            $tanggapanBaruCount = (int) $item->recent_tanggapan_count;
        } elseif ($item instanceof \App\Models\ReportBirokrasi && $item->relationLoaded('tanggapan')) {
            $tanggapanBaruCount = $item->tanggapan
                ->filter(fn ($t) => $t->created_at && $t->created_at->gte(now()->subHours(24)))
                ->count();
        } elseif ($item->relationLoaded('comments')) {
            $tanggapanBaruCount = $item->comments
                ->filter(fn ($c) => $c->created_at && $c->created_at->gte(now()->subHours(24)))
                ->count();
        } else {
            $tanggapanBaruCount = 0;
        }

        if ($tanggapanBaruCount > 0) {
            $badges[] = [
                'variant' => 'tanggapan',
                'icon' => 'fa-solid fa-comments',
                'count' => $tanggapanBaruCount,
                'label' => 'Tanggapan Baru',
                'title' => $tanggapanBaruCount . ' tanggapan baru dalam 24 jam terakhir',
            ];
        }

        if (!empty($item->has_unseen_updated)) {
            $badges[] = [
                'variant' => 'diperbarui',
                'icon' => 'fa-solid fa-arrows-rotate',
                'count' => 1,
                'label' => 'Baru Saja Diperbaharui',
                'title' => 'Baru saja diperbaharui oleh admin',
            ];
        }

        if (!empty($item->has_unseen_published)) {
            $badges[] = [
                'variant' => 'diterbitkan',
                'icon' => 'fa-solid fa-paper-plane',
                'count' => 1,
                'label' => 'Baru Saja Diterbitkan',
                'title' => 'Baru saja diterbitkan oleh admin',
            ];
        }
    }
@endphp

@if(!empty($badges))
    <div class="notification-badge-group">
        @foreach($badges as $badge)
            <button
                type="button"
                class="notification-badge notification-badge--{{ $badge['variant'] }}"
                title="{{ $badge['title'] }}"
                aria-label="{{ $badge['label'] }}"
                aria-expanded="false"
            >
                <span class="notification-badge-icon-wrap">
                    @if(!is_null($badge['count']))
                        <span class="notification-badge-count">{{ $badge['count'] }}</span>
                    @endif
                    <span class="notification-badge-circle">
                        <i class="{{ $badge['icon'] }}" aria-hidden="true"></i>
                    </span>
                </span>
                <span class="notification-badge-pill">
                    <span class="notification-badge-label">{{ $badge['label'] }}</span>
                </span>
            </button>
        @endforeach
    </div>
@endif
