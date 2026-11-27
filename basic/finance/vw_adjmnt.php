<?php
require_once('../auth.php');
require_once('../config.php');
require_once('function.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
include('../workflownotif.php');
$finalApprovers = ['1', '12', '42'];

$adjid = $_GET['id'];
$loggedin_empid = $_SESSION['ERP_SESS_ID'];
$referrer = basename($_SERVER['HTTP_REFERER']);
$result = mysqli_query($con, "select * from adjustment_entry where id='$adjid'");
while ($fetchp = mysqli_fetch_object($result)) {
   $adj_no = $fetchp->adj_no;
   if ($adj_no == "") $adj_no = "XXXXXXXX";
   $entry_date = $fetchp->entry_date;
   $enterby = $fetchp->enterby;
   $status = $fetchp->status;
   $empcode = $fetchp->empcode;
   $doc_path = $fetchp->doc_path;
   $currdate = $fetchp->currdate;
   $org_id = $fetchp->org_id;
   $descp = $fetchp->descp;
   $approved_by = $fetchp->approved_by;
   $approval_desc = $fetchp->approval_desc;
   $approval_date = $fetchp->approval_date;
   $fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $approved_by);
   if ($status == 0) $status_name = "<strong style='color:orange;'>Pending</strong>";
   else if ($status == 3) {
      $status_name = "<strong style='color:yellowgreen;'>Initially Approved</strong>";
      $approval_desc = $fetchp->in_app_desc;
      $fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $fetchp->in_app_by);
      $approval_date = $fetchp->in_app_date;
   } else if ($status == 1) {
      $status_name = "<strong style='color:green;'>Approved</strong>";
      //$status_name="<strong style='color:yellowgreen;'>Initially Approved</strong>";
      $in_approval_desc = $fetchp->in_app_desc;
      $in_fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $fetchp->in_app_by);
      $in_approval_date = $fetchp->in_app_date;
   } else if ($status == 2) {
      $status_name = "<strong style='color:red;'>Cancelled</strong>";
      if ($fetchp->approved_by == '' || $fetchp->approved_by == NULL) {
         $approval_desc = $fetchp->in_app_desc;
         $fullname = getDtls($con, 'fullname', 'mstr_emp', 'id', $fetchp->in_app_by);
         $approval_date = $fetchp->in_app_date;
      }
   }
}
$org = getDtls($con, 'organisation', 'prj_organisation', 'id', $org_id);


