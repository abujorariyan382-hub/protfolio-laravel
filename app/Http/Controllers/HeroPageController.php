<?php

namespace App\Http\Controllers;

use App\Models\HeroPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroPageController extends Controller
{
    public function hero(){
        return view('hero.create');
    }

    public function store(Request $request){
        $this->validate($request,[
        'title'=>'required|string',
        'sub_title'=>'required|string'
        
        
       ]);

       $hero= new HeroPage();

        $hero->title=$request->title;
        $hero->sub_title=$request->sub_title;


        
           $big_file = $request->file('image');
          Storage::putFile('public/img/', $big_file);
         $hero->image = "storage/img/".$big_file->hashName();

         $hero->save();

        return redirect()->route('hero.create')->with('success',"hero page data stor hass been successfuly");


    }

    public function list(){
        $hero= HeroPage::all();
        return view ('hero.list',compact('hero'));
    }

    public function edit($id){
        $hero=HeroPage::find($id);
        return view('hero.edit',compact('hero'));
    }

    public function update(Request $request,$id){
          $this->validate($request,[
        'title'=>'required|string',
        'sub_title'=>'required|string'
        
        
       ]);

       $hero=  HeroPage::find($id);

        $hero->title=$request->title;
        $hero->sub_title=$request->sub_title;


        if($request->file('image')){
            $big_file = $request->file('image');
          Storage::putFile('public/img/', $big_file);
         $hero->image = "storage/img/".$big_file->hashName();
        }
           

         $hero->save();

        return redirect()->route('hero.list')->with('success',"hero page data update hass been successfuly");


    }

    public function delete($id){
        $hero= HeroPage::find($id);
        $hero->delete();
        return redirect()->route('hero.list')->with('success',"hero page data delete hass been successfuly");
    }
}

