<?php 
$filename = "Common_Holiday_Details_Excel.csv";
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
$lineData = ["Slno", "Location", "YEAR", "No.of common days", "Processed By", "Status", "Created On", "Stage"];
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
        $query .="  AND DATE(x.comm_created_on) BETWEEN '$fromDate' AND '$toDate' "; 
    }
   if ($Processed_by != '') {
        $query .="  AND x.comm_created_by ='$Processed_by' ";  
    }
    if ($lname != '') {
        $query .="  AND x.office ='$lname' ";
    }
    if ($loc_type != '') {
        $query .="  AND x.year ='$loc_type' ";
    }
    if ($status != '') {
        $query .= " AND x.`comm_app_status` IN ($status) ";
    }
    if ($search_input_all != '') {
        $possible_formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d'];
        $is_date = false;

        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false) {
                $search_input_all1 = $date->format('Y-m-d');
                $query .= " AND DATE(x.comm_created_on) = '" . $search_input_all1 . "'";
                $is_date = true;
                break;
            }
        }

        if (!$is_date) {
            $query .= " AND (x.year LIKE '%" . $search_input_all . "%' OR x.id LIKE '%" . $search_input_all . "%' OR y.lname LIKE '%" . $search_input_all . "%' OR z.`fullname` LIKE '%" . $search_input_all . "%')";
        }
    }

      $short_by =" ORDER BY x.id DESC";
      $query .= $short_by;
      $result = mysqli_query($con, $query);
           $i=1;
          $j=1;
           $url = "master_hr/holidays/holiday_master_all.php";
           $menuid = getMenuById($con, $url);
          while ($fetch = mysqli_fetch_object($result)) {
                $resul_common = mysqli_query($con, "SELECT `id`,`unique_id` FROM `hr_common_holidays` WHERE `unique_id` = '$fetch->unique_id' ");
                $total_common_hld = mysqli_num_rows($resul_common);

                  $sessionid = $_SESSION['ERP_SESS_ID'];
                  $stat = $fetch->comm_app_status;
                  $stage_no = $fetch->comm_stage;
                  $dt = $fetch->comm_created_on;
                  $datefomat = getdateformat($con); //D-M-Y
                  $dts = date($datefomat, strtotime($dt));
                  $table = "hr_common_holidays_history";
                  $fieldname = "lo_id";
                  $refid = $fetch->x_id;
                  $refcolmn = "app_status";
                  $getfield = "stage_remark";
                  $empid = $fetch->comm_created_by;
                  $deptid = getdeptid($con, $empid);
                  $approver_array = array();
                  $project_id = '';
                  $subproj_id = '';
                  $request_amount ='';
                  $employeeid = getapprover($con, $menuid, $stage_no, $stat, $project_id, $subproj_id, $deptid, $request_amount, $empid);
                  $approver_array[] = $employeeid;
                  //for status...                            
                    if ($stat == '0') {
                        $status = 'Raised';
                    } else {
                        $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
                    }
                  //for stage...
                     if ($stat == 0 || $stat == 2) {
                          $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                         
                      } else {
                          $data = statuswithother($con,'hr_common_holidays_history','lo_id',$fetch->x_id, $stat, 'action_by');
                      }

            if ($lo_type == 'pending'){
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values) ) {
                  $slno       =  $i++;
                  $loc_name   =  $fetch->lname;
                  $created_by =  $fetch->fullname;
                  $year       =  $fetch->year;
                  $total_common_hld =$total_common_hld;
                  $status     =  $status;
                  $created_on =  date('d-m-Y H:i:s', strtotime($fetch->comm_created_on));
                  $stg        =  $data;
                  
                  $lineData = array($slno,$loc_name,$created_by,$year,$total_common_hld,$status,$created_on,$stg);
                  fputcsv($file,$lineData);
                }
              }else{

                  $slno       =  $i++;
                  $loc_name   =  $fetch->lname;
                  $created_by =  $fetch->fullname;
                  $year       =  $fetch->year;
                  $total_common_hld =$total_common_hld;
                  $status     =  $status;
                  $created_on =  date('d-m-Y H:i:s', strtotime($fetch->comm_created_on));
                  $stg        =  $data;
                  
                  $lineData = array($slno,$loc_name,$created_by,$year,$total_common_hld,$status,$created_on,$stg);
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