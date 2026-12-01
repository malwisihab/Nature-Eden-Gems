<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Category extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'slug', 'origin'];

    public function gems()
    {
        return $this->hasMany(Gem::class);
    }//
}
