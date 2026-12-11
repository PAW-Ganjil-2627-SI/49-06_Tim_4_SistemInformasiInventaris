<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
<<<<<<< HEAD
<<<<<<< HEAD
=======
use Database\Factories\UserFactory;
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
=======
use Database\Factories\UserFactory;
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
<<<<<<< HEAD
<<<<<<< HEAD
    /** @use HasFactory<\Database\Factories\UserFactory> */
=======
    /** @use HasFactory<UserFactory> */
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
=======
    /** @use HasFactory<UserFactory> */
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
<<<<<<< HEAD
<<<<<<< HEAD
        'role',
=======
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
=======
>>>>>>> f4a4ab2 (Update tampilan dashboard, rak, auth, dan background gudang)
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
}
