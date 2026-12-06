@extends('layouts.admin')

@section('title', 'Statistik Perkembangan - BNN Kota Banjarmasin')

@section('content')
<div class="admin-page-container">

    <div class="admin-perkembangan-header">
        <h1 class="admin-page-heading mb-0">Statistik Perkembangan</h1>
    </div>

    {{-- Frame Container Utama (Filter Statis Menyatu di Bagian Atas Card) --}}
    <div class="admin-perkembangan-card">

        {{-- Navigasi / Filter Bar Statis di Bagian Atas Card (Tetap Diam Saat Konten Digulir) --}}
        <div class="admin-perkembangan-card-topbar">
            <form action="{{ route('admin.statistik.perkembangan') }}" method="GET" id="filter-tipe-form" class="admin-perkembangan-filter-form">
                <input type="hidden" name="tahun" value="{{ $selectedTahun }}">
                <input type="hidden" name="bulan" value="{{ $selectedBulan }}">
                
                <div class="admin-select-wrapper">
                    <select name="metrik" id="metrik-select" class="admin-select" onchange="this.form.submit()">
                        <option value="unggahan" {{ $selectedMetrik === 'unggahan' ? 'selected' : '' }}>Unggahan</option>
                        <option value="pembaca" {{ $selectedMetrik === 'pembaca' ? 'selected' : '' }}>Pembaca</option>
                    </select>
                </div>

                <div class="admin-select-wrapper">
                    <select name="jenis" id="jenis-select" class="admin-select" onchange="this.form.submit()">
                        <option value="berita" {{ $selectedJenis === 'berita' ? 'selected' : '' }}>Berita</option>
                        <option value="laporan" {{ $selectedJenis === 'laporan' ? 'selected' : '' }}>Laporan</option>
                    </select>
                </div>

                <button type="submit" class="admin-filter-btn">
                    Saring
                </button>
            </form>
        </div>

        <div class="admin-table-layout-wrapper">
            
            {{-- Viewport Scrollable untuk Menampilkan Konten Grafik Perkembangan --}}
            <div class="admin-table-scroll-viewport admin-perkembangan-viewport" id="tableScrollViewport">
                <div class="admin-perkembangan-content">

                    {{-- 1. Grid Dua Donut Chart (DI ATAS) --}}
                    <div class="perkembangan-donut-grid">
                        
                        {{-- Kartu Kiri: Donut Chart Tahunan --}}
                        <div class="perkembangan-inner-card">
                            <div class="perkembangan-card-header">
                                <h3 class="perkembangan-card-title">{{ $cardTahunTitle }}</h3>

                                <form action="{{ route('admin.statistik.perkembangan') }}" method="GET" class="chart-header-filter">
                                    <input type="hidden" name="metrik" value="{{ $selectedMetrik }}">
                                    <input type="hidden" name="jenis" value="{{ $selectedJenis }}">
                                    <input type="hidden" name="bulan" value="{{ $selectedBulan }}">
                                    
                                    <div class="admin-select-wrapper admin-select-sm">
                                        <select name="tahun" class="admin-select admin-select-sm" onchange="this.form.submit()">
                                            @for($y = 2020; $y <= 2027; $y++)
                                                <option value="{{ $y }}" {{ $selectedTahun === $y ? 'selected' : '' }}>{{ $y }}</option>
                                            @endfor
                                        </select>
                                    </div>
                                </form>
                            </div>

                            <div class="perkembangan-donut-body">
                                @if(empty($donutTahun))
                                    <div class="perkembangan-donut-empty">Belum ada data pada tahun ini.</div>
                                @else
                                    <div class="perkembangan-donut-canvas-wrap">
                                        <canvas id="donutChartTahun" width="180" height="180"></canvas>
                                    </div>
                                    <div class="perkembangan-legend-list">
                                        @foreach($donutTahun as $item)
                                            <div class="perkembangan-legend-item">
                                                <span class="perkembangan-legend-dot" style="background-color: {{ $item['color'] }};"></span>
                                                <span class="perkembangan-legend-label">{{ $item['name'] }} ({{ $item['value'] }})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Kartu Kanan: Donut Chart Bulanan --}}
                        <div class="perkembangan-inner-card">
                            <div class="perkembangan-card-header">
                                <h3 class="perkembangan-card-title">{{ $cardBulanTitle }}</h3>

                                <form action="{{ route('admin.statistik.perkembangan') }}" method="GET" class="chart-header-filter">
                                    <input type="hidden" name="metrik" value="{{ $selectedMetrik }}">
                                    <input type="hidden" name="jenis" value="{{ $selectedJenis }}">
                                    <input type="hidden" name="tahun" value="{{ $selectedTahun }}">
                                    
                                    <div class="admin-select-wrapper admin-select-sm">
                                        <select name="bulan" class="admin-select admin-select-sm" onchange="this.form.submit()">
                                            @foreach($bulanList as $num => $namaBln)
                                                <option value="{{ $num }}" {{ $selectedBulan === $num ? 'selected' : '' }}>{{ $namaBln }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </form>
                            </div>

                            <div class="perkembangan-donut-body">
                                @if(empty($donutBulan))
                                    <div class="perkembangan-donut-empty">Belum ada data pada bulan ini.</div>
                                @else
                                    <div class="perkembangan-donut-canvas-wrap">
                                        <canvas id="donutChartBulan" width="180" height="180"></canvas>
                                    </div>
                                    <div class="perkembangan-legend-list">
                                        @foreach($donutBulan as $item)
                                            <div class="perkembangan-legend-item">
                                                <span class="perkembangan-legend-dot" style="background-color: {{ $item['color'] }};"></span>
                                                <span class="perkembangan-legend-label">{{ $item['name'] }} ({{ $item['value'] }})</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>

                    </div>

                    {{-- 2. Kartu Bar Chart Bawah (Perkembangan Dari Tahun ke Tahun) --}}
                    <div class="perkembangan-inner-card perkembangan-bar-card">
                        <div class="perkembangan-card-header">
                            <h3 class="perkembangan-card-title">{{ $cardHistoryTitle }}</h3>
                        </div>
                        <div class="perkembangan-bar-body">
                            <div class="perkembangan-bar-canvas-wrap">
                                <canvas id="barChartHistory" width="800" height="200"></canvas>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Custom Vertical Scrollpad Universal BNN (Menempel Pas dari Atas sampai Bawah Card) --}}
            <div class="admin-table-scrollpad admin-perkembangan-scrollpad" id="adminScrollpad">
                <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-up" id="scrollUpBtn" title="Gulir ke Atas">&#9650;</button>
                <div class="scrollpad-track" id="scrollpadTrack">
                    <div class="scrollpad-thumb" id="scrollpadThumb"></div>
                </div>
                <button type="button" class="scrollpad-arrow-btn scrollpad-arrow-down" id="scrollDownBtn" title="Gulir ke Bawah">&#9660;</button>
            </div>

        </div>
    </div>

