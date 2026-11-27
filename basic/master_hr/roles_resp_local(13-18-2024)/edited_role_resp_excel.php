<?php 
$filename = "Edited_Role_Resp_Excel.csv";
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
$lineData = ["SL.NO", "EMP NAME", "UBIQUE ID", "DEPARTMENT", "ORGANIZATION", "PROJECT", "SUB_PROJECT", "BU_UNIT", "PROCESSED BY","STATUS","CREATED ON","STAGE"];
 fputcsv($file,$lineData);

if(isset($_GET['query'])) {

      $sessionid = $_SESSION['ERP_SESS_ID'];
      $pg_type =$_GET["pg_type"];
      $fromDate = $_GET["fromDate"];
      $toDate = $_GET["toDate"];
      $emp_name = $_GET["emp_name"]; 
      $unique_id = $_GET["unique_id"];
      $dept =$_GET["dept"];
      $org =$_GET["org"];
      $project =$_GET["project"];
      $sub_project =$_GET["sub_project"];
      $bunit =$_GET["bunit"];
      $Processed_by = $_GET["Processed_by"];
      $status = $_GET["status"];
      $search_input_all=$_GET["search_input_all"];
      $query =$_GET["query"];

        // echo  $sessionid. '--' . $created_by. '--'  . $tabId . '--' . $colname . '--' . $fromDate. '--'  . $toDate. '--'  . $search. '--'  . $status;
        // exit();

        if ($fromDate != '' && $toDate != '') {
            $query .= " AND DATE(x.created_on) BETWEEN '" . $fromDate . "' AND '" . $toDate . "' ";
        }
        if ($emp_name != '') {
            $query .= " AND x.emp_id ='" . $emp_name . "' ";
        }
         if ($unique_id != '') {
            $query .= " AND x.unique_id ='" . $unique_id . "' ";
        }
         if ($dept != '') {
            $query .= " AND x.dep_id ='" . $dept . "' ";
        }
         if ($org != '') {
            $query .= " AND x.org_id ='" . $org . "' ";
        }
         if ($project != '') {
            $query .= " AND x.prj_id ='" . $project . "' ";
        }
         if ($sub_project != '') {
            $query .= " AND x.sub_prj ='" . $sub_project . "' ";
        }
        if ($bunit != '') {
            $query .= " AND x.bu_name ='" . $bunit . "' ";
        }
        if ($Processed_by != '') {
            $query .= " AND x.created_by ='" . $Processed_by . "' ";
        }
        if ($status != '') {
            $query .= " AND x.`app_status` IN (". $status .") ";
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
            if ($search_input_all == 'N/A') {
                  $query.= " AND x.bu_name =''";
            } else {
              $query .= " AND (x.unique_id LIKE '%" . $search_input_all . "%' OR a.fullname LIKE '%" . $search_input_all . "%' OR dept_name LIKE '%" . $search_input_all . "%' OR organisation LIKE '%" . $search_input_all . "%' OR pname LIKE '%" . $search_input_all . "%' OR spname LIKE '%" . $search_input_all . "%' OR unit_name LIKE '%" . $search_input_all . "%' OR b.fullname LIKE '%" . $search_input_all . "%')";
            }
        }
    }

      $short_by =" ORDER BY x.id DESC";
      $query .= $short_by;
      $result = mysqli_query($con, $query);
          $i=1;
          $j=1;
           $url = "master_hr/roles_resp/pending_roles_resp.php?lo_type=pending";
           $menuid = getMenuById($con, $url);
          while ($fetch = mysqli_fetch_object($result)) {
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $stat = $fetch->app_status;
            $stage_no = $fetch->stage;
            $dt = $fetch->created_on;
            $datefomat = getdateformat($con); //D-M-Y
            $dts = date($datefomat, strtotime($dt));
            $table = "hr_emp_role_history";
            $fieldname = "role_edited";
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
            //for status...                            
              if ($stat == '0') {
                  $status = 'Raised';
              } else {
                  $status = getstatus($con, $table, $fieldname, $refid, $getfield, $refcolmn);
              }
            //for stage...
               if ($stat == 0 || $stat == 2) {
                    $data = payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
                   
                }elseif ($stat == 1) {
                    $fetchchk = mysqli_query($con, "SELECT fullname FROM `mstr_emp` WHERE id = '$fetch->action_by'");
                    $upfetch = mysqli_fetch_object($fetchchk);
                    $data = "Approved By $upfetch->fullname";
                   
                } else {
                    $data = statuswithother($con,'hr_emp_role_history','role_edited',$fetch->x_id, $stat, 'action_by');
                }
            //for data fetching...
                $emp_name = $fetch->emp_name;
                $unique = $fetch->unique_id;
                $dep = $fetch->dept_name ;
                $org = $fetch->organisation ;
                $prj = $fetch->pname ;
                $sub_prj =$fetch->spname ;

                if ($fetch->bu_name == 0) {
                  $bu_unit ="N/A" ;
                } else {
                  $bu_unit = $fetch->unit_name;
                }
                
                $createdby =$fetch->c_by;
                $created_on = date('d-m-Y H:i:s', strtotime($fetch->created_on));

            if ($pg_type == 'pending'){
                $approver_values = explode(',', $approver_array[0]);
                if (in_array($sessionid, $approver_values) ) {
                  $slno       =  $i++;
                  $emp_name   =  $emp_name;
                  $unique   =  $unique;
                  $dep   =  $dep;
                  $org   =  $org;
                  $prj   =  $prj;
                  $sub_prj   =  $sub_prj;
                  $bu_unit   =  $bu_unit;
                  $createdby   =  $createdby;
                  $status     =  $status;
                  $created_on =  $created_on;
                  $stg        =  $data;
                  
                  $lineData = array($slno,$emp_name,$unique,$dep,$org,$prj,$sub_prj,$bu_unit,$createdby,$status,$created_on,$stg);
                  fputcsv($file,$lineData);
                }
              }else{
                  $slno       =  $i++;
                  $emp_name   =  $emp_name;
                  $unique   =  $unique;
                  $dep   =  $dep;
                  $org   =  $org;
                  $prj   =  $prj;
                  $sub_prj   =  $sub_prj;
                  $bu_unit   =  $bu_unit;
                  $createdby   =  $createdby;
                  $status     =  $status;
                  $created_on =  $created_on;
                  $stg        =  $data;
                  
                  $lineData = array($slno,$emp_name,$unique,$dep,$org,$prj,$sub_prj,$bu_unit,$createdby,$status,$created_on,$stg);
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