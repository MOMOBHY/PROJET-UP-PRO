<?php

namespace App\Models;

use App\Enums\Appreciation;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reponse extends Model
{
    protected $table = 'reponses';

    public $timestamps = false;

    protected $fillable = ['evaluation_id', 'question_id', 'note'];

    protected $casts = ['note' => Appreciation::class];

    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(Evaluation::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
