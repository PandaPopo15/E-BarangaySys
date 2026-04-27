<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected $fillable = ['type', 'name', 'email', 'user_id', 'subject', 'message', 'status', 'admin_notes'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'feedback'   => 'Feedback',
            'suggestion' => 'Suggestion',
            'bug_report' => 'Bug Report',
            'complaint'  => 'Complaint',
            default      => ucfirst($this->type),
        };
    }

    public function getTypeBadgeAttribute(): string
    {
        return match($this->type) {
            'feedback'   => 'badge-released',
            'suggestion' => 'badge-processing',
            'bug_report' => 'badge-rejected',
            'complaint'  => 'badge-pending',
            default      => 'badge-pending',
        };
    }
}
