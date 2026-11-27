<?php require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

$first_approve = array('43'); //samarendra
$second_approve = array('584'); //prabodh

?>


<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<link rel="stylesheet" href="table_style_newDesign.css">
<?php $ttype = $_GET['tab_t'];
// echo "<script>alert('$ttype');</script>";
?>
<title>LC Assigment List : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2">
                            <ul class="nav nav-tabs">
                                <?php
                                if ($ttype == '') {
                                    $altb = 'active';
                                } else {
                                    $altb = '';
                                }
                                if ($ttype == 'myreq') {
                                    $tabrl = 'active';
                                } else {
                                    $tabrl = '';
                                }
                                if ($ttype == 'myrech') {
                                    $tablivel = 'active';
                                } else {
                                    $tablivel = '';
                                }
                                if ($ttype == 'pen38') {
                                    $tablpen38 = 'active';
                                } else {
                                    $tablpen38 = '';
                                }

                                $all_list = mysqli_query($con, "SELECT COUNT(id) AS allcount FROM `fin_lcasgn` WHERE `status`='1' ");
                                $resultsp1 = mysqli_fetch_object($all_list);

                                $my_request_list = mysqli_query($con, "SELECT COUNT(id) AS myreqcount FROM fin_lcasgn WHERE status='1' AND created_by='" . $sessionid . "' ");
                                $resultsp2 = mysqli_fetch_object($my_request_list);

                                $recheck_list = mysqli_query($con, "SELECT COUNT(id) AS myrchcount FROM fin_lcasgn WHERE status='1' AND created_by='" . $sessionid . "' AND aprv_status IN ('3','4') ");
                                $resultsp = mysqli_fetch_object($recheck_list);
                                ?>

                                <li class="<?php echo $altb; ?>"><a href=" lcasgnlist.php">All <span class="badge badge-pill badge-primary   "> <?php echo $resultsp1->allcount; ?></span> </a></li>
                                <li class="<?php echo $tabrl; ?>"><a href="lcasgnlist.php?tab_t=myreq">My Request <span class="badge badge-pill badge-primary   "> <?php echo $resultsp2->myreqcount; ?></span></a></li>
                                <li class="<?php echo $tablivel; ?>"><a href="lcasgnlist.php?tab_t=myrech">My Recheck <span class="badge badge-pill badge-primary   "> <?php echo $resultsp->myrchcount; ?></span></a></li>

                                <?php
                                if (in_array($sessionid, $first_approve) || in_array($sessionid, $second_approve)) {
                                    $where_pending = '';
                                    if (in_array($sessionid, $first_approve)) {
                                        $where_pending .= "aprv_status='0'";
                                    }

                                    if (in_array($sessionid, $second_approve)) {
                                        $where_pending .= "aprv_status='1'";
                                    }

                                    $pending_list = mysqli_query($con, "SELECT COUNT(id) AS pen38cnt FROM fin_lcasgn WHERE " . $where_pending . " ");
                                    $resultsp3 = mysqli_fetch_object($pending_list);
                                ?>
                                    <li class="<?php echo $tablpen38; ?>"><a href="lcasgnlist.php?tab_t=pen38"> Pendings <span class="badge badge-pill badge-primary   "> <?php echo $resultsp3->pen38cnt; ?></span></a></li>
                                <?php
                                } ?>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">LC Assigment List</h5>
                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mr-1">
                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                                <a class="btn btn-social-icon" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a class="btn btn-social-icon" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="lcasgnentry.php" class="btn btn-danger btn-xs fw-bolder">LC Assigment</a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id=" lcentrylist.php">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <!-- <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <div class="form-group">
                                                                                          <input type="date" name="fdate" class="form-control" id="fdate" value="" placeholder="Date From" oninput="handleDateSelection()">

                                                                                    </div>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <div class="form-group">
                                                                                          <input type="date" name="edate" class="form-control" id="todate" value="" placeholder="Date To" oninput="handleDateSelection()">

                                                                                    </div>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="inv_numb" id="inv_numb" class="form-control select2" onChange="load_data('', 0,'')">
                                                                                          <option value="">Invoice Number</option>
                                                                                          <?php
                                                                                            $supquery = mysqli_query($con, "SELECT DISTINCT b.invno FROM `fin_voucher` b ORDER BY b.id DESC");
                                                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                                                $invno_ID = $res->id;
                                                                                                $invno = $res->invno;
                                                                                            ?>
                                                                                                <option value="<?php echo $invno; ?>"><?php echo $invno ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="inv_amnt" id="inv_amnt" class="form-control select2" onChange="load_data('', 0,'')">
                                                                                          <option value="">Invoice Amount</option>

                                                                                          <?php $fetchemp = mysqli_query($con, "SELECT DISTINCT totalamount FROM `fin_voucher` ORDER BY `id` DESC ");
                                                                                            while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                                                                                <option value="<?php echo $fetchemprs->totalamount; ?>"> &#8377 <?php echo $fetchemprs->totalamount; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>

                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="vend_name" id="vend_name" class="form-control select2" onChange="load_data('', 0,'')">
                                                                                          <option value="">Vendor Name</option>
                                                                                          <?php
                                                                                            $fetchdept = mysqli_query($con, "SELECT id,vendor_name FROM `prj_vendor` ORDER BY `id` DESC ");

                                                                                            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {

                                                                                                $vendor_name =  $fetchdeptrs->vendor_name;
                                                                                                $id =  $fetchdeptrs->id;


                                                                                            ?>
                                                                                                <option value="<?php echo $id; ?>"><?php echo $vendor_name; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="prj_name" id="prj_name" class="form-control select2" onChange="load_data('', 0,'')">
                                                                                          <option value="">Project Name</option>
                                                                                          <?php
                                                                                            $fetchdept = mysqli_query($con, "SELECT id,pname FROM `prj_project` ORDER BY `id` DESC ");
                                                                                            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                                                                $pname =  $fetchdeptrs->pname;
                                                                                                $id =  $fetchdeptrs->id;
                                                                                            ?>
                                                                                                <option value="<?php echo $id; ?>"><?php echo $pname; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="jo_no" id="jo_no" class="form-control select2" onChange="load_data('', 0,'')">
                                                                                          <option value="">Job Order Number</option>
                                                                                          <?php
                                                                                            $fetchdept = mysqli_query($con, "SELECT a.jon,a.id FROM `prj_joborder_req`a WHERE a.second_stage_approve='1' ORDER BY a.id DESC ");
                                                                                            while ($fetchdeptrs = mysqli_fetch_object($fetchdept)) {
                                                                                                $jon =  $fetchdeptrs->jon;
                                                                                                $id =  $fetchdeptrs->id;
                                                                                            ?>
                                                                                                <option value="<?php echo $id; ?>"><?php echo $jon; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="status" id="status" class="form-control select2" <?php if (isset($_GET['tab_type'])) {
                                                                                                                                                        echo 'disabled';
                                                                                                                                                    } ?> onChange="load_data('', 0,'')">
                                                                                          <option value="">Approval Status</option>
                                                                                          <option value="2" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'pending') {
                                                                                                                echo 'selected';
                                                                                                            } ?>> Pending</option>
                                                                                          <option value="1" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'apprv') {
                                                                                                                echo 'selected';
                                                                                                            } ?>>Approved</option>
                                                                                          <option value="4" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'recheck') {
                                                                                                                echo 'selected';
                                                                                                            } ?>>Recheck</option>
                                                                                          <option value="3" <?php if (isset($_GET['tab_type']) && $_GET['tab_type'] == 'cancel') {
                                                                                                                echo 'selected';
                                                                                                            } ?>>Cancel</option>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group input-group ">
                                                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0,'')">
                                                                                    <span class="input-group-btn">
                                                                                          <button class="btn btn-default" type="button" onClick="load_data('', 0,'')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                                                          </button>
                                                                                    </span>
                                                                              </div>
                                                                        </div>

                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 mt-1">
                                                                              <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                                                                    <div class="text-center">
                                                                                          <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                                                                                    </div>
                                                                              </div> -->

                                                <!-- <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                                    <div class="mr-3">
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
                                                                              </div> -->
                                                <!-- <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                                                    <div class="form-group mb-1">

                                                                                          <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all fields" onclick="load_data('',0,'99')">
                                                                                                <i class="fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                                                    </div>
                                                                              </div> -->
                                                <!-- </div> -->
                                                <div class="col-lg-1 col-md-2 col-sm-2 col-xs-5  " style="padding: 0 0 0 5px;margin: 0 0 1px 0;">
                                                    <div class="num_rows">
                                                        <!--Show Numbers Of Rows -->
                                                        <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','')">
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
                                <div class="table-responsive" style="max-height: 589px; margin-bottom: 6px;">
                                    <table class="table table-striped table-bordered table-hover w-100" id="LCsEntlst" style="overflow-x:auto;">
                                        <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                            <tr>
                                                <th class="text-center" id="sl">Sl. </th>
                                                <th class="text-center" id="lcn">LC Request No</th>
                                                <th class="text-center" id="lcn">LC Entry No</th>
                                                <th class="text-center" id="lcn">LC Discounting No</th>
                                                <th class="text-center" id="org"> Organisation</th>
                                                <th class="text-center" id="ltyp">Loan Type</th>
                                                <th class="text-center" id="bnam">Bank Name</th>
                                                <th class="text-center" id="acno">A/C No</th>
                                                <th class="text-center" id="supn">Supplier</th>
                                                <th class="text-center" id="sacna" style="width: 110px;">Sanction Name</th>
                                                <th class="text-center" id="creb">Payment Assigned Status</th>
                                                <th class="text-center" id="creb">Payment Status</th>
                                                <th class="text-center" id="sts">Status</th>
                                                <th class="text-center" id="sts">Status Details</th>

                                                <th class="text-center" id="actn">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php

                                            if (in_array($sessionid, $first_approve) || in_array($sessionid, $second_approve)) {
                                                $sesionCondision = '';

                                                if (in_array($sessionid, $first_approve)) {
                                                    $sesionCondision .= "x.aprv_status='0'";
                                                }

                                                if (in_array($sessionid, $second_approve)) {
                                                    $sesionCondision .= "x.aprv_status='1'";
                                                }
                                            }

                                            if ($ttype == '') {

                                                $query = "SELECT x.*,  Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, Supplier.`supplier_name`, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid`= Org.`id` LEFT JOIN `fin_lce` Lce ON (x.`lcnumid`= Lce.`id` AND x.`bnkid`=Lce.`issuebank`) LEFT JOIN `lclimitentry_type` LmtEntryType ON (Lce.`issuebank`= LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type`=LmtEntryType.`limits`) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name`= LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status`='1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid`=Supplier.`id`) LEFT JOIN `mstr_emp` Emp ON (x.`created_by`=Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status='1' GROUP BY sanc_id)  ";
                                            }

                                            if ($ttype == 'myreq') {
                                                $query = "SELECT x.*,  Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, Supplier.`supplier_name`, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid`= Org.`id` LEFT JOIN `fin_lce` Lce ON (x.`lcnumid`= Lce.`id` AND x.`bnkid`=Lce.`issuebank`) LEFT JOIN `lclimitentry_type` LmtEntryType ON (Lce.`issuebank`= LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type`=LmtEntryType.`limits`) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name`= LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` ='1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid`=Supplier.`id`) LEFT JOIN `mstr_emp` Emp ON (x.`created_by`=Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status= '1' GROUP BY sanc_id) AND x.`created_by`='" . $sessionid . "' ";
                                            }

                                            if ($ttype == 'myrech') {
                                                $query = " SELECT x.*,  Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, Supplier.`supplier_name`, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid`= Org.`id` LEFT JOIN `fin_lce` Lce ON (x.`lcnumid`= Lce.`id` AND x.`bnkid`=Lce.`issuebank`) LEFT JOIN `lclimitentry_type` LmtEntryType ON (Lce.`issuebank`= LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type`=LmtEntryType.`limits`) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name`= LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status` ='1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid`=Supplier.`id`) LEFT JOIN `mstr_emp` Emp ON (x.`created_by`=Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status ='1'  GROUP BY sanc_id) AND x.`created_by`='" . $sessionid . "' AND x.aprv_status IN ('3','4','6')  ";
                                            }
                                            if ($ttype == 'pen38') {
                                                $query = "SELECT x.*,  Org.`organisation`, Lce.`lcnum`, Lce.`limits_type`, LmtEntryType.`fin_lclimit_id`, LmtEntryType.`limits`, LmtEntryType.`account_no`, LmtEntryType.`fin_bankacc_id`, LmtEntryType.`sanc_id_name`, LoanSanc.`sanc_id`, LoanSanc.`fin_inst_type`, LoanSanc.`bank_nbfc_id`, LoanSanc.`do_exp`, Supplier.`supplier_name`, Emp.`fullname` FROM `fin_lcasgn` x LEFT JOIN `prj_organisation` Org ON x.`orgid`= Org.`id` LEFT JOIN `fin_lce` Lce ON (x.`lcnumid`= Lce.`id` AND x.`bnkid`=Lce.`issuebank`) LEFT JOIN `lclimitentry_type` LmtEntryType ON (Lce.`issuebank`= LmtEntryType.`fin_lclimit_id` AND Lce.`limits_type`=LmtEntryType.`limits`) LEFT JOIN `fin_loan_sanction` LoanSanc ON (LmtEntryType.`sanc_id_name`= LoanSanc.`sanc_id` AND LoanSanc.`finaldd_status`='1') LEFT JOIN `prj_supplier` Supplier ON (x.`splrid`=Supplier.`id`) LEFT JOIN `mstr_emp` Emp ON (x.`created_by`=Emp.`id`) WHERE LoanSanc.`id` IN (SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status ='1' GROUP BY sanc_id) AND " . $sesionCondision . " ";
                                            }
                                            ?>
                                        </tbody>
                                    </table>


                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="table_rows"></div>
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

