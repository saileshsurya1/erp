<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
include_once('../../approvalmatrixfunction.php');
include_once('../../workflownotif.php');
include "rentfunction.php";
include "Rentfunctions.php";
require_once("includes/rent_emi_helpers.php");

$db = new Rentfunctions($con);
$empid = $_SESSION['ERP_SESS_ID'];
date_default_timezone_set('Asia/Kolkata');
$datetime = date('Y-m-d H:i:s');
if (isset($_POST['rentdtls'])) {

    // Enable MySQLi exception reporting for strict error catching
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    try {
        // Start Database Transaction
        mysqli_begin_transaction($con);

        $rent_id = mysqli_real_escape_string($con, $_POST['rent_id']);
        $last_id_qry = mysqli_query($con, "SELECT * FROM `rent_entry_details` WHERE `id`='$rent_id'");
        $get_last_id = mysqli_fetch_object($last_id_qry);
        $id = $get_last_id->id;

        /* Existing Details */
        $org_id          = $get_last_id->org_id;
        $prj_id          = $get_last_id->prj_id;
        $sp_id           = $get_last_id->sp_id;
        $req_no          = $get_last_id->req_no;
        $requirement     = $get_last_id->requirement;
        $purpose         = $get_last_id->purpose;
        $old_rent_rate       = $get_last_id->rent_rate ;
        $pay_mode        = $get_last_id->pay_mode;
        $machine_type    = $get_last_id->machine_type;
        $house_type      = $get_last_id->house_type;
        $house_position  = $get_last_id->house_position;
        $locality        = $get_last_id->locality;
        $owner_name      = $get_last_id->owner_name;
        $owner_id        = $get_last_id->owner_id;
        $owner_cntct_no  = $get_last_id->owner_cntct_no;
        $owner_alt_no    = $get_last_id->owner_alt_no;
        $owner_email     = $get_last_id->owner_email;
        $owner_addrs     = $get_last_id->owner_addrs;
        $rent_code       = $get_last_id->rent_code;
        $rent_place      = $get_last_id->rent_place;

        $pan_no          = $get_last_id->pan_no;
        $pan_attach      = $get_last_id->pan_attach;
        $aadhar_no       = $get_last_id->aadhar_no;
        $aadhar_attach   = $get_last_id->aadhar_attach;
        $other_attach    = $get_last_id->other_attach;

        /* Posted Values */
        $rent_start_dt  = mysqli_real_escape_string($con, $_POST['rent_start_dt']);
        $rent_end_dt    = mysqli_real_escape_string($con, $_POST['rent_end_dt']);
        $sd_amount      = mysqli_real_escape_string($con, $_POST['sd_amount']);
        $shape          = mysqli_real_escape_string($con, $_POST['shape']);
        $pymnt_dt       = mysqli_real_escape_string($con, $_POST['pymnt_dt']);
        $due_dt         = mysqli_real_escape_string($con, $_POST['due_dt']);
        $increment      = mysqli_real_escape_string($con, $_POST['increment']);
        $agrmnt_no      = mysqli_real_escape_string($con, $_POST['agrmnt_no']);
        $agrmnt_dt      = mysqli_real_escape_string($con, $_POST['agrmnt_dt']);

        $dateError = rentValidateDates($rent_start_dt, $rent_end_dt, $pymnt_dt, $pay_mode);
        if ($dateError !== null) {
            throw new Exception($dateError);
        }

        $agrmnt_attach  = $db->MultipleImageUpload("agrmnt_attach");

        $created_by     = $_SESSION['ERP_SESS_ID'];
        $created_on     = date('Y-m-d H:i:s');
        
        $rent_rate = $old_rent_rate + $increment;

        /* EMI Period & Month List */
        $emiSchedule = rentGenerateEmiSchedule($rent_start_dt, $rent_end_dt, $pymnt_dt, $pay_mode);
        $emidetails  = implode(",", $emiSchedule['months']);

        /* New Unique ID */
        $unique_id  = date('ymdhis');
        $ip_address = getUserIpAddr();

        /* 1. Insert Renewed Entry */
        mysqli_query($con, "
            INSERT INTO `rent_entry_details`
            (`rent_code`, `org_id`, `prj_id`, `sp_id`, `req_no`, `requirement`, `purpose`, `rent_rate`,
             `pay_mode`, `machine_type`, `owner_name`, `house_type`, `house_position`, `locality`,
             `owner_id`, `owner_cntct_no`, `owner_alt_no`, `owner_email`, `owner_addrs`,
             `rent_start_dt`, `rent_end_dt`, `sd_amount`, `shape`, `pymnt_dt`, `due_dt`, `rent_place`,
             `increment`, `agrmnt_no`, `agrmnt_dt`, `agrmnt_attach`, `pan_no`, `pan_attach`,
             `aadhar_no`, `aadhar_attach`, `created_by`, `ent_status`, `created_on`,
             `unique_id`, `emi_details`, `status`, `other_attach`,`ip_address`)
            VALUES
            ('$rent_code','$org_id','$prj_id','$sp_id','$req_no','$requirement','$purpose','$rent_rate',
             '$pay_mode','$machine_type','$owner_name','$house_type','$house_position','$locality',
             '$owner_id','$owner_cntct_no','$owner_alt_no','$owner_email','$owner_addrs',
             '$rent_start_dt','$rent_end_dt','$sd_amount','$shape','$pymnt_dt','$due_dt','$rent_place',
             '$increment','$agrmnt_no','$agrmnt_dt','$agrmnt_attach','$pan_no','$pan_attach',
             '$aadhar_no','$aadhar_attach','$created_by','0','$created_on',
             '$unique_id','$emidetails','1','$other_attach','$ip_address')
        ");

        $parent_id = mysqli_insert_id($con);
        $message   = "$rent_code Renew successfully.";

        /* 2. Insert Approval History */
        mysqli_query($con, "
            INSERT INTO `rent_details_approval_history`
            (`parent_id`, `message`, `hold_days`, `created_at`, `created_by`,
             `remark`, `stage_no`, `hold_end_date`, `approve_status`,`ip_address`)
            VALUES
            ('$parent_id', '$message', '0', '$created_on', '$created_by',
             'Renew', '0', '0000-00-00', '0','$ip_address')
        ");

        /* 3. Mark Previous Record as Renewed */
        mysqli_query($con, "UPDATE `rent_entry_details` SET `is_renew`='1' WHERE `id`='$id'");

        /* 4. Insert Terms */
        if (isset($_POST['terms_condtn']) && is_array($_POST['terms_condtn'])) {
            foreach ($_POST['terms_condtn'] as $term_item) {
                $terms_condtn = mysqli_real_escape_string($con, $term_item);
                mysqli_query($con, "
                    INSERT INTO `rent_entry_terms_cndtn`
                    (`terms_condtn`, `status`, `unique_id`)
                    VALUES ('$terms_condtn', '1', '$unique_id')
                ");
            }
        }

        /* 5. Insert EMI Details */
        foreach ($emiSchedule['emis'] as $emi) {
            $day   = $emi['day'];
            $month = $emi['month'];
            $year  = $emi['year'];

            $RentEMICode = $rent_code . '_' . $day . '/' . $month . '/' . $year;
            $emi_dt      = $emi['payment_date'];

            mysqli_query($con, "
                INSERT INTO `rent_emi_details`
                (`rent_code`,`rent_emi_code`,`unique_id`,`day`,`month`,`year`,
                 `paid_status`,`status`,`payment_date`,`rent_type`,`purpose`,
                 `emi_Status`,`tot_EMI_Value`,`emi_blnce`)
                VALUES
                ('$rent_code','$RentEMICode','$unique_id','$day','$month','$year',
                 '0','1','$emi_dt','$requirement','$purpose',
                 0,'$rent_rate','0')
            ");
        }

        /* Commit Transaction (Saved Permanently) */
        mysqli_commit($con);

        $_SESSION['msg'] = "Rent Details Renewed Successfully.";
        echo "<script>window.location.href='mng_rent_dtls.php'</script>";
        exit;

    } catch (Exception $e) {
        /* Rollback Transaction on Error */
        mysqli_rollback($con);

        $_SESSION['errmsg'] = "Something Went Wrong: " . $e->getMessage();
        echo "<script>window.location.href='mng_rent_dtls.php'</script>";
        exit;
    }
}
?>

<title>Manage Rent Details : Suryam Group</title>
<?php

$sessionid = $_SESSION['ERP_SESS_ID'];
$maintable = "rent_entry_details";
$histrytable = "rent_details_approval_history";
$status = "ent_status";
$stage = "stage_no";
$created_by = "created_by";
$url = "rent/panel/mng_rent_dtls.php";
$menuid = getMenuById($con, $url);
$emp_id = $sessionid;
$pending_count = gettotal_pendingcount($con, $maintable, $status,$stage,$menuid,'',$created_by,$histrytable,'','');

if ($pending_count[0] > 0) {
    $pcount = $pending_count[0];
} else {
    $pcount = 0;
}
?>

<style type="text/css">
    .toggles {
        display: flex;
        flex-direction: column;
        position: absolute;
        background: #efefef;
        min-width: 200px;
        padding: 10px 20px;
        border-radius: 10px;
        right: 0;
        box-shadow: 0 10px 20px -10px rgba(0, 0, 0, 0.1);
    }

    .table_column_filter {
        right: 0;
        padding: 0;
        box-shadow: unset;
        border: unset;
        top: 60px;
        position: absolute;
        z-index: 9999;
        display: none;
    }

    .table_column_filter.open {
        display: block;
    }

    #pro_id th {
        cursor: pointer;
    }

    #pro_id th,
    #pro_id td {
        white-space: nowrap;
    }

    #pro_id td.approval-stage {
        white-space: normal;
        min-width: 190px;
    }

    #pro_id th.sorting:after,
    #pro_id th.sorting.asc:after,
    #pro_id th.sorting.desc:after {
        float: none;
        margin-left: 0.5em;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
    }

    #pro_id th.sorting:after {
        content: "\f0dc";
    }

    #pro_id th.sorting.asc:after {
        content: "\f0de";

    }

    #pro_id th.sorting.desc:after {
        content: "\f0dd";

    }

    #pro_id th.actv,
    #pro_id td.actv {
        display: table-cell;
        white-space: nowrap;
    }

    /**.table_column_filter */
    .table_column_filter .toggles input {
        margin: 0;
        margin-right: 10px;
    }

    .table_column_filter .toggles span {
        font-size: 12px;
    }

    /*Deenabandhu*/
    .dropdown-filter-dropdown {
        position: relative;
        display: inline-block;
    }

    .dropdown-filter-icon:hover {
        cursor: pointer;
    }

    .checkbox-container {
        max-height: 400px;
        overflow-y: scroll;
    }

    .dropdown-filter-content {
        display: none;
        position: absolute;
        background-color: #f9f9f9;
        min-width: 160px;
        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
        z-index: 1;
        padding-bottom: 5px;
        padding-top: 5px;
        padding-right: 5px;
        padding-left: 5px;
        top: 26px;
    }

    .dropdown-filter-content div {
        margin-top: 5px;
        margin-left: 5px;
        margin-right: 5px;
        margin-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-search {
        margin-bottom: 10px;
        margin-top: 10px;
    }

    .dropdown-filter-content div.dropdown-filter-sort {
        padding-top: 5px;
        padding-bottom: 5px;
    }

    .dropdown-filter-content div.dropdown-filter-sort:hover {
        background-color: #e1e5e7;
        cursor: pointer;
    }

    .dropdown-filter-content div.dropdown-filter-sort span {
        margin-right: 5px;
        margin-left: 5px;
        margin-top: 5px;
        margin-bottom: 5px;
        color: #000000;
    }

    .pagination>li {
        float: left;
        list-style-type: none;
        cursor: pointer;
    }

    .d-block {
    display: block;
  }

  .myD___Shakti {
    max-height: 50em !important;
    overflow: scroll !important;
  }



  /* width */
 .myD___Shakti::-webkit-scrollbar {
  width: 5px;
 }

    /* Track */
    .myD___Shakti::-webkit-scrollbar-track {
    background: #f1f1f1; 
    }
    
    /* Handle */
    .myD___Shakti::-webkit-scrollbar-thumb {
    background: #888; 
    }

    /* Handle on hover */
    .myD___Shakti::-webkit-scrollbar-thumb:hover {
    background: #555; 
    }

    .t1 {
        position: sticky;
        top: 0;
        z-index: 2;
    }
</style>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-5 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">
                            <ul class="nav nav-tabs">
                                <?php if (!(isset($_GET['emp_type'])) && $_GET['emp_type'] == "") {
                                    $atv = 'active';
                                } else $atv = "";
                                if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "approve") {
                                    $aatv = 'active';
                                } else $aatv = "";
                                if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "pending") {
                                    $patv = 'active';
                                } else $patv = "";
                                if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "reject") {
                                    $ratv = 'active';
                                } else $ratv = "";
                                if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "hold") {
                                    $hatv = 'active';
                                } else $hatv = "";
                                if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "recheck") {
                                    $reatv = 'active';
                                } else $reatv = "";  // End of  Sreedhar code for the tab active as per Url
                                if ((isset($_GET['emp_type'])) && $_GET['emp_type'] == "renew") {
                                    $renatv = 'active';
                                } else $renatv = "";  // End of  Sreedhar code for the tab active as per Url
                                $renewquery = mysqli_query($con, "SELECT `id`,`rent_code`,`org_id`,`prj_id`,`sp_id`,`req_no`,`rent_rate`,`owner_id`,`rent_start_dt`,`rent_end_dt`,`created_by`,`created_on`,`status`,`ent_status` FROM `rent_entry_details` WHERE (`rent_end_dt` < curdate() OR `rent_end_dt` between curdate() AND DATE_ADD(CURDATE(), INTERVAL 60 DAY)) AND `is_renew`='0' AND `ent_status`='1' order by `id` desc ");
                                $renewrec = mysqli_num_rows($renewquery);
                                ?>
                                <li class="<?php echo  $atv; ?>"><a href="mng_rent_dtls.php" onclick="tabfunction('10')">All <span class="badge"><?php echo $count = allrentcount($con); ?></span> </a> </li>

                                <li class="<?php echo $aatv; ?>"><a href="mng_rent_dtls.php?emp_type=approve" onclick="tabfunction('1')">Approved <span class="badge"><?php echo $count =  checkrentcount($con, $sessionid, '1'); ?></span></a></li>

                                <li class="<?php echo $patv; ?>"><a href="mng_rent_dtls.php?emp_type=pending" onclick="tabfunction('0')">Pending <span class="badge"><?php echo $pcount; ?></span></a></li>

                                <li class="<?php echo  $ratv; ?>"><a href="mng_rent_dtls.php?emp_type=reject" onclick="tabfunction('6')">Reject <span class="badge"><?php echo $count =  check_reject_rentcount($con, $sessionid, '6'); ?></span></a></li>

                                <li class="<?php echo $hatv; ?>"><a href="mng_rent_dtls.php?emp_type=hold" onclick="tabfunction('4')">Hold <span class="badge"><?php echo $count = check_hold_rentcount($con, $sessionid, '4'); ?></span></a></li>

                                <li class="<?php echo $reatv; ?>"><a href="mng_rent_dtls.php?emp_type=recheck" onclick="tabfunction('3')">Recheck <span class="badge"><?php echo $count =  check_recheck_rentcount($con, $sessionid, '3'); ?></span></a></li>

                                <li class="<?php echo $renatv; ?>"><a href="mng_rent_dtls.php?emp_type=renew" onclick="tabfunction('2')">Renew <span class="badge"><?php echo $renewrec; ?></span></a></li>

                            </ul>
                        </div>
                        <input type="hidden" name="emp_type" id="emp_type" value="<?php echo $_GET['emp_type'] ?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-left">Manage Rent Details</h4>
                            <?php if(isset($msg)) { echo "<b style=color:green;>".$msg."</b>";echo "<br>"; } ?>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">
                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel with all field"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="add_rent_dtls.php" class="btn btn-primary btn-xs fw-bolder">Add Rent Details</a>
                                <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading p-0">
                                    <div class="row">
                                        <div class="form-row">
                                            <input type="hidden" id="currentstatus" value="">
                                            <input type="hidden" id="sess_id" value="<?php echo $sessionid; ?>">
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group">
                                                    <input type="date" name="from_date" id="from_date" class="form-control" placeholder="From Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group">
                                                    <input type="date" name="to_date" id="to_date" class="form-control" placeholder="To Date" oninput="handleDateSelection()" />
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group">
                                                    <select name="rntcd" class="form-control select2" id="rntcd" onChange="load_data('', 0)">
                                                        <option value="">--Select Rent Code--</option>
                                                        <?php
                                                        $gtrntcd = mysqli_query($con, "SELECT `rent_code`,`is_renew` FROM `rent_entry_details` WHERE `is_renew`='0' ORDER BY `rent_code` ASC");
                                                        while ($fthrntcd = mysqli_fetch_object($gtrntcd)) {
                                                            $selected = ($fthrntcd->rent_code == $_GET['rent_code'] ? ' selected' : '');
                                                            echo '<option value="' . $fthrntcd->rent_code . '"' . $selected . '>' . $fthrntcd->rent_code . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                <div class="form-group">
                                                    <select name="rntrt" class="form-control select2" id="rntrt" onChange="load_data('', 0)">
                                                        <option value="">--Select Rent Rate--</option>
                                                        <?php
                                                        $gtrntrt = mysqli_query($con, "SELECT `rent_rate` FROM `rent_entry_details`  ORDER BY `rent_rate` ASC");
                                                        while ($fthrntrt = mysqli_fetch_object($gtrntrt)) {
                                                            $selected = ($fthrntrt->rent_rate == $_GET['rntrt'] ? ' selected' : '');
                                                            echo '<option value="' . $fthrntrt->rent_rate . '"' . $selected . '>' . $fthrntrt->rent_rate . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="owner_id" id="owner_id" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">--Select Owner--</option>
                                                        <?php
                                                        $prjc = mysqli_query($con, "SELECT * FROM  `prj_creditor` WHERE `group_subtype`='73' AND `cred_status`='1' AND `status` = '1' ");
                                                        while ($rowt = mysqli_fetch_object($prjc)) {
                                                            $selected = ($rowt->id == $_GET['id'] ? ' selected' : '');
                                                            echo '<option value="' . $rowt->companynm . '"' . $selected . '>' . $rowt->companynm . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select name="org" id="org" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">---Select Organisation---</option>
                                                        <?php
                                                        $sqs = mysqli_query($con, "select * from prj_organisation where status='1'") or die(mysqli_error($con));
                                                        while ($rsm = mysqli_fetch_array($sqs)) {
                                                            $idds = $rsm['id'];
                                                            $organisation = $rsm['organisation'];
                                                        ?>
                                                            <option value="<?php echo $organisation; ?>"><?php echo $organisation; ?></option>
                                                        <?php
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select class="form-control select2" name="projectnm" id="projectnm" onChange="load_data('', 0)">
                                                        <option value="">-- Select Project-- </option>
                                                        <?php
                                                        $gtpnm = mysqli_query($con, "SELECT * FROM `prj_project` ORDER BY `pname` ASC");
                                                        while ($fthpnm = mysqli_fetch_object($gtpnm)) {
                                                            $selected = ($fthpnm->id == $_GET['projectnm'] ? ' selected' : '');
                                                            echo '<option value="' . $fthpnm->pname . '"' . $selected . '>' . $fthpnm->pname . '</option>';
                                                        }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                <div class="form-group">
                                                    <select id="subprojectid" name="subproject" class="form-control select2" onChange="load_data('', 0)">
                                                        <option value="">--Select sub project--</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-6 col-xs-12">
                                                <div class="form-group input-group ">
                                                    <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="load_data('', 0)">
                                                    <span class="input-group-btn">
                                                        <button class="btn btn-default" type="button" onClick="load_data('', 0)"><i class="fa-duotone fa-magnifying-glass"></i>
                                                        </button>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-1 col-sm-2 col-xs-4">
                                                <div class="text-center">
                                                    <input type="submit" name="srcbtn" value="Search" class="btn btn-success form-control" onClick="load_data('', 0)">
                                                </div>
                                            </div>
                                            <div class="col-lg-1 col-md-1 col-sm-2 col-xs-4">
                                                <div class="text-center">
                                                    <a class="btn btn-bitbucket" onClick="window.location.reload();"><i class="fa-duotone fa-arrows-rotate"></i></a>
                                                </div>
                                            </div>

                                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-3">
                                                <div class="num_rows">
                                                    <!--Show Numbers Of Rows -->
                                                    <select class="form-control" name="state" id="maxRows" onChange="load_data()">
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
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-3">
                                                <div class="dropdown">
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
                                            </div>

                                        </div>

                                    </div>
                                </div>
                                <div class="table-container table-responsive myD___Shakti">
                                    <table class="table table-striped table-bordered table-hover w-100 d-block maintable" id='pro_id'>
                                        <thead class="t1">
                                            <tr class="bg-dark">
                                                <th class="text-center">Sl No.</th>
                                                <th class="text-center" id="rntcd">Rent Code</th>
                                                <th class="text-center" id="rntrt">Rent Rate</th>
                                                <th class="text-center" id="ownerid">Owner</th>
                                                <th class="text-center" id="org_id">Organisation</th>
                                                <th class="text-center" id="prj_id">Project</th>
                                                <th class="text-center" id="sp_id">Sub Project</th>
                                                <th class="text-center" id="st_dt">Rent Start Date</th>
                                                <th class="text-center" id="end_dt">Rent End Date</th>
                                                <th class="text-center" id="fullname"> Created By </th>
                                                <th class="text-center" id="crt_on">Created On</th>
                                                <th class="text-center">Status</th>
                                                <th class="text-center"> Approval Status Details</th>
                                                <!-- 05/12/2026 start sailesh -->
                                                <?php 
                                                if($_GET['emp_type'] != 'pending'){
                                                   $histrytable = "rent_details_approval_history";
                                                    $history_stage = "stage_no";
                                                    echo getApprover_delay_dynamic_th($con,$histrytable, $history_stage);
                                                }
                                                
 
                                                ?>
                                            <!-- 05/12/2026 end sailesh -->
                                                <th class="text-center"> Operations </th>
                                            </tr>
                                        </thead>
                                        <?php

                                        if (isset($_GET['emp_type']) && $_GET['emp_type'] == 'approve') {
                                            $result = "SELECT x.*, y.`companynm`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname` FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`is_renew` = '0' AND x.`ent_status` = '1'";
                                        } else if ($_GET['emp_type'] == 'pending') {
                                            $result = "SELECT x.*, y.`companynm`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname` FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`is_renew` = '0' AND (x.`ent_status` = '2' OR x.`ent_status` = '0')";
                                        } else if ($_GET['emp_type'] == 'reject') {
                                            $result = "SELECT x.*, y.`companynm`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname` FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`is_renew` = '0' AND x.`ent_status` = '6'";
                                        } else if ($_GET['emp_type'] == 'hold') {
                                            $result = "SELECT x.*, y.`companynm`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname`,h.parent_id as foreingid, h.approve_status, h.created_by as hc_by FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` LEFT JOIN `rent_details_approval_history` h ON x.`id` = h.`parent_id` WHERE x.`is_renew` = '0' AND x.`ent_status` = '4' AND h.approve_status = '4' AND h.created_by ='" . $sessionid . " ' ";
                                        } else if ($_GET['emp_type'] == 'recheck') {
                                            $result = "SELECT x.*, y.`companynm`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname` FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`is_renew` = '0' AND x.`ent_status` = '3'";
                                        } else if ($_GET['emp_type'] == 'renew') {
                                            $result = "SELECT x.*, y.`companynm`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname` FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE (x.`rent_end_dt` < CURDATE() OR x.`rent_end_dt` BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 60 DAY)) AND x.`is_renew` = '0' AND x.`ent_status` = '1'";
                                        } else {
                                            $result = "SELECT x.*, y.`companynm`, z.`organisation`, a.`pname`, b.`spname`, c.`fullname` FROM `rent_entry_details` x LEFT JOIN `prj_creditor` y ON x.`owner_id` = y.`id` LEFT JOIN `prj_organisation` z ON x.`org_id` = z.`id` LEFT JOIN `prj_project` a ON x.`prj_id` = a.`id` LEFT JOIN `prj_subproject` b ON x.`sp_id` = b.`id` LEFT JOIN `mstr_emp` c ON x.`created_by` = c.`id` WHERE x.`is_renew` = '0' ";
                                        }
                                        ?>

                                        <tbody>

                                        </tbody>
                                    </table>
                                </div>
                                <div id="rows_count" class="mt-2"></div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>
<?php include("includes/validationfunction.php"); ?>
<script type="text/javascript">
    $(document).ready(function() {
        var max_fields = 7; //Maximum input boxes allowed
        var wrapper = $(".input_fields_wrap_tc10"); //Fields wrapper
        var add_button = $(".add_field_button_tc10"); //Add button ID
        var x = 1; //initlal text box count
        $(add_button).click(function(e) { //on add input button click
            e.preventDefault();
            if (x < max_fields) { //max input box allowed
                x++; //text box increment
                $(wrapper).append('<div class="col-lg-12 col-md-6 col-sm-6 col-xs-12" id="append10"><div class="col-lg-8 col-md-6 col-sm-6 col-xs-12"><div class="form-group"><input type="text" class="form-control" name="terms_cond10[]" id="terms_cond10' + x + '" value="" placeholder="Enter Terms and Conditions"></div></div><button type="button" class="btn btn-danger btn-xs remove_tc10" style="margin-top:3px;">X</button></div></div></div>'); //add input box
            }
        });
        $(wrapper).on("click", ".remove_tc10", function(e) { //user click on remove text
            e.preventDefault();
            $(this).closest('#append10').remove();
            x--;
        })
    });
</script>
<script type="text/javascript">
    function updateStatusActive(id, status) {
        if ($('#currentstatus').val() == '') {
            var currentstatus = 10;
        } else {
            var currentstatus = $('#currentstatus').val();
        }
        var id = id;
        var status = status;
        var from_date = $('#from_date').val();
        var to_date = $('#to_date').val();
        var rntcd = $('#rntcd').val();
        var rntrt = $('#rntrt').val();
        var owner_id = $('#owner_id').val();
        var org = $('#org').val();
        var projectnm = $('#projectnm').val();
        var subproject = $('#subproject').val();
        $.ajax({
            url: "changestatusajax.php",
            data: {
                action: "updaterentdtls",
                id: id,
                status: status
            },
            type: 'POST',
            success: function(data) {
                location.reload();
            }
        });
    }
</script>
<script>
    $("#projectnm").change(function() {
        var projectnm = $("#projectnm").val();
        if (projectnm != '') {
            $.ajax({
                url: "sbprojectnm.php",
                data: {
                    pnm: projectnm
                },
                type: 'POST',
                success: function(hulk) {
                    var pd = $.trim(hulk);
                    $("#subprojectid").html(pd);
                }
            });
        }
    })

    function handleDateSelection() {
        var startDate = document.getElementById("from_date").value;
        var endDate = document.getElementById("to_date").value;
        load_data('', 0);
    }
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

    function load_data(current, start) {
        var limit = $('#maxRows').val();
        $('#pro_id td, #pro_id th').show();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);

        var pgNm = "mng_rent_dtls";
        var emp_type = $('#emp_type').val();
        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }
        var query = "<?php echo $result; ?>";

        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var rntcd = $('#rntcd').val();
        var rntrt = $('#rntrt').val();
        var owner_id = $('#owner_id').val();
        var org = $('#org').val();
        var projectnm = $('#projectnm').val();
        var subproject = $('#subprojectid').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`rent_start_dt` AS DATE) >= '" + fdt + "' AND CAST(x.`rent_end_dt` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`rent_start_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`rent_end_dt` = '" + tdt + "'";
        }
        if (owner_id != '') {
            query += " AND y.`companynm`= '" + owner_id + "'";
        }
        if (rntcd != '') {
            query += " AND x.`rent_code`= '" + rntcd + "'";
        }
        if (rntrt != '') {
            query += " AND x.`rent_rate`= '" + rntrt + "'";
        }
        if (org != '') {
            query += " AND z.`organisation`= '" + org + "'";
        }
        if (projectnm != '') {
            query += " AND a.`pname`= '" + projectnm + "'";
        }
        if (subproject != '') {
            query += " AND b.`spname`= '" + subproject + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`rent_end_dt` LIKE '%" + altbsurch + "%' OR y.`companynm` LIKE '%" + altbsurch + "%' OR x.`rent_code` LIKE '%" + altbsurch + "%' OR x.`rent_rate` LIKE '%" + altbsurch + "%' OR z.`organisation` LIKE '%" + altbsurch + "%' OR a.`pname` LIKE '%" + altbsurch + "%' OR b.`spname` LIKE '%" + altbsurch + "%' )";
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
            if (emp_type == "hold") {
                sortby = " GROUP BY x.`id` ORDER BY x.`id` DESC";
            } else if (emp_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }

        if (field == 'rntcd') {
            query += " ORDER BY x.`rent_code`";
        }
        if (field == 'rntrt') {
            query += " ORDER BY x.`rent_rate`";
        }
        if (field == 'ownerid') {
            query += " ORDER BY y.`companynm`";
        }
        if (field == 'org_id') {
            query += " ORDER BY z.`organisation`";
        }
        if (field == 'prj_id') {
            query += " ORDER BY a.`pname`";
        }
        if (field == 'sp_id') {
            query += " ORDER BY b.`spname`";
        }
        if (field == 'st_dt') {
            query += " ORDER BY x.`rent_start_dt`";
        }
        if (field == 'end_dt') {
            query += " ORDER BY x.`rent_end_dt`";
        }
        if (field == 'crt_on') {
            query += " ORDER BY x.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY c.`fullname`";
        }

        query += sortby;
        //alert(query);
        $.ajax({
            url: "get_rent_table_data.php",
            method: "POST",
            data: {
                query: query,
                page: current,
                limit: limit,
                pageName: pgNm,
                start: start,
                emp_type: emp_type
            },
            beforeSend: function() {
                $('tbody').html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>');
            },
            success: function(data) {

                var obj = jQuery.parseJSON(data);
                console.log(obj['tbl']);
                $('tbody').html(obj['tbl']);
                $('#rows_count').html(obj['pgHtml']);
            }
        })
    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current,0);
    }
    $(document).ready(function() {
        load_data('',0);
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
</script>

<script>
    var tabtype = "<?php echo isset($_GET['emp_type']) ? $_GET['emp_type'] : ''; ?>";
    if (tabtype == "") {
        tabtype = 'all'
    }

    function tabfunction(val) {
        var tabvalue = val;
        sessionStorage.setItem('current_status', tabvalue);
    }

    function downloadexcel() {
        var emp_type = $('#emp_type').val();
        var query = "<?php echo $result; ?>";
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var rntcd = $('#rntcd').val();
        var rntrt = $('#rntrt').val();
        var owner_id = $('#owner_id').val();
        var org = $('#org').val();
        var projectnm = $('#projectnm').val();
        var subproject = $('#subprojectid').val();
        var altbsurch = $('#altbsurch').val();
        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`rent_start_dt` AS DATE) >= '" + fdt + "' AND CAST(x.`rent_end_dt` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`rent_start_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`rent_end_dt` = '" + tdt + "'";
        }
        if (owner_id != '') {
            query += " AND y.`companynm`= '" + owner_id + "'";
        }
        if (rntcd != '') {
            query += " AND x.`rent_code`= '" + rntcd + "'";
        }
        if (rntrt != '') {
            query += " AND x.`rent_rate`= '" + rntrt + "'";
        }
        if (org != '') {
            query += " AND z.`organisation`= '" + org + "'";
        }
        if (projectnm != '') {
            query += " AND a.`pname`= '" + projectnm + "'";
        }
        if (subproject != '') {
            query += " AND b.`spname`= '" + subproject + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`rent_end_dt` LIKE '%" + altbsurch + "%' OR y.`companynm` LIKE '%" + altbsurch + "%' OR x.`rent_code` LIKE '%" + altbsurch + "%' OR x.`rent_rate` LIKE '%" + altbsurch + "%' OR z.`organisation` LIKE '%" + altbsurch + "%' OR a.`pname` LIKE '%" + altbsurch + "%' OR b.`spname` LIKE '%" + altbsurch + "%' )";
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
            if (emp_type == "hold") {
                sortby = " GROUP BY x.`id` ORDER BY x.`id` DESC";
            } else if (emp_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }

        if (field == 'rntcd') {
            query += " ORDER BY x.`rent_code`";
        }
        if (field == 'rntrt') {
            query += " ORDER BY x.`rent_rate`";
        }
        if (field == 'ownerid') {
            query += " ORDER BY y.`companynm`";
        }
        if (field == 'org_id') {
            query += " ORDER BY z.`organisation`";
        }
        if (field == 'prj_id') {
            query += " ORDER BY a.`pname`";
        }
        if (field == 'sp_id') {
            query += " ORDER BY b.`spname`";
        }
        if (field == 'st_dt') {
            query += " ORDER BY x.`rent_start_dt`";
        }
        if (field == 'end_dt') {
            query += " ORDER BY x.`rent_end_dt`";
        }
        if (field == 'crt_on') {
            query += " ORDER BY x.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY c.`fullname`";
        }
        query += sortby;
        //alert(query);
        window.location.replace("<?php echo SITE_URL; ?>/basic/rent/panel/mngrentdtls_list_excel.php?query=" + query);
        allActivity("Download File");
    }

    function downloadexcel_all() {
        var emp_type = $('#emp_type').val();
        var query = "<?php echo $result; ?>";
        var fdt = $('#from_date').val();
        var tdt = $('#to_date').val();
        var rntcd = $('#rntcd').val();
        var rntrt = $('#rntrt').val();
        var owner_id = $('#owner_id').val();
        var org = $('#org').val();
        var projectnm = $('#projectnm').val();
        var subproject = $('#subprojectid').val();
        var altbsurch = $('#altbsurch').val();

        if (fdt != '' && tdt != '') {
            query += " AND CAST(x.`rent_start_dt` AS DATE) >= '" + fdt + "' AND CAST(x.`rent_end_dt` AS DATE) <= '" + tdt + "'";
        } else if (fdt != '') {
            query += " AND x.`rent_start_dt` = '" + fdt + "'";
        } else if (tdt != '') {
            query += " AND x.`rent_end_dt` = '" + tdt + "'";
        }
        if (owner_id != '') {
            query += " AND y.`companynm`= '" + owner_id + "'";
        }
        if (rntcd != '') {
            query += " AND x.`rent_code`= '" + rntcd + "'";
        }
        if (rntrt != '') {
            query += " AND x.`rent_rate`= '" + rntrt + "'";
        }
        if (org != '') {
            query += " AND z.`organisation`= '" + org + "'";
        }
        if (projectnm != '') {
            query += " AND a.`pname`= '" + projectnm + "'";
        }
        if (subproject != '') {
            query += " AND b.`spname`= '" + subproject + "'";
        }
        if (altbsurch != '') {
            query += " AND (x.`rent_end_dt` LIKE '%" + altbsurch + "%' OR y.`companynm` LIKE '%" + altbsurch + "%' OR x.`rent_code` LIKE '%" + altbsurch + "%' OR x.`rent_rate` LIKE '%" + altbsurch + "%' OR z.`organisation` LIKE '%" + altbsurch + "%' OR a.`pname` LIKE '%" + altbsurch + "%' OR b.`spname` LIKE '%" + altbsurch + "%' )";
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
            if (emp_type == "hold") {
                sortby = " GROUP BY x.`id` ORDER BY x.`id` DESC";
            } else if (emp_type == "pending") {
                sortby = " ORDER BY x.`id` DESC";
            } else {
                sortby = " ORDER BY x.`id` DESC";
            }
        }

        if (field == 'rntcd') {
            query += " ORDER BY x.`rent_code`";
        }
        if (field == 'rntrt') {
            query += " ORDER BY x.`rent_rate`";
        }
        if (field == 'ownerid') {
            query += " ORDER BY y.`companynm`";
        }
        if (field == 'org_id') {
            query += " ORDER BY z.`organisation`";
        }
        if (field == 'prj_id') {
            query += " ORDER BY a.`pname`";
        }
        if (field == 'sp_id') {
            query += " ORDER BY b.`spname`";
        }
        if (field == 'st_dt') {
            query += " ORDER BY x.`rent_start_dt`";
        }
        if (field == 'end_dt') {
            query += " ORDER BY x.`rent_end_dt`";
        }
        if (field == 'crt_on') {
            query += " ORDER BY x.`created_on`";
        }
        if (field == 'fullname') {
            query += " ORDER BY c.`fullname`";
        }
        query += sortby;
        //alert(query);
        window.location.replace("<?php echo SITE_URL; ?>/basic/rent/panel/mngrentdtls_all_excel.php?query=" + query);
        allActivity("Download File");
    }
</script>

<script>
    var x = 1;

    function Ad_field() {
        //x = $("#rmve"+x).val();
        x++;
        $('#nw_tbl > tbody:last-child').append(

            '<tr id="rmv' + x + '">' // need to change closing tag to an opening `<tr>` tag.

            +
            '<td colspan="11"><input type="text" name="terms_condtn[]" id="terms_condtn" placeholder="Terms & Conditions" autocomplete="off" class="form-control" value="" required></td>'

            +
            '<td> <button type="button" class="btn btn-danger btn-xs"  onclick= "rmv_field(' + x + ')"><strong>X</strong></button></td>' +
            '</tr>');
    }

    function rmv_field(y) {
        $("#rmv" + y).remove();
    }
</script>
<script>
    // Success message
    <?php if(isset($_SESSION['msg'])): ?>
        swal({
            title: "Success",
            text: "<?php echo $_SESSION['msg']; ?>",
            icon: "success",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['msg']); ?> 
        });
    <?php endif; ?>

    // Error message
    <?php if(isset($_SESSION['errmsg'])): ?>
        swal({
            title: "Error",
            text: "<?php echo $_SESSION['errmsg']; ?>",
            icon: "error",
            button: "OK",
        }).then(() => {
            <?php unset($_SESSION['errmsg']); ?>
        });
    <?php endif; ?>
    
      var module          = "Rent";
      var sub_module      = "Rent Details";
      var sub_sub_module  = "";
      var sub_sub_module2 = "";
      var sessionid       = "<?php echo $_SESSION['ERP_SESS_ID']; ?>";
      var ip_address      = "<?php echo $_SERVER['REMOTE_ADDR']; ?>";
      var module_dtls     = "rent/panel/mng_rent_dtls.php";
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
          success: function (response) {
            console.log('All Activity logged:', response);
          },
          error: function (xhr, status, error) {
            console.error('Error in All Activity AJAX request:', error);
          }
        });
    }
    
    
    function showModalFieldError($form, fieldId, message) {
        $form.find("#" + fieldId + "msg").html(message);
        $form.find("#error" + fieldId).show().delay(6000).fadeOut();
        $form.find("#" + fieldId).css("border", "1px solid #ec1313");
    }

    $(document).on("change", "#newModalForm #rent_start_dt, #newModalForm #rent_end_dt, #newModalForm #pymnt_dt", function() {
        var $form = $(this).closest("form");
        var id = $(this).attr("id");
        $form.find("#" + id).css("border", "");
        $form.find("#error" + id).hide();

        var pay_mode      = $.trim($form.find("#pay_mode").val() || "");
        var rent_start_dt = $.trim($form.find("#rent_start_dt").val() || "");
        var rent_end_dt   = $.trim($form.find("#rent_end_dt").val() || "");
        var pymnt_dt      = $.trim($form.find("#pymnt_dt").val() || "");
        var todayStr      = RentDateValidator.getTodayYmd();

        if (id === "rent_start_dt" && rent_start_dt !== "") {
            var s = RentDateValidator.parseYmd(rent_start_dt);
            if (!s) {
                showModalFieldError($form, "rent_start_dt", "! Invalid Rent Start Date format (YYYY-MM-DD).");
                return;
            }
        }
        if ((id === "rent_start_dt" || id === "rent_end_dt") && rent_end_dt !== "") {
            var e = RentDateValidator.parseYmd(rent_end_dt);
            var t2 = RentDateValidator.parseYmd(todayStr);
            if (!e) {
                showModalFieldError($form, "rent_end_dt", "! Invalid Rent End Date format (YYYY-MM-DD).");
                return;
            }
            if (e < t2) {
                showModalFieldError($form, "rent_end_dt", "! Rent End Date cannot be in the past.");
                return;
            }
            if (rent_start_dt !== "" && rent_start_dt >= rent_end_dt) {
                showModalFieldError($form, "rent_end_dt", "! Rent End Date must be after Rent Start Date.");
                return;
            }
        }
        if (pymnt_dt !== "" && rent_start_dt !== "" && rent_end_dt !== "") {
            var dateErr = RentDateValidator.validate({
                rentStartDt: rent_start_dt,
                rentEndDt: rent_end_dt,
                pymntDt: pymnt_dt,
                payMode: pay_mode
            });
            if (dateErr) {
                showModalFieldError($form, dateErr.field, dateErr.message);
            }
        }
    });

    $(document).on("click", "#rentdtls", function(e) {
        var $form = $(this).closest("form");
        $form.find("#rent_start_dt, #rent_end_dt, #pymnt_dt").css("border", "");
        $form.find("#errorrent_start_dt, #errorrent_end_dt, #errorpymnt_dt").hide();

        var pay_mode      = $.trim($form.find("#pay_mode").val() || "");
        var rent_start_dt = $.trim($form.find("#rent_start_dt").val() || "");
        var rent_end_dt   = $.trim($form.find("#rent_end_dt").val() || "");
        var pymnt_dt      = $.trim($form.find("#pymnt_dt").val() || "");

        if (pay_mode == "") {
            alert("Please select Payment Mode");
            e.preventDefault();
            return false;
        }

        var dateErr = RentDateValidator.validate({
            rentStartDt: rent_start_dt,
            rentEndDt: rent_end_dt,
            pymntDt: pymnt_dt,
            payMode: pay_mode
        });

        if (dateErr) {
            showModalFieldError($form, dateErr.field, dateErr.message);
            $form.find("#" + dateErr.field).focus();
            e.preventDefault();
            return false;
        }

        return true;
    });
</script>
<?php
function getUserIpAddr(){
  if(!empty($_SERVER['HTTP_CLIENT_IP'])){
        $ip = $_SERVER['HTTP_CLIENT_IP'];
  }elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])){
        $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
  }else{
        $ip = $_SERVER['REMOTE_ADDR'];
  }
  return $ip;
}
?>