<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Pbb;

class PageController extends Controller
{
    //

    public function index(){
        //
        if(!Auth::check()):
            return redirect('/login');
        endif;
    }

    public function login(){
        $nav = "";
        $menuV = "";
        $menu = "";

        $banner = view('partials.banner');
        return view('login', compact('nav','menuV','menu','banner'));
    }

    public function view(request $request, $email){

        $check = Pbb::fetchPhonebookViaEmail($email);

        if($check == ""):

        endif;

        $banner = "";
        
        return view('profile', compact('check','banner'));


    }
}
