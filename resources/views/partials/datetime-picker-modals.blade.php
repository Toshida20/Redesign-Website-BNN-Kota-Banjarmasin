{{-- ============================================================ --}}
{{-- MODAL PICKER TANGGAL & WAKTU (MENIMPA MODAL YANG SUDAH ADA) --}}
{{-- ============================================================ --}}
<div id="modalCustomDatePicker" class="dtp-modal-backdrop" style="display: none;">
    <div class="dtp-card" role="dialog" aria-modal="true" aria-labelledby="datePickerModalTitle">
        <div class="dtp-header">
            <h4 class="dtp-title" id="datePickerModalTitle">Pilih Tanggal</h4>
        </div>

        <div class="dtp-month-year-bar">
            <button type="button" class="dtp-nav-btn" id="dtpPrevMonth" aria-label="Bulan Sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
            </button>
            <div class="dtp-month-year-center">
                <button type="button" class="dtp-day-btn-header" id="dtpDayHeaderBtn" title="Tanggal yang dipilih">1</button>
                <button type="button" class="dtp-month-btn" id="dtpMonthBtn" title="Klik untuk memilih bulan">Januari</button><span class="dtp-comma">,</span>
                <button type="button" class="dtp-year-btn" id="dtpYearBtn" title="Klik untuk memilih tahun">2026</button>
            </div>
            <button type="button" class="dtp-nav-btn" id="dtpNextMonth" aria-label="Bulan Berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
            </button>
        </div>

        <div class="dtp-body">
            <!-- View 1: Kalender Grid -->
            <div id="dtpCalendarView">
                <div class="dtp-weekdays">
                    <span>Min</span>
                    <span>Sen</span>
                    <span>Sel</span>
                    <span>Rab</span>
                    <span>Kam</span>
                    <span>Jum</span>
                    <span>Sab</span>
                </div>
                <div class="dtp-days-grid" id="dtpDaysGrid"></div>
            </div>

            <!-- View 2: Daftar Bulan Scrollable (Looping Tanpa Scrollbar) -->
            <div id="dtpMonthView" class="dtp-month-list" style="display: none;">
                @for($rep = 0; $rep < 3; $rep++)
                    @foreach(['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'] as $idx => $namaBulan)
                        <button type="button" class="dtp-month-option" data-month="{{ $idx + 1 }}">{{ $namaBulan }}</button>
                    @endforeach
                @endfor
            </div>

            <!-- View 3: Grid Pilihan Tahun (6x5) -->
            <div id="dtpYearView" class="dtp-year-grid" style="display: none;"></div>
        </div>

        <div class="dtp-footer">
            <button type="button" class="dtp-primary-btn" id="dtpConfirmBtn">Terapkan Tanggal</button>
            <button type="button" class="dtp-cancel-btn" id="dtpCancelBtn">Batal</button>
        </div>
    </div>
</div>

<div id="modalCustomTimePicker" class="dtp-modal-backdrop" style="display: none;">
    <div class="dtp-card" role="dialog" aria-modal="true" aria-labelledby="timePickerModalTitle">
        <div class="dtp-header">
            <h4 class="dtp-title" id="timePickerModalTitle">Atur Waktu Rilis</h4>
        </div>

        <div class="dtp-body dtp-time-body">
            <!-- Jam Analog -->
            <div class="dtp-analog-clock" id="dtpAnalogClock">
                <div class="dtp-clock-ticks" id="dtpClockTicks"></div>
                <div class="dtp-clock-hand dtp-hour-hand" id="dtpClockHourHand"></div>
                <div class="dtp-clock-hand dtp-minute-hand" id="dtpClockMinuteHand"></div>
                <div class="dtp-clock-hand dtp-second-hand" id="dtpClockSecondHand"></div>
                <div class="dtp-clock-center-dot"></div>
            </div>

            <!-- 3 Kotak Dropdown Jam, Menit, AM/PM -->
            <div class="dtp-time-select-row">
                <div class="dtp-time-select-wrap">
                    <select id="dtpTimeHour" class="dtp-time-select" aria-label="Jam">
                        @for($h = 1; $h <= 12; $h++)
                            <option value="{{ $h }}">{{ str_pad((string) $h, 2, '0', STR_PAD_LEFT) }}</option>
                        @endfor
                    </select>
                    <i class="fa-solid fa-caret-down dtp-time-caret"></i>
                </div>
                <div class="dtp-time-select-wrap">
                    <select id="dtpTimeMinute" class="dtp-time-select" aria-label="Menit">
                        @for($m = 0; $m <= 59; $m++)
                            <option value="{{ $m }}">{{ str_pad((string) $m, 2, '0', STR_PAD_LEFT) }}</option>
                        @endfor
                    </select>
                    <i class="fa-solid fa-caret-down dtp-time-caret"></i>
                </div>
                <div class="dtp-time-select-wrap">
                    <select id="dtpTimePeriod" class="dtp-time-select" aria-label="AM atau PM">
                        <option value="AM">AM</option>
                        <option value="PM">PM</option>
                    </select>
                    <i class="fa-solid fa-caret-down dtp-time-caret"></i>
                </div>
            </div>
        </div>

        <div class="dtp-footer">
            <button type="button" class="dtp-primary-btn" id="dtpTimeConfirmBtn">Terapkan Waktu</button>
            <button type="button" class="dtp-cancel-btn" id="dtpTimeCancelBtn">Batal</button>
        </div>
    </div>
</div>
