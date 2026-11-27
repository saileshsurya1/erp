<?php
require_once('../../auth.php');
require_once('../../config.php');
require_once('../../new_header.php');
include_once('../../workflownotif.php');
include_once('../../approvalmatrixfunction.php');
$page = "mngcustomer.php";
include('mng_function.php');
// error_reporting(E_ALL);
// amemndment style 16-11-26 start
?>
<style>
    .amd-box {
        border: 1px solid #bce8f1;
        border-radius: 6px;
        margin: 15px 0;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);
        overflow: hidden;
    }

    .amd-title {
        background: #d9edf7;
        color: #31708f;
        font-size: 18px;
        font-weight: bold;
        padding: 12px 30px;
        border-bottom: 1px solid #bce8f1;
    }

    .amd-wrap {
        overflow-x: auto;
    }

    .amd-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12px;
    }

    .amd-table th {
        background: #ddd;
        color: #333;
        padding: 10px 8px;
        text-align: center;
        border-right: 1px solid #fff;
        white-space: nowrap;
    }

    .amd-table td {
        padding: 10px 8px;
        text-align: center;
        color: #222;
        border-top: 1px solid #e3e3e3;
        border-right: 1px solid #e3e3e3;
        vertical-align: middle;
    }

    .amd-table td:last-child,
    .amd-table th:last-child {
        border-right: none;
    }

    .amd-table tbody tr:hover {
        background: #f5faff;
    }

    .amd-table a {
        color: #337ab7;
        font-weight: bold;
        text-decoration: none;
    }

    .amd-table a:hover {
        text-decoration: underline;
    }

    .amd-miss {
        color: #d9534f;
        font-weight: bold;
    }

    .amd-act {
        color: #3c763d;
        font-weight: bold;
    }

    .amd-blk {
        color: #f0ad4e;
        font-weight: bold;
    }

    .amd-ina {
        color: #d9534f;
        font-weight: bold;
    }
