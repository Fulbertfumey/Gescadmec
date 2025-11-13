<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Besoin extends Model {
    protected $fillable = ['etudiant_id','titre','description'];
    public function etudiant(){ return $this->belongsTo(Etudiant::class); }
}
