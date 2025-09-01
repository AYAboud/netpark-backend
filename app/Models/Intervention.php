<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intervention extends Model
{
    protected $table = 'intervention';
    protected $primaryKey = 'id_intervention';
    public $timestamps = false;

    protected $fillable = [
        'id_equipement',
        'id_utilisateur',
        'type_intervention',
        'date_intervention',
        'description',
        'resultat',
        'rapporte_intervention_path'
    ];

    // Relations
    public function equipement() {
        return $this->belongsTo(Equipement::class, 'id_equipement');
    }

    public function user() {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur');
    }
}
