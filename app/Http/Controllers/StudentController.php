<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Student;


class StudentController extends Controller
{
    
    public function getData()
    {
        $students = DB::table('students')->get();

        return response()->json($students);
    }
     
    public function store(Request $request){
            $name= $request->name;
            $email=$request->email;
            $password=$request->password;

            $students=DB::table('students')->insert([
                  'name'=>$name,
                  'email'=>$email,
                  'password'=>$password
            ]);

            if($students){
                return "inserted";
            }else{
                return "not";
            }
    }
         public function update (Request $request){
             $id=$request->id;
             $name= $request->name;
            $email=$request->email;
            $password=$request->password;

        $students=DB::table('students')->where('id',$id)->update([
               'name'=>$name,
                  'email'=>$email,
                  'password'=>$password
        ]);
        if($students){
                return "updated";
            }else{
                return "not updated";
            }}


    public function delete(Request $request)
{
    $id = $request->id;

    $deleted = Student::where('id', $id)->delete();

    if ($deleted) {
        return response()->json([
            'status' => true,
            'message' => 'Deleted successfully'
        ]);
    } else {
        return response()->json([
            'status' => false,
            'message' => 'Not deleted'
        ]);
    }
}


}
