<?php
include('index.php');
session_start();
/*error_reporting(E_ALL);
ini_set('display_errors', 1);*/
//**********************************
 $itemsbmt = $input_files->itemsbmt;
 
if (isset($itemsbmt)) {
     $qu = "SELECT id FROM aset_pr ORDER BY id DESC LIMIT 1";
     $qu_con = mysqli_query($con, $qu);
     $fetch_ser = mysqli_fetch_object($qu_con);
     $ser_id = $fetch_ser->id + 1;
     $string = "ASTPR00";
     $auto_ser = $string . $ser_id;
     $req_by =$input_files->req_by;
     $sessionid = $input_files->req_by;
     $project =$input_files->pname;
     $subproj =$input_files->subproject;
     
     if($subproj != '') {
         $subproject = $input_files->subproject;
     } else {
         $subproject = '0';
     }
     $org_id = $input_files->organization;
     $godown = $input_files->godown;
     $amount = $input_files->amount;
     $purpose = mysqli_real_escape_string($con, $input_files->purpose);
     $created_on = date("Y-m-d H:i:s");
     //$check = mysqli_query($con, "SELECT * FROM aset_pr WHERE req_by = '$req_by' AND ")
     $sql=  "INSERT INTO `aset_pr`(`req_by`, `aset_pr_no`,`project`,`sub_prj`, `organization_id`, `amount`, `godown`, `purpose`, `created_on`, `OLDstatus`, `status`, `stage_no`) VALUES ('$req_by','$auto_ser', '$project','$subproject', '$org_id', '$amount', '$godown', '$purpose', '$created_on', '0','0','0')";
   
     $sql2 = mysqli_query($con, $sql);
     $last_insert = mysqli_insert_id($con);
    $tasks = $input_files->task_details ?? [];
     $total = count($tasks);
     foreach ($tasks as $task) {

    $add_item = isset($task->taskto) ? trim($task->taskto) : '';
    $add_item_dept = isset($task->dept) ? trim($task->dept) : '';

     $sql3 = "INSERT INTO aset_pr_to 
        (`last_id`, `req_for`, `dept`, `status`) 
        VALUES 
        ('$last_insert','$add_item', '$add_item_dept', '1')";

        $sql4 = mysqli_query($con, $sql3);
   
}
     $pr_to = mysqli_insert_id($con);
     $assets = $input_files->asset_details ?? [];
     $total = count($assets);
foreach ($assets as $asset) {

    $add_aset_item   = $asset->ass_name ?? '';
    $add_item_uom    = $asset->uom ?? '';
    $add_item_qty    = $asset->qty ?? '';
    $add_item_rate   = $asset->rate ?? '';
    $add_item_lpp_rate = $asset->lpp_amount ?? '';

    $total_amount = mysqli_real_escape_string($con, $asset->total_amount ?? 0);
    $total_lpp_amount = mysqli_real_escape_string($con, $asset->total_lpp_amount ?? 0);
    $add_item_desc = mysqli_real_escape_string($con, $asset->itemdesc ?? '');

    if ($add_aset_item && $add_item_uom && $add_item_qty && $add_item_desc) {

         $sql5 = "INSERT INTO aset_pr_detail 
        (`last_id`, `aset_name`, `uom`, `qty`, `rate`, `lpp_amount`, `total_amount`, `total_lpp_amount`, `description`, `status`) 
        VALUES 
        ('$last_insert','$add_aset_item','$add_item_uom','$add_item_qty','$add_item_rate','$add_item_lpp_rate','$total_amount','$total_lpp_amount','$add_item_desc','1')";

        $sql6 = mysqli_query($con, $sql5);
    }
}
       // $sql2 = mysqli_query($con, $sql);
       // $last_insert = mysqli_insert_id($con);
   
       $created_on = date('Y-m-d H:i:s');
       $date = date('Y-m-d');
       $rate = $input_files->tot_rate; 
       $llp_rate = $input_files->tot_lpp_rate;  
       $amount = $input_files->amount;
       $totallpp_amount = $input_files->totallpp_amount;
       $req_to = $input_files->forto; 
       $itemmsg = mysqli_real_escape_string($con, $input_files->itemmsg);

       $ip_addrs    = $_SERVER['REMOTE_ADDR'];
       $sql9 = "INSERT INTO `aset_pr_req_to`(`pr_id`, `req_to`, `req_by`, `rate`, `amount`, `total_lpp_amount`, `date`, `time`, `OLDstatus`, `status`, `stage_no`, `stage_remark`, `message`,`ip_addrs`,`group_id`) VALUES ('$last_insert','$sessionid','$req_by','$rate','$amount','$totallpp_amount', '$date','$created_on','0','0','0','Initial Raise','$itemmsg','$ip_addrs','1')";
      
       $sql10 = mysqli_query($con, $sql9);
       if($sql2 && $sql4 && $sql6 && $sql10) {
         // Notification start
       $created_on = date('Y-m-d H:i:s');
       $page_url = "asset/asset_panel/procurement_new/procurement_apprvl.php";
       $menuid = getMenuById($con,$page_url);
       $table = "aset_pr_req_to";
       $fieldname = "pr_id";
       $refcolmn  = "status";
       $hstg_nm = "stage_no";
       $dtlsapprovercol = "req_to";
       $group_id_col = "group_id";
       $group_id_val = '1';
       $eqcr = "SELECT id,fullname FROM `mstr_emp` WHERE `id`=" . $sessionid . ""; 
       $efqcr = mysqli_query($con, $eqcr);
       $egqcr = mysqli_fetch_object($efqcr); 
       $created_by = $egqcr->fullname;
   
        $stage_no = 0;
        $status = 0;
        $deptid = getdeptid($con,$sessionid);
        $reciever = getapprover($con,$menuid,$stage_no,$status,$project,$subproj,$deptid,$amount,$sessionid,$table,$fieldname,$last_insert,$refcolmn,$hstg_nm,$dtlsapprovercol,$org_id,$group_id_col,$group_id_val);
        $pr_req_amt_qry = mysqli_query($con,"SELECT id,pr_id,amount FROM `aset_pr_req_to` WHERE  `pr_id`='$last_insert'");
        $pr_req_amt = mysqli_fetch_object($pr_req_amt_qry);
       
        $notificationmsg = "In Procurement Request with request no. ".$auto_ser." is raised by ".$sessionid." with amount ".$pr_req_amt->amount." is pending for approval in your side";
        saveNotice($con, $last_insert,"Procurement Request", '', "asset/asset_panel/procurement_new/procurement_apprvl.php?id=" . $last_insert . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);
        //=========Work Flow Notification============

         $module ="Assets";
         $sub_module = "Procurement Request New"; 
         $sts_dtls = "Raised"; // put action status details
         $module_dtls = "asset/asset_panel/procurement_new/procurement_view.php?id=" . $last_insert;
         storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_addrs, $sessionid,'','');
        
        
      }   
   $result=["status"=>"200","message"=>"Procurement Submmited Successfully."];
         echo json_encode($result);
}

?>