<?php
namespace App\Repositories;

use App\Models\User as User;
use App\Models\Phonebook as Phonebook;
use Carbon\Carbon as Carbon;
use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use PDO, Helper;

class PbbRepository
{
    protected $db;
    protected $timestamp = false;

    public function __construct(Connection $db)
    {
        $this->db = $db;
        date_default_timezone_set('Asia/Manila');
    }

    public static function menu($nav){
        $access = [];

        $nav1 = [];

        $nav = self::fetchGlobalNav();

        if(Session::has('home_id')):

            $nav1 = self::fetchNonAdminNav();

        endif;

        return view('partials.menu_h', compact('access','nav','nav1'));
    }

    public static function menuV($nav){
        $access = [];

        $nav1 = [];

        $nav = self::fetchGlobalNav();

        if(Session::has('home_id')):

            $nav1 = self::fetchNonAdminNav();

        endif;

        return view('partials.menu', compact('access','nav','nav1'));
    }

    public static function fetchAdminNav(){

        $admin_nav_id = Nav::where('is_admin', 1)->get(['id']);

        $nav_id = HomeNav::distinct()
            ->whereNotIn('nav_id', $admin_nav_id)
            ->get('nav_id');

        return Nav::whereNotIn('id', $nav_id)
            ->with('form')
            ->where('is_admin', 1)
            ->with('sub_nav','sub_nav.form')
            ->where('is_active', 1)
            ->orderBy('sequence')
            ->get();
    }

    public static function fetchUserViaUserNo($UserNo){
        return User::where('UserNo', $UserNo)
            ->first();
    }

    public static function addUser($data){

        return User::create([
            'UserNo' => $data['UserNo'],
            'UserName' => $data['UserName'],
            'FullName' => $data['FullName'],
            'MobileNumber' => $data['MobileNumber'],
            'Department' => $data['Position'],
            'Position' => $data['Position'],
            'Organization' => $data['Organization'],
        ]);

    }

    public static function fetchPhonebook(){

        return Phonebook::where('is_active', 1)
            ->get();

    }

    public static function fetchPhoneDirectoryViaStringIds($data){

        $selected = explode(",",$data['selected']);

        return Phonebook::whereIn('id', $selected)
            ->where('is_active', 1)
            ->get();
    }

    public static function fetchPhonebookViaEmail($email){

        return Phonebook::where('email', $email)
            ->orWhere('old_email', $email)
            ->where('is_active', 1)
            ->first();

    }

    public static function fixNumber($raw){
        // Extract trunkline and extension
        preg_match('/(\(?0?2\)?[\s\-]*\d{4}[\s\-]*\d{4})\D*?(\d{3,5})?$/i', $raw, $matches);
        $trunkline = $matches[1] ?? '';
        $ext = $matches[2] ?? '';

        if (!$trunkline) return ''; // fallback if nothing found

        // Clean and convert to international
        $trunklineClean = preg_replace('/[^0-9]/', '', $trunkline); // "0283633333"
        $intl = preg_replace('/^0/', '+63', $trunklineClean); // "+63283633333"

        return $ext ? "{$intl} x{$ext}" : $intl;
    }

}