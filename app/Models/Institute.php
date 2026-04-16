<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Institute extends Model
{
    protected $fillable = [
        'name',
        'domain',
        'email',
        'phone',
        'is_active',
    ];

    public function users() { return $this->hasMany(User::class); }
    public function courseCategories() { return $this->hasMany(CourseCategory::class); }
    public function subjects() { return $this->hasMany(Subject::class); }
    public function batchTypes() { return $this->hasMany(BatchType::class); }
    
    public function taxSlabs() { return $this->hasMany(TaxSlab::class); }
    public function discountCategories() { return $this->hasMany(DiscountCategory::class); }
    public function feeHeads() { return $this->hasMany(FeeHead::class); }
}
