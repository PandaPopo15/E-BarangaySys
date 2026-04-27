<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Resident extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'household_id', 'first_name', 'middle_name', 'last_name', 'suffix',
        'birthdate', 'birthplace', 'sex', 'civil_status', 'nationality', 'religion',
        'occupation', 'contact_number', 'email', 'address', 'purok',
        'is_voter', 'is_indigent', 'is_pwd', 'is_senior', 'photo',
        'status', 'password', 'avatar', 'father_name', 'mother_name',
        'siblings', 'valid_id_path', 'psa_path',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'birthdate'   => 'date',
        'is_voter'    => 'boolean',
        'is_indigent' => 'boolean',
        'is_pwd'      => 'boolean',
        'is_senior'   => 'boolean',
        'siblings'    => 'array',
    ];

    public function isPending(): bool  { return $this->status === 'pending'; }
    public function isActive(): bool   { return $this->status === 'active'; }

    public function getFullNameAttribute(): string
    {
        $name = $this->first_name;
        if ($this->middle_name) $name .= ' ' . $this->middle_name;
        $name .= ' ' . $this->last_name;
        if ($this->suffix) $name .= ' ' . $this->suffix;
        return $name;
    }

    public function getAgeAttribute(): int
    {
        return $this->birthdate->age;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function household()
    {
        return $this->belongsTo(Household::class);
    }

    public function documentRequests()
    {
        return $this->hasMany(DocumentRequest::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function blotterReports()
    {
        return $this->hasMany(BlotterReport::class, 'complainant_id');
    }
}
