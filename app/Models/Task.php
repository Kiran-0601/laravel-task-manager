<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Task extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'status_id',
        'priority_id',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    /**
     * Get the status of the task
     */
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    /**
     * Get the priority of the task
     */
    public function priority()
    {
        return $this->belongsTo(Priority::class);
    }

    /**
     * Valid status transitions (by name)
     */
    public static function getValidTransitions(): array
    {
        return [
            'todo' => ['in_progress'],
            'in_progress' => ['done'],
            'done' => [],
        ];
    }

    /**
     * Check if status transition is valid
     */
    public function canTransitionTo(string $newStatusName): bool
    {
        $validTransitions = self::getValidTransitions();
        $currentStatusName = $this->status->name;
        
        if (!isset($validTransitions[$currentStatusName])) {
            return false;
        }

        return in_array($newStatusName, $validTransitions[$currentStatusName]) || $currentStatusName === $newStatusName;
    }
}

