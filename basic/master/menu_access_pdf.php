<?php
ob_start();
require_once('../auth.php');
require_once('../config.php');

include_once("../mpdf/mpdf/vendor/autoload.php");
include_once('../approvalmatrixfunction.php');
$emp_name = $_REQUEST['raise_by'];
$menuID = $_REQUEST['menuid'];
$mpdf = new \Mpdf\Mpdf([
    'mode' => 'c',
    'format' => 'A4-L',
    'default_font_size' => 11,
    'default_font' => 'Calibri',
    'margin_left' => 10,
    'margin_right' => 10,
    'margin_top' => 10,
    'margin_bottom' => 10,
    'margin_header' => 5,
    'margin_footer' => 5,
    'orientation' => 'L'
]);
$mpdf->SetHTMLHeader('
    <div style="text-align: center; font-weight: 600;">
        <h2 colspan="15" align="center">Employee wise Menu Access</h2>
    </div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();
function createOptionView($menu, $con)
         {                         
                     $query = mysqli_query($con, "SELECT * FROM `master_menu` WHERE `id`=" . $menu);
                     $sql = mysqli_fetch_object($query);
                     $j = 1;
                     if ($sql->parent_id==0)
                     {
                          $html = $sql->menu_nme.'<span> &nbsp;&gt;&gt;&nbsp; </span>';                         
                     }
                     else
                     {
                         $html = $sql->menu_nme.'<span> &nbsp;&gt;&gt;&nbsp; </span>';         
                     } 

                     if (!$sql->id==0)
                            {  
                            $html1 = createOptionView($sql->parent_id, $con);     
                           $html1 .= $html;
                            }
             return $html1;
         }
function createTreeView1($parent, $menu, $unserialize_mnu,$emp_id,$access_type,$department_id, $con) {
    $html = ""; 
    if (isset($menu['parents'][$parent])){
        foreach ($menu['parents'][$parent] as $itemId){
            $html.= '<tr>';
            if (isset($menu['parents'][$itemId])) {                
                //$index10 = array_search($menu['items'][$itemId]->id, array_column($unserialize_mnu, 'mnuID')); 
            }
            else
            {  
                $index7 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));                
               if ($index7>-1) { 
                   if($menu['items'][$itemId]->url==1){
                    $html.= '<td>'.createOptionView($itemId, $con).'</td>'; 
                    $wheremnu = getEmpList($itemId, $con);
$wheremnu2 = $wheremnu['1'];
$wheremnu3 = $wheremnu['2'];
$wheremnu4 = $wheremnu['3'];
$wheremnu5 = $wheremnu['4'];
                $html.= '<td class="text-center">';
if($wheremnu2=='1'){
                $html.= 'General';
            }  if(in_array($emp_id,$wheremnu4)){
                $html.= 'Person Wise'; 
            } if(in_array($emp_id,$wheremnu5)){
                $html.= 'Special Wise'; 
            }
                                        
                            foreach ($wheremnu3 as $key3 => $value3) {           $role =  $wheremnu3[$key3]['role'];
                            $dept = $wheremnu3[$key3][dept];
                                
                                if($role==$access_type && $dept==$department_id){
                $html.= 'Department and Role Wise';
            
                                                
                                }                                             
                            }
                            $html.= '</td>';
                   }
                } 
              }
            if (isset($menu['parents'][$itemId])) {
                $html.= createTreeView1($itemId, $menu, $unserialize_mnu,$emp_id,$access_type,$department_id,$con);
                //$html.= '</tr>';
                                
            }
           $i++; 
        }
    }    
    return $html;
}
function createTreeView4($parent, $menu, $unserialize_mnu,$emp_id,$access_type,$department_id,$con) {
    $html = "";
    if (isset($menu['parents'][$parent])) {
        foreach ($menu['parents'][$parent] as $itemId) {
            $html.= '<tr>';
                          
                $index16 = array_search($itemId, array_column($unserialize_mnu, 'mnuID'));                
                if ($index16>-1) {
                    if($menu['items'][$itemId]->url==1){
                    $html.= '<td>'.createOptionView($itemId, $con).'</td>';
                    $wheremnu = getEmpList($itemId, $con);
$wheremnu2 = $wheremnu['1'];
$wheremnu3 = $wheremnu['2'];
$wheremnu4 = $wheremnu['3'];
$wheremnu5 = $wheremnu['4'];
$html.= '<td class="text-center">';
if($wheremnu2=='1'){
                $html.= 'General';
            }  if(in_array($emp_id,$wheremnu4)){
                $html.= 'Person Wise'; 
            } if(in_array($emp_id,$wheremnu5)){
                $html.= 'Special Wise'; 
            }
                                        
                            foreach ($wheremnu3 as $key3 => $value3) {           $role =  $wheremnu3[$key3]['role'];
                            $dept = $wheremnu3[$key3][dept];
                                
                                if($role==$access_type && $dept==$department_id){
                $html.= 'Department and Role Wise';
            
                                                
                                }                                             
                            }
                            $html.= '</td>';
                }                
                }
            if (isset($menu['parents'][$itemId])) {
                $html.= createTreeView4($itemId, $menu, $unserialize_mnu,$emp_id,$access_type,$department_id,$con);
                
                //$html.= '</tr>';

            }
            
           
        }
    }   
    return $html;
}
function getEmpList($menu, $con) { 
$empList = array(); 
$empList_1 = array();  
    $mnu = '"'.$menu.'";s:7:"accType";s:1:"1";';
    $query6 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`= '0' AND `mnu_id` LIKE CONCAT('%$mnu%')");
    $sql6 = mysqli_num_rows($query6);
    if ($sql6 > 0) {
        $emplCon = '';
        $emplCon1 = '1';
    } else {
        $emplCon ='';
        $query5 = mysqli_query($con, "SELECT `dept_id`, `role` FROM `master_menu_access` WHERE `dept_id`<> '0' AND `mnu_id` LIKE CONCAT('%$mnu%')");
        $sql5 = mysqli_num_rows($query5);
        if ($sql5 > 0) {
            $emplCon2 = array();
            $emplCon .= " AND (  ";
            while($sql5 = mysqli_fetch_object($query5)){
                $emplCon .= " (pt.`department_id` = '$sql5->dept_id' AND pt.`access_type` = '$sql5->role') OR ";
                
                array_push($emplCon2,array('dept'=>$sql5->dept_id,'role'=>$sql5->role)); 
            }
       }
       if($sql5 == '0' && $sql6 == 0){
           $emplCon .= " AND (";
       }
       else if ($sql5 == '0'){
             $emplCon .= " OR";                        
            }                
    $query7 = mysqli_query($con, "SELECT `emp_id`  FROM `master_emp_mnu_access` WHERE `mnu_id` LIKE CONCAT('%$mnu%')");
    if (mysqli_num_rows($query7) > 0) { 
                            
        while($sql7 = mysqli_fetch_object($query7)){
                array_push($empList, $sql7->emp_id);
            }
          }
          $query10 = mysqli_query($con, "SELECT `emp_id`, `dept_id` FROM `master_emp_mnu_access` WHERE `dept_id`<>''");
          if (mysqli_num_rows($query10) > 0) {
            
          $sql10 = mysqli_fetch_object($query10);                        
          $arr14 = unserialize($sql->dept_id);
           foreach ($arr14 as $key => $value) {              
               $role = $value['role'];  
                 foreach ($role as $key2 => $value2) {                                                                    
                        if ($value2['accType'] == 1) { 
                            $query12 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $value['deptID'] . " AND `role`=" . $value2['roleID']);                           
                            $sql12 = mysqli_fetch_object($query12);
                            $arr15 = unserialize($sql12->mnu_id);                                           
                            foreach ($arr15 as $key3 => $value3) {                                                
                                if ($value3['accType'] === 0) { 
                                    unset($arr15[$key3]);                                    
                                }
                                if(in_array($menu, $arr15)){
                                  array_push($empList_1, $sql10->emp_id);              
                                }                                             
                            }                            
                                                                
                        }
                } 
            }                                            
            }
            $result = array_merge($empList, $empList_1);
            
            $empLists2 = implode(',',$result);
            $emplCon .= ' pt.id IN ('.$empLists2.')';
            $emplCon3 = $empList;
            $emplCon4 = $empList_1;
            $emplCon .= ' )';
    }            
                    /*JOIN `master_emp_mnu_access` z ON z.`emp_id` = x.`id` AND z.`mnu_id` LIKE CONCAT('%mnu%') */
    return array($emplCon,$emplCon1,$emplCon2,$emplCon3,$emplCon4);
}
?>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1" style="border-collapse: collapse; font-family: Arial; ">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">Sr. No.</th>
                        <th class="text-center">Menu</th>
                         <th class="text-center">Access Type</th>
                                                <th class="text-center"> Employee Name</th>
                                                
                                                <th class="text-center">Department</th>
                                                <th class="text-center">Location</th>
                                                <th class="text-center">Position</th>
                                                <th class="text-center">User Type</th>
                                                
                                                <th class="text-center">Date of Joining</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Build and render the same menu-access output into the PDF table.
                    // Use the incoming empID request value (sanitized).
                    $session_id = isset($_REQUEST['raise_by']) ? mysqli_real_escape_string($con, $_REQUEST['raise_by']) : '';

                   /* if ($session_id == '') {
                        echo '<tr><td colspan="2" class="text-center">No employee specified.</td></tr>';
                    } else*/ if(!$session_id==''){
                        $last_date = date("Y-m-d H:i:s",mktime (date("H"),date("i"),date("s"),(date("n")+1),0,date("Y")));
    
     $query = "SELECT pt.*, l.`lname`, d.`dept_name`, a.`access_type` as user_type FROM (SELECT x.*,emp_data.`name`,emp_data.fullname  FROM `hr_employee_service_register` x JOIN (SELECT y.`id` AS name, x.id,y.fullname FROM  `hr_employee_service_register` x JOIN `mstr_emp` y  ON ((x.`ref_id` = 0 AND x.`emp_name` = y.`id`) OR (x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id`))) emp_data ON emp_data.`id` = x.`id` ) AS pt LEFT JOIN `hr_location` l ON pt.`location_id`=l.`id` LEFT JOIN `hr_department` d ON pt.`department_id` = d.`id` LEFT JOIN `hr_mstr_accesstype` a ON a.`id` = pt.`access_type` WHERE (pt.`addnl_lst_wrking_dt`='0000-00-00') AND pt.`date_of_joining`< '$last_date' AND pt.`emp_srvc_reg_update` = '1' AND pt.`name` = '$session_id'";

