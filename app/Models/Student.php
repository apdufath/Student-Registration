<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['name', 'address', 'phone', 'email', 'photo'])]
class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory, SoftDeletes;

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function photoUrl(): string
    {
        if ($this->photo) {
            return asset('storage/'.$this->photo);
        }

        return asset('images/default-avatar.svg');
    }
}
