<?php

namespace App\Support;

/**
 * Penyangga konten TinyMCE sebelum dibaca publik.
 *
 * Judul poster akordeon diberi contenteditable="true" supaya author bisa mengetik
 * langsung di dalam iframe editor. Atribut itu ikut tersimpan di kolom content, dan
 * bila dilepas apa adanya ke halaman, judul poster jadi bisa diubah oleh siapa pun yang
 * membukanya. Jadi atributnya dibuang saat render — pratinjau, terbitan, dan draf
 * otomatis ikut aman tanpa perlu menulis ulang isi database.
 */
class KontenAman
{
    public static function saring(?string $html): string
    {
        // Hanya dibedah di dalam tag, supaya kata "contenteditable" yang memang ditulis
        // author sebagai teks di artikel tidak ikut terhapus.
        return preg_replace_callback(
            '/<[a-zA-Z][^>]*>/',
            fn (array $tag): string => preg_replace(
                '/\s+contenteditable(?:\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+))?/i',
                '',
                $tag[0]
            ),
            (string) $html
        ) ?? '';
    }
}
