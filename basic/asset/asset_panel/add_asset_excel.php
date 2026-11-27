<?php 
$filename = "asset_item.csv";
// Download
header("Content-Description: File Transfer");
header("Content-Disposition: attachment; filename=".$filename);
header("Content-Type: application/csv");
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php'); 
?>
 <?php
 if (isset($_GET['tabValue'])){
    $tabId = $_GET["tabValue"];
     $query = $_GET["query"];
     $search_input_all = $_GET['search_input_all'];
     $sortby =  " ORDER BY a.`id` DESC";
   $wherecon = "";
   if ($_GET["asetname"] == '') {
    $wherecon .="";
   }else{
    $wherecon .=" AND a.name = '".$_GET["asetname"]."' ";
   }
    if ($_GET["subtype"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND b.id = '".$_GET["subtype"]."' ";
    }
    if ($_GET["itemtype"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND a.consumable = '".$_GET["itemtype"]."' ";
    }
    if ($_GET["usertype"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND a.asset_type = '".$_GET["usertype"]."' ";
   
    }if ($_GET["created"] == '') {
        $wherecon .= "";
    }else {
        $wherecon .=" AND a.created_by = '".$_GET["created"]."' ";
    }
    if ($_GET["status"] == '') {
        $wherecon .= "";
    } else {
        $wherecon .=" AND a.status = '".$_GET["status"]."' ";
    }
    if ($_GET["fromDate"] && $_GET["toDate"]) {
        $fdate = str_replace('/', '-', $_GET["fromDate"]);
        $tdate = str_replace('/', '-', $_GET["toDate"]);  
        $date1 = date("Y-m-d", strtotime($fdate));
        $date2 = date("Y-m-d", strtotime($tdate));
        $wherecon .="  AND DATE(a.created_on) BETWEEN '$date1' AND '$date2' ";
        //echo "$wherecon";exit;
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
                    // break;
                }
            }
            if (!$is_date) {
                $query .= " AND (a.name LIKE '%" . $search_input_all . "%' || a.UOM LIKE '%" . $search_input_all . "%' || a.hsn LIKE '%" . $search_input_all . "%' || b.subtypenm LIKE '%" . $search_input_all . "%' || a.consumable LIKE '%" . $search_input_all . "%' || a.asset_type LIKE '%" . $search_input_all . "%' || DATE(a.created_on) '%" . $search_input_all . "%')";
            }
        }


    $query.= $wherecon;
    $query.=$sortby;
    $result =mysqli_query($con,$query);
     //echo "$query";exit;

    $filename = "item_dtls.csv";

$file = fopen($filename,"w");
$lineData = array("sl no.","Asset Name","UOM","HSN","Sub Type","Item Type","User Type", "Asset Code","Status","Created On","Pending with");
    fputcsv($file,$lineData);

            $sl=1;
            $created_by = $_SESSION['ERP_SESS_ID'];
$i = 1;
while($fetch = mysqli_fetch_object($result)){ 

if($tabId == '0') {
            $url = 'asset/asset_panel/asset_listing.php';
            $menuid = getMenuById($con,$url);
            $stage_no=$fetch->aprvl_stage;
            $stat = $fetch->status;
            $createddate = $fetch->created_on;
            $created_by=$fetch->created_by;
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
$name = $fetch->name;
$UOM = $fetch->UOM; 
$hsn = $fetch->hsn;
$subtypenm = $fetch->subtypenm;
$consumable = $fetch->consumable;
$asset_type = $fetch->asset_type;
$asset_code = $fetch->asset_code;

$stage_no  = $fetch->aprvl_stage;
$stat      = $fetch->status;
$url       = 'asset/asset_panel/asset_listing.php';
$menuid    = getMenuById($con,$url);// provide menu id
$table     = "aset_item_msg_dtls";//details table name
$fieldname = "aset_id";// parent id coulmn name in details table
$refid     = $fetch->aid;//parent id of main table
$refcolmn  = "app_status";
$getfield  ="stage_remark";//to fetch approved by id from details table
if ($stat == '0') {
$status = 'Request Raised';
$color = 'color:Orange';
} else {
 $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
 $color = 'color:green';
}

$created_on = $fetch->created_on;

$empid = $fetch->created_by; 
$url = "asset/asset_panel/asset_listing.php";
$menuid = getMenuById($con, $url);
$deptid = getdeptid($con, $empid);
$stage_no = $fetch->aprvl_stage;
$stat = $fetch->status; 
//echo "<pre>";print_r($fetch);

if ($stat == 0 || $stat == 2) {
 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
 $color = 'color:Red';
} else {
 $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->aid, $stat, 'approved_by');
 $color = 'color:Green';
} 

$lineData = array($slno,$name,$UOM,$hsn,$subtypenm,$consumable,$asset_type,$asset_code,$status,$created_on ,$data);
fputcsv($file,$lineData);
    $i++;
}
}
else{
$slno = $i;
$name = $fetch->name; 
$UOM = $fetch->UOM; 
$hsn = $fetch->hsn;
$subtypenm = $fetch->subtypenm;
$consumable = $fetch->consumable;
$asset_type = $fetch->asset_type;
$asset_code = $fetch->asset_code;



$stage_no  = $fetch->aprvl_stage;
$stat      = $fetch->status;
$url       = 'asset/asset_panel/asset_listing.php';
$menuid    = getMenuById($con,$url);// provide menu id
$table     = "aset_item_msg_dtls";//details table name
$fieldname = "aset_id";// parent id coulmn name in details table
$refid     = $fetch->aid;//parent id of main table
$refcolmn  = "app_status";
$getfield  ="stage_remark";//to fetch approved by id from details table
if ($stat == '0') {
$status = 'Request Raised';
$color = 'color:Orange';
} else {
 $status    =  getstatus($con, $table,$fieldname, $refid ,$getfield,$refcolmn); 
 $color = 'color:green';
}

$created_on = $fetch->created_on;

$empid = $fetch->created_by; 
$url = "asset/asset_panel/asset_listing.php";
$menuid = getMenuById($con, $url);
$deptid = getdeptid($con, $empid);
$stage_no = $fetch->aprvl_stage;
$stat = $fetch->status; 
//echo "<pre>";print_r($fetch);

if ($stat == 0 || $stat == 2) {
 $data =  payliststatuswith($con, $menuid, $stage_no, $stat, '', '', $deptid, '', $empid);
 $color = 'color:Red';
} else {
 $data = statuswithother($con, 'aset_item_msg_dtls', 'aset_id', $fetch->aid, $stat, 'approved_by');
 $color = 'color:Green';
} 

$lineData = array($slno,$name,$UOM,$hsn,$subtypenm,$consumable,$asset_type,$asset_code,$status,$created_on ,$data);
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