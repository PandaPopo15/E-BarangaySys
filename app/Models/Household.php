<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Household extends Model
{
    protected $fillable = ['household_number', 'address', 'purok', 'sitio', 'member_count', 'classification'];

    public function residents()
    {
        return $this->hasMany(Resident::class);
    }
}
