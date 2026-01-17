<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasApiTokens,Notifiable;
    protected $table = "admin";
    protected $fillable = ['name','password','n_id'];
    public function cast():array{
         return [
            'password' => 'hashed',
        ];
    }
}
