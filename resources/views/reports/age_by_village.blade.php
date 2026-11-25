@extends('layouts.app')

@section('title', __('Age Report by Village') . ' (' . $startAge . '-' . $endAge . ')')

@section('content')
<div class="container-fluid p-0">
    {{-- Header & Filters --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">{{ __('Age Report by Village') }} ({{ $startAge }}-{{ $endAge }})</h1>
            <p class="text-secondary mb-0">{{ __('Table of population and child age statistics from :start to :end years by village', ['start' => $startAge, 'end' => $endAge]) }}</p>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            {{-- Combined Filters Form --}}
            <form method="GET" action="{{ route('reports.age-by-village') }}" class="m-0 d-flex flex-wrap align-items-center gap-2">
                {{-- Year Filter --}}
                <div class="d-flex align-items-center gap-1">
                    <label for="report-year" class="fw-semibold text-secondary mb-0 small text-nowrap">{{ __('Census Year') }}:</label>
                    <select id="report-year" name="year_id" class="form-select form-select-sm" style="min-width: 110px;">
                        <option value="">{{ __('All years') }}</option>
                        @foreach ($years as $yearOption)
                            <option value="{{ $yearOption->id }}" @selected((string) ($yearId ?? '') === (string) $yearOption->id)>
                                {{ $yearOption->year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Village Filter --}}
                @if (isset($villages) && $villages->isNotEmpty())
                    <div class="d-flex align-items-center gap-1">
                        <label for="report-village" class="visually-hidden">{{ __('Select village') }}</label>
                        <select id="report-village" name="village_id" class="form-select form-select-sm" style="min-width: 130px;">
                            <option value="">{{ __('All villages') }}</option>
                            @foreach ($villages as $vill)
                                <option value="{{ $vill->id }}" @selected((string) ($villageId ?? '') === (string) $vill->id)>
                                    {{ $vill->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                {{-- Start Age Select Box --}}
                <div class="d-flex align-items-center gap-1">
                    <label for="report-start-age" class="fw-semibold text-secondary mb-0 small text-nowrap">{{ __('From Age') }}:</label>
                    <select id="report-start-age" name="start_age" class="form-select form-select-sm" style="min-width: 90px;">
                        @for ($a = 0; $a <= 60; $a++)
                            <option value="{{ $a }}" @selected((int) ($startAge ?? 0) === $a)>
                                {{ $a }} {{ __('yr') }}
                            </option>
                        @endfor
                    </select>
                </div>

                {{-- End Age Select Box --}}
                <div class="d-flex align-items-center gap-1">
                    <label for="report-end-age" class="fw-semibold text-secondary mb-0 small text-nowrap">{{ __('To Age') }}:</label>
                    <select id="report-end-age" name="end_age" class="form-select form-select-sm" style="min-width: 90px;">
                        @for ($a = 0; $a <= 60; $a++)
                            <option value="{{ $a }}" @selected((int) ($endAge ?? 55) === $a)>
                                {{ $a }} {{ __('yr') }}
                            </option>
                        @endfor
                    </select>
                </div>

                {{-- Filter Button --}}
                <button type="submit" class="btn btn-primary btn-sm d-flex align-items-center gap-1" title="{{ __('Filter') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/></svg>
                    <span>{{ __('Filter') }}</span>
                </button>

                {{-- Clear Filters --}}
                @if (($yearId ?? '') !== '' || ($villageId ?? '') !== '' || (isset($startAge) && $startAge != 0) || (isset($endAge) && $endAge != 55))
                    <a href="{{ route('reports.age-by-village') }}" class="btn btn-outline-secondary btn-sm">{{ __('Clear') }}</a>
                @endif
            </form>

            {{-- Export Buttons --}}
            <a href="{{ route('reports.age-by-village', array_merge(request()->query(), ['export' => 'excel', 'start_age' => $startAge, 'end_age' => $endAge])) }}" class="btn btn-success btn-sm d-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M5.884 6.68 8 9.219l2.116-2.54a.5.5 0 0 1 .768.641L8.683 9.944a.5.5 0 0 1-.766 0L5.116 7.32a.5.5 0 1 1 .768-.64z"/><path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/></svg>
                {{ __('Export Excel') }}
            </a>

            <a href="{{ route('reports.age-by-village', array_merge(request()->query(), ['export' => 'pdf', 'start_age' => $startAge, 'end_age' => $endAge])) }}" target="_blank" class="btn btn-danger btn-sm d-flex align-items-center gap-1">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M14 14V4.5L9.5 0H4a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2zM9.5 3A1.5 1.5 0 0 0 11 4.5h2V14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1h5.5v2z"/><path d="M4.603 14.087a.81.81 0 0 1-.438-.42c-.195-.388-.13-.776.08-1.185.175-.34.45-.63.784-.823.336-.194.724-.298 1.127-.298.544 0 1.05.184 1.458.528l.21.182-.24.237a3.84 3.84 0 0 1-1.378.78c-.51.173-1.045.244-1.603-.001zm3.87-1.116c-.22.18-.518.283-.82.283a1.44 1.44 0 0 1-.95-.348 2.92 2.92 0 0 1-.683-.843c.48-.12.986-.182 1.498-.182.35 0 .68.038.986.112.065.344.02.684-.031.978z"/></svg>
                {{ __('Export PDF') }}
            </a>
        </div>
    </div>

    {{-- KPI Highlights --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">{{ __('Total People') }} ({{ $startAge }}-{{ $endAge }} {{ __('yr') }})</div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="fs-4 fw-bold text-primary">{{ $grandTotals['range_total']['total'] }}</span>
                        <span class="small text-danger fw-semibold">({{ __('Female') }}: {{ $grandTotals['range_total']['female'] }})</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">{{ __('Grand Total People') }}</div>
                    <div class="d-flex align-items-baseline gap-2">
                        <span class="fs-4 fw-bold text-dark">{{ $grandTotals['grand_total']['total'] }}</span>
                        <span class="small text-danger fw-semibold">({{ __('Female') }}: {{ $grandTotals['grand_total']['female'] }})</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">{{ __('Number of families') }}</div>
                    <div class="fs-4 fw-bold text-success">{{ $grandTotals['family_count'] }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-secondary small fw-medium mb-1">{{ __('Active Villages') }}</div>
                    <div class="fs-4 fw-bold text-info">{{ count($ageRows) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Table Card --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="btn-group btn-group-sm" role="group" aria-label="{{ __('Choose table view') }}">
                @if ($startAge === 0 && $endAge === 55)
                    <button type="button" class="btn btn-outline-primary active" data-segment="all">{{ __('All (0 to 55 yrs)') }}</button>
                    <button type="button" class="btn btn-outline-primary" data-segment="p1">{{ __('Ages 0 to 12') }}</button>
                    <button type="button" class="btn btn-outline-primary" data-segment="p2">{{ __('Ages 13 to 25') }}</button>
                    <button type="button" class="btn btn-outline-primary" data-segment="p3">{{ __('Ages 26 to 40') }}</button>
                    <button type="button" class="btn btn-outline-primary" data-segment="p4">{{ __('Ages 41 to 55 & Totals') }}</button>
                @else
                    <button type="button" class="btn btn-outline-primary active" data-segment="all">
                        {{ __('Ages :start to :end', ['start' => $startAge, 'end' => $endAge]) }} ({{ $startAge }} ដល់ {{ $endAge }} ឆ្នាំ)
                    </button>
                @endif
            </div>
            <div class="small text-secondary d-flex align-items-center gap-2">
                <span class="badge text-bg-light border text-dark">{{ __('Age Range') }}: {{ $startAge }} - {{ $endAge }} {{ __('yr') }}</span>
                <span class="badge text-bg-light border text-dark">{{ __('Census Year') }}: {{ $selectedYear ?: __('All years') }}</span>
            </div>
        </div>

        <div class="card-body p-0">
            @if (empty($ageRows))
                <div class="text-center py-5 text-secondary">{{ __('No census data found for this selection.') }}</div>
            @else
                @if ($startAge === 0 && $endAge === 55)
                {{-- Segment 1: Ages 0 to 12 --}}
                <div id="segment-p1" class="segment-view table-responsive d-none">
                    <table class="table table-bordered table-sm text-center align-middle mb-0 age-table">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" class="sticky-col" style="width: 45px;">{{ __('No.') }}</th>
                                <th rowspan="2" class="sticky-col-2" style="min-width: 140px;">{{ __('Village') }}</th>
                                @for ($a = 0; $a <= 12; $a++)
                                    <th colspan="2" class="text-nowrap">{{ $a }} {{ __('yr') }}</th>
                                @endfor
                            </tr>
                            <tr>
                                @for ($a = 0; $a <= 12; $a++)
                                    <th class="small py-1" style="min-width: 42px;">{{ __('Total') }}</th>
                                    <th class="small py-1 text-danger" style="min-width: 42px;">{{ __('Female') }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ageRows as $index => $row)
                                <tr>
                                    <td class="sticky-col bg-white">{{ $index + 1 }}</td>
                                    <td class="sticky-col-2 bg-white text-start fw-semibold">{{ $row['village_name'] }}</td>
                                    @for ($a = 0; $a <= 12; $a++)
                                        <td>{{ $row[$a]['total'] ?: '0' }}</td>
                                        <td class="text-danger">{{ $row[$a]['female'] ?: '0' }}</td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary fw-bold">
                                <td colspan="2" class="sticky-col bg-light text-center">{{ __('Grand Total') }}</td>
                                @for ($a = 0; $a <= 12; $a++)
                                    <td>{{ $grandTotals[$a]['total'] }}</td>
                                    <td class="text-danger">{{ $grandTotals[$a]['female'] }}</td>
                                @endfor
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Segment 2: Ages 13 to 25 --}}
                <div id="segment-p2" class="segment-view table-responsive d-none">
                    <table class="table table-bordered table-sm text-center align-middle mb-0 age-table">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" class="sticky-col" style="width: 45px;">{{ __('No.') }}</th>
                                <th rowspan="2" class="sticky-col-2" style="min-width: 140px;">{{ __('Village') }}</th>
                                @for ($a = 13; $a <= 25; $a++)
                                    <th colspan="2" class="text-nowrap">{{ $a }} {{ __('yr') }}</th>
                                @endfor
                            </tr>
                            <tr>
                                @for ($a = 13; $a <= 25; $a++)
                                    <th class="small py-1" style="min-width: 42px;">{{ __('Total') }}</th>
                                    <th class="small py-1 text-danger" style="min-width: 42px;">{{ __('Female') }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ageRows as $index => $row)
                                <tr>
                                    <td class="sticky-col bg-white">{{ $index + 1 }}</td>
                                    <td class="sticky-col-2 bg-white text-start fw-semibold">{{ $row['village_name'] }}</td>
                                    @for ($a = 13; $a <= 25; $a++)
                                        <td>{{ $row[$a]['total'] ?: '0' }}</td>
                                        <td class="text-danger">{{ $row[$a]['female'] ?: '0' }}</td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary fw-bold">
                                <td colspan="2" class="sticky-col bg-light text-center">{{ __('Grand Total') }}</td>
                                @for ($a = 13; $a <= 25; $a++)
                                    <td>{{ $grandTotals[$a]['total'] }}</td>
                                    <td class="text-danger">{{ $grandTotals[$a]['female'] }}</td>
                                @endfor
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Segment 3: Ages 26 to 40 --}}
                <div id="segment-p3" class="segment-view table-responsive d-none">
                    <table class="table table-bordered table-sm text-center align-middle mb-0 age-table">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" class="sticky-col" style="width: 45px;">{{ __('No.') }}</th>
                                <th rowspan="2" class="sticky-col-2" style="min-width: 140px;">{{ __('Village') }}</th>
                                @for ($a = 26; $a <= 40; $a++)
                                    <th colspan="2" class="text-nowrap">{{ $a }} {{ __('yr') }}</th>
                                @endfor
                            </tr>
                            <tr>
                                @for ($a = 26; $a <= 40; $a++)
                                    <th class="small py-1" style="min-width: 42px;">{{ __('Total') }}</th>
                                    <th class="small py-1 text-danger" style="min-width: 42px;">{{ __('Female') }}</th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ageRows as $index => $row)
                                <tr>
                                    <td class="sticky-col bg-white">{{ $index + 1 }}</td>
                                    <td class="sticky-col-2 bg-white text-start fw-semibold">{{ $row['village_name'] }}</td>
                                    @for ($a = 26; $a <= 40; $a++)
                                        <td>{{ $row[$a]['total'] ?: '0' }}</td>
                                        <td class="text-danger">{{ $row[$a]['female'] ?: '0' }}</td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary fw-bold">
                                <td colspan="2" class="sticky-col bg-light text-center">{{ __('Grand Total') }}</td>
                                @for ($a = 26; $a <= 40; $a++)
                                    <td>{{ $grandTotals[$a]['total'] }}</td>
                                    <td class="text-danger">{{ $grandTotals[$a]['female'] }}</td>
                                @endfor
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Segment 4: Ages 41 to 55 & Totals --}}
                <div id="segment-p4" class="segment-view table-responsive d-none">
                    <table class="table table-bordered table-sm text-center align-middle mb-0 age-table">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" class="sticky-col" style="width: 45px;">{{ __('No.') }}</th>
                                <th rowspan="2" class="sticky-col-2" style="min-width: 140px;">{{ __('Village') }}</th>
                                @for ($a = 41; $a <= 55; $a++)
                                    <th colspan="2" class="text-nowrap">{{ $a }} {{ __('yr') }}</th>
                                @endfor
                                <th colspan="2" class="table-warning text-nowrap">{{ __('Total (0-55 yrs)') }}</th>
                                <th colspan="2" class="text-nowrap">{{ __('Over 55 yrs') }}</th>
                                <th colspan="2" class="table-primary text-nowrap">{{ __('Grand Total') }}</th>
                                <th rowspan="2" class="table-info align-middle text-nowrap" style="min-width: 85px;">{{ __('Number of families') }}</th>
                            </tr>
                            <tr>
                                @for ($a = 41; $a <= 55; $a++)
                                    <th class="small py-1" style="min-width: 42px;">{{ __('Total') }}</th>
                                    <th class="small py-1 text-danger" style="min-width: 42px;">{{ __('Female') }}</th>
                                @endfor
                                <th class="small py-1 table-warning" style="min-width: 45px;">{{ __('Total') }}</th>
                                <th class="small py-1 table-warning text-danger" style="min-width: 45px;">{{ __('Female') }}</th>
                                <th class="small py-1" style="min-width: 42px;">{{ __('Total') }}</th>
                                <th class="small py-1 text-danger" style="min-width: 42px;">{{ __('Female') }}</th>
                                <th class="small py-1 table-primary" style="min-width: 48px;">{{ __('Total') }}</th>
                                <th class="small py-1 table-primary text-danger" style="min-width: 48px;">{{ __('Female') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ageRows as $index => $row)
                                <tr>
                                    <td class="sticky-col bg-white">{{ $index + 1 }}</td>
                                    <td class="sticky-col-2 bg-white text-start fw-semibold">{{ $row['village_name'] }}</td>
                                    @for ($a = 41; $a <= 55; $a++)
                                        <td>{{ $row[$a]['total'] ?: '0' }}</td>
                                        <td class="text-danger">{{ $row[$a]['female'] ?: '0' }}</td>
                                    @endfor
                                    <td class="fw-bold table-warning">{{ $row['total_0_55']['total'] }}</td>
                                    <td class="fw-bold table-warning text-danger">{{ $row['total_0_55']['female'] }}</td>
                                    <td>{{ $row['over_55']['total'] }}</td>
                                    <td class="text-danger">{{ $row['over_55']['female'] }}</td>
                                    <td class="fw-bold table-primary">{{ $row['grand_total']['total'] }}</td>
                                    <td class="fw-bold table-primary text-danger">{{ $row['grand_total']['female'] }}</td>
                                    <td class="fw-bold table-info">{{ $row['family_count'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary fw-bold">
                                <td colspan="2" class="sticky-col bg-light text-center">{{ __('Grand Total') }}</td>
                                @for ($a = 41; $a <= 55; $a++)
                                    <td>{{ $grandTotals[$a]['total'] }}</td>
                                    <td class="text-danger">{{ $grandTotals[$a]['female'] }}</td>
                                @endfor
                                <td class="table-warning">{{ $grandTotals['total_0_55']['total'] }}</td>
                                <td class="table-warning text-danger">{{ $grandTotals['total_0_55']['female'] }}</td>
                                <td>{{ $grandTotals['over_55']['total'] }}</td>
                                <td class="text-danger">{{ $grandTotals['over_55']['female'] }}</td>
                                <td class="table-primary">{{ $grandTotals['grand_total']['total'] }}</td>
                                <td class="table-primary text-danger">{{ $grandTotals['grand_total']['female'] }}</td>
                                <td class="table-info">{{ $grandTotals['family_count'] }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
                @endif

                {{-- Full View: Ages from $startAge to $endAge with Horizontal Scroll --}}
                <div id="segment-all" class="segment-view table-responsive">
                    <table class="table table-bordered table-sm text-center align-middle mb-0 age-table">
                        <thead class="table-light">
                            <tr>
                                <th rowspan="2" class="sticky-col" style="width: 45px;">{{ __('No.') }}</th>
                                <th rowspan="2" class="sticky-col-2" style="min-width: 140px;">{{ __('Village') }}</th>
                                @for ($a = $startAge; $a <= $endAge; $a++)
                                    <th colspan="2" class="text-nowrap">{{ $a }} {{ __('yr') }}</th>
                                @endfor
                                <th colspan="2" class="table-warning text-nowrap">{{ __('Total') }} ({{ $startAge }}-{{ $endAge }} {{ __('yr') }})</th>
                                @if ($startAge === 0 && $endAge === 55)
                                    <th colspan="2" class="text-nowrap">{{ __('Over 55 yrs') }}</th>
                                @endif
                                <th colspan="2" class="table-primary text-nowrap">{{ __('Grand Total') }}</th>
                                <th rowspan="2" class="table-info align-middle text-nowrap" style="min-width: 85px;">{{ __('Number of families') }}</th>
                            </tr>
                            <tr>
                                @for ($a = $startAge; $a <= $endAge; $a++)
                                    <th class="small py-1" style="min-width: 38px;">{{ __('Total') }}</th>
                                    <th class="small py-1 text-danger" style="min-width: 38px;">{{ __('Female') }}</th>
                                @endfor
                                <th class="small py-1 table-warning" style="min-width: 45px;">{{ __('Total') }}</th>
                                <th class="small py-1 table-warning text-danger" style="min-width: 45px;">{{ __('Female') }}</th>
                                @if ($startAge === 0 && $endAge === 55)
                                    <th class="small py-1" style="min-width: 42px;">{{ __('Total') }}</th>
                                    <th class="small py-1 text-danger" style="min-width: 42px;">{{ __('Female') }}</th>
                                @endif
                                <th class="small py-1 table-primary" style="min-width: 48px;">{{ __('Total') }}</th>
                                <th class="small py-1 table-primary text-danger" style="min-width: 48px;">{{ __('Female') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ageRows as $index => $row)
                                <tr>
                                    <td class="sticky-col bg-white">{{ $index + 1 }}</td>
                                    <td class="sticky-col-2 bg-white text-start fw-semibold">{{ $row['village_name'] }}</td>
                                    @for ($a = $startAge; $a <= $endAge; $a++)
                                        <td>{{ $row[$a]['total'] ?: '0' }}</td>
                                        <td class="text-danger">{{ $row[$a]['female'] ?: '0' }}</td>
                                    @endfor
                                    <td class="fw-bold table-warning">{{ $row['range_total']['total'] }}</td>
                                    <td class="fw-bold table-warning text-danger">{{ $row['range_total']['female'] }}</td>
                                    @if ($startAge === 0 && $endAge === 55)
                                        <td>{{ $row['over_55']['total'] }}</td>
                                        <td class="text-danger">{{ $row['over_55']['female'] }}</td>
                                    @endif
                                    <td class="fw-bold table-primary">{{ $row['grand_total']['total'] }}</td>
                                    <td class="fw-bold table-primary text-danger">{{ $row['grand_total']['female'] }}</td>
                                    <td class="fw-bold table-info">{{ $row['family_count'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="table-secondary fw-bold">
                                <td colspan="2" class="sticky-col bg-light text-center">{{ __('Grand Total') }}</td>
                                @for ($a = $startAge; $a <= $endAge; $a++)
                                    <td>{{ $grandTotals[$a]['total'] }}</td>
                                    <td class="text-danger">{{ $grandTotals[$a]['female'] }}</td>
                                @endfor
                                <td class="table-warning">{{ $grandTotals['range_total']['total'] }}</td>
                                <td class="table-warning text-danger">{{ $grandTotals['range_total']['female'] }}</td>
                                @if ($startAge === 0 && $endAge === 55)
                                    <td>{{ $grandTotals['over_55']['total'] }}</td>
                                    <td class="text-danger">{{ $grandTotals['over_55']['female'] }}</td>
                                @endif
                                <td class="table-primary">{{ $grandTotals['grand_total']['total'] }}</td>
                                <td class="table-primary text-danger">{{ $grandTotals['grand_total']['female'] }}</td>
                                <td class="table-info">{{ $grandTotals['family_count'] }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .age-table th, .age-table td {
        border-color: #dee2e6;
        vertical-align: middle;
        font-size: 0.84rem;
        padding: 4px 6px;
    }
    .age-table thead th {
        font-weight: 600;
        font-size: 0.82rem;
    }
    .sticky-col {
        position: sticky;
        left: 0;
        z-index: 2;
    }
    .sticky-col-2 {
        position: sticky;
        left: 45px;
        z-index: 2;
        box-shadow: 2px 0 4px rgba(0,0,0,0.05);
    }
</style>

<script>
    document.querySelectorAll('[data-segment]').forEach(button => {
        button.addEventListener('click', () => {
            const segment = button.dataset.segment;
            document.querySelectorAll('[data-segment]').forEach(item => item.classList.toggle('active', item === button));
            document.querySelectorAll('.segment-view').forEach(view => {
                view.classList.toggle('d-none', view.id !== 'segment-' + segment);
            });
        });
    });

    const startAgeEl = document.getElementById('report-start-age');
    const endAgeEl = document.getElementById('report-end-age');
    if (startAgeEl && endAgeEl) {
        startAgeEl.addEventListener('change', () => {
            if (parseInt(startAgeEl.value, 10) > parseInt(endAgeEl.value, 10)) {
                endAgeEl.value = startAgeEl.value;
            }
        });
        endAgeEl.addEventListener('change', () => {
            if (parseInt(endAgeEl.value, 10) < parseInt(startAgeEl.value, 10)) {
                startAgeEl.value = endAgeEl.value;
            }
        });
    }
</script>
@endsection
