<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Breed extends Model
{
    use HasFactory;

    protected $fillable = ['name','type','description','average_size'];

    public function pets()
    {
        return $this->hasMany(Pet::class);
    }
}
