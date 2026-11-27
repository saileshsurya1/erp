<?php
    //======================================================================================
	# Module Name: Expense Module
	# Page Name: payrequestutil.php
	# About Page: This page is used for Functionalities of Finance Reports.
	# Creation By: Chetan
	# Creation Date: 2025-01-20
	# Linked Page(s): dbFunctions.php
	//======================================================================================

	//=======functions for Vendor, transporter and employees financial report.

    require_once('../../../auth.php');
	require_once('../../../config.php');
	include_once('../../../approvalmatrixfunction.php');
	include "dbFunctions.php";
	$db = new Dbfunctions($con);
    $action=$_REQUEST['action'];
    $sessionid = $_SESSION['ERP_SESS_ID'];
?>
<?php
    function formatIndianCurrency($amount) {
        $total_amount_str = number_format($amount, 2, '.', '');
        $decimal_part = substr($total_amount_str, -3);
        $num = substr($total_amount_str, 0, -3); 
    
        // Apply Indian numbering format manually
        $last3 = substr($num, -3); 
        $rest_units = substr($num, 0, -3);
        if ($rest_units != '') {
            $last3 = ',' . $last3;
        }
        return preg_replace("/\B(?=(\d{2})+(?!\d))/", ",", $rest_units) . $last3 . $decimal_part;
    }
    if($action=="allInprocessDetails"){
        //print_r($_POST);exit;
        $cust_id=$_POST['cust_id'];
        $restButNotApprv = $_POST['restButNotApprv'];
        $pendingToAssign = $_POST['pendingToAssign'];
        $penToBankingImport = $_POST['penToBankingImport'];
        $totInprocessAmount = $_POST['totInprocessAmount'];
        
        $formatted_restButNotApprv = formatIndianCurrency($restButNotApprv);
        $formatted_penToBankingImport = formatIndianCurrency($penToBankingImport);
        $formatted_pendingToAssign = formatIndianCurrency($pendingToAssign);
        
?>
    <div class="panel panel-info m-1">
        <div class="panel-heading p-1">
            <div class ="row" >
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group">
                        <label for="ltr_ctg_nm">Employee Name:</label>
                        <?php
                            if(isset($_POST['cust_id'])){
                                
                                $sqlmove=mysqli_query($con,"SELECT x.ref_id, x.position, y.id,y.fullname AS name, y.status, d.dept_name, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name ='$cust_id' AND y.status = '1' UNION SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id ='$cust_id' AND y.status = '1'");
                                $fetchmove=mysqli_fetch_object($sqlmove);
                                if ($fetchmove->id == '0') {
                                    $actoname = "Other";
                                } else {
                                    $actoname = $fetchmove->name . " (" . $fetchmove->dept_name . ", " . $fetchmove->position . ")";
                                }
                            }
                        ?>
                        <span style="font-weight: bold; color: black;"><?php echo $actoname; ?></span>
                    </div>
                </div>
                
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="form-group">
                        <label for="ltr_ctg_nm">Employee Status:</label>
                        <?php
                            if(isset($_POST['cust_id'])){
                                $sqlmove=mysqli_query($con,"SELECT x.ref_id, x.position, y.id,y.fullname AS name, y.status, d.dept_name, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON x.emp_name = y.id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id = 0 AND x.emp_name ='$cust_id'  UNION SELECT x.ref_id, x.position, y.id, y.fullname AS name, y.status, d.dept_name, p.req_for FROM hr_employee_service_register x JOIN mstr_emp y ON y.mstr_ref_id = x.ref_id JOIN exp_payment_request p ON p.req_for = y.id JOIN hr_department d ON x.department_id = d.id WHERE x.ref_id <> 0 AND y.id ='$cust_id' ");
                                if ($sqlmove && mysqli_num_rows($sqlmove) > 0) {
                                    $fetchmove = mysqli_fetch_object($sqlmove);
                                    $statusDisplay = $fetchmove->status == '1'
                                        ? '<span style="color: green; font-weight: bold;">Active Employee</span>'
                                        : '<span style="color: red; font-weight: bold;"> Resigned Employee</span>';
                                    echo $statusDisplay;
                                } else {
                                    echo '<span style="color: orange; font-weight: bold;">No data found for the given Employee ID.</span>';
                                }
                            }
                        ?>
                    </div>
                </div>
            </div>
            <div class ="row">
                <div class="col-md-12 m-0">
                    <table class="table m-0">
                        <tr class="text-center">
                            <td colspan="2">
                                <label class="text-danger"> Total Payment Amount Details</label>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="panel-body p-0" id="showledgersdtls">
            <table class="table table-hover table-bordered" id="example2" style="margin-bottom: 0px;" width="100%">
                <thead>
                    <tr class="bg-dark">
                        <th style="text-align: center;">Sl No.</th>
                        <th style="text-align: center;">Description</th>
                        <th style="text-align: center;">Amount (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr onclick="DetailsViewofThis('Pending Payment Requests', 'PPRAINP', '<?php echo $cust_id;?>')" data-toggle="modal" data-target="#getinpdtlModal"  style="cursor: pointer;">
                        <th class="text-center"> 1 </th>
                        <th> Total Pending Payment Request </th>
                        <th style="text-align: right;"><?php echo '₹ ' . $formatted_restButNotApprv; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Banking Import', 'PBNK-E', '<?php echo $cust_id;?>')" data-toggle="modal" data-target="#getinpdtlModal" style="cursor: pointer;">
                        <th class="text-center"> 2 </th>
                        <th> Total Request Amount pending for Banking Import</th>
                        <th style="text-align: right;"><?php echo '₹ ' . $formatted_penToBankingImport; ?></th>
                    </tr>
                    <tr onclick="DetailsViewofThis('Pending Payment Assign', 'REPPAMT','<?php echo $cust_id;?>')" data-toggle="modal" data-target="#getinpdtlModal" style="cursor: pointer;">
                        <th class="text-center"> 3 </th>
                        <th>Total Pending Amount For Assignments</th>
                        <th style="text-align: right;"><?php echo '₹ ' . $formatted_pendingToAssign; ?></th>
                    </tr>
                </tbody>
                <tfoot>
                    <?php 
                        $total_amount = $restButNotApprv + $penToBankingImport + $pendingToAssign;
                        $formatted_total_amount = formatIndianCurrency($total_amount);
                    ?>
                    <tr class='warning'>
                        <th colspan='2' style='text-align: right; font-weight: bold;'>Grand Total Amount</th>
                        <th style='text-align: center; font-weight: bold;'>₹ <?php echo $formatted_total_amount; ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
<?php } ?>

<div class="modal fade" id="getinpdtlModal"  role="dialog" aria-labelledby="myinpModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document" style="min-width: 60vw; max-width: 60vw; min-height: 60vh;">
        <div class="modal-content" style="border: 2px solid black;">
            <div class="bg-success modal-header">
                <button type="button" class="close" onclick="$('#getinpdtlModal').modal('hide');" aria-label="Close" style="color: red;"><span aria-hidden="true">&times;</span></button>
                <h5 class="modal-title text-center  alert-success" id="myinpModalLabel" role="heading" aria-level="2"><strong>Total Inprocess Amount Details</strong></h5>
            </div>
            <div class="modal-body" id="getinpDtls" style="padding-top:0px;"></div>
            <div class="bg-success modal-footer">
                <button type="button" class="btn btn-danger" onclick="$('#getinpdtlModal').modal('hide');" >Close</button>
            </div>
        </div>
    </div>                      
</div>

<script>
    function DetailsViewofThis(title, code, cust_id) {
        //alert(code);
        if ($("#getinpdtlModal").length) {
            $("#getinpdtlModal").appendTo("body");
        }
        $("#myinpModalLabel").html("<strong>" + title + " Details</strong>");
        $("#getinpDtls").html("");

        $.ajax({
            url: "getPendingPaymentDetails.php",
            type: "POST",
            data: {
                action: code,
                cust_id: cust_id
            },
            cache: false,
            beforeSend: function() {
                $("#getinpDtls").html(`
                    <div id="preloader-background"><div id="circle-loader" style="position: fixed; left:0; right:0; margin:0 auto;"></div><svg id="centre-logo" width="0.833in" height="0.931in"><image  x="0px" y="0px" width="70px" height="70px"  xlink:href="<?php echo SITE_URL; ?>/basic/settings/images/logo2.png" /></svg></div>
                `);
            },
            success: function(res) {
                $("#getinpdtlModal").modal("show");
                
                var tableHeader = '';
                
                if (code === 'PPRAINP') {
                    tableHeader = `
                        <tr>
                            <th class="text-center">Sl. No.</th>
                            <th class="text-center">Request Type</th>
                            <th class="text-center">Request Number</th>
                            <th class="text-center">Request For</th>
                            <th class="text-center">Request Date</th>
                            <th class="text-center">Request By</th>
                            <th class="text-center">Request Amount</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Approval Status Details</th>
                        </tr>
                    `;
                }  if (code === 'PBNK-E') {
                    tableHeader = `
                        <tr>
                            <th class="text-center">Sl. No.</th>
                            <th class="text-center">Request Type</th>
                            <th class="text-center">Request Number</th>
                            <th class="text-center">Request For</th>
                            <th class="text-center">Request Date</th>
                            <th class="text-center">Request By</th>
                            <th class="text-center">Request Amount</th>
                        </tr>
                    `;
                }  if (code === 'REPPAMT') {
                    tableHeader = `
                        <tr>
                            <th class="text-center">Sl. No.</th>
                            <th class="text-center">Request Type</th>
                            <th class="text-center">Request Number</th>
                            <th class="text-center">Request For</th>
                            <th class="text-center">Request Date</th>
                            <th class="text-center">Request By</th>
                            <th class="text-center">Request Amount</th>
                            <th class="text-center">Status</th>
                        </tr>
                    `;
                }

                var tableHtml = `
                    <div class="row ">
                        <div class="panel tabbed-panel panel-info">
                            <div class="panel-heading clearfix p-0">
                                <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12 pull-left px-2 ">
                                </div>
                            </div>
                            <br>
                            <div class="panel-body p-0">
                                <div class="tab-content">
                                    <div class="tab-pane fade active in" id="alltab">
                                        <div id="listing_reqtab">
                                            <div class="table-responsive">
                                                <table class="table table-striped table-bordered table-hover" style="margin-bottom: 0px;" width="100%">
                                                    <thead class="info" style="background-color:#ADD8E6;">
                                                        ` + tableHeader + `
                                                    </thead>
                                                    <tbody>
                                                        ` + res + ` 
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                $("#getinpDtls").html(tableHtml).show();
            },
            error: function () {
                alert("Failed to load data. Please try again.");
            }
            
        });
    }
    $('#getinpdtlModal').on('hidden.bs.modal', function () {
        $(this).removeData('bs.modal');
        $("#getinpDtls").html("");
    });
</script>
