<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class House extends Model
{
    use HasFactory;

    /*
     Relacion N:1 (muchos a uno):
     - Cada casa pertenece a un solo usuario.
     - La columna houses.user_id apunta a users.id.
    */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
