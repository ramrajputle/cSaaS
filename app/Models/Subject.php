<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    //
    protected $fillable = ['institute_id', 'name', 'code', 'is_active'];

    protected function casts(): array {
        return ['is_active' => 'boolean'];
    }

    public function institute() {
        return $this->belongsTo(\App\Models\Institute::class);
    }
}
