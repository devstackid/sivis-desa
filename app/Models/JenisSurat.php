<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class JenisSurat extends Model
{
    use HasUuids;

    protected $guarded = ['id'];

    public function surats(){
        return $this->hasMany(Surat::class);
    }
}
