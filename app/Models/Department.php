<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    //
    use HasFactory;

    public function users ()
    {
        // um departamento pode ter muitos usuários
        return $this->belongsToMany(User::class);
    }
}
