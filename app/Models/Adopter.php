<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adopter extends Model
{
    use HasFactory;

    protected $fillable = ['name','email','phone','address'];

    public function adoptions()
    {
        return $this->hasMany(Adoption::class);
    }
}
