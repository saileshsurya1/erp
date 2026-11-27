<?php require_once ('../../auth.php'); ?>
<?php require_once ('../../config.php');
   include_once('../../approvalmatrixfunction.php');
   include_once('../../workflownotif.php');
   require_once ('../../new_header.php'); ?>
<title>PO Acceptance Details: Suryam Group</title>
<script>
   $(document).ready(function() { 
   
     startclock ();
   
   })
   
</script>
<?php
if(isset($_POST['rmv'])) // Delete query
{
$id = $_POST['POId'];
$acptncid = $_POST['POAcptncId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

 $up_msg = addslashes($_POST['dtls_msg']);
 $created_on = date('Y-m-d H:i:s');  
 $ipaddress = $_SERVER['REMOTE_ADDR']; 

$del = "UPDATE `prj_po_order` SET  `po_acceptance_status` = '6' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_acceptance_approval_msg`(`dtls_msg`, `prsn_id`,  `quote_no`,`po_acptnc_id`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$id', '$acptncid', '$created_on','6', '1','','$ipaddress')");

  $url = 'purchase/panel/pend_po_acceptance.php';
  $menuid = getMenuById($con, $url);
  $newpp = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `id`=" . $id);
  $fets = mysqli_fetch_object($newpp); 
  $status = $fets->po_acceptance_status;
  $stage_no = $fets->apprval_flag;
  $request_amount = '';
  $efqcr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=" . $createdby_id);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
  //$deptid = getdeptid($con, $fets->uploaded_by);
  //$employeeid = getapprover($con, $menuid, $stage_no, $status, $fets->prj_id, $fets->sp_id, $deptid, $request_amount, $fets->uploaded_by );

  $notificationmsg1 = "PO Acceptance of PO No. ".$fets->po_no." is rejected by  :  " . $creatornm; //notification msg
    //sendWfnotification($con, $notificationmsg1, $id, "PURCHASE", '', '',  $fets->uploaded_by, "purchase/panel/view_po_accptnc.php?id=" . $id . "&menuid=" . $menuid . "", $createdby_id);
    saveNotice($con, $id,"PO Acceptance", '', "purchase/panel/view_po_accptnc.php?id=" . $id . "&menuid=" . $menuid . "", '', $notificationmsg1, $fets->uploaded_by, $fets->uploaded_by, $created_on);

if($delsql) { $delmsg="PO Acceptance is Rejected Successfully."; 

if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

             echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
         } else{
             if($_GET['getPg']=='all' && isset($_GET['getPg'])){
                 echo '<script type="text/javascript">location.href="all_po_acceptance.php?rmvmsg=1"</script>';
             }else if($_GET['getPg']=='pend' && isset($_GET['getPg'])){
                 echo '<script type="text/javascript">location.href="pend_po_acceptance.php?rmvmsg=1"</script>';
             }else{

         echo '<script type="text/javascript">location.href="approval_po_acceptance.php?rmvmsg=1"</script>';
             }
      }

 }
}
if(isset($_POST['rck'])) // Delete query
{
$id = $_POST['POId'];
$acptncid = $_POST['POAcptncId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

 $up_msg = addslashes($_POST['dtls_msg']);
 $created_on = date('Y-m-d H:i:s'); 
 $ipaddress = $_SERVER['REMOTE_ADDR'];  

$del = "UPDATE `prj_po_order` SET  `po_acceptance_status` = '3', `apprval_flag` = '0' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);

$insqry1 = mysqli_query($con, "UPDATE `prj_po_acceptance_approval_msg` SET `act_status` = '11'  WHERE `quote_no`='$id' AND `act_status` IN ('2','99')");

$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_acceptance_approval_msg`(`dtls_msg`, `prsn_id`,  `quote_no`,`po_acptnc_id`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$id', '$acptncid', '$created_on','3', '1','','$ipaddress')");

  $url = 'purchase/panel/pend_po_acceptance.php';
  $menuid = getMenuById($con, $url);
  $newpp = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `id`=" . $id);
  $fets = mysqli_fetch_object($newpp); 
  $status = $fets->po_acceptance_status;
  $stage_no = $fets->apprval_flag;
  $request_amount = '';
  $efqcr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=" . $createdby_id);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
  //$deptid = getdeptid($con, $fets->uploaded_by);
  //$employeeid = getapprover($con, $menuid, $stage_no, $status, $fets->prj_id, $fets->sp_id, $deptid, $request_amount, $fets->uploaded_by );

  $notificationmsg1 = "PO Acceptance of PO No. ".$fets->po_no." is rechecked by  :  " . $creatornm; //notification msg
    //sendWfnotification($con, $notificationmsg1, $id, "PURCHASE", '', '',  $fets->uploaded_by, "purchase/panel/view_po_accptnc.php?id=" . $id . "&menuid=" . $menuid . "", $createdby_id);
    saveNotice($con, $id,"PO Acceptance", '', "purchase/panel/view_po_accptnc.php?id=" . $id . "&menuid=" . $menuid . "", '', $notificationmsg1, $fets->uploaded_by, $fets->uploaded_by, $created_on);

if($delsql) { $delmsg="PO Acceptance is Rechecked Successfully."; 

 if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else{
          
           if($_GET['getPg']=='all' && isset($_GET['getPg'])){
                 echo '<script type="text/javascript">location.href="all_po_acceptance.php?rckmsg=1"</script>';
             }else if($_GET['getPg']=='pend' && isset($_GET['getPg'])){
                 echo '<script type="text/javascript">location.href="pend_po_acceptance.php?rckmsg=1"</script>';
             }else{
         

      echo '<script type="text/javascript">location.href="approval_po_acceptance.php?rckmsg=1"</script>';
   }
}
 }
}
?>

<?php

//FOR PARALLEL APPROVAL 

if(isset($_POST['posbmt'])) {  
  
  $msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);
  $apprdate = date('Y-m-d');
  $id = $_POST['POId'];
  $acptncid = $_POST['POAcptncId'];
  $url = 'purchase/panel/pend_po_acceptance.php';
  $menuid = getMenuById($con, $url);
  $created_on = date('Y-m-d H:i:s');
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $ipaddress = $_SERVER['REMOTE_ADDR'];

  $table = "prj_po_acceptance_approval_msg";//details table name
  $refidcol = "quote_no";// parent id coulmn name in approval details table
  $approvercol ="prsn_id";// approved by column name in approval details table
  $statuscol = "act_status";//status column name in approval details table
   $newpp = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `id`=" . $id);
  $fets = mysqli_fetch_object($newpp); 
  $status = $fets->po_acceptance_status;
  $stage_no = $fets->apprval_flag; 
  
  $request_amount = '';

  $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$request_amount,$id,$status,$table,$refidcol,$approvercol,$statuscol);
  // print_r($resultdatas);
  $nstatus = $resultdatas[0];//status  for main table 
  $custage = $resultdatas[1];// stage no for main table 
  $apstatus = $resultdatas[2];//status for history table
  $remark = $resultdatas[3];//remark for history table
  $apprvstageno = $resultdatas[4];//stage no for history table

  $insqry = mysqli_query($con, "UPDATE `prj_po_order` SET `apprval_flag` = '$custage',`po_acceptance_status`='$nstatus', `remark` = '$remark' WHERE `id`='$id' ");

    if($nstatus == 1){

       $result4 = mysqli_query($con, "SELECT `po_attachment`, `accepted_by`, `accepted_email`, `accepted_phone` FROM `prj_po_acptnc` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_po_acptnc` GROUP BY `po_acptnc_id`) AND `po_acptnc_id` = ".$id);
    
        $fetch4 = mysqli_fetch_object($result4);  
              
        $insqry1 = mysqli_query($con, "UPDATE `prj_po_order` SET `po_attachment` = '$fetch4->po_attachment',`accepted_by`='$fetch4->accepted_by', `accepted_email` = '$fetch4->accepted_email', `accepted_phone` = '$fetch4->accepted_phone' WHERE `id`='$id' ");

    }

 $msg_ins = mysqli_query($con, "INSERT INTO `prj_po_acceptance_approval_msg`( `quote_no`,`po_acptnc_id`, `dtls_msg`, `prsn_id`, `created_on`, `status`,`act_status`,`remark`,`ip_address`) VALUES ('$id', '$acptncid','$msg','$sessionid','$created_on','1','$apstatus','$remark','$ipaddress')");
  $url = 'purchase/panel/pend_po_acceptance.php';
  $menuid = getMenuById($con, $url);
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
  //$deptid1 = getdeptid($con, $fets->uploaded_by);
  //$employeeid = getapprover($con, $menuid, $stage_no, $status, $fets->prj_id, $fets->sp_id, $deptid1, $request_amount, $fets->uploaded_by );


   //notification msg
    //sendWfnotification($con, $notificationmsg1, $id, "PURCHASE", '', '',  $fets->uploaded_by, "purchase/panel/view_po_accptnc.php?id=" . $id . "&menuid=" . $menuid . "", $sessionid);
    
 $newpp = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `id`=" . $id);
  $fets = mysqli_fetch_object($newpp); 
  $status = $fets->po_acceptance_status;
  $stage_no = $fets->apprval_flag;   
   $notificationmsg1 = "PO Acceptance of PO No. ".$fets->po_no." is approved by  :  " . $creatornm . " and pending for next stage approval.";
    saveNotice($con, $id,"PO Acceptance", '', "purchase/panel/view_po_accptnc.php?id=" . $id . "&menuid=" . $menuid . "", '', $notificationmsg1, $fets->uploaded_by, $fets->uploaded_by, $created_on);
    $deptid = getdeptid($con,$fets->uploaded_by);
    $reciever = getapprover($con,$menuid,$stage_no,$status,$fets->prj_id, $fets->sp_id,$deptid, $request_amount, $fets->uploaded_by);
  
  $notificationmsg = "A new Po Acceptance of PO No. ".$fets->po_no." is approved by ".$creatornm." is waiting for approval in your side.";
     
  saveNotice($con, $id,"PO Acceptance", '', "purchase/panel/view_po_accptnc.php?id=" . $id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $fets->uploaded_by, $created_on);
 
 if($insqry) { $apvmsg="PO Acceptance Approved Successfully.";
    if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

             echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
         } else{
             
             if($_GET['getPg']=='all' && isset($_GET['getPg'])){
                 echo '<script type="text/javascript">location.href="all_po_acceptance.php?apvmsg=1"</script>';
             }else if($_GET['getPg']=='pend' && isset($_GET['getPg'])){
                 echo '<script type="text/javascript">location.href="pend_po_acceptance.php?apvmsg=1"</script>';
             }else{

         echo '<script type="text/javascript">location.href="approval_po_acceptance.php?apvmsg=1"</script>';
             }
      }
  }
  
  
  
  
}
?>

