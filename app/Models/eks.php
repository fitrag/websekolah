<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class eks extends Model
{
     protected $guarded = [''];

     public function eskul()
    {
        return $this->hasMany(Eskul::class, 'eks_id');
    }
}


