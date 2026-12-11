<?php
namespace App\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\URL;
use App\Models\Model\SuperAdmin\Menu\Nav;
use App\Models\Model\SuperAdmin\Member\MemberCategory;
class TreeHelper{

    public static $level = 0;
    private static $option_array = array();
    private static $id_array = array();
    public static $result = null;
    public static $results = null;
    public static $resultActivity = null;
    public static function selectOptions($table, $base_id, $id = null, $terms = NULL, $order_by = NULL, $order = NULL) {
        if (!$terms)
            $terms = '1=1';
        if ($id) {
            $models = DB::table($table)
                ->where('id', '!=', $id)
                ->where('parent_id', $base_id)
                ->whereRaw($terms)
                ->orderBy($order_by, $order)
                ->get(array('id', 'parent_id', 'title'));
        } else {

            $models = DB::table($table)
                ->where('parent_id', $base_id)
                ->whereRaw($terms)
                ->orderBy($order_by, $order)
                ->get(array('id', 'parent_id', 'title'));
        }
        if (sizeof($models) > 0) {
            foreach ($models as $m) {
                $title_prefix = TreeHelper::getTitlePrefix(self::$level);
                self::$option_array[$m->id] = $title_prefix . $m->title;
                $childs = DB::table($table)
                    ->where('parent_id', $m->id)
                    ->whereRaw($terms)
                    ->orderBy($order_by, $order)
                    ->get(array('id', 'parent_id', 'title'));

                if (sizeof($childs) > 0) {
                    self::$level++;
                    TreeHelper::selectOptions($table, $m->id, $id, $terms, $order_by, $order);
                    self::$level--;
                }
            }
            return self::$option_array;
        } else {
            return array();
        }
    }

    public static function checkbox($name, $checkeds, $table, $base_id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) {
//        dd($checkeds);
        if (!$terms)
            $terms = '1=1';
        $models = DB::table($table)
            ->where('parent_id', $base_id)
            ->whereRaw($terms)
            ->orderBy($order_by, $order)
            ->get();

        if (sizeof($models) > 0) {
            self::$result .= '<ul>';
            foreach ($models as $m) {

                $childs = DB::table($table)
                    ->where('parent_id', $m->id)
                    ->whereRaw($terms)
                    ->orderBy($order_by, $order)
                    ->get(array('id'));
                $checked =in_array($m->id, $checkeds) ? 'checked' : '';
                self::$result .= "<li>";
                if (sizeof($childs) > 0) {
                    self::$result .= '<input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="custom-control-input" id="'.$m->slug.'" '.$checked.'>
                                        <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                    TreeHelper::checkbox($name, $checkeds, $table, $m->id, $terms, $order_by, $order);
                } else {
                    self::$result .= '<input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="custom-control-input" id="'.$m->slug.'" '.$checked.'>
                                        <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                }
                self::$result .= '</li>';
            }
            self::$result .= '</ul>';
        }
        return self::$result;
    }
    public static function checkboxCat($name, $checkeds, $table, $base_id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) {
//        dd($checkeds);
        if (!$terms)
            $terms = '1=1';
        $models = DB::table($table)
            ->where('parent_id', $base_id)
            ->whereRaw($terms)
            ->orderBy($order_by, $order)
            ->get();

        if (sizeof($models) > 0) {
            self::$results .= '<ul>';
            foreach ($models as $m) {

                $childs = DB::table($table)
                    ->where('parent_id', $m->id)
                    ->whereRaw($terms)
                    ->orderBy($order_by, $order)
                    ->get(array('id'));
                $checked =in_array($m->id, $checkeds) ? 'checked' : '';
                self::$results .= "<li>";
                if (sizeof($childs) > 0) {
                    self::$results .= '<input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="custom-control-input" id="'.$m->slug.'" '.$checked.'>
                                        <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                    TreeHelper::checkboxCat($name, $checkeds, $table, $m->id, $terms, $order_by, $order);
                } else {
                    self::$results .= '<input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="custom-control-input" id="'.$m->slug.'" '.$checked.'>
                                        <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                }
                self::$results .= '</li>';
            }
            self::$results .= '</ul>';
        }
        return self::$results;
    }
    public static function checkboxActivity($name, $checkeds, $table, $base_id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) {
//        dd($checkeds);
        if (!$terms)
            $terms = '1=1';
        $models = DB::table($table)
            ->whereRaw($terms)
            ->orderBy($order_by, $order)
            ->get();

        if (sizeof($models) > 0) {
            self::$resultActivity .= '<ul>';
            foreach ($models as $m) {
                $checked =in_array($m->id, $checkeds) ? 'checked' : '';
                self::$resultActivity .= "<li>";
                    self::$resultActivity .= '<input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="custom-control-input" id="'.$m->slug.'" '.$checked.'>
                                        <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                self::$resultActivity .= '</li>';
            }
            self::$resultActivity .= '</ul>';
        }
        return self::$resultActivity;
    }
    
