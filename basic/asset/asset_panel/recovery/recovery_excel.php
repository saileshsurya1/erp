<?php 
$filename = "Recovery list.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../approvalmatrixfunction.php'); 
?>
<?php 
error_reporting(E_ALL);

//$filename = "Recovery.csv";

$file = fopen($filename,"w");
$lineData = array("sl no.","Asset No","Recovery Date","Present Location","Asset Name","Recovered From","Recovered By","Created On","Quality", "Reason","Status","Pending with");
 fputcsv($file,$lineData);
if(isset($_GET['intValue'])) {
    //echo "<pre>"; print_r($_GET); exit;
    $tabId  = $_GET['intValue'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $assno = $_GET['assno'];
    $loc = $_GET['loc'];
    $assname = $_GET['assname'];
    $recfrom = $_GET['recfrom'];
    $qual = $_GET['qual'];
    $reason = $_GET['reason'];
    $stat = $_GET['stat'];
    $query = $_GET["query"];
    $sortby =  " ORDER BY y.`id` DESC";
    $table = '';
    $wherecon="";

   if ($_GET["assno"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND x.auto_serial = '".$_GET["assno"]."' ";
   }
   if ($_GET["loc"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND y.location = '".$_GET["loc"]."' ";
   }
   if ($_GET["assname"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND x.description = '".$_GET["assname"]."' ";
   }
   if ($_GET["recfrom"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND z.fullname = '".$_GET["recfrom"]."' ";
   }
   if ($_GET["qual"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND y.quality = '".$_GET["qual"]."' ";
   }
   if ($_GET["reason"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND y.reson = '".$_GET["reason"]."' ";
   }
   if ($_GET["stat"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND y.appr_status = '".$_GET["stat"]."' ";
   }

    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="  AND date(y.recovered_on) BETWEEN '$date1' AND '$date2' ";
    }

if ($search_input_all != '') {
    $possible_formats = ['DD/MM/YYYY', 'DD-MM-YYYY', 'YYYY/MM/DD', 'YYYY-MM-DD'];
    $is_date = false;
    foreach ($possible_formats as $format) {
        $date = DateTime::createFromFormat($format, $search_input_all);
        if ($date !== false && !array_sum($date::getLastErrors())) {
            $search_input_all1 = $date->format('Y-m-d');
            $query .= " AND DATE(y.recovery_date) = '" . $search_input_all1 . "'";
            $is_date = true;
            break;
        }
    }
    if (!$is_date) {
        $query .= " AND (x.auto_serial LIKE '%" . $search_input_all . "%' || y.location LIKE '%" . $search_input_all . "%' || x.description LIKE '%" . $search_input_all . "%' || z.fullname LIKE '%" . $search_input_all . "%' || y.quality LIKE '%" . $search_input_all . "%' || y.reson LIKE '%" . $search_input_all . "%' || y.appr_status LIKE '%" . $search_input_all . "%')";
    }
}

    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
  // if($total_results == 0) {
  //   $Error_message="NO RECORDS FOUND.";
  // }   
$i=1; 
while($fetch=mysqli_fetch_object($result)) {


if($tabId == '0') {
$url = 'asset/asset_panel/recovery/recovery_list.php';
$menuid = getMenuById($con,$url);
$stage_no=$fetch->stage_no;
$stat = $fetch->appr_status;
$createddate = $fetch->recovered_on;
$created_by=$fetch->recovered_by;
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
  $slno =  $i;
  $asset_no = $fetch->auto_serial;
  $recovery_date = $fetch->recovery_date;
  $location = $fetch->location;
  $description = $fetch->description;
  $fullname = $fetch->fullname;
  $quality = $fetch->quality;
  $reson = $fetch->reson;

  $recov = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->recovered_by");
  $recov_by = mysqli_fetch_object($recov);
  $name = $recov_by->fullname;

  if($fetch->recovered_on == 0000-00-00){
    $created = '0000-00-00';
  }else{
   $created = date('d-m-Y H:i:s', strtotime($fetch->recovered_on)); 
  }


$stage_no  = $fetch->stage_no;
$stat      = $fetch->appr_status;
$url       = 'asset/asset_panel/recovery/recovery_list.php';
$menuid    = getMenuById($con,$url);// provide menu id
$table     = "aset_recovery_msg_dtls";//details table name
$fieldname = "recovery_id";// parent id coulmn name in details table
$refid     = $fetch->id;//parent id of main table
$refcolmn  = "app_status";
$getfield  ="stage_remark";//to fetch approved by id from details table
if ($stat == '0') {
$status = 'Request Raised';
$color = 'color:Orange';
} else {
   $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
   $color = 'color:green';
} 

 $empid = $fetch->recovered_by; 
 $url = "asset/asset_panel/recovery/recovery_list.php";
 $menuid = getMenuById($con, $url);
 $deptid = getdeptid($con, $empid);
 $stage_no = $fetch->stage_no;
 $stat = $fetch->appr_status; 
 //echo "<pre>";print_r($fetch);

 if ($stat == 0 || $stat == 2) {
     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
     $color = 'color:Red';
} else {
     $data = statuswithother($con, 'aset_recovery_msg_dtls', 'recovery_id', $fetch->id, $stat, 'approved_by');
     $color = 'color:Green';
}              
    $lineData = array($slno,$asset_no,$recovery_date,$location,$description,$fullname,$name,$created,$quality,$reson,"$status","$data");
  
fputcsv($file,$lineData);
$i++;
}
}else{
  $slno =  $i;
  $asset_no = $fetch->auto_serial;
  $recovery_date = $fetch->recovery_date;
  $location = $fetch->location;
  $description = $fetch->description;
  $fullname = $fetch->fullname;
  $quality = $fetch->quality;
  $reson = $fetch->reson;
  $recov = mysqli_query($con,"SELECT id,fullname FROM mstr_emp WHERE id=$fetch->recovered_by");
  $recov_by = mysqli_fetch_object($recov);
  $name = $recov_by->fullname;

  if($fetch->recovered_on == 0000-00-00){
    $created = '0000-00-00';
  }else{
   $created = date('d-m-Y H:i:s', strtotime($fetch->recovered_on)); 
  }


$stage_no  = $fetch->stage_no;
$stat      = $fetch->appr_status;
$url       = 'asset/asset_panel/recovery/recovery_list.php';
$menuid    = getMenuById($con,$url);// provide menu id
$table     = "aset_recovery_msg_dtls";//details table name
$fieldname = "recovery_id";// parent id coulmn name in details table
$refid     = $fetch->id;//parent id of main table
$refcolmn  = "app_status";
$getfield  ="stage_remark";//to fetch approved by id from details table
if ($stat == '0') {
$status = 'Request Raised';
$color = 'color:Orange';
} else {
   $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
   $color = 'color:green';
} 

 $empid = $fetch->recovered_by; 
 $url = "asset/asset_panel/recovery/recovery_list.php";
 $menuid = getMenuById($con, $url);
 $deptid = getdeptid($con, $empid);
 $stage_no = $fetch->stage_no;
 $stat = $fetch->appr_status; 
 //echo "<pre>";print_r($fetch);

 if ($stat == 0 || $stat == 2) {
     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
     $color = 'color:Red';
} else {
     $data = statuswithother($con, 'aset_recovery_msg_dtls', 'recovery_id', $fetch->id, $stat, 'approved_by');
     $color = 'color:Green';
}              
    $lineData = array($slno,$asset_no,$recovery_date,$location,$description,$fullname,$name,$created,$quality,$reson,"$status","$data");
  
fputcsv($file,$lineData);
$i++;
}
}
}
fclose($file); 
   
   readfile($filename);
   
   // deleting file
   unlink($filename);
   exit();
?>