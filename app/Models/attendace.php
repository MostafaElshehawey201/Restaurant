<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class attendace extends Model
{
    protected $fillable =[
        "date",
        "check_in",
        "check_out",
        "employee_id",
    ];

    public function Employee(){
        return $this->belongsTo(Employee::class);    
    }
}
