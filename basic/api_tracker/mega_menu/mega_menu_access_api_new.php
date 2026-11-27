<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');

// convert html > ul > li to a PHP array
function ul_to_array ($ul) {
  /*if (is_string($ul)) {
    // encode ampersand appropiately to avoid parsing warnings
    $ul=preg_replace('/&(?!#?[a-z0-9]+;)/', '&amp;', $ul);
    if (!$ul = simplexml_load_string($ul)) {
      trigger_error("Syntax error in UL/LI structure");
      return FALSE;
    }
    return ul_to_array($ul);
  } else if (is_object($ul)) {*/
  
    $output = array();
    foreach ($ul->li as $li) {
      $output[] = (isset($li->ul)) ? ul_to_array($li->ul) : (string) $li;
    }
    return $output;
  //} else return FALSE;
}


function createTreeView1($parent, $menu, $unserialize_mnu) {
    $html = "";

    if (isset($menu['parents'][$parent])){
        for($itemId=0; $itemId<count($menu['parents'][$parent]);$itemId++){
        //foreach ($menu['parents'][$parent] as $itemId){
            $html.= '<li>';
            

            if (isset($menu['parents'][$itemId])) {
                $index6 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));
                if ( $index6>-1) {
                    $html.= $menu['items'][$itemId]->menu_nme ;
                }
                $html.= '<ul>';
            }
            else {
                $index7 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));
                if ($index7>-1) {
                    $html.= $menu['items'][$itemId]->menu_nme;
                }
            }
            if (isset($menu['parents'][$itemId])) {
                $html.= createTreeView1($itemId, $menu, $unserialize_mnu);
                $html.= "</ul>";
            }
            $html.= '</li>';
        }
    }
    
    return ul_to_array($html);
}

function createTreeView4($parent, $menu, $unserialize_mnu) {
    $html = "";  
    
    if (isset($menu['parents'][$parent])) {
        for($itemId=0; $itemId<count($menu['parents'][$parent]);$itemId++){
        //foreach ($menu['parents'][$parent] as $itemId) {
           $html.= '<li>';
         
            if (isset($menu['parents'][$itemId])) {
                
                
                
               $index10 = array_search($menu['items'][$itemId]->id, array_column($unserialize_mnu, 'mnuID'));
               
               
                
                if ($index10>-1) {
                    $html.= $menu['items'][$itemId]->menu_nme ;
                }
                $html.= '<ul>';
            }
            else
            {
                $index16 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));

                if ($index16>-1) {
                    $html.= $menu['items'][$itemId]->menu_nme;
                }
            }

            if (isset($menu['parents'][$itemId])) {
               //$html.= createTreeView4($itemId, $menu, $unserialize_mnu);
               $html.= "</ul>";
            }
            $html.= '</li>';
        }
    }
    
    
    return $html;
}

$data = json_decode(file_get_contents("php://input"));

