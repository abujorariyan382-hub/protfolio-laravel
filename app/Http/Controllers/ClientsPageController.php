<?php

namespace App\Http\Controllers;

use App\Models\ClientPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpParser\Node\Expr\FuncCall;

class ClientsPageController extends Controller
{
    public function create(){
        return view('cleints.create');
    }


    public function store(Request $request){
         $this->validate($request,[
         'description'=>'required',   
        'title'=>'required|string',
        'sub_title'=>'required|string'
        
        
       ]);

        $client= new ClientPage;

        $client->description = $request->description;
        $client->title=$request->title;
        $client->sub_title=$request->sub_title;

           $profile_file = $request->file('profile_image');
          Storage::putFile('public/img/', $profile_file);
         $client->profile_image = "storage/img/".$profile_file->hashName();

           $client->save();

        return redirect()->route('client.create')->with('success',"hero page data  hass been store successfuly");

       







    }

    public function list(){
        $client=ClientPage::all();
        
        return view('cleints.list_client',compact('client'));
    }

    public function edit($id){
        $client=ClientPage::find($id);
        return view('cleints.edit',compact('client'));
    }

    public function update(Request $request, $id){

         $this->validate($request,[
         'description'=>'required',   
        'title'=>'required|string',
        'sub_title'=>'required|string'
        
        
       ]);

        $client= ClientPage::find($id);

        $client->description = $request->description;
        $client->title=$request->title;
        $client->sub_title=$request->sub_title;

        if($request->file('profile_image')){
             $profile_file = $request->file('profile_image');
          Storage::putFile('public/img/', $profile_file);
         $client->profile_image = "storage/img/".$profile_file->hashName();

        }

          

           $client->save();

        return redirect()->route('list.client')->with('success',"hero page data  hass been update successfuly");

       

    }

    public function delete($id){
        $client=ClientPage::find($id);
        $client->delete();

              return redirect()->route('list.client')->with('success',"main page data hass been delete successfuly");

    }

}
