<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticable
{
    //
    use HasFactory;
    use Notifiable;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'email_verified_at',
        'confirmation_token',
        'role',
        'department_id',
        'permissions',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'permissions' => 'array',
    ];

    public function detail ()
    {
        // o usuário so pode ter 1 detalhe
        return $this->hasOne(UserDetail::class);
    }

    public function department ()
    {
        // muitos usuários pertencem a 1 departamento
        return $this->belongsTo(Department::class);
    }

}
