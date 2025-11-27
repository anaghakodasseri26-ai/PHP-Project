<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student; 


class StudentController extends Controller
{
    function create()
    {
        return view('student');

        
    }

    function store( Request $request)
    { 
        $fields =   array(

            'name'=> $request->name5,
            'email'=>$request->email6,
        );

            Student:: Create($fields); 
            return  redirect()->route('list');
    }


    function index(){
            $table_array=  Student::get(); //get all rows
            $data['table_array']=$table_array;
            return view('student_list',$data);


    }
    function edit($id){
        $table_row=  Student::find($id);   //get one row
            $data['table_row']=$table_row;
            return view('student_edit',$data);
    

    }
    function update(Request $request){ 

        $id=$request->pri_key;
        
       

        $student = array(

            'name'=> $request->name,
            'email'=>$request->email
        );
       $model=  Student::find($id);
         $model->fill($student);
         $model->save();

       return redirect()->route('list');
    
    }
    Function delete($id){
        $model=  Student::find($id);
        $model->delete();
          return redirect()->route('list');
    
    }

}




























