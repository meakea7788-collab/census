@extends('layouts.app')

@section('title', __('Census Records'))

@section('content')
<div class="container-fluid p-0">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <div>
                <h1 class="h3 mb-1">{{ __('Census Records') }}</h1>
                <p class="text-secondary mb-0">{{ __('View and manage census information') }}</p>
            </div>
            @if (isset($years) && $years->isNotEmpty())
                <form method="GET" action="{{ route('census.index') }}" class="m-0">
                    <label for="census-year-filter" class="visually-hidden">{{ __('Select year') }}</label>
                    <select id="census-year-filter" name="year_id" class="form-select" style="min-width: 160px;" onchange="this.form.submit()">
                        <option value="">{{ __('All years') }}</option>
                        @foreach ($years as $yearOption)
                            <option value="{{ $yearOption->id }}" @selected((string) ($yearId ?? '') === (string) $yearOption->id)>
                                {{ $yearOption->year }}{{ $yearOption->description ? ' - ' . $yearOption->description : '' }}
                            </option>
                        @endforeach
                    </select>
                </form>
            @endif
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            @if (isset($activeYears) && $activeYears->isNotEmpty())
                <form method="POST" action="{{ route('census.carry-over') }}" class="d-flex align-items-center gap-2">
                    @csrf
                    <select name="year_id" class="form-select" style="min-width: 150px;" required>
                        @foreach ($activeYears as $activeYear)
                            <option value="{{ $activeYear->id }}" @selected((string) ($yearId ?? '') === (string) $activeYear->id)>
                                {{ $activeYear->year }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-outline-success text-nowrap">
                        {{ __('Keep Data for Selected Year') }}
                    </button>
                </form>
            @endif
            <a href="{{ route('census.create') }}" class="btn btn-primary text-nowrap">{{ __('+ Create Census') }}</a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    @php
        $hasRecords = ($censusRecords ?? collect())->isNotEmpty();
    @endphp

    @if (! $hasRecords)
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center text-secondary py-5">{{ __('No census records found.') }}</div>
        </div>
    @else
        <div id="listView" class="card border-0 shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>{{ __('Year') }}</th>
                                <th>{{ __('Description') }}</th>
                                <th>{{ __('School') }}</th>
                                <th>{{ __('Teacher') }}</th>
                                <th>{{ __('Village') }}</th>
                                <th>{{ __('Hole Houses') }}</th>
                                <th class="text-end">{{ __('Actions') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($censusRecords as $record)
                                <tr>
                                    <td>{{ $record->year }}</td>
                                    <td>{{ $record->year_description ?: ($record->name ?? '—') }}</td>
                                    <td>{{ $record->school_name }}</td>
                                    <td>{{ $record->teacher_name }}</td>
                                    <td>{{ $record->village_name }}</td>
                                    <td>{{ $record->houses_count ?? 0 }}</td>
                                    <td>
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('census.show', $record->id) }}" class="btn btn-sm btn-outline-info d-inline-flex align-items-center gap-1" title="{{ __('Detail') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.17 8a13.1 13.1 0 0 1 1.66-2.1C4.16 4.5 5.91 3.5 8 3.5s3.84 1 5.17 2.4A13.1 13.1 0 0 1 14.83 8a13.1 13.1 0 0 1-1.66 2.1C11.84 11.5 10.09 12.5 8 12.5s-3.84-1-5.17-2.4A13.1 13.1 0 0 1 1.17 8Z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Zm-1.5 2.5a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Z"/></svg>
                                                <span>{{ __('Detail') }}</span>
                                            </a>
                                            <a href="{{ route('census.edit', $record->id) }}" class="btn btn-sm btn-outline-warning d-inline-flex align-items-center gap-1" title="{{ __('Edit') }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M12.85.15a.5.5 0 0 1 .71 0l2.29 2.29a.5.5 0 0 1 0 .71l-9.5 9.5a.5.5 0 0 1-.22.13l-4 1a.5.5 0 0 1-.61-.61l1-4a.5.5 0 0 1 .13-.22l9.5-9.5ZM12.5 1.21 4.09 9.62l-.62 2.48 2.48-.62 8.41-8.41L12.5 1.21Z"/></svg>
                                                <span>{{ __('Edit') }}</span>
                                            </a>
                                            <form action="{{ route('census.destroy', $record->id) }}" method="POST" onsubmit="return confirm(@js(__('Delete this census record?')));">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger d-inline-flex align-items-center gap-1" title="{{ __('Delete') }}">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16"><path d="M5.5 5.5a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/><path d="M14.5 3a1 1 0 0 1-1 1H13v9.5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1 0-2H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1ZM4 4v9.5a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4H4Zm2.5-2a.5.5 0 0 0-.5.5V3h4v-.5a.5.5 0 0 0-.5-.5h-3Z"/></svg>
                                                    <span>{{ __('Delete') }}</span>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Age Statistics Tables Matching Ministry of Education Census Form --}}
        @if (isset($ageStats) && ! empty($ageStats))
            <div class="card border-0 shadow-sm mt-4 age-stats-card">
                <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h2 class="h5 mb-1 text-primary fw-bold">{{ __('Child & Population Statistics by Age') }}</h2>
                        <p class="text-secondary small mb-0">{{ __('Table of child statistics by age level and village') }}</p>
                    </div>
                    <div class="d-flex flex-wrap align-items-center gap-2 no-print">
                        <div class="btn-group btn-group-sm" role="group" aria-label="{{ __('Choose table view') }}">
                            <button type="button" class="btn btn-outline-primary active" data-table-view="both">{{ __('Both Tables') }}</button>
                            <button type="button" class="btn btn-outline-primary" data-table-view="t1">{{ __('Table 1 (Ages Under 1 to 12)') }}</button>
                            <button type="button" class="btn btn-outline-primary" data-table-view="t2">{{ __('Table 2 (Ages 13 to 60+ & Total)') }}</button>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1" onclick="window.print()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16">
                                <path d="M2.5 8a.5.5 0 1 0 0-1 .5.5 0 0 0 0 1z"/>
                                <path d="M5 1a2 2 0 0 0-2 2v2H2a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h1v1a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2v-1h1a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-1V3a2 2 0 0 0-2-2H5zM4 3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1v2H4V3zm1 5a2 2 0 0 0-2 2v1H2a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h12a1 1 0 0 1 1 1v3a1 1 0 0 1-1 1h-1v-1a2 2 0 0 0-2-2H5zm7 2v3a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-3a1 1 0 0 1 1-1h6a1 1 0 0 1 1 1z"/>
                            </svg>
                            {{ __('Print Table') }}
                        </button>
                    </div>
                </div>

                <div class="card-body p-3">
                    {{-- Print Header (Visible only when printed) --}}
                    <div class="d-none d-print-block text-center mb-4">
                        <div class="fw-bold fs-5">ព្រះរាជាណាចក្រកម្ពុជា</div>
                        <div class="fw-bold fs-6">ជាតិ សាសនា ព្រះមហាក្សត្រ</div>
                        <div class="my-1">***</div>
                        @php
                            $addressParts = array_map('trim', explode(',', (string) ($schoolInfo->school_address ?? '')));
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
                                $districtOffice = $schoolInfo->school_address ?? '........................';
                            }
                            $villageDisplay = $schoolInfo->school_village ?? ($addressParts[0] ?? '........................');
                        @endphp
                        <div class="d-flex justify-content-between text-start small mt-3">
                            <div>
                                <div><strong>{{ __('Office of Education, Youth and Sport') }}:</strong> {{ $districtOffice }}</div>
                                <div><strong>{{ __('Group School') }}:</strong> {{ $schoolInfo->group_school_name ?? '........................' }}</div>
                                <div><strong>{{ __('School') }}:</strong> {{ $schoolInfo->school_name ?? '........................' }}</div>
                                <div><strong>{{ __('Village') }}:</strong> {{ $villageDisplay }}</div>
                            </div>
                            <div class="text-end">
                                <div><strong>{{ __('Census Year') }}:</strong> {{ $yearId ? ($years->firstWhere('id', $yearId)?->year ?? '') : ($years->first()?->year ?? '') }}</div>
                            </div>
                        </div>
                        <h4 class="mt-3 mb-2 fw-bold text-center">{{ __('Child & Population Statistics by Age') }}</h4>
                    </div>

                    {{-- Table 1: Ages Under 1 to 12 --}}
                    <div id="tableSection1" class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold text-secondary mb-0">{{ __('Table 1 (Ages Under 1 to 12)') }}</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle mb-0 age-stats-table">
                                <thead class="table-light">
                                    <tr>
                                        <th rowspan="2" style="width: 45px;">{{ __('No.') }}</th>
                                        <th rowspan="2" style="min-width: 120px;">{{ __('Village') }}</th>
                                        @foreach ($ageHeadersPart1 as $k => $label)
                                            <th colspan="2" class="text-nowrap">{{ $label }}</th>
                                        @endforeach
                                    </tr>
                                    <tr>
                                        @foreach ($ageHeadersPart1 as $k => $label)
                                            <th class="small py-1" style="min-width: 42px;">{{ __('Total') }}</th>
                                            <th class="small py-1 text-danger" style="min-width: 42px;">{{ __('Female') }}</th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ageStats as $index => $row)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td class="text-start fw-semibold">{{ $row['village_name'] }}</td>
                                            @foreach ($ageHeadersPart1 as $k => $label)
                                                <td>{{ $row[$k]['total'] ?: '0' }}</td>
                                                <td class="text-danger">{{ $row[$k]['female'] ?: '0' }}</td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-secondary fw-bold">
                                        <td colspan="2" class="text-center">{{ __('Grand Total') }}</td>
                                        @foreach ($ageHeadersPart1 as $k => $label)
                                            <td>{{ $grandTotal[$k]['total'] }}</td>
                                            <td class="text-danger">{{ $grandTotal[$k]['female'] }}</td>
                                        @endforeach
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- Table 2: Ages 13 to 60+ and Totals --}}
                    <div id="tableSection2" class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold text-secondary mb-0">{{ __('Table 2 (Ages 13 to 60+ & Total)') }}</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm text-center align-middle mb-0 age-stats-table">
                                <thead class="table-light">
                                    <tr>
                                        <th rowspan="2" style="width: 45px;">{{ __('No.') }}</th>
                                        <th rowspan="2" style="min-width: 120px;">{{ __('Village') }}</th>
                                        @foreach ($ageHeadersPart2 as $k => $label)
                                            <th colspan="2" class="text-nowrap">{{ $label }}</th>
                                        @endforeach
                                        <th colspan="2" class="table-primary text-nowrap">{{ __('Total') }}</th>
                                        <th rowspan="2" class="table-info align-middle text-nowrap" style="min-width: 90px;">{{ __('Number of families') }}</th>
                                    </tr>
                                    <tr>
                                        @foreach ($ageHeadersPart2 as $k => $label)
                                            <th class="small py-1" style="min-width: 42px;">{{ __('Total') }}</th>
                                            <th class="small py-1 text-danger" style="min-width: 42px;">{{ __('Female') }}</th>
                                        @endforeach
                                        <th class="small py-1 table-primary" style="min-width: 48px;">{{ __('Total') }}</th>
                                        <th class="small py-1 table-primary text-danger" style="min-width: 48px;">{{ __('Female') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($ageStats as $index => $row)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td class="text-start fw-semibold">{{ $row['village_name'] }}</td>
                                            @foreach ($ageHeadersPart2 as $k => $label)
                                                <td>{{ $row[$k]['total'] ?: '0' }}</td>
                                                <td class="text-danger">{{ $row[$k]['female'] ?: '0' }}</td>
                                            @endforeach
                                            <td class="fw-bold table-primary">{{ $row['total']['total'] }}</td>
                                            <td class="fw-bold table-primary text-danger">{{ $row['total']['female'] }}</td>
                                            <td class="fw-bold table-info">{{ $row['family_count'] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-secondary fw-bold">
                                        <td colspan="2" class="text-center">{{ __('Grand Total') }}</td>
                                        @foreach ($ageHeadersPart2 as $k => $label)
                                            <td>{{ $grandTotal[$k]['total'] }}</td>
                                            <td class="text-danger">{{ $grandTotal[$k]['female'] }}</td>
                                        @endforeach
                                        <td class="table-primary">{{ $grandTotal['total']['total'] }}</td>
                                        <td class="table-primary text-danger">{{ $grandTotal['total']['female'] }}</td>
                                        <td class="table-info">{{ $grandTotal['family_count'] }}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    {{-- Signatures Footer Matching Official Cambodian Report --}}
                    <div class="row text-center mt-5 pt-3 d-none d-print-flex">
                        <div class="col-4">
                            <div class="fw-bold mb-1">{{ __('Seen and Approved') }}</div>
                            <div class="small text-secondary">{{ __('Office of Education, Youth and Sport') }}</div>
                            <div style="height: 60px;"></div>
                        </div>
                        <div class="col-4">
                            <div class="small text-secondary mb-1">{{ __('Date') }}: ......../......../20....</div>
                            <div class="fw-bold">{{ __('School Director') }}</div>
                            <div style="height: 60px;"></div>
                        </div>
                        <div class="col-4">
                            <div class="small text-secondary mb-1">{{ __('Date') }}: ......../......../20....</div>
                            <div class="fw-bold">{{ __('Statistician') }}</div>
                            <div style="height: 60px;"></div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>

<style>
    .age-stats-table th, .age-stats-table td {
        border-color: #dee2e6;
        vertical-align: middle;
    }
    .age-stats-table thead th {
        font-weight: 600;
        font-size: 0.85rem;
    }
    .age-stats-table tbody td {
        font-size: 0.88rem;
    }
    @media print {
        body {
            background: #fff !important;
            font-size: 11pt;
        }
        .app-sidebar, nav, .btn, form, #cardsView, #listView, .no-print, .alert {
            display: none !important;
        }
        .container-fluid {
            width: 100% !important;
            max-width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        .age-stats-card {
            border: 0 !important;
            box-shadow: none !important;
        }
        .card-header {
            display: none !important;
        }
        .card-body {
            padding: 0 !important;
        }
        .age-stats-table {
            border: 1.5px solid #000 !important;
            page-break-inside: avoid;
        }
        .age-stats-table th, .age-stats-table td {
            border: 1px solid #000 !important;
            color: #000 !important;
            padding: 2px 4px !important;
            font-size: 9pt !important;
        }
        .d-print-block {
            display: block !important;
        }
        .d-print-flex {
            display: flex !important;
        }
        #tableSection1, #tableSection2 {
            display: block !important;
            page-break-inside: avoid;
        }
    }
</style>

<script>
    document.querySelectorAll('[data-table-view]').forEach(button => {
        button.addEventListener('click', () => {
            const view = button.dataset.tableView;
            document.querySelectorAll('[data-table-view]').forEach(item => item.classList.toggle('active', item === button));
            const sec1 = document.getElementById('tableSection1');
            const sec2 = document.getElementById('tableSection2');
            if (view === 'both') {
                sec1?.classList.remove('d-none');
                sec2?.classList.remove('d-none');
            } else if (view === 't1') {
                sec1?.classList.remove('d-none');
                sec2?.classList.add('d-none');
            } else if (view === 't2') {
                sec1?.classList.add('d-none');
                sec2?.classList.remove('d-none');
            }
        });
    });
</script>
@endsection
