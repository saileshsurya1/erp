<?php 
$filename = "Leave_apply_list_all_field.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php'); 
include_once('../../approvalmatrixfunction.php'); 
?>
<?php 
error_reporting(E_ALL);
$file = fopen($filename,"w");
$lineData = array("SL.NO","NAME","LOCATION","REQUEST NO","START DATE","END DATE","STATUS","CREATED ON","STAGE","DEPARTMENT","REPORTING PERSON");
 fputcsv($file,$lineData);

if(isset($_GET['lo_type'])) {
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $created_by = $_SESSION['ERP_SESS_ID'];
    $fromDate = $_GET["fromDate"];
    $toDate = $_GET["toDate"];
    $lname = $_GET["lname"]; 
    $Processed_by = $_GET["Processed_by"];
    $loc_type = $_GET["loc_type"];
    $status = $_GET["status"];
    $lo_type =$_GET["lo_type"];
    $query =$_GET["query"];
    $search_input_all=$_GET["search_input_all"];
      // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
      // exit();

    if ($fromDate != '' && $toDate != '') {
        $query .="  AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' "; 
    }
   if ($Processed_by != '') {
        $query .="  AND x.created_by ='$Processed_by' ";  
    }
    if ($lname != '') {
        $query .="  AND a.location ='$lname' ";
    }
    if ($loc_type != '') {
        $query .="  AND x.lv_app_req ='$loc_type' ";
    }
    if ($status != '') {
        $query .= " AND x.`first_approve_status` IN ($status) ";
    }
    if ($search_input_all != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;

        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false) {
                $search_input_all1 = $date->format('Y-m-d');
                $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $query .= " AND (x.lv_app_req LIKE '%" . $search_input_all . "%' OR x.id LIKE '%" . $search_input_all . "%' OR y.lname LIKE '%" . $search_input_all . "%' OR z.`fullname` LIKE '%" . $search_input_all . "%')";
        }
    }


      $short_by =" ORDER BY x.id DESC";
      $query .= $short_by;
      $result = mysqli_query($con, $query);
          $i=1;
          $j=1;
           $url = "hr/leave/leave_cancel_list_all.php";
           $menuid = getMenuById($con, $url);
          while ($fetch = mysqli_fetch_object($result)) {
               $eid=$fetch->created_by;
               $ftchfrmsrvc = mysqli_query($con, "SELECT x.id, x.fullname,z.dept_name, k.lname, y.reporting_person FROM mstr_emp x, hr_employee_service_register y, hr_department z, hr_location k WHERE x.id=y.emp_name AND y.department_id= z.id AND y.location_id=k.id AND x.id='$eid'");
               $mstrdata =mysqli_fetch_object($ftchfrmsrvc);
               $dhead = $mstrdata->reporting_person;
               $deph_name=mysqli_query($con,"SELECT fullname FROM mstr_emp WHERE id='$dhead'");
               $deph_namers=mysqli_fetch_object($deph_name);

             $sessionid = $_SESSION['ERP_SESS_ID'];
              $stat = $fetch->first;
              $stage_no = $fetch->cl_stage;
              $dt = $fetch->created_on;
              $datefomat = getdateformat($con); //D-M-Y
              $dts = date($datefomat, strtotime($dt));
              $table = "hr_leave_cancel_history";
              $fieldname = "lv_id";
              $refid = $fetch->x_id;
              $refcolmn = "app_status";
              $getfield = "stage_remark";
              $empid = $fetch->created_by;
              $deptid = getdeptid($con, $empid);
              $approver_array = array();
              $project_id = '';
              $subproj_id = '';
              $request_amount ='';
              $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
              $approver_array[] = $employeeid;
              
                  //for stage...
                    switch ($stat) {
                      case 0:
                      case 2:
                          $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                          break;
                      case 7:
                          $data = "Self canceled by $fetch->fullname";
                          break;
                      default:
                          $data = statuswithother($con, 'hr_leave_app_history', 'lv_id', $fetch->x_id, $stat, 'action_by');
                          break;
                    }
                    //for status...//for status color...//for stage color...  
                    switch ($stat) {
                      case '0':
                        $status = 'Raised';
                          break;
                      case '6':
                        $status = 'Reject';
                          break;
                      case '3':
                        $status = 'Recheck';
                          break;
                      case '4':
                        $status = 'Hold';
                          break;
                      case '7':
                        $status = 'Self Cancel';
                          break;
                      case '1':
                        $status = 'Final Stage';
                          break;
                      default:
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    }

              if ($lo_type == 'pending'){
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values) ) {
                  $slno       =  $i++;
                  $created_by =  $fetch->fullname;
                  $loc_name   =  $fetch->lname;
                  $req        =  $fetch->req_no;
                  $f_date     =  date('d-m-Y', strtotime($fetch->from_date));
                  $t_date     =  date('d-m-Y', strtotime($fetch->to_date));
                  $status     =  $status;
                  $created_on =  date('d-m-Y H:i:s', strtotime($fetch->created_on));
                  $stg        =  $data;
                  $dep        =  $mstrdata->dept_name;
                  $rep        =  $deph_namers->fullname;
                  $lineData = array($slno,$created_by,$loc_name,$req,$f_date,$t_date,$status,$created_on,$stg,$dep,$rep);
                  fputcsv($file,$lineData);
                }
              }else{

                  $slno       =  $i++;
                  $created_by =  $fetch->fullname;
                  $loc_name   =  $fetch->lname;
                  $req        =  $fetch->req_no;
                  $f_date     =  date('d-m-Y', strtotime($fetch->from_date));
                  $t_date     =  date('d-m-Y', strtotime($fetch->to_date));
                  $status     =  $status;
                  $created_on =  date('d-m-Y H:i:s', strtotime($fetch->created_on));
                  $stg        =  $data;
                  $dep        =  $mstrdata->dept_name;
                  $rep        =  $deph_namers->fullname;
                  $lineData = array($slno,$created_by,$loc_name,$req,$f_date,$t_date,$status,$created_on,$stg,$dep,$rep);
                  fputcsv($file,$lineData);
              }
           }
}
fclose($file); 
 readfile($filename);
 // deleting file
 unlink($filename);
 exit();
?>