<?php
if (isset($_POST['fhold'])) {

   $id = $_POST['POId'];
   $acptncid = $_POST['POAcptncId'];
$createdby_id = $_SESSION['ERP_SESS_ID'];

    $up_msg = addslashes($_POST['dtls_msg']);
 $created_on = date('Y-m-d H:i:s'); 
 $ipaddress = $_SERVER['REMOTE_ADDR'];  

   
$del = "UPDATE `prj_po_order` SET `po_acceptance_status` = '4' WHERE `id`=".$id;
$delsql = mysqli_query($con , $del);
   
$ins_up_qry = mysqli_query($con, "INSERT INTO `prj_po_acceptance_approval_msg`(`dtls_msg`, `prsn_id`,  `quote_no`,`po_acptnc_id`, `created_on`,`act_status`, `status`,`remark`,`ip_address`) VALUES ('$up_msg', '$createdby_id', '$id', '$acptncid', '$created_on','4', '1','','$ipaddress')");

  $url = 'purchase/panel/pend_po_acceptance.php';
  $menuid = getMenuById($con, $url);
  $newpp = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `id`=" . $id);
  $fets = mysqli_fetch_object($newpp); 
  $status = $fets->po_acceptance_status;
  $stage_no = $fets->apprval_flag;
  $request_amount = '';
  $eqcr = "SELECT * FROM `mstr_emp` WHERE `id`=" . $createdby_id . "";
  $efqcr = mysqli_query($con, $eqcr);
  $egqcr = mysqli_fetch_object($efqcr);
  $creatornm = $egqcr->fullname;
  //$deptid1 = getdeptid($con, $fets->uploaded_by);
  //$employeeid = getapprover($con, $menuid, $stage_no, $status, $fets->prj_id, $fets->sp_id, $deptid1, $request_amount, $fets->uploaded_by );


  $notificationmsg1 = "PO Acceptance of PO No. ".$fets->po_no." is hold by  :  " . $creatornm; //notification msg
    //sendWfnotification($con, $notificationmsg1, $id, "PURCHASE", '', '',  $fets->uploaded_by, "purchase/panel/view_po_accptnc.php?id=" . $id . "&menuid=" . $menuid . "", $createdby_id);
    saveNotice($con, $id,"PO Acceptance", '', "purchase/panel/view_po_accptnc.php?id=" . $id . "&menuid=" . $menuid . "", '', $notificationmsg1, $fets->uploaded_by, $fets->uploaded_by, $created_on);

if($delsql) { $delmsg="PO Acceptance is Hold Successfully."; 

  if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else{
          
           if($_GET['getPg']=='all' && isset($_GET['getPg'])){
                 echo '<script type="text/javascript">location.href="all_po_acceptance.php?hldmsg=1"</script>';
             }else if($_GET['getPg']=='pend' && isset($_GET['getPg'])){
                 echo '<script type="text/javascript">location.href="pend_po_acceptance.php?hldmsg=1"</script>';
             }else{

      echo '<script type="text/javascript">location.href="approval_po_acceptance.php?hldmsg=1"</script>';
             }
   }

 }
}

