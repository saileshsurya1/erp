 <?php
    require_once('../../../auth.php');
    require_once('../../../authadmin.php');
    require_once('../../../config.php');
    require_once('../../dbFun.php');
    include('../../../approvalmatrixfunction.php');
    require_once '../../../new_header.php';
    //======================================================================================
    # Module Name: Finance Module
    # Page Name: Project Credit limit Entry List. 
    # About Page: This page is used for Project Credit limit list front view page request listing.
    # Creation By: Sreedhar Panigrahi
    # Creation Date: 28-06-2024
    # Modification By: Sreedhar Panigrahi
    # Modification Date: 28-06-2024 
    # Linked Page(s): Ajax_listing_page.php
    # Database Tables: project_cr_limit, project_cr_limit_history 
    //======================================================================================

    $db = new Dbfun($con);
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $curentDate = date('Y-m-d');
    ?>
 <?php $ttype = $_GET['tab_type']; ?>
 <title>Project Credit Limit: Suryam Group</title>
 <link rel="stylesheet" href="table_style_newDesign.css">
 <style type="text/css">
     #alltab .table-responsive {
         overflow-x: unset !important;
     }

     #ProjectCrEntList thead {
         position: sticky;
         top: 50px;
         z-index: 999;
         background: #f9f9f9;
     }

     @media (min-width: 320px) and (max-width: 767px) {
         #ProjectCrEntList thead {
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
             <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                 <div class="panel tabbed-panel panel-info">
                     <div class="panel-heading clearfix p-0">
                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                             <ul class="nav nav-tabs ">
                                 <?php if (!(isset($_GET['tab_type'])) && $_GET['tab_type'] == "") {
                                        $atv = 'active';
                                    } else {
                                        $atv = "";
                                    } ?>
                                 <?php if ((isset($_GET['tab_type'])) && $_GET['tab_type'] == "pending") {
                                        $patv = 'active';
                                    } else {
                                        $patv = "";
                                    } ?>
                                 <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "apprv") {
                                        $eatv = 'active';
                                    } else {
                                        $eatv = "";
                                    } ?>
                                 <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == "recheck") {
                                        $reatv = 'active';
                                    } else {
                                        $reatv = "";
                                    }
                                    if (isset($_GET['tab_type']) && $_GET['tab_type'] == "cancel") {
                                        $ratv = 'active';
                                    } else {
                                        $ratv = "";
                                    }
                                    if (isset($_GET['tab_type']) && $_GET['tab_type'] == "hold") {
                                        $halt = 'active';
                                    } else {
                                        $halt = "";
                                    }
                                    $allcount = $db->noofRecordcheck('id', 'project_cr_limit', '', '');
                                    if ($allcount == '') $allcount = 0;
                                    $pencount = $db->noofRecordcheck('id', 'project_cr_limit', 'status IN(0,2)', '');
                                    if ($pencount == '') $pencount = 0;
                                    $rechkcount = $db->noofRecordcheck('id', 'project_cr_limit', 'status = "3"', '');
                                    if ($rechkcount == '') $rechkcount = 0;
                                    $haltcount = $db->noofRecordcheck('id', 'project_cr_limit', 'status = "4"', '');
                                    if ($haltcount == '') $haltcount = 0;
                                    $cancount = $db->noofRecordcheck('id', 'project_cr_limit', 'status = "6"', '');
                                    if ($cancount == '') $cancount = 0;
                                    $appvcount = $db->noofRecordcheck('id', 'project_cr_limit', 'status = "1"', '');
                                    if ($appvcount == '') $appvcount = 0;

                                    ?>
                                 <li class="<?php echo $atv; ?>"><a href="projectCrList.php">All <span class="badge badge-pill badge-primary   "> <?php echo $allcount; ?></span></a></li>

                                 <li class="<?php echo $patv; ?>"><a href="projectCrList.php?tab_type=pending">Pending <span class="badge badge-pill badge-primary"> <?php echo $pencount; ?></span></a></li>

                                 <li class="<?php echo $reatv; ?>"><a href="projectCrList.php?tab_type=recheck">Recheck <span class="badge badge-pill badge-primary"> <?php echo $rechkcount; ?></span></a></li>

                                 <li class="<?php echo $halt; ?>"><a href="projectCrList.php?tab_type=hold">Hold <span class="badge badge-pill badge-primary"> <?php echo $haltcount; ?></span></a></li>

                                 <li class="<?php echo $ratv; ?>"><a href="projectCrList.php?tab_type=cancel">Cancel <span class="badge badge-pill badge-primary"> <?php echo $cancount; ?></span></a></li>

                                 <li class="<?php echo $eatv; ?>"><a href="projectCrList.php?tab_type=apprv">Approved <span class="badge badge-pill badge-primary"> <?php echo $appvcount; ?></span></a></li>

                             </ul>
                         </div>
                         <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 p-2">
                             <h5 class="fw-bolder m-0 pt-1 text-center">Project Credit Limit</h5>
                         </div>
                         <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                             <div class="list_icon text-right mr-1">
                                 <a class="btn btn-social-icon" onclick="load_data('', '' , 88)" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                 <a class="btn btn-social-icon" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                 <a class="btn btn-social-icon" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                 <!--<a href="ProjectCrLimitForm.php" class="btn btn-danger btn-xs fw-bolder">Add Limit</a>-->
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
                                                         <!-- <div class="input-group"> -->
                                                         <input type="date" name="fdate" class="form-control" id="fdate" value="" placeholder="Date From" oninput="handleDateSelection()">
                                                         <!-- <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </div> -->
                                                     </div>
                                                 </div>
                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                     <div class="form-group mb-1">
                                                         <!-- <div class="input-group"> -->
                                                         <input type="date" name="edate" class="form-control" id="todate" value="" placeholder="Date To" oninput="handleDateSelection()">
                                                         <!-- <span class="input-group-addon"><i class="fa-duotone fa-calendar-days" style="--fa-primary-color: #0a0a0a; --fa-secondary-color: #030303;"></i></span>
                                                        </div> -->
                                                     </div>
                                                 </div>
                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                     <div class="form-group mb-1">
                                                         <select name="pname" id="pname" class="form-control select2" onChange="load_data('1', 0,'')">
                                                             <option value="">Project Name</option>
                                                             <?php
                                                                $supquery = mysqli_query($con, "SELECT DISTINCT b.id,b.pname FROM  `prj_project` b ORDER BY b.pname ASC");
                                                                while ($res = mysqli_fetch_object($supquery)) {
                                                                    $invno_ID = $res->id;
                                                                    $pname = $res->pname;
                                                                ?>
                                                                 <option value="<?php echo $invno_ID; ?>"><?php echo $pname ?></option>
                                                             <?php } ?>
                                                         </select>
                                                     </div>
                                                 </div>
                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                     <div class="form-group mb-1">
                                                         <select name="pvalue" id="pvalue" class="form-control select2" onChange="load_data('1', 0,'')">
                                                             <option value="">Project Value</option>

                                                             <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT  Orginal_value FROM `project_cr_limit` ORDER BY `Orginal_value` DESC ");
                                                                while ($fetchemprs = mysqli_fetch_object($fetchemp)) {
                                                                    $Orginal_value = $fetchemprs->Orginal_value;

                                                                ?>
                                                                 <option value="<?php echo $Orginal_value; ?>">&#x20B9 <?php echo $Orginal_value; ?></option>
                                                             <?php } ?>
                                                         </select>
                                                     </div>
                                                 </div>
                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                     <div class="form-group mb-1">
                                                         <select name="cr_percent" id="cr_percent" class="form-control select2" onChange="load_data('1', 0,'')">
                                                             <option value="">Credit Percentage</option>
                                                             <?php
                                                                $fetchdept = mysqli_query($con, "SELECT credit_prcnt FROM `project_cr_limit` ORDER BY `credit_prcnt` DESC ");

                                                                while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                                    $credit_prcnt =  $fetchdeptrs->credit_prcnt;
                                                                ?>
                                                                 <option value="<?php echo $credit_prcnt; ?>"><?php echo $credit_prcnt; ?> &percnt;</option>
                                                             <?php } ?>
                                                         </select>
                                                     </div>
                                                 </div>
                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                     <div class="form-group mb-1">
                                                         <select name="cr_amount" id="cr_amount" class="form-control select2" onChange="load_data('1', 0,'')">
                                                             <option value="">Credit Amount</option>
                                                             <?php
                                                                $fetchdept = mysqli_query($con, "SELECT credit_amount FROM `project_cr_limit` ORDER BY `credit_amount` DESC ");
                                                                while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                                    $credit_amount =  $fetchdeptrs->credit_amount;
                                                                ?>
                                                                 <option value="<?php echo $credit_amount; ?>">&#8377; <?php echo $credit_amount; ?></option>
                                                             <?php } ?>
                                                         </select>
                                                     </div>
                                                 </div>
                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                     <div class="form-group mb-1">
                                                         <select name="created_by" id="created_by" class="form-control select2" onChange="load_data('1', 0,'')">
                                                             <option value="">Created By</option>
                                                             <?php
                                                                $fetchdept = mysqli_query($con, "SELECT id,fullname FROM `mstr_emp` ORDER BY `fullname` ASC ");
                                                                while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                                    $fullname =  $fetchdeptrs->fullname;
                                                                    $id =  $fetchdeptrs->id;
                                                                ?>
                                                                 <option value="<?php echo $id; ?>"><?php echo $fullname; ?></option>
                                                             <?php } ?>
                                                         </select>
                                                     </div>
                                                 </div>
                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                     <div class="form-group mb-1">
                                                         <select name="c_status" id="c_status" class="form-control select2" onChange="load_data('1', 0,'')">
                                                             <option value="">Credit Status</option>
                                                             <option value="1">Active</option>
                                                             <option value="0">Experied</option>
                                                         </select>
                                                     </div>
                                                 </div>
                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                     <div class="form-group mb-1">
                                                         <select name="status" id="status" class="form-control select2" <?php if (isset($_GET['tab_type'])) {
                                                                                                                            echo 'disabled';
                                                                                                                        } ?> onChange="load_data('1', 0,'')">
                                                             <option value="">Approval Status</option>
                                                             <option value="2" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'pending') {
                                                                                    echo 'selected';
                                                                                } ?>> Pending</option>
                                                             <option value="1" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'apprv') {
                                                                                    echo 'selected';
                                                                                } ?>>Approved</option>
                                                             <option value="3" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'recheck') {
                                                                                    echo 'selected';
                                                                                } ?>>Recheck</option>
                                                             <option value="6" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'cancel') {
                                                                                    echo 'selected';
                                                                                } ?>>Cancel</option>
                                                         </select>
                                                     </div>
                                                 </div>

                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                     <div class="input-group ">
                                                         <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('1', 0,'')">
                                                         <span class="input-group-btn">
                                                             <button class="btn btn-default" type="button" onClick="load_data('', 0,'1')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                             </button>
                                                         </span>
                                                     </div>
                                                 </div>
                                                 <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 d-flex justify-content-end align-items-center">
                                                     <div class="input-group">
                                                         <a class="btn btn-bitbucket mr-2" onclick="srclear()"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                     </div>
                                                     <div class="form-gorup">
                                                         <div class="dropdown ">
                                                             <span class="table_filtericon mb-1" style="width: fit-content; display: block;" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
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
                                                     <div class="num_rows ml-1">
                                                         <!--Show Numbers Of Rows -->
                                                         <select class="form-control" name="state" id="maxRows">
                                                             <option value="10" <?php if ($_SESSION['maxRow'] == '10') {
                                                                                    echo "selected";
                                                                                } ?>>10</option>
                                                             <option value="25" <?php if ($_SESSION['maxRow'] == '25') {
                                                                                    echo "selected";
                                                                                } ?>>25</option>
                                                             <option value="50" <?php if ($_SESSION['maxRow'] == '50') {
                                                                                    echo "selected";
                                                                                } ?>>50</option>
                                                             <option value="100" <?php if ($_SESSION['maxRow'] == '100') {
                                                                                        echo "selected";
                                                                                    } ?>>100</option>
                                                             <option value="200" <?php if ($_SESSION['maxRow'] == '200') {
                                                                                        echo "selected";
                                                                                    } ?>>200</option>

                                                         </select>
                                                     </div>

                                                 </div>
                                             </div>
                                         </form>
                                     </div>
                                 </div>

                                 <div class="table-responsive">
                                     <table class="table table-striped table-bordered table-hover w-100" id="ProjectCrEntList" style="margin-bottom:3px !important">
                                         <thead class="bg-dark">
                                             <tr>
                                                 <th id="sn" class="text-center fw-bold">Sl. No</th>
                                                 <th id="Name" class="text-center fw-bold"> Project Name</th>
                                                 <th id="Value" class="text-center fw-bold" style="width: 120px;"> Project Value</th>
                                                 <th id="Percentage" class="text-center fw-bold" style="width: 50px;">Credit(%)</th>
                                                 <th id="Amount" class="text-center fw-bold"> Credit Amount</th>
                                                 <th id="Active" class="text-center fw-bold" style="width:74px">Active Date </th>
                                                 <th id="Expiry" class="text-center fw-bold" style="width:74px">Expiry Date</th>
                                                 <th id="Created" class="text-center fw-bold"> Created By</th>
                                                 <th id="On" class="text-center fw-bold" style="width:74px"> Created On</th>
                                                 <th id="sts" class="text-center fw-bold" style="width: 70px;">Status </th>
                                                 <th id="stsd" class="text-center fw-bold" style="width: 150px;"> Status Details</th>
                                                 <!-- Santosh -->
                                                 <?php
                                                    $histrytable   = "project_cr_limit_history";
                                                    $history_stage = "stage";
                                                    echo getApprover_delay_dynamic_th($con, $histrytable, $history_stage);
                                                    ?>
                                                 <!-- Santosh -->
                                                 <th id="actn" class="text-center fw-bold" style="width: 130px;">Action </th>
                                             </tr>
                                         </thead>
                                         <tbody>

                                         </tbody>
                                     </table>


                                 </div>
                                 <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                     <div id="rows_count"></div>
                                 </div>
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
 <?php require_once('../../../new_footer.php'); ?>

 <script>
     $(document).ready(function() {
         let th = $('#ProjectCrEntList th').map(function() {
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
                     $('#ProjectCrEntList td, #ProjectCrEntList th').show();
                     $('.table_column_filter .toggles :checkbox').prop('checked', true);
                 } else {
                     $('#ProjectCrEntList td, #ProjectCrEntList th').hide();
                     $('.table_column_filter .toggles :checkbox').prop('checked', false);
                 }
                 $('#ProjectCrEntList td, #ProjectCrEntList th').toggle(status);
             } else {
                 $('#ProjectCrEntList td:nth-child(' + (th.indexOf(value) + 1) + '), #ProjectCrEntList th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
             }
         }
         $form.on('change', toggleColumn);
     });
     $(".table_filtericon").click("on", function() {
         $(".table_column_filter").toggleClass("open");
     });
 </script>


 <script>
     function storeCurrentPageURL() {
         sessionStorage.setItem('previousPageURLsSpjCrl', window.location.href);
     }

     function srclear() {
         location.reload();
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

     function handleDateSelection() {
         var startDate = document.getElementById("fdate").value;
         var endDate = document.getElementById("todate").value;
         load_data('', 0, '1');
     }

     function getTodayDate() {
         var today = new Date();
         var dd = String(today.getDate()).padStart(2, '0');
         var mm = String(today.getMonth() + 1).padStart(2, '0'); // January is 0!
         var yyyy = today.getFullYear();
         return yyyy + '-' + mm + '-' + dd;
     }

     function formatDate(date) {
         var d = new Date(date);
         var year = d.getFullYear();
         var month = ('0' + (d.getMonth() + 1)).slice(-2);
         var day = ('0' + d.getDate()).slice(-2);
         return year + '-' + month + '-' + day;
     }

     // Santosh
     var module = "Finance";
     var sub_module = "Credit Limit";
     var sub_sub_module = "Project Credit Limit";
     var sub_sub_module2 = "Add Credit Limit";
     var module_dtls = "finance/CreditLimit/ProjectCrL/projectCrList.php";
     var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";
     var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
     // End

     function load_data(current, start, typeS) {
         var caltype = typeS;
         var limit = $('#maxRows').val();
         $('#sRiD td, #sRiD th').show();
         $('.table_column_filter .toggles :checkbox').prop('checked', true);

         var query = "SELECT a.*, b.pname, c.fullname FROM `project_cr_limit` a LEFT JOIN prj_project b ON a.project_id = b.id  LEFT JOIN mstr_emp c ON a.created_by = c.id LEFT JOIN ( SELECT ref_id, MAX(approve_date) AS max_approve_date FROM project_cr_limit_history GROUP BY ref_id) d ON a.id = d.ref_id LEFT JOIN project_cr_limit_history e ON d.ref_id = e.ref_id AND d.max_approve_date = e.approve_date WHERE a.id IS NOT NULL  ";
         var dk = '';
         <?php if ($ttype == 'pending') { ?>
             query += " AND (a.status ='0' OR a.status ='2') "
         <?php } else if ($ttype == 'recheck') { ?>
             query += " AND  a.status ='3' ";
         <?php } else if ($ttype == 'cancel') { ?>
             query += " AND a.status ='6' ";
         <?php } else if ($ttype == 'apprv') { ?>
             query += " AND a.status ='1' "
         <?php } else if ($ttype == 'hold') { ?>
             query += " AND a.status ='4' ";
         <?php } else { ?> dk = 'all'
         <?php } ?>

         if (start != "") {
             var start = "<?php echo $_SESSION['pgNum']; ?>";
         }
         var fdate = $("#fdate").val();
         var todate = $("#todate").val();
         var pname = $("#pname").val();

         var pvalue = $("#pvalue").val();
         var cr_percent = $("#cr_percent").val();
         var cr_amount = $("#cr_amount").val();
         var created_by = $("#created_by").val();
         var c_status = $("#c_status").val();
         var status = $("#status").val();
         var altbsurch = $("#altbsurch").val();

         if (fdate) {
             fdate = formatDate(fdate);
             console.log(fdate)
         }
         if (todate) {
             todate = formatDate(todate);
         }
         if (fdate !== '' && todate !== '') {
             query += " AND (a.`created_dt` BETWEEN '" + fdate + "' AND '" + todate + "')";
         } else if (fdate !== '') {
             query += " AND a.`created_dt` LIKE '%" + fdate + "%'";
         } else if (todate !== '') {
             query += " AND a.`created_dt` LIKE '%" + todate + "%'";
         }
         if (pname != '') {
             query += " AND b.`id` = '" + pname + "'";
         }

         if (pvalue != '') {
             query += " AND a.`Orginal_value` LIKE '%" + pvalue + "%'";
         }
         if (cr_percent != '') {
             query += " AND a.`credit_prcnt` LIKE '%" + cr_percent + "%'";
         }
         if (cr_amount != '') {
             query += " AND a.`credit_amount` LIKE '%" + cr_amount + "%'";
         }
         if (created_by != '') {
             query += " AND c.`id` = '" + created_by + "'";
         }
         if (c_status != '') {
             var todayDate = getTodayDate();
             if (c_status == '1') { // Active
                 query += " AND a.`exp_date` >= '" + todayDate + "'";
                 query += " AND a.`form_date` <= '" + todayDate + "'";
             } else if (c_status == '0') { // Expired
                 query += " AND  a.`exp_date` < '" + todayDate + "' ";
             }
         }

         if (status != '' && dk == 'all') {
             if (status == 2) {
                 query += " AND (a.`status` = '0' OR a.`status` = '2')";
             } else {
                 query += " AND a.`status` = '" + status + "'";
             }
         }
         if (altbsurch != "") {
             query += " AND ( b.`pname` LIKE '%" + altbsurch + "%' OR a.`credit_prcnt` LIKE '%" + altbsurch + "%' OR a.`credit_amount` LIKE '%" + altbsurch + "%' OR a.Orginal_value LIKE '%" + altbsurch + "%' OR DATE_FORMAT(a.created_dt, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(a.`form_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR DATE_FORMAT(a.`exp_date`, '%d-%m-%Y') LIKE '%" + altbsurch + "%' OR c.fullname LIKE '%" + altbsurch + "%' )"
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
             sortby = " ORDER BY a.`id` DESC ";
         }
         if (field == 'sn') {
             query += " ORDER BY `a`.`id` ";
         } else if (field == 'Name') {
             query += " ORDER BY `b`.`pname` ";
         } else if (field == 'Value') {
             query += " ORDER BY `a`.`Orginal_value` ";
         } else if (field == 'Percentage') {
             query += " ORDER BY `a`.`credit_prcnt` ";
         } else if (field == 'Amount') {
             query += " ORDER BY `a`.`credit_amount` ";
         } else if (field == 'Active') {
             query += " ORDER BY `a`.`form_date` ";
         } else if (field == 'Expiry') {
             query += " ORDER BY `a`.`exp_date` ";
         } else if (field == 'Created') {
             query += " ORDER BY `c`.`fullname` ";
         } else if (field == 'On') {
             query += " ORDER BY `a`.`created_dt` ";
         } else if (field == 'sts') {
             query += " ORDER BY `a`.`status` ";
         } else if (field == 'stsd') {
             query += " ORDER BY `a`.`status`, `a`.`stageNo` ";
         } else if (field == 'actn') {
             query += " ORDER BY `a`.`id` ";
         }

         query += sortby;
         // alert(query)

         if (caltype == '99' || caltype == '999') { // 99 listting column excel  // 999 = all excel type
             $.ajax({
                 url: "downExlPrjCrLimitList.php",
                 method: "POST",
                 data: {
                     query: query,
                     caltype: caltype,
                     pageNam: dk
                 },
                 responseType: 'blob',
                 success: function(data) {
                     var blob = new Blob([data], {
                         type: 'text/csv'
                     });
                     var link = document.createElement('a');
                     link.href = window.URL.createObjectURL(blob);
                     link.download = "<?php echo $ttype; ?>_ProjectCrditLimitList.csv";
                     document.body.appendChild(link);
                     link.click();
                     document.body.removeChild(link);
                 }
             })
             // Santosh
             if (caltype == '99') {
                 allActivity('Excel Data');
             } else if (caltype == '999') {
                 allActivity('All Excel Data');
             }
             // End Santosh
         } else if (caltype == '88') {
             var url = "downPDFSubprojectCrLimitList.php?query=" + encodeURIComponent(query) + "&caltype=" + caltype + "&pageNam=" + dk;
             window.open(url, '_blank'); // Open in new tab
             // Santosh
             allActivity('PDF Data');
             // End
         } else {
             $.ajax({
                 url: "<?php echo SITE_URL; ?>/basic/finance/CreditLimit/ProjectCrL/AjaxGetList.php",
                 method: "POST",
                 data: {
                     query: query,
                     page: current,
                     limit: limit,
                     start: start,
                     pageNam: dk,
                     pageRedirect: 'lst1'
                 },
                 beforeSend: function() {
                     $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="path/to/logo.png" /></svg></div>');
                 },
                 success: function(data) {
                     try {
                         var obj = jQuery.parseJSON(data);
                         if (obj.error) {
                             console.error('Error: ' + obj.error);
                             alert('Error: ' + obj.error);
                         } else {
                             $('tbody').html(obj['tbl']);
                             $('#rows_count').html(obj['pgHtml']);
                         }
                     } catch (e) {
                         console.error('Invalid JSON: ' + data);
                         alert('Error: Invalid server response. Please try again later.');
                     }
                 },
                 error: function(xhr, status, error) {
                     console.error('AJAX Error: ' + status + ' - ' + error);
                     alert('AJAX Error: ' + status + ' - ' + error);
                 }
             });

         }

     }


     function navPage(current) {
         $('li.page-item').removeClass('active');
         $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
         load_data(current);
     }
     $(document).ready(function() {
         load_data(1, '', '');
         $('#ProjectCrEntList th').addClass('sorting');
         $("#entrybtn").click(function() {
             window.location.href = '../voucher_entrys.php';
         })
         $('#maxRows').change(function() {
             load_data('1', '', '1');
         });

     });
     $('#ProjectCrEntList th').on("click", function() {
         if ($(this).hasClass("desc")) {
             $('#ProjectCrEntList th').removeClass('desc');
             $('#ProjectCrEntList th').removeClass('asc');
             $(this).addClass('asc');
         } else {
             $('#ProjectCrEntList th').removeClass('desc');
             $('#ProjectCrEntList th').removeClass('asc');
             $(this).addClass('desc');
         }
         load_data();
     });
     // AJAX function to all activity Santosh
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
     // End
 </script>