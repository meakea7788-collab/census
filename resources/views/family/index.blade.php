@extends('layouts.app')

@section('content')
<div class="container py-4">
	<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
		<div class="d-flex flex-wrap align-items-center gap-3">
			<h1 class="h3 mb-0">{{ __('Family Members') }}</h1>
			@if (isset($years) && $years->isNotEmpty())
				<form method="GET" action="{{ route('family.index') }}" class="m-0 d-flex align-items-center gap-2">
					@if (!empty($search))
						<input type="hidden" name="search" value="{{ $search }}">
					@endif
					@foreach ($selectedVillageIds ?? [] as $svId)
						<input type="hidden" name="village_ids[]" value="{{ $svId }}">
					@endforeach
					<label for="family-year-filter" class="fw-semibold text-secondary mb-0 small">{{ __('Census') }}:</label>
					<select
						id="family-year-filter"
						name="year_id"
						class="form-select form-select-sm"
						style="min-width: 140px;"
						onchange="this.form.submit()"
					>
						<option value="">{{ __('All years') }}</option>
						@foreach ($years as $yearOption)
							<option value="{{ $yearOption->id }}" @selected((string) ($yearId ?? '') === (string) $yearOption->id)>
								{{ $yearOption->year }}
							</option>
						@endforeach
					</select>
				</form>
			@endif

			@if (isset($villages) && $villages->isNotEmpty())
				@php
					$selectedCountVillage = count($selectedVillageIds ?? []);
					$selectedVillageModels = $villages->filter(fn ($v) => in_array((string) $v->id, $selectedVillageIds ?? [], true));
				@endphp
				<div class="dropdown d-inline-block">
					<button class="btn btn-outline-secondary btn-sm dropdown-toggle d-flex align-items-center gap-1" type="button" id="familyVillageDropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" style="height: 31px;">
						<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true">
							<path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5Z"/>
						</svg>
						<span class="text-secondary small">{{ __('Village') }}:</span>
						<span class="fw-medium">
							@if ($selectedCountVillage === 0 || $selectedCountVillage === $villages->count())
								{{ __('All villages') }}
							@elseif ($selectedCountVillage <= 2)
								{{ $selectedVillageModels->pluck('name')->implode(', ') }}
							@else
								{{ __('Villages') }} ({{ $selectedCountVillage }})
							@endif
						</span>
					</button>
					<div class="dropdown-menu shadow-lg p-3" aria-labelledby="familyVillageDropdown" style="min-width: 250px; z-index: 1060;">
						<form method="GET" action="{{ route('family.index') }}" class="m-0" id="familyVillageFilterForm">
							@if (($yearId ?? '') !== '')
								<input type="hidden" name="year_id" value="{{ $yearId }}">
							@endif
							@if (!empty($search))
								<input type="hidden" name="search" value="{{ $search }}">
							@endif

							<div class="d-flex justify-content-between align-items-center pb-2 mb-2 border-bottom">
								<span class="fw-bold small text-secondary">{{ __('Filter by Village') }}</span>
								<span class="badge bg-primary text-white">
									@if ($selectedCountVillage === 0 || $selectedCountVillage === $villages->count())
										{{ __('All') }}
									@else
										{{ $selectedCountVillage }}
									@endif
								</span>
							</div>

							<div class="form-check mb-2 pb-2 border-bottom">
								<input class="form-check-input" type="checkbox" id="selectAllVillages" @checked($selectedCountVillage === 0 || $selectedCountVillage === $villages->count())>
								<label class="form-check-label fw-semibold small text-primary" for="selectAllVillages" style="cursor: pointer;">
									{{ __('Select all') }}
								</label>
							</div>

							<div class="village-checkbox-list mb-3" style="max-height: 200px; overflow-y: auto;">
								@foreach ($villages as $village)
									<div class="form-check py-1">
										<input
											class="form-check-input village-item-checkbox"
											type="checkbox"
											name="village_ids[]"
											value="{{ $village->id }}"
											id="village_check_{{ $village->id }}"
											@checked(empty($selectedVillageIds) || in_array((string) $village->id, $selectedVillageIds, true))
										>
										<label class="form-check-label small w-100" for="village_check_{{ $village->id }}" style="cursor: pointer;">
											{{ $village->name }}
										</label>
									</div>
								@endforeach
							</div>

							<div class="d-flex gap-2 pt-2 border-top">
								<button type="submit" class="btn btn-sm btn-primary flex-grow-1">{{ __('Apply') }}</button>
								<a href="{{ route('family.index', array_filter(['year_id' => $yearId, 'search' => $search])) }}" class="btn btn-sm btn-outline-secondary">{{ __('Reset') }}</a>
							</div>
						</form>
					</div>
				</div>
			@endif

			@php
				$totalFamilyMembers = ($families ?? collect())->count();
				$femaleFamilyMembers = ($families ?? collect())->filter(
					fn ($m) => in_array(mb_strtolower(trim((string) $m->gender)), ['ស្រី', 'female', 'f'], true)
				)->count();
			@endphp
			<div class="badge bg-light text-dark border px-3 py-1 fs-6 fw-normal d-flex align-items-center gap-1" style="height: 31px;" title="{{ __('Total / Female') }}">
				<span class="text-secondary small">{{ __('Total / Female') }}:</span>
				<strong class="text-dark">{{ $totalFamilyMembers }}</strong>/<strong class="text-danger">{{ $femaleFamilyMembers }}</strong>
			</div>
		</div>
		<div class="d-flex flex-wrap gap-2">
			<form method="GET" action="{{ route('family.index') }}" class="d-flex gap-2">
				@if (($yearId ?? '') !== '')
					<input type="hidden" name="year_id" value="{{ $yearId }}">
				@endif
				@foreach ($selectedVillageIds ?? [] as $svId)
					<input type="hidden" name="village_ids[]" value="{{ $svId }}">
				@endforeach
				<label for="family-search" class="visually-hidden">{{ __('Search by name or village') }}</label>
				<input
					id="family-search"
					type="search"
					name="search"
					value="{{ $search ?? '' }}"
					class="form-control"
					placeholder="{{ __('Name or village') }}"
				>
				<button type="submit" class="btn btn-outline-primary">{{ __('Search') }}</button>
				@if (!empty($search) || ($yearId ?? '') !== '' || !empty($selectedVillageIds))
					<a href="{{ route('family.index') }}" class="btn btn-outline-secondary">{{ __('Clear') }}</a>
				@endif
			</form>
			<a href="{{ route('family.create', array_filter(['year_id' => $yearId])) }}" class="btn btn-primary">{{ __('Add') }}</a>
		</div>
	</div>

	@if (session('success'))
		<div class="alert alert-success" role="alert">{{ session('success') }}</div>
	@endif
	@if (session('error'))
		<div class="alert alert-danger" role="alert">{{ session('error') }}</div>
	@endif

	<div class="card">
		<div class="card-body p-0">
			<div class="table-responsive">
				<table class="table table-striped table-hover mb-0">
					<thead>
						<tr>
							<th scope="col">#</th>
							<th scope="col">{{ __('House') }}</th>
							<th scope="col">{{ __('Village') }}</th>
							<th scope="col">{{ __('Family name') }}</th>
							<th scope="col">{{ __('Gender') }}</th>
							<th scope="col">{{ __('Date of birth') }}</th>
							<th scope="col">{{ __('Age') }}</th>
							<th scope="col">{{ __('Relationship') }}</th>
							<th scope="col">{{ __('Job') }}</th>
							<th scope="col">{{ __('Moved to address') }}</th>
							<th scope="col">{{ __('Status') }}</th>
							<th scope="col">{{ __('Actions') }}</th>
						</tr>
					</thead>
					<tbody>
						@forelse(($families ?? collect()) as $family)
							<tr>
								<td>{{ $family->id }}</td>
								<td>{{ $family->holehouse?->hole_number ?? '—' }}</td>
								<td>{{ $family->holehouse?->village?->name ?? ($family->holehouse?->census?->village?->name ?? '—') }}</td>
								<td>{{ $family->family_name }}</td>
								<td>{{ $family->gender }}</td>
								<td>{{ $family->date_of_birth }}</td>
								<td>{{ $family->age !== null ? $family->age . ' ' . __('yrs') : '—' }}</td>
								<td>{{ $family->relationship }}</td>
								<td>{{ $family->job }}</td>
								<td>{{ $family->moved_to_address ?? '—' }}</td>
								<td>
									@if ($family->is_deceased)
										<span class="badge text-bg-secondary">{{ __('Deceased') }}</span>
									@else
										<span class="badge text-bg-success">{{ __('Active') }}</span>
									@endif
								</td>
								<td class="text-nowrap">
									<a href="{{ route('family.show', $family->id) }}" class="btn btn-sm btn-outline-primary" title="{{ __('Detail') }}" aria-label="{{ __('Detail') }}">
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8ZM1.17 8a13.1 13.1 0 0 1 1.66-2.1C4.16 4.5 5.91 3.5 8 3.5s3.84 1 5.17 2.4A13.1 13.1 0 0 1 14.83 8a13.1 13.1 0 0 1-1.66 2.1C11.84 11.5 10.09 12.5 8 12.5s-3.84-1-5.17-2.4A13.1 13.1 0 0 1 1.17 8Z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5Zm-1.5 2.5a1.5 1.5 0 1 1 3 0 1.5 1.5 0 0 1-3 0Z"/></svg>
									</a>
									<a href="{{ route('family.edit', $family->id) }}" class="btn btn-sm btn-outline-warning" title="{{ __('Edit') }}" aria-label="{{ __('Edit') }}">
										<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M12.85.15a.5.5 0 0 1 .71 0l2.29 2.29a.5.5 0 0 1 0 .71l-9.5 9.5a.5.5 0 0 1-.22.13l-4 1a.5.5 0 0 1-.61-.61l1-4a.5.5 0 0 1 .13-.22l9.5-9.5ZM12.5 1.21 4.09 9.62l-.62 2.48 2.48-.62 8.41-8.41L12.5 1.21Z"/></svg>
									</a>
									@if (! $family->is_deceased)
										<a href="{{ route('family.move.edit', $family->id) }}" class="btn btn-sm btn-outline-info" title="{{ __('Record move address') }}" aria-label="{{ __('Record move address') }}">
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M1 8a.5.5 0 0 1 .5-.5h8.793L7.146 4.354a.5.5 0 1 1 .708-.708l4 4a.5.5 0 0 1 0 .708l-4 4a.5.5 0 0 1-.708-.708L10.293 8.5H1.5A.5.5 0 0 1 1 8Z"/><path d="M13.5 2A1.5 1.5 0 0 1 15 3.5v9a1.5 1.5 0 0 1-1.5 1.5H12a.5.5 0 0 1 0-1h1.5a.5.5 0 0 0 .5-.5v-9a.5.5 0 0 0-.5-.5H12a.5.5 0 0 1 0-1h1.5Z"/></svg>
										</a>
										<form method="POST" action="{{ route('family.mark-deceased', $family->id) }}" class="d-inline" onsubmit="return confirm(@js(__('Mark this family member as deceased?')));">
											@csrf
											<button type="submit" class="btn btn-sm btn-outline-secondary" title="{{ __('Mark deceased') }}" aria-label="{{ __('Mark deceased') }}">
												<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M4 2a4 4 0 0 1 8 0v8H4V2zm-2 10a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v1H2v-1zm6-8a.5.5 0 0 0-.5.5V6H6a.5.5 0 0 0 0 1h1.5v2a.5.5 0 0 0 1 0V7H10a.5.5 0 0 0 0-1H8.5V4.5A.5.5 0 0 0 8 4z"/></svg>
											</button>
										</form>
									@endif
									<form method="POST" action="{{ route('family.destroy', $family->id) }}" class="d-inline" onsubmit="return confirm(@js(__('Delete this family member?')));">
										@csrf
										@method('DELETE')
										<button type="submit" class="btn btn-sm btn-outline-danger" title="{{ __('Delete') }}" aria-label="{{ __('Delete') }}">
											<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" aria-hidden="true"><path d="M5.5 5.5a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5Zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6Z"/><path d="M14.5 3a1 1 0 0 1-1 1H13v9.5a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1 0-2H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1ZM4 4v9.5a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4H4Zm2.5-2a.5.5 0 0 0-.5.5V3h4v-.5a.5.5 0 0 0-.5-.5h-3Z"/></svg>
										</button>
									</form>
								</td>
							</tr>
						@empty
							<tr>
								<td colspan="12" class="text-center py-4 text-muted">
									@if (!empty($search))
										{{ __('No family members match your search.') }}
									@else
										{{ __('No family members found.') }}
									@endif
								</td>
							</tr>
						@endforelse
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

@push('scripts')
<script>
	document.addEventListener('DOMContentLoaded', function () {
		const form = document.getElementById('familyVillageFilterForm');
		if (!form) return;

		const selectAll = form.querySelector('#selectAllVillages');
		const checkboxes = form.querySelectorAll('.village-item-checkbox');
		if (!selectAll || !checkboxes.length) return;

		function updateSelectAllState() {
			const total = checkboxes.length;
			const checked = form.querySelectorAll('.village-item-checkbox:checked').length;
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
</script>
@endpush
@endsection
