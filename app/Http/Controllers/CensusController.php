<?php

namespace App\Http\Controllers;

use App\Models\commune;
use App\Models\District;
use App\Models\GroupSchool;
use App\Models\Province;
use App\Models\School;
use App\Models\Teacher;
use App\Models\village;
use App\Models\Year;
use App\Support\SchoolAccess;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class CensusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        SchoolAccess::syncCensusHousesIntegrity();

        $schoolId = SchoolAccess::schoolId();
        $yearId = trim((string) $request->query('year_id', ''));
        $years = Year::orderByDesc('year')->get();
        $activeYears = $years->where('is_active', true)->values();

        $censusRecords = DB::table('census')
            ->leftJoin('year', 'census.year_id', '=', 'year.id')
            ->leftJoin('group_schools', 'census.group_school_id', '=', 'group_schools.id')
            ->leftJoin('schools', 'census.school_id', '=', 'schools.id')
            ->leftJoin('village', 'census.village_id', '=', 'village.id')
            ->select(
                'census.*',
                'year.year',
                'group_schools.name as group_school_name',
                'year.description as year_description',
                'schools.name as school_name',
                'village.name as village_name'
            )
            ->when($schoolId !== null, fn ($query) => $query->where('census.school_id', $schoolId))
            ->when($yearId !== '', fn ($query) => $query->where('census.year_id', $yearId))
            ->orderByDesc('year.year')
            ->orderByDesc('census.id')
            ->get();

        $teacherNames = DB::table('census_teacher')
            ->join('teacher', 'census_teacher.teacher_id', '=', 'teacher.id')
            ->select('census_teacher.census_id', 'teacher.name')
            ->when($schoolId !== null, fn ($query) => $query->whereIn(
                'census_teacher.census_id',
                DB::table('census')->select('id')->where('school_id', $schoolId)
            ))
            ->when($schoolId !== null, fn ($query) => $query->where('teacher.school_id', $schoolId))
            ->orderBy('teacher.name')
            ->get()
            ->groupBy('census_id');

        $houseCountsByCensus = DB::table('holehouse')
            ->select('census_id', DB::raw('COUNT(id) as houses_count'))
            ->whereNotNull('census_id')
            ->groupBy('census_id')
            ->pluck('houses_count', 'census_id');

        $censusRecords->each(function ($record) use ($teacherNames, $houseCountsByCensus) {
            $record->teacher_name = ($teacherNames->get($record->id) ?? collect())
                ->pluck('name')
                ->implode(', ');
            $record->name = $record->name ?? ($record->group_school_name ? $record->group_school_name . ' — ' . $record->village_name : ($record->village_name ?? $record->school_name ?? __('Census')));
            $record->houses_count = (int) ($houseCountsByCensus->get($record->id) ?? 0);
        });

        // Compute age statistics table matching the Ministry of Education census report
        $ageHeadersPart1 = [
            'under_1' => __('Under 1 yr'),
            '1' => __('1 yr'),
            '2' => __('2 yrs'),
            '3' => __('3 yrs'),
            '4' => __('4 yrs'),
            '5' => __('5 yrs'),
            '6' => __('6 yrs'),
            '7' => __('7 yrs'),
            '8' => __('8 yrs'),
            '9' => __('9 yrs'),
            '10' => __('10 yrs'),
            '11' => __('11 yrs'),
            '12' => __('12 yrs'),
        ];

        $ageHeadersPart2 = [
            '13' => __('13 yrs'),
            '14' => __('14 yrs'),
            '15' => __('15 yrs'),
            '16' => __('16 yrs'),
            '17' => __('17 yrs'),
            '18' => __('18 yrs'),
            '19_24' => __('19-24 yrs'),
            '25_59' => __('25-59 yrs'),
            '60_plus' => __('60+ yrs'),
        ];

        $censusIds = $censusRecords->pluck('id')->all();

        $allHoleHouses = DB::table('holehouse')
            ->whereIn('census_id', $censusIds)
            ->select('id', 'census_id', 'village_id')
            ->get();

        $allHouseIds = $allHoleHouses->pluck('id')->all();

        $allFamilies = DB::table('family')
            ->whereIn('holehouse_id', $allHouseIds)
            ->where('is_deceased', false)
            ->select('id', 'holehouse_id', 'gender', 'date_of_birth')
            ->get()
            ->groupBy('holehouse_id');

        $ageStats = [];
        $grandTotal = [
            'family_count' => 0,
            'total' => ['total' => 0, 'female' => 0],
        ];
        foreach (array_keys($ageHeadersPart1) as $k) {
            $grandTotal[$k] = ['total' => 0, 'female' => 0];
        }
        foreach (array_keys($ageHeadersPart2) as $k) {
            $grandTotal[$k] = ['total' => 0, 'female' => 0];
        }

        foreach ($censusRecords as $record) {
            $villageHouses = $allHoleHouses->where('census_id', $record->id);
            $villageMembers = $villageHouses->flatMap(fn ($h) => $allFamilies->get($h->id) ?? collect());
            $familyCount = $villageHouses->count();

            $refYear = (int) ($record->year ?? now()->year);
            $refDate = \Carbon\Carbon::createFromDate($refYear, 12, 31);

            $rowStats = [
                'village_name' => $record->village_name ?? $record->name ?? '-',
                'year' => $record->year,
                'family_count' => $familyCount,
                'total' => ['total' => 0, 'female' => 0],
            ];

            foreach (array_keys($ageHeadersPart1) as $k) {
                $rowStats[$k] = ['total' => 0, 'female' => 0];
            }
            foreach (array_keys($ageHeadersPart2) as $k) {
                $rowStats[$k] = ['total' => 0, 'female' => 0];
            }

            foreach ($villageMembers as $member) {
                $isFemale = in_array(mb_strtolower(trim((string) $member->gender)), ['ស្រី', 'female', 'f'], true);

                $age = null;
                if (! empty($member->date_of_birth)) {
                    try {
                        $dob = \Carbon\Carbon::parse($member->date_of_birth);
                        $age = (int) $dob->diffInYears($refDate);
                        if ($age < 0) {
                            $age = 0;
                        }
                    } catch (\Throwable $e) {
                        $age = null;
                    }
                }

                $key = null;
                if ($age !== null) {
                    if ($age < 1) {
                        $key = 'under_1';
                    } elseif ($age <= 18) {
                        $key = (string) $age;
                    } elseif ($age <= 24) {
                        $key = '19_24';
                    } elseif ($age <= 59) {
                        $key = '25_59';
                    } else {
                        $key = '60_plus';
                    }
                }

                if ($key && isset($rowStats[$key])) {
                    $rowStats[$key]['total']++;
                    $grandTotal[$key]['total']++;
                    if ($isFemale) {
                        $rowStats[$key]['female']++;
                        $grandTotal[$key]['female']++;
                    }
                }

                $rowStats['total']['total']++;
                $grandTotal['total']['total']++;
                if ($isFemale) {
                    $rowStats['total']['female']++;
                    $grandTotal['total']['female']++;
                }
            }

            $grandTotal['family_count'] += $familyCount;
            $ageStats[] = $rowStats;
        }

        $schoolInfo = $schoolId ? DB::table('schools')
            ->leftJoin('group_schools', 'schools.group_school_id', '=', 'group_schools.id')
            ->where('schools.id', $schoolId)
            ->select('schools.name as school_name', 'schools.address as school_address', 'schools.village as school_village', 'group_schools.name as group_school_name')
            ->first() : null;

        return view('census.index', compact(
            'censusRecords',
            'years',
            'activeYears',
            'yearId',
            'ageStats',
            'grandTotal',
            'ageHeadersPart1',
            'ageHeadersPart2',
            'schoolInfo'
        ));
    }

    public function carryOver(Request $request)
    {
        $data = $request->validate([
            'year_id' => ['required', Rule::exists('year', 'id')->where('is_active', true)],
        ]);

        SchoolAccess::carryOverCensusDataToYear((int) $data['year_id'], SchoolAccess::schoolId());

        return redirect()
            ->route('census.index', ['year_id' => $data['year_id']])
            ->with('status', __('Census data carried over to the selected year successfully!'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $schoolId = SchoolAccess::schoolId();
        $adminSchool = $schoolId === null
            ? null
            : School::with(['groupSchool', 'villages.commune.district.province'])
                ->findOrFail($schoolId);
        $defaultLocation = $adminSchool
            ? $this->getSchoolDefaultLocation($adminSchool)
            : [];
        $years = Year::where('is_active', true)->orderBy('year')->get();
        $groupSchools = GroupSchool::query()
            ->when($schoolId !== null, fn ($query) => $query->whereHas('schools', fn ($schools) => $schools->where('schools.id', $schoolId)))
            ->orderBy('name')->get();
        $schools = SchoolAccess::schoolQuery()
            ->with('villages.commune.district.province')
            ->orderBy('name')
            ->get();
        $provinces = Province::with('districts.communes.villages')->orderBy('name')->get();
        $districts = District::orderBy('name')->get();
        $communes = commune::orderBy('name')->get();
        $villages = village::orderBy('name')->get();
        $teachers = SchoolAccess::teacherQuery()->orderBy('name')->get();

        $locationTree = $provinces->map(fn ($province) => [
            'id' => $province->id,
            'name' => $province->name,
            'districts' => $province->districts->map(fn ($district) => [
                'id' => $district->id,
                'name' => $district->name,
                'communes' => $district->communes->map(fn ($commune) => [
                    'id' => $commune->id,
                    'name' => $commune->name,
                    'villages' => $commune->villages->map(fn ($village) => [
                        'id' => $village->id,
                        'name' => $village->name,
                    ])->values(),
                ])->values(),
            ])->values(),
        ])->values();

        $schoolOptions = $this->buildSchoolOptions($schools);

        $groupSchoolOptions = $groupSchools->map(fn ($groupSchool) => [
            'id' => $groupSchool->id,
            'name' => $groupSchool->name,
            'address' => $groupSchool->address ?? '',
        ])->values();

        $teacherOptions = $teachers->map(fn ($teacher) => [
            'id' => $teacher->id,
            'name' => $teacher->name,
            'school_id' => $teacher->school_id,
        ])->values();

        return view('census.create', compact(
            'years',
            'groupSchools',
            'schools',
            'provinces',
            'districts',
            'communes',
            'villages',
            'teachers',
            'locationTree',
            'schoolOptions',
            'groupSchoolOptions',
            'teacherOptions',
            'adminSchool',
            'defaultLocation'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $schoolId = SchoolAccess::schoolId();
        $adminSchool = $schoolId === null ? null : School::with('villages.commune.district.province')->findOrFail($schoolId);
        $data = $request->validate([
            'year_id' => ['required', Rule::exists('year', 'id')->where('is_active', true)],
            'group_school_id' => 'required|exists:group_schools,id',
            'school_id' => 'required|exists:schools,id',
            'province_id' => 'required|exists:province,id',
            'district_id' => 'required|exists:district,id',
            'commune_id' => 'required|exists:commune,id',
            'village_id' => [
                'required',
                $adminSchool && $adminSchool->villages->isNotEmpty()
                    ? Rule::exists('school_village', 'village_id')->where('school_id', $schoolId)
                    : Rule::exists('village', 'id'),
            ],
            'teacher_id' => 'required|array|min:1',
            'teacher_id.*' => 'required|exists:teacher,id',
            'note' => 'nullable|string|max:255',
        ]);

        if ($adminSchool) {
            $data['school_id'] = $adminSchool->id;
            $data['group_school_id'] = $adminSchool->group_school_id;

            $location = village::with('commune.district.province')->findOrFail($data['village_id']);
            $data['province_id'] = $location->commune->district->province_id;
            $data['district_id'] = $location->commune->district_id;
            $data['commune_id'] = $location->commune_id;
        } else {
            SchoolAccess::authorizeSchool($data['school_id']);
            abort_unless(
                School::whereKey($data['school_id'])->value('group_school_id') == $data['group_school_id'],
                403
            );
        }
        if ($schoolId !== null) {
            abort_unless(
                Teacher::where('school_id', $schoolId)->whereIn('id', $data['teacher_id'])->count()
                    === count(array_unique($data['teacher_id'])),
                403
            );
        }

        $teacherIds = $data['teacher_id'];
        unset($data['teacher_id']);
        if (! Schema::hasColumn('census', 'name')) {
            unset($data['name']);
        }

        DB::transaction(function () use ($data, $teacherIds) {
            $censusId = DB::table('census')->insertGetId(array_merge($data, [
                'created_at' => now(),
                'updated_at' => now(),
            ]));

            DB::table('census_teacher')->insert(array_map(fn ($teacherId) => [
                'census_id' => $censusId,
                'teacher_id' => $teacherId,
                'created_at' => now(),
                'updated_at' => now(),
            ], array_unique($teacherIds)));

            // Clone houses and families from latest prior census to this new census (do not steal or move existing houses)
            $latestPriorCensus = DB::table('census')
                ->join('year', 'census.year_id', '=', 'year.id')
                ->where('census.school_id', $data['school_id'])
                ->where('census.village_id', $data['village_id'])
                ->where('census.id', '!=', $censusId)
                ->orderByDesc('year.year')
                ->orderByDesc('census.id')
                ->select('census.id')
                ->first();

            if ($latestPriorCensus) {
                SchoolAccess::cloneHousesAndFamilies($latestPriorCensus->id, $censusId);
            }
        });
        return redirect()->route('census.index')->with('status', __('Census created successfully!'));

    }

    private function getSchoolDefaultLocation(School $school): array
    {
        $location = $school->villages->first();

        if (! $location && $school->address) {
            $parts = array_map('trim', explode(',', $school->address));
            if (count($parts) === 4) {
                [$villageName, $communeName, $districtName, $provinceName] = $parts;
                $location = village::with('commune.district.province')->get()->first(fn ($village) =>
                    $village->name === $villageName
                    && $village->commune?->name === $communeName
                    && $village->commune?->district?->name === $districtName
                    && $village->commune?->district?->province?->name === $provinceName
                );
            }
        }

        if (! $location?->commune?->district?->province) {
            return [];
        }

        return [
            'province_id' => $location->commune->district->province_id,
            'district_id' => $location->commune->district_id,
            'commune_id' => $location->commune_id,
            'village_id' => $location->id,
        ];
    }

    private function buildSchoolOptions($schools)
    {
        return $schools->map(function ($school) {
            $village = $school->villages->first();

            return [
                'id' => $school->id,
                'name' => $school->name,
                'address' => $school->address ?? '',
                'group_school_id' => $school->group_school_id,
                'location' => $village?->commune?->district?->province ? [
                    'province_id' => $village->commune->district->province_id,
                    'district_id' => $village->commune->district_id,
                    'commune_id' => $village->commune_id,
                    'village_id' => $village->id,
                ] : null,
            ];
        })->values();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $census = SchoolAccess::restrict(\App\Models\Census::with('year'))->find($id);
        if (!$census) {
            return redirect()->route('census.index')->with('error', __('Census not found.'));
        }
        SchoolAccess::authorizeCensus($census);
        $census->name = $census->name ?? null;
        $year = $census->year ?? Year::find($census->year_id);
        $groupSchool = GroupSchool::find($census->group_school_id);
        $school = School::find($census->school_id);
        $province = Province::find($census->province_id);
        $district = District::find($census->district_id);
        $commune = commune::find($census->commune_id);
        $village = village::find($census->village_id);
        $teacher = DB::table('census_teacher')
            ->join('teacher', 'census_teacher.teacher_id', '=', 'teacher.id')
            ->where('census_teacher.census_id', $census->id)
            ->when(SchoolAccess::schoolId() !== null, fn ($query) => $query->where('teacher.school_id', SchoolAccess::schoolId()))
            ->orderBy('teacher.name')
            ->pluck('teacher.name');
        return view('census.show', compact(
            'census',
            'year',
            'groupSchool',
            'school',
            'province',
            'district',
            'commune',
            'village',
            'teacher'   
        ));
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $schoolId = SchoolAccess::schoolId();
        $census = DB::table('census')->where('id', $id)
            ->when($schoolId !== null, fn ($query) => $query->where('school_id', $schoolId))
            ->first();

        if (! $census) {
            return redirect()->route('census.index')->with('error', __('Census not found.'));
        }
        $census->name = $census->name ?? '';

        $years = Year::where('is_active', true)->orderBy('year')->get();
        $groupSchools = GroupSchool::query()
            ->when($schoolId !== null, fn ($query) => $query->whereHas('schools', fn ($schools) => $schools->where('schools.id', $schoolId)))
            ->orderBy('name')->get();
        $schools = SchoolAccess::schoolQuery()
            ->with('villages.commune.district.province')
            ->orderBy('name')
            ->get();
        $provinces = Province::with('districts.communes.villages')->orderBy('name')->get();
        $districts = District::orderBy('name')->get();
        $communes = commune::orderBy('name')->get();
        $villages = village::orderBy('name')->get();
        $teachers = SchoolAccess::teacherQuery()->orderBy('name')->get();
        $teacherIds = DB::table('census_teacher')
            ->join('teacher', 'census_teacher.teacher_id', '=', 'teacher.id')
            ->where('census_teacher.census_id', $id)
            ->when($schoolId !== null, fn ($query) => $query->where('teacher.school_id', $schoolId))
            ->pluck('census_teacher.teacher_id')
            ->all();

        $locationTree = $provinces->map(fn ($province) => [
            'id' => $province->id,
            'name' => $province->name,
            'districts' => $province->districts->map(fn ($district) => [
                'id' => $district->id,
                'name' => $district->name,
                'communes' => $district->communes->map(fn ($commune) => [
                    'id' => $commune->id,
                    'name' => $commune->name,
                    'villages' => $commune->villages->map(fn ($village) => [
                        'id' => $village->id,
                        'name' => $village->name,
                    ])->values(),
                ])->values(),
            ])->values(),
        ])->values();

        $schoolOptions = $this->buildSchoolOptions($schools);

        $groupSchoolOptions = $groupSchools->map(fn ($groupSchool) => [
            'id' => $groupSchool->id,
            'name' => $groupSchool->name,
            'address' => $groupSchool->address ?? '',
        ])->values();

        $teacherOptions = $teachers->map(fn ($teacher) => [
            'id' => $teacher->id,
            'name' => $teacher->name,
            'school_id' => $teacher->school_id,
        ])->values();

        return view('census.edit', compact(
            'census',
            'years',
            'groupSchools',
            'schools',
            'provinces',
            'districts',
            'communes',
            'villages',
            'teachers',
            'teacherIds',
            'locationTree',
            'schoolOptions',
            'groupSchoolOptions',
            'teacherOptions'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $schoolId = SchoolAccess::schoolId();
        $existing = DB::table('census')->where('id', $id)
            ->when($schoolId !== null, fn ($query) => $query->where('school_id', $schoolId))
            ->first();
        abort_if(! $existing, 404);
        $data = $request->validate([
            'year_id' => ['required', Rule::exists('year', 'id')->where('is_active', true)],
            'group_school_id' => 'required|exists:group_schools,id',
            'school_id' => 'required|exists:schools,id',
            'province_id' => 'required|exists:province,id',
            'district_id' => 'required|exists:district,id',
            'commune_id' => 'required|exists:commune,id',
            'village_id' => 'required|exists:village,id',
            'teacher_id' => 'required|array|min:1',
            'teacher_id.*' => 'required|exists:teacher,id',
            'note' => 'nullable|string|max:255',
        ]);

        SchoolAccess::authorizeSchool($data['school_id']);
        abort_unless(
            SchoolAccess::schoolId() === null
                || School::whereKey($data['school_id'])->value('group_school_id') == $data['group_school_id'],
            403
        );
        if ($schoolId !== null) {
            abort_unless(
                Teacher::where('school_id', $schoolId)->whereIn('id', $data['teacher_id'])->count()
                    === count(array_unique($data['teacher_id'])),
                403
            );
        }

        $teacherIds = $data['teacher_id'];
        unset($data['teacher_id']);
        if (! Schema::hasColumn('census', 'name')) {
            unset($data['name']);
        }

        DB::transaction(function () use ($id, $data, $teacherIds, $schoolId) {
            $updated = DB::table('census')
                ->where('id', $id)
                ->when($schoolId !== null, fn ($query) => $query->where('school_id', $schoolId))
                ->update(array_merge($data, [
                    'updated_at' => now(),
                ]));
            abort_unless($updated === 1, 404);

            DB::table('census_teacher')->where('census_id', $id)->delete();

            DB::table('census_teacher')->insert(array_map(fn ($teacherId) => [
                'census_id' => $id,
                'teacher_id' => $teacherId,
                'created_at' => now(),
                'updated_at' => now(),
            ], array_unique($teacherIds)));
        });

        return redirect()->route('census.index')->with('status', __('Census updated successfully!'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schoolId = SchoolAccess::schoolId();
        $targetCensus = DB::table('census')->where('id', $id)
            ->when($schoolId !== null, fn ($query) => $query->where('school_id', $schoolId))
            ->first();
        abort_unless($targetCensus !== null, 404);

        DB::transaction(function () use ($id, $schoolId, $targetCensus) {
            $houseIds = DB::table('holehouse')->where('census_id', $id)->pluck('id')->all();
            if (! empty($houseIds)) {
                DB::table('family')->whereIn('holehouse_id', $houseIds)->delete();
                DB::table('holehouse')->whereIn('id', $houseIds)->delete();
            }

            $deleted = DB::table('census')->where('id', $id)
                ->when($schoolId !== null, fn ($query) => $query->where('school_id', $schoolId))
                ->delete();
            abort_unless($deleted === 1, 404);
            DB::table('census_teacher')->where('census_id', $id)->delete();
        });

        return redirect()->route('census.index')->with('status', __('Census deleted successfully!'));
    }
}
