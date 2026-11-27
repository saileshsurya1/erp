<?php
require_once('../../auth.php');
require_once('../../config.php');
include "funcation_gen_ledg.php";
//======================================================================================
# Module Name: Finance Module
# Page Name: util4.php
# About Page: This page is used for Functionalities of tds Ledger,Epf Finance Reports.
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-01-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 02-01-2024
# Linked Page(s): gen_ledger_rep.php etc
# Database Tables: 
//======================================================================================
$db = new Dbfunctions($con);
$action = isset($_GET['action']) ? $_GET['action'] : '';
?>
<html lang="en">

<head>
      <meta charset="utf-8">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <title>General Ledger Heads Details</title>
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
      <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
      <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
      <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
      <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
      <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
      <style>
            #example2 thead {
                  position: sticky;
                  top: 0;
                  background-color: #f2f2f2;
                  z-index: 100;
            }
      </style>
      <script>
            $(document).ready(function() {
                  $(".js-example-basic-multiple-limit").select2({
                        maximumSelectionLength: 1
                  });
            });
      </script>
</head>

<body>
      <?php
      if ($action == "showvgeneralledgerstmt") {
            $cust_id = isset($_GET['cust_id']) ? $_GET['cust_id'] : '';
            $from_date = isset($_GET['from_date']) ? $_GET['from_date'] : '';
            $to_date = isset($_GET['to_date']) ? $_GET['to_date'] : '';
            $us_type = isset($_GET['us_type']) ? $_GET['us_type'] : '';
            $orgns = isset($_GET['orgns']) ? $_GET['orgns'] : '';
            $p_id = isset($_GET['p_id']) ? $_GET['p_id'] : '';
            $sp_id = isset($_GET['sp_id']) ? $_GET['sp_id'] : '';
            $rnumber = isset($_GET['rnumber']) ? $_GET['rnumber'] : '';

            $fmfd = date("d-m-Y", strtotime($from_date));
            $fmtd = date("d-m-Y", strtotime($to_date));
            $en_ledgdtls = $db->getGeneralLedgerstatement($from_date, $to_date, $orgns, $cust_id, $p_id, $sp_id);

            $cust_id_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$cust_id");


            $ledgdtls = json_decode($en_ledgdtls, true);

            $fromdate = $ledgdtls['fromdate'];
            $todate = $ledgdtls['todate'];
            $organisation = $ledgdtls['organisation'];
            $companynm = $ledgdtls['companynm'];
            $ob = $ledgdtls['ob'];
            if (isset($ledgdtls['filter_ledg_array'])) {
                  $filter_ledg_array = $ledgdtls['filter_ledg_array'];
            }
      ?>
            <div class="panel panel-info m-3">
                  <div class="panel-heading panel-sucess">
                        <div class="row m-0">

                              <style>
                                    .df {
                                          position: relative;
                                    }

                                    .df .df-btn {
                                          font-weight: 600;
                                          position: absolute;
                                          top: 50%;
                                          right: 1rem;
                                          transform: translateY(-50%);
                                    }

                                    @media screen and (max-width: 480px) {
                                          .df h5 {
                                                text-align: left !important;
                                                font-size: 15px;
                                          }
                                    }
                              </style>
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 df p-0 m-0">
                                    <h5 class="fw-bolder m-0 p-0 text-center "><?php echo ucwords(strtolower($cust_id_name)); ?> General Ledger </h4>
                                          <form method="GET" id="excelpdfrm" target="_blank" action="legerHeadmis_exptocsv.php">
                                                <input type="hidden" name="action" id="axntype" value="showvgeneralledgerstmt">
                                                <input type="hidden" id="cust_id" name="cust_id" value="<?php echo $cust_id;  ?>">
                                                <input type="hidden" id="from_date" name="from_date" value="<?php echo $from_date; ?>">
                                                <input type="hidden" id="to_date" name="to_date" value="<?php echo $to_date; ?>">
                                                <input type="hidden" id="us_type" name="us_type" value="<?php echo $us_type; ?>">
                                                <input type="hidden" id="orgns" name="orgns" value="<?php echo $orgns;  ?>">
                                                <input type="hidden" id="p_id" name="p_id" value="<?php echo $p_id; ?>">
                                                <input type="hidden" id="sp_id" name="sp_id" value="<?php echo $sp_id; ?>">
                                                <input type="hidden" id="rnumber" name="rnumber" value="<?php echo $rnumber; ?>">
                                                <button type="submit" class="btn df-btn btn-xs btn-primary" style="font-weight:600">Excel</button>
                                          </form>
                              </div>
                        </div>
                  </div>

                  <div class="panel-body" id="showledgerstmtdiv">

                        <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                              <thead>
                                    <tr class="sucess">
                                          <td colspan="9">
                                                <div class="col-lg-12">
                                                      <div class="col-lg-3  col-md-3 col-sm-3 col-xs-6 bg-sucess">
                                                            <div class="form-group ">
                                                                  <label for="pname">From Date</label>
                                                                  <input type="date" name="fdate" class="form-control" id="fdate" value="<?php echo $from_date ?>" onchange="getdate(this)">
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-3  col-md-3 col-sm-3 col-xs-6 bg-sucess">
                                                            <div class="form-group ">
                                                                  <label for="pname">To Date</label>
                                                                  <input type="date" name="tdate" class="form-control" id="tdate" value="<?php echo $to_date; ?>" onchange="getdate(this)">
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-3  col-md-3 col-sm-3 col-xs-6 bg-sucess">
                                                            <div class="form-group ">
                                                                  <label for="pname">Referance Number</label>
                                                                  <select name="rnumber" id="rnumber" class="form-control  js-example-basic-multiple-limit" multiple="multiple" >
                                                                        <option value="">Select Project</option>
                                                                        <?php
                                                                        foreach ($filter_ledg_array as $key => $custrec) {
                                                                              $invoice_no = $custrec['invoice_no'];
                                                                              $id = $custrec['id'];
                                                                        ?>
                                                                              <option value="<?php echo $invoice_no ?>" <?php if ($rnumber != '' && $rnumber == $invoice_no) echo 'selected' ?>><?php echo $invoice_no ?></option>
                                                                        <?php } ?>
                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-3  col-md-3 col-sm-3 col-xs-6 bg-sucess">
                                                            <div class="form-group ">
                                                                  <label for="pname">Particulars</label>
                                                                  <?php $uniqueValues = array(); ?>

                                                                  <select name="particular" id="particular" class="form-control js-example-basic-multiple-limit" multiple="multiple" onchange="callselfsr()">
                                                                        <option value="">Select particular</option>
                                                                        <?php
                                                                        foreach ($filter_ledg_array as $key => $custrec) {
                                                                              $type = $custrec['type'];
                                                                              if ($type == 6 || $type == 5 || $type == 3 || $type == 10 || $type == 11 || $type == 12) {
                                                                                    $particular_name = $custrec['particular_name'];
                                                                                    $reference = $invoice_no;
                                                                              } else {
                                                                                    $particular_name = $invoice_no;
                                                                                    $reference = '';
                                                                              }
                                                                              if (!in_array($particular_name, $uniqueValues)) {
                                                                                    $uniqueValues[] = $particular_name;
                                                                        ?>
                                                                                    <option value="<?php echo $particular_name ?>" <?php if ($p_id != '' && $p_id == $id) echo 'selected' ?>><?php echo $particular_name ?></option>
                                                                        <?php
                                                                              }
                                                                        }
                                                                        ?>
                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-3  col-md-3 col-sm-3 col-xs-6 bg-sucess">
                                                            <div class="form-group ">
                                                                  <label for="pname">Project Name</label>
                                                                  <select name="pname" id="pname" class="form-control  js-example-basic-multiple-limit" multiple="multiple" onchange="callselfsr()">
                                                                        <option value="">Select Project</option>
                                                                        <?php
                                                                        $custqry = $db->getRecordsfromDatabase("id,pname", "prj_project", "status='1'", "id ASC", "");
                                                                        $sl = 0;
                                                                        while ($custrec = $custqry->fetch_assoc()) {
                                                                              $id = $custrec['id'];
                                                                              $subtypenm = $custrec['pname'];
                                                                              $subtypenm = ucwords(strtolower($subtypenm));
                                                                        ?>
                                                                              <option value="<?php echo $id ?>" <?php if ($p_id != '' && $p_id == $id) echo 'selected' ?>><?php echo $subtypenm ?></option>
                                                                        <?php } ?>
                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-3  col-md-3 col-sm-3 col-xs-6 bg-sucess">
                                                            <div class="form-group ">
                                                                  <label for="spname">Sub-project Name</label>
                                                                  <select name="spname" id="spname" class="form-control js-example-basic-multiple-limit" multiple="multiple" onchange="callselfsr()">
                                                                        <option value="">Select Sub-project</option>
                                                                        <?php
                                                                        $custqry = $db->getRecordsfromDatabase("id,spname", "prj_subproject", "status='1'", "id ASC", "");
                                                                        $sl = 0;
                                                                        while ($custrec = $custqry->fetch_assoc()) {
                                                                              $id = $custrec['id'];
                                                                              $subtypenm = $custrec['spname'];
                                                                              $subtypenm = ucwords(strtolower($subtypenm));
                                                                        ?>
                                                                              <option value="<?php echo $id ?>" <?php if ($sp_id != '' && $sp_id == $id) echo 'selected' ?>><?php echo $subtypenm ?></option>
                                                                        <?php } ?>
                                                                  </select>


                                                            </div>
                                                      </div>
                                                </div>
                                          </td>
                                    </tr>
                                    <tr class="warning">
                                          <td colspan="5">
                                                <strong>Ledger Name : </strong><?= $companynm ?><br>
                                                <strong>Organisation : </strong><?= $organisation ?>
                                          </td>
                                          <td colspan="4">
                                                <strong>Period : </strong><?= $fromdate ?> to <?= $todate ?><br>
                                                <?php if (isset($ob)) { ?><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
                                          </td>
                                    </tr>
                                    <tr class="info">
                                          <th style="text-align: center;">S/N</th>
                                          <th style="text-align: center;">Date</th>
                                          <th style="text-align: center;">Reference</th>
                                          <th style="text-align: center;">Project</th>
                                          <th style="text-align: center;">Sub-project</th>
                                          <th style="text-align: center;">Particulars</th>
                                          <th style="text-align: right;">Dr.</th>
                                          <th style="text-align: right;">Cr.</th>
                                          <th style="text-align: right;">Balance</th>
                                    </tr>
                              </thead>
                              <tbody>
                                    <?php
                                    if (count($filter_ledg_array) > 0) {
                                          $sl = 0;
                                          $all_dr = 0;
                                          $all_cr = 0;
                                          $all_bal = 0;
                                          foreach ($filter_ledg_array as $key => $custrec) {
                                                $type = $custrec['type'];
                                                $id = $custrec['id'];
                                                $invoice_no = $custrec['invoice_no'];
                                                $crednoteqry = $db->getRecordsfromDatabase("*", "exp_journal_entry", "id=$id", "", "");
                                                if ($type == '3') {
                                                      while ($crenoterec = $crednoteqry->fetch_assoc()) {
                                                            $projectid = $crenoterec['project'];
                                                            $subprojectid = $crenoterec['subproject'];
                                                            $pname = $db->shownamefromidAlt("pname", "prj_project", "id=$projectid");

                                                            if ($pname != null) {
                                                                  $strtolo = strtolower($pname);
                                                                  $pname = ucwords($strtolo);
                                                                  if ($pname == '') {
                                                                        $pname = 'convertError';
                                                                  }
                                                            } else  $pname = 'Project NotFound';
                                                            $subpname = $db->shownamefromidAlt("spname", "prj_subproject", "id=$subprojectid");

                                                            if ($subpname != null) {
                                                                  $strtolo = strtolower($subpname);
                                                                  $subpname = ucwords($strtolo);
                                                                  if ($subpname == '') {
                                                                        $subpname = 'convertError';
                                                                  }
                                                            } else  $subpname = 'SubProject NotFound';
                                                      }
                                                } else {
                                                      $subpname = 'Not available in database';
                                                      $pname = "Not available in database";
                                                }
                                                if ($type == 6 || $type == 5 || $type == 3 || $type == 10 || $type == 11 || $type == 12) {
                                                      $particular_name = $custrec['particular_name'];
                                                      $reference = $invoice_no;
                                                } else {
                                                      $particular_name = $invoice_no;
                                                      $reference = '';
                                                }
                                                $all_dr += $dr = $custrec['dr'];
                                                if ($dr == "") $dr = '0.00';
                                                $all_cr += $cr = $custrec['cr'];
                                                if ($cr == "") $cr = '0.00';
                                                $all_bal += $bal = $custrec['bal'];
                                                $dr = number_format((float)$dr, 2, '.', '');
                                                $cr = number_format((float)$cr, 2, '.', '');
                                                $bal = number_format((float)$bal, 2, '.', '');
                                                $createddate = $custrec['createddate'];
                                                $createddate = date("d-m-Y", strtotime($createddate));
                                                $sl++;
                                                if ($type == 7 || $type == 10 || $type == 11 || $type == 12) { ?>
                                                      <tr style="background-color: red;">
                                                      <?php } else { ?>
                                                      <tr onclick="showGeneralInvDtls(<?= $type ?>,<?= $id ?>,2)" style="cursor: pointer;color: red;" data-toggle="modal" data-target="#myModal2">
                                                      <?php } ?>
                                                      <td align="center"><?php echo $sl; ?></td>
                                                      <td align="center"><?php echo $createddate; ?></td>
                                                      <td align="center"><?php echo $reference; ?></td>
                                                      <td align="center"><?php echo $pname; ?></td>
                                                      <td align="center"><?php echo $subpname; ?></td>
                                                      <td align="center"><?php echo $particular_name; ?></td>
                                                      <td align="right">&#8377;<?php echo $dr; ?></td>
                                                      <td align="right">&#8377;<?php echo $cr; ?></td>
                                                      <td align="right">&#8377;<?php echo $bal; ?></td>
                                                      </tr>
                                                <?php

                                          }
                                          $all_dr = number_format((float)$all_dr, 2, '.', '');
                                          $all_cr = number_format((float)$all_cr, 2, '.', '');
                                          $all_bal = number_format((float)$all_bal, 2, '.', '');
                                                ?>
                                                <tr>
                                                      <td colspan="6" align="right"><strong>Total</strong></td>
                                                      <td align="right">&#8377;<strong><?= $all_dr ?></strong></td>
                                                      <td align="right">&#8377;<strong><?= $all_cr ?></strong></td>
                                                      <!-- <td align="right">&#8377;<strong><?= $all_bal ?></strong></td> -->
                                                      <td align="right">&#8377;<strong><?= $bal ?></strong></td>
                                                </tr>
                                          <?php } else { ?>
                                                <tr>
                                                      <td colspan="6" align="center"><strong style="color:red;">! No Transactions</strong></td>
                                                      <td align="right">&#8377;0.00</td>
                                                      <td align="right">&#8377;0.00</td>
                                                      <td align="right">&#8377;<?= $ob ?></td>
                                                </tr>
                                          <?php } ?>
                              </tbody>
                        </table>
                  </div>
            </div>

            <div class="modal fade" id="myModal2" role="dialog">
                  <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                              <div class="modal-header">
                                    <h4 class="modal-title" id="invdtlmodhead">Invoice/ Credit Note Details</h4>
                                    <button type="button" class="close" data-dismiss="modal" style="display:block;margin-left:auto">&times;</button>
                              </div>
                              <div class="modal-body" style="padding-top:0px;" id="invdtlmodbdy"></div>
                              <div class="modal-footer">
                                    <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                              </div>
                        </div>
                  </div>
            </div>
      <?php
      }
      ?>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
      <script>
            function callselfsr() {
                  var pname = document.getElementById("pname").value;
                  var spname = document.getElementById("spname").value;
                  var cust_id = "<?php echo $cust_id; ?>";
                  var from_date = $("#fdate").val();
                  var to_date = $("#tdate").val();
                  // var rnumber = "<?php echo $rnumber; ?>";
                  // alert(rnumber)
                  // var from_date = "<?php echo $from_date; ?>";
                  // var to_date = "<?php echo $to_date; ?>";
                  var us_type = "<?php echo $us_type; ?>";
                  var orgns = "<?php echo $orgns; ?>";
                  $("#cust_id").val(cust_id);
                  $("#from_date").val(from_date);
                  $("#to_date").val(to_date);
                  $("#us_type").val(us_type);
                  $("#orgns").val(orgns);
                  $("#p_id").val(pname);
                  $("#sp_id").val(spname);
                  $("#rnumber").val(rnumber);
                  pname = pname || '';
                  spname = spname || '';
                  var newUrl = "ntabveiw_report_genledger.php?action=showvgeneralledgerstmt" +
                        "&cust_id=" + encodeURIComponent(cust_id) +
                        "&from_date=" + encodeURIComponent(from_date) +
                        "&to_date=" + encodeURIComponent(to_date) +
                        "&us_type=" + encodeURIComponent(us_type) +
                        "&orgns=" + encodeURIComponent(orgns) +
                        "&p_id=" + encodeURIComponent(pname) +
                        "&rnumber=" + encodeURIComponent(rnumber) +
                        "&sp_id=" + encodeURIComponent(spname);
                  window.location.href = newUrl;
            }

            function showGeneralInvDtls(type, invid, usrtype) {
                  // alert(type);
                  // alert(usrtype);
                  if (type == 3) {
                        vendexpdetails(type, invid, usrtype);
                  } else if (type == 5) {
                        vendadjdetails(invid, usrtype);
                  } else if (type == 6) {
                        vendpmtdetails(invid, usrtype);
                  }
            }

            function vendexpdetails(type, expid, usrtype) {
                  $("#invdtlmodbdy").html("");
                  if (usrtype == 4 && type == 1) $("#invdtlmodhead").html("Invoice Details");
                  else if (usrtype == 4 && type == 2) $("#invdtlmodhead").html("Payment Details");
                  else $("#invdtlmodhead").html("Expense Details");
                  $.ajax({
                        url: "getdatasrGenledg.php",
                        type: "POST",
                        data: {
                              action: "vendExpDtls",
                              type: type,
                              expid: expid,
                              usrtype: usrtype
                        },
                        success: function(res) {
                              $("#invdtlmodbdy").html(res);
                        }
                  });
            }

            function vendadjdetails(adjid, usrtype) {
                  $("#invdtlmodbdy").html("");
                  $("#invdtlmodhead").html("Adjustment Entry Details");
                  $.ajax({
                        url: "getdatasrGenledg.php",
                        type: "POST",
                        data: {
                              action: "vendAdjDtls",
                              adjid: adjid,
                              usrtype: usrtype
                        },
                        success: function(res) {
                              //$(".modal-body").html(res);
                              $("#invdtlmodbdy").html(res);
                        }
                  });
            }

            function vendpmtdetails(pmtid, usrtype) {
                  $("#invdtlmodbdy").html("");
                  $("#invdtlmodhead").html("Payment Details");
                  $.ajax({
                        url: "getdatasrGenledg.php",
                        type: "POST",
                        data: {
                              action: "vendPmtDtls",
                              pmtid: pmtid,
                              usrtype: usrtype
                        },
                        success: function(res) {
                              $("#invdtlmodbdy").html(res);
                        }
                  });
            }

            function excelprint(type) {
                  // alert(type)
                  var form = document.getElementById('excelpdfrm');

                  if (type == 2) {
                        form.setAttribute('action', 'legermis_pdf.php');
                  } else if (type == 1) {
                        form.setAttribute('action', 'legerHeadmis_exptocsv.php');
                  }

                  form.setAttribute('target', '_blank'); // Open in a new tab/window

                  form.submit();

                  // Reset form attributes after submission
                  form.removeAttribute('action');
                  form.removeAttribute('target');
            }

            function getdate(input) {
                  var selectdate = input.value;
                  callselfsr();
            }
      </script>

</body>

</html>