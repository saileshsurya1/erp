<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once '../../new_header.php';
require_once('../../workflownotif.php');
include('../../approvalmatrixfunction.php');
//======================================================================================
# Module Name: Finance Module
# Page Name: Adjustment Invoice Entry Form . By Sreedhar Panigrahi
# About Page: This page is used for Tranport invoice entry Form php pagination.
# Creation By: Sreedhar Panigrahi
# Creation Date: 15-10-2023
# Modification By: Sreedhar Panigrahi
# Modification Date: 03-10-2024 
# Database Tables: adjustment_entry,adjustment_entry_detils,adjustment_entry_actn_history
//======================================================================================
?>
<title>Adjustment Invoice Etnry</title>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/js/intlTelInput-jquery.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/16.0.8/css/intlTelInput.css" />

<script src="adjustmentInvFormAllScript.js"></script>
<link rel="stylesheet" href="custome_sty_Srp.css">

<?php
$sessionid = $_SESSION['ERP_SESS_ID'];
$Sessionname = $_SESSION['ERP_SESS_FULLNAME'];

$adjustment_entID = $_GET['id'];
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

    if (!empty($invoiceDate)) {
        $formattedDate = date('d-m-Y', strtotime($invoiceDate));
    } else {
        $formattedDate = ''; // Leave empty if $invoiceDate is not set
    }
}

?>


