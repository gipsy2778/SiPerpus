<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Karena Primary Key kita bukan 'id', tapi 'npm' [cite: 8]
    protected $primaryKey = 'npm';

    // Karena NPM bukan auto-incrementing integer (kita input manual/faker) [cite: 9]
    public $incrementing = false;

    protected $fillable = [
        'npm',
        'username',
        'first_name',
        'last_name',
        'email',
        'password',
    ];
}