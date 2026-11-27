<?php 
$filename = "Stock Assignment.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); 
?>
 <?php

 $file = fopen($filename,"w");
$lineData = array("Slno","Asset No.","Serial No.","Name Of Asset","Date Of Purchase","Current Location","Used By", "From Date","Asssigned to","Created by","Assigned date","Recovery Date", "status","pending with");
    fputcsv($file,$lineData);


 if(isset($_GET['intValue'])) {
    //echo "<pre>"; print_r($_GET); exit;
    $search = $_GET['select_search'];
    $tabId  = $_GET['intValue'];
    $spname = $_GET['spname'];
    $pname = $_GET['pname'];
    $fromdate = $_GET['fromDate'];
    $todate = $_GET['toDate'];
    // $query = $_GET["query"];
    //  $search_input_all = $_GET['search_input_all'];
    //  $sortby =  " GROUP BY y.auto_serial ORDER BY x.id DESC";
    $table = '';
    $wherecon="";

    if ($_GET['pname']) {
        $dop = str_replace('/', '-', $_GET["pname"]);  
        $date1 = date("Y-m-d", strtotime($dop));
        if ($search ==4) {
        $wherecon .=" AND y.date_purchase = '".$date1."' ";
        }else if($search ==10){
            $wherecon .=" AND x.created_on = '".$date1."' ";
        }
    }
    if ($search ==1) {
     $wherecon .=" AND auto_serial = '".$spname."' ";
    }else if($search ==2){
      $wherecon .=" AND serial_no = '".$spname."' ";
    }else if($search ==3){
      $wherecon .=" AND description = '".$spname."' ";
    }else if($search ==17){
      $wherecon .=" AND x.appr_status = '".$spname."' ";
    }else if($search ==8){
      $wherecon .=" AND x.project_site= '".$spname."' ";
    }else if($search ==9){
      $wherecon .=" AND z.fullname= '".$spname."' ";
    }

    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="  AND (x.created_on) BETWEEN '$date1' AND '$date2' ";
    }

