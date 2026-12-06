    {{-- Editor TinyMCE bersama untuk semua menu postingan (berita, Reformasi Birokrasi, PPID).
         Satu sumber supaya pita, palet warna, penspasian, dan perkakas tabelnya tidak
         lagi berbeda-beda per form. Halaman pemakai boleh menambah dua hal:
         $gayaKontenEkstra (CSS cerminan wadah, ikut ke dalam iframe) dan
         $opsiEditorEkstra (opsi init tambahan, mis. skema akordeon + Font Awesome).
         Fungsi penyetelanEditorEkstra(editor) di halaman pemakai dijalankan di akhir setup. --}}
    @php
        $gayaKontenEkstra = $gayaKontenEkstra ?? '';
        $opsiEditorEkstra = $opsiEditorEkstra ?? new stdClass;
    @endphp

    /**
     * Ubah src gambar apa pun menjadi bentuk akar: "../../storage/x.jpg" dan
     * "http://host:8006/storage/x.jpg" sama-sama menjadi "/storage/x.jpg".
     */
    function srcAkar(nilai) {
        return (nilai || '').replace(/^https?:\/\/[^/]+/i, '').replace(/^(\.\.\/|\.\/)+/, '/');
    }

    function normalisasiSrcGambar(html) {
        return (html || '').replace(/(<img\b[^>]*?\bsrc=["'])([^"']+)(["'])/gi,
            (seluruh, buka, nilai, tutup) => buka + srcAkar(nilai) + tutup);
    }

    // Inisialisasi TinyMCE Editor
    document.addEventListener('DOMContentLoaded', function () {
        restoreWidgetOrder();

        // Gambar lama ada yang tersimpan dengan src relatif (../../storage/...), jadi
        // di halaman berkedalaman lain gambarnya tidak tampil dan disisipkan ulang.
        const areaKonten = document.getElementById('article-editor');
        if (areaKonten) areaKonten.value = normalisasiSrcGambar(areaKonten.value);

        // Iframe editor terpisah dari CSS induk: baca warna tema saat init (tema dipasang pre-paint di <head>).
        const gayaTema = getComputedStyle(document.documentElement);
        const latarEditor = gayaTema.getPropertyValue('--adm-input-bg').trim() || '#ffffff';
        const temaGelap = ['gelap', 'tengah-malam'].includes(document.documentElement.getAttribute('data-admin-theme') || '');
        const teksEditor = temaGelap ? (gayaTema.getPropertyValue('--adm-input-text').trim() || '#f1f5f9') : '#000000';

        // Palet lengkap ala Word: 10 kolom warna tema (baris dasar + lima tingkat
        // terang/gelap) disusul 10 warna standar. Menu sorot memakai 15 warna tetap.
        const BARIS_TEMA = [
            ['FFFFFF', '000000', 'E7E6E6', '44546A', '4472C4', 'ED7D31', 'A5A5A5', 'FFC000', '5B9BD5', '70AD47'],
            ['F2F2F2', '7F7F7F', 'D0CECE', 'D6DCE4', 'D9E2F3', 'FBE4D5', 'EDEDED', 'FFF2CC', 'DEEAF6', 'E2EFD9'],
            ['D9D9D9', '595959', 'AEAAAA', 'ACB9CA', 'B4C6E7', 'F7CBAC', 'DBDBDB', 'FFE599', 'BDD7EE', 'C5E0B3'],
            ['BFBFBF', '3F3F3F', '757070', '8496B0', '8EAADB', 'F4B083', 'C9C9C9', 'FFDB66', '9CC2E5', 'A8D08D'],
            ['808080', '262626', '3B3838', '323F4F', '2F5597', 'C55A11', '7B7B7B', 'BF9000', '2E75B5', '538135'],
            ['404040', '0C0C0C', '171616', '222A35', '1F3864', '833C0B', '525252', '806000', '1F4E78', '375623']
        ];
        const NAMA_TEMA = ['Putih', 'Hitam', 'Abu terang', 'Biru dongker', 'Biru', 'Oranye', 'Abu', 'Kuning emas', 'Biru langit', 'Hijau'];
        const TINGKAT_TEMA = ['', ' lebih terang 80%', ' lebih terang 60%', ' lebih terang 40%', ' lebih gelap 25%', ' lebih gelap 50%'];
        const WARNA_STANDAR = ['C00000', 'FF0000', 'FFC000', 'FFFF00', '92D050', '00B050', '00B0F0', '0070C0', '002060', '7030A0'];
        const NAMA_STANDAR = ['Merah gelap', 'Merah', 'Jingga', 'Kuning', 'Hijau muda', 'Hijau', 'Biru muda', 'Biru', 'Biru tua', 'Ungu'];
        const WARNA_SOROT = ['FFFF00', '00FF00', '00FFFF', 'FF00FF', '0000FF', 'FFA500', 'FF0000', '000080', '008080', '008000', '800080', 'FF69B4', '800000', '808000', '808080', 'C0C0C0', '000000', '00B0F0'];
        const NAMA_SOROT = ['Kuning', 'Hijau', 'Cyan', 'Magenta', 'Biru', 'Oranye', 'Merah', 'Biru dongker', 'Toska', 'Hijau tua', 'Ungu', 'Merah muda', 'Maroon', 'Zaitun', 'Abu-abu', 'Perak', 'Hitam', 'Biru muda'];
        // TinyMCE menolak array objek untuk color_map; processor-nya hanya menerima
        // deret string berpasangan [hex, nama, hex, nama, ...].
        const NAMA_WARNA = {};
        const PALET_WORD = [];
        BARIS_TEMA.forEach(function (barisHex, r) {
            barisHex.forEach(function (hex, c) {
                const nilai = '#' + hex;
                const teks = NAMA_TEMA[c] + TINGKAT_TEMA[r];
                NAMA_WARNA[nilai] = teks;
                PALET_WORD.push(nilai, teks);
            });
        });
        WARNA_STANDAR.forEach(function (hex, i) {
            const nilai = '#' + hex;
            NAMA_WARNA[nilai] = NAMA_STANDAR[i];
            PALET_WORD.push(nilai, NAMA_STANDAR[i]);
        });
        const PALET_SOROT = [];
        WARNA_SOROT.forEach(function (hex, i) {
            const nilai = '#' + hex;
            NAMA_WARNA[nilai] = NAMA_SOROT[i];
            PALET_SOROT.push(nilai, NAMA_SOROT[i]);
        });

        tinymce.init(Object.assign({
            selector: '#article-editor',
            min_height: 560,
            autoresize_bottom_margin: 24,
            menubar: false,
            menu: {
                file: { title: 'Berkas', items: 'newdocument restoredraft | preview | print' },
                edit: { title: 'Sunting', items: 'undo redo | cut copy paste | selectall' },
                view: { title: 'Tampilkan', items: 'code | visualaid visualchars visualblocks | preview fullscreen' },
                insert: { title: 'Masukkan', items: 'image link media inserttable | charmap | pagebreak nonbreaking anchor' },
                format: { title: 'Format', items: 'bold italic underline strikethrough superscript subscript codeformat | styles blocks fontfamily fontsize align lineheight | forecolor backcolor | removeformat' },
                tools: { title: 'Peralatan', items: 'code wordcount' },
                table: { title: 'Tabel', items: 'inserttable | cell row column | tableprops deletetable' }
            },
            plugins: [
                'advlist', 'autolink', 'autoresize', 'lists', 'link', 'image', 'charmap', 'preview',
                'anchor', 'searchreplace', 'visualblocks', 'visualchars', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'help', 'wordcount',
                'pagebreak', 'nonbreaking', 'directionality'
            ],
            // Dua deret ala pita Word: deret 1 = menyunting huruf & warna, deret 2 = paragraf & sisipan.
            toolbar1: 'undo redo selectall | blocks fontfamily fontsize | bold italic underline strikethrough subscript superscript | forecolor backcolor cellwarna | removeformat blockquote | ltr rtl',
            toolbar2: 'lineheight bullist numlist outdent indent | alignleft aligncenter alignright alignjustify | table garistabel | charmap nonbreaking insertdatetime hr | code | searchreplace visualblocks visualchars | help fullscreen',
            block_formats: 'Paragraf=p; Judul 1=h1; Judul 2=h2; Judul 3=h3; Judul 4=h4; Praformat=pre',
            font_family_formats: 'Arial=arial,helvetica,sans-serif;' +
                'Arial Black=arial black,avant garde,sans-serif;' +
                'Calibri=calibri,candara,segoe,segoe ui,optima,arial,sans-serif;' +
                'Cambria=cambria,georgia,serif;' +
                'Candara=candara,calibri,segoe,segoe ui,optima,arial,sans-serif;' +
                'Comic Sans MS=comic sans ms,sans-serif;' +
                'Consolas=consolas,monaco,monospace;' +
                'Courier New=courier new,courier,monospace;' +
                'Franklin Gothic Medium=franklin gothic medium,arial,sans-serif;' +
                'Garamond=garamond,new york,times,serif;' +
                'Georgia=georgia,palatino,serif;' +
                'Impact=impact,chicago,sans-serif;' +
                'Lucida Bright=lucida bright,georgia,serif;' +
                'Lucida Console=lucida console,monaco,monospace;' +
                'Lucida Sans Unicode=lucida sans unicode,lucida grande,sans-serif;' +
                'Palatino Linotype=palatino linotype,book antiqua,palatino,serif;' +
                'Segoe UI=segoe ui,apple-system,blinkmacsystemfont,sans-serif;' +
                'Tahoma=tahoma,arial,helvetica,sans-serif;' +
                'Times New Roman=times new roman,times,serif;' +
                'Trebuchet MS=trebuchet ms,geneva,sans-serif;' +
                'Verdana=verdana,geneva,sans-serif',
            font_size_formats: '8pt 9pt 10pt 11pt 12pt 14pt 16pt 18pt 20pt 22pt 24pt 26pt 28pt 36pt 48pt 72pt',
            line_height_formats: '1.0 1.15 1.5 2.0 2.5 3.0',
            // 10 kolom ala Word: 60 warna tema + 10 standar memenuhi 7 baris penuh,
            // jadi blok "Warna terakhir" selalu mulai di baris baru. Menu sorotan
            // memakai palet tetap 15 warna dengan 5 kolom seperti Word.
            color_map: PALET_WORD,
            color_cols: 10,
            color_map_background: PALET_SOROT,
            color_cols_background: 6,
            color_default_foreground: '#000000',
            // Blok baru selalu membawa spasi Word (1.15, jarak antar paragraf 0).
            // Spasi ditulis inline supaya halaman publik meniru editor, sementara
            // berita lama yang tidak punya style inline tetap seperti aslinya.
            forced_root_block: 'p',
            forced_root_block_attrs: { style: 'line-height: 1.15; margin: 0' },
            content_style: 'body { font-family: Georgia, serif; font-size: 12pt; color: ' + teksEditor + '; background-color: ' + latarEditor + '; text-align: left; line-height: 1.15; }'
                + 'p { margin: 0; }'
                + 'h2, h3, h4 { font-weight: 700; color: #174b83; margin: 20px 0 10px; line-height: 1.25; }'
                + 'ul, ol { padding-left: 40px; margin: 12pt 0; }'
                + 'li { margin: 0; }'
                + 'blockquote { border-left: 4px solid #174b83; background: #f5f8fc; padding: 14px 18px; margin: 12pt 0; font-style: italic; color: #444; }'
                + '.baca-juga { background: #efefef; border-left: 4px solid #174b83; border-radius: 4px; padding: 16px 20px; margin: 22px 0; font-size: 15px; line-height: 1.7; text-align: left; }'
                + '.baca-juga-label { font-weight: 700; color: #1e293b; }'
                + '.baca-juga-link { font-weight: 700; color: #174b83; text-decoration: underline; }'
                + {{ Illuminate\Support\Js::from(file_get_contents(resource_path('css/berita/tabel.css'))) }}
                + {{ Illuminate\Support\Js::from($gayaKontenEkstra) }},
            formats: {
                alignleft: [
                    { selector: 'figure,p,h1,h2,h3,h4,h5,h6,td,th,tr,div,ul,ol,li', styles: { textAlign: 'left' } },
                    { selector: 'img,table', collapsed: false, styles: { float: 'left' } }
                ],
                alignright: [
                    { selector: 'figure,p,h1,h2,h3,h4,h5,h6,td,th,tr,div,ul,ol,li', styles: { textAlign: 'right' } },
                    { selector: 'img,table', collapsed: false, styles: { float: 'right' } }
                ]
            },
            table_default_attributes: { border: '1' },
            table_default_styles: { 'border-collapse': 'collapse', width: '100%' },
            branding: false,
            promotion: false,
            // URL disimpan apa adanya: relatif membuat gambar hanya tampil di
            // halaman dengan kedalaman folder yang sama.
            relative_urls: false,
            remove_script_host: false,
            convert_urls: false,
            setup: function (editor) {
                // Penspasian Baris dan Paragraf ala Word
                const IKON_SPASI_SEBELUM = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<path d="M12 2.5v5.5m0 0l-2.5-2.5m2.5 2.5l2.5-2.5" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
                    '<line x1="5" y1="12.5" x2="19" y2="12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="16.5" x2="19" y2="16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="20.5" x2="19" y2="20.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '</svg>';

                const IKON_SPASI_SESUDAH = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<line x1="5" y1="3.5" x2="19" y2="3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="7.5" x2="19" y2="7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="11.5" x2="19" y2="11.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<path d="M12 16v5.5m0 0l-2.5-2.5m2.5 2.5l2.5-2.5" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
                    '</svg>';

                const dapatkanBlokTerpilih = function () {
                    const terpilih = editor.selection.getSelectedBlocks();
                    if (terpilih && terpilih.length) return terpilih;
                    const awal = editor.selection.getStart() || editor.getBody();
                    const blok = editor.dom.getParent(awal, editor.dom.isBlock);
                    return blok ? [blok] : (editor.getBody() ? [editor.getBody()] : []);
                };

                const punyaSpasiSebelum = function (blok) {
                    if (!blok || !blok.length) return false;
                    return blok.some(function (el) {
                        const mt = el.style && el.style.marginTop;
                        return mt && mt !== '0' && mt !== '0px' && mt !== '0pt';
                    });
                };

                const punyaSpasiSesudah = function (blok) {
                    if (!blok || !blok.length) return false;
                    return blok.some(function (el) {
                        const mb = el.style && el.style.marginBottom;
                        return mb && mb !== '0' && mb !== '0px' && mb !== '0pt';
                    });
                };

                const toggleSpasiSebelum = function () {
                    editor.undoManager.transact(function () {
                        const blok = dapatkanBlokTerpilih();
                        if (!blok.length) return;
                        const ada = punyaSpasiSebelum(blok);
                        blok.forEach(function (el) {
                            if (ada) {
                                // Tulis 0, jangan hapus properti: paragraf baru membawa
                                // margin inline, jadi halaman publik harus tetap 0 juga.
                                editor.dom.setStyle(el, 'margin-top', '0');
                                if (!el.getAttribute('style')) el.removeAttribute('style');
                            } else {
                                editor.dom.setStyle(el, 'margin-top', '12pt');
                            }
                        });
                        editor.nodeChanged();
                    });
                };

                const toggleSpasiSesudah = function () {
                    editor.undoManager.transact(function () {
                        const blok = dapatkanBlokTerpilih();
                        if (!blok.length) return;
                        const ada = punyaSpasiSesudah(blok);
                        blok.forEach(function (el) {
                            if (ada) {
                                editor.dom.setStyle(el, 'margin-bottom', '0');
                            } else {
                                editor.dom.setStyle(el, 'margin-bottom', '12pt');
                            }
                        });
                        editor.nodeChanged();
                    });
                };

                // Sinkronisasi status aktif tombol perataan (Align Left / Align Right) mengikuti arah teks (LTR / RTL)
                const dapatkanArahBlok = function () {
                    if (!editor || !editor.selection) return 'ltr';
                    const tubuh = editor.getBody();
                    if (!tubuh) return 'ltr';
                    const node = editor.selection.getStart() || editor.selection.getNode() || tubuh;
                    const blok = (editor.dom && editor.dom.getParent(node, editor.dom.isBlock)) || node;

                    let el = blok;
                    while (el && el !== editor.getDoc() && el.nodeType === 1) {
                        const dirAttr = el.getAttribute('dir');
                        if (dirAttr) return dirAttr.toLowerCase();
                        const dirStyle = el.style && el.style.direction;
                        if (dirStyle) return dirStyle.toLowerCase();
                        el = el.parentElement;
                    }
                    const tubuhDir = (tubuh.getAttribute('dir') || (tubuh.style && tubuh.style.direction) || 'ltr').toLowerCase();
                    return tubuhDir === 'rtl' ? 'rtl' : 'ltr';
                };

                const dapatkanPerataanBlok = function (blok) {
                    if (!editor || !blok) return 'default';

                    if (editor.formatter) {
                        if (editor.formatter.match('aligncenter')) return 'center';
                        if (editor.formatter.match('alignjustify')) return 'justify';
                    }

                    let el = blok;
                    while (el && el !== editor.getDoc() && el.nodeType === 1) {
                        const ta = (el.style && el.style.textAlign ? el.style.textAlign : '').toLowerCase();
                        if (ta === 'center') return 'center';
                        if (ta === 'justify') return 'justify';
                        if (ta === 'left') return 'left';
                        if (ta === 'right') return 'right';
                        el = el.parentElement;
                    }

                    if (editor.formatter) {
                        if (editor.formatter.match('alignright')) return 'right';
                        if (editor.formatter.match('alignleft')) return 'left';
                    }

                    return 'default';
                };

                const perbaruiStatusPerataan = function () {
                    const wadah = editor.getContainer();
                    if (!wadah) return;

                    const arah = dapatkanArahBlok();
                    const isRtl = (arah === 'rtl');

                    const blok = dapatkanBlokTerpilih();
                    const perataan = blok.length ? dapatkanPerataanBlok(blok[0]) : 'default';

                    let aktifLeft = false;
                    let aktifRight = false;

                    if (perataan === 'center' || perataan === 'justify') {
                        aktifLeft = false;
                        aktifRight = false;
                    } else if (isRtl) {
                        // Pada arah RTL: default aktif adalah Right (kecuali ada style left eksplisit)
                        if (perataan === 'left') {
                            aktifLeft = true;
                            aktifRight = false;
                        } else {
                            aktifLeft = false;
                            aktifRight = true;
                        }
                    } else {
                        // Pada arah LTR: default aktif adalah Left (kecuali ada style right eksplisit)
                        if (perataan === 'right') {
                            aktifLeft = false;
                            aktifRight = true;
                        } else {
                            aktifLeft = true;
                            aktifRight = false;
                        }
                    }

                    const btnLeft = wadah.querySelector(
                        '.tox-toolbar:nth-child(2) .tox-toolbar__group:nth-child(2) .tox-tbtn:nth-child(1), ' +
                        '.tox-tbtn[title*="Align left" i], .tox-tbtn[aria-label*="Align left" i], ' +
                        '.tox-tbtn[title*="Rata kiri" i], .tox-tbtn[aria-label*="Rata kiri" i]'
                    );
                    const btnRight = wadah.querySelector(
                        '.tox-toolbar:nth-child(2) .tox-toolbar__group:nth-child(2) .tox-tbtn:nth-child(3), ' +
                        '.tox-tbtn[title*="Align right" i], .tox-tbtn[aria-label*="Align right" i], ' +
                        '.tox-tbtn[title*="Rata kanan" i], .tox-tbtn[aria-label*="Rata kanan" i]'
                    );

                    if (btnLeft) {
                        btnLeft.classList.toggle('tox-tbtn--enabled', aktifLeft);
                        btnLeft.setAttribute('aria-pressed', aktifLeft ? 'true' : 'false');
                    }
                    if (btnRight) {
                        btnRight.classList.toggle('tox-tbtn--enabled', aktifRight);
                        btnRight.setAttribute('aria-pressed', aktifRight ? 'true' : 'false');
                    }
                };

                editor.on('init', function () {
                    perbaruiStatusPerataan();
                });

                editor.on('NodeChange', function () {
                    perbaruiStatusPerataan();
                    requestAnimationFrame(perbaruiStatusPerataan);
                });

                editor.on('keyup mouseup', function () {
                    perbaruiStatusPerataan();
                });

                editor.on('change', function () {
                    editor.save();
                });

                let menyisipkanTabel = false;
                editor.on('BeforeExecCommand', function (event) {
                    if (event.command.toLowerCase() === 'mceinserttable') menyisipkanTabel = true;
                });
                editor.on('NewCell', function (event) {
                    if (menyisipkanTabel) editor.dom.setStyle(event.node, 'border', '1px solid #64748b');
                });
                editor.on('ExecCommand', function (event) {
                    const cmd = (event.command || '').toLowerCase();
                    if (cmd === 'mceinserttable') menyisipkanTabel = false;
                    if (cmd === 'mcedirectionrtl') {
                        const blok = dapatkanBlokTerpilih();
                        blok.forEach(function (el) {
                            if (el.style && el.style.textAlign === 'left') {
                                el.style.textAlign = '';
                                if (!el.getAttribute('style')) el.removeAttribute('style');
                            }
                        });
                    } else if (cmd === 'mcedirectionltr') {
                        const blok = dapatkanBlokTerpilih();
                        blok.forEach(function (el) {
                            if (el.style && el.style.textAlign === 'right') {
                                el.style.textAlign = '';
                                if (!el.getAttribute('style')) el.removeAttribute('style');
                            }
                        });
                    }
                    perbaruiStatusPerataan();
                    requestAnimationFrame(perbaruiStatusPerataan);
                });

                // Daftar baru (bullet/number) harus mewarisi penspasian Word dari
                // paragraf yang digantikannya. Bawaan browser memberi ul/ol margin
                // atas-bawah 16px, jadi list tampak melompat satu baris ke bawah
                // dari tempat kursor tadi berada.
                const perintahDaftar = function (cmd) {
                    return cmd === 'insertunorderedlist' || cmd === 'insertorderedlist';
                };
                let daftarDariParagrafRapat = false;

                editor.on('BeforeExecCommand', function (event) {
                    if (!perintahDaftar((event.command || '').toLowerCase())) return;
                    const blok = dapatkanBlokTerpilih()[0];
                    const mt = blok && blok.style ? blok.style.marginTop : '';
                    daftarDariParagrafRapat = mt === '0' || mt === '0px' || mt === '0pt';
                });

                editor.on('ExecCommand', function (event) {
                    if (!daftarDariParagrafRapat) return;
                    daftarDariParagrafRapat = false;
                    if (!perintahDaftar((event.command || '').toLowerCase())) return;
                    const awal = editor.selection.getStart() || editor.getBody();
                    const list = editor.dom.getParent(awal, 'ul,ol');
                    if (!list) return;
                    // Margin ditulis inline, sama seperti paragraf baru, supaya
                    // halaman publik meniru editor dan daftar konten lama tidak ikut
                    // berubah.
                    editor.dom.setStyle(list, 'margin', '0');
                });

                const sesuaikanUkuranButirDaftar = function () {
                    const dom = editor.dom;
                    const butirTerpilih = new Set();
                    dapatkanBlokTerpilih().forEach(function (blok) {
                        const butir = dom.getParent(blok, 'li');
                        if (!butir) return;
                        butirTerpilih.add(butir);
                        dom.select('li', butir).forEach(function (anak) { butirTerpilih.add(anak); });
                    });

                    // Ukur semua butir dulu agar ukuran daftar bersarang tidak ikut berubah lewat pewarisan.
                    const ukuranButir = Array.from(butirTerpilih).map(function (butir) {
                        const ukuranTeks = new Set();
                        const penelusur = editor.getDoc().createTreeWalker(butir, NodeFilter.SHOW_TEXT);
                        let teks;
                        while ((teks = penelusur.nextNode())) {
                            if (teks.textContent.trim() && dom.getParent(teks, 'li') === butir) {
                                ukuranTeks.add(dom.getStyle(teks.parentElement, 'font-size', true));
                            }
                        }
                        if (!ukuranTeks.size) {
                            const awal = editor.selection.getStart();
                            const sumber = awal && dom.getParent(awal, 'li') === butir && awal !== butir
                                ? awal
                                : dom.select('span[style*="font-size"], br', butir).find(function (el) {
                                    return dom.getParent(el, 'li') === butir;
                                }) || butir;
                            ukuranTeks.add(dom.getStyle(sumber, 'font-size', true));
                        }
                        return {
                            butir: butir,
                            ukuran: ukuranTeks.size === 1 ? Array.from(ukuranTeks)[0] : dom.getStyle(butir, 'font-size', true),
                            relatif: dom.select('[style]', butir).filter(function (el) {
                                return /(?:em|%)$/.test(el.style.fontSize);
                            }).map(function (el) {
                                return { el: el, ukuran: dom.getStyle(el, 'font-size', true) };
                            })
                        };
                    });

                    // Marker mengikuti font li, bukan span teks; ukuran campuran di dalam teks tetap dipertahankan.
                    ukuranButir.forEach(function (item) {
                        item.relatif.forEach(function (anak) { dom.setStyle(anak.el, 'font-size', anak.ukuran); });
                        dom.setStyle(item.butir, 'font-size', item.ukuran);
                    });

                    const daftar = new Set(ukuranButir.map(function (item) { return item.butir.parentElement; }));
                    daftar.forEach(function (list) {
                        const ukuran = Array.from(list.children).filter(function (el) { return el.nodeName === 'LI'; })
                            .map(function (el) { return parseFloat(dom.getStyle(el, 'font-size', true)); });
                        dom.setStyle(list, 'padding-inline-start', Math.max(40, Math.max.apply(null, ukuran) * 2.5) + 'px');
                    });
                };

                editor.on('ListMutation', sesuaikanUkuranButirDaftar);
                editor.on('FormatApply', function (event) {
                    if (event.format === 'fontsize') sesuaikanUkuranButirDaftar();
                });

                editor.on('BeforeExecCommand', function (event) {
                    if (event.command.toLowerCase() !== 'fontname') return;

                    const dom = editor.dom;
                    const tubuh = editor.getBody();
                    const rentang = editor.selection.getRng();
                    const sel = new Set(dom.select('td[data-mce-selected], th[data-mce-selected]', tubuh));
                    const tabel = dom.select('table', tubuh).filter(function (item) {
                        const batas = dom.createRng();
                        batas.selectNode(item);
                        return rentang.compareBoundaryPoints(Range.START_TO_START, batas) <= 0
                            && rentang.compareBoundaryPoints(Range.END_TO_END, batas) >= 0;
                    });
                    tabel.forEach(function (item) {
                        dom.select('td, th', item).forEach(function (itemSel) { sel.add(itemSel); });
                    });
                    if (!sel.size) return;

                    event.preventDefault();
                    editor.undoManager.transact(function () {
                        editor.formatter.apply('fontname', { value: event.value });
                        tabel.forEach(function (item) { dom.setStyle(item, 'font-family', event.value); });
                        sel.forEach(function (item) {
                            // Font sel juga berlaku untuk teks baru; gaya anak tidak boleh menimpanya.
                            dom.select('[style]', item).forEach(function (anak) {
                                if (anak.style.fontFamily) dom.setStyle(anak, 'font-family', '');
                            });
                            dom.setStyle(item, 'font-family', event.value);
                        });
                    });
                    editor.nodeChanged();
                });

                // Riwayat warna milik author: dipakai bersama oleh menu warna teks,
                // sorotan, dan sel tabel, lalu tampil di bawah palet bawaan.
                const KUNCI_WARNA = 'bnn-editor-warna-terakhir';
                const MAKS_WARNA = 10;
                const polaHex = /^#[0-9a-f]{6}$/i;
                let warnaTerakhir = [];
                try {
                    const tersimpan = JSON.parse(localStorage.getItem(KUNCI_WARNA) || '[]');
                    if (Array.isArray(tersimpan)) {
                        warnaTerakhir = tersimpan.filter(function (n) { return typeof n === 'string' && polaHex.test(n); });
                    }
                } catch (error) {
                    warnaTerakhir = [];
                }
                const catatWarna = function (nilai) {
                    if (typeof nilai !== 'string' || !polaHex.test(nilai)) return;
                    const hex = nilai.toUpperCase();
                    warnaTerakhir = [hex].concat(warnaTerakhir.filter(function (n) { return n !== hex; })).slice(0, MAKS_WARNA);
                    try {
                        localStorage.setItem(KUNCI_WARNA, JSON.stringify(warnaTerakhir));
                        // Menu teks native membaca kunci TinyMCE saat dibuka; tanpa
                        // sinkron ini warna dari sel/dialog baru muncul setelah reload.
                        localStorage.setItem('tinymce-custom-colors-forecolor', JSON.stringify(warnaTerakhir));
                    } catch (error) {
                        // Browser bisa menolak penyimpanan; riwayat warna bukan syarat menyunting.
                    }
                };
                // Catat riwayat warna teks saat penulis menerapkan warna ke teks terpilih.
                editor.on('ExecCommand', function (event) {
                    if (event.command === 'mceApplyTextcolor' && event.ui !== 'hilitecolor') {
                        catatWarna(event.value);
                    }
                });

                // Mode sorotan ala Word: selama aktif, setiap seleksi teks baru
                // langsung disorot dengan warna terpilih sampai penulis menekan
                // Stop Highlighting. Bookmark memastikan seleksi yang sama tidak
                // disorot berulang kali (tanpa menumpuk undo).
                let warnaSorot = null;
                let bookmarkSorot = null;
                let menuSorotTerbuka = null;
                const segarkanBarSorot = function () {
                    // Path bar ikut dirender ulang oleh TinyMCE saat state tombol
                    // berubah, jadi warna disimpan di variabel CSS, bukan inline.
                    document.documentElement.style.setProperty('--bnn-warna-sorot', warnaSorot || '#FFFF00');
                };
                const segarkanMenuSorot = function () {
                    if (!menuSorotTerbuka || !menuSorotTerbuka.isConnected) return;
                    menuSorotTerbuka.querySelectorAll('.author-baris-sorot').forEach(function (node) {
                        node.classList.toggle('author-nonaktif', !warnaSorot);
                        node.setAttribute('aria-disabled', warnaSorot ? 'false' : 'true');
                    });
                };
                const hentikanSorot = function () {
                    warnaSorot = null;
                    bookmarkSorot = null;
                    segarkanBarSorot();
                    segarkanMenuSorot();
                };
                const sorotSeleksi = function () {
                    if (!warnaSorot || editor.selection.isCollapsed()) return;
                    const tanda = JSON.stringify(editor.selection.getBookmark(2, true));
                    if (tanda === bookmarkSorot) return;
                    editor.execCommand('mceApplyTextcolor', 'hilitecolor', warnaSorot);
                    bookmarkSorot = JSON.stringify(editor.selection.getBookmark(2, true));
                };
                editor.on('mouseup keyup', sorotSeleksi);
                editor.on('ExecCommand', function (event) {
                    if (event.command === 'mceApplyTextcolor' && event.ui === 'hilitecolor') {
                        warnaSorot = event.value;
                        bookmarkSorot = null;
                        segarkanBarSorot();
                        segarkanMenuSorot();
                    }
                    if (event.command === 'mceRemoveTextcolor' && event.ui === 'hilitecolor') bookmarkSorot = null;
                });
                const jagaTombolSorot = function (node, aksi) {
                    node.addEventListener('click', function (e) {
                        if (!warnaSorot) {
                            e.preventDefault();
                            e.stopImmediatePropagation();
                            return;
                        }
                        if (aksi) aksi();
                    }, true);
                    node.addEventListener('keydown', function (e) {
                        if (!warnaSorot && (e.key === 'Enter' || e.key === ' ')) {
                            e.preventDefault();
                            e.stopImmediatePropagation();
                        }
                    }, true);
                };

                // Menu warna teks bawaan membaca riwayatnya sendiri dari LocalStorage.
                // Disamakan sekali di awal (sebelum menu pertama dibuka) supaya menu
                // teks dan sel tabel menampilkan daftar yang sama; entri lama dipertahankan.
                ['forecolor'].forEach(function (format) {
                    const kunciBawaan = 'tinymce-custom-colors-' + format;
                    try {
                        const lama = JSON.parse(localStorage.getItem(kunciBawaan) || '[]');
                        const gabung = warnaTerakhir.concat(Array.isArray(lama) ? lama : [])
                            .filter(function (n) { return typeof n === 'string' && polaHex.test(n); })
                            .map(function (n) { return n.toUpperCase(); })
                            .filter(function (n, i, daftar) { return daftar.indexOf(n) === i; })
                            .slice(0, MAKS_WARNA);
                        localStorage.setItem(kunciBawaan, JSON.stringify(gabung));
                    } catch (error) {
                        // Riwayat bawaan tidak bisa disamakan; menu tetap berjalan dengan daftarnya sendiri.
                    }
                });

                // windowManager baru tersedia saat init; semua pemilih warna bawaan memakai jalur ini.
                editor.on('init', function () {
                    const bukaDialog = editor.windowManager.open.bind(editor.windowManager);
                    const pipetTersedia = window.isSecureContext && typeof window.EyeDropper === 'function';

                    // Ikon pipet ala Word, ikon saja, di kanan kotak pratinjau warna.
                    const pasangPipet = function (api, picker, bukaUlang) {
                        const dialog = [...document.querySelectorAll('.tox-dialog')].reverse().find(function (item) {
                            return item.querySelector('.tox-rgba-preview') && !item.querySelector('.author-pipet-tombol');
                        });
                        if (!dialog) return;

                        const pratinjau = dialog.querySelector('.tox-rgba-preview');
                        const wadah = document.createElement('div');
                        wadah.className = 'author-pipet-wadah';
                        pratinjau.parentNode.insertBefore(wadah, pratinjau);
                        wadah.appendChild(pratinjau);

                        const tombol = document.createElement('button');
                        tombol.type = 'button';
                        tombol.className = 'author-pipet-tombol';
                        tombol.disabled = !pipetTersedia;
                        tombol.title = pipetTersedia
                            ? 'Ambil warna layar'
                            : 'Pipet tidak tersedia di browser ini. Gunakan Chrome atau Edge, atau pilih warna secara manual.';
                        tombol.setAttribute('aria-label', 'Ambil warna layar');
                        tombol.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20.71 5.63l-2.34-2.34a1 1 0 0 0-1.41 0l-3.12 3.12-1.23-1.21-1.41 1.41 1.42 1.42L3 16.25V21h4.75l8.92-8.92 1.42 1.42 1.41-1.41-1.22-1.22 3.12-3.12a1 1 0 0 0 .31-1.12zM6.92 19L5 17.08l8.06-8.06 1.92 1.92L6.92 19z"/></svg>';
                        wadah.appendChild(tombol);

                        let sedangMengambil = false;
                        tombol.addEventListener('click', function () {
                            if (!pipetTersedia || sedangMengambil) return;
                            sedangMengambil = true;
                            const warnaSebelumnya = api.getData();
                            // Modal ditutup dulu supaya pipet bisa menunjuk warna di luar
                            // dialog (mis. kepala tabel); hasilnya membuka modal yang sama.
                            api.close();
                            new window.EyeDropper().open().then(function (hasil) {
                                bukaUlang({ [picker.name]: hasil.sRGBHex });
                            }).catch(function (error) {
                                bukaUlang(warnaSebelumnya);
                                if (error.name !== 'AbortError') {
                                    editor.windowManager.alert('Warna belum dapat diambil. Coba lagi atau pilih warna secara manual.');
                                }
                            });
                        });
                    };

                    editor.windowManager.open = function (config, params) {
                        const picker = config.body?.type === 'panel'
                            ? config.body.items.find(function (item) { return item.type === 'colorpicker'; })
                            : null;
                        if (!picker) return bukaDialog(config, params);

                        const bukaUlang = function (data) {
                            return editor.windowManager.open({
                                ...config,
                                initialData: { ...config.initialData, ...data }
                            }, params);
                        };
                        const api = bukaDialog(config, params);
                        pasangPipet(api, picker, bukaUlang);
                        return api;
                    };

                    // Ikon footer ala Word: kotak kosong untuk No Color dan palet
                    // bertitik warna untuk More Colors. Keduanya punya viewBox
                    // supaya ikut mengecil utuh, tidak terpotong seperti ikon oxide.
                    const IKON_NOCOLOR = '<svg viewBox="0 0 24 24" aria-hidden="true">' +
                        '<rect x="4.5" y="4.5" width="15" height="15" rx="2" fill="none" stroke="currentColor" stroke-opacity="0.55" stroke-width="1.6"/></svg>';
                    const IKON_MORE = '<svg viewBox="0 0 24 24" aria-hidden="true">' +
                        '<path d="M12 3a9 9 0 0 0 0 18c1 0 1.6-.6 1.6-1.4 0-.4-.15-.75-.4-1.05-.24-.3-.39-.65-.39-1.05 0-.8.65-1.45 1.45-1.45H16a5 5 0 0 0 5-5c0-4.42-4.03-8-9-8Z" fill="none" stroke="currentColor" stroke-width="1.6"/>' +
                        '<circle cx="7.6" cy="10.4" r="1.5" fill="#e11d48"/>' +
                        '<circle cx="10.8" cy="7.4" r="1.5" fill="#f59e0b"/>' +
                        '<circle cx="14.8" cy="8.6" r="1.5" fill="#2dc26b"/>' +
                        '<circle cx="16.4" cy="12.2" r="1.5" fill="#3598db"/></svg>';

                    // Menyusun menu warna ala Word: label seksi, riwayat di bawah
                    // palet, lalu baris footer penuh (No Color / More Colors... atau
                    // No Color / Stop Highlighting khusus menu sorotan).
                    const hiasMenuWarna = function (menu) {
                        if (menu.dataset.warnaWord) return;
                        menu.dataset.warnaWord = '1';
                        const wadah = menu.querySelector('.tox-swatches');
                        const baris = Array.prototype.slice.call(menu.querySelectorAll('.tox-swatches__row'));
                        const sorot = baris.length > 0 && (baris[0].children.length === 5 || baris[0].children.length === 6);
                        const hapus = menu.querySelector('.tox-swatch--remove');
                        const picker = menu.querySelector('.tox-swatches__picker-btn');
                        // Node asli dipindah (bukan diklon) supaya aksi bawaannya tetap hidup.
                        if (hapus) hapus.remove();
                        if (picker) picker.remove();
                        baris.forEach(function (r) { if (!r.children.length) r.remove(); });
                        const barisPalet = sorot ? 3 : 7;
                        if (sorot) {
                            // Menu sorotan hanya palet tetap: tanpa riwayat & More Colors.
                            baris.slice(barisPalet).forEach(function (r) { r.remove(); });
                            menuSorotTerbuka = menu;
                        } else {
                            const label = function (teks, sebelum) {
                                const div = document.createElement('div');
                                div.className = 'author-warna-label';
                                div.textContent = teks;
                                wadah.insertBefore(div, sebelum);
                            };
                            label('Warna tema', baris[0]);
                            label('Warna standar', baris[6]);
                            const riwayat = baris.slice(barisPalet).find(function (r) {
                                return r.querySelector('.tox-swatch[data-mce-color]');
                            });
                            if (riwayat) label('Warna terakhir', riwayat);
                        }
                        const barisFooter = function (node, teks, ikon) {
                            const row = document.createElement('div');
                            row.className = 'tox-swatches__row author-warna-baris';
                            node.classList.add('author-baris-footer');
                            const svgLama = node.querySelector('svg');
                            if (svgLama) svgLama.remove();
                            if (ikon) node.insertAdjacentHTML('afterbegin', ikon);
                            const span = document.createElement('span');
                            span.className = 'author-warna-teks';
                            span.textContent = teks;
                            node.appendChild(span);
                            row.appendChild(node);
                            wadah.appendChild(row);
                            return node;
                        };
                        if (hapus) {
                            const nodeNo = barisFooter(hapus, 'No Color', IKON_NOCOLOR);
                            // No Color selalu aktif: tugasnya menghapus sorotan seleksi,
                            // bukan menghentikan mode; mode sorot ikut berhenti bila hidup.
                            if (sorot) nodeNo.addEventListener('click', function () {
                                if (warnaSorot) hentikanSorot();
                            });
                        }
                        if (sorot) {
                            const stop = document.createElement('button');
                            stop.type = 'button';
                            stop.className = 'author-stop-highlight author-baris-sorot';
                            jagaTombolSorot(barisFooter(stop, 'Stop Highlighting', null), hentikanSorot);
                            segarkanMenuSorot();
                        } else if (picker) {
                            barisFooter(picker, 'More Colors...', IKON_MORE);
                        }
                    };
                    segarkanBarSorot();
                    const hiasMenuSpasi = function (menu) {
                        if (!menu || menu.dataset.spasiWord) return;
                        const items = Array.prototype.slice.call(menu.querySelectorAll('.tox-collection__item'));
                        if (!items.length) return;

                        const labels = items.map(function (it) {
                            const lbl = it.querySelector('.tox-collection__item-label');
                            return lbl ? lbl.textContent.trim() : '';
                        });

                        const adalahMenuSpasi = labels.some(function (t) {
                            return t === '1.0' || t === '1.15' || t === '1.5' || t === '2.0' || t === '2.5' || t === '3.0'
                                || t === '1' || t === '1.1' || t === '1.2' || t === '2'
                                || t.includes('Space Before Paragraph');
                        });

                        if (!adalahMenuSpasi) return;
                        menu.dataset.spasiWord = '1';
                        menu.classList.add('author-menu-spasi');

                        const adaSebelum = items.some(function (it) {
                            return it.textContent.includes('Space Before Paragraph');
                        });

                        if (adaSebelum) {
                            items.forEach(function (it) {
                                const lbl = it.querySelector('.tox-collection__item-label');
                                if (!lbl) return;
                                const txt = lbl.textContent.trim();
                                if (txt.includes('Before Paragraph')) lbl.innerHTML = txt.replace('Before', '<u>B</u>efore');
                                if (txt.includes('After Paragraph')) lbl.innerHTML = txt.replace('After', '<u>A</u>fter');
                            });
                            return;
                        }

                        // Menu lineheight bawaan: tambahkan pemisah dan tombol Add/Remove Space
                        const container = menu.querySelector('.tox-collection__group') || menu;
                        const blok = dapatkanBlokTerpilih();
                        const punyaSebelum = punyaSpasiSebelum(blok);
                        const punyaSesudah = punyaSpasiSesudah(blok);

                        const sep = document.createElement('div');
                        sep.className = 'tox-separator author-spasi-separator';
                        container.appendChild(sep);

                        const buatItemSpasi = function (teksHtml, ikonSvg, aksi) {
                            const item = document.createElement('div');
                            item.className = 'tox-collection__item author-menu-spasi-item';
                            item.setAttribute('role', 'menuitem');
                            item.setAttribute('tabindex', '-1');

                            const iconWrap = document.createElement('div');
                            iconWrap.className = 'tox-collection__item-icon';
                            iconWrap.innerHTML = ikonSvg;

                            const label = document.createElement('div');
                            label.className = 'tox-collection__item-label';
                            label.innerHTML = teksHtml;

                            item.appendChild(iconWrap);
                            item.appendChild(label);

                            item.addEventListener('mouseenter', function () {
                                item.classList.add('tox-collection__item--active');
                            });
                            item.addEventListener('mouseleave', function () {
                                item.classList.remove('tox-collection__item--active');
                            });

                            item.addEventListener('click', function (e) {
                                e.preventDefault();
                                e.stopPropagation();
                                aksi();
                                const aux = document.querySelector('.tox-tinymce-aux');
                                if (aux) {
                                    const menus = aux.querySelectorAll('.tox-menu');
                                    menus.forEach(function (m) { m.remove(); });
                                }
                            });

                            container.appendChild(item);
                        };

                        buatItemSpasi(
                            punyaSebelum ? 'Remove Space <u>B</u>efore Paragraph' : 'Add Space <u>B</u>efore Paragraph',
                            IKON_SPASI_SEBELUM,
                            toggleSpasiSebelum
                        );

                        buatItemSpasi(
                            punyaSesudah ? 'Remove Space <u>A</u>fter Paragraph' : 'Add Space <u>A</u>fter Paragraph',
                            IKON_SPASI_SESUDAH,
                            toggleSpasiSesudah
                        );
                    };

                    const aux = document.querySelector('.tox-tinymce-aux');
                    if (aux) {
                        new MutationObserver(function (catatan) {
                            catatan.forEach(function (item) {
                                item.addedNodes.forEach(function (node) {
                                    if (node.nodeType !== 1) return;
                                    if (node.matches('.tox-swatches-menu')) hiasMenuWarna(node);
                                    node.querySelectorAll('.tox-swatches-menu').forEach(hiasMenuWarna);
                                    if (node.matches('.tox-menu')) hiasMenuSpasi(node);
                                    node.querySelectorAll('.tox-menu').forEach(hiasMenuSpasi);
                                });
                            });
                        }).observe(aux, { childList: true, subtree: true });
                    }
                });

                // Tombol backcolor bawaan hanya mewarnai teks (membungkus <span>), jadi sel
                // tabelnya tetap bening. Alat ini menulis ke td/th lewat formatter sel tabel,
                // dan meniru alat warna tetangganya: bar warna aktif pada ikon + palet kotak.
                const kelasBarSel = 'tox-icon-sel-tabel__color';
                const kelasCoretSel = 'tox-icon-sel-tabel__coret';
                const kelasBingkaiSel = 'tox-icon-sel-tabel__bingkai';
                // Default putih (sama seperti warna bayangan Word). Kotak putih butuh
                // garis tepi supaya tidak hilang di toolbar; coret merah muncul saat
                // pemakai memilih "Hapus warna".
                const warnaSel = { nilai: '#ffffff' };
                let apiWarnaSel = null;

                // Ember (gagang + bibir + badan berongga) dengan setetes cat, lalu bar
                // warna, garis tepi bar, dan coret merah. Tiga path terakhir diisi lewat
                // api.setIconFill jadi tidak diberi atribut fill; bentuk embernya ikut
                // warna ikon tema seperti alat warna lain.
                editor.ui.registry.addIcon('sel-tabel-warna',
                    '<svg width="24" height="24">' +
                    '<path d="M5.6 5.6a4.4 4.4 0 0 1 8.8 0H13a2.8 2.8 0 0 0-5.6 0H5.6Z"/>' +
                    '<path d="M3.6 5.6h12.8v2.2H3.6z"/>' +
                    '<path fill-rule="evenodd" d="M4.4 7.8h11.2l-1.4 6.1H5.8l-1.4-6.1ZM6.7 9.6h6.6l-.65 2.8H7.35l-.65-2.8Z"/>' +
                    '<path d="M18.2 8.4c1.5 1.9 2.1 2.9 2.1 3.8a2.1 2.1 0 1 1-4.2 0c0-.9.6-1.9 2.1-3.8Z"/>' +
                    '<path class="' + kelasBarSel + '" d="M3 18h18v3H3z"/>' +
                    '<path class="' + kelasBingkaiSel + '" fill-rule="evenodd" d="M1.8 16.8h20.4v5.4H1.8v-5.4Zm1.2 1.2v3h18v-3H3Z"/>' +
                    '<path class="' + kelasCoretSel + '" d="M3 20.1 20.7 17.7 21 18.8 3.3 21.2z"/></svg>');

                const terapkanWarnaSel = function (nilai) {
                    editor.undoManager.transact(function () {
                        if (!nilai) {
                            editor.formatter.remove('tablecellbackgroundcolor');
                        } else {
                            editor.formatter.apply('tablecellbackgroundcolor', { value: nilai });
                        }
                        editor.nodeChanged();
                    });
                };

                const gambarBarSel = function () {
                    if (!apiWarnaSel) return;
                    const putih = !warnaSel.nilai || warnaSel.nilai.toUpperCase() === '#FFFFFF';
                    apiWarnaSel.setIconFill(kelasBarSel, warnaSel.nilai || '#ffffff');
                    apiWarnaSel.setIconFill(kelasBingkaiSel, putih ? '#334155' : 'transparent');
                    apiWarnaSel.setIconFill(kelasCoretSel, warnaSel.nilai ? 'transparent' : '#e11d48');
                    apiWarnaSel.setTooltip('Warna Sel Tabel' +
                        (warnaSel.nilai ? ' ' + (NAMA_WARNA[warnaSel.nilai.toUpperCase()] || warnaSel.nilai) : ''));
                };

                const dialogWarnaSel = function () {
                    editor.windowManager.open({
                        title: 'Warna Kustom',
                        size: 'normal',
                        body: { type: 'panel', items: [{ type: 'colorpicker', name: 'color' }] },
                        buttons: [
                            { type: 'submit', name: 'save', text: 'Simpan', primary: true },
                            { type: 'cancel', name: 'cancel', text: 'Batal' }
                        ],
                        initialData: { color: warnaSel.nilai || '#334155' },
                        onSubmit: function (api) {
                            warnaSel.nilai = api.getData().color;
                            catatWarna(warnaSel.nilai);
                            terapkanWarnaSel(warnaSel.nilai);
                            gambarBarSel();
                            api.close();
                        }
                    });
                };

                editor.ui.registry.addSplitButton('cellwarna', {
                    presets: 'color',
                    icon: 'sel-tabel-warna',
                    tooltip: 'Warna Sel Tabel',
                    columns: 10,
                    select: function (nilai) {
                        return !!warnaSel.nilai && nilai.toUpperCase() === warnaSel.nilai.toUpperCase();
                    },
                    fetch: function (callback) {
                        const palet = editor.options.get('color_map').map(function (warna) {
                            return {
                                type: 'choiceitem',
                                text: NAMA_WARNA[warna.value.toUpperCase()] || warna.text,
                                value: warna.value,
                                icon: 'checkmark'
                            };
                        });
                        const riwayat = warnaTerakhir.map(function (hex) {
                            return {
                                type: 'choiceitem',
                                text: NAMA_WARNA[hex] || hex,
                                value: hex,
                                icon: 'checkmark'
                            };
                        });
                        callback(palet.concat(riwayat, [
                            { type: 'choiceitem', text: 'No Color', icon: 'color-swatch-remove-color', value: 'remove' },
                            { type: 'choiceitem', text: 'More Colors...', icon: 'color-picker', value: 'custom' }
                        ]));
                    },
                    onAction: function () {
                        catatWarna(warnaSel.nilai);
                        terapkanWarnaSel(warnaSel.nilai);
                    },
                    onItemAction: function (api, nilai) {
                        if (nilai === 'custom') {
                            dialogWarnaSel();
                            return;
                        }
                        warnaSel.nilai = nilai === 'remove' ? '' : nilai;
                        catatWarna(warnaSel.nilai);
                        terapkanWarnaSel(warnaSel.nilai);
                        gambarBarSel();
                    },
                    onSetup: function (api) {
                        apiWarnaSel = api;
                        gambarBarSel();
                        return function () {
                            apiWarnaSel = null;
                        };
                    }
                });

                // Pengatur garis tabel ala Word. Formatter bawaan TinyMCE hanya bisa
                // mewarnai/tebalkan border sel secara seragam, jadi setiap sisi ditulis
                // langsung sebagai inline style pada td/th supaya bisa per sisi.
                const SISI = ['Top', 'Bottom', 'Left', 'Right'];
                const gayaGaris = { tebal: '1px', pola: 'solid', warna: '#64748b' };
                const nilaiGaris = function () {
                    return gayaGaris.tebal + ' ' + gayaGaris.pola + ' ' + gayaGaris.warna;
                };

                const ikonGaris = function (sisi, warna) {
                    const garis = {
                        Top: '<line x1="4" y1="6" x2="20" y2="6"/>',
                        Bottom: '<line x1="4" y1="18" x2="20" y2="18"/>',
                        Left: '<line x1="4" y1="6" x2="4" y2="18"/>',
                        Right: '<line x1="20" y1="6" x2="20" y2="18"/>',
                        TengahH: '<line x1="4" y1="12" x2="20" y2="12"/>',
                        TengahV: '<line x1="12" y1="6" x2="12" y2="18"/>'
                    };
                    let isi = '';
                    sisi.forEach(function (s) { isi += garis[s]; });
                    return '<svg width="24" height="24" viewBox="0 0 24 24" class="author-ikon-garis-tabel">' +
                        '<rect x="4" y="6" width="16" height="12" fill="none" class="author-garis-bingkai" style="fill:none;stroke:var(--adm-table-border, #cbd5e1);stroke-dasharray:2 2"/>' +
                        '<g class="author-garis-baris" style="fill:none;stroke:' + (warna || 'currentColor') + ';stroke-width:1.8">' + isi + '</g></svg>';
                };

                const daftarIkonGaris = {
                    bawah: ikonGaris(['Left', 'Right', 'TengahH', 'Bottom']),
                    atas: ikonGaris(['Left', 'Right', 'TengahH', 'Top']),
                    kiri: ikonGaris(['Top', 'Bottom', 'TengahV', 'Left']),
                    kanan: ikonGaris(['Top', 'Bottom', 'TengahV', 'Right']),
                    tanpa: ikonGaris([]),
                    semua: ikonGaris(['Top', 'Bottom', 'Left', 'Right', 'TengahH', 'TengahV']),
                    luar: ikonGaris(['Top', 'Bottom', 'Left', 'Right']),
                    dalam: ikonGaris(['TengahH', 'TengahV']),
                    hdalam: ikonGaris(['TengahH']),
                    vdalam: ikonGaris(['TengahV'])
                };
                daftarIkonGaris.tanpa = daftarIkonGaris.tanpa.replace('</svg>',
                    '<line x1="5" y1="17" x2="19" y2="7" class="author-garis-coret" style="stroke:#e11d48;stroke-width:2"/></svg>');
                Object.keys(daftarIkonGaris).forEach(function (kunci) {
                    editor.ui.registry.addIcon('garis-' + kunci, daftarIkonGaris[kunci]);
                });

                const paletGaris = [
                    ['Abu gelap', '#334155'], ['Abu sedang', '#64748b'], ['Abu terang', '#94a3b8'],
                    ['Hitam', '#111111'], ['Merah', '#e11d48'], ['Oranye', '#ea580c'],
                    ['Kuning', '#ca8a04'], ['Hijau', '#16a34a'], ['Biru', '#105eb3'],
                    ['Ungu', '#7c3aed'], ['Putih', '#ffffff']
                ];
                paletGaris.forEach(function (warna, i) {
                    editor.ui.registry.addIcon('garis-warna-' + i,
                        '<svg width="24" height="24" viewBox="0 0 24 24">' +
                        '<rect x="3" y="4" width="18" height="16" rx="2" class="author-garis-warna-kotak" style="fill:var(--adm-card-bg, #f1f5f9);stroke:var(--adm-modal-border, #cbd5e1)"/>' +
                        '<line x1="5" y1="12" x2="19" y2="12" style="stroke:' + warna[1] +
                        ';stroke-width:3;stroke-linecap:round"/></svg>');
                });

                const selTabelAktif = function () {
                    const dom = editor.dom;
                    const tubuh = editor.getBody();
                    const terpilih = tubuh.querySelectorAll('td[data-mce-selected], th[data-mce-selected]');
                    if (terpilih.length) return Array.prototype.slice.call(terpilih);
                    const awal = editor.selection.getStart() || tubuh;
                    const sel = dom.getParent(awal, 'td,th');
                    return sel ? [sel] : [];
                };

                // Kotak pembatas seleksi: satu sel = 1x1, blok sel = wilayah yang lebih besar.
                const petakanSel = function () {
                    const dom = editor.dom;
                    const info = selTabelAktif().map(function (sel) {
                        const baris = sel.parentNode;
                        const tabel = dom.getParent(sel, 'table');
                        return {
                            sel: sel,
                            r: tabel ? Array.prototype.indexOf.call(tabel.rows, baris) : 0,
                            c: sel.cellIndex
                        };
                    });
                    const baris = info.map(function (i) { return i.r; });
                    const kolom = info.map(function (i) { return i.c; });
                    return {
                        info: info,
                        minR: Math.min.apply(null, baris), maxR: Math.max.apply(null, baris),
                        minC: Math.min.apply(null, kolom), maxC: Math.max.apply(null, kolom)
                    };
                };

                const ubahGaris = function (mode) {
                    editor.undoManager.transact(function () {
                        const dom = editor.dom;
                        const peta = petakanSel();
                        if (!peta.info.length) return;
                        const nilai = mode === 'tanpa' ? 'none' : nilaiGaris();
                        peta.info.forEach(function (i) {
                            let sisi = SISI.slice();
                            if (mode === 'luar') {
                                sisi = [];
                                if (i.r === peta.minR) sisi.push('Top');
                                if (i.r === peta.maxR) sisi.push('Bottom');
                                if (i.c === peta.minC) sisi.push('Left');
                                if (i.c === peta.maxC) sisi.push('Right');
                            } else if (mode === 'dalam') {
                                sisi = [];
                                if (i.c < peta.maxC) sisi.push('Right');
                                if (i.r < peta.maxR) sisi.push('Bottom');
                            } else if (mode === 'hdalam') {
                                sisi = [];
                                if (i.r < peta.maxR) sisi.push('Bottom');
                            } else if (mode === 'vdalam') {
                                sisi = [];
                                if (i.c < peta.maxC) sisi.push('Right');
                            } else if (mode !== 'semua' && mode !== 'tanpa') {
                                sisi = [mode];
                            }
                            sisi.forEach(function (s) {
                                dom.setStyle(i.sel, 'border' + s, nilai);
                            });
                        });
                        if (mode === 'tanpa') {
                            const tabel = dom.getParent(peta.info[0].sel, 'table');
                            if (tabel && dom.select('td, th', tabel).length === peta.info.length) {
                                dom.setStyle(tabel, 'border', 'none');
                                dom.setAttrib(tabel, 'border', '0');
                            }
                        }
                        editor.nodeChanged();
                    });
                };

                // Ganti tebal/pola/warna dipakai ulang pada garis yang sudah ada,
                // supaya tidak tiba-tiba menggambar border baru di sel yang polos.
                const perbaruiGarisTerpasang = function () {
                    editor.undoManager.transact(function () {
                        const dom = editor.dom;
                        const nilai = nilaiGaris();
                        const target = selTabelAktif();
                        const daftar = target.length
                            ? target
                            : dom.select('td, th', editor.getBody());
                        daftar.forEach(function (sel) {
                            SISI.forEach(function (s) {
                                const gaya = sel.style['border' + s];
                                if (gaya && gaya !== 'none') dom.setStyle(sel, 'border' + s, nilai);
                            });
                        });
                        editor.nodeChanged();
                    });
                };

                const cekAktif = function (teks, aktif) {
                    return aktif ? '\u2713 ' + teks : teks;
                };

                editor.ui.registry.addMenuButton('garistabel', {
                    icon: 'table-cell-select-all',
                    tooltip: 'Garis Tabel',
                    fetch: function (callback) {
                        callback([
                            { type: 'menuitem', text: 'Garis Bawah', icon: 'garis-bawah', onAction: function () { ubahGaris('Bottom'); } },
                            { type: 'menuitem', text: 'Garis Atas', icon: 'garis-atas', onAction: function () { ubahGaris('Top'); } },
                            { type: 'menuitem', text: 'Garis Kiri', icon: 'garis-kiri', onAction: function () { ubahGaris('Left'); } },
                            { type: 'menuitem', text: 'Garis Kanan', icon: 'garis-kanan', onAction: function () { ubahGaris('Right'); } },
                            { type: 'separator' },
                            { type: 'menuitem', text: 'Tanpa Garis', icon: 'garis-tanpa', onAction: function () { ubahGaris('tanpa'); } },
                            { type: 'menuitem', text: 'Semua Garis', icon: 'garis-semua', onAction: function () { ubahGaris('semua'); } },
                            { type: 'menuitem', text: 'Garis Luar', icon: 'garis-luar', onAction: function () { ubahGaris('luar'); } },
                            { type: 'menuitem', text: 'Garis Dalam', icon: 'garis-dalam', onAction: function () { ubahGaris('dalam'); } },
                            { type: 'menuitem', text: 'Garis Horizontal Dalam', icon: 'garis-hdalam', onAction: function () { ubahGaris('hdalam'); } },
                            { type: 'menuitem', text: 'Garis Vertikal Dalam', icon: 'garis-vdalam', onAction: function () { ubahGaris('vdalam'); } },
                            { type: 'separator' },
                            {
                                type: 'nestedmenuitem',
                                text: 'Warna Garis: ' + (paletGaris.filter(function (w) { return w[1] === gayaGaris.warna; })[0] || ['Kustom'])[0],
                                icon: 'garis-warna-1',
                                getSubmenuItems: function () {
                                    return paletGaris.map(function (warna, i) {
                                        return {
                                            type: 'menuitem',
                                            text: cekAktif(warna[0], gayaGaris.warna === warna[1]),
                                            icon: 'garis-warna-' + i,
                                            onAction: function () {
                                                gayaGaris.warna = warna[1];
                                                perbaruiGarisTerpasang();
                                            }
                                        };
                                    }).concat([
                                        { type: 'separator' },
                                        {
                                            type: 'menuitem',
                                            text: 'Warna kustom',
                                            icon: 'color-picker',
                                            onAction: function () {
                                                editor.windowManager.open({
                                                    title: 'Warna Garis Kustom',
                                                    size: 'normal',
                                                    body: { type: 'panel', items: [{ type: 'colorpicker', name: 'color' }] },
                                                    buttons: [
                                                        { type: 'submit', name: 'save', text: 'Simpan', primary: true },
                                                        { type: 'cancel', name: 'cancel', text: 'Batal' }
                                                    ],
                                                    initialData: { color: gayaGaris.warna },
                                                    onSubmit: function (api) {
                                                        gayaGaris.warna = api.getData().color;
                                                        perbaruiGarisTerpasang();
                                                        api.close();
                                                    }
                                                });
                                            }
                                        }
                                    ]);
                                }
                            },
                            {
                                type: 'nestedmenuitem',
                                text: 'Tebal Garis: ' + gayaGaris.tebal,
                                icon: 'garis-semua',
                                getSubmenuItems: function () {
                                    return ['1px', '2px', '3px'].map(function (tebal) {
                                        return {
                                            type: 'menuitem',
                                            text: cekAktif(tebal, gayaGaris.tebal === tebal),
                                            onAction: function () {
                                                gayaGaris.tebal = tebal;
                                                perbaruiGarisTerpasang();
                                            }
                                        };
                                    });
                                }
                            },
                            {
                                type: 'nestedmenuitem',
                                text: 'Pola Garis: ' + gayaGaris.pola,
                                icon: 'garis-hdalam',
                                getSubmenuItems: function () {
                                    return [['Garis penuh', 'solid'], ['Putus-putus', 'dashed'], ['Titik-titik', 'dotted']].map(function (pola) {
                                        return {
                                            type: 'menuitem',
                                            text: cekAktif(pola[0], gayaGaris.pola === pola[1]),
                                            onAction: function () {
                                                gayaGaris.pola = pola[1];
                                                perbaruiGarisTerpasang();
                                            }
                                        };
                                    });
                                }
                            }
                        ]);
                    }
                });

                // Registrasi ikon penspasian ala Word
                editor.ui.registry.addIcon('line-spacing-word',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<path d="M5.5 4.5L3 7.5h2v9H3l2.5 3 2.5-3h-2v-9h2L5.5 4.5z" fill="#0284c7"/>' +
                    '<rect x="10" y="5.5" width="10" height="1.8" rx="0.9" fill="currentColor"/>' +
                    '<rect x="10" y="10" width="10" height="1.8" rx="0.9" fill="currentColor"/>' +
                    '<rect x="10" y="14.5" width="10" height="1.8" rx="0.9" fill="currentColor"/>' +
                    '<rect x="10" y="19" width="10" height="1.8" rx="0.9" fill="currentColor"/>' +
                    '</svg>');

                editor.ui.registry.addIcon('spasi-check',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<path d="M4.5 12.5L9.5 17.5L19.5 6.5" stroke="#16a34a" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>' +
                    '</svg>');

                editor.ui.registry.addIcon('spasi-kosong',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"></svg>');

                editor.ui.registry.addIcon('spasi-sebelum',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<path d="M12 2.5v5.5m0 0l-2.5-2.5m2.5 2.5l2.5-2.5" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
                    '<line x1="5" y1="12.5" x2="19" y2="12.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="16.5" x2="19" y2="16.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="20.5" x2="19" y2="20.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '</svg>');

                editor.ui.registry.addIcon('spasi-sesudah',
                    '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">' +
                    '<line x1="5" y1="3.5" x2="19" y2="3.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="7.5" x2="19" y2="7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<line x1="5" y1="11.5" x2="19" y2="11.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>' +
                    '<path d="M12 16v5.5m0 0l-2.5-2.5m2.5 2.5l2.5-2.5" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>' +
                    '</svg>');

                if (typeof penyetelanEditorEkstra === 'function') penyetelanEditorEkstra(editor);
            }
        }, {{ Illuminate\Support\Js::from($opsiEditorEkstra) }}));
    });
