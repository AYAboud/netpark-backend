<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Utilisateur extends Model
{
    protected $table = 'utilisateur';
    protected $primaryKey = 'id_utilisateur';
    public $timestamps = false;

    protected $fillable = [
    'nom',
    'email',
    'passworde', // instead of passworde
    'roles',
    'tele'
];

protected $hidden = [
    'passworde'
];

}