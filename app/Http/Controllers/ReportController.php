<?php

namespace App\Http\Controllers;

use App\Models\Year;
use App\Support\SchoolAccess;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function ageByVillage(Request $request)
    {
        $schoolId = SchoolAccess::schoolId();
        $years = Year::orderByDesc('year')->get();
        $activeYears = $years->where('is_active', true)->values();
        $yearId = trim((string) $request->query('year_id', ''));

        $startAge = $request->filled('start_age') ? max(0, min(60, (int) $request->query('start_age'))) : 0;
        $endAge = $request->filled('end_age') ? max(0, min(60, (int) $request->query('end_age'))) : 55;
        if ($startAge > $endAge) {
            [$startAge, $endAge] = [$endAge, $startAge];
        }

        // Normalize 4-digit year if given
        if ($yearId !== '') {
            $yearRecord = $years->first(fn ($y) => (string) $y->id === $yearId || (string) $y->year === $yearId);
            if ($yearRecord) {
                $yearId = (string) $yearRecord->id;
            }
            session(['selected_year_id' => $yearId]);
        } elseif (! $request->has('year_id')) {
            $yearId = (string) session('selected_year_id', '');
            if ($yearId === '' && $activeYears->isNotEmpty()) {
                $yearId = (string) $activeYears->first()->id;
            }
        }

        $villageId = trim((string) $request->query('village_id', ''));
        $villages = SchoolAccess::accessibleVillages();
        $userCensusIds = SchoolAccess::userCensusIds();
        $userVillageIds = SchoolAccess::userVillageIds();

        if ($userVillageIds !== null) {
            $villages = $villages->whereIn('id', $userVillageIds)->values();
        }

        $censuses = DB::table('census')
            ->leftJoin('year', 'census.year_id', '=', 'year.id')
            ->leftJoin('village', 'census.village_id', '=', 'village.id')
            ->leftJoin('schools', 'census.school_id', '=', 'schools.id')
            ->leftJoin('group_schools', 'census.group_school_id', '=', 'group_schools.id')
            ->when($schoolId !== null, fn ($q) => $q->where('census.school_id', $schoolId))
            ->when($userCensusIds !== null, fn ($q) => $q->whereIn('census.id', $userCensusIds))
            ->when($yearId !== '', fn ($q) => $q->where('census.year_id', $yearId))
            ->when($villageId !== '', fn ($q) => $q->where('census.village_id', $villageId))
            ->select(
                'census.id',
                'census.year_id',
                'census.school_id',
                'census.village_id',
                'year.year',
                'village.name as village_name',
                'schools.name as school_name',
                'group_schools.name as group_school_name'
            )
            ->orderByDesc('year.year')
            ->orderBy('village.name')
            ->get();

        $censusIds = $censuses->pluck('id')->all();

        $holeHouses = DB::table('holehouse')
            ->whereIn('census_id', $censusIds)
            ->select('id', 'census_id', 'village_id')
            ->get();

        $houseIds = $holeHouses->pluck('id')->all();

        $families = DB::table('family')
            ->whereIn('holehouse_id', $houseIds)
            ->where('is_deceased', false)
            ->select('id', 'holehouse_id', 'gender', 'date_of_birth')
            ->get()
            ->groupBy('holehouse_id');

        // Prepare grand totals for ages 0 through tracked range
        $maxTrackedAge = max(55, $endAge);
        $grandTotals = [
            'family_count' => 0,
            'range_total' => ['total' => 0, 'female' => 0],
            'total_0_55' => ['total' => 0, 'female' => 0],
            'over_55' => ['total' => 0, 'female' => 0],
            'grand_total' => ['total' => 0, 'female' => 0],
        ];
        for ($a = 0; $a <= $maxTrackedAge; $a++) {
            $grandTotals[$a] = ['total' => 0, 'female' => 0];
        }

        $ageRows = [];

        foreach ($censuses as $census) {
            $villageHouses = $holeHouses->where('census_id', $census->id);
            $villageMembers = $villageHouses->flatMap(fn ($h) => $families->get($h->id) ?? collect());
            $familyCount = $villageHouses->count();

            $censusYear = (int) ($census->year ?? now()->year);
            $refDate = Carbon::createFromDate($censusYear, 12, 31);

            $row = [
                'census_id' => $census->id,
                'village_name' => $census->village_name ?? __('Village'),
                'year' => $census->year,
                'family_count' => $familyCount,
                'range_total' => ['total' => 0, 'female' => 0],
                'total_0_55' => ['total' => 0, 'female' => 0],
                'over_55' => ['total' => 0, 'female' => 0],
                'grand_total' => ['total' => 0, 'female' => 0],
            ];
            for ($a = 0; $a <= $maxTrackedAge; $a++) {
                $row[$a] = ['total' => 0, 'female' => 0];
            }

            foreach ($villageMembers as $member) {
                $isFemale = in_array(mb_strtolower(trim((string) $member->gender)), ['ស្រី', 'female', 'f'], true);

                $age = null;
                if (! empty($member->date_of_birth)) {
                    try {
                        $dob = Carbon::parse($member->date_of_birth);
                        $age = (int) $dob->diffInYears($refDate);
                        if ($age < 0) {
                            $age = 0;
                        }
                    } catch (\Throwable $e) {
                        $age = null;
                    }
                }

                if ($age !== null) {
                    if ($age >= 0 && $age <= $maxTrackedAge) {
                        $row[$age]['total']++;
                        $grandTotals[$age]['total']++;
                        if ($isFemale) {
                            $row[$age]['female']++;
                            $grandTotals[$age]['female']++;
                        }
                    }

                    if ($age >= $startAge && $age <= $endAge) {
                        $row['range_total']['total']++;
                        $grandTotals['range_total']['total']++;
                        if ($isFemale) {
                            $row['range_total']['female']++;
                            $grandTotals['range_total']['female']++;
                        }
                    }

                    if ($age >= 0 && $age <= 55) {
                        $row['total_0_55']['total']++;
                        $grandTotals['total_0_55']['total']++;
                        if ($isFemale) {
                            $row['total_0_55']['female']++;
                            $grandTotals['total_0_55']['female']++;
                        }
                    } else {
                        $row['over_55']['total']++;
                        $grandTotals['over_55']['total']++;
                        if ($isFemale) {
                            $row['over_55']['female']++;
                            $grandTotals['over_55']['female']++;
                        }
                    }
                }

                $row['grand_total']['total']++;
                $grandTotals['grand_total']['total']++;
                if ($isFemale) {
                    $row['grand_total']['female']++;
                    $grandTotals['grand_total']['female']++;
                }
            }

            $grandTotals['family_count'] += $familyCount;
            $ageRows[] = $row;
        }

        $schoolInfo = $schoolId ? DB::table('schools')
            ->leftJoin('group_schools', 'schools.group_school_id', '=', 'group_schools.id')
            ->where('schools.id', $schoolId)
            ->select('schools.name as school_name', 'schools.address as school_address', 'schools.village as school_village', 'group_schools.name as group_school_name')
            ->first() : null;

        $selectedYear = $yearId ? ($years->firstWhere('id', $yearId)?->year ?? '') : ($activeYears->first()?->year ?? '');

        // Handle Excel Export
        if ($request->query('export') === 'excel') {
            return $this->exportExcel($ageRows, $grandTotals, $schoolInfo, $selectedYear, $villages, $villageId, $startAge, $endAge);
        }

        // Handle PDF Printable View Export
        if ($request->query('export') === 'pdf') {
            return view('reports.age_by_village_pdf', compact(
                'ageRows',
                'grandTotals',
                'schoolInfo',
                'selectedYear',
                'yearId',
                'villageId',
                'villages',
                'startAge',
                'endAge'
            ));
        }

        return view('reports.age_by_village', compact(
            'ageRows',
            'grandTotals',
            'years',
            'activeYears',
            'yearId',
            'villages',
            'villageId',
            'schoolInfo',
            'selectedYear',
            'startAge',
            'endAge'
        ));
    }

    private function exportExcel(array $ageRows, array $grandTotals, $schoolInfo, $selectedYear = '', $villages = null, $villageId = '', int $startAge = 0, int $endAge = 55)
    {
        $selectedYear = (string) ($selectedYear ?? '');
        $filename = 'report_age_' . $startAge . '_' . $endAge . '_village_' . ($selectedYear ?: 'all') . '.xls';

        $output = view('reports.age_by_village_excel', compact(
            'ageRows',
            'grandTotals',
            'schoolInfo',
            'selectedYear',
            'villages',
            'villageId',
            'startAge',
            'endAge'
        ))->render();

        return response("\xEF\xBB\xBF" . $output, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control' => 'max-age=0, no-cache, must-revalidate, proxy-revalidate',
            'Pragma' => 'public',
        ]);
    }
}
