<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DiscountCategory extends Model
{
    //
    protected $fillable = ['institute_id', 'name', 'description', 'amount', 'percentage', 'is_active'];

    protected function casts(): array {
        return ['is_active' => 'boolean'];
    }

    public function institute() {
        return $this->belongsTo(\App\Models\Institute::class);
    }
}
