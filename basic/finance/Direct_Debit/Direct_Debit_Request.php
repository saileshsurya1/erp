<?php
require_once('../../auth.php');
require_once('../../config.php');
include('../../approvalmatrixfunction.php');
require_once '../../new_header.php';
//======================================================================================
# Module Name: Finance Module
# Page Name: ALL paymnet request. 
# About Page: This page is used for Direct Debit.
# Creation By: Sailesh Dakua
# Linked Page(s): 
# Database Tables: 
//======================================================================================

?>
<title>Manage Direct Debit Request: Suryam Group</title>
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

    #mypayreqtablid th.sorting:after,
    #mypayreqtablid th.sorting.asc:after,
    #mypayreqtablid th.sorting.desc:after {
        float: none;
        font-family: "Font Awesome 6 Pro";
        color: rgba(50, 50, 50, .5);
        margin-left: 0.5em;
    }

    #mypayreqtablid th.sorting:after {
        content: "\f0dc";
    }

    #mypayreqtablid th.sorting.asc:after {
        content: "\f0de";

    }

    #mypayreqtablid th.sorting.desc:after {
        content: "\f0dd";

    }

    #mypayreqtablid th.actv,
    #mypayreqtablid td.actv {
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


    .roller::-webkit-scrollbar-track {
        background: #d3c9c9;
    }

    .roller::-webkit-scrollbar-thumb {
        background: #bbb;

    }

    .roller::-webkit-scrollbar {
        width: 5px;
    }
</style>
<?php $ttype = $_GET['tab_type']; ?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <!-- Body Starts Here -->
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 mb-1 mt-1">
                            <?php
                            if (!isset($_GET['tab_type'])) {
                                $bgc = '#007BFF; color:black';
                                $ava = 'active';
                            } else {
                                $bgc = 'white';
                                $ava = '';
                            }
                            if (isset($ttype) && $ttype == "apprv") {
                                $bgap = '#007BFF; color:black';
                                $avap = 'active';
                            } else {
                                $bgap = 'white';
                                $avap = '';
                            }
                            if (isset($ttype) && $ttype == "reject") {
                                $bgr = '#007BFF; color:black';
                                $avr = 'active';
                            } else {
                                $bgr = 'white';
                                $avr = '';
                            }
                            ?>
                            <ul class="nav nav-tabs">
                                <li class="<?php echo $ava ?>"><a href="#" class="btn btn-md <?php echo $ava ?>">All Request</a></li>
                                <li class="<?php echo $avap ?>"><a href="#" class="btn btn-md <?php echo $avap ?>">Approved</a></li>
                                <li class="<?php echo $avr; ?>"><a href="#" class="btn btn-md <?php echo $avr; ?>">Reject</a></li>
                            </ul>
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h5 class="fw-bolder m-0 pt-1 text-center">Direct Debit Request</h5>

                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12" style="text-align: right;">
                            <a href="<?php echo SITE_URL; ?>/basic/finance/payment/addpayrequest.php" class="btn btn-primary btn-xs fw-bolder">ADD Direct Debit REQUEST</a>
                        </div>

                    </div>
                    <div class="panel-heading clearfix">
                        <div class="form-row">
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <div class="form-group">
                                        <input type="date" name="fdate" class="form-control" id="fdate" value="" placeholder="Date From" oninput="handleDateSelection()">

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <div class="form-group">
                                        <input type="date" name="edate" class="form-control" id="todate" value="" placeholder="Date To" oninput="handleDateSelection()">

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
                                    <select name="org_name" id="org_name" class="form-control select2" onChange="load_data('', 0)">
                                        <option value="">Select Organisation</option>

                                        <?php $fetchemp = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE status = '1'");
                                        while ($fetchemprs = mysqli_fetch_object($fetchemp)) { ?>
                                            <option value="<?php echo $fetchemprs->id; ?>"><?php echo $fetchemprs->organisation; ?></option>
                                        <?php } ?>
                                    </select>
                                </div>
                            </div>

                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">

                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1 ">
\
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
\
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
\
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                <div class="form-group mb-1">
\
                                </div>
                            </div>
                            <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12" id="creditor">
                                <!-- onload this is required do not remove this div-->
                            </div>
                            <div class="col-lg-1 col-md-2 col-sm-4 col-xs-12 mt-1">
                                <div class="num_rows">
\
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                <div class="text-center">
                                    <input type="button" value="Clear" class="btn btn-success form-control" onclick="clearForm()">
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-4 col-sm-4 col-xs-4">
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
                            <div class="col-lg-1 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                <div class="list_icon text-right mr-1">
                                    <input type="hidden" name="session_id" id="session_id" value=<?php echo $_SESSION['ERP_SESS_ID']; ?>>
                                    <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="panel-body p-1">
                        <div class="table-responsive roller" style="max-height:539px;">
                            <table class="table table-striped table-bordered table-hover w-100" id='mypayreqtablid' style="overflow-x:auto;">
                                <thead style="background-color: antiquewhite;position: sticky; top: 0; z-index: 1;">
                                    <tr>
                                        <th>#</th>
                                        <th id="Organisation" class="text-center">Organisation Name </th>
                                        <th id="Request" class="text-center">Request For</th>
                                        <th id="rNumber" class="text-center pi ">Request Number</th>
                                        <th id="rDate" class="invoicenum ">Request Date</th>
                                        <th id="rAmount" class="text-center piinvoicedate ">Request Amount</th>
                                        <th id="rBy" class="text-center status ">Request By</th>
                                        <th id="Creditor" class="text-center platform ">Creditor Name</th>
                                        <th id="Project" class="text-center engineversion ">Project Name</th>
                                        <th id="Status" class="text-center operations ">Status</th>
                                        <th id="dStatus" class="text-center viewp ">Status Details</th>
                                        <th>Operations</th>
                                    </tr>
                                </thead>
                                <?php
                                $_GET['tab_type'];
                                ?>
                                <?php if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'apprv')) {
                                    $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '1' AND x.reqbyid='" . $_SESSION['ERP_SESS_ID'] . "'";
                                } else if (isset($_GET['tab_type']) && ($_GET['tab_type'] == 'reject')) {
                                    $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND z.`payreq_status` = '6' AND x.reqbyid='" . $_SESSION['ERP_SESS_ID'] . "'";
                                } else {
                                    $result1 = "SELECT x.*,x.id as reqid, y.fullname, z.*,s.organisation, p.othrhead, p.prtclr FROM `fin_payment_request` x, `mstr_emp` y, `fin_all_pay_request` z LEFT JOIN prj_organisation s ON (s.id = z.organisation_id) LEFT JOIN fin_payment_request_others p ON (z.pay_request_id = p.payreq_id) WHERE x.`reqbyid`=y.`id` AND x.`id`=z.`pay_request_id` AND x.`status`='1' AND x.reqbyid='" . $_SESSION['ERP_SESS_ID'] . "'";
                                } ?>

                                <tbody>

                                </tbody>
                            </table>
                        </div>
                        <div class="col-lg-12 mt-1" id="rows_count"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php require_once('../../new_footer.php'); ?>
