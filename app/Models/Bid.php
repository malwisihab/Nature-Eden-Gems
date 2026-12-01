<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bid extends Model
{
     use HasFactory;

    protected $fillable = ['gem_id', 'user_id', 'bid_amount'];

    public function gem()
    {
        return $this->belongsTo(Gem::class);
    }//
     public function user()
    {
        return $this->belongsTo(User::class);
    }//
     public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->bid_amount, 0, ',', '.');
    }//
}
