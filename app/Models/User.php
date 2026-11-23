<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'default_password',
        'role',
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
     * The attributes that should be cast.
     *
     * UPDATED: dipakai format $casts (property) bukan casts() (method),
     * karena format method baru dikenali Laravel 10.17+. Kalau versi
     * project ini lebih lama dari itu, method casts() diam-diam tidak
     * pernah terpanggil sama sekali — akibatnya cast 'hashed' tidak
     * pernah aktif dan password tersimpan mentah walau sudah lewat
     * Eloquent. Format $casts di bawah ini dikenali semua versi Laravel.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];
}