<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable(['name', 'login', 'password', 'initial_password', 'role', 'group_id'])]
#[Hidden(['password', 'initial_password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function isTeacher(): bool
    {
        return $this->role === 'teacher';
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }

    /** Логин из ФИО латиницей: «Иванов Иван» -> ivanov.i (с номером, если занят). */
    public static function makeLogin(string $fullName): string
    {
        $map = ['а'=>'a','б'=>'b','в'=>'v','г'=>'g','д'=>'d','е'=>'e','ё'=>'e','ж'=>'zh','з'=>'z','и'=>'i','й'=>'i','к'=>'k',
            'л'=>'l','м'=>'m','н'=>'n','о'=>'o','п'=>'p','р'=>'r','с'=>'s','т'=>'t','у'=>'u','ф'=>'f','х'=>'h','ц'=>'ts',
            'ч'=>'ch','ш'=>'sh','щ'=>'sch','ъ'=>'','ы'=>'y','ь'=>'','э'=>'e','ю'=>'yu','я'=>'ya',
            'ә'=>'a','ғ'=>'g','қ'=>'k','ң'=>'n','ө'=>'o','ұ'=>'u','ү'=>'u','һ'=>'h','і'=>'i'];
        $parts = preg_split('/\s+/u', trim(mb_strtolower($fullName))) ?: [];
        $tr = fn ($w) => preg_replace('/[^a-z0-9]/', '', strtr($w, $map));
        $base = $tr($parts[0] ?? '') ?: 'student';
        if (isset($parts[1]) && ($first = $tr($parts[1])) !== '') {
            $base .= '.'.$first[0];
        }
        $login = $base;
        for ($i = 2; static::where('login', $login)->exists(); $i++) {
            $login = $base.$i;
        }

        return $login;
    }

    /** Простой пароль для раздачи студентам: 6 цифр. */
    public static function makePassword(): string
    {
        return (string) random_int(100000, 999999);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class, 'teacher_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function screenKey(): string
    {
        if (! $this->screen_key) {
            $this->forceFill(['screen_key' => Str::random(24)])->save();
        }

        return $this->screen_key;
    }
}