// if (!empty($search_input_all)) {
//     $possible_formats = ['d/m/Y', 'd-m-Y', 'Y/m/d', 'Y-m-d'];
//     $is_date = false;
//     foreach ($possible_formats as $format) {
//         $date = DateTime::createFromFormat($format, $search_input_all);
//         if ($date !== false) {
//             $search_input_all1 = $date->format('Y-m-d');
//             $query .= " AND DATE(a.created_on) = '" . $search_input_all1 . "'";
//             $is_date = true;
//             break;
//         }
//     }
//     if (!$is_date) {
//         $query .= " AND (y.`auto_serial` LIKE '%" . $search_input_all . "%' || y.`serial_no` LIKE '%" . $search_input_all . "%' || y.`description` LIKE '%" . $search_input_all . "%' || y.`date_purchase` LIKE '%" . $search_input_all . "%' || y.`godowo` LIKE '%" . $search_input_all . "%' || x.`status` LIKE '%" . $search_input_all . "%')";
//     }
// }
    
    // $query.= $wherecon;
    // $query.=$sortby;
    // $result =mysqli_query($con,$query);


            // $sl=1;
            // $created_by = $_SESSION['ERP_SESS_ID'];
            // if($tabId == '10') {
            //     if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || $_GET["spname"] !='' || $_GET["pname"] != '' || $_GET["select_search"] !='' ) {
            //         $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  y, aset_stock_assaignment x WHERE  y.auto_serial = x.asset_no AND x.rcvry_sts=1 $wherecon GROUP BY y.auto_serial ORDER BY y.id DESC ");

            //     } else {
            //         $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  y, aset_stock_assaignment x WHERE  y.auto_serial = x.asset_no AND x.rcvry_sts=1 GROUP BY y.auto_serial ORDER BY y.id DESC");
            //     }
            // }
            // elseif($tabId == '0') {
            //     if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || $_GET["spname"] !='' || $_GET["pname"] != '' || $_GET["select_search"] !='' ) {
                    
            //   $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.stage as xstage,x.created_on as xcreated,x.created_by as xcreatedby,y.*, y.id as yid FROM aset_stock_assaignment x, aset_stock_entry y WHERE  y.auto_serial = x.asset_no AND (x.appr_status= '0' OR x.appr_status= '2') ".$wherecon." GROUP BY y.auto_serial ORDER BY y.id DESC");


            //     } else {
            //          $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.stage as xstage,x.created_on as xcreated,x.created_by as xcreatedby,y.*, y.id as yid FROM aset_stock_assaignment x, aset_stock_entry y WHERE  y.auto_serial = x.asset_no AND (x.appr_status= '0' OR x.appr_status= '2')  GROUP BY y.auto_serial ORDER BY y.id DESC");
            //     }
            // }   
            // else {
            //     if ($_GET["fromDate"] != '' || $_GET["toDate"] != '' || $_GET["spname"] !='' || $_GET["pname"] != '' || $_GET["select_search"] !='' ) {
            //         $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  y, aset_stock_assaignment x WHERE  y.auto_serial = x.asset_no AND x.appr_status='$tabId' $wherecon GROUP BY y.auto_serial ORDER BY y.id DESC");
            //     } else {
            //         $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  y, aset_stock_assaignment x WHERE  y.auto_serial = x.asset_no AND x.appr_status='$tabId' GROUP BY y.auto_serial ORDER BY y.id DESC");
            //     }
            // } 

            if($tabId == '10') {
            $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.created_by as xcreated, y.*, y.id as yid,z.fullname,z.assaign_dt FROM aset_stock_entry  y, aset_stock_assaignment x,vw_aset_stock_assaignment z WHERE  y.auto_serial = x.asset_no AND rcvry_sts=1 AND y.auto_serial = z.asset_no $wherecon GROUP BY y.auto_serial ORDER BY x.id DESC");

            } else if($tabId == '0') {
            $result = mysqli_query($con,"SELECT x.*,x.id as xid,x.stage as xstage,x.created_on as xcreated,x.created_by as xcreatedby,y.*, y.id as yid,z.fullname,z.assaign_dt FROM aset_stock_assaignment x, aset_stock_entry y,vw_aset_stock_assaignment z WHERE  y.auto_serial = x.asset_no AND (x.appr_status= '0' OR x.appr_status= '2') AND y.auto_serial = z.asset_no $wherecon GROUP BY y.auto_serial ORDER BY x.id DESC");
            } else {
            $result = mysqli_query($con,"SELECT x.*,x.id as xid, y.*, y.id as yid,z.fullname,z.assaign_dt FROM aset_stock_entry y, aset_stock_assaignment x,vw_aset_stock_assaignment z WHERE y.auto_serial = x.asset_no AND x.appr_status = '$tabId' AND y.auto_serial = z.asset_no $wherecon GROUP BY y.auto_serial ORDER BY x.id DESC");
            }
