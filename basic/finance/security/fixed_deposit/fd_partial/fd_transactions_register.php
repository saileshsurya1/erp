<?php
require_once('../../../../auth.php');
require_once('../../../../config.php');
require_once('../../../../new_header.php');
// error_reporting(E_ERROR | E_CORE_ERROR | E_COMPILE_ERROR | E_USER_ERROR | E_RECOVERABLE_ERROR | E_PARSE);

// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
include('../../../../approvalmatrixfunction.php');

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
<title>FD Cancellation & Encashment Register : Suryam Group</title>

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

                                                $all_result = mysqli_query($con, "SELECT COUNT(id) AS cnt FROM fin_fd_transactions WHERE created_by='" . $sessionid . "' ");
                                                $total_all_results = mysqli_fetch_object($all_result);

                                                $recheck_fd = mysqli_query($con, "SELECT COUNT(id) AS myrecheck_fd FROM fin_fd_transactions WHERE created_by='" . $sessionid . "' AND status = 3 ");
                                                $fetch_recheck_fd = mysqli_fetch_object($recheck_fd);

                                                $hold_fd = mysqli_query($con, "SELECT COUNT(a.id) AS myhold_fd FROM fin_fd_transactions as a INNER JOIN fin_fd_trans_enquiry_msgs as b ON a.id = b.trans_id where a.status = 4 AND b.check_status = 4 AND a.created_by='" . $sessionid . "' ");
                                                $tot_expire_fd = mysqli_fetch_object($hold_fd);

                                                $reject_fd = mysqli_query($con, "SELECT COUNT(id) AS reject_fd FROM fin_fd_transactions WHERE status='6' AND created_by='" . $sessionid . "' ");
                                                $total_reject_fd = mysqli_fetch_object($reject_fd);

                                                $approv_fd_request = mysqli_query($con, "SELECT COUNT(id) AS myapproved_fd FROM fin_fd_transactions WHERE status = 1 AND created_by='" . $sessionid . "' ");
                                                $fetch_aprv_fd_req = mysqli_fetch_object($approv_fd_request);

                                                $pending_fd_request = mysqli_query($con, "SELECT COUNT(id) AS mypending_fd FROM fin_fd_transactions WHERE status IN ('0','2') AND created_by='" . $sessionid . "'");
                                                $fetch_pendg_fd_req = mysqli_fetch_object($pending_fd_request);
                                                ?>

                                                <li class="<?php echo $altb; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/security/fixed_deposit/fd_partial/fd_transactions_register.php">All <span class="badge badge-pill badge-primary "> <?php echo $total_all_results->cnt; ?></span> </a></li>
                                                <li class="<?php echo $apvtb; ?>">
                                                      <a href="<?php echo SITE_URL; ?>/basic/finance/security/fixed_deposit/fd_partial/fd_transactions_register.php?tab_t=pending_list">Pending<span class="badge badge-pill badge-primary "> <?php echo $fetch_pendg_fd_req->mypending_fd; ?></span></a>
                                                </li>
                                                <li class="<?php echo $tablivel; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/security/fixed_deposit/fd_partial/fd_transactions_register.php?tab_t=aprv_list">Approve <span class="badge badge-pill badge-primary   "> <?php echo $fetch_aprv_fd_req->myapproved_fd; ?></span></a></li>
                                                <li class="<?php echo $tabrl; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/security/fixed_deposit/fd_partial/fd_transactions_register.php?tab_t=recheck_list">Recheck <span class="badge badge-pill badge-primary   "> <?php echo $fetch_recheck_fd->myrecheck_fd; ?></span></a></li>
                                                <li class="<?php echo $holdtab; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/security/fixed_deposit/fd_partial/fd_transactions_register.php?tab_t=hold_list">Hold <span class="badge badge-pill badge-primary   "> <?php echo $tot_expire_fd->myhold_fd; ?></span></a></li>
                                                <li class="<?php echo $tabrejl; ?>"><a href="<?php echo SITE_URL; ?>/basic/finance/security/fixed_deposit/fd_partial/fd_transactions_register.php?tab_t=reject_list">Reject <span class="badge badge-pill badge-primary   "><?php echo $total_reject_fd->reject_fd; ?></span> </a></li>
                                          </ul>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <h5 class="fw-bolder m-0 pt-1 text-center">My FD Cancellation & Encashment Requests</h5>
                                          <marquee>
                                                <p class="mb-0 text-danger">Partial & Full Cancellation / Encashment Audit Trail</p>
                                          </marquee>
                                    </div>
                                    <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                          <div class="list_icon text-right mr-1">
                                                <a class="btn btn-social-icon" onclick="exportData('pdf', 0)" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                                <a class="btn btn-social-icon" onclick="exportData('excel', 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a class="btn btn-social-icon" onclick="exportData('excel', 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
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
                                                            <div class="form-group mb-1">
                                                                  <select name="org" id="org" class="form-control select2" onchange="load_data('', 0)">
                                                                        <option value="">Select Organisation</option>
                                                                        <?php
                                                                        $org_sql = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE status = '1' ORDER BY organisation ASC");
                                                                        while ($org_row = mysqli_fetch_object($org_sql)) {
                                                                              echo '<option value="' . $org_row->id . '">' . htmlspecialchars($org_row->organisation) . '</option>';
                                                                        }
                                                                        ?>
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
                                                                  <select name="sprj_id" class="form-control select2" id="sprj_id"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select Sub Project</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT id,spname FROM prj_subproject ");
                                                                        while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetch->id; ?>">
                                                                                    <?php echo $fetch->spname; ?></option>
                                                                        <?php } ?>

                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group ">
                                                                  <select name="fd_no" class="form-control select2" id="fd_no"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select Fixed Deposit No</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT id,fd_no FROM fin_fddtls ");
                                                                        while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetch->fd_no; ?>">
                                                                                    <?php echo $fetch->fd_no; ?></option>
                                                                        <?php } ?>

                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group ">
                                                                  <select name="trans_code" class="form-control select2" id="trans_code"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select Transaction ID</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT trans_code FROM fin_fd_transactions ");
                                                                        while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetch->trans_code; ?>">
                                                                                    <?php echo $fetch->trans_code; ?></option>
                                                                        <?php } ?>

                                                                  </select>
                                                            </div>
                                                      </div>
                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group mb-1">
                                                                  <select name="trans_type" id="trans_type" class="form-control select2" onchange="load_data('', 0)">
                                                                        <option value="">All Types</option>
                                                                        <option value="Cancellation">Cancellation</option>
                                                                        <option value="Encashment">Encashment</option>
                                                                  </select>
                                                            </div>
                                                      </div>


                                                      <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                            <div class="form-group ">
                                                                  <select name="ref_no" class="form-control select2" id="ref_no"
                                                                        onChange="load_data('', 0,'')">
                                                                        <option value="">Select Transaction ID</option>
                                                                        <?php $slctqry = mysqli_query($con, "SELECT payment_reference FROM fin_fd_transactions ");
                                                                        while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                              <option value="<?php echo $fetch->payment_reference; ?>">
                                                                                    <?php echo $fetch->payment_reference; ?></option>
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
                                                                                                                                                                                                        <option value="500"
                                                                              <?php if ($_SESSION['maxRow'] == '500') {
                                                                                    echo "selected";
                                                                              } ?>>500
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
                                                                  <th class="text-center" id="sl_no">Sl. No</th>
                                                                  <th class="text-center" id="trx_code">Trx Code</th>
                                                                  <th class="text-center" id="parent_fd_no">Parent FD No</th>
                                                                  <th class="text-center" id="org">Organisation</th>
                                                                  <th class="text-center" id="prj">Project</th>
                                                                  <th class="text-center" id="subprj">Sub Project</th>
                                                                  <th class="text-center" id="type">Type</th>
                                                                  <th class="text-center" id="total_settlement">Request Amount</th>
                                                                  <th class="text-center" id="reference_no">Reference No</th>
                                                                  <th class="text-center" id="raised_by">Raised By</th>
                                                                  <th class="text-center" id="date">Date</th>
                                                                  <th class="text-center" id="status">Status</th>
                                                                  <th class="text-center" id="status">Pending With</th>
                                                                  <th class="text-center" id="status">Stage Remark</th>
                                                                  <th class="text-center" id="action">Action</th>
                                                            </tr>
                                                      </thead>


                                                      <?php
                                                      if ($ttype == '') {

                                                            $query = "SELECT t.*, f.fd_no, o.organisation, m.fullname AS raised_by_name ,pr.pname, sp.spname FROM fin_fd_transactions t INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id LEFT JOIN prj_organisation o ON o.id = f.orgnist LEFT JOIN prj_project pr ON pr.id = t.pr_id LEFT JOIN prj_subproject sp ON sp.id = t.spr_id LEFT JOIN mstr_emp m ON m.id = t.created_by   WHERE t.created_by = '" . $sessionid . "' ";
                                                      }

                                                      if ($ttype == 'pending_list') {

                                                            $stats = "(x.`aprv_status` = '0' OR x.`aprv_status` = '2')";


                                                            $query = "SELECT t.*, f.fd_no, o.organisation, m.fullname AS raised_by_name ,pr.pname, sp.spname FROM fin_fd_transactions t INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id LEFT JOIN prj_organisation o ON o.id = f.orgnist LEFT JOIN prj_project pr ON pr.id = t.pr_id LEFT JOIN prj_subproject sp ON sp.id = t.spr_id LEFT JOIN mstr_emp m ON m.id = t.created_by   WHERE t.status IN ('0', '2') AND t.created_by = '" . $sessionid . "' ";

                                                      }

                                                      if ($ttype == 'recheck_list') {
                                                            $query = "SELECT t.*, f.fd_no, o.organisation, m.fullname AS raised_by_name ,pr.pname, sp.spname FROM fin_fd_transactions t INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id LEFT JOIN prj_organisation o ON o.id = f.orgnist LEFT JOIN prj_project pr ON pr.id = t.pr_id LEFT JOIN prj_subproject sp ON sp.id = t.spr_id LEFT JOIN mstr_emp m ON m.id = t.created_by   WHERE t.status = '3' AND t.created_by = '" . $sessionid . "' ";
                                                      }

                                                      if ($ttype == 'aprv_list') {
                                                            $query = "SELECT t.*, f.fd_no, o.organisation, m.fullname AS raised_by_name ,pr.pname, sp.spname FROM fin_fd_transactions t INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id LEFT JOIN prj_organisation o ON o.id = f.orgnist LEFT JOIN prj_project pr ON pr.id = t.pr_id LEFT JOIN prj_subproject sp ON sp.id = t.spr_id LEFT JOIN mstr_emp m ON m.id = t.created_by   WHERE t.status = '1' AND t.created_by = '" . $sessionid . "' ";
                                                      }

                                                      if ($ttype == 'hold_list') {
                                                            $query = "SELECT t.*, f.fd_no, o.organisation, m.fullname AS raised_by_name ,pr.pname, sp.spname FROM fin_fd_transactions t INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id LEFT JOIN prj_organisation o ON o.id = f.orgnist LEFT JOIN prj_project pr ON pr.id = t.pr_id LEFT JOIN prj_subproject sp ON sp.id = t.spr_id LEFT JOIN mstr_emp m ON m.id = t.created_by   WHERE t.status = '4' AND t.created_by = '" . $sessionid . "' ";
                                                      }

                                                      if ($ttype == 'reject_list') {
                                                            $query = "SELECT t.*, f.fd_no, o.organisation, m.fullname AS raised_by_name ,pr.pname, sp.spname FROM fin_fd_transactions t INNER JOIN fin_fddtls f ON f.id = t.parent_fd_id LEFT JOIN prj_organisation o ON o.id = f.orgnist LEFT JOIN prj_project pr ON pr.id = t.pr_id LEFT JOIN prj_subproject sp ON sp.id = t.spr_id LEFT JOIN mstr_emp m ON m.id = t.created_by   WHERE t.status = '6' AND t.created_by = '" . $sessionid . "' ";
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
<?php require_once('../../../../new_footer.php'); ?>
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

            var pgNm = "fd_transaction";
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
            var fd_no = $('#fd_no').val();
            var org = $('#org').val();
            var pname = $('#prj_id').val();
            var sprj_id = $('#sprj_id').val();
            var trans_code = $('#trans_code').val();
            var trans_type = $('#trans_type').val();
            var ref_no = $('#ref_no').val();
            var altbsurch = $('#altbsurch').val();


            if (fdt != '' && tdt != '') {
                  query += " AND CAST(t.`created_on` AS DATE) >= '" + fdt + "' AND CAST(t.`created_on` AS DATE) <= '" + tdt + "'";
            } else if (fdt != '') {
                  query += " AND t.`created_on` LIKE '%" + fdt + "%'";
            } else if (tdt != '') {
                  query += " AND t.`created_on` LIKE '%" + tdt + "%'";
            }
            if (org != '') {
                  query += " AND t.`org`  ='" + org + "'";
            }
            if (fd_no != '') {
                  query += " AND t.`fd_no`  ='" + fd_no + "'";
            }
            if (sprj_id != '') {
                  query += " AND t.`sprj_id`  ='" + sprj_id + "'";
            }
            if (trans_code != '') {
                  query += " AND t.`trans_code`  ='" + trans_code + "'";
            }
            if (pname != '') {
                  query += " AND t.`pr_id`  ='" + pname + "'";
            }
            if (trans_type != '') {
                  query += " AND t.`trans_type`  ='" + trans_type + "'";
            }
            if (ref_no != '') {
                  query += " AND t.`ref_no`  ='" + ref_no + "'";
            }
            if (altbsurch != '') {
                  query += " AND (t.`created_on` LIKE '%" + altbsurch + "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR pr.`pname` LIKE '%" + altbsurch + "%' OR sp.spname LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%' OR t.`fd_no` LIKE '%" + altbsurch + "%' OR t.`trans_code` LIKE '%" + altbsurch + "%' )";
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
                  sortby = " ORDER BY t.`id` DESC ";
            }

            if (field == 'sl_no') {
                  query += " ORDER BY t.`id` ";
            }
            if (field == 'trx_code') {
                  query += " ORDER BY t.`trx_code` ";
            }
            if (field == 'date') {
                  query += " ORDER BY t.`created_on` ";
            }
            if (field == 'org') {
                  query += " ORDER BY t.`org` ";
            }
            if (field == 'prj') {
                  query += " ORDER BY t.`pr_id` ";
            }
            if (field == 'subprj') {
                  query += " ORDER BY t.`spr_id` ";
            }
            if (field == 'type') {
                  query += " ORDER BY t.`type` ";
            }
            if (field == 'requested_principal') {
                  query += " ORDER BY t.`requested_principal` ";
            }
            if (field == 'interest_rcvd') {
                  query += " ORDER BY t.`interest_rcvd` ";
            }
            if (field == 'interest_adjustment') {
                  query += " ORDER BY t.`interest_adjustment` ";
            }
            if (field == 'total_settlement') {
                  query += " ORDER BY t.`total_settlement` ";
            }
            if (field == 'balance_after') {
                  query += " ORDER BY t.`balance_after` ";
            }
            if (field == 'reference_no') {
                  query += " ORDER BY t.`reference_no` ";
            }
            if (field == 'raised_by') {
                  query += " ORDER BY t.`created_by` ";
            }
            if (field == 'date') {
                  query += " ORDER BY t.`created_on` ";
            }
            if (field == 'status') {
                  query += " ORDER BY t.`status` ";
            }
            if (field == 'action') {
                  query += " ORDER BY t.`id` ";
            }

            query += sortby;
            //console.log(query);
            $('#query').val(query);
            $.ajax({
                  url: "<?php echo SITE_URL; ?>/basic/finance/security/fixed_deposit/fd_partial/get_fd_transactions_data.php",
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
            scope: 'my', 
            tab_t: "<?php echo $ttype; ?>",
            from_date: $('#from_date').val(),
            to_date: $('#to_date').val(),
            fd_no: $('#fd_no').val(),
            org: $('#org').val(),
            prj_id: $('#prj_id').val(),
            sprj_id: $('#sprj_id').val(),
            trans_code: $('#trans_code').val(),
            trans_type: $('#trans_type').val(),
            ref_no: $('#ref_no').val(),
            search: $('#altbsurch').val(),
            download_type: download_type
        });
      var file = (type === 'pdf') ? 'fd_transactions_pdf.php' : 'fd_transactions_download_excel.php';
        window.open("<?php echo SITE_URL; ?>/basic/finance/security/fixed_deposit/fd_partial/" + file + "?" + params, '_blank');
    }
</script>