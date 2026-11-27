<?php
require_once('../auth.php');
require_once('../config.php');
include "dbFunctions.php";
$db = new Dbfunctions($con);
$edt = date('Y-m-d');
$edt_b41month = date('Y-m-d', strtotime('-30 day', strtotime($edt)));
$cy = date('Y');
//$empid = $_SESSION['ERP_SESS_ID'];
//print_r($_POST);

if (isset($_POST['fromdt']) && $_POST['fromdt'] != '' && isset($_POST['todt']) && $_POST['todt'] != '') {
   $fromdt = $_POST['fromdt'];
   $todt = $_POST['todt'];
} else {
   $fromdt = $edt_b41month;
   $todt = $edt;
}
$dtstmt = "AND return_date BETWEEN '$fromdt' AND '$todt'";
if (isset($_POST['srch_org_id']) && $_POST['srch_org_id'] != '') {
   $srch_org_id = $_POST['srch_org_id'];
   $orgstmt = "AND org_id=$srch_org_id";
} else $orgstmt = "";

if (isset($_POST['srch_status']) && $_POST['srch_status'] != '') {
   $srch_status = $_POST['srch_status'];
   $stsstmt = "AND status=$srch_status";
} else $stsstmt = "";

if (isset($_POST['srch_head']) && $_POST['srch_head'] != '') {
   $custstyle = "";
   $srch_head = $_POST['srch_head'];
   $headstmt = "AND user_type=$srch_head";
   if ($srch_head == 1) {
      $usertypename = "Supplier";
      $usersres = $db->getRecordsfromDatabase("id,supplier_name AS username", "prj_supplier", "id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt $headstmt $stsstmt GROUP BY user_id)", "supplier_name ASC", "");
   } else if ($srch_head == 2) {
      $usertypename = "Vendor";
      $usersres = $db->getRecordsfromDatabase("id,vendor_name AS username", "prj_vendor", "id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt $headstmt $stsstmt GROUP BY user_id)", "vendor_name ASC", "");
   } else if ($srch_head == 3) {
      $usertypename = "Tansporter";
      $usersres = $db->getRecordsfromDatabase("id,transport_name AS username", "prj_transport", "id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt $headstmt $stsstmt GROUP BY user_id)", "transport_name ASC", "");
   }
} else {
   $headstmt = "";
   $usertypename = "Name";
   $custstyle = "style='display:none'";
   $usersres = "";
   //$usersres=$db->getRecordsfromDatabase("id,transport_name AS username","prj_transport","id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt AND user_type='3' $stsstmt GROUP BY user_id)","transport_name ASC","");
   /*$usersres=$db->mysqli->query("SELECT * FROM (
                         (SELECT id,transport_name AS username FROM prj_transport WHERE id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt AND user_type='3' GROUP BY user_id) )
                         UNION ALL
                         (SELECT id,vendor_name AS username FROM prj_vendor WHERE id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt  AND user_type='2' GROUP BY user_id) )
                         UNION ALL
                         (SELECT id,supplier_name AS username FROM prj_supplier WHERE id IN(SELECT user_id FROM debit_notes WHERE id>0 $dtstmt $orgstmt AND user_type='1' GROUP BY user_id) )
                     ) results
                     ORDER BY username ASC");*/
}

if (isset($_POST['srch_cust']) && $_POST['srch_cust'] != '') {
   $srch_cust = $_POST['srch_cust'];
   $custstmt = "AND user_id=$srch_cust";
} else $custstmt = "";



$creditqry = $db->getRecordsfromDatabase("*", "debit_notes", "id>0 $dtstmt $orgstmt $headstmt $custstmt $stsstmt", "updated DESC", "");
$credcnt = $creditqry->num_rows;
//$credcnt=0;//static

$orgres = $db->getRecordsfromDatabase("id,organisation", "prj_organisation", "id>0", "", "");
//$headres=$db->getRecordsfromDatabase("id,subtypenm","fin_grouping_subtype","grptypnm=5","","");

