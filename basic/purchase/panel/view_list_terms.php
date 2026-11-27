<?php require_once ('../../auth.php'); ?>
<?php require_once ('../../config.php');
   include_once('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   require_once ('../../new_header.php'); ?>
<title>PO Terms Details: Suryam Group</title>
<script>
   $(document).ready(function() { 
   
     startclock ();
   
   })
   
</script>
<?php
if(isset($_POST['rmv'])) // Delete query
{
$id = $_POST['POId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['dtls_msg']);
 $created_on = date('Y-m-d H:i:s');   
$ipaddress = $_SERVER['REMOTE_ADDR']; 
$del = "UPDATE `pur_po_terms` SET `canceled_by` = '$createdby_id', `final_approve` = '6', `status` = '0', `hold_flag` = '0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$up_msg', '6', '$createdby_id', '$id', '$created_on','6', '1','','$ipaddress')");
  $url = 'purchase/panel/view_po_terms.php';
  $menuid = getMenuById($con, $url);
  $newpp = mysqli_query($con, "SELECT * FROM `pur_po_term` WHERE `id`=" . $id);
  $fets = mysqli_fetch_object($newpp); 
  
$efqcr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=" . $createdby_id);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
$notificationmsg1 = "PO Term Manual is rejected by  :  " . $creatornm; //notification msg
    saveNotice($con, $id,"PO Term", '', "purchase/panel/view_list_term.php?id=" . $fets->quotn_id . "&menuid=" . $menuid . "", '', $notificationmsg1, $fets->maker_id, $fets->maker_id, $created_on);

if($delsql) { $delmsg="Record Deleted Successfully."; }

if(isset($_GET['pg'])=='pend_aprvl' && isset($_GET['pg'])){

             echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
         } else{

         echo '<script type="text/javascript">location.href="view_pend_po_terms.php?rmvmsg=1"</script>';
      }


}
if(isset($_POST['rck'])) // Delete query
{
$id = $_POST['POId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['dtls_msg']);
 $created_on = date('Y-m-d H:i:s');   
$ipaddress = $_SERVER['REMOTE_ADDR']; 
 $del = "UPDATE `pur_po_terms` SET `recheck_flag` = '1', `rechecked_by` = '$createdby_id', `hold_flag` = '0', `final_approve` = '3', `apprval_flag` = '0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

$insqry1 = mysqli_query($con, "UPDATE `prj_po_term_approval_msg` SET `act_status` = '11'  WHERE `quote_no`='$id' AND `act_status` IN ('2','99')");

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$up_msg', '3', '$createdby_id', '$id', '$created_on','3', '1','','$ipaddress')");

  $url = 'purchase/panel/view_po_terms.php';
  $menuid = getMenuById($con, $url);
  $newpp = mysqli_query($con, "SELECT * FROM `pur_po_term` WHERE `id`=" . $id);
  $fets = mysqli_fetch_object($newpp); 
  
$efqcr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=" . $createdby_id);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;

$notificationmsg1 = "PO Term Manual is rechecked by  :  " . $creatornm; //notification msg
    
    saveNotice($con, $id,"PO Term", '', "purchase/panel/view_list_term.php?id=" . $fets->quotn_id . "&menuid=" . $menuid . "", '', $notificationmsg1, $fets->maker_id, $fets->maker_id, $created_on);

if($delsql) { $delmsg="PO Term is Rechecked Successfully."; }

if(isset($_GET['pg'])=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else{

      echo '<script type="text/javascript">location.href="view_pend_po_terms.php?rckmsg=1"</script>';
   }


}
?>

<?php
/*if(isset($_POST['posbmt'])) // Delete query
{
$id = $_POST['POId'];

$newpp = mysqli_query($con, "SELECT * FROM `pur_po_terms` WHERE `id`=" . $id);
$fets = mysqli_fetch_object($newpp);
$req_auto_id = $fets->apprval_flag + 1;
$req_auto_id_msg = $fets->rechecked_flag;
$insdt = 0;
if ($req_auto_id_msg == 1) {
    $insdt = 1;
}

$up_msg = addslashes($_POST['dtls_msg']);
$created_on = date('Y-m-d H:i:s');
$stg1_approve = $_SESSION['ERP_SESS_ID'];
$ipaddress = $_SERVER['REMOTE_ADDR']; 

$del = "UPDATE `pur_po_terms` SET `recheck_flag` = '0', `hold_flag` = '0', `apprval_flag` = '$req_auto_id' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

$url = "purchase/panel/view_po_terms.php";   
$menuid = getMenuById($con, $url);
$approval_sqry = mysqli_query($con,"SELECT * FROM `module_approval_matrix` WHERE `menu_id` = '".$menuid."'");
$getapproval=mysqli_fetch_object($approval_sqry);
$parent_id = $getapproval->id;
$prv_status = $fets->apprval_flag - 1;
$approval_qry = mysqli_query($con,"SELECT * FROM `module_approval_matrix_details` WHERE `parent_id` = '$parent_id' AND stage_no > '$prv_status' ORDER BY stage_no ASC LIMIT 1");
$stage_count = mysqli_num_rows($approval_qry);
    if($stage_count == 0){
        
        $insqry1 = mysqli_query($con, "UPDATE `pur_po_terms` SET `final_approve` = '1', `final_approved_by` = '$stg1_approve' WHERE `id`='$id' "); 
    }

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`,`po_status_old`, `prsn_id`,  `quote_no`, `created_on`, `act_status`, `status`,`ip_address`) VALUES ('$up_msg', '$req_auto_id','', '$stg1_approve', '$id', '$created_on','1', '1','$ipaddress')");

if($delsql) { $apvmsg="PO Term Approved Successfully."; }

if(isset($_GET['pg'])=='pend_aprvl' && isset($_GET['pg'])){

             echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
         } else{

         echo '<script type="text/javascript">location.href="view_pend_po_terms.php?apvmsg=1"</script>';
      }


}*/

//FOR PARALLEL APPROVAL 

if(isset($_POST['posbmt'])) {  
  
  $msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);
  $apprdate = date('Y-m-d');
  $id = $_POST['POId'];
  
  $url = 'purchase/panel/view_po_terms.php';
  $menuid = getMenuById($con, $url);
  $created_on = date('Y-m-d H:i:s');
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $ipaddress = $_SERVER['REMOTE_ADDR'];

  $table = "prj_po_term_approval_msg";//details table name
  $refidcol = "quote_no";// parent id coulmn name in approval details table
  $approvercol ="prsn_id";// approved by column name in approval details table
  $statuscol = "act_status";//status column name in approval details table 

  
  $newpp = mysqli_query($con, "SELECT * FROM `pur_po_terms` WHERE `id`=" . $id);
  $fets = mysqli_fetch_object($newpp); 
  
  $status = $fets->final_approve;
  $creator = $fets->maker_id;
  $stage_no = $fets->apprval_flag;
  $request_amount = '';
  
  $quotn_id = $fets->quotn_id;

  // $custage = ($_REQUEST['custage'])+ 1 ;
  // $apstatus = 1;

  $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$request_amount,$id,$status,$table,$refidcol,$approvercol,$statuscol);
  // print_r($resultdatas);
  $nstatus = $resultdatas[0];//status  for main table 
  $custage = $resultdatas[1];// stage no for main table 
  $apstatus = $resultdatas[2];//status for history table
  $remark = $resultdatas[3];//remark for history table
  $apprvstageno = $resultdatas[4];//stage no for history table


  $insqry = mysqli_query($con, "UPDATE `pur_po_terms` SET `recheck_flag` = '0', `hold_flag` = '0', `apprval_flag` = '$custage',`final_approve`='$nstatus', `remark` = '$remark' WHERE `id`='$id' ");



 $msg_ins = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`( `quote_no`, `po_status`, `dtls_msg`, `prsn_id`, `created_on`, `status`,`act_status`,`remark`,`ip_address`) VALUES ('$id','$apprvstageno','$msg','$sessionid','$created_on','1','$apstatus','$remark','$ipaddress')");
 
 $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
  $deptid = getdeptid($con, $sessionid);
  //$employeeid = getapprover($con, $menuid, $stage_no, $status, '', '', $deptid, '');
  
  
  
   
   
    
    $deptid = getdeptid($con,$fets->maker_id);
    $reciever = getapprover($con,$menuid,$stage_no,$status,$fets->prj_id, $fets->sp_id,$deptid, $request_amount, $fets->maker_id);
  
  $notificationmsg = "A new Po Term Manual is approved by ".$creatornm." is waiting for approval in your side.";
     
  saveNotice($con, $id,"PO Term", '', "purchase/panel/view_list_term.php?id=" . $fets->quotn_id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $fets->maker_id, $created_on);


 $notificationmsg1 = "PO Term Manual is approved by  :  " . $creatornm . " and pending for next stage approval."; //notification msg
    saveNotice($con, $id,"PO Term", '', "purchase/panel/view_list_term.php?id=" . $fets->quotn_id . "&menuid=" . $menuid . "", '', $notificationmsg1, $fets->maker_id, $fets->maker_id, $created_on);
 
 if($insqry) { $apvmsg="PO Term Approved Successfully.";
    if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

             echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
         } else{

         echo '<script type="text/javascript">location.href="view_pend_po_terms.php?apvmsg=1"</script>';
      }
  }
  
  
  
  
}
?>

<?php
if (isset($_POST['fhold'])) {

   $id = $_POST['POId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['dtls_msg']);
 $created_on = date('Y-m-d H:i:s');   
$ipaddress = $_SERVER['REMOTE_ADDR']; 
   
   $del = "UPDATE `pur_po_terms` SET `hold_flag` = '1', `final_approve` = '4' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
   
$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_term_approval_msg`(`dtls_msg`, `po_status`, `prsn_id`,  `quote_no`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$up_msg', '4', '$createdby_id', '$id', '$created_on','4', '1','','$ipaddress')");
$eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $createdby_id . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
  


  $notificationmsg1 = "PO Term Manual is hold by  :  " . $creatornm; //notification msg
    
    saveNotice($con, $id,"PO Term", '', "purchase/panel/view_list_term.php?id=" . $fets->quotn_id . "&menuid=" . $menuid . "", '', $notificationmsg1, $fets->maker_id, $fets->maker_id, $created_on);

if($delsql) { $delmsg="PO Term is Hold Successfully.";}

if(isset($_GET['pg'])=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else{

      echo '<script type="text/javascript">location.href="view_pend_po_terms.php?hldmsg=1"</script>';
   }


}

?>


<div id="page-wrapper">
   <section class="top-sec">
   <div class="row">
      <div class="col-lg-12">
         <h5 class="alert-success fw-bolder p-3 text-center">PO TERMS DETAILS
            <span class="pull-right">
                <a class="alert-success border-0" data-toggle="tooltip" id="datapdfformat" data-placement="top" title="Download PDF"><i class="fa-sharp fa-file-pdf fa-md" style="color: #c12f2f;"></i></a>
            <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
            </span>
         </h5>
      </div>
      <!-- /.col-lg-12 -->
   </div>
   <?php
      $id = $_GET['id'];
      $sql_fetch = mysqli_query($con, "SELECT x.`maker_id`, x.`currency`, x.`lc`,x.`lc_amnt`,x.`lc_days`,x.`chque_amnt`,x.`chque_days`,x.`crdt_amnt`,x.`crdt_days`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt`,x.`dsptch_dt`,x.`rate_apprvl`,x.`othr_cndtn`,y.`pname`,d.`spname`,c.`organisation`,DATE(x.rfq_date) as rfdt,a.`supplier_name`,a.`supplier_address`,a.`sup_tin_no`,a.`supplier_pan`,b.*, x.`stg1_approve`, x.`id` as POId, x.`stg2_approve`, x.`final_approve`, x.`recheck_flag`, b.`po_term_type`, x.`msg`  FROM `pur_po_terms` x, `prj_project` y,`prj_supplier` a,`prj_quotation` b,`prj_organisation` c, `prj_subproject` d  WHERE x.`quotn_id` = '$id' AND x.`quotn_id`=b.`quote_no` AND x.`prj_id` = y.`id` AND x.`supl_name`=a.`id` AND b.`org_id` = c.`id`  AND b.`org_id` = c.`id` AND x.`sp_id` = d.`id`");
      $fetch = mysqli_fetch_object($sql_fetch);
      if ($fetch->currency == 'INR') {
          $currencycode = 'Rs.';
          $currency = '';
      }
      if ($fetch->currency == 'USD') {
          $currencycode = '$';
          $currency = '(USD)';
      }
      if ($fetch->currency == 'GBP') {
          $currencycode = '&pound;';
          $currency = '(GBP)';
      }
      if ($fetch->currency == 'CNY') {
          $currencycode = '&yen;';
          $currency = '(CNY)';
      }
      if ($fetch->currency == 'EURO') {
          $currencycode = '&euro;';
          $currency = '(EURO)';
      }
      if ($fetch->currency == NULL) {
          $currencycode = 'Rs.';
          $currency = '';
      }
      ?>         
   <!-- /.row -->
   <div id="potermpdf">
   <div class="row">
      <!-- Body Starts Here --> 
     
         <div class="col-lg-12">
            <div class="col-lg-6">
               <div class="form-group">
                  <label for="pname">Project Name: </label>
                  <?php echo $fetch->pname; ?>
               </div>
            </div>
            <div class="col-lg-6">
               <div class="form-group">
                  <label for="pname">Sub Project Name: </label>
                  <?php echo $fetch->spname; ?>
               </div>
            </div>
            <!--<div class="col-lg-6">
               <div class="form-group">
               
                   <label for="rfq_no">RFQ No: </label>
               
                     <?php //echo $fetch->rfq_no; ?>
               
               </div>
               
               </div>-->
            <!--<div class="col-lg-6">
               <div class="form-group">
               
                   <label for="rfq_date">RFQ Date: </label>
               
                     <?php //echo $fetch->rfdt; ?>
               
               </div>
               
               </div>-->
            <div class="col-lg-6">
               <div class="form-group">
                  <label for="supl_name">Organisation: </label>
                  <?php echo $fetch->organisation; ?>
               </div>
            </div>
            <div class="col-lg-6">
               <div class="form-group">
                  <label for="supl_name">Supplier Name: </label>
                  <?php echo $fetch->supplier_name; ?>
               </div>
            </div>
            <div class="col-lg-12">
               <div class="form-group">
                  <label for="supl_name">Full Address: </label>
                  <?php echo $fetch->supplier_address; ?>
               </div>
            </div>
            <div class="col-lg-6">
               <div class="form-group">
                  <label for="supl_name">Supplier GST No: </label>
                  <?php echo $fetch->sup_tin_no; ?>
               </div>
            </div>
            <div class="col-lg-6">
               <div class="form-group">
                  <label for="supl_name">Supplier PAN: </label>
                  <?php echo $fetch->supplier_pan; ?>
               </div>
            </div>
         </div>
      
         <legend>
            <h5><b>Address Details:-</b></h5>
         </legend>
         <div class="col-lg-12">
            <div class="col-lg-6">
               <div class="form-group">
                  <label for="pname">Billing Address: </label>
                  <?php $id = $_GET['id'];
                     $adqry = mysqli_query($con, "SELECT x.*,z.`sname`,a.`distname`,c.`organisation` FROM `pur_address` x,`prj_quotation` y,`prj_state` z,`prj_district` a,`pur_po_terms` b,`prj_organisation` c WHERE x.`id`= y.`bill_addrss_id` AND x.`sid`=z.`id` AND c.`id` = x.`org_id` AND x.`did`=a.`id` AND b.`quotn_id` = y.`quote_no` AND b.`quotn_id`='$id'");
                     $adftch = mysqli_fetch_object($adqry); ?>
                  <?php echo $adftch->organisation; ?><br>
                  <?php echo $adftch->sname; ?> , <?php echo $adftch->distname; ?><br>
                  <?php echo $adftch->addrs_1; ?>,<?php echo $adftch->addrs_2; ?>,<?php echo $adftch->addrs_3; ?>,<?php echo $adftch->pin_code; ?><br>
                  <b>GST No.</b><?php echo $adftch->gst_no; ?><br>
               </div>
            </div>
            <div class="col-lg-6">
               <div class="form-group">
                  <label for="pname">Shipping Address: </label>
                  <?php $id = $_GET['id'];
                     $nw_org = mysqli_query($con, "SELECT * FROM `prj_organisation` WHERE `id`=" . $fetch->ship_org_id);
                     $nw_org_ft = mysqli_fetch_object($nw_org);
                     $orgqry = mysqli_query($con, "SELECT y.* FROM `prj_state` y WHERE  y.`id`=" . $fetch->ship_addrss_id);
                     $orgfch = mysqli_fetch_object($orgqry);
                     echo $nw_org_ft->organisation; ?><br><?php echo $orgfch->sname; ?>,
                  <?php $dstqry = mysqli_query($con, "SELECT y.* FROM `prj_district` y WHERE  y.`id`=" . $fetch->dist_id);
                     $dstfch = mysqli_fetch_object($dstqry);
                     echo $dstfch->distname; ?><br>
                  <?php $adsqry = mysqli_query($con, "SELECT y.* FROM `pur_address` y WHERE  y.`id`=" . $fetch->address);
                     $adsfch = mysqli_fetch_object($adsqry);
                     echo $adsfch->addrs_1; ?>,<?php echo $adsfch->addrs_2; ?>,<?php echo $adsfch->addrs_3; ?>,<?php echo $adsfch->pin_code; ?>
                  <br>
                  <b>GST No.</b><?php echo $adsfch->gst_no; ?><br>
               </div>
            </div>
         </div>
         <div class="col-lg-12">
            <div class="col-lg-4">
               <div class="form-group">
                  <label for="pname">Responsible Person: </label>
                  <?php $snqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=" . $fetch->rspn_prsn_id);
                     $ftprsn_id = mysqli_fetch_object($snqry);
                     echo $ftprsn_id->fullname; ?>
               </div>
            
               <div class="form-group">
                  <label for="rfq_no">Contact No.: </label>
                  <?php echo $fetch->rspnbl_cntct_no; ?>
               </div>
            
               <div class="form-group">
                  <label for="rfq_no">Alternate Contact No.: </label>
                  <?php echo $fetch->rspnbl_cntct_altrnt; ?>
               </div>
            </div>
         </div>
      
         <legend>
            <h5><b>Material Details:-</b></h5>
         </legend>
         <div class="table-responsive">
         <table class="table table-bordered table-hover" width="100%" border="1" cellpadding="10" cellspacing="0">
            <thead>
               <tr id="disp" class="bg-dark">
                  <th>Sl. No</th>
                  <th>Material Name</th>
                  <th>Description</th>
                  <th>HSN</th>
                  <th>UOM</th>
                  <th>Qty</th>
                  <th>Rate</th>
                  <th>GST</th>
                  <th>GST Amount</th>
                  <th>Total Amount</th>
                  <th>Rate Approval</th>
               </tr>
            </thead>
            <?php
               $qid = $_GET['id'];
               $sql_fetchs = mysqli_query($con, "SELECT  x.`quotn_id`,y.`material_name`,b.* FROM `pur_po_terms` x, `prj_quotation` a, `prj_quotation_material` b, `prj_material` y WHERE x.`quotn_id` = $qid AND x.`quotn_id` =a.`quote_no` AND a.`unique_id` = b.`unique_id` AND b.`matid` = y.`id` AND b.`status`='1' ");
               $i = 1;
               // $fetchs = mysqli_fetch_object($sql_fetchs);
               while ($fetchs = mysqli_fetch_object($sql_fetchs)) {
                   if($fetchs->req_type=="CS Approval"){
              $openurl = "'".SITE_URL."/basic/purchase/panel/cs_rqst_viewcs.php?rfq_no=".  $fetchs->req_no."','','980','600'";
                   }else if($fetchs->req_type=="Rate Request Approval"){
                       
                       $ft_qry = mysqli_query($con,"SELECT `id` FROM `pur_rate_request` WHERE `req_no_rr`= '$fetchs->req_no'");
         
         $fetch2 = mysqli_fetch_object($ft_qry);
                    $openurl = "'".SITE_URL."/basic/purchase/panel/view_rate_rqst.php?id=".  $fetch2->id."','','980','600'";   
                   }else{
                       $openurl = "";
                   }
                     ?>
            <tbody>
               <tr>
                  <td><?php echo $i; ?></td>
                  <td><?php echo $fetchs->material_name; ?></td>
                  <td><?php echo $fetchs->description; ?></td>
                  <td><?php echo $fetchs->hsn_code; ?></td>
                  <td><?php echo $fetchs->uom; ?></td>
                  <td><?php echo $fetchs->qty . ' ' . $fetchs->uom; ?></td>
                  <td><?php echo $currencycode . ' ' . $fetchs->rate . ' ' . $currency; ?></td>
                  <td><?php echo $fetchs->gst_rate . " %"; ?></td>
                  <td><?php echo $currencycode . ' ' . $fetchs->gst_amount . ' ' . $currency; ?></td>
                  <td><?php echo $currencycode . ' ' . round($fetchs->total_amount, 2) . ' ' . $currency; ?></td>
                  <td><?php if($fetchs->req_no ==''){ echo "NA";} else{ ?><a onClick="PopupCenter(<?php echo $openurl;?>)" style="text-decoration:none;" class="btn btn-success btn-xs"><?php echo $fetchs->req_no; ?></a><?php }?></td>
               </tr>
            </tbody>
            <?php
               $i++;
               } ?>
         </table>
      </div>
         <div class="col-lg-12">
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="trnsprt">Transportation Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->transport_total . ' ' . $currency; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="trnsprt">Inspection Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->inspection_total . ' ' . $currency; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="trnsprt">TCS Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->tcs_total . ' ' . $currency; ?>
               </div>
            </div>
         </div>
         <div class="col-lg-12">
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="trnsprt">Total Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->total_sum_amount . ' ' . $currency; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="trnsprt">Total GST Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->total_sum_gst . ' ' . $currency; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="trnsprt">Final Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->total_sum_all . ' ' . $currency; ?>
               </div>
            </div>
         </div>
      
      
         <legend>
            <h5>
               <b>Other Details:-</b>
            </h5>
         </legend>
         <div class="col-lg-12">
            <!--            <div class="col-lg-3">              
               <div class="form-group">
               
                   <label for="pay_terms">Pay Terms: </label>
               
                      <?php //echo $fetch->pay_terms;
                  ?>
               
               </div>
               
               </div> -->
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">LC: </label>
                  <?php echo $fetch->lc; ?>
               </div>
            </div>
            <?php if ($fetch->lc == 'Yes') { ?>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">LC Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->lc_amnt . ' ' . $currency; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Days: </label>
                  <?php echo $fetch->lc_days; ?>
               </div>
            </div>
            <?php
               } //else{
                ?>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Cheque Amount: </label>
                  <?php echo "Rs. " . $fetch->chque_amnt . ' ' . $currency; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Days: </label>
                  <?php echo $fetch->chque_days; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Credit Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->crdt_amnt . ' ' . $currency; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Days: </label>
                  <?php echo $fetch->crdt_days; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Advance Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->advnc_amt . ' ' . $currency; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Interim Payment: </label>
                  <?php echo $currencycode . ' ' . $fetch->intrm_amt . ' ' . $currency; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Final Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->final_amt . ' ' . $currency; ?>
               </div>
            </div>
            <?php //}
               ?>
         </div>
         <div class="col-lg-12">
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Dispatch Date: </label>
                  <?php echo date('d/m/Y', strtotime($fetch->dsptch_dt)); ?>
               </div>
            </div>
            <!--          <div class="col-lg-3">              
               <div class="form-group">
               
                 <label for="days_delivery">Days Of Delivery: </label>
               
                   <?php //echo $fetch->days_delivery. " Days";
                  ?>
               
               </div>
               
               </div> -->
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="warranty">Warranty: </label>
                  <?php echo $fetch->warranty . " Yrs"; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate_apprvl">Rate Approval: </label>
                  <?php echo $fetch->rate_apprvl; ?>
               </div>
            </div>
            <div class="col-lg-3">

               <div class="form-group">

                  <label for="othr_cndtn">Delivery Schedule: </label>

                  <?php echo date('d/m/Y', strtotime($fetch->delivery_schedule)); ?>

               </div>
         </div>
         <div class="col-lg-12">
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="othr_cndtn">Other Condition: </label>
                  <?php echo str_replace('/', '<br />', $fetch->othr_cndtn); ?>
                  <?php //echo stripslashes($fetch->othr_cndtn);
                     ?>
               </div>
            </div>
            <div class="col-lg-3">
            <div class="form-group">
               <label for="Supplier Name">Purchase Meet No. :</label>
               <?php echo $fetch->pur_meet_no; ?>
            </div>
         </div>
         <div class="col-lg-3">
            <div class="form-group">
               <label for="Supplier Name">Purchase Meet Serial No. :</label>
               <?php echo $fetch->pur_meet_sl_no; ?>
            </div>
         </div>
         <div class="col-lg-3">
            <div class="form-group">
               <label for="Supplier Name">Purchase Meet Date :</label>
               <?php echo date("d/m/Y", strtotime($fetch->pur_meet_dt)); ?>
            </div>
         </div>
         </div>
         <div class="col-lg-12">
         <div class="col-lg-4">
                           <label for="Supplier Name">Whatsapp Chat Attachment :</label>
                           <?php $doc_load = mysqli_query($con, "SELECT `chat_attach` FROM `prj_po_term_chat` WHERE `quotn_id` = '$id'");

                           while ($doc_ft = mysqli_fetch_object($doc_load)) {                                
                              if ($doc_ft->chat_attach != '') { ?>
                                <br /><a href="uploads/quote_chat_document/<?php echo $doc_ft->chat_attach; ?>" target="blank"><?php echo $doc_ft->chat_attach; ?></a>                                 
                           <?php }                              
                           } ?>
                        </div>
         </div>
         </div>       
         <?php $url = "purchase/panel/view_po_terms.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $reid = $_GET['id'];
            $newpp = mysqli_query($con, "SELECT * FROM `pur_po_terms` WHERE `quotn_id`=" . $reid);
            $fets = mysqli_fetch_object($newpp);
            $maintable = "prj_po_term_approval_msg";
            $stage_no = $fets->apprval_flag;
            $status = $fets->final_approve;
            $request_amount = '';
            $poId = $fets->id;
            $project_id=$fets->prj_id;
            $subproject_id=$fets->sp_id;
            $dept_id=getdeptid($con,$fets->maker_id);
            //$approver = checkbutton($con, $menuid, $stage_no, $status, '', '', '', '', $maintable, 'quote_no', $poId, 'prsn_id', 'act_status', $fets->maker_id);
            $approver = checkbutton($con, $menuid, $stage_no, $status, $project_id, $subproject_id, $dept_id, $request_amount, $maintable, 'quote_no', $poId, 'prsn_id', 'act_status', $fets->maker_id);
           
            $approvers_array = explode(",", $approver);
            
            ?>
            <?php $sql_fetch_sup = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `id`=" . $fetch->supl_name);

                $fetch_sup1 = mysqli_fetch_object($sql_fetch_sup);
                ?>
            <div class="panel panel-default" style="clear: both;">
                     <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                           <div class="nav nav-pills">
                              <span id="vw1"><?php if (in_array($sessionid, $approvers_array)) {
                                                if ($fets->recheck_flag != '1') { ?>
                                       <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approval</a>
                                       <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                       <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                       <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                                 <?php }
                                             } ?> </span>
                           </div>
                        </div>
                     </div>
         <div class="panel-body p-1">
            <div class="tab-content p-0">
              <?php  if (in_array($sessionid, $approvers_array)){
              if ($fets->recheck_flag != '1') {?>
               <div class="tab-pane fade active in" id="approvel-pills">
                  <div class="row">
                     <form method="post">
                     <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="cancel_rf">
                              <h5 class="fw-bolder m-0">Approver Reason</h5>
                           </label>
                           <textarea class="form-control" name="dtls_msg" id="dtls_msg" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it" rows="3"></textarea>
                        </div>
                     </div>
                     <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                        <input type="hidden" name="POId" value="<?php echo $fetch->POId; ?>" />
                        <input name="posbmt" id="posbmt" type="submit" value="Submit" class="btn btn-success mr-2 mt-4" <?php if($fetch_sup1->status =='0'){ echo "disabled"; }?>>
                     </div>
                     </form>
                  </div>
               </div>
               
               <div class="tab-pane fade" id="recheck-pills">
                  <div class="row">
                     <form method="post">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="cancel_rf">
                                 <h5 class="fw-bolder m-0">Recheck Reason</h5>
                              </label>
                              <textarea class="form-control" name="dtls_msg" id="dtls_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Recheck it"></textarea>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                           <input type="hidden" name="POId" value="<?php echo  $fetch->POId; ?>" />
                           <input type="submit" name="rck" id="rck" onClick="return confirm('Are You Sure To Recheck?');" value="Submit" class="btn btn-success mr-2 mt-4">
                        </div>
                     </form>
                  </div>
               </div>
               <div class="tab-pane fade" id="reject-pills">
                  <div class="row">
                     <form method="post">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="cancel_rf">
                                 <h5 class="fw-bolder m-0">Reject Reason</h5>
                              </label>
                              <textarea class="form-control" name="dtls_msg" id="dtls_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Cancel it"></textarea>
                           </div>
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                           <input type="hidden" name="POId" value="<?php echo  $fetch->POId; ?>" />
                           <input type="submit" name="rmv" id="rmv" onClick="return confirm('Are You Sure To Cancel?');" value="Submit" class="btn btn-success mr-2 mt-4">
                        </div>
                     </form>
                  </div>
               </div>
               <div class="tab-pane fade" id="hold-pills">
                  <div class="row">
                     <form method="post">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="cancel_rf">
                                 <h5 class="fw-bolder m-0">Hold Reason</h5>
                              </label>
                              <textarea class="form-control" name="dtls_msg" id="dtls_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                           <input type="hidden" name="POId" value="<?php echo  $fetch->POId; ?>" />
                           <input type="submit" name="fhold" id="fhold" onClick="return confirm('Are You Sure To Hold?');" value="Submit" class="btn btn-success mr-2 mt-4">
                        </div>
                     </form>
                  </div>
               </div>
               <?php
                  }
                   if($fetch_sup1->status =='0'){?>
                <input type="button" class="btn btn-success btn-xs" value="CONFIRM LEDGER" data-toggle="modal" data-target="#modalledger" />
              <?php }
                  } ?>
            </div>
            
             
            
         </div>
         <!-- /.panel-body -->
   </div>
   <div class="row">
   <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
   <div class="panel panel-default">
   <div class="panel-heading bg-dark">
   <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
   </div>
   <!-- /.panel-heading -->
   <div class="panel-body">
   <div class="table-responsive">
   <table class="table table-striped table-bordered table-hover" width="100%" border="1" cellpadding="10" cellspacing="0">
   <thead>
   <tr class="bg-success">
   <th style="width: 73px;">Sl.NO</th>
   <th>Status</th>
   <th>By</th>
   <th>Date & Time</th>
   <th>Message</th> 
   
   <th>IP Address</th>
   </tr>
   </thead>
   <tbody>
   <!--<tr>
   <td>1</td>
   <td class="fw-bolder">Raised</td>
   <td><?php $snqry = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=" . $fetch->maker_id);
      $ftprsn_id = mysqli_fetch_object($snqry);
      echo $ftprsn_id->fullname; ?></td>
   <td><?php echo date('d/m/Y h:i A', strtotime($fetch->created_on)); ?></td>
   <td><?php echo $fetch->msg; ?></td>                                       
   </tr>-->
   <?php
      $qid = $fetch->POId;
      $nm_qry = mysqli_query($con, "SELECT x.*,y.`fullname` FROM `prj_po_term_approval_msg` x,`mstr_emp` y WHERE x.`quote_no`='$qid' AND x.`prsn_id`=y.`id`");
      $j = 2;
      while ($emp_ft = mysqli_fetch_object($nm_qry)) {

         $newpp = mysqli_query($con, "SELECT `apprval_flag`, `recheck_flag`, `status`, `hold_flag` FROM `pur_po_terms` WHERE `id`=" . $qid);
            $fets = mysqli_fetch_object($newpp);
           ?>
   <tr>
   <td><?php echo $j; ?></td>
   <?php
                                      if ($emp_ft->act_status == '3') {

                                       echo '<td class="fw-bolder text-secondary">RECHECKED</td>';
                                    } else if ($emp_ft->act_status == '6') {

                                       echo '<td class="fw-bolder text-danger">CANCELED</td>';
                                    }else if ($emp_ft->act_status == '4') {

                                       echo '<td class="fw-bolder text-default">HOLD</td>';
                                    } else if($emp_ft->remark==''){
                                           echo '<td class="fw-bolder text-success">APPROVED</td>';
                                        
                                        } else if ($emp_ft->act_status == '10') {

                                       echo '<td class="fw-bolder text-primary">RAISED</td>';
                                    }
                                        else{
                                            echo '<td class="fw-bolder text-success">' . $emp_ft->remark . '</td>';
                                      
                                    }  ?>
   
   <td><?php echo $emp_ft->fullname; ?></td>
   <td><?php echo date('d/m/Y h:i A', strtotime($emp_ft->created_on)); ?></td>
   <td><?php echo $emp_ft->dtls_msg; ?></td>
   
   <td><?php echo $emp_ft->ip_address; ?></td>
   </tr>
   <?php $j++;
      } ?>
   </tbody>                            
   </table>
   </div>
   </div>
   </div>
   </div>
   
   
</div>
</div>
<div class="modal fade" id="modalledger" tabindex="-1" role="dialog" aria-hidden="true">

                  <div class="modal-dialog" role="document">

                     <div class="modal-content">

                        <div class="modal-header">    

                           <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                           <span aria-hidden="true">&times;</span>

                           </button>

                        </div>

                        <div class="modal-body">

                          <iv class="row">

          <fieldset>
            <?php


function getStateName($con, $stid)

    {

      $splyqr = mysqli_query($con, "SELECT * FROM `prj_state` WHERE `id`='$stid'");

      $fthst = mysqli_fetch_object($splyqr);

      return $fthst->sname;

    }
   


    $sql_fetch = mysqli_query($con, "SELECT x.*,y.`typenm`,z.`subtypenm`,a.`sname` FROM `prj_supplier` x,`fin_grouping_type` y,`fin_grouping_subtype` z,`prj_state` a WHERE x.`group_type`=y.`id` AND x.`supplyplace`=a.`id` AND x.`group_subtype`= z.`id` AND x.`id`=" . $fetch->supl_name);



    $fetch1 = mysqli_fetch_object($sql_fetch);

    ?>
            
            <div class="col-lg-12">

              <div class="row">

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Type: </label>

                    <?php echo $fetch1->typenm; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Sub Type: </label>

                    <?php echo $fetch1->subtypenm; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Customer Type: </label>

                    <?php echo $fetch1->cstmrtype; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Primary Contact Name: </label>

                    <?php echo $fetch1->contact_person; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Company Name: </label>

                    <?php echo $fetch1->supplier_name; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Customer Email ID: </label>

                    <?php echo $fetch1->supplier_mail; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Customer Work Phone: </label>

                    <?php echo $fetch1->supplier_contact; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Customer Mobile Number: </label>

                    <?php echo $fetch1->supplier_altno; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Designation: </label>

                    <?php echo $fetch1->dsgntn; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Department: </label>

                    <?php echo $fetch1->dprtmnt; ?>

                  </div>

                </div>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label>Website: </label>

                    <?php echo $fetch1->website; ?>

                  </div>

                </div>

              </div>

            </div>

          </fieldset>



          <fieldset>

            <legend>

              <h5><b style="color: #148c98; margin-left: 20px;">Other Details</b></h5>

            </legend>

            <div class="col-lg-12">

              <div class="col-lg-6">

                <div class="form-group">

                  <label>GST Treatment: </label>

                  <?php echo $fetch1->gsttreat; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>GSTIN / UIN: </label>

                  <?php echo $fetch1->sup_tin_no; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>PAN: </label>

                  <?php echo $fetch1->supplier_pan; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>Place Of Supply: </label>

                  <?php echo $fetch1->sname; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>Tax Preference: </label>

                  <?php echo $fetch1->taxprefer; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>Exemption Reason (if mentioned): </label>

                  <?php echo $fetch1->exmrsn; ?>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>GSTIN Attach: </label>

                  <a href="../../master/customer_attach/gst_attach/<?php echo $fetch1->gstin_attach;  ?>" target="_blank"><?php echo $fetch1->gstin_attach; ?></a>

                </div>

              </div>

              <div class="col-lg-6">

                <div class="form-group">

                  <label>Pan Attach: </label>

                  <a href="../../master/customer_attach/pan_attach/<?php echo $fetch1->pan_attach;  ?>" target="_blank"> <?php echo $fetch1->pan_attach; ?></a>

                </div>

              </div>

              <h5><strong style="text-decoration: underline; color: #465213;">Other Attachment</strong></h5>

              <?php

              $attachother = mysqli_query($con, "SELECT * FROM `prj_supplier_otherdocs` WHERE `unique_id`=" . $fetch1->unique_id);

              while ($fthother = mysqli_fetch_object($attachother)) {

              ?>

                <div class="col-lg-6">

                  <div class="form-group">

                    <label><?php echo $fthother->document_name; ?>:</label>

                    <a href="../../master/customer_attach/other_attach/<?php echo $fthother->doc_attach;  ?>" target="_blank"> <?php echo $fthother->doc_attach; ?></a>

                  </div>

                </div>

              <?php } ?>



            </div>

          </fieldset>



          <fieldset>

            <legend>

              <h5><b style="color: #148c98; margin-left: 20px;">Address</b></h5>

            </legend>

            <div class="col-lg-12">

              <div class="col-lg-6">

                <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong></h5>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Attention: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->bilattn; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Country: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->bilcntry; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Address: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->supplier_address; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>City: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->bilcity; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>State: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo getStateName($con, $fetch1->bilstate); ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Zip Code: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->suplr_pincode; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Phone: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->bilphone; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Fax: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->bilfax; ?>

                  </div>

                </div>

              </div>

              <div class="col-lg-6">

                <h5><strong style="text-decoration: underline; color: #465213;">SHIPPING ADDRESS</strong></h5>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Attention: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpattn; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Country: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpcntry; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Address: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpadd; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>City: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpcity; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>State: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo getStateName($con, $fetch1->shpstate);  ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Zip Code: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpzip; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Phone: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpphone; ?>

                  </div>

                </div>

                <div class="row">

                  <div class="col-lg-3">

                    <label>Fax: </label>

                  </div>

                  <div class="col-lg-9">

                    <?php echo $fetch1->shpfax; ?>

                  </div>

                </div>

              </div>

            </div>

          </fieldset>

          





        </div>
        <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="modal-btn-yes">PROCESSED</button>
        <button type="button" class="btn btn-default" id="modal-btn-no">CANCEL</button>
      </div>
                           

                        </div>

                     </div>

                  </div>
                   <script type="text/javascript">
          $(document).ready(function() {
            $('#checkbox1').click(function() { 
              if ($(this).is(':checked')) { 
                $('input[name="stg1"], input[name="stg2"], input[name="fnl"]').removeAttr('disabled');
              } else{
                $('input[name="stg1"], input[name="stg2"], input[name="fnl"]').attr('disabled','true');
              }
          });
            
  
              
              $("#modal-btn-yes").on("click", function(){
                $("#posbmt").removeAttr('disabled');
                $("#modalledger .modal-footer").hide();
                $("#modalledger").modal('hide');
              });
              
              $("#modal-btn-no").on("click", function(){
                //callback(false);
                
                $("#modalledger").modal('hide');
              });
            

            
           
        });
        function PopupCenter(url, title, w, h) {
  var userAgent = navigator.userAgent,
      mobile = function() {
        return /\b(iPhone|iP[ao]d)/.test(userAgent) ||
          /\b(iP[ao]d)/.test(userAgent) ||
          /Android/i.test(userAgent) ||
          /Mobile/i.test(userAgent);
      },
      screenX = typeof window.screenX != 'undefined' ? window.screenX : window.screenLeft,
      screenY = typeof window.screenY != 'undefined' ? window.screenY : window.screenTop,
      outerWidth = typeof window.outerWidth != 'undefined' ? window.outerWidth : document.documentElement.clientWidth,
      outerHeight = typeof window.outerHeight != 'undefined' ? window.outerHeight : document.documentElement.clientHeight - 22,
      targetWidth = mobile() ? null : w,
      targetHeight = mobile() ? null : h,
      V = screenX < 0 ? window.screen.width + screenX : screenX,
      left = parseInt(V + (outerWidth - targetWidth) / 2, 10),
      right = parseInt(screenY + (outerHeight - targetHeight) / 2.5, 10),
      features = [];
  if (targetWidth !== null) {
    features.push('width=' + targetWidth);
Success!
  }
  if (targetHeight !== null) {
    features.push('height=' + targetHeight);
  }
  features.push('left=' + left);
  features.push('top=' + right);
  features.push('scrollbars=0');

  var newWindow = window.open(url, title, features.join(','));

  if (window.focus) {
    newWindow.focus();
  }

  return newWindow;
}


        </script>
<!-- //Body Ends Here -->      
</section>
<!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once ('../../new_footer.php'); ?>
<script type="text/javascript">
   $('#datapdfformat').click(function(){ 
            var divToPrint = document.getElementById("potermpdf");
            var content = '<html><head><title>PO Term Details: Suryam Group</title></head><body><h1 style="text-align:center;">PO Term Details</h1>' + divToPrint.outerHTML + '</body></html>';
            var newWin = window.open();
            newWin.document.write(content);
            newWin.document.close();
            newWin.print();
            newWin.close();
        });

     

      </script>
