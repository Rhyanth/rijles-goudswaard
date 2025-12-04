<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
class User extends Authenticatable
{
    use HasFactory, Notifiable;
    use HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // toegevoegd zodat je role kunt instellen
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Controleer of de gebruiker admin is.
     *
     * @return bool
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    /**
     * Een user kan meerdere pakketten kopen via de many-to-many relatie
     *
     * Deze relatie koppelt users aan packages via de package_user pivot tabel.
     * We slaan ook de aankoopdatum op in de pivot tabel via purchased_at.
     */
    public function packages()
    {
        return $this->belongsToMany(Package::class)
            ->withPivot('purchased_at')
            ->withTimestamps();
    }
}
