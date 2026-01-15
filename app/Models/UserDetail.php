<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    //
    use HasFactory;

    protected $fillable = [
        'user_id',
        'address',
        'cep',
        'city',
        'phone',
        'salary',
        'admission_date',
    ];

    public function user ()
    {
        // o detalhe pertence a 1 usuário
        return $this->belongsTo(User::class);
    }
}
