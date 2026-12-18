<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $template->name }} - ID Cards</title>
    <style>
        @page { size: A4; margin: 10mm; }
        * { box-sizing: border-box; }
        body { font-family: Arial, sans-serif; margin: 0; padding: 12px; background: #f8fafc; }
        .no-print { margin-bottom: 14px; display: flex; gap: 10px; align-items: center; }
        .btn { padding: 8px 14px; border: none; border-radius: 6px; background: #1e3a8a; color: #fff; cursor: pointer; font-size: 13px; }
        .grid { display: flex; flex-wrap: wrap; gap: 6mm; }
        .card {
            position: relative;
            overflow: hidden;
            width: {{ $template->orientation === 'landscape' ? '85.6mm' : '54mm' }};
            height: {{ $template->orientation === 'landscape' ? '54mm' : '85.6mm' }};
            background-color: {{ $template->background_color ?: '#ffffff' }};
            @if ($template->background_image)
                background-image: url('{{ asset($template->background_image) }}');
                background-size: cover;
                background-position: center;
            @endif
            border: 0.2mm solid #cbd5e1;
            page-break-inside: avoid;
        }
        .el {
            position: absolute;
            overflow: hidden;
            display: flex;
            align-items: center;
            padding: 0.3mm 0.6mm;
            line-height: 1.2;
        }
        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button class="btn" onclick="window.print()">Print / Save as PDF</button>
        <span>{{ count($students) }} ID Card(s) ready ({{ $template->name }})</span>
    </div>

    <div class="grid">
        @php
            $scale = 1 / 6; // 6px = 1mm
        @endphp
        @foreach ($students as $student)
            <div class="card">
                @foreach ($template->elements ?? [] as $el)
                    @php
                        $type = $el['type'] ?? 'text';
                        $xMm = round(($el['x'] ?? 0) * $scale, 2);
                        $yMm = round(($el['y'] ?? 0) * $scale, 2);
                        $wMm = round(($el['width'] ?? 80) * $scale, 2);
                        $hMm = round(($el['height'] ?? 20) * $scale, 2);
                        $rMm = round(($el['borderRadius'] ?? 0) * $scale, 2);
                        $fsPt = round(($el['fontSize'] ?? 12) * 0.45, 2);
                        $align = $el['textAlign'] ?? 'left';
                        $jc = $align === 'center' ? 'center' : ($align === 'right' ? 'flex-end' : 'flex-start');
                        $bg = ($type === 'house_badge' && !empty($student['house_color']))
                            ? $student['house_color']
                            : ($el['backgroundColor'] ?? 'transparent');
                        $key = trim((string) ($el['key'] ?? ''), '{}');
                        $text = ($type === 'placeholder' || $type === 'house_badge')
                            ? ($student[$key] ?? ($el['text'] ?? ''))
                            : ($el['text'] ?? '');
                    @endphp
                    <div class="el" style="
                        left: {{ $xMm }}mm;
                        top: {{ $yMm }}mm;
                        width: {{ $wMm }}mm;
                        height: {{ $hMm }}mm;
                        z-index: {{ $el['zIndex'] ?? 1 }};
                        border-radius: {{ $rMm }}mm;
                        background-color: {{ $bg }};
                        @if (!empty($el['borderWidth']))
                            border: {{ round($el['borderWidth'] * $scale, 2) }}mm solid {{ $el['borderColor'] ?? '#000' }};
                        @endif
                        font-size: {{ $fsPt }}pt;
                        font-weight: {{ $el['fontWeight'] ?? '400' }};
                        color: {{ $el['color'] ?? '#0f172a' }};
                        justify-content: {{ $jc }};
                        text-align: {{ $align }};
                    ">
                        @if ($type === 'photo')
                            @if (!empty($student['photo_url']))
                                <img src="{{ $student['photo_url'] }}" alt="" style="width:100%;height:100%;object-fit:cover;">
                            @else
                                <span style="font-size:6pt;color:#64748b;">PHOTO</span>
                            @endif
                        @elseif ($type === 'image' && !empty($el['imageUrl']))
                            <img src="{{ $el['imageUrl'] }}" alt="" style="width:100%;height:100%;object-fit:contain;">
                        @elseif ($type !== 'shape')
                            {{ $text }}
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</body>
</html>
