<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use function Termwind\parse;
use App\Models\Brand; // لانه انا راح اقرأ البيانات من الموديل براند لازم اسوي له تضمين 
use App\Models\Car;
//use Illuminate\Support\Facades\Auth;
use Illuminate\support\Facades\Cookie;


class CarController extends Controller
{
    //
   //هذه البيانات الحين ستاتيك 
    // عشان  نصيير نقراها من الداتا بيس نمسحها كلعا 

      public function Index() { // عشان نشغل الداله نسوي لها rout

        // $y=Auth::user()->name;
        //dd($y);
        //القيمه 60>> صالح لتخزين لمدة 60 دقيقه 
         Cookie::queue('user_name', 'shoug', 60); // Set a cookie named 'user_name' with the value 'saad' that expires in 60 minutes
         Cookie::queue('Laravel', 'shoug', 60);
         
         session(["x"=>"Welcome To Our Website"]);  // set || store 
         
         session(["shoug"=>"hello"]);  // set || store

         

       $carCategories = Brand::all(); // نقراها من الداتا بيس
        return view('landpage',compact('carCategories'));  //1 حددنا هنا انه الصفحة الرئسيه الي راح يتعرف عليها الـ rout من خلال index 
         // compact  >> طريقة مختصرة لإرسال البيانات للـ view >> في الصفحة الرئسيه نسوي foreach
        }
      // تعريف فئات السيارات داخل مصفوفة اسمها carCategories ثم قرائتها داخل الصفحة الرئسيه landpage
     /*    //هذه البيانات الحين ستاتيك 
     عشان  نصيير نقراها من الداتا بيس نمسحها كلها 
     1-تضمين موديل براند .  
     2-بس اكتب  $carCategories = Brand::all();//
      {
        $carCategories = [
        [
            'name' => 'سيدان (Sedan)',
            'description' => 'سيارات عائلية مريحة ومناسبة للمدينة.',
            'icon' => 'bi-car-front',
            'type'=>'sydan'
        ],
        [
            'name' => 'دفع رباعي (SUV)',
            'description' => 'سيارات قوية مخصصة للطرق الوعرة والمساحات الواسعة.',
            'icon' => 'bi-truck',
            'type'=>'SUV'   
        ],
        [
            'name' => 'رياضية (Sports)',
            'description' => 'سيارات ذات أداء عالٍ وتصميم انسيابي جذاب.',
            'icon' => 'bi-speedometer',
            'type'=>'sport'
            
        ]
    ];
    */
      


public function Update(Request $request)
{
    
}


//صفحة الـ car
// لا ننسى نسوي لها rout عشان تتشغل
// اعطيناها باراميتر واحد  
public function List_Car($type)
{ 

      $cars =Car::all();
      $s=collect($cars)->where('type',$type)->all();
      return view('car',compact('s'));
}
      
    /* هذه البيانات كلها ستاتسك رح احليها تقرأ من الداتا بيس 
      $cars = [
        [
            'brand' => 'تويوتا',
            'model' => 'كامري 2024',
            'type'  => 'sydan', //فلتره
            'image' => 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?q=80&w=400',
            'price' => 120,000
        ],
           [
            'brand' => 'هيونداي',
            'model' => ' 2024 النترا',
            'type'  => 'sydan',
            'image' => 'https://images.unsplash.com/photo-1621007947382-bb3c3994e3fb?q=80&w=400',
            'price' => 120,000
        ],
        [
            'brand' => 'هيونداي',
            'model' => 'توسان 2024',
            'type'  => 'SUV',
            'image' => 'https://images.unsplash.com/photo-1700148157520-221689252989?q=80&w=400',
            'price' => 115,000
        ],

        [
            'brand' => 'كيا',
            'model' => 'سبورتاج 2024',
            'type'  => 'SUV',
            'image' => 'https://images.unsplash.com/photo-1700148157520-221689252989?q=80&w=400',
            'price' => 115,000
        ],
        [
            'brand' => 'مرسيدس',
            'model' => 'S-Class',
            'type'  => 'sport',
            'image' => 'https://images.unsplash.com/photo-1618843479313-40f8afb4b4d8?q=80&w=400',
            'price' => 550,000
        ]
];
     // $price=0;
     // foreach ($cars as $car){
      //  $price+=$car['price'];
     // }
     // dd($price);
  
       // dd(collect($cars)->sum('price')) ; 
      $s=collect($cars)->where('type',$type)->all();  // collect>> داله الفلتره وتحول المصفوفه الى كائنات,
       // $s >> اسم متغير 
       // collect >> تحويل المصفوفه الى collect
       // $cars >> اسم المصفوفه الي فوق
       // روح جيب المصفوفه وحولها الى collect بس بشرط where = عندما 
       // where عندما = شرط >>       
       // عندما (type هذا ) > (  $type يطابق هذا المرسل)
       //
       //
   
    */
     
}


