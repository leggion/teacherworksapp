<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{
    protected $fillable = ['name'];

    public function students(): HasMany
    {
        return $this->hasMany(User::class)->where('role', 'student')->orderBy('name');
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }
}
