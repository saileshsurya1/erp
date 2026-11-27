<?php 
error_reporting(0);
require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>
<?php include_once('../../approvalmatrixfunction.php');
      require_once("../../new_header.php");
 ?>
 <?php
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) {
        if (strpos($key, 'reason_') === 0) {
            $material_id = str_replace('reason_', '', $key);
             $reason = $value;
            // Process the reason for the given material_id
        }
    }
}
?>
<?php
function convertDateFormat($inputDate) {
       $dateArray = explode('/', $inputDate);
       $result = $dateArray['2'] . '-' . $dateArray['1'] . '-' . $dateArray['0'];
       return $result;
   }
function getLatLongFromIP($ip)
{
   $api_key = 'f86f4198e653ee';

   $url = "http://ipinfo.io/{$ip}?token={$api_key}";

   // Make a GET request to the ipinfo.io API using cURL
   $ch = curl_init($url);
   curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
   $response = curl_exec($ch);
   curl_close($ch);

   // Decode the JSON response
   $data = json_decode($response);

   // Extract latitude and longitude from the response
   $lat = $data->loc ? explode(",", $data->loc)[0] : null;
   $long = $data->loc ? explode(",", $data->loc)[1] : null;
   $city = $data->city ? explode(",", $data->city)[0] : null;
   $city = $data->city ? explode(",", $data->city)[0] : null;
   $state = $data->region ? explode(",", $data->region)[0] : null;
   $country = $data->country ? explode(",", $data->country)[0] : null;
   $org = $data->org ? explode(",", $data->org)[0] : null;
   $postal = $data->postal ? explode(",", $data->postal)[0] : null;


   return ['latitude' => $lat, 'longitude' => $long, 'city' => $city, 'state' => $state, 'country' => $country, 'org' => $org, 'pin' => $postal];
}


/*if (isset($_POST['cssbmt'])) {

   $url = "purchase/panel/comparison_statement_rqst.php";   
    $menuid = getMenuById($con, $url);

   $prjct_id = $_POST['prjct_id'];

   //$req_no = $_POST['req_no'];

   //$req_date = $_POST['req_date'];

   $rfq_no = $_POST['rfq_no'];

   $rfq_date = $_POST['rfq_date'];

   $quote_no = $_POST['cs_quote_no'];

   $dtls_msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);

   $prsnid = $_SESSION['ERP_SESS_ID'];

   $dt = date('Y-m-d');

   $created_on = date('Y-m-d H:i:s');

   //$unqe_id = date('Ymdhis');
   $ipaddress = $_SERVER['REMOTE_ADDR'];

   $selqry = mysqli_query($con, "SELECT * FROM `prj_cs_approval` WHERE  `rfq_no`=" . $rfq_no);

   $count_cs = mysqli_num_rows($selqry);



   if ($count_cs <= 0) {





      $insqry = mysqli_query($con, "INSERT INTO `prj_cs_approval`( `prjct_id`, `req_no`,`req_date`,`rfq_no`, `rfq_date`,`canceled_dt`, `canceled_resn`,`canceled_by`, `created_on`, `status`,`apprval_flag`,`raised_by_id`,`apprvl_flag_dt`) VALUES ('$prjct_id','','0000-00-00', '$rfq_no', '$rfq_date','0000-00-00','','0', '$created_on', '0','0','$prsnid','$dt') ");
   } else {

      $last_id_qry = mysqli_query($con, "SELECT `rechecked_flag`,`apprval_flag`,`status` FROM `prj_cs_approval` WHERE `rfq_no`='$rfq_no' order by `id` DESC limit 1");

      $count = mysqli_num_rows($last_id_qry);

      if ($count >= 1) {

         $get_last_id = mysqli_fetch_object($last_id_qry);

         $req_auto_id = $get_last_id->apprval_flag + 1;

         $req_auto_id_msg = $get_last_id->rechecked_flag;

         $insdt = 0;

         if ($req_auto_id_msg == 1) {
            $insdt = 1;
            $req_auto_id = 0;
            
         
         }

        
            $insqry = mysqli_query($con, "UPDATE `prj_cs_approval` SET `rechecked_flag` = '0', `hold_flag` = '0', `apprval_flag` = '$req_auto_id',`apprvl_flag_dt`='$dt' WHERE `rfq_no`='$rfq_no' ");
            $url = "purchase/panel/comparison_statement_rqst.php";
            $menuid = getMenuById($con, $url);
            $approval_sqry = mysqli_query($con,"SELECT * FROM `module_approval_matrix` WHERE `menu_id` = '".$menuid."'");
 
    $getapproval=mysqli_fetch_object($approval_sqry);
    $parent_id = $getapproval->id;
    $prv_status = $get_last_id->apprval_flag;
             $approval_qry = mysqli_query($con,"SELECT * FROM `module_approval_matrix_details` WHERE `parent_id` = '$parent_id' AND stage_no > '$prv_status' ORDER BY stage_no ASC LIMIT 1");

          $stage_count = mysqli_num_rows($approval_qry);

          if($stage_count == 0){
             $insqry1 = mysqli_query($con, "UPDATE `prj_cs_approval` SET `status` = '1' WHERE `rfq_no`='$rfq_no' "); 
          }
         
      }
   }

   if ($insqry) {

      $selmsg = mysqli_query($con, "SELECT * FROM `prj_cs_approval_msg` WHERE `status`='1' AND `rfq_no`=" . $rfq_no);

      $cnt = mysqli_num_rows($selmsg);

      if ($cnt <= 0) {



         $msg_ins = mysqli_query($con, "INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`,`act_status`,`remark`,`ip_address`) VALUES ('$rfq_no','$quote_no','1','$dtls_msg','$prsnid','$dt','$created_on','1','1','','$ipaddress')");
      } else {



         $last_st = mysqli_query($con, "SELECT `cs_status` FROM `prj_cs_approval_msg` WHERE `rfq_no`='$rfq_no' AND `act_status` = '1' order by `id` DESC limit 1");

         $count_st = mysqli_num_rows($last_st);



         if ($count_st >= 1) {

            $get_last_st = mysqli_fetch_object($last_st);

            $req_auto_st = $get_last_st->cs_status + 1;

            if ($insdt == 1) {
               $req_auto_st = 1;
            }
         }

         $msg_ins = mysqli_query($con, "INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`,`act_status`,`remark`,`ip_address`) VALUES ('$rfq_no','$quote_no','$req_auto_st','$dtls_msg','$prsnid','$dt','$created_on','1','1','','$ipaddress')");
      }

      $last_id = mysqli_insert_id($con);

      //Upload Start Here


      $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `rfq_no` = '$rfq_no' AND `status`='1'");

      while ($fetchmX = mysqli_fetch_object($new)) {


         $qtoutId = $fetchmX->quote_no;

        $attach = $_FILES['quote_chat_attach_' . $qtoutId]['name'];

        
         
         foreach ($attach as $key => $attachment) {
        

           if ($attachment) {

               $ext = pathinfo($_FILES['quote_chat_attach_' . $qtoutId]['name'][$key], PATHINFO_EXTENSION);

               $pic_name = time() . rand(1000, 9999) . '.' . $ext;

               $attach_qry = mysqli_query($con, "INSERT INTO `prj_cs_approval_chat`(`rfq_no`,`quote_no`,`chat_attach`) VALUES ('$rfq_no','$qtoutId','$pic_name')");

               $upl = move_uploaded_file($_FILES["quote_chat_attach_" . $qtoutId]["tmp_name"][$key], 'uploads/quote_chat_document/' . $pic_name);
            }
            
         }
      }

      //Upload End Here

   }

   if ($insqry) {

      include_once('tlgrm_cs_aprvl_ntfcn.php');

      $msg = "CS Approved Successfully.";

      if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else{

      echo '<script type="text/javascript">location.href="pend_comparison_statement_rqst.php?msg='.$msg.'"</script>';
   }

      //unset($_POST);

      exit();

      //header("location:comparison_statement_rqst.php?msg=".$msg);



   } else {


      $msg = "CS Already Approved.";
   }
}*/
//FOR PARALLEL APPROVAL 

