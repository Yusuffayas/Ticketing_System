<?php

namespace App\Modules\SLA\Models;

use Illuminate\Database\Eloquent\Model;

class SLAPolicy extends Model
{
    protected $table = 'sla_policies';

    protected $fillable = [
        'name', 'priority', 'response_time_minutes', 'resolution_time_minutes',
        'business_hours_only', 'escalation_rules', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'business_hours_only' => 'boolean',
            'escalation_rules'    => 'array',
            'is_active'           => 'boolean',
        ];
    }

    public function scopeForPriority($query, string $priority)
    {
        return $query->where('priority', $priority)->where('is_active', true);
    }
}
