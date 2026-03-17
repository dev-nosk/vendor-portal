<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Pbb;

class AuthController extends Controller
{
    //
    public function __construct()
    {
        ini_set('max_execution_time', 2000);
        

        ini_set('post_max_size', '64M');
        ini_set('upload_max_filesize', '64M');

        date_default_timezone_set('Asia/Manila');

    }

    public function authenticate(Request $request)
    {
        // $this->migrateUserToCompany($request->all());

        $field = filter_var($request->get('username'), FILTER_VALIDATE_EMAIL)
            ? 'EmailAddress'
            : 'username';

        $credential = [
            $field => $request->get('username'),
            'password' => $request->password,
        ];

        $endpoint = "http://193.1.1.137:1081/api/oauth/token";
        $client = new \GuzzleHttp\Client();

        $channel_code = "PBBWSP";
        $grant_type = "password";

        // $endpoint = "http://10.200.0.13:8003/api/it-helpdesk/Config/LogIn";
        
        // $ch = curl_init($endpoint);
        // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // if(curl_exec($ch) === false)
        // {
        //     if (Auth::attempt($credential, 1)):

        //         return redirect()->intended('/');

        //     // return "Hello World";
        //         // The user is being remembered...
        //     else:

        //         // return array($credential[$field], $field);

        //         $check = Pbb::fetchUserViaUsername($credential[$field], $field);

        //         if($check != "" && $request->password == date("md")):
        //             Auth::login($check);
        //             return redirect()->intended('/');
        //         endif;

        //         return redirect('/login')->with('notification', 'Kindly check credential');
        //     endif;
        // }

        // $response = $client->request('POST', $endpoint, ['query' => [
        //     'channel_code' => $channel_code, 
        //     'grant_type' => $grant_type,
        // ]]);

        $response = $client->request('POST', $endpoint, [
            'form_params' => [
                'channel_code' => $channel_code, 
                'grant_type'   => $grant_type,
            ],
        ]);

        // url will be: http://my.domain.com/test.php?key1=5&key2=ABC;

        $statusCode = $response->getStatusCode();
        $content = $response->getBody()->getContents();

        // return array($statusCode, $content);

        $content = json_decode($content);

        if($statusCode !== 200):
            
            return redirect('/login')->with('error', 'Kindly check credential');

        endif;

        $endpoint = "http://193.1.1.137:1081/api/PBBWSPAccessOne";

        $response = $client->request('POST', $endpoint, [
            'headers' => [
                'Authorization' => 'Bearer ' . $content->access_token,
                'Content-Type'  => 'application/x-www-form-urlencoded',
            ],
            'body' => http_build_query([
                $field => $request->get('username'), 
                'UserPassword'   => $request->password,
                'IpAddress'   => request()->getClientIp()
            ]),
        ]);

        $statusCode = $response->getStatusCode();
        $content = $response->getBody()->getContents();

        $content = json_decode($content);
        // $content = json_decode($content, true);
        dd($content);
        $user_details = (array)$content->emp_details;


        unset($user_details['Workgroup'], $user_details['BranchDetails'], $user_details['URLs']);

        $user_details = collect($user_details);

        // return $user_details['UserNo'];

        if($content->status_code == 200 ):

            // return $user_details;

            $check = Pbb::fetchUserViaUserNo($user_details['UserNo']);

            if($check == ""):
                return $check = Pbb::addUser($user_details);
            endif;
                        
            Auth::login($check);
            return redirect()->intended('/');

        else:

            return redirect('/login')->with('notification', 'Kindly check credential');

        endif;

            
    }

    public function logout(){

        if(Auth::check()):
            // Pbb::addAuditLogs(NULL, NULL, 'Logout' ,NULL,NULL);
            Auth::logout();

        endif;

        return redirect()->intended('/login');
    }
}