if (isset($_POST['cssbmt'])) {  
  $prjct_id = $_POST['prjct_id'];
  $rfq_date = $_POST['rfq_date'];
  $quote_no = $_POST['cs_quote_no'];
  $msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);
  $apprdate = date('Y-m-d');
  $rfq_no = $_POST['rfq_no'];
  $pur_meet_no = mysqli_real_escape_string($con, $_POST['pur_meet_no']);
  $pur_meet_sl_no = mysqli_real_escape_string($con, $_POST['pur_meet_sl_no']);
  $pur_meet_dt = convertDateFormat($_POST['pur_meet_dt']);
  
  $url = 'purchase/panel/comparison_statement_rqst.php';
  $menuid = getMenuById($con, $url);
  $created_on = date('Y-m-d H:i:s');
  $sessionid = $_SESSION['ERP_SESS_ID'];
  $ipaddress = $_SERVER['REMOTE_ADDR'];

  $table = "prj_cs_approval_msg";//details table name
  $refidcol = "rfq_no";// parent id coulmn name in approval details table
  $approvercol ="prsn_id";// approved by column name in approval details table
  $statuscol = "act_status";//status column name in approval details table 

  $selqry = mysqli_query($con, "SELECT * FROM `prj_cs_approval` WHERE  `rfq_no`=" . $rfq_no);

   $count_cs = mysqli_num_rows($selqry);



  if ($count_cs <= 0) {
      
      $insqry = mysqli_query($con, "INSERT INTO `prj_cs_approval`( `prjct_id`, `req_no`,`req_date`,`rfq_no`, `rfq_date`,`canceled_dt`, `canceled_resn`,`canceled_by`, `created_on`, `status`,`apprval_flag`,`raised_by_id`,`apprvl_flag_dt`,`pur_meet_no`,`pur_meet_sl_no`,`pur_meet_dt`) VALUES ('$prjct_id','','0000-00-00', '$rfq_no', '$rfq_date','0000-00-00','','0', '$created_on', '0','0','$sessionid','$apprdate','$pur_meet_no','$pur_meet_sl_no','$pur_meet_dt') ");
   } else {

  $last_id_qry = mysqli_query($con, "SELECT `rechecked_flag`,`apprval_flag`,`status` FROM `prj_cs_approval` WHERE `rfq_no`='$rfq_no' order by `id` DESC limit 1");
  $get_last_id = mysqli_fetch_object($last_id_qry);
  $status = $get_last_id->status;
  $creator = $get_last_id->raised_by_id;
  $stage_no = $get_last_id->apprval_flag;
  $request_amount = '';
  
   $req_auto_id_msg = $get_last_id->rechecked_flag;

  // $custage = ($_REQUEST['custage'])+ 1 ;
  // $apstatus = 1;

  $resultdatas = getapprovaldetails($con,$menuid,$stage_no,$request_amount,$rfq_no,$status,$table,$refidcol,$approvercol,$statuscol);
  // print_r($resultdatas);
  $nstatus = $resultdatas[0];//status  for main table 
  $custage = $resultdatas[1];// stage no for main table 
  $apstatus = $resultdatas[2];//status for history table
  $remark = $resultdatas[3];//remark for history table
  $apprvstageno = $resultdatas[4];//stage no for history table

  if ($req_auto_id_msg == 1 || $apstatus == '') {$nstatus = '0';}
  $insqry = mysqli_query($con, "UPDATE `prj_cs_approval` SET `status` = '0', `rechecked_flag` = '0', `hold_flag` = '0', `apprval_flag` = '$custage',`status`='$nstatus',`apprvl_flag_dt`='$apprdate' WHERE `rfq_no`='$rfq_no' ");

   
 }
 
 if ($req_auto_id_msg == 1 || $apstatus == '') {
            $apstatus = 10;
          $remark='';
            $insqry = mysqli_query($con, "UPDATE `prj_cs_approval` SET `pur_meet_no` = '$pur_meet_no',`pur_meet_sl_no` = '$pur_meet_sl_no',`pur_meet_dt` = '$pur_meet_dt' WHERE `rfq_no`='$rfq_no' ");
         }
 
 

 $msg_ins = mysqli_query($con, "INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`,`act_status`,`remark`,`ip_address`) VALUES ('$rfq_no','$quote_no','$apprvstageno','$msg','$sessionid','$apprdate','$created_on','1','$apstatus','$remark','$ipaddress')");
 
 $last_id = mysqli_insert_id($con);
  
  if ($insqry) {

      //Upload Start Here

      $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `rfq_no` = '$rfq_no' AND `status`='1'");

      while ($fetchmX = mysqli_fetch_object($new)) {

         $qtoutId = $fetchmX->quote_no;

        $attach = $_FILES['quote_chat_attach_' . $qtoutId]['name'];        
         
         foreach ($attach as $key => $attachment) {        

           if ($attachment) {

               $ext = pathinfo($_FILES['quote_chat_attach_' . $qtoutId]['name'][$key], PATHINFO_EXTENSION);

               $pic_name = time() . rand(1000, 9999) . '.' . $ext;

               $attach_qry = mysqli_query($con, "INSERT INTO `prj_cs_approval_chat`(`rfq_no`,`quote_no`,`chat_attach`) VALUES ('$rfq_no','$qtoutId','$pic_name')");

               $upl = move_uploaded_file($_FILES["quote_chat_attach_" . $qtoutId]["tmp_name"][$key], 'uploads/quote_chat_document/' . $pic_name);
            }
            
         }
      }

      //Upload End Here
   }
  if ($insqry) {

      include_once('tlgrm_cs_aprvl_ntfcn.php');

      $msg = "CS Approved Successfully.";

      if(isset($_GET['pg'])=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else if ($req_auto_id_msg == '1' || $apstatus == '10') {
          
         echo '<script type="text/javascript">location.href="comparison_statement_rqst.php?msg='.$msg.'"</script>';
      }else{

      echo '<script type="text/javascript">location.href="pend_comparison_statement_rqst.php?msg='.$msg.'"</script>';
   }

      //unset($_POST);

      exit();

      //header("location:comparison_statement_rqst.php?msg=".$msg);

   } else {
      $msg = "CS Already Approved.";
   } 
  
}
?>
<?php
if (isset($_POST['cnclcs'])) {

   $prjct_id = $_POST['prjct_id'];

   //$req_no = $_POST['req_no'];

   //$req_date = $_POST['req_date'];

   $rfq_no = $_POST['rfq_no'];

   $rfq_date = $_POST['rfq_date'];

   $quote_no = $_POST['quote_no'];

   $dtls_msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);

   $prsnid = $_SESSION['ERP_SESS_ID'];

   $dt = date('Y-m-d');

   $created_on = date('Y-m-d H:i:s');

   //$unqe_id = date('Ymdhis');
   
   $ipaddress = $_SERVER['REMOTE_ADDR'];

   $selqry = mysqli_query($con, "SELECT * FROM `prj_cs_approval` WHERE `rfq_no`=" . $rfq_no);

   $count_cs = mysqli_num_rows($selqry);



   if ($count_cs <= 0) {

      $insqry = mysqli_query($con, "INSERT INTO `prj_cs_approval`( `prjct_id`, `req_no`,`req_date`, `rfq_no`, `rfq_date`, `canceled_flag`,`canceled_dt`,`canceled_resn`,`canceled_by`,`created_on`, `status`) VALUES ('$prjct_id','','0000-00-00', '$rfq_no', '$rfq_date','0000-00-00','','0','1','$dt','$dtls_msg','$prsnid','$created_on', '1') ");
   } else {

      $insqry = mysqli_query($con, "UPDATE `prj_cs_approval` SET `canceled_flag` = '1',`canceled_dt`='$dt',`canceled_resn`='$dtls_msg',`canceled_by`='$prsnid', `status` = '6' WHERE `rfq_no`='$rfq_no' ");
   }
   $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `rfq_no` = $rfq_no ");

      $fetchmX = mysqli_fetch_object($new);

      $quote_no = $fetchmX->quote_no;

   $msg_ins = mysqli_query($con, "INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`,`act_status`,`remark`,`ip_address`) VALUES ('$rfq_no','$quote_no','7','$dtls_msg','$prsnid','$dt','$created_on','1','7','','$ipaddress')");

   if ($insqry) {

      include_once('tlgrm_cs_cncl_ntfcn.php');

      $msg = "CS Canceled Successfully.";

      if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else{

     echo '<script type="text/javascript">location.href="pend_comparison_statement_rqst.php?msg='.$msg.'"</script>';
  }

      exit();

      // header("location:comparison_statement_rqst.php?msg=".$msg);

   }
}

?>
<?php
if (isset($_POST['rechkcs'])) {

   $prjct_id = $_POST['prjct_id'];

   //$req_no = $_POST['req_no'];

   //$req_date = $_POST['req_date'];

   $rfq_no = $_POST['rfq_no'];

   $rfq_date = $_POST['rfq_date'];

   $quote_no = $_POST['quote_no'];

   $dtls_msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);

   $prsnid = $_SESSION['ERP_SESS_ID'];

   $dt = date('Y-m-d');

   $created_on = date('Y-m-d H:i:s');

   //$unqe_id = date('Ymdhis');

   $ipaddress = $_SERVER['REMOTE_ADDR'];

   $selqry = mysqli_query($con, "SELECT * FROM `prj_cs_approval` WHERE `rfq_no`=" . $rfq_no);

   $count_cs = mysqli_num_rows($selqry);



   if ($count_cs <= 0) {
      $insqry = mysqli_query($con, "INSERT INTO `prj_cs_approval`( `prjct_id`, `req_no`,`req_date`, `rfq_no`, `rfq_date`, `rechecked_flag`,`canceled_dt`, `canceled_resn`,`canceled_by`,`created_on`, `status`) VALUES ('$prjct_id','','0000-00-00', ''$rfq_no', '$rfq_date','0000-00-00','','0','0','$created_on', '0') ");
   } else {

      $insqry = mysqli_query($con, "UPDATE `prj_cs_approval` SET `rechecked_flag` = '1', `status` = '3', `hold_flag` = '0' WHERE `rfq_no`='$rfq_no' ");
   }



   if ($insqry) {

      $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `rfq_no` = $rfq_no AND status='1' ");

      $fetchmX = mysqli_fetch_object($new);

      $quote_no = $fetchmX->quote_no;


      $insqry1 = mysqli_query($con, "UPDATE `prj_cs_approval_msg` SET `act_status` = '11'  WHERE `rfq_no`='$rfq_no' AND `act_status` IN ('99','2')");


      $msg_ins = mysqli_query($con, "INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`,`act_status`,`remark`,`ip_address`) VALUES ('$rfq_no','$quote_no','5','$dtls_msg','$prsnid','$dt','$created_on','1','3','','$ipaddress')");

      $msg = "CS is sent for rechecking Successfully.";

      //header("location:all_comparison_statement.php?msg=".$msg);

      if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else{

      echo '<script type="text/javascript">location.href="pend_comparison_statement_rqst.php?msg='.$msg.'"</script>';
   }

      //unset($_POST);

      exit();
   }
} ?>

<?php
if (isset($_POST['fhold'])) {

   $prjct_id = $_POST['prjct_id'];

   

   $rfq_no = $_POST['rfq_no'];

   $rfq_date = $_POST['rfq_date'];

   $quote_no = $_POST['quote_no'];

   $dtls_msg = mysqli_real_escape_string($con, $_POST['dtls_msg']);

   $prsnid = $_SESSION['ERP_SESS_ID'];

   $dt = date('Y-m-d');

   $created_on = date('Y-m-d H:i:s');
   $ipaddress = $_SERVER['REMOTE_ADDR'];

   
   $insqry = mysqli_query($con, "UPDATE `prj_cs_approval` SET `hold_flag` = '1' WHERE `rfq_no`='$rfq_no' ");

   

      $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `rfq_no` = $rfq_no AND status='1' ");

      $fetchmX = mysqli_fetch_object($new);

      $quote_no = $fetchmX->quote_no;





      $msg_ins = mysqli_query($con, "INSERT INTO `prj_cs_approval_msg`(`rfq_no`, `quote_no`, `cs_status`, `dtls_msg`, `prsn_id`, `status_dt`, `created_on`, `status`,`act_status`,`remark`,`ip_address`) VALUES ('$rfq_no','$quote_no','6','$dtls_msg','$prsnid','$dt','$created_on','1','6','','$ipaddress')");

      $msg = "CS is sent for hold Successfully.";

      //header("location:all_comparison_statement.php?msg=".$msg);

      if($_GET['pg']=='pend_aprvl' && isset($_GET['pg'])){

          echo '<script type="text/javascript">location.href="../../approvals/pendingapprovals.php"</script>';
      } else{

      echo '<script type="text/javascript">location.href="pend_comparison_statement_rqst.php?msg='.$msg.'"</script>';
   }

      //unset($_POST);

      exit();
   
}

