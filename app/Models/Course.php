<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'code',
        'name',
        'is_closed',
    ];

    protected $casts = [
        'is_closed' => 'boolean',
    ];

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'course', 'code');
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }
}