<div id="page-wrapper" style="overflow: hidden;">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                <h4 class="alert-success p-2 fw-bolder text-center">ADJUSTMENT INVOICE
                    <span class="float-right list_icon " style="margin-top:2px">
                        <a href="" id="backButton"><i class="fa-duotone fa-square-left fa-xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <form name="AdjInvoiceform" id="AdjInvoiceform" method="post" class="forms-sample" onkeydown="return event.key != 'Enter';" enctype="multipart/form-data">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
                    <div class="panel panel-default">
                        <div class="panel-body p-1">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" style="padding:18px 0px 0px 0px">
                                <!-- Any Body filed comes hear -->
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="jobordr">Organization</label>
                                        <select name="orgs" id="orgs" class="form-control select2" onchange="getProjectList()">
                                            <option value="">---Select Org---</option>
                                            <?php
                                            $sqs = mysqli_query($con, "SELECT id,organisation FROM prj_organisation WHERE status='1'") or die(mysqli_error($con));
                                            while ($rsm = mysqli_fetch_array($sqs)) {
                                                $idds = $rsm['id'];
                                                $organisation = $rsm['organisation'];
                                            ?>
                                                <option value="<?php echo $idds; ?>" <?php if ($org_id == $idds) echo 'selected'; ?>><?php echo $organisation; ?></option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <label for="">Project Name</label>
                                    <select name="prjName" id="prjName" class="form-control select2" onchange="getSubProjectList()">
                                        <option value="">---Select Project---</option>
                                        <?php
                                        $sqPrj = mysqli_query($con, "SELECT id, pname FROM prj_project WHERE status='1' AND id != '0' AND  (ptype_org='$org_id' OR ptype='Corporate')") or die(mysqli_error($con));
                                        while ($rsPrj = mysqli_fetch_array($sqPrj)) {
                                            $idPrj = $rsPrj['id'];
                                            $pname = $rsPrj['pname']; ?>
                                            <option value="<?php echo $idPrj; ?>" <?php if ($prjId == $idPrj) echo 'selected'; ?>><?php echo $pname; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <label for="">Sub-Project Name</label>
                                    <select name="sprjName" id="sprjName" class="form-control select2">
                                        <option value="">---Select Sub Project---</option>
                                        <?php
                                        $sqsSpj = mysqli_query($con, "SELECT id, spname FROM prj_subproject WHERE  pid='$prjId' AND id != '0' AND status='1'") or die(mysqli_error($con));
                                        while ($rsmSpj = mysqli_fetch_array($sqsSpj)) {
                                            $idSpj = $rsmSpj['id'];
                                            $spname = $rsmSpj['spname']; ?>
                                            <option value="<?php echo $idSpj; ?>" <?php if ($sprjId == $idSpj) echo 'selected'; ?>><?php echo $spname; ?></option>
                                        <?php
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="dtt">Invoice Date</label>
                                        <!--<input type="text" name="invDate" id="invDate" class="form-control" placeholder="DD-MM-YYYY" value="<?php // echo $invoiceDate; 
                                                                                                                                                ?>">-->
                                        <input type="text" name="invDate" id="invDate" class="form-control" placeholder="DD-MM-YYYY" value="<?php echo $formattedDate; ?>">

                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12"> <!---- file input-->
                                    <div class="form-group">
                                        <label for="attchfile">Upload Doc</label>
                                        <input type="file" name="attchfile" id="attchfile" class="form-control btn btn-warning p-1">
                                        <label class="form-group text-danger" for="note" style="margin:auto;margin-right:0px"> ** Note : For Update the File Please select a Attachment !</label>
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
                                    <input type="hidden" name="oldAttachment" id="oldAttachment" value="<?php echo $path; ?>" readonly>
                                </div>


                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12" id="getdtll">
                                <div class="table-responsive">
                                    <table id="aptbl" class="table table-striped table-bordered table-hover order_teb" style="margin-bottom: 18px !important">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th width="10%" class="text-center">Debit/Credit</th>
                                                <th width="15%" class="text-center">Particulars</th>
                                                <th width="50%" class="text-center">Head</th>
                                                <th width="10%" class="text-center">Debit</th>
                                                <th width="10%" class="text-center">Credit</th>
                                                <th class="text-center">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody class="dtlsEntrybody">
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
                                                $trans_for1 = $fetchp->trans_for;
                                                $prj = $fetchp->prj;
                                                $subprj = $fetchp->subprj;
                                                $unit = $fetchp->unit;

                                                $debitgTot += $dbt;
                                                $credigTot += $crdt; ?>

                                                <tr>
                                                    <td>
                                                        <select name="dbcd[]" class="form-control dbcd select2" onchange="getValues()">
                                                            <option value="1" <?php if ($dc_typ == 1) echo 'selected'; ?>>Debit</option>
                                                            <option value="2" <?php if ($dc_typ == 2) echo 'selected'; ?>>Credit</option>
                                                        </select>
                                                    </td>
                                                    <td>
                                                        <select name="ityp[]" id="ityp<?php echo $i; ?>" class="form-control select2" onchange="getName(this.value , <?php echo $i; ?>)">
                                                            <option value="">---Select---</option>
                                                            <?php
                                                            $getbmsqr = mysqli_query($con, "SELECT id,subtypenm FROM `fin_grouping_subtype`  WHERE `status`='1'");
                                                            while ($fthbms = mysqli_fetch_object($getbmsqr)) {
                                                                $subtypenm = $fthbms->subtypenm;
                                                                $subtypenm = ucwords(strtolower($subtypenm)); ?>
                                                                <option value="<?php echo $fthbms->id; ?>" <?php if ($id == $fthbms->id) echo 'selected'; ?>><?php echo $subtypenm; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </td>
                                                    <!-- Upto this is ok cleared -->

                                                    <td>
                                                        <div class="getnm1">
                                                            <select name="nm[]" id="nm<?php echo $i; ?>" class="form-control select2" onchange="get_prjdtls(this.value, <?php echo $i; ?>);">
                                                                <?php
                                                                if ($col_nm != '') {
                                                                    $qury = mysqli_query($con, "SELECT id,$col_nm FROM $lnkwith ");
                                                                    while ($row = mysqli_fetch_object($qury)) {
                                                                        $idsf = $row->id;
                                                                        $col_nms = $row->$col_nm; ?>
                                                                        <option value="<?php echo $idsf; ?>" <?php if ($idsf == $nm) echo 'selected'; ?>><?php echo $col_nms; ?></option>
                                                                    <?php }
                                                                } else {
                                                                    $col_nms = "NA"; ?>
                                                                    <option value="<?php echo $nm; ?>" selected><?php echo $col_nms; ?></option>
                                                                <?php }
                                                                ?>
                                                            </select>
                                                        </div>
                                                        <div class="row" style="margin-top: 10px; display:<?php if ($inv_typ == 12) echo 'block';
                                                                                                            else echo 'none'; ?>" id="show_epc_resco1">
                                                            <div class="col-md-3">
                                                                <select class="form-control select2" name="trans_for[]" id="trans_for<?php echo $i; ?>" onchange="show_rescodtls(this.value, <?php echo $i; ?>)">
                                                                    <option value="">---Select---</option>
                                                                    <option value="1" <?php if ($trans_for1 == 1) echo 'selected'; ?>>EPC</option>
                                                                    <option value="2" <?php if ($trans_for1 == 2) echo 'selected'; ?>>RESCO</option>
                                                                </select>
                                                            </div>
                                                            <div id="showresco_dtls1" style="display:<?php if ($trans_for1 == 2) echo 'block';
                                                                                                        else echo 'none'; ?>">
                                                                <div class="col-md-3">
                                                                    <select name="prj[]" id="prj<?php echo $i; ?>" class="form-control select2" onchange="get_subprjdtls(this.value, <?php echo $i; ?>)">
                                                                        <option value="">---Select---</option>
                                                                        <?php
                                                                        $qury = mysqli_query($con, "SELECT id, pname FROM `prj_project` ");
                                                                        while ($row = mysqli_fetch_object($qury)) {
                                                                            $idsf = $row->id;
                                                                            $pname = $row->pname; ?>
                                                                            <option value="<?php echo $idsf; ?>" <?php if ($idsf == $prj) echo 'selected'; ?>><?php echo $pname; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <select name="subprj[]" id="subprj<?php echo $i; ?>" class="form-control select2" onchange="get_untnmdtls(this.value, <?php echo $i; ?>)">
                                                                        <option value="">---Select---</option>
                                                                        <?php
                                                                        $qury = mysqli_query($con, "SELECT id, spname FROM `prj_subproject` ");
                                                                        while ($row = mysqli_fetch_object($qury)) {
                                                                            $idsf = $row->id;
                                                                            $spname = $row->spname; ?>
                                                                            <option value="<?php echo $idsf; ?>" <?php if ($idsf == $subprj) echo 'selected'; ?>><?php echo $spname; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <select name="unit[]" id="unit<?php echo $i; ?>" class="form-control select2">
                                                                        <option value="">---Select---</option>
                                                                        <?php
                                                                        $qury = mysqli_query($con, "SELECT `id`, `unitname` FROM `resco_unitbill` ");
                                                                        while ($row = mysqli_fetch_object($qury)) {
                                                                            $idsf = $row->id;
                                                                            $unitname = $row->unitname; ?>
                                                                            <option value="<?php echo $idsf; ?>" <?php if ($idsf == $unit) echo 'selected'; ?>><?php echo $unitname; ?></option>
                                                                        <?php } ?>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <!--- coded by puja -1-06-23 end---->
                                                    </td>
                                                    <td>
                                                        <input type="text" name="dbetAmount[]" id="dbetAmount<?php echo $i; ?>" class="form-control dbetAmount" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" value="<?php echo $dbt;  ?>" <?php if ($dc_typ == 2) echo 'readonly'; ?> style="text-align: right;">
                                                    </td>
                                                    <td>
                                                        <input type="text" name="crdtAmount[]" id="crdtAmount<?php echo $i; ?>" class="form-control crdtAmount" onkeyup="getValues()" onkeypress="return event.charCode >= 48 && event.charCode <= 57" value="<?php echo $crdt; ?>" <?php if ($dc_typ == 1) echo 'readonly'; ?> style="text-align: right;">
                                                    </td>
                                                    <?php if ($i == 1) { ?>
                                                        <td style="text-align:center;">
                                                            <button id="addrem" class="btn btn-xs btn-primary addv"><i class="fa fa-plus" aria-hidden="true"></i></button>
                                                        </td>
                                                    <?php } else {
                                                        echo '<td></td>';
                                                    } ?>

                                                </tr>
                                            <?php
                                                $i++;
                                            } ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <td colspan="3" align="right" style="padding-top: 15px;"><strong>Total</strong></td>
                                                <td style="width: 10%;"><input type="text" class="form-control" name="dbet_tot" id="dbet_tot" value="<?php echo $debitgTot; ?>" readonly style="text-align: right;"></td>
                                                <td style="width: 10%;"><input type="text" class="form-control" name="crdt_total" id="crdt_total" value="<?php echo $credigTot; ?>" readonly style="text-align: right;"></td>
                                                <td></td>
                                            </tr>
                                        </tfoot>
                                    </table>

                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <!-- description box -->
                                <div class="form-group">
                                    <label for="descpp">Description.</label>
                                    <textarea name="descpp" id="descpp" class="form-control" placeholder="Description. ....."></textarea>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <!-- Error message Box -->
                                <div class="col-lg-10" style="padding: 5px;">
                                    <div class="col-md-12" id="errordiv" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 14px;" id="errormsg"></strong>
                                    </div>
                                </div>
                                <div class="col-lg-2">
                                    <!-- Submit Button -->
                                    <input type="submit" name="Submit" id="submit" value="UpdateForm" class="btn btn-primary" style="float:right;font-weight: 600;">
                                    <input type="hidden" id="isvalidadj" value="1">
                                    <input type="hidden" name="adjustment_entID" value="<?php echo $adjustment_entID; ?>" id="adjustment_entId" readonly>
                                    <input type="hidden" name="status" value="<?php echo $status; ?>" id="status" readonly>
                                    <input type="hidden" name="stageNo" value="<?php echo $stageNo; ?>" id="stageNo" readonly>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 p-0">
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
            </div>
        </div>
    </section>
    <!-- Below one is the Loader for any depedancey value comes form other palce -->
    <div id="loader" style="display:none">
        <div id="preloader-background">
            <div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in">
                <image x="0px" y="0px" width="70px" height="70px" xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" />
            </svg>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        var max_fields = 100;
        var wrapper = $("#aptbl");
        var add_button = $(".addv");
        var x = 1;

        $(add_button).click(function(e) {
            e.preventDefault();
            var lenghthPresent = $("#aptbl tbody tr").length;
            x = lenghthPresent;
            if (x < max_fields) {
                x++;
                $(wrapper).append('<tr id="demo' + x + '"><td><select name="dbcd[]" id="dbcd' + x + '" class="form-control dbcd select2"  ><option value="">---Select---</option><option value="1">Debit</option><option value="2">Credit</option></select></td><td><select name="ityp[]" id="ityp' + x + '" class="form-control select2"   onchange="getName(this.value , ' + x + ')"><option value="">---Select---</option><?php $getbmsqr = mysqli_query($con, "Select id,subtypenm FROM fin_grouping_subtype  where status='1'");
                                                                                                                                                                                                                                                                                                                                                                                                                                while ($fthbms = mysqli_fetch_object($getbmsqr)) { ?> <option value="<?php echo $fthbms->id; ?>"><?php echo $fthbms->subtypenm; ?></option> <?php } ?></select></td><td><div class="getnm' + x + '"><select name="nm[]" id="nm' + x + '" class="form-control select2" onchange="get_prjdtls(this.value, ' + x + ');"  ><option value="">---Select---</option></select></div><div class="row" style="margin-top: 10px;display:none;" id="show_epc_resco' + x + '"><div class="col-md-3"><select name="trans_for[]" id="trans_for' + x + '" class="form-control select2" onchange="show_rescodtls(this.value,' + x + ')"><option value="">---Select---</option><option value="1">EPC</option><option value="2">RESCO</option></select></div><div id="showresco_dtls' + x + '" style="display:none;"><div class="col-md-3"><select name="prj[]" id="prj' + x + '" class="form-control select2" onchange="get_subprjdtls(this.value, ' + x + ')"><option value="">---Select---</option></select></div><div class="col-md-3"><select name="subprj[]" id="subprj' + x + '" class="form-control select2" onchange="get_untnmdtls(this.value, ' + x + ')"><option value="">---Select---</option></select></div><div class="col-md-3"><select name="unit[]" id="unit' + x + '" class="form-control select2"><option value="">---Select---</option></select></div></div></div></td><td><input type="text" name="dbetAmount[]" id="dbetAmount' + x + '" class="form-control dbetAmount" onkeypress="return event.charCode >= 48 && event.charCode <= 57" readonly onkeyup="getValues()" style="text-align: right;"></td><td><input type="text" name="crdtAmount[]" id="crdtAmount' + x + '" class="form-control crdtAmount" onkeypress="return event.charCode >= 48 && event.charCode <= 57" readonly onkeyup="getValues()" style="text-align: right;"></td><td style="text-align:center;"><button class="btn btn-xs btn-danger remove_field" style="margin-top: 5px;"><i class="fa fa-times" aria-hidden="true"></i></button></td></tr>');
                $('.select2').select2();
            } else {
                alert('Maximum ' + max_fields + ' groups are allowed.');
            }
        });

        // Remove field when clicking the remove button
        $(wrapper).on("click", ".remove_field", function(e) {
            e.preventDefault();
            $(this).closest('tr').remove();
            x--;
            if ($("#dbet_tot").val() > 0 || $("#crdt_total").val() > 0) {
                getValues();
            }
        });
    });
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
</script>
<?php require_once('../../new_footer.php'); ?>