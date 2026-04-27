<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;   
use App\Models\Car;
use Illuminate\Support\Facades\DB; // قوي في استخدام العلاقات  
use App\Actions\Fortify\CreateNewUser ; //نسوي لها استدعاء عشان عند اضافه موظف ينضاف في الداتا بيس
use Illuminate\support\Facades\Cookie;  // يتخزن في ذاكره المستخدم 


class DashboardController extends Controller
{


public function get_brand()
    {
        
         Cookie::queue('brand', 'yaris', 60);
         $x=session("x");
         

           $brands = Brand::all();//  استرجاع أو قراءه جميع الفئات من قاعدة البيانات     
           return view('dashboard.brand',compact('brands'));
        
    }


   
public function get_cars()
{
    // لانه استخدمنا الكائن DBوهو قوي في استخدام العلاقات 
    $cars=Db::table('cars') // اسم الجدول 
    ->join('brands','cars.brand_id','=','brands.id') //  اربطه بهذا البراند بشرط ، حيث ان الكارز دود براند اي دي يساوي البراند دوت اي دي  
    ->select('cars.*','brands.name')  // نحدد الحقول 
    ->get();

 
    
    $brands =DB::table('brands')->get(); // استرجاع جميع الفئات من قاعدة البيانات
    return view('dashboard.cars', compact('cars', 'brands'));

/*
 $cars = Car::with('brand')->get();
   // قراءه الفئات
 $brands = Brand::all();
    return view('dashboard.cars', compact('cars' , 'brands'));
}
*/
}

    public function Save_Brand(Request $request)
    {

     $rule=[
        'name' => 'required',
        'type' => 'required',
        'description' => 'required',
        'icons' => 'nullable',
       ];


       $message=[
            'name.required'=>'يرجى ادخال اسم العلامة التجارية',
            'type.required'=>'يرجى ادخال نوع العلامة التجارية',
            'description.required'=>'يرجى ادخال وصف العلامة التجارية',
            'icons.nullable'=>'يرجى ادخال ايقونة العلامة التجارية',


       ];

        $request->validate($rule,$message);


       
       Brand::create([   // اضافة سجل الجدول
        'name' => $request->name,
        'type' => $request->type,
        'description' => $request->description,
        'icons' => $request->icons,
       
       ]);

       

        // في المتصفح لما يسوي خفظ لبيانات فئه السياره يوده صفحه بيضاء فـ رراح نسوي ريتيرن باك
        // return back()-with('succes' , '  تم حفظ البيانات بنجاح ' );
         return back();
        
         

    }

//بعد ما سوينا استدعاء عشان عند اضافه موظف ينضاف في الداتا بيس
    public function Store_employee(Request $request,CreateNewUser $createNewUser)
    {
       $createNewUser->create($request->all());
       return back();
    }
       

    public function Save_Car(Request $request)
    {
       
        $rule=[
            'brand_id' => 'required',
           // 'brand_id' => 'required|exists:brands,id',
            'model_name' => 'required',
            'year' => 'required',
            'color' => 'required',
            'price' => 'required',
            'mileage' => 'required',
           // 'image' =>'required' ,
          
        ];

        $message=[
            'model_name.required'=>'يرجى ادخال اسم الموديل',
            'year.required'=>'يرجى ادخال سنة الصنع',
            'color.required'=>'يرجى ادخال لون السيارة',
            'price.required'=>'يرجى ادخال سعر السيارة',
            'mileage.required'=>'يرجى ادخال عدد الكيلومترات المقطوعة',
          
        ];

        // step 1: 
        //نعرف $image_Name متغير ،  ونخليه null
        $image_Name=null;
         //   الي كل البيانات ترسل فيه request اذا كان 
         //  hasFile يعني لديه مرفق اسمه 
         //  image اسمه 
        if($request->hasFile('image'))
            {
                // نعرف متغير اسمه $image
                // = $request->file('image')
                $image=$request->file('image');
                //  $image_Name = 
                //= time().'_'.    << اسم عشوائي يدمجه مع اسم الملف عشان يخزه في المرفقات ، وعشان نضمن انها ما تتكر في الداتا بيس
               // uniqid().'_' << يدمج معه اسم عشوائي ثاني عشان نضمن انه ما يتكرر في الداتا بيس 
               // >getClientOriginalName() << عشان يجيب لسم الملف 
                $image_Name=time().'_'. uniqid().'_'.$image->getClientOriginalName();
                
               // move << يعني روح انقله 
               // public_path  ينقله هنا  << وهذا يعني ال strog
               // ينقله داخل مجلد اسمه images
               //$image_Name وخزن مع الـ 
                $image->move(public_path('images'),$image_Name);

               
            }

        $request->validate($rule, $message);
        // Save the car data to the database
            Car::create([
                  'brand_id'=>$request->brand_id,
                   'model_name' => $request->model_name,
                  'year' => $request->year,
                  'color' => $request->color,
                  'price' => $request->price,
                  'mileage' => $request->mileage,
                  'image' => $image_Name, //
                  // 'type' => 'required',      نحذفه بعد ما سوينا فورنق كي 
                   //'type'=> $request -> type ,
                 // 'image' => $request->image,
                //'brand_id'=> $request->brand_id ,

            ]);

            return back();
            }

    
    // الحذف
// داله الحذف اعطيناها براميتير id
// id >>
 public function Delete_brand($id)
    {
        // اول شيء تبحث عن رقم التسلسل 
        $brand = Brand::find($id);  // البحث عن الفئة بالمعرف
        $brand->delete();  // بعدين نقوله حذف
        return back();
        
    }

      public function Delete_Car($id)
      {
        $car = Car::find($id);  // البحث عن السيارة بالمعرف
        $car->delete();
        return back();
      }

//   التعديل

public function Edit_Brand($id)
      {
        $brand = Brand::find($id); // serch for the brand by id
        return view('dashboard.edit_brands', compact('brand'));
      }

/*
      public function Update_brands(Request $request, $id)
      {
        $brand = Brand::find($id);
        $brand->update($request ->all());
        return redirect()->route('dashboard.brand');
      }

*/

      public function Edit_Cars($id)
      {
        $car=Car::find($id);
        return view('dashboard.edit_cars',compact('car'));
      }


      public function Update_Car(Request $request, $id)
      {/*
             $Car = Car::find($id);
        $Car->update($request ->all());
        return redirect()->route('dashboard.brand');
      }*/

     
     // سوينا هذا لانه لما نسوي تعديل على الصوره بعدين تحديث  ما يظهر بعد التحديث
        $image_Name=null;

        if($request->hasFile('image'))
            {
                $image=$request->file('image');
                $image_Name=time().'_'. uniqid().'_'.$image->getClientOriginalName();
                 
                $image->move(public_path('images'),$image_Name);

               
            }


        $car = Car::find($id);
        $car->update([
            'model_name' => $request->model_name,
            'year' => $request->year,
            'color' => $request->color,
            'price' => $request->price,
            'mileage' => $request->mileage,
            'image' => $image_Name,
            'type' => $request->type,
        ]);
        return redirect()->route('dashboard.cars');
      }

      public function Update_brands(Request $request, $id)
      {
        $brand = Brand::find($id);
        $brand->update([
            'name' => $request->name,
            'type' => $request->type,
            'description' => $request->description,
            'icons' => $request->icons,
        ]);
        return redirect()->route('dashboard.brand');
      }
        
}

