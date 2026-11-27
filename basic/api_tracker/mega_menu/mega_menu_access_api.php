<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
 
include_once('../../config.php');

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
                $menu = array('items' => array(), 'parents' => array());

                while ($fetch = mysqli_fetch_object($result_mnu)) {
                    $menu['items'][$fetch->id] = $fetch;
                    $menu['parents'][$fetch->parent_id][] = $fetch;
                }
                array_push($response2,$menu);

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
                                    //$arr2 = $arr2 + $arr15;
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
                            }   
                           }
                           array_push($response,$result2);
                        //   $menulist = "";

                        //     if (isset($menu['parents'][0])) {
                        //         foreach ($menu['parents'][0] as $itemId) {
                        //             $menulist= '';
                       
                        //             if (isset($menu['parents'][$itemId])) {
                                       
                        //                 $index10 = array_search($menu['items'][$itemId]->id, array_column($result2, 'mnuID'));
                                       
                        //                 if ($index10>-1) {
                        //                     $menulist= $menu['items'][$itemId]->menu_nme;
                        //                 }
                        //                 //$html= '';
                                      
                        //             }
                        //             else
                        //             {
                        //                 $index16 = array_search($menu['items'][$itemId], array_column($result2, 'mnuID'));
                       
                        //                 if ($index16>-1) {
                        //                     $menulist= $menu['items'][$itemId]->menu_link. ' ' . $menu['items'][$itemId]->menu_nme;
                        //                 }
                        //             }
                        //             array_push($response,$menulist); 
                       
                        //         }
                        //     }

                             
                     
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
                                }  
                            } 
                        
                        array_push($response,$result3);

                      
                    }
 


        $result['status'] = "200";
        $result['message'] = "Credential Matched.";   
        $result['menu_list'] = $response;
        $result['menu'] = $response2;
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