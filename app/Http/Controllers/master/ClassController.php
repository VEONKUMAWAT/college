<?php

namespace App\Http\Controllers\master;
use Illuminate\Validation\Validator; 
use App\Models\User;
use App\Models\Admin;
use App\Models\Master\Course;
use App\Models\Master\Batch;
use App\Models\ClassType;
use Session;
use Hash;
use Str;
use Redirect;
use Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
class ClassController extends Controller

{

            public function add(Request $request){
                if($request->isMethod('post')){
                    $request->validate([
                        'name'  => 'required',
                    ]);
                    $orderBy = 0;
                    $arrayOfStrings = [
                        'play',
                        'kg',
                        'nursery',
                        'lkg',
                        'ukg',
                        'prep',
                        'first','1',
                        'second','2',
                        'third','3',
                        'fourth','4',
                        'fifth','5',
                        'sixth','6',
                        'seventh','7',
                        'eighth','8',
                        'ninth','9',
                        'tenth','10',
                        'eleventh','11',
                        'twelfth','12',
                    ];
                    $number = ['0','0', '0', '0','0','0','1','1','2','2','3','3',
                    '4','4','5','5','6','6','7','7','8','8','9','9','10','10','11','11','12','12'];
                    $stringToCheck = strtolower($request->name);
                    foreach ($arrayOfStrings as $key => $string) {
                        if (strpos($stringToCheck,$string) !== false) {
                            $orderBy = $number[$key];
                        }
                    }
                    $class = new ClassType;//model name
                    $class->user_id = Session::get('id');
                    $class->session_id = Session::get('session_id');
                    $class->branch_id = Session::get('branch_id');
                    $class->name =$request->name;
                    $class->orderBy =$orderBy;
                    $class->save();
                    return redirect::to('add_class')->with('message', 'Students Class add Successfully.');
                }    
                $alladd_type =  ClassType::where('branch_id',Session('branch_id'));
                $alladd_type = $alladd_type->orderBy('orderBy', 'ASC')->get();
                return view('admin.class.add',['data'=>$alladd_type]);
            }    
    
            public function edit(Request $request,$id){
                $data = ClassType::find($id);
                if($request->isMethod('post')){
                    $request->validate([
                        'name'  => 'required',
                    ]);
                    $data->session_id = Session::get('session_id');
                    $data->branch_id = Session::get('branch_id');
                    $data->name =$request->name;
                    $data->save();
                    return redirect::to('add_class')->with('message', 'Students Update Class Successfully.');
                }
                return view('admin.class.edit',['data'=>$data]);
            }
            public function delete(Request $request){
                $id = $request->delete_id;
                $sss = ClassType::find($id)->delete();
                return redirect::to('add_class')->with('message', 'Class  Delete Successfully.');
            }
            



            public function course_add(Request $request){
                if($request->isMethod('post')){
                    $request->validate([
                       
                    ]);
                    
                    $course = new Course;//model name
                    $course->name =$request->name;
                   
                    $course->save();
                    return redirect::to('course_add')->with('message', 'Course  add Successfully.');
                }    
                $viewcourse =  Course::get();
                return view('master.course.add',['data'=>$viewcourse]);
            }   
            public function course_edit(Request $request,$id){
                $data = Course::find($id);
                if($request->isMethod('post')){
                    $request->validate([
                       
                    ]);
                   
                    $data->name = $request->name;
                    $data->save(); 
                    return redirect::to('course_add')->with('message', 'Course Details Edit Successfully.');
                }
                return view('master.course.edit',['data'=>$data]);
            }
            
            public function course_delete(Request $request){
       
                $id = $request->delete_id;
                $course = Course::find($id)->delete();
                return redirect::to('course_add')->with('message', 'Course  Delete Successfully.');
            }
            public function batch_add(Request $request){
                if($request->isMethod('post')){
                    $request->validate([
                       
                    ]);
                    
                    $batch = new Batch;//model name
                    $batch->name =$request->name;
                   
                    $batch->save();
                    return redirect::to('batch_add')->with('message', 'Batch  add Successfully.');
                }    
                $viewbatch =  Batch::get();
                return view('master.batch.add',['data'=>$viewbatch]);
            } 
            public function batch_edit(Request $request,$id){
                $data = Batch::find($id);
                if($request->isMethod('post')){
                    $request->validate([
                       
                    ]);
                   
                    $data->name = $request->name;
                    $data->save(); 
                    return redirect::to('batch_add')->with('message', 'Batch  Edit Successfully.');
                }
                return view('master.batch.edit',['data'=>$data]);
            }
            public function batch_delete(Request $request){
       
                $id = $request->delete_id;
                $batch = Batch::find($id)->delete();
                return redirect::to('batch_add')->with('message', 'Batch  Delete Successfully.');
            }

}
