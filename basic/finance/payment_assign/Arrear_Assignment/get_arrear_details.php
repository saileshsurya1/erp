<?php
require_once('../../../auth.php');
require_once('../../../config.php');
require_once('../../../approvalmatrixfunction.php');

// Ensure the required variable is set
if (!isset($_GET['py_req_id'])) {
    echo "<p style='color: red;'>Error: Payment Request ID is missing.</p>";
    exit;
}
if (!isset($_GET['request_num'])) {
    echo "<p style='color: red;'>Error: Payment Request number is missing.</p>";
    exit;
} else {
    $request_code = $_GET['request_num']; // ARS/1
    $request_no = $_GET['py_req_id']; // 1
}
$query = "SELECT x.frm_mnth,x.to_month,x.org_nm,x.total_hike,x.total_ctc_arrear_pay,x.created_by AS raised_by,x.created_on AS raisedDate,y.emp_id,y.employ_id,y.arrear_day,y.arrear_ctc_pay,y.net_pay FROM `hr_employee_salary_arrear_processing` x INNER JOIN hr_employee_salary_arrear_report y ON x.id = y.unique_id WHERE y.unique_id = '$request_no' AND y.req_id = '$request_code'";
$result = mysqli_query($con, $query);
$emplydetail = mysqli_fetch_object($result);
?>

<div class="row" style="margin-top: 20px;">
    <center>
        <h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Arrear Payment Details</h4>
    </center>
    <div class="col-lg-12">

        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="orga_name">Organization Name</label>
                <?php
                $where = "id ='$emplydetail->org_nm'";
                $org_req = getDbResult($con, 'organisation', 'prj_organisation', $where);
                ?>
                <input type="text" name="org_name" id="orga_name" value="<?php echo $org_req; ?>" class="form-control" readonly>
                <input type="hidden" name="org_id" id="org_id" value="<?php echo $emplydetail->org_nm; ?>" class="form-control">
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="emplnm">Employee Name</label>
                <?php
                $where = "id= '$emplydetail->emp_id'";
                $emp_result = getDbResult($con, 'fullname', 'mstr_emp', $where);
                ?>
                <input type="text" name="emplyee_name" id="emplyee_name" value="<?php echo $emp_result; ?>" class="form-control" readonly>
                <input type="hidden" name="pay_rqst_id" value="<?php echo $_GET['py_req_id']; ?>">
                <input type="hidden" name="emp_id" id="emp_id" value="<?php echo $emplydetail->emp_id; ?>" class="form-control">
            </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="reqst_no">Request No.</label>
                <input type="text" name="reqst_no" id="reqst_no" value="<?php echo $request_code; ?>" class="form-control" readonly>
            </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="emp_code">Employee Code</label>
                <input type="text" name="emp_code" id="emp_code" value="<?php echo $emplydetail->employ_id; ?>" class="form-control" readonly>
            </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="ponum">Department</label>
                <?php
                $dept_id = getdeptid($con, $emplydetail->emp_id);
                $where = "`id`='$dept_id'";
                $dept_nm = getDbResult($con, 'dept_name', 'hr_department', $where);
                ?>

                <input type="text" name="dept_nm" id="dept_nm" value="<?php echo $dept_nm; ?>" class="form-control" readonly>
                <input type="hidden" name="dept_id" id="dept_id" value="<?php echo $dept_id; ?>" class="form-control">
            </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="fromDate">From Month</label>
                <input type="text" name="fromDate" id="fromDate" value="<?php echo $emplydetail->frm_mnth; ?>" class="form-control" placeholder="yyyy-mm-dd" readonly>
            </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="toDate">To Month</label>
                <input type="text" name="toDate" id="toDate" value="<?php echo $emplydetail->to_month; ?>" class="form-control" placeholder="yyyy-mm-dd" readonly>
            </div>
        </div>
        <div class="col-lg-2 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="poamnt">ARR. PAY DAYS</label>
                <div class="input-group">
                    <input type="text" class="form-control" name="arr_apy_days" value="<?php echo $emplydetail->arrear_day; ?>" id="poamnt" placeholder="9999.99" readonly>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="poamnt">ARR. CTC PAY:</label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control" name="arr_ctc_pay" value="<?php echo $emplydetail->arrear_ctc_pay; ?>" id="transptamt" placeholder="9999.99" readonly>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="poamnt">NET ARR. PAY:</label>
                <div class="input-group">
                    <span class="input-group-addon"><i class="fa fa-rupee"></i></span>
                    <input type="text" class="form-control" name="net_arr_pay" value="<?php echo $emplydetail->net_pay; ?>" id="inspamt" placeholder="9999.99" readonly>
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="amount">Other Charges Reason</label>
                <select class="form-control" name="other_reason" id="othres">
                    <option value="">---Select---</option>
                    <?php
                    $queryoth = mysqli_query($con, "SELECT id,subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE 'Indivisual'");
                    while ($other = mysqli_fetch_object($queryoth)) {
                        echo "<option value='$other->id'>" . $other->subtypenm . "</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="amount">Other Charges</label>
                <input type="text" class="form-control" name="other_amt" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\\..*)\\./g, '$1')" id="oth_amount" onkeyup="calc();">
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
            <div class="form-group">
                <label for="statenm">Total Amount</label>
                <input type="text" class="form-control" name="net_arr_pay_fin" id="total_amt" value="<?php echo $emplydetail->net_pay; ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="message">Message<span style="color:red">*</span></label>
                <textarea name="arrmessage" id="message" class="form-control"></textarea>
            </div>
        </div>
    </div>
</div>


<!-- End of FD -->
<script>
    $(document).ready(function() {
        $('#othres').select2();
        // Disable the 'Other Amount' field initially
        $('#oth_amount').prop('disabled', true);
        // Enable 'Other Amount' field when a valid option is selected
        var subtotal = parseFloat($("#inspamt").val()) || 0.00;
        $("#inspamt").val(subtotal.toFixed(2));
        $('#othres').on('change', function() {
            if ($(this).val() === '') {
                $('#oth_amount').prop('disabled', true).val('');
                calc();
            } else {
                $('#oth_amount').prop('disabled', false);
            }
        });
        // Function to calculate total
        function calc() {
            var othAmt = parseFloat($("#oth_amount").val()) || 0.00;
            var grandTotal = subtotal + othAmt;
            $("#total_amt").val(grandTotal.toFixed(2));
        }

        // Trigger calc when 'Other Amount' is changed
        $('#oth_amount').on('input', calc);

    });
</script>