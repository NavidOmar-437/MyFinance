<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Debt extends Model
{
    use SoftDeletes;
    protected $fillable=['user_id','name','principal_amount','remaining_amount','interest_rate','minimum_payment','due_date','is_paid'];
    protected function casts():array{return ['principal_amount'=>'decimal:2','remaining_amount'=>'decimal:2','interest_rate'=>'decimal:3','minimum_payment'=>'decimal:2','due_date'=>'date','is_paid'=>'boolean'];}
    public function user():BelongsTo{return $this->belongsTo(User::class);}
    public function payments():HasMany{return $this->hasMany(DebtPayment::class);}
}
