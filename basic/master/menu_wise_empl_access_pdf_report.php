<?php ob_start();
require_once('../auth.php');
require_once('../config.php');
include_once('../approvalmatrixfunction.php');
include_once("../mpdf/mpdf/vendor/autoload.php");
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
    <h2 colspan="8" align="center">ALL Employee List for this Menu Access</h2>
    </div>');
// Set a simple Footer including the page number
$mpdf->setFooter('{PAGENO}');
ob_start();

?>
<div id="page_print">
    <div id="print_body">
        <div class="full_page">
            <table border="1" style="border-collapse: collapse; font-family: Arial; ">
                <thead>
                    <tr>
                        <th class="text-center">Sl No.</th>
                        <th class="text-center">Employee Name</th>
                        <th class="text-center">Department</th>
                        <th class="text-center">Location</th>
                        <th class="text-center">Position</th>
                        <th class="text-center">User Type</th>
                        <th class="text-center">Access Type</th>
                        <th class="text-center">Date of Joining</th>
                        
                    </tr>
                </thead>
                <tbody>
                    <?php
                    
                    
                    $empId = $_SESSION['ERP_SESS_ID'];
                    
                    
                    // CONDITION
                    
                    $altbsurch = isset($_GET['altbsurch']) ? mysqli_real_escape_string($con, $_GET['altbsurch']) : '';

                    $wherecon = "";
                    $query1 = "";

                    if (!empty($altbsurch)) {
            $wherecon .= " AND ("; 
            $wherecon .= " DATE_FORMAT(pt.`date_of_joining`, '%d-%m-%Y %H:%i:%s') LIKE '%$altbsurch%' ";
            $wherecon .= "OR l.`lname` LIKE '%$altbsurch%' ";
            $wherecon .= "OR d.`dept_name` LIKE '%$altbsurch%' ";            
            $wherecon .= "OR pt.`fullname` LIKE '%$altbsurch%' ";
            $wherecon .= "OR pt.`position` LIKE '%$altbsurch%' ";
            $wherecon .= "OR a.`access_type` LIKE '%$altbsurch%' ";
            
            $wherecon .= ")";
        }

$menuID = $_GET['menuid'];;
$result_mnu = mysqli_query($con, "SELECT `allow_emp` FROM `master_menu` WHERE `id` = '$menuID' ");
$wheremnu1 = '';
$empLists3='';
$empList_2  = array();
$fetch = mysqli_fetch_object($result_mnu);
    $arr = array_slice(unserialize($fetch->allow_emp),1);
    $empLists3 = implode(',',$arr);
    if($empLists3!=''){
    $wheremnu1 .= 'OR pt.name IN ('.$empLists3.')';
}
$wheremnu = getEmpList($menuID, $con);
//print_r($wheremnu);
$wheremnu1 = $wheremnu['0'];
$wheremnu2 = $wheremnu['1'];
$wheremnu3 = $wheremnu['2'];
$wheremnu4 = $wheremnu['3'];
$wheremnu5 = $wheremnu['4'];
$days = date("t");
$last_date = date("Y-m-d H:i:s",mktime (date("H"),date("i"),date("s"),(date("n")+1),0,date("Y")));
$query = "SELECT pt.*, l.`lname`, d.`dept_name`, a.`access_type` as user_type FROM (SELECT x.*,emp_data.`name`,emp_data.fullname  FROM `hr_employee_service_register` x JOIN (SELECT y.`id` AS name, x.id,y.fullname FROM  `hr_employee_service_register` x JOIN `mstr_emp` y  ON ((x.`ref_id` = 0 AND x.`emp_name` = y.`id`) OR (x.`ref_id` <> 0 AND y.`mstr_ref_id` = x.`ref_id`))) emp_data ON emp_data.`id` = x.`id` ) AS pt LEFT JOIN `hr_location` l ON pt.`location_id`=l.`id` LEFT JOIN `hr_department` d ON pt.`department_id` = d.`id` LEFT JOIN `hr_mstr_accesstype` a ON a.`id` = pt.`access_type` WHERE (pt.`addnl_lst_wrking_dt`='0000-00-00') AND pt.`date_of_joining`< '$last_date' AND pt.`emp_srvc_reg_update` = '1' $wheremnu1 $wherecon ORDER BY d.`dept_name` ASC";

    $result = mysqli_query($con, $query);                
                    $total_results = mysqli_num_rows($result);

                    if ($total_results == 0) // Set For Record Not Found 
                    {
                        $Error_message = "NO RECORDS FOUND.";
                    }else{
                        
                        $result_1 = mysqli_query($con, "SELECT `restict_emp`,`parent_id` FROM `master_menu`  WHERE `id` = '$menuID'");
    $fetch_1 = mysqli_fetch_object($result_1);
    $arr16 = unserialize($fetch_1->restict_emp);

                    $i = 1;
                    while ($fetch = mysqli_fetch_object($result)) {
                        if(!in_array($fetch->id,$arr16)){
                        $acc_type = '';
                        $dt = $fetch->date_of_joining;
            $datefomat = getdateformat($con); //D-M-Y
             $dts = date($datefomat, strtotime($dt)); 
            
            if($wheremnu2=='1'){
                $acc_type .= 'General';
            }  if(in_array($fetch->id,$wheremnu4)){
                $acc_type .= 'Person Wise'; 
            } if(in_array($fetch->id,$wheremnu5)){
                $acc_type .= 'Special Wise'; 
            }
                                        
                            foreach ($wheremnu3 as $key3 => $value3) {           $role =  $wheremnu3[$key3]['role'];
                            $dept = $wheremnu3[$key3][dept];
                                
                                if($role==$fetch->access_type && $dept==$fetch->department_id){
                $acc_type .= 'Department and Role Wise';
            
                                                
                                }                                             
                            }
                    ?>
                        <tr>
                            
                                    <td class="text-center"><?php echo $i; ?></td>

                                    <td class="text-center"><?php echo (!empty($fetch->fullname) ? $fetch->fullname : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->dept_name) ? $fetch->dept_name : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->lname) ? $fetch->lname : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->position) ? $fetch->position : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($fetch->user_type) ? $fetch->user_type : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($acc_type) ? $acc_type : 'Not Available'); ?></td>
                                    <td class="text-center"><?php echo (!empty($dts) ? $dts : 'Not Available'); ?></td>
                                    
                               
                        </tr>
                    <?php
                   $i++;}} }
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
    }
    th {
        background-color: #f9f9f9
    }
</style>';

$mpdf->WriteHTML($stylesheet, 1);
// send the captured HTML from the output buffer to the mPDF class for processing.
$mpdf->WriteHTML($html, 2);
// D is for download, I is for browser output, F is for local save, S is to return as string.
$mpdf->Output('menu_wise_empl_access.pdf', 'D');
exit;

?>