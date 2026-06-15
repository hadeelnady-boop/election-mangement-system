<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories=DB::table('categories')->get(); 
        return response()->json($categories);
    }
   
    public function store(Request $request){
        $categories=DB::table('categories')->insert($request->all()); 
        return response()->json(['msg'=>'category insert']);
    }
   
        public function show($id){
        $categories=DB::table('categories')->where('id', $id )->first(); 
        return response()->json($categories);
    }
   
}
