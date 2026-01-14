<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    //
    use HasFactory;
    // Definindo os campos que podem ser preenchidos via atribuição em massa
    protected $fillable = ['name'];

    public function users ()
    {
        // um departamento pode ter muitos usuários
        return $this->belongsToMany(User::class);
    }
}
