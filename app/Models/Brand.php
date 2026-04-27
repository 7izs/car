<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


//1- Eloquent => تحديد الحقول داخل الموديل ولن تستطيع استخدام الحقل الا اذا كان معرففي الموديل 
//2- object db 
class Brand extends Model
{
       // مصرح له بالوصول من مكان ثاني لكن داخل الحزمه 
       protected $fillable = ['name', 'type', 'description', 'icons'];
/* دام انه راح نستخدم الكائن دي بي ما يحتاج نعرف العلاقه
       //نعرف العلاقه 
       public function cars()
       {
          return $this->hasMany(car::class);
          //belongsTo يعني السياره الواحده ترتبط بفئه واحدة 
          //hasMany علاقه متعدد بواحد 
       }
          */

}
