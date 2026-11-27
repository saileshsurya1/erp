<?php require_once('../../auth.php'); ?>
<?php require_once('../../config.php'); ?>

<!--
  ::Page Nomenclature::
# Module Name: Finance Module <Module name for which is it used>
# Page Name: lcasgndetails.php <self page name>
# About Page: This page is used for LC listing addition page.
# Creation By: Sambit Kumar Pati <who created the page>
# Creation Date: 2021-10-11 <page creation date>
# Modification By:  Trupti<who recently modified this page>
# Modification Date:  28/06/2022<page modification date>
# Linked Page(s) : lcasgnoverview.php <pages name that link with this page>
# Database Tables : fin_bank , prj_organisation ,  fin_lclimit  , fin_lcasgn_stmt , fin_lcasgn <tables name that link with this page>
-->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LC Assignment : Suryam Group</title>
  <!-- Bootstrap Core CSS -->
  <link href="../../css/bootstrap.min.css" rel="stylesheet">
  <!-- MetisMenu CSS -->
  <link href="../../css/metisMenu.min.css" rel="stylesheet">
  <!-- Timeline CSS -->
  <link href="../../css/timeline.css" rel="stylesheet">
  <!-- Morris Charts CSS -->
  <link href="../../css/morris.css" rel="stylesheet">
  <!-- Custom Fonts -->
  <link href="../../css/font-awesome.min.css" rel="stylesheet" type="text/css">
  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
<script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
<script src="https://oss.maxcdn.com/libs/respond.../js/1.4.2/respond.min.js"></script>
<![endif]-->
  <!-- jQuery -->
  <script src="../../js/jquery.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <!-- Bootstrap Core JavaScript -->
  <script src="../../js/bootstrap.min.js"></script>
  <link rel="shortcut icon" href="../images/favicon.png" />
  <!-- Data tables-->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css">
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
  <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>

  <!-- Custom CSS -->
  <link href="../../css/startmin.css" rel="stylesheet">
  <!--Clock-->
  <script src="../../js/clock.js" type="text/javascript"></script>

  <!--//Clock-->


  <!-- DATETIMEPICKER CDNs -->
  <script src="https://cdn.jsdelivr.net/momentjs/2.14.1/moment.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/js/bootstrap-datetimepicker.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datetimepicker/4.17.37/css/bootstrap-datetimepicker.min.css">
  <!-- DATETIMEPICKER CDNs -->
  <style type="text/css">
    table.dataTable thead th,
    table.dataTable thead td {
      padding: 10px 18px;
      border-bottom: none;

    }

    table.dataTable tfoot th,
    table.dataTable tfoot td {
      padding: 10px 18px 6px 18px;
      border-top: none;
    }
  </style>
  <script>
    $(document).ready(function() {
      startclock();
    })
  </script>
  <!-- <script>
    $(document).ready(function(){
    //Pagination numbers
    $('#dlrtbl').DataTable({
      "pagingType": "simple_numbers"
    });
  });
