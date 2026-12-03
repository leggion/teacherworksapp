<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = ['title', 'group_id', 'assignment_text', 'assignment_file', 'assignment_file_name', 'opened_at', 'closed_at'];

    protected function casts(): array
    {
        return ['opened_at' => 'datetime', 'closed_at' => 'datetime'];
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /** Идёт ли сейчас отметка (QR показан). */
    public function isOpen(): bool
    {
        return $this->opened_at !== null && $this->closed_at === null;
    }

    public function status(): string
    {
        return match (true) {
            $this->isOpen() => 'идёт отметка',
            $this->closed_at !== null => 'отметка закрыта',
            default => 'не начата',
        };
    }
}
