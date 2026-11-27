<?php require_once('config.php'); ?>
<?php
                            function createTreeView1($parent, $menu, $dept, $access_type, $con) {
                               $html = "";                               
                               if (isset($menu['parents'][$parent])) {                                                                
                                   foreach ($menu['parents'][$parent] as $itemId) {
                                    $html .= '<li>';
                                    if($menu['items'][$itemId]->icon==''){ $icon = '';} else{$icon='<i class="fa '.$menu['items'][$itemId]->icon.' fa-fw"></i>';}
                                    
                                             
                                      if(isset($menu['parents'][$itemId])) {
                                        
                                      //$query = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `mnu_id` = '$itemId' AND `dept_id`= '$dept' AND `role` = '$access_type'");
                                        $query = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`= '$dept' AND `role` = '$access_type'");
                                        $sql = mysqli_fetch_object($query);
                                        $arr = unserialize($sql->mnu_id);
                                        $index = array_search($itemId, array_column($arr, 'mnuID'));  

                                        $query6 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`= '0'");
                                        $sql6 = mysqli_fetch_object($query6);
                                        $arr6 = unserialize($sql6->mnu_id);
                                        $index6 = array_search($itemId, array_column($arr6, 'mnuID'));
                                    if ($arr6[$index6]['accType'] == '1'  &&  $arr[$index]['accType'] == '1'){
                              $html .= '<a href="#" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'<span class="fa arrow"></span></a>';
                            }
                                        else if($arr6[$index6]['accType'] == '1'){
                                        $html .= '<a href="#" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'<span class="fa arrow"></span></a>';
                                   }
                                        else if($arr[$index]['accType'] == '1'){
                                        $html .= '<a href="#" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'<span class="fa arrow"></span></a>';
                                   }
                                    $html .= '<ul class="nav">';                                    
                                      } else {
                                    //$query = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `mnu_id` = '$itemId' AND `dept_id`= '$dept' AND `role` = '$access_type'");
                                        $query = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`= '$dept' AND `role` = '$access_type'");
                                        $sql = mysqli_fetch_object($query);
                                        $arr = unserialize($sql->mnu_id);
                                        $index = array_search($itemId, array_column($arr, 'mnuID'));

                                        $query7 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`= '0'");
                                        $sql7 = mysqli_fetch_object($query7);
                                        $arr7 = unserialize($sql7->mnu_id);
                                        $index7 = array_search($itemId, array_column($arr7, 'mnuID'));

                                        if($arr7[$index7]['accType'] == '1'){
                                        $html .= '<a href="'.SITE_URL.'/basic/'.$menu['items'][$itemId]->menu_link.'" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'</a>';                                       
                                     }
                                        else if($arr[$index]['accType'] == '1'){
                                        $html .= '<a href="'.SITE_URL.'/basic/'.$menu['items'][$itemId]->menu_link.'" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'</a>';                                       
                                     }
                                  }
                                      if(isset($menu['parents'][$itemId])) {                                         
                                         $html .= createTreeView1($itemId, $menu, $dept, $access_type, $con);
                                         $html .= "</ul>";
                                      }
                                      $html .= '</li>';
                                   }                                   
                               } 

                                                    
                               return $html;
                            }


                            function createTreeView4($parent, $menu, $dept, $role, $emp, $con) {
                               $html = "";                               
                               if (isset($menu['parents'][$parent])) {                                                                
                                   foreach ($menu['parents'][$parent] as $itemId) {
                                    $html .= '<li>';
                                    if($menu['items'][$itemId]->icon==''){ $icon = '';} else{$icon='<i class="fa '.$menu['items'][$itemId]->icon.' fa-fw"></i>';}
                                    
                                             
                                      if(isset($menu['parents'][$itemId])) {
                                        
                                      //$query = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `mnu_id` = '$itemId' AND `dept_id`= '$dept' AND `role` = '$access_type'");
                                        $query = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`=" . $emp);
                                        $sql = mysqli_fetch_object($query);
                                        $arr = unserialize($sql->mnu_id);
                                        $index = array_search($itemId, array_column($arr, 'mnuID'));  

                                        $query6 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`= '0'");
                                        $sql6 = mysqli_fetch_object($query6);
                                        $arr6 = unserialize($sql6->mnu_id);
                                        $index6 = array_search($itemId, array_column($arr6, 'mnuID'));

                                        $query10 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $role);
        
                         $sql10 = mysqli_fetch_object($query10);
         
                         $arr10 = unserialize($sql10->mnu_id);
                         $index10 = array_search($menu['items'][$itemId]->id, array_column($arr10, 'mnuID'));
                         $acc_type10 = $arr10[$index10]['accType'];


                         $query13 = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`='$emp'");
        
                         $sql13 = mysqli_fetch_object($query13);
                           $acc_type16 = 0;
                         $arr14 = unserialize($sql13->dept_id);
                         $sql14 = mysqli_query($con, "SELECT id, dept_name FROM `hr_department` WHERE id!='n\a'  ORDER BY `id`");
                           while ($fetch12 = mysqli_fetch_object($sql14))
                              { 

                         $index16 = array_search($fetch12->id, array_column($arr14, 'deptID'));                         
                         $role1 = $arr14[$index16]['role'];

                         $acc2 = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE `id`!='0'");                                                  
                           while ($acc_ftch2 = mysqli_fetch_object($acc2))
                              {    
                        $index17 = array_search($acc_ftch2->id, array_column($role1, 'roleID')); 

                         $acc_type15 = $role1[$index17]['accType'];
                         if($acc_type15 == '1'){
                           $query14 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $fetch12->id . " AND `role`=" . $acc_ftch2->id);                           
                         $sql15 = mysqli_fetch_object($query14);
                         $arr15 = unserialize($sql15->mnu_id);
                         $index18 = array_search($menu['items'][$itemId]->id, array_column($arr15, 'mnuID'));
                         $acc_type16 = $arr15[$index18]['accType'];                        
                       }
                       if($acc_type16 == '1'){ break 2;}
                   }  

                     }

                                        if($arr6[$index6]['accType'] == '1'){
                                        $html .= '<a href="#" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'<span class="fa arrow"></span></a>';
                                   }
                                   else if($arr10[$index10]['accType'] == '1'){
                                        $html .= '<a href="#" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'<span class="fa arrow"></span></a>';
                                   }
                                        else if($arr[$index]['accType'] == '1'){
                                        $html .= '<a href="#" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'<span class="fa arrow"></span></a>';
                                   }
                                   else if($acc_type16 == '1'){
                                        $html .= '<a href="#" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'<span class="fa arrow"></span></a>';
                                   }
                                    $html .= '<ul class="nav">';                                    
                                      } else {
                                    //$query = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `mnu_id` = '$itemId' AND `dept_id`= '$dept' AND `role` = '$access_type'");
                                        $query = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`=" . $emp);
                                        $sql = mysqli_fetch_object($query);
                                        $arr = unserialize($sql->mnu_id);
                                        $index = array_search($itemId, array_column($arr, 'mnuID'));

                                        $query7 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`= '0'");
                                        $sql7 = mysqli_fetch_object($query7);
                                        $arr7 = unserialize($sql7->mnu_id);
                                        $index7 = array_search($itemId, array_column($arr7, 'mnuID'));

                                        $query11 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $dept . " AND `role`=" . $role);
        
                         $sql11 = mysqli_fetch_object($query11);
         
                         $arr11 = unserialize($sql11->mnu_id);
                         $index11 = array_search($menu['items'][$itemId]->id, array_column($arr11, 'mnuID'));
                         $acc_type11 = $arr11[$index11]['accType'];

                         $query16 = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`='$emp'");
        
                         $sql16 = mysqli_fetch_object($query16);
                           $acc_type18 = 0;
                         $arr16 = unserialize($sql16->dept_id);
                         $sql17 = mysqli_query($con, "SELECT id, dept_name FROM `hr_department` WHERE id!='n\a'  ORDER BY `id`");
                           while ($fetch13 = mysqli_fetch_object($sql17))
                              { 

                         $index19 = array_search($fetch13->id, array_column($arr16, 'deptID'));                         
                         $role2 = $arr16[$index19]['role'];

                         $acc3 = mysqli_query($con, "SELECT * FROM hr_mstr_accesstype WHERE `id`!='0'");                                                  
                           while ($acc_ftch3 = mysqli_fetch_object($acc3))
                              {    
                        $index20 = array_search($acc_ftch3->id, array_column($role2, 'roleID')); 

                         $acc_type17 = $role2[$index20]['accType'];
                         if($acc_type17 == '1'){
                           $query17 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $fetch13->id . " AND `role`=" . $acc_ftch3->id);                           
                         $sql18 = mysqli_fetch_object($query17);
                         $arr17 = unserialize($sql18->mnu_id);
                         $index21 = array_search($menu['items'][$itemId]->id, array_column($arr17, 'mnuID'));
                         $acc_type18 = $arr17[$index21]['accType'];                        
                       }
                       if($acc_type18 == '1'){ break 2;}
                   }  

                     }

                                        if($arr7[$index7]['accType'] == '1'){
                                        $html .= '<a href="'.SITE_URL.'/basic/'.$menu['items'][$itemId]->menu_link.'" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'</a>';                                       
                                     }
                                     else if($arr11[$index11]['accType'] == '1'){
                                        $html .= '<a href="'.SITE_URL.'/basic/'.$menu['items'][$itemId]->menu_link.'" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'</a>';                                       
                                     }
                                        else if($arr[$index]['accType'] == '1'){
                                        $html .= '<a href="'.SITE_URL.'/basic/'.$menu['items'][$itemId]->menu_link.'" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'</a>';                                       
                                     }
                                     else if($acc_type18 == '1'){
                                        $html .= '<a href="'.SITE_URL.'/basic/'.$menu['items'][$itemId]->menu_link.'" > '.$icon.' '.$menu['items'][$itemId]->menu_nme.'</a>';                                       
                                     }
                                  }
                                      if(isset($menu['parents'][$itemId])) {                                         
                                         $html .= createTreeView4($itemId, $menu, $dept, $role, $emp, $con);
                                         $html .= "</ul>";
                                      }
                                      $html .= '</li>';
                                   }                                   
                               } 
                                                                                      
                               return $html;
                            }
                            ?>
                            <?php 
        //Fetching access type and hierarchy level to give access.
        $session_id = $_SESSION['ERP_SESS_ID'];
        //echo $session_id;
        $qury_mnu = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
        $res = mysqli_fetch_object($qury_mnu);
        $a = $res->mstr_ref_id;
        if($a == 0){
          $qry1 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE emp_name='$session_id'");
          $res1 = mysqli_fetch_object($qry1);
          
          $dept = $res1->department_id;
          $emp_id = $res1->id;
          $access_type = $res1->access_type;
        
        } else {
          $qry2 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE ref_id='$a'");
          $res2 = mysqli_fetch_object($qry2);
          $dept = $res2->department_id;          
         $access_type = $res2->access_type;
         $emp_id = $res2->id;
          
         
        }
          $result_mnu = mysqli_query($con,"SELECT * FROM `master_menu`  WHERE `active_status`='1' ORDER BY `parent_id`, `position`"); 
                            $menus = array(
                                'items' => array(),
                                'parents' => array()
                            );
                            while($fetch=mysqli_fetch_object($result_mnu))
                            {                             
                            $menus['items'][$fetch->id] = $fetch;
                            $menus['parents'][$fetch->parent_id][] = $fetch->id;                            
                            }
                            $query6 = mysqli_query($con, "SELECT * FROM `master_emp_mnu_access` WHERE `emp_id`=" . $emp_id);                          
                           if(mysqli_num_rows($query6)>0){
                              echo createTreeView4(0, $menus, $dept, $access_type, $emp_id, $con);
                           } else {
                            echo createTreeView1(0, $menus, $dept, $access_type, $con);
                        }
        ?>