if (isset($_POST['submitapp'])) {
   $approved_by = $loggedin_empid;
   $referrer = $_POST['referrer'];
   $adjid = $_POST['adjid'];
   $approval_desc = $_POST['app_desc'];
   $approval_date = date('Y-m-d');

   $empcode = $db->shownamefromidAlt("empcode", "adjustment_entry", "id='$adjid'");

   //=========update adj no===============
   $adjcntqry = mysqli_query($con, "SELECT COUNT(adj_no) as adjcnt FROM adjustment_entry WHERE adj_no IS NOT NULL AND adj_no!=''");
   $adjcntrec = $adjcntqry->fetch_object();
   $adjcnt = $adjcntrec->adjcnt;
   //$creditnocount=$db->shownamefromidAlt("COUNT(creditnote_no)","credit_notes","creditnote_no IS NOT NULL AND creditnote_no!=''");
   $nextadjcnt = $adjcnt + 1;
   $adj_no = "AE" . sprintf('%08d', $nextadjcnt);
   $adj_updated = date("Y-m-d H:i:s");
   $adjupdtqry = mysqli_query($con, "UPDATE adjustment_entry SET approved_by=$approved_by,approval_desc='$approval_desc',approval_date='$approval_date',adj_no='$adj_no',updated='$adj_updated',status=1 WHERE id='$adjid'") or die(mysqli_error($con));
   if ($adjupdtqry) {
      //=========Work Flow Notification============
      $created_on = date('Y-m-d H:i:s');
      $page_url = "finance/vw_adjmnt.php?id=$adjid";
      $type_name = "Adjustment Entry";
      $msg = $type_name . " ($adj_no) is successfully Approved.";
      $apprv_id = $empcode;
      saveNotice($con, $adjid, $type_name, '', $page_url, '', $msg, $apprv_id, $loggedin_empid, $created_on);
      //=========Work Flow Notification============

      if ($referrer == "pendingapprovals.php") { ?>
         <script>
            alert("Adjustment Entry Approved Successfully");
            window.location.replace("../approvals/pendingapprovals.php");
         </script>
      <?php } else { ?>
         <script type="text/javascript">
            alert("Adjustment Entry Approved Successfully");
            window.location.replace("adjs_list.php");
            //history.go(-1);
         </script>
      <?php }
   } else {
      ?>
      <script type="text/javascript">
         alert("! Failed to Approve Adjustment Entry");
      </script>
   <?php
   }
   //=========update adj no===============
} else if (isset($_POST['submitcncl'])) {
   $approved_by = $loggedin_empid;
   //$referrer=$_POST['referrer'];
   $adjid = $_POST['adjid'];
   $approval_desc = $_POST['app_desc'];
   $approval_date = date('Y-m-d');
   $adj_updated = date("Y-m-d H:i:s");

   $adjupdtqry = mysqli_query($con, "UPDATE adjustment_entry SET approved_by=$approved_by,approval_desc='$approval_desc',approval_date='$approval_date',updated='$adj_updated',status=2 WHERE id='$adjid'") or die(mysqli_error($con));
   if ($adjupdtqry) {

      //=========Work Flow Notification============
      $created_on = date('Y-m-d H:i:s');
      $page_url = "finance/vw_adjmnt.php?id=$adjid";
      $type_name = "Adjustment Entry";
      $msg = $type_name . " is Cancelled.";
      $apprv_id = $empcode;
      saveNotice($con, $adjid, $type_name, '', $page_url, '', $msg, $apprv_id, $loggedin_empid, $created_on);
      //=========Work Flow Notification============

   ?>
      <script type="text/javascript">
         alert("Adjustment Entry Cancelled Successfully");
         window.location.replace("adjs_list.php");
      </script>
   <?php } else { ?>
      <script type="text/javascript">
         alert("! Failed to Cancel Adjustment Entry");
      </script>
      <?php }
} else if (isset($_POST['submitINapp'])) {
   $approved_by = $loggedin_empid;
   $referrer = $_POST['referrer'];
   $adjid = $_POST['adjid'];
   $approval_desc = $_POST['app_desc'];
   $approval_date = date('Y-m-d');

   //$empcode=$db->shownamefromidAlt("empcode","adjustment_entry","id='$adjid'");

   $adj_updated = date("Y-m-d H:i:s");
   $adjupdtqry = mysqli_query($con, "UPDATE adjustment_entry SET in_app_by=$approved_by,in_app_desc='$approval_desc',in_app_date='$approval_date',updated='$adj_updated',status=3 WHERE id='$adjid'") or die(mysqli_error($con));
   if ($adjupdtqry) {
      //=========Work Flow Notification============
      $created_on = date('Y-m-d H:i:s');
      $page_url = "finance/vw_adjmnt.php?id=$adjid";
      $type_name = "Adjustment Entry";
      $msg = $type_name . " is pending for Approval.";
    //   $apprv_id = 1; //kksir
      $finalApprovers = ['1', '12', '42'];  //Did this Sreedhar on 29-07-24
      foreach ($finalApprovers as $apprv_id) {
        saveNotice($con, $adjid, $type_name, '', $page_url, '', $msg, $apprv_id, $loggedin_empid, $created_on);
      }
      //=========Work Flow Notification============

      if ($referrer == "pendingapprovals.php") { ?>
         <script>
            alert("Adjustment Entry is Initially Approved");
            window.location.replace("../approvals/pendingapprovals.php");
         </script>
      <?php } else { ?>
         <script type="text/javascript">
            alert("Adjustment Entry is Initially Approved");
            window.location.replace("adjs_list.php");
            //history.go(-1);
         </script>
      <?php }
   } else {
      ?>
      <script type="text/javascript">
         alert("! Failed to Initial Approve Adjustment Entry");
      </script>
   <?php
   }
   //=========update adj no===============
} else if (isset($_POST['submitINcncl'])) {
   $approved_by = $loggedin_empid;
   //$referrer=$_POST['referrer'];
   $adjid = $_POST['adjid'];
   $approval_desc = $_POST['app_desc'];
   $approval_date = date('Y-m-d');
   $adj_updated = date("Y-m-d H:i:s");

   $adjupdtqry = mysqli_query($con, "UPDATE adjustment_entry SET in_app_by=$approved_by,in_app_desc='$approval_desc',in_app_date='$approval_date',updated='$adj_updated',status=2 WHERE id='$adjid'") or die(mysqli_error($con));
   if ($adjupdtqry) {

      //=========Work Flow Notification============
      $created_on = date('Y-m-d H:i:s');
      $page_url = "finance/vw_adjmnt.php?id=$adjid";
      $type_name = "Adjustment Entry";
      $msg = $type_name . " is Cancelled.";
      $apprv_id = $empcode;
      saveNotice($con, $adjid, $type_name, '', $page_url, '', $msg, $apprv_id, $loggedin_empid, $created_on);
      //=========Work Flow Notification============

   ?>
      <script type="text/javascript">
         alert("Adjustment Entry Cancelled Successfully");
         window.location.replace("adjs_list.php");
      </script>
   <?php } else { ?>
      <script type="text/javascript">
         alert("! Failed to Cancel Adjustment Entry");
      </script>
<?php }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <title>Adjustment Entry Details : Suryam Group</title>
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
   <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
   <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
   <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.../../js/1.4.2/respond.min.js"></script>
      <![endif]-->
   <!-- jQuery -->
   <script src="../js/jquery.min.js"></script>
   <!-- Bootstrap Core JavaScript -->
   <script src="../js/bootstrap.min.js"></script>
   <link rel="shortcut icon" href="images/favicon.png" />
   <!--Clock-->
   <script src="../js/clock.js" type="text/javascript"></script>
   <!--//Clock-->
   <style type="text/css">
      .table-bordered {
         border: 1px solid #999797;
      }

      .table-bordered>tbody>tr>td,
      .table-bordered>tbody>tr>th,
      .table-bordered>tfoot>tr>td,
      .table-bordered>tfoot>tr>th,
      .table-bordered>thead>tr>td,
      .table-bordered>thead>tr>th {
         border: 1px solid #999797;
      }
   </style>
   <script>
      $(document).ready(function() {
         startclock();
      })
   </script>
   <!-- <style>
         #disp th{
         text-align: center;
         }
      </style> -->