?>
<!DOCTYPE html>
<html lang="en">

<head>
   <meta charset="utf-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="shortcut icon" href="images/favicon.png" />
   <title>Debit Note : Suryam Group</title>
   <link href="../css/bootstrap.min.css" rel="stylesheet">
   <link href="../css/metisMenu.min.css" rel="stylesheet">
   <link href="../css/timeline.css" rel="stylesheet">
   <link href="../css/startmin.css" rel="stylesheet">
   <link href="../css/morris.css" rel="stylesheet">
   <link href="../css/font-awesome.min.css" rel="stylesheet" type="text/css">

   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css" integrity="sha256-ze/OEYGcFbPRmvCnrSeKbRTtjG4vGLHXgOqsyLFTRjg=" crossorigin="anonymous" />
   <link rel="stylesheet" type="text/css" href="../calendar/datepicker.css" />
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.css">
   <link rel="stylesheet" href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap.min.css">

   <!-- <script src="../js/jquery.min.js"></script> -->
   <script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
   <script src="../js/bootstrap.min.js"></script>
   <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js" integrity="sha256-+C0A5Ilqmu4QcSPxrlGpaZxJ04VjsRjKu+G82kl5UJk=" crossorigin="anonymous"></script>
   <script type="text/javascript" src="../calendar/datepicker.js"></script>
   <script src="https://cdnjs.cloudflare.com/ajax/libs/chosen/1.4.2/chosen.jquery.js"></script>
   <script src="../js/clock.js" type="text/javascript"></script>
   <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
   <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap.min.js"></script>

   <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
   <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
   <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
   <!-- date picker -->
   <link href="https://code.jquery.com/ui/1.10.4/themes/ui-lightness/jquery-ui.css" rel="stylesheet">
   <script src="https://code.jquery.com/ui/1.10.4/jquery-ui.js"></script>
   <!-- date picker -->

   <style type="text/css">
      td {
         font-weight: normal;
      }

      .alright {
         text-align: right;
      }

      .input-sm {
         padding: 5px 3px;
      }

      .form-group {
         margin-bottom: 0px;
      }

      input,
      select {
         color: dimgray;
      }
   </style>
   <script>
      $(document).ready(function() {
         startclock();
      });
      if (window.history.replaceState) {
         window.history.replaceState(null, null, window.location.href);
      }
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
                  <h4 class="float-left"><b>Debit Note List</b></h4>
               </div>
               <div class="col-lg-2">
                  <a class="btn btn-primary float-right" href="add_debit_note.php">Add Debit Note</a>
               </div>
            </div><!-- /.row -->

            <div class="row">
               <div class="col-lg-12 col-md-12">
                  <div class="panel panel-default">
                     <div class="panel-heading" style="padding: 5px 15px;">

                        <form id="filterform" method="POST" action="">
                           <div class="row">
                              <div class="col-md-1 col-xs-6">
                                 <div class="form-group">
                                    <label>From Date</label>
                                    <input type="text" name="fromdt" id="fromdt" class="form-control input-sm dtt" value="<?= $fromdt ?>" readonly placeholder="Select Date">
                                 </div>
                              </div>
                              <div class="col-md-1 col-xs-6">
                                 <div class="form-group">
                                    <label>To Date</label>
                                    <input type="text" name="todt" id="todt" class="form-control input-sm dtt" value="<?= $todt ?>" readonly placeholder="Select Date">
                                 </div>
                              </div>
                              <div class="col-md-3 col-xs-6">
                                 <div class="form-group">
                                    <label>Organisation</label>
                                    <select class="form-control input-sm" name="srch_org_id" id="srch_org_id" onchange="subform()">
                                       <option value="">Select Organisation</option>
                                       <?php while ($orgrec = $orgres->fetch_assoc()) {
                                          if ($srch_org_id == $orgrec['id']) $sell = 'selected';
                                          else $sell = '';
                                       ?>
                                          <option value="<?= $orgrec['id'] ?>" <?= $sell ?>><?= $orgrec['organisation'] ?></option>
                                       <?php
                                       } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-2 col-xs-6">
                                 <div class="form-group">
                                    <label>Head</label>
                                    <select class="form-control input-sm" name="srch_head" id="srch_head" onchange="subform()">
                                       <option value="">Select Head</option>
                                       <option value="1" <?php if ($srch_head == 1) echo 'selected'; ?>>Supplier</option>
                                       <option value="2" <?php if ($srch_head == 2) echo 'selected'; ?>>Vendor</option>
                                       <option value="3" <?php if ($srch_head == 3) echo 'selected'; ?>>Transporter</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-2 col-xs-6" <?= $custstyle ?>>
                                 <div class="form-group">
                                    <label>Customer</label>
                                    <select class="form-control input-sm" name="srch_cust" id="srch_cust" onchange="subform()">
                                       <option value="">Select Customer</option>
                                       <?php
                                       if ($usersres != "") {
                                          while ($custrec = $usersres->fetch_assoc()) {
                                             $username = ucwords(strtolower($custrec['username']));
                                             if ($srch_cust == $custrec['id']) $sell = 'selected';
                                             else $sell = '';
                                       ?>
                                             <option value="<?= $custrec['id'] ?>" <?= $sell ?>><?= $username ?></option>
                                       <?php
                                          }
                                       } ?>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-2 col-xs-6">
                                 <div class="form-group">
                                    <label>Status</label>
                                    <select class="form-control input-sm" name="srch_status" id="srch_status" onchange="subform()">
                                       <option value="">Select</option>
                                       <option value="1" <?php if ($srch_status == 1) echo 'selected'; ?>>Finally Approved</option>
                                       <option value="2" <?php if ($srch_status == 2) echo 'selected'; ?>>Initially Approved</option>
                                       <option value="3" <?php if ($srch_status == 3) echo 'selected'; ?>>Cancelled</option>
                                       <option value="-1" <?php if ($srch_status == -1) echo 'selected'; ?>>Pending</option>
                                    </select>
                                 </div>
                              </div>
                              <div class="col-md-1 col-xs-12" style="margin-top: 20px;">
                                 <div class="form-group text-center">
                                    <?php if ($credcnt > 0) { ?>
                                       <button onclick="printlist()" class="btn btn-sm btn-warning" style="float: right;"><i class="fa fa-print"></i> Print</button>
                                    <?php } ?>
                                 </div>
                              </div>
                           </div>
                        </form>
                     </div>
                     <div class="panel-body p-1" id="divtoprint2">
                        <div class="table-responsive">
                           <table class="table table-hover table-bordered" id="example">
                              <thead class="bg-success">
                                 <tr>
                                    <th>S/N</th>
                                    <th>Debit Note No</th>
                                    <th>Credit Note No</th>
                                    <th>Date</th>
                                    <th>Type</th>
                                    <th>Invoice No</th>
                                    <th>Amount</th>
                                    <th>Organisation</th>
                                    <th>Head</th>
                                    <th><?= $usertypename ?></th>
                                    <th>Status</th>
                                    <th class="noprint">Action</th>
                                 </tr>
                              </thead>
                              <tbody>
                                 <?php
                                 if ($credcnt > 0) {
                                    $slno = 0;
                                    while ($creditrec = $creditqry->fetch_assoc()) {
                                       $slno++;
                                       $id = $creditrec['id'];
                                       $cn_no = $creditrec['cn_no'];
                                       $dn_type = $creditrec['dn_type'];
                                       if ($dn_type == 1) $dbtpe = "Quantity Return";
                                       else if ($dn_type == 2) $dbtpe = "Rate difference";
                                       else if ($dn_type == 3) $dbtpe = "Cash Discount";
                                       $inv_id = $creditrec['inv_id'];
                                       $user_type = $creditrec['user_type'];
                                       $user_id = $creditrec['user_id'];
                                       $debit_note_no = $creditrec['debit_note_no'];
                                       if ($debit_note_no == "") $cnno = "XXXXXXXXXXXX";
                                       else $cnno = $debit_note_no;
                                       $to_org_id = $creditrec['org_id'];
                                       $return_date = $creditrec['return_date'];
                                       $format_return_date = date("d M Y", strtotime($return_date));
                                       $status = $creditrec['status'];
                                       $total_amt = $creditrec['total_amt'];
                                       $status = $creditrec['status'];
                                       if ($status == 1) {
                                          $stname = "Finally Approved";
                                          $ststyle = "style='color:green';";
                                       } else if ($status == -1) {
                                          $stname = "Pending";
                                          $ststyle = "style='color:orange';";
                                       } else if ($status == 2) {
                                          $stname = "Initially Approved";
                                          $ststyle = "style='color:lawngreen';";
                                       } else if ($status == 3) {
                                          $stname = "Cancelled";
                                          $ststyle = "style='color:red';";
                                       }
                                       //number_format((float)$foo, 2, '.', '');

                                       if ($user_type == 1) {
                                          $usertype_name = "Supplier";
                                          $invoice_no = $db->shownamefromidAlt("challan_no", "fin_inv_proc_supplier", "id=$inv_id");
                                          $user_name = $db->shownamefromidAlt("supplier_name", "prj_supplier", "id=$user_id");
                                          $user_name = ucwords(strtolower($user_name));
                                       } else if ($user_type == 2) {
                                          $usertype_name = "Vendor";
                                          $invoice_no = $db->shownamefromidAlt("invno", "fin_voucher", "id=$inv_id");
                                          $user_name = $db->shownamefromidAlt("vendor_name", "prj_vendor", "id=$user_id");
                                          $user_name = ucwords(strtolower($user_name));
                                       } else if ($user_type == 3) {
                                          $usertype_name = "Transporter";
                                          $invoice_no = $db->shownamefromidAlt("invno", "transport_entry", "id=$inv_id");
                                          $user_name = $db->shownamefromidAlt("transport_name", "prj_transport", "id=$user_id");
                                          $user_name = ucwords(strtolower($user_name));
                                       }

                                       $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$to_org_id");
                                       //$model_name=$db->shownamefromidAlt("model_name","crmwtp_product_details","id=$mat_id");
                                       //$subtypenm=$db->shownamefromidAlt("subtypenm","fin_grouping_subtype","id=$head_id");

                                 ?>
                                       <tr>
                                          <td align="center"><?= $slno ?></td>
                                          <td><?= $cnno ?></td>
                                          <td><?= $cn_no ?></td>
                                          <td><?= $format_return_date ?></td>
                                          <td><?= $dbtpe ?></td>
                                          <td><?= $invoice_no ?></td>
                                          <td align="right">&#8377;<?= $total_amt ?></td>
                                          <td><?= $organisation ?></td>
                                          <td><?= $usertype_name ?></td>
                                          <td><?= $user_name ?></td>
                                          <td><strong <?= $ststyle ?>><?= $stname ?></strong></td>
                                          <td class="noprint">
                                             <!-- <button class="btn btn-xs btn-success" data-toggle="modal" data-target="#myModal" onclick="viewdetails(<?= $id ?>,<?= $user_type ?>)">Detail</button> -->
                                             <form method="POST" action="debit_note_dtl.php?debid=<?= $id ?>">
                                                <!-- <input type="hidden" name="debid" value="<?= $id ?>"> -->
                                                <input type="hidden" name="srch_head" value="<?= $user_type ?>">
                                                <input type="submit" value="Details" class="btn btn-xs btn-success">
                                             </form>
                                          </td>
                                       </tr>
                                 <?php }
                                 } ?>
                              </tbody>
                           </table>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
      </div>

      <div class="modal fade" id="myModal" role="dialog">
         <div class="modal-dialog modal-lg">
            <div class="modal-content">
               <div class="modal-header">
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title">Debit Note Details</h4>
               </div>
               <div class="modal-body" style="padding-top:0px;"></div>
               <div class="modal-footer">
                  <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
               </div>
            </div>
         </div>
      </div><!----modal fade------>
      <?php require_once('../footer.php'); ?>
   </div>
   <?php include '../common-js.php'; ?>
   <script src="../js/metisMenu.min.js"></script>
   <script src="../js/startmin.js"></script>