    public static function maincheckedCat($name, $checkeds,  $subname, $checksub, $table, $base_id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) 
        {
            // dd($checkeds);
            if (!$terms)
                $terms = '1=1';
                $models = DB::table($table)
                ->where('parent_id', $base_id)
                ->whereRaw($terms)
                ->orderBy($order_by, $order)
                ->get();

            if (sizeof($models) > 0) {
                self::$result .= '<ul>';
                foreach ($models as $m) {
                    $model_childs = DB::table($table)
                        ->where('parent_id', $m->id)
                        ->whereRaw($terms)
                        ->orderBy($order_by, $order)
                        ->get(array('id'));
                     $checked =in_array($m->id, $checkeds) ? 'checked' : '';
                    //  dd($checked);
                    self::$result .= "<li>";
                    if (sizeof($model_childs) > 0) {
                        self::$result .= '<input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="custom-control-input mainSer" id="'.$m->slug.'"'.$checked.'>
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                        TreeHelper::subcheckedCat("sub_categories[]", $checksub,  $m->id, $terms, $order_by, $order);
                    } else {
                        self::$result .= '<input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="custom-control-input mainSer" id="'.$m->slug.'"'.$checked.'>
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                        TreeHelper::subcheckedCat("sub_categories[]", $checksub, $m->id, $terms, $order_by, $order);
                     
                    }
                    self::$result .= '</li>';
                }
                self::$result .= '</ul>';
            }
            return self::$result;
        }

    public static function subcheckedCat($subname, $checksub,  $id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) {
        if (!$terms)
            $terms = '1=1';
            $sub_models = DB::table('services')
                    ->where('category', $id)
                    ->whereRaw($terms)
                    ->orderBy($order_by, $order)
                    ->get();
        if (sizeof($sub_models) > 0) {
                self::$result .= '<ul>';
                foreach ($sub_models as $m) {

                    $sub_model_childs = DB::table('services')
                        ->where('category', $id)
                        ->whereRaw($terms)
                        ->orderBy($order_by, $order)
                        ->get(array('id'));
                    $checkedsub =in_array($m->id, $checksub) ? 'checked' : '';
                    self::$result .= "<li>";
                    if (sizeof($sub_model_childs) > 0) {
                        self::$result .= '<input type="checkbox" name="'.$subname.'" value="'.$m->id.'" class="custom-control-input subSer" id="'.$m->slug.'"'.$checkedsub.'>
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';

                    } else {
                        self::$result .= '<input type="checkbox" name="'.$subname.'" value="'.$m->id.'" class="custom-control-input subSer" id="'.$m->slug.'"'.$checkedsub.'>
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';

                    }
                    self::$result .= '</li>';
                }
                self::$result .= '</ul>';
            }            
        return self::$result;
    }
    
    
    public static function mainCat($name, $subname, $table, $base_id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) 
        {
            if (!$terms)
                $terms = '1=1';
                $models = DB::table($table)
                ->where('parent_id', $base_id)
                ->whereRaw($terms)
                ->orderBy($order_by, $order)
                ->get();

            if (sizeof($models) > 0) {
                self::$result .= '<ul>';
                foreach ($models as $m) {
                    $model_childs = DB::table($table)
                        ->where('parent_id', $m->id)
                        ->whereRaw($terms)
                        ->orderBy($order_by, $order)
                        ->get(array('id'));

                    self::$result .= "<li>";
                    if (sizeof($model_childs) > 0) {
                        self::$result .= '<input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="custom-control-input mainSer" id="'.$m->slug.'">
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                        TreeHelper::subCat("sub_categories[]",  $m->id, $terms, $order_by, $order);
                        
                    } else {
                        self::$result .= '<input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="custom-control-input mainSer" id="'.$m->slug.'">
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                        TreeHelper::subCat("sub_categories[]", $m->id, $terms, $order_by, $order);
                     
                    }
                    self::$result .= '</li>';
                }
                self::$result .= '</ul>';
            }
            return self::$result;
        }

