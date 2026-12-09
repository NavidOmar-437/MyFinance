<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DebtPayment extends Model
{
    protected $fillable=['user_id','debt_id','amount','payment_date','notes'];
    protected function casts():array{return ['amount'=>'decimal:2','payment_date'=>'date'];}
}
