<?php require_once('../../auth.php');
require_once('../../config.php');
require_once('../../workflownotif.php');
require_once '../../new_header.php';
include('../../approvalmatrixfunction.php');
include "../dbFunctions.php";
//======================================================================================
# Module Name: Finance Module
# Page Name: Adjustment invocie View page . By Sreedhar Panigrahi
# About Page: This page is used for Adjustment invoice view the form .
# Creation By: Sreedhar Panigrahi
# Creation Date: 18-10-2024
# Modification By: Sreedhar Panigrahi
# Modification Date: 19-10-2024 
# Database Tables: adjustment_entry,adjustment_entry_details,adjustment_history
//======================================================================================
$db = new Dbfunctions($con);
$user_ip = isset($_SERVER['HTTP_X_FORWARDED_FOR']) ? $_SERVER['HTTP_X_FORWARDED_FOR'] : $_SERVER['REMOTE_ADDR'];
$_SESSION['user_ip'] = $user_ip;
$sessionid = $_SESSION['ERP_SESS_ID'];
$Creatorname = $_SESSION['ERP_SESS_FULLNAME'];

?>
<title>Adjustment Invoice </title>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />
<link rel="stylesheet" href="custome_sty_Srp.css">

<?php
$adjustment_entID = $_GET['id'];
$previous = $_GET['prv'];
$url = "finance/AdjustmentAll/adjustmentEntList.php";
$menuid = getMenuById($con, $url);
$SiteDateFrmt = getdateformat($con);

$result = mysqli_query($con, "SELECT * FROM adjustment_entry WHERE id='$adjustment_entID'");
while ($fetchp = mysqli_fetch_object($result)) {
    $adj_no = $fetchp->adj_no;
    if ($adj_no == "") $adj_no = "XXXXXXXX";
    // $invoiceDate = $fetchp->manualdate;  //  This is column name is manual date but in old it storing the Curent date so in now also i am chaning #15-01-2025
    $invoiceDate = $fetchp->entry_date;  // This is actual manual date as per the Old data.
    $enterbyName = $fetchp->enterby;
    $empcode = $fetchp->empcode;
    $doc_path = $fetchp->doc_path;
    $status = $fetchp->status;
    $stageNo = $fetchp->stageNo;
    $org_id = $fetchp->org_id;
    $prjId = $fetchp->prjId;
    $sprjId = $fetchp->sprjId;

    $InvAmount = $fetchp->InvAmount;  //  this is amount which taken by (Sum of debit amount Or Sum of Credit Amount ) (debi_amount == Credit_amount)
}
?>

