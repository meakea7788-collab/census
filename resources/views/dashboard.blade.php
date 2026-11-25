@extends('layouts.app')

@section('title', __('Dashboard'))

@section('content')
    <div class="container-fluid p-0">
        <div class="mb-4">
            <h1 class="h3 mb-2">{{ __('Dashboard') }}</h1>
            <p class="text-secondary mb-0">
                @if (auth()->user()?->role === \App\Models\User::ROLE_USER)
                    {{ __('Welcome') }}, {{ auth()->user()?->name }} · {{ auth()->user()?->school?->name ?? auth()->user()?->teacher?->school?->name ?? __('Census User') }}
                @elseif (auth()->user()?->role === \App\Models\User::ROLE_ADMIN)
                    {{ __('Welcome to the Census Admin dashboard.') }} ({{ auth()->user()?->school?->name ?? auth()->user()?->teacher?->school?->name }})
                @else
                    {{ __('Welcome to the Census dashboard.') }}
                @endif
            </p>
        </div>

        @if (auth()->user()?->role === \App\Models\User::ROLE_USER)
            @if (isset($years) && $years->isNotEmpty())
                @php
                    $selectedCountUser = count($selectedYearIds ?? []);
                    $selectedYearModelsUser = $years->filter(fn ($y) => in_array((string) $y->id, $selectedYearIds ?? [], true));
                @endphp
                <div class="d-flex justify-content-end mb-3">
                    <div class="dropdown d-inline-block">
                        <button class="btn btn-outline-primary dropdown-toggle d-flex align-items-center gap-2" type="button" id="dashboardYearDropdownUser" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                            </svg>
                            <span>
                                @if ($selectedCountUser === 0 || $selectedCountUser === $years->count())
                                    {{ __('All Census Years') }}
                                @elseif ($selectedCountUser <= 2)
                                    {{ __('Census Year') }}: {{ $selectedYearModelsUser->pluck('year')->implode(', ') }}
                                @else
                                    {{ __('Census Years') }} ({{ $selectedCountUser }})
                                @endif
                            </span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-lg p-3" aria-labelledby="dashboardYearDropdownUser" style="min-width: 280px; z-index: 1060;">
                            <form method="GET" action="{{ route('home') }}" class="m-0 dashboard-year-form">
                                <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom">
                                    <span class="fw-bold small text-secondary">{{ __('Filter by Census Year') }}</span>
                                    <span class="badge bg-primary text-white">
                                        @if ($selectedCountUser === 0 || $selectedCountUser === $years->count())
                                            {{ __('All') }}
                                        @else
                                            {{ $selectedCountUser }}
                                        @endif
                                    </span>
                                </div>

                                <div class="form-check mb-2 pb-2 border-bottom">
                                    <input class="form-check-input select-all-years" type="checkbox" id="selectAllYearsUser">
                                    <label class="form-check-label fw-semibold small text-primary" for="selectAllYearsUser" style="cursor: pointer;">
                                        {{ __('Select all') }}
                                    </label>
                                </div>

                                <div class="year-checkbox-list mb-3" style="max-height: 220px; overflow-y: auto;">
                                    @foreach ($years as $year)
                                        <div class="form-check py-1">
                                            <input
                                                class="form-check-input year-item-checkbox"
                                                type="checkbox"
                                                name="year_ids[]"
                                                value="{{ $year->id }}"
                                                id="year_user_check_{{ $year->id }}"
                                                @checked(in_array((string) $year->id, $selectedYearIds ?? [], true))
                                            >
                                            <label class="form-check-label small d-flex justify-content-between align-items-center w-100" for="year_user_check_{{ $year->id }}" style="cursor: pointer;">
                                                <span class="fw-medium">{{ $year->year }}</span>
                                                @if ($year->is_active)
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle ms-1" style="font-size: 0.7rem;">{{ __('Active') }}</span>
                                                @elseif ($year->description)
                                                    <span class="text-muted small ms-1" style="font-size: 0.72rem;">{{ $year->description }}</span>
                                                @endif
                                            </label>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="d-flex gap-2 pt-2 border-top">
                                    <button type="submit" class="btn btn-sm btn-primary flex-grow-1">{{ __('Apply') }}</button>
                                    <a href="{{ route('home', ['reset_years' => 1]) }}" class="btn btn-sm btn-outline-secondary">{{ __('Reset') }}</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
            <div class="row g-3">
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <h2 class="h5 card-title mb-0">{{ __('Hole House') }}</h2>
                                <span class="badge text-bg-primary fs-6">{{ $holeHousesCount ?? 0 }}</span>
                            </div>
                            <p class="card-text text-secondary mb-4 flex-grow-1">{{ __('View and manage hole house records.') }}</p>
                            <div>
                                <a href="{{ route('hole_houses.index') }}" class="btn btn-primary">{{ __('View Hole Houses') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('family.index'))
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h2 class="h5 card-title mb-0">{{ __('Families') }}</h2>
                                    <span class="badge text-bg-primary fs-6">{{ $familiesCount ?? 0 }}</span>
                                </div>
                                <p class="card-text text-secondary mb-4 flex-grow-1">{{ __('View and manage family member records.') }}</p>
                                <div>
                                    <a href="{{ route('family.index') }}" class="btn btn-primary">{{ __('View Families') }}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4 d-flex flex-column">
                            <h2 class="h5 card-title mb-2">{{ __('My Profile') }}</h2>
                            <p class="card-text text-secondary mb-4 flex-grow-1">{{ __('View your account details and assigned school.') }}</p>
                            <div>
                                <a href="{{ route('profile') }}" class="btn btn-outline-primary">{{ __('View Profile') }}</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h2 class="h5 card-title">{{ __('Quick links') }}</h2>
                    <p class="card-text text-secondary">{{ __('Manage group schools or add a new group school.') }}</p>
                    <div class="d-flex flex-wrap gap-2 align-items-center">
                        <a href="{{ route('group-school.index') }}" class="btn btn-primary">{{ __('View Group Schools') }}</a>
                        @if (auth()->user()?->role === \App\Models\User::ROLE_SUPERADMIN)
                            <a href="{{ route('group-school.create') }}" class="btn btn-outline-primary">{{ __('Add Group School') }}</a>
                        @endif
                        <a href="{{ route('hole_houses.index') }}" class="btn btn-outline-secondary">
                            {{ __('View Hole Houses') }} <span class="badge text-bg-secondary ms-1">{{ $holeHousesCount ?? 0 }}</span>
                        </a>
                        @if (\Illuminate\Support\Facades\Route::has('family.index'))
                            <a href="{{ route('family.index') }}" class="btn btn-outline-secondary">
                                {{ __('View Families') }} <span class="badge text-bg-secondary ms-1">{{ $familiesCount ?? 0 }}</span>
                            </a>
                        @endif

                        @if (isset($years) && $years->isNotEmpty())
                            @php
                                $selectedCount = count($selectedYearIds ?? []);
                                $selectedYearModels = $years->filter(fn ($y) => in_array((string) $y->id, $selectedYearIds ?? [], true));
                            @endphp
                            <div class="dropdown d-inline-block">
                                <button class="btn btn-outline-primary dropdown-toggle d-flex align-items-center gap-2" type="button" id="dashboardYearDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
                                        <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5zM1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4H1z"/>
                                    </svg>
                                    <span>
                                        @if ($selectedCount === 0 || $selectedCount === $years->count())
                                            {{ __('All Census Years') }}
                                        @elseif ($selectedCount <= 2)
                                            {{ __('Census Year') }}: {{ $selectedYearModels->pluck('year')->implode(', ') }}
                                        @else
                                            {{ __('Census Years') }} ({{ $selectedCount }})
                                        @endif
                                    </span>
                                </button>
                                <div class="dropdown-menu dropdown-menu-end shadow-lg p-3" aria-labelledby="dashboardYearDropdown" style="min-width: 280px; z-index: 1060;">
                                    <form method="GET" action="{{ route('home') }}" class="m-0 dashboard-year-form">
                                        <div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom">
                                            <span class="fw-bold small text-secondary">{{ __('Filter by Census Year') }}</span>
                                            <span class="badge bg-primary text-white">
                                                @if ($selectedCount === 0 || $selectedCount === $years->count())
                                                    {{ __('All') }}
                                                @else
                                                    {{ $selectedCount }}
                                                @endif
                                            </span>
                                        </div>

                                        <div class="form-check mb-2 pb-2 border-bottom">
                                            <input class="form-check-input select-all-years" type="checkbox" id="selectAllYearsDashboard">
                                            <label class="form-check-label fw-semibold small text-primary" for="selectAllYearsDashboard" style="cursor: pointer;">
                                                {{ __('Select all') }}
                                            </label>
                                        </div>

                                        <div class="year-checkbox-list mb-3" style="max-height: 220px; overflow-y: auto;">
                                            @foreach ($years as $year)
                                                <div class="form-check py-1">
                                                    <input
                                                        class="form-check-input year-item-checkbox"
                                                        type="checkbox"
                                                        name="year_ids[]"
                                                        value="{{ $year->id }}"
                                                        id="year_check_{{ $year->id }}"
                                                        @checked(in_array((string) $year->id, $selectedYearIds ?? [], true))
                                                    >
                                                    <label class="form-check-label small d-flex justify-content-between align-items-center w-100" for="year_check_{{ $year->id }}" style="cursor: pointer;">
                                                        <span class="fw-medium">{{ $year->year }}</span>
                                                        @if ($year->is_active)
                                                            <span class="badge bg-success-subtle text-success border border-success-subtle ms-1" style="font-size: 0.7rem;">{{ __('Active') }}</span>
                                                        @elseif ($year->description)
                                                            <span class="text-muted small ms-1" style="font-size: 0.72rem;">{{ $year->description }}</span>
                                                        @endif
                                                    </label>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="d-flex gap-2 pt-2 border-top">
                                            <button type="submit" class="btn btn-sm btn-primary flex-grow-1">{{ __('Apply') }}</button>
                                            <a href="{{ route('home', ['reset_years' => 1]) }}" class="btn btn-sm btn-outline-secondary">{{ __('Reset') }}</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="mt-4">
            <h2 class="h5 mb-3">{{ __('Village Statistics') }}</h2>
            <div class="row g-3">
                @forelse ($villageStats ?? [] as $villageStat)
                    <div class="col-12 col-md-6 {{ count($villageStats) === 1 ? 'col-xl-4' : 'col-xl-3' }}">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body p-4 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                                    <h3 class="h5 card-title mb-0 fw-bold text-primary">
                                        {{ __('Village') }} {{ $villageStat->name }}
                                    </h3>
                                    <span class="badge text-bg-primary rounded-pill">
                                        {{ $villageStat->houses_count }} {{ __('Hole Houses') }}
                                    </span>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center py-1">
                                        <span class="text-secondary">{{ __('Amount of Hole Houses') }}</span>
                                        <span class="fw-bold fs-6">{{ $villageStat->houses_count }}</span>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center py-1">
                                        <span class="text-secondary">{{ __('Family Members') }} ({{ __('Total / Female') }})</span>
                                        <span class="fw-bold fs-6">
                                            {{ $villageStat->total_members }} / <span class="text-danger">{{ $villageStat->female_members }}</span>
                                        </span>
                                    </div>
                                </div>

                                <div class="bg-light rounded-3 p-3 mb-3 small flex-grow-1">
                                    <div class="row g-2">
                                        <div class="col-6 d-flex justify-content-between">
                                            <span class="text-secondary">{{ __('Male') }}:</span>
                                            <span class="fw-semibold">{{ $villageStat->male_members }}</span>
                                        </div>
                                        <div class="col-6 d-flex justify-content-between">
                                            <span class="text-secondary">{{ __('Female') }}:</span>
                                            <span class="fw-semibold text-danger">{{ $villageStat->female_members }}</span>
                                        </div>
                                        <div class="col-6 d-flex justify-content-between">
                                            <span class="text-secondary">{{ __('Occupied') }}:</span>
                                            <span class="fw-semibold text-success">{{ $villageStat->occupied_houses }}</span>
                                        </div>
                                        <div class="col-6 d-flex justify-content-between">
                                            <span class="text-secondary">{{ __('Vacant') }}:</span>
                                            <span class="fw-semibold">{{ $villageStat->vacant_houses }}</span>
                                        </div>
                                        <div class="col-6 d-flex justify-content-between">
                                            <span class="text-secondary">{{ __('Born') }}:</span>
                                            <span class="fw-semibold text-primary">{{ $villageStat->born_members ?? 0 }}</span>
                                        </div>
                                        <div class="col-6 d-flex justify-content-between">
                                            <span class="text-secondary">{{ __('Deceased') }}:</span>
                                            <span class="fw-semibold text-secondary">{{ $villageStat->deceased_members }}</span>
                                        </div>
                                        <div class="col-12 d-flex justify-content-between">
                                            <span class="text-secondary">{{ __('Moved') }}:</span>
                                            <span class="fw-semibold text-info">{{ $villageStat->moved_members }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-auto">
                                    <a href="{{ route('hole_houses.index', ['village_id' => $villageStat->id]) }}" class="btn btn-sm btn-outline-primary w-100">
                                        {{ __('View Hole Houses') }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body text-center text-secondary py-4">
                                {{ __('No villages found.') }}
                            </div>
                        </div>
                    </div>
                @endforelse

                {{-- Member Movement & Information Panel --}}
                <div class="col-12 {{ count($villageStats ?? []) === 1 ? 'col-xl-8' : 'col-xl-12' }}">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                                <div>
                                    <h3 class="h5 card-title mb-1 fw-bold text-dark">
                                        {{ __('Member Information & Population Movement') }}
                                    </h3>
                                    <p class="text-secondary small mb-0">{{ __('Information on born, deceased, moved, and recently added members.') }}</p>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('family.create') }}" class="btn btn-sm btn-primary">
                                        + {{ __('Add member') }}
                                    </a>
                                    <a href="{{ route('hole_houses.create') }}" class="btn btn-sm btn-outline-primary">
                                        + {{ __('Register a Hole House') }}
                                    </a>
                                </div>
                            </div>

                            {{-- Summary Metrics --}}
                            <div class="row g-2 mb-3">
                                <div class="col-6 col-md-3">
                                    <div class="p-2 border rounded-3 bg-light text-center">
                                        <div class="small text-secondary fw-semibold">{{ __('Born (Age < 1)') }}</div>
                                        <div class="fs-5 fw-bold text-success">{{ $bornMembersList->count() }}</div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-2 border rounded-3 bg-light text-center">
                                        <div class="small text-secondary fw-semibold">{{ __('Deceased') }}</div>
                                        <div class="fs-5 fw-bold text-secondary">{{ $deceasedMembersList->count() }}</div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-2 border rounded-3 bg-light text-center">
                                        <div class="small text-secondary fw-semibold">{{ __('Moved') }}</div>
                                        <div class="fs-5 fw-bold text-info">{{ $movedMembersList->count() }}</div>
                                    </div>
                                </div>
                                <div class="col-6 col-md-3">
                                    <div class="p-2 border rounded-3 bg-light text-center">
                                        <div class="small text-secondary fw-semibold">{{ __('Just Added') }}</div>
                                        <div class="fs-5 fw-bold text-primary">{{ $recentlyAddedList->count() }}</div>
                                    </div>
                                </div>
                            </div>

                            {{-- Navigation Tabs --}}
                            <ul class="nav nav-tabs mb-3" id="movementTabs" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link active py-2 px-3 small" id="born-tab" data-bs-toggle="tab" data-bs-target="#born-pane" type="button" role="tab">
                                        {{ __('Born') }} <span class="badge text-bg-success ms-1">{{ $bornMembersList->count() }}</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link py-2 px-3 small" id="deceased-tab" data-bs-toggle="tab" data-bs-target="#deceased-pane" type="button" role="tab">
                                        {{ __('Deceased') }} <span class="badge text-bg-secondary ms-1">{{ $deceasedMembersList->count() }}</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link py-2 px-3 small" id="moved-tab" data-bs-toggle="tab" data-bs-target="#moved-pane" type="button" role="tab">
                                        {{ __('Moved') }} <span class="badge text-bg-info ms-1">{{ $movedMembersList->count() }}</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link py-2 px-3 small" id="recent-tab" data-bs-toggle="tab" data-bs-target="#recent-pane" type="button" role="tab">
                                        {{ __('Just Added') }} <span class="badge text-bg-primary ms-1">{{ $recentlyAddedList->count() }}</span>
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link py-2 px-3 small" id="house-tab" data-bs-toggle="tab" data-bs-target="#house-pane" type="button" role="tab">
                                        {{ __('Hole House') }} <span class="badge text-bg-dark ms-1">{{ $holeHousesList->count() }}</span>
                                    </button>
                                </li>
                            </ul>

                            {{-- Tab Contents --}}
                            <div class="tab-content" id="movementTabsContent">
                                {{-- 1. Born Members --}}
                                <div class="tab-pane fade show active" id="born-pane" role="tabpanel" tabindex="0">
                                    @if ($bornMembersList->isEmpty())
                                        <div class="text-center py-4 text-secondary small">{{ __('No records found.') }}</div>
                                    @else
                                        <div class="table-responsive" style="max-height: 280px;">
                                            <table class="table table-sm table-hover align-middle mb-0 small">
                                                <thead class="table-light sticky-top">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>{{ __('Name') }}</th>
                                                        <th>{{ __('Gender') }}</th>
                                                        <th>{{ __('Date of birth') }}</th>
                                                        <th>{{ __('Village') }}</th>
                                                        <th>{{ __('Hole number') }}</th>
                                                        <th>{{ __('Household leader') }}</th>
                                                        <th class="text-end">{{ __('Actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($bornMembersList as $index => $member)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td class="fw-semibold text-primary">{{ $member->family_name }}</td>
                                                            <td>{{ $member->gender }}</td>
                                                            <td>{{ $member->date_of_birth }}</td>
                                                            <td>{{ $member->holehouse?->village?->name ?? '—' }}</td>
                                                            <td><span class="badge text-bg-light border">{{ $member->holehouse?->hole_number ?? '—' }}</span></td>
                                                            <td>{{ $member->holehouse?->leader_family_name ?? '—' }}</td>
                                                            <td class="text-end">
                                                                <a href="{{ route('family.show', $member->id) }}" class="btn btn-xs btn-outline-primary py-0 px-2">{{ __('Show') }}</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>

                                {{-- 2. Deceased Members --}}
                                <div class="tab-pane fade" id="deceased-pane" role="tabpanel" tabindex="0">
                                    @if ($deceasedMembersList->isEmpty())
                                        <div class="text-center py-4 text-secondary small">{{ __('No records found.') }}</div>
                                    @else
                                        <div class="table-responsive" style="max-height: 280px;">
                                            <table class="table table-sm table-hover align-middle mb-0 small">
                                                <thead class="table-light sticky-top">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>{{ __('Name') }}</th>
                                                        <th>{{ __('Gender') }}</th>
                                                        <th>{{ __('Date of birth') }}</th>
                                                        <th>{{ __('Village') }}</th>
                                                        <th>{{ __('Hole number') }}</th>
                                                        <th>{{ __('Household leader') }}</th>
                                                        <th>{{ __('Status') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($deceasedMembersList as $index => $member)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td class="fw-semibold">{{ $member->family_name }}</td>
                                                            <td>{{ $member->gender }}</td>
                                                            <td>{{ $member->date_of_birth }}</td>
                                                            <td>{{ $member->holehouse?->village?->name ?? '—' }}</td>
                                                            <td><span class="badge text-bg-light border">{{ $member->holehouse?->hole_number ?? '—' }}</span></td>
                                                            <td>{{ $member->holehouse?->leader_family_name ?? '—' }}</td>
                                                            <td><span class="badge text-bg-secondary">{{ __('Deceased') }}</span></td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>

                                {{-- 3. Moved Members --}}
                                <div class="tab-pane fade" id="moved-pane" role="tabpanel" tabindex="0">
                                    @if ($movedMembersList->isEmpty())
                                        <div class="text-center py-4 text-secondary small">{{ __('No records found.') }}</div>
                                    @else
                                        <div class="table-responsive" style="max-height: 280px;">
                                            <table class="table table-sm table-hover align-middle mb-0 small">
                                                <thead class="table-light sticky-top">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>{{ __('Name') }}</th>
                                                        <th>{{ __('Gender') }}</th>
                                                        <th>{{ __('Moved Address') }}</th>
                                                        <th>{{ __('Village') }}</th>
                                                        <th>{{ __('Hole number') }}</th>
                                                        <th class="text-end">{{ __('Actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($movedMembersList as $index => $member)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td class="fw-semibold">{{ $member->family_name }}</td>
                                                            <td>{{ $member->gender }}</td>
                                                            <td class="text-info-emphasis">{{ $member->moved_to_address }}</td>
                                                            <td>{{ $member->holehouse?->village?->name ?? '—' }}</td>
                                                            <td><span class="badge text-bg-light border">{{ $member->holehouse?->hole_number ?? '—' }}</span></td>
                                                            <td class="text-end">
                                                                <a href="{{ route('family.show', $member->id) }}" class="btn btn-xs btn-outline-primary py-0 px-2">{{ __('Show') }}</a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>

                                {{-- 4. Just Added Members --}}
                                <div class="tab-pane fade" id="recent-pane" role="tabpanel" tabindex="0">
                                    @if ($recentlyAddedList->isEmpty())
                                        <div class="text-center py-4 text-secondary small">{{ __('No records found.') }}</div>
                                    @else
                                        <div class="table-responsive" style="max-height: 280px;">
                                            <table class="table table-sm table-hover align-middle mb-0 small">
                                                <thead class="table-light sticky-top">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>{{ __('Name') }}</th>
                                                        <th>{{ __('Gender') }}</th>
                                                        <th>{{ __('Relationship') }}</th>
                                                        <th>{{ __('Job') }}</th>
                                                        <th>{{ __('Village') }}</th>
                                                        <th>{{ __('Hole number') }}</th>
                                                        <th>{{ __('Added Date') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($recentlyAddedList as $index => $member)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td class="fw-semibold">{{ $member->family_name }}</td>
                                                            <td>{{ $member->gender }}</td>
                                                            <td>{{ $member->relationship }}</td>
                                                            <td>{{ $member->job }}</td>
                                                            <td>{{ $member->holehouse?->village?->name ?? '—' }}</td>
                                                            <td><span class="badge text-bg-light border">{{ $member->holehouse?->hole_number ?? '—' }}</span></td>
                                                            <td class="text-muted">{{ $member->created_at?->format('d/m/Y') ?? '—' }}</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>

                                {{-- 5. Hole Houses & Delete Action --}}
                                <div class="tab-pane fade" id="house-pane" role="tabpanel" tabindex="0">
                                    @if ($holeHousesList->isEmpty())
                                        <div class="text-center py-4 text-secondary small">{{ __('No records found.') }}</div>
                                    @else
                                        <div class="table-responsive" style="max-height: 280px;">
                                            <table class="table table-sm table-hover align-middle mb-0 small">
                                                <thead class="table-light sticky-top">
                                                    <tr>
                                                        <th>#</th>
                                                        <th>{{ __('Hole number') }}</th>
                                                        <th>{{ __('Household leader') }}</th>
                                                        <th>{{ __('Phone number') }}</th>
                                                        <th>{{ __('Village') }}</th>
                                                        <th>{{ __('Status') }}</th>
                                                        <th class="text-end">{{ __('Actions') }}</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($holeHousesList as $index => $house)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td><span class="badge text-bg-primary">{{ $house->hole_number }}</span></td>
                                                            <td class="fw-semibold">{{ $house->leader_family_name }}</td>
                                                            <td>{{ $house->phone_number }}</td>
                                                            <td>{{ $house->village?->name ?? '—' }}</td>
                                                            <td>
                                                                @if (in_array($house->status, ['Occupied', 'មានអ្នកស្នាក់នៅ'], true))
                                                                    <span class="badge text-bg-success">{{ __($house->status) }}</span>
                                                                @else
                                                                    <span class="badge text-bg-warning">{{ __($house->status) }}</span>
                                                                @endif
                                                            </td>
                                                            <td class="text-end text-nowrap">
                                                                <a href="{{ route('hole_houses.show', $house->id) }}" class="btn btn-sm btn-outline-primary py-0 px-1" title="{{ __('Detail') }}">
                                                                    {{ __('Show') }}
                                                                </a>
                                                                <a href="{{ route('hole_houses.edit', $house->id) }}" class="btn btn-sm btn-outline-warning py-0 px-1" title="{{ __('Edit') }}">
                                                                    {{ __('Edit') }}
                                                                </a>
                                                                <form method="POST" action="{{ route('hole_houses.destroy', $house->id) }}" class="d-inline" onsubmit="return confirm(@js(__('Delete this Hole House?')));">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-1" title="{{ __('Delete') }}">
                                                                        {{ __('Delete') }}
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.dashboard-year-form').forEach(function (form) {
                const selectAll = form.querySelector('.select-all-years');
                const checkboxes = form.querySelectorAll('.year-item-checkbox');
                if (!selectAll || !checkboxes.length) return;

                function updateSelectAllState() {
                    const total = checkboxes.length;
                    const checked = form.querySelectorAll('.year-item-checkbox:checked').length;
                    selectAll.checked = total > 0 && checked === total;
                    selectAll.indeterminate = checked > 0 && checked < total;
                }

                selectAll.addEventListener('change', function () {
                    checkboxes.forEach(function (cb) {
                        cb.checked = selectAll.checked;
                    });
                });

                checkboxes.forEach(function (cb) {
                    cb.addEventListener('change', updateSelectAllState);
                });

                updateSelectAllState();
            });
        });
    </script>
    @endpush
@endsection
