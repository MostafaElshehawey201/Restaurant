<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use App\Models\Employee;
use App\Models\attendace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendaceController extends Controller
{

    public function attendaceCheck(){
        return view("Attendace.attendaceCheck");
    }

    public function PageCheckIne(){
        //لجلب بياناتة من جدول ال users
        $employee = Employee::where('user_id' , Auth::user()->id)->first();
        //اجيب الوقت حالا
        $today = now()->toDateString();
        //هجيب بيانات الموظف و و طبعا لازم تكون بيانته دي مطابقة للبيانات الموجودة في جدول ال attendace  علشان مجبش بيانات موظف تاني بالغلط
        $already_check_in = attendace::where('employee_id' ,$employee->id )
        //هنا لقي هقارن بين التاريخ ال احنا فية دلوقت و التاريخ ال الموظف سجل فية ان حضر 
        ->where('date' , $today)
        // دي بترد عليا ب فture , false 
        ->exists();

        $already_check_in_string = attendace::where("employee_id" , $employee->id)
        ->where("date" , $today)
        ->first();

        // $checkInTime = Carbon::createFromFormat('H:i:s', $already_check_in_string->check_in);
        // dd($checkInTime);

        if($already_check_in){
            return back()->with('error' , "تم تسجيل الحضور بالفعل");
        }else{
            attendace::create([
                "employee_id" => $employee->id,
                "date" => $today,
                "check_in" => now()->toDateString(),
            ]);
        }
        
    }

    public function PageCheckOut(){
        $employeeCheckOut = Employee::where('user_id' , Auth::user()->id)->first();
        $today = now()->toDateString();
        $already_check_Out = attendace::where('employee_id' ,$employeeCheckOut->id)
        ->where('date' ,$today )
        ->first();
        if(!$already_check_Out){
            return back()->with('error', ' لم يتم تسجيل الحضور');
        }

        if($already_check_Out->check_out){
        return back()->with('error', 'تم تسجيل الانصراف بالفعل');
        }
        $already_check_Out->update([
            'check_out' => now()->toTimeString(),
        ]);
        return back()->with('success', 'تم تسجيل الانصراف بنجاح');
    }


  


}
