<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../../workflownotif.php');  // Workflow Notification
include_once('../../../approvalmatrixfunction.php'); /// dynamic approval
require_once('../../../new_header.php');
date_default_timezone_set("Asia/Calcutta"); //- for time zone 

//======================================================================================
# Module Name: Finance Module
# Page Name  : view_chequeEntry_Apvr.php
# About Page : This page is used for Cheque Entry Details.
# Creation By: Puja Verma
# Creation Date: 13-03-2024
# Modification By: puja Verma
# Modification Date: 
# Linked Page(s): view_chequeEntry_excel.php,view_chequeEntry_pdf.php
# Database Tables: chqissueentry, fin_payment_entry_chq, fin_payment_entry, chq_rqentry, fin_bankname, hr_department, mstr_emp, chq_bkno_list, prj_organisation,prj_supplier etc
//======================================================================================

?>
<title> View Cheque Entry : Suryam Group</title>
<?php
$menulink_url = 'finance/cheque_Processing/mng_chqSigning/chequeEntry_apvr_List.php';
$menuid       = getMenuById($con, $menulink_url); // provide menu id
$sessionid    = $_SESSION['ERP_SESS_ID'];

$referrer     = basename($_SERVER['HTTP_REFERER']);
$pdate        = date('Y-m-d');

$id           = $_GET['id'];

