<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasUuids;

    protected $guarded = ['id'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function penduduk(){
        return $this->belongsTo(Penduduk::class);
    }

    public function jenisSurat(){
        return $this->belongsTo(JenisSurat::class);
    }
}