?>
<?php
if(isset($_POST['poacptncsbmt'])) {
   $po_acc_id =$_POST['po_acc_id'];
   $accepted_by =$_POST['supplier'];
   $accepted_email =$_POST['email'];
   $accepted_phone =$_POST['phone'];
   $remark =mysqli_real_escape_string($con,$_POST['remark']);
   $sessionid = $_SESSION['ERP_SESS_ID'];
   $created_on = date('Y-m-d H:i:s'); 
 $ipaddress = $_SERVER['REMOTE_ADDR'];  

$ext = pathinfo($_FILES['file_attchmnt']['name'], PATHINFO_EXTENSION);



    $pic_name = time().rand(1000,9999).'.'.$ext;



    $upl = move_uploaded_file($_FILES["file_attchmnt"]["tmp_name"], 'po_acceptance_attachment/'.$pic_name);
$del = mysqli_query($con,"UPDATE `prj_po_order` SET `uploaded_by` = '$sessionid',`po_acceptance_status` = '0' WHERE `id`=".$po_acc_id);

  $accqry = mysqli_query($con,"INSERT `prj_po_acptnc` SET  `po_acptnc_id`='$po_acc_id', `po_attachment`='$pic_name', `accepted_by` = '$accepted_by', `accepted_email` = '$accepted_email', `accepted_phone` = '$accepted_phone', `remark` = '$remark', `accepted_on` = '$created_on', `created_by` = '$sessionid' ");
  $lastInsertId = mysqli_insert_id($con);
  $url = 'purchase/panel/pend_po_acceptance.php';
  $menuid = getMenuById($con, $url);
  $newpp = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `id`=" . $po_acc_id);
  $fets = mysqli_fetch_object($newpp); 
  $efqcr = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id`=" . $sessionid); 
    $egqcr = mysqli_fetch_object($efqcr);
    $created_by = $egqcr->fullname;
    
  
    $deptid = getdeptid($con,$sessionid);
    $reciever = getapprover($con,$menuid,'0','0',$fets->prj_id, $fets->sp_id,$deptid, $request_amount, $fets->uploaded_by);
  
  $notificationmsg = "A new Po Acceptance of PO No. ".$fets->po_no." is created by ".$created_by." is waiting for approval in your side.";
     
  saveNotice($con, $po_acc_id,"PO Acceptance", '', "purchase/panel/view_po_accptnc.php?id=" . $po_acc_id . "&menuid=" . $menuid . "", '', $notificationmsg, $reciever, $sessionid, $created_on);

if($accqry){
   $msg_ins = mysqli_query($con, "INSERT INTO `prj_po_acceptance_approval_msg`( `quote_no`, `po_acptnc_id`, `dtls_msg`, `prsn_id`, `created_on`, `status`,`act_status`,`remark`,`ip_address`) VALUES ('$po_acc_id', '$lastInsertId','$remark','$sessionid','$created_on','1','10','','$ipaddress')");

   echo '<script type="text/javascript">location.href="all_po_acceptance.php?raismsg=1"</script>';
  

  

}
}
?>

<div id="page-wrapper">
   <section class="top-sec">
   <div class="row">
      <div class="col-lg-12">
         <h5 class="alert-success fw-bolder p-3 text-center">PO ACCEPTANCE DETAILS
            <span class="pull-right">
            <a onclick="javascript:history.go(-1)"><i class="fa-duotone fa-square-left fa-lg"></i></a>
            </span>
         </h5>
      </div>
      <!-- /.col-lg-12 -->
   </div>
   <?php
      $id = $_GET['id'];
      $sessionid = $_SESSION['ERP_SESS_ID'];
      $sql_fetch = mysqli_query($con, "SELECT y.*,DATE(y.`created_on`) as apprv_date,y.`id` as po_id,a.`fullname`, x.`lc`,x.`lc_amnt`,x.`lc_days`,x.`chque_amnt`,x.`chque_days`,x.`crdt_amnt`,x.`crdt_days`,x.`advnc_amt`,x.`intrm_amt`,x.`final_amt`,x.`dsptch_dt`,x.`rate_apprvl`,x.`othr_cndtn`,z.`pname`,d.`spname`,c.`organisation`,b.`supplier_name`,b.`supplier_address`,b.`sup_tin_no`,b.`supplier_pan`  FROM `pur_po_terms` x, `prj_po_order` y, `prj_project` z,`mstr_emp` a,`prj_supplier` b,`prj_organisation` c, `prj_subproject` d  WHERE y.`id` = '$id' AND y.`prj_id` = z.`id` AND y.`supl_name`=b.`id` AND y.`org_id` = c.`id`   AND x.`sp_id` = d.`id` AND x.`quotn_id` = y.`quote_no` GROUP BY x.`unique_id`");
      
      
      $fetch = mysqli_fetch_object($sql_fetch);
      $pt =  $fetch->po_type;

                            if($pt == 'po_order'){

                              $po_type = "Purchase Order";
                             

                            }if($pt == 'job_order'){

                              $po_type = "Job Order";

                            }if($pt == 'asset_purchase_order'){

                              $po_type = "Asset Purchase Order";
                              

                            }   
                            if($pt == 'manufacturing_purchase_order'){

                              $po_type = "Manufacturing Purchase Order";
                              
                            }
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
   <div class="row">
      <!-- Body Starts Here --> 
     <form method="post" enctype="multipart/form-data">
         <div class="col-lg-12">
            <div class="col-lg-3">
               <div class="form-group">
               
                   <label for="rfq_no">PO Type: </label>
               
                     <?php echo $po_type; ?>
               
               </div>
               
               </div>
               <div class="col-lg-3">
               <div class="form-group">
               
                   <label for="rfq_date">PO No: </label>
               
                     <?php echo $fetch->po_no; ?>
               
               </div>
               
               </div>
               <div class="col-lg-3">
               <div class="form-group">
               
                   <label for="rfq_date">PO Date: </label>
               
                     <?php echo date('d/m/Y', strtotime($fetch->created_on)); ?>
               
               </div>
               
               </div>
               <div class="col-lg-3">
               <div class="form-group">
                  <label for="supl_name">Organisation: </label>
                  <?php echo $fetch->organisation; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="supl_name">PO Value: </label>
                  <?php echo $currencycode .' '. $fetch->total_sum_all .' '. $currency; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="supl_name">Supplier Name: </label>
                  <?php echo $fetch->supplier_name; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="supl_name">Supplier GST No: </label>
                  <?php echo $fetch->sup_tin_no; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="supl_name">Supplier PAN: </label>
                  <?php echo $fetch->supplier_pan; ?>
               </div>
            </div>
            <div class="col-lg-6">
               <div class="form-group">
                  <label for="supl_name">Full Address: </label>
                  <?php echo $fetch->supl_address; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="pname">Project Name: </label>
                  <?php echo $fetch->pname; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="pname">Sub Project Name: </label>
                  <?php echo $fetch->spname; ?>
               </div>
            </div>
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
               } 
                ?>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Cheque Amount: </label>
                  <?php echo $currencycode . ' ' . $fetch->chque_amnt . ' ' . $currency; ?>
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
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="dsptch_dt">Dispatch Date: </label>
                  <?php echo date('d/m/Y', strtotime($fetch->dsptch_dt)); ?>
               </div>
            </div>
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
            <div class="col-lg-6">
               <div class="form-group">
                  <label for="othr_cndtn">Other Condition: </label>
                  <?php echo str_replace('/', '<br />', $fetch->othr_cndtn); ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="othr_cndtn">Delivery Schedule: </label>
                  <?php echo date('d/m/Y', strtotime($fetch->delivery_schedule)); ?>
               </div>
            </div>
         
            
         
            
            
            <?php
            $result4 = mysqli_query($con, "SELECT `po_attachment`, `accepted_by`, `accepted_phone`, `accepted_email`, `remark` FROM `prj_po_acptnc` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_po_acptnc` GROUP BY `po_acptnc_id`) AND `po_acptnc_id` = ".$fetch->po_id);
  
    if(mysqli_num_rows($result4)>0){
$fetch4 = mysqli_fetch_object($result4);
    $accepted_by = $fetch4->accepted_by;
    
    $po_attachment = $fetch4->po_attachment;
    $remark = $fetch4->remark;
    $accepted_phone = $fetch4->accepted_phone;
    $accepted_email = $fetch4->accepted_email;
   } 
       else{
        $accepted_by = '';
    
    $po_attachment = $fetch->po_attachment;
    $remark = '';
    $accepted_phone = '';
    $accepted_email = '';
       }
            ?>
            
            
            
            <!--<div class="col-lg-4">
               <div class="form-group">
                  <label for="supl_name">PO Generated By: </label>
                  <?php //echo $fetch->fullname; ?>
               </div>
            </div>-->
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="supl_name">PO Acceptance: </label>
                  <?php if((mysqli_num_rows($result4)==0 && $fetch->po_acceptance_status == 11) || ($fetch->uploaded_by == $sessionid && ($fetch->po_acceptance_status == 3 || $fetch->po_acceptance_status == 6))){?>
                     <input type="file" name="file_attchmnt" id="file_attchmnt" value=""  class="form-control" required>
                     <input type="hidden" name="po_acc_id" value="<?php echo $fetch->id; ?>">
               <?php } else{?>                  
                  <a href="po_acceptance_attachment/<?php echo $po_attachment;?>" target="blank"><?php echo $po_attachment;?></a> 
               <?php }?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="supl_name">Accepted By (Supplier): </label>
                  <?php if((mysqli_num_rows($result4)==0 && $fetch->po_acceptance_status == 11) || ($fetch->uploaded_by == $sessionid && ($fetch->po_acceptance_status == 3 || $fetch->po_acceptance_status == 6))){?>
                  <input type="text" name="supplier"  id="supplier" autocomplete="off" value= "" required="" class="form-control">
                  <?php } else{?>
                  <?php echo $accepted_by ;?>
                  
               <?php }?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="supl_name">Contact No.: </label>
                  <?php if((mysqli_num_rows($result4)==0 && $fetch->po_acceptance_status == 11) || ($fetch->uploaded_by == $sessionid && ($fetch->po_acceptance_status == 3 || $fetch->po_acceptance_status == 6))){?>
                  <input type="text" name="phone"  id="phone" autocomplete="off" value= "" required="" class="form-control" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');">
                  <?php } else{?>
                  <?php echo $accepted_phone;?>
                  
               <?php }?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="supl_name">Email: </label>
                  <?php if((mysqli_num_rows($result4)==0 && $fetch->po_acceptance_status == 11) || ($fetch->uploaded_by == $sessionid && ($fetch->po_acceptance_status == 3 || $fetch->po_acceptance_status == 6))){?>
                  <input type="email" name="email"  id="email" autocomplete="off" value= "" required="" class="form-control">
                  <?php } else{?>
                  <?php echo $accepted_email;?>
                  
               <?php }?>
               </div>
            </div>
            <div class="col-lg-4">
               <div class="form-group">
                  <label for="supl_name">Remark: </label>
                  <?php if((mysqli_num_rows($result4)==0 && $fetch->po_acceptance_status == 11) || ($fetch->uploaded_by == $sessionid && ($fetch->po_acceptance_status == 3 || $fetch->po_acceptance_status == 6))){?>
                     <textarea name="remark" id="remark" class="form-control" required></textarea>
                     
                     
            <input name="poacptncsbmt" id="poacptncsbmt" type="submit" value="Submit" class="btn btn-success mr-2 mt-4"  />

         
                     
               <?php } else{?>
                  <?php echo $remark;?>
                  
               <?php }?>
               </div>
               
            </div>
            
         </div> 
         </form> 

         <?php $result4 = mysqli_query($con, "SELECT `created_by`, `id` FROM `prj_po_acptnc` WHERE `id` IN (SELECT MAX(`id`) FROM `prj_po_acptnc` GROUP BY `po_acptnc_id`) AND `po_acptnc_id` = ".$fetch->po_id);
  
    
