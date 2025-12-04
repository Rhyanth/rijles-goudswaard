<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
    ];

    /**
     * Een pakket heeft meerdere routes (many-to-many)
     */
    public function routes()
    {
        return $this->belongsToMany(Route::class);
    }

    /**
     * Helper: formatteer de prijs netjes
     */
    public function getFormattedPriceAttribute()
    {
        return '€' . number_format($this->price, 2, ',', '.');
    }
    /**
     * Een pakket kan door meerdere users gekocht worden (many-to-many)
     */
    public function users()
    {
        return $this->belongsToMany(User::class)
            ->withTimestamps()
            ->withPivot('purchased_at');
    }
}
