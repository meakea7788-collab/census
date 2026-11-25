<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class family extends Model
{
    use HasFactory;
    protected $table = 'family';
    protected $fillable = [
        'holehouse_id',
        'family_name',
        'gender',
        'date_of_birth',
        'relationship',
        'job',
        'moved_to_address',
        'is_deceased',
    ];

    protected $casts = [
        'is_deceased' => 'boolean',
    ];

    public function holehouse()
    {
        return $this->belongsTo(hole_house::class, 'holehouse_id');
    }

    public function getAgeAttribute(): ?int
    {
        if (empty($this->date_of_birth)) {
            return null;
        }

        try {
            $dob = \Carbon\Carbon::parse($this->date_of_birth);
            $censusYear = $this->holehouse?->census?->year?->year;
            if ($censusYear && is_numeric($censusYear)) {
                $refDate = \Carbon\Carbon::createFromDate((int) $censusYear, 12, 31);
                return max(0, (int) $dob->diffInYears($refDate));
            }
            return max(0, (int) $dob->age);
        } catch (\Throwable $e) {
            return null;
        }
    }

}