$fetch4 = mysqli_fetch_object($result4);  

     $url = "purchase/panel/pend_po_acceptance.php";
            $menuid = getMenuById($con, $url);
            $sessionid = $_SESSION['ERP_SESS_ID'];
            $reid = $_GET['id'];
            $newpp = mysqli_query($con, "SELECT * FROM `prj_po_order` WHERE `id`=" . $reid);
            $fets = mysqli_fetch_object($newpp);
            $maintable = "prj_po_acceptance_approval_msg";
            $stage_no = $fets->apprval_flag;
            $status = $fets->po_acceptance_status;
            $request_amount = '';
            $poId = $fets->id;
            $project_id=$fets->prj_id;
            $dept_id=getdeptid($con,$fetch4->created_by);

      /*if($fetch->po_acceptance_status == '1' && $fetch->po_acceptance_status != '3'){
     
     $pendWith = payliststatuswith($con,$menuid,$fetch->apprval_flag,$fetch->po_acceptance_status,$fetch->prj_id,'',$dept_id,$request_amount,$fetch->approved_by,$maintable,'quote_no','prsn_id','act_status',"",$fetch->po_id);
  } else{
      if($fetch->po_acceptance_status == '6'){
        $canceler = array();
        array_push($canceler, $fetch4->prsn_id);
        $cancelBy = getEmpByName($con, $canceler);
        $pendWith = "Canceled by ".$cancelBy[0];      
      }
}*/
      
            $approver = checkbutton($con, $menuid, $stage_no, $status, $project_id, '', $dept_id, $request_amount, $maintable, 'quote_no', $poId, 'prsn_id', 'act_status', $fetch4->created_by);
           
            $approvers_array = explode(",", $approver);
            
            ?>
            
            <div class="panel panel-default" style="clear:both;">
                     <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                           <div class="nav nav-pills">
                              <span id="vw1"><?php if (in_array($sessionid, $approvers_array)) {
                                                if ($fets->po_acceptance_status != '3') { ?>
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
               if ($fets->po_acceptance_status != '3' || $fetch->po_acceptance_status != 6) {?>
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
                        <input type="hidden" name="POId" value="<?php echo $poId; ?>" />
                        <input type="hidden" name="POAcptncId" value="<?php echo $fetch4->id; ?>" />
                        <input name="posbmt" id="posbmt" type="submit" value="Submit" class="btn btn-success mr-2 mt-4"  />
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
                           <input type="hidden" name="POId" value="<?php echo $poId; ?>" />
                           <input type="hidden" name="POAcptncId" value="<?php echo $fetch4->id; ?>" />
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
                           <input type="hidden" name="POId" value="<?php echo $poId; ?>" />
                           <input type="hidden" name="POAcptncId" value="<?php echo $fetch4->id; ?>" />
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
                           <input type="hidden" name="POId" value="<?php echo $poId; ?>" />
                           <input type="hidden" name="POAcptncId" value="<?php echo $fetch4->id; ?>" />
                           <input type="submit" name="fhold" id="fhold" onClick="return confirm('Are You Sure To Hold?');" value="Submit" class="btn btn-success mr-2 mt-4">
                        </div>
                     </form>
                  </div>
               </div>
               <?php
                  }
                  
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
   <table class="table table-striped table-bordered table-hover">
   <thead>
   <tr class="bg-success">
      <th style="width: 73px;">Sl.No.</th>
      <th>Stage</th>
      <th>Action By</th>
      <th>Date & Time</th>
      <th>Message</th>
      
      <th>IP Address</th> 
      <th>PO Acceptance</th>  
      <th>Accepted By</th>
      <th>Contact No.</th> 
      <th>Email</th>
                                         
   </tr>
   </thead>
   <tbody>   
   <?php
      $qid = $fetch->po_id;
      $nm_qry = mysqli_query($con, "SELECT x.*,y.`fullname`, z.`po_attachment`, z.`accepted_by`, z.`accepted_phone`, z.`accepted_email` FROM `prj_po_acceptance_approval_msg` x,`mstr_emp` y, `prj_po_acptnc` z WHERE x.`quote_no`='$qid' AND x.`prsn_id`=y.`id` AND z.`id` = x.`po_acptnc_id` ORDER BY x.`id` DESC");
      $j = 1;
      while ($emp_ft = mysqli_fetch_object($nm_qry)) {

         $newpp = mysqli_query($con, "SELECT `apprval_flag`, `po_acceptance_status` FROM `prj_po_order` WHERE `id`=" . $qid);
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
                                    } else if ($emp_ft->act_status == '1') {

                                       echo '<td class="fw-bolder text-success">APPROVED</td>';
                                    } else if ($emp_ft->act_status == '10') {

                                       echo '<td class="fw-bolder text-primary">RAISED</td>';
                                    }else{
                                            echo '<td class="fw-bolder text-success">' . $emp_ft->remark . '</td>';
                                      
                                    } ?>
   
   <td><?php echo $emp_ft->fullname; ?></td>
   <td><?php echo date('d/m/Y h:i A', strtotime($emp_ft->created_on)); ?></td>
   <td><?php echo $emp_ft->dtls_msg; ?></td> 
   
   <td><?php echo $emp_ft->ip_address; ?></td> 
   <td><?php if ($emp_ft->act_status == '10') {?><a href="po_acceptance_attachment/<?php echo $emp_ft->po_attachment;?>"><?php echo $emp_ft->po_attachment;?></a><?php }?></td>
   <td><?php if ($emp_ft->act_status == '10') {echo $emp_ft->accepted_by;  }?></td>
   <td><?php if ($emp_ft->act_status == '10') {echo $emp_ft->accepted_phone;  }?></td>
   <td><?php if ($emp_ft->act_status == '10') {echo $emp_ft->accepted_email;  }?></td>                                     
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
                   
<!-- //Body Ends Here -->      
</section>
<!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once ('../../new_footer.php'); ?>
