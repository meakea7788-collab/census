<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <style>
        @page {
            size: A4 portrait;
            margin: 1cm;
            mso-page-orientation: portrait;
        }
        body {
            font-family: "Khmer OS System", "Noto Sans Khmer", "Khmer OS", Arial, sans-serif;
            font-size: 10pt;
        }
        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 12px;
        }
        th, td {
            border: 0.5pt solid #000000;
            padding: 2px 2px;
            text-align: center;
            vertical-align: middle;
            font-size: 8pt;
        }
        th {
            background-color: #E2EFDA;
            font-weight: bold;
        }
        .th-main {
            background-color: #E2EFDA;
            font-weight: bold;
        }
        .th-warning {
            background-color: #FFF2CC;
        }
        .th-primary {
            background-color: #DDEBF7;
        }
        .th-info {
            background-color: #E2EFDA;
        }
        .th-female {
            color: #C00000;
            font-weight: bold;
        }
        .td-left {
            text-align: left;
            padding-left: 6px;
        }
        .tr-total {
            background-color: #F2F2F2;
            font-weight: bold;
        }
        .section-title {
            font-size: 11pt;
            font-weight: bold;
            color: #1f4e78;
            padding: 8px 0 4px 0;
            text-align: left;
            border: none !important;
        }
        .header-title {
            font-size: 14pt;
            font-weight: bold;
            text-align: center;
        }
        .header-sub {
            font-size: 11pt;
            font-weight: bold;
            text-align: center;
        }
        .no-border {
            border: none !important;
        }
    </style>
