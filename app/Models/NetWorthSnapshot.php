<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NetWorthSnapshot extends Model
{
    protected $fillable=['user_id','total_assets','total_liabilities','net_worth','snapshot_date'];
    protected function casts():array{return ['total_assets'=>'decimal:2','total_liabilities'=>'decimal:2','net_worth'=>'decimal:2','snapshot_date'=>'date'];}
}