?>
<style>
#custom-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6); /* Semi-transparent dark background */
    z-index: 1040; /* Just below the modal (if modal z-index is 1051) */
}
.modal {
    z-index: 1050 !important;
}
</style>
<title>View Quotation Details: Suryam Group</title>


<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h5 class="alert-success p-3 fw-bolder text-center">Quotatiton Details
              <span class="pull-right list_icon">
                  <a href="##" onclick="location.href = document.referrer; return false;"><i class="fa-lg fa-duotone fa-square-left"></i></a>
               </span>
               </h5>
         </div>
      </div>


      <div class="row">
         <!-- Body Starts Here -->
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
             <h5 class="border-bottom">
               <b>Quotation Details</b>
            </h5>
               <?php
               $reid = $_GET['rfq_no'];

               $prjid = $_GET['prj_id'];

               $newpp = mysqli_query($con, "SELECT x.*,y.`pname`,z.`created_on` as rfq_dt, a.`prj_type` as ptype, z.`sp_id`, o.`organisation`, z.`pr_no` FROM `prj_cs_quotation` x,`prj_project` y,`prj_rfq` z, `mstr_rate_rqst_type` a , `prj_organisation` o WHERE x.`prj_id` = y.`id` AND z.`prj_type`= a.`id` AND x.`rfq_no`='$reid' AND x.`rfq_no`=z.`rfq_no` AND y.`ptype_org`=o.`id` ORDER BY x.`total_sum_all` ASC");

               $fets = mysqli_fetch_object($newpp);

               ?>
               <div class="form-row mb-2">
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                     <label for="prj">Project Type: </label>
                     <span><?php echo $fets->ptype; ?></span>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                     <label for="prj">Project Name: </label>
                     <span><?php echo $fets->pname; ?></span>
                     <input type="hidden" name="prjct_id" id="prjct_id" value="<?php echo $fets->prj_id; ?>">
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                     <label for="prj">Sub Project Name: </label>
                     <span><?php 
                     $out = array();
                     $sub_prjct_array = explode(',', $fets->sp_id);
                     foreach($sub_prjct_array as $sprjct){
                     $sqlp = mysqli_query($con, "SELECT  `spname` FROM `prj_subproject` WHERE status= '1' AND `id` = '$sprjct'");
                     $resp = mysqli_fetch_object($sqlp);          
                     array_push($out, $resp->spname);
                     } 
                     $sub_prjct = implode(',',$out);
                     echo $sub_prjct; ?></span>
                  </div>
            
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                     <label for="req">RFQ No: </label>
                     <span><?php echo $fets->rfq_no; ?></span>
                     <?php $openurl = "'".SITE_URL."/basic/purchase/panel/view_rfq_mnl.php?rfq_no=".  $reid."','','980','600'";?>
                     <a onClick="PopupCenter(<?php echo $openurl;?>)" style="text-decoration:none;" class="btn btn-success btn-xs"><?php echo $fets->rfq_no; ?></a>
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                     <label for="req">RFQ Date: </label>
                     <span><?php echo date('d/m/Y h:i A', strtotime($fets->rfq_dt)); ?></span>
                     <input type="hidden" name="rfq_date" id="rfq_date" value="<?php echo $fets->rfq_dt; ?>">
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                     <label for="req">Organisation: </label>
                     <span><?php echo $fets->organisation; ?></span>
                     
                  </div>
                  <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                     <label for="req">PR No.: </label>
                     <?php if(($fets->ptype == 'EPC' || $fets->ptype == 'Corporate') && $fets->pr_no != ''){
            $sql_fetchs = mysqli_query($con, "SELECT `id` FROM  `prj_requisition` WHERE `reqno` = '$fets->pr_no'");
               $row = mysqli_fetch_object($sql_fetchs);
               
               $openurl = "'".SITE_URL."/basic/project/panel/view_rfq.php?id=". $row->id."','','980','600'";
               }if($fets->ptype == 'CMC' && $fets->pr_no != ''){
            $nw_qr = mysqli_query($con, "SELECT `id` FROM `main_pr_req` WHERE `approval`= '2'  AND `cmcpr_no` = '" . $fets->pr_no . "'");
               $nw_ft = mysqli_fetch_object($nw_qr);
               
               $openurl = "'".SITE_URL."/basic/maintenance/cmc_panel/pr_detaildata.php?p_id=". $nw_ft->id."','','980','600'";
               }if($fets->ptype == 'RESCO' && $fets->pr_no != ''){
                    $rsc_qry = mysqli_query($con, "SELECT `id` FROM `resco_pr_req` WHERE `approval`= '2' AND `rescopr_no` = '" . $fets->pr_no . "'");
               $rsco_ft = mysqli_fetch_object($rsc_qry);
               
               $openurl = "'".SITE_URL."/basic/resco/resco_panel/mng_procurment/view_procurment.php?id=".  $rsco_ft->id."','','980','600'";
               }if($fets->ptype == 'ASSET' && $fets->pr_no != ''){
                    $aset_qry = mysqli_query($con, "SELECT `id` FROM `aset_pr` WHERE `status`= '1' AND `aset_pr_no` = '" . $fets->pr_no . "'");
               $aset_ft = mysqli_fetch_object($aset_qry);
               
               $openurl = "'".SITE_URL."/basic/asset/asset_panel/procurement/procurement_view.php?id=".  $aset_ft->id."','','980','600'";
               }?>
              <a onClick="PopupCenter(<?php echo $openurl;?>)" style="text-decoration:none;" class="btn btn-success btn-xs"><?php echo $fets->pr_no; ?></a>
                     
                     
                  </div>
                  <!--<div class="col-lg-3">
                     <input type="hidden" name="req_no" id="req_no" value="">
                     
                     </div>
                     
                     <div class="col-lg-3">
                     
                     <input type="hidden" name="req_date" id="req_date" value="">
                     
                     </div>-->
               </div>
               <!--<div class="col-lg-12" style="margin-bottom: 20px;margin-top: 20px;">
                  <span style="float: right;">
                  
                   <a href="rfq_quote_mnl.php?rfq_no=<?php echo $reid; ?>" class="btn btn-xs btn-warning" ><b style="color:black;">ADD SUPPLIER</b></a>
                  
                  </span>
                  
                  </div>-->
               <?php
               $arrSupAmnt = array();

               $arrSupgst = array();

               $arrSupSum = array();



               $new6 = mysqli_query($con, "SELECT y.`material_id` FROM `prj_rfq` x,`prj_item_req_all` y WHERE x.`unique_id`=y.`unique_id` AND x.`rfq_no`=$reid ");

               $j = 0;

               while ($fetchml4 = mysqli_fetch_object($new6)) {

                  $new7 = mysqli_query($con, "SELECT x.`amount`, x.`gst_amount` FROM `prj_cs_quotation_material` x, `prj_cs_quotation` y WHERE y. `rfq_no` = $reid AND y.`status`='1' AND  x.`unique_id` = y.`unique_id` AND x.`rate` <> 0 AND x.`matid`= " . $fetchml4->material_id . "  ORDER BY y.`total_sum_all` ASC");

                  $arrRate[$j] = array();

                  $arrGST[$j] = array();

                  while ($fetchmX5 = mysqli_fetch_object($new7)) {



                     $arrRate[$j][] = $fetchmX5->amount;

                     $arrGST[$j][] = $fetchmX5->gst_amount;
                  }

                  $j++;
               }

               $new5 = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

               $k = 0;
               $data = array();

               while ($fetchmX3 = mysqli_fetch_object($new5)) {

                  $arrSupAmnt[] = $fetchmX3->total_sum_amount;

                  $arrSupgst[] = $fetchmX3->total_sum_gst;

                  $arrSupSum[] = $fetchmX3->total_sum_all;

                  $new8 = mysqli_query($con, "SELECT y.`material_id` FROM `prj_rfq` x,`prj_item_req_all` y WHERE x.`unique_id`=y.`unique_id` AND x.`rfq_no`=$reid ");

                  $l = 0;

                  while ($fetchml6 = mysqli_fetch_object($new8)) {

                     $supRate = MIN($arrRate[$l]);

                     $supGST = MIN($arrGST[$l]);

                     $new9 = mysqli_query($con, "SELECT x.`rate` FROM `prj_cs_quotation_material` x, `prj_cs_quotation` y WHERE y.`rfq_no` = $reid AND y.`status`='1' AND  x.`unique_id` = y.`unique_id` AND y.`unique_id` = '$fetchmX3->unique_id' AND x.`matid`= " . $fetchml6->material_id . " ORDER BY y.`total_sum_all` ASC");

                     $fetchmPa1 = mysqli_fetch_object($new9);

                     if ($fetchmPa1->rate == 0) {
                        $arrSupAmnt[$k] = $arrSupAmnt[$k] + $supRate;

                        $arrSupgst[$k] = $arrSupgst[$k] + $supGST;

                        $arrSupSum[$k] = $arrSupAmnt[$k] +  $arrSupgst[$k];
                     }

                     $l++;
                  }

                  //array_push($data, array("y" => $arrSupSum[$k],"label" => $fetchmX3->supl_name ));


                  $k++;
               }

               ?>
               <div class="table-responsive">
                    <form name="form" method="POST" class="forms-sample" enctype="multipart/form-data">
                  <table class="table table-bordered">
                     <tbody>
                        <tr>
                           <td colspan="8" width="10%"><b>Supplier Name</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchmX = mysqli_fetch_object($new)) {
                            $get_sup = mysqli_query($con,"SELECT 
                                                CASE 
                                                    WHEN supl_name REGEXP '^[0-9]+$' THEN pur_supplier.supplier_name 
                                                    ELSE supl_name 
                                                END AS getsup
                                            FROM prj_cs_quotation
                                            LEFT JOIN pur_supplier 
                                                ON prj_cs_quotation.supl_name = pur_supplier.id
                                            WHERE prj_cs_quotation.supl_name = '$fetchmX->supl_name'");
                
                $getsupres =  mysqli_fetch_object($get_sup); 
                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"> <?php echo $getsupres->getsup; ?></td>
                           <?php
                              $perSupSum = (($arrSupSum[$i] - min($arrSupSum)) / max($arrSupSum)) * 100;
                              $lebel = "";
                              if ($perSupSum < 3) {
                                 $lebel = 'Competitive';
                              }

                              array_push($data, array("y" => $arrSupSum[$i], "label" => $fetchmX->supl_name, "z" => $arrSupSum[$i] - min($arrSupSum), "w" => number_format($perSupSum, 2), "v" => $lebel));
                              $i++;
                           } ?>
                           <td rowspan="5" colspan="2"></td>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Mail ID</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"> <?php echo $fetchml->supl_mail; ?></td>
                           <?php $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Address</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"> <?php echo $fetchml->supl_address; ?></td>
                           <?php $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Contact No</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"> <?php echo $fetchml->supl_contact; ?></td>
                           <?php $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Quote No</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                                 $l1quo = $fetchml->quote_no;
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"> <?php echo $fetchml->quote_no; ?></td>
                           <?php $i++;
                           } ?>
                        </tr>
                        <tr class="no-border">
                           <th style="
                              width: 500px;
                              ">Mat name</th>
                           <th style="
                              width: 500px;
                              ">Specification</th>
                           <th style="
                              width: 80px;
                              ">Qnty</th>
                           <th style="
                              width: 80px;
                              ">UOM</th>
                           <th>LPP</th>
                           <th>LOW PP</th>
                           <th>HPP</th>
                           <th>BOM</th>
                           <?php $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");
                           //$fetchmX1 = mysqli_fetch_object($new);

                           while ($fetchmX = mysqli_fetch_object($new)) { ?>
                              <th style="width: 300px; border-left: 1px solid #ddd;">Rate</th>
                              <th style="width: 300px;">Amount</th>
                           <?php } ?>
                           <th>Loss against L1 item</th>
                           <th>Loss against LPP</th>
                           <th>Loss against HPP</th>
                           <th>Loss against BOM</th>
                        </tr>
                        <?php $new = mysqli_query($con, "SELECT z.`material_name`, z.id,z.`uom`,y.`qty`,y.`material_id`,y.`spec` FROM `prj_material` z,`prj_rfq` x,`prj_item_req_all` y WHERE x.`unique_id`=y.`unique_id` AND x.`rfq_no`=$reid AND y.`material_id`=z.`id` ");
                        $totl_lpp_item = 0;
                        $totl_spl_item = 0;
                        $totl_hpp_item = 0;
                        $totl_bom_item = 0;
                        while ($fetchml = mysqli_fetch_object($new)) {  ?>
                           <tr class="no-border">
                             

                               <td class="openjobordermodal" data-toggle="modal" data-target="#joborderopenmodal"  data-id="<?php echo 
                               $fetchml->id; ?>" style="color:#0000FF; cursor:pointer; font-size:10px;font-weight: 600;">
                                          <?php echo $fetchml->material_name; ?>
                                    </td>

                              <td><?php echo stripcslashes($fetchml->spec) ?></td>
                              <td><?php echo $fetchml->qty; ?></td>
                              <td><?php echo $fetchml->uom; ?></td>
                              <td class="openhpplppmodal" data-toggle="modal" data-target="#hpplppopenmodal" data-id="<?php echo $fetchml->id; ?>" data-type="type1" style="color:#0000FF; cursor:pointer; font-size:10px; font-weight:600;">
                                 <?php
                                 $m_id = $fetchml->material_id;

                                 $test2 = "SELECT MAX(L.created_on)as yy FROM ( SELECT z.created_on FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT s.`created_on` FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id' ) as L  ORDER BY L.created_on DESC ";

                                 $result2 = mysqli_query($con, $test2);
                               
                                 $lpp_item = 0;

                                 if ($rw = mysqli_num_rows($result2) > 0) {

                                    $fetchp2 = mysqli_fetch_object($result2);

                                    if ($fetchp2->yy != '') {

                                       $rate_ft = mysqli_query($con, "SELECT a.`rate`, z.`supl_name` AS spl_nm FROM prj_cs_approval x, prj_cs_approval_msg y, prj_cs_quotation z,prj_cs_quotation_material a WHERE x.rfq_no=y.rfq_no and y.cs_status='4' and z.`created_on`='$fetchp2->yy' and z.quote_no=y.quote_no and z.unique_id=a.unique_id and a.matid='$m_id' UNION SELECT t.`rate`, s.`supplier` AS spl_nm FROM pur_rate_request s,pur_rate_request_materials t WHERE s.`unique_id`=t.`unique_id` and s.`created_on`='$fetchp2->yy' AND s.`no_of_stgs`=s.`current_no_of_stages` and s.`status`='1' and t.material_id='$m_id'");

                                       if ($rww = mysqli_num_rows($rate_ft) > 0) {



                                          $rt = mysqli_fetch_object($rate_ft);

                                          $lpp_item = $rt->rate * $fetchml->qty;

                                          $rate_values[] = $rt->rate;

                                          echo $rt->rate . '<br />' . $rt->spl_nm;
                                       }
                                    }
                                 } ?>
                              </td>
                              <td class="openhpplppmodal" data-toggle="modal" data-target="#hpplppopenmodal" data-id="<?php echo $fetchml->id; ?>" data-type="type2" style="color:#0000FF; cursor:pointer; font-size:10px; font-weight:600;">

                              <?php
                                $m_id = $fetchml->material_id;
                            
                                $rate_ft = mysqli_query($con, "
                                    SELECT MIN(L.rate) as yy, L.rate, L.spl_nm 
                                    FROM (
                                        SELECT a.rate, z.supl_name AS spl_nm
                                        FROM prj_cs_approval x
                                        JOIN prj_cs_approval_msg y ON x.rfq_no = y.rfq_no
                                        JOIN prj_cs_quotation z ON z.quote_no = y.quote_no
                                        JOIN prj_cs_quotation_material a ON z.unique_id = a.unique_id
                                        WHERE y.cs_status = '4' AND a.matid = '$m_id'
                            
                                        UNION
                            
                                        SELECT t.rate, s.supplier AS spl_nm
                                        FROM pur_rate_request s
                                        JOIN pur_rate_request_materials t ON s.unique_id = t.unique_id
                                        WHERE s.no_of_stgs = s.current_no_of_stages 
                                          AND s.status = '1' 
                                          AND t.material_id = '$m_id'
                                    ) AS L
                                    ORDER BY L.rate DESC
                                ");
                            
                                // Correct the variable name for the result
                                if (mysqli_num_rows($rate_ft) > 0) {
                                    $rts = mysqli_fetch_object($rate_ft);
                            
                                    // Calculate the lpp_items
                                    $lpp_items = $rts->yy * $fetchml->qty;

                                    
                            
                                    // Display the rate and supplier name
                                    echo $rts->yy;
                                } else {
                                    echo "No rate available"; // Show a message if no results
                                }
                              ?>
                            </td>
                              <td class="openhpplppmodal" data-toggle="modal" data-target="#hpplppopenmodal" data-id="<?php echo $fetchml->id; ?>" data-type="type3" style="color:#0000FF; cursor:pointer; font-size:10px; font-weight:600;">

                              <?php
                                $m_id = $fetchml->material_id;
                            
                                $rate_ft = mysqli_query($con, "
                                    SELECT MAX(L.rate) as yy, L.rate, L.spl_nm 
                                    FROM (
                                        SELECT a.rate, z.supl_name AS spl_nm
                                        FROM prj_cs_approval x
                                        JOIN prj_cs_approval_msg y ON x.rfq_no = y.rfq_no
                                        JOIN prj_cs_quotation z ON z.quote_no = y.quote_no
                                        JOIN prj_cs_quotation_material a ON z.unique_id = a.unique_id
                                        WHERE y.cs_status = '4' AND a.matid = '$m_id'
                            
                                        UNION
                            
                                        SELECT t.rate, s.supplier AS spl_nm
                                        FROM pur_rate_request s
                                        JOIN pur_rate_request_materials t ON s.unique_id = t.unique_id
                                        WHERE s.no_of_stgs = s.current_no_of_stages 
                                          AND s.status = '1' 
                                          AND t.material_id = '$m_id'
                                    ) AS L
                                    ORDER BY L.rate DESC
                                ");
                            
                                // Correct the variable name for the result
                                if (mysqli_num_rows($rate_ft) > 0) {
                                    $rts = mysqli_fetch_object($rate_ft);
                            
                                    // Calculate the lpp_items
                                    $lpp_items = $rts->rate * $fetchml->qty;

                                    
                            
                                    // Display the rate and supplier name
                                    echo $rts->rate;
                                } else {
                                    echo "No rate available"; // Show a message if no results
                                }
                              ?>
                            </td>

                              <td>
                                 <?php
                               $sql = mysqli_query($con, "SELECT DISTINCT x.*, x.per_pc FROM prj_material_info x, prj_material z, prj_order a WHERE x.project_id = a.id AND a.project_name = '$prjid' AND x.sub_id = '$sprjct' AND x.material_name='$fetchml->material_id' AND x.material_name = z.id AND x.aprv_status='1' GROUP BY z.id");
                                $row = mysqli_fetch_object($sql);
                                // Check if per_pc is available; if not, show "NA"
                                $per_pc_rate = !empty($row->per_pc) ? $row->per_pc : "NA";
                                // To display the per_pc rate or "NA"
                                echo $per_pc_rate;

                               ?>
                              </td>
                              <?php
                              $new2 = mysqli_query($con, "SELECT x.`rate` FROM `prj_cs_quotation_material` x, `prj_cs_quotation` y WHERE y. `rfq_no` = $reid AND y.`status`='1' AND  x.`unique_id` = y.`unique_id` AND x.`rate` <> 0 AND x.`matid`= " . $fetchml->material_id . " ORDER BY y.`total_sum_all` ASC");

                              $arrRate = array();



                              while ($fetchmX1 = mysqli_fetch_object($new2)) {



                                 $arrRate[] = $fetchmX1->rate;
                              }

                              $new1 = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                              //$fetchmX1 = mysqli_fetch_object($new);

                              $i = 0;

                              $arrSupRate = array();
                              $item_rate =array();

                              while ($fetchmX = mysqli_fetch_object($new1)) { ?>
                                 <?php $bgClor1 = '';
                                 $bgClor2 = '';
                                 $newPa = mysqli_query($con, "SELECT x.* FROM `prj_cs_quotation_material` x WHERE x.`matid`= " . $fetchml->material_id . " AND x.`unique_id` =" . $fetchmX->unique_id);

                                 // $k = 1;

                                 $fetchmPa = mysqli_fetch_object($newPa);

                                 if ($arrSupSum[$i] == MIN($arrSupSum)) {
                                    $bgClor2 = "background: #a7ffeb;";
                                     $rate_values1[] = $fetchmPa->rate;
                                 }

                                 if ($fetchmPa->rate == MIN($arrRate)) {
                                    $bgClor1 = "background:#ffccbc;";
                                    
                                 }

                                 if ($fetchmPa->rate == 0) {
                                    $item_rate = MIN($arrRate);
                                    
                                    $bgClor1 = "background:#fff9c4;";
                                 } else {
                                    $item_rate = $fetchmPa->rate;
                                    ${'item_ratea'.$fetchmX->quote_no}[]=$fetchmPa->rate;
                                     
                                 }

                                 $spl_item = MIN($arrRate) * $fetchml->qty; ?>
                                <td class="openratemodal" 
    data-toggle="modal" 
    data-target="#rateopenmodal"  
    data-id="<?php echo $fetchml->id . '-' . $fetchmX->supl_name; ?>" 
    style="color:#0000FF; cursor:pointer; font-size:10px;font-weight:600; border-left:1px solid #ddd; <?php echo $bgClor2 . $bgClor1; ?>">
<?php echo "<b>RS. </b>" . $item_rate ?></td>
                                <td
    style="<?php echo $bgClor2 . $bgClor1; ?>">
<?php echo "<b>RS. </b>" . number_format($fetchml->qty * $item_rate, 2) ?> <sup><i class="fas fa-comment fa-xl text-primary openmsgmodal"data-toggle="modal" data-target="#msgopenmodal"> <input type="hidden"  value="<?php echo $fetchmX->quote_no; ?> "> </i></sup></td>
                              <?php $arrSupRate[] = $fetchml->qty * $item_rate;
                                 $i++;
                              } ?>
                              <td style="background:#ccff90;">
                                 <?php
                                 $keySup = array_keys($arrSupSum, min($arrSupSum));

                                 $spl_item2 = $arrSupRate[$keySup[0]];

                                 echo "<b>RS. </b>" . number_format($spl_item2 - $spl_item, 2);

                                 $totl_spl_item = $totl_spl_item + ($spl_item2 - $spl_item);

                                 ?>
                              </td>
                              <td style="background: #cfd8dc;">
                                 <?php
                                 if ($lpp_item != 0) {

                                    $totl_lpp_item = $totl_lpp_item + ($lpp_item - $spl_item2);

                                    echo "<b>RS. </b>" . number_format($lpp_item - $spl_item2, 2);
                                 }

                                 ?>
                              </td>
                              <td style="background: #a7ffeb;">
                                  <?php
                                 if ($lpp_items != 0) {

                                    $totl_hpp_item = $totl_hpp_item + ($lpp_items - $spl_item2);

                                    echo "<b>RS. </b>" . number_format($lpp_items - $spl_item2, 2);
                                 }

                                 ?>
                              </td>
                              <td style="background: #81c784;">
                                  <?php
                                 if ($per_pc_rate != 0) {

                                    $totl_bom_item = $totl_bom_item + ($per_pc_rate - $spl_item2);

                                    echo "<b>RS. </b>" . number_format($per_pc_rate - $spl_item2, 2);
                                 }else{
                                    echo"NA";
                                 }

                                 ?>
                              </td>
                           </tr>
                        <?php } ?>
                        <tr>
                           <td colspan="8"><b>Transporter Details</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"> Transport Amount : Rs. <?php echo "<b>" . $fetchml->transport_amount . "</b>"; ?><br>
                                 Transport GST : Rs. <?php echo "<b>" . $fetchml->transport_gst_amount . "</b>"; ?><br>
                                 Transport Total : Rs. <?php echo "<b>" . $fetchml->transport_total . "</b>"; ?><br>
                              </td>
                           <?php $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Inspection Details</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"> Inspection Amount : Rs. <?php echo "<b>" . $fetchml->inspection_amount . "</b>"; ?><br>
                                 Inspection GST : Rs. <?php echo "<b>" . $fetchml->inspection_gst_amount . "</b>"; ?><br>
                                 Inspection Total : Rs. <?php echo "<b>" . $fetchml->inspection_total . "</b>"; ?><br>
                              </td>
                           <?php $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Total Amount</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"> Sum Amount : Rs. <?php echo "<b>" . $fetchml->total_sum_amount . "</b>"; ?><br>
                                 Total GST : Rs. <?php echo "<b>" . $fetchml->total_sum_gst . "</b>"; ?><br>
                                 Total Amount : Rs. <?php echo "<b>" . $fetchml->total_sum_all . "</b>"; ?><br>
                              </td>
                           <?php $i++;
                           } ?>
                           <td style="background:#ccff90;">
                              <?php
                              echo "RS. <b>" . number_format($totl_spl_item, 2) . "</b>";

                              ?>
                           </td>
                           <td style="background: #cfd8dc;">
                              <?php
                              echo "RS. <b>" . number_format($totl_lpp_item, 2) . "</b>";


                              ?>
                           </td>
                            <td style="background: #a7ffeb;">
                              <?php
                              echo "RS. <b>" . number_format($totl_hpp_item, 2) . "</b>";


                              ?>
                           </td>
                            <td style="background: #81c784;">
                              <?php
                              echo "RS. <b>" . number_format($totl_bom_item, 2) . "</b>";


                              ?>
                           </td>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Warranty</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"><?php echo $fetchml->warranty; ?> <br></td>
                           <?php $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Delivery Schedule</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"><?php echo $fetchml->delivery_schedule; ?><br></td>
                           <?php $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Pay Terms</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>">
                                 <!-- <?php //echo $fetchml->unique_id; 
                                       ?>
                                 -->
                                 <?php $nw_qry = mysqli_query($con, "SELECT * FROM `prj_cs_quotation_payterm` WHERE `unique_id`=" . $fetchml->unique_id);
                                 while ($nw_ft = mysqli_fetch_object($nw_qry)) { ?>
                                 <?php echo $nw_ft->pay_terms;
                                 } ?>
                              </td>
                           <?php $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Other Conditions</b></td>
                           <?php
                           $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");

                           $i = 0;

                           while ($fetchml = mysqli_fetch_object($new)) {

                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              } ?>
                              <td colspan="2" style="<?php echo $bgClor2; ?>"><?php echo $fetchml->other_terms; ?><br></td>
                           <?php $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Attachment</b></td>
                           <?php $doc_load = mysqli_query($con, "SELECT `quote_attach` FROM `prj_cs_quotation` WHERE `rfq_no` = '$reid'  AND status='1' ORDER BY `total_sum_all` ASC");
                           $i = 0;

                           while ($doc_ft = mysqli_fetch_object($doc_load)) {
                              $bgClor2 = '';

                              if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                 $bgClor2 = "background: #a7ffeb";
                              }
                              if ($doc_ft->quote_attach != '') { ?>
                                 <td colspan="2" style="<?php echo $bgClor2; ?>"> <a href="uploads/quote_document/<?php echo $doc_ft->quote_attach; ?>" target="blanck" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;"><img src="images/pdf.png" width="20" height="20"></a>
                                 </td>
                           <?php }
                              $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>IP Address</b></td>
                           <?php $doc_load = mysqli_query($con, "SELECT `ipaddress` FROM `prj_cs_quotation` WHERE `rfq_no` = '$reid'  AND status='1' ORDER BY `total_sum_all` ASC");
                           $i = 0;

                           while ($doc_ft = mysqli_fetch_object($doc_load)) {
                              $bgClor2 = '';
                              if ($doc_ft->ipaddress != '') {


                                 $location = getLatLongFromIP($doc_ft->ipaddress);

                                 if ($arrSupSum[$i] == MIN($arrSupSum) && COUNT($arrSupSum) > 1) {
                                    $bgClor2 = "background: #a7ffeb";
                                 } ?>
                                 <td colspan="2" style="<?php echo $bgClor2; ?>"><?php echo $doc_ft->ipaddress; ?><br><?php echo "Latitude:" . $location['latitude'] . " <br /> Longitude:" . $location['longitude'] . "<br /> Place:" . $location['city'] . ", " . $location['state'] . ", " . $location['country'] . ", " . $location['pin'] . "<br /> Service Provider:" . $location['org']; ?></td>
                           <?php }
                              $i++;
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Operations</b></td>
                           <?php $new = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ORDER BY `total_sum_all` ASC");
                           
                           
                           while ($fetchml = mysqli_fetch_object($new)) {



                              $nw_ft = mysqli_query($con, "SELECT * FROM `prj_cs_approval` WHERE `rfq_no` =" . $fetchml->rfq_no);



                              $nww_ftch = mysqli_fetch_object($nw_ft);



                              $cnt_nw = mysqli_num_rows($nw_ft);

                           ?>
                         
                              <?php if ($cnt_nw <= 0) { ?>
                              <?php
                               $get_value = array();
                                      foreach ($rate_values as $index => $rate) {
                                              if ($rate < ${'item_ratea'.$fetchml->quote_no}[$index]) { 
                                                 
                                                  
                                                  $get_value[] = '1';
                                              
                                              }
                                              
                                      } 
                                       foreach ($rate_values1 as $index => $rate) {
                                              if ($rate < ${'item_ratea'.$fetchml->quote_no}[$index]) { 
                                                 
                                                  
                                                  $get_value[] = '1';
                                              
                                              }
                                              
                                      }
                                      if(!empty($get_value)) {
                                              ?>

                                        
                                        
                                 <td colspan="2"> <a href="rfq_quote_mnl.php?id=<?php echo $fetchml->id; ?>" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" class="btn btn-danger btn-xs">Edit</a>
                                 
                                  
                             <input type="checkbox" 
                                   class="form-check-input ckbox opencompmodal" 
                                   name="quote_no" 
                                   id="quote_no" 
                                   value="<?php echo $fetchml->quote_no; ?>" 
                                   data-id="<?php echo $fetchml->quote_no; ?>" 
                                   style="color:#0000FF; cursor:pointer; font-size:10px; font-weight:600;">
                                   
                                    <a href="rfq_quote_mnl_user_counter.php?id=<?php echo $fetchml->id; ?>" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" class="btn btn-info btn-xs">Counter Offer</a>

                                 <?php }  else { ?>
                                 
                                
                                      
                                      <td colspan="2"> <a href="rfq_quote_mnl.php?id=<?php echo $fetchml->id; ?>" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" class="btn btn-danger btn-xs">Edit</a>
                                    <input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no" value="<?php echo $fetchml->quote_no; ?>" >
                                    <a href="rfq_quote_mnl_user_counter.php?id=<?php echo $fetchml->id; ?>" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" class="btn btn-info btn-xs">Counter Offer</a>

                                 </td>
                                     
                                 <?php } ?>
                              
                              
                                
                                 <script> 
                                  $( document ).ready(function() {
                                 $("#vw1").hide();
                                 $("#approve-pills").removeClass("active in");
                                    $("input:checkbox").on('click', function() {

                                       // in the handler, 'this' refers to the box clicked on

                                       var $box = $(this);

                                       if ($box.is(":checked")) {

                                          // the name of the box is retrieved using the .attr() method

                                          // as it is assumed and expected to be immutable

                                          var group = "input:checkbox[name='" + $box.attr("name") + "']";

                                          // the checked state of the group/box on the other hand will change

                                          // and the current value is retrieved using .prop() method

                                          $(group).prop("checked", false);

                                          $box.prop("checked", true);

                                          $("#vw").show();

                                         // $("#approvel-pills").addClass("active in");
                                           

                                         // $("#vw1").hide();

                                       } else {

                                          $box.prop("checked", false);

                                          $("#vw").hide();

                                          // $("#approvel-pills").removeClass("active in");

                                         // $("#vw1").hide();

                                       }
                                    });
                                    });
                                 </script>
                                 
                            
                                 
                              <?php }  else if (($cnt_nw >= 0) && $nww_ftch->canceled_flag != '1' && $nww_ftch->rechecked_flag == '1' && $nww_ftch->apprval_flag == 0) { 
                                  
                                
                                  $get_value = array();
                                      foreach ($rate_values as $index => $rate) {
                                              if ($rate < ${'item_ratea'.$fetchml->quote_no}[$index]) { 
                                                 
                                                  
                                                  $get_value[] = '1';
                                              
                                              }
                                              
                                      } 
                                       foreach ($rate_values1 as $index => $rate) {
                                              if ($rate < ${'item_ratea'.$fetchml->quote_no}[$index]) { 
                                                 
                                                  
                                                  $get_value[] = '1';
                                              
                                              }
                                              
                                      }
                                      if(!empty($get_value)) {
                                              ?>

                                        
                                        
                                 <td colspan="2"> <a href="rfq_quote_mnl.php?id=<?php echo $fetchml->id; ?>" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" class="btn btn-danger btn-xs">Edit</a>
                                 
                                  
                             <input type="checkbox" 
                                   class="form-check-input ckbox opencompmodal" 
                                   name="quote_no" 
                                   id="quote_no" 
                                   value="<?php echo $fetchml->quote_no; ?>" 
                                   data-id="<?php echo $fetchml->quote_no; ?>" 
                                   style="color:#0000FF; cursor:pointer; font-size:10px; font-weight:600;">
                                   
                                    

                                 <?php }  else { ?>
                                 
                                
                                      
                                      <td colspan="2"> <a href="rfq_quote_mnl.php?id=<?php echo $fetchml->id; ?>" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" class="btn btn-danger btn-xs">Edit</a>
                                    <input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no" value="<?php echo $fetchml->quote_no; ?>">
                                     
                                 <?php } ?>
                                 </td>
                                 <script>
                                    $("input:checkbox").on('click', function() {

                                       // in the handler, 'this' refers to the box clicked on

                                       var $box = $(this);

                                       if ($box.is(":checked")) {

                                          // the name of the box is retrieved using the .attr() method

                                          // as it is assumed and expected to be immutable

                                          var group = "input:checkbox[name='" + $box.attr("name") + "']";

                                          // the checked state of the group/box on the other hand will change

                                          // and the current value is retrieved using .prop() method

                                          $(group).prop("checked", false);

                                          $box.prop("checked", true);

                                          var apprvQuote = $box.val();

                                          $("#cs_quote_no").val(apprvQuote);

                                          $("#vw").show();

                                         // $("#approvel-pills").addClass("active in");

                                          $(" #vw1").hide();

                                       } else {

                                          $box.prop("checked", false);

                                          $("#vw").hide();

                                         // $("#approvel-pills").removeClass("active in");

                                          //$(" #vw1").show();

                                       }

                                    });
                                 </script>
                              <?php } /*else if (($cnt_nw >= 0) && $nww_ftch->canceled_flag != '1' && $nww_ftch->apprval_flag == 0) { ?>
                                 <td colspan="2"> <a href="rfq_quote_mnl.php?id=<?php echo $fetchml->id; ?>" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;" class="btn btn-danger btn-xs">Edit</a>
                                 </td>
                              <?php }*/ else { ?>
                                 <td colspan="2">
                                    <?php if ($nww_ftch->canceled_flag != 1  && ($nww_ftch->status == 0 || $nww_ftch->status == 2)) { ?>
                                       <?php $url = "purchase/panel/comparison_statement_rqst.php";
                                       $menuid = getMenuById($con, $url);

                                       $sessionid = $_SESSION['ERP_SESS_ID'];

                                       $reid = $_GET['rfq_no'];


                                       $newpp = mysqli_query($con, "SELECT * FROM `prj_cs_approval` WHERE `rfq_no`=" . $reid);



                                       $fets = mysqli_fetch_object($newpp);

                                       $maintable = "prj_cs_approval_msg";


                                       $stage_no = $fets->apprval_flag;

                                       $status = $fets->status;

                                       $approver = checkbutton($con, $menuid, $stage_no, $status, '', '', '', '', $maintable, 'rfq_no', $reid, 'prsn_id', 'act_status', $fets->raised_by_id);

                                       $approvers_array = explode(",", $approver);





                                       if (in_array($sessionid, $approvers_array)) { ?>
                                          <input type="checkbox" class="form-check-input ckbox" name="quote_no" id="quote_no" value="<?php echo $fetchml->quote_no; ?>">
                                          <script>
                                             $("input:checkbox").on('click', function() {

                                                // in the handler, 'this' refers to the box clicked on

                                                var $box = $(this);

                                                if ($box.is(":checked")) {

                                                   // the name of the box is retrieved using the .attr() method

                                                   // as it is assumed and expected to be immutable

                                                   var group = "input:checkbox[name='" + $box.attr("name") + "']";

                                                   // the checked state of the group/box on the other hand will change

                                                   // and the current value is retrieved using .prop() method

                                                   $(group).prop("checked", false);

                                                   $box.prop("checked", true);tab-pane



                                                   var apprvQuote = $box.val();
                                                   $("#cs_quote_no").val(apprvQuote);

                                                   $("#vw").show();

                                                   //$('.tab-pane').removeClass("active in");

                                                   //$('#recheck-pills').removeClass("active in");

                                                   //$("#approvel-pills").addClass("active in");

                                                   //$(" #vw1").hide();

                                                } else {

                                                   $box.prop("checked", false);

                                                   $("#vw").hide();

                                                   //$('#recheck-pills').addClass("active in");

                                                   //$("#approvel-pills").removeClass("active in");

                                                   //$(" #vw1").show();

                                                }

                                             });
                                          </script>
                                       <?php } else { ?>
                                          <b>In Progress.</b>
                                       <?php }
                                    } else if ($nww_ftch->canceled_flag == 1) { ?>
                                       <b>CS Canceled.</b>
                                    <?php } else if ($nww_ftch->status == 1) { ?>
                                       <b>CS Approved.</b>
                                    <?php } ?>
                                 </td>
                           <?php }
                           } ?>
                        </tr>
                        <tr>
                           <td colspan="8"><b>Download</b></td>
                           <?php $d_load = mysqli_query($con, "SELECT * FROM `prj_cs_quotation_original` WHERE `prj_id` = $prjid AND `rfq_no` = $reid AND status='1' ");
                           while ($dld_ft = mysqli_fetch_object($d_load)) { ?>
                              <td colspan="2"> <a href="dnload_cs_orgnl_quote.php?id=<?php echo $dld_ft->id; ?>" target="blanck" style="margin-top: 20px;margin-bottom: 20px;margin-right: 12px;"><img src="images/pdf.png" width="20" height="20"></a>
                              </td>
                           <?php } ?>
                        </tr>
                       
                           <tr>
                              <td colspan="8"><b>Quote Chat Attachment</b></td>
                              <?php $d_load = mysqli_query($con, "SELECT * FROM `prj_cs_quotation` WHERE `rfq_no` = '$reid'  AND status='1'  ORDER BY `total_sum_all` ASC");
                              while ($dld_ft = mysqli_fetch_object($d_load)) {
                                 $quoteId = $dld_ft->quote_no;
                              ?>
                                 <td colspan="2">
                                    <?php $sql2 = "SELECT * FROM `prj_cs_approval_chat` WHERE `rfq_no`='" . $reid . "' AND `quote_no`= '$quoteId'";
                                    $res2 = mysqli_query($con, $sql2);

                                    $tcnt = mysqli_num_rows($res2);

                                    while ($row2 = mysqli_fetch_object($res2)) {

                                       if ($row2->chat_attach != '') {

                                    ?>
                                          <a href="uploads/quote_chat_document/<?php echo $row2->chat_attach; ?>" target="_blank">
                                             <?php echo $row2->chat_attach; ?></a><br>
                                    <?php }
                                    } ?>
                                    <?php $nw_ft = mysqli_query($con, "SELECT * FROM `prj_cs_approval` WHERE `rfq_no` =" . $reid);
                                    $nww_ftch = mysqli_fetch_object($nw_ft);
                                    

                                    if (($nww_ftch->canceled_flag != '1' && $nww_ftch->rechecked_flag == 1) || mysqli_num_rows($nw_ft) == 0 ) { ?>
                                       <div class=" aptbl">
                                          <div class="form-group">
                                             <input type="file" name="quote_chat_attach_<?php echo $quoteId; ?>[]" class="form-control" <?php if ($tcnt == 0) {  echo "required"; } ?> multiple/>
                                          </div>
                                       </div>
                                    <?php } ?>
                                 </td>
                              <?php } ?>
                           </tr>
                        
                     </tbody>
                  </table>
               </div>
               <?php $nw_ft = mysqli_query($con, "SELECT * FROM `prj_cs_approval` WHERE `rfq_no` =" . $reid);
                                    $nww_ftch = mysqli_fetch_object($nw_ft);
                  if (($nww_ftch->canceled_flag != '1' && $nww_ftch->rechecked_flag == 1) || mysqli_num_rows($nw_ft) == 0 ) {
                     $disable = '';
                  } else{
                     $disable = 'disabled';
                  }
                                    ?>
               <div class="col-lg-12">
                  <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="location">Purchase Meet No.</label>
                           <input type="text" name="pur_meet_no" id="pur_meet_no" placeholder="Purchase Meet No." autocomplete="off" required class="form-control" value="<?php if (isset($nww_ftch->pur_meet_no)) {
                              echo $nww_ftch->pur_meet_no;
                              } ?>" <?php echo $disable;?>>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="location">Purchase Meet Serial No.</label>
                           <input type="text" name="pur_meet_sl_no" id="pur_meet_sl_no" placeholder="Purchase Meet Serial No." autocomplete="off" required class="form-control" value="<?php if (isset($nww_ftch->pur_meet_sl_no)) {
                              echo $nww_ftch->pur_meet_sl_no;
                              } ?>" <?php echo $disable;?>>
                        </div>
                     </div>
                     <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <div class="form-group">
                           <label for="pur_meet_dt">Purchase Meet Date</label>
                           <div class="input-group date" id="id_0">
                              <input type="text" class="form-control" name="pur_meet_dt" id="pur_meet_dt" value="<?php if (isset($nww_ftch->pur_meet_dt)) {
                              echo $nww_ftch->pur_meet_dt;
                              }  ?>" placeholder="Purchase Meet Date" required <?php echo $disable;?>>
                              <span class="input-group-addon">
                              <span class="glyphicon glyphicon-calendar"></span>
                              </span>
                           </div>                           
                        </div>
                     </div>
                                       
               </div>

               <?php 
                   $url = "purchase/panel/comparison_statement_rqst.php";
               $menuid = getMenuById($con, $url);

               $sessionid = $_SESSION['ERP_SESS_ID'];

               $reid = $_GET['rfq_no'];


               $newpp = mysqli_query($con, "SELECT * FROM `prj_cs_approval` WHERE `rfq_no`=" . $reid);



               $fets = mysqli_fetch_object($newpp);

               $maintable = "prj_cs_approval_msg";


               $stage_no = $fets->apprval_flag;

               $status = $fets->status;

               $approver = checkbutton($con, $menuid, $stage_no, $status, '', '', '', '', $maintable, 'rfq_no', $reid, 'prsn_id', 'act_status', $fets->raised_by_id);

               $approvers_array = explode(",", $approver);


               $newpp1 = mysqli_query($con, "SELECT x.`quote_no`, z.`prj_id`, z.`created_on` as rfq_dt FROM `prj_rfq` z, `prj_cs_quotation` x  WHERE z.`rfq_no`='$reid' AND x.`rfq_no` = z.`rfq_no`");

               $fets1 = mysqli_fetch_object($newpp1);
               if ($fets->canceled_flag != 1  && ($fets->status == 0 || $fets->status != 1)) {
               ?>
           
                  <div class="panel panel-default" style="clear:both;">
                     <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                           <div class="nav nav-pills">
                               <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false">Approve</a>
                              <span id="vw1"><?php if (in_array($sessionid, $approvers_array)) {
                                                if ($fets->rechecked_flag != '1') { ?>
                                       <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false">Recheck</a>
                                       <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false">Reject</a>
                                       <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false">Hold</a>
                                 <?php }
                                             } ?> </span>
                           </div>
                        </div>
                     </div>
                     <!-- /.panel-heading -->
                     <div class="panel-body p-1">                        
                        <div class="tab-content p-0">
                           <div class="tab-pane fade active in" id="approvel-pills">
                              <div class="row">
                                 
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">                                    
                                    <div class="form-group">
                                       <label for="cancel_rf">
                                          <h5 class="fw-bolder m-0">Approver Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="dtls_msg" id="dtls_msg" style="resize: none;" required="" placeholder="Mention briefly why you want to Approve it" rows="3"></textarea>
                                    </div>                                 
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                    <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $reid; ?>">
                                    <input type="hidden" name="rfq_date" id="rfq_date" value="<?php echo $fets1->rfq_dt; ?>">
                                    <input type="hidden" name="prjct_id" id="prjct_id" value="<?php echo $fets1->prj_id; ?>">
                                    <input type="hidden" name="cs_quote_no" id="cs_quote_no" value="<?php echo $fets1->quote_no; ?>" />
                                    <input name="cssbmt" id="cssbmt" type="submit" value="Submit" class="btn btn-success mr-2 mt-4">
                                 </div>
                                 </form>
                              </div>
                           </div>
                           <?php if (in_array($sessionid, $approvers_array)) {
                              if ($fets->rechecked_flag != '1') { ?>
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
                                          <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $reid; ?>">
                                          <input type="hidden" name="rfq_date" id="rfq_date" value="<?php echo $fets1->rfq_dt; ?>">
                                          <input type="hidden" name="prjct_id" id="prjct_id" value="<?php echo $fets1->prj_id; ?>">
                                          <input type="hidden" name="quote_no" id="quote_no" value="<?php echo $fets1->quote_no; ?>" />
                                          <input type="submit" name="rechkcs" id="rechkcs" onClick="return confirm('Are You Sure To Recheck?');" value="Submit" class="btn btn-success mr-2 mt-4">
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
                                          <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $reid; ?>">
                                          <input type="hidden" name="rfq_date" id="rfq_date" value="<?php echo $fets1->rfq_dt; ?>">
                                          <input type="hidden" name="prjct_id" id="prjct_id" value="<?php echo $fets1->prj_id; ?>">
                                          <input type="hidden" name="quote_no" id="quote_no" value="<?php echo $fets1->quote_no; ?>" />
                                          <input type="submit" name="cnclcs" id="cnclcs" onClick="return confirm('Are You Sure To Cancel?');" value="Submit" class="btn btn-success mr-2 mt-4">
                                       </div>
                                    </form>
                                    </div>
                                 </div>
                                 <div class="tab-pane fade" id="hold-pills">                                 
                                    <div class="row">  
                                    <form method="post">                                     
                                       <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                           <div class="form-group">
                                             <label for="cancel_rf"><h5 class="fw-bolder m-0">Hold Reason</h5></label>
                                             <textarea class="form-control" name="dtls_msg" id="dtls_msg" rows="3" style="resize: none;" required="" placeholder="Mention briefly why you want to Hold it"></textarea>
                                          </div>
                                       </div>
                                       <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                          <input type="hidden" name="rfq_no" id="rfq_no" value="<?php echo $reid; ?>">
                                          <input type="hidden" name="rfq_date" id="rfq_date" value="<?php echo $fets1->rfq_dt; ?>">
                                          <input type="hidden" name="prjct_id" id="prjct_id" value="<?php echo $fets1->prj_id; ?>">
                                          <input type="hidden" name="quote_no" id="quote_no"  value="<?php echo $fets1->quote_no; ?>" />
                                          <input type="submit" name="fhold" id="fhold" onClick="return confirm('Are  You Sure To Hold?');" value="Submit" class="btn btn-success mr-2 mt-4">
                                       </div>
                                    </form>
                                    </div>
                              </div>
                           <?php }
                           } ?>
                        
                        </div>
                        </form>
                     </div>
                     <!-- /.panel-body -->
                  </div>
                 <?php }?>
               

                
            
         <div style="overflow-y: auto;overflow-x: hidden;max-height: 375px;overscroll-behavior: contain; clear:both;">
            <div id="chartContainer" style="height: 375px;"></div>
         </div>
         </div><!-- col-lg-12  -->

         
           <!-- table Design -->
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
            <div class="panel panel-default">
               <div class="panel-heading bg-dark">
                  <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
               </div>
               <!-- /.panel-heading -->
               <div class="panel-body">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                     <div class="table-responsive">
                        <table class="table table-striped table-bordered table-hover">
                           <thead>
                              <tr class="bg-success">
                                 <th>Sl.NO</th>
                                 <th>Status</th>
                                 <th>By</th>
                                 <th>Date</th>
                                 <th>Supplier</th>
                                 <th>Message</th>
                                 
                                 <th>IP Address</th>
                              </tr>
                           </thead>
                           <tbody>
                              <?php
                              $sql_fetchm = mysqli_query($con, "SELECT x.*,y.`fullname`, z.`supl_name` FROM `prj_cs_approval_msg` x,`mstr_emp` y, `prj_cs_quotation` z  WHERE x.`prsn_id`=y.`id` AND z.`quote_no` = x.`quote_no` AND x.`rfq_no`='$reid' ORDER BY x.`id` ");

                              $j = 1;

                              while ($show = mysqli_fetch_object($sql_fetchm)) {

                              ?>
                                 <tr>
                                    <td><?php echo $j; ?></td>
                                    <?php
                                    if ($show->act_status == '10' || $show->act_status == '0') {



                                       echo '<td class="fw-bolder text-warning">INITIATED</td>';
                                    }  else if ($show->cs_status == '5') {

                                       echo '<td class="fw-bolder text-secondary">RECHECKED</td>';
                                    } else if ($show->cs_status == '6') {

                                       echo '<td class="fw-bolder text-default">HOLD</td>';
                                    } else if ($show->cs_status == '7') {

                                       echo '<td class="fw-bolder text-danger">CANCELLED</td>';
                                    } else if($show->remark==''){ 
                                          if ($show->cs_status == '2') {
                                          echo '<td class="fw-bolder text-info">CHECKED</td>';
                                       } else if ($show->cs_status == '3') {

                                          echo '<td class="fw-bolder text-primary">PASSED</td>';
                                       }
                                       else{
                                          echo '<td class="fw-bolder text-success">Final Approved</td>';
                                       } 
                                    } else {

                                       echo '<td class="fw-bolder text-success">'.$show->remark.'</td>';
                                    } ?>
                                    </td>
                                    <td><?php echo $show->fullname; ?></td>
                                    <td><?php echo date('d/m/Y h:i A', strtotime($show->created_on)); ?></td>
                                    <td><?php if ($show->cs_status == '5' || $show->cs_status == '6' || $show->cs_status == '7') {}
                                           else{  echo $show->supl_name;
                                          } ?></td>
                                    <td><?php echo $show->dtls_msg; ?></td>
                                    
                                    <td><?php echo $show->ip_address; ?></td>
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
        <div class="clearfix"></div>
      </div><!-- row  -->
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>
<!-- /#wrapper -->
<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>
 <div class="modal fade" id="joborderopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true" >&times;</button>
                  <h4 class="modal-title">Material Details</h4>
               </div>
               <div class="modal-body jobodermodal">
                  <div class="loader">
                     Your request is processing.....please wait
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>
      <div class="modal fade" id="hpplppopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title">Material Details</h4>
               </div>
               <div class="modal-body hpplppmodal">
                  <div class="loader">
                     Your request is processing.....please wait
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>
      <div class="modal fade" id="rateopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title">Negotiation History</h4>
               </div>
               <div class="modal-body ratemodal">
                  <div class="loader">
                     Your request is processing.....please wait
                  </div>
               </div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>
      
 <div id="custom-overlay"></div>
        <div class="modal fade" id="compopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true" onclick="uncheckCheckbox()">&times;</button>
                  <h4 class="modal-title">Material Details</h4>
               </div>
               <div class="modal-body compmodal">
                  <div class="loader">
                     Your request is processing.....please wait
                  </div>
               </div>
               <div class="modal-footer">
                  <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>
<div class="modal fade" id="msgopenmodal" tabindex="-1" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                  <h4 class="modal-title">Remarks Details</h4>
               </div>
               <div class="modal-body msgpmodal">
                  <div class="loader">
                     Your request is processing.....please wait
                  </div>
               </div>
               <div class="modal-footer">
                  <!--<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>-->
               </div>
            </div>
            <!-- /.modal-content -->
         </div>
         <!-- /.modal-dialog -->
      </div>

 <script>

            
            $('.openjobordermodal').on('click',function() {
               var mid = $(this).data("id");

            //alert(mid);
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_material_details.php",
                     data: { mid : mid },
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#joborderopenmodal").find(".jobodermodal").empty();
                       $("#joborderopenmodal").find(".jobodermodal").append(html);
                    },
                 });
            });
            $('.openhpplppmodal').on('click',function() {
               var mid = $(this).data("id");
               var type = $(this).data('type');
            //alert(mid);
             if(type === 'type1') {
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_lpphpp_mat_dtls.php",
                     data: { mid : mid ,type:type},
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#hpplppopenmodal").find(".hpplppmodal").empty();
                       $("#hpplppopenmodal").find(".hpplppmodal").append(html);
                    },
                 });
             }if(type === 'type2') {
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_lpphpp_mat_dtls.php",
                     data: { mid : mid,type:type },
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#hpplppopenmodal").find(".hpplppmodal").empty();
                       $("#hpplppopenmodal").find(".hpplppmodal").append(html);
                    },
                 });
             }if(type === 'type3') {
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_lpphpp_mat_dtls.php",
                     data: { mid : mid,type:type },
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#hpplppopenmodal").find(".hpplppmodal").empty();
                       $("#hpplppopenmodal").find(".hpplppmodal").append(html);
                    },
                 });
             }
            });
            $('.openratemodal').on('click', function() {
                var midData = $(this).data("id").toString().split('-'); 
                var mid = midData[0];   
                var suplName = midData[1]; 
                $.ajax({
                    type: 'POST',
                    url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_rate_dtls.php",
                    data: { mid: mid, supl_name: suplName }, 
                    cache: false,
                    beforeSend: function() {
                        $('.loader').show(); 
                    },
                    success: function(html) {
                        $("#rateopenmodal").find(".ratemodal").empty();
                        $("#rateopenmodal").find(".ratemodal").append(html);
                    },
                    complete: function() {
                        $('.loader').hide();
                    }
                });
            });
                                
                             
