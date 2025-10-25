<?php

namespace App\Models;

use App\Models\Scopes\UserTaskScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Task extends Model
{
    /** @use HasFactory<\Database\Factories\TaskFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'assignee_id',
        'status',
        'due_date',
    ];

    protected static function booted()
    {
        static::addGlobalScope(new UserTaskScope());
    }


    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }


    // Tasks this task depends on
    public function dependencies(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'task_id', 'depends_on_task_id')
            ->withTimestamps();
    }


    // Tasks that depend on this task
    public function dependents(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'task_dependencies', 'depends_on_task_id', 'task_id')
            ->withTimestamps();
    }
}
