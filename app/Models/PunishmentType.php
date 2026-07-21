<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PunishmentType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'points',
        'description',
    ];

    public function punishmentRecords(): HasMany
    {
        return $this->hasMany(PunishmentRecord::class);
    }
}
