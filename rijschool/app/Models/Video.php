<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'url',
        'route_id',
        'order',
    ];

    protected $casts = [
        'order' => 'integer',
    ];

    public function route()
    {
        return $this->belongsTo(Route::class);
    }
}