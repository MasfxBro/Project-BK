<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'classroom_id',
        'name',
    ];

    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classroom::class);
    }

    public function rewardRecords(): HasMany
    {
        return $this->hasMany(RewardRecord::class);
    }

    public function punishmentRecords(): HasMany
    {
        return $this->hasMany(PunishmentRecord::class);
    }

    public function totalReward(): int
    {
        return (int) $this->rewardRecords()->sum('points');
    }

    public function totalPunishment(): int
    {
        return (int) $this->punishmentRecords()->sum('points');
    }

    public function totalFinal(): int
    {
        return $this->totalReward() + $this->totalPunishment();
    }
}
