<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    // Optioneel: als je fillable kolommen wilt instellen
    protected $fillable = [
        'name',
        'city',
        'description',
        'difficulty',
    ];
    /**
     * Een route kan in meerdere pakketten zitten (many-to-many)
     */
    public function packages()
    {
        return $this->belongsToMany(Package::class);
    }
}