</head>

<body>
   <div id="wrapper">
      <!-- Navigation -->
      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
         <?php require_once('../header.php'); // include Header Portion 
         ?>
         <?php require_once('../menu.php'); // include Menu Portion 
         ?>
      </nav>
      <div id="page-wrapper">
         <section class="top-sec">
            <div class="row mb-2">
               <div class="alert">
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                     <h4 class="fw-bolder">Adjustment Entry Details</h4>
                  </div>
                  <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                     <div class="text-right">
                        <a class="btn btn-warning" onClick='javascript:history.go(-1)' href="#">Back</a>
                     </div>
                  </div>
               </div>
            </div>

            <?php
            ?>
            <div class="row">

               <div class="well">

                  <div class="border m-1 p-1">
                     <div class="form-row">
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="invno">Entry No. : </label>
                              <?php echo $adj_no; ?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="invno">Entry Date : </label>
                              <?php echo $entry_date; ?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="invno">Entry By : </label>
                              <?php echo $enterby; ?>
                           </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="invno">Created Date : </label>
                              <?php echo $currdate; ?>
                           </div>
                        </div>
                     </div>
                     <div class="form-row">
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="invno">Organisation : </label>
                              <?php echo $org; ?>
                           </div>
                        </div>
                        <?php if ($doc_path != '') { ?>
                           <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                              <div class="form-group">
                                 <label for="invno">Attachment : </label>
                                 <a href="<?= $doc_path ?>" style="text-decoration: none;" target="_blank">Document</a>
                              </div>
                           </div>
                        <?php } ?>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                           <div class="form-group">
                              <label for="invno">Status : </label>
                              <?= $status_name ?>
                           </div>
                        </div>
                        <!-- <div class="col-lg-10">              
                              <div class="form-group">
                                 <label for="invno">Description : </label>
                                 <?php //echo $descp; 
                                 ?>
                              </div>
                              </div>  -->
                     </div>
                  </div>
                  <div class="clearfix"></div>
                  <div class="table-responsive">
                     <!-- <legend><h5><b><u>Voucher Details:-</u></b></h5></legend> -->
                     <table class="table table-bordered table-hover">
                        <thead>
                           <tr id="disp" class="bg-dark">
                              <th class="text-center">Sl. No</th>
                              <th class="text-center">Debit/Credit</th>
                              <th class="text-center">Invoice Type</th>
                              <th class="text-center">Name</th>
                              <th class="text-center">Debit</th>
                              <th class="text-center">Credit</th>
                           </tr>
                        </thead>
                        <tbody>
                           <?php
                           $i = 1;
                           $totam = 0;
                           $totls = 0;

                           $result = mysqli_query($con, "select * from adjustment_entry_details where adj_id='$adjid'");
                           while ($fetchp = mysqli_fetch_object($result)) {
                              $idd = $fetchp->id;
                              $dc_typ = $fetchp->dc_typ;
                              $inv_typ = $fetchp->inv_typ;
                              $nm = $fetchp->nm;
                              $dbt = $fetchp->dbt;
                              $crdt = $fetchp->crdt;
                              $nm = $fetchp->nm;

                              if ($dc_typ == '1') $ivv = "Debit";
                              else $ivv = "Credit";
                              $getbmsqr = mysqli_query($con, "Select * FROM `fin_grouping_subtype`  where id='$inv_typ' AND `status`='1'");
                              while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                 $id = $fthbms->id;
                                 $subtypenm = $fthbms->subtypenm;
                                 $lnkwith = $fthbms->lnkwith;
                                 $col_nm = $fthbms->col_nm;
                              }
                              if ($col_nm != '') {
                                 $qury = mysqli_query($con, "select id,$col_nm from $lnkwith where id='$nm'");
                                 while ($row = mysqli_fetch_object($qury)) {
                                    $col_nms = $row->$col_nm;
                                 }
                              } else $col_nms = "NA";
                              $totam += $dbt;
                              $totls += $crdt;
                           ?>
                              <tr class="bg-org">
                                 <td align="center"><?php echo $i; ?></td>
                                 <td align="center"><?php echo $ivv; ?></td>
                                 <td align="center"><?php echo $subtypenm; ?></td>
                                 <td align="center">
                                    <?php //echo $col_nms; 
                                    ?>
                                    <?php
                                    /******coded by puja 03-06-23 start*******/
                                    $trans_for1 = $fetchp->trans_for;
                                    if ($inv_typ == 12 && $trans_for1 == 2) {
                                       $trans_for = 'RESCO';
                                       $prj = $fetchp->prj;
                                       $subprj = $fetchp->subprj;
                                       $unit = $fetchp->unit;
                                       /* get project name*/
                                       $get_prj = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE id='$prj' ");
                                       $fthprj = mysqli_fetch_object($get_prj);
                                       $project_name = $fthprj->pname;
                                       /* get sub project name*/
                                       $get_subprj = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE id='$subprj' ");
                                       $fth_subprj = mysqli_fetch_object($get_subprj);
                                       $sub_prjname = $fth_subprj->spname;
                                       /* get unit name*/
                                       $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `id`='$unit'");
                                       $ftch_untdtls = mysqli_fetch_object($get_untdtls);
                                       $unit_name = $ftch_untdtls->unitname;
                                       echo $col_nms . " (Client),<br>" . $trans_for . " (Type),<br>" . $project_name . " (Project),<br>" . $sub_prjname . " (Subproject),<br>" . $unit_name . " (Unit)";
                                    ?>
                                       <!-- <ol>
                                          <li><?= $trans_for ?></li>
                                          <li><?= $project_name ?></li>
                                          <li><?= $sub_prjname ?></li>
                                          <li><?= $unit_name ?></li>
                                       </ol> -->
                                    <?php
                                    } else if ($inv_typ == 12 && $trans_for1 == 1) {
                                       $trans_for = 'EPC';
                                       echo $col_nms . " (Client),<br>" . $trans_for . " (Type)";
                                    } else echo $col_nms;
                                    /******coded by puja 03-06-23 end*******/
                                    ?>
                                 </td>
                                 <td align="right"><?php echo $dbt; ?></td>
                                 <td align="right"><?php echo $crdt; ?></td>
                              </tr>
                           <?php
                              $i++;
                           } ?>
                           <tr class="bg-org">
                              <td style="text-align:right;" colspan="4"><strong>TOTAL</strong></td>
                              <td align="right"><?php echo number_format($totam, 2); ?></td>
                              <td align="right"><?php echo number_format($totls, 2); ?></td>
                           </tr>
                        </tbody>
                     </table>
                  </div>
                  <div class="panel panel-default">
                     <div class="panel-heading bg-org">
                        <div class="row">
                           <div class="col-lg-12 col-md-12 col-sm-12">
                              <div class="form-group">
                                 <label for="dtt">Entry Description : </label>
                                 <?= $descp ?>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <?php if ($status == 1) { ?>
                     <div class="panel panel-default">
                        <div class="panel-heading bg-org">
                           <div class="row">
                              <div class="col-lg-12 col-md-12 col-sm-12">
                                 <div class="form-group">
                                    <label for="dtt">Initial Approval Description : </label>
                                    <?= $in_approval_desc ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <div class="alert alert-warning">
                              <strong>Initially Approved By <?= $in_fullname ?> on <?= $in_approval_date ?></strong>.
                           </div>
                        </div>
                     </div>
                     <div class="panel panel-default">
                        <div class="panel-heading bg-org">
                           <div class="row">
                              <div class="col-lg-12 col-md-12 col-sm-12">
                                 <div class="form-group">
                                    <label for="dtt">Approval Description : </label>
                                    <?= $approval_desc ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>

                     <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <div class="alert alert-success">
                              <strong>Approved By <?= $fullname ?> on <?= $approval_date ?></strong>.
                           </div>
                        </div>
                     </div>
                  <?php } else if ($status == 3) { ?>
                     <div class="panel panel-default">
                        <div class="panel-heading bg-org">
                           <div class="row">
                              <div class="col-lg-12 col-md-12 col-sm-12">
                                 <div class="form-group">
                                    <label for="dtt">Initial Approval Description : </label>
                                    <?= $approval_desc ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>

                     <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <div class="alert alert-warning">
                              <strong>Initially Approved By <?= $fullname ?> on <?= $approval_date ?></strong>.
                           </div>
                        </div>
                     </div>
                  <?php } else if ($status == 2) { ?>
                     <div class="panel panel-default">
                        <div class="panel-heading bg-org">
                           <div class="row">
                              <div class="col-lg-12 col-md-12 col-sm-12">
                                 <div class="form-group">
                                    <label for="dtt">Cancel Description : </label>
                                    <?= $approval_desc ?>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <div class="row">
                        <div class="col-lg-12 col-md-12 col-sm-12">
                           <div class="alert alert-danger">
                              <strong>Cancelled By <?= $fullname ?> on <?= $approval_date ?></strong>.
                           </div>
                        </div>
                     </div>
                  <?php }
                  //if($status==3 && $loggedin_empid==584){ //prabodha 

                  if ($status == 3 &&  in_array($loggedin_empid, $finalApprovers)) {  
                  ?>
                     <div class="panel panel-default">
                        <div class="panel-body">
                           <div class="row">
                              <form method="POST" action="">
                                 <div class="col-lg-12">
                                    <div class="form-group">
                                       <label for="dtt"> Approval/ Cancel Description : </label>
                                       <textarea rows="2" class="form-control" id="app_desc" name="app_desc"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-10">
                                    <div id="errordiv" style="display:none;">
                                       <strong id="errormsg" style="color:red;"></strong>
                                    </div>
                                 </div>
                                 <div class="col-lg-1" align="right">
                                    <div class="form-group">
                                       <input type="submit" name="submitcncl" value="Cancel" class="btn btn-danger" onclick="return validatecncl();">
                                    </div>
                                 </div>
                                 <div class="col-lg-1" align="right">
                                    <div class="form-group">
                                       <input type="hidden" name="referrer" value="<?= $referrer ?>">
                                       <input type="hidden" name="adjid" value="<?= $adjid ?>">
                                       <input type="submit" name="submitapp" value="Approve" class="btn btn-success" onclick="return validateapp();">
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  <?php } else if ($status == 0 && $loggedin_empid == 43) { //Samarendra Sangram Singh  
                  ?>
                     <div class="panel panel-default">
                        <div class="panel-body">
                           <div class="row">
                              <form method="POST" action="">
                                 <div class="col-lg-12">
                                    <div class="form-group">
                                       <label for="dtt"> Initial Approval/ Cancel Description : </label>
                                       <textarea rows="2" class="form-control" id="app_desc" name="app_desc"></textarea>
                                    </div>
                                 </div>
                                 <div class="col-lg-10">
                                    <div id="errordiv" style="display:none;">
                                       <strong id="errormsg" style="color:red;"></strong>
                                    </div>
                                 </div>
                                 <div class="col-lg-1" align="right">
                                    <div class="form-group">
                                       <input type="submit" name="submitINcncl" value="Cancel" class="btn btn-danger" onclick="return validatecncl();">
                                    </div>
                                 </div>
                                 <div class="col-lg-1" align="right">
                                    <div class="form-group">
                                       <input type="hidden" name="referrer" value="<?= $referrer ?>">
                                       <input type="hidden" name="adjid" value="<?= $adjid ?>">
                                       <input type="submit" name="submitINapp" value="Approve" class="btn btn-success" onclick="return validateapp();">
                                    </div>
                                 </div>
                              </form>
                           </div>
                        </div>
                     </div>
                  <?php } ?>
               </div>
               <!-- //Body Ends Here -->
            </div>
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

   <script type="text/javascript">
      function validateapp() {
         var app_desc = $("#app_desc").val();
         if (app_desc == "") {
            $("#errormsg").html("Approval/Cancel Description is Mandatory");
            $("#errordiv").show().delay(5000).fadeOut();
            $("#app_desc").focus();
            return false;
         } else {
            var cnfrm = confirm("Are you sure to Approve the Adjustement Entry ?");
            if (cnfrm) {
               return true;
            } else return false;
         }
      }

      function validatecncl() {
         var app_desc = $("#app_desc").val();
         if (app_desc == "") {
            $("#errormsg").html("Approval/Cancel Description is Mandatory");
            $("#errordiv").show().delay(5000).fadeOut();
            $("#app_desc").focus();
            return false;
         } else {
            var cnfrm = confirm("Are you sure to Cancel the Adjustement Entry ?");
            if (cnfrm) {
               return true;
            } else return false;
         }
      }
   </script>
</body>

</html>