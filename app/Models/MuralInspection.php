<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MuralInspection extends Model
{
    use HasFactory;

    protected $fillable = [
        'mural_code',
        'mural_name',
        'site_type',
        'inspection_date',
        'condition',
        'affected_area_percent',
        'inspection_notes',
        'follow_up_priority',
    ];

    protected $casts = [
        'inspection_date' => 'date',
        'affected_area_percent' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}