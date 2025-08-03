<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    public function PageCreateNewEmployee(){
        return view("Employee.PageCreateNewEmployee");
    }


    public function CreateNewEmployee(Request $request){
        // validation 
        $validation = $request->validate([
            "name" => 'required|string',
            "email"=> "required",
            "phone" => "required",
            "description" => "required|string",
        ]);

        // create 
        $CreateNewEmployee = User::create([
            "name" => $request->name,
            "email"=>$request->email,
            "job_title"=>$request->job_title,
            "password"=>bcrypt("123654789"),
            "role"=>'employee',
        ]);
        if($validation){
            //$CreateNewEmployee  // يبق كدا في الاول لازم ننشيئ اكونت للشخص الجديد دا وعلشا ن يبق لية رقم تسلسلي اقدر اوصل لية من خلالة بعد كدا 
            Employee::create([
                "name" => $request->name,
                "phone"=> $request->phone,
                "job_title"=>$request->job_title,
                "user_id" =>$CreateNewEmployee->id,
                // "created_id" =>Auth::user()->id,//دا علشان اعرف مين ال سجل بيانات الموظف الجديد دا  
                "created_by" =>Auth::user()->id,
                "description"=>$request->description,
            ]);
            session()->flash('success' , 'تم نسجيل بيانات الموظف بنجاح');
            return redirect()->back();
        }else{
            session()->flash('error' , 'لم نتمكن من تسجيل الموظف ');
            return redirect()->back();
        }
    }
}
