<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vote extends Model
{
    protected $table='vote';
    protected $fillable=['user_id','candidate_id'];
    public function user():BelongsTo{
        return $this->belongsTo(User::class,'user_id','id');
    }
    public function candidate():BelongsTo{
        return $this->belongsTo(Candidate::class,'candidate_id','id');
    }
}
