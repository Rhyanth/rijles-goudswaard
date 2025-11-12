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
        'level',
    ];

    /**
     * Relatie: één pakket heeft veel lessen
     */
    public function lessons()
    {
        return $this->hasMany(Lesson::class);
    }

    /**
     * Optionele helper: geeft het aantal lessen in dit pakket
     */
    public function getLessonCountAttribute()
    {
        return $this->lessons()->count();
    }

    /**
     * Optionele helper: formateer de prijs netjes
     */
    public function getFormattedPriceAttribute()
    {
        return '€' . number_format($this->price, 2);
    }
}
