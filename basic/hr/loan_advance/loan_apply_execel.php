<?php 
$filename = "Loan_apply_list_all_field.csv";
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
$lineData = array("SL.NO","REQUEST ID","NAME","DOJ","ORGANISATION","DEPARTMENT","LOCATION","SALARY","REQUESTED AMOUNT","APPROVED AMOUNT","STATUS","CREATED ON", "STAGE");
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
  $query =$_GET["query"];
  $search_input_all=$_GET["search_input_all"];
  $d_name =$_GET["d_name"];
  $o_name =$_GET["o_name"];
  $lo_type =$_GET["lo_type"];
    // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
    // exit();

  if ($fromDate != '' && $toDate != '') {
      $query .="  AND DATE(x.created_on) BETWEEN '$fromDate' AND '$toDate' "; 
  }
 if ($Processed_by != '') {
      $query .="  AND x.fullname_id ='$Processed_by' ";  
  }
  if ($lname != '') {
      $query .="  AND x.location_id ='$lname' ";
  }
  if ($loc_type != '') {
      $query .="  AND x.req_id ='$loc_type' ";
  }
  if ($status != '') {
      $query .= " AND x.`app_status` IN ($status) ";
  }
  if ($d_name != '') {
      $query .= " AND x.department_id ='$d_name' ";
  }
  if ($o_name != '') {
      $query .= " AND x.org_id ='$o_name' ";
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
          $query .= " AND (x.req_id LIKE '%" . $search_input_all . "%' || l.lname LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%'|| y.`fullname` LIKE '%" . $search_input_all . "%' || dept_name LIKE '%" . $search_input_all . "%' || organisation LIKE '%" . $search_input_all . "%')";
      }
  }

    $short_by =" ORDER BY x.id DESC";
    $query .= $short_by;
    $result = mysqli_query($con, $query);
        $i=1;
        $j=1;
         $url = "hr/loan_advance/loan_listing_approve_user.php?lo_type=pending";
         $menuid = getMenuById($con, $url);
        while ($fetch = mysqli_fetch_object($result)) {
           $req_id = $fetch->req_id;
           $approvedamount_query = mysqli_query($con, "SELECT `approved_amount` FROM `hr_advanceloan_cheque_details` WHERE req_id = '$req_id'");
            $appamountfetch = mysqli_fetch_object($approvedamount_query);

              $sessionid = $_SESSION['ERP_SESS_ID'];
              $stat = $fetch->app_status;
              $stage_no = $fetch->stage;
              $dt = $fetch->created_on;
              $datefomat = getdateformat($con); //D-M-Y
              $dts = date($datefomat, strtotime($dt));
              $table = "hr_advanceloan_request_history";
              $fieldname = "lo_id";
              $refid = $fetch->id;
              $refcolmn = "app_status";
              $getfield = "stage_remark";
              $empid = $fetch->fullname_id;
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
                  default:
                      $data = statuswithother($con, 'hr_advanceloan_request_history', 'lo_id', $fetch->id, $stat, 'action_by');
                      break;
                }

              //for status...//for status color...//for stage color...  

                $st_style = '';
                $stg_cl = '';
                switch ($stat) {
                  case '0':
                    $status = 'Raised';
                    $st_style .= '--bg-clr: #fbb10f3d;--font-clr-white-rglr:#cf8e09;--width100';
                    $stg_cl .= 'color:#cf8e09';
                      break;
                  case '6':
                    $status = 'Reject';
                    $st_style .= '--bg-clr: #f5c0cd;--font-clr-white-rglr:#ed063ed6;--width100';
                    $stg_cl .= 'color:#ed063ed6';
                      break;
                  case '3':
                    $status = 'Recheck';
                    $st_style .= '--bg-clr: #ffbe93;--font-clr-white-rglr:#a74402;--width100';
                    $stg_cl .= 'color:#a74402';
                      break;
                  case '4':
                    $status = 'Hold';
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    $stg_cl .= 'color:#696cff';
                      break;
                  case '1':
                    $status = 'Final Stage';
                    $st_style .= '--bg-clr:#4ee1043d;--font-clr-white-rglr: #419f0f;--width100';
                    $stg_cl .= 'color:#419f0f';
                      break;
                  default:
                    $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    $st_style .= '--bg-clr:#e7e7ff;--font-clr-white-rglr:#696cff;--width100';
                    $stg_cl .= 'color:#696cff';
                }
              
              //for data fetching...
                    $ref=$fetch->req_id;
                    $created_by = $fetch->fullname;
                    $doj=date('d-m-Y', strtotime($fetch->doj));
                    $loc_name = $fetch->lname;
                    $organisation =$fetch->organisation;
                    $dept_name =$fetch->dept_name;
                    $salary =$fetch->salary;
                    $l_amount =$fetch->l_amount;
                      if ($appamountfetch->approved_amount =='') {
                        $ap_amount =0;
                      } else {
                        $ap_amount =$appamountfetch->approved_amount;
                      }
                    $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));
                    $sessionid = $_SESSION['ERP_SESS_ID'];

            if ($lo_type == 'pending'){
              $approver_values = explode(',', $approver_array[0]);
              if (in_array($sessionid, $approver_values) ) {
                $slno =  $i++;
                $ref = $ref ;
                $created_by = $created_by;
                $doj = $doj;
                $organisation = $organisation;
                $dept_name = $dept_name;
                $loc_name = $loc_name;
                $salary = $salary;
                $l_amount = $l_amount;
                $ap_amount = $ap_amount;
                $status = $status;
                $created_on = $created_on;
                $stg = $data;
                  
                $lineData = array($slno,$ref,$created_by,$doj,$organisation,$dept_name,$loc_name,$salary,$l_amount,$ap_amount,$status,$created_on,$stg);
                  fputcsv($file,$lineData);
                }
              }else{

                $slno =  $i++;
                $ref = $ref ;
                $created_by = $created_by;
                $doj = $doj;
                $organisation = $organisation;
                $dept_name = $dept_name;
                $loc_name = $loc_name;
                $salary = $salary;
                $l_amount = $l_amount;
                $ap_amount = $ap_amount;
                $status = $status;
                $created_on = $created_on;
                $stg = $data;
                  
                $lineData = array($slno,$ref,$created_by,$doj,$organisation,$dept_name,$loc_name,$salary,$l_amount,$ap_amount,$status,$created_on,$stg);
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