<?php
require_once('../../auth.php');
require_once('../../config.php');
date_default_timezone_set("Asia/Calcutta");
include_once('../../approvalmatrixfunction.php');
//if(isset($_POST["intValue"]) && ($_POST["fromDate"]) && ($_POST["toDate"]) && ($_POST["empname"]) && ($_POST["deptname"]) && ($_POST["locname"]) && ($_POST["dept_head"]) && ($_POST["ra"]) &&($_POST['status'])) {
  if(isset($_POST["intValue"])){
    //echo "<pre>"; print_r($_POST['status']); exit;
    $table      = '';
    $tabId      = $_POST["intValue"];
    $fromDate   = $_POST["fromDate"];
    $toDate     = $_POST["toDate"];
    $empname    = $_POST["empname"];
    $deptname   = $_POST["deptname"];
    $locname    = $_POST["locname"];
    $dept_head  = $_POST["dept_head"];
    $ra         = $_POST['ra'];
    $status     = $_POST['status']; 


    $wherecon="";
    // if ($fromDate) {
    //  $wherecon .=" AND x.from_dt = '".$fromDate."' ";
    // }
    // if ($toDate) {
    //  $wherecon .=" AND x.to_dt = '".$toDate."' ";
    // }
    if ($empname) {
        $wherecon .=" AND z.fullname = '".$empname."' ";
    }
    if ($deptname) {
     $wherecon .=" AND p.dept_name = '".$deptname."' ";
    }
    if ($locname) {
     $wherecon .=" AND q.lname = '".$locname."' ";
    }
    if ($dept_head) {
     $wherecon .=" AND x.dep_head = '".$dept_head."' ";
    }
    if ($ra) {
     $wherecon .=" AND x.ra = '".$ra."' ";
    }
    if ($status) {
     $wherecon .=" AND x.status = '".$status."' ";
    }
    if ($fromDate && $toDate) {
        $date1 = date("Y-m-d", strtotime($fromDate));
        $date2 = date("Y-m-d", strtotime($toDate));
        $wherecon .="  AND DATE(x.created_on) BETWEEN '$date1' AND '$date2' ";
    }
    if($tabId == '1'){
         if ($fromDate != '' || $toDate != '' || ($empname != '' && $empname != 'null') || ($deptname != '' && $deptname != 'null') || ($locname != '' && $locname != 'null') || ($dept_head != '' && $dept_head != 'null') || ($ra != '' && $ra != 'null') || ($status != '' && $status != 'null')) {  
     $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,p.dept_name,q.lname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z, hr_department p,hr_location q WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.dept_id=p.id AND x.loc_id=q.id ".$wherecon." ORDER BY id DESC");
     }else{
        $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,p.dept_name,q.lname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z, hr_department p,hr_location q WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.dept_id=p.id AND x.loc_id=q.id ORDER BY id DESC");
     }
     }elseif($tabId == '2') {

     $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,p.dept_name,q.lname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z, hr_department p,hr_location q WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.dept_id=p.id AND x.loc_id=q.id AND x.status='1' ".$wherecon." ORDER BY id DESC");
 
    }elseif($tabId == '3'){
       $result = mysqli_query($con,"SELECT x.*,z.fullname,z.designation,y.lname, a.dept_name from hr_wfh_emp_details x, mstr_emp z,hr_location y, hr_department a WHERE x.mstr_emp_id=z.id AND x.loc_id=y.id AND x.dept_id=a.id  AND x.status='0' ".$wherecon." ORDER BY id DESC");
       //echo "SELECT x.*,z.fullname,z.designation,y.lname, a.dept_name from hr_wfh_emp_details x, mstr_emp z,hr_location y, hr_department a WHERE x.mstr_emp_id=z.id AND x.loc_id=y.id AND x.dept_id=a.id AND x.status='0' ".$wherecon." ORDER BY id DESC"; exit;
     
     }elseif($tabId == '4'){
       $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,p.dept_name,q.lname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z, hr_department p,hr_location q WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.dept_id=p.id AND x.loc_id=q.id AND x.status='6' ".$wherecon." ORDER BY id DESC");
     
     }elseif($tabId == '5'){
        if ($fromDate != '' || $toDate != '' || ($empname != '' && $empname != 'null') || ($deptname != '' && $deptname != 'null') || ($locname != '' && $locname != 'null') || ($dept_head != '' && $dept_head != 'null') || ($ra != '' && $ra != 'null') || ($status != '' && $status != 'null')) {
      $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,p.dept_name,q.lname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z, hr_department p,hr_location q WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.dept_id=p.id AND x.loc_id=q.id AND x.status='3' ".$wherecon." ORDER BY id DESC");
     }else{
        $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,p.dept_name,q.lname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z, hr_department p,hr_location q WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.dept_id=p.id AND x.loc_id=q.id AND x.status='3' ORDER BY id DESC");
     }
     }elseif($tabId == '6'){
        $currentdt = date("Y-m-d");
     $result = mysqli_query($con,"SELECT x.*,y.location_id,y.department_id,y.dept_head,y.reporting_person,z.designation,z.fullname,p.dept_name,q.lname FROM hr_wfh_emp_details x,hr_employee_service_register y,mstr_emp z, hr_department p,hr_location q WHERE x.srvc_reg_id=y.id AND x.mstr_emp_id=z.id AND x.dept_id=p.id AND x.loc_id=q.id AND x.to_dt > '$currentdt' AND x.stage ='11' ".$wherecon." ORDER BY x.id DESC");
     }
    
    $table.='<div id="tab'.$tabId.'" class="tab-pane fade in active">
    <div class="col-12 table-responsive">
        <table class="table table-striped table-bordered table-hover" id="taskTable'.$tabId.'">
            <thead class="bg-dark">
            <tr class="bg-dark">
                <th class="sn">S/N</th>
                 <th class="invoicenum px-2">EMPLOYEE NAME</th>
                 <th class="text-center rwqno px-2">DEPARTMENT</th>
                 <th class="text-center pi px-2">LOCATION</th>
                 <th class="invoicenum px-2">DEPARTMENT HEAD</th>
                 <th class="text-center rwqno px-2">REPORTING AUTHORITY</th>
                 <th class="text-center rwqno px-2">EMPLOYEE CODE</th>
                 <th class="text-center status px-2">DESIGNATION</th>
                 <th class="text-center operations px-2">WFH FROM DATE</th>
                 <th class="text-center operations px-2">WFH TO DATE</th>
                 <th class="text-center operations px-2">WFH STATUS</th>
                 <th class="text-center operations px-2">RAISED BY </th>
                 <th class="text-center operations px-2">RAISED DATE</th>
                 <th class="text-center operations px-2">APPROVAL</th>
                 <th class="text-center viewp px-2">OPERATIONS</th>
            </tr>
            </thead><tbody>';
    $i = 1;
    $taskType = '';
    while ($row  = mysqli_fetch_object($result)) {
//dept name

         $dept_id=$row->dept_id;
         $empdetailsm = mysqli_query($con, "SELECT y.dept_name,y.id as dept_id FROM `hr_department` y WHERE y.id=$dept_id and id !=0");
         $empdtlsm = mysqli_fetch_object($empdetailsm);
//loc name
         $location_id=$row->loc_id;
         $empdetailsm = mysqli_query($con, "SELECT y.lname,y.id as loc_id FROM `hr_location` y WHERE y.id=$location_id and id !=0");
         $empdtlsm1 = mysqli_fetch_object($empdetailsm);
//dept head
         $dept_head=$row->dep_head;
         $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id=$dept_head");
         $empdtlsm2 = mysqli_fetch_object($empdetailsm);
//ra
         $reporting_person=$row->ra;
                $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id=$reporting_person");
                  $empdtlsm3 = mysqli_fetch_object($empdetailsm);
//raised by
         $createdby=$row->created_by;
         $empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id=$createdby");
         $empdtlsm4 = mysqli_fetch_object($empdetailsm);
//status
        //$table = "hr_wfh_msg_details"; //details table name
        $fieldname = "wfh_id"; // parent id coulmn name in details table
        $getfield = "stage_remark";
        $refid = $row->id; //parent id of main table
        $refcolmn = "app_status";
        $stat = $row->status;
     if ($stat == '0') {
         $status = 'Request Raised';
         $color = 'color:Orange';
     } else {
         $status =  getstatus($con, 'hr_wfh_msg_details',$fieldname, $refid ,$getfield,$refcolmn);
         $color = 'color:blue';
     }

//pending with
        $empid = $row->created_by;
        $url = "hr/WFH/hr_wfh_list.php";
        $menuid = getMenuById($con, $url);
        $deptid = getdeptid($con, $empid);
        $stage_no = $row->stage;
        $stat = $row->status;
        if ($stat == 0 || $stat == 2) {
            $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
            $color = 'color:Red';
        } else {
            $data = statuswithother($con, 'hr_wfh_msg_details', 'wfh_id', $row->id, $stat, 'emp_name');
            $color = 'color:Green';
        }          

    $table .='<tr>
             <td>'.$i++.'</td>
             <td>'.$row->fullname.'</td>
             <td>'.$empdtlsm->dept_name.'</td>
             <td>'.$empdtlsm1->lname.'</td>
             <td>'.$empdtlsm2->fullname.'</td>
             <td>'.$empdtlsm3->fullname. '</td>
             <td>'.$row->employee_id.'</td>
             <td>'.$row->designation.'</td>
             <td>'.$row->from_dt.'</td>
             <td>'.$row->to_dt.'</td>
             <td>';
    $table .='<b style="'.$color.'">'.$status.'
              </td>
             <td>'.$empdtlsm4->fullname. '</td>
             <td>'.$row->created_on.'</td>
             <td>';
    $table .='<b style="'.$color.'">'. $data.'</td>
             <td class="text-center viewp">
                <a href="hr_wfh_view.php?id='.$row->id.'" class="btn btn-primary btn-xs fw-bolder">View</a>
             </td>
          </tr>';
        }
    
    $table .='</tbody></table></div></div>';
    echo $table;
}
?>