<?php
// require_once "../../../auth.php";
// include "../securityfunctions.php";
// $db = new securityfunctions($con);
// include "../../../workflownotif.php";
// //require_once "../../../new_header.php";
// define("SITE_URL", "/erp");
?>
<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include "../securityfunctions.php";
$db = new securityfunctions($con);
include('../../../workflownotif.php');
require_once('../../../new_header.php');
include('../../../approvalmatrixfunction.php');
include("../securityvalidation.php");
define("SITE_URL", "/erp");
?>
<?php
$history = "-1";
include "APS_controller.php";

?>

<title>
    <?php echo isset($_GET["id"])
        ? "Update APS :"
        : "APS Details :"; ?> : Suryam Group
</title>

<!-- <script src="<?php echo SITE_URL; ?>/basic/js/emdsection.js"></script> -->
<script src="allaps.js"></script>

<?php include "../securityvalidation.php"; ?>

</head>

<body>
   
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row mt-2">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 mt-2">
                <div class="panel tabbed-panel panel-info">
                     <div class="clearfix panel-heading px-2">
                        <div class="col-lg-11">
                            <h4 class="text-center fw-bolder">
                                <?php echo isset($_GET["id"])
                                    ? "Update APS"
                                    : " ADD APS"; ?>
                            </h4>
                            <!-- Display Messages -->
                            <div class="col-lg-12">
                                <?php
                                if (isset($_SESSION["msg"])) {
                                    echo "<center><i style='color:#33D15B;'><strong>" .
                                        $_SESSION["msg"] .
                                        "</strong></i></center>";
                                    unset($_SESSION["msg"]);
                                }
                                if (isset($_SESSION["existmsg"])) {
                                    echo "<center><i style='color:Red;font-weight:bold'><strong>" .
                                        $_SESSION["existmsg"] .
                                        "</strong></i></center>";
                                    unset($_SESSION["existmsg"]);
                                }
                                ?>
                            </div>
                        </div>
                        <!-- Back button -->
                        <div class="col-lg-1 text-right">
                            <a href="javascript: history.go(-1)"><i class="fa-duotone fa-square-left fa-2xl"></i></a>
                        </div>
                    </div>
                <!-- /.row -->
                <!-- <div class="row " style="border: 4px solid #d9edf7;margin-top:85px;">
            
                    <?php if (isset($msg)) {
                        echo "<b style=color:#2e5f77;>" . $msg . "</b>";
                        echo "<br>";
                    } ?>
                    <div > -->
                        
                    <div class="panel-body p-0">
                    <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" >
                        <div class="col-lg-12" >
                            <div class="col-lg-3">
                            <div class="form-group">
    <label for="org">Tender</label>
    
    <select name="aps_tender_no" id="aps_tender_no" class="form-control">
        <option value="">---Select---</option>
        <?php if (isset($_GET["id"]) && $row->aps_tender_no != 0) {
            // Edit mode: fetch the specific tender based on `aps_tender_no`
            $getbc = mysqli_query(
                $con,
                "SELECT * FROM `tend_loi` WHERE `aps`='yes' AND `id`='{$row->aps_tender_no}'"
            );
            if ($fthbc = mysqli_fetch_object($getbc)) {
                // Mark the existing tender as selected
                echo "<option value='{$fthbc->id}' selected>{$fthbc->order_entry_id}</option>";
            }

            // Fetch all other tenders except the selected one for edit mode
            $result = mysqli_query(
                $con,
                "SELECT * FROM `tend_loi` WHERE `aps`='yes' AND `id` != '{$row->aps_tender_no}' ORDER BY `id` DESC"
            );
            while ($fetch = mysqli_fetch_object($result)) {
                echo "<option value='{$fetch->id}'>{$fetch->order_entry_id}</option>";
            }
        } else {
            // Add mode: fetch all tenders
            $result = mysqli_query(
                $con,
                "SELECT * FROM `tend_loi` WHERE `aps`='yes' ORDER BY `id` DESC"
            );
            while ($fetch = mysqli_fetch_object($result)) {
                echo "<option value='{$fetch->id}'>{$fetch->order_entry_id}</option>";
            }
        } ?>
    </select>

    <div class="col-md-12" id="errortender" style="display:none;" align="center">
        <strong style="color:red;font-size: 10px;" id="tendermsg"></strong>
    </div>
