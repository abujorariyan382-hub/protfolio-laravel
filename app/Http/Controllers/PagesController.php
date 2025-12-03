<?php

namespace App\Http\Controllers;

use App\Models\AcrodingPage;
use App\Models\ClientPage;
use App\Models\HeroPage;
use App\Models\imageGellary;
use App\Models\MomentPage;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function index(){
        $hero=HeroPage::all();
        $moment=MomentPage::first();
        $photo=imageGellary::all();
        $client=ClientPage::all();
        $Acroding= AcrodingPage::all();
        return view('Pages.index',compact('hero','moment','photo','client','Acroding'));
    }

    public function layout(){
        return view('Pages.layout_page');
    }

    public function dashboard(){
        return view('Pages.dashboard');
    }
}
