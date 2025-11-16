<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pet extends Model
{
    use HasFactory;

    protected $fillable = ['name','age','gender','description','breed_id','image_url','is_available'];

    public function breed()
    {
        return $this->belongsTo(Breed::class);
    }

    public function adoptions()
    {
        return $this->hasMany(Adoption::class);
    }
}
