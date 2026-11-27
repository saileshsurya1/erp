<?php
require_once('../config.php');
require_once('../auth.php');
include_once('../approvalmatrixfunction.php');
$menuID = $_POST['menuID'];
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
$result_mnu = mysqli_query($con, "SELECT `allow_emp` FROM `master_menu` WHERE `id` = '$menuID' ");
$wheremnu1 = '';
$empLists3='';
$empList_2  = array();
$fetch = mysqli_fetch_object($result_mnu);
if($fetch->allow_emp==''){$arr = array();}else{
    $arr = array_slice(unserialize($fetch->allow_emp),1);}
    
    /*foreach ($arr as $key => $value) {
        array_push($empList_2, $value);
            
    }*/
    $empLists3 = implode(',',$arr);
    if($empLists3!=''){
    $wheremnu1 .= 'OR pt.name IN ('.$empLists3.')';
}
if (session_id() == "") {
    session_start();
}
$sessionid = $_SESSION['ERP_SESS_ID'];
$limit = $_POST['limit'];
$page = 1;
if (isset($_POST['page'])) {
    if ($_POST['page'] > 1) {
        $start = (($_POST['page'] - 1) * $limit);
        $page = $_POST['page'];
    } else {
        $start = 0;
    }
} else if (isset($_SESSION['pgNum'])) {
    if ($_POST['start'] == 0) {
        $start = 0;
    } else {
        $start = (($_SESSION['pgNum'] - 1) * $limit);
        $page = $_SESSION['pgNum'];
    }
} else {
    $start = 0;
}
$response = array();

$wherecon = $_POST['query'];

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
$pageName = $_POST['pageName'];

$_SESSION['pgNum'] = $page;

$filter_query = $query . ' LIMIT ' . $start . ', ' . $limit . '';
//echo $query; exit;
$statement = mysqli_query($con, $query);
$total_data = mysqli_num_rows($statement);
//$statement = mysqli_query($con, $filter_query);
$total_filter_data = mysqli_num_rows($statement);
$output = "";
$output1 = "";
$output .= '<input type="hidden" name="menuId" value="'.$menuID.'" />';
if ($pageName == "emp_menu_tracker") { 
    $mnuID = $_POST['menuID'];
    $result_1 = mysqli_query($con, "SELECT `restict_emp`,`parent_id` FROM `master_menu`  WHERE `id` = '$mnuID'");
    $fetch_1 = mysqli_fetch_object($result_1);
    if($fetch_1->restict_emp!=''){
    $arr16 = unserialize($fetch_1->restict_emp);}else{$arr16=array();}
    $mnuId  = $fetch_1->parent_id;
    if ($total_data > 0 ) {
        $i = $start + 1;
        while ($fetch = mysqli_fetch_object($statement)) {  
          
            $chkD = '';$trCls='';
           if(in_array($fetch->id,$arr16)){$chkD = 'checked';$trCls = 'hide';
            }
            $dt = $fetch->date_of_joining;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));            
            
            $output .= '<tr class="'.$trCls.'">';
            $output .= '<td>'.$i.'</td><td><input type="checkbox" class="form-check-input '.$chkD.'" id="choose_emp'.$i.'" name="choose_emp[]" value="'.$fetch->id.'" '.$chkD.' onChange="allowAccess(this);"></td>';
            $output .= '<td><label for="choose_emp'.$i.'"> ';            
            $output .= /*(!empty(getAllemployeedetails($con, $fetch->name, true)) ? getAllemployeedetails($con, $fetch->name, true) : 'Not Available')*/ $fetch->fullname. '</label></td>'; 
            $output .= '<td>' . (!empty($fetch->employee_id) ? $fetch->employee_id : 'Not Available') . '</td>';
            $output .= '<td>' . (!empty($fetch->dept_name) ? $fetch->dept_name : 'Not Available') . '</td>';
            $output .= '<td>' . (!empty($fetch->lname) ? $fetch->lname : 'Not Available') . '</td>';
            $output .= '<td>' . (!empty($fetch->position) ? $fetch->position : 'Not Available') . '</td>';
            $output .= '<td>' . (!empty($fetch->user_type) ? $fetch->user_type : 'Not Available') . '</td><td>';
            if($wheremnu2=='1'){
                $output .= 'General';
            }  if(in_array($fetch->id,$wheremnu4)){
                $output .= 'Person Wise'; 
            } if(in_array($fetch->id,$wheremnu5)){
                $output .= 'Special Wise'; 
            }
                                        
                            foreach ($wheremnu3 as $key3 => $value3) {   
                            $role =  $wheremnu3[$key3]['role']; 
                            $dept = $wheremnu3[$key3]['dept'];
                                
                                if($role==$fetch->access_type && $dept==$fetch->department_id){
                $output .= 'Department and Role Wise';
            
                                                
                                }                                             
                            } 
            
            $output .= '</td><td>' . (!empty($dts) ? $dts : 'Not Available') . '</td>';
            $output .= '</tr>';
            if(!$trCls == 'hide'){
            $i++;}
        
        }
        if ($i == 1 || $i == 0) {
            $output .= '<tr>';
            $output .= '<td class="text-center" colspan="7"><b style="color:red;">No Record Found</b></td>';
            $output .= '</tr>';
        }
    } else {
        $output .= '<tr>';
        $output .= '<td class="text-center" colspan="7"><b style="color:red;">No Record Found</b></td>';
        $output .= '</tr>';
    }
}

//new Pagination code
/*$total_links = ceil($total_data / $limit);
$page_links = [];
$side_count = 1;
$start = max(1, $page - $side_count);
$end = min($total_links, $page + $side_count);
if ($start > 2) {
    $page_links[] = 1;
    $page_links[] = 2;
    $page_links[] = '...';
} else {
    for ($i = 1; $i < $start; $i++) {
        $page_links[] = $i;
    }
}

for ($i = $start; $i <= $end; $i++) {
    $page_links[] = $i;
}
if ($end < $total_links - 2) {
    $page_links[] = '...';
    $page_links[] = $total_links - 1;
    $page_links[] = $total_links;
} else {
    for ($i = $end + 1; $i <= $total_links; $i++) {
        $page_links[] = $i;
    }
}

$start_entry = ($page - 1) * $limit + 1;
$end_entry = min($start_entry + $limit - 1, $total_data);

$output1 .= '
<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">Showing ' . $start_entry . ' to ' . $end_entry . ' of ' . $total_data . ' entries</div>
<div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
    <div class="pagination-container">
        <nav>
            <ul class="pagination m-0">';
if ($page > 1) {
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(1)">First</a></li>';
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page - 1) . ')">Previous</a></li>';
} else {
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
}
foreach ($page_links as $p) {
    if ($p === '...') {
        $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
    } elseif ($p == $page) {
        $output1 .= '<li class="page-item active"><a class="page-link" href="#">' . $p . '</a></li>';
    } else {
        $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
    }
}
if ($page < $total_links) {
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page + 1) . ')">Next</a></li>';
    $output1 .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $total_links . ')">Last</a></li>';
} else {
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
    $output1 .= '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
}

$output1 .= '</ul></nav></div></div>';*/

$response = [
    "tbl" => $output,
    //"pgHtml" => ($pageName == "PTI Apprv") ? '' : $output1,
    "modals" => $modals
];

echo json_encode($response);