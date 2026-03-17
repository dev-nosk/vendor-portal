<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Pbb, Helper;

class HomeController extends Controller
{
    //

    public function __construct()
    {
        ini_set('max_execution_time', 2000);
        // $this->middleware('auth');

        ini_set('post_max_size', '64M');
        ini_set('upload_max_filesize', '64M');

        date_default_timezone_set('Asia/Manila');

        $this->connection = 'mysql';

    }

    public function index(Request $request)
    {
        //
        $banner = "";

        if(Auth::check()):

            if(Auth::user()->is_force_reset_password != 0):

                return redirect('/editProfile')->with('error', 'Please change the password!');

            endif;

            return view('admin.home', compact('banner'));

        else:
            return redirect('/logout');
        endif;
    }

    public function fetchPhonebook(){

        $query = Pbb::fetchPhonebook();

        $data = [];

        foreach($query as $result):

            $data[] = array(
                $result->id,
                $result->name,
                $result->position,
                $result->group,
                $result->department,
                $result->contact_number,
                $result->old_email,
                $result->email,
                $result->designation,
            );

        endforeach;

        $res = array('data'=>$data);
        return json_encode($res);
    }

    public function printQr(request $request){

        $query = Pbb::fetchPhoneDirectoryViaStringIds($request->all());

        $banner = "";

        return view('admin.qr_print', compact('query','banner'));

    }

    public function oink(Request $request){

        $oink = "<b>Hello World</b>";
        $banner = "";

        return view('admin.oink', compact('oink','banner'));
    }
}