<!-- <script>
       $(function() {
            $('[data-toggle="tooltip"]').tooltip()
      });


      // Table column filter dynamic 
      $(document).ready(function() {
            //GET ALL COLUMN NAMES
            let th = $('#LCsEntlst th').map(function() {
                  return $(this).text();
            }).get();
            // APPEND COLUMN NAMES TO FILTER
            $('.table_column_filter .toggles').append(
                  $.map(th, function(ele) {
                        return `<label>
                      <input type="checkbox" value="${ele}">
                      <span>${ele}</span>
                  </label>`;
                  }).join('')
            );
            // CHECK ALL CHECKBOXES WHEN PAGE LOAD
            $('.table_column_filter .toggles :checkbox').prop('checked', true);

            let $form = $('.table_column_filter .toggles :checkbox');

            function toggleColumn(event) {
                  let value = event.target.value;
                  let status = event.target.checked;
                  // SHOW OR HIDE COLUMN ACCORDING TO CHECKBOX CHECKED OR NOT
                  if (value == 'all') {
                        if (status) {
                              $('#LCsEntlst td, #LCsEntlst th').show();
                              $('.table_column_filter .toggles :checkbox').prop('checked', true);
                        } else {
                              $('#LCsEntlst td, #LCsEntlst th').hide();
                              $('.table_column_filter .toggles :checkbox').prop('checked', false);
                        }
                        $('#LCsEntlst td, #LCsEntlst th').toggle(status);
                  } else {
                        $('#LCsEntlst td:nth-child(' + (th.indexOf(value) + 1) + '), #LCsEntlst th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
                  }
            }
            $form.on('change', toggleColumn);
      });

      $(".table_filtericon").click("on", function() {
            $(".table_column_filter").toggleClass("open");
      });
      $(document).on('click', function(e) {
            $(".table_column_filter").removeClass("open");
      });
     
</script> -->


<script>
    function srclear() {
        $("#fdate, #todate, #altbsurch").val("");

        $("#inv_numb, #inv_amnt, #vend_name, #prj_name,#jo_no")
            .prop("selectedIndex", 0).trigger("change");

        if (shouldTriggerChange) {
            load_data('', 0, '');
        }

    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;

        load_data('', 0, '');
    }

    function load_data(current, start, caltype) {
        var query = "<?php echo $query; ?>";
        var limit = $('#maxRows').val();

        if (start === "") {
            start = "<?php echo $_SESSION['pgNum']; ?>";
        }

        var ascsortfield = $(".asc").attr('id');
        var descsortfield = $(".desc").attr('id');
        var sortby, field = '';

        if (ascsortfield) {
            sortby = " ASC";
            field = ascsortfield;
        } else if (descsortfield) {
            sortby = " DESC";
            field = descsortfield;
        } else {
            sortby = " ORDER BY x.`id` DESC ";
        }
        if (field == 'sl') {
            query += " ORDER BY x.`id`  ";
        } else if (field == 'lcn') {
            query += " ORDER BY `Lce`.`lcnum`  ";
        } else if (field == 'org') {
            query += " ORDER BY `Org`.`organisation`  ";
        } else if (field == 'ltyp') {
            query += " ORDER BY `LmtEntryType`.`limits`  ";
        } else if (field == 'bnam') {
            query += "  ORDER BY `LoanSanc`.`fin_inst_type`  ";
        } else if (field == 'acno') {
            query += " ORDER BY x.`id`  ";
        } else if (field == 'supn') {
            query += " ORDER BY `Supplier`.`supplier_name` ";
        } else if (field == 'sacna') {
            query += " ORDER BY `LmtEntryType`.`sanc_id_name` ";
        } else if (field == 'sts') {
            query += " ORDER BY `x`.`aprv_status` ";
        } else if (field == 'creb') {
            query += " ORDER BY `Emp`.`fullname`  ";
        } else if (field == 'actn') {
            query += " ORDER BY x.`id` ";
        }


        query += sortby;
        // alert(query);
        if (caltype == '99' || caltype == '999') {
            var form = document.createElement('form');
            form.action = 'LCAssigntblExcelAjax.php';
            form.method = 'POST';
            form.target = '_blank';

            var queryInput = document.createElement('input');
            queryInput.type = 'hidden';
            queryInput.name = 'query';
            queryInput.value = query;
            var queryInput2 = document.createElement('input');
            queryInput2.type = 'hidden';
            queryInput2.name = 'type';
            queryInput2.value = caltype;
            form.appendChild(queryInput);
            form.appendChild(queryInput2);

            document.body.appendChild(form);

            form.submit();

        } else {
            $.ajax({
                url: "LCAsigntblDataAjax.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: ''
                },
                beforeSend: function() {
                    $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#table_rows').html(obj['pgHtml']);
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
        // alert('dkd');
        load_data();
        $('#LCsEntlst th').addClass('sorting');
        $("#entrybtn").click(function() {
            window.location.href = '../voucher_entrys.php';
        })
    });
    $('#LCsEntlst th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#LCsEntlst th').removeClass('desc');
            $('#LCsEntlst th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#LCsEntlst th').removeClass('desc');
            $('#LCsEntlst th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>