</div>

{{-- Skrip Rendering & Animasi Memutar (Spin/Sweep Clockwise) --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const donutTahunData = @json($donutTahun);
    const donutBulanData = @json($donutBulan);
    const barHistoryData = @json($barHistory);

    function easeOutQuart(x) {
        return 1 - Math.pow(1 - x, 4);
    }

    function easeOutCubic(x) {
        return 1 - Math.pow(1 - x, 3);
    }

    // Dapatkan warna chart sesuai tema yang aktif
    function getThemeChartColors() {
        const rootStyle = getComputedStyle(document.documentElement);
        const theme = document.documentElement.getAttribute('data-admin-theme') || 'default';
        const isDark = theme === 'gelap' || theme === 'tengah-malam';

        // Teks label tahun: di dark mode putih (#ffffff), di tema lain mengikuti warna teks header/utama tema
        const yearTextColor = isDark 
            ? '#ffffff' 
            : (rootStyle.getPropertyValue('--adm-table-header-text').trim() || '#334155');

        // Teks nilai sumbu Y: di dark mode abu-abu terang (#cbd5e1), di tema lain mengikuti warna teks muted
        const yAxisTextColor = isDark 
            ? '#cbd5e1' 
            : (rootStyle.getPropertyValue('--adm-table-text-muted').trim() || '#64748b');

        // Garis horizontal kisi (gridline)
        const gridLineColor = isDark 
            ? 'rgba(255, 255, 255, 0.15)' 
            : (rootStyle.getPropertyValue('--adm-table-row-border').trim() || '#e2e8f0');

        // Garis batas pemisah donat
        const donutStrokeColor = isDark 
            ? (rootStyle.getPropertyValue('--adm-table-bg').trim() || '#1e2023') 
            : '#ffffff';

        return {
            yearTextColor,
            yAxisTextColor,
            gridLineColor,
            donutStrokeColor,
            isDark
        };
    }

    // Inisialisasi Canvas dengan Resolusi Tinggi (Retina Display)
    function setupCanvas(canvasId) {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return null;
        const dpr = window.devicePixelRatio || 1;
        const rect = canvas.getBoundingClientRect();
        const displayWidth = rect.width || parseInt(canvas.getAttribute('width'), 10) || 180;
        const displayHeight = rect.height || parseInt(canvas.getAttribute('height'), 10) || 180;

        canvas.width = Math.round(displayWidth * dpr);
        canvas.height = Math.round(displayHeight * dpr);

        const ctx = canvas.getContext('2d');
        ctx.scale(dpr, dpr);

        return { canvas, ctx, width: displayWidth, height: displayHeight };
    }

    // Animasi Donut Chart dengan Rotasi Memutar Searah Jarum Jam
    function animateDonut(canvasId, items) {
        const setup = setupCanvas(canvasId);
        if (!setup) return;
        const { ctx, width, height } = setup;
        const chartColors = getThemeChartColors();

        const total = items.reduce((sum, it) => sum + (it.value || 0), 0) || 1;
        const cx = width / 2;
        const cy = height / 2;
        const outerRadius = Math.min(cx, cy) - 6;
        const innerRadius = outerRadius * 0.48; // Lubang tengah donat

        const duration = 1200; // 1.2 detik durasi animasi
        const startTime = performance.now();

        function render(now) {
            const elapsed = now - startTime;
            const progress = Math.min(1, elapsed / duration);
            const ease = easeOutQuart(progress);

            ctx.clearRect(0, 0, width, height);

            // Rotasi memutar dari posisi jam 12 (-90 derajat)
            const initialAngle = -Math.PI / 2;
            let currentAngle = initialAngle;
            const maxSweep = ease * 2 * Math.PI;

            items.forEach((item) => {
                const sliceAngle = (item.value / total) * (2 * Math.PI);
                const currentStart = currentAngle;
                const targetEnd = currentStart + sliceAngle;

                if (currentStart - initialAngle >= maxSweep) {
                    return;
                }

                const currentEnd = Math.min(targetEnd, initialAngle + maxSweep);

                // Gambar Irisan Donat
                ctx.beginPath();
                ctx.arc(cx, cy, outerRadius, currentStart, currentEnd, false);
                ctx.arc(cx, cy, innerRadius, currentEnd, currentStart, true);
                ctx.closePath();

                ctx.fillStyle = item.color;
                ctx.fill();

                ctx.strokeStyle = chartColors.donutStrokeColor;
                ctx.lineWidth = 2.5;
                ctx.stroke();

                // Animasi Teks Angka di Tengah Irisan (Muncul Halus saat irisan mendekati selesai)
                if (progress > 0.55 && (currentEnd - currentStart) > 0.15) {
                    const textProgress = Math.min(1, (progress - 0.55) / 0.45);
                    const midAngle = (currentStart + targetEnd) / 2;
                    const textRadius = (outerRadius + innerRadius) / 2;
                    const tx = cx + Math.cos(midAngle) * textRadius;
                    const ty = cy + Math.sin(midAngle) * textRadius;

                    ctx.save();
                    ctx.globalAlpha = textProgress;
                    ctx.fillStyle = '#ffffff';
                    ctx.font = '700 12px "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillText(item.value, tx, ty);
                    ctx.restore();
                }

                currentAngle += sliceAngle;
            });

            if (progress < 1) {
                requestAnimationFrame(render);
            }
        }

        requestAnimationFrame(render);
    }

    // Helper Rounded Rect
    function drawRoundedRect(ctx, x, y, width, height, radius) {
        ctx.beginPath();
        ctx.moveTo(x + radius, y);
        ctx.lineTo(x + width - radius, y);
        ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
        ctx.lineTo(x + width, y + height);
        ctx.lineTo(x, y + height);
        ctx.lineTo(x, y + radius);
        ctx.quadraticCurveTo(x, y, x + radius, y);
        ctx.closePath();
    }

    // Animasi Bar Chart (Meningkat dari bawah ke atas)
    function animateBar(canvasId, items) {
        const setup = setupCanvas(canvasId);
        if (!setup) return;
        const { ctx, width, height } = setup;
        const chartColors = getThemeChartColors();

        const maxItemVal = Math.max(...items.map(it => it.value || 0), 1);
        // Skala mengikuti data nyata dengan langkah yang tetap agar sumbu Y mudah dibaca.
        const stepBase = maxItemVal / 4;
        const magnitude = Math.pow(10, Math.floor(Math.log10(stepBase || 1)));
        const step = Math.max(1, Math.ceil(stepBase / magnitude) * magnitude);
        const yMax = step * 4;
        const yTicks = [0, step, step * 2, step * 3, step * 4];

        const paddingLeft = 45;
        const paddingRight = 20;
        const paddingTop = 20;
        const paddingBottom = 35;

        const chartW = width - paddingLeft - paddingRight;
        const chartH = height - paddingTop - paddingBottom;
        const baseY = height - paddingBottom;

        const duration = 1100;
        const startTime = performance.now();

        function render(now) {
            const elapsed = now - startTime;
            const progress = Math.min(1, elapsed / duration);
            const ease = easeOutCubic(progress);

            ctx.clearRect(0, 0, width, height);

            // 1. Gambar Garis Kisi Horizontal dan Label Sumbu Y
            ctx.font = '500 11px "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
            ctx.textAlign = 'right';
            ctx.textBaseline = 'middle';

            yTicks.forEach(tickVal => {
                const tickY = baseY - (tickVal / yMax) * chartH;

                ctx.strokeStyle = chartColors.gridLineColor;
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(paddingLeft, tickY);
                ctx.lineTo(width - paddingRight, tickY);
                ctx.stroke();

                ctx.fillStyle = chartColors.yAxisTextColor;
                ctx.fillText(tickVal, paddingLeft - 10, tickY);
            });

            // 2. Gambar Batang (Bar)
            const count = items.length;
            const slotWidth = chartW / count;
            const barWidth = Math.min(52, slotWidth * 0.68);

            items.forEach((item, idx) => {
                const barCenter = paddingLeft + (idx + 0.5) * slotWidth;
                const barX = barCenter - barWidth / 2;
                const fullBarH = (item.value / yMax) * chartH;
                const currentBarH = Math.max(0, fullBarH * ease);
                const barY = baseY - currentBarH;

                if ((item.value || 0) > 0) {
                    // Batang dengan sudut atas membulat
                    ctx.fillStyle = item.color;
                    drawRoundedRect(ctx, barX, barY, barWidth, currentBarH, 6);
                    ctx.fill();

                    // Teks Angka di Dalam Batang
                    if (progress > 0.4 && currentBarH > 18) {
                        const textAlpha = Math.min(1, (progress - 0.4) / 0.6);
                        ctx.save();
                        ctx.globalAlpha = textAlpha;
                        ctx.fillStyle = '#ffffff';
                        ctx.font = '700 12px "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.fillText(item.value, barCenter, barY + currentBarH / 2);
                        ctx.restore();
                    }
                }

                // Label Tahun di Bawah Batang (Putih pada Dark Mode, Menyesuaikan Tema Lainnya)
                ctx.fillStyle = chartColors.yearTextColor;
                ctx.font = '600 12px "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif';
                ctx.textAlign = 'center';
                ctx.textBaseline = 'top';
                ctx.fillText(item.year, barCenter, baseY + 8);
            });

            if (progress < 1) {
                requestAnimationFrame(render);
            }
        }

        requestAnimationFrame(render);
    }

    // Jalankan Animasi Seluruh Chart
    function renderAllCharts() {
        animateDonut('donutChartTahun', donutTahunData);
        animateDonut('donutChartBulan', donutBulanData);
        animateBar('barChartHistory', barHistoryData);
    }

    renderAllCharts();
    setTimeout(function() {
        window.dispatchEvent(new Event('resize'));
    }, 150);

    // Pantau perubahan tema secara real-time
    const themeObserver = new MutationObserver(function(mutations) {
        for (const m of mutations) {
            if (m.attributeName === 'data-admin-theme') {
                renderAllCharts();
    setTimeout(function() {
        window.dispatchEvent(new Event('resize'));
    }, 150);
                break;
            }
        }
    });
    themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['data-admin-theme'] });
});
</script>
@endsection
