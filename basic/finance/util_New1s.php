<?php
require_once('../auth.php');
require_once('../config.php');
include_once('../workflownotif.php');
include_once('../approvalmatrixfunction.php');

$sessionid = $_SESSION['ERP_SESS_ID'];
$id = $_POST['id'];

$menulink_url = 'finance/LC_Processing/lc_discount/lc_discunt_list_apvl.php';
$menuid = getMenuById($con, $menulink_url); // provide menu id
$sessionid = $_SESSION['ERP_SESS_ID'];

/************fetch all data**********/
$query = mysqli_query($con, "SELECT x.*,y.lcnum AS lc_number,p.pname,o.`organisation`, z.`account_no`, z.`fin_bankacc_id`, a.`bank_nbfc_id`,a.`fin_inst_type`, b.`supplier_name`,m.fullname FROM `fin_lc_discunt` x
        INNER JOIN `fin_lce` y ON x.`lc_no_id`=y.`id`
        LEFT JOIN `fin_lcr` Lcr ON x.`lcreqID`=Lcr.`id`
        LEFT JOIN `prj_organisation` o ON x.`org_id`=o.`id`
        LEFT JOIN `prj_project` p ON x.`prj_id`=p.`id`
        LEFT JOIN `lclimitentry_type` z ON (y.`issuebank`=z.`fin_lclimit_id` AND y.`limits_type`=z.`limits`)
        LEFT JOIN `fin_loan_sanction` a ON z.`sanc_id_name`= a.`sanc_id`
        LEFT JOIN `prj_supplier` b ON x.`suplr_id`=b.`id`
        LEFT JOIN `mstr_emp` m ON x.`created_by`=m.`id`
        WHERE x.`status`='1' AND x.id ='$id'");
$fetchp = $query->fetch_object();
$main_id = $fetchp->id;
$lcd_uniqueId  = $fetchp->lcd_uniqueId ;
// organization
$org_nm = $fetchp->organisation;
$prj_nm = $fetchp->pname;
//$subprj_nm = $fetchp->sname; //-subproject name
$prj_id = $fetchp->prj_id;
//- suplire name 
$supplier_name = $fetchp->supplier_name;
$boe_no = $fetchp->boe_no;
$boe_dt = date('d-m-Y', strtotime($fetchp->boe_dt));
$lc_dt = date('d-m-Y', strtotime($fetchp->lc_dt));
$lc_number = $fetchp->lc_number;
$lc_amnt = $fetchp->lc_amnt;
$totl_amt_discunt = $fetchp->totl_amt_discunt;
$created_by = $fetchp->created_by;
$createdbyFulnm = $fetchp->fullname;
$created_dt = date('d-m-Y H:i:s A', strtotime($fetchp->created_dt));
$aproval_status = $fetchp->aproval_status;
$stage_no = $fetchp->stage_no;
//- bank name 
if ($fetchp->fin_inst_type == 'NBFC/Others') {
    $nbfcqr = mysqli_query($con, "SELECT nbfcname FROM `fin_nbfc` WHERE `id`=" . $fetchp->bank_nbfc_id . " AND `status`='1'");
    $gtnbfc = mysqli_fetch_object($nbfcqr);
    $bank_nm = $gtnbfc->nbfcname;
}
if ($fetchp->fin_inst_type == 'Bank') {
    $bnknameqry = mysqli_query($con, "SELECT bankname FROM `fin_bankname` WHERE `id`=" . $fetchp->bank_nbfc_id);
    $getbnkname = mysqli_fetch_object($bnknameqry);
    $bank_nm = $getbnkname->bankname;
}
?>
<style>
    /* Ensure table body has a defined height for scrolling */
    @media screen and (max-width: 430px) {
        #wrapper {
            padding-top: 67px;
        }
    }


    .vlSp {
        vertical-align: middle !important;
    }

    .vlSpF {
        vertical-align: middle !important;
        padding: 2px 4px 2px 3px !important;
    }

    .overflowsp {
        max-height: 350px;
        overflow-y: auto;
        position: relative;
    }

    /*Ensure table layout is stable */
    .overflowsp table {
        width: 100%;
        border-collapse: collapse;
    }

    /*Fix thead */
    .overflowsp thead {
        position: sticky;
        top: 0;
        background: white;
        z-index: 10;
    }

    /*Fix tfoot */
    .overflowsp tfoot {
        position: sticky;
        bottom: 0;
        background: white;
        z-index: 10;
    }

    /*Add box-shadow to separate head & foot visually */
    .overflowsp thead th,
    .overflowsp tfoot td {
        box-shadow: 0 2px 2px rgba(0, 0, 0, 0.1);
    }

    /*Optional: Prevent text from wrapping */
    .overflowsp th,
    .overflowsp td {
        white-space: nowrap;
    }
</style>


<div class="panel panel-default" style="margin-bottom: 8px;">
    <div class="panel-heading bg-dark">
        <h5 class="fw-bolder m-0">
            <i class="fa-duotone fa-rectangle-list fa-beat"></i> LC Discounting Details
        </h5>
    </div>
    <div class="panel-body" style="padding:12px 0px 0px 0px !important">
        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">LC Discount Number:</label>
                    <?php echo $lcd_uniqueId; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">LC Number:</label>
                    <?php echo $lc_number; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">LC Date:</label>
                    <?php echo $lc_dt; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">LC Amount:</label>
                    <?php echo $lc_amnt; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">Organisation:</label>
                    <?php echo $org_nm; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">Project Name:</label>
                    <?php echo $prj_nm; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">Sub Project Name:</label>
                    <?php //echo $placed_byName; 
                    ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">Supplier Name:</label>
                    <?php echo $supplier_name; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">Discount from Bank:</label>
                    <?php echo $bank_nm; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">BOE Number:</label>
                    <?php echo $boe_no; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">BOE Date:</label>
                    <?php echo $boe_dt; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">Request By:</label>
                    <?php echo $createdbyFulnm; ?>
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12 p-0">
                <div class="form-group">
                    <label for="serial">Request Date:</label>
                    <?php echo $created_dt; ?>
                </div>
            </div>
        </div>
        <!-- Div 12 close -->
    </div>
    <!-- panel body close -->
