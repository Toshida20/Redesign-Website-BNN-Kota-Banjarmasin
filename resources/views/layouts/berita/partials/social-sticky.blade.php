{{-- Rail media sosial memakai sticky murni seperti .profil-sidebar: menempel di bawah navbar lalu berhenti di atas footer --}}
<div class="berita-social-rail-track">
    <aside class="berita-social-rail" aria-label="Media sosial Badan Narkotika Nasional Kota Banjarmasin">
        @if($denganTts ?? false)
            <div class="berita-tts-wrap" id="beritaTtsWrap">
                <button type="button"
                        class="berita-tts-btn"
                        id="btnBeritaTts"
                        aria-label="Dengarkan berita (Text-to-Speech)"
                        aria-expanded="false"
                        aria-controls="beritaTtsDropdown"
                        title="Dengarkan Berita">
                    <svg class="berita-tts-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 18v-6a9 9 0 0 1 18 0v6" />
                        <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z" />
                        <line class="berita-tts-wave berita-tts-wave-1" x1="9.5" y1="13" x2="9.5" y2="19" />
                        <line class="berita-tts-wave berita-tts-wave-2" x1="12" y1="11" x2="12" y2="19" />
                        <line class="berita-tts-wave berita-tts-wave-3" x1="14.5" y1="14" x2="14.5" y2="19" />
                    </svg>
                </button>
                <div class="berita-tts-dropdown" id="beritaTtsDropdown" role="region" aria-label="Kontrol Audio Berita" hidden>
                    <button type="button"
                            class="berita-tts-play-btn"
                            id="btnBeritaTtsPlayPause"
                            aria-label="Putar audio berita"
                            title="Putar">
                        <i class="fa-solid fa-play" id="iconBeritaTtsPlayPause" aria-hidden="true"></i>
                    </button>
                    <span class="berita-tts-timer" id="beritaTtsTimer" aria-live="off">0:00</span>
                </div>
            </div>
        @endif
        <a href="https://www.facebook.com/" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
            <i class="fa-brands fa-facebook-f"></i>
        </a>
        <a href="https://www.twitter.com/" target="_blank" rel="noopener noreferrer" aria-label="Twitter" class="twitter">
            <i class="fa-brands fa-twitter"></i>
        </a>
        <a href="https://www.whatsapp.com/" target="_blank" rel="noopener noreferrer" aria-label="Whatsapp" class="whatsapp">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
        <a href="https://www.telegram.com/" target="_blank" rel="noopener noreferrer" aria-label="Telegram" class="telegram">
            <i class="fa-brands fa-telegram"></i>
        </a>
    </aside>
</div>
