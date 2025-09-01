<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profil extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'prenom',
        'nom',
        'email',
        'departement',
        'poste',
        'a_propos',
    ];

    // Relation avec User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

