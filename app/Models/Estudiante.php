<?php

namespace App\Models;

class Estudiante extends User
{
    protected $table = 'users';

    protected $fillable = ['nombre', 'apellido', 'dni', 'fecha_nacimiento', 'foto_perfil', 'email', 'password', 'career_id', 'tutor_id'];
}
