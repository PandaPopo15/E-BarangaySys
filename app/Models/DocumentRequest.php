<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentRequest extends Model
{
    protected $fillable = [
        'control_number', 'resident_id', 'document_type_id', 'processed_by',
        'status', 'purpose', 'remarks', 'qr_code', 'document_path',
        'approved_at', 'released_at',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function resident()
    {
        return $this->belongsTo(Resident::class);
    }

    public function documentType()
    {
        return $this->belongsTo(DocumentType::class);
    }

    public function processedBy()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function appointment()
    {
        return $this->hasOne(Appointment::class);
    }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending' => 'warning',
            'processing' => 'info',
            'approved' => 'success',
            'rejected' => 'danger',
            'released' => 'primary',
            default => 'secondary',
        };
    }
}