$('.opencompmodal').on('change', function () {
    if ($(this).is(':checked')) { // Check if the checkbox is checked
        var mid = $(this).data("id");
    var l1quo = <?php echo json_encode($l1quo); ?>; // Use json_encode for safe JS usage
    
        // Perform AJAX request (if applicable)
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_comp.php",
            data: { mid: mid, l1quo: l1quo }, 
            cache: false,
            beforeSend: function () {
                $('.loader').show();
            },
            success: function (html) {
                $("#compopenmodal .compmodal").empty();
                $("#compopenmodal .compmodal").append(html);
            },
            complete: function () {
                $('.loader').hide();
            }
        });

        // Show the modal
        $('#compopenmodal').modal({
            backdrop: 'static', // Prevents closing by clicking outside
            keyboard: false     // Prevents closing with 'Esc' key
        });
    }
});


     $('.openmsgmodal').on('click',function() {
               var mid = $(this).find('input[type="hidden"]').val();
              
               //alert(mid);
                $.ajax({
                     type: 'POST',
                     url: "<?php echo SITE_URL; ?>/basic/purchase/panel/get_msg.php",
                     data: { mid : mid },
                     cache: false,
                     beforeSend: function() {
                        $('.loader').show(); // Assuming that you have some loader defined
                     },
                     success: function(html){
                       $("#msgopenmodal").find(".msgpmodal").empty();
                       $("#msgopenmodal").find(".msgpmodal").append(html);
                    },
                 });
            });

        </script>