</head>
<body>
    {{-- Header Information --}}
    @php
        $addressParts = array_map('trim', explode(',', (string) ($schoolInfo?->school_address ?? '')));
        if (count($addressParts) === 4) {
            $districtOffice = str_starts_with($addressParts[2], 'ស្រុក') || str_starts_with($addressParts[2], 'ក្រុង') || str_starts_with($addressParts[2], 'ខណ្ឌ')
                ? $addressParts[2]
                : 'ស្រុក' . $addressParts[2];
        } elseif (count($addressParts) >= 3) {
            $districtPart = $addressParts[count($addressParts) - 2];
            $districtOffice = str_starts_with($districtPart, 'ស្រុក') || str_starts_with($districtPart, 'ក្រុង') || str_starts_with($districtPart, 'ខណ្ឌ')
                ? $districtPart
                : 'ស្រុក' . $districtPart;
        } else {
            $districtOffice = $schoolInfo?->school_address ?? '........................';
        }

        if (!empty($villageId) && isset($villages)) {
            $matchedVill = $villages->firstWhere('id', $villageId);
            $villageDisplay = $matchedVill ? $matchedVill->name : ($schoolInfo?->school_village ?: ($addressParts[0] ?? '........................'));
        } else {
            $villageDisplay = $schoolInfo?->school_village ?: ($addressParts[0] ?? '........................');
        }
    @endphp
    <table>
        <tr>
            <td colspan="39" class="header-title no-border">ព្រះរាជាណាចក្រកម្ពុជា</td>
        </tr>
        <tr>
            <td colspan="39" class="header-sub no-border">ជាតិ សាសនា ព្រះមហាក្សត្រ</td>
        </tr>
        <tr>
            <td colspan="39" class="no-border" style="text-align: center;">***</td>
        </tr>
        <tr>
            <td colspan="20" class="no-border" style="text-align: left; font-size: 10pt;">
                <strong>ការិយាល័យអប់រំ យុវជន និងកីឡា:</strong> {{ $districtOffice }}<br>
                <strong>កម្រងសាលា:</strong> {{ $schoolInfo?->group_school_name ?? '........................' }}<br>
                <strong>សាលាបឋមសិក្សា:</strong> {{ $schoolInfo?->school_name ?? '........................' }}<br>
                <strong>ភូមិ:</strong> {{ $villageDisplay }}
            </td>
            <td colspan="19" class="no-border" style="text-align: right; vertical-align: top; font-size: 10pt;">
                <strong>ឆ្នាំសិក្សា:</strong> {{ $selectedYear ?: 'គ្រប់ឆ្នាំ' }}
            </td>
        </tr>
        <tr>
            <td colspan="{{ ($startAge === 0 && $endAge === 55) ? 39 : ($endAge - $startAge + 1) * 2 + 5 }}" class="header-title no-border" style="padding: 10px 0; font-size: 13pt;">
                តារាងស្ថិតិអាយុប្រជាជនតាមភូមិ ({{ $startAge }} ឆ្នាំ ដល់ {{ $endAge }} ឆ្នាំ)
            </td>
        </tr>
    </table>

    @if ($startAge === 0 && $endAge === 55)
    {{-- Part 1: Ages 0 to 12 --}}
    <table>
        <tr>
            <td colspan="39" class="section-title no-border">ផ្នែកទី ១: អាយុ 0 ដល់ ១២ ឆ្នាំ</td>
        </tr>
        <thead>
            <tr>
                <th rowspan="2" class="th-main" style="width: 45px;">ល.រ</th>
                <th rowspan="2" class="th-main" style="width: 140px;">ភូមិ</th>
                @for ($a = 0; $a <= 12; $a++)
                    <th colspan="2" class="th-main">{{ $a }} ឆ្នាំ</th>
                @endfor
            </tr>
            <tr>
                @for ($a = 0; $a <= 12; $a++)
                    <th class="th-main">ស</th>
                    <th class="th-main th-female">ស្រី</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @foreach ($ageRows as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="td-left">{{ $row['village_name'] }}</td>
                    @for ($a = 0; $a <= 12; $a++)
                        <td>{{ $row[$a]['total'] ?? 0 }}</td>
                        <td class="th-female">{{ $row[$a]['female'] ?? 0 }}</td>
                    @endfor
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="tr-total">
                <td colspan="2">សរុបរួម</td>
                @for ($a = 0; $a <= 12; $a++)
                    <td>{{ $grandTotals[$a]['total'] ?? 0 }}</td>
                    <td class="th-female">{{ $grandTotals[$a]['female'] ?? 0 }}</td>
                @endfor
            </tr>
        </tfoot>
    </table>

    <br>

    {{-- Part 2: Ages 13 to 25 --}}
    <table>
        <tr>
            <td colspan="39" class="section-title no-border">ផ្នែកទី ២: អាយុ ១៣ ដល់ ២៥ ឆ្នាំ</td>
        </tr>
        <thead>
            <tr>
                <th rowspan="2" class="th-main" style="width: 45px;">ល.រ</th>
                <th rowspan="2" class="th-main" style="width: 140px;">ភូមិ</th>
                @for ($a = 13; $a <= 25; $a++)
                    <th colspan="2" class="th-main">{{ $a }} ឆ្នាំ</th>
                @endfor
            </tr>
            <tr>
                @for ($a = 13; $a <= 25; $a++)
                    <th class="th-main">ស</th>
                    <th class="th-main th-female">ស្រី</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @foreach ($ageRows as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="td-left">{{ $row['village_name'] }}</td>
                    @for ($a = 13; $a <= 25; $a++)
                        <td>{{ $row[$a]['total'] ?? 0 }}</td>
                        <td class="th-female">{{ $row[$a]['female'] ?? 0 }}</td>
                    @endfor
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="tr-total">
                <td colspan="2">សរុបរួម</td>
                @for ($a = 13; $a <= 25; $a++)
                    <td>{{ $grandTotals[$a]['total'] ?? 0 }}</td>
                    <td class="th-female">{{ $grandTotals[$a]['female'] ?? 0 }}</td>
                @endfor
            </tr>
        </tfoot>
    </table>

    <br>

    {{-- Part 3: Ages 26 to 40 --}}
    <table>
        <tr>
            <td colspan="39" class="section-title no-border">ផ្នែកទី ៣: អាយុ ២៦ ដល់ ៤០ ឆ្នាំ</td>
        </tr>
        <thead>
            <tr>
                <th rowspan="2" class="th-main" style="width: 45px;">ល.រ</th>
                <th rowspan="2" class="th-main" style="width: 140px;">ភូមិ</th>
                @for ($a = 26; $a <= 40; $a++)
                    <th colspan="2" class="th-main">{{ $a }} ឆ្នាំ</th>
                @endfor
            </tr>
            <tr>
                @for ($a = 26; $a <= 40; $a++)
                    <th class="th-main">ស</th>
                    <th class="th-main th-female">ស្រី</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @foreach ($ageRows as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="td-left">{{ $row['village_name'] }}</td>
                    @for ($a = 26; $a <= 40; $a++)
                        <td>{{ $row[$a]['total'] ?? 0 }}</td>
                        <td class="th-female">{{ $row[$a]['female'] ?? 0 }}</td>
                    @endfor
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="tr-total">
                <td colspan="2">សរុបរួម</td>
                @for ($a = 26; $a <= 40; $a++)
                    <td>{{ $grandTotals[$a]['total'] ?? 0 }}</td>
                    <td class="th-female">{{ $grandTotals[$a]['female'] ?? 0 }}</td>
                @endfor
            </tr>
        </tfoot>
    </table>

    <br>

    {{-- Part 4: Ages 41 to 55 & Totals --}}
    <table>
        <tr>
            <td colspan="39" class="section-title no-border">ផ្នែកទី ៤: អាយុ ៤១ ដល់ ៥៥ ឆ្នាំ និងសរុប</td>
        </tr>
        <thead>
            <tr>
                <th rowspan="2" class="th-main" style="width: 45px;">ល.រ</th>
                <th rowspan="2" class="th-main" style="width: 140px;">ភូមិ</th>
                @for ($a = 41; $a <= 55; $a++)
                    <th colspan="2" class="th-main">{{ $a }} ឆ្នាំ</th>
                @endfor
                <th colspan="2" class="th-warning">សរុប (0-55 ឆ្នាំ)</th>
                <th colspan="2" class="th-main">លើស 55 ឆ្នាំ</th>
                <th colspan="2" class="th-primary">សរុបរួម</th>
                <th rowspan="2" class="th-info" style="width: 75px;">ចំនួនគ្រួសារ</th>
            </tr>
            <tr>
                @for ($a = 41; $a <= 55; $a++)
                    <th class="th-main">ស</th>
                    <th class="th-main th-female">ស្រី</th>
                @endfor
                <th class="th-warning">ស</th>
                <th class="th-warning th-female">ស្រី</th>
                <th class="th-main">ស</th>
                <th class="th-main th-female">ស្រី</th>
                <th class="th-primary">ស</th>
                <th class="th-primary th-female">ស្រី</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ageRows as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="td-left">{{ $row['village_name'] }}</td>
                    @for ($a = 41; $a <= 55; $a++)
                        <td>{{ $row[$a]['total'] ?? 0 }}</td>
                        <td class="th-female">{{ $row[$a]['female'] ?? 0 }}</td>
                    @endfor
                    <td class="th-warning" style="font-weight: bold;">{{ $row['total_0_55']['total'] ?? 0 }}</td>
                    <td class="th-warning th-female">{{ $row['total_0_55']['female'] ?? 0 }}</td>
                    <td>{{ $row['over_55']['total'] ?? 0 }}</td>
                    <td class="th-female">{{ $row['over_55']['female'] ?? 0 }}</td>
                    <td class="th-primary" style="font-weight: bold;">{{ $row['grand_total']['total'] ?? 0 }}</td>
                    <td class="th-primary th-female">{{ $row['grand_total']['female'] ?? 0 }}</td>
                    <td class="th-info" style="font-weight: bold;">{{ $row['family_count'] ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="tr-total">
                <td colspan="2">សរុបរួម</td>
                @for ($a = 41; $a <= 55; $a++)
                    <td>{{ $grandTotals[$a]['total'] ?? 0 }}</td>
                    <td class="th-female">{{ $grandTotals[$a]['female'] ?? 0 }}</td>
                @endfor
                <td class="th-warning">{{ $grandTotals['total_0_55']['total'] ?? 0 }}</td>
                <td class="th-warning th-female">{{ $grandTotals['total_0_55']['female'] ?? 0 }}</td>
                <td>{{ $grandTotals['over_55']['total'] ?? 0 }}</td>
                <td class="th-female">{{ $grandTotals['over_55']['female'] ?? 0 }}</td>
                <td class="th-primary">{{ $grandTotals['grand_total']['total'] ?? 0 }}</td>
                <td class="th-primary th-female">{{ $grandTotals['grand_total']['female'] ?? 0 }}</td>
                <td class="th-info">{{ $grandTotals['family_count'] ?? 0 }}</td>
            </tr>
        </tfoot>
    </table>
    @else
    {{-- Custom Range: Ages $startAge to $endAge --}}
    <table>
        <tr>
            <td colspan="{{ ($endAge - $startAge + 1) * 2 + 5 }}" class="section-title no-border">ផ្នែក៖ អាយុ {{ $startAge }} ដល់ {{ $endAge }} ឆ្នាំ</td>
        </tr>
        <thead>
            <tr>
                <th rowspan="2" class="th-main" style="width: 45px;">ល.រ</th>
                <th rowspan="2" class="th-main" style="width: 140px;">ភូមិ</th>
                @for ($a = $startAge; $a <= $endAge; $a++)
                    <th colspan="2" class="th-main">{{ $a }} ឆ្នាំ</th>
                @endfor
                <th colspan="2" class="th-warning">សរុប ({{ $startAge }}-{{ $endAge }} ឆ្នាំ)</th>
                <th colspan="2" class="th-primary">សរុបរួម</th>
                <th rowspan="2" class="th-info" style="width: 80px;">ចំនួនគ្រួសារ</th>
            </tr>
            <tr>
                @for ($a = $startAge; $a <= $endAge; $a++)
                    <th class="th-main">ស</th>
                    <th class="th-main th-female">ស្រី</th>
                @endfor
                <th class="th-warning">ស</th>
                <th class="th-warning th-female">ស្រី</th>
                <th class="th-primary">ស</th>
                <th class="th-primary th-female">ស្រី</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($ageRows as $index => $row)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="td-left">{{ $row['village_name'] ?? '' }}</td>
                    @for ($a = $startAge; $a <= $endAge; $a++)
                        <td>{{ $row[$a]['total'] ?? 0 }}</td>
                        <td class="th-female">{{ $row[$a]['female'] ?? 0 }}</td>
                    @endfor
                    <td class="th-warning" style="font-weight: bold;">{{ $row['range_total']['total'] ?? 0 }}</td>
                    <td class="th-warning th-female">{{ $row['range_total']['female'] ?? 0 }}</td>
                    <td class="th-primary" style="font-weight: bold;">{{ $row['grand_total']['total'] ?? 0 }}</td>
                    <td class="th-primary th-female">{{ $row['grand_total']['female'] ?? 0 }}</td>
                    <td class="th-info" style="font-weight: bold;">{{ $row['family_count'] ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="tr-total">
                <td colspan="2">សរុបរួម</td>
                @for ($a = $startAge; $a <= $endAge; $a++)
                    <td>{{ $grandTotals[$a]['total'] ?? 0 }}</td>
                    <td class="th-female">{{ $grandTotals[$a]['female'] ?? 0 }}</td>
                @endfor
                <td class="th-warning">{{ $grandTotals['range_total']['total'] ?? 0 }}</td>
                <td class="th-warning th-female">{{ $grandTotals['range_total']['female'] ?? 0 }}</td>
                <td class="th-primary">{{ $grandTotals['grand_total']['total'] ?? 0 }}</td>
                <td class="th-primary th-female">{{ $grandTotals['grand_total']['female'] ?? 0 }}</td>
                <td class="th-info">{{ $grandTotals['family_count'] ?? 0 }}</td>
            </tr>
        </tfoot>
    </table>
    @endif

    <br><br>

    {{-- Signatures Footer --}}
    <table style="width: 100%; border: none;">
        <tr>
            <td colspan="10" class="no-border" style="text-align: center; vertical-align: top;">
                <strong>បានឃើញ និងឯកភាព</strong><br>
                ប្រធានការិយាល័យអប់រំ យុវជន និងកីឡា
            </td>
            <td colspan="15" class="no-border" style="text-align: center; vertical-align: top;">
                ថ្ងៃទី.......ខែ.......ឆ្នាំ២០....<br>
                <strong>នាយកសាលា</strong>
            </td>
            <td colspan="14" class="no-border" style="text-align: center; vertical-align: top;">
                ថ្ងៃទី.......ខែ.......ឆ្នាំ២០....<br>
                <strong>អ្នកស្រង់ស្ថិតិ</strong>
            </td>
        </tr>
    </table>
</body>
</html>
