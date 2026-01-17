<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lagna extends Model
{
    protected $table = "lagna";
    protected $fillable = ["name"];

    public function user():HasMany{
        return $this->hasMany(User::class,"lagna_id","id");
    }
}
