<?php

namespace App\Http\Controllers;

use App\Models\MomentPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MomentPageController extends Controller
{
    public function moment(){
        $moment=MomentPage::first();
        return view( 'Pages.moment',compact('moment'));
    }


      public function update(Request $request){
          $this->validate($request,[
        'title'=>'required|string',
        'sub_title'=>'required|string'
        
        
       ]);

       $moment= MomentPage::first();

        $moment->title=$request->title;
        $moment->sub_title=$request->sub_title;


        if($request->file('wedding_img')){
         $wedding_file = $request->file('wedding_img');
       Storage::putFile('public/img/', $wedding_file);
         $moment->wedding_img = "storage/img/".$wedding_file->hashName();
        }
           

         $moment->save();

        return redirect()->route('moment.create')->with('success',"hero page data update hass been successfuly");


    }

   
}
