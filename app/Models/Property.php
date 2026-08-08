<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Override;

class Property extends Model
{
    protected $fillable = [
        'user_id',
        'city_id',
        'title',
        'type',
        'bathrooms',
        'bedrooms',
        'floor',
        'area',
        'is_furnished',
        'description',
        'status',
        'price',
        'address',
        'purpose'

    ];
    #[Override]
    protected function casts()
    {
        return [
            'is_furnished' => 'boolean'
        ];
    }



     public function favorite(){
        return $this->hasMany(Favorite::class , 'property_id');
    }

     public function user(){
        return $this->belongsTo(User::class , 'user_id');
    }

     public function city(){
        return $this->belongsTo(City::class , 'city_id');
    }



    public function images(){
        return $this->hasMany(PropertyImage::class);
    }

    public function propertyRequest(){
        return $this->hasMany(PropertyRequest::class , 'property_id');
    }
}
