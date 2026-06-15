<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
 use Smalot\PdfParser\Parser;
use Spatie\PdfToText\Pdf;
class admincontroller extends Controller
{
   


public function readPdf($id){
    $file = DB::table('candidats')->where('id',$id)->first();

    if(!$file){
        return "not found";
    }

    $path = public_path('uploads/'.$file->description);

    if(!file_exists($path)){
        return "file not exist";
    }

    $text = Pdf::getText($path,"C:\Users\hp\Downloads\Release-25.12.0-0\poppler-25.12.0\Library\bin\pdftotext.exe");
return response()->json([
    'text' => $text
], 200, [], JSON_UNESCAPED_UNICODE);
}
}