if(!empty($data->user_id) && !empty($data->auth)){    

    $user_id = $data->user_id;
    $auth = $data->auth; 
    $detailsList=array();
    $fetchmatdata=array();
    $fetchapprv=array();
    $response=array();
    $response2=array();


    $sql1="SELECT * FROM mstr_emp WHERE id ='$user_id' AND auth_key ='$auth'";
    $result1 = mysqli_query($con,$sql1); 
    $count1= mysqli_num_rows($result1);
    if($count1 > 0){ 

            $qury_mnu = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$user_id'");
            $res = mysqli_fetch_object($qury_mnu);
            $a = $res->mstr_ref_id;
            if ($a == 0) {
               $qry1 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE emp_name='$user_id'");
               $res1 = mysqli_fetch_object($qry1);
               $dept = $res1->department_id;
               $emp_id = $res1->id;
               $access_type = $res1->access_type;
            }
            else {
               $qry2 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE ref_id='$a'");
               $res2 = mysqli_fetch_object($qry2);
               $dept = $res2->department_id;
               $access_type = $res2->access_type;
               $emp_id = $res2->id;
            }
            $result_mnuqry = "SELECT `id`, `menu_nme`, `parent_id` FROM `master_menu` WHERE `active_status`='1' ORDER BY `parent_id`, `position`";
            $result_mnu=mysqli_query($con,$result_mnuqry); 
                $menus = array('items' => array(), 'parents' => array());

                while ($fetch = mysqli_fetch_object($result_mnu)) {
                    $menus['items'][$fetch->id] = $fetch;
                    $menus['parents'][$fetch->parent_id][] = $fetch;
                }
                //array_push($response2,$menu);

                    $query6 = mysqli_query($con, "SELECT `mnu_id`,`dept_id` FROM `master_emp_mnu_access` WHERE `emp_id`=" . $emp_id);
                    if (mysqli_num_rows($query6) > 0) {
                        
                        $sql = mysqli_fetch_object($query6);
                        $arr = unserialize($sql->mnu_id);
                        if($arr==''){
                            $arr = array('');
                        }
        
                        $query7 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '0'");
                        $sql7 = mysqli_fetch_object($query7);
                        $arr6 = unserialize($sql7->mnu_id);
                        
                        $query10 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $access_type);
                        $sql10 = mysqli_fetch_object($query10);
                        $arr10 = unserialize($sql10->mnu_id);
                        if($arr10==''){
                            $arr10 = array('');
                        }
                        $arr14 = unserialize($sql->dept_id);
                        $arr2 = array();
                        foreach ($arr14 as $key1 => $value1)
                        {
                            $role1 = $value1['role'];  
                            foreach ($role1 as $key2 => $value2) {                                                                    
                                if ($value2['accType'] == 1) {
                                    $query12 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $value1['deptID'] . " AND `role`=" . $value2['roleID']);

                                    if(mysqli_num_rows($query12)){
                                        $sql12 = mysqli_fetch_object($query12);
                                        $arr15 = unserialize($sql12->mnu_id);
                                        if($arr15==''){
                                            $arr15 = array('');
                                        }
                                        foreach ($arr15 as $key3 => $value3) {
                                            if ($value3['accType'] === 0) {
                                                unset($arr15[$key3]);                                    
                                            }
                                        }
                                           
                                    }
                                    
                                    $arr2 = array_merge($arr2 , $arr15);     
                                }
                            }     
                        }
                               
                        if($arr14==''){
                            $result2 = array_merge($arr, $arr6, $arr10);
                        }
                        else{
                            $result2 = array_merge($arr, $arr6, $arr10, $arr2);
                        }
                           foreach ($result2 as $key => $value) {
                            if ($value['accType'] === 0) {
                                unset($result2[$key]); 
                                
                            } else{
                                $menuId = $value['mnuID'];
                               $menu_nme = $menus['items'][$menuId]->menu_nme;
                               $parentId = $menus['items'][$menuId]->parent_id;
                               $result12 = array("menuId"=>$menuId, "menuName" =>$menu_nme, "parentId" =>$parentId);
                               array_push($response,$result12);
                            } 
                           }
                           
                                
                                
                           
                           
                           //$response = createTreeView4(0, $menus, $result2);
                    }
                    else {
                        $query = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '$dept' AND `role` = '$access_type'");
                        $sql = mysqli_fetch_object($query);
                        $arr = unserialize($sql->mnu_id);
                        if($arr==''){
                            $arr = array('');
                        }
                        
                        $query6 = mysqli_query($con, "SELECT `mnu_id` FROM `master_menu_access` WHERE `dept_id`= '0'");
                        $sql6 = mysqli_fetch_object($query6);
                        $arr6 = unserialize($sql6->mnu_id);
                        
                        $result3 = array_merge($arr, $arr6);
                             foreach ($result3 as $key => $value) {
                                if ($value['accType'] === 0) {
                                    unset($result3[$key]);                                    
                                }  else{
                                     $menuId = $value['mnuID'];
                               $menu_nme = $menus['items'][$menuId]->menu_nme;
                               $parentId = $menus['items'][$menuId]->parent_id;
                               $result13 = array("menuId"=>$menuId, "menuName" =>$menu_nme, "parentId" =>$parentId);
                               array_push($response,$result13);
                                }
                            } 
                       
                        array_push($response,$result3);
                        //$response = createTreeView1(0, $menus, $result3);
                      
                    }
 


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";   
        $result['menu_list'] = $response;
        //$result['menu'] = $response2;
        //$result['query'] = $result_mnuqry;

        }else{
                http_response_code(401);
                $result['status'] = "401";
                $result['message'] = "Credential mis Matched.";    
            } 
}else{      
    $result['status'] = "400";
    $result['message'] = "Data is incomplete.";
}

echo json_encode($result);

?>