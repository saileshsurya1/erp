<?php require_once('../../auth.php'); ?>
<?php require_once('../../authadmin.php'); // Set This Page For Only Admin Accessible 
?>
<?php require_once('../../config.php');
require_once '../../new_header.php'; ?>
<?php
$session_id = $_SESSION['ERP_SESS_ID'];
$empId = array('43'); //sangram
$empId1 = array('584'); //prabodh
$today_date = date("Y-m-d");
?>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>working capital : Suryam Group</title>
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

<div id="page-wrapper">
    <div class="row">
        <div class="row">
            <div class="col-lg-10 col-md-8 col-sm-8 col-xs-8">
                <h4 class="page-header"><span style="color: #6b1010;"></span> Working Capital</h4>
            </div>
            <!-- /.col-lg-12 -->
        </div>
        <div class="row">
            <!-- Body Starts Here -->
            <div class="col-lg-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <span><button onClick='javascript:location.href="addwrkcaptl_loan.php"' class="btn btn-success" style="font-weight: bold;">ADD LOAN</a>
                        </span>
                    </div>
                    <!-- /.panel-heading -->
                    <div class="panel-body">
                        <!-- Approvals -->
                        <?php if (isset($msge)) {
                            echo "<b><p style=color:#05b832;>" . $msge . "</p></b>";
                        } ?>
                        <div class="panel tabbed-panel panel-success">
                            <div class="panel-heading clearfix">
                                <div class="pull-right">
                                    <ul class="nav nav-tabs" style="font-weight: bold;">
                                        <li class="active"><a href="#all" data-toggle="tab" onClick="GetDataFromDB('all');">All</a></li>
                                        <?php
                                        if (in_array($session_id, $empId) || in_array($session_id, $empId1)) {
                                        ?>
                                            <li><a href="#pending" data-toggle="tab" onClick="GetDataFromDB('pending');">PENDING</a></li>
                                        <?php
                                        }
                                        ?>
                                        <li><a href="#recheck" data-toggle="tab" onClick="GetDataFromDB('recheck');">RECHECK</a></li>
                                        <li><a href="#live" data-toggle="tab" name="live" onClick="GetDataFromDB('live');">LIVE</a></li>
                                        <li><a href="#closed" data-toggle="tab" onClick="GetDataFromDB('closed');">CLOSED</a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="panel-body">
                                <div class="tab-content">
                                    <div class="tab-pane fade in active" id="all">
                                        <!------------------- Initial Assignment Table ------------------->
                                        <div class="table-responsive" id="h">
                                            <table class="table table-striped table-bordered table-hover w-100" id="mytblid" style="overflow-x:auto">
                                                <thead style="background-color: antiquewhite; position: sticky; top: 0; z-index: 1;">
                                                    <tr>
                                                        <th>SL.NO.</th>
                                                        <th>ORGANISATION</th>
                                                        <th>LOAN TYPE</th>
                                                        <th>INST TYPE</th>
                                                        <th>INST NAME</th>
                                                        <th>SANCTION ID</th>
                                                        <th>LOAN AC NO</th>
                                                        <th>LOAN SUB TYPE</th>
                                                        <th>PRIMARY LIMIT</th>
                                                        <th>UTILIZED LIMIT</th>
                                                        <th>AVAILABLE LIMIT</th>
                                                        <th>RATE OF INT</th>
                                                        <th>CREATED BY</th>
                                                        <th>STATUS</th>
                                                        <th>STATUS DETAILS</th>
                                                        <th>DETAILS</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Database connection and session variable
                                                    $today_date = date("Y-m-d");

                                                    $result = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `status`='1' ORDER BY `id` DESC");

                                                    $i = 0;

                                                    while ($fetch = mysqli_fetch_object($result)) {
                                                        $i++;

                                                        // Get organisation details
                                                        $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                                        $fthorg = mysqli_fetch_object($getorg);

                                                        // Get sanction and primary limit
                                                        $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `sanc_id`='$fetch->sanction_name' AND id IN((SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id)) ");
                                                        $ftch_sanc = mysqli_fetch_object($getsanc);

                                                        $primary_limit = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$ftch_sanc->id' AND loan_type='" . $fetch->loansub_typ . "'");
                                                        $res_primary_limit = mysqli_fetch_object($primary_limit);

                                                        // Calculating utilized amount
                                                        $get_bank_id = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `accntnum` = '" . $fetch->bnkaccno . "' AND acc_type = '2'");
                                                        $ftch_bank_id = mysqli_fetch_object($get_bank_id);

                                                        $utilized_limit = "<b style='color:red;'>yet the account need to be added</b>";
                                                        if ($get_bank_id->num_rows > 0) {
                                                            $running_bal = mysqli_query($con, "SELECT P_Entry.*, Bnk_imprt.*, Stmt_prvw.* FROM `fin_payment_entry` AS P_Entry LEFT JOIN `fin_banking_imports` AS Bnk_imprt ON P_Entry.`bnkimprt_id`=Bnk_imprt.`id` LEFT JOIN `fin_statement_preview` AS Stmt_prvw ON P_Entry.`statement_id`=Stmt_prvw.`id` WHERE  P_Entry.`pay_approval_stat`='2' AND Stmt_prvw.`status`='1' AND Stmt_prvw.`bnkacc_id`='" . $ftch_bank_id->id . "' ORDER BY Bnk_imprt.`transac_dt` ASC");

                                                            $curr_amt = 0;
                                                            $open_bal = $ftch_bank_id->accamount;

                                                            while ($res_running_bal = mysqli_fetch_object($running_bal)) {
                                                                if ($res_running_bal->transac_type == "Credit") {
                                                                    $curr_amt = $open_bal + $res_running_bal->transac_amt;
                                                                    $open_bal = $curr_amt;
                                                                } else {
                                                                    $curr_amt -= $res_running_bal->transac_amt;
                                                                    $open_bal = $curr_amt;
                                                                }
                                                            }

                                                            $utilized_limit = number_format(abs($curr_amt), 2);
                                                        }

                                                        // Available amount calculation
                                                        $available = 0;

                                                        if ($get_bank_id->num_rows > 0) {
                                                            if ($curr_amt <= 0) {
                                                                $available = ($res_primary_limit->loan_limit) + $curr_amt;
                                                            }
                                                            else if ($curr_amt > 0) {
                                                                $available = ($res_primary_limit->loan_limit) - $curr_amt;;
                                                            }
                                                        }
                                                        if ($available < 0) {
                                                            $available = 0;
                                                        }

                                                        // Fetch creator info
                                                        $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                                                        $ftch_crtby = mysqli_fetch_object($getcretby);

                                                        // Determine status
                                                        $status = '';
                                                        $color = '';
                                                        $pendingwith = '';
                                                        if ($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0) {
                                                            $status = "Waiting For Approval";
                                                            $pendingwith = "Pending With Samarendra Sangram Singh";
                                                            $color = "color:#FF8C00";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Approve)";
                                                            $pendingwith = "Pending With Prabodha Kumar Dash";
                                                            $color = "color:#DAA520";
                                                        } elseif ($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Recheck)";
                                                            $pendingwith = "Recheck By Samarendra Sangram Singh";
                                                            $color = "color:#2D7A68";
                                                        } elseif ($fetch->firstg_apv == 3 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Cancel)";
                                                            $pendingwith = "Cancel By Samarendra Sangram Singh";
                                                            $color = "color:red";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2) {
                                                            $status = "Second Stage(Recheck)";
                                                            $pendingwith = "Recheck By Prabodha Kumar Dash";
                                                            $color = "color:#2D7A68";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 3) {
                                                            $status = "Second Stage(Cancel)";
                                                            $pendingwith = "Cancel By Prabodha Kumar Dash";
                                                            $color = "color:red";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 1) {
                                                            $status = "Live";
                                                            $pendingwith = "Approved By Prabodha Kumar Dash";
                                                            $color = "color:blue";
                                                        }
                                                        if ( ($ftch_sanc->do_exp < $today_date) || $ftch_sanc->finaldd_status=='0' )  
                                                        {
                                                          $disable_ev="text-decoration: none;pointer-events: none;cursor: not-allowed;opacity: 0.4;";
                                                          $check_expired="( Expired Limit Sanction )";
                                                        }
                                                        else
                                                        {
                                                          $disable_ev="";
                                                          $check_expired="";
                                                        }
                                                        if( $fetch->created_by == $session_id )
                                                        {
                                                          $edit_html = ( ($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0) || ($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0) || ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2) ) ? '<a href="addwrkcaptl_loan.php?id='.$fetch->id.'&sanc_id='.$fetch->sanctnid.'" style="text-decoration:none;'.$disable_ev.'" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
                                                        }
                                                        else
                                                        {
                                                          $edit_html='';
                                                        }
                                                    

                                                        echo '<tr>';
                                                        echo '<td>' . $i . '</td>';
                                                        echo '<td>' . $fthorg->organisation . '</td>';
                                                        echo '<td>' . $fetch->loantype . '</td>';
                                                        echo '<td>' . $fetch->intitnfrom_typ . '</td>';
                                                        echo '<td>' . $fetch->bnkname . '</td>';
                                                        echo '<td>' . $ftch_sanc->sanc_id . '</td>';
                                                        echo '<td>' . $fetch->bnkaccno . '</td>';
                                                        echo '<td>' . $fetch->loansub_typ . '</td>';
                                                        echo '<td>' . $res_primary_limit->loan_limit . '</td>';
                                                        echo '<td>' . $utilized_limit . '</td>';
                                                        echo '<td>' . number_format($available, 2) . '</td>';
                                                        echo '<td>' . $fetch->rtofintrst . '</td>';
                                                        echo '<td>' . $ftch_crtby->fullname . '</td>';
                                                        echo '<td><span style="' . $color . '"><b>' . $status . '</b></span></td>';
                                                        echo '<td><span style="' . $color . '"><b>' . $pendingwith . '</b></span></td>';
                                                        echo '<td><a href="view_wrkcaptl_loan.php?id=' . $fetch->id . '" class="btn btn-primary btn-xs" style="text-decoration:none;'.$disable_ev.'"><b>View</b></a>
                                                        <br> <b style="color:maroon;">'.$check_expired.'</b>'.$edit_html.'</td>';
                                                        echo '</tr>';
                                                    } ?>

                                                </tbody>
                                            </table>
                                        </div>
                                        <!------------------- Initial Assignment End ------------------->
                                    </div>
                                    <!-- Pending Tab -->
                                    <div class="tab-pane fade" id="pending">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover w-100" id="mytblid_pending" style="overflow-x:auto">
                                                <thead style="background-color: antiquewhite;">
                                                    <tr>
                                                        <th>SL.NO.</th>
                                                        <th>ORGANISATION</th>
                                                        <th>LOAN TYPE</th>
                                                        <th>INST TYPE</th>
                                                        <th>INST NAME</th>
                                                        <th>SANCTION ID</th>
                                                        <th>LOAN AC NO</th>
                                                        <th>LOAN SUB TYPE</th>
                                                        <th>PRIMARY LIMIT</th>
                                                        <th>UTILIZED LIMIT</th>
                                                        <th>AVAILABLE LIMIT</th>
                                                        <th>RATE OF INT</th>
                                                        <th>CREATED BY</th>
                                                        <th>STATUS</th>
                                                        <th>STATUS DETAILS</th>
                                                        <th>DETAILS</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Database connection and session variable
                                                    $today_date = date("Y-m-d");

                                                    $result = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='0' AND `scndstg_apv`='0' AND `status`='1' ORDER BY `id` DESC");

                                                    $i = 0;

                                                    while ($fetch = mysqli_fetch_object($result)) {
                                                        $i++;

                                                        // Get organisation details
                                                        $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                                        $fthorg = mysqli_fetch_object($getorg);

                                                        // Get sanction and primary limit
                                                        $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `sanc_id`='$fetch->sanction_name' AND id IN((SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id)) ");
                                                        $ftch_sanc = mysqli_fetch_object($getsanc);

                                                        $primary_limit = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$ftch_sanc->id' AND loan_type='" . $fetch->loansub_typ . "'");
                                                        $res_primary_limit = mysqli_fetch_object($primary_limit);

                                                        // Calculating utilized amount
                                                        $get_bank_id = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `accntnum` = '" . $fetch->bnkaccno . "'");
                                                        $ftch_bank_id = mysqli_fetch_object($get_bank_id);

                                                        $utilized_limit = "<b style='color:red;'>yet the account need to be added</b>";
                                                        if ($get_bank_id->num_rows > 0) {
                                                            $running_bal = mysqli_query($con, "SELECT P_Entry.*, Bnk_imprt.*, Stmt_prvw.* FROM `fin_payment_entry` AS P_Entry LEFT JOIN `fin_banking_imports` AS Bnk_imprt ON P_Entry.`bnkimprt_id`=Bnk_imprt.`id` LEFT JOIN `fin_statement_preview` AS Stmt_prvw ON P_Entry.`statement_id`=Stmt_prvw.`id` WHERE  P_Entry.`pay_approval_stat`='2' AND Stmt_prvw.`status`='1' AND Stmt_prvw.`bnkacc_id`='" . $ftch_bank_id->id . "' ORDER BY Bnk_imprt.`transac_dt` ASC");

                                                            $curr_amt = 0;
                                                            $open_bal = $ftch_bank_id->accamount;

                                                            while ($res_running_bal = mysqli_fetch_object($running_bal)) {
                                                                if ($res_running_bal->transac_type == "Credit") {
                                                                    $curr_amt = $open_bal + $res_running_bal->transac_amt;
                                                                    $open_bal = $curr_amt;
                                                                } else {
                                                                    $curr_amt = $open_bal - $res_running_bal->transac_amt;
                                                                    $open_bal = $curr_amt;
                                                                }
                                                            }

                                                            $utilized_limit = number_format(abs($curr_amt), 2);
                                                        }

                                                        // Available amount calculation
                                                        $available = 0;

                                                        if ($get_bank_id->num_rows > 0) {
                                                            if ($curr_amt <= 0) {
                                                                $available = ($res_primary_limit->loan_limit) + $curr_amt;
                                                            }
                                                            if ($curr_amt > 0) {
                                                                $available = 0;
                                                            }
                                                        }
                                                        if ($available < 0) {
                                                            $available = 0;
                                                        }

                                                        // Fetch creator info
                                                        $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                                                        $ftch_crtby = mysqli_fetch_object($getcretby);

                                                        // Determine status
                                                        $status = '';
                                                        $color = '';
                                                        $pendingwith = '';
                                                        if ($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0) {
                                                            $status = "Waiting For Approval";
                                                            $pendingwith = "Pending With Samarendra Sangram Singh";
                                                            $color = "color:#FF8C00";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Approve)";
                                                            $pendingwith = "Pending With Prabodha Kumar Dash";
                                                            $color = "color:#DAA520";
                                                        } elseif ($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Recheck)";
                                                            $pendingwith = "Recheck By Samarendra Sangram Singh";
                                                            $color = "color:#2D7A68";
                                                        } elseif ($fetch->firstg_apv == 3 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Cancel)";
                                                            $pendingwith = "Cancel By Samarendra Sangram Singh";
                                                            $color = "color:red";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2) {
                                                            $status = "Second Stage(Recheck)";
                                                            $pendingwith = "Recheck By Prabodha Kumar Dash";
                                                            $color = "color:#2D7A68";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 3) {
                                                            $status = "Second Stage(Cancel)";
                                                            $pendingwith = "Cancel By Prabodha Kumar Dash";
                                                            $color = "color:red";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 1) {
                                                            $status = "Live";
                                                            $pendingwith = "Approved By Prabodha Kumar Dash";
                                                            $color = "color:blue";
                                                        }
                                                        if ( ($ftch_sanc->do_exp < $today_date) || $ftch_sanc->finaldd_status=='0' ) 
                                                        {
                                                          $disable_ev="text-decoration: none;pointer-events: none;cursor: not-allowed;opacity: 0.4;";
                                                          $check_expired="( Expired Limit Sanction )";
                                                        }
                                                        else
                                                        {
                                                          $disable_ev="";
                                                          $check_expired="";
                                                        }
                                                        if( $fetch->created_by == $session_id )
                                                        {
                                                          $edit_html = ( ($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0) || ($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0) || ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2) ) ? '<a href="addwrkcaptl_loan.php?id='.$fetch->id.'&sanc_id='.$fetch->sanctnid.'" style="text-decoration:none;'.$disable_ev.'" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
                                                        }
                                                        else
                                                        {
                                                          $edit_html='';
                                                        }
                                                    

                                                        echo '<tr>';
                                                        echo '<td>' . $i . '</td>';
                                                        echo '<td>' . $fthorg->organisation . '</td>';
                                                        echo '<td>' . $fetch->loantype . '</td>';
                                                        echo '<td>' . $fetch->intitnfrom_typ . '</td>';
                                                        echo '<td>' . $fetch->bnkname . '</td>';
                                                        echo '<td>' . $ftch_sanc->sanc_id . '</td>';
                                                        echo '<td>' . $fetch->bnkaccno . '</td>';
                                                        echo '<td>' . $fetch->loansub_typ . '</td>';
                                                        echo '<td>' . $res_primary_limit->loan_limit . '</td>';
                                                        echo '<td>' . $utilized_limit . '</td>';
                                                        echo '<td>' . number_format($available, 2) . '</td>';
                                                        echo '<td>' . $fetch->rtofintrst . '</td>';
                                                        echo '<td>' . $ftch_crtby->fullname . '</td>';
                                                        echo '<td><span style="' . $color . '"><b>' . $status . '</b></span></td>';
                                                        echo '<td><span style="' . $color . '"><b>' . $pendingwith . '</b></span></td>';
                                                        echo '<td><a href="view_wrkcaptl_loan.php?id=' . $fetch->id . '" class="btn btn-primary btn-xs" style="text-decoration:none;'.$disable_ev.'"><b>View</b></a>
                                                        <br> <b style="color:maroon;">'.$check_expired.'</b>'.$edit_html.'</td>';
                                                        echo '</tr>';
                                                    } ?>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    <!-- Recheck Tab -->
                                    <div class="tab-pane fade" id="recheck">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover w-100" id="mytblid_recheck" style="overflow-x:auto">
                                                <thead style="background-color: antiquewhite;">
                                                    <tr>
                                                        <th>SL.NO.</th>
                                                        <th>ORGANISATION</th>
                                                        <th>LOAN TYPE</th>
                                                        <th>INST TYPE</th>
                                                        <th>INST NAME</th>
                                                        <th>SANCTION ID</th>
                                                        <th>LOAN AC NO</th>
                                                        <th>LOAN SUB TYPE</th>
                                                        <th>PRIMARY LIMIT</th>
                                                        <th>UTILIZED LIMIT</th>
                                                        <th>AVAILABLE LIMIT</th>
                                                        <th>RATE OF INT</th>
                                                        <th>CREATED BY</th>
                                                        <th>STATUS</th>
                                                        <th>STATUS DETAILS</th>
                                                        <th>DETAILS</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Database connection and session variable
                                                    $today_date = date("Y-m-d");

                                                    $result = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `created_by`='$session_id' AND ((`firstg_apv`='2' AND `scndstg_apv`='0') OR (`firstg_apv`='1' AND `scndstg_apv`='2')) AND `status`='1' ORDER BY `id` DESC");

                                                    $i = 0;

                                                    while ($fetch = mysqli_fetch_object($result)) {
                                                        $i++;

                                                        // Get organisation details
                                                        $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                                        $fthorg = mysqli_fetch_object($getorg);

                                                        // Get sanction and primary limit
                                                        $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `sanc_id`='$fetch->sanction_name' AND id IN((SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id)) ");
                                                        $ftch_sanc = mysqli_fetch_object($getsanc);

                                                        $primary_limit = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$ftch_sanc->id' AND loan_type='" . $fetch->loansub_typ . "'");
                                                        $res_primary_limit = mysqli_fetch_object($primary_limit);

                                                        // Calculating utilized amount
                                                        $get_bank_id = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `accntnum` = '" . $fetch->bnkaccno . "'");
                                                        $ftch_bank_id = mysqli_fetch_object($get_bank_id);

                                                        $utilized_limit = "<b style='color:red;'>yet the account need to be added</b>";
                                                        if ($get_bank_id->num_rows > 0) {
                                                            $running_bal = mysqli_query($con, "SELECT P_Entry.*, Bnk_imprt.*, Stmt_prvw.* FROM `fin_payment_entry` AS P_Entry LEFT JOIN `fin_banking_imports` AS Bnk_imprt ON P_Entry.`bnkimprt_id`=Bnk_imprt.`id` LEFT JOIN `fin_statement_preview` AS Stmt_prvw ON P_Entry.`statement_id`=Stmt_prvw.`id` WHERE  P_Entry.`pay_approval_stat`='2' AND Stmt_prvw.`status`='1' AND Stmt_prvw.`bnkacc_id`='" . $ftch_bank_id->id . "' ORDER BY Bnk_imprt.`transac_dt` ASC");

                                                            $curr_amt = 0;
                                                            $open_bal = $ftch_bank_id->accamount;

                                                            while ($res_running_bal = mysqli_fetch_object($running_bal)) {
                                                                if ($res_running_bal->transac_type == "Credit") {
                                                                    $curr_amt = $open_bal + $res_running_bal->transac_amt;
                                                                    $open_bal = $curr_amt;
                                                                } else {
                                                                    $curr_amt = $open_bal - $res_running_bal->transac_amt;
                                                                    $open_bal = $curr_amt;
                                                                }
                                                            }

                                                            $utilized_limit = number_format(abs($curr_amt), 2);
                                                        }

                                                        // Available amount calculation
                                                        $available = 0;

                                                        if ($get_bank_id->num_rows > 0) {
                                                            if ($curr_amt <= 0) {
                                                                $available = ($res_primary_limit->loan_limit) + $curr_amt;
                                                            }
                                                            if ($curr_amt > 0) {
                                                                $available = 0;
                                                            }
                                                        }
                                                        if ($available < 0) {
                                                            $available = 0;
                                                        }

                                                        // Fetch creator info
                                                        $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                                                        $ftch_crtby = mysqli_fetch_object($getcretby);

                                                        // Determine status
                                                        $status = '';
                                                        $color = '';
                                                        $pendingwith = '';
                                                        if ($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0) {
                                                            $status = "Waiting For Approval";
                                                            $pendingwith = "Pending With Samarendra Sangram Singh";
                                                            $color = "color:#FF8C00";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Approve)";
                                                            $pendingwith = "Pending With Prabodha Kumar Dash";
                                                            $color = "color:#DAA520";
                                                        } elseif ($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Recheck)";
                                                            $pendingwith = "Recheck By Samarendra Sangram Singh";
                                                            $color = "color:#2D7A68";
                                                        } elseif ($fetch->firstg_apv == 3 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Cancel)";
                                                            $pendingwith = "Cancel By Samarendra Sangram Singh";
                                                            $color = "color:red";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2) {
                                                            $status = "Second Stage(Recheck)";
                                                            $pendingwith = "Recheck By Prabodha Kumar Dash";
                                                            $color = "color:#2D7A68";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 3) {
                                                            $status = "Second Stage(Cancel)";
                                                            $pendingwith = "Cancel By Prabodha Kumar Dash";
                                                            $color = "color:red";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 1) {
                                                            $status = "Live";
                                                            $pendingwith = "Approved By Prabodha Kumar Dash";
                                                            $color = "color:blue";
                                                        }
                                                        if ( ($ftch_sanc->do_exp < $today_date) || $ftch_sanc->finaldd_status=='0' ) 
                                                        {
                                                          $disable_ev="text-decoration: none;pointer-events: none;cursor: not-allowed;opacity: 0.4;";
                                                          $check_expired="( Expired Limit Sanction )";
                                                        }
                                                        else
                                                        {
                                                          $disable_ev="";
                                                          $check_expired="";
                                                        }
                                                        if( $fetch->created_by == $session_id )
                                                        {
                                                          $edit_html = ( ($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0) || ($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0) || ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2) ) ? '<a href="addwrkcaptl_loan.php?id='.$fetch->id.'&sanc_id='.$fetch->sanctnid.'" style="text-decoration:none;'.$disable_ev.'" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
                                                        }
                                                        else
                                                        {
                                                          $edit_html='';
                                                        }
                                                    

                                                        echo '<tr>';
                                                        echo '<td>' . $i . '</td>';
                                                        echo '<td>' . $fthorg->organisation . '</td>';
                                                        echo '<td>' . $fetch->loantype . '</td>';
                                                        echo '<td>' . $fetch->intitnfrom_typ . '</td>';
                                                        echo '<td>' . $fetch->bnkname . '</td>';
                                                        echo '<td>' . $ftch_sanc->sanc_id . '</td>';
                                                        echo '<td>' . $fetch->bnkaccno . '</td>';
                                                        echo '<td>' . $fetch->loansub_typ . '</td>';
                                                        echo '<td>' . $res_primary_limit->loan_limit . '</td>';
                                                        echo '<td>' . $utilized_limit . '</td>';
                                                        echo '<td>' . number_format($available, 2) . '</td>';
                                                        echo '<td>' . $fetch->rtofintrst . '</td>';
                                                        echo '<td>' . $ftch_crtby->fullname . '</td>';
                                                        echo '<td><span style="' . $color . '"><b>' . $status . '</b></span></td>';
                                                        echo '<td><span style="' . $color . '"><b>' . $pendingwith . '</b></span></td>';
                                                        echo '<td><a href="view_wrkcaptl_loan.php?id=' . $fetch->id . '" class="btn btn-primary btn-xs" style="text-decoration:none;'.$disable_ev.'"><b>View</b></a>
                                                        <br> <b style="color:maroon;">'.$check_expired.'</b>'.$edit_html.'</td>';
                                                        echo '</tr>';
                                                    } ?>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Live Tab -->
                                    <div class="tab-pane fade" id="live">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover w-100" id="mytblid_live" style="overflow-x:auto">
                                                <thead style="background-color: antiquewhite;">
                                                    <tr>
                                                        <th>SL.NO.</th>
                                                        <th>ORGANISATION</th>
                                                        <th>LOAN TYPE</th>
                                                        <th>INST TYPE</th>
                                                        <th>INST NAME</th>
                                                        <th>SANCTION ID</th>
                                                        <th>LOAN AC NO</th>
                                                        <th>LOAN SUB TYPE</th>
                                                        <th>PRIMARY LIMIT</th>
                                                        <th>UTILIZED LIMIT</th>
                                                        <th>AVAILABLE LIMIT</th>
                                                        <th>RATE OF INT</th>
                                                        <th>CREATED BY</th>
                                                        <th>STATUS</th>
                                                        <th>STATUS DETAILS</th>
                                                        <th>DETAILS</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Database connection and session variable
                                                    $today_date = date("Y-m-d");

                                                    $result = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE `firstg_apv`='1' AND `scndstg_apv`='1' AND `status`='1' ORDER BY `id` DESC");

                                                    $i = 0;

                                                    while ($fetch = mysqli_fetch_object($result)) {
                                                        $i++;

                                                        // Get organisation details
                                                        $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                                        $fthorg = mysqli_fetch_object($getorg);

                                                        // Get sanction and primary limit
                                                        $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `sanc_id`='$fetch->sanction_name' AND id IN((SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id)) ");
                                                        $ftch_sanc = mysqli_fetch_object($getsanc);

                                                        $primary_limit = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$ftch_sanc->id' AND loan_type='" . $fetch->loansub_typ . "'");
                                                        $res_primary_limit = mysqli_fetch_object($primary_limit);

                                                        // Calculating utilized amount
                                                        $get_bank_id = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `accntnum` = '" . $fetch->bnkaccno . "'");
                                                        $ftch_bank_id = mysqli_fetch_object($get_bank_id);

                                                        $utilized_limit = "<b style='color:red;'>yet the account need to be added</b>";
                                                        if ($get_bank_id->num_rows > 0) {
                                                            $running_bal = mysqli_query($con, "SELECT P_Entry.*, Bnk_imprt.*, Stmt_prvw.* FROM `fin_payment_entry` AS P_Entry LEFT JOIN `fin_banking_imports` AS Bnk_imprt ON P_Entry.`bnkimprt_id`=Bnk_imprt.`id` LEFT JOIN `fin_statement_preview` AS Stmt_prvw ON P_Entry.`statement_id`=Stmt_prvw.`id` WHERE  P_Entry.`pay_approval_stat`='2' AND Stmt_prvw.`status`='1' AND Stmt_prvw.`bnkacc_id`='" . $ftch_bank_id->id . "' ORDER BY Bnk_imprt.`transac_dt` ASC");

                                                            $curr_amt = 0;
                                                            $open_bal = $ftch_bank_id->accamount;

                                                            while ($res_running_bal = mysqli_fetch_object($running_bal)) {
                                                                if ($res_running_bal->transac_type == "Credit") {
                                                                    $curr_amt = $open_bal + $res_running_bal->transac_amt;
                                                                    $open_bal = $curr_amt;
                                                                } else {
                                                                    $curr_amt = $open_bal - $res_running_bal->transac_amt;
                                                                    $open_bal = $curr_amt;
                                                                }
                                                            }

                                                            $utilized_limit = number_format(abs($curr_amt), 2);
                                                        }

                                                        // Available amount calculation
                                                        $available = 0;

                                                        if ($get_bank_id->num_rows > 0) {
                                                            if ($curr_amt <= 0) {
                                                                $available = ($res_primary_limit->loan_limit) + $curr_amt;
                                                            }
                                                            if ($curr_amt > 0) {
                                                                $available = 0;
                                                            }
                                                        }
                                                        if ($available < 0) {
                                                            $available = 0;
                                                        }

                                                        // Fetch creator info
                                                        $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                                                        $ftch_crtby = mysqli_fetch_object($getcretby);

                                                        // Determine status
                                                        $status = '';
                                                        $color = '';
                                                        $pendingwith = '';
                                                        if ($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0) {
                                                            $status = "Waiting For Approval";
                                                            $pendingwith = "Pending With Samarendra Sangram Singh";
                                                            $color = "color:#FF8C00";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Approve)";
                                                            $pendingwith = "Pending With Prabodha Kumar Dash";
                                                            $color = "color:#DAA520";
                                                        } elseif ($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Recheck)";
                                                            $pendingwith = "Recheck By Samarendra Sangram Singh";
                                                            $color = "color:#2D7A68";
                                                        } elseif ($fetch->firstg_apv == 3 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Cancel)";
                                                            $pendingwith = "Cancel By Samarendra Sangram Singh";
                                                            $color = "color:red";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2) {
                                                            $status = "Second Stage(Recheck)";
                                                            $pendingwith = "Recheck By Prabodha Kumar Dash";
                                                            $color = "color:#2D7A68";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 3) {
                                                            $status = "Second Stage(Cancel)";
                                                            $pendingwith = "Cancel By Prabodha Kumar Dash";
                                                            $color = "color:red";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 1) {
                                                            $status = "Live";
                                                            $pendingwith = "Approved By Prabodha Kumar Dash";
                                                            $color = "color:blue";
                                                        }
                                                        if ( ($ftch_sanc->do_exp < $today_date) || $ftch_sanc->finaldd_status=='0' ) 
                                                        {
                                                          $disable_ev="text-decoration: none;pointer-events: none;cursor: not-allowed;opacity: 0.4;";
                                                          $check_expired="( Expired Limit Sanction )";
                                                        }
                                                        else
                                                        {
                                                          $disable_ev="";
                                                          $check_expired="";
                                                        }
                                                        if( $fetch->created_by == $session_id )
                                                        {
                                                          $edit_html = ( ($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0) || ($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0) || ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2) ) ? '<a href="addwrkcaptl_loan.php?id='.$fetch->id.'&sanc_id='.$fetch->sanctnid.'" style="text-decoration:none;'.$disable_ev.'" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
                                                        }
                                                        else
                                                        {
                                                          $edit_html='';
                                                        }
                                                    

                                                        echo '<tr>';
                                                        echo '<td>' . $i . '</td>';
                                                        echo '<td>' . $fthorg->organisation . '</td>';
                                                        echo '<td>' . $fetch->loantype . '</td>';
                                                        echo '<td>' . $fetch->intitnfrom_typ . '</td>';
                                                        echo '<td>' . $fetch->bnkname . '</td>';
                                                        echo '<td>' . $ftch_sanc->sanc_id . '</td>';
                                                        echo '<td>' . $fetch->bnkaccno . '</td>';
                                                        echo '<td>' . $fetch->loansub_typ . '</td>';
                                                        echo '<td>' . $res_primary_limit->loan_limit . '</td>';
                                                        echo '<td>' . $utilized_limit . '</td>';
                                                        echo '<td>' . number_format($available, 2) . '</td>';
                                                        echo '<td>' . $fetch->rtofintrst . '</td>';
                                                        echo '<td>' . $ftch_crtby->fullname . '</td>';
                                                        echo '<td><span style="' . $color . '"><b>' . $status . '</b></span></td>';
                                                        echo '<td><span style="' . $color . '"><b>' . $pendingwith . '</b></span></td>';
                                                        echo '<td><a href="view_wrkcaptl_loan.php?id=' . $fetch->id . '" class="btn btn-primary btn-xs" style="text-decoration:none;'.$disable_ev.'"><b>View</b></a>
                                                        <br> <b style="color:maroon;">'.$check_expired.'</b>'.$edit_html.'</td>';
                                                        echo '</tr>';
                                                    } ?>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <!-- Closed Tab -->
                                    <div class="tab-pane fade" id="closed">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered table-hover w-100" id="mytblid_closed" style="overflow-x:auto">
                                                <thead style="background-color: antiquewhite;">
                                                    <tr>
                                                        <th>SL.NO.</th>
                                                        <th>ORGANISATION</th>
                                                        <th>LOAN TYPE</th>
                                                        <th>INST TYPE</th>
                                                        <th>INST NAME</th>
                                                        <th>SANCTION ID</th>
                                                        <th>LOAN AC NO</th>
                                                        <th>LOAN SUB TYPE</th>
                                                        <th>PRIMARY LIMIT</th>
                                                        <th>UTILIZED LIMIT</th>
                                                        <th>AVAILABLE LIMIT</th>
                                                        <th>RATE OF INT</th>
                                                        <th>CREATED BY</th>
                                                        <th>STATUS</th>
                                                        <th>STATUS DETAILS</th>
                                                        <th>DETAILS</th>
                                                    </tr>
                                                </thead>

                                                <tbody>
                                                    <?php
                                                    // Database connection and session variable
                                                    $today_date = date("Y-m-d");

                                                    $result = mysqli_query($con, "SELECT * FROM `fin_work_capital` WHERE (`firstg_apv`='3' AND `scndstg_apv`='0') OR (`firstg_apv`='1' AND `scndstg_apv`='3') AND `status`='1' ORDER BY `id` DESC");

                                                    $i = 0;

                                                    while ($fetch = mysqli_fetch_object($result)) {
                                                        $i++;

                                                        // Get organisation details
                                                        $getorg = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id' AND `status`='1'");
                                                        $fthorg = mysqli_fetch_object($getorg);

                                                        // Get sanction and primary limit
                                                        $getsanc = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `sanc_id`='$fetch->sanction_name' AND id IN((SELECT MAX(id) FROM fin_loan_sanction WHERE finaldd_status = '1' GROUP BY sanc_id)) ");
                                                        $ftch_sanc = mysqli_fetch_object($getsanc);

                                                        $primary_limit = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$ftch_sanc->id' AND loan_type='" . $fetch->loansub_typ . "'");
                                                        $res_primary_limit = mysqli_fetch_object($primary_limit);

                                                        // Calculating utilized amount
                                                        $get_bank_id = mysqli_query($con, "SELECT * FROM `fin_bankaccount` WHERE `accntnum` = '" . $fetch->bnkaccno . "'");
                                                        $ftch_bank_id = mysqli_fetch_object($get_bank_id);

                                                        $utilized_limit = "<b style='color:red;'>yet the account need to be added</b>";
                                                        if ($get_bank_id->num_rows > 0) {
                                                            $running_bal = mysqli_query($con, "SELECT P_Entry.*, Bnk_imprt.*, Stmt_prvw.* FROM `fin_payment_entry` AS P_Entry LEFT JOIN `fin_banking_imports` AS Bnk_imprt ON P_Entry.`bnkimprt_id`=Bnk_imprt.`id` LEFT JOIN `fin_statement_preview` AS Stmt_prvw ON P_Entry.`statement_id`=Stmt_prvw.`id` WHERE  P_Entry.`pay_approval_stat`='2' AND Stmt_prvw.`status`='1' AND Stmt_prvw.`bnkacc_id`='" . $ftch_bank_id->id . "' ORDER BY Bnk_imprt.`transac_dt` ASC");

                                                            $curr_amt = 0;
                                                            $open_bal = $ftch_bank_id->accamount;

                                                            while ($res_running_bal = mysqli_fetch_object($running_bal)) {
                                                                if ($res_running_bal->transac_type == "Credit") {
                                                                    $curr_amt = $open_bal + $res_running_bal->transac_amt;
                                                                    $open_bal = $curr_amt;
                                                                } else {
                                                                    $curr_amt = $open_bal - $res_running_bal->transac_amt;
                                                                    $open_bal = $curr_amt;
                                                                }
                                                            }

                                                            $utilized_limit = number_format(abs($curr_amt), 2);
                                                        }

                                                        // Available amount calculation
                                                        $available = 0;

                                                        if ($get_bank_id->num_rows > 0) {
                                                            if ($curr_amt <= 0) {
                                                                $available = ($res_primary_limit->loan_limit) + $curr_amt;
                                                            }
                                                            if ($curr_amt > 0) {
                                                                $available = 0;
                                                            }
                                                        }
                                                        if ($available < 0) {
                                                            $available = 0;
                                                        }

                                                        // Fetch creator info
                                                        $getcretby = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE `id` = '$fetch->created_by'");
                                                        $ftch_crtby = mysqli_fetch_object($getcretby);

                                                        // Determine status
                                                        $status = '';
                                                        $color = '';
                                                        $pendingwith = '';
                                                        if ($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0) {
                                                            $status = "Waiting For Approval";
                                                            $pendingwith = "Pending With Samarendra Sangram Singh";
                                                            $color = "color:#FF8C00";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Approve)";
                                                            $pendingwith = "Pending With Prabodha Kumar Dash";
                                                            $color = "color:#DAA520";
                                                        } elseif ($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Recheck)";
                                                            $pendingwith = "Recheck By Samarendra Sangram Singh";
                                                            $color = "color:#2D7A68";
                                                        } elseif ($fetch->firstg_apv == 3 && $fetch->scndstg_apv == 0) {
                                                            $status = "First Stage(Cancel)";
                                                            $pendingwith = "Cancel By Samarendra Sangram Singh";
                                                            $color = "color:red";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2) {
                                                            $status = "Second Stage(Recheck)";
                                                            $pendingwith = "Recheck By Prabodha Kumar Dash";
                                                            $color = "color:#2D7A68";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 3) {
                                                            $status = "Second Stage(Cancel)";
                                                            $pendingwith = "Cancel By Prabodha Kumar Dash";
                                                            $color = "color:red";
                                                        } elseif ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 1) {
                                                            $status = "Live";
                                                            $pendingwith = "Approved By Prabodha Kumar Dash";
                                                            $color = "color:blue";
                                                        }
                                                        if ( ($ftch_sanc->do_exp < $today_date) || $ftch_sanc->finaldd_status=='0' ) 
                                                        {
                                                          $disable_ev="text-decoration: none;pointer-events: none;cursor: not-allowed;opacity: 0.4;";
                                                          $check_expired="( Expired Limit Sanction )";
                                                        }
                                                        else
                                                        {
                                                          $disable_ev="";
                                                          $check_expired="";
                                                        }
                                                        if( $fetch->created_by == $session_id )
                                                        {
                                                          $edit_html = ( ($fetch->firstg_apv == 0 && $fetch->scndstg_apv == 0) || ($fetch->firstg_apv == 2 && $fetch->scndstg_apv == 0) || ($fetch->firstg_apv == 1 && $fetch->scndstg_apv == 2) ) ? '<a href="addwrkcaptl_loan.php?id='.$fetch->id.'&sanc_id='.$fetch->sanctnid.'" style="text-decoration:none;'.$disable_ev.'" class="btn btn-warning btn-xs"><b>Edit</b></a>' : '';
                                                        }
                                                        else
                                                        {
                                                          $edit_html='';
                                                        }
                                                    

                                                        echo '<tr>';
                                                        echo '<td>' . $i . '</td>';
                                                        echo '<td>' . $fthorg->organisation . '</td>';
                                                        echo '<td>' . $fetch->loantype . '</td>';
                                                        echo '<td>' . $fetch->intitnfrom_typ . '</td>';
                                                        echo '<td>' . $fetch->bnkname . '</td>';
                                                        echo '<td>' . $ftch_sanc->sanc_id . '</td>';
                                                        echo '<td>' . $fetch->bnkaccno . '</td>';
                                                        echo '<td>' . $fetch->loansub_typ . '</td>';
                                                        echo '<td>' . $res_primary_limit->loan_limit . '</td>';
                                                        echo '<td>' . $utilized_limit . '</td>';
                                                        echo '<td>' . number_format($available, 2) . '</td>';
                                                        echo '<td>' . $fetch->rtofintrst . '</td>';
                                                        echo '<td>' . $ftch_crtby->fullname . '</td>';
                                                        echo '<td><span style="' . $color . '"><b>' . $status . '</b></span></td>';
                                                        echo '<td><span style="' . $color . '"><b>' . $pendingwith . '</b></span></td>';
                                                        echo '<td><a href="view_wrkcaptl_loan.php?id=' . $fetch->id . '" class="btn btn-primary btn-xs" style="text-decoration:none;'.$disable_ev.'"><b>View</b></a>
                                                        <br> <b style="color:maroon;">'.$check_expired.'</b>'.$edit_html.'</td>';
                                                        echo '</tr>';
                                                    } ?>

                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /.panel-body -->
                </div>
                <!-- /.panel -->
            </div>
            <!-- //Body Ends Here -->
        </div>
    </div>
    <!-- /.row -->
</div>
<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>

<script>
    $(document).ready(function() {
        // Apply DataTable to the rendered table
        $('#mytblid').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "responsive": true,
            "autoWidth": false,
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ]
        });
    });
    $(document).ready(function() {
        // Apply DataTable to the rendered table
        $('#mytblid_pending').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "responsive": true,
            "autoWidth": false,
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ]
        });
    });
    $(document).ready(function() {
        // Apply DataTable to the rendered table
        $('#mytblid_recheck').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "responsive": true,
            "autoWidth": false,
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ]
        });
    });
    $(document).ready(function() {
        // Apply DataTable to the rendered table
        $('#mytblid_live').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "responsive": true,
            "autoWidth": false,
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ]
        });
    });
    $(document).ready(function() {
        // Apply DataTable to the rendered table
        $('#mytblid_closed').DataTable({
            "paging": true,
            "searching": true,
            "ordering": true,
            "responsive": true,
            "autoWidth": false,
            "lengthMenu": [
                [10, 25, 50, -1],
                [10, 25, 50, "All"]
            ]
        });
    });
</script>