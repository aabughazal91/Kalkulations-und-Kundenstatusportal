<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    use HasFactory;

    protected $guarded = [];
    public function items()
    {
        return $this->hasMany(InquiryItem::class);
    }

    // Indirect relationship to fetch selected models immediately
    public function modules()
    {
        return $this->belongsToMany(PriceModule::class, 'inquiry_items');
    }

    public function clickUpMapping()
    {
        return $this->hasOne(ClickUpMapping::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
