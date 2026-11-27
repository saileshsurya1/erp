<?php

require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
$sessionid = $_SESSION['ERP_SESS_ID'];

?>
<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<link rel="stylesheet" href="../table_style_newDesign.css">
<?php $ttype = $_GET['tab_t'];
// echo "<script>alert('$ttype');</script>";

?>
<title>LC Entry List : Suryam Group</title>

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
                                                if ($ttype == 'approve_pending_list') {
                                                      $apvtb = 'active';
                                                } else {
                                                      $apvtb = '';
                                                }
                                                if ($ttype == 'cancel_pending_list') {
                                                      $canctab = 'active';
                                                } else {
                                                      $canctab = '';
                                                }
                                                if ($ttype == 'recheck_list') {
                                                      $tabrl = 'active';
                                                } else {
                                                      $tabrl = '';
                                                }
                                                if ($ttype == 'live_list') {
                                                      $tablivel = 'active';
                                                } else {
                                                      $tablivel = '';
                                                }
                                                if ($ttype == 'expire_list') {
                                                      $tabexpl = 'active';
                                                } else {
                                                      $tabexpl = '';
                                                }
                                                if ($ttype == 'completed_list') {
                                                      $tabcompl = 'active';
                                                } else {
                                                      $tabcompl = '';
                                                }
                                                if ($ttype == 'cancel_list') {
                                                      $tabcancl = 'active';
                                                } else {
                                                      $tabcancl = '';
                                                }
                                                if ($ttype == 'reject_list') {
                                                      $tabrejl = 'active';
                                                } else {
                                                      $tabrejl = '';
                                                }

                                                $all_result = mysqli_query($con, "SELECT COUNT(*) AS all_results FROM fin_lce  WHERE created_by='" . $sessionid . "'");
                                                $total_all_results = mysqli_fetch_object($all_result);

                                                $recheck_lce = mysqli_query($con, "SELECT COUNT(id) AS myrecheck_lce FROM fin_lce WHERE status='1' AND created_by='" . $sessionid . "' AND (aprv_status='3' OR aprv_status='4') ");
                                                $fetch_recheck_lce = mysqli_fetch_object($recheck_lce);

                                                $live_lce = mysqli_query($con, "SELECT COUNT(*) AS live_lce FROM fin_lce WHERE `status`='1' AND `aprv_status`='2' AND created_by='" . $sessionid . "'");
                                                $total_live_lce = mysqli_fetch_object($live_lce);

                                                $expire_lce = mysqli_query($con, "SELECT COUNT(*) AS expire_lce FROM `fin_lce` WHERE `status`='1' AND `exprdt`<='" . date("Y-m-d") . "' AND created_by='" . $sessionid . "'");
                                                $tot_expire_lce = mysqli_fetch_object($expire_lce);

                                                $completed_lce = mysqli_query($con, "SELECT COUNT(*) AS completed_lce FROM `fin_lce` WHERE `status`='0'  AND created_by='" . $sessionid . "'");
                                                $tot_complete_lce = mysqli_fetch_object($completed_lce);

                                                $cancel_lce = mysqli_query($con, "SELECT COUNT(*) AS cancel_lce FROM `fin_lce` WHERE `status`='2' AND `aprv_status`='8' AND created_by='" . $sessionid . "'");
                                                $total_cancel_lce = mysqli_fetch_object($cancel_lce);

                                                $reject_lce = mysqli_query($con, "SELECT COUNT(*) AS reject_lce FROM `fin_lce` WHERE `status`='1' AND `aprv_status` IN ('5','6') AND created_by='" . $sessionid . "'");
                                                $total_reject_lce = mysqli_fetch_object($reject_lce);


                                                ?>

                                                <li class="<?php echo $altb; ?>"><a href=" lcentrylist.php">All <span class="badge badge-pill badge-primary   "> <?php echo $total_all_results->all_results; ?></span> </a></li>

                                                <?php
                                                //pending for approvers (matrix-driven — count from table)
                                                $apprv_pending_list = mysqli_query(
                                                      $con,
                                                      "SELECT COUNT(id) AS apprv_pending_results FROM fin_lce
       WHERE status='1' AND aprv_status IN ('0','1')"
                                                );
                                                $fetch_apprv_pend_list = mysqli_fetch_object($apprv_pending_list);
                                                ?>
                                                <li class="<?php echo $apvtb; ?>">
                                                      <a href="lcentrylist.php?tab_t=approve_pending_list">Approve Pendings <span class="badge badge-pill badge-primary"> <?php echo $fetch_apprv_pend_list->apprv_pending_results; ?></span></a>
                                                </li>

                                                <?php
                                                //pending for cancel approver (matrix-driven — count from table)
                                                $cancel_pending_list = mysqli_query(
                                                      $con,
                                                      "SELECT COUNT(id) AS cancel_pending_results FROM fin_lce
       WHERE status='1' AND aprv_status='7'"
                                                );
                                                $fetch_cancel_pend_list = mysqli_fetch_object($cancel_pending_list);
                                                ?>
                                                <li class="<?php echo $canctab; ?>">
                                                      <a href="lcentrylist.php?tab_t=cancel_pending_list">Cancel Pendings <span class="badge badge-pill badge-primary"> <?php echo $fetch_cancel_pend_list->cancel_pending_results; ?></span></a>
                                                </li>


                                                <li class="<?php echo $tabrl; ?>"><a href="lcentrylist.php?tab_t=recheck_list">Recheck <span class="badge badge-pill badge-primary   "> <?php echo $fetch_recheck_lce->myrecheck_lce; ?></span></a></li>
                                                <li class="<?php echo $tablivel; ?>"><a href="lcentrylist.php?tab_t=live_list">Live <span class="badge badge-pill badge-primary   "> <?php echo $total_live_lce->live_lce; ?></span></a></li>
                                                <li class="<?php echo $tabexpl; ?>"><a href="lcentrylist.php?tab_t=expire_list">Expire <span class="badge badge-pill badge-primary   "> <?php echo $tot_expire_lce->expire_lce; ?></span></a></li>
                                                <li class="<?php echo $tabcompl; ?>"><a href="lcentrylist.php?tab_t=completed_list">Completed LC <span class="badge badge-pill badge-primary   "> <?php echo $tot_complete_lce->completed_lce; ?></span> </a></li>
                                                <li class="<?php echo $tabcancl; ?>"><a href="lcentrylist.php?tab_t=cancel_list">Cancel <span class="badge badge-pill badge-primary   "> <?php echo $total_cancel_lce->cancel_lce; ?></span> </a></li>
                                                <li class="<?php echo $tabrejl; ?>"><a href="lcentrylist.php?tab_t=reject_list">Reject <span class="badge badge-pill badge-primary   "><?php echo $total_reject_lce->reject_lce; ?></span> </a></li>
                                          </ul>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <h5 class="fw-bolder m-0 pt-1 text-center">My LC Entry List</h5>
                                    </div>
                                    <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                          <div class="list_icon text-right mr-1">
                                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                                                <a class="btn btn-social-icon" onclick="downloadPdfLC()" title="Download PDF">
                                                      <i class="fa-solid fa-file-pdf fa-lg" style="color:#c12f2f;"></i>
                                                </a>
                                                <a class="btn btn-social-icon" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a class="btn btn-social-icon" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a href="lcentry.php" class="btn btn-primary btn-xs fw-bolder">LC Entry</a>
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
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <input type="date" name="fdate" class="form-control" id="fdate" value="" placeholder="From Date" oninput="handleDateSelection()">
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <input type="date" name="edate" class="form-control" id="todate" value="" placeholder="To Date" oninput="handleDateSelection()">
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="slctorg" id="slctorg" class="form-control select2" onChange="load_data('', 0,'')">
                                                                                          <option value="">Select Organisation</option>
                                                                                          <?php
                                                                                          $slctqry = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE status='1' ORDER BY organisation ASC");
                                                                                          while ($fetchorg = mysqli_fetch_object($slctqry)) { ?>
                                                                                                <option value="<?php echo $fetchorg->id; ?>"><?php echo $fetchorg->organisation; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="lcnum" id="lcnum" class="form-control select2" onChange="load_data('', 0,'')">
                                                                                          <option value="">Select LC Number</option>
                                                                                          <?php
                                                                                          $slctqry = mysqli_query($con, "SELECT DISTINCT lcnum FROM fin_lce WHERE lcnum != '' ORDER BY lcnum ASC");
                                                                                          while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                                                <option value="<?php echo $fetch->lcnum; ?>"><?php echo $fetch->lcnum; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="amount" id="amount" class="form-control select2" onChange="load_data('', 0,'')">
                                                                                          <option value="">Select Amount</option>
                                                                                          <?php
                                                                                          $slctqry = mysqli_query($con, "SELECT DISTINCT amnt FROM fin_lce ORDER BY amnt ASC");
                                                                                          while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                                                <option value="<?php echo $fetch->amnt; ?>"><?php echo $fetch->amnt; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="crted_by" id="crted_by" class="form-control select2" onChange="load_data('', 0,'')">
                                                                                          <option value="">Select Created By</option>
                                                                                          <?php
                                                                                          $slctqry = mysqli_query($con, "SELECT DISTINCT a.created_by, c.fullname FROM fin_lce a INNER JOIN mstr_emp c ON a.created_by = c.id ORDER BY c.fullname ASC");
                                                                                          while ($fetch = mysqli_fetch_object($slctqry)) { ?>
                                                                                                <option value="<?php echo $fetch->created_by; ?>"><?php echo $fetch->fullname; ?></option>
                                                                                          <?php } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group mb-1">
                                                                                    <select name="bank_nm" id="bank_nm" class="form-control select2" onChange="load_data('', 0,'')">
                                                                                          <option value="">Select Issuing Bank</option>
                                                                                          <?php
                                                                                          $slctqry = mysqli_query($con, "SELECT DISTINCT x.id, 
                                CASE 
                                    WHEN z.fin_inst_type = 'Bank' THEN (SELECT bankname FROM fin_bankname WHERE id = z.bank_nbfc_id)
                                    WHEN z.fin_inst_type = 'NBFC/Others' THEN (SELECT nbfcname FROM fin_nbfc WHERE id = z.bank_nbfc_id)
                                END AS bank_name
                                FROM fin_lclimit x
                                LEFT JOIN fin_loan_sanction z ON (x.sanctionID = z.id AND x.orgid = z.org_id)
                                WHERE x.status='1' AND z.status='1'
                                ORDER BY bank_name ASC");
                                                                                          while ($fetch = mysqli_fetch_object($slctqry)) {
                                                                                                if (!empty($fetch->bank_name)) { ?>
                                                                                                      <option value="<?php echo $fetch->id; ?>"><?php echo $fetch->bank_name; ?></option>
                                                                                          <?php }
                                                                                          } ?>
                                                                                    </select>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                                              <div class="form-group input-group mb-1">
                                                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search" onkeyup="load_data('', 0,'')">
                                                                                    <span class="input-group-btn">
                                                                                          <button class="btn btn-default" type="button" onClick="load_data('', 0,'')">
                                                                                                <i class="fa-duotone fa-magnifying-glass"></i>
                                                                                          </button>
                                                                                    </span>
                                                                              </div>
                                                                        </div>
                                                                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-5" style="padding: 0 0 0 5px;margin: 0 0 1px 0;">
                                                                              <div class="num_rows">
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
                                                                        <div class="col-lg-1 col-md-1 col-sm-2 col-xs-3 mt-1">
                                                                              <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                                                                        </div>
                                                                  </div>
                                                            </form>
                                                      </div>
                                                </div>
                                                <div class="table-responsive" style="max-height: 589px; margin-bottom: 6px;">
                                                      <table class="table table-striped table-bordered table-hover w-100" id="LCsEntlst" style="overflow-x:auto;">
                                                            <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                                                  <tr>
                                                                        <th class="text-center" id="sl">Sl. No.</th>
                                                                        <th class="text-center" id="reqno">REQ No.</th>
                                                                        <th class="text-center" id="lcn">LC Number</th>
                                                                        <th class="text-center" id="amnt">Amount</th>
                                                                        <th class="text-center" id="isud">Issue Date</th>
                                                                        <th class="text-center" id="lshd">Last Shipment Date</th>
                                                                        <th class="text-center" id="expd">Expiry Date</th>
                                                                        <th class="text-center" id="crday">Credit Days</th>
                                                                        <th class="text-center" id="isub">Issuing Bank</th>
                                                                        <th class="text-center" id="acno">Acc No.</th>
                                                                        <th class="text-center" id="clint">Client</th>
                                                                        <th class="text-center" id="cred">Created By</th>
                                                                        <th class="text-center" id="sts">Status</th>
                                                                        <th class="text-center" id="std">Status Details</th>
                                                                        <th class="text-center" id="apt">Approval Type</th>
                                                                        <th class="text-center" id="actn">Action</th>
                                                                  </tr>
                                                            </thead>
                                                            <tbody>
                                                                  <?php

                                                                  $where_apprv_pending = $where_cancel_pending = '';

                                                                  if ($ttype == '') {

                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`created_by`='" . $sessionid . "'";
                                                                  }

                                                                  if ($ttype == 'approve_pending_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`status`='1' AND x.created_by = '$sessionid' " . $where_apprv_pending . "   ";
                                                                  }

                                                                  if ($ttype == 'cancel_pending_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`status`='1' AND x.created_by = '$sessionid' " . $where_cancel_pending . "   ";
                                                                  }

                                                                  if ($ttype == 'recheck_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`status`='1' AND x.`created_by`='" . $sessionid . "' AND (x.`aprv_status`='3' OR x.`aprv_status`='4')   ";
                                                                  }

                                                                  if ($ttype == 'live_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`status`='1' AND x.`aprv_status`='2' AND x.created_by = '$sessionid'  ";
                                                                  }

                                                                  if ($ttype == 'expire_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`status`='1' AND x.created_by = '$sessionid' AND x.`exprdt`<='" . date("Y-m-d") . "'   ";
                                                                  }

                                                                  if ($ttype == 'cancel_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`status`='1' AND x.created_by = '$sessionid' AND x.`aprv_status`='8'   ";
                                                                  }

                                                                  if ($ttype == 'completed_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`status`='0'  AND x.created_by = '$sessionid' ";
                                                                  }

                                                                  if ($ttype == 'reject_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id`  WHERE x.`status`='1' AND x.created_by = '$sessionid' AND x.`aprv_status` IN ('5','6')   ";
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
<?php require_once('../../../new_footer.php'); ?>

<script>
      function srclear() {
            $("#fdate, #todate, #altbsurch").val("");
            $("#slctorg, #lcnum, #amount, #crted_by, #bank_nm").val("").trigger("change");
            load_data('', 0, '');

      }

      function handleDateSelection() {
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

            //Rashmi's code start
            var fdt = $('#fdate').val();
            var tdt = $('#todate').val();
            var org = $('#slctorg').val();
            var lcnum = $('#lcnum').val();
            var amount = $('#amount').val();
            var created_by = $('#crted_by').val();
            var bank_nm = $('#bank_nm').val();
            var altbsurch = $('#altbsurch').val();
            var pgNm = "lc_entry";
            var pg_type = "<?php echo $ttype; ?>"

            // From Date & To Date (Issue Date)
            if (fdt != '' && tdt != '') {
                  query += " AND CAST(x.`issudt` AS DATE) >= '" + fdt + "' AND CAST(x.`issudt` AS DATE) <= '" + tdt + "'";
            } else if (fdt != '') {
                  query += " AND CAST(x.`issudt` AS DATE) >= '" + fdt + "'";
            } else if (tdt != '') {
                  query += " AND CAST(x.`issudt` AS DATE) <= '" + tdt + "'";
            }
            // Organisation
            if (org != '') {
                  query += " AND x.`orgid` = '" + org + "'";
            }

            // LC Number
            if (lcnum != '') {
                  query += " AND x.`lcnum` = '" + lcnum + "'";
            }

            // Amount
            if (amount != '') {
                  query += " AND x.`amnt` = '" + amount + "'";
            }
            // Created By
            if (created_by != '') {
                  query += " AND x.`created_by` = '" + created_by + "'";
            }

            // Issuing Bank
            if (bank_nm != '') {
                  query += " AND x.`issuebank` = '" + bank_nm + "'";
            }

            // ===========================================
            // Global Master Search
            // Account Number + Client + Date + Other Fields
            // ===========================================
            if (altbsurch != '') {

                  var searchValue = altbsurch.trim().replace(/'/g, "\\'");

                  query += " AND (" +

                        // Existing search fields
                        "x.`lcnum` LIKE '%" + searchValue + "%' " +
                        "OR a.`lcrno` LIKE '%" + searchValue + "%' " +
                        "OR y.`organisation` LIKE '%" + searchValue + "%' " +
                        "OR c.`fullname` LIKE '%" + searchValue + "%' " +
                        "OR x.`amnt` LIKE '%" + searchValue + "%' " +
                        "OR x.`cday` LIKE '%" + searchValue + "%' " +

                        // Client search: Supplier and Vendor
                        "OR s.`supplier_name` LIKE '%" + searchValue + "%' " +
                        "OR v.`vendor_name` LIKE '%" + searchValue + "%' " +

                        // Date search in DD-MM-YYYY format
                        "OR DATE_FORMAT(x.`issudt`, '%d-%m-%Y') LIKE '%" + searchValue + "%' " +
                        "OR DATE_FORMAT(x.`exprdt`, '%d-%m-%Y') LIKE '%" + searchValue + "%' " +
                        "OR DATE_FORMAT(x.`lstshipmntdt`, '%d-%m-%Y') LIKE '%" + searchValue + "%' " +

                        // Account number stored directly in lclimitentry_type
                        "OR EXISTS (" +
                        "SELECT 1 FROM `lclimitentry_type` lt " +
                        "WHERE lt.`limits` = x.`limits_type` " +
                        "AND lt.`fin_lclimit_id` = x.`issuebank` " +
                        "AND lt.`account_no` LIKE '%" + searchValue + "%' " +
                        ") " +

                        // Account number linked through fin_bankaccount
                        "OR EXISTS (" +
                        "SELECT 1 FROM `lclimitentry_type` lt2 " +
                        "INNER JOIN `fin_bankaccount` ba " +
                        "ON ba.`id` = lt2.`fin_bankacc_id` " +
                        "AND ba.`orgid` = x.`orgid` " +
                        "AND ba.`status` = '1' " +
                        "WHERE lt2.`limits` = x.`limits_type` " +
                        "AND lt2.`fin_lclimit_id` = x.`issuebank` " +
                        "AND (lt2.`account_no` IS NULL OR lt2.`account_no` = '') " +
                        "AND ba.`accntnum` LIKE '%" + searchValue + "%' " +
                        ")" +

                        ")";
            }
            //Rashmi's code end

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
            } else if (field == 'reqno') {
                  query += " ORDER BY `a`.`lcrno`  ";
            } else if (field == 'lcn') {
                  query += " ORDER BY `x`.`lcnum`  ";
            } else if (field == 'amnt') {
                  query += " ORDER BY `x`.`amnt`  ";
            } else if (field == 'isud') {
                  query += "  ORDER BY `x`.`issudt`  ";
            } else if (field == 'lshd') {
                  query += "  ORDER BY `x`.`lstshipmntdt`  ";
            } else if (field == 'sts') {
                  query += "  ORDER BY `x`.`status`  ";
            } else if (field == 'expd') {
                  query += " ORDER BY `x`.`exprdt`  ";
            } else if (field == 'crday') {
                  query += " ORDER BY `x`.`cday` ";
            } else if (field == 'isub') {
                  query += " ORDER BY `x`.`issuebank` ";
            } else if (field == 'acno') {
                  query += " ORDER BY x.`id` ";
            } else if (field == 'clint') {
                  query += " ORDER BY `x`.`partyid` ";
            } else if (field == 'cred') {
                  query += " ORDER BY `c`.`fullname` ";
            }

            query += sortby;
            // alert(query);
            window.lcPdfQuery = query;
            if (caltype == '99' || caltype == '999') {
                  //alert('dkdkdkd')
                  // ===========================================
                  // Rashmi's Activity Log start
                  // ===========================================
                  if (caltype == '99') {
                        allActivity("Excel Data");
                  } else if (caltype == '999') {
                        allActivity("All Excel Data");
                  }

                  var form = document.createElement('form');
                  // Rashmi's activity log end
                  form.action = 'LCtblExcelAjax.php';
                  form.method = 'POST';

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
                        url: "LCtblDataAjax.php",
                        method: "POST",
                        data: {
                              query: query,
                              page: current,
                              limit: limit,
                              start: start,
                              pageNam: pgNm,
                              pg_type: pg_type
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
      // Stores the latest filtered query generated by load_data()
      window.lcPdfQuery = '';

      function downloadPdfLC() {

            if (!window.lcPdfQuery || window.lcPdfQuery.trim() === '') {
                  alert('Please wait for the LC list to load, then try again.');
                  return;
            }

            var form = document.createElement('form');
            form.method = 'POST';
            form.action = 'LCtblPDFAjax.php';
            form.target = '_blank';

            var queryInput = document.createElement('input');
            queryInput.type = 'hidden';
            queryInput.name = 'query';
            queryInput.value = window.lcPdfQuery;

            var tabInput = document.createElement('input');
            tabInput.type = 'hidden';
            tabInput.name = 'tab';
            tabInput.value = <?php echo json_encode($_GET['tab_t'] ?? ''); ?>;

            form.appendChild(queryInput);
            form.appendChild(tabInput);

            document.body.appendChild(form);
            form.submit();
            document.body.removeChild(form);
      }
      // ===========================================
      // Rashmi | All activity start
      // ===========================================
      var module = "Finance";
      var sub_module = "LC Processing";
      var sub_sub_module = "LC Entry";
      var sub_sub_module2 = "My LC Entry List";
      var module_dtls = "finance/LC_Processing/LC_Entry/lcentrylist.php";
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
      // ===========================================
      // Rashmi activity end
      // ===========================================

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