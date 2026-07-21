<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PunishmentRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'punishment_type_id',
        'created_by_user_id',
        'points',
        'description',
        'recorded_on',
    ];

    protected function casts(): array
    {
        return [
            'recorded_on' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function punishmentType(): BelongsTo
    {
        return $this->belongsTo(PunishmentType::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
