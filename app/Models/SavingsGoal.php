<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SavingsGoal extends Model
{
    use SoftDeletes;

    protected $fillable = ['user_id', 'name', 'category', 'target_amount', 'current_amount', 'deadline', 'image', 'color', 'is_completed'];

    protected function casts(): array
    {
        return ['target_amount' => 'decimal:2', 'current_amount' => 'decimal:2', 'deadline' => 'date', 'is_completed' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function contributions(): HasMany
    {
        return $this->hasMany(SavingsContribution::class);
    }
}
