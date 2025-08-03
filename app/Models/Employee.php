<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable =[
        "name" , 'phone' , 'description' ,"job_title",'user_id','created_by',
    ];

    public function attendaces(){
        return $this->hasMany(attendace::class);
    }
}