    public static function subCat($subname,  $id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) {
        if (!$terms)
            $terms = '1=1';
            $sub_models = DB::table('services')
                    ->where('category', $id)
                    ->whereRaw($terms)
                    ->orderBy($order_by, $order)
                    ->get();
        if (sizeof($sub_models) > 0) {
                self::$result .= '<ul>';
                foreach ($sub_models as $m) {

                    $sub_model_childs = DB::table('services')
                        ->where('category', $id)
                        ->whereRaw($terms)
                        ->orderBy($order_by, $order)
                        ->get(array('id'));

                    self::$result .= "<li>";
                    if (sizeof($sub_model_childs) > 0) {
                        self::$result .= '<input type="checkbox" name="'.$subname.'" value="'.$m->id.'" class="custom-control-input subSer" id="'.$m->slug.'">
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                            // TreeHelper::mainCat("categories[]", $subname, "service_categories", explode(',', $m->category) , $terms, $order_by, $order);

                    } else {
                        self::$result .= '<input type="checkbox" name="'.$subname.'" value="'.$m->id.'" class="custom-control-input subSer" id="'.$m->slug.'">
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                        // TreeHelper::mainCat("categories[]", $subname, "service_categories", explode(',', $m->category) ,  $terms, $order_by, $order);

                    }
                    self::$result .= '</li>';
                }
                self::$result .= '</ul>';
            }            
        return self::$result;
    }
     public static function mainCats($name, $subname, $table, $base_id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) 
        {
            if (!$terms)
                $terms = '1=1';
                $models = DB::table($table)
                ->where('parent_id', $base_id)
                ->whereRaw($terms)
                ->orderBy($order_by, $order)
                ->get();

            if (sizeof($models) > 0) {
                self::$result .= '<ul>';
                foreach ($models as $m) {
                    $model_childs = DB::table($table)
                        ->where('parent_id', $m->id)
                        ->whereRaw($terms)
                        ->orderBy($order_by, $order)
                        ->get(array('id'));

                    self::$result .= "<li>";
                    if (sizeof($model_childs) > 0) {
                        self::$result .= '<input type="checkbox" name="'.$name.'" value="'.$m->title.'" class="custom-control-input mainSer" id="'.$m->slug.'">
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                        TreeHelper::subCats("sub_categories[]",  $m->id, $terms, $order_by, $order);
                        
                    } else {
                        self::$result .= '<input type="checkbox" name="'.$name.'" value="'.$m->title.'" class="custom-control-input mainSer" id="'.$m->slug.'">
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                        TreeHelper::subCats("sub_categories[]", $m->id, $terms, $order_by, $order);
                     
                    }
                    self::$result .= '</li>';
                }
                self::$result .= '</ul>';
            }
            return self::$result;
        }

    public static function subCats($subname,  $id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) {
        if (!$terms)
            $terms = '1=1';
            $sub_models = DB::table('services')
                    ->where('category', $id)
                    ->whereRaw($terms)
                    ->orderBy($order_by, $order)
                    ->get();
        if (sizeof($sub_models) > 0) {
                self::$result .= '<ul>';
                foreach ($sub_models as $m) {

                    $sub_model_childs = DB::table('services')
                        ->where('category', $id)
                        ->whereRaw($terms)
                        ->orderBy($order_by, $order)
                        ->get(array('id'));

                    self::$result .= "<li>";
                    if (sizeof($sub_model_childs) > 0) {
                        self::$result .= '<input type="checkbox" name="'.$subname.'" value="'.$m->title.'" class="custom-control-input subSer" id="'.$m->slug.'">
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                            // TreeHelper::mainCat("categories[]", $subname, "service_categories", explode(',', $m->category) , $terms, $order_by, $order);

                    } else {
                        self::$result .= '<input type="checkbox" name="'.$subname.'" value="'.$m->title.'" class="custom-control-input subSer" id="'.$m->slug.'">
                                            <label class="custom-control-label" for="'.$m->slug.'">'.$m->title.'</label>';
                        // TreeHelper::mainCat("categories[]", $subname, "service_categories", explode(',', $m->category) ,  $terms, $order_by, $order);

                    }
                    self::$result .= '</li>';
                }
                self::$result .= '</ul>';
            }            
        return self::$result;
    }
    
