<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipement extends Model
{
    protected $primaryKey = 'id_equipement';

    protected $table = 'equipement'; // table name
    public $timestamps = false; // if your table doesn’t have created_at/updated_at
    protected $fillable = [
        'mac',
        'serialNumber',
        'ip',
        'status',
        'type',
        'version',
        'poo',
        'localisation',
        'marque',
        'nom',
        'dateLivraison',
        'societe',
    ];
}
