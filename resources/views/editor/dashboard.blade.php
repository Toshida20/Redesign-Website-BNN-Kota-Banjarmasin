@extends('layouts.editor')

@section('title', 'Tampilan Dashboard Editor - BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container">
    <div class="admin-theme-settings-wrapper">
        <h1 class="admin-page-heading mb-4">Tampilan Dashboard Editor</h1>

        @php
            $themes = [
                [
                    'id' => 'default',
                    'name' => 'Default',
                    'colors' => ['#212529', '#eaedf0', '#105eb3', '#0084ff']
                ],
                [
                    'id' => 'terang',
                    'name' => 'Terang',
                    'colors' => ['#eaedf0', '#9ba1a6', '#de4f0d', '#00afdb']
                ],
                [
                    'id' => 'gelap',
                    'name' => 'Gelap',
                    'colors' => ['#1655a0', '#2d2f31', '#191b1c', '#345cff']
                ],
                [
                    'id' => 'kopi',
                    'name' => 'Kopi',
                    'colors' => ['#4a423d', '#5c524c', '#caa88a', '#a3aa7e']
                ],
                [
                    'id' => 'ektoplasma',
                    'name' => 'Ektoplasma',
                    'colors' => ['#443456', '#57436e', '#a4b949', '#e0771c']
                ],
                [
                    'id' => 'tengah-malam',
                    'name' => 'Tengah Malam',
                    'colors' => ['#262b2e', '#394144', '#6ca7b4', '#de5046']
                ],
                [
                    'id' => 'dingin',
                    'name' => 'Dingin',
                    'colors' => ['#20343f', '#cde6ed', '#2e75b6', '#2f9aed']
                ],
                [
                    'id' => 'hangat',
                    'name' => 'Hangat',
                    'colors' => ['#2a2221', '#eeebe8', '#c13129', '#f38822']
                ]
            ];
        @endphp

        <div class="admin-theme-grid">
            @foreach($themes as $theme)
                <div class="admin-theme-card" data-theme-id="{{ $theme['id'] }}" id="card-theme-{{ $theme['id'] }}">
                    <div class="admin-theme-card-header">
                        <label class="admin-theme-radio-label" for="radio-{{ $theme['id'] }}">
                            <input type="radio" 
                                   name="admin_theme_choice" 
                                   value="{{ $theme['id'] }}" 
                                   class="admin-theme-radio-input"
                                   id="radio-{{ $theme['id'] }}">
                            <span class="admin-theme-custom-radio"></span>
                            <span class="admin-theme-name">{{ $theme['name'] }}</span>
                        </label>
                    </div>
                    <div class="admin-theme-swatches">
                        @foreach($theme['colors'] as $color)
                            <div class="admin-theme-swatch" style="background-color: {{ $color }};"></div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const defaultTheme = 'default';
        const savedTheme = localStorage.getItem('admin_theme_color') || defaultTheme;

        function applyTheme(themeId) {
            try {
                localStorage.setItem('admin_theme_color', themeId);
            } catch (e) {}

            document.documentElement.setAttribute('data-admin-theme', themeId);

            const allCards = document.querySelectorAll('.admin-theme-card');
            allCards.forEach(card => {
                const cardTheme = card.getAttribute('data-theme-id');
                const radio = card.querySelector('.admin-theme-radio-input');
                if (cardTheme === themeId) {
                    card.classList.add('active');
                    if (radio) radio.checked = true;
                } else {
                    card.classList.remove('active');
                    if (radio) radio.checked = false;
                }
            });
        }

        // Jalankan inisialisasi awal
        applyTheme(savedTheme);

        // Pasang event listener ke setiap card
        document.querySelectorAll('.admin-theme-card').forEach(card => {
            card.addEventListener('click', function (e) {
                const themeId = this.getAttribute('data-theme-id');
                if (themeId) {
                    applyTheme(themeId);
                }
            });
        });
    });
</script>
@endsection
