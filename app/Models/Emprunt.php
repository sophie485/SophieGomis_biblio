<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    protected $fillable = [
        'livre_id',
        'date_emprunt',
        'date_retour_prevue',
        'retourne'
    ];

    public function livre()
    {
        return $this->belongsTo(Livre::class);
    }
}