<div id="page-wrapper">
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <h4 class="alert-success p-2 fw-bolder text-center">Adjustment Voucher
                <span class="float-right list_icon " style="margin-top:2px">
                    <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                </span>
            </h4>
        </div>

    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <div class="panel panel-default" style="margin-bottom: 10px !important;">
                <div class="panel-heading" style="background-color: #e1e0d1;">
                    <h5 class="p-0 m-0">Voucher Details</h5>
                </div>
                <div class="panel-body p-1">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 " style="padding:0px 0px 5px 0px">
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="invtp">Invoice Type</label>
                                <input type="text" class="form-control" name="invtp" id="invtp" value="Adjustment" disabled>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="invno">Invoice No.</label>
                                <input type="text" name="invno" id="invno" class="form-control" autocomplete="off" placeholder="Invoice No." value="<?php echo $adj_no; ?>" disabled>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="org">Organization</label>
                                <?php
                                $sqs = mysqli_query($con, "SELECT organisation FROM prj_organisation WHERE status='1' AND id = '$org_id'") or die(mysqli_error($con));
                                while ($rsm = mysqli_fetch_array($sqs)) {
                                    $organisation_name = $rsm['organisation'];
                                }
                                ?>
                                <input type="text" name="orgs" id="orgs" class="form-control" value="<?php echo $organisation_name; ?>" disabled>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="pname">Project Name</label>
                                <?php
                                if($prjId ==''){
                                    $pname = 'Not Available';
                                }else {
                                    $pname = $db->shownamefromidAlt('pname', 'prj_project', "id= $prjId");
                                }
                                ?>
                                <input type="text" name="prj" id="prj" class="form-control" value="<?php echo $pname; ?>" disabled>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="spname">Sub-Project Name</label>
                                <?php
                                if($sprjId ==''){
                                    $spname = 'Not Available';
                                }else {
                                    $spname = $db->shownamefromidAlt('spname', 'prj_subproject', "id= $sprjId");
                                }
                                ?>
                                <input type="text" name="sprj" id="sprj" class="form-control" value="<?php echo $spname; ?>" disabled>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="dtt">Invoice Date</label>
                                <input type="text" name="dtt" class="form-control" placeholder="DD-MM-YYYY" value="<?php echo date('d-m-Y', strtotime($invoiceDate)); ?>" disabled>
                            </div>
                        </div>

                        <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label for="enteredby">Entered By</label>
                                <input type="text" name="enteredby" id="enteredby" class="form-control" value="<?php echo $enterbyName; ?>" disabled>
                            </div>
                        </div>

                        <div class="col-lg-6 col-md-8 col-sm-6 col-xs-10">
                                    <div class="form-group">
                                        <label for="Product">Attachments: </label><br>
                                        <?php
                                        $paths = explode(",", $doc_path);
                                        $images = array();
                                        $pdfs = array();
                                        $docs = array(); // For Word and Excel files
                                
                                        foreach ($paths as $path) {
                                            $path = trim($path);
                                            if (!empty($path)) {
                                                $fileInfo = pathinfo($path);
                                                $extension = strtolower($fileInfo['extension']);
                                
                                                // Categorize files by extension
                                                if (in_array($extension, array('jpeg', 'jpg', 'png', 'gif'))) {
                                                    $images[] = $path;
                                                } elseif (in_array($extension, array('pdf'))) {
                                                    $pdfs[] = $path;
                                                } elseif (in_array($extension, array('doc', 'docx', 'xls', 'xlsx', 'csv'))) {
                                                    $docs[] = $path;
                                                }
                                            }
                                        }
                                
                                        // Display images
                                        echo '<div class="form-group" style="display: flex; flex-wrap: wrap;">';
                                        foreach ($images as $path) {
                                            echo '<div class="text-center m-2" style="height:100px;width:150px" id="imgDiv">';
                                            echo '<img class="m-0" src="../' . $path . '" class="thumbnail" alt="Image"  width="150" height="100">';
                                            echo '<a href="../' . $path . '" download="' . basename($path) . '" target="_blank">Download Attachment</a>';
                                            echo '</div>';
                                        }
                                        echo '</div>';
                                
                                        // Display PDFs, Word, and Excel files
                                        if (!empty($pdfs) || !empty($docs)) {
                                            echo '<div>';
                                            if (!empty($pdfs)) {
                                                echo '<label for="pdfLabel">PDFs: </label><br>';
                                                foreach ($pdfs as $path) {
                                                    echo '<a href="../' . $path . '" target="_blank" style="color:blue">' . basename($path) . '</a><br>';
                                                }
                                            }
                                
                                            if (!empty($docs)) {
                                                echo '<label for="docLabel">Word/Excel Files: </label><br>';
                                                foreach ($docs as $path) {
                                                    echo '<a href="../' . $path . '" target="_blank" style="color:green">' . basename($path) . '</a><br>';
                                                }
                                            }
                                            echo '</div>';
                                        }
                                        ?>
                                    </div>
                                 </div>

                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0" id="getdtll">
                        <div class="table-responsive">
                            <table id="aptbl" class="table table-striped table-bordered table-hover order_teb" style="margin-bottom: 0px;">
                                <thead>
                                    <tr style="background-color: gainsboro;">
                                        <th class="text-center">Sl. No</th>
                                        <th class="text-center">Debit/Credit</th>
                                        <th class="text-center">Invoice Type</th>
                                        <th class="text-center">Name</th>
                                        <th class="text-center">Debit</th>
                                        <th class="text-center">Credit</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    <?php
                                    $i = 1;
                                    $totam = 0;
                                    $totls = 0;

                                    $result = mysqli_query($con, "SELECT * FROM adjustment_entry_details WHERE adj_id='$adjustment_entID'");
                                    while ($fetchp = mysqli_fetch_object($result)) {
                                        $idd = $fetchp->id;
                                        $dc_typ = $fetchp->dc_typ;   // Debit or Credit 
                                        $inv_typ = $fetchp->inv_typ;   //  particular or Category
                                        $nm = $fetchp->nm;  // head type or name
                                        $dbt = $fetchp->dbt;  //  debit amount
                                        $crdt = $fetchp->crdt;  //  credit amount


                                        if ($dc_typ == '1') $ivv = "Debit";
                                        else $ivv = "Credit";
                                        $getbmsqr = mysqli_query($con, "SELECT * FROM `fin_grouping_subtype`  WHERE id='$inv_typ' AND `status`='1'");
                                        while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                            $id = $fthbms->id;
                                            $subtypenm = $fthbms->subtypenm;
                                            $lnkwith = $fthbms->lnkwith;
                                            $col_nm = $fthbms->col_nm;
                                        }
                                        if ($col_nm != '') {
                                            $qury = mysqli_query($con, "SELECT id,$col_nm FROM $lnkwith WHERE id='$nm'");
                                            while ($row = mysqli_fetch_object($qury)) {
                                                $col_nms = $row->$col_nm;
                                            }
                                        } else $col_nms = "NA";
                                        $debitgTot += $dbt;
                                        $credigTot += $crdt; ?>
                                        <tr class="bg-org">
                                            <td align="center"><?php echo $i; ?></td>
                                            <td align="center"><?php echo $ivv; ?></td>
                                            <td align="center"><?php echo $subtypenm; ?></td>
                                            <td align="center">
                                                <?php
                                                $trans_for1 = $fetchp->trans_for;
                                                if ($inv_typ == 12 && $trans_for1 == 2) {
                                                    $trans_for = 'RESCO';
                                                    $prj = $fetchp->prj;
                                                    $subprj = $fetchp->subprj;
                                                    $unit = $fetchp->unit;
                                                    /* get project name*/
                                                    $get_prj = mysqli_query($con, "SELECT id, pname FROM `prj_project` WHERE id='$prj' ");
                                                    $fthprj = mysqli_fetch_object($get_prj);
                                                    $project_name = $fthprj->pname;
                                                    /* get sub project name*/
                                                    $get_subprj = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` WHERE id='$subprj' ");
                                                    $fth_subprj = mysqli_fetch_object($get_subprj);
                                                    $sub_prjname = $fth_subprj->spname;
                                                    /* get unit name*/
                                                    $get_untdtls = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` WHERE `id`='$unit'");
                                                    $ftch_untdtls = mysqli_fetch_object($get_untdtls);
                                                    $unit_name = $ftch_untdtls->unitname;
                                                    echo $col_nms . " (Client),<br>" . $trans_for . " (Type),<br>" . $project_name . " (Project),<br>" . $sub_prjname . " (Subproject),<br>" . $unit_name . " (Unit)";
                                                ?>

                                                <?php
                                                } else if ($inv_typ == 12 && $trans_for1 == 1) {
                                                    $trans_for = 'EPC';
                                                    echo $col_nms . " (Client),<br>" . $trans_for . " (Type)";
                                                } else echo $col_nms;
                                                ?>
                                            </td>
                                            <td class="text-right"><?php echo $db->formatIndianCurrencySP($dbt, '1'); ?></td>
                                            <td class="text-right"><?php echo $db->formatIndianCurrencySP($crdt, '1'); ?></td>
                                        </tr>
                                    <?php
                                        $i++;
                                    } ?>
                                </tbody>

                                <tfoot>

                                    <tr>
                                        <td class="text-right" colspan="4"><b>Grand Total :- </b></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($debitgTot, 1); ?></td>
                                        <td class="text-right"><?php echo $db->formatIndianCurrencySP($credigTot, 1); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-right" colspan="4"><b>Total Invoice Amount in Words :- </b></td>
                                        <td class="text-left text-danger" colspan="2" style="font-weight: bold;"><?php echo $db->AmountInWords($InvAmount) . ' Only'; ?></td>
                                    </tr>
                                </tfoot>
                            </table>

                        </div>
                    </div>
                    <div id="chkinvs"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
            <?php
            $checkHistory  = $db->noofRecordcheck('id', 'adjustment_actn_history', "adj_id=$adjustment_entID");
            if ($checkHistory != 0) { ?>
                <div class="panel panel-default" style="margin-bottom: 10px !important;">
                    <div class="panel-heading" style="background-color: #e1e0d1;">
                        <h5 class="p-0 m-0">Action History</h5>
                    </div>
                    <div class="panel-body p-1">
                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 table-responsive">
                            <table class="table table-striped table-hover table-bordered" style="margin-bottom: 0px;">
                                <thead>
                                    <tr style="background-color: gainsboro;">
                                        <th class="text-center align-middle">Status</th>
                                        <th class="text-center align-middle">By</th>
                                        <th class="text-center align-middle">Message/ Instruction</th>
                                        <th class="text-center align-middle">Date</th>
                                        <th class="text-center align-middle">Time</th>
                                        <th class="text-center align-middle">IP Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $getbmsqr = mysqli_query($con, "SELECT b.*, a.fullname FROM adjustment_actn_history b LEFT JOIN mstr_emp a ON a.id=b.CreatedBy WHERE b.adj_id=$adjustment_entID");
                                    while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                        $remark = $fthbms->remark;
                                        $fullname = $fthbms->fullname;
                                        $descp = $fthbms->descp;
                                        $appv_ips = $fthbms->ip_address;
                                        $statusAk = $fthbms->status;
                                        $cret_date = date($SiteDateFrmt, strtotime($fthbms->createdDt));
                                        $cret_time = date("H:i a", strtotime($fthbms->createdDt));
                                        $SpStatusFun  = getStsandStsdtlsStyle($statusAk);
                                        $detststyle = $SpStatusFun['detststyle'];
                                    ?>
                                        <tr>
                                            <td class="text-center align-middle <?php echo $detststyle; ?>"><?php echo $remark; ?></td>
                                            <td class="text-center align-middle"><?php echo $fullname; ?></td>
                                            <td class="text-center align-middle"><?php echo $descp; ?></td>
                                            <td class="text-center align-middle"><?php echo $cret_date; ?></td>
                                            <td class="text-center align-middle"><?php echo $cret_time; ?></td>
                                            <td class="text-center align-middle"><?php echo $appv_ips; ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            <?php
            } else {
                $result3 = mysqli_query($con, "SELECT descp,approved_by,approval_desc,approval_date,in_app_date,in_app_desc,in_app_by FROM adjustment_entry WHERE id='$adjustment_entID'");
                while ($fetchp3 = mysqli_fetch_object($result3)) {

                    $Raiserdescp = $fetchp3->descp;
                    $approved_by = $fetchp3->approved_by;
                    $approval_desc = $fetchp3->approval_desc;
                    $approval_date = $fetchp3->approval_date;
                    $fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $approved_by");
                    if ($status == 0) $status_name = "<strong style='color:orange;'>Pending</strong>";
                    else if ($status == 2) {
                        $status_name = "<strong style='color:yellowgreen;'>Initially Approved</strong>";
                        $approval_desc = $fetchp3->in_app_desc;
                        $fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
                        $approval_date = $fetchp3->in_app_date;
                    } else if ($status == 1) {
                        $status_name = "<strong style='color:green;'>Approved</strong>";
                        //$status_name="<strong style='color:yellowgreen;'>Initially Approved</strong>";
                        $in_approval_desc = $fetchp3->in_app_desc;
                        $in_fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
                        $in_approval_date = $fetchp3->in_app_date;
                    } else if ($status == 6) {
                        $status_name = "<strong style='color:red;'>Cancelled</strong>";
                        if ($fetchp3->approved_by == '' || $fetchp3->approved_by == NULL) {
                            $approval_desc = $fetchp3->in_app_desc;
                            $fullname = $db->shownamefromidAlt('fullname', 'mstr_emp', "id= $fetchp3->in_app_by");
                            $approval_date = $fetchp3->in_app_date;
                        }
                    }
                } ?>
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <div class="row">
                            <div class="col-lg-12 col-md-12 col-sm-12">
                                <div class="form-group">
                                    <strong>Creator Description : <?= $in_fullname ?> on <?= $Raiserdescp ?></strong>.
                                </div>
                            </div>
                            <?php
                            if ($status == 1) { ?>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="dtt">Initial Approval Description : </label>
                                        <?= $in_approval_desc ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <strong>Initially Approved By <?= $in_fullname ?> on <?= $in_approval_date ?></strong>.
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="dtt">Approval Description : </label>
                                        <?= $approval_desc ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <strong>Approved By <?= $fullname ?> on <?= $approval_date ?></strong>.
                                    </div>
                                </div>
                            <?php } else if ($status == 2) { ?>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="dtt">Initial Approval Description : </label>
                                        <?= $approval_desc ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <strong>Initially Approved By <?= $fullname ?> on <?= $approval_date ?></strong>.
                                    </div>
                                </div>
                            <?php } else if ($status == 6) { ?>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <label for="dtt">Cancel Description : </label>
                                        <?= $approval_desc ?>
                                    </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12">
                                    <div class="form-group">
                                        <strong>Cancelled By <?= $fullname ?> on <?= $approval_date ?></strong>.
                                    </div>
                                </div>
                            <?php }
                            ?>
                        </div>
                    </div>
                </div>
            <?php
            } ?>
        </div>
    </div>

    <form name="form" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
        <?php

        $gettable = 'adjustment_actn_history'; //refference table
        $colfield1 = 'adj_id'; //refference table  ref_id column name
        $colfield2 = 'CreatedBy'; //reffernece tbale column name
        $colfield3 = 'status'; //reffernce table status column name
        $stagenmHistrytble = 'stageNo';
        $deptid = getdeptid($con, $empcode);

        $approver =  checkbutton($con, $menuid, $stageNo, $status, '', '', $deptid, $InvAmount, $gettable, $colfield1, $adjustment_entID, $colfield2, $colfield3, $empcode, $stagenmHistrytble);

        $approvers_array = explode(",", $approver);
        $cntapprvrs = count($approvers_array);

        // print_r($approvers_array);
        // echo "<br>";
        // echo $sessionid;
        ?>

        <?php if (in_array($sessionid, $approvers_array) && $status != 6 && $status != 1) { ?>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">

                    <input type="hidden" name="InvCreator" id="InvCreator" value="<?php echo $empcode; ?>">
                    <input type="hidden" name="status" id="status" value="<?php echo $status; ?>">
                    <input type="hidden" name="stageNo" id="stageNo" value="<?php echo $stageNo; ?>">
                    <input type="hidden" name="adjustment_entID" id="adjustment_entID" value="<?php echo $adjustment_entID; ?>">
                    <input type="hidden" name="project" id="project" value=""> <!--- Hear in Adjustment Etnry we can't get specific Project--->
                    <input type="hidden" name="subproj" id="subproj" value=""> <!--- Hear in Adjustment Etnry we can't get specific Sub-Project--->
                    <input type="hidden" name="totalInvAmount" id="totalInvAmount" value="<?php echo $InvAmount; ?>">

                    <div class="panel panel-default" style="margin-bottom: 10px !important;">
                        <div class="panel-heading clearfix p-1 " style="background-color: #e1e0d1;">
                            <div class="pull-left">
                                <div class="nav nav-pills">
                                    <?php
                                    if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) {
                                    ?>
                                        <ul class="nav nav-tabs ">
                                            <li class="btn btn-success mr-1" onclick="callme('approve')">Approve</li>

                                            <li class="btn btn-warning mr-1" onclick="callme('recheck')">Recheck</li>

                                            <li class="btn btn-danger mr-1" onclick="callme('reject')">Reject</li>

                                            <li class="btn btn-info mr-1" onclick="callme('hold')">Hold</li>
                                        <?php } else if (in_array($sessionid, $approvers_array) && $status == 4 && $status != 6 && $cntapprvrs != 0) { ?>

                                            <li class="btn btn-primary mr-1" onclick="callme('release')">Release</li>
                                        <?php } ?>
                                        </ul>

                                </div>
                            </div>

                        </div>

                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0 ">

                                <div class="tab-content p-0" id="tab_cntent">
                                    <?php if ($status != 4) { ?>
                                        <div class="tab-pane fade active in" id="approvel-pills">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="approve">
                                                            <h5 class="fw-bolder m-0">Approver Message</h5>
                                                        </label>
                                                        <textarea class="form-control" name="appr_msg" id="appr_msg" rows="3" style="resize: none;" placeholder="Mention Description"></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">

                                                    <button type="submit" name="approve_submit" id="approve_Submit" onclick="return aprve()" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php } else { ?>
                                        <div class="tab-pane fade active in" id="release-pills">
                                            <div class="row">
                                                <!-- <form action="util_approve.php" method="post" enctype="multipart/form-data" id="releaseformdata"> -->
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0">Release Message</h5>
                                                        </label>
                                                        <textarea class="form-control" name="release_msg" id="release_msg" rows="3" style="resize: none;" required="" placeholder=""></textarea>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <button type="submit" name="release_Submit" id="release_Submit" onclick="return rels()" class="btn btn-success mr-2 mt-4">Submit</button>
                                                </div>
                                                <!-- </form> -->
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </form>


</div>
</div>


<script>
    $(document).ready(function() {
        $('#backButton').on('click', navigateBack);
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function(result) {
                console.log(result);
            },
            onRotate: function(result) {
                console.log(result);
            },
        });
        document.addEventListener('contextmenu', function(e) {
            // alert('Right Cliks Not Allowed')
            e.preventDefault();
        });
    });

    function navigateBack(event) {
        event.preventDefault();
        const previousPageURLs = sessionStorage.getItem('previousPageURLsadj');
        if (previousPageURLs) {
            window.location.href = previousPageURLs;
        } else {
            <?php
            $redirectUrl = '';
            if ($previous == 'lst1') {
                $redirectUrl = 'adjustmentEntList.php';
            } else if ($previous == 'lst2') {
                $redirectUrl = 'adjustmentApvList.php';
            } else if ($previous == 'lst3') {
                $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
            } else {
                $redirectUrl = SITE_URL . "/basic/index.php";
            }
            echo "window.location.href = '" . addslashes($redirectUrl) . "';";
            ?>
        }
    }
