<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Evaluation extends Model
{
    protected $fillable = ['rup_id', 'cours_id', 'date_ouverture', 'date_fermeture', 'statut'];

    protected $casts = [
        'date_ouverture' => 'datetime',
        'date_fermeture' => 'datetime',
    ];

    public function rup(): BelongsTo
    {
        return $this->belongsTo(Rup::class);
    }

    public function cours(): BelongsTo
    {
        return $this->belongsTo(Cours::class);
    }

    public function questions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'evaluation_question')->orderBy('ordre');
    }

    public function participations(): HasMany
    {
        return $this->hasMany(Participation::class);
    }

    public function reponses(): HasMany
    {
        return $this->hasMany(Reponse::class);
    }

    public function commentaires(): HasMany
    {
        return $this->hasMany(Commentaire::class);
    }

    public function scopeOuvertes($query)
    {
        return $query->where('statut', 'ouverte')
            ->where('date_ouverture', '<=', now())
            ->where('date_fermeture', '>=', now());
    }

    public function estOuverte(): bool
    {
        return $this->statut === 'ouverte'
            && $this->date_ouverture->isPast()
            && $this->date_fermeture->isFuture();
    }
}
