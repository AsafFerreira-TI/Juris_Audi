<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'nome_advg',
        'oab_advg',
        'email_advg',
        'cpf_advg',
        'telefone_advg',
        'password',
    ];

    public function processos()
    {
        return $this->hasMany(Processo::class, 'id_advg');
    }

    public function clientes()
    {
        return $this->hasMany(Cliente::class, 'id_advg');
    }

    protected $hidden = [

        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
