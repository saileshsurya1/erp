<?php require_once('../../auth.php'); ?>

<?php require_once('../../config.php'); ?>

<?php include_once('../../workflownotif.php'); ?>

<?php
if (isset($_GET['purpose']) && $_GET['purpose'] == 'Supplier') {
   $query = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name` AS Party_Name, a.`pname`, c.`fullname` 

   FROM `fin_lcr` x

   LEFT JOIN `prj_organisation` y ON x.`org`=y.`id`

   LEFT JOIN `prj_supplier` z ON x.`party`=z.`id`

   LEFT JOIN `prj_project` a ON x.`pr_id`=a.`id`

   LEFT JOIN `mstr_emp` c ON x.`enter_by`=c.`id`

   WHERE x.`status`='1' AND x.`id`='" . $_GET['id'] . "' ");
} else if (isset($_GET['purpose']) && $_GET['purpose'] == 'Vendor') {
   $query = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`vendor_name` AS Party_Name, a.`pname`, c.`fullname` 

   FROM `fin_lcr` x

   LEFT JOIN `prj_organisation` y ON x.`org`=y.`id`

   LEFT JOIN `prj_vendor` z ON x.`party`=z.`id`

   LEFT JOIN `prj_project` a ON x.`pr_id`=a.`id`

   LEFT JOIN `mstr_emp` c ON x.`enter_by`=c.`id`

   WHERE x.`status`='1' AND x.`id`='" . $_GET['id'] . "' ");
} else {
   $query = mysqli_query($con, "SELECT
        x.*,
        y.organisation,
        CASE
            WHEN x.purpose='Supplier' THEN s.supplier_name
            WHEN x.purpose='Vendor' THEN v.vendor_name
        END AS Party_Name,
        a.pname,
        c.fullname
    FROM fin_lcr x
    LEFT JOIN prj_organisation y ON x.org = y.id
    LEFT JOIN prj_supplier s
        ON x.party = s.id AND x.purpose = 'Supplier'
    LEFT JOIN prj_vendor v
        ON x.party = v.id AND x.purpose = 'Vendor'
    LEFT JOIN prj_project a ON x.pr_id = a.id
    LEFT JOIN mstr_emp c ON x.enter_by = c.id
    WHERE x.status='1'
    AND x.id='" . $_GET['id'] . "'");
}



$fetch = mysqli_fetch_object($query);

$lc_request_amnt = mysqli_query($con, "SELECT SUM(amnt) AS req_amnt FROM `fin_lcr_po_dtls` WHERE `lcr_id`='" . $fetch->id . "' ");

$res_lc_request_amnt = mysqli_fetch_object($lc_request_amnt);

?>

<?php

$commhdid = array('1200',"802"); // Commercial Dept Approval IDs

$finempid = array("1", "12", "42", "895"); // 2nd Approval IDs 

$finhdid = array("87", "20", "53");  // 3rd Approval IDs



if (isset($_POST['approve'])) // Add query      

{

   $modify_by = $_SESSION['ERP_SESS_ID'];

   $msge = mysqli_real_escape_string($con, $_POST['msg']);

   $apsts = mysqli_real_escape_string($con, $_POST['apsts']);



   if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) {

      $aprvl_status = "1";

      $recheck_status = "4";

      $hold_status = "7";

      $cancel_status = "10";

      $apprver_id = "1";

      $msg_type = "is pending for second stage approval";
   } else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) {

      $aprvl_status = "2";

      $recheck_status = "5";

      $hold_status = "8";

      $cancel_status = "11";

      $apprver_id = "43";

      $msg_type = "is pending for third stage approval";
   } else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) {

      $aprvl_status = "3";

      $recheck_status = "6";

      $hold_status = "9";

      $cancel_status = "12";
   }



   if ($apsts == 'hold') {

      $insertsql = mysqli_query($con, "INSERT INTO fin_lcr_req_aprv (lc_rq_id, aprvr_stg, aprvr_id, msg) VALUES ('" . $_GET['id'] . "','" . $hold_status . "','" . $modify_by . "','" . $msge . "')");

      $updatesql = mysqli_query($con, "UPDATE  fin_lcr  SET aprv_status='" . $hold_status . "' WHERE  id='" . $_GET['id'] . "' ");

      $msg = "LC Request on Hold ...";



      $notmsg = "Rs." . $res_lc_request_amnt->req_amnt . "LC Request no." . $fetch->lcrno . " for" . $fetch->Party_Name . " of " . $fetch->pname . " hold by " . $_SESSION['ERP_SESS_FULLNAME'];

      sendWfnotification($con, $notmsg, $_GET['id'], "LC Request", $fetch->lcrno, $res_lc_request_amnt->req_amnt, $fetch->created_by, "finance/LC_Processing/lcreqlist.php", $modify_by);
      $url = SITE_URL;
      header("Location: " . $url . "/basic/finance/LC_Processing/lcrequestview.php");
   }

   if ($apsts == 'cancel') {

      $insertsql = mysqli_query($con, "INSERT INTO fin_lcr_req_aprv (lc_rq_id, aprvr_stg, aprvr_id, msg) VALUES ('" . $_GET['id'] . "','" . $cancel_status . "','" . $modify_by . "','" . $msge . "')");

      $updatesql = mysqli_query($con, "UPDATE fin_lcr SET aprv_status='" . $cancel_status . "' WHERE id='" . $_GET['id'] . "' ");

      $msg = "LC Request Cancelled Successfully ...";



      $notmsg = "Rs. " . $res_lc_request_amnt->req_amnt . " LC Request no. " . $fetch->lcrno . " for " . $fetch->Party_Name . " of " . $fetch->pname . " cancelled by " . $_SESSION['ERP_SESS_FULLNAME'];

      sendWfnotification($con, $notmsg, $_GET['id'], "LC Request", $fetch->lcrno, $res_lc_request_amnt->req_amnt, $fetch->created_by, "finance/LC_Processing/lcreqlist.php", $modify_by);
      $url = SITE_URL;
      header("Location: " . $url . "/basic/finance/LC_Processing/lcrequestview.php");
   }



   if ($apsts == 'approve') {

      $insertsql = mysqli_query($con, "INSERT INTO fin_lcr_req_aprv (lc_rq_id, aprvr_stg, aprvr_id, msg) VALUES ('" . $_GET['id'] . "','" . $aprvl_status . "','" . $modify_by . "','" . $msge . "')");

      $updatesql = mysqli_query($con, "UPDATE  fin_lcr  SET  aprv_status='" . $aprvl_status . "' WHERE  id='" . $_GET['id'] . "' ");

      $msg = "Approval done ...";



      $notmsg = "Rs." . $res_lc_request_amnt->req_amnt . " LC Request no." . $fetch->lcrno . " for " . $fetch->Party_Name . " of " . $fetch->pname . " " . $msg_type;

      sendWfnotification($con, $notmsg, $_GET['id'], "LC Request", $fetch->lcrno, $res_lc_request_amnt->req_amnt, $apprver_id, "finance/LC_Processing/lcreqlist.php", $modify_by);
      $url = SITE_URL;
      header("Location: " . $url . "/basic/finance/LC_Processing/lcrequestview.php");
   }

   if ($apsts == 'recheck') {

      $insertsql = mysqli_query($con, "INSERT INTO fin_lcr_req_aprv (lc_rq_id, aprvr_stg, aprvr_id, msg) VALUES ('" . $_GET['id'] . "','" . $recheck_status . "','" . $modify_by . "','" . $msge . "')");

      //$datamove=mysqli_query($con,"DELETE FROM fin_lcr_req_aprv WHERE lc_rq_id='$id' AND aprvr_stg<>'0' ");

      $qweqlqry = mysqli_query($con, "UPDATE  fin_lcr  SET aprv_status='" . $recheck_status . "' WHERE id='" . $_GET['id'] . "' ");



      $notmsg = "Rs." . $res_lc_request_amnt->req_amnt . " LC Request no. " . $fetch->lcrno . " for " . $fetch->Party_Name . " of " . $fetch->pname . " rechecked by " . $_SESSION['ERP_SESS_FULLNAME'];

      sendWfnotification($con, $notmsg, $_GET['id'], "LC Request", $fetch->lcrno, $res_lc_request_amnt->req_amnt, $fetch->created_by, "LC_Processing/lcreqlist.php", $modify_by);
      $url = SITE_URL;
      header("Location: " . $url . "/basic/finance/LC_Processing/lcrequestview.php");
   }
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

   <meta charset="utf-8">

   <meta http-equiv="X-UA-Compatible" content="IE=edge">

   <meta name="viewport" content="width=device-width, initial-scale=1">

   <title>LC Request Details : Suryam Group</title>

   <!-- Bootstrap Core CSS -->

   <link href="../../css/bootstrap.min.css" rel="stylesheet">

   <!-- MetisMenu CSS -->

   <link href="../../css/metisMenu.min.css" rel="stylesheet">

   <!-- Timeline CSS -->

   <link href="../../css/timeline.css" rel="stylesheet">

   <!-- Custom CSS -->

   <link href="../../css/startmin.css" rel="stylesheet">

   <!-- Morris Charts CSS -->

   <link href="../../css/morris.css" rel="stylesheet">

   <!-- Custom Fonts -->

   <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">

   <!-- jQuery -->

   <script src="../../js/jquery.min.js"></script>

   <!-- Bootstrap Core JavaScript -->

   <script src="../../js/bootstrap.min.js"></script>

   <link rel="shortcut icon" href="images/favicon.png" />

   <!--Clock-->

   <script src="../../js/clock.js" type="text/javascript"></script>

   <!--//Clock-->



   <!-- select2 -->

   <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css">

   <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

   <script type="text/javascript" charset="utf8" src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

   <!-- select2 -->



   <script>
      $(document).ready(function() {

         startclock();

      })
   </script>

   <!--Choosen typing select style-->

   <!--     <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>

      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css"> -->



   <script type="text/javascript">
      function calc() {

         //   alert("boom");

         var totalsum = 0;

         $(".sum").each(function()

            {

               totalsum += +$(this).val();

            });

         $("#total_amount").val(totalsum);

      }
   </script>

   <!-- JS CHECK on submit starts ###### -->

   <script>
      // Form Validation

      $(document).ready(function() {

         $("#updatesbmt").click(function()

            {

               var empnm = $("#orgnstn").val();

               // Checking for Blank Fields.

               if (empnm == '') {

                  $('#orgnstn').css("border", "2px solid red");

                  alert("Choose Organisation");

                  $('#orgnstn').focus();

                  return false;

               }

            });

      });
   </script>

   <!-- JS CHECK on submit ends ##### -->

</head>

<body>

   <div id="wrapper">

      <!-- Navigation -->

      <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">

         <?php require_once('../../header.php'); // include Header Portion 
         ?>

         <?php require_once('../../menu.php'); // include Menu Portion 
         ?>

      </nav>

      <script type="text/javascript">
         $(document).ready(function() {

            $("#submit").click(function()

               {

                  var apsts = $("#apsts").val();

                  if (apsts == '')

                  {

                     $('#apsts').css("border", "2px solid #ec1313");

                     alert("Select Status Please");

                     $('#apsts').focus();

                     return false;

                  }

               })

         });
      </script>

      <div id="page-wrapper">

         <section class="top-sec">

            <div class="row">

               <div class="col-lg-12 col-md-12 col-sm-12">

                  <h4 class="page-header alert-success p-3">LC Request View Details</h4>

               </div>

            </div>

            <div class="row">

               <div class="col-lg-10">

                  <h4 class="float-left"><b>Basic Info :-</b></h4>

               </div>

               <div class="col-lg-2">

                  <div class="float-right">

                     <?php if (isset($msg)) { ?>

                        <a href="lcreqlist.php" class="btn btn-warning btn-xs float-right">Back to List</a>

                     <?php } else if ($_GET['pndpg'] == 'pndpg') { ?>

                        <a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/lc_pending/lc_Req_list_apvl.php" class="btn btn-warning btn-xs float-right">Back to List</a>

                     <?php } else { ?>
                        <a href="lcreqlist.php" class="btn btn-warning btn-xs float-right">Back to List</a>
                     <?php } ?>

                  </div>

               </div>

            </div>

            <?php
            if ($_GET['purpose'] == 'Supplier') {
               $query = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`supplier_name` AS Party_Name, a.`pname`, c.`fullname` 

                    FROM `fin_lcr` x

                    LEFT JOIN `prj_organisation` y ON x.`org`=y.`id`

                    LEFT JOIN `prj_supplier` z ON x.`party`=z.`id`

                    LEFT JOIN `prj_project` a ON x.`pr_id`=a.`id`

                    LEFT JOIN `mstr_emp` c ON x.`enter_by`=c.`id`

                    WHERE x.`status`='1' AND x.`id`='" . $_GET['id'] . "' ");
            } else if ($_GET['purpose'] == 'Vendor') {
               $query = mysqli_query($con, "SELECT x.*, y.`organisation`, z.`vendor_name` AS Party_Name, a.`pname`, c.`fullname` 

                    FROM `fin_lcr` x

                    LEFT JOIN `prj_organisation` y ON x.`org`=y.`id`

                    LEFT JOIN `prj_vendor` z ON x.`party`=z.`id`

                    LEFT JOIN `prj_project` a ON x.`pr_id`=a.`id`

                    LEFT JOIN `mstr_emp` c ON x.`enter_by`=c.`id`

                    WHERE x.`status`='1' AND x.`id`='" . $_GET['id'] . "' ");
            }


            $fetch = mysqli_fetch_object($query);

            ?>

            <div class="row">

               <?php if (isset($msg)) {
                  echo "<i style=color:#33D15B;>" . $msg . "</i>";
               } ?>

               <div class="col-lg-12 col-md-12 col-sm-12">

                  <div class="panel-body">

                     <div class="table-responsive">

                        <div class="col-lg-12">

                           <h5 class="ps-3 border-bottom mb-2 fw-bolder py-2"><?php echo $fetch->organisation; ?></h5>
                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                              <div class="form-group">

                                 <label>LC Request No :</label>

                                 <span style="color:blue;font-weight:600"><?php echo $fetch->lcrno; ?></span>

                              </div>

                           </div>

                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                              <div class="form-group">

                                 <label>Project :</label>

                                 <?php echo $fetch->pname; ?>

                              </div>

                           </div>

                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                              <div class="form-group">

                                 <label>Purpose :</label>

                                 <?php echo $fetch->purpose; ?>

                              </div>

                           </div>

                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                              <div class="form-group">

                                 <label>Supplier Name :</label>

                                 <?php echo $fetch->Party_Name; ?>

                              </div>

                           </div>

                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                              <div class="form-group">

                                 <label>Credit Days :</label>

                                 <?php echo $fetch->cday; ?>

                              </div>

                           </div>

                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                              <div class="form-group">

                                 <label>Expected Supply Date :</label>

                                 <?php echo $fetch->esd; ?>

                              </div>

                           </div>

                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                              <div class="form-group">

                                 <label>Expected Expire Date :</label>

                                 <?php echo $fetch->eed; ?>

                              </div>

                           </div>

                           <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                              <div class="form-group">

                                 <label>Status :</label>

                                 <?php

                                 if ($fetch->aprv_status == '0') {

                                    $status = 'Raised';

                                    $color = 'color:brown';
                                 }



                                 if ($fetch->aprv_status == '1') {

                                    $status = '1st Stage Approved';

                                    $color = 'color:blue';
                                 }



                                 if ($fetch->aprv_status == '2') {

                                    $status = '2nd Stage Approved';

                                    $color = 'color:aqua';
                                 }



                                 if ($fetch->aprv_status == '3') {

                                    $status = '3rd Stage Approved';

                                    $color = 'color:green';
                                 }



                                 if ($fetch->aprv_status == '4') {

                                    $status = '1st Stage Recheck';

                                    $color = 'color:#ff8100';
                                 }



                                 if ($fetch->aprv_status == '5') {

                                    $status = '2nd Stage Recheck';

                                    $color = 'color:#ff8100';
                                 }



                                 if ($fetch->aprv_status == '6') {

                                    $status = '3rd Stage Recheck';

                                    $color = 'color:#ff8100';
                                 }



                                 if ($fetch->aprv_status == '7') {

                                    $status = '1st Stage Hold';

                                    $color = 'color:#ff005e';
                                 }



                                 if ($fetch->aprv_status == '8') {

                                    $status = '2nd Stage Hold';

                                    $color = 'color:#ff005e';
                                 }



                                 if ($fetch->aprv_status == '9') {

                                    $status = '3rd Stage Hold';

                                    $color = 'color:#ff005e';
                                 }



                                 if ($fetch->aprv_status == '10') {

                                    $status = '1st Stage Cancelled';

                                    $color = 'color:red';
                                 }



                                 if ($fetch->aprv_status == '11') {

                                    $status = '2nd Stage Cancelled';

                                    $color = 'color:red';
                                 }



                                 if ($fetch->aprv_status == '12') {

                                    $status = '3rd Stage Cancelled';

                                    $color = 'color:red';
                                 }

                                 echo "<span style='" . $color . "'><b>" . $status . "</b></span>";

                                 ?>

                              </div>

                           </div>

                        </div>
                        <?php if ($_GET['purpose'] == 'Supplier') { ?>
                           <div class="col-lg-12">

                              <h5><b>PO Details: </b></h5>

                              <div class="col-lg-6">

                                 <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">

                                    <thead>

                                       <tr>

                                          <th style="text-align: center;">PO No.</th>

                                          <th style="text-align: center;">Amount</th>
                                          <th style="text-align: center;">Sub Project</th>

                                       </tr>

                                    </thead>

                                    <tbody>

                                       <?php

                                       $ttlpramnt = 0;
                                       $sqlquery = mysqli_query($con, "SELECT x.*, y.`po_no` as ponoorginal ,y.`id` as poid , y.`sp_id`

                                            FROM `fin_lcr_po_dtls` x

                                            LEFT JOIN `prj_po_order` y ON x.`po_no`=y.`id`

                                            WHERE x.`status`='1' and x.`lcr_id`='" . $_GET['id'] . "'  ");

                                       while ($data = mysqli_fetch_object($sqlquery)) { ?>

                                          <tr>

                                             <td class="openpomodal" data-toggle="modal" data-target="#poopenmodal" data-poid="<?php echo $data->poid; ?>" style="color:#0000FF; cursor:pointer; font-size:12px;font-weight:800">

                                                <?php echo $data->ponoorginal;

                                                ?>

                                             </td>

                                             <td style="text-align: center;">

                                                <?php echo $data->amnt;

                                                ?>

                                             </td>
                                             <td style="text-align: center;">
                                                <?php
                                                $sql_sub_prj =  mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE id='" . $data->sp_id . "' ");
                                                $fetch_sub_prj = mysqli_fetch_object($sql_sub_prj);

                                                echo $fetch_sub_prj->spname;
                                                ?>
                                             </td>

                                          </tr>

                                       <?php } ?>

                                    </tbody>

                                 </table>

                              </div>

                           </div>
                        <?php } else if ($_GET['purpose'] == 'Vendor') { ?>
                           <!---->
                           <div class="col-lg-12">

                              <h5><b>JOB Order Details: </b></h5>

                              <div class="col-lg-6">

                                 <table id="dlrtbl" class="table table-striped table-hover table-bordered" width="100%">

                                    <thead>

                                       <tr>

                                          <th style="text-align: center;">JO No.</th>

                                          <th style="text-align: center;">Amount</th>

                                       </tr>

                                    </thead>

                                    <tbody>

                                       <?php

                                       $ttlpramnt = 0;
                                       $sqlquery = mysqli_query($con, "SELECT x.po_no,x.amnt, x.lcr_id, y.jon AS jobnorginal,y.id as joid FROM fin_lcr_po_dtls AS x LEFT JOIN prj_joborder_req AS y ON x.po_no = y.id WHERE x.status = '1' AND x.lcr_id = '" . $_GET['id'] . "'  ");

                                       while ($data = mysqli_fetch_object($sqlquery)) { ?>

                                          <tr>

                                             <td style="color:#0000FF; cursor:pointer; font-size:12px;font-weight:800">

                                                <?php echo $data->jobnorginal;

                                                ?>

                                             </td>

                                             <td style="text-align: center;">

                                                <?php echo $data->amnt;

                                                ?>

                                             </td>

                                          </tr>

                                       <?php } ?>

                                    </tbody>

                                 </table>

                              </div>

                           </div>
                           <!---->
                        <?php } ?>
                        <div class="col-lg-12">

                           <h5><b>Other Terms Details: </b></h5>

                           <div class="col-lg-3">

                              <table id="dlrtbl" class="table table-striped table-hover table-bordered">

                                 <thead>

                                    <tr>

                                       <th>Other Terms</th>

                                    </tr>

                                 </thead>

                                 <tbody>

                                    <?php

                                    $ttlpramnt = 0;

                                    $sqlquery = mysqli_query($con, "SELECT * FROM `fin_lcr_other_terms` WHERE lcr_id='" . $_GET['id'] . "'  ");



                                    while ($data = mysqli_fetch_object($sqlquery)) {

                                    ?>

                                       <tr>

                                          <td><?php echo $data->txt; ?></td>

                                       </tr>

                                    <?php } ?>

                                 </tbody>

                              </table>

                           </div>

                        </div>

                     </div>

                     <div class="col-lg-12 col-md-12">

                        <h5><b>Approval Details: </b></h5>

                        <div class="table-responsive">

                           <table class="table table-bordered">

                              <thead>

                                 <tr>

                                    <th>Date:</th>

                                    <th>Approval Stage Status</th>

                                    <th>Approved By</th>

                                    <th>Message</th>

                                 </tr>

                              </thead>

                              <tbody>

                                 <?php

                                 $ttlpramnt = 0;



                                 $sqlquery = mysqli_query($con, "SELECT x.* , y.`fullname` 

                                         FROM `fin_lcr_req_aprv` x 

                                         LEFT JOIN mstr_emp y ON x.`aprvr_id`=y.`id`

                                         WHERE x.`lc_rq_id`='" . $_GET['id'] . "' order by x.`id` desc");

                                 if ($sqlquery->num_rows > 0) {

                                    while ($data = mysqli_fetch_object($sqlquery)) {

                                 ?>

                                       <tr>

                                          <td><?php echo $data->updated_on; ?></td>

                                          <td>

                                             <?php

                                             if ($data->aprvr_stg == '0') {

                                                $status = 'Raised';

                                                $color = 'color:brown';
                                             }



                                             if ($data->aprvr_stg == '1') {

                                                $status = '1st Stage Approved';

                                                $color = 'color:blue';
                                             }



                                             if ($data->aprvr_stg == '2') {

                                                $status = '2nd Stage Approved';

                                                $color = 'color:aqua';
                                             }



                                             if ($data->aprvr_stg == '3') {

                                                $status = '3rd Stage Approved';

                                                $color = 'color:green';
                                             }



                                             if ($data->aprvr_stg == '4') {

                                                $status = '1st Stage Recheck';

                                                $color = 'color:#ff8100';
                                             }



                                             if ($data->aprvr_stg == '5') {

                                                $status = '2nd Stage Recheck';

                                                $color = 'color:#ff8100';
                                             }



                                             if ($data->aprvr_stg == '6') {

                                                $status = '3rd Stage Recheck';

                                                $color = 'color:#ff8100';
                                             }



                                             if ($data->aprvr_stg == '7') {

                                                $status = '1st Stage Hold';

                                                $color = 'color:#ff005e';
                                             }



                                             if ($data->aprvr_stg == '8') {

                                                $status = '2nd Stage Hold';

                                                $color = 'color:#ff005e';
                                             }



                                             if ($data->aprvr_stg == '9') {

                                                $status = '3rd Stage Hold';

                                                $color = 'color:#ff005e';
                                             }



                                             if ($data->aprvr_stg == '10') {

                                                $status = '1st Stage Cancelled';

                                                $color = 'color:red';
                                             }



                                             if ($data->aprvr_stg == '11') {

                                                $status = '2nd Stage Cancelled';

                                                $color = 'color:red';
                                             }



                                             if ($data->aprvr_stg == '12') {

                                                $status = '3rd Stage Cancelled';

                                                $color = 'color:red';
                                             }

                                             echo "<span style='" . $color . "'><b>" . $status . "</b></span>";

                                             ?>

                                          </td>

                                          <td><?php echo $data->fullname; ?></td>

                                          <td><?php echo $data->msg; ?></td>

                                       </tr>

                                    <?php

                                    }
                                 } else {

                                    ?>

                                    <tr>

                                       <td colspan='4'>No Records Found</td>

                                    </tr>

                                 <?php

                                 }

                                 ?>

                              </tbody>

                           </table>

                        </div>

                     </div>

                     <!-- only when approval needed ... !!! -->

                     <?php

                     // if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)) 

                     // {

                     //   $aprvl_status= '0';

                     // }

                     // else if (in_array($_SESSION['ERP_SESS_ID'], $finempid)) 

                     // {

                     //   $aprvl_status= '1';

                     // }

                     // else if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)) 

                     // {

                     //   $aprvl_status= '2' ;

                     // }



                     // $aprvlstg=$fetch->aprv_status;

                     //   echo '<pre>';
                     //     print_r($commhdid);
                     //     echo '</pre>';

                     if (in_array($_SESSION['ERP_SESS_ID'], $commhdid)  && ($fetch->aprv_status == '0' || $fetch->aprv_status == '7')) {

                     ?>

                        <form name="form" method="POST" class="forms-sample">

                           <legend>

                              <h5><b>Update LC Request Status:</b></h5>

                           </legend>

                           <div class="col-lg-12">

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="ltr_ctg_nm">Update Status :</label>

                                    <select class="form-control select2" name="apsts" id="apsts">

                                       <option value="">---SELECT STATUS---</option>

                                       <option value="approve">Approve</option>

                                       <option value="recheck">Recheck</option>

                                       <option value="cancel">Cancel</option>

                                       <option value="hold">Hold</option>

                                    </select>

                                 </div>

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="ltr_ctg_nm">Add Message :</label>

                                    <textarea name="msg" id="msg" class="form-control" rows="1" cols="40" placeholder=" description of expenses" style="resize:none" required></textarea>

                                    <input type="hidden" name="asgnid" id="asgnid" value="<?php echo $asgnid; ?>">

                                    <input type="hidden" name="chq_rq_id" id="chq_rq_id" value="<?php echo $chq_rq_id; ?>">

                                 </div>

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <input type="submit" name="approve" id="submit" value="APPR0VE" class="btn btn-success" style="margin-top:20px">

                                 </div>

                              </div>

                           </div>

                        </form>

                     <?php

                     }



                     if (in_array($_SESSION['ERP_SESS_ID'], $finempid)  && ($fetch->aprv_status == '1' || $fetch->aprv_status == '8')) {

                     ?>

                        <form name="form" method="POST" class="forms-sample">

                           <legend>

                              <h5><b>Update LC Request Status:</b></h5>

                           </legend>

                           <div class="col-lg-12">

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="ltr_ctg_nm">Update Status :</label>

                                    <select class="form-control select2" name="apsts" id="apsts">

                                       <option value="">---SELECT STATUS---</option>

                                       <option value="approve">Approve</option>

                                       <option value="recheck">Recheck</option>

                                       <option value="cancel">Cancel</option>

                                       <option value="hold">Hold</option>

                                    </select>

                                 </div>

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="ltr_ctg_nm">Add Message :</label>

                                    <textarea name="msg" id="msg" class="form-control" rows="1" cols="40" placeholder=" description of expenses" style="resize:none" required></textarea>

                                    <input type="hidden" name="asgnid" id="asgnid" value="<?php echo $asgnid; ?>">

                                    <input type="hidden" name="chq_rq_id" id="chq_rq_id" value="<?php echo $chq_rq_id; ?>">

                                 </div>

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <input type="submit" name="approve" id="submit" value="APPR0VE" class="btn btn-success" style="margin-top:20px">

                                 </div>

                              </div>

                           </div>

                        </form>

                     <?php

                     }



                     if (in_array($_SESSION['ERP_SESS_ID'], $finhdid)  && ($fetch->aprv_status == '2' || $fetch->aprv_status == '9')) {

                     ?>

                        <form name="form" method="POST" class="forms-sample">

                           <legend>

                              <h5><b>Update LC Request Status:</b></h5>

                           </legend>

                           <div class="col-lg-12">

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="ltr_ctg_nm">Update Status :</label>

                                    <select class="form-control select2" name="apsts" id="apsts">

                                       <option value="">---SELECT STATUS---</option>

                                       <option value="approve">Approve</option>

                                       <option value="recheck">Recheck</option>

                                       <option value="cancel">Cancel</option>

                                       <option value="hold">Hold</option>

                                    </select>

                                 </div>

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <label for="ltr_ctg_nm">Add Message :</label>

                                    <textarea name="msg" id="msg" class="form-control" rows="1" cols="40" placeholder=" description of expenses" style="resize:none" required></textarea>

                                    <input type="hidden" name="asgnid" id="asgnid" value="<?php echo $asgnid; ?>">

                                    <input type="hidden" name="chq_rq_id" id="chq_rq_id" value="<?php echo $chq_rq_id; ?>">

                                 </div>

                              </div>

                              <div class="col-lg-4">

                                 <div class="form-group">

                                    <input type="submit" name="approve" id="submit" value="APPR0VE" class="btn btn-success" style="margin-top:20px">

                                 </div>

                              </div>

                           </div>

                        </form>

                     <?php

                     }

                     ?>

                  </div>

                  <!-- /.table-responsive -->

               </div>

               <!-- /.panel-body --><!--  -->

            </div>

            <!-- /.panel -->
            <div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">
               <!--- today changed sreedhar--->
               <div class="modal-dialog">
                  <div class="modal-content">
                     <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title" id="po_Details">PO Details</h4>
                     </div>
                     <div class="modal-body">
                        <div class="loader">
                           Your request is processing.....please wait
                        </div>
                     </div>
                     <div class="modal-footer">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                     </div>
                  </div>
               </div>
            </div>

         </section>

      </div>

      <!-- //Body Ends Here -->

   </div>

   <!-- /.row -->

   </div>

   <!-- /#page-wrapper -->

   <?php require_once('../../footer.php'); ?>

   </div>

   <!-- /#wrapper -->

   <!-- #################################################### -->

   <script type="text/javascript">
      $(function() {

         $('.select2').select2();

         //$("#apsts").chosen();

         //$("#isuebnk").chosen();

         //$("#subproj").chosen();

      });
   </script>

   <!-- Metis Menu Plugin JavaScript -->

   <script src="../../js/metisMenu.min.js"></script>

   <!-- Custom Theme JavaScript -->

   <script src="../../js/startmin.js"></script>
   <script>
      $('.openpomodal').on('click', function() {
         var poid = $(this).data("poid");
         $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
            data: {
               poid: poid
            },
            cache: false,
            beforeSend: function() {
               $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(html) {
               $("#poopenmodal").find(".modal-body").empty();
               $("#poopenmodal").find(".modal-body").append(html);
            },
         });
      });
   </script>
</body>

</html>