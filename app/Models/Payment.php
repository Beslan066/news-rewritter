<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = ['user_id', 'plan_code', 'amount', 'tokens_amount', 'status', 'external_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
