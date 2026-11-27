<?php 
$filename = "Field details.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); 
?>
 <?php
 if (isset($_GET['intValue'])){
    $tabValue  = $_GET['intValue'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $subtype = $_GET['subtype'];
    $created = $_GET['created'];
    $status = $_GET['status'];
    $query = $_GET["query"];
    $search_input_all = $_GET['search_input_all'];
    $sortby =  " GROUP BY x.sub_type_id ORDER BY x.id ASC";
    $table = '';
    $wherecon="";

    if ($_GET["subtype"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND y.id = '".$_GET["subtype"]."' ";
    }
    if ($_GET["created"] == '') {
        $wherecon .= "";
    }else {
        $wherecon .=" AND x.created_by = '".$_GET["created"]."' ";
    }
    // if ($_GET["status"] != '' && $_GET['status'] != 0) {
    //     $wherecon .= "";
    // } else {
    //     $wherecon .=" AND x.status = '".$_GET["status"]."' AND x.fltr_status = '".$_GET["status"]."' ";
    // }
    // if ($_GET["status"] != '' && $_GET['status'] == 0) {
    //     $wherecon .= "";
    // } else {
    //     $wherecon .=" AND x.status = '".$_GET["status"]."' AND x.fltr_status = '2' ";
    // }


  if ($_GET["fromDate"] && $_GET["toDate"]) {
      $fdate = str_replace('/', '-', $_GET["fromDate"]);
      $tdate = str_replace('/', '-', $_GET["toDate"]);  
      $date1 = date("Y-m-d", strtotime($fdate));
      $date2 = date("Y-m-d", strtotime($tdate));
      $wherecon .="AND date(x.created_on) BETWEEN '$date1' AND '$date2'";
      //echo "$wherecon";exit;
  }

  if ($search_input_all != '') {
        $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
        $is_date = false;
        foreach ($possible_formats as $format) {
            $date = DateTime::createFromFormat($format, $search_input_all);
            if ($date !== false && !array_sum($date::getLastErrors())) {
                $search_input_all1 = $date->format('Y-m-d');
                $query .= " AND DATE(x.created_on) = '" . $search_input_all1 . "'";
                $is_date = true;
                // break;
            }
        }
        if (!$is_date) {
            $query .= " AND (y.subtypenm LIKE '%" . $search_input_all . "%' || z.fullname LIKE '%" . $search_input_all . "%' )";
        }
    }


    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);

    $filename = "Field_dtls.csv";

$file = fopen($filename,"w");
$lineData = array("sl no.","Subtype","Created ON","Created By","Status","Pending with");
    fputcsv($file,$lineData);

            $created_by = $_SESSION['ERP_SESS_ID'];
$i = 1;
while ($fetch = mysqli_fetch_object($result)) {
       if($tabValue == 1){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 1 ORDER BY id DESC LIMIT 1");
        }if($tabValue == 10){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' ORDER BY id DESC LIMIT 1");
           
        }if($tabValue == 6){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 6 ORDER BY id DESC LIMIT 1");
        }if($tabValue == 0){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND ( status = '0' OR status = '2') ORDER BY id DESC ");
        }if($tabValue == 3){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 3 ORDER BY id DESC LIMIT 1");
        }if($tabValue == 4){
            $latestStatus = mysqli_query($con, "SELECT * FROM aset_feild_entry WHERE sub_type_id = '$fetch->sub_type_id' AND status = 4 ORDER BY id DESC LIMIT 1");
        }
        while ($fetchStatus = mysqli_fetch_object($latestStatus)) {
            if($tabValue == 0){
                $url = 'asset/asset_panel/asset_field_appr.php';
                $menuid = getMenuById($con,$url);
                $stage_no=$fetchStatus->aprvl_stage;

                $stat = $fetchStatus->status;
                
                $createddate = $fetchStatus->created_on;
               
                $created_by=$fetchStatus->created_by;
                
                $approval_sqry = mysqli_query($con,"SELECT * FROM module_approval_matrix WHERE menu_id = '".$menuid."'");
                $getapproval=mysqli_fetch_object($approval_sqry);
                $parent_id = $getapproval->id;
                
                $approval_sqrydtls1 = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                $stage_number = mysqli_num_rows($approval_sqrydtls1);
                if($stage_number==0){
                    $approval_sqrydtls_final = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no = '0' LIMIT 1");
                    $getapproval_final=mysqli_fetch_object($approval_sqrydtls_final);
                    $dtls_emp_type = $getapproval_final->emp_type;
                }else{
                    $approval_emp = mysqli_query($con,"SELECT * FROM module_approval_matrix_details WHERE parent_id = '$parent_id' AND stage_no > '$stage_no' ORDER BY stage_no ASC LIMIT 1");
                    $getapproval_emp=mysqli_fetch_object($approval_emp);
                    $dtls_emp_type = $getapproval_emp->emp_type;
                }
                $dept_id=getdeptid($con,$created_by);
                $approvar=getapprover($con,$menuid,$stage_no,$stat,$prj_id,$subprj_id,$dept_id,$requestamt,$created_by);
                $appr_arr=explode(",",$approvar);
                $emp_id = $_SESSION['ERP_SESS_ID'];
                if(in_array($emp_id,$appr_arr)){
$slno = $i;
$subtype = $fetch->subtypenm;
$create = date('d-m-Y H:i:s A', strtotime($fetchStatus->created_on));
$createdby=$fetchStatus->created_by;
$empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
$empdtlsm = mysqli_fetch_object($empdetailsm);
$fullname = $empdtlsm->fullname;

$stage_no  = $fetchStatus->aprvl_stage;
$stat      = $fetchStatus->status;
$url       = 'asset/asset_panel/asset_field_appr.php';
$menuid    = getMenuById($con,$url);// provide menu id
$table     = "aset_feild_msg_dtls";//details table name
$fieldname = "feild_id";// parent id coulmn name in details table
$refid     = $fetchStatus->id;//parent id of main table
$refcolmn  = "app_status";
$getfield  ="stage_remark";//to fetch approved by id from details table
if ($stat == '0') {
$status = 'Request Raised';
$color = 'color:Orange';
} else {
 $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
 $color = 'color:green';
}

$created_on = $fetchStatus->created_on;

$empid = $fetchStatus->created_by; 
$url = "asset/asset_panel/asset_field_appr.php";
$menuid = getMenuById($con, $url);
$deptid = getdeptid($con, $empid);
$stage_no = $fetchStatus->aprvl_stage;
$stat = $fetchStatus->status; 
//echo "<pre>";print_r($fetch);

if ($stat == 0 || $stat == 2) {
 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
 $color = 'color:Red';
} else {
 $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetchStatus->id, $stat, 'approved_by');
 $color = 'color:Green';
} 

$lineData = array($slno,$subtype,$create,$fullname,$status,$data);
fputcsv($file,$lineData);
    $i++;
}
}
else{
$slno = $i;
$subtype = $fetch->subtypenm;
$create = date('d-m-Y H:i:s A', strtotime($fetchStatus->created_on));
$createdby=$fetchStatus->created_by;
$empdetailsm = mysqli_query($con, "SELECT y.fullname FROM `mstr_emp` y WHERE y.id='$createdby'");
$empdtlsm = mysqli_fetch_object($empdetailsm);
$fullname = $empdtlsm->fullname;



$stage_no  = $fetchStatus->aprvl_stage;
$stat      = $fetchStatus->status;
$url       = 'asset/asset_panel/asset_field_appr.php';
$menuid    = getMenuById($con,$url);// provide menu id
$table     = "aset_feild_msg_dtls";//details table name
$fieldname = "feild_id";// parent id coulmn name in details table
$refid     = $fetchStatus->id;//parent id of main table
$refcolmn  = "app_status";
$getfield  ="stage_remark";//to fetch approved by id from details table
if ($stat == '0') {
$status = 'Request Raised';
$color = 'color:Orange';
} else {
 $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
 $color = 'color:green';
}

$created_on = $fetchStatus->created_on;

$empid = $fetchStatus->created_by; 
$url = "asset/asset_panel/asset_field_appr.php";
$menuid = getMenuById($con, $url);
$deptid = getdeptid($con, $empid);
$stage_no = $fetchStatus->aprvl_stage;
$stat = $fetchStatus->status; 
//echo "<pre>";print_r($fetch);

if ($stat == 0 || $stat == 2) {
 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
 $color = 'color:Red';
} else {
 $data = statuswithother($con, 'aset_feild_msg_dtls', 'feild_id', $fetchStatus->id, $stat, 'approved_by');
 $color = 'color:Green';
} 

$lineData = array($slno,$subtype,$create,$fullname,$status,$data);
fputcsv($file,$lineData);
    $i++;
}
}
}
}
fclose($file); 
   
   readfile($filename);
   
   // deleting file
   unlink($filename);
   exit();
?>