<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PriceModule extends Model
{
    use HasFactory;

    protected $casts = [
        'options' => 'array',   
        'customer_choice' => 'array',
    ];

    public function inquiryItems() {
    return $this->hasMany(InquiryItem::class);
}
    protected $guarded = [];
}
