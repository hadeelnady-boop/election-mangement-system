<?php

namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class adminController extends Controller
{
    
 public function loginrequest(Request $request){ 
     
    $admin=DB::table('users')->join('admin','users.id','=','admin.users_id')->where('users.full_name',$request->full_name)
     ->where('users.national_id',$request->national_id)
     ->where('admin.code',$request->code)->first();
    if($admin){
        return response()->json(['message'=>'Login success'],200);       
    }
    
      return response()->json(['message'=>'invalid  data'],401);
 }


  public function add(Request $request){ 
       
       
       $cv=time().'_'.
       $request->description->getClientOriginalName();
       $request->description->move(public_path('uploads'),$cv);
        $symbol_img=time().'_'.
       $request->symbol_img->getClientOriginalName();
       $request->symbol_img->move(public_path('uploads'),$symbol_img);
       $img=time().'_'.
       $request->img->getClientOriginalName();
       $request->img->move(public_path('uploads'),$img);
       $user=DB::table('users')->where('full_name',$request->full_name)
             ->where('national_id',$request->national_id)->first(); 
              if(!$user){
           return response()->json(['message'=>'not found'],401);  
           }else{
          DB::table('candidats')->insert(['users_id'=>$user->id,'job'=>$request->job,'symbol'=>$request->symbol,
           'description'=>$cv,
           'symbol_img'=>$symbol_img,
           'img'=>$img,
          'type'=>'فردي']);
          DB::table('users')->where('id',$user->id)->update(['role'=>'candidate']);
           

        
           return response()->json(['message'=>'Login success'],200); 
            }
 }

 public function update(Request $request){

$data = [];


if($request->has('job')){
    $data['job'] = $request->job;
}


if($request->has('symbol')){
    $data['symbol'] = $request->symbol;
}


if($request->hasFile('description')){
    $cv = time().'_'.$request->description->getClientOriginalName();
    $request->description->move(public_path('uploads'), $cv);
    $data['description'] = $cv;
}

if($request->hasFile('symbol_img')){
    $symbol_img = time().'_'.$request->symbol_img->getClientOriginalName();
    $request->symbol_img->move(public_path('uploads'), $symbol_img);
    $data['symbol_img'] = $symbol_img;
}


if($request->hasFile('img')){
    $img = time().'_'.$request->img->getClientOriginalName();
    $request->img->move(public_path('uploads'), $img);
    $data['img'] = $img;
}
$id=$request->id;

DB::table('candidats')->where('id',$id)->update($data);

return response()->json(['message'=>'updated successfully']);
}
    public function delete(Request $request){
   $id=$request->id;
   $candidats=DB::table('candidats')->where('id',$id)->first(); 
    if(!$candidats){
        return "not found";
    }
    DB::table('candidats')->where('id',$id)->delete();
    DB::table('users')->where('id',$candidats->users_id)->update(['role'=>null]);
    return response()->json(['message'=>'delete successfully']);
    

    }
        public function date(Request $request){
     $election=DB::table('election')->latest('id')->first();
     if ($election != null){
        DB::table('election')->where('id',$election->id)->update([
      'date_start'=>$request->date_start,
       'date_end'=>$request->date_end ]);
     }else{
     DB::table('election')->insert([
      'date_start'=>$request->date_start,
       'date_end'=>$request->date_end]);
     }
     

    
   
    return response()->json(['message'=>'save successfully']);

    }
    public function store_inst(Request $request){
    $election=DB::table('election')->latest('id')->first();
   
     DB::table('election')->where('id',$election->id)->update([
      'instruction'=>$request->instr_indiv

     ]);
   
    return response()->json(['message'=>'save successfully']);

    }
public function show($id){
    $file = DB::table('candidats')->where('id',$id)->first();

    if(!$file){
        return "not found";
    }

    return response()->file(public_path('uploads/'.$file->description), [
        'Content-Type' => 'application/pdf'
    ]);
}
}
