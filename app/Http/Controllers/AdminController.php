<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
     public function sidebar()
    {
        return view('admin_layout.sidebar.sidebar');
    }

    public function addstudents(){
        return view('admin_layout.students.add_students');
    }

    public function uploadadvertiesment(){
        return view('advertiesment.advertiesment');
    }

        public function studentsdetails(){
return view('students_details.students_details');
        }


}
