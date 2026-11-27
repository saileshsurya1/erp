<?php require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');

$sessionid = $_SESSION['ERP_SESS_ID'];

$first_approver = array('43'); //samarendra (1st)
$second_approver = array('584'); //prabodh (2nd)

$first_do_cancel = array('20'); //rohit (1st)
$second_cancel_approve = array('1'); //k.k (1st)

?>


<script src="//cdn.rawgit.com/rainabba/jquery-table2excel/1.1.0/dist/jquery.table2excel.min.js"></script>
<link rel="stylesheet" href="table_style_newDesign.css">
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

                                                $all_result = mysqli_query($con, "SELECT COUNT(*) AS all_results FROM fin_lce ");
                                                $total_all_results = mysqli_fetch_object($all_result);

                                                $recheck_lce = mysqli_query($con, "SELECT COUNT(id) AS myrecheck_lce FROM fin_lce WHERE status='1' AND created_by='" . $sessionid . "' AND (aprv_status='3' OR aprv_status='4') ");
                                                $fetch_recheck_lce = mysqli_fetch_object($recheck_lce);

                                                $live_lce = mysqli_query($con, "SELECT COUNT(*) AS live_lce FROM fin_lce WHERE `status`='1' AND `aprv_status`='2' ");
                                                $total_live_lce = mysqli_fetch_object($live_lce);

                                                $expire_lce = mysqli_query($con, "SELECT COUNT(*) AS expire_lce FROM `fin_lce` WHERE `status`='1' AND `exprdt`<='" . date("Y-m-d") . "' ");
                                                $tot_expire_lce = mysqli_fetch_object($expire_lce);

                                                $completed_lce = mysqli_query($con, "SELECT COUNT(*) AS completed_lce FROM `fin_lce` WHERE `status`='0' ");
                                                $tot_complete_lce = mysqli_fetch_object($completed_lce);

                                                $cancel_lce = mysqli_query($con, "SELECT COUNT(*) AS cancel_lce FROM `fin_lce` WHERE `status`='2' AND `aprv_status`='8' ");
                                                $total_cancel_lce = mysqli_fetch_object($cancel_lce);

                                                $reject_lce = mysqli_query($con, "SELECT COUNT(*) AS reject_lce FROM `fin_lce` WHERE `status`='1' AND `aprv_status` IN ('5','6') ");
                                                $total_reject_lce = mysqli_fetch_object($reject_lce);


                                                ?>

                                                <li class="<?php echo $altb; ?>"><a href=" lcentrylist.php">All <span class="badge badge-pill badge-primary   "> <?php echo $total_all_results->all_results; ?></span> </a></li>

                                                <?php
                                                //pending for approvers           
                                                if (in_array($sessionid, $first_approver) || in_array($sessionid, $second_approver)) {
                                                      $where_apprv_pending = '';
                                                      if (in_array($sessionid, $first_approver)) {
                                                            $where_apprv_pending .= "aprv_status='0'";
                                                      }

                                                      if (in_array($sessionid, $second_approver)) {
                                                            $where_apprv_pending .= "aprv_status='1'";
                                                      }

                                                      $apprv_pending_list = mysqli_query($con, "SELECT COUNT(id) AS apprv_pending_results FROM fin_lce WHERE " . $where_apprv_pending . " ");
                                                      $fetch_apprv_pend_list = mysqli_fetch_object($apprv_pending_list);
                                                ?>
                                                      <li class="<?php echo $apvtb; ?>">
                                                            <a href="lcentrylist.php?tab_t=approve_pending_list">Approve Pendings <span class="badge badge-pill badge-primary   "> <?php echo $fetch_apprv_pend_list->apprv_pending_results; ?></span></a>
                                                      </li>
                                                <?php
                                                }

                                                //pending for cancel approver
                                                if (in_array($sessionid, $second_cancel_approve)) {
                                                      $where_cancel_pending = '';
                                                      if (in_array($sessionid, $first_do_cancel)) {
                                                            $where_cancel_pending .= "aprv_status!='7'";
                                                      }

                                                      if (in_array($sessionid, $second_cancel_approve)) {
                                                            $where_cancel_pending .= "aprv_status='7'";
                                                      }

                                                      $cancel_pending_list = mysqli_query($con, "SELECT COUNT(id) AS cancel_pending_results FROM fin_lce WHERE " . $where_cancel_pending . " ");
                                                      $fetch_cancel_pend_list = mysqli_fetch_object($cancel_pending_list);
                                                ?>
                                                      <li class="<?php echo $canctab; ?>">
                                                            <a href=" lcentrylist.php?tab_t=cancel_pending_list">Cancel Pendings <span class="badge badge-pill badge-primary   "> <?php echo $fetch_cancel_pend_list->cancel_pending_results; ?></span></a>
                                                      </li>
                                                <?php
                                                }
                                                ?>


                                                <li class="<?php echo $tabrl; ?>"><a href="lcentrylist.php?tab_t=recheck_list">Recheck <span class="badge badge-pill badge-primary   "> <?php echo $fetch_recheck_lce->myrecheck_lce; ?></span></a></li>
                                                <li class="<?php echo $tablivel; ?>"><a href="lcentrylist.php?tab_t=live_list">Live <span class="badge badge-pill badge-primary   "> <?php echo $total_live_lce->live_lce; ?></span></a></li>
                                                <li class="<?php echo $tabexpl; ?>"><a href="lcentrylist.php?tab_t=expire_list">Expire <span class="badge badge-pill badge-primary   "> <?php echo $tot_expire_lce->expire_lce; ?></span></a></li>
                                                <li class="<?php echo $tabcompl; ?>"><a href="lcentrylist.php?tab_t=completed_list">Completed LC <span class="badge badge-pill badge-primary   "> <?php echo $tot_complete_lce->completed_lce; ?></span> </a></li>
                                                <li class="<?php echo $tabcancl; ?>"><a href="lcentrylist.php?tab_t=cancel_list">Cancel <span class="badge badge-pill badge-primary   "> <?php echo $total_cancel_lce->cancel_lce; ?></span> </a></li>
                                                <li class="<?php echo $tabrejl; ?>"><a href="lcentrylist.php?tab_t=reject_list">Reject <span class="badge badge-pill badge-primary   "><?php echo $total_reject_lce->reject_lce; ?></span> </a></li>
                                          </ul>
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                                          <h5 class="fw-bolder m-0 pt-1 text-center">LC Entry List</h5>
                                    </div>
                                    <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                                          <div class="list_icon text-right mr-1">
                                                <!-- <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a> -->
                                                <a class="btn btn-social-icon" onclick="load_data('', '' , 999)" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a class="btn btn-social-icon" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                                <a href="lcentry.php" class="btn btn-primary btn-xs fw-bolder">LC Entry</a>
                                                <!-- <a href="<?php // echo SITE_URL; 
                                                                  ?>lcentry.php" class="btn btn-primary btn-xs fw-bolder">LC Entry</a> -->
                                                <!-- <a href="new_form.php" class="btn btn-primary btn-xs fw-bolder">Form page</a> -->
                                                <!-- <a href="new_index.php"><i class="fa-duotone fa-square-left fa-2xl"></i></a> -->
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
                                                                        <th class="text-center" id="sts">Status Details</th>
                                                                        <th class="text-center" id="actn">Action</th>
                                                                  </tr>
                                                            </thead>
                                                            <tbody>
                                                                  <?php

                                                                  $where_apprv_pending = $where_cancel_pending = '';

                                                                  if (in_array($sessionid, $first_approver) || in_array($sessionid, $second_approver)) {
                                                                        if (in_array($sessionid, $first_approver)) {
                                                                              $where_apprv_pending .= "AND x.aprv_status='0'";
                                                                        }

                                                                        if (in_array($sessionid, $second_approver)) {
                                                                              $where_apprv_pending .= "AND x.aprv_status='1'";
                                                                        }
                                                                  }

                                                                  if (in_array($sessionid, $first_do_cancel) || in_array($sessionid, $second_cancel_approve)) {
                                                                        if (in_array($sessionid, $first_do_cancel)) {
                                                                              $where_cancel_pending .= "AND x.aprv_status!=('7'|| '0')";
                                                                        }

                                                                        if (in_array($sessionid, $second_cancel_approve)) {
                                                                              $where_cancel_pending .= "AND x.aprv_status='7'";
                                                                        }
                                                                  }

                                                                  if ($ttype == '') {

                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` ";
                                                                  }

                                                                  if ($ttype == 'approve_pending_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id`; WHERE x.`status`='1' " . $where_apprv_pending . "   ";
                                                                  }

                                                                  if ($ttype == 'cancel_pending_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id`; WHERE x.`status`='1' " . $where_cancel_pending . "   ";
                                                                  }

                                                                  if ($ttype == 'recheck_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id`; WHERE x.`status`='1' AND x.`created_by`='" . $sessionid . "' AND (x.`aprv_status`='3' OR x.`aprv_status`='4')   ";
                                                                  }

                                                                  if ($ttype == 'live_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id`; WHERE x.`status`='1' AND x.`aprv_status`='2'   ";
                                                                  }

                                                                  if ($ttype == 'expire_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id`; WHERE x.`status`='1' AND x.`exprdt`<='" . date("Y-m-d") . "'   ";
                                                                  }

                                                                  if ($ttype == 'cancel_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id`; WHERE x.`status`='1' AND x.`aprv_status`='8'   ";
                                                                  }

                                                                  if ($ttype == 'completed_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id`; WHERE x.`status`='0'   ";
                                                                  }

                                                                  if ($ttype == 'reject_list') {
                                                                        $query = "SELECT x.*, y.`organisation`, CASE WHEN a.`purpose` = 'Supplier' THEN s.`supplier_name` WHEN a.`purpose` = 'Vendor' THEN v.`vendor_name` END AS party_name, a.`lcrno`, c.`fullname` FROM `fin_lce` x LEFT JOIN `fin_lcr` a ON x.`lcrreqnum` = a.`id` LEFT JOIN `prj_supplier` s ON x.`partyid` = s.`id` AND a.`purpose` = 'Supplier' LEFT JOIN `prj_vendor` v ON x.`partyid` = v.`id` AND a.`purpose` = 'Vendor' LEFT JOIN `prj_organisation` y ON x.`orgid` = y.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id`;  WHERE x.`status`='1' AND x.`aprv_status` IN ('5','6')   ";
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
            } else if (field == 'reqno') {
                  query += " ORDER BY `a`.`lcrno`  ";
            } else if (field == 'lcn') {
                  query += " ORDER BY `x`.`lcnum`  ";
            } else if (field == 'amnt') {
                  query += " ORDER BY `x`.`amnt`  ";
            } else if (field == 'isud') {
                  query += "  ORDER BY `x`.`issudt`  ";
            } else if (field == 'expd') {
                  query += " ORDER BY `x`.`exprdt`  ";
            } else if (field == 'crday') {
                  query += " ORDER BY `x`.`cday` ";
            } else if (field == 'isub') {
                  query += " ORDER BY `x`.`issuebank` ";
            } else if (field == 'acno') {
                  query += " ORDER BY x.`id` ";
            } else if (field == 'clint') {
                  query += " ORDER BY `z`.`supplier_name` ";
            } else if (field == 'cred') {
                  query += " ORDER BY `c`.`fullname` ";
            }


            query += sortby;

            if (caltype == '99') {
                  allActivity("Excel Data");
            } else if (caltype == '999') {
                  allActivity("All Excel Data");
            }

            // alert(query);
            if (caltype == '99' || caltype == '999') {
                  //alert('dkdkdkd')
                  var form = document.createElement('form');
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

      
      // AJAX function to all activity
      var activity_url = "<?php echo SITE_URL; ?>/basic/erp_reports/all_activity/all_activity_ajax.php";
      var module = "Finance";
      var sub_module = "LC Processing";
      var sub_sub_module = "LC Entry";
      var sub_sub_module2 = "LC Entry List";
      var module_dtls = "finance/LC_Processing/lcentrylist.php";
      var ip_address = "<?= $_SERVER['REMOTE_ADDR']; ?>";
      var sessionid = "<?= $_SESSION['ERP_SESS_ID']; ?>";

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
</script>