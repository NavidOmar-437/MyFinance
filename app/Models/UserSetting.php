<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserSetting extends Model
{
    protected $fillable = ['user_id', 'notifications_enabled', 'budget_warnings', 'saving_reminders', 'bill_reminders', 'streak_reminders', 'minimum_saving_streak', 'leaderboard_opt_in', 'theme'];

    protected function casts(): array
    {
        return [
            'notifications_enabled' => 'boolean',
            'budget_warnings' => 'boolean',
            'saving_reminders' => 'boolean',
            'bill_reminders' => 'boolean',
            'streak_reminders' => 'boolean',
            'minimum_saving_streak' => 'decimal:2',
            'leaderboard_opt_in' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
