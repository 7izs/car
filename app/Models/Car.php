<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
     protected $fillable = [

      // 'model_name', 'year', 'color', 'price', 'mileage'
      'model_name', 'year', 'color', 'price', 'mileage','image','brand_id'
];
/*
//نعرف العلاقه 
       public function brand()
       {
          return $this->belongsTo(brand::class);
          //belongsTo يعني السياره الواحده ترتبط بفئه واحدة 
          //hasMany علاقه متعدد بواحد 

       }
     */
     
}
