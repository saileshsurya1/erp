<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');  // Workflow Notification

include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
require_once('../../../new_header.php');
date_default_timezone_set("Asia/Calcutta"); //- for time zone 

?>
<title> View Cheque Request : Suryam Group</title>
<?php
$menulink_url = 'finance/cheque_Processing/mng_chqRequest/chequeRequest_apvr_List.php';
$menuid       = getMenuById($con, $menulink_url); // provide menu id
$id           = $_GET['id'];
$ip_address   = $_SERVER['REMOTE_ADDR']; //-ip address
$sessionid    = $_SESSION['ERP_SESS_ID']; //-- session id

$query = mysqli_query($con, "SELECT x.*, x.organisation AS orgId, CASE WHEN x.propstyp = '1' THEN s.supplier_name WHEN x.propstyp = '8' THEN v.vendor_name ELSE x.prtyother END AS party_name, m.fullname AS createdNam, CASE WHEN x.organisation IS NULL OR x.organisation = 0 THEN 'NA' ELSE o.organisation END AS organisation, h.dept_name FROM chq_rqentry x LEFT JOIN prj_supplier s ON x.prtynm = s.id AND s.status = '1' LEFT JOIN prj_vendor v ON x.prtynm = v.id AND v.status = '1' LEFT JOIN mstr_emp m ON x.created_by = m.id LEFT JOIN prj_organisation o ON x.organisation = o.id LEFT JOIN hr_department h ON x.dprtmnt = h.id WHERE x.status = '1' AND x.`id`='$id' ");
$fetch = mysqli_fetch_object($query);
$main_id       = $fetch->id;
$entrydate     = ($fetch->entrydate != '') ? date('d-m-Y', strtotime($fetch->entrydate)) : '';
$chquniqnm     = $fetch->chquniqnm;
$orgId         = $fetch->orgId; //-orgnisation id
$organisation  = $fetch->organisation; //-organisation name
$propstyp      = $fetch->propstyp;
$prpsnm        = $fetch->prpsnm;
$party_name    = $fetch->party_name;
$noofchq       = $fetch->noofchq;
$description   = $fetch->descrip;
$dept_name     = $fetch->dept_name;
$atach_img     = $fetch->atach_img;
//--cheque type
$chqtyp        = $fetch->chqtyp;
if ($chqtyp == '1') {
    $chqtypDetail = 'Security Deposit';
} else if ($chqtyp == '2') {
    $chqtypDetail = 'Current Cheque';
} else if ($chqtyp == '3') {
    $chqtypDetail = 'PDC Cheque';
} else {
    $chqtypDetail = $chqtyp;
}
$amount        = $fetch->amount;
$createdNam    = $fetch->createdNam;
$crdt          = $fetch->created_on;
$created_on    = ($crdt != '') ? date('d-m-Y h:i:s A', strtotime($crdt)) : '';
$created_by    = $fetch->created_by;
$aprvl_status  = $fetch->aprvl_status;
$stage_no      = $fetch->stage_no;
$deptid        = getdeptid($con, $created_by); //- dipartment id

if ($propstyp == '1') {
    $purpose =  "SUPPLY";
    //$suplier_Id = $fetch->prtynm; //--Supplier Id
} else {
    //$suplier_Id    = ''; //--Supplier Id
    if ($prpsnm == 0) {
        $purpose = "OTHERS(SPECIFY DETAILS)";
    } else if ($prpsnm == 2) {
        $purpose = "Insurance";
    } else if ($prpsnm == 3) {
        $purpose = "Finance";
    } else if ($prpsnm == 4) {
        $purpose = "New account Opening";
    } else if ($prpsnm == 5) {
        $purpose = "For Unsecured Loan";
    } else if ($prpsnm == 6) {
        $purpose = "DD";
    } else if ($prpsnm == 7) {
        $purpose = "FD";
    } else if ($prpsnm == 8) {
        $purpose = "Vendor";
    } else if ($prpsnm == 9) {
        $purpose = "Transporter";
    } else if ($prpsnm == 10) {
        $purpose = "Employee";
    }
}

//$suplier_Id = ($propstyp == '1') ? $fetch->prtynm : '';
$suplier_Id = ($propstyp == '1' || $propstyp == '8') ? $fetch->prtynm : '';
//--foject and sub project id
$test = "SELECT CASE 
            WHEN x.`prjct` = 0 AND x.`propstyp` IN ('1','8') THEN 
                (SELECT GROUP_CONCAT(y.`pname` ORDER BY y.`pname` ASC SEPARATOR ', ') 
                    FROM `chq_rqentry_apnd` a 
                    JOIN `prj_project` y ON a.`project` = y.`id` 
                    WHERE a.`chq_rqentryid` = x.`id`)
            WHEN x.`prjct` != 0 THEN p.`pname`
            WHEN x.`propstyp` NOT IN ('1','8') AND x.`prjct` IS NULL THEN 'NA'
        END AS `project_names`, 
        CASE 
            WHEN x.`prjct` != 0 THEN p.`id` 
            WHEN x.`prjct` = 0 AND x.`propstyp` IN ('1','8') THEN 
                (SELECT GROUP_CONCAT(y.`id` ORDER BY y.`pname` ASC SEPARATOR ', ') 
                FROM `chq_rqentry_apnd` a 
                JOIN `prj_project` y ON a.`project` = y.`id` 
                WHERE a.`chq_rqentryid` = x.`id`)
            ELSE NULL 
        END AS `project_id`, 
        CASE 
            WHEN x.`propstyp` IN ('1','8') THEN 
                (SELECT GROUP_CONCAT(s.`id` ORDER BY s.`spname` ASC SEPARATOR ', ') 
                FROM `chq_rqentry_apnd` b 
                JOIN `prj_subproject` s ON b.`subprjId` = s.`id` 
                WHERE b.`chq_rqentryid` = x.`id`)
            WHEN x.`subprjct` != 0 AND x.`subprjct` IS NOT NULL THEN sp.`id`
            ELSE NULL 
        END AS `subproject_id`,
        CASE 
            WHEN x.`propstyp` IN ('1','8') THEN 
                (SELECT GROUP_CONCAT(s.`spname` ORDER BY s.`spname` ASC SEPARATOR ', ') 
                    FROM `chq_rqentry_apnd` b 
                    JOIN `prj_subproject` s ON b.`subprjId` = s.`id` 
                    WHERE b.`chq_rqentryid` = x.`id`)
            WHEN x.`subprjct` != 0 OR x.`subprjct` IS NOT NULL THEN sp.`spname`
        END AS `Subproject_names`
    FROM `chq_rqentry` x
    LEFT JOIN `prj_project` p ON x.`prjct` = p.`id`
    LEFT JOIN `prj_subproject` sp ON x.`subprjct` = sp.`id`   
    WHERE x.`status` = '1' AND x.`id`='$id' ";
$qry = mysqli_query($con, $test);
$ftch_p_s = mysqli_fetch_object($qry);

?>
<style>
    .table-container {
        max-height: 417px;
        overflow-y: auto;
        border: 1px solid #ccc;
    }

    /* Sticky header fix */
    .table-container thead th {
        position: sticky;
        top: 0;
        z-index: 999;
        /* must be high enough */
        background: #d4edda;
        color: #000;
        border: 1px solid #ccc;
        white-space: nowrap;
        text-align: left;
    }
