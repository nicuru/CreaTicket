<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model {
    protected $fillable = ['project_id', 'user_id', 'titre', 'description', 'statut', 'priorite', 'type', 'temps_estime'];

    public function project() {
        return $this->belongsTo(Project::class);
    }

    public function creator() {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function timeEntries() {
        return $this->hasMany(TimeEntry::class);
    }

    public function tempsConsomme() {
        return $this->timeEntries->sum('duree');
    }
}