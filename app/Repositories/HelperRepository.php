<?php
namespace App\Repositories;

use Illuminate\Database\Connection;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Carbon\Carbon;
use PDO, Pbb;

class HelperRepository
{
    protected $db;
    protected $timestamp = false;

    public function __construct(Connection $db)
    {
        $this->db = $db;
        date_default_timezone_set('Asia/Manila');
    }

    public static function dashesToCamelCase($string, $capitalizeFirstCharacter = false){

        $str = str_replace('-', '', str_replace(' ', '-', ucwords($string, '-')));

        if (!$capitalizeFirstCharacter) {
            $str = lcfirst($str);
        }

        return $str;
    }

    public static function getRouteName(){

        if(Route::current() != ""):

            $return = explode(".",Route::current()->getName());

            if(count($return) > 0):
                return $return[0];
            endif;

        endif;
    }
    
    public static function selectPluck($data, $index, $alias_index){

        $select_array = [];

        foreach($data as $result):
            $alias = '';

            if(isset($result[$alias_index])):
                $alias = ' as `'.$result[$alias_index].'`';
            endif;

            $select_array[] = $result[$index].$alias;
        endforeach;

        return $select_array;

    }

    public static function searchBuilder($data, $field){

        if(isset($data['criteria']) && isset($data['logic'])):
            $logic = $data['logic'];

            $search_array_final = [];

            $x = 0;

            foreach($data['criteria'] as $result):

                $search_string = "";
                $search_array = [];

                if(isset($result['value'])):

                   if($result['condition'] == 'between'):

                        $search_array[] = "DATE(".$field[$result['data']].") ".$result['condition']." '".implode("' AND '",$result['value'])."'";

                   elseif($result['condition'] == '!between'):

                        $search_array[] = "DATE(".$field[$result['data']].") NOT BETWEEN '".implode("' AND '",$result['value'])."'";

                   elseif($result['condition'] == 'contains'):

                        $search_array[] = $field[$result['data']]." LIKE '%".$result['value1']."%'";

                   elseif($result['condition'] == '!contains'):

                        $search_array[] = $field[$result['data']]." NOT LIKE '%".$result['value1']."%'";

                   elseif($result['condition'] == 'starts'):

                        $search_array[] = $field[$result['data']]." LIKE '".$result['value1']."%'";

                   elseif($result['condition'] == '!starts'):

                        $search_array[] = $field[$result['data']]." NOT LIKE '".$result['value1']."%'";

                   elseif($result['condition'] == 'ends'):

                        $search_array[] = $field[$result['data']]." LIKE '%".$result['value1']."'";

                   elseif($result['condition'] == '!ends'):

                        $search_array[] = $field[$result['data']]." NOT LIKE '%".$result['value1']."'";

                   else:

                        $search_array[] = $field[$result['data']]." ".$result['condition']." '".$result['value1']."'";

                    endif;

                else:

                    if(isset($result['criteria'])):

                        $test = self::searchBuilder($result, $field);

                        if($test != ""):
                            $search_array[] = $test;
                        endif;

                    else:

                        if(isset($result['condition'])):

                            if($result['condition'] == 'null'):

                                $search_array[] = $field[$result['data']]." IS NULL OR ".$field[$result['data']]." = ''";


                           elseif($result['condition'] == '!null'):

                                $search_array[] = $field[$result['data']]." IS NOT NULL AND ".$field[$result['data']]." != ''";

                            endif;

                        endif;

                    endif;

                endif;


                if(count($search_array) != 0):
                    $search_string = "(".implode(" ".$data['logic']." ", $search_array).")";
                    $search_array_final[] = $search_string;
                endif;

                $x++;

                
            endforeach;

            if(count($search_array_final) != 0):

                return "(".implode(" ".$data['logic']." ", $search_array_final).")";

            endif;


        endif;

    }

    public static function fetchDownline($user_ids, $subordinate, $indirect){

        foreach($subordinate as $result):
            array_push($user_ids, $result->id);

            if(count($result->subordinate) != 0 && $indirect != ""):
                $user_ids = self::fetchDownline($user_ids, $result->subordinate, $indirect);
            endif;
        endforeach;

        return $user_ids;
    }

    public static function workgroupDataControllBuilder($form, $where2, $user, $indirect_sub = NULL){

        $user_id = $user->id;
        $where = "";
        $position_id = "";
        $organization_id = "";
        $parent_organization_id = "";

        if($user->info != ""):
            if($user->info->position != ""):
                $position_id = $user->info->position_id;
            endif;

            if($user->info->organization != ""):
                $organization_id = $user->info->organization_id;

                if($user->info->organization->parent_org_group != ""):

                    $parent_organization_id = $user->info->organization->parent_organization_id;
                endif;
            endif;
        endif;

        if($form != ""):

            switch($form->id):
                //IT Request

                case 1:

                    if(count($form->functions->where('function', 'REQUESTOR')
                            ->whereIn('id', $user->workwork()['function'])
                            ->whereIn('form_id', $user->workwork()['form'])) != 0):

                        $user_ids = array();

                        array_push($user_ids, $user_id);

                        $user_ids = self::fetchDownline($user_ids, $user->subordinate, $indirect_sub);

                        $user_ids = implode(",", $user_ids);

                        $status_where = "AND 1=1";

                        //status filter
                        $statuses = implode(",",$user->workwork()['status']);

                        if($statuses != ""):
                            $status_where = " AND current_status_id IN ({$statuses})";
                        endif;

                        //status filter end

                        $where3 = "(a.created_by = '{$user_id}' OR a.requestor_id IN ({$user_ids}) OR a.resolver_id = {$user_id}) {$status_where}";

                        array_push($where2, $where3);

                        if($organization_id != ""):

                            if($user->username == '010471'): // INOCENCIO VIA ALL ACCESS OF SAME DEPARTMENT
                                $where3 = "a.organization_id = {$organization_id}";
                                array_push($where2, $where3);
                            endif;
                        endif;

                    endif;

                    if(count($form->functions->where('function', 'APPROVER')
                            ->whereIn('id', $user->workwork()['function'])
                            ->whereIn('form_id', $user->workwork()['form'])) != 0):
                    endif;

                    if(count($form->functions->where('function', 'RESOLVER')
                            ->whereIn('id', $user->workwork()['function'])
                            ->whereIn('form_id', $user->workwork()['form'])) != 0):
                        $where2 = array();
                    endif;

                break;

                case 15:

                    //My Queue

                    $user_ids = array();

                    array_push($user_ids, $user_id);

                    foreach($user->subordinate as $result):
                        array_push($user_ids, $result->id);
                    endforeach;

                    $user_ids = implode(",", $user_ids);

                    $where3 = "a.requestor_id IN ({$user_ids})";

                    array_push($where2, $where3);

                    if($organization_id != ""):
                        // $where3 = "a.organization_id = {$organization_id}";
                        // array_push($where2, $where3);
                    endif;

                break;

                case 22:
                //SOPC Front End

                    if(count($form->functions->where('function', 'REQUESTOR')
                            ->whereIn('id', $user->workwork()['function'])
                            ->whereIn('form_id', $user->workwork()['form'])) != 0):

                        $user_ids = array();

                        array_push($user_ids, $user_id);

                        $user_ids = self::fetchDownline($user_ids, $user->subordinate, $indirect_sub);

                        $user_ids = implode(",", $user_ids);

                        $where3 = "a.created_by = '{$user_id}' OR a.requestor_id IN ({$user_ids}) OR a.resolver_id = {$user_id}";

                        array_push($where2, $where3);

                    endif;

                    if(count($form->functions->where('function', 'APPROVER')
                            ->whereIn('id', $user->workwork()['function'])
                            ->whereIn('form_id', $user->workwork()['form'])) != 0):

                            $category_id = array();

                            foreach(Auth::user()->workwork()['category_approver'] as $category):
                                if($category != ""):
                                    array_push($category_id, $category);
                                endif;
                            endforeach;

                            $category_id = implode(",", $category_id);

                            if($category_id == ""):
                                $where3 = " a.category_id IN (0)";

                            else:
                                $where3 = "a.category_id IN ({$category_id})";
                            endif;

                            array_push($where2, $where3);

                    endif;

                    if(count($form->functions->where('function', 'RESOLVER')
                            ->whereIn('id', $user->workwork()['function'])
                            ->whereIn('form_id', $user->workwork()['form'])) != 0):

                            $category_id = array();

                            foreach(Auth::user()->workwork()['category_resolver'] as $category):
                                if($category != ""):
                                    array_push($category_id, $category);
                                endif;
                            endforeach;

                            $category_id = implode(",", $category_id);

                            if($category_id == ""):
                                $where3 = " a.category_id IN (0)";

                            else:
                                $where3 = "a.category_id IN ({$category_id})";
                            endif;

                            array_push($where2, $where3);

                    endif;

                break;
            endswitch;

            if(count($where2) != 0):
                $where = " AND (".implode(" OR ", $where2).")";
            endif;

        endif;

        return $where;
    }

