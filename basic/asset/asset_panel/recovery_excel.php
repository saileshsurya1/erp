<?php 
$filename = "Recovery.csv";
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

//$filename = "Recovery.csv";

$file = fopen($filename,"w");
$lineData = array("sl no.","Asset No","Recovery Date","Present Location","Asset Name","Recovered From","Quality", "Reason","Status","Pending with");
 fputcsv($file,$lineData);
if(isset($_GET['intValue'])) {
    //echo "<pre>"; print_r($_GET); exit;
    $search = $_GET['select_search'];
    $tabId  = $_GET['intValue'];
    $spname = $_GET['spname'];
    $pname = $_GET['pname'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $query = $_GET["query"];
    $sortby =  "ORDER BY y.`id` DESC";
    $table = '';
    $wherecon="";

    if ($_GET['pname']) {
        $dop = str_replace('/', '-', $_GET["pname"]);  
        $date1 = date("Y-m-d", strtotime($dop));
        if ($search ==2) {
        $wherecon .=" AND y.recovery_date = '".$date1."' ";
        }
    }
    if ($search ==1) {
     $wherecon .=" AND x.auto_serial = '".$spname."' ";
    }else if($search ==3){
      $wherecon .=" AND y.location = '".$spname."' ";
    }else if($search ==4){
      $wherecon .=" AND x.id = '".$spname."' ";
    }else if($search ==5){
      $wherecon .=" AND z.fullname = '".$spname."' ";
    }else if($search ==6){
      $wherecon .=" AND y.quality = '".$spname."' ";
    }else if($search ==7){
      $wherecon .=" AND y.reson= '".$spname."' ";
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
            $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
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
  if($total_results == 0) {
    $Error_message="NO RECORDS FOUND.";
  }   
$i=1; 
while($fetch=mysqli_fetch_object($result)) {
  //echo "<pre>";print_r($fetch); exit;


if($tabId == '0') {
$url = 'asset/asset_panel/recovery_list.php';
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


$stage_no  = $fetch->stage_no;
$stat      = $fetch->appr_status;
$url       = 'asset/asset_panel/recovery_list.php';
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
 $url = "asset/asset_panel/recovery_list.php";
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
    $lineData = array($slno,$asset_no,$recovery_date,$location,$description,$fullname,$quality,$reson,"$status","$data");
  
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


$stage_no  = $fetch->stage_no;
$stat      = $fetch->appr_status;
$url       = 'asset/asset_panel/recovery_list.php';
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
 $url = "asset/asset_panel/recovery_list.php";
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
    $lineData = array($slno,$asset_no,$recovery_date,$location,$description,$fullname,$quality,$reson,"$status","$data");
  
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