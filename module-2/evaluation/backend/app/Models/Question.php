<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = ['libelle', 'ordre', 'actif'];

    protected $casts = ['actif' => 'boolean'];

    public function evaluations(): BelongsToMany
    {
        return $this->belongsToMany(Evaluation::class, 'evaluation_question');
    }

    public function reponses(): HasMany
    {
        return $this->hasMany(Reponse::class);
    }

    public function scopeActives($query)
    {
        return $query->where('actif', true)->orderBy('ordre');
    }
}