</div>

                            </div>                          
                            <div class="col-lg-3">
                            <div class="form-group">
                                <label for="preprd_by">Prepared By</label>
                                <input type="text" name="preprd_by" id="preprd_by" class="form-control" 
                                    value="<?php if (isset($_GET["id"])) {
                                        $prdby = $row->created_by;
                                        $slctpby = mysqli_query(
                                            $con,
                                            "SELECT `fullname` FROM `mstr_emp` WHERE `id`='$prdby'"
                                        );
                                        $fetflnm = mysqli_fetch_object(
                                            $slctpby
                                        );
                                        echo $fetflnm->fullname;
                                    } else {
                                        echo $_SESSION["ERP_SESS_FULLNAME"];
                                    } ?>" autocomplete="off" readonly>
                            </div>

                            </div>
                            <div class="col-lg-3">
                            <div class="form-group">
                                <label for="apspreprd_dt">Prepared Date</label>
                               
                                <input type="text" name="apspreprd_dt" id="apspreprd_dt" class="form-control" placeholder="DD-MM-YYYY" value="<?php if (isset($_GET["id"])) {echo date("d-m-Y", strtotime($row->apspreprd_dt));
                                    } else {
                                        echo date("d-m-Y");
                                    } ?>"  
                                    autocomplete="off" 
                                    readonly
                                >
                            </div>

                            </div>   
                             <div class="col-lg-3">
                             <div class="form-group" id="oranisation_section">
                                <label for="aps_dt">Organisation</label>
                                
                                <select name="orgnstion" id="orgnstion" class="form-control">
                                    <option value="">---Select Organisation---</option>
                                    <?php
                                    $organisation_list = mysqli_query($con, "SELECT * FROM `prj_organisation` ORDER BY `organisation` ASC");
                                    while ($org = mysqli_fetch_object($organisation_list)) {
                                        // Check if the current organization should be selected in edit mode
                                        $selected = (isset($_GET["id"]) && $org->id == $row->orgnstion) ? "selected" : "";
                                        echo "<option value='{$org->id}' $selected>{$org->organisation}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

    
                                <div class="col-md-12" id="errororgnstion" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 10px;" id="orgnstionmsg"></strong>
                                </div>
                            </div>
       
                        </div>
                        <div class="col-lg-12">
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="dept_aps">Department</label>
                                     <input type="hidden" name="dept_aps" id="dept_apss" value="<?php if (
                                         isset($_GET["id"])
                                     ) {
                                         echo $row->dept_aps;
                                     } ?>">
                                     <input type="text" id="dept_aps" class="form-control" placeholder="Enter Department" value="<?php if (
                                         isset($_GET["id"])
                                     ) {
                                         $departmentde = mysqli_query(
                                             $con,
                                             "SELECT * FROM `tend_department` WHERE `id`='$row->dept_aps'"
                                         );
                                         $deptdata = mysqli_fetch_object(
                                             $departmentde
                                         );
                                         echo $deptdata->department;
                                     } ?>"  autocomplete="off" readonly>
                                    <div class="col-md-12" id="errordept" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="deptmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="state_aps">State</label>
                                    <input type="hidden" name="state_aps" id="state_aps" value="<?php if (
                                        isset($_GET["id"])
                                    ) {
                                        echo $row->state_aps;
                                    } ?>">
                                    <input type="text" id="state_apsv" class="form-control" placeholder="Enter State" value="<?php if (
                                        isset($_GET["id"])
                                    ) {
                                        $statedetails = mysqli_query(
                                            $con,
                                            "SELECT * FROM `prj_state` WHERE `id`='$row->state_aps'"
                                        );
                                        $statedata = mysqli_fetch_object(
                                            $statedetails
                                        );
                                        echo $statedata->sname;
                                    } ?>"  autocomplete="off" readonly>
                                    <div class="col-md-12" id="errorstate" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="statemsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="aps_amnt">Amount</label>
                                    <div class="input-group">
                                        <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                                        <input type="text" name="aps_amnt" id="aps_amnt" readonly class="form-control" placeholder="Enter Amount" value="<?php if (
                                            isset($_GET["id"])
                                        ) {
                                            echo $row->aps_amnt;
                                        } ?>" autocomplete="off" onkeypress="return isNumber(event)">
                                    </div>
                                    <div class="col-md-12" id="erroramount" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="amountmsg"></strong>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3">
                            <div class="form-group">
                                
                                    <label for="apsd_dt">APS Date</label>
                                    <div class='input-group date' id='datetimepicker3'>
                                        <input 
                                            type="text" 
                                            name="apsd_dt" 
                                            id="apsd_dt" 
                                            class="form-control" 
                                            placeholder="APS Date" 
                                            value="<?php if (
                                                isset($_GET["id"])
                                            ) {
                                                
                                                echo date(
                                                    "Y-m-d",
                                                    strtotime($row->apsd_dt)
                                                );
                                            } ?>" 
                                            autocomplete="off"
                                        >
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                    <div class="col-md-12" id="errordate" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="datemsg"></strong>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="col-lg-12">
                        <div class="col-lg-3">
                                <div class="form-group">
                                    <label for="return_dt">Returnable Date</label>
                                    <div class='input-group date' id='datetimepicker3'>
                                        <input 
                                            type="text" 
                                            name="return_dt" 
                                            id="return_dt" 
                                            class="form-control" 
                                            placeholder="DD-MM-YYYY" 
                                            value="<?php if (
                                                isset($_GET["id"])
                                            ) {
                                                echo date(
                                                    "Y-m-d",
                                                    strtotime($row->return_dt)
                                                );
                                            } ?>" 
                                            autocomplete="off"
                                        >
                                        <span class="input-group-addon">
                                            <span class="glyphicon glyphicon-calendar"></span>
                                        </span>
                                    </div>
                                    <div class="col-md-12" id="errorrtdate" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="rtdatemsg"></strong>
                                    </div>
                                </div>
                            </div>

                            <!-- security section -->
                            <div class="col-lg-12" style="padding:5px;">
                            <?php if (!isset($_GET["id"])) { ?>
                                <div class="col-lg-4" id="hdslct">
                                    <div class="form-group">
                                        <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                                        <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe">
                                            <option value="">---Select---</option>
                                            <option value="FD">FD</option>
                                            <option value="BG">BG</option>
                                            <option value="DD">DD</option>
                                            <option value="EMD">EMD</option>
                                            <option value="CPBG">CPBG</option>
                                            <option value="SPBG">SPBG</option>
                                            <option value="TC">TC</option>
                                            <option value="TD">TD</option>
                                            <option value="RTGS">RTGS</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="secmsg"></strong>
                                    </div>
                                </div>
                                <div class="addDetails" id="addDetails">
                                    <div>
                                        <div class="form-group">
                                            <label for="" style="font-size: 10px; font-weight: 700;">Add</label>
                                            <div id="Addfdtls">
                                                <a href="javascript:void(0)" class="btn btn-primary Addfdtls" id="add">+</a>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="getdetails" class="getdetails"></div>
                                        <div class="col-md-12" id="errortype" style="display:none;" align="center">
                                            <strong style="color:red;font-size: 11px;" id="typemsg"></strong>
                                        </div>
                                    </div>
                                <!-- edit section -->
                            <?php } elseif (isset($_GET["id"])) {

                                $aps_id = $_GET["id"];
                                $sqlapsapd = mysqli_query(
                                    $con,
                                    "SELECT x.*, y.* FROM `fin_apsdtls` x, `fin_apsapndtls` y WHERE x.`id`= y.`aps_id` AND y.`aps_id` ='$aps_id'"
                                );
                                $count_aps = mysqli_num_rows($sqlapsapd);
                                if ($count_aps > 0) {
                                    $x = 1;
                                    while (
                                        $getbgapv = mysqli_fetch_array(
                                            $sqlapsapd
                                        )
                                    ) { ?>
                            <div class="col-lg-12">
                                <div class="table-responsive">
                                    <?php if ($getbgapv["secrytpe"] == "FD") {
                                        $organisation = $getbgapv["orgnstion"];
                                        $fdno_emd = $getbgapv["docno_emd"];
                                        ($sqs = mysqli_query(
                                            $con,
                                            "SELECT * FROM `fin_fddtls` WHERE `id`='$fdno_emd'"
                                        )) or die(mysqli_error($con));
                                        while (
                                            $details = mysqli_fetch_array($sqs)
                                        ) {

                                            $name = $details["fd_no"];
                                            $amount = $getbgapv["amtfd_emd"];
                                            $usedamt = $getbgapv["fdamt_usdg"];
                                            ?>
                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                        <tr>
                                            <th>FD Doc No</th>
                                            <th>Amount</th>
                                            <th>Used Amount</th>
                                            <th>Expiry Date</th>
                                            <th>Bank Name</th>
                                            <th>Bank Ifsc</th>
                                            <th>Status</th>
                                            <!-- <th>Action</th> -->
                                        </tr>
                                        <tr id="loadalldeatils<?php echo $getbgapv[
                                            "id"
                                        ]; ?>">
                                            <td>
                                                <div class="loadsub1">
                                                    <input class="form-control" value="<?php echo $name; ?>" readonly>
                                                </div>
                                            </td>
                                            <td >
                                                <div>
                                                    <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" class="form-control tolval" placeholder="Amount Used"  value="<?php echo $usedamt; ?>" readonly>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Expiry Date" readonly value="<?php echo $details["fdexpr_date"]; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Bank Name" readonly value="<?php echo $details["fd_banknm"]; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="bank_ifsc[]" id="bank_ifsc<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Bank IFSC" readonly value="<?php echo $details["bank_ifsc"]; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="status[]" id="status<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                </div>
                                            </td>
                                           
                                        </tr>
                                    </table>
                                    <?php
                                        }
                                    } ?>
                                    <?php if ($getbgapv["secrytpe"] == "BG") {

                                        $organisation = $getbgapv["orgnstion"];
                                        $bgno_emd = $getbgapv["docno_emd"];
                                        ($sqs = mysqli_query(
                                            $con,
                                            "SELECT * FROM `fin_bgdtls` WHERE `id`='$bgno_emd'"
                                        )) or die(mysqli_error($con));
                                        while (
                                            $details = mysqli_fetch_array($sqs)
                                        ) {
                                            $name = $details["bgdoc_no"];
                                            $amount = $getbgapv["amtfd"];
                                            $ramtfd_emd = 0.0;
                                            $usedamt = $getbgapv["amt_usdg"];
                                            $id = $details["id"];
                                        }
                                        ?>
                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                        <tr>
                                            <th width="11%">BG Doc No</th>
                                            <th width="11%">Amount</th>
                                            <th width="11%">Actual Remaining Amt</th>
                                            <th width="5%">Used Amount</th>
                                            <th width="8%">Expiry Date</th>
                                            <th width="8%">Bank Name</th>
                                            <th width="9%">Status</th>
                                            <!-- <th width="8%">Action</th> -->
                                        </tr>
                                        <tr id="loadalldeatils<?php echo $getbgapv[
                                            "id"
                                        ]; ?>">
                                            <td>
                                                <div class="loadsub1">
                                                    <input class="form-control" value="<?php echo $name; ?>" readonly>
                                                </div>
                                            </td>
                                            <td >
                                                <div>
                                                    <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control detailsamt" placeholder="Amount" value="<?php echo $amount; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php echo $ramtfd_emd; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" class="form-control tolval" readonly placeholder="Amount Used" value="<?php echo $usedamt; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Expiry Date" readonly value="<?php echo $getbgapv["expiry_date"]; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Bank Name" readonly value="<?php echo $getbgapv["bnknm"]; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="status[]" id="status<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Status" readonly value="<?php echo "Live"; ?>">
                                                </div>
                                            </td>
                                         
                                        </tr>
                                    </table>
                                    <?php
                                    } ?>
                                    <?php if ($getbgapv["secrytpe"] == "DD") {

                                        $organisation = $getbgapv["orgnstion"];
                                        $ddno = $getbgapv["docno_emd"];
                                        ($sqs = mysqli_query(
                                            $con,
                                            "SELECT * FROM `fin_ddtls` WHERE `id`='$ddno'"
                                        )) or die(mysqli_error($con));
                                        while (
                                            $details = mysqli_fetch_array($sqs)
                                        ) {
                                            $name = $details["orgns_dd"];
                                            $amount = $getbgapv["amtfd"];
                                            $ramtfd_emd = 0.0;
                                            $usedamt = $getbgapv["amt_usdg"];
                                            $id = $details["id"];
                                        }
                                        ?>
                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                        <tr>
                                            <th width="11%">DD Doc No</th>
                                            <th width="11%">Amount</th>
                                            <th width="11%">Actual Remaining Amt</th>
                                            <th width="5%">Used Amount</th>
                                            <th width="8%">Remaining Amt</th>
                                            <th width="8%">Expiry Date</th>
                                            <th width="8%">Bank Name</th>
                                            <th width="8%">Bank Ifsc</th>
                                            <th width="9%">Status</th>
                                        </tr>
                                        <tr id="loadalldeatils<?php echo $getbgapv[
                                            "id"
                                        ]; ?>">
                                            <td>
                                                <div class="loadsub1">
                                                    <input  class="form-control" value="<?php echo $name; ?>">
                                                </div>
                                            </td>
                                            <td >
                                                <div>
                                                    <input type="text" readonly name="amtfd_emd[]" id="amtfd_emd<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control detailsamt" required placeholder="Amount" value="">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" readonly name="fdremnamt[]" id="fdremnamt" class="form-control tolval" required placeholder="Actual Remaining Amount" value="<?php echo $remaingfd_amt; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text"  class="form-control tolval" readonly placeholder="Amount Used" autocomplete="off" required>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="ramtfd_emd[]" id="ramtfd_emd"  readonly class="form-control"  placeholder="Remaining Amount" autocomplete="off" required>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="expirybd_date[]" id="expirybd_date<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Expiry Date" autocomplete="off" required>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="bank_name[]" id="bank_name<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Bank Name" autocomplete="off" required>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="bank_ifsc[]" id="bank_ifsc<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Bank IFSC" autocomplete="off" required>
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text" name="status[]" id="status<?php echo $getbgapv[
                                                        "id"
                                                    ]; ?>" class="form-control"  placeholder="Status" autocomplete="off" required>
                                                </div>
                                            </td>
                                           
                                        </tr>
                                    </table>
                                    <?php
                                    } ?>
                                    <?php if ($getbgapv["secrytpe"] == "EMD") {

                                        $organisation = $getbgapv["orgnstion"];
                                        $emdid = $getbgapv["docno_emd"];
                                        ($emdsqs = mysqli_query(
                                            $con,
                                            "SELECT * FROM `fin_emddtls` WHERE `id`='$emdid'"
                                        )) or die(mysqli_error($con));
                                        while (
                                            $emddetails = mysqli_fetch_array(
                                                $emdsqs
                                            )
                                        ) {
                                            $emdname =
                                                "EMD_" . $emddetails["id"];
                                            $emdamount =
                                                $emddetails["emd_amnt"];
                                        }
                                        ?>
                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                        <tr>
                                        <th width="11%">EMD Doc No</th>
                                        <th width="11%">Amount</th>
                                        <th width="5%">Used Amount</th>
                                        </tr>
                                        <tr id="loadalldeatils<?php echo $getbgapv[
                                            "id"
                                        ]; ?>">
                                            <td>
                                                <div class="loadsub1">
                                                    <input  class="form-control" readonly value="<?php echo $emdname; ?>">
                                                </div>
                                            </td>
                                            <td >
                                                <div>
                                                    <input type="text" class="form-control" readonly value="<?php echo $emdamount; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div>
                                                    <input type="text"  class="form-control tolval" readonly placeholder="Amount Used" autocomplete="off" value="<?php echo $emdamount; ?>">
                                                </div>
                                            </td>
                                          
                                        </tr>
                                    </table>
                                    <?php
                                    } ?>
                                   <?php if (
                                       in_array($getbgapv["secrytpe"], [
                                           "TD",
                                           "TC",
                                           "RTGS",
                                           "Others",
                                       ])
                                   ) {
                                       $docname = $getbgapv["secrytpe"]; ?>

                                    <table id="aptbl" width="100%" class="table table-bordered" border="1">
                                        <tr>
                                            <th width="21%"><?php echo $docname; ?> Doc No</th>
                                            <th width="21%">Amount</th>
                                            <!-- <th width="18%">Action</th> -->
                                        </tr>
                                        <tr id="loadalldeatils<?php echo $getbgapv[
                                            "id"
                                        ]; ?>">
                                            <td >
                                                <div>
                                                    <input type="text"  class="form-control detailsamt" readonly placeholder="Document Numbert" value="<?php echo $getbgapv[
                                                        "docno_emd"
                                                    ]; ?>">
                                                </div>
                                            </td>
                                            <td>
                                                <div> 
                                                    <input type="text" class="form-control tolval" readonly placeholder="Actual Amount" value="<?php echo $getbgapv[
                                                        "amtfd_emd"
                                                    ]; ?>">
                                                </div>
                                            </td>
                                          
                                        </tr>
                                    </table>
                                    <?php
                                   } ?>
                                </div>
                            </div>
                            <?php }
                                }
                                ?>
                            <div class="col-lg-4" id="hdslct">
                                <div class="form-group">
                                    <label for="secrytpe" style="font-size: 10px; font-weight: 700;">Security Type</label>
                                    <select name="secrytpe[]" id="secrytpe" class="form-control secrytpe">
                                        <option value="">---Select---</option>
                                        <option value="FD">FD</option>
                                        <option value="BG">BG</option>
                                        <option value="DD">DD</option>
                                        <option value="EMD">EMD</option>
                                        <option value="CPBG">CPBG</option>
                                        <option value="SPBG">SPBG</option>
                                        <option value="TC">TC</option>
                                        <option value="TD">TD</option>
                                        <option value="RTGS">RTGS</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                                <div class="col-md-12" id="errorsec" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 10px;" id="secmsg"></strong>
                                </div>
                            </div>
                            <div class="addDetails" id="addDetails">
                                <div>
                                    <div class="form-group">
                                        <label for="" style="font-size: 10px; font-weight: 700;">Add</label>
                                        <div id="Addfdtls">
                                            <a href="javascript:void(0)" class="btn btn-primary Addfdtls" id="add">+</a>
                                        </div>
                                    </div>
                                </div>
                                <div id="getdetails" class="getdetails"></div>
                                <div class="col-md-12" id="errortype" style="display:none;" align="center">
                                    <strong style="color:red;font-size: 10px;" id="typemsg"></strong>
                                </div>
                            </div>
                            <?php
                            } ?>
                            <!-- edit section end-->
                            <!-- security section end-->
                            <div class="col-lg-3" style="float: right;">
                                <div  class="form-group">
                                    <label for="totl_amnt">Total Amount</label>
                                    <input type="text" name="totl_amnt" id="totl_amnt" value="<?php if (
                                        isset($_GET["id"])
                                    ) {
                                        echo $row->totl_amnt;
                                    } ?>" class="form-control totl_amnt" placeholder="Total Amount" readonly>
                                    <div class="col-md-12" id="errortotlamnt" style="display:none;" align="center">
                                        <strong style="color:red;font-size: 10px;" id="totlamntmsg"></strong>
                                    </div>
                                </div>
                            <!-- </div>
                        </div> -->
                        <input type="submit" name="<?php if (
                            isset($_GET["id"])
                        ) {
                            echo "apseditsbmt";
                        } else {
                            echo "apssbmt";
                        } ?>" id="<?php if (isset($_GET["id"])) {echo "apseditsbmt";} else {echo "apssbmt";} ?>" value="<?php if (isset($_GET["id"])) {echo "UPDATE";} else {echo "Submit";} ?>" class="btn btn-success mr-2" style="float:right;">
                    </div>
                </form> 
                </div>
            </div>
        </div>
</div>
</section>
</div>
        <?php require_once "../../../new_footer.php"; ?>
    </body>
</html>