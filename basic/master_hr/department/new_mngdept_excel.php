<?php 
$filename = "Demartment_Details_Excel.csv";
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
$lineData = ["Slno", "Processed By", "Department Name", "Status", "Created On", "pending with"];
 fputcsv($file,$lineData);

if(isset($_GET['query'])) {

     $sessionid = $_SESSION['ERP_SESS_ID'];
      $created_by = $_SESSION['ERP_SESS_ID'];
      $fromDate = $_GET["fromDate"];
      $toDate = $_GET["toDate"];
      $deptname = $_GET["deptname"];
      $Processed_by = $_GET["Processed_by"];
      $status = $_GET["status"];
      $dept_type =$_GET["dept_type"];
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
    if ($deptname != '') {
        $query .="  AND x.dept_name ='$deptname' ";
    }
    if ($status != '') {
        $query .= " AND x.`app_status` IN ($status) ";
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
              $query .= " AND (x.dept_name LIKE '%" . $search_input_all . "%' || x.id LIKE '%" . $search_input_all . "%' || z.fullname LIKE '%" . $search_input_all . "%')";
          }
    }
      $short_by =" ORDER BY x.id DESC";
      $query .= $short_by;
      $result = mysqli_query($con, $query);
          $i=1;
          $j=1;
           $url = "mmaster_hr/department/approval_mngdept.php?dept_type=pending";
           $menuid = getMenuById($con, $url);
          while ($fetch = mysqli_fetch_object($result)) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->app_status;
            $stage_no = $fetch->stage;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "hr_department_msg_dtls";
            $fieldname = "dept_id";
            $refid = $fetch->id;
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
                    $data = statuswithother($con, 'hr_department_msg_dtls', 'dept_id', $fetch->id, $stat, 'action_by');
                }
            //for data fetching...
                $emp_name = $fetch->fullname;
                $dep = $fetch->dept_name ;
                $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));

            if ($pg_type == 'pending'){
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values) ) {
                  $slno       =  $i++;
                  $emp_name   =  $emp_name;
                  $dep   =  $dep;
                  $status     =  $status;
                  $created_on =  $created_on;
                  $stg        =  $data;
                  
                  $lineData = array($slno,$emp_name,$dep,$status,$created_on,$stg);
                  fputcsv($file,$lineData);
                }
              }else{
                  $slno       =  $i++;
                  $emp_name   =  $emp_name;
                  $dep   =  $dep;
                  $status     =  $status;
                  $created_on =  $created_on;
                  $stg        =  $data;
                  
                  $lineData = array($slno,$emp_name,$dep,$status,$created_on,$stg);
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