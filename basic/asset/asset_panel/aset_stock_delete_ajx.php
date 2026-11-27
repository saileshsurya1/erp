<?php
 require_once('../../auth.php'); 
 require_once('../../config.php');
 require_once('../../workflownotif.php');

 // Rejection by kalyani 29-10-22
if(isset($_POST['itemid'])) { 

    $itemid = mysqli_real_escape_string($con, $_POST['itemid']);
    $rjctn = mysqli_real_escape_string($con, $_POST['rjctn']);
    $rjct_on = date('Y-m-d H:i:s');
    // echo "UPDATE `aset_stock_entry` SET `reason`='$rjctn',`status`='0' WHERE `id`='$itemid'";exit();
    $updrjct = mysqli_query($con, "UPDATE `aset_stock_entry` SET `reason`='$rjctn',`status`='0' WHERE `id`='$itemid'");
    // old query
    // $updrjct = mysqli_query($con, "UPDATE `aset_stock_entry` SET `reason`='$rjctn',`final_aprval`=2 WHERE `id`='$itemid'");
    if ($updrjct) {  
      // echo 'x';exit();
    
    
    
    $srchqr = mysqli_query($con, "SELECT * FROM `aset_stock_entry` WHERE `id`="."'$itemid'");
    $fthstg = mysqli_fetch_object($srchqr);
    $vw = mysqli_query($con,"SELECT x.*,z.name,z.sub_type,w.subtypenm FROM aset_stock_entry  x, aset_item_creation z,fin_grouping_subtype w WHERE x.id = '$itemid'AND x.item_name = z.id AND z.sub_type = w.id"); 
    $fetch_dtl = mysqli_fetch_object($vw);
    
    // Notification send code
          $created_by = $_SESSION['ERP_SESS_ID'];
          $approver_qry = mysqli_query($con,"SELECT * FROM asset_approval_matrix where aprv_form='Stock Entry'");
          $approver_id = mysqli_fetch_object($approver_qry);
          // item details
          $item_details_qry = mysqli_query($con,"SELECT * FROM aset_item_creation where `id`='$itemid'");
          $item_details_data = mysqli_fetch_object($item_details_qry);
          // item details
          $amount = "";
          $apprv_id = '55' ;
          $created_id = $created_by;
          $msg1 = $fetch_dtl->description." is rejected by  ".$_SESSION['ERP_SESS_FULLNAME']." under stock entry for reason - ".$rjctn;
          $page_url = "asset/asset_panel/asset_rejected_list.php";
          sendWfnotification($con,$msg1,$last_id,"Asset",'NA','NA',$apprv_id,$page_url,$created_id);
    // Notification send code 
    // $msg = "Stock entry rejected successfully";
    
    $msg = "OK";
    // $arr = array('msg'=>$msg);
    // echo json_encode($arr);
    echo $msg;
    }
    
    }
  ?>