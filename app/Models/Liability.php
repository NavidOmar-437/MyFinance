<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Liability extends Model
{
    use SoftDeletes;
    protected $fillable=['user_id','name','type','value','valued_at'];
    protected function casts():array{return ['value'=>'decimal:2','valued_at'=>'date'];}
    public function user():BelongsTo{return $this->belongsTo(User::class);}
}