</body>

<script type="text/javascript">
   function printlist() {
      var divToPrint = document.getElementById('divtoprint2');
      var newWin = window.open('', 'Print-Window');
      newWin.document.open();
      newWin.document.write('<html><head></head><style>table, td, th{border: 1px solid black;border-collapse: collapse;padding:5px;font-size:12px;} .noprint, .dataTables_length, .dataTables_filter, .dataTables_paginate, .dataTables_info{display:none;}</style><body onload="window.print()"><table width="100%" class="table table-hover table-bordered"><tr><td colspan="9" align="center"><strong>Credit Note List</strong></td></tr></table>' + divToPrint.innerHTML + '</body></html>');
      newWin.document.close();
      setTimeout(function() {
         newWin.close();
      }, 10);
   }

   function viewdetails(debid, srch_head) {
      $.ajax({
         url: "util2.php",
         type: "POST",
         data: {
            action: "debitnotedtl",
            debid: debid,
            srch_head: srch_head
         },
         success: function(res) {
            $(".modal-body").html(res);
         }
      });
   }

   $(document).ready(function() {
      $('#example').DataTable({
         dom: 'lBfrtip',
         //scrollX: true,
         buttons: [{
               extend: 'copy'
            },
            {
               extend: 'csv'
            },
            {
               extend: 'excel'
            },
            {
               extend: 'pdfHtml5',
               orientation: 'landscape',
               pageSize: 'LEGAL'
            },
            {
               extend: 'print',
               customize: function(win) {
                  $(win.document.body).addClass('white-bg');
                  $(win.document.body).css('font-size', '10px');
                  $(win.document.body).find('table')
                     .addClass('compact')
                     .css('font-size', 'inherit');
               }
            }
         ]
      });
      $(".dtt").datepicker({
         dateFormat: "yy-mm-dd",
         maxDate: 0,
         changeMonth: true,
         changeYear: true,
         onSelect: function(dateText) {
            subform();
         }
      });
   });
    $('#example').on('buttons-action.dt',
         function(e, buttonApi, dataTable, node, config) {

            var text = $(node).text().trim();

            if (text === 'CSV') {

               allActivity("CSV Data");

            } else if (text === 'Excel') {

               allActivity("Excel Data");

            } else if (text === 'PDF') {

               allActivity("PDF Data");

            } else if (text === 'Copy') {

               allActivity("Copy Data");

            } else if (text === 'Print') {

               allActivity("Print Data");
            }

         }
      );
  var module = "Finance";
   var sub_module = "Debit Notes";
   var sub_sub_module = "Debit Notes List";
   var sub_sub_module2 = "N/A";
   var module_dtls = "finance/debit_notes.php";
   var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
   var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
   var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";

   function allActivity(action) {
      $.ajax({
         url: activity_url,
         method: "POST",
         data: {
            module: module,
            sub_module: sub_module,
            sub_sub_module: sub_sub_module,
            sub_sub_module2: sub_sub_module2,
            sts_dtls: action,
            module_dtls: module_dtls,
            ip_address: ip_address,
            sessionid: sessionid,
         },
         success: function(response) {
            console.log("All Activity:", response);
         },
         error: function(xhr, status, error) {
            console.error("Error in All Activity AJAX request:", error);
         },
      });
   }
   function subform() {
      $("#filterform").submit();
   }
</script>

</html>