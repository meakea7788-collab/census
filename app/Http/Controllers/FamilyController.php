<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\family as Family;
use App\Models\hole_house;
use App\Support\SchoolAccess;

class FamilyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $hasExplicitYearParam = $request->has('year_id');
        $yearId = trim((string) $request->query('year_id', ''));

        // If no explicit year parameter was passed, use remembered session year or latest active year
        if ($yearId === '' && ! $hasExplicitYearParam) {
            $yearId = (string) session('selected_year_id', '');
            if ($yearId === '') {
                $latestActiveYear = \App\Models\Year::where('is_active', true)->orderByDesc('year')->first();
                if ($latestActiveYear) {
                    $yearId = (string) $latestActiveYear->id;
                }
            }
        }

        // Normalize yearId if passed as a 4-digit year number
        if ($yearId !== '') {
            $yearRecord = \App\Models\Year::where('id', $yearId)->orWhere('year', $yearId)->first();
            if ($yearRecord) {
                $yearId = (string) $yearRecord->id;
            }
            session(['selected_year_id' => $yearId]);
        }

        $years = \App\Models\Year::where('is_active', true)->orderByDesc('year')->get();

        // Accessible villages for filtering
        $villages = SchoolAccess::accessibleVillages();
        if ($yearId !== '') {
            $yearCensusIds = SchoolAccess::censusQuery()
                ->where('census.year_id', $yearId)
                ->pluck('census.id')
                ->all();

            if (! empty($yearCensusIds)) {
                $communeIds = \Illuminate\Support\Facades\DB::table('census')
                    ->whereIn('id', $yearCensusIds)
                    ->pluck('commune_id')
                    ->filter()
                    ->unique()
                    ->all();

                $villageIds = \Illuminate\Support\Facades\DB::table('census')
                    ->whereIn('id', $yearCensusIds)
                    ->whereNotNull('village_id')
                    ->pluck('village_id')
                    ->merge(
                        \Illuminate\Support\Facades\DB::table('holehouse')
                            ->whereIn('census_id', $yearCensusIds)
                            ->whereNotNull('village_id')
                            ->pluck('village_id')
                    )
                    ->filter()
                    ->unique()
                    ->all();

                if (! empty($villageIds)) {
                    $yearVillages = $villages->whereIn('id', $villageIds)->values();
                    if ($yearVillages->isNotEmpty()) {
                        $villages = $yearVillages;
                    }
                } elseif (! empty($communeIds)) {
                    $communeVillageIds = \Illuminate\Support\Facades\DB::table('village')
                        ->whereIn('commune_id', $communeIds)
                        ->pluck('id');
                    $communeVillages = $villages->whereIn('id', $communeVillageIds)->values();
                    if ($communeVillages->isNotEmpty()) {
                        $villages = $communeVillages;
                    }
                }
            }
        }

        if ($villages->isEmpty()) {
            $villages = \App\Models\village::orderBy('name')->get(['id', 'name']);
        }

        // Selected villages filter (supports multiple checkboxes)
        $selectedVillageIds = $request->query('village_ids', []);
        if (! is_array($selectedVillageIds)) {
            $selectedVillageIds = $selectedVillageIds !== '' ? [$selectedVillageIds] : [];
        }
        if ($request->filled('village_id')) {
            $selectedVillageIds[] = (string) $request->query('village_id');
        }
        $selectedVillageIds = array_values(array_unique(array_filter(array_map('strval', $selectedVillageIds))));

        $validVillageIds = $villages->pluck('id')->map(fn ($id) => (string) $id)->all();
        $selectedVillageIds = array_values(array_intersect($selectedVillageIds, $validVillageIds));

        $isFilteredByVillage = ! empty($selectedVillageIds) && count($selectedVillageIds) < $villages->count();

        $families = $this->familiesQuery()
            ->with(['holehouse.village', 'holehouse.census.village', 'holehouse.census.year'])
            ->when($yearId !== '', function ($query) use ($yearId) {
                $query->whereHas('holehouse.census', fn ($cq) => $cq->where('year_id', $yearId));
            })
            ->when($isFilteredByVillage, function ($query) use ($selectedVillageIds) {
                $query->whereHas('holehouse', function ($houseQuery) use ($selectedVillageIds) {
                    $houseQuery->where(function ($hq) use ($selectedVillageIds) {
                        $hq->whereIn('holehouse.village_id', $selectedVillageIds)
                            ->orWhere(function ($cq) use ($selectedVillageIds) {
                                $cq->whereNull('holehouse.village_id')
                                    ->whereHas('census', fn ($censusQ) => $censusQ->whereIn('census.village_id', $selectedVillageIds));
                            });
                    });
                });
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('family_name', 'like', '%' . $search . '%')
                        ->orWhereHas('holehouse', function ($houseQuery) use ($search) {
                            $houseQuery->where('hole_number', 'like', '%' . $search . '%')
                                ->orWhere('leader_family_name', 'like', '%' . $search . '%')
                                ->orWhereHas('village', function ($villageQuery) use ($search) {
                                    $villageQuery->where('name', 'like', '%' . $search . '%');
                                })
                                ->orWhereHas('census.village', function ($censusVillageQuery) use ($search) {
                                    $censusVillageQuery->where('name', 'like', '%' . $search . '%');
                                });
                        });
                });
            })
            ->latest()
            ->get();

        return view('family.index', compact('families', 'search', 'years', 'yearId', 'villages', 'selectedVillageIds'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $years = \App\Models\Year::where('is_active', true)->orderByDesc('year')->get();
        $selectedYearId = trim((string) $request->query('year_id', session('selected_year_id', '')));

        if ($selectedYearId !== '') {
            $yearRecord = $years->first(fn ($y) => (string) $y->id === $selectedYearId || (string) $y->year === $selectedYearId);
            if ($yearRecord) {
                $selectedYearId = (string) $yearRecord->id;
            }
        }

        if ($selectedYearId === '' && $years->isNotEmpty()) {
            $selectedYearId = (string) $years->first()->id;
        }

        if ($selectedYearId !== '') {
            session(['selected_year_id' => $selectedYearId]);
        }

        $selectedHoleHouse = $request->filled('holehouse_id')
            ? $this->holeHousesQuery()->with(['census.year', 'village'])->findOrFail($request->query('holehouse_id'))
            : null;

        $holeHouses = $this->holeHousesQuery()
            ->with(['census.year', 'village'])
            ->when($selectedYearId !== '' && ! $selectedHoleHouse, function ($query) use ($selectedYearId) {
                $query->whereHas('census', fn ($cq) => $cq->where('year_id', $selectedYearId));
            })
            ->orderBy('hole_number')
            ->get();

        return view('family.create', compact('holeHouses', 'selectedHoleHouse', 'years', 'selectedYearId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'holehouse_id' => ['required', 'exists:holehouse,id'],
            'family_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date'],
            'relationship' => ['required', 'string', 'max:255'],
            'job' => ['required', 'string', 'max:255'],
        ]);
        $this->holeHousesQuery()->findOrFail($data['holehouse_id']);

        Family::create($data);

        return redirect()->route('family.index')->with('success', __('Family created successfully.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $family = $this->familiesQuery()->with('holehouse.families')->findOrFail($id);

        return view('family.show', compact('family'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $family = $this->familiesQuery()->with('holehouse.census')->findOrFail($id);
        $targetYearId = $family->holehouse?->census?->year_id;

        $holeHouses = $this->holeHousesQuery()
            ->with(['census.year', 'village'])
            ->when($targetYearId, function ($query) use ($targetYearId) {
                $query->whereHas('census', fn ($cq) => $cq->where('year_id', $targetYearId));
            })
            ->orderBy('hole_number')
            ->get();

        return view('family.edit', compact('family', 'holeHouses'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $data = $request->validate([
            'holehouse_id' => ['required', 'exists:holehouse,id'],
            'family_name' => ['required', 'string', 'max:255'],
            'gender' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['required', 'date'],
            'relationship' => ['required', 'string', 'max:255'],
            'job' => ['required', 'string', 'max:255'],
        ]);

        $family = $this->familiesQuery()->findOrFail($id);
        $this->holeHousesQuery()->findOrFail($data['holehouse_id']);
        $family->update($data);

        return redirect()->route('family.index')->with('success', 'Family updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $family = $this->familiesQuery()->findOrFail($id);
        $family->delete();

        return redirect()->back()->with('success', __('Family member deleted successfully.'));
    }

    public function editMoveAddress(string $id)
    {
        $family = $this->familiesQuery()->with('holehouse')->findOrFail($id);

        if ($family->is_deceased) {
            return redirect()->back()->with('error', __('A deceased family member cannot be marked as moved.'));
        }

        return view('family.move', compact('family'));
    }

    public function updateMoveAddress(Request $request, string $id)
    {
        $family = $this->familiesQuery()->findOrFail($id);

        if ($family->is_deceased) {
            return redirect()->back()->with('error', __('A deceased family member cannot be marked as moved.'));
        }

        $data = $request->validate([
            'moved_to_address' => ['required', 'string', 'max:2000'],
        ]);

        $family->update($data);

        if ($family->holehouse_id) {
            return redirect()->route('hole_houses.show', $family->holehouse_id)->with('success', __('Family member move address saved.'));
        }

        return redirect()->route('family.index')->with('success', __('Family member move address saved.'));
    }

    public function markDeceased(string $id)
    {
        $family = $this->familiesQuery()->findOrFail($id);

        if (! $family->is_deceased) {
            $family->update(['is_deceased' => true]);
        }

        return redirect()->back()->with('success', __('Family member marked as deceased.'));
    }

    private function familiesQuery()
    {
        return SchoolAccess::familiesQuery();
    }

    private function holeHousesQuery()
    {
        return SchoolAccess::holeHousesQuery();
    }
}
