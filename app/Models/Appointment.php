<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['resident_id', 'document_request_id', 'appointment_date', 'appointment_time', 'purpose', 'status', 'notes'];

    protected $casts = ['appointment_date' => 'date'];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function documentRequest()
    {
        return $this->belongsTo(DocumentRequest::class);
    }
}
