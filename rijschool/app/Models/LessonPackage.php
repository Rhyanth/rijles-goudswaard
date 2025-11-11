<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LessonPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'is_popular',
        'level'
    ];

    // Eén pakket heeft veel lessen
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }
}
