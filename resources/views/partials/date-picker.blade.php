{{--
    Date picker (school/billing screens).
    Calendar choice is driven by env only — no UI toggle:
      default_calendar=bs  -> Nepali (BS) picker via sajanmaharjan v5 library
      default_calendar=ad  -> native English date input
    Params: $id (unique prefix, required), $name (submitted field, default 'date'),
            $value (AD Y-m-d, default today)
    Always submits ONE hidden field ($name) holding the AD date, so backends
    and stored data never change. The visible input is display-only.
--}}
@php
    $pickerId = $id ?? 'date-picker';
    $pickerName = $name ?? 'date';
    $pickerValue = $value ?? now()->format('Y-m-d');
    $pickerMode = config('app.default_calendar') === 'bs' ? 'bs' : 'ad';
    $pickerBsValue = '';
    $pickerConverted = '';
    if ($pickerValue) {
        try {
            [$by, $bm, $bd] = \App\Services\NepaliCalendar::adToBs($pickerValue);
            $pickerBsValue = sprintf('%04d-%02d-%02d', $by, $bm, $bd);
            $pickerConverted = $pickerMode === 'bs'
                ? \App\Services\NepaliCalendar::formatBs($pickerValue) . ' = ' . $pickerValue . ' AD'
                : $pickerBsValue . ' BS';
        } catch (\Throwable $e) {
            $pickerConverted = $pickerMode === 'bs' ? $pickerValue . ' AD' : '';
        }
    }
@endphp

<div class="date-picker" data-picker="{{ $pickerId }}" data-mode="{{ $pickerMode }}">
    @if ($pickerMode === 'bs')
        @once
            <link href="{{ vasset('admin/plugins/nepali-datepicker/nepali.datepicker.v5.0.6.min.css') }}" rel="stylesheet" type="text/css"/>
        @endonce
        <input type="text" class="form-control picker-bs-input" id="{{ $pickerId }}-bs"
               placeholder="Select Nepali Date (YYYY-MM-DD)" value="{{ $pickerBsValue }}" autocomplete="off">
    @else
        <input type="date" class="form-control picker-ad" id="{{ $pickerId }}-ad" value="{{ $pickerValue }}">
    @endif
    <small class="text-muted picker-converted" id="{{ $pickerId }}-converted">{{ $pickerConverted }}</small>
    <input type="hidden" name="{{ $pickerName }}" id="{{ $pickerId }}" value="{{ $pickerValue }}">
</div>

@once
    @push('script')
        @if (config('app.default_calendar') === 'bs')
            <script src="{{ vasset('admin/plugins/nepali-datepicker/nepali.datepicker.v5.0.6.min.js') }}" type="text/javascript"></script>
        @endif
        <script>
            (function () {
                function pad(n) { return String(n).padStart(2, '0'); }
                function fmtAd(d) { return d.year + '-' + pad(d.month) + '-' + pad(d.day); }

                document.querySelectorAll('.date-picker').forEach(function (root) {
                    const mode = root.dataset.mode;
                    const hidden = root.querySelector('input[type=hidden]');
                    const note = root.querySelector('.picker-converted');

                    function syncNoteFromAd(adStr) {
                        if (!adStr || typeof NepaliFunctions === 'undefined') { note.textContent = ''; return; }
                        try {
                            const adObj = NepaliFunctions.ConvertToDateObject(adStr, 'YYYY-MM-DD');
                            if (!adObj) { note.textContent = ''; return; }
                            const bsObj = NepaliFunctions.AD2BS(adObj);
                            note.textContent = bsObj.year + '-' + pad(bsObj.month) + '-' + pad(bsObj.day) + ' BS';
                        } catch (e) { note.textContent = ''; }
                    }

                    if (mode === 'ad') {
                        const adInput = root.querySelector('.picker-ad');
                        adInput.addEventListener('change', function () {
                            hidden.value = adInput.value;
                            syncNoteFromAd(adInput.value);
                        });
                        return;
                    }

                    // BS mode: sajanmaharjan Nepali Datepicker v5
                    const bsInput = root.querySelector('.picker-bs-input');
                    function applyBs(bsObj) {
                        if (!bsObj || typeof NepaliFunctions === 'undefined') return;
                        const ad = NepaliFunctions.BS2AD(bsObj);
                        const adStr = ad.year + '-' + pad(ad.month) + '-' + pad(ad.day);
                        hidden.value = adStr;
                        bsInput.value = bsObj.year + '-' + pad(bsObj.month) + '-' + pad(bsObj.day);
                        note.textContent = NepaliFunctions.BS.GetFullDate(bsObj) + ' BS = ' + adStr + ' AD';
                    }
                    if (typeof bsInput.NepaliDatePicker === 'function') {
                        bsInput.NepaliDatePicker({
                            dateFormat: 'YYYY-MM-DD',
                            language: 'nepali',
                            onSelect: function (selected) {
                                if (selected && selected.year) applyBs(selected);
                            }
                        });
                    }
                    bsInput.addEventListener('change', function () {
                        const obj = typeof NepaliFunctions !== 'undefined'
                            ? NepaliFunctions.ConvertToDateObject(bsInput.value.trim(), 'YYYY-MM-DD') : null;
                        if (obj) applyBs(obj);
                        else if (!bsInput.value.trim()) { hidden.value = ''; note.textContent = ''; }
                    });
                });
            })();
        </script>
    @endpush
@endonce
