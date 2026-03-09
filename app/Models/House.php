<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class House extends Model
{
    use HasFactory;

    /*Este método indica que:
👉  Una casa pertenece a un usuario
     Es una relación BelongsTo (muchos a uno). */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class); // Laravel entiende automáticamente que: La tabla house tiene una columna user_id. Esa columna apunta a users.id
    }
}
