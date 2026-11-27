<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

?>

<style type="text/css">
      #alltab .table-responsive {
            overflow-x: unset !important;
      }

      #pro_id thead {
            position: sticky;
            top: 50px;
            z-index: 999;
            background: #f9f9f9;
      }

      @media (min-width: 320px) and (max-width: 767px) {
            #pro_id thead {
                  position: sticky;
                  top: 0px;
                  z-index: 999;
                  background: #f9f9f9;
            }
      }
</style>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<?php $ttype = $_GET['tab_t'];
//echo "<script>alert('$ttype');</script>";

?>
<title>My LC Request List : Suryam Group</title>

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
                                                if ($ttype == 'pending_list') {
                                                      $apvtb = 'active';
                                                } else {
                                                      $apvtb = '';
                                                }
                                                if ($ttype == 'hold_list') {
                                                      $holdtab = 'active';
                                                } else {
                                                      $holdtab = '';
                                                }
                                                if ($ttype == 'recheck_list') {
                                                      $tabrl = 'active';
                                                } else {
                                                      $tabrl = '';
                                                }
                                                if ($ttype == 'aprv_list') {
                                                      $tablivel = 'active';
                                                } else {
                                                      $tablivel = '';
                                                }
                                                if ($ttype == 'reject_list') {
                                                      $tabrejl = 'active';
                                                } else {
                                                      $tabrejl = '';
                                                }

                                                $all_result = mysqli_query($con, "SELECT COUNT(id) AS all_lcr FROM fin_lcr WHERE status='1' AND created_by='" . $sessionid . "' ");
                                                $total_all_results = mysqli_fetch_object($all_result);

                                                $recheck_lcr = mysqli_query($con, "SELECT COUNT(id) AS myrecheck_lcr FROM fin_lcr WHERE status='1' AND created_by='" . $sessionid . "' AND aprv_status = 3 ");
                                                $fetch_recheck_lcr = mysqli_fetch_object($recheck_lcr);

                                                $hold_lcr = mysqli_query($con, "SELECT COUNT(a.id) AS myhold_lcr FROM fin_lcr as a INNER JOIN fin_lcr_req_aprv as b ON a.id = b.lc_rq_id where a.aprv_status = 4 AND b.check_status = 4 AND a.created_by='" . $sessionid . "' ");
                                                $tot_expire_lcr = mysqli_fetch_object($hold_lcr);

                                                $reject_lcr = mysqli_query($con, "SELECT COUNT(id) AS reject_lcr FROM fin_lcr WHERE status='1' AND created_by='" . $sessionid . "' AND aprv_status = 6 ");
                                                $total_reject_lcr = mysqli_fetch_object($reject_lcr);

                                                $approv_lcr_request = mysqli_query($con, "SELECT COUNT(id) AS myapproved_lcr FROM fin_lcr WHERE aprv_status = 1 AND created_by='" . $sessionid . "' ");
                                                $fetch_aprv_lcr_req = mysqli_fetch_object($approv_lcr_request);

                                                $pending_lcr_request = mysqli_query($con, "SELECT COUNT(id) AS mypending_lcr FROM fin_lcr WHERE status='1' AND aprv_status IN ('0','2') AND created_by='" . $sessionid . "'");
                                                $fetch_pendg_lcr_req = mysqli_fetch_object($pending_lcr_request);
                                                ?>

                                                <li class="<?php echo $altb; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/lcreqlist.php">All <span class="badge badge-pill badge-primary "> <?php echo $total_all_results->all_lcr; ?></span> </a></li>
                                                <li class="<?php echo $apvtb; ?>">
                                                      <a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/lcreqlist.php?tab_t=pending_list">Pending<span class="badge badge-pill badge-primary "> <?php echo $fetch_pendg_lcr_req->mypending_lcr; ?></span></a>
                                                </li>
                                                <li class="<?php echo $tablivel; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/lcreqlist.php?tab_t=aprv_list">Approve <span class="badge badge-pill badge-primary   "> <?php echo $fetch_aprv_lcr_req->myapproved_lcr; ?></span></a></li>
                                                <li class="<?php echo $tabrl; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/lcreqlist.php?tab_t=recheck_list">Recheck <span class="badge badge-pill badge-primary   "> <?php echo $fetch_recheck_lcr->myrecheck_lcr; ?></span></a></li>
                                                <li class="<?php echo $holdtab; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/lcreqlist.php?tab_t=hold_list">Hold <span class="badge badge-pill badge-primary   "> <?php echo $tot_expire_lcr->myhold_lcr; ?></span></a></li>
                                                <li class="<?php echo $tabrejl; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/lcreqlist.php?tab_t=reject_list">Reject <span class="badge badge-pill badge-primary   "><?php echo $total_reject_lcr->reject_lcr; ?></span> </a></li>
                                          </ul>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <h5 class="fw-bolder m-0 pt-1 text-center">My LC Request List</h5>
                                    </div>
                                    <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                          <div class="list_icon text-right mr-1">
                                                <a class="btn btn-social-icon" onclick="exportData('pdf', 0)" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                                <a class="btn btn-social-icon" onclick="exportData('excel', 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a class="btn btn-social-icon" onclick="exportData('excel', 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a href="<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/lcreqentry.php" class="btn btn-primary btn-xs fw-bolder">Add LC Request</a>

                                          </div>
                                    </div>
                              </div>


                        </div>
                        <div class="panel-body p-0">
                              <div class="tab-content">
                                    <div class="tab-pane fade active in" id="alltab">
                                          <div class="panel-heading p-0">
                                                <div class="row">
                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group mb-1">
                                                                  <input type="date" name="from_date" id="from_date" class="form-control"
                                                                        placeholder="From Date" oninput="handleDateSelection()" />
                                                            </div>
                                                      </div>

                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group mb-1">
                                                                  <input type="date" name="to_date" id="to_date" class="form-control"
                                                                        placeholder="To Date" oninput="handleDateSelection()" />
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group ">
                                                                  <select name="slctorg" class="form-control select2" id="slctorg"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select Oraganisation</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT id,organisation FROM prj_organisation");
                                                                        while ($fetchorg = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetchorg->id; ?>">
                                                                                    <?php echo $fetchorg->organisation; ?></option>
                                                                        <?php } ?>

                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group ">
                                                                  <select name="lcrno" class="form-control select2" id="lcrno"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select LCR No</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT lcrno FROM fin_lcr ");
                                                                        while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetch->lcrno; ?>">
                                                                                    <?php echo $fetch->lcrno; ?></option>
                                                                        <?php } ?>

                                                                  </select>
                                                            </div>
                                                      </div>

                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group ">
                                                                  <select name="suplr_nm" class="form-control select2" id="suplr_nm"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select Supplier</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT id,supplier_name FROM prj_supplier");
                                                                        while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetch->id; ?>">
                                                                                    <?php echo $fetch->supplier_name; ?></option>
                                                                        <?php } ?>

                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group ">
                                                                  <select name="crted_by" class="form-control select2" id="crted_by"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select Created By</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT id,fullname FROM mstr_emp ");
                                                                        while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetch->id; ?>">
                                                                                    <?php echo $fetch->fullname; ?></option>
                                                                        <?php } ?>

                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group ">
                                                                  <select name="prj_id" class="form-control select2" id="prj_id"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select Project</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT id,pname FROM prj_project ");
                                                                        while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetch->id; ?>">
                                                                                    <?php echo $fetch->pname; ?></option>
                                                                        <?php } ?>

                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group ">
                                                                  <select name="amount" class="form-control select2" id="amount"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select Amount</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT amntt FROM fin_lcr ");
                                                                        while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetch->amntt; ?>">
                                                                                    <?php echo $fetch->amntt; ?></option>
                                                                        <?php } ?>

                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group ">
                                                                  <select name="cdays" class="form-control select2" id="cdays"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select Credit Days</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT cday FROM fin_lcr ");
                                                                        while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetch->cdays; ?>">
                                                                                    <?php echo $fetch->cdays; ?></option>
                                                                        <?php } ?>

                                                                  </select>
                                                            </div>
                                                      </div>

                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group input-group ">
                                                                  <input type="text" name="altbsurch" id="altbsurch" class="form-control"
                                                                        placeholder="Search " onkeyup="load_data('', 0,'')">
                                                                  <span class="input-group-btn">
                                                                        <button class="btn btn-default" type="button"
                                                                              onClick="load_data('', 0)"><i
                                                                                    class="fa-duotone fa-magnifying-glass"></i>
                                                                        </button>
                                                                  </span>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-2 col-xs-6">
                                                            <div class="num_rows">
                                                                  <select class="form-control" name="state" id="maxRows"
                                                                        onChange="load_data('', 0,'')">

                                                                        <option value="10"
                                                                              <?php if ($_SESSION['maxRow'] == '10') {
                                                                                    echo "selected";
                                                                              } ?>>10
                                                                        </option>
                                                                        <option value="25"
                                                                              <?php if ($_SESSION['maxRow'] == '25') {
                                                                                    echo "selected";
                                                                              } ?>>25
                                                                        </option>
                                                                        <option value="50"
                                                                              <?php if ($_SESSION['maxRow'] == '50') {
                                                                                    echo "selected";
                                                                              } ?>>50
                                                                        </option>
                                                                        <option value="100"
                                                                              <?php if ($_SESSION['maxRow'] == '100') {
                                                                                    echo "selected";
                                                                              } ?>>100
                                                                        </option>
                                                                        <option value="200"
                                                                              <?php if ($_SESSION['maxRow'] == '200') {
                                                                                    echo "selected";
                                                                              } ?>>200
                                                                        </option>
                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-4 col-sm-2 col-xs-4">
                                                            <a class="btn btn-bitbucket pull-left"
                                                                  onclick="window.location.reload();">
                                                                  <i class="fa-duotone fa-arrows-rotate"></i>
                                                            </a>
                                                            <span class="pull-right table_filtericon"
                                                                  style="width: fit-content; margin-left: auto; display: block; float:right;"
                                                                  data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                                  <i class="fa fa-filter btn btn-success form-control"
                                                                        aria-hidden="true"></i>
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
                                          </div>
                                          <input id="query" type="hidden" />
                                          <div class="table-responsive" id="listing_reqtab">
                                                <table class="table table-striped table-bordered" id='pro_id'>
                                                      <thead>
                                                            <tr class="bg-dark">
                                                                  <th class="text-center" id="sl_no">Sl. No.</th>
                                                                  <th class="text-center" id="reqno">LCR No.</th>
                                                                  <th class="text-center" id="date">Date</th>
                                                                  <th class="text-center" id="org">Organisation</th>
                                                                  <th class="text-center" id="prj">Project</th>
                                                                  <th class="text-center" id="prj">Sub Project</th>
                                                                  <th class="text-center" id="purpose">Purpose</th>
                                                                  <th class="text-center" id="po_no">Po/Jo Number</th>
                                                                  <th class="text-center" id="splr">Party Name</th>
                                                                  <th class="text-center" id="amnt">Amount</th>
                                                                  <th class="text-center" id="cr_days">Credit Days</th>
                                                                  <th class="text-center" id="created_by">Created By</th>
                                                                  <th class="text-center" id="sts">Status</th>
                                                                  <th class="text-center" id="sts">Status Details</th>
                                                                  <th class="text-center" id="actn">Approval type</th>
                                                                  <th class="text-center" id="actn">Action</th>
                                                            </tr>
                                                      </thead>


                                                      <?php
                                                      if ($ttype == '') {

                                                            $query = "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname,sp.spname, c.fullname FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN prj_subproject sp ON sp.id = x.spr_id LEFT JOIN mstr_emp c ON x.enter_by = c.id WHERE x.`status`='1' AND x.created_by = '" . $sessionid . "' ";
                                                      }

                                                      if ($ttype == 'pending_list') {

                                                            $stats = "(x.`aprv_status` = '0' OR x.`aprv_status` = '2')";


                                                            $query = "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname,sp.spname, c.fullname FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN prj_subproject sp ON x.spr_id = sp.id LEFT JOIN mstr_emp c ON x.enter_by = c.id WHERE $stats AND x.status = '1' AND x.created_by = '" . $sessionid . "' ";

                                                      }

                                                      if ($ttype == 'recheck_list') {
                                                            $query = "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname,sp.spname, c.fullname FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN prj_subproject sp ON x.spr_id = sp.id LEFT JOIN mstr_emp c ON x.enter_by = c.id WHERE  x.`status`='1' AND x.aprv_status = 3 AND x.created_by = '" . $sessionid . "' ";
                                                      }

                                                      if ($ttype == 'aprv_list') {
                                                            $query = "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname,sp.spname, c.fullname FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN prj_subproject sp ON x.spr_id = sp.id LEFT JOIN mstr_emp c ON x.enter_by = c.id WHERE  x.`status`='1' AND x.aprv_status = 2 AND x.created_by = '" . $sessionid . "'";
                                                      }

                                                      if ($ttype == 'hold_list') {
                                                            $query = "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname,sp.spname, c.fullname FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN prj_subproject sp ON x.spr_id = sp.id LEFT JOIN mstr_emp c ON x.enter_by = c.id WHERE  x.`status`='1' AND x.created_by = '" . $sessionid . "' AND x.aprv_status = 4 AND d.check_status = 4 ";
                                                      }

                                                      if ($ttype == 'reject_list') {
                                                            $query = "SELECT x.*, y.organisation, CASE WHEN x.purpose = 'Supplier' THEN s.supplier_name WHEN x.purpose = 'Vendor' THEN v.vendor_name END AS party_name, a.pname,sp.spname, c.fullname FROM fin_lcr x LEFT JOIN prj_organisation y ON x.org = y.id LEFT JOIN prj_supplier s ON x.party = s.id AND x.purpose = 'Supplier' LEFT JOIN prj_vendor v ON x.party = v.id AND x.purpose = 'Vendor' LEFT JOIN prj_project a ON x.pr_id = a.id LEFT JOIN prj_subproject sp ON x.spr_id = sp.id LEFT JOIN mstr_emp c ON x.enter_by = c.id WHERE  x.`status`='1' AND x.`created_by`='" . $sessionid . "' AND x.aprv_status = 6 ";
                                                      }
                                                      ?>
                                                      <tbody>
                                                      </tbody>
                                                </table>
                                          </div>
                                          <div id="rows_count"></div>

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
      //tooltip mouseover PDF / xsl
      $(function() {
            $('[data-toggle="tooltip"]').tooltip()
      });
      $(document).ready(function() {

            //GET ALL COLUMN NAMES
            let th = $('#pro_id th').map(function() {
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
                              $('#pro_id td, #pro_id th').show();
                              $('.table_column_filter .toggles :checkbox').prop('checked', true);
                        } else {
                              $('#pro_id td, #pro_id th').hide();
                              $('.table_column_filter .toggles :checkbox').prop('checked', false);
                        }
                        $('#pro_id td, #pro_id th').toggle(status);
                  } else {
                        $('#pro_id td:nth-child(' + (th.indexOf(value) + 1) + '), #pro_id th:nth-child(' + (th.indexOf(
                              value) + 1) + ')').toggle();
                  }
            }
            $form.on('change', toggleColumn);
      });
      $(".table_filtericon").click("on", function() {
            $(".table_column_filter").toggleClass("open");
      });


      function handleDateSelection() {
            var startDate = document.getElementById("from_date").value;
            var endDate = document.getElementById("to_date").value;
            load_data('', 0, '');
      }

      function load_data(current, start, caltype) {
            var limit = $('#maxRows').val();

            $('#pro_id td, #pro_id th').show();
            $('.table_column_filter .toggles :checkbox').prop('checked', true);

            var pgNm = "lc_request";
            var pg_type = "<?php echo $ttype; ?>"
            //alert(pgNm);
            if (start != "") {
                  var start = "<?php echo $_SESSION['pgNum']; ?>";
            }
            var query = "<?php echo $query; ?>";

            // Search panel section..............
            var sess_id = $('#session_id').val();
            var fdt = $('#from_date').val();
            var tdt = $('#to_date').val();
            var lcrno = $('#lcrno').val();
            var org = $('#slctorg').val();
            var suplr_nm = $('#suplr_nm').val();
            var pname = $('#prj_id').val();
            var cdays = $('#cdays').val();
            var amntt = $('#amount').val();
            var created_by = $('#crted_by').val();
            var altbsurch = $('#altbsurch').val();


            if (fdt != '' && tdt != '') {
                  query += " AND CAST(x.`esd` AS DATE) >= '" + fdt + "' AND CAST(x.`eed` AS DATE) <= '" + tdt + "'";
            } else if (fdt != '') {
                  query += " AND x.`esd` LIKE '%" + fdt + "%'";
            } else if (tdt != '') {
                  query += " AND x.`eed` LIKE '%" + tdt + "%'";
            }
            if (org != '') {
                  query += " AND x.`org`  ='" + org + "'";
            }
            if (lcrno != '') {
                  query += " AND x.`lcrno`  ='" + sncid + "'";
            }
            if (suplr_nm != '') {
                  query += " AND x.`party`  ='" + suplr_nm + "'";
            }
            if (created_by != '') {
                  query += " AND x.`created_by`  ='" + created_by + "'";
            }
            if (pname != '') {
                  query += " AND x.`pr_id`  ='" + pname + "'";
            }
            if (cdays != '') {
                  query += " AND x.`cday`  ='" + cdays + "'";
            }
            if (amntt != '') {
                  query += " AND x.`amntt`  ='" + amntt + "'";
            }
            if (altbsurch != '') {
                  query += " AND (x.`esd` LIKE '%" + altbsurch + "%' OR  x.`eed` LIKE '%" + altbsurch +
                        "%' OR y.`organisation` LIKE '%" + altbsurch + "%' OR a.`pname` LIKE '%" + altbsurch +
                        "%' OR z.`supplier_name` LIKE '%" + altbsurch + "%' OR c.`fullname` LIKE '%" + altbsurch +
                        "%'OR x.`amntt` LIKE '%" + altbsurch + "%' OR x.`cday` LIKE '%" + altbsurch + "%' )";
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
                  sortby = " ORDER BY x.`id` DESC ";
            }

            if (field == 'sl_no') {
                  query += " ORDER BY x.`id` ";
            }
            if (field == 'reqno') {
                  query += " ORDER BY x.`lcrno` ";
            }
            if (field == 'date') {
                  query += " ORDER BY x.`created_on` ";
            }
            if (field == 'org') {
                  query += " ORDER BY y.`organisation` ";
            }
            if (field == 'prj') {
                  query += " ORDER BY x.`pr_id` ";
            }
            if (field == 'po_no') {
                  query += " ORDER BY x.`party` ";
            }
            if (field == 'splr') {
                  query += " ORDER BY x.`party` ";
            }
            if (field == 'amnt') {
                  query += " ORDER BY x.`amntt` ";
            }
            if (field == 'cr_days') {
                  query += " ORDER BY x.`cday` ";
            }
            if (field == 'created_by') {
                  query += " ORDER BY x.`created_by` ";
            }
            if (field == 'sts') {
                  query += " ORDER BY x.`aprv_status` ";
            }
            if (field == 'actn') {
                  query += " ORDER BY x.`stage_no` ";
            }

            query += sortby;
            //console.log(query);
            $('#query').val(query);
            $.ajax({
                  url: "<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/LCRequestList.php",
                  method: "POST",
                  data: {
                        query: query,
                        page: current,
                        limit: limit,
                        pageName: pgNm,
                        start: start
                  },
                  beforeSend: function() {
                        $('tbody').html(
                              '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                        );
                  },
                  success: function(data) {
                        //alert(data);
                        var obj = jQuery.parseJSON(data);
                        $('tbody').html(obj['tbl']);
                        $('#rows_count').html(obj['pgHtml']);
                  }
            })
      }

      function navPage(current) {
            $('li.page-item').removeClass('active');
            $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
            load_data(current);
      }
      $(document).ready(function() {
            load_data();
            $('#pro_id th').addClass('sorting');
      });

      $('#pro_id th').on("click", function() {
            if ($(this).hasClass("desc")) {
                  $('#pro_id th').removeClass('desc');
                  $('#pro_id th').removeClass('asc');
                  $(this).addClass('asc');

            } else {
                  $('#pro_id th').removeClass('desc');
                  $('#pro_id th').removeClass('asc');
                  $(this).addClass('desc');


            }
            load_data();
      });
      
      function exportData(type, download_type) {
        var params = $.param({
            scope: 'all', // change to 'my' in lcreqlist.php
            tab_t: "<?php echo $ttype; ?>",
            from_date: $('#from_date').val(),
            to_date: $('#to_date').val(),
            org: $('#slctorg').val(),
            lcrno: $('#lcrno').val(),
            suplr_nm: $('#suplr_nm').val(),
            prj_id: $('#prj_id').val(),
            amount: $('#amount').val(),
            cdays: $('#cdays').val(),
            search: $('#altbsurch').val(),
            download_type: download_type
        });
        var file = (type === 'pdf') ? 'LC_Request_PDF.php' : 'LC_Request_Excel.php';
        window.open("<?php echo SITE_URL; ?>/basic/finance/LC_Processing/LC_Request/" + file + "?" + params, '_blank');
    }
</script>