<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'ticket_code',
        'user_id',
        'category_id',
        'reported_name',
        'account_type',
        'provider_name',
        'account_number',
        'loss_amount',
        'incident_date',
        'chronology',
        'evidence_file',
        'status',
        'admin_note',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'incident_date' => 'date',
        'verified_at' => 'datetime',
        'loss_amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
