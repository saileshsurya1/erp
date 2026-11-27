<?php
require_once('../../auth.php');
require_once('../../config.php');
include_once('../../approvalmatrixfunction.php');
require_once('../../new_header.php');
include_once('operatorajax.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
// if(isset($_GET['id']) && $_GET['id']!=""){
//     $rowid = base64_decode($_GET['id']); 
// }

if (isset($_GET['opid']) && $_GET['opid'] != "") {
   $optrid = base64_decode($_GET['opid']);
}
$con_datefomat = getdateformat($con); // D-M-Y
$pgnm = $_GET['pgnm'];
$ex_id = $_GET['ex'];
$query1 = "SELECT * FROM `prj_optr_master` WHERE status='1' AND operatorid='$optrid'";
$results1 = mysqli_query($con, $query1);
$num_rows1 = mysqli_num_rows($results1);
if ($num_rows1 > 0) {
   while ($arrOptrMaster = mysqli_fetch_object($results1)) {
      $operatorname = $arrOptrMaster->operatorname;
      $fathername = $arrOptrMaster->operatorfathername;
      $dob = date($con_datefomat, strtotime($arrOptrMaster->operatordob));
      $contactno = $arrOptrMaster->operatorcontact;
      $address = $arrOptrMaster->operatoraddrs;
      $message = $arrOptrMaster->operatormsg;
      $created_by = $arrOptrMaster->enteredby;
      $created_on = date($con_datefomat, strtotime($arrOptrMaster->createdon)) . " " . date('h:i:s', strtotime($arrOptrMaster->createdon));
   }
}
# Project Datas
$query2 = "SELECT * FROM `prj_optr_prjdetails` WHERE optrid='$optrid'";

$results2 = mysqli_query($con, $query2);
$num_rows2 = mysqli_num_rows($results2);
if ($num_rows2 > 0) {
   while ($arrProjectMaster = mysqli_fetch_object($results2)) {
      $query3 = mysqli_query($con, "SELECT id FROM `prj_order_add` WHERE id='$arrProjectMaster->habitatid'");
      $habitat_id = mysqli_fetch_object($query3);
      $org = getDtls($con, 'organisation', 'prj_organisation', 'id', $arrProjectMaster->orgid);
      $projname = getDtls($con, 'pname', 'prj_project', 'id', $arrProjectMaster->prjid);
      $subprojname = getDtls($con, 'spname', 'prj_subproject', 'id', $arrProjectMaster->subprjid);
      $statename = getDtls($con, 'sname', 'prj_state', 'id', $arrProjectMaster->stateid);
      $districtname = getDtls($con, 'distname', 'prj_district', 'id', $arrProjectMaster->distid);
      $blockname = getDtls($con, 'blockname', 'prj_block', 'id', $arrProjectMaster->blockid);
      $gpname = getDtls($con, 'gpname', 'prj_gpanchayat', 'id', $arrProjectMaster->gpid);
      $villagename = getDtls($con, 'villagename', 'prj_village', 'id', $arrProjectMaster->villageid);
      $habitatname = getHabitatName($habitat_id->id, $arrProjectMaster->stateid, $arrProjectMaster->distid, $arrProjectMaster->blockid);

      $unit = $arrProjectMaster->unitid;
      $unithandover = $arrProjectMaster->unithandover;
      $unitassigned = $arrProjectMaster->unitassigned;
      $agreementdoc = $arrProjectMaster->agrmnt;
      //for Total Unit Assign & Available
      $unitdata = getTotalUnitAssignAvailable($con, $arrProjectMaster->prjid, $arrProjectMaster->subprjid, $arrProjectMaster->stateid, $arrProjectMaster->distid, $arrProjectMaster->blockid, $arrProjectMaster->gpid, $arrProjectMaster->villageid, $arrProjectMaster->habitatid);
      $fromdate = date($con_datefomat, strtotime($arrProjectMaster->fromdate));
      $todate = date($con_datefomat, strtotime($arrProjectMaster->todate));
   }
}

# Bank Datas
$query3 = "SELECT * FROM `prj_optr_bankdetails` WHERE optrid='$optrid'";
$results3 = mysqli_query($con, $query3);
$num_rows3 = mysqli_num_rows($results3);
if ($num_rows3 > 0) {
   while ($arrBankMaster = mysqli_fetch_object($results3)) {
      $subtypes = getDtls($con, 'subtypenm', 'fin_grouping_subtype', 'id', $arrBankMaster->subtype);
      $acctype = $arrBankMaster->accunt_type;
      $banknm = $arrBankMaster->bankname;
      $branchnm = $arrBankMaster->branchnam;
      $paymode = $arrBankMaster->paymentmode;
      $aadharno = base64_decode($arrBankMaster->aadharno);
      $panno = base64_decode($arrBankMaster->pan);
      $bankname = $arrBankMaster->bankname;
      $accntno = base64_decode($arrBankMaster->bankaccntno);
      $bankifsc = $arrBankMaster->bankifsc;
      $benefname = $arrBankMaster->beneficiaryname;
      $relationship = $arrBankMaster->relationship;
      $attachmentdoc = $arrBankMaster->attachment;
      $bankdtlsattachmentdoc = $arrBankMaster->bankdetails_attach;
      $bhimscrnshotattachmentdoc = $arrBankMaster->bhimscrnshot_attch;
   }
}
?>
<style>
   .bg-heading {
      background: #31708f;
      color: #fff;
      padding: 3px;
   }
</style>

<script>
   $(document).ready(function() {
      $('#approvesubmit').click(function() {
         var msg = $('#message').val();
         var operator_id = $('#operator_id').val();
         var created_by = $('#created_by').val();
         var orgn_id = $('#orgn_id').val();
         var req_no = $('#req_no').val();
         var project_id = $('#project_id').val();
         var subproj_id = $('#subproj_id').val();
         var menu_id = $('#menu_id').val();
         var status = $('#status').val();
         var stageno = $('#stage').val();
         var action = 'approve';
         if (msg == '') {
            $('#emessage').html(" Enter Message !");
            $('#errormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "operator_function.php",
               data: {
                  msg: msg,
                  operator_id: operator_id,
                  old_sessionid: $('#old_sessionid').val(),
                  created_by: created_by,
                  orgn_id: orgn_id,
                  req_no: req_no,
                  project_id: project_id,
                  subproj_id: subproj_id,
                  menu_id: menu_id,
                  action: action,
                  status: status,
                  stageno: stageno
               },
               type: 'POST',
               success: function(data) {
                  var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
                  if (ex_id == 1) {
                     alert('Approved successfully!!');
                     window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                  } else if (data == 2) {
                     alert('Approved successfully!!');
                     window.location.replace('operator_pending.php');
                  } else if (data == 3) {
                     alert('Beneficiary account already exists');
                  } else
                     alert('Something went wrong. Please try again later.');
               }
            });
         }
      });
      $('#rechecksubmit').click(function() {
         var msg = $('#recheckmessage').val();
         var created_by = $('#created_by').val();
         var operator_id = $('#operator_id').val();
         var req_no = $('#req_no').val();
         var menu_id = $('#menu_id').val();
         var status = $('#status').val();
         var stageno = $('#stage').val();
         var action = 'recheck';
         if (msg == '') {

            $('#recheckemessage').html(" Enter Message !");
            $('#recheckerrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "operator_function.php",
               data: {
                  msg: msg,
                  operator_id: operator_id,
                  req_no: req_no,
                  menu_id: menu_id,
                  action: action,
                  status: status,
                  stageno: stageno
               },
               type: 'POST',
               success: function(data) {
                  // console.log(data);
                  // return false;
                  alert('Rechecked successfully!!');
                  var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
                  if (ex_id == 1) {
                     window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                  } else {
                     window.location.replace('operator_pending.php');
                  }
               }
            });
         }
      });
      $('#cancelsubmit').click(function() {
         var msg = $('#cancelmessage').val();
         var created_by = $('#created_by').val();
         var operator_id = $('#operator_id').val();
         var req_no = $('#req_no').val();
         var menu_id = $('#menu_id').val();
         var status = $('#status').val();
         var stageno = $('#stage').val();
         var action = 'cancel';
         //alert(stageno);
         if (msg == '') {
            $('#cancelemessage').html(" Enter Message !");
            $('#cancelerrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "operator_function.php",
               data: {
                  msg: msg,
                  operator_id: operator_id,
                  req_no: req_no,
                  menu_id: menu_id,
                  action: action,
                  status: status,
                  stageno: stageno
               },
               type: 'POST',
               success: function(data) {
                  alert('Rejected successfully!!');
                  var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
                  if (ex_id == 1) {
                     window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                  } else {
                     window.location.replace('operator_pending.php');
                  }
               }
            });
         }
      });
      $('#holdsubmit').click(function() {
         // Get form values
         var msg = $('#holdmessage').val().trim();
         var holdDays = $('#hold_days').val().trim();
         var created_by = $('#created_by').val();
         var operator_id = $('#operator_id').val();
         var req_no = $('#req_no').val();
         var menu_id = $('#menu_id').val();
         var status = $('#status').val();
         var stageno = $('#stage').val();
         var action = 'hold';
         // Reset error messages
         $('#holdemessage').html('');
         $('#hold_days').css("border", "");
         $('#hold_days_error').hide();



         if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <= 0) {
            $('#hold_days').css("border", "2px solid #ec1313");
            $('#hold_days_error').text("Please enter a valid number of days.").show();
            $('#hold_days').focus();
            return false;
         }

         if (msg === '') {
            $('#holdemessage').html("Enter a message!");
            $('#holderrormessage').show().delay(6000).fadeOut();
            return false;
         }

         $('#holdsubmit').prop('disabled', true);
         // AJAX Request
         $.ajax({
            url: "operator_function.php",
            type: 'POST',
            data: {
               msg: msg,
               holdDays: holdDays,
               operator_id: operator_id,
               req_no: req_no,
               menu_id: menu_id,
               action: action,
               status: status,
               stageno: stageno,
            },
            success: function(data) {
               alert('Hold successfully!');
               var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
               if (ex_id == 1) {
                  window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
               } else {
                  document.location.href = 'operator_pending.php';
               }
               //document.location.href = 'discounting_view.php?id=' + encodeURIComponent(bank_limit_id);
            },
            error: function(xhr, status, error) {
               console.error('Error occurred: ' + error);
               alert('Failed to process your request. Please try again.');
            },
            complete: function() {
               $('#holdsubmit').prop('disabled', false);
            }
         });
      });
      $('#releasesubmit').click(function() {
         var msg = $('#releasemessage').val();
         var created_by = $('#created_by').val();
         var operator_id = $('#operator_id').val();
         var req_no = $('#req_no').val();
         var menu_id = $('#menu_id').val();
         var status = $('#status').val();
         var stageno = $('#stage').val();
         var action = 'release';
         if (msg == '') {
            $('#releaseemessage').html(" Enter Message !");
            $('#releaseerrormessage').show().delay(6000).fadeOut();
            return false;
         } else {
            $.ajax({
               url: "operator_function.php",
               data: {
                  msg: msg,
                  operator_id: operator_id,
                  req_no: req_no,
                  menu_id: menu_id,
                  action: action,
                  status: status,
                  stageno: stageno
               },
               type: 'POST',
               success: function(data) {
                  alert('Release successfully!!');
                  var ex_id = <?php echo isset($ex_id) ? $ex_id : '0'; ?>;
                  if (ex_id == 1) {
                     window.location.href = "<?php echo SITE_URL; ?>/basic/approvals/pendingapprovals.php";
                  } else {
                     window.location.replace('operator_pending.php');
                  }
               }
            });
         }
      });
   });
