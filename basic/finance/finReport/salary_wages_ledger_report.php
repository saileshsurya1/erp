<?php

//======================================================================================
# Module Name: Finance Module
# About Page: This page is used for Salary & Wages Report including salary, arrear, bonus, adjustment, fnf.
# Creation By: Alok Kumar Dash
# Creation Date: 30-10-26
# Modification By: Alok Kumar Dash
# Database Tables: hr_employee_salary_processing, hr_employee_salary_report,
#                  fin_payment_entry_sal_pro, fin_payment_entry, prj_organisation,
#                  prj_project, prj_subproject, fin_grouping_subtype
# Note: Ledger rows are now prepared by getSalaryWagesLedger() in funcation_gen_ledg.php
#       Category filter : Salary / Arrear / Bonus / Adjustment / FNF  (blank = all)
#       Responsive layout : filters wrap, table scrolls inside its own box, pagination stacks
//======================================================================================
require_once('../../auth.php');
require_once('../../config.php');
include "funcation_gen_ledg.php";

$db = new Dbfunctions($con);
$action = isset($_GET['action']) ? $_GET['action'] : '';

//--------------------------------------------------------------------------------------
// Helper : print one ledger row and keep running totals
//--------------------------------------------------------------------------------------
function printRow($date, $transaction_date='', $head, $org, $prj, $sprj, $particulars, $ref, $dr, $cr, &$sl, &$balance, &$totDr, &$totCr, $dtype = '', $did = 0,$gtype = '', $gid = 0){
    $sl++;
    $balance += ($cr - $dr);        // closing balance = previous + Cr - Dr
    $totDr   += $dr;
    $totCr   += $cr;
    if($transaction_date=="" || $transaction_date=='NULL'){
      $transDate = "NA";
    }else{
      $transDate = date('d-m-Y', strtotime($transaction_date));
    }

    if($cr > 0){
      $rowClass = "table-success";
    }else{
      $rowClass = "";
    }

    ?>
      <tr class="<?= $rowClass; ?>">
            <td align="center"><?= $sl ?></td>
            <td align="center"><?= date('d-m-Y', strtotime($date)) ?></td>
            <td align="center"><?= $transDate; ?></td>
            <td align="left"><?= htmlspecialchars($head); ?></td>
            <td align="left"><div class="wrap-cell"><?= htmlspecialchars($org) ?></div></td>
            <td align="left"><div class="wrap-cell"><?= htmlspecialchars($prj) ?></div></td>
            <td align="left"><div class="wrap-cell"><?= htmlspecialchars($sprj) ?></div></td>
            <td align="left"><div class="wrap-cell">
            <?php if ($dtype !== '' && $did > 0) { ?>
                  <a href="javascript:void(0)" class="emp-link" title="Click to view details"
                  onclick="openDetail('<?= $dtype ?>', <?= (int)$did ?>)" style="text-decoration:none;"><?= htmlspecialchars($particulars) ?></a>
            <?php } elseif($gtype !== '' && $gid > 0){?>
                  <a href="javascript:void(0)" class="emp-link" title="Click to view details"
                  onclick="showGeneralInvDtls(<?= $gtype ?>,<?= $gid ?>,2)" style="text-decoration:none;"><?= htmlspecialchars($particulars) ?></a>
            <?php }else { echo htmlspecialchars($particulars); } ?>
            </div></td>
            <td align="center"><?= htmlspecialchars($ref) ?></td>
            <td align="right" style="color:red;"><?= indianCurrency($dr) ?></td>
            <td align="right" style="color:green;"><?= indianCurrency($cr) ?></td>
            <td align="right" style="color:blue;"><?= indianCurrency($balance) ?></td>
      </tr>
    <?php
}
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
            /* ====================== RESPONSIVE LAYOUT ====================== */

            /* ---- title bar + Excel button ---- */
            .df { position: relative; }
            .df h5 { padding: 0 90px; word-break: break-word; }
            .df .df-btn {
                font-weight: 600;
                position: absolute;
                top: 50%;
                right: 1rem;
                transform: translateY(-50%);
            }

            /* ---- filters : wrap on every screen size ---- */
            .filter-row .form-group { margin-bottom: 10px; }
            .filter-row label { font-size: 13px; font-weight: 600; }
            .select2-container { width: 100% !important; }

            /* ---- ledger name / period strip ---- */
            .ledger-info {
                background: #fcf8e3;
                border: 1px solid #faebcc;
                border-radius: 4px;
                padding: 8px 12px;
                margin-bottom: 12px;
            }
            .ledger-info > div { padding: 2px 0; }

            /* ---- table scrolls inside its own box, header stays on top ---- */
            .ledger-scroll {
                max-height: 70vh;
                overflow: auto;
                border: 1px solid #ddd;
                border-radius: 4px;
                -webkit-overflow-scrolling: touch;
            }
            #example2 { min-width: 1050px; margin-bottom: 0; }
            #example2 th, #example2 td { vertical-align: middle; white-space: nowrap; }
            #example2 td.col-part { white-space: normal; min-width: 220px; }
            #example2 thead th {
                position: sticky;
                top: 0;
                background-color: #d9edf7;
                z-index: 5;
            }

            #example2 td.col-part { white-space: normal; min-width: 220px; }

            /* Organisation / Project / Sub-project : fixed width, text wrap hoga */
            #example2 .wrap-cell {
            width: 170px;                 /* chahe to 150-200px kar lein */
            white-space: normal;
            overflow-wrap: anywhere;
            word-break: break-word;
            }

            /* ---- pagination ---- */
            #pagination_div { margin-top: 15px !important; }
            #pagination_div .pagination {
                display: flex;
                flex-wrap: wrap;
                gap: 4px;
                justify-content: flex-end;
            }
            #pagination_div .pagination > li { float: none; }

            /* ---- tablet and below ---- */
            @media screen and (max-width: 767px) {
                .df h5 { padding: 0; text-align: left !important; font-size: 15px; }
                .df .df-btn { position: static; transform: none; margin-top: 8px; }
                .panel-body { padding: 10px; }
                #example2 { font-size: 12px; }
                .ledger-scroll { max-height: 65vh; }
                #pagination_div > div { text-align: center !important; margin-bottom: 8px; }
                #pagination_div .pagination { justify-content: center; }
            }

            /* ---- phones ---- */
            @media screen and (max-width: 480px) {
                #pagination_div .page-link { padding: 4px 8px; font-size: 12px; }
            }

            /* ====================== PAGE LOADER ====================== */
            #pageLoader {
                position: fixed;
                inset: 0;
                z-index: 99999;
                display: flex;
                align-items: center;
                justify-content: center;
                background: rgba(15, 23, 42, 0.35);
                -webkit-backdrop-filter: blur(6px);
                backdrop-filter: blur(6px);
                opacity: 1;
                transition: opacity 0.35s ease;
            }
            #pageLoader.pl-hide { opacity: 0; pointer-events: none; }

            #pageLoader .pl-card {
                background: #ffffff;
                border-radius: 18px;
                padding: 30px 42px 26px;
                min-width: 260px;
                max-width: 88vw;
                text-align: center;
                box-shadow: 0 20px 50px rgba(15, 23, 42, 0.25);
                animation: plpop 0.4s ease;
            }
            @media screen and (max-width: 480px) {
                #pageLoader .pl-card { padding: 22px 24px 20px; min-width: 0; width: 80vw; }
            }

            /* gradient ring */
            #pageLoader .pl-ring {
                position: relative;
                width: 64px;
                height: 64px;
                margin: 0 auto 18px;
                border-radius: 50%;
                background: conic-gradient(from 0deg, rgba(79,70,229,0) 0%, #4f46e5 60%, #06b6d4 100%);
                -webkit-mask: radial-gradient(farthest-side, transparent calc(100% - 7px), #000 calc(100% - 6px));
                mask: radial-gradient(farthest-side, transparent calc(100% - 7px), #000 calc(100% - 6px));
                animation: plspin 0.9s linear infinite;
            }
            #pageLoader .pl-core {
                position: absolute;
                top: 50%; left: 50%;
                width: 14px; height: 14px;
                margin: -7px 0 0 -7px;
                border-radius: 50%;
                background: linear-gradient(135deg, #4f46e5, #06b6d4);
                animation: plpulse 1.2s ease-in-out infinite;
            }
            #pageLoader .pl-wrap { position: relative; width: 64px; height: 64px; margin: 0 auto 18px; }
            #pageLoader .pl-wrap .pl-ring { margin: 0; }

            #pageLoader .pl-title {
                font-size: 16px;
                font-weight: 700;
                color: #1e293b;
                letter-spacing: 0.2px;
            }
            #pageLoader .pl-sub {
                margin-top: 4px;
                font-size: 12.5px;
                color: #64748b;
            }
            #pageLoader .pl-dots span {
                display: inline-block;
                animation: pldot 1.2s infinite;
                opacity: 0.2;
            }
            #pageLoader .pl-dots span:nth-child(2) { animation-delay: 0.2s; }
            #pageLoader .pl-dots span:nth-child(3) { animation-delay: 0.4s; }

            /* indeterminate progress bar */
            #pageLoader .pl-bar {
                margin-top: 18px;
                height: 4px;
                border-radius: 4px;
                background: #e2e8f0;
                overflow: hidden;
            }
            #pageLoader .pl-bar::before {
                content: "";
                display: block;
                height: 100%;
                width: 40%;
                border-radius: 4px;
                background: linear-gradient(90deg, #4f46e5, #06b6d4);
                animation: plbar 1.3s ease-in-out infinite;
            }
            

            @keyframes plspin  { to { transform: rotate(360deg); } }
            @keyframes plpulse { 0%, 100% { transform: scale(0.7); opacity: 0.6; } 50% { transform: scale(1.15); opacity: 1; } }
            @keyframes pldot   { 0%, 80%, 100% { opacity: 0.2; } 40% { opacity: 1; } }
            @keyframes plbar   { 0% { transform: translateX(-100%); } 100% { transform: translateX(250%); } }
            @keyframes plpop   { from { transform: scale(0.92); opacity: 0; } to { transform: scale(1); opacity: 1; } }
            .emp-link { color: #337ab7; font-weight: 600; text-decoration: underline; cursor: pointer; }
        </style>
        <script>
            function showLoader() { var l = document.getElementById('pageLoader'); if (l) l.style.display = 'flex'; }
            function hideLoader() { var l = document.getElementById('pageLoader'); if (l) l.style.display = 'none'; }
            window.addEventListener('load', hideLoader);
            window.addEventListener('pageshow', function (e) { if (e.persisted) hideLoader(); }); // browser back button

            $(document).ready(function() {
            //     $(".").select2({
            //         maximumSelectionLength: 1,
            //         width: '100%'
            //     });
            });

            // reload the same page with the changed filters
            function callselfsr() {
                  var p   = $('#pname').val();
                  var sp  = $('#spname').val();
                  var org = $('#org').val();
                  var cat = $('#category').val();
                  p   = Array.isArray(p)   ? (p.filter(Boolean)[0]   || '') : (p   || '');
                  sp  = Array.isArray(sp)  ? (sp.filter(Boolean)[0]  || '') : (sp  || '');
                  org = Array.isArray(org) ? (org.filter(Boolean)[0] || '') : (org || '');
                  cat = Array.isArray(cat) ? (cat.filter(Boolean)[0] || '') : (cat || '');

                  showLoader();   // show loader while the page reloads
                  var params = new URLSearchParams(window.location.search);
                  params.set('from_date', $('#fdate').val());
                  params.set('to_date',   $('#tdate').val());
                  params.set('orgns', org !== '' ? org : 1000);   
                  params.set('category', cat);                   
                  params.set('p_id',  p);
                  params.set('sp_id', sp);
                  params.delete('page');      
                  window.location.href = window.location.pathname + '?' + params.toString();
            }

            // date change
            function getdate(el) {
                callselfsr();
            }

            function navPage(pageNo) {
                showLoader();
                var params = new URLSearchParams(window.location.search);
                params.set('page', pageNo);
                window.location.href = window.location.pathname + '?' + params.toString();
            }

            function openDetail(type, id) {
                  var titles = {salary: 'Salary Details', arrear: 'Arrear Details', bonus: 'Bonus Details', fnf: 'FNF Settlement Details'};
                  $('#invdtlmodhead').text(titles[type] || 'Details');
                  $('#invdtlmodbdy').html('<p class="text-center" style="padding:30px;">Loading...</p>');
                  $('#myModal2').modal('show');
                  $.get('salary_ledger_detail.php', {type: type, id: id})
                        .done(function (html) { $('#invdtlmodbdy').html(html); })
                        .fail(function () { $('#invdtlmodbdy').html('<p class="text-danger text-center" style="padding:30px;">Could not load details.</p>'); });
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
                  $('#myModal2').modal('show');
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
                              // console.log(res);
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
        </script>
    </head>

    <body>
            <div id="pageLoader">
                  <div class="pl-card">
                        <div class="pl-wrap">
                              <div class="pl-ring"></div>
                              <div class="pl-core"></div>
                        </div>
                        <div class="pl-title">Preparing Ledger</div>
                        <div class="pl-sub">Fetching salary &amp; wages data<span class="pl-dots"><span>.</span><span>.</span><span>.</span></span></div>
                        <div class="pl-bar"></div>
                  </div>
            </div>
      <?php
      if ($action == "showvgeneralledgerstmt") {

            // ---------- sanitize inputs ----------
            $cust_id   = isset($_GET['cust_id']) ? (int)$_GET['cust_id'] : 0;
            $orgns     = isset($_GET['orgns'])   ? (int)$_GET['orgns']   : 0;
            $p_id      = isset($_GET['p_id'])    ? (int)$_GET['p_id']    : 0;
            $sp_id     = isset($_GET['sp_id'])   ? (int)$_GET['sp_id']   : 0;
            $from_date = isset($_GET['from_date']) ? $_GET['from_date'] : 0;
            $to_date   = isset($_GET['to_date'])   ? $_GET['to_date']   : 0;

            // category filter (blank = all categories)
            $allowedCategories = ['Salary', 'Arrear', 'Bonus', 'Adjustment', 'FNF'];
            $category = (isset($_GET['category']) && in_array($_GET['category'], $allowedCategories, true)) ? $_GET['category'] : '';

            $fmfd = date("d-m-Y", strtotime($from_date));
            $fmtd = date("d-m-Y", strtotime($to_date));

            $cust_id_name = $db->shownamefromidAlt("subtypenm", "fin_grouping_subtype", "id=$cust_id");
            if ($orgns == 1000) {
                $organisation = "ALL";
            } else {
                $organisation = $db->shownamefromidAlt("organisation", "prj_organisation", "id=$orgns");
            }
            ?>
            <div class="panel panel-info m-3">
                  <div class="panel-heading panel-sucess">
                        <div class="row m-0">
                              <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 df p-0 m-0">
                                    <h5 class="fw-bolder m-0 p-0 text-center"><?php echo ucwords(strtolower($cust_id_name)); ?> General Ledger </h5>
                                    <form method="GET" id="excelpdfrm" target="_blank" action="legerHeadmis_excel.php">
                                          <input type="hidden" name="action" id="axntype" value="showvgeneralledgerstmt">
                                          <input type="hidden" id="cust_id" name="cust_id" value="<?php echo $cust_id; ?>">
                                          <input type="hidden" id="from_date" name="from_date" value="<?php echo $from_date; ?>">
                                          <input type="hidden" id="to_date" name="to_date" value="<?php echo $to_date; ?>">
                                          <input type="hidden" id="orgns" name="orgns" value="<?php echo $orgns; ?>">
                                          <input type="hidden" id="p_id" name="p_id" value="<?php echo $p_id; ?>">
                                          <input type="hidden" id="sp_id" name="sp_id" value="<?php echo $sp_id; ?>">
                                          <input type="hidden" id="category_x" name="category" value="<?php echo htmlspecialchars($category); ?>">
                                          <button type="submit" class="btn df-btn btn-xs btn-primary" style="font-weight:600">Excel</button>
                                    </form>
                              </div>
                        </div>
                  </div>

                  <div class="panel-body" id="showledgerstmtdiv">

                        <!-- ===================== FILTERS (wrap : 1 / 2 / 3 / 6 per row) ===================== -->
                        <div class="row filter-row">
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                          <label for="fdate">From Date</label>
                                          <input type="date" name="fdate" class="form-control" id="fdate" value="<?php echo $from_date; ?>" onchange="getdate(this)">
                                    </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                          <label for="tdate">To Date</label>
                                          <input type="date" name="tdate" class="form-control" id="tdate" value="<?php echo $to_date; ?>" onchange="getdate(this)">
                                    </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                          <label for="category">Ledger Head</label>
                                          <select name="category_sel" id="category" class="form-control select2"  onchange="callselfsr()">
                                                <option value="">Select Category</option>
                                                <?php foreach ($allowedCategories as $cat) { ?>
                                                      <option value="<?= $cat ?>" <?= ($category === $cat) ? 'selected' : '' ?>><?= $cat ?></option>
                                                <?php } ?>
                                          </select>
                                    </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                          <label for="org">Organisation</label>
                                          <select name="org" id="org" class="form-control select2"  onchange="callselfsr()">
                                                <option value="">Select Organisation</option>
                                                <?php
                                                $sqll = mysqli_query($con, "select id, organisation from `prj_organisation` where status='1'") or die(mysqli_error($con));
                                                while ($rr = mysqli_fetch_object($sqll)) {
                                                      $orgOptId   = $rr->id;
                                                      $orgOptName = strtoupper($rr->organisation);   // $organisation ko touch mat karo
                                                ?>
                                                      <option value="<?php echo $orgOptId; ?>" <?php if ($orgns == $orgOptId) echo 'selected'; ?>><?php echo $orgOptName; ?></option>
                                                <?php } ?>
                                          </select>
                                    </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                          <label for="pname">Project Name</label>
                                          <select name="pname" id="pname" class="form-control select2"  onchange="callselfsr()">
                                                <option value="">Select Project</option>
                                                <?php
                                                $custqry = $db->getRecordsfromDatabase("id,pname", "prj_project", "status='1'", "id ASC", "");
                                                while ($custrec = $custqry->fetch_assoc()) {
                                                      $id = $custrec['id'];
                                                      $subtypenm = ucwords(strtolower($custrec['pname']));
                                                ?>
                                                      <option value="<?php echo $id ?>" <?php if ($p_id != 0 && $p_id == $id) echo 'selected' ?>><?php echo $subtypenm ?></option>
                                                <?php } ?>
                                          </select>
                                    </div>
                              </div>
                              <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                          <label for="spname">Sub-project Name</label>
                                          <select name="spname" id="spname" class="form-control select2"  onchange="callselfsr()">
                                                <option value="">Select Sub-project</option>
                                                <?php
                                                $custqry = $db->getRecordsfromDatabase("id,spname", "prj_subproject", "status='1'", "id ASC", "");
                                                while ($custrec = $custqry->fetch_assoc()) {
                                                      $id = $custrec['id'];
                                                      $subtypenm = ucwords(strtolower($custrec['spname']));
                                                ?>
                                                      <option value="<?php echo $id ?>" <?php if ($sp_id != 0 && $sp_id == $id) echo 'selected' ?>><?php echo $subtypenm ?></option>
                                                <?php } ?>
                                          </select>
                                    </div>
                              </div>
                        </div>

                        <!-- ===================== LEDGER INFO ===================== -->
                        <div class="ledger-info">
                              <div class="row">
                                    <div class="col-sm-6 col-xs-12">
                                          <strong>Ledger Name : </strong><?= $cust_id_name ?><br>
                                          <strong>Organisation : </strong><?= $organisation ?>
                                    </div>
                                    <div class="col-sm-6 col-xs-12">
                                          <strong>Period : </strong><?= $fmfd ?> to <?= $fmtd ?><br>
                                          <strong>Category : </strong><?= $category !== '' ? $category : 'ALL' ?>
                                          <?php if (isset($ob)) { ?><br><strong>Opening Balance : </strong>&#8377;<?= $ob ?><?php } ?>
                                    </div>
                              </div>
                        </div>

                        <!-- ===================== LEDGER TABLE (scrolls inside its own box) ===================== -->
                        <div class="ledger-scroll">
                        <table class="table table-hover table-bordered" id="example2" width="100%">
                              <thead>
                                    <tr class="info">
                                        <th style="text-align: center;">S/N</th>
                                        <th style="text-align: center;">Request Date</th>
                                        <th style="text-align: center;">Transaction Date</th>
                                        <th style="text-align: center;">Head</th>
                                        <th style="text-align: center;">Organisation</th>
                                        <th style="text-align: center;">Project</th>
                                        <th style="text-align: center;">Sub-project</th>
                                        <th style="text-align: center;">Particulars</th>
                                        <th style="text-align: center;">Reference No.</th>
                                        <th style="text-align: right;">Dr.</th>
                                        <th style="text-align: right;">Cr.</th>
                                        <th style="text-align: right;">Closing Balance</th>
                                    </tr>
                              </thead>
                              <tbody>
                              <?php
                              
                              $sl = 0; $balance = 0; $totDr = 0; $totCr = 0;
                              // ---------- all ledger rows come from the common function ----------
                              $ledgerRows = $db->getSalaryWagesLedger($from_date, $to_date, $orgns, $p_id, $sp_id, $category, $cust_id);

                              $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 50;      // rows per page
                              if (!in_array($limit, [25, 50, 100, 200, 500])) $limit = 50;

                              $total_data  = count($ledgerRows);
                              $total_links = (int)ceil($total_data / $limit);
                              $page        = isset($_GET['page']) ? (int)$_GET['page'] : 1;
                              $page        = max(1, min(max(1, $total_links), $page));
                              $start       = ($page - 1) * $limit;        // rows before this page
                              $endRow      = $start + $limit;
                              $rowNo       = 0;

                              foreach ($ledgerRows as $row) {
                                    $rowNo++;
                                    if ($rowNo > $start && $rowNo <= $endRow) {
                                          // row of the current page
                                          printRow(
                                                $row['date'],
                                                $row['transaction_date'],
                                                $row['head'],
                                                $row['org'],
                                                $row['prj'],
                                                $row['sprj'],
                                                $row['particulars'],
                                                $row['ref'],
                                                (float)$row['dr'],
                                                (float)$row['cr'],
                                                $sl, $balance, $totDr, $totCr,
                                                $row['dtype'] ?? '',
                                                $row['did'] ?? 0,
                                                $row['gtype'] ?? '',
                                                $row['gid'] ?? 0
                                          );
                                    } else {
                                          // row of another page : keep S/N, closing balance and totals correct
                                          $sl++;
                                          $balance += ((float)$row['cr'] - (float)$row['dr']);
                                          $totDr   += (float)$row['dr'];
                                          $totCr   += (float)$row['cr'];
                                    }
                              }

                              if ($sl == 0) {
                                    echo '<tr><td colspan="12" align="center">No records found</td></tr>';
                              }
                              ?>
                                    <tr style="font-weight:bold;background:#f2f2f2">
                                        <td colspan="9" align="right">Grand Total</td>
                                        <td align="right"><?= number_format($totDr, 2) ?></td>
                                        <td align="right"><?= number_format($totCr, 2) ?></td>
                                        <td align="right"><?= number_format($balance, 2) ?></td>
                                    </tr>
                              </tbody>
                        </table>
                        </div>
                        

                        <?php
                        // ====================== PAGINATION (company style) ======================
                        $page_links = [];
                        $side_count = 1;
                        $pg_start = max(1, $page - $side_count);
                        $pg_end   = min($total_links, $page + $side_count);

                        // Calculate actual data range being shown
                        $showing_start = $total_data > 0 ? ($page - 1) * $limit + 1 : 0;
                        $showing_end   = min($total_data, $page * $limit);

                        if ($pg_start > 2) {
                              $page_links[] = 1;
                              $page_links[] = 2;
                              $page_links[] = '...';
                        } else {
                              for ($k = 1; $k < $pg_start; $k++) {
                                    $page_links[] = $k;
                              }
                        }

                        for ($k = $pg_start; $k <= $pg_end; $k++) {
                              $page_links[] = $k;
                        }

                        if ($pg_end < $total_links - 2) {
                              $page_links[] = '...';
                              $page_links[] = $total_links - 1;
                              $page_links[] = $total_links;
                        } else {
                              for ($k = $pg_end + 1; $k <= $total_links; $k++) {
                                    $page_links[] = $k;
                              }
                        }

                        $pgHtml = '
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                        Showing ' . $showing_start . ' to ' . $showing_end . ' of ' . $total_data . ' entries
                        </div>
                        <div class="col-lg-8 col-md-6 col-sm-6 col-xs-12 text-right">
                        <div class="pagination-container">
                              <nav>
                                    <ul class="pagination m-0">';

                        if ($page > 1) {
                              $pgHtml .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(1)">First</a></li>';
                              $pgHtml .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page - 1) . ')">Previous</a></li>';
                        } else {
                              $pgHtml .= '<li class="page-item disabled"><a class="page-link" href="#">First</a></li>';
                              $pgHtml .= '<li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>';
                        }

                        foreach ($page_links as $p) {
                              if ($p === '...') {
                                    $pgHtml .= '<li class="page-item disabled"><a class="page-link" href="#">...</a></li>';
                              } elseif ($p == $page) {
                                    $pgHtml .= '<li class="page-item active"><a class="page-link" href="#">' . $p . '</a></li>';
                              } else {
                                    $pgHtml .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $p . ')">' . $p . '</a></li>';
                              }
                        }

                        if ($page < $total_links) {
                              $pgHtml .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . ($page + 1) . ')">Next</a></li>';
                              $pgHtml .= '<li class="page-item"><a class="page-link" href="javascript:void(0)" onClick="navPage(' . $total_links . ')">Last</a></li>';
                        } else {
                              $pgHtml .= '<li class="page-item disabled"><a class="page-link" href="#">Next</a></li>';
                              $pgHtml .= '<li class="page-item disabled"><a class="page-link" href="#">Last</a></li>';
                        }

                        $pgHtml .= '</ul></nav></div></div>';
                        ?>
                        <div class="row m-0" id="pagination_div">
                              <?= $pgHtml ?>
                        </div>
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
    </body>
</html>