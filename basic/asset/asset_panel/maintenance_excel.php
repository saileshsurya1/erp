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
$lineData = array("Slno","Date","Req No","Req By","Req Description","Status","Pending With");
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
    $query = $_GET["query"];
     $search_input_all = $_GET['search_input_all'];
     $sortby =  " GROUP BY x.asset_req_no ORDER BY x.id DESC";
    $table = '';
    $wherecon="";

    
    if ($_GET["reqno"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND x.asset_req_no = '".$_GET["reqno"]."' ";
   }
   if ($_GET["reqby"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND z.fullname = '".$_GET["reqby"]."' ";
   }
   if ($_GET["reqdesc"] == '') {
    $wherecon .="";
   }
   else{
    $wherecon .=" AND a.fieldname = '".$_GET["reqdesc"]."' ";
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
            $query .= " AND (x.asset_req_no LIKE '%" . $search_input_all . "%' OR y.fullname LIKE '%" . $search_input_all . "%' OR a.feild_name LIKE '%" . $search_input_all . "%' OR x.created_on LIKE '%" . $search_input_all . "%')";
        }
    }

    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);

  //   if($tabId== '10') {
  //       if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
  //       $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
  //     }else{
  //       $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'User' GROUP BY x.asset_req_no ORDER BY x.id DESC");
  //     }
  //   }
  //   else if($tabId== '11'){
  //         if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
  //       $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'Admin' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
        
  //     }else{
  //       $sql=mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND w.asset_type = 'Admin' GROUP BY x.asset_req_no ORDER BY x.id DESC");
  //     }

  //         }
  //   else if($tabId== '0'){
  //      // $sessionid = $_SESSION['ERP_SESS_ID'];
  //      // $url = 'asset/asset_panel/maintenance_list.php';
  //      // $menuid = getMenuById($con,$url);
  //      // $totl = gettotal_pendingcount($con,'aset_req_details','status','stage_no',$menuid,'','req_by','aset_req_to');
  //      // if($totl[0]>0) {
  //      //     $peding_stg = " x.`stage_no`= '$totl[1]' AND (x.`status`= '0' OR x.`status`= '2') ";
  //     if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
  //       $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.appr_status as xstatus,x.stage_no as xstage,x.date as xdate,x.req_by as xreqby,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE x.id = y.req_id AND x.req_by = z.id ".$wherecon." AND (x.`appr_status`= '0' OR x.`appr_status`= '2') GROUP BY x.asset_req_no ORDER BY x.id DESC");
  //     //}
  // }else{
  //        $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.appr_status as xstatus,x.stage_no as xstage,x.date as xdate,x.req_by as xreqby,y.*,z.fullname  FROM aset_req_details x, aset_req_to y , mstr_emp z WHERE x.id = y.req_id AND x.req_by = z.id AND (x.`appr_status`= '0' OR x.`appr_status`= '2') GROUP BY x.asset_req_no ORDER BY x.id DESC");
  //     }

  //   }else{
  //      if($_GET['fromDate'] !='' || $_GET['toDate'] !='' || $_GET['spname'] !='' || $_GET['pname'] !=''){
  //       $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.appr_status='$tabId' $wherecon GROUP BY x.asset_req_no ORDER BY x.id DESC");
  //     }else{
  //        $sql = mysqli_query($con,"SELECT x.*,x.id as xid,x.date as xdate,x.appr_status as xstatus,x.stage_no as xstage,y.fullname, z.*  FROM aset_req_details x,mstr_emp y,aset_req_to z,aset_stock_entry w WHERE x.req_by = y.id AND z.req_id = x.id AND x.asset_id = w.auto_serial AND x.appr_status='$tabId' GROUP BY x.asset_req_no ORDER BY x.id DESC");
  //     }

  //   } 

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

    $lineData = array($slno,$xdate,$asset_req_no,$fullname,$desc,$status,$data);
  
fputcsv($file,$lineData);
$i++;
}
}
else{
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

    $lineData = array($slno,$xdate,$asset_req_no,$fullname,$desc,$status,$data);
  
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