<script type="text/javascript">
   $( document ).ready(function() {

      var axisMaximum = <?php echo max($arrSupSum); ?>;

      var axisMinimum = <?php echo min($arrSupSum); ?>;

      function convertToPercentage(e) {
         var axisMaximum = chart.axisY[0].get("maximum");

         return CanvasJS.formatNumber((e.value / axisMaximum) * 100, "##") + "%"
      }


      var chart = new CanvasJS.Chart("chartContainer", {

         animationEnabled: true,

         title: {

            text: ""

         },

         axisY: {

            title: "Amount (in %)",

            //includeZero: false,                                    

            //interval: convertToPercentage1(),
            gridThickness: 0,

            stripLines: [{
                  value: axisMinimum + (axisMaximum / 100),
                  label: "1%",
                  labelPlacement: "outside",

               },
               {
                  value: axisMinimum + (axisMaximum / 100) * 2,
                  label: "2%",
                  labelPlacement: "outside",

               },
               {
                  value: axisMinimum + (axisMaximum / 100) * 3,
                  label: "3%",
                  labelPlacement: "outside",

               },
               {
                  value: axisMinimum + (axisMaximum / 100) * 5,
                  label: "5%",
                  labelPlacement: "outside",

               },
               {
                  value: axisMinimum + (axisMaximum / 100) * 7,
                  label: "7%",
                  labelPlacement: "outside",

               },
               {
                  value: axisMinimum + (axisMaximum / 100) * 9,
                  label: "9%",
                  labelPlacement: "outside",

               },
               {
                  value: axisMinimum + (axisMaximum / 100) * 14,
                  label: "14%",
                  labelPlacement: "outside",

               },
               {
                  value: axisMinimum + (axisMaximum / 100) * 19,
                  label: "19%",
                  labelPlacement: "outside",

               },
               {
                  value: axisMinimum + (axisMaximum / 100) * 24,
                  label: "24%",
                  labelPlacement: "outside",

               }

            ],

            labelFormatter: function() {
               return " ";
            }

            //labelFormatter: convertToPercentage, 

         },

         toolTip: {
            content: "Amount: {y}<br/> Difference: Rs {z}<br/> Percentage: {w}%",
         },

         data: [{

            type: "line",

            yValueFormatString: "Rs #",

            indexLabel: "{v}",

            indexLabelPlacement: "inside",

            indexLabelFontWeight: "bolder",

            indexLabelFontColor: "black",

            dataPoints: <?php echo json_encode($data, JSON_NUMERIC_CHECK); ?>

         }]
      });

      chart.render();

   });
</script>
<script type="text/javascript">

  $("#cssbmt").click(function(){
    var checked = $(".ckbox:checked").length > 0;
    if (!checked){
        alert("Please choose at least one supplier");
        return false;
        
    }
   
});
 function uncheckCheckbox() {
    // Use querySelector or querySelectorAll to find elements by class or attribute
     // Select all checkboxes with the specific class (or other attribute you want to target)
    var checkboxes = document.querySelectorAll('.form-check-input.ckbox.opencompmodal');

    // Loop through the NodeList and uncheck each checkbox
    checkboxes.forEach(function(checkbox) {
      checkbox.checked = false;
    });
  }

</script>