    public static function getCheckboxValue($table,$id){
        $details = DB::table($table)
            ->where('id', $id)
            ->first();
        return $details;

    }
    public static function getTitlePrefix($level) {
        $prefix = null;
        for ($i = 0; $i <= $level; $i++) {
            $prefix .= ' - - - ';
        }
        return $prefix;
    }
    public static function banner_count(){
        $total = DB::table('banners')->count();
        return $total;
    }
    public static function booking_count(){
        $totalN = DB::table('reservations')->where('is_read','no')->count();
        return $totalN;
    }
    public static function memberHome($category_id){
        $memberList = DB::table('members')
            ->whereIn('category_id', $category_id)
            ->where('status', 'active')
            ->orderBy('order', 'asc')
            ->get();

        return $memberList;
    }
    public static function siteSetting(){
        $siteSettings = DB::table('site_settings')
            ->where('id', 1)
            ->first();
        return $siteSettings;
    }
    public static function getParent($table,$parent_id){
        $parent = DB::table($table)
            ->where('id', $parent_id)
            ->first();
        return $parent;
    }
    public static function getNav($url){
        $nav = DB::table('navs')
            ->where('url', $url)
            ->first();
        if(!$nav){
            $nav = DB::table('site_settings')
                ->where('id', 1)
                ->first();
        } elseif(empty($nav->image)){
            $settings = DB::table('site_settings')
                ->where('id', 1)
                ->first();
            if($settings && !empty($settings->image)){
                $nav->image = $settings->image;
            }
        }
        return $nav;
    }



//    front end menus
//    main menu
    public static function menu($base_id, $id = NULL, $class = NULL, $current_class = NULL,$aTagClass= Null) {
        $models =Nav::where('parent_id', $base_id)
            ->where('status', 'active')
            ->orderBy('order', 'asc')
            ->get();

        if (sizeof($models) > 0) {
            if (self::$level == 0) {
                if ($id)
                    self::$result .= '<ul class="' . $class . '" id="' . $id . '" >';
                else
                    self::$result .= '<ul class="' . $class . '" >';
            } else
                self::$result .= '<ul>';
            self::$level++;
            foreach ($models as $m) {

                $childs = Nav::where('parent_id', $m->id)
                    ->where('status', 'active')
                    ->orderBy('order', 'asc')
                    ->get(array('id'));
                self::$result .= $m->url == Request::path() ? '<li class="' . $current_class . '">' : '<li>';
                if (sizeof($childs) > 0) {
                    if ($m->type == 'none')
                        self::$result .= '<a href="javascript:void(0);">' . $m->title . '</a>';
                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '" target="' . $target . '" class="'.$aTagClass.'">' . $m->title . '</a>';
                    }
                    TreeHelper::menu($m->id, $id, $class, $current_class);
                } else {
                    if ($m->type == 'none')
                        self::$result .= '<a href="javascript:void(0);" class="'.$aTagClass.'">' . $m->title . '</a>';
                    else {
                        //else self::$result.= link_to($m->url, $m->title, array('target'=>$m->target ? '_blank' : '_self'));
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '" target="' . $target . '" class="'.$aTagClass.'">' . $m->title . '</a>';
                    }
                }
                self::$result .= '</li>';
            }
            self::$result .= '</ul>';
        }
        return self::$result;
    }
