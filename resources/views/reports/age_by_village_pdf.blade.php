<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ __('Age Report by Village') }} ({{ $startAge }}-{{ $endAge }}) - {{ $selectedYear ?: __('All years') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: "Khmer OS System", "Noto Sans Khmer", Arial, sans-serif;
            color: #000;
            background: #f8f9fa;
            font-size: 8pt;
            margin: 0;
            padding: 0;
        }
        .page {
            background: #fff;
            padding: 10mm;
            width: 210mm;
            max-width: 210mm;
            margin: 10px auto;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            box-sizing: border-box;
        }
        table.report-table {
            border-collapse: collapse;
            width: 100% !important;
            table-layout: fixed;
            margin-bottom: 6px;
        }
        table.report-table th, 
        table.report-table td {
            border: 1px solid #000 !important;
            padding: 1.5px 0.5px !important;
            text-align: center;
            vertical-align: middle;
            font-size: 6.8pt;
            line-height: 1.1;
            overflow: hidden;
            white-space: nowrap;
        }
        table.report-table td.td-village {
            text-align: left !important;
            padding-left: 2px !important;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        /* Specific compact styles for 39-column Table 4 */
        table.table-part4 th,
        table.table-part4 td {
            font-size: 5.6pt !important;
            padding: 1.2px 0 !important;
            letter-spacing: -0.2px;
        }
        table.table-part4 th {
            line-height: 1.05;
        }
        th {
            background-color: #f1f3f5 !important;
            font-weight: 600;
        }
        .th-female {
            color: #dc3545 !important;
        }
        .section-header {
            font-weight: bold;
            font-size: 8pt;
            margin: 5px 0 2px;
            color: #1f4e78;
        }
        .signature-box {
            height: 35px;
        }
        @media print {
            html, body {
                width: 210mm !important;
                background: #fff !important;
                margin: 0 !important;
                padding: 0 !important;
            }
            .page {
                box-shadow: none !important;
                margin: 0 !important;
                padding: 0 !important;
                width: 100% !important;
                max-width: 100% !important;
            }
            .no-print {
                display: none !important;
            }
            @page {
                size: A4 portrait;
                margin: 10mm;
            }
            .page-break {
                page-break-before: always;
            }
        }
    </style>
</head>
<body>
    {{-- Non-printable Action Bar --}}
    <div class="no-print bg-dark py-2 px-3 text-white d-flex justify-content-between align-items-center sticky-top">
        <div class="fw-semibold">{{ __('Age Report by Village') }} ({{ $startAge }}-{{ $endAge }}) — {{ $selectedYear ?: __('All years') }}</div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary btn-sm d-flex align-items-center gap-1" onclick="window.print()">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/><path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/></svg>
                {{ __('Print or Save as PDF') }}
            </button>
            <a href="{{ route('reports.age-by-village', ['export' => 'excel', 'year_id' => $yearId, 'village_id' => $villageId, 'start_age' => $startAge, 'end_age' => $endAge]) }}" class="btn btn-success btn-sm">
                {{ __('Export Excel') }}
            </a>
            <a href="{{ route('reports.age-by-village', ['year_id' => $yearId, 'village_id' => $villageId, 'start_age' => $startAge, 'end_age' => $endAge]) }}" class="btn btn-outline-light btn-sm">
                {{ __('Back') }}
            </a>
        </div>
    </div>

    <div class="page">
        {{-- Official Government Header --}}
        <div class="text-center mb-2">
            <div class="fw-bold fs-6">ព្រះរាជាណាចក្រកម្ពុជា</div>
            <div class="fw-bold" style="font-size: 10pt;">ជាតិ សាសនា ព្រះមហាក្សត្រ</div>
            <div class="small">***</div>
        </div>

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
        <div class="d-flex justify-content-between align-items-start mb-2" style="font-size: 8.5pt;">
            <div>
                <div><strong>ការិយាល័យអប់រំ យុវជន និងកីឡា៖</strong> {{ $districtOffice }}</div>
                <div><strong>កម្រងសាលា៖</strong> {{ $schoolInfo?->group_school_name ?? '........................' }}</div>
                <div><strong>សាលាបឋមសិក្សា៖</strong> {{ $schoolInfo?->school_name ?? '........................' }}</div>
                <div><strong>ភូមិ៖</strong> {{ $villageDisplay }}</div>
            </div>
            <div class="text-end">
                <div><strong>ឆ្នាំសិក្សា៖</strong> {{ $selectedYear ?: __('All years') }}</div>
            </div>
        </div>

        <h5 class="text-center fw-bold mb-3" style="font-size: 11pt;">តារាងស្ថិតិអាយុប្រជាជនតាមភូមិ ({{ $startAge }} ឆ្នាំ ដល់ {{ $endAge }} ឆ្នាំ)</h5>

        @if ($startAge === 0 && $endAge === 55)
        {{-- Part 1: Ages 0 to 12 --}}
        <div class="section-header">ផ្នែកទី ១៖ អាយុ ០ ដល់ ១២ ឆ្នាំ</div>
        <table class="table report-table table-part1 text-center align-middle">
            <colgroup>
                <col style="width: 4%;">
                <col style="width: 10%;">
                @for ($a = 0; $a <= 12; $a++)
                    <col style="width: 3.307%;">
                    <col style="width: 3.307%;">
                @endfor
            </colgroup>
            <thead>
                <tr>
                    <th rowspan="2">ល.រ</th>
                    <th rowspan="2">ភូមិ</th>
                    @for ($a = 0; $a <= 12; $a++)
                        <th colspan="2">{{ $a }} ឆ្នាំ</th>
                    @endfor
                </tr>
                <tr>
                    @for ($a = 0; $a <= 12; $a++)
                        <th>ស</th>
                        <th class="th-female">ស្រី</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @foreach ($ageRows as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="td-village">{{ $row['village_name'] }}</td>
                        @for ($a = 0; $a <= 12; $a++)
                            <td>{{ $row[$a]['total'] ?: '0' }}</td>
                            <td class="th-female">{{ $row[$a]['female'] ?: '0' }}</td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="2">សរុបរួម</td>
                    @for ($a = 0; $a <= 12; $a++)
                        <td>{{ $grandTotals[$a]['total'] }}</td>
                        <td class="th-female">{{ $grandTotals[$a]['female'] }}</td>
                    @endfor
                </tr>
            </tfoot>
        </table>

        {{-- Part 2: Ages 13 to 25 --}}
        <div class="section-header">ផ្នែកទី ២៖ អាយុ ១៣ ដល់ ២៥ ឆ្នាំ</div>
        <table class="table report-table table-part2 text-center align-middle">
            <colgroup>
                <col style="width: 4%;">
                <col style="width: 10%;">
                @for ($a = 13; $a <= 25; $a++)
                    <col style="width: 3.307%;">
                    <col style="width: 3.307%;">
                @endfor
            </colgroup>
            <thead>
                <tr>
                    <th rowspan="2">ល.រ</th>
                    <th rowspan="2">ភូមិ</th>
                    @for ($a = 13; $a <= 25; $a++)
                        <th colspan="2">{{ $a }} ឆ្នាំ</th>
                    @endfor
                </tr>
                <tr>
                    @for ($a = 13; $a <= 25; $a++)
                        <th>ស</th>
                        <th class="th-female">ស្រី</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @foreach ($ageRows as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="td-village">{{ $row['village_name'] }}</td>
                        @for ($a = 13; $a <= 25; $a++)
                            <td>{{ $row[$a]['total'] ?: '0' }}</td>
                            <td class="th-female">{{ $row[$a]['female'] ?: '0' }}</td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="2">សរុបរួម</td>
                    @for ($a = 13; $a <= 25; $a++)
                        <td>{{ $grandTotals[$a]['total'] }}</td>
                        <td class="th-female">{{ $grandTotals[$a]['female'] }}</td>
                    @endfor
                </tr>
            </tfoot>
        </table>

        {{-- Part 3: Ages 26 to 40 --}}
        <div class="section-header">ផ្នែកទី ៣៖ អាយុ ២៦ ដល់ ៤០ ឆ្នាំ</div>
        <table class="table report-table table-part3 text-center align-middle">
            <colgroup>
                <col style="width: 4%;">
                <col style="width: 10%;">
                @for ($a = 26; $a <= 40; $a++)
                    <col style="width: 2.866%;">
                    <col style="width: 2.866%;">
                @endfor
            </colgroup>
            <thead>
                <tr>
                    <th rowspan="2">ល.រ</th>
                    <th rowspan="2">ភូមិ</th>
                    @for ($a = 26; $a <= 40; $a++)
                        <th colspan="2">{{ $a }} ឆ្នាំ</th>
                    @endfor
                </tr>
                <tr>
                    @for ($a = 26; $a <= 40; $a++)
                        <th>ស</th>
                        <th class="th-female">ស្រី</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @foreach ($ageRows as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="td-village">{{ $row['village_name'] }}</td>
                        @for ($a = 26; $a <= 40; $a++)
                            <td>{{ $row[$a]['total'] ?: '0' }}</td>
                            <td class="th-female">{{ $row[$a]['female'] ?: '0' }}</td>
                        @endfor
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="2">សរុបរួម</td>
                    @for ($a = 26; $a <= 40; $a++)
                        <td>{{ $grandTotals[$a]['total'] }}</td>
                        <td class="th-female">{{ $grandTotals[$a]['female'] }}</td>
                    @endfor
                </tr>
            </tfoot>
        </table>

        {{-- Part 4: Ages 41 to 55 & Totals --}}
        <div class="section-header">ផ្នែកទី ៤៖ អាយុ ៤១ ដល់ ៥៥ ឆ្នាំ និងសរុប</div>
        <table class="table report-table table-part4 text-center align-middle">
            <colgroup>
                <col style="width: 3.5%;">
                <col style="width: 8%;">
                @for ($a = 41; $a <= 55; $a++)
                    <col style="width: 2.3%;">
                    <col style="width: 2.3%;">
                @endfor
                <col style="width: 2.4%;">
                <col style="width: 2.4%;">
                <col style="width: 2.4%;">
                <col style="width: 2.4%;">
                <col style="width: 2.4%;">
                <col style="width: 2.4%;">
                <col style="width: 5.1%;">
            </colgroup>
            <thead>
                <tr>
                    <th rowspan="2">ល.រ</th>
                    <th rowspan="2">ភូមិ</th>
                    @for ($a = 41; $a <= 55; $a++)
                        <th colspan="2">{{ $a }} ឆ្នាំ</th>
                    @endfor
                    <th colspan="2" class="table-warning">សរុប<br>(០-៥៥ ឆ្នាំ)</th>
                    <th colspan="2">លើស<br>៥៥ ឆ្នាំ</th>
                    <th colspan="2" class="table-primary">សរុប<br>រួម</th>
                    <th rowspan="2" class="table-info">ចំនួន<br>គ្រួសារ</th>
                </tr>
                <tr>
                    @for ($a = 41; $a <= 55; $a++)
                        <th>ស</th>
                        <th class="th-female">ស្រី</th>
                    @endfor
                    <th class="table-warning">ស</th>
                    <th class="table-warning th-female">ស្រី</th>
                    <th>ស</th>
                    <th class="th-female">ស្រី</th>
                    <th class="table-primary">ស</th>
                    <th class="table-primary th-female">ស្រី</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ageRows as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="td-village">{{ $row['village_name'] }}</td>
                        @for ($a = 41; $a <= 55; $a++)
                            <td>{{ $row[$a]['total'] ?: '0' }}</td>
                            <td class="th-female">{{ $row[$a]['female'] ?: '0' }}</td>
                        @endfor
                        <td class="fw-bold table-warning">{{ $row['total_0_55']['total'] }}</td>
                        <td class="fw-bold table-warning th-female">{{ $row['total_0_55']['female'] }}</td>
                        <td>{{ $row['over_55']['total'] }}</td>
                        <td class="th-female">{{ $row['over_55']['female'] }}</td>
                        <td class="fw-bold table-primary">{{ $row['grand_total']['total'] }}</td>
                        <td class="fw-bold table-primary th-female">{{ $row['grand_total']['female'] }}</td>
                        <td class="fw-bold table-info">{{ $row['family_count'] }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-light fw-bold">
                    <td colspan="2">សរុបរួម</td>
                    @for ($a = 41; $a <= 55; $a++)
                        <td>{{ $grandTotals[$a]['total'] }}</td>
                        <td class="th-female">{{ $grandTotals[$a]['female'] }}</td>
                    @endfor
                    <td class="table-warning">{{ $grandTotals['total_0_55']['total'] }}</td>
                    <td class="table-warning th-female">{{ $grandTotals['total_0_55']['female'] }}</td>
                    <td>{{ $grandTotals['over_55']['total'] }}</td>
                    <td class="th-female">{{ $grandTotals['over_55']['female'] }}</td>
                    <td class="table-primary">{{ $grandTotals['grand_total']['total'] }}</td>
                    <td class="table-primary th-female">{{ $grandTotals['grand_total']['female'] }}</td>
                    <td class="table-info">{{ $grandTotals['family_count'] }}</td>
                </tr>
            </tfoot>
        </table>
        @else
        {{-- Custom Range: Ages $startAge to $endAge --}}
        <div class="section-header">ផ្នែក៖ អាយុ {{ $startAge }} ដល់ {{ $endAge }} ឆ្នាំ</div>
        <table class="table report-table text-center align-middle">
            <thead>
                <tr>
                    <th rowspan="2" style="width: 5%;">ល.រ</th>
                    <th rowspan="2" style="width: 16%;">ភូមិ</th>
                    @for ($a = $startAge; $a <= $endAge; $a++)
                        <th colspan="2">{{ $a }} ឆ្នាំ</th>
                    @endfor
                    <th colspan="2" class="table-warning">សរុប ({{ $startAge }}-{{ $endAge }} ឆ្នាំ)</th>
                    <th colspan="2" class="table-primary">សរុបរួម</th>
                    <th rowspan="2" class="table-info" style="width: 8%;">ចំនួនគ្រួសារ</th>
                </tr>
                <tr>
                    @for ($a = $startAge; $a <= $endAge; $a++)
                        <th>ស</th>
                        <th class="th-female">ស្រី</th>
                    @endfor
                    <th class="table-warning">ស</th>
                    <th class="table-warning th-female">ស្រី</th>
                    <th class="table-primary">ស</th>
                    <th class="table-primary th-female">ស្រី</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ageRows as $index => $row)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td class="td-village">{{ $row['village_name'] }}</td>
                        @for ($a = $startAge; $a <= $endAge; $a++)
                            <td>{{ $row[$a]['total'] ?: '0' }}</td>
                            <td class="th-female">{{ $row[$a]['female'] ?: '0' }}</td>
                        @endfor
                        <td class="fw-bold table-warning">{{ $row['range_total']['total'] }}</td>
                        <td class="fw-bold table-warning th-female">{{ $row['range_total']['female'] }}</td>
                        <td class="fw-bold table-primary">{{ $row['grand_total']['total'] }}</td>
                        <td class="fw-bold table-primary th-female">{{ $row['grand_total']['female'] }}</td>
                        <td class="fw-bold table-info">{{ $row['family_count'] }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="fw-bold" style="background-color: #f1f3f5;">
                    <td colspan="2">សរុបរួម</td>
                    @for ($a = $startAge; $a <= $endAge; $a++)
                        <td>{{ $grandTotals[$a]['total'] }}</td>
                        <td class="th-female">{{ $grandTotals[$a]['female'] }}</td>
                    @endfor
                    <td class="table-warning">{{ $grandTotals['range_total']['total'] }}</td>
                    <td class="table-warning th-female">{{ $grandTotals['range_total']['female'] }}</td>
                    <td class="table-primary">{{ $grandTotals['grand_total']['total'] }}</td>
                    <td class="table-primary th-female">{{ $grandTotals['grand_total']['female'] }}</td>
                    <td class="table-info">{{ $grandTotals['family_count'] }}</td>
                </tr>
            </tfoot>
        </table>
        @endif

        {{-- Signatures Footer --}}
        <div class="row gx-0 text-center mt-3 pt-1">
            <div class="col-4">
                <div class="fw-bold">បានឃើញ និងឯកភាព</div>
                <div class="small">ប្រធានការិយាល័យអប់រំ យុវជន និងកីឡា</div>
                <div class="signature-box"></div>
            </div>
            <div class="col-4">
                <div class="small mb-1">ថ្ងៃទី.......ខែ.......ឆ្នាំ២០....</div>
                <div class="fw-bold">នាយកសាលា</div>
                <div class="signature-box"></div>
            </div>
            <div class="col-4">
                <div class="small mb-1">ថ្ងៃទី.......ខែ.......ឆ្នាំ២០....</div>
                <div class="fw-bold">អ្នកស្រង់ស្ថិតិ</div>
                <div class="signature-box"></div>
            </div>
        </div>
    </div>

    <script>
        // Trigger print dialog on load
        window.addEventListener('load', () => {
            setTimeout(() => {
                window.print();
            }, 600);
        });
    </script>
</body>
</html>
