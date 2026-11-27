<?php
header("Access-Control-Allow-Origin:*");
header("Content-Type:application/json");
header("Access-Control-Allow-Methods:POST, GET, DELETE, PUT, PATCH, OPTIONS");
header("Access-Control-Allow-Headers:Content-Type,Access-Control-Allow-Headers,Authorization,X-Request-With");

require_once('../../../config.php');
// require_once('../attendance_function_new.php');
include_once('../../../approvalmatrixfunction.php');


$input_files = json_decode(file_get_contents('php://input'));




function attStatus($con, $newDate, $year, $loc_id, $loc_type, $emp_id, $lcdcnt='0', $egdcnt='0'){
    $yrMnth = date('Y-m', strtotime($newDate));
    $uniqueIds = $loc_id.'-'.$loc_type.'-'.$yrMnth;
    $qryStmnt = "SELECT att_status, sts_msg FROM attendance_status WHERE mstr_emp_id='$emp_id' AND att_date='$newDate'";
    $fetchdtl = mysqli_query($con, $qryStmnt);
    $fetchdtl_obj = mysqli_fetch_object($fetchdtl);
    $status = $fetchdtl_obj->att_status;
    $desc = $fetchdtl_obj->sts_msg;
    $datareturn = array("status"=>$status,"desc"=>$desc,"ltcnt"=>$lcdcnt,"egocnt"=>$egdcnt);
    return $datareturn;
}


/*
function saveNotice($con, $last_id, $type_name, $req_no, $page_url, $amount, $msg, $apprv_id, $created_id, $created_on){
    $wf_entry = mysqli_query($con,"INSERT INTO `wf_notification`(`last_id`,`type_name`, `req_no`, `page_url`, `amount`, `not_msg`, `approve_id`, `created_id`, `read_status`, `new_notif_status`, `created_at`) VALUES ('$last_id','$type_name','$req_no','$page_url','$amount','$msg','$apprv_id','$created_id', '0', '0', '$created_on')");
}
function getApprovalManualData($con, $stat, $menuid, $stage_no, $empid, $deptid, $refid='') {
        if ($stat == '0' || $stat == '2') {
           
            $approval_sqry = mysqli_query($con, "SELECT * FROM module_approval_matrix WHERE menu_id = '$menuid'");
            $getapproval = mysqli_fetch_object($approval_sqry);
            $parent_id = $getapproval->id;
            $approval_sqrydtls = mysqli_query($con, "SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
            $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
            if (isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type == 'RA') {
                // PEND WITH START FOR RA
                $splrsql = mysqli_query($con, "SELECT y.`auth_emp_id` FROM `hr_department` x, `module_set_reporting_auth` y WHERE y.`abbreviation`='$getapprovaldtls->emp_type' AND y.`auth_dept`=x.id AND y.`emp_id`='$empid' AND y.`auth_dept`='$deptid'");
                $emplid = [];
                foreach($splrsql as $value) {
                    $emplid[] = $value['auth_emp_id'];
                }
    
                if (in_array(1, $emplid)) {
                    array_push($emplid, 42);
                }
    
                $employeeid = implode(",", $emplid);
                $empdata = explode(',', $employeeid);

                $emparray = getEmpByName($con, $empdata);
                $data = "Pending With " . implode(", ", $emparray);
                // PEND WITH END FOR RA
            } elseif(isset($getapprovaldtls->emp_type) && $getapprovaldtls->emp_type != 'RA') {
                $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            } else {
                $approval_sqrydtls = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND Stage_no = 0");
                $getapprovaldtls = mysqli_fetch_object($approval_sqrydtls);
                $dtlsparentid = $getapprovaldtls->id;
                $employeeid = [];
                if($getapprovaldtls->emp_type == 'IN'){

                $approval_empdtls = mysqli_query($con,"SELECT * FROM module_approval_employee_details WHERE parent_id = '$dtlsparentid'");
                 $emplid = array();

                  while ($row = mysqli_fetch_object($approval_empdtls)) {
                       $emplid[] = $row->emp_id;
                   }
                     $employeeid[] = implode(",", $emplid);
               

                }else{
                 $employeeid[] = getEmpIdAprv($con,$getapprovaldtls->emp_type,$project_id='',$subproj_id='',$deptid,$empid);    
                }
               // print_r($employeeid);
                if($getapprovaldtls->emp_type == 'RA' ){

                    if (in_array(1, $employeeid)) {
                        array_push($employeeid, 42);
                    }

                    $employees = implode(",", $employeeid);
                    $empdata = explode(',', $employees);

                    $emparray = getEmpByName($con, $empdata);
                    $data = "Pending With " . implode(", ", $emparray);
                }else{
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                } 
            }
        } else {
            $data = statuswithother($con, 'hr_att_aprvl_history', 'refid', $refid, $stat, 'created_by');
        }
       
        return $data;
    }
    
    */


?>