//    Quick Links
    public static function quickLinks($base_id, $id = NULL, $class = NULL, $current_class = NULL) {
        $models =Nav::where('parent_id', $base_id)
            ->where('status', 'active')
            ->orderBy('order', 'asc')
            ->get();

        if (sizeof($models) > 0) {
            if (self::$level == 0) {
                if ($id)
                    self::$result .= '<ul class="' . $class . '" id="' . $id . '" >';
                else
                    self::$result .= '<ul class="' . $class . '" >';
            } else
                self::$result .= '<ul>';
            self::$level++;
            foreach ($models as $m) {

                $childs = Nav::where('parent_id', $m->id)
                    ->where('status', 'active')
                    ->orderBy('order', 'asc')
                    ->get(array('id'));
                self::$result .= $m->url == Request::path() ? '<li class="' . $current_class . '">' : '<li>';
                if (sizeof($childs) > 0) {
                    if ($m->type == 'none')
                        self::$result .= '<a href="javascript:void(0);">' . $m->title . '</a>';
                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '" target="' . $target . '">' . $m->title . '</a>';
                    }
                    TreeHelper::menu($m->id, $id, $class, $current_class);
                } else {
                    if ($m->type == 'none')
                        self::$result .= '<a href="javascript:void(0);">' . $m->title . '</a>';
                    else {
                        //else self::$result.= link_to($m->url, $m->title, array('target'=>$m->target ? '_blank' : '_self'));
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '" target="' . $target . '">' . $m->title . '</a>';
                    }
                }
                self::$result .= '</li>';
            }
            self::$result .= '</ul>';
        }
        return self::$result;
    }
