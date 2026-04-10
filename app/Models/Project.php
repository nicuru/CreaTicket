<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model {
    protected $fillable = ['client_id', 'titre', 'heures_contrat', 'taux_horaire', 'date_debut', 'date_fin'];

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function tickets() {
        return $this->hasMany(Ticket::class);
    }

    public function collaborateurs() {
        return $this->belongsToMany(User::class);
    }

    public function heuresConsommees() {
        return $this->tickets()
            ->where('type', 'inclus')
            ->with('timeEntries')
            ->get()
            ->sum(fn($t) => $t->timeEntries->sum('duree'));
    }

    public function heuresHorsForfait() {
        return $this->tickets()
            ->where('type', 'facturable')
            ->with('timeEntries')
            ->get()
            ->sum(fn($t) => $t->timeEntries->sum('duree'));
    }
}