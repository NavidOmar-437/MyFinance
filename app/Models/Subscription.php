<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use SoftDeletes;
    protected $fillable=['user_id','name','amount','period','next_due_date','category','is_active','reminder_enabled'];
    protected function casts():array{return ['amount'=>'decimal:2','next_due_date'=>'date','is_active'=>'boolean','reminder_enabled'=>'boolean'];}
    public function user():BelongsTo{return $this->belongsTo(User::class);}
}