//$query = mysqli_query($con, "SELECT x.*,y.`chquniqnm`,z.`bankname`,a.`dept_name`, b.`fullname`, c.`no_ofchq`,d.accnum,p.pay_approval_stat,q.payent_id, q.chqno FROM `chqissueentry` x LEFT JOIN fin_payment_entry_chq q ON x.id = q.chqno LEFT JOIN fin_payment_entry p ON p.id=q.payent_id INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` INNER JOIN `mstr_emp` b ON x.`created_by`=b.`id` INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` INNER JOIN `fin_bank` d ON x.`bnkacountno`=d.`id` WHERE x.`status`='1' AND x.id= '$id' ");
$query = mysqli_query($con, "SELECT x.*,x.organisation AS orgId,y.`chquniqnm`,z.`bankname`,a.`dept_name`, m.`fullname`, c.`no_ofchq`,p.pay_approval_stat,q.payent_id, q.chqno,o.organisation, CASE WHEN x.prps_typ = 0 THEN x.party_other_nm ELSE s.supplier_name  END AS party_name,d.accnum, CASE WHEN x.prj_id != 0 THEN prj.pname ELSE ''  END AS project_name, CASE WHEN x.subprj_id != 0 THEN sp.spname ELSE ''  END AS subproject_name  FROM `chqissueentry` x 
                LEFT JOIN `fin_payment_entry_chq` q ON x.id = q.chqno 
                LEFT JOIN `fin_payment_entry` p ON p.id=q.payent_id 
                INNER JOIN `chq_rqentry` y ON x.`reqno`=y.`id` 
                INNER JOIN `fin_bankname` z ON x.`issuebank`=z.`id`
                INNER JOIN `hr_department` a ON x.`dprtmnt`=a.`id` 
                INNER JOIN `mstr_emp` m ON x.`created_by`=m.`id` 
                INNER JOIN `chq_bkno_list` c ON x.`chqno`=c.`id` 
                LEFT JOIN `prj_organisation` o ON x.`organisation`=o.`id` 
                LEFT JOIN `prj_supplier` s ON x.party_rl_nm = s.id AND s.status = '1' 
                LEFT JOIN `fin_bank` d ON x.`bnkacountno`=d.`id`
                LEFT JOIN `prj_project` prj ON x.`prj_id`=prj.`id` 
                LEFT JOIN `prj_subproject` sp ON x.`subprj_id`=sp.`id` 
                WHERE x.`status`='1'  AND x.id= '$id' ");

$fetch = mysqli_fetch_object($query);
$main_id       = $fetch->id;
$chqRequniqnm  = $fetch->chquniqnm;
$no_ofchq      = $fetch->no_ofchq;
$amount        = $fetch->amount;
$orgId         = $fetch->orgId;
$entrydate     = ($fetch->entrydate != '') ? date('d-m-Y', strtotime($fetch->entrydate)) : '';
$issuedate     = ($fetch->issuedate != '') ? date('d-m-Y', strtotime($fetch->issuedate)) : 'NA';
//--valid From date
$validfrom     = ($fetch->validfrom != '0000-00-00') ? date('d-m-Y', strtotime($fetch->validfrom)) : 'NA';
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

//--valid upto date
$check_validupto = ($fetch->validupto != '0000-00-00') ? $fetch->validupto : '';
$validupto       = ($fetch->validupto != '0000-00-00') ? date('d-m-Y', strtotime($fetch->validupto)) : '';

//if(trim($chqtyp) !== '1') {
if (!empty($check_validupto) && strtotime($check_validupto) >= strtotime($pdate)) {
    $validcolorDtls = "<span style='color:green' data-toggle='tooltip' data-placement='top' title='Cheque Live'>" . htmlspecialchars($validupto) . "</span>";
} else {
    $validcolorDtls = "<span style='color:red' data-toggle='tooltip' data-placement='top' title='Cheque Date Expired'>" . htmlspecialchars($validupto) . "</span>";
}
/*} else {
        $validcolorDtls = "<span data-toggle='tooltip' data-placement='top' title='Security Deposit Type Cheque'>" . htmlspecialchars($validupto) . "</span>";
    }*/

$organisation  = $fetch->organisation;
$project_name  = $fetch->project_name;
$subproject_name = $fetch->subproject_name;
$prj_id        = $fetch->prj_id;
$subprj_id     = $fetch->subprj_id;
$dept_name     = $fetch->dept_name;
//-- purpose 
$prps_rl_nm    = $fetch->prps_rl_nm;
if ($prps_rl_nm == 0) {
    $purpose_dtls = "OTHERS(SPECIFY DETAILS)";
} else if ($prps_rl_nm == 2) {
    $purpose_dtls = "Insurance";
} else if ($prps_rl_nm == 3) {
    $purpose_dtls = "Finance";
} else if ($prps_rl_nm == 4) {
    $purpose_dtls = "New account Opening";
} else if ($prps_rl_nm == 5) {
    $purpose_dtls = "For Unsecured Loan";
} else if ($prps_rl_nm == 6) {
    $purpose_dtls = "DD";
} else if ($prps_rl_nm == 7) {
    $purpose_dtls = "FD";
} else if ($prps_rl_nm == 8) {
    $purpose_dtls = "Vendor";
} else if ($prps_rl_nm == 9) {
    $purpose_dtls = "Transporter";
} else if ($prps_rl_nm == 10) {
    $purpose_dtls = "Employee";
} else if ($prps_rl_nm == 1) {
    $purpose_dtls = "SUPPLY";
}
//--party or client Name-----
$party_name = $fetch->party_name;
// if($fetch->prps_typ==0){
//     echo $fetch->party_other_nm;
// }else{
//     $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
//     $res = mysqli_query($con, $sql);
//     $fthsplr = mysqli_fetch_object($res);
//     $suplrnm=$fthsplr->supplier_name;
//     echo $suplrnm;
// }

//--------------------

$bankname      = $fetch->bankname; //-Issue Bank Name
$accnum        = $fetch->accnum; //- Account No
$createdNam    = $fetch->fullname;
$crdt          = $fetch->created_on;
$created_on    = ($crdt != '') ? date('d-m-Y H:i:s', strtotime($crdt)) : '';
$created_by    = $fetch->created_by;
$approvestatus = $fetch->approvestatus;
$stage_no      = $fetch->stage_no;

$deptid = getdeptid($con, $created_by); //- department id 

?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 text-center"><b>View Cheque Entry Details</b>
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
                <h5 class="fw-bolder border-bottom">Basic:</h5>
            </div>
            <div class="col-lg-12 col-md-12 col-sm-12">
                <div class="panel-body p-2">
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Date : </label>
                                <?php echo $entrydate; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Entered By :</label>
                                <?php echo $createdNam; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Cheque Number : </label>
                                <?php echo $no_ofchq; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Request Number :</label>
                                <?php echo $chqRequniqnm; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Department :</label>
                                <?php echo $dept_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Cheque Type : </label>
                                <?php echo $chqtypDetail; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Purpose :</label>
                                <?php echo $purpose_dtls; ?>
                            </div>
                        </div>

                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Other Purpose if any :</label>
                                <?php if ($fetch->prps_other_nm != '') {
                                    echo $fetch->prps_other_nm;
                                } ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Party Name :</label>
                                <?php
                                echo $party_name;
                                // if($fetch->prps_typ==0){
                                //     echo $fetch->party_other_nm;
                                // }else{
                                //     $sql = "SELECT `supplier_name` FROM prj_supplier  where `status`='1' and `id`='$fetch->party_rl_nm' ";
                                //     $res = mysqli_query($con, $sql);
                                //     $fthsplr = mysqli_fetch_object($res);
                                //     $suplrnm=$fthsplr->supplier_name;
                                //     echo $suplrnm;
                                // }
                                ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label> Organisation : </label>
                                <?php echo $organisation; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label> Project : </label>
                                <?php echo $project_name; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label> Sub Project : </label>
                                <?php echo $subproject_name; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Issuing Bank :</label>
                                <?php echo $bankname; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Bank A/C No:</label>
                                <?php echo $accnum; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Cheque Request Amount :</label>
                                <b><?php echo $fetch->chqrqamnt; ?></b>
                                <b style="color:red;">(<?php echo AmountInWords($fetch->chqrqamnt); ?> Only)</b>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Previous Cheque Amount :</label>
                                <b><?php echo (round($fetch->prvchqisuamnt)); ?></b>
                                <b style="color:red;">(<?php echo AmountInWords(round($fetch->prvchqisuamnt)); ?> Only)</b>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Amount :</label>
                                <b><?php echo (round($amount)); ?></b>
                                <b style="color:red;">(<?php echo AmountInWords(round($amount)); ?> Only)</b>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Issuing Date : </label>
                                <?php echo $issuedate; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Valid From : </label>
                                <?php echo $validfrom; ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Valid Upto :</label>
                                <?php echo $validcolorDtls; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12" style="display:none">
                        <!--------------------Old Condition start----------------------->
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Received By: </label>
                                <?php
                                if ($fetch->rcvdby == 0) {
                                    echo "Not Given";
                                } else {
                                    $res = mysqli_query($con, "SELECT * FROM `mstr_emp` WHERE status='1' and id='$fetch->rcvdby'");   //chquniqnm
                                    $data = mysqli_fetch_object($res);
                                    echo $data->fullname;
                                }
                                ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Cheque status: </label>
                                <?php
                                if ($fetch->approvestatus == '0') {
                                    echo "<span style='color:orange'>Pending</span>";
                                }
                                if ($fetch->approvestatus == '5') {
                                    echo "<span style='color:orange'>Recheck</span>";
                                }
                                if ($fetch->approvestatus == '1' && $fetch->validupto >= $pdate && $fetch->pay_approval_stat != '2') {
                                    echo "<span style='color:green'>Live</span>";
                                }
                                if ($fetch->approvestatus == '1' && $fetch->validupto < $pdate && $fetch->pay_approval_stat != '2') {
                                    echo "<span style='color:red'>Expired</span>";
                                }
                                if ($fetch->approvestatus == '2') {
                                    echo "<span style='color:red'>Cancelled</span>";
                                }
                                if ($fetch->approvestatus == '3') {
                                    echo "<span style='color:red'>Returned</span>";
                                }
                                if ($fetch->approvestatus == '1' && $fetch->pay_approval_stat == '2') {
                                    echo "<span style='color:green'>Completed</span>";
                                }
                                if ($fetch->approvestatus == '6') {
                                    echo "<span style='color:orange'>Pending Return</span>";
                                }
                                if ($fetch->approvestatus == '7') {
                                    echo "<span style='color:orange'>Pending Cancel</span>";
                                } ?>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                            <div class="form-group">
                                <label>Received Status: </label>
                                <?php
                                if ($fetch->recvdstatus == '0') {
                                    echo "<span style='color:orange'>Pending</span>";
                                }
                                if ($fetch->recvdstatus == '1') {
                                    echo "<span style='color:green'>Issued</span>";
                                }
                                if ($fetch->recvdstatus == '2') {
                                    echo "<span style='color:green'>Accepted</span>";
                                } ?>
                            </div>
                        </div>
                        <!--------------------Old Condition End----------------------->
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12">
                        <div class="col-lg-4 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label style="display: block; margin-bottom: 10px; font-weight: bold;">Attachments:</label>
                                <div class="attachment-container">
                                    <?php
                                    $img_data = mysqli_query($con, "SELECT id,attach_img,reason,type_data,api_msg FROM `chq_entry_imgdtls` WHERE `chqenty_id` = '$fetch->id'");

                                    if (mysqli_num_rows($img_data) > 0) {
                                        while ($fetch_data = mysqli_fetch_object($img_data)) {
                                            if ($fetch_data->attach_img != '') {
                                    ?>
                                                <div style="padding: 8px 0; border-bottom: 1px solid #eee; display: flex; align-items: center; flex-wrap: wrap;">

                                                    <a href="javascript:void(0);"
                                                        data-toggle="modal"
                                                        data-target="#fstapvlExampleModal<?php echo $fetch_data->id; ?>"
                                                        style="text-decoration: none; color: #337ab7; font-weight: 500;">
                                                        <i class="fa fa-paperclip"></i> <?php echo $fetch_data->attach_img; ?>
                                                    </a>

                                                    <?php if ($fetch_data->type_data == '1'): ?>
                                                        <span class="label label-success" style="margin-left: 10px;">Verified</span>

                                                    <?php elseif ($fetch_data->type_data == '2'): ?>
                                                        <span class="label label-danger" style="margin-left: 10px;">Unverified</span>

                                                        <div style="flex-basis: 100%; margin-top: 5px; padding-left: 20px;">
                                                            <span class="text-danger" style="font-size: 11px; font-weight: bold; display: block;">
                                                                <i class="fa fa-exclamation-circle"></i> Reason: <?php echo $fetch_data->api_msg; ?>
                                                            </span>
                                                            <span class="text-info" style="font-size: 11px; font-weight: bold; display: block;">
                                                                <i class="fa fa-info-circle"></i> Remark: <?php echo $fetch_data->reason; ?>
                                                            </span>
                                                        </div>
                                                    <?php endif; ?>

                                                </div>

                                                <div class="modal fade" id="fstapvlExampleModal<?php echo $fetch_data->id; ?>" tabindex="-1" role="dialog">
                                                    <div class="modal-dialog" role="document">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <button type="button" class="close" data-dismiss="modal">&times;</button>
                                                                <h4 class="modal-title">Attachment Preview</h4>
                                                            </div>
                                                            <div class="modal-body text-center">
                                                                <embed src="cheque_enty_attachmt/<?php echo $fetch_data->attach_img; ?>" style="width:100%; height:500px;" type="application/pdf">
                                                                <hr>
                                                                <a href="dwnload_filecheque.php?download_file=<?php echo $fetch_data->attach_img; ?>" class="btn btn-primary">
                                                                    <i class="fa fa-download"></i> Download File
                                                                </a>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                    <?php
                                            }
                                        }
                                    } else {
                                        echo "<p class='text-muted'>No attachments found.</p>";
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-------- Approval Section start ---------->

                    <?php
                    //- status with
                    $main_id_name      = "id";
                    $histrytable          = "chq_issue_aprvl";
                    $history_fornid       = "chq_issue_id";
                    $histry_apvlid        = "aprvr_id";
                    $histry_act_status    = 'aprvr_stg';
                    $histry_remrk         = "remarks";
                    $stageColumnHistory   = "history_stage_no";
                    $group_id_nm     = "group_id";
                    $main_table_nm = "chqissueentry";
                    $main_table_stat_nm = 'approvestatus';
                    $main_table_stg_nm  = 'stage_no';
                    $where = "$history_fornid = $main_id_name ORDER BY `id` DESC LIMIT 1";
                    $group_id = getDbResult($con, $group_id_nm, $histrytable, $where);

                    $request_amount       = $amount;
                    $approver_dtls = checkbutton($con, $menuid, $stage_no, $approvestatus, $prj_id, $subprj_id, $deptid, $request_amount, $histrytable, $history_fornid, $id, $histry_apvlid, $histry_act_status, $created_by, $stageColumnHistory, $orgId, $group_id_nm, $group_id);

                    $approver = explode(",", $approver_dtls);
                    $cntapprvrs = count($approver);
                    if ($approvestatus == 1) {
                        $appr_code = "post";
                    } else {
                        $appr_code = "during";
                    }

                    $approver_query = mysqli_query($con, "SELECT `aprvr_id` FROM chq_issue_aprvl WHERE  chq_issue_id = '$id' AND aprvr_stg = '4' ORDER BY `updated_on` DESC LIMIT 1");
                    $cheqEnty_approver = mysqli_fetch_object($approver_query);
                    $approved_by = isset($cheqEnty_approver->aprvr_id) ? $cheqEnty_approver->aprvr_id : '';

                    $qry = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout WHERE layout.apprv_code='" . $appr_code . "' ORDER BY layout.name");

                    $tab_query = mysqli_query($con, "SELECT layout.name, layout.apprv_type, layout.apprv_code, layout.color FROM approval_layout layout ORDER BY layout.id ASC LIMIT 1");
                    ?>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="loading">
                        <div class="panel panel-default">
                            <?php if (in_array($sessionid, $approver) && ($approvestatus == 0 || $approvestatus == 2 || $approvestatus == 4)) { ?>
                                <div class="panel-heading clearfix p-1 bg-dark">
                                    <div class="pull-left">
                                        <div class="nav nav-pills">
                                            <?php
                                            $first_tab = true;
                                            // Store tabs in array to avoid multiple queries
                                            $tabs_array = array();
                                            while ($tab_row = mysqli_fetch_array($qry)) {
                                                $tabs_array[] = $tab_row;
                                            }

                                            foreach ($tabs_array as $index => $tab_item) {
                                                $show_tab = false;
                                                if ($approvestatus != 4 && $tab_item['name'] != "Release") {
                                                    $show_tab = true;
                                                } else if ($tab_item['name'] == "Release" && $approvestatus == 4 && $approved_by == $sessionid) {
                                                    $show_tab = true;
                                                }

                                                if ($show_tab) {
                                                    $active_class = ($first_tab) ? 'active' : '';
                                            ?>
                                                    <a class="btn <?php echo $active_class; ?>"
                                                        href="#tab_<?php echo $tab_item['name']; ?>"
                                                        role="button"
                                                        data-toggle="tab"
                                                        aria-expanded="<?php echo ($first_tab) ? 'true' : 'false'; ?>"
                                                        style="background-color: <?php echo $tab_item['color']; ?>;color:white;margin-right:5px;">
                                                        <?php echo $tab_item['name']; ?>
                                                    </a>
                                            <?php
                                                    $first_tab = false;
                                                }
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                                <div class="panel-body p-1">
                                    <div class="tab-content p-0">
                                        <?php
                                        $first_pane = true;
                                        // Use stored tabs array
                                        foreach ($tabs_array as $index => $tab_item) {
                                            $show_tab = false;
                                            if ($approvestatus != 4 && $tab_item['name'] != "Release") {
                                                $show_tab = true;
                                            } else if ($tab_item['name'] == "Release" && $approvestatus == 4 && $approved_by == $sessionid) {
                                                $show_tab = true;
                                            }

                                            if ($show_tab) {
                                                $pane_active_class = ($first_pane) ? 'active in' : '';
                                        ?>
                                                <div class="tab-pane fade <?php echo $pane_active_class; ?>"
                                                    id="tab_<?php echo $tab_item['name']; ?>">
                                                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                                        id="submit<?php echo $tab_item['name']; ?>Form">
                                                        <div class="row">
                                                            <?php if ($tab_item['name'] == "Hold") { ?>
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
                                                            <?php } ?>

                                                            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                                <div class="form-group">
                                                                    <div class="form-group">
                                                                        <label for="<?php echo $tab_item['name']; ?>">
                                                                            <h5 class="fw-bolder m-0"><?php echo $tab_item['name']; ?> Reason</h5>
                                                                        </label>
                                                                        <textarea class="form-control"
                                                                            name="<?php echo $tab_item['name']; ?>"
                                                                            id="<?php echo $tab_item['name']; ?>" rows="3"
                                                                            style="resize: none;" required=""
                                                                            placeholder="Mention briefly why you want to <?php echo $tab_item['name']; ?> it"></textarea>
                                                                        <div class="error-message"
                                                                            id="<?php echo $tab_item['name']; ?>_error"
                                                                            style="color: red; display: none;">Please enter a message.
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                                <input type="hidden" value="<?php echo $id; ?>" name="mainId" id="mainId">
                                                                <input type="hidden" name="menuid" value="<?= $menuid; ?>" id="menuid">
                                                                <input type="hidden" name="request_amount" value="<?= $request_amount; ?>" id="request_amount">
                                                                <input type="hidden" name="aprvl_status" value="<?= $approvestatus; ?>" id="aprvl_status">
                                                                <input type="hidden" name="created_id" value="<?= $created_by; ?>" id="created_id">
                                                                <input type="hidden" name="stage_no" value="<?= $stage_no; ?>" id="stage_no">
                                                                <input type="hidden" name="prj_id" value="<?= $prj_id; ?>" id="prj_id">
                                                                <input type="hidden" name="subprj_id" value="<?= $subprj_id; ?>" id="subprj_id">
                                                                <input type="hidden" name="orgn_id" value="<?= $organisation; ?>" id="orgn_id">
                                                                <input type="hidden" name="group_id" value="<?= $group_id; ?>" id="group_id">
                                                                <?php
                                                                $button_active = '';
                                                                while ($fetch_button = mysqli_fetch_array($tab_query)) {
                                                                    $button_active = $fetch_button['name'];
                                                                }
                                                                // Reset the pointer
                                                                mysqli_data_seek($tab_query, 0);
                                                                ?>
                                                                <input type="hidden" name="dynamic_button"
                                                                    value="<?= $button_active; ?>" id="dynamic_button">
                                                                <button type="button" name="<?php echo $tab_item['name']; ?>_Submit"
                                                                    id="<?php echo $tab_item['name']; ?>_Submit" value="Submit"
                                                                    class="btn mr-2 mt-4"
                                                                    onclick="tab_submit('<?php echo $tab_item['name']; ?>')"
                                                                    style="background-color: <?php echo $tab_item['color']; ?>;color:white">
                                                                    Submit
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                        <?php
                                                $first_pane = false;
                                            }
                                        }
                                        ?>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>

                    <!------------------- Approval Section end ----------->
                    <!-----Approval Trail Start------->
                    <?php
                    $resultapp = mysqli_query($con, "SELECT x.*,y.`fullname` FROM chq_issue_aprvl x LEFT JOIN mstr_emp y ON y.`id`=x.`aprvr_id` WHERE x.`chq_issue_id`='$id' ORDER BY x.id DESC");
                    if ($resultapp->num_rows > 0) {
                    ?>
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                            <div class="panel panel-default">
                                <div class="panel-heading bg-dark">
                                    <h5 class="fw-bolder m-0"><i class="fa-duotone fa-rectangle-list fa-beat"></i> Approved Trail:</h5>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body">
                                    <div class="table-responsive" style="max-height:230px">
                                        <table class="table table-striped table-bordered table-hover" style="overflow-x:auto;">
                                            <thead class="bg-dark" style="position: sticky; top: 0; z-index: 1;">
                                                <tr class="bg-success">
                                                    <th width="10%">Sl.NO</th>
                                                    <th width="10%">Status</th>
                                                    <th width="20%">Action By</th>
                                                    <th width="20%">Date and Time</th>
                                                    <th width="20%">Message</th>
                                                    <th width="20%">IP Address</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $i = 1;
                                                while ($row = mysqli_fetch_object($resultapp)) {
                                                    $stats        = $row->aprvr_stg;
                                                    $remarks      = $row->remarks;
                                                    $message_all  = $row->msg;
                                                    $updated_on   = ($row->updated_on != '') ? date('d-m-Y H:i:s', strtotime($row->updated_on)) : '';
                                                    if ($remarks != '') {
                                                        $remark_stat = $remarks;
                                                    } else {
                                                        if ($stats == '0') {
                                                            $remark_stat = "<b style='color:orange;'>Raised</b>";
                                                        }
                                                        if ($stats == '1') {
                                                            $remark_stat = "<b style='color:green;'>Live</b>";
                                                        }
                                                        if ($stats == '2') {
                                                            $remark_stat = "<b style='color:red;'>Cancelled</b>";
                                                        }
                                                        if ($stats == '3') {
                                                            $remark_stat = "<b style='color:#337ab7;'>Returned</b>";
                                                        }
                                                        if ($stats == '5') {
                                                            $remark_stat = "<b style='color:red;'>Recheck</b>";
                                                        }
                                                    }
                                                ?>
                                                    <tr>
                                                        <td><?php echo $i; ?></td>
                                                        <td><?php echo $remark_stat; ?></td>
                                                        <td><?php echo $row->fullname; ?></td>
                                                        <td><?php echo $updated_on; ?></td>
                                                        <td><?php echo $message_all; ?></td>
                                                        <td><?php echo $row->ip_address ? $row->ip_address : 'Not Available'; ?></td>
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
                    <?php
                    }
                    ?>
                    <!-----Approval Trail End--------->
                </div>
                <!-- /.panel -->
            </div>
            <!--// Body Ends Here -->
        </div>
    </section>
</div>
<!-- /#page-wrapper -->
<?php require_once('../../../new_footer.php'); ?>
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
            url: "chequeEntry_Approval_ajax.php",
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
                        title: 'Cheque Entry ' + tab_name,
                        text: 'Successfully ' + tab_name + '!',
                        type: 'success',
                        confirmButtonColor: '#31b0d5'
                    }, function() {
                        //window.history.back();
                        <?php
                        if (isset($_GET['types']) && $_GET['types'] == 'pending') {
                            echo 'window.location.href="../../../approvals/pendingapprovals.php";';
                        } else {
                            echo 'window.location.href="chequeEntry_apvr_List.php";';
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
<script>
    function get_excelpdf(option) {
        //alert(option);
        var id = "<?php echo $id; ?>";
        if (option == 1) {
            var viewAll = 'viewAll';
            window.location.replace("view_chequeEntry_pdf.php?action=" + viewAll + "&id=" + id);
        }
        if (option == 2) {
            var viewAll = 'viewAll';
            window.location.replace("view_chequeEntry_excel.php?action=" + viewAll + "&id=" + id);
        }
    }
</script>
<?php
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