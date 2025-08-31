<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'image',
        'date_of_birth',
        'bio',
    ] ;

    public function user(){
        return $this->belongsTo(User::class);
    }
}