</style>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center"><b>View Cheque Request Details</b>
                    <span class="pull-right list_icon">
                        <a href="#" onclick="javascript:location.href = document.referrer; return false;"><i class="fa-2x fa-duotone fa-square-left"></i></a>
                    </span>
                </h4>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class=" col-lg-3 col-md-3 col-sm-3 col-xs-12 panel-title pull-right p-0">
                    <div class="list_icon text-right mr-1">
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(1)" id="datapdfformat" title="" data-original-title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" onclick="get_excelpdf(2)" title="" data-original-title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                    </div>
                </div>
                <h5 class="fw-bolder border-bottom">Basic Info:</h5>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="panel-body p-2">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Date : </label>
                                <?php echo $entrydate; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Cheque Reference Number : </label>
                                <?php echo $chquniqnm; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Entered By : </label>
                                <?php echo $createdNam; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Purpose : </label>
                                <?php echo $purpose; ?>
                            </div>
                        </div>
                        <?php
                        if ($propstyp != '1' && $propstyp != '8') {
                        ?>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Other Purpose :</label>
                                    <?php echo $fetch->prpsother; ?>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Party :</label>
                                <?php
                                echo $party_name;
                                // if($propstyp!='1'){
                                //     echo $fetch->prtyother;
                                // }else{ 
                                //     $splrqr = mysqli_query($con, "SELECT * FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                                //     $fthsplr = mysqli_fetch_object($splrqr);
                                //     echo $fthsplr->supplier_name;
                                // } 
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Organisation :</label>
                                <?php echo $organisation; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Amount :</label>
                                <?php //echo $fetch->amount; 
                                ?>
                                <b><?php echo $amount; ?></b>
                                <b style="color:red;">(<?php echo AmountInWords($amount); ?> Only)</b>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Number of Cheques :</label>
                                <?php echo $noofchq; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Cheque Type: </label>
                                <?php echo $chqtypDetail; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Department: </label>
                                <?php echo $dept_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Cheque Description: </label>
                                <?php echo $description; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Party Credit Limit: </label>
                                <?php echo $fetch->crlim; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Party Debit/Credit Balance: </label>
                                <?php
                                $drCr_blnc_amnt = $fetch->dcbal;
                                if ($drCr_blnc_amnt < 0) {
                                    echo '<span style="color:red;">' . number_format(abs($drCr_blnc_amnt), 4) . ' Dr</span>';
                                } else {
                                    echo '<span style="color:green;">' . number_format($drCr_blnc_amnt, 4) . ' Cr</span>';
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Party Inprocess Amount: </label>
                                <?php echo $fetch->inprcsAmntS; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Party Balance : </label>
                                <?php
                                $blnc_amnt = $fetch->blncAmntSuplr;
                                if ($blnc_amnt < 0) {
                                    echo '<span style="color:red;">' . number_format(abs($blnc_amnt), 4) . ' Dr</span>';
                                } else {
                                    echo '<span style="color:green;">' . number_format($blnc_amnt, 4) . ' Cr</span>';
                                }
                                ?>
                            </div>
                        </div>
                        <!--------- Project Credit Limit Start--------->
                        <?php
                        if ($propstyp == '1' || $propstyp == '8') {
                        ?>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Project value: </label>
                                    <?php echo $fetch->prj_value_amnt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Project Credit Limit: </label>
                                    <?php echo $fetch->prj_credit_lmt_amnt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Project Debit/Credit Balance: </label>
                                    <?php
                                    $prj_drCr_blnc_amnt = $fetch->prj_drCr_blnc_amnt;
                                    if ($prj_drCr_blnc_amnt < 0) {
                                        echo '<span style="color:red;">' . number_format(abs($prj_drCr_blnc_amnt), 4) . ' Dr</span>';
                                    } else {
                                        echo '<span style="color:green;">' . number_format($prj_drCr_blnc_amnt, 4) . ' Cr</span>';
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Project Inprocess Amount: </label>
                                    <?php echo $fetch->prj_inprcs_amnt; ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Project Balance : </label>
                                    <?php
                                    $prj_blnc_amnt = $fetch->prj_blnc_amnt;
                                    if ($prj_blnc_amnt < 0) {
                                        echo '<span style="color:red;">' . number_format(abs($prj_blnc_amnt), 4) . ' Dr</span>';
                                    } else {
                                        echo '<span style="color:green;">' . number_format($prj_blnc_amnt, 4) . ' Cr</span>';
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                        <!--------- Project Credit Limit End--------->
                        <?php
                        if ($prpsnm != 1 && $prpsnm != 8) {
                        ?>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Project: </label>
                                    <?php
                                    if ($fetch->prjct != '' && $fetch->prjct != 0) {
                                        $prjnm = mysqli_query($con, "SELECT `pname` FROM prj_project WHERE id='$fetch->prjct'");
                                        $prjdetl = mysqli_fetch_object($prjnm);
                                        echo $prjdetl->pname;
                                    } else {
                                        echo '<span style="color:red">NA</span>';
                                    }
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Sub Project: </label>
                                    <?php
                                    if ($fetch->subprjct != '' && $fetch->subprjct != 0) {
                                        $sprjnm = mysqli_query($con, "SELECT `spname` FROM prj_subproject WHERE id='$fetch->subprjct'");
                                        $sprjdetl = mysqli_fetch_object($sprjnm);
                                        echo $sprjdetl->spname;
                                    } else {
                                        echo '<span style="color:red">NA</span>';
                                    }
                                    ?>
                                </div>
                            </div>
                        <?php
                        } ?>
                        <?php
                        if ($atach_img != '') {
                        ?>
                            <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Attachment: </label>
                                    <strong>
                                        <?php
                                        $supported_img = array(
                                            'gif',
                                            'jpeg',
                                            'jpg',
                                            'png'
                                        );

                                        $img_file_name = $atach_img;
                                        $ext = strtolower(pathinfo($img_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                        if (in_array($ext, $supported_img)) {
                                            echo '<div class="form-group mb-0" id="imgDiv">
                                                <img src="cheque_requst_attachmt/' . $atach_img . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                        } else {
                                            echo '<div class="form-group mb-0"><a href="cheque_requst_attachmt/' . $atach_img . '" target="_blank">
                                                <img src="pdf_or_excel.png" width="100" height="100" style="margin:0px"> </a>
                                                </div>';
                                        }
                                        ?>
                                    </strong>
                                </div>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                    <!--------Cheque Entry Details Start----------->
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <?php
                        if ($propstyp == '1') {
                        ?>
                            <div class="col-lg-6 col-0">
                                <a href="javascript:void(0);" id="toggleLink" onclick="toggleDetails('Get_supplier_based_dtls.php', {type: 'supplier', supplier_id: '<?php echo $suplier_Id; ?>'});">
                                    <h3>Click On Supplier Based Details <i class="fas fa-hand-point-left"></i></h3>
                                </a>
                            </div>
                        <?php
                        } else if ($propstyp == '8') {
                        ?>
                            <div class="col-lg-6 col-0">
                                <a href="javascript:void(0);" id="toggleLink" onclick="toggleDetails('Get_vendor_based_dtls.php', {type: 'vendor', vendor_id: '<?php echo $suplier_Id; ?>'});">
                                    <h3>Click On Vendor Based Details <i class="fas fa-hand-point-left"></i></h3>
                                </a>
                            </div>
                        <?php
                        } else {
                        ?>
                            <div class="col-lg-6 col-0">
                                <a href="javascript:void(0);" id="toggleLink" onclick="toggleDetails('Get_cheque_entry_dtls.php', {type: 'request', reqst_id: '<?php echo $id; ?>'});">
                                    <h3>Click On Cheque Request Details <i class="fas fa-hand-point-left"></i></h3>
                                </a>
                            </div>
                        <?php
                        }
                        ?>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div id="chequeDetails" style="display:none; margin-top:20px;"></div>
                    </div>
                    <!--------Cheque Entry Details End------------->
                    <!--------------CHEQUE REQUEST POPUP START-------------------->
                    <?php

                    if ($fetch->propstyp == '1') {
                        $splrqrId = mysqli_query($con, "SELECT id,supplier_name FROM `prj_supplier` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                        $fthsplrId = mysqli_fetch_object($splrqrId);
                        $splirID = $fthsplrId->id;
                    ?>
                        <div class="col-lg-12">
                            <input type="hidden" name="splrnm" id="splrnm" value="<?php echo $splirID; ?>">
                            <div class="float-left">
                                <h5><b>Current Ledger Of Supplier:-</b></h5>
                            </div>
                            <table class="table table-bordered">
                                <tr>
                                    <th style="background-color: #adf0d8;">Supplier Credit Limit</th>
                                    <th style="background-color: #adf0d8;">Supplier Debit/Credit Balance :</th>
                                    <th style="background-color: #adf0d8;">Inprocess Amount (Supplier Wise):</th>
                                    <th style="background-color: #adf0d8;">Balance (Supplier) :</th>
                                </tr>
                                <tr>
                                    <td>
                                        <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                        <input type="text" class="form-control" name="crlim" id="crlim" value="<?php //if(isset($_GET['prid'])) { echo $srow->crlim; } 
                                                                                                                ?>" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal_dtls1" onclick="detialmodels(1, 'suplrCreditLimit_dtls')">
                                        <input type="hidden" class="form-control" name="Suplrcrlim" id="Suplrcrlim" value="<?php //if(isset($_GET['prid'])) { echo $srow->crlim; } 
                                                                                                                            ?>" placeholder="0.00" autocomplete="off" readonly>
                                        <input type="hidden" class="form-control" name="suplr_ovralid" id="suplr_ovralid" readonly>
                                    </td>
                                    <td>
                                        <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                        <input type="text" class="form-control" name="dcbal" id="dcbal" value="<?php //if(isset($_GET['prid'])) { echo $srow->dcbal; } 
                                                                                                                ?>" data-toggle="modal" data-target="#myModal" placeholder="0.00" autocomplete="off" readonly onclick="showSupplierledger()">
                                        <input type="hidden" class="form-control" name="suplr_dcbal" id="suplr_dcbal" value="<? php // if(isset($_GET['prid'])) { echo $srow->dcbal; } 
                                                                                                                                ?>" placeholder="0.00" autocomplete="off" readonly>
                                    </td>
                                    <td>
                                        <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                        <input type="text" class="form-control" name="inprocessAmntS" id="inprocessAmntS" onclick="detialmodels(3, 'detailsView')" data-toggle="modal" data-target="#myModal_dtls1" placeholder="0.00" autocomplete="off" readonly>
                                        <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="approved but not paied" readonly>
                                        <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                                        <input type="hidden" name="bankimport" id="bankimport" value="" class="form-control">
                                        <input type="hidden" name="inpamS" id="inpamS" value="" class="form-control">
                                        <input type="hidden" name="chqReqapvednotcncl" id="chqReqapvednotcncl" value="" class="form-control">
                                    </td>
                                    <td>
                                        <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                        <input type="text" class="form-control" name="balnceAmntSuplr" id="balnceAmntSuplr" value="<?php //if(isset($_GET['prid'])) { echo $srow->dcbal; } 
                                                                                                                                    ?>" placeholder="0.00" autocomplete="off" readonly>
                                    </td>
                                </tr>
                        </div>
                        <script>
                            $(document).ready(function() {
                                //$('#splrnm').change(function() {
                                //Reset();
                                suplr_amountFun();
                                getCrPrj();
                                //});
                            });

                            function suplr_amountFun() {
                                var suplr_id = $("#splrnm").val();
                                //alert(suplr_id);
                                if (suplr_id != '') {
                                    $.ajax({
                                        url: "cheque_Reqst_creditDebit/suplr_relateAll_data.php",
                                        data: {
                                            action: "suplrAmountdtls",
                                            suplr_id: suplr_id
                                        },
                                        type: "POST",
                                        success: function(response) {
                                            var data = JSON.parse(response);
                                            var suplr_dr_crVal1 = data.suplr_dr_crVal1;
                                            var suplr_dr_crVal2 = data.suplr_dr_crVal2;
                                            $('#dcbal').val(suplr_dr_crVal1);
                                            $('#suplr_dcbal').val(suplr_dr_crVal2);
                                            $('#inprocessAmntS').val(data.inprocessAmntS);
                                            $('#inpamS').val(data.inprocessAmntS);
                                            $('#pendingtoAsign').val(data.totpendingtoAsign);
                                            $('#bankimport').val(data.penToBankingImport); //- total approved payment assign
                                            $('#pendingtoApprove').val(data.pendingtoApprove);
                                            $('#chqReqapvednotcncl').val(data.chqReqapvednotcncl);

                                            var x = parseFloat($("#Suplrcrlim").val().replace(/,/g, '')) || 0;
                                            var y = parseFloat($("#suplr_dcbal").val().replace(/,/g, '')) || 0;
                                            var z = parseFloat($("#inpamS").val().replace(/,/g, '')) || 0;
                                            //alert (z);
                                            var balnceAmntSuplr = x + y - z;
                                            balnceAmntSuplr = balnceAmntSuplr.toFixed(2);
                                            $("#balnceAmntSuplr").val(balnceAmntSuplr);
                                        }
                                    });
                                }
                            }
                        </script>
                        <!---get suplier debit credit balance ---->
                        <script>
                            function showSupplierledger() {
                                var splrnm_id = $("#splrnm").val();
                                //alert(splrnm_id);
                                $.ajax({
                                    url: "cheque_Reqst_creditDebit/suplr_relateAll_data.php",
                                    type: "POST",
                                    data: {
                                        action: "showsupplierledgerstmt",
                                        cust_id: splrnm_id,
                                    },
                                    success: function(res) {
                                        $(".modal-title").html("Supplier Ledger Statement");
                                        $(".modal-body").html(res);
                                    }
                                });
                            }
                        </script>
                        <script>
                            //Get Cr Limit & Project As Per Supplier Selection  old
                            function getCrPrj() {
                                var splrid = $("#splrnm").val();
                                if (splrid != "") {
                                    $.ajax({
                                        url: "cheque_Reqst_creditDebit/get_splrcrlmt_prj.php",
                                        data: {
                                            sup_id: splrid
                                        },
                                        type: 'POST',
                                        success: function(response) {
                                            var res = JSON.parse(response);
                                            var suplramnt = res.suplramntcrltm;
                                            $("#Suplrcrlim").val(res.suplramntcrltm);
                                            suplramnt += ' Cr ';
                                            $("#crlim").val(suplramnt);
                                            $("#suplr_ovralid").val(res.suplr_ovralid);
                                        }
                                    });
                                } else {
                                    $("#crlim").val('');
                                    $("#Suplrcrlim").val('');
                                }
                            }


                            //-- supplier credit limit pupop details
                            function detialmodels(usrtype, clickedInputField) {
                                $("#invdtlmodbdy").html("");
                                $("#invdtlmodhead").html("Supplier Invoice Details");
                                var action = "";
                                var splrnm = $('#splrnm').val();
                                if (clickedInputField == 'detailsView') {
                                    action = "detailsView";
                                    var suplirid = splrnm;
                                    var totl_inpamntS = $('#inpamS').val();
                                    var pendingtoAsign = $('#pendingtoAsign').val();
                                    var pendingtoApprove = $('#pendingtoApprove').val();
                                    var penToBankingImport = $('#bankimport').val();
                                    var chqReqapvednotcncl = $('#chqReqapvednotcncl').val();
                                    $("#invdtlmodhead").html('Tottal Inprocess Amount Details');
                                } else if (clickedInputField == 'suplrCreditLimit_dtls') {
                                    action = "suplrCreditLimit_dtls";
                                    var suplirid = $('#suplr_ovralid').val();
                                    $("#invdtlmodhead").html('Supplier Credit Limit Details');
                                }
                                $.ajax({
                                    url: "cheque_Reqst_creditDebit/suplr_relateAll_data.php",
                                    type: "POST",
                                    data: {
                                        action: action,
                                        suplirid: suplirid,
                                        totl_inpamntS: totl_inpamntS,
                                        usrtype: usrtype,
                                        pendingtoAsign: pendingtoAsign,
                                        pendingtoApprove: pendingtoApprove,
                                        penToBankingImport: penToBankingImport,
                                        chqReqapvednotcncl: chqReqapvednotcncl
                                    },
                                    success: function(res) {
                                        $("#invdtlmodbdy").html(res);
                                    }
                                });
                            }

                            //-- inprocess amount pending for approval
                            function extractDetailsFor_InprocesAmntdtls(usrtype, action, suplir_id) {
                                var amnt = '';
                                $("#invdtlmodhead_dtls").html('Supplier Payment Inprocess Amount Details');
                                if (action == "inprcesAmntAlldetails" && usrtype == "inprocessAmntPending") {
                                    amnt = $('#pendingtoApprove').val();
                                }
                                if (action == "inprcesAmntAllBnkImptdetails" && usrtype == "inprocessAmntBnkImpt") {
                                    amnt = $('#bankimport').val();
                                }
                                if (action == "inprcesAmntAllFinlAsigndetails" && usrtype == "inprocessAmntFinlAsign") {
                                    amnt = $('#pendingtoAsign').val();
                                }
                                $.ajax({
                                    url: "cheque_Reqst_creditDebit/suplr_relateAll_data.php",
                                    type: "POST",
                                    data: {
                                        action: action,
                                        suplir_id: suplir_id,
                                        usrtype: usrtype,
                                        amnt: amnt
                                    },
                                    success: function(res) {
                                        $("#invdtlmodbdy_dtls").html(res);
                                    }
                                });
                            }
                        </script>
                    <?php
                        include("cheque_Reqst_creditDebit/modelsForDetailsViewPage.php");
                    } else if ($fetch->propstyp == '8') {
                            $splrqrId = mysqli_query($con, "SELECT id,vendor_name FROM `prj_vendor` WHERE `status`='1' AND `id`='$fetch->prtynm'");
                            $fthsplrId = mysqli_fetch_object($splrqrId);
                            $splirID = $fthsplrId->id;
                        ?>
                            <div class="col-lg-12">
                                <input type="hidden" name="splrnm" id="splrnm" value="<?php echo $splirID; ?>">
                                <div class="float-left">
                                    <h5><b>Current Ledger Of Vendor:-</b></h5>
                                </div>
                                <table class="table table-bordered">
                                    <tr>
                                        <th style="background-color: #adf0d8;">Vendor Credit Limit</th>
                                        <th style="background-color: #adf0d8;">Vendor Debit/Credit Balance :</th>
                                        <th style="background-color: #adf0d8;">Inprocess Amount (Vendor Wise):</th>
                                        <th style="background-color: #adf0d8;">Balance (Vendor) :</th>
                                    </tr>
                                    <tr>
                                        <td>
                                            <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                            <input type="text" class="form-control" name="crlim" id="crlim" value="<?php //if(isset($_GET['prid'])) { echo $srow->crlim; } 
                                                                                                                    ?>" placeholder="0.00" autocomplete="off" readonly data-toggle="modal" data-target="#myModal_dtls1" onclick="extractDetails(1, 'Vcrlimit')">
                                            <input type="hidden" class="form-control" name="Suplrcrlim" id="Suplrcrlim" value="<?php //if(isset($_GET['prid'])) { echo $srow->crlim; } 
                                                                                                                                ?>" placeholder="0.00" autocomplete="off" readonly>
                                            <input type="hidden" class="form-control" name="suplr_ovralid" id="suplr_ovralid" readonly>
                                        </td>
                                        <td>
                                            <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                            <input type="text" class="form-control" name="dcbal" id="dcbal" value="" data-toggle="modal" data-target="#myModal" placeholder="0.00" autocomplete="off" readonly onclick="showVendorledger()">
                                            <input type="hidden" class="form-control" name="suplr_dcbal" id="suplr_dcbal" value="" placeholder="0.00" autocomplete="off" readonly>
                                        </td>
                                        <td>
                                            <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                            <input type="text" class="form-control" name="inprocessAmntS" id="inprocessAmntS" onclick="ImpsDetailsModal(3, 'vendorWiseDetails')" data-toggle="modal" data-target="#myModal_dtls1" placeholder="0.00" autocomplete="off" readonly>
                                            <input type="hidden" class="form-control" name="pendingtoAsign" id="pendingtoAsign" placeholder="approved but not paied" readonly>
                                            <input type="hidden" class="form-control" name="pendingtoApprove" id="pendingtoApprove" placeholder="Raised  but not approved" readonly>
                                            <input type="hidden" name="bankimport" id="bankimport" value="" class="form-control">
                                            <input type="hidden" name="inpamS" id="inpamS" value="" class="form-control">
                                            <input type="hidden" name="chqReqapvednotcncl" id="chqReqapvednotcncl" value="" class="form-control">
                                        </td>
                                        <td>
                                            <!-- <span class="input-group-addon"><i class="fa fa-rupee"></i></span> -->
                                            <input type="text" class="form-control" name="balnceAmntSuplr" id="balnceAmntSuplr" value="<?php //if(isset($_GET['prid'])) { echo $srow->dcbal; } 
                                                                                                                                        ?>" placeholder="0.00" autocomplete="off" readonly>
                                        </td>
                                    </tr>
                            </div>
                            <script>
                                $(document).ready(function() {
                                    //$('#splrnm').change(function() {
                                    //Reset();
                                    getPartyDtls();
                                    //});
                                });
                            </script>
                            <!---get suplier debit credit balance ---->
                            <script>
                                showVendorledger = function() {
                                    var vnd_id = $('#splrnm').val();
                                    
                                    $("#invdtlmodhead").html("Please Wait for a While...");
                                    $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                    $.ajax({
                                        url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                        type: "POST",
                                        data: {
                                            action: "showvendorledgerstmt",
                                            cust_id: vnd_id,
                                        },
                                        success: function(res) {
                                            $(".modal-title").html("Vendor Ledger Statement");
                                            $(".modal-body").html(res);
                                        }
                                    });
                                };

                                extractDetails = function(usrtype, clickedInputField) {
                                    if (clickedInputField != 'getSubdetails') {
                                        if (window.modalXhr) {
                                            window.modalXhr.abort();
                                        }
                                    } else {
                                        if (window.modalXhr3) {
                                            window.modalXhr3.abort();
                                        }
                                    }
                                    var VendorcrlimitID = $("#suplr_ovralid").val();
                                    var jocrlimid = $("#jocrlimid").val();
                                    var vnd_id = $('#splrnm').val();
                                    var j_o_no = $('#jobodrnum').val();
                                    var p_no = $('#prjnm').val() || $('#prjct').val() || '';
                                    var action = "";
                                    var variable1 = '';
                                    var variable2 = '';
                                    var variable3 = '';
                                    var variable4 = '';
                                    var variable5 = '';
                                    var variable6 = '';
                                    var variable7 = '';
                                    if (clickedInputField != 'getSubdetails') {
                                        $("#invdtlmodhead").html('Your Request is in the way. Please wait....');
                                        $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                    } else {
                                        $("#invdtlmodhead3").html('Your Request is in the way. Please wait....');
                                        $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                    }
                                    if (clickedInputField === 'Vcrlimit') {
                                        action = "crlDtlsSri";
                                        variable1 = VendorcrlimitID;
                                    } else if (clickedInputField === 'invcval') {
                                        action = "vendinvoices";
                                        variable1 = vnd_id;
                                        variable2 = j_o_no;
                                        variable3 = p_no;
                                    } else if (clickedInputField == 'jobCrlimit') {
                                        action = "crlDtlsSri";
                                        variable1 = jocrlimid;
                                    } else if (clickedInputField == 'jobodervalue') {
                                        action = "jobodervalue";
                                        variable1 = vnd_id;
                                        variable2 = j_o_no;
                                    } else if (clickedInputField == 'SubPrjCrlView') {
                                        action = "SubPrjCrlView";
                                        variable1 = $('#SprjCrLId').val();
                                        variable2 = p_no;
                                        variable3 = $('#subprjId1').val();
                                    } else if (clickedInputField == 'sprjDtlsview') {
                                        action = "sprjDtlsview";
                                        variable1 = p_no;
                                        variable3 = $("#totInprcesAmntSubprjwise").val();
                                        variable4 = $("#totPenPayreqSubprjWise").val();
                                        variable5 = $("#totPenPayAsignSubprjWise").val();
                                        variable6 = $("#totPenBankImpSubprjWise").val();
                                        variable2 = $('#H_PendingChequeEntry').val();
                                        variable7 = $('#I_ApprovedChequeEntryNotIssued').val();
                                    } else if (clickedInputField == 'sprjDRCRDtlsview') {
                                        action = "sprjDRCRDtlsview";
                                        variable1 = p_no;
                                        variable2 = $('#subprjId1').val();
                                        variable3 = $('#sprjOveralCollection').val();
                                        variable4 = $('#sprjDRCRbalance').val();
                                        variable5 = $('#sprjOveralPaidAmount').val();
                                    } else if (clickedInputField == 'getSubdetails') {
                                        action = "getSubdetails";
                                        variable1 = p_no;
                                        variable2 = $('#subprjId1').val();
                                        variable3 = usrtype;
                                    }
                                    var xhr = $.ajax({
                                        url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                        type: "POST",
                                        data: {
                                            action: action,
                                            variable1: variable1,
                                            variable2: variable2,
                                            variable3: variable3,
                                            variable4: variable4,
                                            variable5: variable5,
                                            variable6: variable6,
                                            variable7: variable7,
                                        },
                                        success: function(res) {
                                            if (clickedInputField == 'getSubdetails') {
                                                $("#invdtlmodhead3").html("Details view ");
                                                $("#invdtlmodbdy3").empty().html(res);
                                            } else {
                                                $("#invdtlmodbdy").empty().html(res);
                                                if (clickedInputField == "Vcrlimit") {
                                                    $("#invdtlmodhead").html('Vendor Credit Limit Details');
                                                } else if (clickedInputField == "jobCrlimit") {
                                                    $("#invdtlmodhead").html('Job Order Credit Limit Details');
                                                } else if (clickedInputField == "SubPrjCrlView") {
                                                    $("#invdtlmodhead").html('Project Credit Limit Details');
                                                } else if (clickedInputField == "sprjDtlsview") {
                                                    $("#invdtlmodhead").html("Details view of Project's  Inprocess Amount ");
                                                } else if (clickedInputField == 'jobodervalue') {
                                                    $("#invdtlmodhead").html('Job Oder Details View ');
                                                } else if (clickedInputField == 'sprjDRCRDtlsview') {
                                                    $("#invdtlmodhead").html('Project  Wise Debit / Credit Balance ');
                                                } else if (clickedInputField == 'invcval') {
                                                    $("#invdtlmodhead").html('Approved Vendor Invoice Details ');
                                                }
                                            }
                                        }
                                    });
                                    if (clickedInputField != 'getSubdetails') {
                                        window.modalXhr = xhr;
                                    } else {
                                        window.modalXhr3 = xhr;
                                    }
                                };

                            </script>
                            <script>
                                //Get Cr Limit & Project As Per Supplier Selection  old
                                getPartyDtls = function() {
                                    var purpse = $("#purpose").val();
                                    var suplr_id = $("#splrnm").val();
                                        $.ajax({
                                            url: '<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php',
                                            data: {
                                                action: 'getProject&value',
                                                vendornm: suplr_id
                                            },
                                            type: 'POST',
                                            success: function(response) {
                                                var resp = JSON.parse(response);

                                                var rawCrLimit = resp.crdtlmt;
                                                var vendorCrLimit = parseFloat(rawCrLimit) || 0;

                                                $("#Suplrcrlim").val(rawCrLimit);
                                                $("#crlim").val(rawCrLimit + ' Cr');
                                                $("#suplr_ovralid").val(resp.crdtlmtid);

                                                $.ajax({
                                                    url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                                    data: {
                                                        action: 'totalamtreqVendorBasis',
                                                        vnd_id: suplr_id,
                                                    },
                                                    beforeSend: function() {
                                                        $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position:fixed;left:0;right:0;margin:0 auto;"></div></div>');
                                                    },
                                                    type: 'POST',
                                                    success: function(response) {
                                                        $("#Loader").html('');
                                                        var p = JSON.parse(response);

                                                        var DirectDebitPendingPay = p.DirectDebitPendingPay;
                                                        var ReqPendingAmountAdj = p.ReqPendingAmountAdj;
                                                        var ReqPendingAmountJrnlExp = p.ReqPendingAmountJrnlExp;
                                                        var TotPendingPayReq = p.TotPendingPayReq;
                                                        var TotPendingPayAssign = p.TotPendingPayAssign;
                                                        var TotPending4BankImport = p.TotPending4BankImport;
                                                        var debitCrdit = p.debitCrdit;
                                                        var TotInprocss4Vendor = p.TotInprocss4Vendor;

                                                        var dcNum = parseFloat(debitCrdit) || 0;
                                                        var debitCreditFrmted;
                                                        if (dcNum === 0) {
                                                            debitCreditFrmted = '0.00';
                                                        } else if (dcNum > 0) {
                                                            debitCreditFrmted = dcNum.toFixed(2) + ' Cr';
                                                        } else {
                                                            debitCreditFrmted = Math.abs(dcNum).toFixed(2) + ' Dr';
                                                        }

                                                        var inpNum = parseFloat(TotInprocss4Vendor) || 0;
                                                        var inprocFrmted = inpNum === 0 ? '0.00' : inpNum.toFixed(2) + ' Dr';

                                                        $("#suplr_dcbal").val(debitCreditFrmted);
                                                        $("#dcbal").val(dcNum.toFixed(2));
                                                        $("#inprocessAmntS").val(inprocFrmted);
                                                        $("#pendingtoApprove").val(TotPendingPayReq);
                                                        $("#pendingtoAsign").val(TotPendingPayAssign);
                                                        $("#bankimport").val(TotPending4BankImport);
                                                        $("#adjPen").val(ReqPendingAmountAdj);
                                                        $("#jrnlExpPen").val(ReqPendingAmountJrnlExp);
                                                        $("#DirDbPen").val(DirectDebitPendingPay);

                                                        var drCrBalance = parseFloat(p.debitCrdit) || 0;
                                                        var inprocAmount = parseFloat(p.TotInprocss4Vendor) || 0;
                                                        var vend_balance = (vendorCrLimit + drCrBalance) - inprocAmount;

                                                        var balFrmted;
                                                        if (vend_balance === 0) {
                                                            balFrmted = '0.00';
                                                        } else if (vend_balance < 0) {
                                                            balFrmted = Math.abs(vend_balance).toFixed(2) + ' Dr';
                                                        } else {
                                                            balFrmted = vend_balance.toFixed(2) + ' Cr';
                                                        }
                                                        $("#balnceAmntSuplr").val(balFrmted);
                                                    },
                                                    error: function(xhr, status, error) {
                                                        console.error('Vendor AJAX 2 Error:', error);
                                                    }
                                                });
                                            },
                                            error: function(xhr, status, error) {
                                                console.error('Vendor AJAX 1 Error:', error);
                                            }
                                        });

                                }
                                //-- Vendor credit limit pupop details
                                ImpsDetailsModal = function(usrtype, clickedInputField) {
                                    if (window.modalXhr) {
                                        window.modalXhr.abort();
                                    }
                                    $("#invdtlmodbdy").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                    var j_o_no = $('#jobodrnum').val();
                                    var vnd_id = $('#splrnm').val();
                                    var resButNotApprv = '';
                                    var penToAssign = '';
                                    var totInprocessAmount = '';
                                    var penToBankingImport = '';
                                    var adjEntry = $("#adjPen").val();
                                    var JournalExp = $("#jrnlExpPen").val();
                                    var variable1 = '';
                                    var variable2 = '';
                                    var variable3 = '';
                                    if (clickedInputField == 'vendorWiseDetails') {
                                        action = "vendorWiseDetails";
                                        resButNotApprv = $("#pendingtoApprove").val();
                                        penToAssign = $("#pendingtoAsign").val();
                                        totInprocessAmount = $("#inprocessAmntS").val();
                                        penToBankingImport = $("#bankimport").val();
                                        variable1 = adjEntry;
                                        variable2 = JournalExp;
                                        variable3 = $("#DirDbPen").val();
                                        $("#invdtlmodhead").html('Total Inprocess Amount Details');
                                    } else if (clickedInputField == 'JoWiseDetailsView') {
                                        action = "JoWiseDetailsView";
                                        resButNotApprv = $("#JoWisPayrqPen").val();
                                        penToAssign = $("#JoWisPayAssignPen").val();
                                        penToBankingImport = $("#bnkingImpPending").val();
                                        totInprocessAmount = $("#prosAmnt").val();
                                        variable2 = $("#directDbitJo").val();
                                        $("#invdtlmodhead").html('Job Order Wise:Total In-process Amount');
                                    } else if (clickedInputField == 'bmsWiseDetails') {
                                        action = "bmsWiseDetails";
                                        resButNotApprv = $("#totalPendingAmount").val();
                                        penToBankingImport = $("#bankingImportPending").val();
                                        penToAssign = $("#AssignPendingAmount").val();
                                        totInprocessAmount = $("#inprocess_amount").val();
                                        variable1 = $("#work_desc").val();
                                        variable2 = $("#subprjid").val();
                                        $("#invdtlmodhead").html('BMS Wise: Total Inprocess Amount Details');
                                    }
                                    window.modalXhr = $.ajax({
                                        url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                        type: "POST",
                                        data: {
                                            action: action,
                                            vnd_id: vnd_id,
                                            j_o_no: j_o_no,
                                            resButNotApprv: resButNotApprv,
                                            penToAssign: penToAssign,
                                            penToBankingImport: penToBankingImport,
                                            totInprocessAmount: totInprocessAmount,
                                            variable1: variable1,
                                            variable2: variable2,
                                            variable3: variable3,
                                        },
                                        success: function(res) {
                                            $("#invdtlmodbdy").html(res);
                                        }
                                    });
                                };
                                
                                DetailsViewofThis = function(Types, category) {
                                    if (window.modalXhr3) {
                                        window.modalXhr3.abort();
                                    }
                                    $("#invdtlmodbdy3").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                                    var vnd_id = $('#splrnm').val();
                                    var JoId = $('#jobodrnum').val();
                                    var p_no = $('#prjnm').val() || $('#prjct').val() || '';
                                    var sp_no = $('#subprjId1').val();
                                    var bmsid = '';
                                    if ($('#bmsid').length) {
                                        bmsid = $('#bmsid').val();
                                    }
                                    var purpose = $('#purpose').val();
                                    $("#invdtlmodhead3").html(Types);
                                        window.modalXhr3 = $.ajax({
                                            url: "<?php echo SITE_URL; ?>/basic/finance/payment/VendorPayreq/getdetailsonamnt.php",
                                            type: "POST",
                                            data: {
                                                action: 'DetailsViewofThis',
                                                subAction: category,
                                                p_no: p_no,
                                                sp_no: sp_no,
                                                vnd_id: vnd_id,
                                                JoId: JoId,
                                                bmsid: bmsid,
                                            },
                                            success: function(res) {
                                                $("#invdtlmodbdy3").html(res);
                                            }
                                        });

                                };

                            </script>
                        <?php
                            include("cheque_Reqst_creditDebit/modelsForDetailsViewPage.php");
                        } 
                    ?>
                                                                                            

                    <!--------------CHEQUE REQUEST POPUP END-------------------->
                    <div class="col-lg-12">
                        <?php
                        if ($fetch->prpsnm == 1) {
                        ?>
                            <input type="hidden" name="suplr_pty" id="suplr_pty" value="<?php echo $fetch->prtynm; ?>">
                            <table class="table table-bordered">
                                <tr class="bg-dark">
                                    <th width="15%">Project :</th>
                                    <th width="15%">Sub Project :</th>
                                    <th width="15%">PO Number:</th>
                                    <!--<th width="15%">Amount:</th>-->
                                    <th width="15%">Total PO Amount:</th>
                                    <th width="15%">Request Cheque Amount:</th>
                                    <th width="20%">Remaining Cheque Amount:</th>
                                </tr>
                                <?php
                                $sqlquery = mysqli_query($con, "SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$id' and x.`project`=y.`id` ");
                                $cnt = mysqli_num_rows($sqlquery);
                                if ($cnt > 0) {
                                    $t = 0;
                                    while ($data = mysqli_fetch_object($sqlquery)) {
                                        $t++;
                                        $projectId = $data->project;
                                        $subprjId = $data->subprjId;
                                        $ponumber = $data->pono;
                                        if ($data->subprjId != '') {
                                            $getspj = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `status`='1' AND `id`='" . $subprjId . "'");
                                            $ftch_sp = mysqli_fetch_object($getspj);
                                            $subproject_nm = $ftch_sp->spname;
                                        } else {
                                            $subproject_nm = '';
                                        }
                                        $query  = mysqli_query($con, "SELECT id  FROM `prj_po_order` WHERE `status`='1' AND `po_no`='" . $ponumber . "'");
                                        $data2  = mysqli_fetch_object($query);
                                        $poid   = $data2->id;
                                ?>
                                        <tr>
                                            <td>
                                                <input type="hidden" name="prjnm[]" id='<?php echo "prjnm$t"; ?>' value="<?php echo $projectId; ?>" onclick="get_PoAmount_Dtls(<?php echo $t; ?>);">
                                                <?php echo $data->pname; ?>
                                            </td>
                                            <td>
                                                <input type="hidden" name="subprjId[]" id='<?php echo "subprjId$t"; ?>' value="<?php echo $subprjId; ?>">
                                                <?php echo $subproject_nm; ?>
                                            </td>
                                            <td class="openpomodal" data-toggle="modal" data-target="#poopenmodal" data-poid="<?php echo $poid; ?>" style="color:#0000FF; cursor:pointer; font-size:12px">
                                                <input type="hidden" name="po[]" id='<?php echo "po$t"; ?>' value="<?php echo $ponumber; ?>">
                                                <?php echo $data->pono; ?>
                                            </td>
                                            <!--<td>
                                                    <b><?php  //echo $data->totl_po_amnt; 
                                                        ?></b>
                                                    <p style="color:red;">(<? php // echo AmountInWords($data->totl_po_amnt);
                                                                            ?> Only)</p>
                                                </td>-->
                                            <td id="totl_chqe_amnt<?php echo $t; ?>"></td>
                                            <td id="totl_used_amt<?php echo $t; ?>"></td>
                                            <td id="remen_chqe_amt<?php echo $t; ?>"></td>
                                        </tr>
                                    <?php
                                    }
                                } else { ?>
                                    <tr>
                                        <th colspan="2" class="text-center"> No Records Found...</th>
                                    </tr>
                                <?php
                                }
                                ?>
                            </table>
                        <?php
                        } else if ($fetch->prpsnm == 8) {
                        ?>

                            <input type="hidden" name="suplr_pty" id="suplr_pty" value="<?php echo $fetch->prtynm; ?>">
                            <table class="table table-bordered">
                                <tr class="bg-dark">
                                    <th width="15%">Project :</th>
                                    <th width="15%">Sub Project :</th>
                                    <th width="15%">JO Number:</th>
                                    <!--<th width="15%">Amount:</th>-->
                                    <th width="15%">Total JO Amount:</th>
                                    <th width="15%">Request Cheque Amount:</th>
                                    <th width="20%">Remaining Cheque Amount:</th>
                                </tr>
                                <?php
                                $sqlquery = mysqli_query($con, "SELECT x.*,y.`pname` FROM `chq_rqentry_apnd` x,prj_project y WHERE x.`chq_rqentryid`='$id' and x.`project`=y.`id` ");
                                $cnt = mysqli_num_rows($sqlquery);
                                if ($cnt > 0) {
                                    $t = 0;
                                    while ($data = mysqli_fetch_object($sqlquery)) {
                                        $t++;
                                        $projectId = $data->project;
                                        $subprjId = $data->subprjId;
                                        $ponumber = $data->pono;
                                        if ($data->subprjId != '') {
                                            $getspj = mysqli_query($con, "SELECT spname FROM `prj_subproject` WHERE `status`='1' AND `id`='" . $subprjId . "'");
                                            $ftch_sp = mysqli_fetch_object($getspj);
                                            $subproject_nm = $ftch_sp->spname;
                                        } else {
                                            $subproject_nm = '';
                                        }
                                        $query  = mysqli_query($con, "SELECT id  FROM `prj_joborder_req` WHERE `status`='1' AND `jon`='" . $ponumber . "'");
                                        $data2  = mysqli_fetch_object($query);
                                        $poid   = $data2->id;
                                ?>
                                        <tr>
                                            <td>
                                                <input type="hidden" name="prjnm[]" id='<?php echo "prjnm$t"; ?>' value="<?php echo $projectId; ?>" onclick="get_JoAmount_Dtls(<?php echo $t; ?>);">
                                                <?php echo $data->pname; ?>
                                            </td>
                                            <td>
                                                <input type="hidden" name="subprjId[]" id='<?php echo "subprjId$t"; ?>' value="<?php echo $subprjId; ?>">
                                                <?php echo $subproject_nm; ?>
                                            </td>
                                            <td>
                                                <input type="hidden" name="po[]" id='<?php echo "po$t"; ?>' value="<?php echo $ponumber; ?>">
                                                <?php echo $data->pono; ?>
                                            </td>
                                            <td id="totl_chqe_amnt<?php echo $t; ?>"></td>
                                            <td id="totl_used_amt<?php echo $t; ?>"></td>
                                            <td id="remen_chqe_amt<?php echo $t; ?>"></td>
                                        </tr>
                                    <?php
                                    }
                                } else { ?>
                                    <tr>
                                        <th colspan="2" class="text-center"> No Records Found...</th>
                                    </tr>
                                <?php
                                }
                                ?>
                            </table>

                        <?php
                        }
                        ?>
                    </div>
                    <!-------- Approval Section start ---------->
                    <?php
                    //- status with
                    $histrytable          = "chq_rqentry_aprvl"; //- history table
                    $history_fornid       = "chq_rqentry_id";
                    $histry_apvlid        = "aprvr_id"; //= history table approve_status by id
                    $histry_act_status    = 'aprvr_stg'; //= history table where approve_status status store
                    $histry_remrk         = "remarks"; //history table
                    $stageColumnHistory   = "history_stage_no"; //- history table stage no
                    
                    $prj_id         = $ftch_p_s->project_id;
                    $subprj_id      = $ftch_p_s->subproject_id;
                    $request_amount = $amount;
                    
                    
                    $aprvl_menu_url = 'finance/cheque_Processing/mng_chqRequest/chequeRequest_apvr_List.php';
                    $aprvl_menuid   = getMenuById($con, $aprvl_menu_url);
                    
                    $approver_dtls = checkbutton($con, $aprvl_menuid, $stage_no, $aprvl_status, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $id, $histry_apvlid, $histry_act_status, $created_by, $stageColumnHistory, $orgId);
                    
                    $approver   = explode(",", $approver_dtls);
                    $cntapprvrs = count($approver);
                    
                    if ($aprvl_status == 1) {
                        $appr_code = "post";
                    } else {
                        $appr_code = "during";
                    }
                    
                    $approved_by = null;
                    $stmt_appr = mysqli_prepare($con, "SELECT `aprvr_id` FROM chq_rqentry_aprvl WHERE chq_rqentry_id = ? AND aprvr_stg = '4' ORDER BY `updated_on` DESC LIMIT 1");
                    mysqli_stmt_bind_param($stmt_appr, "i", $id);
                    mysqli_stmt_execute($stmt_appr);
                    $approver_query = mysqli_stmt_get_result($stmt_appr);
                    $rent_approver  = $approver_query ? mysqli_fetch_object($approver_query) : null;
                    
                    
                    if ($rent_approver !== null) {
                        $approved_by = $rent_approver->aprvr_id;
                    }
                    
                    $stmt_qry = mysqli_prepare($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code = ? ORDER BY layout.name");
                    mysqli_stmt_bind_param($stmt_qry, "s", $appr_code);
                    mysqli_stmt_execute($stmt_qry);
                    $aprvlNavQry = mysqli_stmt_get_result($stmt_qry);
                    
                    $aprvlTabQuery = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                    ?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                        <div class="panel panel-default">
                            <?php if (in_array($sessionid, $approver) && ($aprvl_status == 0 || $aprvl_status == 2 || $aprvl_status == 4)) { ?>
                                <div class="panel-heading clearfix p-1 bg-dark">
                                    <div class="pull-left">
                                        <div class="nav nav-pills">
                                            <?php
                                            while ($navBtn = mysqli_fetch_array($aprvlNavQry)) {
                                                if ($aprvl_status != 4 && $navBtn['name'] != "Release") {
                                            ?>
                                                    <a class="btn" href="#tab_<?php echo htmlspecialchars($navBtn['name']); ?>" role="button"
                                                        data-toggle="tab" aria-expanded="false"
                                                        style="background-color: <?php echo htmlspecialchars($navBtn['color']); ?>;color:white"><?php echo htmlspecialchars($navBtn['name']); ?></a>
                                            <?php } else if ($navBtn['name'] == "Release" && $aprvl_status == 4 && $approved_by == $sessionid) { ?>
                                                    <a class="btn" href="#tab_<?php echo htmlspecialchars($navBtn['name']); ?>" role="button"
                                                        data-toggle="tab" aria-expanded="false"
                                                        style="background-color: <?php echo htmlspecialchars($navBtn['color']); ?>;color:white"><?php echo htmlspecialchars($navBtn['name']); ?></a>
                                            <?php
                                                }
                                            } ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="tab-content p-0">
                                        <?php
                                        // reuse $aprvlNavQry via pointer reset instead of a second identical query
                                        mysqli_data_seek($aprvlNavQry, 0);
                                        $aprvlTabQry = $aprvlNavQry;
                    
                                        while ($fetch1 = mysqli_fetch_array($aprvlTabQry)) {
                                        ?>
                                            <div class="tab-pane fade <?php if ($act_rels != '') {
                                                                            echo $act_rels;
                                                                        } else {
                                                                            $act_rels = ''; // FIX: was `$act_rels == '';` (comparison, no-op)
                                                                        } ?>"
                                                id="tab_<?php echo htmlspecialchars($fetch1['name']); ?>">
                                                <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                                    id="submit<?php echo htmlspecialchars($fetch1['name']); ?>Form">
                                                    <div class="row">
                                                        <?php if ($fetch1['name'] == "Hold") { ?>
                                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                                <div class="form-group">
                                                                    <label>Hold Days</label>
                                                                    <input type="number" class="form-control" name="hold_days" id="hold_days">
                                                                    <div class="error-message" id="hold_days_error" style="color: red; display: none;">
                                                                        Please enter a valid number of days.
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        <?php }
                                                        // FIX: checks the CURRENT tab ($fetch1), not a stale nav-loop variable
                                                        if ($fetch1['name'] != "Release") {
                                                            $act_rels = "";
                                                        } ?>
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <div class="form-group">
                                                                    <label for="cancel_rf">
                                                                        <h5 class="fw-bolder m-0"><?php echo htmlspecialchars($fetch1['name']); ?> Reason</h5>
                                                                    </label>
                                                                    <textarea class="form-control"
                                                                        name="<?php echo htmlspecialchars($fetch1['name']); ?>"
                                                                        id="<?php echo htmlspecialchars($fetch1['name']); ?>" rows="3"
                                                                        style="resize: none;" required
                                                                        placeholder="Mention briefly why you want to <?php echo htmlspecialchars($fetch1['name']); ?> it"></textarea>
                                                                    <div class="error-message" id="<?php echo htmlspecialchars($fetch1['name']); ?>_error"
                                                                        style="color: red; display: none;">Please enter a message.
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                            <input type="hidden" value="<?php echo htmlspecialchars($id); ?>" name="mainId" id="mainId">
                                                            <input type="hidden" name="menuid" value="<?= htmlspecialchars($aprvl_menuid); ?>" id="menuid">
                                                            <input type="hidden" name="request_amount" value="<?= htmlspecialchars($request_amount); ?>" id="request_amount">
                                                            <input type="hidden" name="aprvl_status" value="<?= htmlspecialchars($aprvl_status); ?>" id="aprvl_status">
                                                            <input type="hidden" name="created_id" value="<?= htmlspecialchars($created_by); ?>" id="created_id">
                                                            <input type="hidden" name="stage_no" value="<?= htmlspecialchars($stage_no); ?>" id="stage_no">
                                                            <input type="hidden" name="prj_id" value="<?= htmlspecialchars($prj_id); ?>" id="prj_id">
                                                            <input type="hidden" name="subprj_id" value="<?= htmlspecialchars($subprj_id); ?>" id="subprj_id">
                    
                                                            <?php
                                                            $button_active = '';
                                                            mysqli_data_seek($aprvlTabQuery, 0);
                                                            while ($fetch_button = mysqli_fetch_array($aprvlTabQuery)) {
                                                                $button_active = $fetch_button['name'];
                                                            }
                                                            ?>
                                                            <input type="hidden" name="dynamic_button" value="<?= htmlspecialchars($button_active); ?>" id="dynamic_button">
                    
                                                            <button type="button" name="<?php echo htmlspecialchars($fetch1['name']); ?>_Submit"
                                                                id="<?php echo htmlspecialchars($fetch1['name']); ?>_Submit" value="Submit"
                                                                class="btn btn-success mr-2 mt-4"
                                                                onclick="tab_submit('<?php echo htmlspecialchars($fetch1['name'], ENT_QUOTES); ?>')">Submit
                                                            </button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                    <!------------------- Approval Section end ----------->
                    <!---------Approval Trail Section Start ------------>
                    <?php
                    $resultapp = mysqli_query($con, "SELECT x.*,y.`fullname` FROM chq_rqentry_aprvl x,mstr_emp y WHERE x.`chq_rqentry_id`='$id' AND y.`id`=x.`aprvr_id` ORDER BY x.id DESC");
                    if ($resultapp->num_rows > 0) {
                    ?>
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="panel panel-default">
                                    <div class="panel-heading bg-dark">
                                        <h5 class="fw-bolder m-0">
                                            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:-
                                        </h5>
                                    </div>
                                    <div class="panel-body">
                                        <div class="table-container">
                                            <table class="table table-striped table-bordered table-hover" style="width: 100%; border-collapse: collapse;">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 73px;">Sl.NO</th>
                                                        <th class="text-center">Status</th>
                                                        <th class="text-center">Action By</th>
                                                        <th class="text-center">Message</th>
                                                        <th class="text-center">Trail Date and Time</th>
                                                        <th class="text-center">IP Address</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i = 1;
                                                    while ($row = mysqli_fetch_object($resultapp)) {
                                                        $stats        = $row->aprvr_stg;
                                                        $remarks      = $row->remarks;
                                                        $message_all  = $row->msg;
                                                        if ($remarks != '') {
                                                            $remark_stat = "<b>" . $remarks . "</b>";
                                                        } else {
                                                            if ($stats == '0') {
                                                                $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                            }
                                                            if ($stats == '2') {
                                                                $remark_stat = "<b style='color:#337ab7;'>Approved</b>";
                                                            }
                                                            if ($stats == '3') {
                                                                $remark_stat = "<b style='color:green;'>Released</b>";
                                                            }
                                                            if ($stats == '1') {
                                                                $remark_stat = "<b style='color:#31b0d5;'>Passed</b>";
                                                            }
                                                            if ($stats == '6') {
                                                                $remark_stat = "<b style='color:red;'>Rejected</b>";
                                                            }
                                                            if ($stats == '7') {
                                                                $remark_stat = "<b style='color:magenta;'>Recheck</b>";
                                                            }
                                                        }
                                                    ?>
                                                        <tr>
                                                            <td class="text-center"><?php echo $i; ?></td>
                                                            <td class="text-center"><?php echo $remark_stat; ?>
                                                            </td>
                                                            <td class="text-center"><?php echo $row->fullname; ?></td>
                                                            <td class="text-center"><?php echo $message_all; ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <?php echo date('d-m-Y h:i:s A', strtotime($row->updated_on)); ?>
                                                            </td>
                                                            <td class="text-center">
                                                                <?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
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
                    <?php
                    }
                    ?>
                    <!---------Approval Trail Section END ------------>
                    
                    
                    
                </div>
                <!-- /.panel -->
                <!------- Modal for PO Number Start --------->
                <div class="modal fade" id="poopenmodal" tabindex="-1" role="dialog">
                    <!--- today changed sreedhar--->
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                <h4 class="modal-title" id="po_Details">PO Details</h4>
                            </div>
                            <div class="modal-body">
                                <div class="loader">
                                    Your request is processing.....please wait
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <!------- Modal for PO Number Start --------->
            </div>
            <!--// Body Ends Here -->
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
<script>
    function toggleDetails(url, postData = {}) {
        var $details = $("#chequeDetails");
        var loadedUrl = $details.data("loadedUrl");
        var loadedData = $details.data("loadedData");

        // If same content is already visible with same POST data → hide it
        if ($details.is(":visible") && loadedUrl === url && JSON.stringify(loadedData) === JSON.stringify(postData)) {
            $details.slideUp();
            $details.removeData("loadedUrl").removeData("loadedData");
            return;
        }

        // Load content via AJAX POST
        $.ajax({
            url: url,
            type: "POST",
            data: postData, // send your POST data
            success: function(data) {
                $details.html(data)
                    .slideDown()
                    .data("loadedUrl", url)
                    .data("loadedData", postData);
            }
        });
    }
</script>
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
</script>
<script>
    $('.openpomodal').on('click', function() {
        var poid = $(this).data("poid");
        $.ajax({
            type: 'POST',
            url: "<?php echo SITE_URL; ?>/basic/finance/podeatilsreturn.php",
            data: {
                poid: poid
            },
            cache: false,
            beforeSend: function() {
                $('.loader').show(); // Assuming that you have some loader defined
            },
            success: function(html) {
                $("#poopenmodal").find(".modal-body").empty();
                $("#poopenmodal").find(".modal-body").append(html);
            },
        });
    });
</script>
<script>
    function get_excelpdf(option) {
        //alert(option);
        var id = "<?php echo $id; ?>";
        if (option == 1) {
            var viewAll = 'viewAll';
            window.location.replace("view_chequeRequest_pdf.php?action=" + viewAll + "&id=" + id);
        }
        if (option == 2) {
            var viewAll = 'viewAll';
            window.location.replace("view_chequeRequest_excel.php?action=" + viewAll + "&id=" + id);
        }
    }
</script>
<!---For Approval ---->
<script>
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
            url: "chequeRequest_Approval_ajax.php",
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
                        title: 'Cheque Request ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#31b0d5'
                    }, function() {
                        //window.history.back();
                        <?php
                        if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                            echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                        } else {
                            echo 'window.location.href="chequeRequest_apvr_List.php";';
                        }
                        ?>
                    });
                } else {
                    setTimeout(function() {
                        swal({
                            icon: "error",
                            title: "Oops...",
                            text: "Something went wrong!",
                        }, function() {
                            location.reload(); // this is your location reload.
                        });
                    }, 1000);

                }
            }
        });


    }
</script>
<?php
if ($fetch->prpsnm == 1) {

    if ($cnt > 0): ?>
        <script>
            $(document).ready(function() {
                let totalRows = <?php echo $t; ?>;
                for (let i = 1; i <= totalRows; i++) {
                    get_PoAmount_Dtls(i);
                }
            });
        </script>
    <?php endif; ?>
    <script>
        //--Get PO Amount Details
        function get_PoAmount_Dtls(str) {
            var prjnm = $('#prjnm' + str).val();
            var subprjId = $('#subprjId' + str).val();
            var po_num = $('#po' + str).val();
            var suplr_pty = $('#suplr_pty').val();
            var org = '<?php echo $orgId; ?>';
            if (prjnm != '' && subprjId != '' && po_num != '') {
                var requestData = {
                    action: "get_po_usedamnt",
                    po_num: po_num,
                    prj_id: prjnm,
                    subprjId: subprjId,
                    party_nm: suplr_pty,
                    org: org
                };
                $.ajax({
                    url: "get_po_amtdtls.php",
                    type: 'POST',
                    data: requestData,
                    success: function(response) {
                        var resp = $.trim(response);

                        if (resp.includes("*")) {
                            var orderinfo = resp.split("*");
                            console.log("Parsed Data:", orderinfo);
                            var totalAmt = parseFloat(orderinfo[0]);
                            var usedAmt = parseFloat(orderinfo[2]);
                            var remainingAmt = totalAmt - usedAmt;
                            /*$('#totl_used_amt' + str).text(usedAmt.toFixed(2));
                            $('#remen_chqe_amt' + str).text(remainingAmt.toFixed(2));*/
                            $('#totl_chqe_amnt' + str).html(`<b>${totalAmt.toFixed(2)}</b> <p style="color:red">(${convertNumberToWords(totalAmt)} Only)</p>`);
                            $('#totl_used_amt' + str).html(`<b>${usedAmt.toFixed(2)}</b> <p style="color:red">(${convertNumberToWords(usedAmt)} Only)</p>`);
                            $('#remen_chqe_amt' + str).html(`<b>${remainingAmt.toFixed(2)}</b> <p style="color:red">(${convertNumberToWords(remainingAmt)} Only)</p>`);
                        } else {
                            console.error("Invalid response format:", resp);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", error);
                        console.log("XHR Response:", xhr.responseText);
                    }
                });
            }
        }
    </script>
    <?php
}
if ($fetch->prpsnm == 8) {

    if ($cnt > 0): ?>
        <script>
            $(document).ready(function() {
                let totalRows = <?php echo $t; ?>;
                for (let i = 1; i <= totalRows; i++) {
                    get_JoAmount_Dtls(i);
                }
            });
        </script>
    <?php endif; ?>
    <script>
        //--Get JO Amount Details
        function get_JoAmount_Dtls(str) {
            var prjnm = $('#prjnm' + str).val();
            var subprjId = $('#subprjId' + str).val();
            var po_num = $('#po' + str).val();
            var suplr_pty = $('#suplr_pty').val();
            var org = '<?php echo $orgId; ?>';
            if (prjnm != '' && subprjId != '' && po_num != '') {
                var requestData = {
                    action: "get_po_usedamnt",
                    po_num: po_num,
                    prj_id: prjnm,
                    subprjId: subprjId,
                    party_nm: suplr_pty,
                    org: org
                };
                $.ajax({
                    url: "get_jo_amntdtls.php",
                    type: 'POST',
                    data: requestData,
                    success: function(response) {
                        var resp = $.trim(response);

                        if (resp.includes("*")) {
                            var orderinfo = resp.split("*");
                            console.log("Parsed Data:", orderinfo);
                            var totalAmt = parseFloat(orderinfo[0]);
                            var usedAmt = parseFloat(orderinfo[2]);
                            var remainingAmt = totalAmt - usedAmt;
                            /*$('#totl_used_amt' + str).text(usedAmt.toFixed(2));
                            $('#remen_chqe_amt' + str).text(remainingAmt.toFixed(2));*/
                            $('#totl_chqe_amnt' + str).html(`<b>${totalAmt.toFixed(2)}</b> <p style="color:red">(${convertNumberToWords(totalAmt)} Only)</p>`);
                            $('#totl_used_amt' + str).html(`<b>${usedAmt.toFixed(2)}</b> <p style="color:red">(${convertNumberToWords(usedAmt)} Only)</p>`);
                            $('#remen_chqe_amt' + str).html(`<b>${remainingAmt.toFixed(2)}</b> <p style="color:red">(${convertNumberToWords(remainingAmt)} Only)</p>`);
                        } else {
                            console.error("Invalid response format:", resp);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error:", error);
                        console.log("XHR Response:", xhr.responseText);
                    }
                });
            }
        }
    </script>
<?php
}
///=========convert no. to words==========///

function AmountInWords($amount)
{

    $amount_after_decimal = round($amount - ($num = floor($amount)), 2) * 100;

    // Check if there is any number after decimal

    $amt_hundred = null;

    $count_length = strlen($num);

    $x = 0;

    $string = array();

    $change_words = array(
        0 => '',
        1 => 'One',
        2 => 'Two',

        3 => 'Three',
        4 => 'Four',
        5 => 'Five',
        6 => 'Six',

        7 => 'Seven',
        8 => 'Eight',
        9 => 'Nine',

        10 => 'Ten',
        11 => 'Eleven',
        12 => 'Twelve',

        13 => 'Thirteen',
        14 => 'Fourteen',
        15 => 'Fifteen',

        16 => 'Sixteen',
        17 => 'Seventeen',
        18 => 'Eighteen',

        19 => 'Nineteen',
        20 => 'Twenty',
        30 => 'Thirty',

        40 => 'Forty',
        50 => 'Fifty',
        60 => 'Sixty',

        70 => 'Seventy',
        80 => 'Eighty',
        90 => 'Ninety'
    );

    $here_digits = array('', 'Hundred', 'Thousand', 'Lakh', 'Crore');

    while ($x < $count_length) {

        $get_divider = ($x == 2) ? 10 : 100;

        $amount = floor($num % $get_divider);

        $num = floor($num / $get_divider);

        $x += $get_divider == 10 ? 1 : 2;

        if ($amount) {

            $add_plural = (($counter = count($string)) && $amount > 9) ? 's' : null;

            $amt_hundred = ($counter == 1 && $string[0]) ? '  ' : null;

            $string[] = ($amount < 21) ? $change_words[$amount] . ' ' . $here_digits[$counter] . $add_plural . ' 

               ' . $amt_hundred : $change_words[floor($amount / 10) * 10] . ' ' . $change_words[$amount % 10] . ' 

               ' . $here_digits[$counter] . $add_plural . ' ' . $amt_hundred;
        } else $string[] = null;
    }

    $implode_to_Rupees = implode('', array_reverse($string));

    $get_paise = ($amount_after_decimal > 0) ? "And " . ($change_words[$amount_after_decimal / 10] . " 

           " . $change_words[$amount_after_decimal % 10]) . ' Paise' : '';

    return ($implode_to_Rupees ? $implode_to_Rupees . 'Rupees ' : '') . $get_paise;
}
///=======convert no. to words=========///
?>
<script>
    //-java script---
    function convertNumberToWords(amount) {
        var words = {
            0: '',
            1: 'One',
            2: 'Two',
            3: 'Three',
            4: 'Four',
            5: 'Five',
            6: 'Six',
            7: 'Seven',
            8: 'Eight',
            9: 'Nine',
            10: 'Ten',
            11: 'Eleven',
            12: 'Twelve',
            13: 'Thirteen',
            14: 'Fourteen',
            15: 'Fifteen',
            16: 'Sixteen',
            17: 'Seventeen',
            18: 'Eighteen',
            19: 'Nineteen',
            20: 'Twenty',
            30: 'Thirty',
            40: 'Forty',
            50: 'Fifty',
            60: 'Sixty',
            70: 'Seventy',
            80: 'Eighty',
            90: 'Ninety'
        };

        var digits = ['', 'Hundred', 'Thousand', 'Lakh', 'Crore'];

        if (isNaN(amount)) return '';

        var number = Math.floor(amount);
        var paise = Math.round((amount - number) * 100);

        var str = '';
        var i = 0;
        var parts = [];

        while (number > 0) {
            let divider = (i === 1) ? 10 : 100;
            let part = number % divider;
            number = Math.floor(number / divider);

            if (part) {
                let text = '';
                if (part < 21) {
                    text = words[part];
                } else {
                    text = words[Math.floor(part / 10) * 10] + ' ' + words[part % 10];
                }
                parts.push(text + ' ' + (digits[i] || ''));
            }
            i++;
        }

        str = parts.reverse().join(' ').replace(/\s+/g, ' ').trim();

        let paisePart = '';
        if (paise > 0) {
            if (paise < 21) {
                paisePart = words[paise];
            } else {
                paisePart = words[Math.floor(paise / 10) * 10] + ' ' + words[paise % 10];
            }
            str += ' and ' + paisePart + ' Paise';
        }

        return str + ' Rupees';
    }
</script>