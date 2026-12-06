<?php

namespace Tests\Unit;

use App\Support\KontenAman;
use PHPUnit\Framework\TestCase;

class KontenAmanTest extends TestCase
{
    public function test_atribut_contenteditable_ikut_tag_dibuang(): void
    {
        $html = '<div class="lhkpn-accordion-toggle" role="button" tabindex="0" contenteditable="false">'
            . '<span class="lhkpn-accordion-tahun" contenteditable="true">Masukkan Judul</span></div>';

        $hasil = KontenAman::saring($html);

        $this->assertStringNotContainsString('contenteditable', $hasil);
        $this->assertStringContainsString('role="button"', $hasil);
        $this->assertStringContainsString('tabindex="0"', $hasil);
        $this->assertStringContainsString('Masukkan Judul', $hasil);
    }

    public function test_atribut_tanpa_petik_dan_huruf_kapital_ikut_terbuang(): void
    {
        $this->assertStringNotContainsString(
            'contenteditable',
            KontenAman::saring('<div CONTENTEDITABLE=false data-x="1">Isi</div>')
        );
    }

    public function test_kata_contenteditable_di_dalam_teks_tidak_terhapus(): void
    {
        $teks = '<p>Artikel ini membahas atribut contenteditable pada HTML.</p>';

        $this->assertSame($teks, KontenAman::saring($teks));
    }
}