//    Mega Menu
    public static function megaMenu($base_id, $id = NULL, $class = NULL, $current_class = NULL, $aTag_class = NULL) {
        $models = Nav::where('parent_id', $base_id)
            ->where('status', 'active')
            ->orderBy('order', 'asc')
            ->get();

        if (sizeof($models) > 0) {
            if (self::$level == 0) {
                if ($id)
                    self::$result .= '<ul class="' . $class . '" id="' . $id . '" ><li class=""><a href="'.\url("/").'" class="">Home</a>
        </li>';
                else
                    self::$result .= '<ul class="' . $class . '" ><li class=""><a href="'.\url("/").'" class="">Home</a>
        </li>';
            } else
                self::$result .=$check='<ul class="' . $class . '">';
            self::$level++;
            foreach ($models as $m) {
                $childs = Nav::where('parent_id', $m->id)
                    ->where('status', 'active')
                    ->orderBy('order', 'asc')
                    ->get(array('id'));
                if (sizeof($childs) > 0) {
                    self::$result .= $m->url == Request::path() ? '<li class="'.$current_class.'">' : '<li class="'.$current_class.'">';
                    if ($m->type == 'none')
                        self::$result .= '<a href="javascript:void(0);">' . $m->title . '</a>';
                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '">' . $m->title . '</a>';
                    }
                    TreeHelper::megaSubMenu($m->id, $id, "dropdown-menu", "dropdown-submenu", $aTag_class);
                } else {
                    self::$result .= $m->url == Request::path() ? '<li class="">' : '<li class="">';
                    if ($m->type == 'none')
                        self::$result .= '<a class="'.$aTag_class.'" href="javascript:void(0);" >' . $m->title . '</a>';
                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '" target="' . $target . '" class="'.$aTag_class.'">' . $m->title . '</a>';
                    }
                }
                self::$result .= '</li>';
            }
            if(isset($check)){
                self::$result .= '</ul>';
            }else {
                self::$result .= '</ul>';
            }
        }
        return self::$result;
    }
    public static function megaSubMenu($base_id, $id = NULL, $class = NULL, $current_class = NULL, $aTag_class = NULL)
    {
        $models = Nav::where('parent_id', $base_id)
            ->where('status', 'active')
            ->orderBy('order', 'asc')
            ->get();

        if (sizeof($models) > 0) {
            if (self::$level == 0) {
                if ($id)
                    self::$result .= '<ul class="' . $class . '" id="' . $id . '" ><li class="'.$current_class.'"><a href="'.\url("/").'" class="">Home</a>
        </li>';
                else
                    self::$result .= '<ul class="' . $class . '" ><li class="'.$current_class.'"><a href="'.\url("/").'" class="">Home</a>
        </li>';
            } else
                self::$result .=$check='<ul class="' . $class . '">';
            self::$level++;
            foreach ($models as $m) {
                $childs = Nav::where('parent_id', $m->id)
                    ->where('status', 'active')
                    ->orderBy('order', 'asc')
                    ->get(array('id'));
                if (sizeof($childs) > 0) {
                    self::$result .= $m->url == Request::path() ? '<li class="'.$current_class.'">' : '<li class="'.$current_class.'">';
                    if ($m->type == 'none')
                        self::$result .= '<a href="javascript:void(0);"><i class="fa fa-heart"></i>' . $m->title . '</a>';
                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '">' . $m->title . '</a>';
                    }
                    TreeHelper::megaMenu($m->id, $id, "dropdown-menu", "dropdown-submenu", $aTag_class);
                } else {
                    self::$result .= $m->url == Request::path() ? '<li class="">' : '<li class="">';
                    if ($m->type == 'none')
                        self::$result .= '<a class="'.$aTag_class.'" href="javascript:void(0);" >' . $m->title . '</a>';
                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '" target="' . $target . '" class="'.$aTag_class.'">' . $m->title . '</a>';
                    }
                }
                self::$result .= '</li>';
            }
            if(isset($check)){
                self::$result .= '</ul>';
            }else {
                self::$result .= '</ul>';
            }
        }
        return self::$result;
    }
    public static function getBlogCategory($id){
        $category = DB::table('blog_categories')
            ->where('id', $id)
            ->first();
        return $category;
    }
    public static function getCareerCategory($id){
        $category = DB::table('career_categories')
            ->where('id', $id)
            ->first();
        return $category;
    }
    public static function getTableDetails($table, $id){
        $details = DB::table($table)
            ->where('id', $id)
            ->first();
        return $details;
    }
    public static function getCategoryGalleries($id){
        $galleries = DB::table('category_galleries')
            ->where('category_id', $id)
            ->where('status','active')
            ->get();
        return $galleries;
    }
    // public static function calculateRating($id)
    // {
    //     $total=DB::table('ratings')
    //         ->where('trip_id', $id)
    //         ->get()->count();
    //     $rate = DB::table('ratings')
    //         ->where('trip_id', $id)
    //         ->average('rate');
    //     if($total!=0 && $rate!=0){
    //         return $rate/$total;
    //     }
    //     return 3.5;
    // }
    public static function mainMenu($base_id, $id = NULL, $class = NULL, $current_class = NULL, $aTag_class = NULL){
        $models = Nav::where('parent_id', $base_id)
        ->where('status', 'active')
        ->orderBy('order', 'asc')
        ->get();

        if (sizeof($models) > 0) {
            if (self::$level == 0) {
                if ($id)
                    self::$result .= '<ul class="' . $class . '" data-smartmenus-id="' . $id . '" >';
                else
                    self::$result .= '<ul class="' . $class . '" >';
            } else
            self::$result .= '<ul class="navbar-nav">                      
            ';
            self::$level++;
            foreach ($models as $m) {

                $childs = Nav::where('parent_id', $m->id)
                ->where('status', 'active')
                ->orderBy('order', 'asc')
                ->get(array('id'));
                
                self::$result .= $m->type == 'none' ? '<li class="nav-item dropdown mega-dropdown">' : '<li class="nav-item">';
                 if (sizeof($childs) > 0) {
                    if ($m->type == 'none')
                    {

                        self::$result .= '<a class="nav-link dropdown-toggle" id="h6-dropdown1" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="javascript:void(0);">' . $m->title . '<i class="fa fa-angle-down m-l-5"></i></a>';
                        self::$result .='<div class="dropdown-menu b-none font-14 animated fadeInUp" aria-labelledby="h6-mega-dropdown"><div class="row"> ';
                    TreeHelper::mainMenu1($m->id, $aTag_class);
                    self::$result.='</div></div>';
                    }
                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a class="nav-link" href="' . URL::to($m->url) . '" target="' . $target . '">' . $m->title . '</a>';
                        self::$result .='<div class="dropdown-menu b-none font-14 animated fadeInUp" aria-labelledby="h6-mega-dropdown"><div class="row"> ';
                    TreeHelper::mainMenu1($m->id, $aTag_class);
                    self::$result.='</div></div>';
                    }
                    
                } else {
                    if ($m->type == 'none')
                        self::$result .= '<a class="nav-link dropdown-toggle" id="h6-mega-dropdown1" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" href="javascript:void(0);" >' . $m->title . '</a>';
                    else {

                            $target = $m->target ? "_blank" : "_self";
                            self::$result .= '<a href="' . URL::to($m->url) . '" target="' . $target . '"  class = "nav-link">' . $m->title . '</a>';
                    }
                }
                self::$result .= '</li>';
            }
            self::$result .= '</ul>';
        }
        return self::$result;
    }
    public static function mainMenu1($id, $aTag_class = NULL){
        $models = Nav::where('parent_id', $id)
            ->where('status', 'active')
            ->orderBy('order', 'asc')
            ->get();
        if (sizeof($models) > 0) {
            foreach ($models as $m) {
                $childs = Nav::where('parent_id', $m->id)
                ->where('status', 'active')
                ->orderBy('order', 'asc')
                ->get(array('id'));
                if($m->url == 'image'){
                        self::$result .= '
                        <div class="col-lg-4 inside-bg hidden-md-down">
                        <div class="bg-img" style="background-image:url('.asset('uploads/Nav/thumbnail/'.$m->image).')">
                        </div>
                      </div>';
                    }
                
              else { 
                    self::$result .='<div class="col-lg-2 col-md-4"><ul class="list-style-none">'; 
               
                                if (sizeof($childs) > 0) {
               
                                if ($m->type == 'none' ){
                                       self::$result .= '
                                               <li><h6 class="product-title">'.$m->title.'</h6></li>';
                                               TreeHelper::mainMenu2($m->id, $aTag_class);
                                }
                                
                                   else {
                                 
                                       $target = $m->target ? "_blank" : "_self";
                                      
                                       self::$result .= '<li><h6 class = "text-white"><strong><a class="" href="' . URL::to($m->url) . '" target="' . $target . '">' . $m->title . '</strong></h6></a></li>';
                                       TreeHelper::mainMenu2($m->id, $aTag_class);
                                  
                               }
                                   
               
                                 
                               } else {
               
                                   
                                   if ($m->type == 'none'){
                                       self::$result .= '<li><h6 class="product-title">' . $m->title . '</h6></li>';
                                   }
                                   else {
                                       $target = $m->target ? "_blank" : "_self";
                                       self::$result .= '<li><a href="' . URL::to($m->url) . '" target="' . $target . '"  class = "dropdown-item">' . $m->title . '</a></li>';
                                   }
                               }
                    self::$result .= '</ul></div>'; 
                                }
                                 
                
            }
            
        }
        return self::$result;
    }

    public static function mainMenu2($id, $aTag_class = NULL){
        $models = Nav::where('parent_id', $id)
            ->where('status', 'active')
            ->orderBy('order', 'asc')
            ->get();
        if (sizeof($models) > 0) {
            foreach ($models as $m) {

                 if (sizeof($models) > 0) {

                     self::$result .='<li>'; 

                 if ($m->type == 'none' ){
                        self::$result .= '
                                <h6>'.$m->title.'</h6>';    
                 }
                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a class="" href="' . URL::to($m->url) . '" target="' . $target . '">' . $m->title . '</a>';
                    }

                } else {
                    if ($m->type == 'none')
                    {
                        self::$result .= '<h6 >' . $m->title . '</h6>';
                    }

                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '" target="' . $target . '"  class = "dropdown-item">' . $m->title . '</a>';
                    }
                }
            }
            self::$result .= '</li>';
        }
        return self::$result;
    }

    public static function footerMenu($base_id, $id = NULL, $class = NULL, $current_class = NULL) {
        $models = Nav::where('parent_id', $base_id)
        ->where('status', 'active')
        ->orderBy('order', 'asc')
        ->get();

        if (sizeof($models) > 0) {
            if (self::$level == 0) {
                if ($id)
                    self::$result .= '<ul id="main-menu"  class="' . $class . '" id="' . $id . '" >';
                else
                    self::$result .= '<ul class="' . $class . '" >';
            } else
            self::$result .= '<ul>';
            self::$level++;
            foreach ($models as $m) {

                $childs = Nav::where('parent_id', $m->id)
                ->where('status', 'active')
                ->orderBy('order', 'asc')
                ->get(array('id'));

                self::$result .= $m->url == Request::path() ? '<li class="' . $current_class . '">' : '<li>';
                if (sizeof($childs) > 0) {
                    if ($m->type == 'none')
                        self::$result .= '<a href="javascript:void(0);" >' . $m->title . '</a>';
                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '" target="' . $target . '" >' . $m->title . '</a>';
                    }
                    TreeHelper::menu($m->id, $id, $class, $current_class);
                } else {
                    if ($m->type == 'none')
                        self::$result .= '<a href="javascript:void(0);" ><i class="fa fa-circle"></i>' . $m->title . '</a>';
                    else {
                        $target = $m->target ? "_blank" : "_self";
                        self::$result .= '<a href="' . URL::to($m->url) . '" target="' . $target . '" ><i class="fa fa-circle"></i>' . $m->title . '</a>';
                    }
                }
                self::$result .= '</li>';
            }
            self::$result .= '</ul>';
        }
        return self::$result;
    }



    // EDITED BY TEJENDRA FOR NEW CHANGE
    public static function mainAgainCat($name, $subname, $table, $base_id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) 
    {
        if (!$terms)
            $terms = '1=1';
            $models = DB::table($table)
            ->where('parent_id', $base_id)
            ->whereRaw($terms)
            ->orderBy($order_by, $order)
            ->get();

        if (sizeof($models) > 0) {
            self::$result .= '<ul>';
            foreach ($models as $m) {
                $model_childs = DB::table($table)
                    ->where('parent_id', $m->id)
                    ->whereRaw($terms)
                    ->orderBy($order_by, $order)
                    ->get(array('id'));

                self::$result .= "<li>";
                if (sizeof($model_childs) > 0) {
                    self::$result .= '
                    <input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="mainSer" id="'.$m->slug.'" data-toggle="collapse" href="#multiCollapseExample'.$m->id.'" role="button" aria-expanded="false" aria-controls="multiCollapseExample1">
                                        <label class="" for="'.$m->slug.'">'.$m->title.'</label>';
                    TreeHelper::subAgainCat("sub_categories[]",  $m->id, $terms, $order_by, $order);
                    
                } else {
                    self::$result .= '<input type="checkbox" name="'.$name.'" value="'.$m->id.'" class="mainSer" id="'.$m->slug.'" data-toggle="collapse" href="#multiCollapseExample'.$m->id.'" role="button" aria-expanded="false" aria-controls="multiCollapseExample1">
                                        <label class="" for="'.$m->slug.'">'.$m->title.'</label>';
                    TreeHelper::subAgainCat("sub_categories[]", $m->id, $terms, $order_by, $order);
                 
                }
                self::$result .= '</li>';
            }
            self::$result .= '</ul>';
        }
        return self::$result;
    }



    public static function subAgainCat($subname,  $id = NULL, $terms = NULL, $order_by = NULL, $order = NULL) {
        if (!$terms)
            $terms = '1=1';
            $sub_models = DB::table('services')
                    ->where('category', $id)
                    ->whereRaw($terms)
                    ->orderBy($order_by, $order)
                    ->get();
        if (sizeof($sub_models) > 0) {
                self::$result .='<div class="collapse multi-collapse" id="multiCollapseExample'.$id.'">';
                self::$result .= '<ul>';
                foreach ($sub_models as $m) {

                    $sub_model_childs = DB::table('services')
                        ->where('category', $id)
                        ->whereRaw($terms)
                        ->orderBy($order_by, $order)
                        ->get(array('id'));

                    self::$result .= "<li>";
                    if (sizeof($sub_model_childs) > 0) {
                        self::$result .= '
                        <input type="checkbox" name="'.$subname.'" value="'.$m->id.'" class="subSer" id="'.$m->slug.'">
                                            <label class="" for="'.$m->slug.'">'.$m->title.'</label>';
                            // TreeHelper::mainCat("categories[]", $subname, "service_categories", explode(',', $m->category) , $terms, $order_by, $order);

                    } else {
                        self::$result .= '
                        <input type="checkbox" name="'.$subname.'" value="'.$m->id.'" class="subSer" id="'.$m->slug.'">
                                            <label class="" for="'.$m->slug.'">'.$m->title.'</label>';
                        // TreeHelper::mainCat("categories[]", $subname, "service_categories", explode(',', $m->category) ,  $terms, $order_by, $order);

                    }
                    self::$result .= '</li>';
                }
                self::$result .= '</ul>';
                self::$result .='</div>';
            }            
        return self::$result;
    }


    // END EDITED BY TEJENDRA FOR NEWLY CHANGE

}
?>