    public static function fetchFormAllowedIds($form, $where2, $connection, $id){

        $recordsFiltered = 1;

        if($form != ""):

            if($form->list_query != ""):

                $query = "SELECT COUNT(a.id) as `count` FROM ";

                $query .= $form->list_query;
                $query .= " WHERE a.id = {$id}";

                $query .= self::workgroupDataControllBuilder($form, $where2, Auth::user(), 1); //1 indicates indirect subordinates

                $sql_filter_count = DB::connection($connection)
                    ->select($query);

                $recordsFiltered = $sql_filter_count[0]->count;

            endif;

        endif;

        return $recordsFiltered;
    }

    public static function simple($request, $columns, $table, $primary_key, $field, $connection, $form, $user){

        $where_search_builder = "";

        if(isset($request['searchBuilder'])):
            $where_search_builder = self::searchBuilder($request['searchBuilder'], $field);
        endif;

        // Build the SQL query string from the request
        $limit = self::limit( $request, $columns );
        $order = self::order( $request, $columns );
        $where = self::filter( $request, $columns, $bindings );

        if($where_search_builder != ""):
            $where .= "AND ".$where_search_builder;
        endif; 

        $where1 = "";
        $where4 = ""; //status_id
        $where2 = array();

        if(isset($request['status_id'])):
            if($request['status_id'] != 0):
                $where4 .= " AND a.current_status_id = {$request['status_id']}";
            endif;
        endif;

        if(isset($request['category_id'])):
            if($request['category_id'] != 0):

                if(in_array($form->id,[1,28,29])):

                    $where4 .= " AND a.category_id = {$request['category_id']}";

                endif;


            endif;
        endif;

        $indirect_sub = NULL;

        if(isset($request['indirect_sub'])):
            if($request['indirect_sub'] != 0):
                $indirect_sub = $request['indirect_sub'];
            endif;
        endif;

        if(isset($request['show_all'])):

            if($request['show_all'] == 1 && $form != ""){

                $where1 .= " AND s.id IN (SELECT id FROM status WHERE tag IN ('SEMI-CLOSE','OPEN','HOLD')";

                if($form->id == 1):
                    $where1 .= " AND form_id = '{$form->id}'";
                endif;

                $where1 .= ")";

            } elseif($request['show_all'] == 1 && $form == "") {

                $where1 .= " AND s.id IN (SELECT id FROM status WHERE tag IN ('SEMI-CLOSE','OPEN','HOLD'))";
            }

        endif;

        if($form != ""):
            // if($form->id == 13):
            //     $user_id = Auth::user()->id;
            //     $where1 .= " AND s.id IN (SELECT id FROM status WHERE tag IN ('SEMI-CLOSE','HOLD')) AND a.requestor_id = {$user_id}"; 
            // endif;

            // if($form->id == 14):
            //     $user_id = Auth::user()->id;
            //     $where1 .= " AND s.id IN (SELECT id FROM status WHERE tag IN ('OPEN')) AND a.resolver_id = {$user_id}"; 
            // endif;

            // if($form->id == 15):
            //     $user_id = Auth::user()->id;
            //     $where1 .= " AND s.id IN (SELECT id FROM status WHERE tag IN ('OPEN')) AND a.user_id = {$user_id}"; 
            // endif;

            // if($form->id == 16):
            //     $user_id = Auth::user()->id;
            //     $where1 .= " AND s.id IN (SELECT id FROM status WHERE tag IN ('CLOSE') AND is_rated = 1) AND g.id IS NULL AND a.requestor_id = {$user_id}"; 
            // endif;
        endif;

        //where1 is the data control happens
        $where2 = self::workgroupDataControllBuilder($form, $where2, $user, $indirect_sub);

        $select = ",".implode(",", self::selectPluck($columns, 'db','alias'),)."";

        $sql_query = "SELECT {$primary_key} {$select}
             FROM {$table}
             WHERE 1=1 {$where1} {$where2} {$where} {$where4} 
             {$order}
             {$limit}";

        $sql = DB::connection($connection)
            ->select($sql_query);

        $sql_filter_count = DB::connection($connection)
            ->select("SELECT COUNT({$primary_key}) as count
             FROM {$table}
             WHERE 1=1 {$where1}{$where2} {$where} {$where4} ");

        $sql_count = DB::connection($connection)
            ->select("SELECT COUNT({$primary_key}) as count
             FROM {$table} WHERE 1=1 {$where1} {$where2}");

        $recordsFiltered = $sql_filter_count[0]->count;

        $recordsTotal  = $sql_count[0]->count;

        /*
         * Output
         */
        return array(
            "draw"            => isset ( $request['draw'] ) ?
                intval( $request['draw'] ) :
                0,
            "recordsTotal"    => intval( $recordsTotal ),
            "recordsFiltered" => intval( $recordsFiltered ),
            "data"            => $sql,
            "sql_query"       => $sql_query
        );
    }

    public static function bind ( &$a, $val, $type ){
        $key = ':binding_'.count( $a );

        $a[] = array(
            'key' => $key,
            'val' => $val,
            'type' => $type
        );

        return $key;
    }

    public static function pluck ( $a, $prop ){
        $out = array();

        for ( $i=0, $len=count($a) ; $i<$len ; $i++ ) {
            if ( empty($a[$i][$prop]) && $a[$i][$prop] !== 0 ) {
                continue;
            }

            //removing the $out array index confuses the filter method in doing proper binding,
            //adding it ensures that the array data are mapped correctly
            $out[$i] = $a[$i][$prop];
        }

        return $out;
    }

    /**
     * Paging
     *
     * Construct the LIMIT clause for server-side processing SQL query
     *
     *  @param  array $request Data sent to server by DataTables
     *  @param  array $columns Column information array
     *  @return string SQL limit clause
     */
    public static function limit ( $request, $columns ){
        $limit = '';

        if ( isset($request['start']) && $request['length'] != -1 ) {
            $limit = "LIMIT ".intval($request['start']).", ".intval($request['length']);
        }

        return $limit;
    }


    /**
     * Ordering
     *
     * Construct the ORDER BY clause for server-side processing SQL query
     *
     *  @param  array $request Data sent to server by DataTables
     *  @param  array $columns Column information array
     *  @return string SQL order by clause
     */
    public static function order ( $request, $columns ){
        $order = '';

        if ( isset($request['order']) && count($request['order']) ) {
            $orderBy = array();
            $dtColumns = self::pluck( $columns, 'dt' );

            for ( $i=0, $ien=count($request['order']) ; $i<$ien ; $i++ ) {
                // Convert the column index into the column data property
                $columnIdx = intval($request['order'][$i]['column']);
                $requestColumn = $request['columns'][$columnIdx];

                $columnIdx = array_search( $requestColumn['data'], $dtColumns );
                $column = $columns[ $columnIdx ];

                if ( $requestColumn['orderable'] == 'true' ) {
                    $dir = $request['order'][$i]['dir'] === 'asc' ?
                        'ASC' :
                        'DESC';

                    $orderBy[] = ' '.$column['db'].' '.$dir;
                }
            }

            if ( count( $orderBy ) ) {
                $order = 'ORDER BY '.implode(', ', $orderBy);
            }
        }

        return $order;
    }


    /**
     * Searching / Filtering
     *
     * Construct the WHERE clause for server-side processing SQL query.
     *
     * NOTE this does not match the built-in DataTables filtering which does it
     * word by word on any field. It's possible to do here performance on large
     * databases would be very poor
     *
     *  @param  array $request Data sent to server by DataTables
     *  @param  array $columns Column information array
     *  @param  array $bindings Array of values for PDO bindings, used in the
     *    sql_exec() function
     *  @return string SQL where clause
     */
    public static function filter ( $request, $columns, &$bindings ){
        $globalSearch = array();
        $columnSearch = array();
        $dtColumns = self::pluck( $columns, 'dt' );

        if ( isset($request['search']) && $request['search']['value'] != '' ) {
            $str = $request['search']['value'];

            for ( $i=0, $ien=count($request['columns']) ; $i<$ien ; $i++ ) {
                $requestColumn = $request['columns'][$i];
                $columnIdx = array_search( $requestColumn['data'], $dtColumns );
                $column = $columns[ $columnIdx ];

                if ( $requestColumn['searchable'] == 'true' ) {
                    if(!empty($column['db'])){
                        $binding = "'%{$str}%'";
                        $globalSearch[] = "".$column['db']." LIKE ".$binding;
                    }
                }
            }
        }

        // Individual column filtering
        if ( isset( $request['columns'] ) ) {
            for ( $i=0, $ien=count($request['columns']) ; $i<$ien ; $i++ ) {
                $requestColumn = $request['columns'][$i];
                $columnIdx = array_search( $requestColumn['data'], $dtColumns );
                $column = $columns[ $columnIdx ];

                $str = $requestColumn['search']['value'];

                if ( $requestColumn['searchable'] == 'true' &&
                 $str != '' ) {
                    if(!empty($column['db'])){
                        $binding = "'%{$str}%'";
                        $columnSearch[] = "".$column['db']." LIKE ".$binding;
                    }
                }
            }
        }

        // Combine the filters into a single string
        $where = '';

        if ( count( $globalSearch ) ) {
            $where = '('.implode(' OR ', $globalSearch).')';
        }

        if ( count( $columnSearch ) ) {
            $where = $where === '' ?
                implode(' AND ', $columnSearch) :
                $where .' AND '. implode(' AND ', $columnSearch);
        }

        if ( $where !== '' ) {
            $where = 'AND '.$where;
        }

        return $where;
    }



    public static function buildDualListBoxArray($selected, $datas, $is_show = 0, $id, $title, $foreign){

        $selected = collect($selected);

        $array = [];

        $list = array();

        foreach($datas as $result):

            $data = array(
                "title" => $result->$title,
                "id" => $result->$id
            );

            if(count($selected->where($foreign, $result->$id)) != 0):
                $data['selected'] = true;

                array_push($list, $result->$id);
            endif;

            if($is_show == 1):
                $data['disabled'] = true;
            endif;

            $array['list'][] = $data;

        endforeach;

        $array['text'] = implode(",",$list);

        return $array;

    }

    public static function checkNavParent($title, $result){

        if($result->parent_nav != ""):

            array_unshift($title, $result->parent_nav->title);

            $title = self::checkNavParent($title, $result->parent_nav);

        else:
            return $title;
            
        endif;

        return $title;

    }

    public static function checkOrganizationParent($title, $result){

        if($result->parent_org_group != ""):

            array_unshift($title, $result->parent_org_group->code." - ".$result->parent_org_group->organization);

            // $title = self::checkOrganizationParent($title, $result->parent_org_group);

        else:

            return $title;
            
        endif;

        return $title;

    }

    public static function checkSessionApi(){
        $nav = Pbb::fetchNavViaTitle(self::getRouteName());
        $x = 0;
        $form_id = 0;
        $link = NULL;
        $column = [];
        $form = [];

        if($nav != ""):

            if($nav->form != ""):

                $form = $nav->form;

                $form_id = $nav->form->form_id;

                if($form->form != ""):
                    $form = $form->form;

                    if(count($form->columns) > 0):
                        $column = $form->columns;
                        $fields = $form->fields;
                    else:
                        $x = 1;
                    endif;
                else:
                    $x = 1;
                endif;
            else:
                $x = 1;
            endif;

            if($x != 0):
                $link = url('dashboard');
            endif;

        endif;

        return array(
            "x" => $x,
            // "form_id" => $form_id,
            "form" => $form,
            "link" => $link,
            "nav" => $nav,
            "home_id" => Session::get('home_id'),
            // "column" => $column,
        );
    }

    public static function checkSession(){
        $nav = Pbb::fetchNavViaTitle(self::getRouteName());
        
        $x = 0;
        $form_id = 0;
        $link = NULL;
        $column = [];
        $form = [];
        $home_id = "";

        if($nav != ""):

            if(!Session::has('home_id')):

                if($nav->home == "" && $nav->parent_nav != ""):

                    // return Auth::user()->workwork()['home'];
                    if(Auth::check()):

                        if($nav->parent_nav->home != ""):
                            if(in_array($nav->parent_nav->home->home_id, Auth::user()->workwork()['home'])):

                                Session::put('home_id', $nav->parent_nav->home->home_id);

                            endif;
                        endif;
                    endif;

                elseif($nav->home != "" && $nav->parent_nav == ""):

                    if(Auth::check()):
                        if(in_array($nav->home->home_id, Auth::user()->workwork()['home'])):

                            Session::put('home_id', $nav->home->home_id);

                        endif;
                    endif;

                endif;
            else:
                if($nav->home == "" && $nav->parent_nav != ""):

                    $home_id = "";

                    if(count($nav->parent_nav->homes->where('home_id', Session::get('home_id'))) > 0):

                        foreach($nav->parent_nav->homes->where('home_id', Session::get('home_id')) as $result):
                            $home_id = $result->home_id;
                        endforeach;

                    else:

                        foreach($nav->parent_nav->homes as $result):
                            $home_id = $result->home_id;
                        endforeach;
                    endif;

                elseif($nav->home != "" && $nav->parent_nav == ""):

                    $home_id = $nav->home->home_id;

                endif;

                if($home_id != ""):

                    if($home_id != Session::get('home_id')):
                        Session::put('home_id', $home_id);
                    endif;
                endif;
            endif;

            if($nav->form != ""):

                $form = $nav->form;

                $form_id = $nav->form->form_id;

                if($form->form != ""):
                    $form = $form->form;

                    if(count($form->columns) > 0):
                        $column = $form->columns;
                        $fields = $form->fields;
                    else:
                        $x = 1;
                    endif;
                else:
                    $x = 1;
                endif;
            else:
                $x = 1;
            endif;

            if($x != 0):
                $link = url('dashboard');
            endif;

        endif;

        return array(
            "x" => $x,
            // "form_id" => $form_id,
            "form" => $form,
            "link" => $link,
            "nav" => $nav,
            "home_id" => Session::get('home_id'),
            // "column" => $column,
        );
    }

    public static function groupBuilder($ajax, $form_id){

        $type = explode("/",$ajax);

        if(count($type) != 2):
            return [];
        endif;

        $mode = $type[0];
        $type = $type[1];


        $data = [];

        switch($mode):

            case 'fetchSubCategoryCategoryViaSearch':

                $category = Pbb::fetchParentCategory();

                foreach($category->where('form_id', $form_id)->where('type', $type) as $result):
                    // $array = array("title" => $result->category);

                    $child = [];

                    foreach($result->sub_categories as $result1):
                        $child[] = array("id" => $result1->id, "title" => $result1->category);
                    endforeach;

                    $data[] = array("id" => $result->id, "title" => $result->category, "children" => $child);

                endforeach;

            break;
        endswitch;

        return $data;
    }

    public static function formBuilder($id, $data, $form_id, $force_required, $query = NULL, $is_show = 0){

        $result = [];
        $result['view'] = "";
        $result['js'] = "";
        $data['required'] = "";

        if($force_required == 1):
            $data['required'] = 1;
            $data['hidden'] = 1;
        endif;

        switch($data->type):
            case 'text':

                $is_email = 0;

                $view = view('input.text', compact('data','is_email'));
                $result['view'] = "$view";
                
            break;
            case 'email':

                $is_email = 1;

                $view = view('input.text', compact('data','is_email'));
                $result['view'] = "$view";
                
            break;
            case 'number':

                $view = view('input.number', compact('data'));
                $result['view'] = "$view";
                
            break;
            case 'ckeditor':

                $view = view('input.ckeditor', compact('data'));
                $js = view('input.ckeditor_js', compact('data'));
                $result['view'] = "$view";
                $result['js'] = "$js";
                
            break;
            case 'textarea':

                $view = view('input.ckeditor', compact('data'));
                $result['view'] = "$view";
                
            break;
            case 'select_ajax':

                $modal = "";

                if(isset($data['modal'])):
                    $modal = $data['modal'];
                endif;
                if($force_required == 1):
                    $modal = 1;
                endif;

                $select = self::selectBuilder($data->ajax, $form_id);

                $view = view('input.select_ajax', compact('data','form_id','select'));
                $js = view('input.select_ajax_js', compact('data','form_id','modal','id'));
                $result['view'] = "$view";
                $result['js'] = "$js";
            break;

            case 'select_group':

                $modal = "";

                if(isset($data['modal'])):
                    $modal = $data['modal'];
                endif;
                if($force_required == 1):
                    $modal = 1;
                endif;

                $select = self::groupBuilder($data->ajax, $form_id);

                $view = view('input.select_group', compact('data','select'));
                $js = view('input.select_group_js', compact('data','form_id','modal','id'));
                $result['view'] = "$view";
                $result['js'] = "$js";
                
            break;
            case 'date':

                $view = view('input.date', compact('data','form_id'));
                $js = view('input.date_js', compact('data','form_id'));
                $result['view'] = "$view";
                $result['js'] = "$js";
                
            break;
            case 'label':

                $view = view('input.label', compact('data','form_id'));
                $result['view'] = "$view";
                $result['js'] = "";
                
            break;
            case 'file_upload':

                $view = view('input.file_upload', compact('data','form_id','query'));
                $js = view('input.file_upload_js', compact('data','form_id','query'));
                $result['view'] = "$view";
                $result['js'] = $js;
                
            break;
            case 'select_multi':

                $modal = "";

                if(isset($data['modal'])):
                    $modal = $data['modal'];
                endif;
                if($force_required == 1):
                    $modal = 1;
                endif;

                $select = self::selectBuilder($data->ajax, $form_id);

                $view = view('input.select_multi', compact('data','select'));
                $js = view('input.select_multi_js', compact('data','form_id','modal'));
                $result['view'] = "$view";
                $result['js'] = "$js";
            break;
            case 'lookup':

                if($data->ajax == "fetchUserViaSearch" || $data->ajax == "fetchUserNoAdminViaSearch"):

                    $view = view('input.lookup.employee', compact('data','form_id'));
                    $js = view('input.lookup.employee_js', compact('data','form_id'));
                    $result['view'] = "$view";
                    $result['js'] = $js;

                endif;
                
            break;
            case 'image_upload':

                $is_email = 0;

                $view = view('input.image_upload', compact('data'));
                $js = view('input.image_upload_js', compact('data'));
                $result['view'] = "$view";
                $result['js'] = $js;
                
            break;
            case 'color':

                $view = view('input.color', compact('data'));
                $js = view('input.color_js', compact('data'));
                $result['view'] = "$view";
                $result['js'] = $js;
                
            break;
            case 'switch':

                $is_email = 0;

                $view = view('input.switch', compact('data','is_email'));
                $result['view'] = "$view";
                
            break;
            case 'dateTime':

                $modal = "";

                if(isset($data['modal'])):
                    $modal = $data['modal'];
                endif;
                if($force_required == 1):
                    $modal = 1;
                endif;

                $view = view('input.date_time', compact('data','form_id','modal'));
                $js = view('input.date_time_js', compact('data','form_id','modal'));
                $result['view'] = "$view";
                $result['js'] = "$js";
                
            break;

            case 'dualist':

                $modal = "";

                $list = [];

                $value = [];

                $functions = "";
                $functions_ids = "";

                if($data->function_data == "fetchFunctions"):

                    $list = Pbb::fetchFunctions();

                    if($query != ""):
                        $value = $query->functions;
                    endif;

                    $check = self::buildDualListBoxArray($value, $list, $is_show, $data->keys, $data->display, $data->foreign_keys);

                    $functions = $check['list'];
                    $functions_ids = $check['text'];

                endif;

                if($data->function_data == "fetchUsers"):

                    $list = Pbb::fetchUserRaw();

                    if($query != ""):
                        $value = $query->members;
                    endif;

                    $check = self::buildDualListBoxArray($value, $list, $is_show, $data->keys, $data->display, $data->foreign_keys);

                    $functions = $check['list'];
                    $functions_ids = $check['text'];

                endif;

                if(isset($data['modal'])):
                    $modal = $data['modal'];
                endif;
                if($force_required == 1):
                    $modal = 1;
                endif;

                $view = view('input.dualist', compact('data','form_id','modal','functions','functions_ids'));
                $js = view('input.dualist_js', compact('data','form_id','modal','functions','functions_ids'));
                $result['view'] = "$view";
                $result['js'] = "$js";
                
            break;

            case 'custom':

                $modal = "";
                $is_show = 0;

                $form = Pbb::fetchFormViaId($form_id);

                if($form_id == 11):

                    $data->data = Pbb::fetchModules();

                endif;


                $view = view("input.custom.{$data->field_name}.view", compact('data','form_id','query', 'form','is_show'));
                $js = view("input.custom.{$data->field_name}.js", compact('data','form_id','query','id', 'form_id', 'modal'));
                $result['view'] = "$view";
                $result['js'] = "$js";

            break;

        endswitch;

        $result['id'] = $data['id'];
        $result['label'] = $data['label'];

        return $result;
    }

    //$query, $title, $this->form->fields

    public static function titleMaker($query,$title, $fields){
        $string = "[id]";

        if($query != ""):

            $title = str_replace($string, str_pad($query->id,6,"0",STR_PAD_LEFT), $title);

            if(isset($query['jo_number'])):
               $string = "[jo_number]";
               $title = str_replace($string, $query->jo_number, $title); 
            endif;

            foreach($fields as $result):

                $string = "[".$result->table_field_name."]";

                if(isset($query[$result->table_field_name])):

                    $data_value = $query[$result->table_field_name];

                    if($result->maxlength != ""):

                        if(strlen($query[$result->table_field_name]) > $result->maxlength):

                            $data_value = substr($query[$result->table_field_name], 0,$result->maxlength) . '...';
                        else:

                            $data_value = $query[$result->table_field_name];

                        endif;
                    endif;

                    if($result->table_field_name == "category_id"):
                        $category = Pbb::fetchCategoryViaId($query[$result->table_field_name]);

                        if($category != ""):
                            $data_value = $category->category;
                        endif;
                    endif;

                    if($result->table_field_name == "sub_category_id"):
                        $category = Pbb::fetchCategoryViaId($query[$result->table_field_name]);

                        if($category != ""):
                            $data_value = $category->category;
                        else:
                            $data_value = "";
                        endif;
                    endif;

                    $title = str_replace($string, $data_value, $title);

                else:

                    if($result->table_field_name == "sub_category_id"):

                        $string = "| [sub_category_id]";
                        $title = str_replace($string, "", $title);
                        
                    endif;
                endif;

            endforeach;

            $string = "[status]";

            if($query->status != ""):

                $title = str_replace($string, $query->status->status, $title);

            endif;

        else:

            return NULL;

        endif;

        return $title;
    }

    public static function selectBuilder($ajax, $form_id){


        $data = [];

        switch($ajax):

            case 'fetchWorkgroup':

                $workgroup = Pbb::fetchWorkgroup();

                foreach($workgroup as $result):

                    $data[] = array("id" => $result->id, "title" => $result->workgroup);

                endforeach;

            break;

            case 'fetchCategory':

                $category = Pbb::fetchCategory();

                foreach($category->whereNull('parent_category_id') as $result):

                    $data[] = array("id" => $result->id, "title" => $result->category);

                endforeach;

            break;

            case 'fetchSubCategory':

                $category = Pbb::fetchCategory();

                foreach($category->whereNotNull('parent_category_id') as $result):

                    $data[] = array("id" => $result->id, "title" => $result->category);

                endforeach;

            break;

            case 'fetchUsers':

                $users = Pbb::fetchUser();

                foreach($users->whereNotIn('id', [1]) as $result):

                    $data[] = array("id" => $result->id, "title" => $result->name.' ('.$result->username.')');

                endforeach;

            break;

            case 'fetchUsersRaw':

                $users = Pbb::fetchUserRaw();

                foreach($users->whereNotIn('id', [1]) as $result):

                    $data[] = array("id" => $result->id, "title" => $result->fullname);

                endforeach;

            break;

            case 'fetchOrganization':
            case 'fetchOrganizationViaSearch':

                $organization = Pbb::fetchOrganization();

                foreach($organization as $result):

                    $data[] = array("id" => $result->id, "title" => $result->code.' - '.$result->organization);

                endforeach;

            break;
            case 'fetchArchivedViaSearch':

                $database = Pbb::fetchArchived();

                foreach($database as $result):

                    $data[] = array("id" => $result->id, "title" => $result->system." : " . $result->database . " (".$result->host.")");

                endforeach;

            break;
        endswitch;

        return $data;
    }

    public static function defaultValueMaker($tabs, $query){

        foreach($tabs as $result):
            foreach($result->fields as $result1):

                if(isset($query[$result1->table_field_name])):

                    switch($result1->table_reference):
                        case 'user':

                            $data = Pbb::fetchUserViaId($query[$result1->table_field_name]);

                            if($result1->default_value == 'Auth::user()->'):

                                $result1->defalt_value = NULL;
                            else:

                                $result1->default_value = $data;

                            endif;
                        break;

                        case 'category':

                            $result1->default_value = Pbb::fetchCategoryViaId($query[$result1->table_field_name]);
                        break;

                        case 'reference_value':

                            $result1->default_value = Pbb::fetchReferenceValueViaId($query[$result1->table_field_name]);
                        break;

                        default:

                            $result1->default_value = $query[$result1->table_field_name];

                            if($result1->default_value == "0000-00-00 00:00:00"):
                                $result1->default_value = NULL;
                            endif;

                        break;

                    endswitch;

                    if($result1->type == 'date'):
                        // $result1->default_value = $result1->default_value != "" ? date("d-M-Y H:i", strtotime($result1->default_value)) : '-';
                    endif;

                    if($result1->type == 'dualist'):
                        $result1->default_value = $query[$result1->table_field_name];
                    endif;


                    if($result1->type == 'dateTime'):
                        $result1->default_value = $result1->default_value != "" ? date("Y-m-d H:i", strtotime($result1->default_value)) : '';
                    endif;

                    if(in_array($result1->type, ['select','select_ajax'])):

                        $test = self::selectBuilder($result1->ajax, NULL);
                        $test = collect($test);

                        $test_data = "";

                        $result1->default_value_id = $result1->default_value;

                        foreach($test->where('id', $result1->default_value) as $result):
                            $result1->default_value = $result['title'];
                        endforeach;
                    endif;

                else:

                    //means this is under user

                    switch($result1->table_reference):

                        case 'organization':

                            if($query->info != ""):
                                $result1->default_value = $query->info->organization_id;
                            endif;

                        break;

                    endswitch;

                endif;

            endforeach;
        endforeach;

        return $tabs;
    }

    public static function defaultFieldsValueMaker($result, $query){

        foreach($result as $result1):

            if(isset($query[$result1->table_field_name])):

                switch($result1->table_reference):
                    case 'user':

                        $data = Pbb::fetchUserViaId($query[$result1->table_field_name]);

                        if($result1->default_value == 'Auth::user()->id'):

                            $result1->defalt_value = NULL;
                        else:

                            $result1->default_value = $data;

                        endif;
                    break;

                    case 'category':

                        $result1->default_value = Pbb::fetchCategoryViaId($query[$result1->table_field_name]);
                    break;

                    case 'reference_value':

                        $result1->default_value = Pbb::fetchReferenceValueViaId($query[$result1->table_field_name]);
                    break;

                    default:

                        $result1->default_value = $query[$result1->table_field_name];

                        if($result1->default_value == "0000-00-00 00:00:00"):
                            $result1->default_value = NULL;
                        endif;

                    break;

                endswitch;

                if($result1->type == 'date'):
                    // $result1->default_value = $result1->default_value != "" ? date("d-M-Y H:i", strtotime($result1->default_value)) : '-';
                endif;


                if($result1->type == 'dateTime'):
                    $result1->default_value = $result1->default_value != "" ? date("Y-m-d H:i", strtotime($result1->default_value)) : '';
                endif;

            endif;

        endforeach;

        return $result;
    }

    

    public static function get_time_difference_php($created_time){
        date_default_timezone_set('Asia/Manila'); //Change as per your default time
        $str = strtotime($created_time);
        $today = strtotime(date('Y-m-d H:i:s'));

        // It returns the time difference in Seconds...
        $time_differnce = $today-$str;

        // To Calculate the time difference in Years...
        $years = 60*60*24*365;

        // To Calculate the time difference in Months...
        $months = 60*60*24*30;

        // To Calculate the time difference in Days...
        $days = 60*60*24;

        // To Calculate the time difference in Hours...
        $hours = 60*60;

        // To Calculate the time difference in Minutes...
        $minutes = 60;

        if(intval($time_differnce/$years) > 1)
        {
            return intval($time_differnce/$years)." years ago";
        }else if(intval($time_differnce/$years) > 0)
        {
            return intval($time_differnce/$years)." year ago";
        }else if(intval($time_differnce/$months) > 1)
        {
            return intval($time_differnce/$months)." months ago";
        }else if(intval(($time_differnce/$months)) > 0)
        {
            return intval(($time_differnce/$months))." month ago";
        }else if(intval(($time_differnce/$days)) > 1)
        {
            return intval(($time_differnce/$days))." days ago";
        }else if (intval(($time_differnce/$days)) > 0) 
        {
            return intval(($time_differnce/$days))." day ago";
        }else if (intval(($time_differnce/$hours)) > 1) 
        {
            return intval(($time_differnce/$hours))." hours ago";
        }else if (intval(($time_differnce/$hours)) > 0) 
        {
            return intval(($time_differnce/$hours))." hour ago";
        }else if (intval(($time_differnce/$minutes)) > 1) 
        {
            return intval(($time_differnce/$minutes))." minutes ago";
        }else if (intval(($time_differnce/$minutes)) > 0) 
        {
            return intval(($time_differnce/$minutes))." minute ago";
        }else if (intval(($time_differnce)) > 1) 
        {
            return intval(($time_differnce))." seconds ago";
        }else
        {
            return "few seconds ago";
        }
    }

    public static function buildDepartmentInfo($info){

        $department_array = array();

        if($info != ""):

            if($info->organization != ""):
                $department = "";

                $organization = $info->organization;

                if($organization->code != ""):
                    $department .= $organization->code." - ";
                endif;

                $department .= $organization->organization;

                if($department != ""):
                    array_push($department_array, $department);
                endif;


                if($organization->parent_org_group != ""):

                    $parent_organization = $organization->parent_org_group;

                    if($parent_organization->code != ""):
                        $department = $parent_organization->code." - ";
                    endif;

                    $department .= $parent_organization->organization;

                    if($department != ""):
                        array_push($department_array, $department);
                    endif;

                endif;
            endif;
            
        endif;

        return $department = implode(" | ", $department_array);
    }

    public static function fetchRecord($form_id, $record_id){
        $check = "";

        switch($form_id):

            case 8:
                $check = Pbb::fetchUserViaId($record_id);
            break;

            case 10:
                $check = Pbb::fetchLibraryViaId($record_id);
            break;

            case 11:
                $check = Pbb::fetchRoleViaId($record_id);
            break;

            case 13:
                $check = Pbb::fetchModuleViaId($record_id);
            break;

            case 23:
                $check = Pbb::fetchOrganizationViaId($record_id);
            break;

            case 25:
                $check = Pbb::fetchPositionLevelViaId($record_id);
            break;

        endswitch;

        return $check;
    }

    public static function updateRecordSla($form_id, $record_id){
        $check = "";

        switch($form_id):
            case 1:
                // Auto SLA
                $query = DB::select("
                    UPDATE
                    `it_request` a
                    INNER JOIN 
                    category b ON b.id = a.sub_category_id AND a.deleted_at IS NULL AND b.deleted_at IS NULL
                    INNER JOIN category_tat c ON c.category_id = b.id AND c.type_id = a.type_id AND c.deleted_at IS NULL
                    SET a.sla = LEFT(ADDTIME(a.created_at, CONCAT(LPAD(c.tat_days,LENGTH(c.tat_days),'0'),' ',LPAD(c.tat_hours,2,'0'),':',LPAD(c.tat_minutes,2,'0'),':',LPAD(c.tat_second,2,'0'))),19)
                    WHERE a.id = $record_id AND (
                        a.sla IS NULL 
                        -- OR a.sla != LEFT(ADDTIME(a.created_at, CONCAT(LPAD(c.tat_days,LENGTH(c.tat_days),'0'),' ',LPAD(c.tat_hours,2,'0'),':',LPAD(c.tat_minutes,2,'0'),':',LPAD(c.tat_second,2,'0'))),19)
                        )
                ");
            break;

        endswitch;

        return self::fetchRecord($form_id, $record_id);
    }

    public static function addRecord($data, $fields, $form_id, $status_id){

        $check = "";

        switch($form_id):
            // case 1:
            //     $check = Pbb::addItRequest($data, $fields, $form_id, $status_id);
            // break;

            // case 22:
            //     $check = Pbb::addUsers($data, $fields, $form_id, $status_id);
            // break;

            // case 23:
            //     $check = Pbb::addOrganization($data, $fields, $form_id, $status_id);
            // break;

            // case 25:
            //     $check = Pbb::addPositionLevel($data, $fields, $form_id, $status_id);
            // break;

            // case 28:
            //     $check = Pbb::addItProjects($data, $fields, $form_id, $status_id);
            // break;

            // case 29:
            //     $check = Pbb::addBranchRequest($data, $fields, $form_id, $status_id);
            // break;

            case 10:
                return $check = Pbb::addLibrary($data, $fields, $form_id, $status_id);
            break;

            case 11:
                return $check = Pbb::addRole($data, $fields, $form_id, $status_id);
            break;

            case 13:
                return $check = Pbb::addModule($data, $fields, $form_id, $status_id);
            break;
        endswitch;

        return $check;
    }

    public static function addUser($data, $fields, $form_id, $status_id){

        $datas['created_by'] = Auth::user()->id;
        // $datas['current_status_id'] = $status_id;

        $id = "";

        foreach($fields as $result):
            if(isset($data[$result->field_name])):
                $datas[$result->table_field_name] = $data[$result->field_name];
            endif;
        endforeach;

        $query = User::create($datas);

        $record_id = $query->id;

        self::addStatusHistory($form_id, $record_id, NULL, NULL, $status_id, NULL, NULL);

        return $query;
    }

    public static function changeStatus($data, $form_id, $record_id, $form){

        $ids = explode(",",$data['required_fields']);

        $fields = Pbb::fetchFormFieldsViaIds($ids);

        $status_next_id = NULL;
        $prev_created_at = NULL;

        $record = self::fetchRecord($form_id, $record_id);

        foreach($record->status_history_desc->where('form_id', $form_id) as $result):
            $prev_created_at = $result->created_at;
            break;
        endforeach;

        if($record->current_status_id == $data['prev_status_id']):

            $array_record = collect($record);

            if($record == ""):
                return array("success" => "No", "message" => "Record not found");
            endif;

            $status = Pbb::fetchStatusViaId($data['status_id']);

            if($status == ""):
                return array("success" => "No", "message" => "Status not found");
            endif;

            // $status_required_field = $status->required_fields;

            $status_next = Pbb::fetchStatusNextViaIds($data['prev_status_id'], $data['status_id']);

            if($status_next != ""):
                $status_next_id = $status_next->id;

                $remarks = NULL;

                if(isset($data['remarks'])):
                    $remarks = $data['remarks'];
                endif;

                // $form = Pbb::fetchFormViaId($form_id);

                $change_status = (object)array(
                    "table_field_name" => "current_status_id", 
                    "field_name" => "status_id",
                    "type" => "number"
                );

                $field[] = $change_status;

                $fields[] = $change_status;

                if($record->child_record != ""):

                    foreach($record->child_record as $result):

                        $current_status_id1 = $result->current_status_id;

                        $status = Pbb::fetchStatusViaId($result->current_status_id);

                        if($status->tag != 'CLOSE' && $status->tag != 'SEMI-CLOSE'):

                            if($current_status_id1 != $data['status_id']):

                                $status_next_id1 = NULL;
                                $prev_created_at1 = NULL;

                                foreach($result->status_history_desc->where('form_id', $form_id) as $result1):
                                    $prev_created_at1 = $result1->created_at;
                                    break;
                                endforeach;

                                $status_next_query = Pbb::fetchStatusNextViaIds($result->current_status_id, $data['status_id']);

                                if($status_next_query != ""):
                                    $status_next_id1 = $status_next_query->id;

                                    Pbb::updateRecord($data, $fields, $result, $form_id, $form);

                                    Pbb::addStatusHistory($form_id, $result->id, $prev_created_at1, $current_status_id1, $data['status_id'], $remarks, $status_next_id1);

                                    $result->modified_by = Auth::user()->id;
                                    $result->modified_at = date("Y-m-d H:i:s");
                                    $result->save();

                                endif;

                            endif;

                        endif;

                    endforeach;

                endif;

                Pbb::updateRecord($data, $fields, $record, $form_id, $form);

                $record->modified_by = Auth::user()->id;
                $record->modified_at = date("Y-m-d H:i:s");
                $record->save();

                Pbb::addStatusHistory($form_id, $record_id, $prev_created_at, $data['prev_status_id'], $data['status_id'], $remarks, $status_next_id);

                $notif = "Record # <b>{$record_id}</b> has been successfully been <b>{$status->status}</b>";

                return array("success" => "Yes", "message" => $notif);

            else:

                return array("success" => "No", "message" => "Invalid Next Status");

            endif;

        else:

            $notif = "Record # <b>{$record_id}</b> already updated by Someone else";

            return array("success" => "No", "message" => $notif);

        endif;
    }

    public static function captureWorkgroupIds($query, $array){

        foreach($query as $result):
            if($result->workgroup != ""):
                array_push($array,$result->workgroup_id);
            endif;
        endforeach;

        return $array;

    }

    public static function fetchWorkgroupAccess($user){

        $workgroup_ids = array();
        $workgroup_ids = self::captureWorkgroupIds($user->workgroups,$workgroup_ids);

        if($user->info != ""):
            $workgroup_ids = self::captureWorkgroupIds($user->info->organization_workgroups,$workgroup_ids);

            if($user->info->organization != ""):

                if($user->info->organization->parent_org_group != ""):

                    $workgroup_ids = self::captureWorkgroupIds($user->info->organization->parent_org_group->workgroups,$workgroup_ids);
                endif;

            endif;

            if($user->info->position != ""):

                $workgroup_ids = self::captureWorkgroupIds($user->info->position->workgroups,$workgroup_ids);
                
            endif;

        endif;

        $workgroup_ids = self::captureWorkgroupIds(Pbb::fetchOrganizationWorkgroupForAll(),$workgroup_ids);

        $home = array();
        $nav = array();
        $function = array();
        $form = array();
        $status = array();
        $category = array();
        $category_resolver = array();
        $category_approver = array();

        $query = Pbb::fetchWorkgroupViaIds($workgroup_ids);

        foreach($query as $result):

            $resolver = Pbb::fetchAllResolverId($result->function);
            $approver = Pbb::fetchAllApproverId($result->function);

            if(count($resolver) != 0):
                $category_resolver = self::extractArray($category_resolver, $result->category);
            endif;

            if(count($approver) != 0):
                $category_approver = self::extractArray($category_approver, $result->category);
            endif;

            $home = self::extractArray($home, $result->home);
            $nav = self::extractArray($nav, $result->nav);
            $function = self::extractArray($function, $result->function);
            $form = self::extractArray($form, $result->form);
            $status = self::extractArray($status, $result->status);
            $category = self::extractArray($category, $result->category);
            


        endforeach;

        return array(
            "home" => array_flip(array_flip($home)),
            "nav" => array_flip(array_flip($nav)),
            "function" => array_flip(array_flip($function)),
            "form" => array_flip(array_flip($form)),
            "status" => array_flip(array_flip($status)),
            "category" => array_flip(array_flip($category)),
            "category_resolver" => array_flip(array_flip($category_resolver)),
            "category_approver" => array_flip(array_flip($category_approver))
        );

    }

    public static function extractArray($array, $data){
        foreach(explode(",",$data) as $result):
            if($result != ""):
                array_push($array, $result);
            endif;
        endforeach;

        return $array;
    }

    public static function filter_mydate($s) {
        if (preg_match('@^(\d\d\d\d)-(\d\d)-(\d\d)$@', $s, $m) == false) {
            return NULL;
        }
        if (checkdate($m[2], $m[3], $m[1]) == false) {
            return NULL;
        }

        return $s;
    }

    public static function secondsToTime($seconds) {
        $dtF = new \DateTime('@0');
        $dtT = new \DateTime("@$seconds");
        // return $dtF->diff($dtT)->format('%a days, %h hours, %i minutes and %s seconds');

        return array(
            "day" =>$dtF->diff($dtT)->format('%a'),
            "hour" =>$dtF->diff($dtT)->format('%h'),
            "minute" =>$dtF->diff($dtT)->format('%i'),
            "second" =>$dtF->diff($dtT)->format('%s')
        );
    }

    public static function dateDiffToSeconds($start, $end){
        $start  = new Carbon($start);

        if($end == ""):
            return 0;
        endif;

        $end    = new Carbon($end);

        return $start->diffInSeconds($end);
    }

    public static function checkQueue($form_id, $query){

        $category_id = NULL;
        $sub_category_id = NULL;
        $requestor_id = NULL;
        $resolver_id = NULL;
        $organization_id = NULL;
        $status_id = NULL;
        $id = NULL;

        $x = 0;

        if($form_id != ""):

            $form = Pbb::fetchFormViaId($form_id);

            if($query != ""):

                $id = $query->id;

               if(in_array($form->id,[1,28,29])):
                   $title = $query->title;
                endif;

                if($query->category != ""):
                    $category_id = $query->category_id;
                endif;

                if($query->sub_category != ""):
                    $sub_category_id = $query->sub_category_id;
                endif;

                if($query->organization != ""):
                    $organization_id = $query->organization_id;
                    $where_org = " AND (a.organization_id = {$organization_id} OR a.parent_organization_id = {$organization_id})";
                else:
                    $where_org = " AND (a.organization_id = b.organization_id OR a.parent_organization_id = b.organization_id)";
                endif;

                if($query->requestor_organzation != ""):
                    $organization_id = $query->requestor_organzation_id;
                endif;

                if($query->requestor != ""):
                    $requestor_id = $query->requestor_id;
                    $where_requestor = "AND a.user_id != {$requestor_id}";
                else:
                    $where_requestor = "AND 1=1";
                endif;

                if($query->resolver != ""):
                    $resolver_id = $query->resolver_id;
                endif;

                if($query->status != ""):
                    $status_id = $query->current_status_id;
                endif;

                $check = Pbb::fetchSingleQueueViaIds($form_id, $id);

                if($check == "" && $x != 3):

                    $x = 1;

                else:

                $sql  = "
                    SELECT DISTINCT b.id FROM
                        (SELECT a.* FROM
                        (SELECT DISTINCT b.user_id, b.position_id, b.organization_id, b.parent_organization_id
                        FROM
                            (
                            SELECT
                                b.id,
                                b.workgroup,
                                b.`function`,
                                b.`status`,
                                e.user_id,
                                NULL AS position_id,
                                NULL AS organization_id
                            FROM
                                ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                AND c.`function` = 'CHANGE STATUS'
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON NOT FIND_IN_SET( d.id, b.`function` ) 
                                AND d.`function` = 'RESOLVER'
                                INNER JOIN user_workgroup e ON b.id = e.workgroup_id 
                                AND e.deleted_at IS NULL UNION ALL
                            SELECT
                                b.id,
                                b.workgroup,
                                b.`function`,
                                b.`status`,
                                NULL AS user_id,
                                e.position_id,
                                NULL organization_id
                            FROM
                                ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                AND c.`function` = 'CHANGE STATUS'
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON NOT FIND_IN_SET( d.id, b.`function` ) 
                                AND d.`function` = 'RESOLVER'
                                INNER JOIN position_workgroup e ON b.id = e.workgroup_id 
                                AND e.deleted_at IS NULL UNION ALL
                            SELECT
                                b.id,
                                b.workgroup,
                                b.`function`,
                                b.`status`,
                                NULL AS user_id,
                                NULL AS position_id,
                                e.organization_id
                            FROM
                                ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                AND c.`function` = 'CHANGE STATUS'
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON NOT FIND_IN_SET( d.id, b.`function` ) 
                                AND d.`function` = 'RESOLVER'
                                INNER JOIN organization_workgroup e ON b.id = e.workgroup_id 
                                AND e.deleted_at IS NULL
                            ) AS a
                            INNER JOIN (
                            SELECT
                                a.id AS user_id,
                                b.position_id,
                                b.organization_id,
                                d.parent_organization_id 
                            FROM
                                ( SELECT * FROM users WHERE deleted_at IS NULL ) AS a
                                LEFT JOIN ( SELECT * FROM user_info WHERE deleted_at IS NULL ) AS b ON b.user_id = a.id
                                LEFT JOIN ( SELECT * FROM organization WHERE deleted_at IS NULL ) AS d ON b.organization_id = d.id 
                            ) AS b ON 1 = 1 ) as a
                        WHERE a.organization_id NOT IN
                        (
                            SELECT DISTINCT
                                e.organization_id
                                    FROM
                                        ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                        INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                        INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                        AND c.`function` = 'CHANGE STATUS'
                                        INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON FIND_IN_SET( d.id, b.`function` ) 
                                        AND d.`function` = 'RESOLVER'
                                        INNER JOIN organization_workgroup e ON b.id = e.workgroup_id 
                                        AND e.deleted_at IS NULL
                        ) 
                        AND
                        a.parent_organization_id NOT IN
                        (
                            SELECT DISTINCT
                                e.organization_id
                                    FROM
                                        ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                        INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                        INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                        AND c.`function` = 'CHANGE STATUS'
                                        INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON FIND_IN_SET( d.id, b.`function` ) 
                                        AND d.`function` = 'RESOLVER'
                                        INNER JOIN organization_workgroup e ON b.id = e.workgroup_id 
                                        AND e.deleted_at IS NULL
                        ) 
                        AND 
                        user_id NOT IN 
                        (
                            SELECT
                                    e.user_id 
                                FROM
                                    ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                    INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                    INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                    AND c.`function` = 'CHANGE STATUS'
                                    INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON FIND_IN_SET( d.id, b.`function` ) 
                                    AND d.`function` = 'RESOLVER'
                                    INNER JOIN user_workgroup e ON b.id = e.workgroup_id 
                                    AND e.deleted_at IS NULL 
                            )
                            AND a.position_id NOT IN (
                                SELECT
                                    e.position_id
                                FROM
                                    ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = {$form_id} ) AS b
                                    INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                    INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                    AND c.`function` = 'CHANGE STATUS'
                                    INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON FIND_IN_SET( d.id, b.`function` ) 
                                    AND d.`function` = 'RESOLVER'
                                    INNER JOIN position_workgroup e ON b.id = e.workgroup_id 
                                    AND e.deleted_at IS NULL 
                            )
                        ) as a
                        LEFT JOIN
                        (SELECT * FROM queue WHERE deleted_at IS NULL AND form_id = {$form_id} AND record_id = {$id}) as b ON b.user_id = a.user_id
                         WHERE a.user_id IS NOT NULL 
                         AND b.id IS NOT NULL 
                        {$where_org} GROUP BY b.id";

                    $result = DB::select($sql);

                    //check missing
                    $check = Pbb::fetchMissingQueueViaIds($result, $form_id, $id);

                    foreach($check as $result):
                        $result->delete();
                    endforeach;

                    $check = Pbb::fetchQueueViaIds($form_id, $id);

                    foreach($check as $result):

                            $result->current_status_id = $status_id;
                            $result->organization_id = $organization_id;
                            $result->category_id = $category_id;
                            $result->title = $title;
                            $result->sub_category_id = $sub_category_id;
                            $result->resolver_id = $resolver_id;
                            $result->requestor_id = $requestor_id;
                            $result->edited_by = $query->updated_by ?? $query->created_by;
                            $result->edited_at = $query->updated_at ?? $query->created_at;
                            $result->change_status_by = $query->modified_by ?? $query->created_by;
                            $result->change_status_at = $query->modified_at ?? $query->created_at;
                            $result->requestor_id = $requestor_id;
                            $result->save();

                    endforeach;

                    // if($x != 3):

                        $x = 2;

                    // endif;

                endif;

                $sql  = "
                    SELECT DISTINCT a.user_id FROM
                        (SELECT a.* FROM
                        (SELECT DISTINCT b.user_id, b.position_id, b.organization_id, b.parent_organization_id
                        FROM
                            (
                            SELECT
                                b.id,
                                b.workgroup,
                                b.`function`,
                                b.`status`,
                                e.user_id,
                                NULL AS position_id,
                                NULL AS organization_id
                            FROM
                                ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                AND c.`function` = 'CHANGE STATUS'
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON NOT FIND_IN_SET( d.id, b.`function` ) 
                                AND d.`function` = 'RESOLVER'
                                INNER JOIN user_workgroup e ON b.id = e.workgroup_id 
                                AND e.deleted_at IS NULL UNION ALL
                            SELECT
                                b.id,
                                b.workgroup,
                                b.`function`,
                                b.`status`,
                                NULL AS user_id,
                                e.position_id,
                                NULL organization_id
                            FROM
                                ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                AND c.`function` = 'CHANGE STATUS'
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON NOT FIND_IN_SET( d.id, b.`function` ) 
                                AND d.`function` = 'RESOLVER'
                                INNER JOIN position_workgroup e ON b.id = e.workgroup_id 
                                AND e.deleted_at IS NULL UNION ALL
                            SELECT
                                b.id,
                                b.workgroup,
                                b.`function`,
                                b.`status`,
                                NULL AS user_id,
                                NULL AS position_id,
                                e.organization_id
                            FROM
                                ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                AND c.`function` = 'CHANGE STATUS'
                                INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON NOT FIND_IN_SET( d.id, b.`function` ) 
                                AND d.`function` = 'RESOLVER'
                                INNER JOIN organization_workgroup e ON b.id = e.workgroup_id 
                                AND e.deleted_at IS NULL
                            ) AS a
                            INNER JOIN (
                            SELECT
                                a.id AS user_id,
                                b.position_id,
                                b.organization_id,
                                d.parent_organization_id 
                            FROM
                                ( SELECT * FROM users WHERE deleted_at IS NULL ) AS a
                                LEFT JOIN ( SELECT * FROM user_info WHERE deleted_at IS NULL ) AS b ON b.user_id = a.id
                                LEFT JOIN ( SELECT * FROM organization WHERE deleted_at IS NULL ) AS d ON b.organization_id = d.id 
                            ) AS b ON 1 = 1 ) as a
                        WHERE a.organization_id NOT IN
                        (
                            SELECT DISTINCT
                                e.organization_id
                                    FROM
                                        ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                        INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                        INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                        AND c.`function` = 'CHANGE STATUS'
                                        INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON FIND_IN_SET( d.id, b.`function` ) 
                                        AND d.`function` = 'RESOLVER'
                                        INNER JOIN organization_workgroup e ON b.id = e.workgroup_id 
                                        AND e.deleted_at IS NULL
                        ) 
                        AND
                        a.parent_organization_id NOT IN
                        (
                            SELECT DISTINCT
                                e.organization_id
                                    FROM
                                        ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                        INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                        INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                        AND c.`function` = 'CHANGE STATUS'
                                        INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON FIND_IN_SET( d.id, b.`function` ) 
                                        AND d.`function` = 'RESOLVER'
                                        INNER JOIN organization_workgroup e ON b.id = e.workgroup_id 
                                        AND e.deleted_at IS NULL
                        ) 
                        AND 
                        user_id NOT IN 
                        (
                            SELECT
                                    e.user_id 
                                FROM
                                    ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = 1 ) AS b
                                    INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                    INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                    AND c.`function` = 'CHANGE STATUS'
                                    INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON FIND_IN_SET( d.id, b.`function` ) 
                                    AND d.`function` = 'RESOLVER'
                                    INNER JOIN user_workgroup e ON b.id = e.workgroup_id 
                                    AND e.deleted_at IS NULL 
                            )
                            AND a.position_id NOT IN (
                                SELECT
                                    e.position_id
                                FROM
                                    ( SELECT * FROM workgroup WHERE deleted_at IS NULL AND FIND_IN_SET( {$form_id}, form ) AND is_active = {$form_id} ) AS b
                                    INNER JOIN ( SELECT * FROM `status_next` WHERE status_id = {$status_id} AND deleted_at IS NULL ) AS a ON FIND_IN_SET( a.next_status_id, b.`status` )
                                    INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS c ON FIND_IN_SET( c.id, b.`function` ) 
                                    AND c.`function` = 'CHANGE STATUS'
                                    INNER JOIN ( SELECT * FROM form_function WHERE form_id = {$form_id} AND deleted_at IS NULL ) AS d ON FIND_IN_SET( d.id, b.`function` ) 
                                    AND d.`function` = 'RESOLVER'
                                    INNER JOIN position_workgroup e ON b.id = e.workgroup_id 
                                    AND e.deleted_at IS NULL 
                            )
                        ) as a
                        LEFT JOIN
                        (SELECT * FROM queue WHERE deleted_at IS NULL AND form_id = {$form_id} AND record_id = {$id}) as b ON b.user_id = a.user_id
                         WHERE a.user_id IS NOT NULL 
                         AND (b.id IS NULL)
                        {$where_requestor}
                        {$where_org} GROUP BY a.user_id";

                    $result = DB::select($sql);

                    foreach($result as $result1):
                        $result2 = array();

                            $queue = Pbb::newQueue();
                            $queue->form_id =  $form_id;
                            $queue->record_id =  $id;
                            $queue->title =  $title;
                            $queue->category_id =  $category_id;
                            $queue->sub_category_id =  $sub_category_id;
                            $queue->requestor_id =  $requestor_id;
                            $queue->resolver_id =   $resolver_id;
                            $queue->user_id =   $result1->user_id;
                            $queue->current_status_id =  $status_id;
                            $queue->organization_id =  $organization_id;
                            $queue->edited_by = $query->updated_by ?? $query->created_by;
                            $queue->edited_at = $query->updated_at ?? $query->created_at;
                            $queue->change_status_by = $query->modified_by ?? $query->created_by;
                            $queue->change_status_at = $query->modified_at ?? $query->created_at;

                            $result2[] = $queue;

                            if($x != 0):
                                Pbb::addQueueBulk($result2);
                            endif;

                    endforeach;

                    $result2 = array();

                    if($x == 1):

                            $queue = Pbb::newQueue();
                            $queue->form_id =  $form_id;
                            $queue->record_id =  $id;
                            $queue->title =  $title;
                            $queue->category_id =  $category_id;
                            $queue->sub_category_id =  $sub_category_id;
                            $queue->requestor_id =  $requestor_id;
                            $queue->resolver_id =   $resolver_id;
                            $queue->user_id =   NULL;
                            $queue->current_status_id =  $status_id;
                            $queue->organization_id =  $organization_id;
                            $queue->edited_by = $query->updated_by ?? $query->created_by;
                            $queue->edited_at = $query->updated_at ?? $query->created_at;
                            $queue->change_status_by = $query->modified_by ?? $query->created_by;
                            $queue->change_status_at = $query->modified_at ?? $query->created_at;

                            $result2[] = $queue;

                    endif;

                    if($x != 0):

                        Pbb::addQueueBulk($result2);

                    endif;

            endif;

        endif;
    }

    public static function tokenChecker($token){
        self::updateToken();

       $query = Pbb::fetchToken();
        if(count($query->where('token', $token)) == 0):
            return abort(404);

            // return 404; die();

            // $res = array(
            //     'data'=> '',
            //     'response' => 404
            // );

            // return json_encode($res);
        endif;
    }

    public static function updateToken(){
        // $query = Pbb::fetchExpiredToken();

        $query = [];

        foreach($query as $result):

            $check = Pbb::checkExistingToken($result->system);
            if($check == ""):
                $token = $result->replicate();
                $token->token = hash("sha256", $token->system.date("m/d/Y"));
                $token->created_at = date("Y-m-d H:i:s");
                $token->save();
            endif;
            
            $result->system .= ' (DELETED)';
            $result->save();
            $result->delete();
        endforeach;

        $query = Pbb::fetchToken();

        foreach($query as $result):
            $result->token = hash("sha256", $result->system.date("m/d/Y"));
            $result->save();
        endforeach;

    }

    public static function buildTaskModule($form_id){

        $form = Pbb::fetchFormViaId(18); // 18 is task form

        $column = $form->columns;


        return view("components.table", compact('form', 'form_id', 'column'));
    }

    public static function starMarker($rating){


        $html = "";

        for($x = 0; $x < $rating; $x++):
            $html .= '<i class="fas fa-star"></i>';
        endfor;

        for($x = 0; $x < 5 - $rating; $x++):
            $html .= '<i class="far fa-star"></i>';
        endfor;

        return $html;

    }

    public static function base64_to_file($base64_string, $output_file, $post_id, $path, $ext) {
        $base64_string;
        $file = explode(',', $base64_string);
        $file = $file[1];
        $fileName = Str::random(20).'.'.$ext;
        $path = public_path().$path. $fileName;
        \File::put($path, base64_decode($file));

        return $fileName;
    }

    public static function fetchColorHex(){
        return array(
            "primary" => "#2c7be5",
            "secondary" => "#748194",
            "success" => "#00d27a",
            "warning" => "#00d27a",
            "danger" => "#e63757",
            "dark" => "#0b1727",
            "linkedin" => "#0077b5",
            "info" => "#0dcaf0",
            "warning" => "#ffc107",
            "facebook" => "#3c5a99",
            "google-plus" => "#b13c2e",
            "twitter" => "#1da1f2",
            "github" => "#333333",
            "youtube" => "#ff0001",
        );
    }

    public static function dateRangeBrokeDown($date){
        $date = explode(" to ", $date);

        $data = [];

        if(count($date)  == 2):
            $data['start_date'] = $date[0];
            $data['end_date'] = $date[1];
        else:

            $data['start_date'] = $date[0];
            $data['end_date'] = $date[0];

        endif;

        return $data;
    }

    public static function ItRequestKpi($data, $where){

        $start_date = $data['start_date'] == '' ? date('Y-m-d') : $data['start_date'];
        $end_date = $data['end_date'] == '' ? date('Y-m-d') : $data['end_date'];

        $ticket_by_status = Pbb::fetchItRequestStatus($start_date, $end_date, $where);
        $ticket_service_type = Pbb::fetchItRequestServiceType($start_date, $end_date,$where);
        $sla_compliance_result = Pbb::fetchItRequestSlaCompliance($start_date, $end_date, $where);
        $ticket_origin = Pbb::fetchItRequestOrigin($start_date, $end_date, $where);
        $ticket_count_ave_result = Pbb::fetchItRequestCountAve($start_date, $end_date, $where);
        $ticket_category = Pbb::fetchItRequestCategory($start_date, $end_date, $where);
        $ticket_distribution = [];
        // $ticket_distribution = Pbb::fetchItRequestDistribution($start_date, $end_date);
        $ticket_open_hour_spent_month = Pbb::fetchItRequestTicketOpenHourSpentMonth($start_date, $end_date, $where);

        $sla_compliance['pass'] = 0;
        $sla_compliance['fail'] = 0;
        $sla_compliance['no_sla'] = 0;

        $ticket_count_ave['support'] = 0;
        $ticket_count_ave['ticket'] = 0;
        $ticket_count_ave['ave_ticket'] = 0;

        foreach($sla_compliance_result as $sla_compliance1):
            $sla_compliance['pass'] = $sla_compliance1->pass ?? 0;
            $sla_compliance['no_sla'] = $sla_compliance1->no_sla ?? 0;
            $sla_compliance['fail'] = $sla_compliance1->fail ?? 0;
        endforeach;

        foreach($ticket_count_ave_result as $ticket_count_ave1):
            $ticket_count_ave['support'] = $ticket_count_ave1->support ?? 0;
            $ticket_count_ave['ticket'] = $ticket_count_ave1->ticket ?? 0;
            $ticket_count_ave['ave_ticket'] = $ticket_count_ave1->ave_ticket ?? 0;
        endforeach;

        return view('kpi.it_request', compact('ticket_by_status','sla_compliance','ticket_service_type','ticket_origin','ticket_count_ave','ticket_category','ticket_distribution','ticket_open_hour_spent_month'));
    }

    public static function assignToTask($data){

        $check = Pbb::fetchTaskAssigneeViaIds($data['task_id'], $data['user_id']);

        $view = "";

        if($check == ""):

            $check = Pbb::addTaskAssignee($data);

            $id = $data['task_id'];

            Pbb::addTaskActivityLogs($id, 'Assigned', NULL, NULL, NULL, NULL, $data['user_id'], NULL);

            $assigned = $check->assigned;
            $view = view('components.assign_block', compact('assigned','id'));

        endif;

        $assignee_ids = array();

        if($check->task != ""):
            foreach($check->task->assignee as $result):
                array_push($assignee_ids, $result->user_id);
            endforeach;
        endif;

        return array(
            "assign_detail" => $check,
            "assignee" => implode(",",$assignee_ids),
            "view" => "$view"
        );

    }

}