</script>


<script>
    function formSubmit(FormType) {
        var formElement = document.querySelector("form[name='form']");
        var formData = new FormData(formElement); // Use form element to populate FormData

        console.log([...formData]); // Log FormData content (converts FormData into an array to visualize)

        formData.append('formType', FormType); // Append formType to the FormData
        formData.append('invno', $("#invno").val());
        if (FormType == 'CancelSubmit') {
            formData.append('invno', $("#invno").val());
        }
        $.ajax({
            url: 'adj_Inv_Submission_handling.php', // URL to handle the form
            type: 'POST',
            data: formData,
            contentType: false, // Important for file upload
            processData: false, // Important for file upload
            success: function(response) {
                if (typeof response === "string") {
                    response = JSON.parse(response);
                }
                if (response.status == 'success') {
                    alert(response.message);
                    // Update the pending invoice count (store in localStorage)
                    // Fetch current count from localStorage or use fallback (PHP generated count)
                    let currentCount = parseInt(localStorage.getItem('pendingInvoices') || 11, 10);

                    // Decrease count by 1
                    if (currentCount > 0) {
                        let newCount = currentCount - 1;
                        localStorage.setItem('pendingInvoices', newCount); // Update storage
                    }
                } else if (response.status == 'error') {
                    alert(`${response.message}, or contact our support team for assistance.`)
                    console.log(response.message);
                }

                const previousPageURLs = sessionStorage.getItem('previousPageURLsadj');
                if (previousPageURLs) {
                    window.location.href = previousPageURLs;
                } else {
                    <?php
                    $redirectUrl = '';
                    if ($previous == 'lst1') {
                        $redirectUrl = 'adjustmentEntList.php';
                    } else if ($previous == 'lst2') {
                        $redirectUrl = 'adjustmentApvList.php';
                    } else if ($previous == 'lst3') {
                        $redirectUrl = SITE_URL . "/basic/approvals/pendingapprovals.php";
                    } else {
                        $redirectUrl = SITE_URL . "/basic/index.php";
                    }
                    echo "window.location.href = '" . addslashes($redirectUrl) . "';";
                    ?>
                }

            },
            error: function(error) {
                console.error('Error submitting form:', error); // Log errors if any
                alert("There was an error submitting the form.");
                window.location.href = "vw_adjustment_inv.php?id=<?php echo $adjustment_entID; ?>";
            }
        });
    }


    function callme(type) {
        $.ajax({
            url: "modals.php",
            method: "POST",
            data: {
                type: type
            },
            success: function(data) {
                var $tabContent = $('#tab_cntent');
                $tabContent.empty();
                var obj = JSON.parse(data);
                $tabContent.html(obj['pgHtml']);
            }

        });
    }

    function aprve() {
        var msg = $('#appr_msg').val().trim();
        if (msg === '') {
            alert('Please provide the Message !')
            $("#appr_msg").css("border", 'red');
            $('#appr_msg').css("border", "1px solid red");
            $('#appr_msg').focus();
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Approve ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the default action if user cancels
        } else {
            event.preventDefault();
            formSubmit('ApproveSubmit')
        }
    }


    function cencel() {
        var msg = $('#cancel_rf').val().trim();
        if (msg === '') {
            $("#cancel_rf").css("border", 'red');
            $("#cancel_rf").css("border", "1px solid red");
            $('#cancel_rf').focus();
            alert('Please provide a reject reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Reject ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('CancelSubmit') // Submit the form if user confirms
        }
    }

    function reck() {
        var msg = $('#rechk_msg').val().trim();
        if (msg === '') {
            alert('Please provide the Message !')
            $("#rechk_msg").css("border", 'red');
            $('#rechk_msg').css("border", "1px solid red");
            $('#rechk_msg').focus();
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Recheck ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the default action if user cancels
        } else {
            event.preventDefault();
            formSubmit('RecheckSubmit')
        }
    }

    function hold() {
        var hold_days = $("#hold_days").val();
        var msg = $('#hold_msg').val().trim();
        if (hold_days == "") {
            $("#hold_days").css('border', '1px solid red');
            $("#hold_days").focus();
            return false;
        }
        if (msg === '') {
            $("#hold_msg").css("border", "1px solid red");
            $('#hold_msg').focus();
            alert('Please provide a Hold reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Hold ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('HoldSubmit') // Submit the form if user confirms
        }
    }

    function rels() {
        var msg = $('#release_msg').val().trim();
        if (msg === '') {
            $("#hold_msg").css("border", "1px solid red");
            $('#hold_msg').focus();
            alert('Please provide a Release reason.');
            return false;
        }
        var confirmAction = confirm("Are you sure you want to Release ?");
        if (!confirmAction) {
            event.preventDefault(); // Cancel the form submission if user cancels
        } else {
            event.preventDefault();
            formSubmit('ReleaseSubmit') // Submit the form if user confirms
        }
    }
</script>


<!-- /#page-wrapper -->
<?php require_once('../../new_footer.php'); ?>