</script>
<div id="page-wrapper">
   <section class="top-sec">
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <h4 class="alert-success p-1 fw-bolder text-center">Operator Details View
               <span class="float-right list_icon">
                  <a onclick="location.href = document.referrer; return false;"><i class="fa-duotone fa-square-left"></i></a>
               </span>
            </h4>
         </div>
      </div>
      <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
         <div class="list_icon text-right mr-1">
            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadpdf()" id="datapdfformat" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
            <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="downloadexcel()" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
         </div>
      </div>
      <form class="well well-sm" method="POST" style="margin-top:10px">
         <div class="row">
            <div class="col-lg-12">
               <h6 class="bg-heading">Basic Information</h6>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="project">Operator Name : </label>
                  <?php echo $operatorname; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="subprj">Father's Name : </label>
                  <?php echo $fathername; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Date of Birth : </label>
                  <?php echo $dob; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Contact No : </label>
                  <?php echo $contactno; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Permanent Address : </label>
                  <?php echo $address; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Message : </label>
                  <?php echo $message; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Created By : </label>
                  <?php echo getemployeedetails($con, $created_by); ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Cretaed On : </label>
                  <?php echo $created_on; ?>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12">
               <h6 class="bg-heading text-primary">Professional Information</h6>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="org">Organisation : </label>
                  <?php echo $org; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="project">Project Name : </label>
                  <?php echo $projname; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="subprj">Sub Project : </label>
                  <?php echo $subprojname; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="state">State : </label>
                  <?php echo $statename; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">District : </label>
                  <?php echo $districtname; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Block : </label>
                  <?php echo $blockname; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">GP : </label>
                  <?php echo $gpname; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="project">Village : </label>
                  <?php echo $villagename; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="subprj">Habitat : </label>
                  <?php echo $habitatname; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Unit : </label>
                  <?php echo $unit; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Unit Handover : </label>
                  <?php echo $unithandover; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Unit Assigned : </label>
                  <?php echo $unitassigned; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Total Unit Assigned : </label>
                  <?php echo $unitdata['totalUnitassgn']; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Unit Available : </label>
                  <?php echo $unitdata['totalUnitavlble']; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Agreement : </label>
                  <!-- <label> <?php //echo $agreementdoc;
                                 ?></label> -->
                  <?php
                  $count = substr_count($agreementdoc, ",");
                  if ($count > 1) {
                     for ($i = 0; $i < $count; $i++) {
                        $getdata = explode(",", $agreementdoc);
                        $imgnum = $getdata[$i];
                  ?>
                        <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum; ?>" target="_blank"> <?php echo $imgnum; ?></a> </label>
                     <?php
                     }
                  } else if ($count == 1) {
                     $getdata = explode(",", $agreementdoc);
                     $imgnum1 = $getdata[0];
                     $imgnum2 = $getdata[1];
                     ?>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum1; ?>" target="_blank"> <?php echo $imgnum1; ?></a> </label>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum2; ?>" target="_blank"> <?php echo $imgnum2; ?></a> </label>
                  <?php
                  } else { ?>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $agreementdoc; ?>" target="_blank"> <?php echo $agreementdoc; ?></a> </label>
                  <?php } ?>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12">
               <h6 class="bg-heading text-primary">Other Information</h6>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="project">From Date : </label>
                  <?php echo $fromdate; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="subprj">To Date : </label>
                  <?php echo $todate; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Payment Mode : </label>
                  <?php echo $paymode; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Aadhar No : </label>
                  <?php echo $aadharno; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">PAN : </label>
                  <?php echo $panno; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Attachment : </label>
                  <!-- <label> <?php //echo $attachmentdoc;
                                 ?> </label> -->
                  <?php
                  $count = substr_count($attachmentdoc, ",");
                  if ($count > 1) {
                     for ($j = 0; $j < $count; $j++) {
                        $getdata = explode(",", $attachmentdoc);
                        $imgnum = $getdata[$j];
                  ?>
                        <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum; ?>" target="_blank"> <?php echo $imgnum; ?></a> </label>
                     <?php
                     }
                  } else if ($count == 1) {
                     $getdata = explode(",", $attachmentdoc);
                     $imgnum1 = $getdata[0];
                     $imgnum2 = $getdata[1];
                     ?>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum1; ?>" target="_blank"> <?php echo $imgnum1; ?></a> </label>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum2; ?>" target="_blank"> <?php echo $imgnum2; ?></a> </label>
                  <?php
                  } else { ?>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $attachmentdoc; ?>" target="_blank"> <?php echo $attachmentdoc; ?></a> </label>
                  <?php } ?>
               </div>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-12">
               <h6 class="bg-heading text-primary">Bank Details Information</h6>
            </div>
         </div>
         <div class="row">
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">SubTypes : </label>
                  <?php echo $subtypes; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Benificiary Name : </label>
                  <?php echo $benefname; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Account Type : </label>
                  <?php echo $acctype; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Bank A/C : </label>
                  <?php echo $accntno; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="subprj">Bank Name : </label>
                  <?php echo $banknm; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="subprj">Branch Name : </label>
                  <?php echo $branchnm; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="project">
                     <?php if ($acctype == 'Domestic') { ?>IFSC : <?php } else { ?>SWIFT CODE:<?php } ?></label>
                  <?php echo $bankifsc; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Relationship : </label>
                  <?php echo $relationship; ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Bank Details Attachment : </label>
                  <!-- <label> <?php //echo $attachmentdoc;
                                 ?> </label> -->
                  <?php
                  $count = substr_count($bankdtlsattachmentdoc, ",");
                  if ($count > 1) {
                     for ($j = 0; $j < $count; $j++) {
                        $getdata = explode(",", $bankdtlsattachmentdoc);
                        $imgnum = $getdata[$j];
                  ?>
                        <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum; ?>" target="_blank"> <?php echo $imgnum; ?></a> </label>
                     <?php
                     }
                  } else if ($count == 1) {
                     $getdata = explode(",", $bankdtlsattachmentdoc);
                     $imgnum1 = $getdata[0];
                     $imgnum2 = $getdata[1];
                     ?>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum1; ?>" target="_blank"> <?php echo $imgnum1; ?></a> </label>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum2; ?>" target="_blank"> <?php echo $imgnum2; ?></a> </label>
                  <?php
                  } else { ?>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $bankdtlsattachmentdoc; ?>" target="_blank"> <?php echo $bankdtlsattachmentdoc; ?></a> </label>
                  <?php } ?>
               </div>
            </div>
            <div class="col-lg-3">
               <div class="form-group">
                  <label for="rate">Bhim Screenshot : </label>
                  <!-- <label> <?php //echo $attachmentdoc;
                                 ?> </label> -->
                  <?php
                  $count = substr_count($bhimscrnshotattachmentdoc, ",");
                  if ($count > 1) {
                     for ($j = 0; $j < $count; $j++) {
                        $getdata = explode(",", $bhimscrnshotattachmentdoc);
                        $imgnum = $getdata[$j];
                  ?>
                        <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum; ?>" target="_blank"> <?php echo $imgnum; ?></a> </label>
                     <?php
                     }
                  } else if ($count == 1) {
                     $getdata = explode(",", $bhimscrnshotattachmentdoc);
                     $imgnum1 = $getdata[0];
                     $imgnum2 = $getdata[1];
                     ?>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum1; ?>" target="_blank"> <?php echo $imgnum1; ?></a> </label>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $imgnum2; ?>" target="_blank"> <?php echo $imgnum2; ?></a> </label>
                  <?php
                  } else { ?>
                     <label> <a href="<?php echo SITE_URL; ?>/basic/finance/images/operatorpayment/<?php echo $bhimscrnshotattachmentdoc; ?>" target="_blank"> <?php echo $bhimscrnshotattachmentdoc; ?></a> </label>
                  <?php } ?>
               </div>
            </div>
         </div>
         <div id="paymentlink" class="well well-sm" data-toggle="collapse" data-target="#paymentdiv">
            <span style="color:#0000FF; text-decoration:underline; cursor:pointer; font-size:12px" data-target="#paymentdiv">
               <i class="fa fa-hand-o-right"></i> Click here to see operator payment details
            </span>
         </div>
         <div class="row">
            <div id="paymentdiv" class="col-lg-12 collapse">
               <table class="table table-striped table-condensed table-bordered optrpymnttbl">
                  <thead>
                     <tr class="bg-info">
                        <th>Sl</th>
                        <th>Payments for the Month</th>
                        <th>Payment Rate</th>
                        <th>Payment Status</th>
                        <th>Payment Date</th>
                     </tr>
                  </thead>
                  <?php
                  $sqlfordate = "SELECT prjid, subprjid, fromdate, todate FROM `prj_optr_prjdetails` WHERE optrid='$optrid'";
                  $paydates = mysqli_query($con, $sqlfordate);
                  $totalrows = mysqli_num_rows($paydates);
                  if ($totalrows > 0) {
                     $paystartdate = mysqli_fetch_object($paydates);

                     $projectid = $paystartdate->prjid;
                     $subprojectid = $paystartdate->subprjid;

                     $fromdate = $paystartdate->fromdate;
                     $todate = $paystartdate->todate;

                     $ts1 = strtotime($fromdate);
                     $ts2 = strtotime($todate);

                     $year1 = date('Y', $ts1);
                     $year2 = date('Y', $ts2);

                     $month1 = date('m', $ts1);
                     $month2 = date('m', $ts2);

                     $totalmonths = (($year2 - $year1) * 12) + ($month2 - $month1);
                  }
                  $optr_rate = "";

                  $sql2 = "SELECT optrrate FROM `prj_optr_rate` WHERE operatorid='$optrid' AND projectid='$projectid' AND subprojectid='$subprojectid' AND status='1'";

                  $fetchrate2 = mysqli_query($con, $sql2);
                  $total2 = mysqli_num_rows($fetchrate2);
                  if ($total2 == 1) {
                     $optrratedate2 = mysqli_fetch_object($fetchrate2);
                     $optr_rate = $optrratedate2->optrrate;
                     $totpaidmonth = optrTotalPaidMonth($optrid, $optr_rate);
                     $allpaymntdate = optrPaymentDate($optrid);
                  } else {
                     $optr_rate = 0;
                    //  $totpaidmonth = optrTotalPaidMonth($optrid, $optr_rate);
                     if ($totpaidmonth == "" || $totpaidmonth == null || $totpaidmonth == 0) {
                        $totpaidmonth = 0;
                     }
                  } ?>
                  <tbody>
                     <?php
                     $nextmonth = "";
                     $month = array('01' => 'Jan', '02' => 'Feb', '03' => 'Mar', '04' => 'Apr', '05' => 'May', '06' => 'Jun', '07' => 'Jul', '08' => 'Aug', '09' => 'Sep', '10' => 'Oct', '11' => 'Nov', '12' => 'Dec');
                     for ($i = 1; $i <= $totalmonths + 1; $i++) { ?>
                        <tr style="font-weight:bold;" class="text-primary">
                           <td><?php echo $i; ?></td>

                           <td>
                              <?php
                              if ($i == 1) {
                                 $PaymentMonth = $fromdate;
                                 $formateddate = explode("-", $fromdate);
                                 $yearname = $formateddate[0];
                                 $monthname = $month[$formateddate[1]];
                              }
                              if ($i != 1) {
                                 $PaymentMonth = date('Y-m-d', strtotime('+1 month', strtotime($nextmonth)));
                                 $formateddate = explode("-", $PaymentMonth);
                                 $yearname = $formateddate[0];
                                 $monthname = $month[$formateddate[1]];
                              }
                              echo $monthname . "-" . $yearname;
                              ?>
                           </td>

                           <td class="text-right"><i class="fa fa-inr" aria-hidden="true"></i> <?php echo $optr_rate; ?></td>

                           <td>
                              <?php
                              if ($totpaidmonth > 0) {
                                 for ($j = 1; $j <= $totpaidmonth; $j++) {
                                    if ($i == $j) {
                                       echo "<span style='color:#3fe13f; font-weight:bold'> PAID </span>";
                                    }
                                 }
                              } ?>
                           </td>

                           <td>
                              <?php
                              if ($totpaidmonth > 0 && $i <= $totpaidmonth) {
                                 foreach ($allpaymntdate[$i - 1] as $datas) {
                                    echo $paymentDate = $datas;
                                 }
                              } ?>
                           </td>
                        </tr>
                     <?php
                        $nextmonth = $PaymentMonth;
                     } ?>
                  </tbody>
               </table>
            </div>
         </div>
      </form>
      <?php
      if ($pgnm) {
         $url = 'finance/addoperator/operator_pending.php';
         $menuid = getMenuById($con, $url);
         $qry = mysqli_query($con, "SELECT `stage_no`,`enteredby`,`approvalstatus`,`prjid`,`subprjid`,`orgid`,`req_no` FROM `prj_optr_master` WHERE `operatorid` = '$optrid'");

         $qry_fetch = mysqli_fetch_object($qry);
         $created_by = $qry_fetch->enteredby;
         $deptid = getdeptid($con, $created_by);
         $stage_no =  $qry_fetch->stage_no;
         $apval_status = $qry_fetch->approvalstatus;
         $project_id = $qry_fetch->prjid;
         $subproj_id = $qry_fetch->subprjid;
         $request_amount = '';
         $orgn_id = $qry_fetch->orgid;
         $req_no = $qry_fetch->req_no;
         $gettable = 'prj_optr_approval_details';
         $colfield1 = 'optrid';
         $colfield2 = 'approvedby';
         $colfield3 = 'approvalstatus';
         $refdata1 = $optrid;
         $approver_query = mysqli_query($con, "SELECT `approvedby` FROM prj_optr_approval_details WHERE  optrid = '$optrid' AND approvalstatus = '4' ");

         $approver = mysqli_fetch_object($approver_query);
         $approved_by = $approver->approvedby;
         $stageColumnHistory = "stage_no";
         $action_button_show = checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, $stageColumnHistory, $orgn_id);
         $empdtls = explode(',', $action_button_show);
         if ($apval_status != '4' && $apval_status != '3' && in_array($sessionid, $empdtls)) {
      ?>
            <!-- <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12"> -->
            <div class="panel panel-default">
               <div class="panel-heading clearfix p-1 bg-dark">
                  <div class="pull-left">
                     <div class="nav nav-pills">
                        <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab" aria-expanded="false" name="approve" id="<?= $id; ?>">Approval</a>
                        <a class="btn btn-info" href="#recheck-pills" role="button" data-toggle="tab" aria-expanded="false" name="recheck" id="<?= $id; ?>">Recheck</a>
                        <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab" aria-expanded="false" name="cancel" id="<?= $id; ?>">Reject</a>
                        <a class="btn btn-warning" href="#hold-pills" role="button" data-toggle="tab" aria-expanded="false" name="hold " id="<?= $id; ?>">Hold</a>
                     </div>


                  </div>
               </div>
               <div class="panel-body p-1">
                  <div class="tab-content p-0">
                     <div class="tab-pane fade active in" id="approvel-pills">
                        <div class="row" id="approveform">
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">
                                    <input type="hidden" name="operator_id" id="operator_id" value="<?php echo $optrid; ?>">
                                    <input type="hidden" name="req_no" id="req_no" value="<?php echo $req_no; ?>">
                                    <input type="hidden" name="created_by" id="created_by" value="<?php echo $created_by; ?>">
                                    <input type="hidden" name="old_sessionid" id="old_sessionid" value="<?php echo $sessionid; ?>">
                                    <input type="hidden" name="orgn_id" id="orgn_id" value="<?php echo $orgn_id; ?>">
                                    <input type="hidden" name="project_id" id="project_id" value="<?php echo $project_id; ?>">
                                    <input type="hidden" name="subproj_id" id="subproj_id" value="<?php echo $subproj_id; ?>">
                                    <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                    <input type="hidden" name="status" id="status" value="<?php echo $apval_status; ?>">
                                    <input type="hidden" name="stage" id="stage" value="<?php echo $stage_no; ?>">
                                    <label for="cancel_rf">
                                       <h5 class="fw-bolder m-0">Approver Reason</h5>
                                    </label>
                                    <textarea class="form-control" name="message" id="message" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                           </div>
                           <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                              <input type="button" name="approvesubmit" id="approvesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="errormessage" style="display:none;" align="center">
                              <div class="" style="padding-top: 20px;text-align: left;">
                                 <strong style="color:red;font-size: 14px;" id="emessage"></strong>
                              </div>
                           </div>
                           </form>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="recheck-pills">
                        <div class="row">
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">

                                    <label for="cancel_rf">
                                       <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                    </label>
                                    <textarea class="form-control" name="msg" id="recheckmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                           </div>
                           <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                              <input type="button" name="rechecksubmit" id="rechecksubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="recheckerrormessage" style="display:none;" align="center">
                              <div class="" style="padding-top: 20px;text-align: left;">
                                 <strong style="color:red;font-size: 14px;" id="recheckemessage"></strong>
                              </div>
                           </div>
                           </form>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="reject-pills">
                        <div class="row">
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                              <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">
                                    <label for="cancel_rf">
                                       <h5 class="fw-bolder m-0">Cancel Reason</h5>
                                    </label>
                                    <textarea class="form-control" name="message" id="cancelmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                 </div>
                           </div>
                           <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                              <input type="button" name="cancelsubmit" id="cancelsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                           </div>
                           <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="cancelerrormessage" style="display:none;" align="center">
                              <div class="" style="padding-top: 20px;text-align: left;">
                                 <strong style="color:red;font-size: 14px;" id="cancelemessage"></strong>
                              </div>
                           </div>
                           </form>
                        </div>
                     </div>
                     <div class="tab-pane fade" id="hold-pills">
                        <div class="row">
                           <div class="col-lg-12 col-md-6 col-sm-6 col-xs-12">
                              <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                 <div class="form-group">
                                    <div class="col-lg-3">
                                       <label>Hold Days</label>
                                       <input type="number" class="form-control" name="hold_days"
                                          id="hold_days">
                                       <div class="error-message" id="hold_days_error"
                                          style="color: red; display: none;">Please enter a valid number
                                          of days.</div>
                                    </div>
                                    <div class="col-lg-6">
                                       <label for="cancel_rf">
                                          <h5 class="fw-bolder m-0">Hold Reason</h5>
                                       </label>
                                       <textarea class="form-control" name="message" id="holdmessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                       <!-- </div> -->
                                    </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" name="holdsubmit" id="holdsubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="holderrormessage" style="display:none;" align="center">
                                    <div class="" style="padding-top: 20px;text-align: left;">
                                       <strong style="color:red;font-size: 14px;" id="holdemessage"></strong>
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         <?php } else if ($apval_status == 4 && $approved_by == $sessionid) { ?>
            <div class="row">
               <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                  <div class="panel panel-default">
                     <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">
                           <div class="nav nav-pills">
                              <a class="btn btn-success" href="#release-pills" role="button" data-toggle="tab" aria-expanded="false" name="release" id="<?= $id; ?>">Release</a>
                           </div>
                        </div>
                     </div>
                     <div class="panel-body p-1">
                        <div class="tab-content p-0">
                           <div class="tab-pane fade active in" id="release-pills">
                              <div class="row" id="releaseform">
                                 <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                    <form method="post" class="forms-sample" enctype="multipart/form-data" id="" action="">
                                       <div class="form-group">

                                          <input type="hidden" name="created_by" id="created_by" value="<?php echo $created_by; ?>">
                                          <input type="hidden" name="operator_id" id="operator_id" value="<?php echo $optrid; ?>">
                                          <input type="hidden" name="menu_id" id="menu_id" value="<?php echo $menuid; ?>">
                                          <input type="hidden" name="status" id="status" value="<?php echo $apval_status; ?>">
                                          <input type="hidden" name="stage" id="stage" value="<?php echo $stage_no; ?>">
                                          <input type="hidden" name="req_amount" id="req_amount" value="<?php echo $fetch->limit_val; ?>">
                                          <label for="cancel_rf">
                                             <h5 class="fw-bolder m-0">Release Reason</h5>
                                          </label>
                                          <textarea class="form-control" name="message" id="releasemessage" rows="3" style="resize: none;" required="" placeholder="Enter your message here..."></textarea>
                                       </div>
                                 </div>
                                 <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 mt-4">
                                    <input type="button" name="releasesubmit" id="releasesubmit" value="SUBMIT" class="btn btn-warning mr-2 fw-bolder">
                                 </div>
                                 <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-1" id="releaseerrormessage" style="display:none;" align="center">
                                    <div class="" style="padding-top: 20px;text-align: left;">
                                       <strong style="color:red;font-size: 14px;" id="releaseemessage"></strong>
                                    </div>
                                 </div>
                                 </form>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
      <?php }
      } ?>
      <!-----------------Collapsible Panel: ------------->
      <div class="row">
         <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
            <div class="panel panel-default">
               <div class="panel-heading bg-dark">
                  <h5 class="fw-bolder m-0">Approver Action Message</h5>
               </div>
               <div id="collapseOne" class="panel-collapse collapse in">
                  <div class="panel-body">
                     <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="table-responsive">
                           <table class="table table-striped table-bordered table-hover">
                              <thead>
                                 <tr class="bg-success">
                                    <th style="width: 73px;">Sl.NO</th>
                                    <th>Status</th>
                                    <th>Action By</th>
                                    <th>Date</th>
                                    <th>Message</th>
                                    <th>IP Address</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 $query_action = mysqli_query($con, "SELECT * FROM prj_optr_approval_details WHERE optrid = '$optrid' ORDER BY id DESC");

                                 $i = 1;
                                 while ($fatch = mysqli_fetch_object($query_action)) {

                                 ?>
                                    <tr>
                                       <td><?php echo $i; ?></td>
                                       <td class="text-warning2 fw-bolder">
                                          <?php echo $fatch->remarks; ?>
                                       </td>
                                       <td><?php echo getDtls($con, 'fullname', 'mstr_emp', 'id', $fatch->approvedby); ?></td>
                                       <td><?php echo date($con_datefomat, strtotime($fatch->approvaldate)) . " " . date('h:i:s', strtotime($fatch->approvaldate));
                                             ?></td>
                                       <td><?php echo $fatch->message; ?></td>
                                       <td><?php echo $fatch->ip_addrs; ?></td>
                                    </tr>
                                 <?php $i++;
                                 } ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
   $(function() {
      $('[data-toggle="tooltip"]').tooltip()
   });
</script>
<script type="text/javascript">
   $(document).ready(function() {
      startclock();
      $('.optrpymnttbl').DataTable({
         pagingType: "full_numbers",
      });
      ezoom.onInit($('#imgDiv img'), {
         hideControlBtn: false,
         onClose: function(result) {},
         onRotate: function(result) {},
      });

   });

   function downloadexcel() {
      //var view_id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
      var oprtr_id = "<?php echo isset($_GET['opid']) ? $_GET['opid'] : ''; ?>";
      if (oprtr_id) {
         window.location.replace("<?php echo SITE_URL; ?>/basic/finance/addoperator/operator_view_excel.php?oprtr_id=" + oprtr_id);
      } else {
         alert("No view ID specified.");
      }
   }

   function downloadpdf() {
      // var view_id = "<?php echo isset($_GET['id']) ? $_GET['id'] : ''; ?>";
      var oprtr_id = "<?php echo isset($_GET['opid']) ? $_GET['opid'] : ''; ?>";
      if (oprtr_id) {
         window.location.replace("<?php echo SITE_URL; ?>/basic/finance/addoperator/operator_view_pdf.php?oprtr_id=" + oprtr_id);
      } else {
         alert("No view ID specified.");
      }
   }
</script>