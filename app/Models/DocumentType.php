<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DocumentType extends Model
{
    protected $fillable = ['name', 'code', 'description', 'fee', 'processing_days', 'is_active'];

    protected $casts = ['fee' => 'decimal:2', 'is_active' => 'boolean'];

    public function documentRequests()
    {
        return $this->hasMany(DocumentRequest::class);
    }
}
