<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'name',
        'area',
        'genre',
        'description',
        'address',
        'phone',
        'image',
    ];
    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }



    public function scopeCategorySearch($query,  $area = null, $genre = null)
    {
        if (!empty($area)) {
            $query->where('area', 'like', '%' . $area . '%');
        }

        if (!empty($genre)) {
            $query->where('genre', 'like', '%' . $genre . '%');
        }

        return $query;
    }

    public function scopeKeywordSearch($query, $keyword = null)
    {
        if (!empty($keyword)) {
            $query->where('name', 'like', '%' . $keyword . '%');
        }

        return $query;
    }
}
