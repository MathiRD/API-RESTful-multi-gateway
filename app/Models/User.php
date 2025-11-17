<?php

namespace App\Models;

use App\Enums\RegraUsuarioEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'nome',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function ehRole(RegraUsuarioEnum|string $role): bool
    {
        $valor = $role instanceof RegraUsuarioEnum ? $role->value : $role;

        return $this->role === $valor;
    }
}