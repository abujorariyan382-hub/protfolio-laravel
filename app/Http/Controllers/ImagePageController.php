<?php

namespace App\Http\Controllers;

use App\Models\imageGellary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ImagePageController extends Controller
{
    public function create(){
        return view('image_gellary.create');
    }

    public function store(Request $request){

    //     $this->validate($request,[
            
    //         'image_gellary'=>'required|string',
             
         

        
        
        
    //    ]);

       $photo =  new imageGellary();

           $img_file = $request->file('image');
            $img_file->storeAs('public/img/','image.' . $img_file->getClientOriginalExtension());
            $photo->image_gellary = 'storage/img/image.' . $img_file->getClientOriginalExtension();

             $photo->save();

            return redirect()->route('create.image.page')->with('success',"hero page data update hass been successfuly");









    }

    public function list(){
        $photo= imageGellary::all();
        return view('image_gellary.list_image',compact('photo'));
    }

    public function edit($id){
        $photo=imageGellary::find($id);
        return view('image_gellary.edit',compact('photo'));
    }

    public function update(Request $request,$id){






         $photo =   imageGellary::find($id);

            if($request->file('image')){
            $img_file = $request->file('image');
            $img_file->storeAs('public/img/','image.' . $img_file->getClientOriginalExtension());
            $photo->image_gellary = 'storage/img/image.' . $img_file->getClientOriginalExtension();

           }
           
             $photo->save();

            return redirect()->route('list.image')->with('success',"hero page data update hass been successfuly");

    }

    public function delete($id){
        $photo= imageGellary::find($id);
        $photo->delete();

        return redirect()->route('list.image')->with('success',"hero page data update hass been successfuly");

    }
}