$i = 1;
while($fetch = mysqli_fetch_object($result)){ 

if($tabId == '0') {
            $url = 'asset/asset_panel/stock_assign.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->xstage;
            $stat = $fetch->appr_status;
            $createddate = $fetch->xcreated;
            $created_by=$fetch->xcreatedby;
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
  $serial_no = $fetch->serial_no;
  $asset_name = $fetch->description;
  $serial = $fetch->auto_serial;
  $date_purchase = $fetch->date_purchase;
  $fullname = $fetch->fullname;
  $assaign_dt = $fetch->assaign_dt;
  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->xcreated'");
  $empdtlsm = mysqli_fetch_object($empdetailsm); 
  $created_by = $empdtlsm->fullname;

  $recovery_date = $fetch->recovery_date;
 
 //For status and stage

  $serial = $fetch->auto_serial;
  $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
       
       if (mysqli_num_rows($ass_data) > 0) {
           while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
        $stage_no  = $fetch_ass_data->stage;
           $stat      = $fetch_ass_data->appr_status; 
           $url       = 'asset/asset_panel/stock_assign.php';
           $menuid    = getMenuById($con,$url);// provide menu id
           //$table     = "aset_stock_assign_msg_dtls";//details table name
           $fieldname = "stock_assign_id";// parent id coulmn name in details table
           $refid     = $fetch_ass_data->id;//parent id of main table
           $refcolmn  = "app_status";
           $getfield  ="stage_remark";//to fetch approved by id from details table
           if ($stat == '0') {
           $status = 'Request Raised';
           $color = 'color:Orange';
           } else {
              $status    =  getstatus($con, 'aset_stock_assign_msg_dtls',$fieldname, $refid ,$getfield,$refcolmn); 
              $color = 'color:green';
           }
         $empid    = $fetch_ass_data->created_by; 
         $url      = "asset/asset_panel/stock_assign.php";
         $menuid   = getMenuById($con, $url);
         $deptid   = getdeptid($con, $empid);
         $stage_no = $fetch_ass_data->stage; 
         $stat     = $fetch_ass_data->appr_status; 
         if ($stat == 0 || $stat == 2) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
             $color = 'color:Red';
         } else {
             $data = statuswithother($con, ' aset_stock_assign_msg_dtls', 'stock_assign_id', $fetch_ass_data->id, $stat, 'approved_by');
             $color = 'color:Green';
         }
     }
 }

  $serial = $fetch->auto_serial;
  $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
  if(mysqli_num_rows($ass_data) > 0) {
    while($fetc_data = mysqli_fetch_object($ass_data)) {               
      $current = $fetc_data->project_site;
      $name = $fetc_data->fullname; 
      $date =  $fetc_data->assaign_dt;
      $lineData = array($slno,$asset_no,$serial_no,$asset_name,$date_purchase,$current,$name,$date,$fullname,$created_by,$assaign_dt,$recovery_date,"$status",$data);
    
fputcsv($file,$lineData);
$i++;
}
}
}
}else{
  $slno =  $i;
  $asset_no = $fetch->auto_serial;
  $serial_no = $fetch->serial_no;
  $asset_name = $fetch->description;
  $serial = $fetch->auto_serial;
  $date_purchase = $fetch->date_purchase;
  $fullname = $fetch->fullname;
  $assaign_dt = $fetch->assaign_dt;
  $empdetailsm = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`='$fetch->xcreated'");
  $empdtlsm = mysqli_fetch_object($empdetailsm); 
  $created_by = $empdtlsm->fullname;
  $recovery_date = $fetch->recovery_date;
 
 //For status and stage

  $serial = $fetch->auto_serial;
  $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
       
       if (mysqli_num_rows($ass_data) > 0) {
           while ($fetch_ass_data = mysqli_fetch_object($ass_data)) {
        $stage_no  = $fetch_ass_data->stage;
           $stat      = $fetch_ass_data->appr_status; 
           $url       = 'asset/asset_panel/stock_assign.php';
           $menuid    = getMenuById($con,$url);// provide menu id
           //$table     = "aset_stock_assign_msg_dtls";//details table name
           $fieldname = "stock_assign_id";// parent id coulmn name in details table
           $refid     = $fetch_ass_data->id;//parent id of main table
           $refcolmn  = "app_status";
           $getfield  ="stage_remark";//to fetch approved by id from details table
           if ($stat == '0') {
           $status = 'Request Raised';
           $color = 'color:Orange';
           } else {
              $status    =  getstatus($con, 'aset_stock_assign_msg_dtls',$fieldname, $refid ,$getfield,$refcolmn); 
              $color = 'color:green';
           }
         $empid    = $fetch_ass_data->created_by; 
         $url      = "asset/asset_panel/stock_assign.php";
         $menuid   = getMenuById($con, $url);
         $deptid   = getdeptid($con, $empid);
         $stage_no = $fetch_ass_data->stage; 
         $stat     = $fetch_ass_data->appr_status; 
         if ($stat == 0 || $stat == 2) {
             $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
             $color = 'color:Red';
         } else {
             $data = statuswithother($con, ' aset_stock_assign_msg_dtls', 'stock_assign_id', $fetch_ass_data->id, $stat, 'approved_by');
             $color = 'color:Green';
         }
     }
 }

  $serial = $fetch->auto_serial;
  $ass_data = mysqli_query($con, "SELECT x.*,x.id as xid, y.*, y.id as yid FROM aset_stock_entry  x, vw_aset_stock_assaignment y WHERE x.auto_serial = '$serial' AND x.auto_serial = y.asset_no ORDER BY y.id DESC LIMIT 1") ;
  if(mysqli_num_rows($ass_data) > 0) {
    while($fetc_data = mysqli_fetch_object($ass_data)) {               
      $current = $fetc_data->project_site;
      $name = $fetc_data->fullname; 
      $date =  $fetc_data->assaign_dt;
      $lineData = array($slno,$asset_no,$serial_no,$asset_name,$date_purchase,$current,$name,$date,$fullname,$created_by,$assaign_dt,$recovery_date,"$status",$data);
    
fputcsv($file,$lineData);
$i++;
}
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