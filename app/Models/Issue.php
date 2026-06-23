<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Issue extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
    ];

    protected $casts = [
        'due_date'  => 'date',
        'closed_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::saving(function (Issue $issue) {
            if ($issue->isDirty('status')) {
                if ($issue->status === 'closed' && is_null($issue->closed_at)) {
                    $issue->closed_at = now();
                } elseif ($issue->status !== 'closed') {
                    $issue->closed_at = null;
                }
            }
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'issue_tag');
    }

    public function assignees(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'issue_user');
    }
}
