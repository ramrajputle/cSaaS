<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseCategory extends Model
{
    //
    protected $fillable = ['institute_id', 'name', 'description', 'is_active'];

    protected function casts(): array {
        return ['is_active' => 'boolean'];
    }

    public function institute() {
        return $this->belongsTo(\App\Models\Institute::class);
    }
}
