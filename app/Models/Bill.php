<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bill extends Model
{
    use SoftDeletes;
    protected $fillable=['user_id','name','amount','due_date','status','category','reminder_enabled'];
    protected function casts():array{return ['amount'=>'decimal:2','due_date'=>'date','reminder_enabled'=>'boolean'];}
    public function user():BelongsTo{return $this->belongsTo(User::class);}
}
