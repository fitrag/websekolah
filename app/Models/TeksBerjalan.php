<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeksBerjalan extends Model
{
    protected $table = 'teks_berjalans';

    protected $guarded = [];

    public function scopePublished($query)
    {
        return $query->where('status', 'publish');
    }
}
