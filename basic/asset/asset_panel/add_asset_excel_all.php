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

 $file = fopen($filename,"w");
$lineData = array("sl no.","Asset Name","UOM","HSN","Sub Type","Item Type","User Type", "Asset Code","Description","Message","category","Sub-Category","Status","Created On","Pending with");
    fputcsv($file,$lineData);

 if (isset($_GET['tabValue'])){
    $tabId = $_GET["tabValue"];
     $query = $_GET["query"];
     $search_input_all = $_GET['search_input_all'];
     $sortby =  "ORDER BY a.`id` DESC";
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

    if($tabId == '10') {
    $result = mysqli_query($con,"SELECT a.*,a.id as aid,b.id,b.subtypenm,c.id,c.fullname FROM aset_item_creation a,fin_grouping_subtype b,mstr_emp c WHERE a.sub_type=b.id AND a.created_by = c.id $wherecon ORDER BY a.`id` DESC");
    
    } else if($tabId == '0') {
    $result = mysqli_query($con,"SELECT a.*,a.id as aid,b.id,b.subtypenm,c.id,c.fullname FROM aset_item_creation a,fin_grouping_subtype b,mstr_emp c WHERE a.sub_type=b.id AND a.created_by = c.id AND (a.status= '0' OR a.status= '2') $wherecon ORDER BY a.id DESC");
    } else {
    $result = mysqli_query($con,"SELECT a.*,a.id as aid,b.id,b.subtypenm,c.id,c.fullname FROM aset_item_creation a,fin_grouping_subtype b,mstr_emp c WHERE a.sub_type=b.id AND a.created_by = c.id AND a.`status` = '$tabId' $wherecon ORDER BY a.id DESC");
    }
          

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
$description = $fetch->description;
$reason = $fetch->reason;
$qry = mysqli_query($con,"SELECT c.category,c.sub_category,c.asset_id,a.id FROM aset_item_creation a,asset_category c WHERE c.asset_id=$fetch->id");
$qry1 = mysqli_fetch_object($qry);
$category = $qry1->category;
$subcategory = $qry1->sub_category;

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

$lineData = array($slno,$name,$UOM,$hsn,$subtypenm,$consumable,$asset_type,$asset_code,$description,$reason,$category,$subcategory,$status,$created_on ,$data);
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
$description = $fetch->description;
$reason = $fetch->reason;
$qry = mysqli_query($con,"SELECT c.category,c.sub_category,c.asset_id,a.id FROM aset_item_creation a,asset_category c WHERE c.asset_id=$fetch->id");
$qry1 = mysqli_fetch_object($qry);
$category = $qry1->category;
$subcategory = $qry1->sub_category;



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

$lineData = array($slno,$name,$UOM,$hsn,$subtypenm,$consumable,$asset_type,$asset_code,$description,$reason,$category,$subcategory,$status,$created_on ,$data);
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