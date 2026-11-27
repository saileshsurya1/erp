<?php 
require_once('../../auth.php');
require_once('../../config.php'); 
require_once '../../new_header.php';
?>

<?php
include "clsLoan.php";
$objLoan = new clsLoan($con);
$sesid = $_SESSION['ERP_SESS_ID'];
?>
<style type="text/css">
.table-responsive {
    overflow-x: scroll;
}
</style>
<style type="text/css">


    #pro_id thead {
        position: sticky;
        top: 0px;
        z-index: 999;
        background: #f9f9f9;
    }

    @media (min-width: 320px) and (max-width: 767px) {
        #pro_id thead {
            position: sticky;
            top: 0px;
            z-index: 999;
            background: #f9f9f9;
        }
    }
</style>
<link href="<?php echo SITE_URL; ?>/basic/finance/css/common_css.css" rel="stylesheet">
<title>Loans : Suryam Group</title>

<div id="page-wrapper">
    <section class="top-sec animatePageIn" id="pageContent" style="display: block;">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-1">
                <div class="panel tabbed-panel panel-info">
                    <div class="panel-heading clearfix p-0">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">

                            <?php if (isset($_GET['pg_type']) && $_GET['pg_type'] == "live" || $_GET['pg_type'] == "") {
                              $abgc = '#28A745';
                              $atc = 'white';
                              $vatv = 'active';
                           } else {
                              $abgc = 'white';
                              $atc = '#28A745';
                              $vatv = "";
                           } ?>
                            <?php if (isset($_GET['pg_type']) && $_GET['pg_type'] == "closed") {
                              $cbgc = '#DC3545';
                              $catc = 'white';
                              $catv = 'active';
                           } else {
                              $cbgc = 'white';
                              $catc = '#DC3545';
                              $catv = "";
                           } ?>


                            <ul class="nav nav-tabs">
                                <label>Loan Status:</label> <br />
                                <li class="tablinks"><a href="loanregister.php?pg_type=live"
                                        style="border: 1px solid #28A745; background-color:<?php echo $abgc ?> ; color: <?php echo $atc ?>;padding: 6px 15px;"
                                        class="btn btn-md <?php echo $vatv ?>">Live <span class="badge"></span></a></li>
                                <li class="tablinks"><a href="loanregister.php?pg_type=closed"
                                        style="border: 1px solid #DC3545; background-color:<?php echo $cbgc ?> ; color: <?php echo $catc ?>;padding: 6px 15px;"
                                        class="btn btn-md <?php echo $catv ?>">Closed <span class="badge"></span></a>
                                </li>

                            </ul>

                        </div>
                        <input type="hidden" name="pg_type" id="pg_type" value="<?php echo $_GET['pg_type']?>">
                        <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                            <h4 class="fw-bolder text-center">Registered Loan Details</h4>
                            <marquee>
                                <p class="mb-0 text-danger">Registered Loan Listing</p>
                            </marquee>
                            <div class="col-lg-12 col-md-12 col-sm-12 mb-2">
                                <?php 
                                if(isset($_GET['msg'])) {
                                    $msg = $_GET['msg'];
                                    echo "<center><i style=color:#33D15B;><strong>".$msg."</strong></i></center>";
                                } 
                                if(isset($_GET['existmsg'])) {
                                    $existmsg = $_GET['existmsg'];
                                    echo "<center><i style=color:Red;font-weight:bold><strong>".$existmsg."</strong></i></center>";
                                } 
                                ?>
                            </div>

                        </div>
                        <div class=" col-lg-4 col-md-4 col-sm-6 col-xs-12 panel-title pull-right p-0">

                            <div class="list_icon text-right mt-1" id="currentstatus">
                                <a onclick="downloadexcel_all()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel with all field"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a onclick="downloadexcel()" class="btn btn-social-icon" data-toggle="tooltip"
                                    data-placement="top" title="Download Excel"><i
                                        class="fa-sharp fa-solid fa-file-excel fa-lg" style="color: #28c76f;"></i></a>
                                <a href="javascript: history.go(-1)"><i
                                        class="fa-duotone fa-square-left fa-2xl"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="panel-body p-0">
                        <div class="tab-content">
                            <div class="tab-pane fade active in" id="alltab">
                                <div class="panel-heading">

                                    <input type="hidden" name="session_id" id="session_id"
                                        value=<?php echo $_SESSION[ERP_SESS_ID];?>>

                                    <div class="form-row">
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="from_date">EMI Date From:</label>
                                                <input type="date" name="from_date" id="from_date" class="form-control"
                                                    placeholder="From Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="to_date">EMI Date To:</label>
                                                <input type="date" name="to_date" id="to_date" class="form-control"
                                                    placeholder="To Date" oninput="handleDateSelection()" />
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">

                                            <div class="form-group mb-1">
                                                <label for="slctorg">Oraganisation:</label>
                                                <select name="slctorg" id="slctorg" class="form-control select2"
                                                    onChange="load_data('', 0)">
                                                    <option value="">--Select Oraganisation--</option>
                                                    <?php
                                                    $query = "SELECT p.organisation,p.id 
                                                    FROM  prj_organisation p WHERE  p.status='1'";
                                                    $getdata = mysqli_query($con, $query);
                                                    $numrows = mysqli_num_rows($getdata);
                                                    if($numrows > 0){
                                                        while($orgData = mysqli_fetch_object($getdata)){
                                                            $orgid = $orgData->id;
                                                            $orgname = $orgData->organisation;
                                                            echo "<option value='$orgid'> $orgname </option>";
                                                        }
                                                    }else{
                                                        echo "<option value=''> Not Available </option>";
                                                    }?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="reffno">Reff No:</label>
                                                <select name="reffno" id="reffno" class="form-control select2"
                                                    onChange="load_data('', 0)">
                                                    <option value="">--Select Reff No--</option>
                                                    <?php
                                                    $fetchreff = mysqli_query($con, "SELECT  reffno FROM fin_loan_master");
                                                    $numrows = mysqli_num_rows($fetchreff);
                                                    if($numrows > 0){
                                                        while($fetchemprs = mysqli_fetch_object($fetchreff)){
                                                            
                                                            echo "<option value='$fetchemprs->reffno'> $fetchemprs->reffno </option>";
                                                        }
                                                    }else{
                                                        echo "<option value=''> Not Available </option>";
                                                    }?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="loan_type">Loan Type:</label>
                                                <select name="loan_type" class="form-control select2" id="loan_type"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Loan Type</option>
                                                    <?php $fetchtype = mysqli_query($con, "SELECT DISTINCT loan_type FROM fin_loan_master");
                                                  while ($loan_type = mysqli_fetch_object($fetchtype)) { ?>
                                                    <option value="<?php echo $loan_type->loan_type; ?>">
                                                        <?php echo $loan_type->loan_type; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="Institution">Institution Type:</label>
                                                <select name="Institution" class="form-control select2" id="Institution"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Institution Type</option>
                                                    <?php $Institution = mysqli_query($con, "SELECT DISTINCT inst_type FROM fin_loan_master");
                                                  while ($Institution_type = mysqli_fetch_object($Institution)) { ?>
                                                    <option value="<?php echo $Institution_type->inst_type; ?>">
                                                        <?php echo $Institution_type->inst_type; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="Institution_Name">Institution Name:</label>
                                                <select name="Institution_Name" class="form-control select2"
                                                    id="Institution_Name" onChange="load_data('', 0)">
                                                    <option value="">Institution_Name</option>
                                                    <?php $Instn_Name = mysqli_query($con, "SELECT DISTINCT b.id , b.bankname FROM fin_bankname b where b.status = '1'");
                                                  while ($instn_nm = mysqli_fetch_object($Instn_Name)) { ?>
                                                    <option value="<?php echo $instn_nm->id; ?>">
                                                        <?php echo $instn_nm->bankname; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="loan_acc_no">Loan Acc No:</label>
                                                <select name="loan_acc_no" class="form-control select2" id="loan_acc_no"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Loan Acc No</option>
                                                    <?php $loan_acc = mysqli_query($con, "SELECT DISTINCT loan_accntno FROM fin_loan_master");
                                                  while ($loan_acc_no = mysqli_fetch_object($loan_acc)) { ?>
                                                    <option value="<?php echo $loan_acc_no->loan_accntno; ?>">
                                                        <?php echo $loan_acc_no->loan_accntno; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="sancdate">Sanction Date:</label>
                                                <select name="sancdate" class="form-control select2" id="sancdate"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Sanction Date</option>
                                                    <?php $sanc_date = mysqli_query($con, "SELECT DISTINCT sancdate FROM fin_loan_master");
                                                  while ($sancdate = mysqli_fetch_object($sanc_date)) { ?>
                                                    <option value="<?php echo $sancdate->sancdate; ?>">
                                                        <?php echo $sancdate->sancdate; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="loanamnt">Loan Amount:</label>
                                                <select name="loanamnt" class="form-control select2" id="loanamnt"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Loan Amount</option>
                                                    <?php $loan = mysqli_query($con, "SELECT DISTINCT loanamnt FROM fin_loan_master");
                                                  while ($loanamnt = mysqli_fetch_object($loan)) { ?>
                                                    <option value="<?php echo $loanamnt->loanamnt; ?>">
                                                        <?php echo $loanamnt->loanamnt; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="intrst">Interest Rate(%):</label>
                                                <select name="intrst" class="form-control select2" id="intrst"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Interest Rate(%)</option>
                                                    <?php $intrst = mysqli_query($con, "SELECT DISTINCT intrst_rate FROM fin_loan_emi_details");
                                                  while ($intrst_rate = mysqli_fetch_object($intrst)) { ?>
                                                    <option value="<?php echo $intrst_rate->intrst_rate; ?>">
                                                        <?php echo $intrst_rate->intrst_rate; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="emi">No. of EMI:</label>
                                                <select name="emi" class="form-control select2" id="emi"
                                                    onChange="load_data('', 0)">
                                                    <option value="">No. of EMI</option>
                                                    <?php $no_emi = mysqli_query($con, "SELECT DISTINCT noofemi FROM fin_loan_emi_details");
                                                  while ($noofemi = mysqli_fetch_object($no_emi)) { ?>
                                                    <option value="<?php echo $noofemi->noofemi; ?>">
                                                        <?php echo $noofemi->noofemi; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">

                                            <div class="form-group mb-1">
                                                <label for="emi_amt">EMI Amount:</label>
                                                <select name="emi_amt" id="emi_amt" class="form-control select2"
                                                    onChange="load_data('', 0)">
                                                    <option value="">EMI Amount:</option>
                                                    <?php
                                                    $emi_query = "SELECT id, emi_amount FROM fin_loan_emi_details";
                                                    $getemi_data = mysqli_query($con, $emi_query);
                                                    $emirows = mysqli_num_rows($getemi_data);
                                                    if($emirows > 0){
                                                        while($emiData = mysqli_fetch_object($getemi_data)){
                                                            $emi_id = $emiData->id;
                                                            $emi_amnt = $emiData->emi_amount;
                                                            echo "<option value='$emi_amnt'> $emi_amnt </option>";
                                                        }
                                                    }else{
                                                        echo "<option value=''> Not Available </option>";
                                                    }?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="form-group mb-1">
                                                <label for="cby">Created By:</label>
                                                <select name="cby" class="form-control select2" id="cby"
                                                    onChange="load_data('', 0)">
                                                    <option value="">Created By</option>
                                                    <?php $created_by = mysqli_query($con, "SELECT id,fullname FROM mstr_emp WHERE status='1'");
                                                  while ($cby = mysqli_fetch_object($created_by)) { ?>
                                                    <option value="<?php echo $cby->id; ?>">
                                                        <?php echo $cby->fullname; ?></option>
                                                    <?php } ?>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-4 col-sm-6 col-xs-12">
                                            <label for="pname">Search </label>
                                            <div class="form-group input-group ">
                                                <input type="text" name="altbsurch" id="altbsurch" class="form-control"
                                                    placeholder="Search " onkeyup="load_data('', 0)">
                                                <span class="input-group-btn">
                                                    <button class="btn btn-default" type="button"
                                                        onClick="load_data('', 0)"><i
                                                            class="fa-duotone fa-magnifying-glass"></i>
                                                    </button>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-lg-2 col-md-2 col-sm-4 col-xs-12">
                                            <div class="num_rows  mt-2 mb-1">
                                                <!--Show Numbers Of Rows -->
                                                <select class="form-control" name="state" id="maxRows"
                                                    onChange="load_data()">
                                                    <option value="10"
                                                        <?php if($_SESSION['maxRow']=='10'){echo "selected";}?>>10
                                                    </option>
                                                    <option value="25"
                                                        <?php if($_SESSION['maxRow']=='25'){echo "selected";}?>>25
                                                    </option>
                                                    <option value="50"
                                                        <?php if($_SESSION['maxRow']=='50'){echo "selected";}?>>50
                                                    </option>
                                                    <option value="100"
                                                        <?php if($_SESSION['maxRow']=='100'){echo "selected";}?>>100
                                                    </option>
                                                    <option value="200"
                                                        <?php if($_SESSION['maxRow']=='200'){echo "selected";}?>>200
                                                    </option>

                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-lg-1 col-md-2 col-sm-2 col-xs-4 mt-2 mb-2">
                                            <div class="text-center">
                                                <a class="btn btn-bitbucket" onClick="window.location.reload();"><i
                                                        class="fa-duotone fa-arrows-rotate"></i></a>
                                                <!-- <input type="button" value="Clear" class="btn btn-success form-control" onclick="clearForm()"> -->
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <!-- /.panel-heading -->
                                <div class="panel-body p-2">
                                    <div class="table-responsive" id="listing_reqtab">

                                        <table class="table table-striped w-100" id='pro_id' border='2'>
                                            <thead>
                                                <tr class="bg-dark">
                                                    <th id="sl_no" class="text-center">Sl No</th>
                                                    <th id="orgid" class="text-center">Organisation Name</th>
                                                    <th id="reff_no" class="text-center">Reff No</th>
                                                    <th id="loan_type" class="text-center">Loan Type</th>
                                                    <th id="inst_type" class="text-center">Institution Type</th>
                                                    <th id="i_name" class="text-center">Institution Name</th>
                                                    <th id="loan_account" class="text-center">Loan Acc No</th>
                                                    <th id="s_dt" class="text-center">Sanction Date</th>
                                                    <th id="l_amt" class="text-center">Loan Amount</th>
                                                    <th id="i_rate" class="text-center">Interest Rate(%)</th>
                                                    <th id="emi_no" class="text-center">No. of EMI</th>
                                                    <th id="emi_amnt" class="text-center">EMI Amount</th>
                                                    <th id="sl_no" class="text-center">EMI Paid</th>
                                                    <th id="sl_no" class="text-center">Out Standing</th>
                                                    <th id="cr_by" class="text-center">Created By</th>
                                                    <th id="sl_no" class="text-center">Loan Status</th>
                                                    <th id="sl_no" class="text-center">Coming Due</th>
                                                    <th id="sl_no" class="text-center dtlsclmn">Details</th>
                                                </tr>
                                            </thead>
                                            <?php
                                            if($_GET['pg_type'] == 'live') {
                                                $result1 = "SELECT x.*, y.* FROM fin_loan_master x, fin_loan_emi_details y,prj_organisation o ,mstr_emp m  WHERE x.reffno=y.flmreffno AND x.approvalstatus='2' AND x.status='1' AND y.status='1'AND x.orgid = o.id AND x.userid = m.id   AND y.`emi_enddate` > NOW()";
                                                            
                                               
                                            }else if($_GET['pg_type'] == 'closed'){
                                                $result1 = "SELECT x.*, y.* FROM fin_loan_master x, fin_loan_emi_details y ,prj_organisation o ,mstr_emp m WHERE x.reffno=y.flmreffno AND x.approvalstatus='2' AND x.status='1' AND y.status='1'  AND x.orgid = o.id AND x.userid = m.id AND y.`emi_enddate` < NOW() ";
                                            }
                                            else {
                                                $result1 = "SELECT x.*, y.*,o.organisation FROM fin_loan_master x, fin_loan_emi_details y,prj_organisation o , mstr_emp m  WHERE x.reffno=y.flmreffno AND x.approvalstatus='2' AND x.status='1' AND y.status='1' AND x.orgid = o.id AND x.userid = m.id AND y.`emi_enddate` > NOW()";

                                            }
                                            ?>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div id="rows_count"></div>
                                    <!-- /.table-responsive -->
                                </div>
                                <!-- /.panel-body -->
                                <div id="rows_count"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>



<!--Modal Data-->
<div class="modal" id="myModal" role="dialog" data-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" style="width:80%">
        <div class="modal-content">
            <!-- Modal content-->
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" id="mdlclose"> &times; </button>
                <h6 class="modal-title">Registered Loan Details</h6>
            </div>

            <h6 class="modal-title text-danger text-center">Refference No :
                <input type="text" id="modalmsg" style="border:none" readonly />
            </h6>

            <button type="button" class="btn btn-link" id="emibtn"> Click to See EMI Details </button>
            <div class="modal-body" id="modalbody"></div>

            <div id="emidatadetails"></div>
        </div>
    </div>
</div>

<?php require_once('../../new_footer.php'); ?>
<script>
$(document).ready(function() {
    $('#pro_id th').addClass('sorting');
    load_data();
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

function navPage(current) {
    $('li.page-item').removeClass('active');
    $("li.page-item").find("[data-page_number='" + current + "']").parent().addClass('active');
    load_data(current);
}

function handleDateSelection() {
    var startDate = document.getElementById("from_date").value;
    var endDate = document.getElementById("to_date").value;
    load_data('', 0);
}

function load_data(current, start) {
    var limit = $('#maxRows').val();

    var pgNm = "regdloan"; //sailesh 
    var pg_type = $('#pg_type').val();
    if (start != "") {
        var start = "<?php echo $_SESSION['pgNum'];?>";
    }
    var query = "<?php echo $result1;?>";
    // Search panel section..............
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var orgnisation = $('#slctorg').val();
    var reff_no = $('#reffno').val();
    var loan_type = $('#loan_type').val();
    var institution_type = $('#Institution').val();
    var institution_name = $('#Institution_Name').val();
    var loan_acc_no = $('#loan_acc_no').val();
    var sancdate = $('#sancdate').val();
    var loanamnt = $('#loanamnt').val();
    var intrst = $('#intrst').val();
    var emi = $('#emi').val();
    var emi_amt = $('#emi_amt').val();
    var emp_name = $('#cby').val();
    var altbsurch = $('#altbsurch').val();

    if (fdt != '' && tdt != '') {
        query += " AND y.`emi_startdate` BETWEEN '" + fdt + "' AND '" + tdt + "'";
    } else if (fdt != '') {
        query += " AND y.`emi_startdate` = '" + fdt + "'";
    } else if (tdt != '') {
        query += " AND x.`emi_enddate` = '" + tdt + "'";
    }
    if (emp_name != '') {
        query += " AND x.`userid` = '" + emp_name + "'";
    }
    if (loan_type != '') {
        query += " AND x.`loan_type` ='" + loan_type + "' ";
    }
    if (loan_acc_no != '') {
        query += " AND x.`loan_accntno`  ='" + loan_acc_no + "'";
    }
    if (reff_no != '') {
        query += " AND x.`reffno`  ='" + reff_no + "'";
    }
    if (orgnisation != '') {
        query += " AND x.`orgid` ='" + orgnisation + "'";
    }
    if (institution_type != '') {
        query += " AND x.`inst_type` ='" + institution_type + "'";
    }
    if (institution_name != '') {
        query += " AND x.`bankname` ='" + institution_name + "'";
    }
    if (sancdate != '') {
        query += " AND x.`sancdate` ='" + sancdate + "'";
    }
    if (loanamnt != '') {
        query += " AND x.`loanamnt` ='" + loanamnt + "'";
    }
    if (intrst != '') {
        query += " AND y.`intrst_rate` ='" + intrst + "'";
    }
    if (emi != '') {
        query += " AND y.`noofemi` ='" + emi + "'";
    }
    if (emi_amt != '') {
        query += " AND y.`emi_amount` ='" + emi_amt + "'";
    }
    if (altbsurch != '') {
        query += " AND (x.`reffno` LIKE '%" + altbsurch + "%' OR  x.`sancdate` LIKE '%" + altbsurch +
            "%' OR o.`organisation` LIKE '%" + altbsurch + "%' OR x.`inst_type` LIKE '%" + altbsurch +
            "%' OR y.`emi_amount` LIKE '%" + altbsurch + "%' OR x.`loan_accntno` LIKE '%" + altbsurch +
            "%' OR x.`loanamnt` LIKE '%" + altbsurch + "%'OR x.`loan_type` LIKE '%" + altbsurch +
            "%' OR y.`intrst_rate` LIKE '%" + altbsurch + "%' OR m.`fullname` LIKE '%" + altbsurch + "%')";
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
        sortby = "ORDER BY x.`id` DESC";
    }

    if (field == 'sl_no') {
        query += " ORDER BY `x`.`id` ";
    }
    if (field == 'reff_no') {
        query += " ORDER BY `x`.`reffno` ";
    }
    if (field == 'loan_account') {
        query += " ORDER BY `x`.`loan_accntno`";
    }
    if (field == 'loan_type') {
        query += " ORDER BY `x`.`loan_type`";
    }
    if (field == 'inst_type') {
        query += " ORDER BY `x`.`inst_type`";
    }
    if (field == 'i_name') {
        query += " ORDER BY `x`.`inst_type`";
    }
    if (field == 'i_rate') {
        query += "ORDER BY `y`.`intrst_rate`";
    }
    if (field == 'l_amt') {
        query += " ORDER BY `x`.`loanamnt`";
    }
    if (field == 'emi_no') {
        query += " ORDER BY `y`.`noofemi`";
    }
    if (field == 'institution_type') {
        query += " ORDER BY `x`.`inst_type` ";
    }
    if (field == 's_dt') {
        query += " ORDER BY `x`.`sancdate` ";
    }
    if (field == 'emi_amnt') {
        query += " ORDER BY `y`.`emi_amount` ";
    }
    if (field == 'cr_by') {
        query += " ORDER BY `x`.`userid` ";
    }

    if (field == 'orgid') {
        query += " ORDER BY `x`.`orgid`";
    }

    query += sortby;
    //alert(query);
    $.ajax({
        url: "ajaxApprovedDataDetails.php",
        method: "POST",
        data: {
            query: query,
            page: current,
            limit: limit,
            pageName: pgNm,
            start: start,
            pg_type: pg_type
        },
        beforeSend: function() {
            $('tbody').html(
                '<div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>'
            );
        },
        success: function(data) {
            //alert(data);
            var formatter = new Intl.NumberFormat('en-IN', {
                style: 'currency',
                currency: 'INR',
                minimumFractionDigits: 2,
            });
            var obj = jQuery.parseJSON(data);
            // alert(obj['toal']);
            //var obj = JSON.stringify(data);
            // console.log(obj['tbl']);
            $('tbody').html(obj['tbl']);
            $('#rows_count').html(obj['pgHtml']);


        }
    })

}

$(document).ready(function() {


    $('#emibtn').click(function() {
        var refno = $('#modalmsg').val();
        $.ajax({
            url: "EMIDataDetails.php",
            data: {
                key: refno
            },
            type: 'POST',
            success: function(resp) {
                $('#emidatadetails').html(resp);
            }
        });
    });

    $('#mdlclose').click(function() {
        $('#emidatadetails').empty();
    });
});

function fetchDetails(refno, category) {
    $('#myModal').modal('show');
    $.ajax({
        url: "ajaxloandetails.php",
        data: {
            id: refno,
            key: category
        },
        type: 'POST',
        success: function(resp) {
            //$('#modalmsg').text('Refference No : '+refno);
            $('#modalmsg').val(refno);
            $('#modalbody').html(resp);
        }
    });
}

function downloadexcel_all() {
    var btn_id = $('#pg_type').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var orgnisation = $('#slctorg').val();
    var reff_no = $('#reffno').val();
    var loan_type = $('#loan_type').val();
    var institution_type = $('#Institution').val();
    var institution_name = $('#Institution_Name').val();
    var loan_acc_no = $('#loan_acc_no').val();
    var sancdate = $('#sancdate').val();
    var loanamnt = $('#loanamnt').val();
    var intrst = $('#intrst').val();
    var emi = $('#emi').val();
    var emi_amt = $('#emi_amt').val();
    var emp_name = $('#cby').val();
    var altbsurch = $('#altbsurch').val();

    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/LoanRegister/loan_register_download_all_excel.php?btnid=" +
        btn_id + "&from_date=" + fdt +
        "&to_date=" + tdt + "&emp_name=" + emp_name + "&loan_acc_no=" + loan_acc_no + "&reff_no=" + reff_no +
        "&loan_type=" + loan_type + "&orgnisation=" + orgnisation + "&institution_type=" + institution_type + "&institution_name=" + institution_name + "&sancdate=" + sancdate + "&loanamnt=" + loanamnt + "&intrst=" + intrst + "&emi=" + emi + "&emi_amt=" + emi_amt + "&altbsurch=" + altbsurch);
}

function downloadexcel() {
    var btn_id = $('#pg_type').val();
    var fdt = $('#from_date').val();
    var tdt = $('#to_date').val();
    var orgnisation = $('#slctorg').val();
    var reff_no = $('#reffno').val();
    var loan_type = $('#loan_type').val();
    var institution_type = $('#Institution').val();
    var institution_name = $('#Institution_Name').val();
    var loan_acc_no = $('#loan_acc_no').val();
    var sancdate = $('#sancdate').val();
    var loanamnt = $('#loanamnt').val();
    var intrst = $('#intrst').val();
    var emi = $('#emi').val();
    var emi_amt = $('#emi_amt').val();
    var emp_name = $('#cby').val();
    var altbsurch = $('#altbsurch').val();

    window.location.replace("<?php echo SITE_URL; ?>/basic/finance/LoanRegister/loan_register_download_excel.php?btnid=" +
        btn_id + "&from_date=" + fdt +
        "&to_date=" + tdt + "&emp_name=" + emp_name + "&loan_acc_no=" + loan_acc_no + "&reff_no=" + reff_no +
        "&loan_type=" + loan_type + "&orgnisation=" + orgnisation + "&institution_type=" + institution_type + "&institution_name=" + institution_name + "&sancdate=" + sancdate + "&loanamnt=" + loanamnt + "&intrst=" + intrst + "&emi=" + emi + "&emi_amt=" + emi_amt + "&altbsurch=" + altbsurch);
}
</script>