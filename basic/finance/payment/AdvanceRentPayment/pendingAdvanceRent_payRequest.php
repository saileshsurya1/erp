<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
$ttype = isset($_GET['tpe']) ? $_GET['tpe'] : 'approvalPending';
error_reporting(E_ALL);
ini_set('display_errors', '1');
//======================================================================================
# Module Name: Finance Module
# Page Name: Orher payment REquest reverse mapping  . By Sreedhar Panigrahi
# About Page: This page is used for Orher payment REquest reverse mapping  list php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 01-04-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 01-04-2025
# Database Tables: 
//======================================================================================
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Advance Rent Payment: Suryam Group</title>
<link rel="stylesheet" href="../../DirectPayment/custome_sty_Srp.css">
<style type="text/css">
        /*#alltab .table-responsive {*/
    /*    overflow-x: unset !important;*/
    /*}*/

    .vlnSp {
        vertical-align: middle !important;
    }

    /*#directPayment thead {*/
    /*    position: sticky;*/
    /*    top: 50px;*/
    /*    z-index: 999;*/
    /*    background: #f9f9f9;*/
    /*}*/

    @media (min-width: 320px) and (max-width: 767px) {
        #directPayment thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>

<div id="page-wrapper">
      <section class="top-sec animatePageIn" id="pageContent">
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h4 class="alert-success my-1 p-1 text-center"> Pending Advance Rent Payments </h4>
                  </div>
            </div>
            <div class="row">
                  <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                        <div class="panel tabbed-panel panel-info">
                              <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 pull-left px-2">
                                          <?php
                                          if (!isset($_GET['tpe'])) {
                                                $bgc = '#007BFF; color:black';
                                                $atv = 'active';
                                          } else {
                                                $bgc = 'white';
                                                $atv = '';
                                          }
                                          if (isset($ttype) && $ttype == "hld") {
                                                $hldbgc = '#007BFF; color:black';
                                                $hldatv = 'active';
                                          } else {
                                                $hldbgc = 'white';
                                                $hldatv = '';
                                          }

                                          $url                = "finance/payment/AdvanceRentPayment/pendingAdvanceRent_payRequest.php"; //1
                                          $menuid             = getMenuById($con, $url);                   //2
                                          $table              = 'fin_all_pay_request';  // main table
                                          $field              = 'payreq_status'; // main table approval status filed name
                                          $field2             = 'current_aprvl_stage'; // main table curent approval status filed name
                                          $crt_empid          = 'payreq_by_id';  // creator employee id   // not necessarily
                                          $historytable       = 'fin_payreq_aprvl_msg';  // history table name 
                                          $typefield          = 'request_for';
                                          $typevalue          = 'Advance Rent';                                      //9
                                          $sub_prjvar         = '';                                  //10
                                          $dtlsrefidcol       = "allpayreqid";                             //11
                                          $dtlsstatuscol      = "payreq_status";                                  //12
                                          $dtlsapprovercol    = "stat_msg_by";                               //13
                                          $tblid              = 'id';
                                          $amntfield          = "payreq_amt";
                                          $stageColNmHistory  = "reqaprvstg";                               //16
                                          $orgColmnNme        = "organisation_id";                                   //17


                                          $ld = gettotal_pendingcount($con, $table, $field, $field2, $menuid, $sub_prjvar, $crt_empid, $historytable, $typefield, $typevalue, $historytable, $dtlsrefidcol, $dtlsapprovercol, $dtlsstatuscol, $tblid, $amntfield, $stageColNmHistory, $orgColmnNme);
                                          $penatvCount = $ld[0];


                                          $hldatvCount = mysqli_query($con, "SELECT DISTINCT(a.id), a.* FROM `fin_all_pay_request` a LEFT JOIN fin_payreq_aprvl_msg w ON w.payreqid = a.pay_request_id where a.payreq_status='4' AND w.stat_msg_by = '" . $sessionid . "' AND w.payreq_status='4' AND a.request_for = 'Advance Rent' ");
                                          $myHoldCount = 0;
                                          if ($hldatvCount && mysqli_num_rows($hldatvCount) > 0) {
                                                $myHoldCount = mysqli_num_rows($hldatvCount);
                                          }
                                          if ($penatvCount == '') $penatvCount = 0;
                                          ?>
                                          <ul class="nav nav-tabs">
                                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="pendingAdvanceRent_payRequest.php" style="<?php echo  $bgc; ?>;border-bottom: none;"> Pendings <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $penatvCount; ?> </span></a></li>
                                                <li class="p-1 pb-0 <?php echo $hldatv; ?>"><a href="pendingAdvanceRent_payRequest.php?tpe=hld" style="<?php echo  $hldbgc; ?>;border-bottom: none;"> Hold <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $myHoldCount; ?> </span></a></li>
                                          </ul>
                                    </div>
                                    <div class=" col-lg-2 col-md-2 col-sm-12 col-xs-12 panel-title pull-right" style="padding:7px 4px">
                                          <div style="margin-left: auto; width:fit-content;">
                                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="load_data('', '' , 88)"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download All Excel" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Normal Excel" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                          </div>
                                    </div>
                              </div>

                              <div class="panel-body p-0">
                                    <div class="tab-content">
                                          <div class="tab-pane fade active in" id="alltab">
                                                <div class="panel-heading">
                                                      <div class="row">
                                                            <form class="" name="search" method="get" action="">
                                                                  <div class="form-row">
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <input type="date" name="fdate" class="form-control" id="fdate" value="" oninput="handleDateSelection()">
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <input type="date" name="edate" class="form-control" id="todate" value="" oninput="handleDateSelection()">
                                                                              </div>
                                                                        </div>

                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="reqNo" id="reqNo" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                          <option value="">Request Number</option>
                                                                                          <?php
                                                                                          $supquery = mysqli_query($con, "SELECT DISTINCT pr_num as reqNo FROM `fin_all_pay_request` WHERE request_for='Advance Rent' ORDER BY reqNo ASC");
                                                                                          while ($res = mysqli_fetch_object($supquery)) {
                                                                                                $reqNo = $res->reqNo; ?>
                                                                                                <option value="<?php echo $reqNo; ?>"><?php echo $reqNo; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="reqAmnt" id="reqAmnt" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                          <option value="">Request Amount</option>
                                                                                          <?php
                                                                                          $supquery = mysqli_query($con, "SELECT DISTINCT payreq_amt  FROM `fin_all_pay_request` WHERE request_for='Advance Rent' ORDER BY payreq_amt ASC");
                                                                                          while ($res = mysqli_fetch_object($supquery)) {
                                                                                                $payreq_amt = $res->payreq_amt; ?>
                                                                                                <option value="<?php echo $payreq_amt; ?>"> ₹ <?php echo $payreq_amt; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="orgName" id="orgName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                          <option value="">Organisation Name</option>
                                                                                          <?php
                                                                                          $supquery = mysqli_query($con, "SELECT a.id,a.organisation FROM `prj_organisation` a  WHERE status='1' AND a.id IS NOT NULL ORDER BY a.organisation ASC");
                                                                                          while ($res = mysqli_fetch_object($supquery)) {
                                                                                                $organisation = $res->organisation;
                                                                                                $organisationId = $res->id; ?>
                                                                                                <option value="<?php echo $organisationId; ?>"><?php echo $organisation; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>

                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="empName" id="empName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                                                          <option value="">Created By </option>
                                                                                          <?php
                                                                                          $supquery = mysqli_query($con, "SELECT a.id,a.fullname FROM `mstr_emp` a  WHERE a.id IS NOT NULL ORDER BY a.fullname ASC");
                                                                                          while ($res = mysqli_fetch_object($supquery)) {
                                                                                                $fullname = $res->fullname;
                                                                                                $fullnameId = $res->id; ?>
                                                                                                <option value="<?php echo $fullnameId; ?>"><?php echo $fullname; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>


                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="rentVendor" id="rentVendor" class="form-control select2" onChange="load_data('', 0,'1'); fetchSelectBOx();">
                                                                                          <option value="">Select Creditor</option>
                                                                                          <?php
                                                                                          $supquery = mysqli_query($con, "SELECT id,companynm FROM prj_creditor WHERE group_subtype = '73' AND cred_status='1'");
                                                                                          while ($res = mysqli_fetch_object($supquery)) {
                                                                                                echo "<option value='{$res->id}'>{$res->companynm}</option>";
                                                                                          }
                                                                                          ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>

                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group input-group mb-1">
                                                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                                                                    <span class="input-group-btn">
                                                                                          <button class="btn btn-default" type="button" onClick="load_data('', 0,'1')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                                                          </button>
                                                                                    </span>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                                                                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                                                                    <div class="text-center">
                                                                                          <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                                                                                    </div>
                                                                              </div>
                                                                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                                                    <div class="dropdown">
                                                                                          <span class="table_filtericon mb-1" style="width: fit-content; margin-left: auto; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                                                <i class="fa fa-filter btn btn-success form-control" aria-hidden="true"></i>
                                                                                          </span>
                                                                                          <div class="table_column_filter">
                                                                                                <div class="toggles">
                                                                                                      <label>
                                                                                                            <input type="checkbox" value="all">
                                                                                                            <span>All</span>
                                                                                                      </label>
                                                                                                </div>
                                                                                          </div>
                                                                                    </div>
                                                                              </div>
                                                                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0">
                                                                                    <div class="num_rows ">
                                                                                          <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','1')">
                                                                                                <option value="10"> 10 </option>
                                                                                                <option value="25"> 25 </option>
                                                                                                <option value="50"> 50 </option>
                                                                                                <option value="100"> 100 </option>
                                                                                                <option value="200"> 200 </option>
                                                                                                <option value="500"> All (Max 500) </option>
                                                                                          </select>
                                                                                    </div>
                                                                              </div>
                                                                        </div>
                                                                  </div>
                                                            </form>
                                                      </div>
                                                </div>
                                                <div class="table-responsive">
                                                      <table class="table table-striped table-bordered table-hover w-100" id="directPayment" style="margin-bottom:0px">
                                                            <thead class="bg-dark">
                                                                  <tr>
                                                                        <th class="text-center vlnSp" id="sl"> Sl. No </th>
                                                                        <th class="text-center vlnSp" id="RqTyp"> Req. Type </th>
                                                                        <th class="text-center vlnSp" id="RqNo"> Req. No. </th>
                                                                        <th class="text-center vlnSp" id="org"> Organiation </th>
                                                                        <th class="text-center vlnSp" id="crd"> Creditor </th>
                                                                        <th class="text-center vlnSp" id="rntT"> Rent Type </th>
                                                                        <th class="text-center vlnSp" id="rntp"> Rent Purpose </th>
                                                                        <th class="text-center vlnSp" id="rntprj"> Project Name </th>
                                                                        <th class="text-center vlnSp" id="rntpsprj"> Sub-Project Name </th>
                                                                        <th class="text-center vlnSp" id="raAmnt"> Req. Amount </th>
                                                                        <th class="text-center vlnSp" id="crBy"> Created By </th>
                                                                        <th class="text-center vlnSp" id="crDt"> Created Dt. </th>
                                                                        <th class="text-center vlnSp" id="sts"> Status </th>
                                                                        <th class="text-center vlnSp" id="stsd"> Status Details </th>
                                                                        <th class="text-center vlnSp" id="bkns"> Banking Approval Status </th>
                                                                        <th class="text-center vlnSp" id=""> Action </th>
                                                                  </tr>
                                                            </thead>
                                                            <tbody>
                                                                  <?php

                                                                  ?>
                                                                  <?php if ($ttype == 'approvalPending') {
                                                                        $query = "SELECT x.pay_request_id,x.id as allpayid, x.payment_status, x.bank_payment_sts, x.organisation_id,x.payreq_by_id,x.pr_num,x.payreq_dt,x.request_for,x.payreq_amt,x.payreq_status,x.current_aprvl_stage, y.rentVendor,y.rentType,y.rentPurpose, z.companynm, u.organisation, m.fullname, y.createdDt as CreatedDtTime FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_Advance_rent y ON (x.id = y.allpayid) INNER JOIN prj_creditor z ON (z.id = y.rentVendor) INNER JOIN prj_organisation u ON (u.id = x.organisation_id) INNER JOIN mstr_emp m ON (m.id = x.payreq_by_id) WHERE x.payreq_status IN ('0','2') ";
                                                                  } else if ($ttype == 'hld') {
                                                                        $query = "SELECT x.pay_request_id,x.id as allpayid,x.payment_status, x.bank_payment_sts, x.organisation_id,x.payreq_by_id,x.pr_num,x.payreq_dt,x.request_for,x.payreq_amt,x.payreq_status,x.current_aprvl_stage, y.rentVendor,y.rentType,y.rentPurpose, z.companynm, u.organisation, m.fullname, y.createdDt as CreatedDtTime FROM `fin_all_pay_request` x INNER JOIN fin_payment_request_Advance_rent y ON (x.id = y.allpayid) INNER JOIN prj_creditor z ON (z.id = y.rentVendor) INNER JOIN prj_organisation u ON (u.id = x.organisation_id) INNER JOIN mstr_emp m ON (m.id = x.payreq_by_id) JOIN ( SELECT y1.* FROM fin_payreq_aprvl_msg y1 JOIN ( SELECT allpayreqid, MAX(id) AS max_id FROM fin_payreq_aprvl_msg GROUP BY allpayreqid ) latest_y ON y1.id = latest_y.max_id ) y ON x.id = y.allpayreqid WHERE x.payreq_status = '4' AND y.payreq_status = '4' AND y.stat_msg_by = '$sessionid' ";
                                                                  }  ?>


                                                            </tbody>
                                                      </table>


                                                </div>
                                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                                      <div id="rows_count" style="margin-top:10px"></div>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                        </div>
                  </div>
            </div>
      </section>
      <div id="Loader"></div>
</div>

<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<!-- Script for the Filter button cilck to show the table column -->
<script>
      $(function() {
            $('[data-toggle="tooltip"]').tooltip()
      });

      $(document).ready(function() {
            let th = $('#directPayment th').map(function() {
                  return $(this).text();
            }).get();
            $('.table_column_filter .toggles').append(
                  $.map(th, function(ele) {
                        return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
                  }).join('')
            );
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            let $form = $('.table_column_filter .toggles :checkbox');

            function toggleColumn(event) {
                  let value = event.target.value;
                  let status = event.target.checked;
                  if (value == 'all') {
                        if (status) {
                              $('#directPayment td, #directPayment th').show();
                              $('.table_column_filter .toggles :checkbox').prop('checked', true);
                        } else {
                              $('#directPayment td, #directPayment th').hide();
                              $('.table_column_filter .toggles :checkbox').prop('checked', false);
                        }
                        $('#directPayment td, #directPayment th').toggle(status);
                  } else {
                        $('#directPayment td:nth-child(' + (th.indexOf(value) + 1) + '), #directPayment th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                  }
            }
            $form.on('change', toggleColumn);
      });
      $(".table_filtericon").click("on", function() {
            $(".table_column_filter").toggleClass("open");
      });
</script>

<script>
      var dk = "<?php echo $_GET['tpe'] ?? '' ?>";
      if (dk == '') {
            dk = 'approvalPending';
      }

      function storeCurrentPageURL() {
            sessionStorage.setItem('previousPageURLadvnceRentPay', window.location.href);
      }

      function mstSurp(current, start, typeS) {
            var altbsurch = $("#altbsurch").val();
            if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
                  load_data(current, start, typeS);
            } else {
                  var len = altbsurch.length;
                  if (len === 3 || len >= 3) {
                        load_data(current, start, typeS);
                  }
            }
      }

      function srclear() {
            location.reload();
      }

      function handleDateSelection() {
            var startDate = document.getElementById("fdate").value;
            var endDate = document.getElementById("todate").value;

            load_data('', 0, '1');
      }

      function load_data(current, start, srp) {
            if (typeof current === 'undefined' || current === '') {
                  current = 1;
            }
            var caltype = srp;
            var limit = $('#maxRows').val();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);
            var query = " <?php echo $query; ?> ";



            if (start != "") {
                  var start = "<?php echo $_SESSION['pgNum'] ?? '1'; ?>";
            }

            var fdate = $("#fdate").val();
            var todate = $("#todate").val();
            var reqNo = $("#reqNo").val();
            var reqAmnt = $("#reqAmnt").val();
            var orgName = $("#orgName").val();
            var empName = $("#empName").val();
            var rentVendor = $("#rentVendor").val();

            var altbsurch = $("#altbsurch").val();


            if (fdate !== '' && todate !== '') {
                  query += " AND DATE(y.createdDt) BETWEEN STR_TO_DATE('" + fdate + "', '%Y-%m-%d') AND STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            } else if (fdate !== '') {
                  query += " AND DATE(y.createdDt) = STR_TO_DATE('" + fdate + "', '%Y-%m-%d')";
            } else if (todate !== '') {
                  query += " AND DATE(y.createdDt) = STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
            }

            if (reqAmnt != '') {
                  query += " AND x.payreq_amt = '" + reqAmnt + "'";
            }
            if (reqNo != '') {
                  query += " AND x.pr_num = '" + reqNo + "'";
            }
            if (orgName != '') {
                  query += " AND x.organisation_id = '" + orgName + "'";
            }
            if (empName != '') {
                  query += " AND x.payreq_by_id = '" + empName + "'";
            }
            if (rentVendor != '') {
                  query += " AND y.rentVendor = '" + rentVendor + "'";
            }


            if (altbsurch != "") {
                  query += " AND ( x.pr_num LIKE '%" + altbsurch + "%' " +
                        " OR x.request_for LIKE '%" + altbsurch + "%' " +
                        " OR x.payreq_amt LIKE '%" + altbsurch + "%' " +
                        " OR y.rentType LIKE '%" + altbsurch + "%' " +
                        " OR y.rentPurpose LIKE '%" + altbsurch + "%' " +
                        " OR z.companynm LIKE '%" + altbsurch + "%' " +
                        " OR u.organisation LIKE '%" + altbsurch + "%' " +
                        " OR m.fullname LIKE '%" + altbsurch + "%' " +
                        " OR DATE_FORMAT(y.createdDt, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' )";
            }



            var ascsortfield, ascsortfield, sortby, field = '';
            ascsortfield = $(".asc").attr('id');
            descsortfield = $(".desc").attr('id');
            if (ascsortfield) {
                  sortby = " ASC";
                  field = ascsortfield;
            } else if (descsortfield) {
                  sortby = " DESC";
                  field = descsortfield;
            } else {
                  sortby = " ORDER BY x.id DESC ";
            }


            if (field == 'sl') {
                  query += " ORDER BY x.id ";
            }
            if (field == 'RqTyp') {
                  query += " ORDER BY x.request_for ";
            }
            if (field == 'RqNo') {
                  query += " ORDER BY x.pr_num ";
            }
            if (field == 'org') {
                  query += " ORDER BY u.organisation ";
            }
            if (field == 'crd') {
                  query += " ORDER BY z.companynm ";
            }
            if (field == 'rntT') {
                  query += " ORDER BY y.rentType ";
            }
            if (field == 'rntp') {
                  query += " ORDER BY y.rentPurpose ";
            }
            if (field == 'raAmnt') {
                  query += " ORDER BY x.payreq_amt ";
            }
            if (field == 'crBy') {
                  query += " ORDER BY m.fullname ";
            }
            if (field == 'crDt') {
                  query += " ORDER BY y.createdDt ";
            }


            if (field == 'sts') {
                  query += " ORDER BY x.payreq_status ";
            }
            if (field == 'stsd') {
                  query += " ORDER BY x.current_aprvl_stage ";
            }
            if (field == 'bkns') {
                  query += " ORDER BY x.bank_payment_sts ";
            }

            query += sortby;
            if (caltype == '99' || caltype == '999') {
                  $.ajax({
                        url: "downEXLadvnceRentPayreq.php",
                        method: "POST",
                        data: {
                              query: query,
                              caltype: caltype,
                              pageNam: dk,
                              returntype: 'lst3'
                        },
                        beforeSend: function() {
                              $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                        },
                        responseType: 'blob',
                        success: function(data) {
                              setTimeout(function() {
                                    $("#Loader").html('');
                              }, 1000);
                              var blob = new Blob([data], {
                                    type: 'text/csv'
                              });
                              var link = document.createElement('a');
                              link.href = window.URL.createObjectURL(blob);
                              link.download = 'Advance-rent-paymentReqeust.csv';
                              document.body.appendChild(link);
                              link.click();
                              document.body.removeChild(link);
                        }
                  })
                    if(caltype == '999') allActivity('All Excel Data');
                    if(caltype == '99') allActivity('Excel Data');
            } else if (caltype == '88') {
                  var url = "downPDFadvnceRentPayreq.php?query=" + encodeURIComponent(query) +
                        "&caltype=" + encodeURIComponent(caltype) +
                        "&pageNam=" + encodeURIComponent(dk) +
                        "&headType=" + encodeURIComponent("Pending Advance Rent  Payments");
                        allActivity('PDF Data');
                  window.open(url, '_blank'); // Open in new tab
                  
            } else {
                  $.ajax({
                        url: "Ajax_req_resp_AdvRent.php",
                        method: "POST",
                        data: {
                              query: query,
                              page: current,
                              limit: limit,
                              start: start,
                              pageNam: dk,
                              returntype: 'lst3'
                        },
                        beforeSend: function() {
                              $("tbody").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                        },
                        success: function(data) {
                              var obj = jQuery.parseJSON(data);
                              $('tbody').html(obj['tbl']);
                              $('#rows_count').html(obj['pgHtml']);

                        }
                  })
                  applyColumnVisibility();
            }

      }

      function navPage(current) {
            $('li.page-item').removeClass('active');
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
      }

      $(document).ready(function() {
            // alert('dkd');
            load_data();
            $('#directPayment th').addClass('sorting');
            $(document).on('change', '#nm', function() {
                  load_data('', 0, '1');
            });
      });

      $('#directPayment th').on("click", function() {
            if ($(this).hasClass("desc")) {
                  $('#directPayment th').removeClass('desc');
                  $('#directPayment th').removeClass('asc');
                  $(this).addClass('asc');
            } else {
                  $('#directPayment th').removeClass('desc');
                  $('#directPayment th').removeClass('asc');
                  $(this).addClass('desc');
            }
            load_data();
      });
    function applyColumnVisibility() {
        let th = $('#supplirInvTbl th').map(function() {
            return $(this).text();
        }).get();
    
        $('.table_column_filter .toggles :checkbox').each(function() {
            let value = $(this).val();
            let status = $(this).is(':checked');
    
            if (value !== 'all') {
                let index = th.indexOf(value) + 1;
                $('#supplirInvTbl td:nth-child(' + index + '), #supplirInvTbl th:nth-child(' + index + ')')
                    .toggle(status);
            }
        });
    }
</script>
<!--activity Script Sreedhar-->
<script>
      var module = "Finance";
      var sub_module = "Invoice Entry";
      var sub_sub_module = "Supplier Invoice";
      var sub_sub_module2 = "Supplier Invoice";
      var module_dtls = "finance/supplierAll/supplier_entrylist.php";
      var sessionid = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
      var ip_address = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";

      function allActivity(action) {
            $.ajax({
                  url: '<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php',
                  method: 'POST',
                  data: {
                        module: module,
                        sub_module: sub_module,
                        sub_sub_module: sub_sub_module,
                        sub_sub_module2: sub_sub_module2,
                        sts_dtls: action,
                        module_dtls: module_dtls,
                        ip_address: ip_address,
                        sessionid: sessionid
                  },
                  success: function(response) {
                        console.log('All Activity:', response);
                  },
                  error: function(xhr, status, error) {
                        console.error('Error in All Activity AJAX request:', error);
                  }
            });
      }
</script>