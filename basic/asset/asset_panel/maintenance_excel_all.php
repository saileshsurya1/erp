<?php 
$filename = "Maintenance_list.csv";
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

//$filename = "Maintenance_list.csv";

$file = fopen($filename,"w");
$lineData = array("Slno","Date","Req No","Req By","Req description","asset name","serial no","warrenty","message","field","amount","tital cost","Status","Pending With");
 fputcsv($file,$lineData);
if(isset($_GET['intValue'])) {
   // echo "<pre>"; print_r($_GET); exit;
    $tabId  = $_GET['intValue'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    $reqn = $_GET['reqno'];
    $reqb = $_GET['reqby'];
    $reqdesc = $_GET['reqdesc'];
    $status = $_GET['status'];
    $table = '';
    $wherecon="";

    
    if ($_GET["reqno"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND x.asset_req_no = '".$_GET["reqno"]."' ";
   }
   if ($_GET["reqby"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND z.fullname = '".$_GET["reqby"]."' ";
   }
   if ($_GET["reqdesc"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND a.feild_name = '".$_GET["reqdesc"]."' ";
   }
   if ($_GET["status"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND x.appr_status = '".$_GET["status"]."' ";
   }
    
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .=" AND date(x.created_on) BETWEEN '$date1' AND '$date2'";

    }

  if($tabId == '10') {
    $assetID = array("2","74","316","215","1","55","330","572");
    if (in_array($_SESSION['ERP_SESS_ID'], $assetID)){
    // $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,w.description,w.serial_no,w.warrenty,y.*,a.message,b.* FROM aset_req_details x, mstr_emp z, aset_req_to y,aset_stock_entry w,aset_req_msg a,aset_feild_entry_maintain b WHERE x.req_by = z.id AND y.req_id = x.id AND x.asset_id = w.auto_serial AND x.id=a.req_id AND x.id=b.aset_id AND w.asset_type = 'User' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");


        $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname, z.id as zid,y.*,a.feild_name,a.aset_id FROM aset_req_details x, mstr_emp z, aset_req_to y,aset_stock_entry w,aset_feild_entry_maintain a WHERE x.req_by = z.id AND y.req_id = x.id AND x.asset_id = w.auto_serial AND a.aset_id = x.id AND w.asset_type = 'User' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
    
    }else{
        $emp_id = $_SESSION['ERP_SESS_ID'];
        $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,z.fullname,z.id as zid, y.*,a.feild_name,a.aset_id FROM aset_req_details x, mstr_emp z,aset_req_to y,aset_stock_entry w,aset_feild_entry_maintain a WHERE y.req_id = x.id AND x.req_by = z.id AND x.asset_id = w.auto_serial AND a.aset_id = x.id AND  x.req_by = '$emp_id' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
    }
  }  else if($tabId == '11') {
    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,x.req_by as xreqby,y.fullname, z.*,a.feild_name,a.aset_id FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w,aset_feild_entry_maintain a WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND a.aset_id = x.id AND w.asset_type = 'Admin' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
    }else if($tabId == '0') {
    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.appr_status as xstatus,x.stage_no as xstage,x.date as xdate,x.req_by as xreqby,y.*,z.fullname,a.feild_name,a.aset_id  FROM aset_req_details x, aset_req_to y , mstr_emp z,aset_feild_entry_maintain a WHERE x.id = y.req_id AND a.aset_id = x.id AND x.req_by = z.id AND (x.`appr_status`= '0' OR x.`appr_status`= '2') $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
    } else {
        $emp_id = $_SESSION['ERP_SESS_ID'];
        if ($emp_id == '55') {
    $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.appr_status as xstatus,x.stage_no as xstage,x.date as xdate,x.req_by as xreqby,y.*,z.fullname,a.feild_name,a.aset_id  FROM aset_req_details x, aset_req_to y , mstr_emp z,aset_feild_entry_maintain a WHERE x.id = y.req_id AND a.aset_id = x.id AND x.appr_status = '$tabId' AND x.req_by = z.id $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
    }else{
        $emp_id = $_SESSION['ERP_SESS_ID'];
      $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.appr_status as xstatus,x.stage_no as xstage,x.date as xdate,x.req_by as xreqby,y.*,z.fullname,a.feild_name,a.aset_id  FROM aset_req_details x, aset_req_to y , mstr_emp z,aset_feild_entry_maintain a WHERE x.id = y.req_id AND a.aset_id = x.id AND x.appr_status = '$tabId' AND x.req_by = z.id AND x.req_by = '$emp_id' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");

    }
}

  $total_results = mysqli_num_rows($result);
  if($total_results == 0) {
    $Error_message="NO RECORDS FOUND.";
  }   
$i=1; 
while($fetch=mysqli_fetch_object($result)) {
  //echo "<pre>";print_r($fetch); exit;
    if($tabId == '0') {
        $url       = 'asset/asset_panel/maintenance_list.php';
        $menuid    = getMenuById($con, $url); // provide menu id
        $stage_no=$fetch->xstage;
        $stat = $fetch->xstatus;
        $createddate = $fetch->created_on;
        $created_by=$fetch->xreqby;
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
  $xdate = $fetch->xdate;
  $asset_req_no = $fetch->asset_req_no;

  $assetname = $fetch->description;
  $serial_no = $fetch->serial_no;
  $warrenty = $fetch->warrenty;

  $qry = mysqli_query($con,"SELECT x.message,x.req_id,y.aset_id,y.feild_name,y.amount FROM aset_req_msg x,aset_feild_entry_maintain y WHERE x.req_id = y.aset_id AND y.aset_id='$id'");
  $field = mysqli_fetch_object($qry);
  $message = $field->message;
  $feild_name = $field->feild_name;
  $amount = $field->amount;
  $total_amount = $fetch->total_amount;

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
  $refcolmn  = "app_status";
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


        $id = $fetch->xid;
        $qry = "SELECT x.*,y.aset_id, y.feild_name FROM aset_req_details as x 
                LEFT JOIN aset_feild_entry_maintain as y ON x.id = y.aset_id 
                WHERE y.aset_id = '$id'";
               
        $query2 = mysqli_query($con, $qry);
        $j = 1;
        $desc = '';

        while ($ftch_dtl = mysqli_fetch_object($query2)) {
            $desc .=  $ftch_dtl->feild_name ;
        }  

    $lineData = array($slno,$xdate,$asset_req_no,$fullname,$desc,$assetname,$serial_no,$warrenty,$message, $feild_name,$amount,$total_amount,$status,$data);
  
fputcsv($file,$lineData);
$i++;
}
}
else{
     $slno =  $i;
  $xdate = $fetch->xdate;
  $asset_req_no = $fetch->asset_req_no;

  $assetname = $fetch->description;
  $serial_no = $fetch->serial_no;
  $warrenty = $fetch->warrenty;

  $id = $fetch->xid;
  $qry = mysqli_query($con,"SELECT x.message,x.req_id,y.aset_id,y.feild_name,y.amount FROM aset_req_msg x,aset_feild_entry_maintain y WHERE x.req_id = y.aset_id AND y.aset_id='$id'");
  $field = mysqli_fetch_object($qry);
  $message = $field->message;
  $feild_name = $field->feild_name;
  $amount = $field->amount;
  $total_amount = $fetch->total_amount;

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
  $refcolmn  = "app_status";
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

        $id = $fetch->xid;
        $qry = "SELECT x.*,y.aset_id, y.feild_name FROM aset_req_details as x 
                LEFT JOIN aset_feild_entry_maintain as y ON x.id = y.aset_id 
                WHERE y.aset_id = '$id'";
               
        $query2 = mysqli_query($con, $qry);
        $j = 1;
        $desc = '';

        while ($ftch_dtl = mysqli_fetch_object($query2)) {
            $desc .=  $ftch_dtl->feild_name ;
        }  



    $lineData = array($slno,$xdate,$asset_req_no,$fullname,$desc,$assetname,$serial_no,$warrenty,$message, $feild_name,$amount,$total_amount,$status,$data);
  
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