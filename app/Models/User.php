<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class User extends Model
{
    use HasFactory;
    protected $fillable = ['nombre', 'apellido', 'dni', 'fecha_nacimiento', 'foto_perfil', 'email', 'password', 'career_id', 'tutor_id'];

    // Relación 1: Pertenece a una Carrera
    public function career(): BelongsTo
    {
        return $this->belongsTo(Career::class);
    }

    // Relación 2: Pertenece a un Tutor
    public function tutor(): BelongsTo
    {
        return $this->belongsTo(Tutor::class);
    }
}
