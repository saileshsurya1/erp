<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include('../../../approvalmatrixfunction.php');
require_once '../../../new_header.php';
$ttype = isset($_GET['tpe']) ? $_GET['tpe'] : 'Alldata';
//======================================================================================
# Module Name: Finance Module
# Page Name: Final_Unassigned_Payments  excel downlod. By Sreedhar Panigrahi
# About Page: This page is used for Final_Unassigned_Payments request data download in EXCEL
# Creation By: Sreedhar Panigrahi
# Creation Date: 02-09-2025
# Modification By: Sreedhar Panigrahi
# Modification Date: 02-09-2025
# Database Tables: fin_statement_preview, fin_bankaccount, fin_bank, fin_work_capital, prj_organisation, mstr_emp
//======================================================================================
$sessionid = $_SESSION['ERP_SESS_ID'];
?>
<title>Final Un-Assigned Payment: Suryam Group</title>
<link rel="stylesheet" href="custome_sty_Srp.css">
<style type="text/css">
    #alltab .table-responsive {
        overflow-x: unset !important;
    }

    .vlnSp {
        vertical-align: middle !important;
    }

    #directPayment thead {
        position: sticky;
        top: 50px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #directPayment thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success my-1 p-1 text-center"> All Final Un-Assigned Payments </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12 pull-left px-2">
                            <?php
                            if (!isset($_GET['tpe'])) {
                                $bgc = '#007BFF; color:black';
                                $atv = 'active';
                            } else {
                                $bgc = 'white';
                                $atv = '';
                            }
                            if (isset($ttype) && $ttype == "apv") {
                                $apvbgc = '#007BFF; color:black';
                                $apvatv = 'active';
                            } else {
                                $apvbgc = 'white';
                                $apvatv = '';
                            }
                            if (isset($ttype) && $ttype == "pen") {
                                $penbgc = '#007BFF; color:black';
                                $penatv = 'active';
                            } else {
                                $penatv = 'white';
                                $penatv = '';
                            }
                            if (isset($ttype) && $ttype == "rhk") {
                                $pgc = '#007BFF; color:black';
                                $patv = 'active';
                            } else {
                                $pgc = 'white ';
                                $patv = '';
                            }
                            if (isset($ttype) && $ttype == "rj") {
                                $rjbgc = '#007BFF; color:black';
                                $rjatv = 'active';
                            } else {
                                $rjbgc = 'white';
                                $rjatv = '';
                            }
                            if (isset($ttype) && $ttype == "hld") {
                                $hldbgc = '#007BFF; color:black';
                                $hldatv = 'active';
                            } else {
                                $hldbgc = 'white';
                                $hldatv = '';
                            }


                            $countSql = " SELECT COUNT(*) AS total_records FROM fin_payment_entry x JOIN fin_banking_imports y ON x.bnkimprt_id = y.id JOIN fin_statement_preview z ON x.statement_id = z.id WHERE x.pay_approval_stat = '1' AND z.status = '1' ";
                            // Run query
                            $countResult = mysqli_query($con, $countSql);
                            $allcount = 0;
                            if ($countResult && mysqli_num_rows($countResult) > 0) {
                                $row = mysqli_fetch_assoc($countResult);
                                $allcount = $row['total_records'];
                            }

                            ?>
                            <ul class="nav nav-tabs">
                                <li class="p-1 pb-0 <?php echo $atv; ?>"><a href="finalUnAssignPayments.php" style="<?php echo  $bgc; ?>;border-bottom: none;"> All <span class="badge badge-pill badge-primary sriTotCnta"> <?php echo $allcount; ?> </span></a></li>
                            </ul>
                        </div>
                        <div class=" col-lg-2 col-md-2 col-sm-12 col-xs-12 panel-title pull-right" style="padding:7px 4px">
                            <div style="margin-left: auto; width:fit-content;">
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download PDF" onclick="load_data('', '' , 88)"><i class="fa-solid fa-file-pdf" style="color: #c12f2f;"></i></a>
                                <a class="btn btn-social-icon" data-toggle="tooltip" data-placement="top" title="Download Normal Excel" onclick="load_data('', '' , 99)" title="Download Excel"><i class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">
                                    <div class="row">
                                        <form class="" name="search" method="get" action="">
                                            <div class="form-row">
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="fdate" class="form-control" id="fdate" value="" oninput="handleDateSelection()">
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group mb-1">
                                                        <input type="date" name="edate" class="form-control" id="todate" value="" oninput="handleDateSelection()">
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="orgName" id="orgName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Organisation Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.organisation FROM `prj_organisation` a  WHERE status='1' AND a.id IS NOT NULL ORDER BY a.organisation ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $organisation = $res->organisation;
                                                                $organisationId = $res->id; ?>
                                                                <option value="<?php echo $organisationId; ?>"><?php echo $organisation; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="empName" id="empName" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Uploaded By </option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "SELECT a.id,a.fullname FROM `mstr_emp` a  WHERE a.id IS NOT NULL ORDER BY a.fullname ASC");
                                                            while ($res = mysqli_fetch_object($supquery)) {
                                                                $fullname = $res->fullname;
                                                                $fullnameId = $res->id; ?>
                                                                <option value="<?php echo $fullnameId; ?>"><?php echo $fullname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- Account Name Filter -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="accntname" id="accntname" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Account Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "
                                                                SELECT DISTINCT ba.accnm AS accntname
                                                                FROM fin_bankaccount ba
                                                                WHERE ba.accnm IS NOT NULL AND ba.accnm <> ''
                                                                ORDER BY ba.accnm ASC
                                                            ");
                                                            while ($res = mysqli_fetch_object($supquery)) { ?>
                                                                <option value="<?php echo $res->accntname; ?>"><?php echo $res->accntname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Account Number Filter -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="accntnumber" id="accntnumber" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Account Number</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "
                                                                SELECT DISTINCT ba.accntnum AS accntnumber
                                                                FROM fin_bankaccount ba
                                                                WHERE ba.accntnum IS NOT NULL AND ba.accntnum <> ''
                                                                ORDER BY ba.accntnum ASC
                                                            ");
                                                            while ($res = mysqli_fetch_object($supquery)) { ?>
                                                                <option value="<?php echo $res->accntnumber; ?>"><?php echo $res->accntnumber; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Bank Name Filter -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="bnkname" id="bnkname" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Bank Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "
                                                                SELECT DISTINCT COALESCE(fb.bnkname, fwc.bnkname) AS bnkname
                                                                FROM fin_bankaccount ba
                                                                LEFT JOIN fin_bank fb ON fb.id = ba.bnkname AND ba.acc_type = '1'
                                                                LEFT JOIN fin_work_capital fwc ON fwc.id = ba.bnkname AND ba.acc_type = '2'
                                                                WHERE COALESCE(fb.bnkname, fwc.bnkname) IS NOT NULL 
                                                                AND COALESCE(fb.bnkname, fwc.bnkname) <> ''
                                                                ORDER BY bnkname ASC
                                                            ");
                                                            while ($res = mysqli_fetch_object($supquery)) { ?>
                                                                <option value="<?php echo $res->bnkname; ?>"><?php echo $res->bnkname; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Branch Name Filter -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="branch" id="branch" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Branch Name</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "
                                                                SELECT DISTINCT COALESCE(fb.branch, fwc.bnkbranchnm) AS branch
                                                                FROM fin_bankaccount ba
                                                                LEFT JOIN fin_bank fb ON fb.id = ba.bnkname AND ba.acc_type = '1'
                                                                LEFT JOIN fin_work_capital fwc ON fwc.id = ba.bnkname AND ba.acc_type = '2'
                                                                WHERE COALESCE(fb.branch, fwc.bnkbranchnm) IS NOT NULL 
                                                                AND COALESCE(fb.branch, fwc.bnkbranchnm) <> ''
                                                                ORDER BY branch ASC
                                                            ");
                                                            while ($res = mysqli_fetch_object($supquery)) { ?>
                                                                <option value="<?php echo $res->branch; ?>"><?php echo $res->branch; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- PR Number Filter -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="pr_num" id="pr_num" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Request Numbers</option>
                                                            <?php
                                                            $supquery = mysqli_query($con, "
                                                                SELECT DISTINCT y.pr_num
                                                                FROM fin_banking_imports y
                                                                WHERE y.pr_num IS NOT NULL AND y.pr_num <> ''
                                                                ORDER BY y.pr_num ASC
                                                            ");
                                                            while ($res = mysqli_fetch_object($supquery)) { ?>
                                                                <option value="<?php echo $res->pr_num; ?>"><?php echo $res->pr_num; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Payment Mode Filter -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="PayMode" id="PayMode" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Payment mode (Online/Offline)</option>
                                                            <option value="online">Online</option>
                                                            <option value="offline">Offline</option>
                                                        </select>
                                                    </div>
                                                </div>

                                                <!-- Transction type Filter -->
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="form-group mb-1">
                                                        <select name="Trtype" id="Trtype" class="form-control select2" onChange="load_data('', 0,'1')">
                                                            <option value="">Transction type (Debit/Credit)</option>
                                                            <option value="Debit">Debit</option>
                                                            <option value="Credit">Credit</option>
                                                        </select>
                                                    </div>
                                                </div>


                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                                    <div class="form-group input-group mb-1">
                                                        <input type="text" name="altbsurch" id="altbsurch" class="form-control" placeholder="Search " onkeyup="mstSurp('', 0,'1')">
                                                        <span class="input-group-btn">
                                                            <button class="btn btn-default" type="button" onClick="load_data('', 0,'1')"><i class="fa-duotone fa-magnifying-glass"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12 ">
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0 m-0">
                                                        <div class="text-center">
                                                            <input type="button" value="Clear" class="btn btn-success form-control" onclick="srclear()">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4">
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
                                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-4 p-0">
                                                        <div class="num_rows ">
                                                            <select class="form-control" name="state" id="maxRows" onchange="load_data(1,'','1')">
                                                                <option value="10"> 10 </option>
                                                                <option value="25"> 25 </option>
                                                                <option value="50"> 50 </option>
                                                                <option value="100"> 100 </option>
                                                                <option value="200"> 200 </option>
                                                                <option value="500"> All (Max 500) </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered table-hover w-100" id="directPayment" style="margin-bottom:0px">
                                        <thead class="bg-dark">
                                            <tr>
                                                <th class="text-center vlnSp" id="sl"> Sl. No</th>
                                                <th class="text-center vlnSp" id="OrgNm"> Organisation Name</th>
                                                <th class="text-center vlnSp" id="BnkNm"> Bank Name</th>
                                                <th class="text-center vlnSp" id=""> Branch Name</th>
                                                <th class="text-center vlnSp" id="AccNm"> Account Name.</th>
                                                <th class="text-center vlnSp" id="AccNo"> Account Number</th>
                                                <th class="text-center vlnSp" id="Upby"> Uploaded By</th>
                                                <th class="text-center vlnSp" id="TrnsDt"> Transction Date</th>
                                                <th class="text-center vlnSp" id="PayreNo"> Payment Req. No.</th>
                                                <th class="text-center vlnSp" id="PayNm"> Payee Name</th>
                                                <th class="text-center vlnSp" id="TrMod"> Payment Mode</th>
                                                <th class="text-center vlnSp" id="TrType"> Transction Type</th>
                                                <!-- <th class="text-center vlnSp" id="CrAmnt">  Credit Amount.</th> -->
                                                <!-- <th class="text-center vlnSp" id="DrAmnt">  Debit Amount.</th> -->
                                                <th class="text-center vlnSp" id="TrAmnt"> Transction Amount.</th>
                                                
                                                <th class="text-center vlnSp" id="Sts"> Status</th>
                                                <th class="text-center vlnSp" id="StsD"> Status Details</th>
                                                <th class="text-center vlnSp" > Operation</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query = "SELECT x.id AS payentid, y.id AS bnkimpid, z.bnkacc_id, z.id AS stmtid, x.pay_approval_stat, x.payment_mode, z.status,x.confirmation_stage, x.confirmation_status, x.frst_apprv, emp.fullname, COALESCE(org.organisation, 'Not Available') AS organisation, COALESCE(fb.bnkname, fwc.bnkname, 'Not Available') AS bnkname, COALESCE(fb.branch, fwc.bnkbranchnm, 'Not Available') AS branch, COALESCE(ba.accnm, 'Not Available') AS accntname, COALESCE(ba.accntnum, 'Not Available') AS accntnumber,COALESCE(fb.orgname, fwc.org_id) AS orgId, y.transac_dt, y.pr_num, y.payee_name, y.transac_type, y.transac_amt AS TransAmnt, CASE WHEN y.transac_type='Credit' THEN y.transac_amt ELSE 0 END AS CreditAmt, CASE WHEN y.transac_type='Debit' THEN y.transac_amt ELSE 0 END AS DebitAmt FROM fin_payment_entry x JOIN fin_banking_imports y  ON x.bnkimprt_id = y.id JOIN fin_statement_preview z ON x.statement_id = z.id JOIN fin_bankaccount ba ON ba.id = z.bnkacc_id LEFT JOIN fin_bank fb ON fb.id = ba.bnkname AND ba.acc_type = '1' LEFT JOIN fin_work_capital fwc ON fwc.id = ba.bnkname AND ba.acc_type = '2' LEFT JOIN prj_organisation org ON org.id = COALESCE(fb.orgname, fwc.org_id) LEFT JOIN mstr_emp emp ON emp.id = z.upload_by WHERE x.pay_approval_stat = '1' AND z.status = '1' ";

                                            // the below one is the same query for the Clear view and Reading purpose below is there 
                                            // $query = "SELECT x.id AS payentid,
                                            //                 y.id AS bnkimpid,
                                            //                 z.id AS stmtid,
                                            //                 x.pay_approval_stat,
                                            //                 x.payment_mode,
                                            //                 x.confirmation_stage,
                                            //                 x.confirmation_status,
                                            //                 x.frst_apprv,
                                            //                 z.status,
                                            //                 emp.fullname,
                                            //                 COALESCE(org.organisation, 'Not Available') AS organisation,
                                            //                 COALESCE(fb.bnkname, fwc.bnkname, 'Not Available') AS bnkname,
                                            //                 COALESCE(fb.branch, fwc.bnkbranchnm, 'Not Available') AS branch,
                                            //                 COALESCE(ba.accnm, 'Not Available') AS accntname,
                                            //                 COALESCE(ba.accntnum, 'Not Available') AS accntnumber,
                                            //                 COALESCE(fb.orgname, fwc.org_id) AS orgId,
                                            //                 y.transac_dt,
                                            //                 y.pr_num,
                                            //                 y.payee_name,
                                            //                 y.transac_type,
                                            //                 y.transac_amt AS TransAmnt,
                                            //                 CASE WHEN y.transac_type='Credit' THEN y.transac_amt ELSE 0 END AS CreditAmt,
                                            //                 CASE WHEN y.transac_type='Debit' THEN y.transac_amt ELSE 0 END AS DebitAmt
                                            //         FROM fin_payment_entry x JOIN fin_banking_imports y  ON x.bnkimprt_id = y.id
                                            //             JOIN fin_statement_preview z ON x.statement_id = z.id
                                            //             JOIN fin_bankaccount ba ON ba.id = z.bnkacc_id
                                            //             LEFT JOIN fin_bank fb ON fb.id = ba.bnkname AND ba.acc_type = '1'
                                            //             LEFT JOIN fin_work_capital fwc ON fwc.id = ba.bnkname AND ba.acc_type = '2'
                                            //             LEFT JOIN prj_organisation org ON org.id = COALESCE(fb.orgname, fwc.org_id)
                                            //             LEFT JOIN mstr_emp emp ON emp.id = z.upload_by
                                            //             WHERE x.pay_approval_stat = '1' AND z.status = '1' ";
                                            ?>

                                        </tbody>
                                    </table>


                                </div>
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1 p-0">
                                    <div id="rows_count" style="margin-top:10px"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <div id="Loader"></div>
</div>

<?php require_once('../../../new_footer.php'); ?>
<!-- Script for the Filter button cilck to show the table column -->
<script>
    $(function() {
        $('[data-toggle="tooltip"]').tooltip()
    });

    $(document).ready(function() {
        let th = $('#directPayment th').map(function() {
            return $(this).text();
        }).get();
        $('.table_column_filter .toggles').append(
            $.map(th, function(ele) {
                return `<label>
                                  <input type="checkbox" value="${ele}">
                                  <span>${ele}</span>
                              </label>`;
            }).join('')
        );
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        let $form = $('.table_column_filter .toggles :checkbox');

        function toggleColumn(event) {
            let value = event.target.value;
            let status = event.target.checked;
            if (value == 'all') {
                if (status) {
                    $('#directPayment td, #directPayment th').show();
                    $('.table_column_filter .toggles :checkbox').prop('checked', true);
                } else {
                    $('#directPayment td, #directPayment th').hide();
                    $('.table_column_filter .toggles :checkbox').prop('checked', false);
                }
                $('#directPayment td, #directPayment th').toggle(status);
            } else {
                $('#directPayment td:nth-child(' + (th.indexOf(value) + 1) + '), #directPayment th:nth-child(' + (th.indexOf(value) + 1) + ')').toggle();
            }
        }
        $form.on('change', toggleColumn);
    });
    $(".table_filtericon").click("on", function() {
        $(".table_column_filter").toggleClass("open");
    });
</script>

<script>
    var dk = "<?php echo $_GET['tpe'] ?>";
    if (dk == '') {
        dk = 'Alldata';
    }

    function fetchSelectBOx() {
        var headNm = $("#headNm").val();
        if (headNm !== '') {
            $.ajax({
                url: "getDetailsofThis.php",
                method: "POST",
                data: {
                    action: 'SelectOptionFetch',
                    headNm: headNm
                },
                beforeSend: function() {
                    $("#Loader").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>');
                },
                success: function(data) {
                    setTimeout(function() {
                        $("#Loader").html('');
                        $("#loadSelectBox").html(data);
                        $(".select2").select2();
                    }, 1000);
                }
            });
        } else {
            $("#loadSelectBox").html('');
        }
    }


    function storeCurrentPageURL() {
        sessionStorage.setItem('previousPageURLdrpay', window.location.href);
    }

    function mstSurp(current, start, typeS) {
        var altbsurch = $("#altbsurch").val();
        if (altbsurch === null || altbsurch === undefined || altbsurch === '') {
            load_data(current, start, typeS);
        } else {
            var len = altbsurch.length;
            if (len === 3 || len >= 3) {
                load_data(current, start, typeS);
            }
        }
    }

    function srclear() {
        location.reload();
    }

    function handleDateSelection() {
        var startDate = document.getElementById("fdate").value;
        var endDate = document.getElementById("todate").value;

        load_data('', 0, '1');
    }

    function load_data(current, start, srp) {
        if (typeof current === 'undefined' || current === '') {
            current = 1;
        }
        var caltype = srp;
        var limit = $('#maxRows').val();
        $('.table_column_filter .toggles :checkbox').prop('checked', true);
        var query = " <?php echo $query; ?> ";


        if (start != "") {
            var start = "<?php echo $_SESSION['pgNum']; ?>";
        }

        var fdate = $("#fdate").val();
        var todate = $("#todate").val();
        var orgName = $("#orgName").val();
        var empName = $("#empName").val();
        var accntname = $("#accntname").val();
        var accntnumber = $("#accntnumber").val();
        var bnkname = $("#bnkname").val();
        var branch = $("#branch").val();
        var pr_num = $("#pr_num").val();
        var PayMode = $("#PayMode").val();
        var Trtype = $("#Trtype").val();


        var altbsurch = $("#altbsurch").val();



        if (fdate !== '' && todate !== '') {
            query += " AND DATE(y.transac_dt) BETWEEN STR_TO_DATE('" + fdate + "', '%Y-%m-%d') AND STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
        } else if (fdate !== '') {
            query += " AND DATE(y.transac_dt) = STR_TO_DATE('" + fdate + "', '%Y-%m-%d')";
        } else if (todate !== '') {
            query += " AND DATE(y.transac_dt) = STR_TO_DATE('" + todate + "', '%Y-%m-%d')";
        }

        if (orgName != '') {
            query += " AND org.id = '" + orgName + "'";
        }
        if (empName != '') {
            query += " AND emp.id = '" + empName + "'";
        }
        if (accntname != '') {
            query += " AND ba.accnm = '" + accntname + "'";
        }
        if (accntnumber != '') {
            query += " AND ba.accntnum = '" + accntnumber + "'";
        }
        if (bnkname != '') {
            query += " AND ba.bnkname = '" + bnkname + "'";
        }
        if (branch != '') {
            query += " AND COALESCE(fb.branch, fwc.bnkbranchnm, 'Not Available') = '" + branch + "'";
        }
        if (pr_num != '') {
            query += " AND y.pr_num = '" + pr_num + "'";
        }
        if (PayMode != '') {
            query += " AND x.payment_mode LIKE '%" + PayMode + "%' ";
        }
        if (Trtype != '') {
            query += " AND y.transac_type LIKE '%" + Trtype + "%' ";
        }


        if (altbsurch != "") {
            query += "AND ( y.transac_amt  LIKE '%" + altbsurch + "%' " +
                " OR y.payee_name LIKE '%" + altbsurch + "%' " +
                " OR y.pr_num LIKE '%" + altbsurch + "%' " +
                " OR org.organisation LIKE '%" + altbsurch + "%' " +
                " OR emp.fullname LIKE '%" + altbsurch + "%' " +
                " OR ba.accnm LIKE '%" + altbsurch + "%' " +
                " OR ba.accntnum LIKE '%" + altbsurch + "%' " +
                " OR ba.bnkname LIKE '%" + altbsurch + "%' " +
                " OR COALESCE(fb.branch, fwc.bnkbranchnm, 'Not Available') LIKE '%" + altbsurch + "%' " +
                " OR x.payment_mode LIKE '%" + altbsurch + "%' " +
                " OR y.transac_type LIKE '%" + altbsurch + "%' " +
                " OR DATE_FORMAT(y.transac_dt, '%d-%m-%Y %H:%i:%s') LIKE '%" + altbsurch + "%' )";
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
            sortby = " ORDER BY x.id DESC ";
        }
        if (field == 'sl') {
            query += " ORDER BY x.id ";
        }
        if (field == 'OrgNm') {
            query += " ORDER BY org.organisation ";
        }
        if (field == 'BnkNm') {
            query += " ORDER BY ba.bnkname ";
        }

        if (field == 'AccNm') {
            query += " ORDER BY ba.accnm ";
        }
        if (field == 'AccNo') {
            query += " ORDER BY ba.accntnum ";
        }
        if (field == 'Upby') {
            query += " ORDER BY emp.fullname ";
        }
        if (field == 'TrnsDt') {
            query += " ORDER BY y.transac_dt ";
        }
        if (field == 'PayreNo') {
            query += " ORDER BY y.pr_num ";
        }
        if (field == 'PayNm') {
            query += " ORDER BY y.payee_name ";
        }
        if (field == 'TrMod') {
            query += " ORDER BY x.payment_mode ";
        }
        if (field == 'TrType') {
            query += " ORDER BY y.transac_type ";
        }
        if (field == 'TrAmnt') {
            query += " ORDER BY y.transac_amt ";
        }
        if (field == 'Sts') {
            query += " ORDER BY x.confirmation_status ";
        }
        if (field == 'StsD') {
            query += " ORDER BY x.confirmation_stage ";
        }



        query += sortby;
        if (caltype == '99' || caltype == '999') {
            $.ajax({
                url: "downEXLfnlUnasgnPay.php",
                method: "POST",
                data: {
                    query: query,
                    caltype: caltype,
                    pageNam: dk,
                    returntype: 'lst1'
                },
                beforeSend: function() {
                    $("#loader").show();
                },
                responseType: 'blob',
                success: function(data) {
                    setTimeout(function() {
                        $("#loader").hide();
                    }, 1000);
                    var blob = new Blob([data], {
                        type: 'text/csv'
                    });
                    var link = document.createElement('a');
                    link.href = window.URL.createObjectURL(blob);
                    link.download = 'Final_Unassigned_Payments.csv';
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                }
            })
        } else if (caltype == '88') {
            var url = "downPDFfnlUnasgnPay.php?query=" + encodeURIComponent(query) +
                "&caltype=" + encodeURIComponent(caltype) +
                "&pageNam=" + encodeURIComponent(dk) +
                "&headType=" + encodeURIComponent("All Direct Debit Payments");
            window.open(url, '_blank'); // Open in new tab
        } else {
            $.ajax({
                url: "ajax_fnlUnasgnPayData.php",
                method: "POST",
                data: {
                    query: query,
                    page: current,
                    limit: limit,
                    start: start,
                    pageNam: dk,
                    returntype: 'lst1'
                },
                beforeSend: function() {
                    $("tbody").html('<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="https://dev-test-erp.co.in/basic/settings/images/logo2.png" /></svg></div>')
                },
                success: function(data) {
                    var obj = jQuery.parseJSON(data);
                    $('tbody').html(obj['tbl']);
                    $('#rows_count').html(obj['pgHtml']);

                }
            })
        }

    }

    function navPage(current) {
        $('li.page-item').removeClass('active');
        $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
        load_data(current);
    }

    $(document).ready(function() {
        // alert('dkd');
        load_data();
        $('#directPayment th').addClass('sorting');
        $(document).on('change', '#nm', function() {
            load_data('', 0, '1');
        });
    });

    $('#directPayment th').on("click", function() {
        if ($(this).hasClass("desc")) {
            $('#directPayment th').removeClass('desc');
            $('#directPayment th').removeClass('asc');
            $(this).addClass('asc');
        } else {
            $('#directPayment th').removeClass('desc');
            $('#directPayment th').removeClass('asc');
            $(this).addClass('desc');
        }
        load_data();
    });
</script>