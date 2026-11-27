<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id > 0) {
    // Fetch main record
    $main_q = mysqli_query($con, "SELECT * FROM internal_fund_transfer WHERE id = '$id'");
    $main_data = mysqli_fetch_object($main_q);

    // Fetch FROM details
    $from_q = mysqli_query($con, "SELECT * FROM internal_fund_transfer_details WHERE parent_id = '$id' AND `type` = 'FROM'");
    $from_data = mysqli_fetch_object($from_q);

    // Fetch TO details
    $to_q = mysqli_query($con, "SELECT * FROM internal_fund_transfer_details WHERE parent_id = '$id' AND `type` = 'TO'");
    $to_data = mysqli_fetch_object($to_q);
    $date_only = date('Y-m-d', strtotime($main_data->created_at));
}
?>
<style>
    .text-danger-inf {
        color: #ff0500;
    }

    .err_msg {
        height: 18px;
    }
</style>
<div id="page-wrapper" class="menu-close-wrapper" style="min-height: 235px;">
    <section class="col-lg-12 top-sec p-1" data-select2-id="select2-data-11-wh0e">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-3 fw-bolder text-center"> Internal Fund Transfer <span class="float-right list_icon mt-1">
                        <a href="javascript:history.back()" id="backButton">
                            <i class="fa-duotone fa-square-left fa-xl"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>
        <!-- Payment Request Panel -->
        <div class="row mb-3">
            <div class="panel panel-default">
                <div class="panel-body">
                    <!-- Transfer From -->
                    <form id="update_form" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label>Requested Date <span class="text-danger-inf">*</span></label>
                                    <input type="text" name="payreqdt" id="payreqdt" class="form-control" value="<?php echo $date_only; ?>" readonly>
                                    <input type="hidden" name="request_id" value="<?php echo $id; ?>">
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label>Request By <span class="text-danger-inf">*</span></label>
                                    <?php
                                    $emp = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = '$main_data->created_by'");
                                    $emp_name = mysqli_fetch_object($emp);
                                    ?>
                                    <input type="text" name="reqby" id="reqby" class="form-control" value="<?php echo $emp_name->fullname; ?>" readonly>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label>Employee Code <span class="text-danger-inf">*</span></label>
                                    <?php
                                    // Fetch employee code from hr_assign_department

                                    $emp_id = getemployeedetails($con, $_SESSION['ERP_SESS_ID']);
                                    if (preg_match('/^(.*?)\((.*?),(.*?),(.*?)\)$/', $emp_id, $matches)) {
                                        $empcode = trim($matches[3]);
                                    } else {
                                        $empcode = 'NA';
                                    }
                                    // Decide which employee code to show
                                    if (isset($_GET['id']) && !empty($row->empcode)) {
                                        $empcode = $row->empcode;
                                    } else {
                                        $empcode = $empcode;
                                    }
                                    ?>
                                    <input type="text" name="empcode" id="empcode" class="form-control" value="<?= htmlspecialchars($empcode) ?>" readonly>
                                </div>

                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label>Payment Type <span class="text-danger-inf">*</span></label>
                                    <select name="emergency" id="emergency" class="form-control select2">
                                        <?php if ($main_data->payment_type == 0) { ?>
                                            <option value="0">Normal</option>
                                        <?php } else { ?>
                                            <option value="1">Urgent</option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-2">
                                <div class="form-group">
                                    <label>Payment Request For <span class="text-danger-inf">*</span></label>
                                    <select name="request_for" id="request_for" class="form-control select2">
                                        <option value="Internal Fund Transfer">Internal Fund Transfer</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row border rounded p-3 mb-3" style="background: #f8f9fa;">
                            <h5 class="mb-3 text-primary"><i class="fa fa-arrow-circle-left"></i> Transfer From</h5>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Organization <span class="text-danger-inf">*</span></label>
                                    <select name="from_org" id="from_org" class="form-control select2">
                                        <option value="">Select</option>
                                        <?php
                                        $sql = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE status='1'");
                                        while ($result = mysqli_fetch_object($sql)) {
                                            $selected = ($from_data->org_id == $result->id) ? 'selected' : '';
                                            echo "<option value='{$result->id}' $selected>{$result->organisation}</option>";
                                        }
                                        ?>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-from_org"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Project <span class="text-danger-inf">*</span></label>
                                    <select name="from_project" id="from_project" class="form-control select2">
                                        <?php
                                        $from_project = mysqli_query($con, "SELECT `id`, `pname` FROM `prj_project` WHERE (`ptype_org`='$from_data->org_id' OR `ptype` = 'Corporate') AND `status` = '1'");
                                        ?>
                                        <?php
                                        while ($from_project_d = mysqli_fetch_object($from_project)) {
                                            $selected = ($from_data->prjId == $from_project_d->id) ? 'selected' : '';
                                            echo "<option value='{$from_project_d->id}' $selected>{$from_project_d->pname}</option>";
                                        }
                                        ?>

                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-from_project"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Sub Project <span class="text-danger-inf">*</span></label>
                                    <select name="from_subproject" id="from_subproject" class="form-control select2">
                                        <?php
                                        $from_sbproject = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE `id`='$from_data->subprjId'");
                                        $from_sbproject_d = mysqli_fetch_object($from_sbproject);
                                        ?>
                                        <option value="<?php echo $from_sbproject_d->id; ?>"><?php echo $from_sbproject_d->spname; ?></option>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-from_subproject"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Account Type <span class="text-danger-inf">*</span></label>
                                    <select class="form-control" name="acc_type_form" id="acc_type_form">
                                        <option value="">--Select Account Type--</option>
                                        <option value="1" <?php if ($from_data->account_type == '1') echo 'selected'; ?>>Bank Account</option>
                                        <option value="2" <?php if ($from_data->account_type == '2') echo 'selected'; ?>>Working Capital Account</option>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-acc_type_form"></small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Bank Name<span class="text-danger-inf small">* (Based on Organization)</span></label>
                                    <select name="from_bank_name_details" id="from_bank_name_details" class="form-control select2">
                                        <?php
                                        $actypeId = $from_data->account_type;
                                        if ($actypeId == '2') {

                                            $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND y.orgid='$from_data->org_id' AND x.scndstg_apv='1'");
                                            if (mysqli_num_rows($sql) > 0) {
                                                while ($row = mysqli_fetch_object($sql)) {
                                                    $selected = ($from_data->bank_name_id == $row->id) ? 'selected' : '';
                                                    echo "<option value='{$row->id}' $selected>{$row->bnkname}</option>";
                                                }
                                            } else {
                                                echo "<option value=''>No Record Found</option>";
                                            }
                                        } else if ($actypeId == '1') {

                                            $bnk_details_id = mysqli_query($con, "SELECT `id`, `bnkname` FROM `fin_bank` WHERE orgname = '$from_data->org_id'");
                                            while ($fth_bnk_details = mysqli_fetch_object($bnk_details_id)) {
                                                $selected = ($from_data->bank_name_id == $fth_bnk_details->id) ? 'selected' : '';
                                                echo "<option value='{$fth_bnk_details->id}' $selected>{$fth_bnk_details->bnkname}</option>";
                                            }
                                        } else {
                                            echo "<option value=''>In-Valid Request</option>";
                                        }

                                        ?>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-from_bank_name_details"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Main Bank Name</label>
                                    <select name="from_bank" id="from_bank" class="form-control select2" readonly>
                                        <?php
                                        if ($actypeId == '1') {
                                            $bank_name_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$from_data->bank_id'");
                                            if (mysqli_num_rows($bank_name_q) > 0) {
                                                while ($bank_name = mysqli_fetch_object($bank_name_q)) {
                                                    echo "<option value='{$bank_name->id}'>" . htmlspecialchars($bank_name->bankname) . "</option>";
                                                }
                                            } else {
                                                echo "<option value=''>No Bank Found</option>";
                                            }
                                        } else if ($actypeId == '2') {
                                            $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$from_data->bank_id' ");
                                            if (mysqli_num_rows($sql) > 0) {
                                                while ($row = mysqli_fetch_object($sql)) {
                                                    echo "<option value='" . $row->id . "'>" . $row->bnkname . "</option>";
                                                }
                                            } else {
                                                echo "<option value=''>No Record Found</option>";
                                            }
                                        }
                                        ?>

                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-from_bank"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Account Name <span class="text-danger-inf">*</span></label>
                                    <select name="from_account_name" id="from_account_name" class="form-control select2">
                                        <?php
                                        if ($actypeId == '1') {
                                            $acc_nm = mysqli_query($con, "SELECT `id`, `accnm` FROM `fin_bankaccount` WHERE id = '$from_data->acc_name_id'");
                                            $fth_acc_nm = mysqli_fetch_object($acc_nm);
                                            echo "<option value='" . $fth_acc_nm->id . "'> " . $fth_acc_nm->accnm . "</option>";
                                        } else if ($actypeId == '2') {
                                            $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$from_data->acc_name_id' ");
                                            if (mysqli_num_rows($sql) > 0) {
                                                while ($row = mysqli_fetch_object($sql)) {
                                                    echo "<option value='" . $row->id . "'>" . $row->bnkname . "</option>";
                                                }
                                            } else {
                                                echo "<option value=''>No Record Found</option>";
                                            }
                                        }
                                        ?>

                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-from_account_name"></small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Account Number <span class="text-danger-inf">*</span></label>
                                    <input type="text" name="from_account_number" id="from_account_number" class="form-control"
                                        value="<?php echo $from_data->acc_number; ?>" readonly>
                                    <div class="err_msg"><small class="text-danger-inf" id="err-from_account_number"></small></div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Available Balance <span class="text-danger-inf">*</span></label>
                                    <input type="text" name="from_available_balance" id="from_available_balance" class="form-control"
                                        value="<?php echo $from_data->avail_bal; ?>" readonly>
                                    <input type="hidden" name="from_type" value="Debit">
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-from_available_balance"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Transfer To -->
                        <div class="row border rounded p-3 mb-3" style="background: #f8f9fa;">
                            <h5 class="mb-3 text-success"><i class="fa fa-arrow-circle-right"></i> Transfer To</h5>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Organization <span class="text-danger-inf">*</span></label>
                                    <select name="to_org" id="to_org" class="form-control select2">
                                        <option value="">Select</option>
                                        <?php
                                        $sql = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE status='1'");
                                        while ($result = mysqli_fetch_object($sql)) {
                                            $selected = ($to_data->org_id == $result->id) ? 'selected' : '';
                                            echo "<option value='{$result->id}' $selected>{$result->organisation}</option>";
                                        }
                                        ?>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-to_org"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Project <span class="text-danger-inf">*</span></label>
                                    <select name="to_project" id="to_project" class="form-control select2">
                                        <?php
                                        $to_project = mysqli_query($con, "SELECT `id`, `pname` FROM `prj_project` WHERE (`ptype_org`='$to_data->org_id' OR `ptype` = 'Corporate') AND `status` = '1'");
                                        ?>
                                        <?php
                                        while ($to_project_d = mysqli_fetch_object($to_project)) {
                                            $selected = ($to_data->prjId == $to_project_d->id) ? 'selected' : '';
                                            echo "<option value='{$to_project_d->id}' $selected>{$to_project_d->pname}</option>";
                                        }
                                        ?>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-to_project"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Sub Project <span class="text-danger-inf">*</span></label>
                                    <select name="to_subproject" id="to_subproject" class="form-control select2">
                                        <?php
                                        $to_sbproject = mysqli_query($con, "SELECT id,spname FROM `prj_subproject` WHERE `id`='$to_data->subprjId'");
                                        $to_sbproject_d = mysqli_fetch_object($to_sbproject);
                                        ?>
                                        <option value="<?php echo $to_sbproject_d->id; ?>"><?php echo $to_sbproject_d->spname; ?></option>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-to_subproject"></small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Account Type <span class="text-danger-inf">*</span></label>
                                    <select class="form-control" name="acc_type_to" id="acc_type_to">
                                        <option value="">--Select Account Type--</option>
                                        <option value="1" <?php if ($to_data->account_type == '1') echo 'selected'; ?>>Bank Account</option>
                                        <option value="2" <?php if ($to_data->account_type == '2') echo 'selected'; ?>>Working Capital Account</option>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-acc_type_to"></small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Bank Name<span class="text-danger-inf small">* (Based on Organization)</span></label>
                                    <select name="to_bank_name_details" id="to_bank_name_details" class="form-control select2">

                                        <?php
                                        $actypeId_to = $to_data->account_type;
                                        if ($actypeId_to == '2') {

                                            $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x INNER JOIN fin_bankaccount y ON (x.id = y.bnkname) WHERE y.acc_type ='2' AND y.orgid='$to_data->org_id' AND x.scndstg_apv='1'");
                                            if (mysqli_num_rows($sql) > 0) {
                                                while ($row = mysqli_fetch_object($sql)) {
                                                    $selected = ($to_data->bank_name_id == $row->id) ? 'selected' : '';
                                                    echo "<option value='{$row->id}' $selected>{$row->bnkname}</option>";
                                                }
                                            } else {
                                                echo "<option value=''>No Record Found</option>";
                                            }
                                        } else if ($actypeId_to == '1') {

                                            $bnk_details_id = mysqli_query($con, "SELECT `id`, `bnkname` FROM `fin_bank` WHERE orgname = '$to_data->org_id'");
                                            while ($fth_bnk_details = mysqli_fetch_object($bnk_details_id)) {
                                                $selected = ($to_data->bank_name_id == $fth_bnk_details->id) ? 'selected' : '';
                                                echo "<option value='{$fth_bnk_details->id}' $selected>{$fth_bnk_details->bnkname}</option>";
                                            }
                                        } else {
                                            echo "<option value=''>In-Valid Request</option>";
                                        }

                                        ?>

                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-to_bank_name_details"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Main Bank Name</label>
                                    <select name="to_bank" id="to_bank" class="form-control select2" readonly>
                                        <?php
                                        if ($actypeId_to == '1') {
                                            $bank_name_q = mysqli_query($con, "SELECT id,bankname FROM fin_bankname WHERE `status`='1' AND id = '$to_data->bank_id'");
                                            if (mysqli_num_rows($bank_name_q) > 0) {
                                                while ($bank_name = mysqli_fetch_object($bank_name_q)) {
                                                    echo "<option value='{$bank_name->id}'>" . htmlspecialchars($bank_name->bankname) . "</option>";
                                                }
                                            } else {
                                                echo "<option value=''>No Bank Found</option>";
                                            }
                                        } else if ($actypeId_to == '2') {
                                            $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$to_data->bank_id' ");
                                            if (mysqli_num_rows($sql) > 0) {
                                                while ($row = mysqli_fetch_object($sql)) {
                                                    echo "<option value='" . $row->id . "'>" . $row->bnkname . "</option>";
                                                }
                                            } else {
                                                echo "<option value=''>No Record Found</option>";
                                            }
                                        }
                                        ?>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-to_bank"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Account Name <span class="text-danger-inf">*</span></label>
                                    <select name="to_account_name" id="to_account_name" class="form-control select2">

                                        <?php
                                        if ($actypeId_to == '1') {
                                            $acc_nm = mysqli_query($con, "SELECT `id`, `accnm` FROM `fin_bankaccount` WHERE id = '$to_data->acc_name_id'");
                                            $fth_acc_nm = mysqli_fetch_object($acc_nm);
                                            echo "<option value='" . $fth_acc_nm->id . "'> " . $fth_acc_nm->accnm . "</option>";
                                        } else if ($actypeId_to == '2') {
                                            $sql = mysqli_query($con, "SELECT x.id, x.bnkname FROM fin_work_capital x  WHERE  x.scndstg_apv='1' AND x.id ='$to_data->acc_name_id' ");
                                            if (mysqli_num_rows($sql) > 0) {
                                                while ($row = mysqli_fetch_object($sql)) {
                                                    echo "<option value='" . $row->id . "'>" . $row->bnkname . "</option>";
                                                }
                                            } else {
                                                echo "<option value=''>No Record Found</option>";
                                            }
                                        }
                                        ?>
                                        <option value="<?php echo $fth_acc_nm->id; ?>"><?php echo $fth_acc_nm->accnm; ?></option>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-to_account_name"></small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Account Number <span class="text-danger-inf">*</span></label>
                                    <input type="text" name="to_account_number" id="to_account_number" class="form-control" value="<?php echo $to_data->acc_number; ?>" readonly>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-to_account_number"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6 mb-3">
                                <div class="form-group">
                                    <label>Available Balance <span class="text-danger-inf">*</span></label>
                                    <input type="text" name="to_available_balance" id="to_available_balance" class="form-control" value="<?php echo $to_data->avail_bal; ?>" readonly>
                                    <input type="hidden" name="to_type" value="Credit">
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-to_available_balance"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Transaction Details -->
                        <div class="row border rounded p-3" style="background: #fff;">
                            <h5 class="mb-3 text-dark"><i class="fa fa-info-circle"></i> Transaction Details</h5>

                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Transfer Amount <span class="text-danger-inf">*</span></label>
                                    <input type="text" name="transfer_amount" id="transfer_amount" class="form-control" placeholder="Enter amount" value="<?php echo $main_data->transfer_amt; ?>">
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-transfer-amount"></small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Transfer Amount In Words <span class="text-danger-inf">*</span></label>
                                    <input type="text" name="transfer_amount_words" id="transfer_amount_words" class="form-control" placeholder="Amount in words" value="<?php echo isset($main_data->transfer_amt) ? convertNumberToWords($main_data->transfer_amt) : ''; ?>" readonly>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-transfer-amount-words"></small>
                                    </div>
                                </div>
                            </div>
                            <?php
                            function convertNumberToWords($number)
                            {
                                $words = array(
                                    '0' => '',
                                    '1' => 'One',
                                    '2' => 'Two',
                                    '3' => 'Three',
                                    '4' => 'Four',
                                    '5' => 'Five',
                                    '6' => 'Six',
                                    '7' => 'Seven',
                                    '8' => 'Eight',
                                    '9' => 'Nine',
                                    '10' => 'Ten',
                                    '11' => 'Eleven',
                                    '12' => 'Twelve',
                                    '13' => 'Thirteen',
                                    '14' => 'Fourteen',
                                    '15' => 'Fifteen',
                                    '16' => 'Sixteen',
                                    '17' => 'Seventeen',
                                    '18' => 'Eighteen',
                                    '19' => 'Nineteen',
                                    '20' => 'Twenty',
                                    '30' => 'Thirty',
                                    '40' => 'Forty',
                                    '50' => 'Fifty',
                                    '60' => 'Sixty',
                                    '70' => 'Seventy',
                                    '80' => 'Eighty',
                                    '90' => 'Ninety'
                                );

                                $digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');
                                $number = (int)$number;
                                if ($number == 0) return 'Zero';

                                $str = '';
                                $i = 0;
                                $divider = array(100, 10, 100, 100, 100);

                                while ($number > 0 && $i < count($divider)) {
                                    $rem = $number % $divider[$i];
                                    $number = (int)($number / $divider[$i]);

                                    if ($rem > 0) {
                                        $plural = ($rem > 9) ? '' : '';
                                        $str = (($rem < 21) ? $words[$rem] :
                                            $words[floor($rem / 10) * 10] . ' ' . $words[$rem % 10]) . ' ' .
                                            $digits[$i] . ' ' . $str;
                                    }
                                    $i++;
                                }

                                return trim($str) . ' Only';
                            }
                            ?>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Responsible Person <span class="text-danger-inf">*</span></label>
                                    <select name="res_prn" id="res_prn" class="form-control select2">
                                        <option value="">SELECT</option>
                                        <?php
                                        $sqlemp = "SELECT x.ref_id, x.position, x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND y.status = '1' UNION SELECT x.ref_id, x.position, x.employee_id, y.id, y.fullname AS name, y.status, d.dept_name FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.status = '1' ORDER BY id ASC";
                                        $empqr = mysqli_query($con, $sqlemp);
                                        while ($data = mysqli_fetch_object($empqr)) {
                                            if ($data->id == '0') {
                                                $optionName = "Other";
                                            } else {
                                                $optionName = $data->name . " (" . $data->dept_name . ", " . $data->position . ", " . $data->employee_id . ")";
                                            }

                                            // keep selected if editing
                                            $selected = ($main_data->respose_person == $data->id) ? 'selected' : '';

                                            echo "<option value='{$data->id}' $selected>{$optionName}</option>";
                                        } ?>
                                    </select>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-res-prsn"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-sm-6">
                                <div class="form-group">
                                    <label>Attachments <span class="text-danger-inf">*</span></label>
                                    <input type="file" name="attachments[]" id="attachment_file" class="form-control" multiple>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-attachment"></small>
                                    </div>

                                    <?php
                                    if (!empty($main_data->attachments)) {
                                        $existing_files = explode('#', $main_data->attachments); // Stored as comma-separated
                                        foreach ($existing_files as $file) {
                                            $file = trim($file);
                                            if (!$file) continue;
                                            $file_path = "uploads/$file";
                                            $file_ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                            echo '<div class="col-lg-3 mr-2 mt-2">';
                                            if (in_array($file_ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                                echo "<img src='$file_path' style='width: 80px; height: 80px; border: 1px solid #ccc; padding: 5px; margin-right: 5px;'>";
                                            } elseif ($file_ext === 'pdf') {
                                                echo "<a href='$file_path' target='_blank'><i class='fa fa-file-pdf text-danger-inf'></i> View PDF</a>";
                                            } elseif (in_array($file_ext, ['xls', 'xlsx', 'csv'])) {
                                                echo "<a href='$file_path' target='_blank'><i class='fa fa-file-excel text-success'></i> Download Excel</a>";
                                            } else {
                                                echo "<a href='$file_path' target='_blank'><i class='fa fa-file'></i> Download File</a>";
                                            }
                                            echo '</div>';
                                        }
                                    }
                                    ?>
                                    <input type="hidden" name="old_attachments" value="<?php echo $main_data->attachments ?>">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Purpose Description <span class="text-danger-inf">*</span></label>
                                    <textarea name="purpose_description" id="purpose_description" class="form-control" placeholder="Enter your message"><?php echo $main_data->purpose_desc; ?></textarea>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-purpose"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>Remarks <span class="text-danger-inf">*</span></label>
                                    <textarea name="remarks" id="remarks" class="form-control" placeholder="Enter your message"><?php echo $main_data->remark; ?></textarea>
                                    <div class="err_msg">
                                        <small class="text-danger-inf" id="err-remarks"></small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-lg-12 text-right">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Update
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div id="Loader"></div>
    </section>
</div>
<?php require_once('../../../new_footer.php'); ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        $(document).ajaxStart(function() {
            $("#Loader").html('<div class="text-center"><i class="fa fa-spinner fa-spin"></i> Loading...</div>');
        }).ajaxStop(function() {
            $("#Loader").html('');
        });
        // from ajax

        $("#from_org").change(function() {
            $("#from_project").html('<option value="">Select Project</option>').prop("disabled", true);
            $("#from_subproject").html('<option value="">Select Sub Project</option>').prop("disabled", true);
            $("#from_bank_name_details").html('<option value="">Select Bank details name</option>').prop("disabled", true);
            $("#from_account_name").html('').prop("disabled", true);
            $("#from_bank").html('').prop("disabled", true);
            $("#acc_type_form").prop('selectedIndex', 0).trigger('change');
            $("#from_account_number").val('').prop("disabled", true);
            $("#from_available_balance").val('').prop("disabled", true);
            var orgid = $(this).val();
            if (orgid != "") {
                $("#from_project").prop("disabled", false);
                $("#from_bank_name_details").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/DirectPayment/directLedger_ajax.php",
                    data: {
                        orgid: orgid,
                        type: 'orgnm'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#from_project").html(rslt);
                    }
                });
            }
        });
        $("#acc_type_form").change(function() {
            var acctypeid = $(this).val();
            var orgid = $("#from_org").val();
            if (acctypeid != "" && orgid != '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: "POST",
                    data: {
                        orgid: orgid,
                        actype: acctypeid,
                        type: "bankdetails"
                    },
                    success: function(response) {
                        $("#from_bank_name_details").html($.trim(response));
                    }
                });
            }
        });
        $("#from_project").change(function() {
            $("#from_subproject").html('<option value="">Select Sub Project</option>').prop("disabled", true);
            var prjid = $(this).val();
            if (prjid != "") {
                $("#from_subproject").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/DirectPayment/directLedger_ajax.php",
                    data: {
                        prjid: prjid,
                        type: 'prjid'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#from_subproject").html(rslt);
                    }
                });
            }
        });
        // $("#from_bank").change(function() {
        //     $("#from_bank_name_details").html('<option value="">Select Bank details name</option>').prop("disabled", true);
        //     var bnkid = $(this).val();
        //     var orgid = $("#from_org").val();
        //     $("#from_account_name").html('').prop("disabled", true);
        //     $("#from_available_balance").val('').prop("disabled", true);
        //     $("#from_account_number").val('').prop("disabled", true);
        //     if (bnkid != "") {
        //         $("#from_bank_name_details").prop("disabled", false);
        //         $.ajax({
        //             url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
        //             data: {
        //                 bnkid: bnkid,
        //                 orgid: orgid,
        //                 type: 'bank_name_details'
        //             },
        //             type: 'POST',
        //             success: function(response) {
        //                 var rslt = $.trim(response);
        //                 $("#from_bank_name_details").html(rslt);
        //             }
        //         });
        //     }
        // });
        $("#from_bank_name_details").change(function() {
            $("#from_account_name").html('<option value="">Select Account Name</option>').prop("disabled", true);
            $("#from_bank").html('').prop("disabled", true);
            $("#from_available_balance").val('').prop("disabled", true);
            $("#from_account_number").val('').prop("disabled", true);
            var bnknmid = $(this).val();
            var orgid = $("#from_org").val();
            var acc_type_form = $("#acc_type_form").val();

            if (bnknmid !== "") {
                $("#from_account_name").prop("disabled", false);
                $("#from_bank").html('').prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        bnknmid: bnknmid,
                        orgid: orgid,
                        acc_type_: acc_type_form,
                        type: "bank_names"
                    },
                    success: function(response) {
                        // Fill account name dropdown
                        $("#from_account_name").html(response.accountOptions);

                        // Show the bank name too (if you have a #to_bank dropdown or field)
                        if (response.bankName) {
                            $("#from_bank").html(response.bankName); // for dropdown
                        }
                    }
                });
            }
        });
        $("#from_account_name").change(function() {
            $("#from_available_balance").val('').prop("disabled", true);
            $("#from_account_number").val('').prop("disabled", true);
            var accnm = $(this).val();
            var acc_type_form = $("#acc_type_form").val();
            if (accnm !== "") {
                $("#from_available_balance").prop("disabled", false);
                $("#from_account_number").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        accnm: accnm,
                        acc_type_: acc_type_form,
                        type: 'accnm'
                    },
                    success: function(response) {
                        $("#from_available_balance").val(response.update_amt);
                        $("#from_account_number").val(response.accntnum);
                    }
                });
            }
        });

        //end from ajax
        // to ajax 
        // $("#to_project, #to_subproject, #to_bank, #to_bank_name_details, #to_account_name")
        //     .prop("disabled", true);
        $("#to_org").change(function() {
            $("#to_project").html('<option value="">Select Project</option>').prop("disabled", true);
            $("#to_subproject").html('<option value="">Select Sub Project</option>').prop("disabled", true);
            $("#to_bank").val('').trigger('change').prop("disabled", true);
            $("#acc_type_to").prop('selectedIndex', 0).trigger('change');
            $("#to_bank_name_details").html('<option value="">Select Bank details name</option>').prop("disabled", true);
            $("#to_account_name").html('').prop("disabled", true);
            $("#to_account_number").val('').prop("disabled", true);
            $("#to_available_balance").val('').prop("disabled", true);
            var orgid = $(this).val();
            if (orgid != "") {
                $("#to_project").prop("disabled", false);
                $("#to_bank").prop("disabled", false);
                $("#to_bank_name_details").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/DirectPayment/directLedger_ajax.php",
                    data: {
                        orgid: orgid,
                        type: 'orgnm'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#to_project").html(rslt);
                    }
                });
            }
        });
        $("#acc_type_to").change(function() {
            var acctypeid = $(this).val();
            var orgid = $("#to_org").val();
            if (acctypeid != "" && orgid != '') {
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: "POST",
                    data: {
                        orgid: orgid,
                        actype: acctypeid,
                        type: "bankdetails"
                    },
                    success: function(response) {
                        $("#to_bank_name_details").html($.trim(response));
                    }
                });
            }
        });
        $("#to_project").change(function() {
            $("#to_subproject").html('<option value="">Select Sub Project</option>').prop("disabled", true);
            var prjid = $(this).val();
            if (prjid != "") {
                $("#to_subproject").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/DirectPayment/directLedger_ajax.php",
                    data: {
                        prjid: prjid,
                        type: 'prjid'
                    },
                    type: 'POST',
                    success: function(response) {
                        var rslt = $.trim(response);
                        $("#to_subproject").html(rslt);
                    }
                });
            }
        });
        // $("#to_bank").change(function() {
        //     $("#to_bank_name_details").html('<option value="">Select Bank details name</option>').prop("disabled", true);
        //     var bnkid = $(this).val();
        //     var orgid = $("#to_org").val();
        //     $("#to_account_name").html('').prop("disabled", true);
        //     $("#to_available_balance").val('').prop("disabled", true);
        //     $("#to_account_number").val('').prop("disabled", true);
        //     if (bnkid != "") {
        //         $("#to_bank_name_details").prop("disabled", false);
        //         $.ajax({
        //             url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
        //             data: {
        //                 bnkid: bnkid,
        //                 orgid: orgid,
        //                 type: 'bank_name_details'
        //             },
        //             type: 'POST',
        //             success: function(response) {
        //                 var rslt = $.trim(response);
        //                 $("#to_bank_name_details").html(rslt);
        //             }
        //         });
        //     }
        // });
        $("#to_bank_name_details").change(function() {
            $("#to_account_name").html('<option value="">Select Account Name</option>').prop("disabled", true);
            $("#to_available_balance").val('').prop("disabled", true);
            $("#to_account_number").val('').prop("disabled", true);
            $("#to_bank").html('').prop("disabled", true);
            var bnknmid = $(this).val();
            var orgid = $("#to_org").val();
            var acc_type_to = $("#acc_type_to").val();

            if (bnknmid !== "") {
                $("#to_account_name").prop("disabled", false);
                $("#to_bank").html('').prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: "POST",
                    dataType: "json",
                    data: {
                        bnknmid: bnknmid,
                        orgid: orgid,
                        acc_type_: acc_type_to,
                        type: "bank_names"
                    },
                    success: function(response) {
                        // Fill account name dropdown
                        $("#to_account_name").html(response.accountOptions);

                        // Show the bank name too (if you have a #to_bank dropdown or field)
                        if (response.bankName) {
                            $("#to_bank").html(response.bankName); // for dropdown
                        }
                    }
                });
            }
        });
        $("#to_account_name").change(function() {
            $("#to_available_balance").val('').prop("disabled", true);
            $("#to_account_number").val('').prop("disabled", true);
            var accnm = $(this).val();
            var acc_type_to = $("#acc_type_to").val();

            if (accnm !== "") {
                $("#to_available_balance").prop("disabled", false);
                $("#to_account_number").prop("disabled", false);
                $.ajax({
                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/inbnk_fund_transefer/ajax.php",
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        accnm: accnm,
                        acc_type_: acc_type_to,
                        type: 'accnm'
                    },
                    success: function(response) {
                        $("#to_available_balance").val(response.update_amt);
                        $("#to_account_number").val(response.accntnum);
                    }
                });
            }
        });

        // end to ajax
        //
        function numberToWordsIndian(num) {
            const ones = ["", "One", "Two", "Three", "Four", "Five", "Six", "Seven", "Eight", "Nine",
                "Ten", "Eleven", "Twelve", "Thirteen", "Fourteen", "Fifteen", "Sixteen",
                "Seventeen", "Eighteen", "Nineteen"
            ];
            const tens = ["", "", "Twenty", "Thirty", "Forty", "Fifty", "Sixty", "Seventy", "Eighty", "Ninety"];

            function inWords(n) {
                if (n < 20) return ones[n];
                if (n < 100) return tens[Math.floor(n / 10)] + (n % 10 ? " " + ones[n % 10] : "");
                if (n < 1000) return ones[Math.floor(n / 100)] + " Hundred" + (n % 100 ? " " + inWords(n % 100) : "");
                if (n < 100000) return inWords(Math.floor(n / 1000)) + " Thousand" + (n % 1000 ? " " + inWords(n % 1000) : "");
                if (n < 10000000) return inWords(Math.floor(n / 100000)) + " Lakh" + (n % 100000 ? " " + inWords(n % 100000) : "");
                return inWords(Math.floor(n / 10000000)) + " Crore" + (n % 10000000 ? " " + inWords(n % 10000000) : "");
            }

            if (num === 0) return "Zero";

            return inWords(num);
        }

        document.getElementById("transfer_amount").addEventListener("input", function() {
            let amount = this.value.replace(/[^0-9.]/g, ''); // allow numbers and decimal
            let parts = amount.split(".");

            // Limit to 2 decimal places
            if (parts[1]) parts[1] = parts[1].slice(0, 2);
            this.value = parts.join(".");

            let rupees = parseInt(parts[0]) || 0;
            let paise = parseInt(parts[1]) || 0;

            let words = "";
            if (rupees > 0) {
                words += numberToWordsIndian(rupees) + " Rupees";
            }
            if (paise > 0) {
                words += (words ? " and " : "") + numberToWordsIndian(paise) + " Paise";
            }
            if (words) {
                words += " Only";
            }

            document.getElementById("transfer_amount_words").value = words;
        });
        //
        // Submit form
        $("#update_form").on("submit", function(e) {
            e.preventDefault();

            let isValid = true;

            // Helper function to validate required fields
            function validateField(selector, errorSelector, message) {
                if ($(selector).val().trim() === "") {
                    $(errorSelector).text(message);
                    isValid = false;
                } else {
                    $(errorSelector).text("");
                }
            }

            // From Section
            validateField("#from_org", "#err-from_org", "Please select From Organization");
            validateField("#from_project", "#err-from_project", "Please select From Project");
            validateField("#from_subproject", "#err-from_subproject", "Please select From Sub Project");
            //validateField("#from_bank", "#err-from_bank", "Please select From Bank Name");
            validateField("#from_bank_name_details", "#err-from_bank_name_details", "Please select From Bank Details Name");
            validateField("#from_account_name", "#err-from_account_name", "Please select From Account Name");
            validateField("#from_account_number", "#err-from_account_number", "Please select From Account Number");
            validateField("#from_available_balance", "#err-from_available_balance", "Please select From Available Balance");

            // To Section
            validateField("#to_org", "#err-to_org", "Please select To Organization");
            validateField("#to_project", "#err-to_project", "Please select To Project");
            validateField("#to_subproject", "#err-to_subproject", "Please select To Sub Project");
            //validateField("#to_bank", "#err-to_bank", "Please select To Bank Name");
            validateField("#to_bank_name_details", "#err-to_bank_name_details", "Please select To Bank Details Name");
            validateField("#to_account_name", "#err-to_account_name", "Please select To Account Name");
            validateField("#to_account_number", "#err-to_account_number", "Please select To Account Number");
            validateField("#to_available_balance", "#err-to_available_balance", "Please select To Available Balance");

            // Transaction Section
            validateField("#transfer_amount", "#err-transfer-amount", "Please enter Transfer Amount");
            validateField("#res_prn", "#err-res-prsn", "Please select Responsible Person");

            // Purpose and Remarks
            validateField("#purpose_description", "#err-purpose", "Please enter Purpose Description");
            validateField("#remarks", "#err-remarks", "Please enter Remarks");

            // Logical: Same account check
            let fromAcc = $("#from_account_name").val();
            let toAcc = $("#to_account_name").val();
            if (fromAcc !== "" && toAcc !== "" && fromAcc === toAcc) {
                $("#err-to_account_name").text("From and To accounts cannot be the same.");
                isValid = false;
            }

            // Logical: Amount and balances
            let fromBalance = parseFloat($("#from_available_balance").val()) || 0;
            let toBalance = parseFloat($("#to_available_balance").val()) || 0;
            let transferAmountVal = $("#transfer_amount").val().trim();
            let transferAmount = parseFloat(transferAmountVal);

            if (transferAmountVal === "") {
                $("#err-transfer-amount").text("Transfer amount required.");
                isValid = false;
            } else if (isNaN(transferAmount) || transferAmount <= 0) {
                $("#err-transfer-amount").text("Transfer amount must be greater than 0.");
                isValid = false;
            } else {
                $("#err-transfer-amount").text(""); // clear error
            }

            // if (transferAmount > 0 && fromBalance < transferAmount && fromBalance > 0) {
            //     $("#err-from_available_balance").text("Insufficient balance for this transfer amount.");
            //     isValid = false;
            // }

            // if (fromBalance < toBalance) {
            //     $("#err-from_available_balance").text("From balance must be greater or equal to To balance.");
            //     isValid = false;
            // }

            // Attachment validation (optional or required)
            let fileInput = $("#attachment_file")[0];
            let allowedExtensions = ["jpg", "jpeg", "png", "gif", "pdf", "xls", "xlsx", "csv"];
            let hasInvalidFile = false;
            let oldFiles = $("input[name='old_attachments']").val().trim();
            let required = oldFiles === "";

            if (!fileInput || fileInput.files.length === 0) {
                if (required) {
                    $("#err-attachment").text("Attachment is required.");
                    isValid = false;
                } else {
                    $("#err-attachment").text("");
                }
            } else {
                for (let i = 0; i < fileInput.files.length; i++) {
                    let file = fileInput.files[i];
                    let ext = file.name.split('.').pop().toLowerCase();

                    if (!allowedExtensions.includes(ext)) {
                        hasInvalidFile = true;
                        break;
                    }
                }

                if (hasInvalidFile) {
                    $("#err-attachment").text("Only JPG, PNG, GIF, PDF, XLS, XLSX, CSV files are allowed.");
                    isValid = false;
                } else {
                    $("#err-attachment").text("");
                }
            }


            // If validation fails, stop form submission
            if (!isValid) {
                return false;
            }

            // All validations passed, proceed with AJAX
            let formData = new FormData(this);

            $.ajax({
                url: "internal_transfer_update.php",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
                beforeSend: function() {
                    $(".btn[type=submit]").prop("disabled", true).html('<i class="fa fa-spinner fa-spin"></i> Updating...');
                },
                success: function(response) {
                    try {
                        let res = JSON.parse(response);
                        if (res.status === "success") {
                            alert("Transfer request updated successfully!");
                            window.location.href = "my_list.php";
                        } else {
                            alert("Error: " + res.message);
                        }
                    } catch (e) {
                        alert("Unexpected response: " + response);
                    }
                },
                error: function(xhr) {
                    alert("AJAX Error: " + xhr.status + " " + xhr.statusText);
                },
                complete: function() {
                    $(".btn[type=submit]").prop("disabled", false).html('<i class="fa fa-save"></i> Update');
                }
            });
        });



    });
</script>