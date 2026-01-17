<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidate extends Model
{
    protected $table = "candidate";
    protected $fillable = ["u_id","logo_path","votes_count"];
    public function user(): BelongsTo{
        return $this->belongsTo(User::class,'u_id','id');
    }
}
