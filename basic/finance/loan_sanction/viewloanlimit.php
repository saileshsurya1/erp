<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
require_once '../../new_header.php' ?>
<title>View Loan Limit Sanction : Suryam Group</title>
<?php
$history = "-1";
?>


<!-- /#page-wrapper -->
<div id="page-wrapper">

    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success fw-bolder p-3 text-center">View Loan Limit Sanction
                <span class="float-right list_icon mt-1">
                    <a href="javascript:history.go(-1)"><i class="fa-lg fa-duotone fa-square-left"></i></a>
                </span>
            </h4>
        </div>
    </div>
    <!-- /.row -->
    <div class="row">
        <!-- Body Starts Here -->
        <br>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h5 class="fw-bolder border-bottom">Basic:</h5>
                <form name="adloan" id="addloan" method="post" class="forms-sample"
                    enctype="multipart/form-data">
                    <?php
                    $viewid = $_GET['id'];
                    $getval = mysqli_query($con, "SELECT * FROM `fin_loan_sanction` WHERE `id`='$viewid'");
                    $fetch = mysqli_fetch_object($getval);
                    ?>
                    <div class="form-row mt-1">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="orgn">Organisation: </label>
                                <?php $slctor = mysqli_query($con, "SELECT `organisation` FROM `prj_organisation` WHERE `id`='$fetch->org_id'");
                                $fetorg = mysqli_fetch_object($slctor);
                                echo $fetorg->organisation;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="sanc_ID">Loan Sanction ID: </label>
                                <?php 
                                echo $fetch->sanc_id;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Financial Inst Type:</label>
                                <?php echo $fetch->fin_inst_type; ?>
                            </div>
                        </div>
                        <?php $type = $fetch->fin_inst_type;
                        if ($type == 'Bank') {
                            $gtorg = mysqli_query($con, "SELECT bankname FROM `fin_bankname` WHERE `id`='$fetch->bank_nbfc_id'");
                            $fchorg = mysqli_fetch_object($gtorg);
                            echo "                        
                                    <div class='col-lg-3 col-md-6 col-sm-6 col-xs-12'>
                                        <div class='form-group'>
                                            <label for='famt'>Bank Name:</label>
                                             $fchorg->bankname
                                        </div>
                                    </div>
                                    <div class='col-lg-3 col-md-6 col-sm-6 col-xs-12'>
                                        <div class='form-group'>
                                            <label for='fno'>Branch:</label>
                                            $fetch->branch_name
                                        </div>
                                    </div>";
                        } else {
                            $gtorg = mysqli_query($con, "SELECT nbfcname FROM `fin_nbfc` WHERE `id`='$fetch->bank_nbfc_id'");
                            $fchorg = mysqli_fetch_object($gtorg);
                            echo "                        
                                    <div class='col-lg-3 col-md-6 col-sm-6 col-xs-12'>
                                        <div class='form-group'>
                                            <label for='famt'>NBFC/Other Name:</label>
                                             $fchorg->nbfcname
                                        </div>
                                    </div>
                                    <div class='col-lg-3 col-md-6 col-sm-6 col-xs-12'>
                                        <div class='form-group'>
                                            <label for='fno'>Branch:</label>
                                            $fetch->branch_name
                                        </div>
                                    </div>";
                        }
                        ?>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Sanction Amount:</label>
                                <?php echo $fetch->sanc_amt; ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="fno">Dt. Of Sanc:</label>
                                <?php                                 
                                $dt = $fetch->do_sanc;
                                $datefomat = getdateformat($con); //D-M-Y
                                $dts = date($datefomat, strtotime($dt)); 
                                echo $dts;
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Dt. Of Exp:</label>
                                <?php                                     
                                $e_dt = $fetch->do_exp;
                                $datefomats = getdateformat($con); //D-M-Y
                                $dtts = date($datefomats, strtotime($e_dt)); 
                                echo $dtts;   
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Letter No:</label>
                                <?php echo $fetch->letter_no; ?>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="atch">Attachment:</label>
                                <strong>
                                    <?php
                                    $supported_image = array('gif', 'jpg', 'jpeg', 'png', 'jfif');
                                    $supported_pdf = array('pdf');
                                    $src_file_name = $fetch->attachment;
                                    $supported_docs = array('doc', 'docx', 'xls', 'xlsx', 'csv', 'txt');
                                    $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
                                    if (in_array($ext, $supported_image)) {
                                        echo '<div class="form-group mb-0" id="imgDiv">
                                                <img src="../images/loanlimitupld/' . $fetch->attachment . '" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                            </div>';
                                    } elseif (in_array($ext, $supported_pdf)) {
                                        echo '<div class="form-group mb-0" id="imgDiv">
                                                <a href="../images/loanlimitupld/' . $fetch->attachment . '" target="_blank">
                                                    <p>View PDF:- '.$src_file_name.'</p>
                                                </a>
                                            </div>';
                                    }elseif (in_array($ext, $supported_docs)) {
                                        echo '<div class="form-group mb-0" id="imgDiv">
                                                <a href="dwnloadls_file.php?download_file=' . $fetch->attachment . '">
                                                    <p>View Docs: ' . $src_file_name . '</p>
                                                </a>
                                              </div>';
                                    } else {
                                        echo '<div class="form-group mb-0">
                                                <P>File Not Found</p>
                                            </div>';
                                    }
                                    ?>
                                </strong>

                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Created BY:</label>
                                <?php 
                                 $splyqr = mysqli_query($con, "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$fetch->created_by'");
                                 $fthst = mysqli_fetch_object($splyqr);
                                 echo $emp_nm = $fthst->fullname; 
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="famt">Created On:</label>
                                <?php 
                                    $cron_time_sql = mysqli_query($con, "SELECT created_on FROM `fin_loan_sanction_history_details` WHERE `loan_sanc_id` = $viewid  AND `check_status` = 0 AND `stage_num` = 0 ORDER BY id ASC LIMIT 1");
                                    $fetch_time = mysqli_fetch_object($cron_time_sql);
                                    if ($fetch_time) {
                                        $creon_dt =  $fetch_time->created_on;
                                        $con_datefomat = getdateformat($con); //D-M-Y
                                        $creat_dt = date($con_datefomat, strtotime($creon_dt));
                                        $your_array = explode(" ", $creon_dt);
                                        echo $creat_dt.' ' . $your_array[1];
                                    } else {
                                        echo "No record found.";
                                    }
                                ?>

                            </div>
                        </div>

                        <div class="col-lg-12 col-md-12 col-sm-12">
                        <h5 class="fw-bolder text-danger border-bottom">Loan Type:</h5>

                        <?php
                        $fetchdlodlc = mysqli_query($con, "SELECT * FROM `fin_loan_type` WHERE `loan_sanc_id`='$fetch->id'");
                        while ($fetchdlodlcresult = mysqli_fetch_object($fetchdlodlc)) { ?>
                            <?php if ($fetchdlodlcresult->loan_type == "CC") { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loancc" id="loancc" checked
                                        onclick="return false;"> CC
                                    <div class="col-lg-12" id="cc_id">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control" name="cc_limit"
                                                        id="cc_limit"
                                                        value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                                                </div>
                                            </div>
                                            <?php if ($fetchdlodlcresult->is_primary == "1") { ?>
                                                <div class="col-lg-4 col-md-6">
                                                    <input type="checkbox" checked name="chkprim" id="chkprim"
                                                        value="setprimary" readonly>
                                                </div>
                                            <?php } ?>
                                        </div>
                                        <?php if ($fetchdlodlcresult->is_primary == "1") { ?>
                                            <div class="col-lg-12" id="sel_pri">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Primary Limit</label>
                                                        <input type="text" class="form-control" name="cc_pri_limit"
                                                            id="cc_pri_limit"
                                                            value="<?php echo $fetchdlodlcresult->pri_limit; ?>" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <label for="orgname">Secondary Limit</label>
                                                        <input type="text" class="form-control" name="cc_sec_limit"
                                                            id="cc_sec_limit"
                                                            value="<?php echo $fetchdlodlcresult->sec_limit; ?>" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Interest</label>
                                                    <input type="text" class="form-control" name="cc_limit"
                                                        id="cc_limit"
                                                        value="<?php echo $fetchdlodlcresult->loan_interest; ?>"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        $id = $_GET['id'];
                                        $fetchemp = mysqli_query($con, "SELECT * FROM `fin_loan_type_cc` where `loan_sanc_id`= '$fetch->id'");
                                        while ($fetchtaskresult = mysqli_fetch_object($fetchemp)) {
                                        ?>
                                            <div class="input_fields_wrap">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Charges</label>
                                                            <input type="text" class="form-control" name="cc_interest_rate"
                                                                id="cc_interest_rate"
                                                                value="<?php echo $fetchtaskresult->cc_interest_rate; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Rate</label>
                                                            <input type="text" class="form-control"
                                                                name="cc_processing_fee[]" id="cc_processing_fee"
                                                                value="<?php echo $fetchtaskresult->cc_processing_fee; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php
                                        if (isset($_GET['id'])) {
                                            $id = $_GET['id'];
                                            $fetchcclc = mysqli_query($con, "SELECT * FROM `fin_loan_type_cc_lc` where `loan_sanc_id`= '$fetch->id'");
                                            $getcclc = mysqli_num_rows($fetchcclc);
                                            $fchcclc = mysqli_fetch_object($fetchcclc);
                                        }
                                        ?>
                                        <?php if (isset($_GET['id']) && ($getcclc != 0)) { ?>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <input type="checkbox" name="loancc_lc" id="loancc_lc" value="LC"
                                                            <?php if (isset($_GET['id']) && ($getcclc != 0)) {
                                                                echo "checked";
                                                            } ?> onclick="return false;">
                                                        LC
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <div id="loan_cc_lc_hk">
                                            <div class="input_fields_wrap1">
                                                <?php if (isset($_GET['id']) && ($getcclc != 0)) { ?>
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="orgname">Limit</label>
                                                                <input type="text" class="form-control my-input"
                                                                    name="cc_lc_limit" id="cc_lc_limit"
                                                                    value="<?php if (isset($_GET['id']) && ($getcclc != 0)) {
                                                                                echo $fchcclc->cc_lc_limit;
                                                                            } ?>"
                                                                    disabled>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <?php
                                                $fetchcclc = mysqli_query($con, "SELECT * FROM `fin_loan_type_cc_lc` where `loan_sanc_id`= '$fetch->id'");
                                                while ($fetchcclcres = mysqli_fetch_object($fetchcclc)) {
                                                ?>
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="orgname">Charges</label>
                                                                <input type="text" class="form-control" name="cc_lc_charges"
                                                                    id="cc_lc_charges"
                                                                    value="<?php echo $fetchcclcres->cc_lc_charges; ?>"
                                                                    disabled>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Rate</label>
                                                                <input type="text" class="form-control" name="cc_lc_rate"
                                                                    id="cc_lc_rate"
                                                                    value="<?php echo $fetchcclcres->cc_lc_rate; ?>"
                                                                    disabled>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if ($fetchdlodlcresult->loan_type == "BG") { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loanbg" id="loanbg"
                                        value="BG" checked onclick="return false;"> BG
                                    <div class="col-lg-12" id="bg_id">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control" name="bg_limit"
                                                        id="bg_limit"
                                                        value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        $fetchbg = mysqli_query($con, "SELECT * FROM `fin_loan_type_bg` where `loan_sanc_id`= '$fetch->id'");
                                        while ($fetchbgresult = mysqli_fetch_object($fetchbg)) {
                                        ?>
                                            <div class="input_fields_wrap_bg">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Charges</label>
                                                            <input type="text" class="form-control" name="bg_interest_rate"
                                                                id="bg_interest_rate"
                                                                value="<?php echo $fetchbgresult->bg_interest_rate; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Rate</label>
                                                            <input type="text" class="form-control" name="bg_processing_fee"
                                                                id="bg_processing_fee"
                                                                value="<?php echo $fetchbgresult->bg_processing_fee; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php
                                        if (isset($_GET['id'])) {
                                            $id = $_GET['id'];
                                            $fetchbglc = mysqli_query($con, "SELECT * FROM `fin_loan_type_bg_lc` where `loan_sanc_id`= '$fetch->id'");
                                            $getbglc = mysqli_num_rows($fetchbglc);
                                            $fchbglc = mysqli_fetch_object($fetchbglc);
                                        }
                                        ?>
                                        <?php if (isset($_GET['id']) && ($getbglc != 0)) { ?>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <input type="checkbox" name="loanbglc" id="loanbglc" value="LC"
                                                            <?php if (isset($_GET['id']) && ($getbglc >= 0)) {
                                                                echo "checked";
                                                            } ?> onclick="return false;">
                                                        LC
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <div id="loanbgchk">
                                            <div class="input_fields_wrap_bg1">
                                                <?php if (isset($_GET['id']) && ($getbglc != 0)) { ?>
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="orgname">Limit</label>
                                                                <input type="text" class="form-control my-input"
                                                                    name="bg_lc_limit" id="bg_lc_limit"
                                                                    value="<?php echo $fchbglc->bg_lc_limit; ?>" disabled>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <?php
                                                $fetchbglc = mysqli_query($con, "SELECT * FROM `fin_loan_type_bg_lc` where `loan_sanc_id`= '$fetch->id'");
                                                while ($fetchbglcresult = mysqli_fetch_object($fetchbglc)) {
                                                ?>
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="orgname">Charges</label>
                                                                <input type="text" class="form-control" name="bg_lc_charges"
                                                                    id="bg_lc_charges"
                                                                    value="<?php echo $fetchbglcresult->bg_lc_charges; ?>"
                                                                    disabled>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Rate</label>
                                                                <input type="text" class="form-control" name="bg_lc_rate"
                                                                    id="bg_lc_rate"
                                                                    value="<?php echo $fetchbglcresult->bg_lc_rate; ?>"
                                                                    disabled>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if ($fetchdlodlcresult->loan_type == "LC") { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loanlc" id="loanlc"
                                        value="LC" checked onclick="return false;"> LC
                                    <div class="col-lg-12" id="lc_id">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control" name="lc_limit"
                                                        id="lc_limit"
                                                        value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        $fetchlc = mysqli_query($con, "SELECT * FROM `fin_loan_type_lc` where `loan_sanc_id`= '$fetch->id'");
                                        while ($fetchlcresult = mysqli_fetch_object($fetchlc)) {
                                        ?>
                                            <div class="input_fields_wrap_lc">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Charges</label>
                                                            <input type="text" class="form-control" name="lc_interest_rate"
                                                                id="lc_interest_rate"
                                                                value="<?php echo $fetchlcresult->lc_interest_rate; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Rate</label>
                                                            <input type="text" class="form-control" name="lc_processing_fee"
                                                                id="lc_processing_fee"
                                                                value="<?php echo $fetchlcresult->lc_processing_fee; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if ($fetchdlodlcresult->loan_type == "WCDL") { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loanwcdl" id="loanwcdl"
                                        value="WCDL" checked onclick="return false;"> WCDL
                                    <div class="col-lg-12" id="wcdl_id" style="">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control" name="wcdl_limit"
                                                        id="wcdl_limit"
                                                        value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Interest</label>
                                                    <input type="text" class="form-control" name="wcdl_interest"
                                                        id="wcdl_interest"
                                                        value="<?php echo $fetchdlodlcresult->loan_interest; ?>"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        $fetchwcdl = mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl` where `loan_sanc_id`= '$fetch->id'");
                                        while ($fetchwcdlresult = mysqli_fetch_object($fetchwcdl)) {
                                        ?>
                                            <div class="input_fields_wrap_wcdl">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Charges</label>
                                                            <input type="text" class="form-control"
                                                                name="wcdl_interest_rate" id="wcdl_interest_rate"
                                                                value="<?php echo $fetchwcdlresult->wcdl_interest_rate; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Rate</label>
                                                            <input type="text" class="form-control"
                                                                name="wcdl_processing_fee" id="wcdl_processing_fee"
                                                                value="<?php echo $fetchwcdlresult->wcdl_processing_fee; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <?php
                                        if (isset($_GET['id'])) {
                                            $id = $_GET['id'];
                                            $fetchwcdllc = mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl_lc` where `loan_sanc_id`= '$fetch->id'");
                                            $getwcdllc = mysqli_num_rows($fetchwcdllc);
                                            $fchwcdllc = mysqli_fetch_object($fetchwcdllc);
                                        }
                                        ?>
                                        <?php if (isset($_GET['id']) && ($getwcdllc != 0)) { ?>
                                            <div class="col-lg-12">
                                                <div class="col-lg-4 col-md-6">
                                                    <div class="form-group">
                                                        <input type="checkbox" name="loan_wcdl_lc" id="loan_wcdl_lc"
                                                            value="LC"
                                                            <?php if (isset($_GET['id']) && ($getwcdllc >= 0)) {
                                                                echo "checked";
                                                            } ?> onclick="return false;">
                                                        LC
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                        <div id="loan_wcdl_chk">
                                            <div class="input_fields_wrap_wcdl1">
                                                <?php if (isset($_GET['id']) && ($getwcdllc != 0)) { ?>
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="orgname">Limit</label>
                                                                <input type="text" class="form-control my-input"
                                                                    name="wcdl_lc_limit" id="wcdl_lc_limit"
                                                                    value="<?php echo $fchwcdllc->wcdl_lc_limit; ?>"
                                                                    disabled>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                                <?php
                                                $fetchwcdllc = mysqli_query($con, "SELECT * FROM `fin_loan_type_wcdl_lc` where `loan_sanc_id`= '$fetch->id'");
                                                while ($fetchwcdllcresult = mysqli_fetch_object($fetchwcdllc)) {
                                                ?>
                                                    <div class="col-lg-12">
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="orgname">Charges</label>
                                                                <input type="text" class="form-control"
                                                                    name="wcdl_lc_charges" id="wcdl_lc_charges"
                                                                    value="<?php echo $fetchwcdllcresult->wcdl_lc_charges; ?>"
                                                                    disabled>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-4 col-md-6">
                                                            <div class="form-group">
                                                                <label for="loanfrom">Rate</label>
                                                                <input type="text" class="form-control" name="wcdl_lc_rate"
                                                                    id="wcdl_lc_rate"
                                                                    value="<?php echo $fetchwcdllcresult->wcdl_lc_rate; ?>"
                                                                    disabled>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if ($fetchdlodlcresult->loan_type == "OD") { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loanod" id="loanod"
                                        value="OD" checked onclick="return false;"> OD
                                    <div class="col-lg-12" id="od_id">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control" name="od_limit"
                                                        id="od_limit"
                                                        value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Interest</label>
                                                    <input type="text" class="form-control" name="od_interest"
                                                        id="od_interest"
                                                        value="<?php echo $fetchdlodlcresult->loan_interest; ?>"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        $fetchod = mysqli_query($con, "SELECT * FROM `fin_loan_type_od` where `loan_sanc_id`= '$fetch->id'");
                                        while ($fetchodresult = mysqli_fetch_object($fetchod)) {
                                        ?>
                                            <div class="input_fields_wrap_od">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Charges</label>
                                                            <input type="text" class="form-control" name="od_interest_rate"
                                                                id="od_interest_rate"
                                                                value="<?php echo $fetchodresult->od_interest_rate; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Rate</label>
                                                            <input type="text" class="form-control" name="od_processing_fee"
                                                                id="od_processing_fee"
                                                                value="<?php echo $fetchodresult->od_processing_fee; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if ($fetchdlodlcresult->loan_type == "DLOD") { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loandlod" id="loandlod"
                                        value="DLOD" checked onclick="return false;"> DLOD
                                    <div class="col-lg-12" id="dlod_id">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Limit</label>
                                                    <input type="text" class="form-control" name="dlod_limit"
                                                        id="dlod_limit"
                                                        value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Interest</label>
                                                    <input type="text" class="form-control" name="dlod_interest"
                                                        id="dlod_interest"
                                                        value="<?php echo $fetchdlodlcresult->loan_interest; ?>"
                                                        disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        $fetch_dldo = mysqli_query($con, "SELECT * FROM `fin_loan_type_dlod` where `loan_sanc_id`= '$fetch->id'");
                                        while ($fetchdldoresult = mysqli_fetch_object($fetch_dldo)) {
                                        ?>
                                            <div class="input_fields_wrap_dlod">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Charges</label>
                                                            <input type="text" class="form-control"
                                                                name="dlod_interest_rate" id="dlod_interest_rate"
                                                                value="<?php echo $fetchdldoresult->dlod_interest_rate; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Rate</label>
                                                            <input type="text" class="form-control"
                                                                name="dlod_processing_fee" id="dlod_processing_fee"
                                                                value="<?php echo $fetchdldoresult->dlod_processing_fee; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </li>
                            <?php } ?>
                            <?php if ($fetchdlodlcresult->loan_type == "ECLGS") { ?>
                                <li style="list-style: none;"><input type="checkbox" name="loaneclgs" id="loaneclgs"
                                        value="ECLGS" checked onclick="return false;"> ECLGS
                                    <div class="col-lg-12" id="eclgs_id">
                                        <div class="col-lg-12">
                                            <div class="col-lg-4 col-md-6">
                                                <div class="form-group">
                                                    <label for="orgname">Loan Amount</label>
                                                    <input type="text" class="form-control" name="bg_limit"
                                                        id="bg_limit"
                                                        value="<?php echo $fetchdlodlcresult->loan_limit; ?>" disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                        $fetchbg = mysqli_query($con, "SELECT * FROM `fin_loan_type_eclgs` where `loan_sanc_id`= '$fetch->id'");
                                        while ($fetchbgresult = mysqli_fetch_object($fetchbg)) {
                                        ?>
                                            <div class="input_fields_wrap_bg">
                                                <div class="col-lg-12">
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Interest Rate</label>
                                                            <input type="text" class="form-control"
                                                                name="eclgs_interest_rate" id="eclgs_interest_rate"
                                                                value="<?php echo $fetchbgresult->eclgs_interest_rate; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-6">
                                                        <div class="form-group">
                                                            <label for="loanfrom">Tenure</label>
                                                            <input type="text" class="form-control" name="eclgs_tenure"
                                                                id="eclgs_tenure"
                                                                value="<?php echo $fetchbgresult->eclgs_tenure; ?>"
                                                                disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </li>
                            <?php } ?>
                        <?php }
                        ?>
                        <div class="col-lg-12">
                            <div class="col-lg-4">
                                <div class="form-group">
                                    <label for="orgname" style="font-size: small;"><b>Total</b></label>
                                    <input type="text" name="total" id="tot_limit" class="form-control"
                                        placeholder="9999.99" value="<?php echo $fetch->tot_limit; ?>" disabled>
                                </div>
                            </div>
                        </div>
                        <h3>Terms & Conditions</h3>
                        <div class="input_fields_wrap_tc">
                            <div class="col-lg-12">
                            <table class="table table-striped table-bordered table-hover">
                                <thead class="bg-dark">
                                    <tr id="disp">
                                        <th>Sl. No</th>
                                        <th>Terms & Conditions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $sql_fetchs = mysqli_query($con,"SELECT * FROM `fin_loan_sanc_tc` where `loan_sanc_id`= '$fetch->id'");
                                    $i = 1;
                                    while ($fetchs = mysqli_fetch_object($sql_fetchs)) { ?>
                                    <tr>
                                        <td><?php echo $i; ?></td>
                                        <td><?php echo $fetchs->terms_cond; ?></td>
                                    </tr>
                                    <?php
                                        $i++; 
                                        } ?>
                                </tbody>
                            </table>
                            </div>
                        </div>

                        <h3>Collateral</h3>
                        <div class="input_fields_wrap_coll">
                            <?php if (isset($_GET['id'])) {
                                $id = $_GET['id'];
                                $sqlbgapd = mysqli_query($con, "SELECT * FROM `fin_loan_sanc_collateral` WHERE `loan_sanc_id` ='$id'");
                                $count_bg = mysqli_num_rows($sqlbgapd);
                                if ($count_bg > 0) {
                                    $x = 1;
                                    while ($getbgapv = mysqli_fetch_array($sqlbgapd)) {
                            ?>
                                        <div class="col-lg-12">
                                            <div class="table-responsive">
                                                <?php if ($getbgapv['secrytpe'] == 'FD') {
                                                    $fdno_emd = $getbgapv['fdno_emd'];
                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_fddtls` WHERE `id`='$fdno_emd'") or die(mysqli_error($con));
                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                        $name = $details['fd_no'];
                                                        $amount = $getbgapv['amtfd_emd'];
                                                        $ramtfd_emd = $getbgapv['ramtfd_emd'];
                                                        $usedamt = $getbgapv['fdamt_usdg'];
                                                ?>
                                                        <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                            <tr>
                                                                <th width="11%">Doc No</th>
                                                                <th width="11%">Amount</th>
                                                                <th width="11%">Actual Remaining Amt</th>
                                                                <th width="5%">Used Amount</th>
                                                                <th width="8%">Expiry Date</th>
                                                                <th width="8%">Bank Name</th>
                                                                <th width="8%">Bank Ifsc</th>
                                                                <th width="9%">Status</th>
                                                                <th width="8%">Attach</th>
                                                            </tr>
                                                            <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                                <td>
                                                                    <div class="loadsub1">
                                                                        <input class="form-control" value="<?php echo $name; ?>"
                                                                            readonly>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" readonly name="amtfd_emd[]"
                                                                            id="amtfd_emd" class="form-control detailsamt"
                                                                            placeholder="Amount" value="<?php echo $amount; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" readonly class="form-control" required
                                                                            placeholder="Actual Remaining Amount"
                                                                            value="<?php echo $ramtfd_emd; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" class="form-control tolval"
                                                                            placeholder="Amount Used"
                                                                            value="<?php echo $usedamt; ?>" readonly>
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" name="expirybd_date[]" id="expirybd_date"
                                                                            class="form-control" placeholder="Expiry Date" readonly
                                                                            value="<?php echo $details['fdexpr_date']; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" name="bank_name[]" id="bank_name"
                                                                            class="form-control" placeholder="Bank Name" readonly
                                                                            value="<?php echo $details['fd_banknm']; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" name="bank_ifsc[]" id="bank_ifsc"
                                                                            class="form-control" placeholder="Bank IFSC" readonly
                                                                            value="<?php echo $details['bank_ifsc']; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" name="status[]" id="status"
                                                                            class="form-control" placeholder="Status" readonly
                                                                            value="<?php echo "Live"; ?>">
                                                                    </div>
                                                                </td>
                                                                <td>
                                                                    <div>
                                                                        <input type="text" name="attach_file[]" id="attach_file"
                                                                            class="form-control" placeholder="Attach File" readonly
                                                                            value="<?php echo $details['fd_attch']; ?>">
                                                                    </div>
                                                                </td>
                                                            </tr>
                                                        </table>
                                                <?php }
                                                } ?>
                                                <?php if ($getbgapv['secrytpe'] == 'BG') {
                                                    $bgno_emd = $getbgapv['bgno_emd'];
                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgno_emd'") or die(mysqli_error($con));
                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                        $name = $details['bgdoc_no'];
                                                        $amount = $getbgapv['amtbg_emd'];
                                                        $ramtfd_emd = 0.00;
                                                        $usedamt = $getbgapv['amtbg_emd'];
                                                        $id = $details['id'];
                                                    }
                                                ?>
                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                        <tr>
                                                            <th width="11%">Doc No</th>
                                                            <th width="11%">Amount</th>
                                                            <th width="11%">Actual Remaining Amt</th>
                                                            <th width="5%">Used Amount</th>
                                                            <th width="8%">Expiry Date</th>
                                                            <th width="8%">Bank Name</th>
                                                            <th width="9%">Status</th>
                                                            <th width="8%">Attach</th>
                                                        </tr>
                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                            <td>
                                                                <div class="loadsub1">
                                                                    <input class="form-control" value="<?php echo $name; ?>"
                                                                        readonly>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" readonly name="amtfd_emd[]"
                                                                        id="amtfd_emd" class="form-control detailsamt"
                                                                        placeholder="Amount" value="<?php echo $amount; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" readonly name="fdremnamt[]"
                                                                        id="fdremnamt" class="form-control tolval" required
                                                                        placeholder="Actual Remaining Amount"
                                                                        value="<?php echo $ramtfd_emd; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control tolval" readonly
                                                                        placeholder="Amount Used"
                                                                        value="<?php echo $usedamt; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="expirybd_date[]" id="expirybd_date"
                                                                        class="form-control" placeholder="Expiry Date" readonly
                                                                        value="<?php echo $getbgapv['expirybd_date']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="bank_name[]" id="bank_name"
                                                                        class="form-control" placeholder="Bank Name" readonly
                                                                        value="<?php echo $getbgapv['bg_bnknm']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="status[]" id="status"
                                                                        class="form-control" placeholder="Status" readonly
                                                                        value="<?php echo "Live"; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="bg_attch[]" id="bg_attch"
                                                                        class="form-control" placeholder="Attach File" readonly
                                                                        value="<?php echo $details['bg_attch']; ?>">
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                <?php } ?>
                                                <?php if ($getbgapv['secrytpe'] == 'DD') {
                                                    $ddno_emd = $getbgapv['ddno_emd'];
                                                    $sqs = mysqli_query($con, "SELECT * FROM `fin_dddtls` WHERE `id`='$ddno_emd'") or die(mysqli_error($con));
                                                    while ($details = mysqli_fetch_array($sqs)) {
                                                        $name = $details['orgns_dd'];
                                                    }
                                                ?>
                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                        <tr>
                                                            <th width="11%">Doc No</th>
                                                            <th width="11%">Amount</th>
                                                            <th width="11%">Actual Remaining Amt</th>
                                                            <th width="5%">Used Amount</th>
                                                            <th width="8%">Remaining Amt</th>
                                                            <th width="8%">Expiry Date</th>
                                                            <th width="8%">Bank Name</th>
                                                            <th width="8%">Bank Ifsc</th>
                                                            <th width="9%">Status</th>
                                                        </tr>
                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                            <td>
                                                                <div class="loadsub1">
                                                                    <input class="form-control" value="<?php echo $name; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" readonly name="amtfd_emd[]"
                                                                        id="amtfd_emd" class="form-control detailsamt" required
                                                                        placeholder="Amount" value="">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" readonly name="fdremnamt[]"
                                                                        id="fdremnamt" class="form-control tolval" required
                                                                        placeholder="Actual Remaining Amount"
                                                                        value="<?php echo $remaingfd_amt; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control tolval" readonly
                                                                        placeholder="Amount Used" autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="ramtfd_emd[]" id="ramtfd_emd"
                                                                        readonly class="form-control"
                                                                        placeholder="Remaining Amount" autocomplete="off"
                                                                        required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="expirybd_date[]" id="expirybd_date"
                                                                        class="form-control" placeholder="Expiry Date"
                                                                        autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="bank_name[]" id="bank_name"
                                                                        class="form-control" placeholder="Bank Name"
                                                                        autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="bank_ifsc[]" id="bank_ifsc"
                                                                        class="form-control" placeholder="Bank IFSC"
                                                                        autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="status[]" id="status"
                                                                        class="form-control" placeholder="Status"
                                                                        autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" name="attach_file[]" id="attach_file"
                                                                        class="form-control" placeholder="Attach File"
                                                                        autocomplete="off" required>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                <?php } ?>
                                                <?php if ($getbgapv['secrytpe'] == 'TD') {

                                                ?>
                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                        <tr>
                                                            <th width="21%">TD Doc No</th>
                                                            <th width="21%">Amount</th>
                                                            <th width="28%">Attach</th>
                                                        </tr>
                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control detailsamt" readonly
                                                                        placeholder="Document Numbert"
                                                                        value="<?php echo $getbgapv['td_no']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control tolval" readonly
                                                                        placeholder="Actual Amount"
                                                                        value="<?php echo $getbgapv['td_amt']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <?php
                                                                    if ($getbgapv['td_attach'] != '') {
                                                                            $supported_image = array('gif', 'jpg', 'jpeg', 'png', 'jfif');
                                                                            $supported_pdf = array('pdf');
                                                                            $supported_docs = array('doc', 'docx', 'xls', 'xlsx', 'csv', 'txt');
                                                                            $src_file_name = $getbgapv['td_attach'];
                                                                            $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
                                                                            if (in_array($ext, $supported_image)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <img src="bgupld/' . $getbgapv['td_attach'] . '" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                                                                    </div>';
                                                                            } elseif (in_array($ext, $supported_pdf)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <a href="bgupld/' . $getbgapv['td_attach'] . '" target="_blank">
                                                                                            <p>View PDF:- '.$src_file_name.'</p>
                                                                                        </a>
                                                                                    </div>';
                                                                            }  elseif (in_array($ext, $supported_docs)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <a href="dwnloads_file_bgupl.php?download_file=' . $getbgapv['td_attach'] . '">
                                                                                            <p>View Docs: ' . $src_file_name . '</p>
                                                                                        </a>
                                                                                      </div>';
                                                                            } else {
                                                                                echo '<div class="form-group mb-0">
                                                                                        <P>File Not Found</p>
                                                                                    </div>';
                                                                            }
                                                                    } else {
                                                                        echo "NA";
                                                                    }
                                                                    ?>
                                                                </div>

                                                            </td>
                                                        </tr>
                                                    </table>
                                                <?php } ?>
                                                <?php if ($getbgapv['secrytpe'] == 'TC') {

                                                ?>
                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                        <tr>
                                                            <th width="21%">TC Doc No</th>
                                                            <th width="21%">Amount</th>
                                                            <th width="28%">Attach</th>
                                                        </tr>
                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control detailsamt" readonly
                                                                        placeholder="Document Numbert"
                                                                        value="<?php echo $getbgapv['tc_no']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control tolval" readonly
                                                                        placeholder="Actual Amount"
                                                                        value="<?php echo $getbgapv['tc_amt']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <?php if ($getbgapv['tc_attach'] != '') { ?> 

                                                                        <?php
                                                                            $supported_image = array('gif', 'jpg', 'jpeg', 'png', 'jfif');
                                                                            $supported_pdf = array('pdf');
                                                                            $supported_docs = array('doc', 'docx', 'xls', 'xlsx', 'csv', 'txt');
                                                                            $src_file_name = $getbgapv['tc_attach'];
                                                                            $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
                                                                            if (in_array($ext, $supported_image)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <img src="bgupld/' . $getbgapv['tc_attach'] . '" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                                                                    </div>';
                                                                            } elseif (in_array($ext, $supported_pdf)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <a href="bgupld/' . $getbgapv['tc_attach'] . '" target="_blank">
                                                                                            <p>View PDF:- '.$src_file_name.'</p>
                                                                                        </a>
                                                                                    </div>';
                                                                            }  elseif (in_array($ext, $supported_docs)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <a href="dwnloads_file_bgupl.php?download_file=' . $getbgapv['tc_attach'] . '">
                                                                                            <p>View Docs: ' . $src_file_name . '</p>
                                                                                        </a>
                                                                                      </div>';
                                                                            } else {
                                                                                echo '<div class="form-group mb-0">
                                                                                        <P>File Not Found</p>
                                                                                    </div>';
                                                                            }
                                                                        ?>
                                                                    <?php } else {
                                                                        echo "NA";
                                                                    } ?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                <?php } ?>
                                                <?php if ($getbgapv['secrytpe'] == 'RTGS') {

                                                ?>
                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                        <tr>
                                                            <th width="21%">RTGS Doc No</th>
                                                            <th width="21%">Amount</th>
                                                            <th width="28%">Attach</th>
                                                        </tr>
                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control detailsamt" readonly
                                                                        placeholder="Document Numbert"
                                                                        value="<?php echo $getbgapv['rtgs_no']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control tolval" readonly
                                                                        placeholder="Actual Amount"
                                                                        value="<?php echo $getbgapv['rtgs_amt']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <?php if ($getbgapv['rtgs_attach'] != '') { ?>
                                                                        <?php
                                                                            $supported_image = array('gif', 'jpg', 'jpeg', 'png', 'jfif');
                                                                            $supported_pdf = array('pdf');
                                                                            $supported_docs = array('doc', 'docx', 'xls', 'xlsx', 'csv', 'txt');
                                                                            $src_file_name = $getbgapv['rtgs_attach'];
                                                                            $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
                                                                            if (in_array($ext, $supported_image)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <img src="bgupld/' . $getbgapv['rtgs_attach'] . '" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                                                                    </div>';
                                                                            } elseif (in_array($ext, $supported_pdf)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <a href="bgupld/' . $getbgapv['rtgs_attach'] . '" target="_blank">
                                                                                            <p>View PDF:- '.$src_file_name.'</p>
                                                                                        </a>
                                                                                    </div>';
                                                                            }  elseif (in_array($ext, $supported_docs)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <a href="dwnloads_file_bgupl.php?download_file=' . $getbgapv['rtgs_attach'] . '">
                                                                                            <p>View Docs: ' . $src_file_name . '</p>
                                                                                        </a>
                                                                                      </div>';
                                                                            } else {
                                                                                echo '<div class="form-group mb-0">
                                                                                        <P>File Not Found</p>
                                                                                    </div>';
                                                                            }
                                                                        ?>
                                                                    <?php } else {
                                                                        echo "NA";
                                                                    } ?>

                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                <?php } ?>
                                                <?php if ($getbgapv['secrytpe'] == 'Others') {

                                                ?>
                                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                                        <tr>
                                                            <th width="21%">Others Doc No</th>
                                                            <th width="21%">Amount</th>
                                                            <th width="28%">Attach</th>
                                                        </tr>
                                                        <tr id="loadalldeatils<?php echo $getbgapv['id']; ?>">
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control detailsamt" readonly
                                                                        placeholder="Document Numbert"
                                                                        value="<?php echo $getbgapv['othr_no']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <input type="text" class="form-control tolval" readonly
                                                                        placeholder="Actual Amount"
                                                                        value="<?php echo $getbgapv['othr_amt']; ?>">
                                                                </div>
                                                            </td>
                                                            <td>
                                                                <div>
                                                                    <?php if ($getbgapv['othr_attach'] != '') { ?> 
                                                                        <?php
                                                                            $supported_image = array('gif', 'jpg', 'jpeg', 'png', 'jfif');
                                                                            $supported_pdf = array('pdf');
                                                                            $supported_docs = array('doc', 'docx', 'xls', 'xlsx', 'csv', 'txt');
                                                                            $src_file_name = $getbgapv['othr_attach'];
                                                                            $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION));
                                                                            if (in_array($ext, $supported_image)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <img src="bgupld/' . $getbgapv['othr_attach'] . '" class="thumbnail" alt="Image" width="150" height="100" style="margin:0px">
                                                                                    </div>';
                                                                            } elseif (in_array($ext, $supported_pdf)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <a href="bgupld/' . $getbgapv['othr_attach'] . '" target="_blank">
                                                                                            <p>View PDF:- '.$src_file_name.'</p>
                                                                                        </a>
                                                                                    </div>';
                                                                            } elseif (in_array($ext, $supported_docs)) {
                                                                                echo '<div class="form-group mb-0" id="imgDiv">
                                                                                        <a href="dwnloads_file_bgupl.php?download_file=' . $getbgapv['othr_attach'] . '">
                                                                                            <p>View Docs: ' . $src_file_name . '</p>
                                                                                        </a>
                                                                                      </div>';
                                                                            } else {
                                                                                echo '<div class="form-group mb-0">
                                                                                        <P>File Not Found</p>
                                                                                    </div>';
                                                                            }
                                                                        ?>
                                                                    <?php } else {
                                                                        echo "NA";
                                                                    } ?>
                                                                </div>
                                                            </td>
                                                        </tr>
                                                    </table>
                                                <?php } ?>
                                            </div>
                                        </div>
                            <?php }
                                }
                            } ?>
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-10 col-md-6">
                                <div class="form-group">
                                    <label for="loanfrom">Remarks</label>
                                    <textarea class="form-control" name="loan_remark" id="loan_remark"
                                        disabled><?php echo $fetch->remarks; ?></textarea>
                                </div>
                            </div>
                        </div>

                    </div>

                    </div>
            </div>
            </form>
        </div>

        <?php
        $sessionid = $_SESSION['ERP_SESS_ID'];
        $menuurl = 'finance/loan_sanction/loansanction.php';
        $menuid = getMenuById($con, $menuurl);
        $total_aprv_stage = getTotalapprovalstage($con, $menuid);
        $fddocs = mysqli_query($con, "SELECT `stage_no`,`finaldd_status`,`created_by`,`sanc_amt` FROM fin_loan_sanction WHERE  id = '$viewid' ");
        $loandata = mysqli_fetch_object($fddocs);
        $stage_no =  $loandata->stage_no;
        $created_by = $loandata->created_by;
        $apval_status = $loandata->finaldd_status;
        $total = $loandata->sanc_amt;
        $gettable = 'fin_loan_sanction_history_details';
        $colfield1 = 'loan_sanc_id';
        $colfield2 = 'created_by';
        $colfield3 = 'check_status';
        $dept_id = getdeptid($con, $created_by);
        $project_id = '';
        $subproj_id = '';
        $request_amount = '';
        $refdata1 = $viewid;
        $appfirstid =  checkbutton($con, $menuid, $stage_no, $apval_status, $project_id, $subproj_id, $dept_id, $request_amount, $gettable, $colfield1,$refdata1, $colfield2, $colfield3, $created_by,'stage_num');

        $approver = explode(',', $appfirstid);
        $cntapprvrs = count($approver);
        $appr_code = "";
        if ($apval_status == 1) {
            $appr_code = "post";
        } else {
            $appr_code = "during";
        }

        $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

        $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
        ?>

        <!-- Approval Section -->
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
            <div class="panel panel-default">
                <?php if (in_array($sessionid, $approver) && ($apval_status == 0 || $apval_status == 2 || $apval_status == 4)) { ?>
                    <div class="panel-heading clearfix p-1 bg-dark">
                        <div class="pull-left">

                            <div class="nav nav-pills">
                                <?php while ($fetch = mysqli_fetch_array($qry)) {
                                    if ($apval_status != 4 && $fetch['name'] != "Release") {

                                ?>

                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                            data-toggle="tab" aria-expanded="false"
                                            style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                    <?php } else if ($fetch['name'] == "Release" && $apval_status == 4) { ?>
                                        <a class="btn " href="#tab_<?php echo $fetch['name']; ?>" role="button"
                                            data-toggle="tab" aria-expanded="false"
                                            style="background-color: <?php echo $fetch['color']; ?>;color:white"><?php echo $fetch['name']; ?></a>
                                <?php
                                    }
                                } ?>

                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-1">
                        <div class="tab-content p-0">
                            <?php
                            $qry2 = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code,layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");
                            while ($fetch1 = mysqli_fetch_array($qry2)) {

                            ?>

                                <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                echo $act_rels;
                                                            } else {
                                                                $act_rels == '';
                                                            } ?>"
                                    id="tab_<?php echo $fetch1['name']; ?>">
                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                        id="submit<?php echo $fetch1['name']; ?>Form">
                                        <div class="row">
                                            <?php if ($fetch1['name'] == "Hold") { ?>
                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                    <div class="form-group">
                                                        <label>Hold Days</label>
                                                        <input type="number" class="form-control" name="hold_days"
                                                            id="hold_days">
                                                        <div class="error-message" id="hold_days_error"
                                                            style="color: red; display: none;">Please enter a valid number
                                                            of days.</div>
                                                    </div>
                                                </div>
                                            <?php }
                                            if ($fetch['name'] != "Release") {

                                                $act_rels = "";
                                            } ?>
                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0"><?php echo $fetch1['name']; ?>
                                                                Reason</h5>
                                                        </label>

                                                        <textarea class="form-control"
                                                            name="<?php echo $fetch1['name']; ?>"
                                                            id="<?php echo $fetch1['name']; ?>" rows="3"
                                                            style="resize: none;" required=""
                                                            placeholder="Mention briefly why you want to <?php echo $fetch1['name']; ?> it"></textarea>
                                                        <div class="error-message"
                                                            id="<?php echo $fetch1['name']; ?>_error"
                                                            style="color: red; display: none;">Please enter a message.
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                <input type="hidden" value="<?php echo $_GET['id']; ?>" name="parent_id"
                                                    id="parent_id">
                                                <input type="hidden" name="menu_id" value="<?= $menuid; ?>"
                                                    id="menu_id">
                                                <input type="hidden" name="apval_status" value="<?= $apval_status; ?>"
                                                    id="apval_status">
                                                <input type="hidden" name="created_by" value="<?= $created_by; ?>"
                                                    id="created_by">
                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>"
                                                    id="stage_no">
                                                <input type="hidden" name="total" value="<?= $total; ?>"
                                                    id="total">

                                                <?php while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                    $button_active = $fetch_button['name'];
                                                } ?>
                                                <input type="hidden" name="dynamic_button"
                                                    value="<?= $button_active; ?>" id="dynamic_button">
                                                <button type="button" name="<?php echo $fetch1['name']; ?>_Submit"
                                                    id="<?php echo $fetch1['name']; ?>_Submit" value="Submit"
                                                    class="btn btn-success mr-2 mt-4"
                                                    onclick="tab_submit('<?php echo $fetch1['name']; ?>')">Submit
                                                </button>

                                            </div>
                                        </div>
                                    </form>
                                </div>

                            <?php }
                            ?>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
        <!-- Approval Trail -->
        <?php
        $fdhistry = mysqli_query($con, "SELECT * FROM `fin_loan_sanction_history_details` WHERE `loan_sanc_id` = '$viewid' ORDER BY  `id`  ASC");
        if (mysqli_num_rows($fdhistry) > 0) {
        ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading bg-dark">
                        <h5 class="fw-bolder m-0">Approval Trail:</h5>
                    </div>
                    <div class="panel-body">
                        <div class="panel-group" id="accordion">
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    <h4 class="panel-title">
                                        <a data-toggle="collapse" data-parent="#accordion" href="#collapseOne"
                                            class="text-decoration-none"> <i
                                                class="fa-duotone fa-rectangle-list fa-beat"></i> Status Details
                                            :</a>
                                    </h4>
                                </div>
                                <div id="collapseOne" class="panel-collapse collapse in">
                                    <div class="panel-body">
                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover">
                                                    <thead class="bg-success">
                                                        <th style="width: 73px;" class="text-center">Sl.NO</th>
                                                        <th class="text-center">Status</th>
                                                        <th class="text-center">Action By</th>
                                                        <th class="text-center">Message</th>
                                                        <th class="text-center">Trail Date</th>
                                                        <th class="text-center">IP Address</th>
                                                    </thead>
                                                    <tbody>
                                                        <?php
                                                        $i = 1;
                                                        while ($row = mysqli_fetch_object($fdhistry)) {
                                                            $employeeQuery = mysqli_query($con, "SELECT fullname FROM mstr_emp WHERE id = $row->created_by");
                                                            $employee = mysqli_fetch_object($employeeQuery);
                                                        ?>
                                                            <tr>
                                                                <td class="text-center"><?php echo $i; ?></td>
                                                                <td class="text-center"><?php echo $row->remark; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php echo $employee->fullname; ?></td>
                                                                <td class="text-center"><?php echo $row->message; ?>
                                                                </td>
                                                                <td class="text-center">
                                                                    <?php
                                                                    $created_on = $row->created_on;
                                                                    $con_datefomat = getdateformat($con); //D-M-Y
                                                                    $con_dt = date($con_datefomat, strtotime($created_on));
                                                                    $your_array = explode(" ", $created_on);
                                                                    ?>
                                                                    <?php echo $con_dt . " " . $your_array[1]; ?></td>
                                                                <td class="text-center">
                                                                    <?php echo $row->ip_address; ?></td>
                                                            </tr>
                                                        <?php
                                                            $i++;
                                                        }
                                                        ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>

        <!-- //Body Ends Here -->
    </div>
    <!-- /.row -->
</div>

</div>

<!-- /#page-wrapper -->

<?php require_once('../../new_footer.php'); ?>

<script>
    $(document).ready(function() {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });

    });

    function tab_submit(tab_name) {
        var msg = $('#' + tab_name).val();
        var errorDiv = $('#' + tab_name + '_error');
        var rejform = $('#submit' + tab_name + 'Form');

        if (tab_name == "Hold") {
            var holdDays = $('#hold_days').val();

            if (holdDays === '' || isNaN(holdDays) || parseInt(holdDays) <=
                0) {
                $('#hold_days').css("border", "2px solid #ec1313");
                $('#hold_days').focus();
                $('#hold_days_error').text(
                    "Please enter a valid number of days.").show();
                return false;
            }
        }

        if (msg == '') {
            $('#' + tab_name).css("border",
                "2px solid #ec1313");
            $('#' + tab_name).focus();
            errorDiv.text("Please enter a message.").show();
            return false;
        }

        $.ajax({
            url: "submit_loan_dtls.php",
            data: rejform.serialize() +
                "&action=" + tab_name,
            type: 'POST',
            beforeSend: function() {
                $('#loading').html(
                    '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
                );
            },
            success: function(data) {
                if (data == 1) {
                    swal({
                        title: 'Loan sanction ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#DD6B55'
                    }, function() {
                        window.history.back();
                    });
                }
            }
        });


    }
</script>