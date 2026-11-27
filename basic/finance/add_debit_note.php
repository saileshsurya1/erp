<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
include_once("../erp_reports/all_activity/function.php");

$db = new Dbfunctions($con);
include('../workflownotif.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: credit_notes.php
# About Page: This page is used for Adding Credit Notes.
# Creation By: Sandeep Kumar Jena
# Creation Date: 2021-10-12
# Modification By: Sandeep Kumar Jena
# Modification Date: 2021-11-13
# Linked Page(s): credit_note_list.php, util.php
# Database Tables: credit_notes, credit_notes_items, etc
//======================================================================================

// $empnname=$db->shownamefromidAlt("fullname","mstr_emp","id=74");
// echo"<br>empnname=".$empnname;

$edt = date('Y-m-d');
$cy = date('Y');
$empid = $_SESSION['ERP_SESS_ID'];
$cnnn = $db->shownamefromidAlt("fullname", "mstr_emp", "id='$empid'");

if (isset($_POST['submit'])) { // Add query
   //echo"<pre>";print_r($_POST);echo"</pre>";exit();
   $dn_type = $addpost['dn_type'] = $_POST['dn_type'];
   $addpost['cn_no'] = $_POST['cn_no'];
   $addpost['inv_id'] = $_POST['invno'];
   $user_type = $addpost['user_type'] = $_POST['hed'];
   $addpost['user_id'] = $_POST['nm'];
   $addpost['total_amt'] = $_POST['tam'];
   if ($user_type == 2 || $user_type == 3) $addpost['prj_id'] = $_POST['prj_id'];
   if ($user_type == 2) $addpost['joborder_id'] = $_POST['joborder_id'];
   else if ($user_type == 3) $addpost['sub_prj_id'] = $_POST['sub_prj_id'];
   $addpost['narration'] = $_POST['descpp'];
   $dbdate = $addpost['return_date'] = $_POST['ddt'];
   $dbyear = date("Y", strtotime($dbdate));
   $addpost['org_id'] = $_POST['org'];
   $addpost['org_add_id'] = $_POST['compaddrid']; //company address id in pur_address	
   $addpost['created_by'] = $_POST['empcode'];
   $addpost['created'] = date('Y-m-d H:i:s');
   //$addpost['updated']=date('Y-m-d H:i:s');

   $dbn_instid = $db->addRecordtoDatabase($addpost, "debit_notes");

   //echo"<br>dbn_instid=".$dbn_instid;
   //echo"<pre>";print_r($_POST);echo"</pre>";
   //exit();
   if ($dbn_instid > 0) {
      if ($dn_type == 3) {
         $adddtlpost['debitnote_id']  = $dbn_instid;
         $adddtlpost['mat_id']  = $_POST['Particullars'];
         if ($_POST['hsn'] != "") $adddtlpost['hsn']  = $_POST['hsn'];
         $adddtlpost['ret_qty_amt']  = $_POST['amnt'];
         $adddtlpost['igst']  = $_POST['igst'];
         $adddtlpost['sgst']  = $_POST['sgst'];
         $adddtlpost['cgst']  = $_POST['cgst'];
         $adddtlpost['total']  = $_POST['totalamnt'];
         $credit_notes_items_insert_id = $db->addRecordtoDatabase($adddtlpost, "debit_note_items");
      } else {
         foreach ($_POST['Particullars'] as $mkey => $mat_id) {
            $adddtlpost['debitnote_id']  = $dbn_instid;
            $adddtlpost['mat_id']  = $mat_id;
            if ($user_type == 2) $adddtlpost['sub_mat_id']  = $_POST['submodel'][$mkey];
            else if ($user_type == 1) $adddtlpost['uom']  = $_POST['uom'][$mkey];
            if ($user_type == 1 || $user_type == 3) $adddtlpost['hsn']  = $_POST['hsn'][$mkey];

            if ($dn_type == 1) { //qty retn
               $adddtlpost['ret_qty']  = $_POST['return'][$mkey];
               $adddtlpost['rate_per_qty']  = $_POST['rt'][$mkey];
            } else if ($dn_type == 2) { //rate diff
               $adddtlpost['qty']  = $_POST['qty'][$mkey];
               $adddtlpost['rt_diff']  = $_POST['rt_diff'][$mkey];
            }

            $adddtlpost['ret_qty_amt']  = $_POST['amnt'][$mkey];
            $adddtlpost['igst']  = $_POST['igst'][$mkey];
            $adddtlpost['sgst']  = $_POST['sgst'][$mkey];
            $adddtlpost['cgst']  = $_POST['cgst'][$mkey];
            $adddtlpost['total']  = $_POST['totalamnt'][$mkey];
            $credit_notes_items_insert_id = $db->addRecordtoDatabase($adddtlpost, "debit_note_items");
         }
      }
   }

   if ($credit_notes_items_insert_id) {
      //=========Work Flow Notification============
      $created_on = date('Y-m-d H:i:s');
      $page_url = "finance/debit_note_dtl.php?debid=$dbn_instid";
      $type_name = "Debit Note";
      $msg = $type_name . " is Pending for Initial Approval";
      $apprv_id = "541"; //manoj ojha
      saveNotice($con, $dbn_instid, $type_name, '', $page_url, '', $msg, $apprv_id, $empid, $created_on);
      //=========Work Flow Notification============
      $created_by     = $_SESSION['ERP_SESS_ID'];
      $module         = "Finance";
      $sub_module     = "Debit Note";
      $sub_sub_module = "Add Debit Note";
      $sub_sub_module2 = "N/A";
      $sts_dtls        = "Raised"; 
      $ip_address    = $_SERVER['REMOTE_ADDR'];
      $module_dtls     = "finance/debit_note_dtl.php?debid=" . $dbn_instid;
      storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
      echo "<script>alert('Debit Note Submitted Successfully.');window.location.replace('debit_notes.php');</script>";
      exit();
   }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Debit Note : Suryam Group</title>
   <!-- Bootstrap Core CSS -->
   <link href="../css/bootstrap.min.css" rel="stylesheet">
   <!-- MetisMenu CSS -->
   <link href="../css/metisMenu.min.css" rel="stylesheet">
   <!-- Timeline CSS -->
   <link href="../css/timeline.css" rel="stylesheet">
   <!-- Custom CSS -->
   <link href="../css/startmin.css" rel="stylesheet">
   <!-- Morris Charts CSS -->
   <link href="../css/morris.css" rel="stylesheet">
   <!-- Custom Fonts -->
   <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
   <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
   <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
   <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
   <!-- jQuery -->
   <script src="../js/jquery.min.js"></script>
   <!-- Bootstrap Core JavaScript -->
   <script src="../js/bootstrap.min.js"></script>
   <!-- DATETIMEPICKER CDNs -->
   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>

   <!-- DATETIMEPICKER CDNs -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
   <link rel="shortcut icon" href="images/favicon.png" />

   <!-- Calendar -->
   <script type="text/javascript" src="../calendar/datepicker.js"></script>
   <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />
   <!-- //Calendar -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
   <!--Clock-->
   <script src="../js/clock.js" type="text/javascript"></script>
   <!--//Clock-->

   <!-- select2 -->
   <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">
   <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   <!-- select2 -->

   <style type="text/css">
      .form-control {
         padding: 5px 5px;
      }
   </style>

   <script>
      $(document).ready(function() {
         startclock();
      });
   </script>
   <script>
      if (window.history.replaceState) {
         window.history.replaceState(null, null, window.location.href);
      }
   </script>
   <script>
      function loaduPage() {
         $("#orgdtls").hide();
         var hed = $("#hed").val();
         var org = $("#org").val();
         var dn_type = $("#dn_type").val();
         //console.log(hed);
         if (dn_type == "") {
            $("#loadtbs").html("");
            $("#errormsg").html("! Please Select Type");
            $("#errordiv").show();
            $("#dn_type").focus();
         } else if (org == "") {
            $("#loadtbs").html("");
            $("#errormsg").html("! Please Select Organization");
            $("#errordiv").show();
            $("#org").focus();
         } else if (hed == "") {
            $("#loadtbs").html("");
            $("#errormsg").html("! Please Select Head");
            $("#errordiv").show();
            $("#hed").focus();
         } else if (hed == 1 || hed == 2 || hed == 3) {
            $("#errormsg").html("");
            $("#errordiv").hide();
            //$('#loadtbs').load('creditnote_customer.php?org='+org+'&hed='+hed).fadeIn('fast');
            $('#loadtbs').load('util2.php?action=getUsers&org=' + org + '&hed=' + hed).fadeIn('fast');
         } else {
            $("#loadtbs").html("");
            $("#errormsg").html("! This Head is Under maintenance. Please Select another Head.");
            $("#errordiv").show();
            $("#hed").val("");
            $("#hed").focus();
         }
      }

      /*function getNm()
      {
      	alert('dd');
      	//var hed = document.getElementById('hed').value;
      	$('#loadname').load('get_name.php').fadeIn('fast');
      }*/
   </script>
   <!-- SELECTIZE CDNs -->
   <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
   <!-- SELECTIZE CDNs -->
   <script src='https://kit.fontawesome.com/a076d05399.js'></script>
   <script>
      $(function() {
         $('#ddt').datetimepicker({
            format: 'YYYY-MM-DD'
         });
      });
   </script>
</head>

<body>
   <div id="wrapper">
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../header.php'); // include Header Portion 
         ?>
         <?php require_once('../menu.php');  ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row pt-2">
               <div class="col-lg-10">
                  <h4 class="float-left"><b>Add Debit Note</b></h4>
               </div>
               <div class="col-lg-2">
                  <a class="btn btn-primary float-right" href="debit_notes.php">Debit Note List</a>
               </div>
            </div><!-- /.row -->
            <div class="row">
               <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                  <div class="col-md-12 col-lg-12">
                     <div class="col-md-5" style="padding-left: 0px;">
                        <div class="col-md-5" style="padding-left: 0px;">
                           <div class="form-group">
                              <label for="dn_type">Type</label>
                              <select name="dn_type" id="dn_type" class="form-control" onchange="loaduPage()" required>
                                 <option value="">Select Type</option>
                                 <option value="1">Quantity Return</option>
                                 <option value="2">Rate Difference</option>
                                 <option value="3">Cash Discount</option>
                              </select>
                           </div>
                        </div>
                        <div class="col-md-7" style="padding-left: 0px;">
                           <div class="form-group">
                              <label for="org">Organization</label>
                              <select name="org" id="org" class="form-control" onchange="loaduPage()" required>
                                 <option value="">Select Organisation</option>
                                 <?php
                                 $sqs = $db->getRecordsfromDatabase("id,organisation", "prj_organisation", "status='1' and organisation!='n/a' and organisation!=''", "", "");
                                 while ($rsm = $sqs->fetch_assoc()) {
                                    $idds = $rsm['id'];
                                    $organisation = $rsm['organisation'];
                                 ?>
                                    <option value="<?php echo $idds; ?>"><?php echo $organisation; ?></option>
                                 <?php } ?>
                              </select>
                           </div>
                        </div>
                     </div>

                     <div class="col-md-3" id="orgdtls" style="display:none;padding-left:0px;"></div>
                     <div class="col-md-1" style="padding: 0px;">
                        <div class="form-group">
                           <label for="hed">Head</label>
                           <select name="hed" id="hed" class="form-control" onchange="loaduPage()" required>
                              <option value="">Select</option>
                              <option value="1">Supplier</option>
                              <option value="2">Vendor</option>
                              <option value="3">Transporter</option>
                           </select>
                        </div>
                     </div>
                     <div class="col-md-1">
                        <div class="form-group">
                           <label for="ddt">Return Date</label>
                           <input type="text" name="ddt" id="ddt" class="form-control" value="<?php echo $edt; ?>">
                        </div>
                     </div>
                     <div class="col-md-2">
                        <div class="form-group">
                           <label for="enteredby">Entered By</label>
                           <input type="text" name="enteredby" id="enteredby" class="form-control" readonly value="<?php echo $cnnn; ?>">
                           <input type="hidden" name="empcode" id="empcode" value="<?= $empid ?>">
                        </div>
                     </div>
                  </div>
                  <div class="col-md-12" style="padding-left: 0px;">
                     <div id="loadtbs"></div>
                  </div>
                  <div class="col-md-12" id="errordiv" style="display:none;" align="center">
                     <strong style="color:red;font-size: 14px;" id="errormsg"></strong>
                  </div>
               </form>
               <p style="padding-top:20px;">&nbsp;</p>
            </div><!-- /.row -->
         </section>
      </div>
      <!-- /#page-wrapper -->
      <?php require_once('../footer.php'); ?>
   </div>
   <!-- /#wrapper -->

   <!-- Metis Menu Plugin JavaScript -->
   <script src="../js/metisMenu.min.js"></script>
   <!-- Custom Theme JavaScript -->
   <script src="../js/startmin.js"></script>

</body>

</html>