</style>
<?php
// amemndment style 16-11-26 end
// Display errors on the screen
// ini_set('display_errors', '1');
// ini_set('display_startup_errors', '1');
// Code started
$id = $_GET['id'];
// error_reporting(E_ALL);
// ini_set('display_errors',1);
$sql_fetch = mysqli_query($con, "SELECT x.`id` as dbtrId, x.group_subtype,x.`prmcontnm`, x.`companynm`, x.`workph`, x.`mobileno`, x.`gsttreat`, x.`gstin`, x.`created_by`, x.`created_on`, x.`cust_status`, x.`stage_no`, x.`status`, x.`cstmrtype`, x.`cusmail`, x.dsgntn, x.`dprtmnt`, x.website, x.`pan`, x.`tan`, x.`bilattn`, x.`bilcntry`, x.`biladd`, x.`bilcity`, x.`bilstate`, x.`bilzip`, x.`bilphone`, x.`bilfax`, x.`shpattn`, x.`shpcntry`, x.`shpadd`, x.`shpcity`, x.`shpstate`, x.`shpzip`, x.`shpphone`, x.`shpfax`, x.`gstin_attach`, x.`pan_attach`, y.fullname, z.sname, a.typenm, b.id as sbtypeid, b.subtypenm FROM `fin_customers` x, `mstr_emp` y, `prj_state` z,fin_grouping_type a, fin_grouping_subtype b WHERE x.`created_by`=y.`id` AND x.`supplyplace`=z.`id` AND x.`status`='1' AND x.`group_type`=a.`id` AND x.`group_subtype`=b.`id` AND x.`id`=" . $id);
$fetch = mysqli_fetch_object($sql_fetch);
?>
<title>View Customer Details: Suryam Group</title>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="panel tabbed-panel panel-success">
            <div class="clearfix panel-heading px-2">
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"></div>
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                    <h4 class="fw-bolder m-0 pt-1 text-center">View Customer Details</h4>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="float:right;">
                    <div class="list_icon text-right">
                        <a href="<?php echo SITE_URL; ?>/basic/master_fin/customer/mngcustomer_pdf_view.php?id=<?php echo $id ?>"
                            target="_blank" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top"
                            title="Download PDF"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                        <a href="javascript:history.back(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">Basic:</h5>
                        <div class="form-row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Type: </label>
                                    <?php echo $fetch->typenm; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">

                                <div class="form-group">
                                    <label>Sub Type: </label>
                                    <?php echo $fetch->subtypenm; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Customer Type: </label>
                                    <?php echo $fetch->cstmrtype; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Primary Contact Name: </label>
                                    <?php echo $fetch->prmcontnm; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Company Name: </label>
                                    <?php echo $fetch->companynm; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Customer Email ID: </label>
                                    <?php echo $fetch->cusmail; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Customer Work Phone: </label>
                                    <?php echo $fetch->workph; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Customer Mobile Number: </label>
                                    <?php echo $fetch->mobileno; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Designation: </label>
                                    <?php echo $fetch->dsgntn; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Department: </label>
                                    <?php echo $fetch->dprtmnt; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Website: </label>
                                    <?php echo $fetch->website; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="preby">Created By:</label>
                                    <?php
                                    echo getAllemployeedetails($con, $fetch->created_by, true);
                                    ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label for="pdt">Created On:</label>
                                    <?php
                                    $dt = $fetch->created_on;
                                    $datefomat = getdateformat($con); //D-M-Y
                                    $dts = date($datefomat, strtotime($dt));
                                    echo $dts; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">Other Details:</h5>
                        <div class="form-row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>GST Treatment: </label>
                                    <?php echo $fetch->gsttreat; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>GSTIN / UIN: </label>
                                    <?php echo $fetch->gstin; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>PAN: </label>
                                    <?php echo $fetch->pan; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>TAN: </label>
                                    <?php echo $fetch->tan; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Place Of Supply: </label>
                                    <?php echo $fetch->sname; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Tax Preference: </label>
                                    <?php echo $fetch->taxprefer; ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Exemption Reason (if mentioned): </label>
                                    <?php echo $fetch->exmrsn; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>GSTIN Attach: </label>
                                <div class="form-group mb-0" id="imgDiv">
                                    <?php
                                    $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                                    $src_file_name = $fetch->gstin_attach;
                                    $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                    if (in_array($ext, $supported_image)) {
                                        echo '<div class="form-group mb-0" id="imgDiv"><img src="../customer_attach/' . $fetch->gstin_attach . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                    } else {
                                        echo '<a href="../customer_attach/' . $fetch->gstin_attach . '" target="_blank" style="color:blue">' . basename($fetch->gstin_attach) . '</a>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                            <div class="form-group">
                                <label>Pan/Tan Attach: </label>
                                <div class="form-group mb-0" id="imgDiv">
                                    <?php
                                    $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                                    $src_file_name = $fetch->pan_attach;
                                    $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                    if (in_array($ext, $supported_image)) {
                                        echo '<div class="form-group mb-0" id="imgDiv"><img src="../customer_attach/' . $fetch->pan_attach . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                    } else {
                                        echo '<a href="../customer_attach/' . $fetch->pan_attach . '" target="_blank" style="color:blue">' . basename($fetch->pan_attach) . '</a>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>

                        <?php
                        $attachother = mysqli_query($con, "SELECT `status`,`customer_id`,`document_name`,`doc_attach` FROM `fin_customer_otherdocs` WHERE `status`='1' and customer_id='" . $_GET['id'] . "'");
                        while ($fthother = mysqli_fetch_object($attachother)) {
                            ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Other Attachment:<?php echo $fthother->document_name; ?></label>
                                    <div class="form-group mb-0" id="imgDiv">
                                        <div class="form-group mb-0" id="imgDiv">
                                            <?php
                                            $supported_image = array('gif', 'jpg', 'jpeg', 'png');
                                            $src_file_name = $fthother->doc_attach;
                                            $ext = strtolower(pathinfo($src_file_name, PATHINFO_EXTENSION)); // Using strtolower to overcome case sensitive
                                            if (in_array($ext, $supported_image)) {
                                                echo '<div class="form-group mb-0" id="imgDiv"><img src="../customer_attach/' . $fthother->doc_attach . '" class="thumbnail" alt="Image"  width="150" class="thumbnail" height="100" style="margin:0px"></div>';
                                            } else {
                                                echo '<a href="../customer_attach/' . $fthother->doc_attach . '" target="_blank" style="color:blue">' . basename($fthother->doc_attach) . '</a>';
                                            }
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                    <!--Bank details Added dt:18/07/2025-->
                    <?php
                    if ($fetch->cust_status != 1) {
                        $show_bank_details = mysqli_query($con, "SELECT * FROM `creditor_bank_details` where `subtype` = " . $fetch->group_subtype . " AND parent_id='$id'");
                        $bank = mysqli_fetch_object($show_bank_details);
                    } else {
                        $sql_bankfetch = mysqli_query($con, "SELECT * FROM `fin_beneficiary_accuntdtls` WHERE `subtype` = " . $fetch->group_subtype . " AND `beneficiary_nm` = " . $fetch->dbtrId);
                        $bank = mysqli_fetch_object($sql_bankfetch);
                    }
                    ?>
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">
                            <?= ($fetch->cust_status != 1) ? 'Bank Details' : 'Beneficiary Details:'; ?></h5>
                        <div class="form-row">
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Beneficiary Sub-type: </label><?= ($fetch->subtypenm ?? 'Not Available'); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Beneficiary Name: </label><?= ($fetch->companynm ?? 'Not Available'); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Account Type: </label><?= ($bank->accunt_type ?? 'Not Available'); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Account Number: </label><?= ($bank->account_no ?? 'Not Available'); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Bank Name: </label><?= ($bank->banknm ?? 'Not Available'); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Branch Name: </label><?= ($bank->branchnam ?? 'Not Available'); ?>
                                </div>
                            </div>
                            <?php if ($bank->domtic_ifsc != '') { ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Domestic IFSC Code: </label><?= ($bank->domtic_ifsc ?? 'Not Available'); ?>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label>Swift Code: </label><?= ($bank->swift_code ?? 'Not Available'); ?>
                                    </div>
                                </div>
                            <?php }
                            if ($fetch->cust_status == 1) { ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group d-flex align-items-center" style="gap:10px;">
                                        <label class="mb-0">Bank Details Attachment:</label>
                                        <?php echo '<div class="form-group mb-0" id="imgDiv"><img src="Bank_Attach/' . $bank->bnkdtls_attch . '" class="thumbnail" alt="Image" width="100" height="100" style="margin:0px"></div>'; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group d-flex align-items-center" style="gap:10px;">
                                        <label class="mb-0">UPI Attachment:</label>
                                        <?php echo '<div class="form-group mb-0" id="imgDiv"><img src="Bank_Attach/' . $bank->bhimscrnshot_attch . '" class="thumbnail" alt="Image" width="100" height="100" style="margin:0px"></div>'; ?>
                                    </div>
                                </div>
                            <?php } else { ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group d-flex align-items-center" style="gap:10px;">
                                        <label class="mb-0">Bank Details Attach:</label>
                                        <?php echo '<div class="form-group mb-0" id="imgDiv"><img src="Bank_Attach/' . $bank->bnkdtls_attch . '" class="thumbnail" alt="Image" width="100" height="100" style="margin:0px"></div>'; ?>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="form-group d-flex align-items-center" style="gap:10px;">
                                        <label class="mb-0">Bhim Screenshot:</label>
                                        <?php echo '<div class="form-group mb-0" id="imgDiv"><img src="Bank_Attach/' . $bank->bhimscrnshot_attch . '" class="thumbnail" alt="Image" width="100" height="100" style="margin:0px"></div>'; ?>
                                    </div>
                                </div>
                            <?php } ?>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Message: </label><?= ($bank->reqmsg ?? 'Not Available'); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Created By:
                                    </label><?= (getAllemployeedetails($con, $bank->created_by) ?? 'Not Available'); ?>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                <div class="form-group">
                                    <label>Created On:
                                    </label><?= (date('d-m-Y', strtotime($bank->creation_on)) ?? 'Not Available'); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <h5 class="fw-bolder border-bottom">ADDRESS</h5>
                        <div class="col-lg-6">
                            <h5><strong style="text-decoration: underline; color: #465213;">BILLING ADDRESS</strong>
                            </h5>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Attention: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->bilattn; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Country: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->bilcntry; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Address: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->biladd; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>City: </label>
                                </div>
                                <div class="col-lg-9">
                                    <?php echo $fetch->bilcity; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>State: </label>
                                </div>
                                <div class="col-lg-9">
                                    <?php echo getStateName($con, $fetch->bilstate); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Zip Code: </label>
                                </div>
                                <div class="col-lg-9">
                                    <?php echo $fetch->bilzip; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Phone: </label>
                                </div>
                                <div class="col-lg-9">
                                    <?php echo $fetch->bilphone; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Fax: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->bilfax; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <h5><strong style="text-decoration: underline; color: #465213;">SHIPPING ADDRESS</strong>
                            </h5>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Attention: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->shpattn; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Country: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->shpcntry; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Address: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->shpadd; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>City: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->shpcity; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>State: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo getStateName($con, $fetch->shpstate); ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Zip Code: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->shpzip; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Phone: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->shpphone; ?>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <label>Fax: </label>
                                </div>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <?php echo $fetch->shpfax; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <?php
                    $created_by = $fetch->created_by;
                    $url = "master_fin/customer/mngcustomer.php";
                    $menuid = getMenuById($con, $url);
                    $deptid = getdeptid($con, $created_by); // to get dept id
                    $stage_no = $fetch->stage_no;
                    $status = $fetch->cust_status;
                    $gettable = 'fin_customers_history_details'; //refference table
                    $colfield1 = 'fin_cust_id'; //refference table  ref_id column name
                    $colfield2 = 'created_by'; //reffernece tbale column name
                    $colfield3 = 'act_status'; //reffernce table status column name
                    $refdata1 = $fetch->dbtrId; //main table id
                    $project_id = '';
                    $subproj_id = '';
                    $request_amount = '';
                    $approver = checkbutton($con, $menuid, $stage_no, $status, $project_id, $subproj_id, $deptid, $request_amount, $gettable, $colfield1, $refdata1, $colfield2, $colfield3, $created_by, "stage_no", "");
                    $approvers_array = explode(",", $approver);
                    $cntapprvrs = count($approvers_array);
                    $sessionid = $_SESSION['ERP_SESS_ID'];
                    ?>

                    <div class="col-lg-12">
                        <?php if (in_array($sessionid, $approvers_array) && ($status == 0 || $status == 2 || $status == 4)) { ?>
                            <div class="panel-heading clearfix p-1 bg-dark">
                                <div class="nav nav-pills">
                                    <?php
                                    if ($cntapprvrs != 0 && $status != 1 && $status != 6 && $status != 4) {
                                        ?>
                                        <a class="btn btn-success" href="#approvel-pills" role="button" data-toggle="tab"
                                            aria-expanded="false">Approval</a>
                                        <a class="btn btn-primary" href="#hold-pills" role="button" data-toggle="tab"
                                            aria-expanded="false">Hold</a>
                                        <a class="btn btn-warning" href="#recheck-pills" role="button" data-toggle="tab"
                                            aria-expanded="false">Recheck</a>
                                    <?php } else if (in_array($sessionid, $approvers_array) && $status == 4 && $status != 6 && $cntapprvrs != 0) { ?>
                                            <a class="btn btn-primary" href="#release-pills" role="button" data-toggle="tab"
                                                aria-expanded="false">Release</a>
                                    <?php } ?>
                                    <a class="btn btn-danger" href="#reject-pills" role="button" data-toggle="tab"
                                        aria-expanded="false">Reject</a>
                                </div>
                            </div>
                            <!-- /.panel-heading -->
                            <div class="panel-body p-1">
                                <div class="tab-content p-0">
                                    <?php if ($status != 4) {
                                        ?>
                                        <div class="tab-pane fade active in" id="approvel-pills">
                                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                                id="approveformdata">
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Approve Message</h5>
                                                            </label>
                                                            <textarea class="form-control" name="appr_msg" id="appr_msg"
                                                                rows="3" style="resize: none;" required=""
                                                                placeholder=""></textarea>
                                                        </div>
                                                        <div class="col-md-12" id="errorappr_msg" style="display:none;"
                                                            align="center">
                                                            <strong style="color:red;font-size: 10px;"
                                                                id="appr_msgmsg"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                        <input type="hidden" name="fin_cust_id" value="<?php echo $id; ?>"
                                                            id="fin_cust_id">
                                                        <input type="hidden" name="subtype"
                                                            value="<?php echo $fetch->group_subtype; ?>">
                                                        <input type="hidden" name="prj_creditor_id" value="<?= $id; ?>"
                                                            id="prj_creditor_id">
                                                        <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>"
                                                            id="menu_id">
                                                        <input type="hidden" name="status" value="<?php echo $status; ?>"
                                                            id="status">
                                                        <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>"
                                                            id="stage_no">
                                                        <input type="hidden" name="creator" value="<?php echo $created_by; ?>"
                                                            id="creator">
                                                        <button type="button" name="approve_Submit" id="approve_Submit"
                                                            value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade" id="hold-pills">
                                            <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                                id="holdformdata">
                                                <div class="row">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="form-group">
                                                            <label>Hold Days</label>
                                                            <input type="number" class="form-control" name="hold_days"
                                                                id="hold_days">
                                                        </div>
                                                        <div class="col-md-3" id="errorhold_days" style="display:none;"
                                                            align="center">
                                                            <strong style="color:red;font-size: 10px;"
                                                                id="hold_daysmsg"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Hold Message</h5>
                                                            </label>
                                                            <textarea class="form-control" name="hold_msg" id="hold_msg"
                                                                rows="3" style="resize: none;" required=""
                                                                placeholder=""></textarea>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
                                                        <input type="hidden" name="fin_cust_id" value="<?php echo $id; ?>"
                                                            id="fin_cust_id">
                                                        <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>"
                                                            id="menu_id">
                                                        <input type="hidden" name="status" value="<?php echo $status; ?>"
                                                            id="status">
                                                        <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>"
                                                            id="stage_no">
                                                        <input type="hidden" name="creator" value="<?php echo $created_by; ?>"
                                                            id="creator">
                                                        <button type="button" name="hold_Submit" id="hold_Submit" value="SUBMIT"
                                                            class="btn btn-success mr-2 mt-4">SUBMIT</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="tab-pane fade " id="recheck-pills">
                                            <form name="form" method="post" enctype="multipart/form-data" id="recheckformdata">
                                                <div class="row">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                        <div class="form-group">
                                                            <label for="cancel_rf">
                                                                <h5 class="fw-bolder m-0">Recheck Reason</h5>
                                                            </label>
                                                            <textarea class="form-control" name="rechk_msg" id="rechk_msg"
                                                                rows="3" style="resize: none;" required=""
                                                                placeholder=""></textarea>
                                                        </div>
                                                        <div class="col-md-12" id="errorrechk_msg" style="display:none;"
                                                            align="center">
                                                            <strong style="color:red;font-size: 10px;"
                                                                id="rechk_msgmsg"></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                        <input type="hidden" name="fin_cust_id" value="<?php echo $id; ?>"
                                                            id="fin_cust_id">
                                                        <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>"
                                                            id="menu_id">
                                                        <input type="hidden" name="status" value="<?php echo $status; ?>"
                                                            id="status">
                                                        <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>"
                                                            id="stage_no">
                                                        <input type="hidden" name="creator" value="<?php echo $created_by; ?>"
                                                            id="creator">
                                                        <button type="button" name="recheck_Submit" id="recheck_Submit"
                                                            value="SUBMIT" class="btn btn-success mr-2 mt-4">SUBMIT</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </div>
                                    <?php } else if ($status == 4) { ?>
                                            <div class="tab-pane fade active in" id="release-pills">
                                                <form name="form" method="post" class="forms-sample" enctype="multipart/form-data"
                                                    id="releaseformdata">
                                                    <div class="row">
                                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                            <div class="form-group">
                                                                <label for="cancel_rf">
                                                                    <h5 class="fw-bolder m-0">Release Message</h5>
                                                                </label>
                                                                <textarea class="form-control" name="release_msg" id="release_msg"
                                                                    rows="3" style="resize: none;" required=""
                                                                    placeholder=""></textarea>
                                                            </div>
                                                            <div class="col-md-12" id="errorrelease_msg" style="display:none;"
                                                                align="center">
                                                                <strong style="color:red;font-size: 10px;"
                                                                    id="release_msgmsg"></strong>
                                                            </div>
                                                        </div>
                                                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                            <input type="hidden" name="fin_cust_id" value="<?php echo $id; ?>"
                                                                id="fin_cust_id">
                                                            <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>"
                                                                id="menu_id">
                                                            <input type="hidden" name="status" value="<?php echo $status; ?>"
                                                                id="status">
                                                            <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>"
                                                                id="stage_no">
                                                            <input type="hidden" name="creator" value="<?php echo $created_by; ?>"
                                                                id="creator">
                                                            <button type="button" name="release_Submit" id="release_Submit"
                                                                value="SUBMIT"
                                                                class="btn btn-success mr-2 mt-4 approvalbtn">SUBMIT</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                    <?php } ?>
                                    <div class="tab-pane fade " id="reject-pills">
                                        <form name="form" method="post" enctype="multipart/form-data" id="rejectformdata">
                                            <div class="row">
                                                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                                                    <div class="form-group">
                                                        <label for="cancel_rf">
                                                            <h5 class="fw-bolder m-0">Reject Reason</h5>
                                                        </label>
                                                        <textarea class="form-control" name="rejct_msg" id="rejct_msg"
                                                            rows="3" style="resize: none;" required=""
                                                            placeholder=""></textarea>
                                                    </div>
                                                    <div class="col-md-12" id="errorrejct_msg" style="display:none;"
                                                        align="center">
                                                        <strong style="color:red;font-size: 10px;"
                                                            id="rejct_msgmsg"></strong>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 mt-4">
                                                    <input type="hidden" name="fin_cust_id" value="<?php echo $id; ?>"
                                                        id="fin_cust_id">
                                                    <input type="hidden" name="menu_id" value="<?php echo $menuid; ?>"
                                                        id="menu_id">
                                                    <input type="hidden" name="status" value="<?php echo $status; ?>"
                                                        id="status">
                                                    <input type="hidden" name="stage_no" value="<?php echo $stage_no; ?>"
                                                        id="stage_no">
                                                    <input type="hidden" name="creator" value="<?php echo $created_by; ?>"
                                                        id="creator">
                                                    <button type="button" name="reject_Submit" id="reject_Submit"
                                                        value="SUBMIT"
                                                        class="btn btn-success mr-2 mt-4 approvalbtn">SUBMIT</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php } ?>
                        <!-- /.panel-body -->

                    </div>

                    <!-- approval trail -->
                    <?php
                    $custmrhistry = mysqli_query($con, "SELECT x.`remarks`, x.`message`, x.`created_at`, x.`created_by`, x.`fin_cust_id`, x.`ip_address`, x.`act_status`, y.fullname FROM `fin_customers_history_details` x, `mstr_emp` y  WHERE x.`fin_cust_id` = " . $id . " AND x.`created_by`= y.`id`  ORDER BY x.`id` DESC");
                    if (mysqli_num_rows($custmrhistry) > 0) {
                        ?>
                        <div class="col-lg-12">
                            <div class="panel tabbed-panel panel-info">
                                <div class="panel-heading clearfix p-0">
                                    <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                        <h4 class="fw-bolder text-center">Approved Trail:</h4>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered">
                                        <thead>
                                            <tr class="bg-dark">
                                                <th class="text-center">Sl.NO</th>
                                                <th class="text-center">Stage Remark</th>
                                                <th class="text-center">Action By</th>
                                                <th class="text-center">Message/instructions</th>
                                                <th class="text-center">Date</th>
                                                <th class="text-center">Ip Address</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $i = 1;
                                            while ($row = mysqli_fetch_object($custmrhistry)) {
                                                $dt = $row->created_at;
                                                $datefomat = getdateformat($con); //D-M-Y
                                                $dts = date($datefomat, strtotime($dt));
                                                $dtntm = explode(" ", $dt);
                                                if ($row->act_status == '2') {
                                                    $status = 'Pending';
                                                } else if ($row->act_status == '4') {
                                                    $status = 'Hold';
                                                } else if ($row->act_status == '1') {
                                                    $status = 'Approved';
                                                } else if ($row->act_status == '6') {
                                                    $status = 'Reject';
                                                } else if ($row->act_status == '3') {
                                                    $status = 'Recheck';
                                                }
                                                ?>
                                                <tr>
                                                    <td class="text-center"><?php echo $i ?></td>
                                                    <td class="text-center"><?php echo $row->remarks; ?></td>
                                                    <td class="text-center"><?php echo $row->fullname; ?></td>
                                                    <td class="text-center"><?php echo $row->message; ?></td>
                                                    <td class="text-center"><?php echo $dts . " " . $dtntm[1]; ?></td>
                                                    <td class="text-center"><?php echo $row->ip_address; ?></td>
                                                </tr>
                                                <?php $i++;
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php } ?>

                    <!-- Amendment pan and gstin History Start 16-11-2026 start -->
                    <?php
                    $base_path = str_replace('\\', '/', __DIR__) . '/debtor_details/';
                    $doc_root = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
                    $base_url = str_replace($doc_root, '', $base_path);

                    $sql = "SELECT h.id, h.remark, h.pan, h.gstin, h.msg, h.ip_address,DATE_FORMAT(h.created_on, '%d-%m-%Y %H:%i:%s') AS action_date,d.old_pan, d.old_gstin, d.pan_attachment, d.gstin_attachment, e.fullname, e.status AS emp_status FROM debtor_details_history h INNER JOIN debtor_details d ON d.id = h.dd_id  LEFT JOIN mstr_emp e ON e.id = h.created_by  WHERE d.debtor_id = $id ORDER BY d.id ASC, h.id ASC";

                    $res = mysqli_query($con, $sql);
                    ?>
                    <div class="amd-box">
                        <div class="amd-title">Amendment Pan and GSTIN History:</div>
                        <div class="amd-wrap">
                            <table class="amd-table">
                                <thead>
                                    <tr>
                                        <th>SI.NO</th>
                                        <th>Stage Remark</th>
                                        <th>Action By</th>
                                        <th>Date</th>
                                        <th>PAN</th>
                                        <th>PAN Attachment</th>
                                        <th>Old PAN</th>
                                        <th>GSTIN</th>
                                        <th>GSTIN Attachment</th>
                                        <th>Old GSTIN</th>
                                        <th>Message/Instructions</th>
                                        <th>Ip Address</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $i = 1;
                                    if ($res && mysqli_num_rows($res) > 0) {
                                        while ($row = mysqli_fetch_assoc($res)) {

                                            if ($row['emp_status'] == '1') {
                                                $emp = '<span class="amd-act">(Active Employee)</span>';
                                            } elseif ($row['emp_status'] == '2') {
                                                $emp = '<span class="amd-blk">(Blocked Employee)</span>';
                                            } else {
                                                $emp = '<span class="amd-ina">(Inactive Employee)</span>';
                                            }
                                            ?>
                                            <tr>
                                                <td><?= $i++ ?></td>
                                                <td><?= !empty($row['remark']) ? $row['remark'] : 'NA' ?></td>
                                                <td><?= $row['fullname'] ?>         <?= $emp ?></td>
                                                <td><?= $row['action_date'] ?></td>

                                                <td><?= !empty($row['pan']) ? $row['pan'] : 'NA' ?></td>
                                                <td>
                                                    <?php if (!empty($row['pan_attachment'])) {
                                                        if (file_exists($base_path . $row['pan_attachment'])) { ?>
                                                            <a href="<?= $base_url . $row['pan_attachment'] ?>" target="_blank">View
                                                                File</a>
                                                        <?php } else { ?>
                                                            <span class="amd-miss">File missing</span>
                                                        <?php }
                                                    } else {
                                                        echo 'NA';
                                                    } ?>
                                                </td>
                                                <td><?= !empty($row['old_pan']) ? htmlspecialchars($row['old_pan']) : 'NA' ?>
                                                </td>

                                                <td><?= !empty($row['gstin']) ? $row['gstin'] : 'NA' ?></td>
                                                <td>
                                                    <?php if (!empty($row['gstin_attachment'])) {
                                                        if (file_exists($base_path . $row['gstin_attachment'])) { ?>
                                                            <a href="<?= $base_url . $row['gstin_attachment'] ?>" target="_blank">View
                                                                File</a>
                                                        <?php } else { ?>
                                                            <span class="amd-miss">File missing</span>
                                                        <?php }
                                                    } else {
                                                        echo 'NA';
                                                    } ?>
                                                </td>
                                                <td><?= !empty($row['old_gstin']) ? htmlspecialchars($row['old_gstin']) : 'NA' ?>
                                                </td>

                                                <td><?= !empty($row['msg']) ? htmlspecialchars($row['msg']) : 'NA' ?></td>
                                                <td><?= $row['ip_address'] ?></td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        echo '<tr><td colspan="12">No amendment history found</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Amendment History Start 16-11-2026 end -->
                    <!-- Amendment bank History Start 18-11-2026 start -->
                    <?php
$base_path = str_replace('\\', '/', __DIR__) . '/debtor_bank details/';
$doc_root = rtrim(str_replace('\\', '/', realpath($_SERVER['DOCUMENT_ROOT'])), '/');
$base_url = str_replace($doc_root, '', $base_path);

$sql = "SELECT h.id, h.remark, h.msg, h.ip_address, DATE_FORMAT(h.created_on, '%d-%m-%Y %H:%i:%s') AS action_date,
        h.new_accunt_type, h.new_account_no, h.new_banknm, h.new_branchnam, h.new_domtic_ifsc, h.new_swift_code, h.new_bnkdtls_attch, h.new_primry_ac_stus,
        d.old_accunt_type, d.old_account_no, d.old_banknm, d.old_branchnam, d.old_domtic_ifsc, d.old_swift_code, d.old_bnkdtls_attch,
        e.fullname, e.status AS emp_status
        FROM debtor_bank_details_history h
        INNER JOIN debtor_bank_details d ON d.id = h.dd_id
        LEFT JOIN mstr_emp e ON e.id = h.created_by
        WHERE d.debtor_id = $id
        ORDER BY d.id ASC, h.id ASC";

$res = mysqli_query($con, $sql);
?>
<div class="amd-box">
    <div class="amd-title">Amendment Bank Details History:</div>
    <div class="amd-wrap">
        <table class="amd-table">
            <thead>
                <tr>
                    <th>SI.NO</th>
                    <th>Stage Remark</th>
                    <th>Action By</th>
                    <th>Date</th>
                    <th>Account Type</th>
                    <th>Old Account Type</th>
                    <th>Account No</th>
                    <th>Old Account No</th>
                    <th>Bank Name</th>
                    <th>Old Bank Name</th>
                    <th>Branch Name</th>
                    <th>Old Branch Name</th>
                    <th>IFSC</th>
                    <th>Old IFSC</th>
                    <th>SWIFT Code</th>
                    <th>Old SWIFT Code</th>
                    <th>Primary Account</th>
                    <th>Bank Attachment</th>
                    <th>Old Bank Attachment</th>
                    <th>Message/Instructions</th>
                    <th>Ip Address</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $i = 1;
                if ($res && mysqli_num_rows($res) > 0) {
                    while ($row = mysqli_fetch_assoc($res)) {

                        if ($row['emp_status'] == '1') {
                            $emp = '<span class="amd-act">(Active Employee)</span>';
                        } elseif ($row['emp_status'] == '2') {
                            $emp = '<span class="amd-blk">(Blocked Employee)</span>';
                        } else {
                            $emp = '<span class="amd-ina">(Inactive Employee)</span>';
                        }
                        ?>
                        <tr>
                            <td><?= $i++ ?></td>
                            <td><?= !empty($row['remark']) ? $row['remark'] : 'NA' ?></td>
                            <td><?= $row['fullname'] ?> <?= $emp ?></td>
                            <td><?= $row['action_date'] ?></td>

                            <td><?= !empty($row['new_accunt_type']) ? htmlspecialchars($row['new_accunt_type']) : 'NA' ?></td>
                            <td><?= !empty($row['old_accunt_type']) ? htmlspecialchars($row['old_accunt_type']) : 'NA' ?></td>

                            <td><?= !empty($row['new_account_no']) ? htmlspecialchars($row['new_account_no']) : 'NA' ?></td>
                            <td><?= !empty($row['old_account_no']) ? htmlspecialchars($row['old_account_no']) : 'NA' ?></td>

                            <td><?= !empty($row['new_banknm']) ? htmlspecialchars($row['new_banknm']) : 'NA' ?></td>
                            <td><?= !empty($row['old_banknm']) ? htmlspecialchars($row['old_banknm']) : 'NA' ?></td>

                            <td><?= !empty($row['new_branchnam']) ? htmlspecialchars($row['new_branchnam']) : 'NA' ?></td>
                            <td><?= !empty($row['old_branchnam']) ? htmlspecialchars($row['old_branchnam']) : 'NA' ?></td>

                            <td><?= !empty($row['new_domtic_ifsc']) ? htmlspecialchars($row['new_domtic_ifsc']) : 'NA' ?></td>
                            <td><?= !empty($row['old_domtic_ifsc']) ? htmlspecialchars($row['old_domtic_ifsc']) : 'NA' ?></td>

                            <td><?= !empty($row['new_swift_code']) ? htmlspecialchars($row['new_swift_code']) : 'NA' ?></td>
                            <td><?= !empty($row['old_swift_code']) ? htmlspecialchars($row['old_swift_code']) : 'NA' ?></td>

                            <td><?= $row['new_primry_ac_stus'] === '1' ? 'Yes' : ($row['new_primry_ac_stus'] === '0' ? 'No' : 'NA') ?></td>

                            <td>
                                <?php if (!empty($row['new_bnkdtls_attch'])) {
                                    if (file_exists($base_path . $row['new_bnkdtls_attch'])) { ?>
                                        <a href="<?= $base_url . $row['new_bnkdtls_attch'] ?>" target="_blank">View File</a>
                                    <?php } else { ?>
                                        <span class="amd-miss">File missing</span>
                                    <?php }
                                } else {
                                    echo 'NA';
                                } ?>
                            </td>
                            <td>
                                <?php if (!empty($row['old_bnkdtls_attch'])) {
                                    if (file_exists($base_path . $row['old_bnkdtls_attch'])) { ?>
                                        <a href="<?= $base_url . $row['old_bnkdtls_attch'] ?>" target="_blank">View File</a>
                                    <?php } else { ?>
                                        <span class="amd-miss">File missing</span>
                                    <?php }
                                } else {
                                    echo 'NA';
                                } ?>
                            </td>

                            <td><?= !empty($row['msg']) ? htmlspecialchars($row['msg']) : 'NA' ?></td>
                            <td><?= $row['ip_address'] ?></td>
                        </tr>
                        <?php
                    }
                } else {
                    echo '<tr><td colspan="21">No amendment history found</td></tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>
                    <!-- Amendment bank details History Start 18-11-2026 end -->
                </div>
                <!-----------------Collapsible Panel: ------------->
            </div>
        </div>
    </section>
</div>
<?php
require_once('../../new_footer.php');
?>
<script src="<?php echo SITE_URL; ?>/basic/master_fin/customer/js/mngcustomer.js"></script>
<script>
    //view page check button
    $(document).ready(function () {
        $('#approve_Submit').on('click', function (event) {
            var msg = $('#appr_msg').val();
            var aprform = $('#approveformdata');

            if (msg == '') {
                $("#appr_msgmsg").html("! Enter Message!");
                $("#errorappr_msg").show().delay(6000).fadeOut();
                $('#appr_msg').css("border", "1px solid #ec1313");
                $('#appr_msg').focus();
                return false;
            }
            $.ajax({
                url: "ajax_mngcustomer_status_updt.php",
                data: aprform.serialize() + "&action=approve",
                type: 'POST',
                success: function (data) {
                    data = $.trim(data);
                    if (data === '1') {
                        swal({
                            title: 'Customer Approved',
                            text: 'Successfully Approved!',
                            type: 'success',
                            confirmButtonColor: '#27934b'
                        }, function () {
                            history.back();
                        });
                    } else if (data === 'BENEFICIARY_EXISTS') {
                        swal({
                            title: 'Error',
                            text: 'Bank Details Already Exists!',
                            type: 'error',
                            confirmButtonColor: '#d33'
                        });
                    } else {
                        swal({
                            title: 'Error',
                            text: data,
                            type: 'error',
                            confirmButtonColor: '#d33'
                        });
                    }
                }

            });
        });
        $('#hold_Submit').on('click', function (event) {
            var msg = $('#hold_msg').val();
            var hold_days = $('#hold_days').val();
            var aprform = $('#holdformdata');

            if (hold_days == '') {
                $("#hold_daysmsg").html("! Enter Hold days!");
                $("#errorhold_days").show().delay(6000).fadeOut();
                $('#hold_days').css("border", "1px solid #ec1313");
                $('#hold_days').focus();
                return false;
            } else if (msg == '') {
                $("#hold_msgmsg").html("! Enter Message!");
                $("#errorhold_msg").show().delay(6000).fadeOut();
                $('#hold_msg').css("border", "1px solid #ec1313");
                $('#hold_msg').focus();
                return false;
            } else {
                $.ajax({
                    url: "ajax_mngcustomer_status_updt.php",
                    data: aprform.serialize() + "&action=hold",
                    type: 'POST',
                    success: function (data) {
                        if (data == 1) {
                            swal({
                                title: 'Customer Holded',
                                text: 'Successfully Holded !',
                                type: 'success',
                                confirmButtonColor: '#27934b'
                            }, function () {
                                window.location = "<?php echo $page; ?>";
                            });
                        }
                    }
                });
            }
        });
        $('#recheck_Submit').on('click', function (event) {
            var msg = $('#rechk_msg').val();
            var aprform = $('#recheckformdata');
            if (msg == '') {
                $('#rechk_msg').css("border", "2px solid #ec1313");
                $('#rechk_msg').focus();
                return false;
            }
            $.ajax({
                url: "ajax_mngcustomer_status_updt.php",
                data: aprform.serialize() + "&action=recheck",
                type: 'POST',
                success: function (data) {
                    if (data == 1) {
                        swal({
                            title: 'Customer Rechecked',
                            text: 'Successfully Rechecked !',
                            type: 'success',
                            confirmButtonColor: '#27934b'
                        }, function () {
                            window.location = "<?php echo $page; ?>";
                        });
                    }
                }
            });
        });
        $('#reject_Submit').on('click', function (event) {
            var msg = $('#rejct_msg').val();
            var aprform = $('#rejectformdata');
            if (msg == '') {
                $("#rejct_msgmsg").html("! Enter Message!");
                $("#errorrejct_msg").show().delay(6000).fadeOut();
                $('#rejct_msg').css("border", "1px solid #ec1313");
                $('#rejct_msg').focus();
                return false;
            } else {
                $(".approvalbtn").attr('disabled', 'disabled');
                $.ajax({
                    url: "ajax_mngcustomer_status_updt.php",
                    data: aprform.serialize() + "&action=reject",
                    type: 'POST',
                    success: function (data) {
                        if (data == 1) {
                            swal({
                                title: 'Customer rejected',
                                text: 'Successfully rejected !',
                                type: 'success',
                                confirmButtonColor: '#27934b'
                            }, function () {
                                window.location = "<?php echo $page; ?>";
                            });
                        }
                    }
                });
            }
        });
        $('#release_Submit').on('click', function (event) {
            var msg = $('#release_msg').val();
            var aprform = $('#releaseformdata');
            if (msg == '') {
                $("#release_msgmsg").html("! Enter Message!");
                $("#errorrelease_msg").show().delay(6000).fadeOut();
                $('#release_msg').css("border", "1px solid #ec1313");
                $('#release_msg').focus();
                return false;
            } else {
                $(".approvalbtn").attr('disabled', 'disabled');
                $.ajax({
                    url: "ajax_mngcustomer_status_updt.php",
                    data: aprform.serialize() + "&action=release",
                    type: 'POST',
                    success: function (data) {
                        if (data == 1) {
                            swal({
                                title: 'Customer Released',
                                text: 'Successfully Released !',
                                type: 'success',
                                confirmButtonColor: '#27934b'
                            }, function () {
                                window.location = "<?php echo $page; ?>";
                            });
                        }
                    }
                });
            }
        });
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
        ezoom.onInit($('#imgDiv img'), {
            hideControlBtn: false,
            onClose: function (fetch) {
                console.log(fetch);
            },
            onRotate: function (fetch) {
                console.log(fetch);
            },
        });
    });
</script>