$statement = mysqli_query($con, $query);
$fetchs = mysqli_fetch_object($statement);
$dt = $fetchs->date_of_joining;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
                        // Fetch master ref id
                        $qury_mnu = mysqli_query($con, "SELECT mstr_ref_id FROM mstr_emp WHERE id='$session_id'");
$res = mysqli_fetch_object($qury_mnu);

$a = $res->mstr_ref_id;
if ($a == 0) {
    $qry1 = mysqli_query($con, "SELECT id,department_id, access_type FROM hr_employee_service_register WHERE emp_name='$session_id'");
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
$emplMnu = ':"'.$emp_id.'";';
if(!$menuID==''){
    $wherecon2 = ' AND `id` = '.$menuID;
}
  $result_mnu = mysqli_query($con, "SELECT `id`, `menu_nme`, `menu_link`, `icon`, `parent_id`,`url` FROM `master_menu` WHERE `active_status`='1' $wherecon2 AND (`restict_emp` NOT LIKE '%$emplMnu%' ) ORDER BY `parent_id`, `position`");
                $menus = array('items' => array(), 'parents' => array());
                while ($fetch = mysqli_fetch_object($result_mnu)) {
                    $menus['items'][$fetch->id] = $fetch;
                    $menus['parents'][$fetch->parent_id][] = $fetch->id;
                } 
                $query6 = mysqli_query($con, "SELECT `mnu_id`,`dept_id`  FROM `master_emp_mnu_access` WHERE `emp_id`=" . $emp_id);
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
                        $arr14 = unserialize($sql->dept_id);
                        if($arr10==''){
                                              $arr10 = array('');
                                          }
                        $arr2 = array();
                        foreach ($arr14 as $key1 => $value1) {
                                  $role1 = $value1['role'];  
                                     foreach ($role1 as $key2 => $value2) {                                                                    
                                      if ($value2['accType'] == 1) { 
                                      $query12 = mysqli_query($con, "SELECT * FROM `master_menu_access` WHERE `dept_id`=" . $value1['deptID'] . " AND `role`=" . $value2['roleID']);                           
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
                                           $arr2 = array_merge($arr2 , $arr15);                                    
                                      }
                                   }                                
                               } 
                                
                        $arr14 = unserialize($sql->dept_id);
                        if($arr10==''){
                                              $arr10 = array('');
                                          }  
                               if($arr14==''){
                                 $result = array_merge($arr, $arr6, $arr10);
                               } else{
                                 $result = array_merge($arr, $arr6, $arr10, $arr2);
                               }                               
                               foreach ($result as $key => $value) {
                                if ($value['accType'] === 0) {
                                    unset($result[$key]);                                    
                                }                               
                            }
                            if(!$menuID==''){
        $result_3 = mysqli_query($con, "SELECT `parent_id` FROM `master_menu`  WHERE `id` = '$menuID'");
    $fetch_3 = mysqli_fetch_object($result_3);
    
    
    $output = createTreeView4($fetch_3->parent_id, $menus, $result,$emp_id,$access_type,$dept, $con);
}else{
                        $output = createTreeView4(0, $menus, $result,$emp_id,$access_type,$dept, $con);
}                 
                        // Add numbering
                        $counter = 1;
                        $rows = explode('<tr>', $output);
                        foreach ($rows as $row) {
                            if (trim($row) != '' && strpos($row, '<td>') !== false) {
                                echo '<tr><td style="text-align: center;">' . $counter . '</td>' . str_replace('<tr>', '', $row) . '</tr>';
                                echo '<td class="text-center">' .$fetchs->fullname. '</td>';            
            echo '<td class="text-center">' . (!empty($fetchs->dept_name) ? $fetchs->dept_name : 'Not Available') . '</td>';
            echo '<td class="text-center">' . (!empty($fetchs->lname) ? $fetchs->lname : 'Not Available') . '</td>';
            echo '<td class="text-center">' . (!empty($fetchs->position) ? $fetchs->position : 'Not Available') . '</td>';
            echo '<td class="text-center">' . (!empty($fetchs->user_type) ? $fetchs->user_type : 'Not Available') . '</td>';
             
            
            echo '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
                                $counter++;
                            }
                        }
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
                        $result = array_merge($arr, $arr6);
                              foreach ($result as $key => $value) {
                                if ($value['accType'] === 0) {
                                    unset($result[$key]);                                    
                                }                               
                            } 
                            if(!$menuID==''){
        $result_3 = mysqli_query($con, "SELECT `parent_id` FROM `master_menu`  WHERE `id` = '$menuID'");
    $fetch_3 = mysqli_fetch_object($result_3);
    
    
    $output = createTreeView1($fetch_3->parent_id, $menus, $result,$emp_id,$access_type,$dept, $con);
}else{
                        $output = createTreeView1(0, $menus, $result,$emp_id,$access_type,$dept, $con);
}  
                        // Add numbering
                        $counter = 1;
                        $rows = explode('<tr>', $output);
                        foreach ($rows as $row) {
                            if (trim($row) != '' && strpos($row, '<td>') !== false) {
                                echo '<tr><td style="text-align: center;">' . $counter . '</td>' . str_replace('<tr>', '', $row) . '</tr>';
                                echo '<td class="text-center">' .$fetchs->fullname. '</td>';            
            echo '<td class="text-center">' . (!empty($fetchs->dept_name) ? $fetchs->dept_name : 'Not Available') . '</td>';
            echo '<td class="text-center">' . (!empty($fetchs->lname) ? $fetchs->lname : 'Not Available') . '</td>';
            echo '<td class="text-center">' . (!empty($fetchs->position) ? $fetchs->position : 'Not Available') . '</td>';
           echo '<td class="text-center">' . (!empty($fetchs->user_type) ? $fetchs->user_type : 'Not Available') . '</td>';
             
            
            echo '<td class="text-center">' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
                                $counter++;
                            }
                        }
                    }
  }else if(!$_REQUEST['menuid']==''){
                    
$result_mnu = mysqli_query($con, "SELECT `allow_emp` FROM `master_menu` WHERE `id` = '$menuID' ");
$wheremnu1 = '';
$empLists3='';
$empList_2  = array();
$fetch = mysqli_fetch_object($result_mnu);
if($fetch->allow_emp==''){$arr = array();}else{
    $arr = array_slice(unserialize($fetch->allow_emp),1);}
    
    $empLists3 = implode(',',$arr);
    if($empLists3!=''){
    $wheremnu1 .= 'OR pt.name IN ('.$empLists3.')';
}
$wherecon = $_REQUEST['query'];

$wheremnu = getEmpList($menuID, $con);
//print_r($wheremnu);
$wheremnu1 = $wheremnu['0'];
$wheremnu2 = $wheremnu['1'];
$wheremnu3 = $wheremnu['2'];
$wheremnu4 = $wheremnu['3'];
$wheremnu5 = $wheremnu['4'];
$days = date("t");
$last_date = date("Y-m-d H:i:s",mktime (date("H"),date("i"),date("s"),(date("n")+1),0,date("Y")));
$result_2 = implode(',',array_reverse($wheremnu4));
if($wherecon=='' && $wheremnu1!=''){
    $wherecon .= ' ORDER BY FIELD(pt.id, '.$result_2.')';
}
$query = "SELECT pt.*, l.`lname`, d.`dept_name`, a.`access_type` as user_type FROM (SELECT x.*,emp_data.`name`,emp_data.fullname  FROM `hr_employee_service_register` x JOIN (SELECT y.`id` AS name, x.id,y.fullname FROM  `hr_employee_service_register` x JOIN `mstr_emp` y  ON ((x.`ref_id` = 0 AND x.`emp_name` = y.`id`) OR (x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id`))) emp_data ON emp_data.`id` = x.`id` ) AS pt LEFT JOIN `hr_location` l ON pt.`location_id`=l.`id` LEFT JOIN `hr_department` d ON pt.`department_id` = d.`id` LEFT JOIN `hr_mstr_accesstype` a ON a.`id` = pt.`access_type` WHERE (pt.`addnl_lst_wrking_dt`='0000-00-00') AND pt.`date_of_joining`< '$last_date' AND pt.`emp_srvc_reg_update` = '1' $wheremnu1 $wherecon";


//$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
//echo $query; exit;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);

$total_filter_data = mysqli_num_rows($statement);



    $mnuID = $_REQUEST['menuid'];
    $result_1 = mysqli_query($con, "SELECT `restict_emp`,`parent_id` FROM `master_menu`  WHERE `id` = '$mnuID'");
    $fetch_1 = mysqli_fetch_object($result_1);
    $arr16 = unserialize($fetch_1->restict_emp);
    $mnuId  = $fetch_1->parent_id;
    if ($total_data > 0 ) {
        $i = 1;
        while ($fetch = mysqli_fetch_object($statement)) {  
            
            
            $dt = $fetch->date_of_joining;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));            
            
            echo '<tr>';
            echo '<td>'.$i.'</td>';
            echo '<td>'.createOptionView($mnuID, $con).'</td><td>';
            if($wheremnu2=='1'){
                echo 'General';
            }  if(in_array($fetch->id,$wheremnu4)){
                echo 'Person Wise'; 
            } if(in_array($fetch->id,$wheremnu5)){
                echo 'Special Wise'; 
            }
                                        
                            foreach ($wheremnu3 as $key3 => $value3) {           $role =  $wheremnu3[$key3]['role'];
                            $dept = $wheremnu3[$key3][dept];
                                
                                if($role==$fetch->access_type && $dept==$fetch->department_id){
                echo 'Department and Role Wise';
            
                                                
                                }                                             
                            }
            echo '</td><td> ';            
            echo  $fetch->fullname. '</td>';
            
            echo '<td>' . (!empty($fetch->dept_name) ? $fetch->dept_name : 'Not Available') . '</td>';
            echo '<td>' . (!empty($fetch->lname) ? $fetch->lname : 'Not Available') . '</td>';
            echo '<td>' . (!empty($fetch->position) ? $fetch->position : 'Not Available') . '</td>';
            echo '<td>' . (!empty($fetch->user_type) ? $fetch->user_type : 'Not Available') . '</td>';
             
            
            echo '<td>' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
            echo '</tr>';
            
            $i++;
        
        }
        if ($i == 1 || $i == 0) {
            echo '<tr>';
            echo '<td class="text-center" colspan="9"><b style="color:red;">No Record Found</b></td>';
            echo '</tr>';
        }
    } else {
        echo '<tr>';
        echo '<td class="text-center" colspan="9"><b style="color:red;">No Record Found</b></td>';
        echo '</tr>';
    }

}
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php

$html = ob_get_contents();
ob_end_clean();
$html = mb_convert_encoding($html, 'UTF-8', 'UTF-8');
$stylesheet = '<style>
    table {
        border-collapse: collapse;
        width: 100%;
    }
    th, td {
        border: 1px solid black;
        padding: 5px;
    }
    th {
        background-color: #f9f9f9
    }
    td span:last-child {
    display: none;
}
</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('Manage_Menu_Wise_Access.pdf', 'D');
exit;

?>