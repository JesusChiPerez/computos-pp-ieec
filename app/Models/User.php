<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Relaciones inversas opcionales para auditoría
    public function gruposTrabajoComoConsejeria() {
        return $this->hasMany(GrupoTrabajo::class, 'consejeria_user_id');
    }

    public function gruposTrabajoComoCaptura() {
        return $this->hasMany(GrupoTrabajo::class, 'auxiliar_captura_user_id');
    }

    public function auditLogs() {
        return $this->hasMany(AuditLog::class);
    }
}