</script> -->

  <script>
    $(document).ready(function() {
      $('#dlrtbl').DataTable({
        "dom": 'Bfrtip', // Only buttons and table processing display elements
        "paging": false, // Disable pagination
        "info": false, // Disable info ("Showing X to Y of Z entries")
        "searching": false, // Disable search input
        "buttons": [{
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

    });
  </script>


  <script>
    $(document).ready(function() {
      //Pagination numbers
      $('#dolrtbl').DataTable({
        "pagingType": "simple_numbers"
      });
    });
  </script>
  <script>
    $(document).ready(function() {
      //Pagination numbers
      $('#dollartbl,#myhold,#myreq,#mypend').DataTable({
        "pagingType": "simple_numbers"
      });
    });
  </script>

    <script>
    //   $(function()
    //   {
    //     $('#datepicker1, #datepicker2').datetimepicker({
    //       format:'YYYY-MM-DD',
    //     });
    //   });
    </script>


</head>

<body>
  <?php
  if (isset($_GET['bnkid']) && isset($_GET['orgid']) && isset($_GET['lcid'])) {
    $bnkid = $_GET['bnkid'];
    $orgid = $_GET['orgid'];
    $lcid = $_GET['lcid'];
    $loan_type = $_GET['loan_type'];
  } else {
    $bnkid = '';
    $orgid = '';
    $lcid = '';
    $loan_type = '';
  } ?>
  <div id="wrapper">
    <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation" style="background-color: #2e5f77;">
      <?php require_once('../../header.php'); // include Header Portion 
      ?>
      <?php require_once('../../menu.php'); // include Menu Portion    
      ?>
    </nav>
    <div id="page-wrapper">
      <div class="row">
        <div class="col-lg-12">
          <h4 class="page-header">LC Assignment Detail List</h4>
          <?php $sessionid = $_SESSION['ERP_SESS_ID']; ?>
        </div>
        <!-- /.col-lg-12 -->

      </div>
      <div class="row">
        <div class="col-lg-12">
          <span style="float:right;">
            <a href="lcasgnoverview.php?bnkid=<?php echo $bnkid; ?>&orgid=<?php echo $orgid; ?>&loan_type=<?php echo $_GET['loan_type']; ?>" class="btn btn-warning btn-xs" style="font-weight: bold;"> Back </a>
          </span>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
          <div class="panel panel-default">
            <div class="panel-heading" style="height: 50px;">
              <div class="col-lg-4">&nbsp;</div>
              <div class="col-lg-8">
                <form name='search' method='get'>
                  <table>
                    <tr>
                      <input type="hidden" name="bnkid" id="bnkid" value="<?php echo $bnkid; ?>" class="form-control">
                      <input type="hidden" name="orgid" id="orgid" value="<?php echo $orgid; ?>" class="form-control">
                      <input type="hidden" name="lcid" id="lcid" value="<?php echo $lcid; ?>" class="form-control">
                      <td style="text-align:left;" width="15%">
                        <h5>From Date</h5>
                      </td>
                      <td style="text-align:center;" width="35%">
                        <div class="input-group" id='datepicker1'>
                          <input type="date" name="fdt" id="fdt" class="form-control" value="<?php if (isset($_GET['fdt'])) {
                                                                                                $fdt = $_GET['fdt'];
                                                                                                echo $fdt;
                                                                                              } ?>" placeholder="From Date" autocomplete="off" required>
                          <!--<span class="input-group-addon"><i class="fa fa-calendar"></i></span>-->
                        </div>
                      </td>
                      <td style="text-align:center;" width="15%">
                        <h5>To Date</h5>
                      </td>
                      <td style="text-align:center;" width="35%">
                        <?php  ?>
                        <div class="input-group" id='datepicker2'>
                          <input type="date" name="tdt" id="tdt" class="form-control" value="<?php if (isset($_GET['tdt'])) {
                                                                                                $tdt = $_GET['tdt'];
                                                                                                echo $tdt;
                                                                                              } ?>" placeholder="To Date" autocomplete="off" required>
                          <!--<span class="input-group-addon"><i class="fa fa-calendar"></i></span>-->
                        </div>
                      </td>
                      <td style="text-align:center;" width="5%"></td>
                      <td style="text-align:left;" width="5%">
                        <input type="submit" name="srcbtn" id="srcbtn" value="Search" class="btn btn-success">
                      </td>
                </form>
                <?php
                if (isset($_GET['fdt']) || isset($_GET['tdt'])) { ?>
                  <td width="95%"></td>
                  <td>
                    <form name='refresh' method='get'>
                      <?php // $id=$_GET['id']; 
                      ?>
                      <input type="hidden" name="bnkid" id="bnkid" value="<?php echo $bnkid; ?>" class="form-control">
                      <input type="hidden" name="orgid" id="orgid" value="<?php echo $orgid; ?>" class="form-control">
                      <input type="hidden" name="lcid" id="lcid" value="<?php echo $lcid; ?>" class="form-control">
                      <input type="submit" name="refresh" id="refresh" value="refresh" class="btn btn-primary">
                    </form>
                    
                  </td>
                <?php } ?>
                </tr>
                </table>
              </div>
            </div>
            <div class="panel-body">
              <!-- uy -->
              <?php
              if (isset($_GET['bnkid']) && isset($_GET['orgid'])) {
                $bnkid = $_GET['bnkid'];
                $orgid = $_GET['orgid'];
              } else {
                $bnkid = '';
                $orgid = '';
              }  ?>


              <?php $whrsmpl = "";
              // DATE Search ######    
              if (isset($fdt) && isset($tdt)) {
                $fdt = $_GET['fdt'];
                $tdt = $_GET['tdt'];
                if ($fdt !== "" && $tdt !== "") {
                  $whrsmpl .= "AND `invcdt` >= '" . $fdt . "' AND `invcdt` <= '" . $tdt . "'";
                }
              }




              $whr = "";
              // DATE Search ######    
              if (isset($fdt) && isset($tdt)) {
                $fdt = $_GET['fdt'];
                $tdt = $_GET['tdt'];
                if ($fdt !== "" && $tdt !== "") {
                  $whr .= "AND CAST(z.`invcdt` AS DATE) >= '" . $fdt . "' AND CAST(z.`invcdt` AS DATE) <= '" . $tdt . "'";
                           
                }
              } ?>



              <label>LC Amount : </label>
              <?php
              $result = mysqli_query($con, "SELECT  y.amnt, z.id, z.lcnumid, z.orgid, z.bnkid, z.splrid, a.supplier_name 
                        FROM `fin_lce` AS y
                        LEFT JOIN `fin_lcasgn` AS z ON y.`id`=z.`lcnumid`
                        LEFT JOIN `prj_supplier` AS a ON z.`splrid`=a.`id`
                        WHERE y.`issuebank`=" . $bnkid . " AND y.`orgid`=" . $orgid . " AND z.`lcnumid`='" . $lcid . "' ");

              $dta = mysqli_fetch_object($result);
              $lcamnt = $dta->amnt;
              echo $lcamnt;
              ?><br>

              <label>Supplier : </label>
              <?php
              echo $dta->supplier_name;
              ?>


              <div class="panel tabbed-panel panel-primary">
                <div class="panel-heading clearfix">
                  <div>
                    <div class=" col-lg-8 col-md-8 col-sm-12 col-xs-12 px-2">
                      <ul class="nav nav-tabs" style="font-weight: bold">
                        <li class="active"><a href="#tab-primary-1" data-toggle="tab">
                            <?php
                            // $result = mysqli_query($con,"SELECT x.*, y.id 
                            //       FROM `fin_lcasgn_stmt` AS x, `fin_lcasgn` AS y 
                            //       WHERE y.`orgid`=".$orgid." AND y.`bnkid`=".$bnkid." AND y.`lcnumid`=".$lcid." AND x.`refid`=y.`id` ".$whrsmpl." ORDER BY x.`id` DESC");
                            $res = "SELECT  y.id AS fin_lcasgnID , z.* FROM `fin_lcasgn` AS y LEFT JOIN `fin_lcasgn_dtls` AS z ON (y.`id`=z.`lcasgnid`) WHERE y.`orgid`=" . $orgid . " AND y.`bnkid`=" . $bnkid . " AND y.`lcnumid`=" . $lcid . " AND y.aprv_status='2'  " . $whr . " ORDER BY y.`id` DESC";
                            $result = mysqli_query($con, $res);
                            ?>
                            All (<?php echo $result->num_rows; ?>)</a>
                        </li>
                      </ul>
                    </div>
                    <div class=" col-lg-4 col-md-4 col-sm-12 col-xs-12 "><button class="btn btn-warning btn-xs" id="download-excel-material" title="LC Download Excel" aria-label="Download Excel" onclick="downloadexcel_LC()" style="float:right;margin:5px;">Download LC</button></div>

                  </div>
                </div>
                <div class="panel-body">
                  <div class="tab-content">
                    <div class="tab-pane fade in active" id="tab-primary-1">

                      <table id="dlrtbl" class="table table-hover table-bordered">
                        <thead class="bg-dark">
                          <tr>
                            <th>Sl.No.</th>
                            <th>Invoice Date</th>
                            <th>Particulars</th>
                            <th>Invoiced</th>
                            <th>LC Balance</th>
                            <th>Paid</th>
                            <th>Due Balance</th>
                            <th>Status</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $st = 1;
                          $pyblc = 0;
                          $lcbal = $lcamnt;
                          $ttlinvc = 0;
                          $ttlpaid = 0;
                          $ttlunpaid = 0;

                          if ($result->num_rows > 0) {
                            while ($fetch = mysqli_fetch_object($result)) {
                              $id = $fetch->id;

                              // get invoice details
                              $invoice = mysqli_query($con, "SELECT IPM.unique_id, IPM.po_no, Prj_dis.inv_no, Prj_dis.invc_dte
                                    FROM prj_dispatch_initial_po_material AS IPM
                                    LEFT JOIN prj_dispatch AS Prj_dis ON IPM.unique_id=Prj_dis.unique_id
                                    WHERE IPM.unique_id='" . $fetch->PO_uniq_id . "'");
                              $res_invoice = mysqli_fetch_object($invoice);

                              $invcamnt = $fetch->invcamnt;
                              $invcamntt = $fetch->invcamnt;
                              $ttlinvc += $invcamnt;
                              $lcbal -= $invcamnt;

                              // get all payment entries for this invoice
                              $payment_entry_qry = mysqli_query(
                                $con,
                                "SELECT lc.payent_id, lc.lc_id, entry.id, entry.bankacc_id, entry.pay_assgn_stat, entry.pay_approval_stat, lcasgn.paid_status
       FROM fin_payment_entry_lc AS lc
       JOIN fin_payment_entry AS entry ON lc.payent_id = entry.id
       JOIN fin_lcasgn_dtls AS lcasgn ON lcasgn.payment_id = entry.id
       WHERE lc.lc_id = '" . $lcid . "'
         AND lcasgn.invcno = '" . $fetch->invcno . "' "
                              );

                              $paid = 0;
                              $status = "<span style='color:red;font-weight:bold;'>Unpaid</span>";

                              if ($payment_entry_qry->num_rows > 0) {
                                while ($fetch_payment_entry = mysqli_fetch_object($payment_entry_qry)) {
                                  if (
                                    $fetch_payment_entry->pay_assgn_stat == '1' &&
                                    $fetch_payment_entry->pay_approval_stat == '2' &&
                                    $fetch_payment_entry->paid_status == '1'
                                  ) {
                                    //$paid += $invcamntt; // add invoice amount as paid
                                    $paid = $invcamntt;
                                    $status = "<span style='color:green;font-weight:bold;'>Paid</span>";
                                  } elseif ($fetch_payment_entry->pay_approval_stat == '3') {
                                    $status = "<span style='color:maroon;font-weight:bold;'>Cancelled</span>";
                                  }
                                }
                              }

                              $ttlpaid += $paid;
                              $due = $invcamnt - $paid;
                              $ttlunpaid += $due;
                          ?>
                              <tr>
                                <td><?= $st; ?></td>
                                <td><?= date('d-m-Y', strtotime($res_invoice->invc_dte)); ?></td>
                                <td>
                                  <?= $res_invoice->inv_no; ?>
                                  <br><span style="color:blue">(<?= $res_invoice->po_no; ?>)</span>
                                </td>
                                <td><?= number_format($invcamnt, 2); ?></td>
                                <td><?= number_format($lcbal, 2); ?></td>
                                <td><?= number_format($paid, 2); ?></td>
                                <td><?= number_format($due, 2); ?></td>
                                <td><?= $status; ?></td>
                              </tr>
                            <?php
                              $st++;
                            } // while
                            ?>
                        </tbody>
                        <tfoot>
                          <th colspan="3">Total</th>
                          <th><?= number_format($ttlinvc, 2); ?></th>
                          <th></th>
                          <th><?= number_format($ttlpaid, 2); ?></th>
                          <th><?= number_format($ttlunpaid, 2); ?></th>
                          <th></th>
                        </tfoot>
                      <?php } else { ?>
                        <tr>
                          <td colspan="8">No Records Found....</td>
                        </tr>
                      <?php } ?>

                      </table>

                    </div>
                  </div>
                </div>
              </div>
              <!-- uy -->
              <!-- /.table-responsive -->
            </div>
            <!-- panel body ends-->
          </div>
        </div>
      </div>
      <!-- /row ends here -->
    </div>
    <!-- /#page-wrapper -->
    <?php require_once('../../footer.php'); ?>
  </div>
  <script type="text/javascript">
    function downloadexcel_LC() {
      var query = "<?php echo $res; ?>";
      var lcamnt = "<?php echo $lcamnt; ?>";
      var lcid = "<?php echo $lcid; ?>";
      window.location.replace("<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_assgn_details_excel.php?query=" + query + "&lcamnt=" + lcamnt+ "&lcid=" + lcid);
    }
  </script>

  <!-- /#wrapper -->
  <!-- Metis Menu Plugin JavaScript -->
  <script src="../../js/metisMenu.min.js"></script>
  <!-- Custom Theme JavaScript -->
  <script src="../../js/startmin.js"></script>


</body>

</html>