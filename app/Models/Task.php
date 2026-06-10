<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;


class Task extends Model
{
    use HasFactory, SoftDeletes;


    protected $fillable = [
        'project_id',
        'title',
        'description',
        'priority',
        'status',
        'due_date',
        'estimated_hours',
        'assigned_to',
        'created_by',
    ];

    protected $casts = [
        'due_date'        => 'date',
        'estimated_hours' => 'decimal:2',
    ];



    // ─── Relationships ────────────────────────────────────────────────

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // ─── Scopes ───────────────────────────────────────────────────────

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
                     ->where('status', '!=', 'completed');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->when($priority, fn($q) => $q->where('priority', $priority));
    }

    public function scopeByStatus($query, $status)
    {
        return $query->when($status, fn($q) => $q->where('status', $status));
    }

    public function scopeByAssignee($query, $userId)
    {
        return $query->when($userId, fn($q) => $q->where('assigned_to', $userId));
    }

    public function scopeSearch($query, $search)
    {
        return $query->when($search, fn($q) => $q->where('title', 'like', "%{$search}%")
                                                  ->orWhere('description', 'like', "%{$search}%"));
    }

    public function scopeDueBetween($query, $from, $to)
    {
        return $query
            ->when($from, fn($q) => $q->whereDate('due_date', '>=', $from))
            ->when($to,   fn($q) => $q->whereDate('due_date', '<=', $to));
    }
}
