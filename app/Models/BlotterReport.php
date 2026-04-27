<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlotterReport extends Model
{
    protected $fillable = [
        'blotter_number', 'complainant_id', 'respondent_name', 'respondent_address',
        'incident_description', 'incident_location', 'incident_datetime',
        'status', 'handled_by', 'resolution',
    ];

    protected $casts = ['incident_datetime' => 'datetime'];

    public function complainant()
    {
        return $this->belongsTo(Resident::class, 'complainant_id');
    }

    public function handledBy()
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
