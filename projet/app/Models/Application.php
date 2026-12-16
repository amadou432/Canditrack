<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    public const STATUSES = ['a_preparer' => 'A préparer', 'envoyee' => 'Envoyée', 'entretien' => 'Entretien', 'acceptee' => 'Acceptée', 'refusee' => 'Refusée'];

    protected $fillable = ['company','position', 'status', 'applied_at', 'offer_url', 'notes'];

    protected function casts(): array {
        return ['applied_at' => 'date', 'user_id' => 'integer'];
    }

}
