<?php require_once('../../auth.php'); 
 require_once('../../config.php');
include('../../workflownotif.php');
 date_default_timezone_set("Asia/Kolkata");
 include_once('../../approvalmatrixfunction.php');
 ?>
<?php 
error_reporting(E_ALL);

$filename = "Maintenance_list.csv";

$file = fopen($filename,"w");
$lineData = array("Slno","Date","Req No","Req By","Status","Pending With");
 fputcsv($file,$lineData);
if(isset($_GET['intValue'])) {
   // echo "<pre>"; print_r($_GET['spname']); exit;
    $search = $_GET['select_search'];
    $tabId  = $_GET['intValue'];
    $spname = $_GET['spname'];
    $pname = $_GET['pname'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $table = '';
    $wherecon="";

    if ($_GET['pname']) {
        $dop = str_replace('/', '-', $_GET["pname"]);  
        $date1 = date("Y-m-d", strtotime($dop));
        if ($search ==4) {
        $wherecon .="AND date(x.created_on) = '".$date1."'";
        }
    }
    if ($search ==2) {
     $wherecon .="AND x.asset_req_no = '".$spname."' ";
    }else if($search ==3){
      $wherecon .="AND x.req_by = '".$spname."' ";
    }else if($search ==4){
      $wherecon .="AND x.status= '".$spname."' ";
    }
    
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="AND date(x.created_on) BETWEEN '$date1' AND '$date2'";

    }
    if($tabId== '10') {
        if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
        $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
      }else{
        $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.id DESC");
      }
    }
    else if($_POST['intValue'] == '11'){
          if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
        $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'Admin' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
      }else{
        $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'Admin' GROUP BY x.asset_req_no ORDER BY x.id DESC");
      }

          }
    else if($tabId== '0'){
        $sessionid = $_SESSION['ERP_SESS_ID'];
                           $url = 'asset/asset_panel/maintenance_list.php';
                           $menuid = getMenuById($con,$url);
                           $totl = gettotal_pendingcount($con,'aset_req_details','status','stage_no',$menuid,'','req_by','aset_req_to');
                           if($totl[0]>0) {
                                  $peding_stg = " x.`stage_no`= '$totl[1]' AND (x.`status`= '0' OR x.`status`= '2') ";
      if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
        $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.stage_no as xstage,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE ".$peding_stg." AND x.id = y.req_id AND x.req_by = z.id $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
      }
  }else{
         $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.status as xstatus,x.stage_no as xstage,x.date as xdate ,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE ".$peding_stg." AND x.id = y.req_id AND x.req_by = z.id GROUP BY x.asset_req_no ORDER BY x.id DESC");
      }

    }else{
       if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
        $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.status='$tabId' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
      }else{
         $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.status='$tabId' GROUP BY x.asset_req_no ORDER BY x.id DESC");
      }

    } 

  $total_results = mysqli_num_rows($result);
  if($total_results == 0) {
    $Error_message="NO RECORDS FOUND.";
  }   
$i=1; 
while($fetch=mysqli_fetch_object($sql)) {
  //echo "<pre>";print_r($fetch); exit;
  $slno =  $i;
  $xdate = $fetch->xdate;
  $asset_req_no = $fetch->asset_req_no;

  $id = $fetch->xid;
        $query = mysqli_query($con,"SELECT x.*,y.fullname FROM aset_req_details x, mstr_emp y WHERE x.id = '$id' AND x.req_by = y.id ORDER BY x.id DESC LIMIT 1");

  $fetch_position = mysqli_fetch_object( $query);
  $fullname = $fetch_position->fullname;
  
 $stage_no  = $fetch->xstage;
  $stat      = $fetch->xstatus;
  $url       = 'asset/asset_panel/maintenance_list.php';
  $menuid    = getMenuById($con,$url);// provide menu id
  $fieldname = "req_id";// parent id coulmn name in details table
  $refid     = $fetch->xid;//parent id of main table
  $refcolmn  = "status";
  $getfield  ="stage_remark";//to fetch approved by id from details table
  if ($stat == '0') {
  $status = 'Request Raised';
  $color = 'color:Orange';
 } else {
     $status    =  getstatus($con, "aset_req_to",$fieldname, $refid ,$getfield,$refcolmn); 
     $color = 'color:green';
  }

 $empid = $fetch->req_by;
 $url = "asset/asset_panel/maintenance_list.php";
 $menuid = getMenuById($con, $url);
 $deptid = getdeptid($con, $empid);
 $stage_no = $fetch->xstage;
 $stat = $fetch->xstatus; 

 if ($stat == 0 || $stat == 2) {
     $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '','', $deptid, '', $empid);
     $color = 'color:Red';
} else {
     $data = statuswithother($con, 'aset_req_to', 'req_id', $fetch->xid, $stat, 'req_by');
     $color = 'color:Green';
}   

    $lineData = array($slno,$xdate,$asset_req_no,$fullname,$status,$data);
  
fputcsv($file,$lineData);
$i++;
}
}
fclose($file);
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header('Content-Type: application/csv; charset=utf-8');
readfile($filename);
// deleting file
unlink($filename);
exit();
?>