<?php

namespace App\Http\Controllers;

use App\Models\AcrodingPage;
use Illuminate\Http\Request;

class AcrodingPageController extends Controller
{
    public function create(){
        return view('Acroding.create');
    }

public function store(Request $request){

    

         $this->validate($request,[
           
        'title'=>'required|string',
        'sub_title'=>'required|string'
        
        
       ]);

       $Acroding= new AcrodingPage;

        $Acroding->title=$request->title;
        $Acroding->sub_title=$request->sub_title;

        $Acroding->save();

        return redirect()->route('acroding.create')->with('success',"Acroding page data  hass been store successfuly");




}

public function list(){
    $Acroding=AcrodingPage::all();
    return view('Acroding.list_acroding',compact('Acroding'));
}

public function edit($id){
    $Acroding=AcrodingPage::find($id);
    return view('Acroding.edit',compact('Acroding'));
}

public function update(Request $request, $id){
    
         $this->validate($request,[
           
        'title'=>'required|string',
        'sub_title'=>'required|string'
        
        
       ]);

       $Acroding  =  AcrodingPage::find($id);

        $Acroding->title=$request->title;
        $Acroding->sub_title=$request->sub_title;

        $Acroding->save();

        return redirect()->route('list.acroding')->with('success',"Acroding page data  hass been update successfuly");


}

public function delete($id){
    $Acroding= AcrodingPage::find($id);
    $Acroding->delete();

    return redirect()->route('list.acroding')->with('success', "Acroding items hass been delete successfly");

}

}
