<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'duration',
        'lesson_package_id',
    ];

    // Elke les hoort bij één pakket
    public function lessonPackage()
    {
        return $this->belongsTo(LessonPackage::class);
    }
}