</div>
<!-- panel close -->


<div class="panel panel-default" style="margin-bottom: 8px;">
    <div class="panel-heading bg-dark">
        <h5 class="fw-bolder m-0">
            <i class="fa-duotone fa-rectangle-list fa-beat"></i> Invoice Details:
        </h5>
    </div>
    <div class="panel-body" style="padding:5px !important">
        <div class="table-responsive overflowsp">
            <table class="table table-bordered table-hover overflowsp" style="margin-bottom:3px">
                <thead class="bg-dark">
                    <tr class="bg-dark">
                        <th class="text-center vlSp">Slno</th>
                        <th class="text-center vlSp">Invoice Number</th>
                        <th class="text-center vlSp">Invoice Date</th>
                        <th class="text-center vlSp">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $query1 = mysqli_query($con, "SELECT `invoice_number`,`invcamnt`,`invcdt` FROM `fin_lc_discunt_invcdtls` WHERE `lc_discunt_id` = '$id'");
                    $i = 1;
                    $sum = 0;
                    $ttl_amt = 0;
                    while ($ftch_req = $query1->fetch_object()) {
                    ?>
                        <tr>
                            <td class="text-center vlSp"><?php echo $i; ?></td>
                            <td class="text-center vlSp"><?php echo $ftch_req->invoice_number; ?></td>
                            <td class="text-center vlSp"><?php echo date('d-m-Y', strtotime($ftch_req->invcdt)); ?></td>
                            <td class="text-center  vlSp"><?php echo $ftch_req->invcamnt; ?></td>
                        </tr>
                    <?php
                        $i++;
                    }
                    ?>
                <tfoot>
                    <tr>
                        <td colspan="2"></td>
                        <td class="text-center"><b>Total Amount to be discount</b></td>
                        <td class="text-center"><?php echo $totl_amt_discunt; ?></td>
                    </tr>
                </tfoot>

                </tbody>
            </table>
        </div>
        <div class="table-responsive" style="margin-top:7px">
            <table class="table table-bordered" border="1" style="margin-bottom:3px">
                <thead>
                    <tr class="bg-dark">
                        <th>Slno</th>
                        <th>Type</th>
                        <th>Attachment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $sqlAltch  = mysqli_query($con, "SELECT x.`type_mst`,x.`atach_img`, y.mstr_type_name FROM `fin_lc_discunt_attach` x LEFT JOIN `master_type_dtls` y ON x.type_mst=y.id WHERE x.`lc_discunt_id` = '$id'");
                    $j = 1;
                    while ($ftch_atch  = $sqlAltch->fetch_object()) {
                    ?>
                        <tr>
                            <td class="text-center vlSp"><?php echo $j; ?></td>
                            <td class="text-center vlSp"><?php echo $ftch_atch->mstr_type_name; ?></td>
                            <td class="text-center vlSp">
                                <div>
                                    <a href="/basic/finance/LC_Processing/lc_discount/<?php echo $ftch_atch->atach_img; ?>" download>
                                        <img src="/basic/finance/LC_Processing/lc_discount/<?php echo $ftch_atch->atach_img; ?>" alt="Attached Image" width="50" height="50">
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php
                        $j++;
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </div>
    <!-- panel body close -->
</div>
<!-- panel close -->

<!-- approval history taril  -->

<div class="panel panel-default" style="margin-bottom: 8px;">
    <div class="panel-heading bg-dark"><strong>Approval Trail</strong></div>
    <div class="panel-body" id="table-container" style="padding: 5px;">
        <div class="table-responsive">
            <table class="table table-bordered table-fixed thead" id="example2" style="margin-bottom: 0px;">
                <thead>
                    <tr>
                        <th class="text-center bg-dark vlSp">Sl.NO</th>
                        <th class="text-center bg-dark vlSp">Status</th>
                        <th class="text-center bg-dark vlSp">Action By</th>
                        <th class="text-center bg-dark vlSp">IP Address</th>
                        <th class="text-center bg-dark vlSp">Date Time</th>
                        <th class="text-center bg-dark vlSp">Message</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $resultapp = mysqli_query($con, "SELECT x.*,m.`fullname` FROM `fin_lc_discunt_history` x LEFT JOIN `mstr_emp` m ON x.`approve_by`= m.id WHERE x.lc_discunt_id ='$id' ORDER BY id DESC");
                    if ($resultapp->num_rows > 0) {
                        $a = 0;
                        while ($ftchappv = $resultapp->fetch_object()) {
                            $a++;
                            $emp_name =  $ftchappv->fullname;
                            $stats = $ftchappv->status;
                            $remark = $ftchappv->remark;
                            $ip_address = $ftchappv->ip_address;
                            $message_all = $ftchappv->msg;

                            $remark_stat = $remark; ?>
                            <tr>
                                <td><?php echo $a; ?></td>
                                <td><b><i><?php echo $remark_stat; ?></i></b></td>
                                <td><?php echo $emp_name; ?></td>
                                <td><?php echo $ip_address; ?></td>
                                <td><?php echo date('d-m-Y h:i:s A', strtotime($ftchappv->approve_dt)); ?></td>
                                <td><?php echo $message_all; ?></td>
                            </tr>
                    <?php
                        }
                    } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>