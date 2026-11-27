<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include_once('../../payment/pattycash/get_head.php');
include_once('../../payment/pattycash/fetch_payee_name.php');
include_once('../../../approvalmatrixfunction.php');


if (isset($_GET['request_num'])) {
    $request_num = mysqli_real_escape_string($con, $_GET['request_num']);

    $peid = isset($_GET['peid']) ? mysqli_real_escape_string($con, $_GET['peid']) : '';

    // Fetch data from your table
    $sql = "SELECT pc.*, org.organisation, prj.pname, sprj.spname,fp.bank_branch,fp.acc_name
            FROM fin_patty_cash_request pc
            LEFT JOIN fin_patty_cash fp ON fp.acc_number = pc.patty_acc_number  
            LEFT JOIN prj_organisation org ON pc.org_id = org.id
            LEFT JOIN prj_project prj ON pc.prj_id = prj.id
            LEFT JOIN prj_subproject sprj ON pc.subprj_id = sprj.id
            WHERE pc.unique_id = '$request_num'";
            
    $result = mysqli_query($con, $sql);
    $data = mysqli_fetch_assoc($result);

    $head = getHeadName($con, $data['head']);
    $creditor_display = getpartynmFromotherhead($con, $data['head'],$data['payment_creditor']);
    //$patty_operator       = !empty(getAllemployeedetails($con, $data['patty_operator'])) ? getAllemployeedetails($con, $data['patty_operator']) : "Not Available";
    $payment_type         = ($data['payment_type']) ? 'Normal' : 'NA';
    $operator_raw = getAllemployeedetails($con, $data['patty_operator']);
    $patty_operator = !empty($operator_raw) ? strip_tags($operator_raw) : "Not Available";



    if ($data) {
?>
<style>
    .patty-cash-container {
        border: 2px solid #008787;
        padding: 20px;
        border-radius: 8px;
        margin-top: 20px;
        background-color: #f9f9f9;
    }
    .patty-header {
        font-weight: bold;
        color: #008787;
        text-transform: uppercase;
        text-align: center;
        margin-bottom: 25px;
        border-bottom: 1px solid #ddd;
        padding-bottom: 10px;
    }
    .patty-cash-container label {
        color: #555;
        font-weight: 600;
    }
    .patty-cash-container .form-control[readonly] {
        background-color: #eee;
        cursor: not-allowed;
    }
</style>

<div class="patty-cash-container">
    <h4 class="patty-header">Patty Cash Request Details </h4>

    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Organisation</label>
                <input type="text" class="form-control" id="org_namedata" name="org_namedata" value="<?php echo $data['organisation']; ?>" readonly>
                <input type="hidden" class="form-control" id="org_id" name="org_id" value="<?php echo $data['org_id']; ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Project</label>
                <input type="text" class="form-control" name="prj_id" value="<?php echo $data['pname']; ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Sub Project</label>
                <input type="text" class="form-control" name="subprj_id" value="<?php echo $data['spname']; ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Request No</label>
                <input type="text" class="form-control" name="patty_req_id" value="<?php echo $data['unique_id']; ?>" readonly>
            </div>
        </div>
       
    </div>

    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Payment Type</label>
                <input type="text" class="form-control" name="payment_type" value="<?php echo $payment_type; ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>PattyCash Account No</label>
                <input type="text" class="form-control" value="<?php echo $data['patty_acc_number']; ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Account Name</label>
                <input type="text" class="form-control" value="<?php echo $data['acc_name']; ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Bank & Branch</label>
                <input type="text" class="form-control" value="<?php echo $data['bank_branch'];  ?>" readonly>
            </div>
        </div> 
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Head</label>
                <input type="text" class="form-control" name="head" value="<?php echo $head ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Payment Credited To:</label>
                <input type="text" class="form-control" name="payment_creditor" value="<?php echo $creditor_display ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>UTR NO</label>
                <input type="text" class="form-control" value="<?php echo $data['utr_no']; ?>" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Account Operator Name</label>
                <input type="text" class="form-control" value="<?php echo $patty_operator; ?>" readonly>
            </div>
        </div>       
    </div>

    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Request Amount</label>
                <div class="input-group">
                    <span class="input-group-addon">₹</span>
                    <input type="text" class="form-control" name="req_amount" value="<?php echo $data['req_amount']; ?>" readonly>
                </div>
            </div>
        </div>      
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Attachment</label>
                <input type="file" name="attachment"  id="patty_attachment" class="form-control" accept="image/png, image/jpeg">
                <small class="text-muted">Allowed: PDF, JPG, PNG (Max 5MB)</small>
            </div>
        </div>  
        <div class="col-lg-3 col-md-12">
            <div class="form-group">
                <label>Remark <span style="color:red;">*</span></label>
                <textarea class="form-control" name="patty_remark" id="patty_remark" rows="2"></textarea>
            </div>
        </div>
    </div>

    <div style="border-top: 1px solid #ddd; margin-top: 20px; padding-top: 10px;">
    <h5 style="color: #008787; font-size: 14px; margin-bottom: 15px;">Other Details</h5>
    
    <div class="row">
        <div class="col-lg-5 col-md-6">
            <div class="form-group">
                <label>Other Charges Reason</label>
                <select class="form-control select2" name="other_charges_reason" id="othres">
                    <option value="">Select Reason</option>
                    <?php
                       // Fetch Dropdown Options for Other Charges
                        $other_charges_query = "SELECT id, subtypenm FROM fin_grouping_subtype WHERE lnkwith LIKE '%Indivisual%'";
                        $other_charges_result = mysqli_query($con, $other_charges_query);
                        while($row = mysqli_fetch_assoc($other_charges_result)) { ?>
                        <option value="<?php echo $row['id']; ?>"><?php echo $row['subtypenm']; ?></option>
                    <?php } ?>
                </select>
            </div>
        </div>

        <div class="col-lg-3 col-md-3">
            <div class="form-group">
                <label>Other Charges Amount</label>
                <input type="number" step="0.01" class="form-control" name="other_charges_amount" id="oth_amount" placeholder="0.00">
            </div>
        </div>

        <div class="col-lg-4 col-md-3">
            <div class="form-group">
                <label>Total Requested amount:</label>
                <input type="text" class="form-control" id="total_requested_amount" value="<?php echo $data['req_amount']; ?>" readonly style="background-color: #f0f0f0; font-weight: bold;">
            </div>
        </div>
    </div>
</div>
         
    </div>
</div>

<input type="text" name="patty_req_primary_id" value="<?php echo $data['id']; ?>">

<?php
    } else {
        echo "<div class='alert alert-danger' style='text-align:center;'>No details found for Request No: <b>$request_num</b></div>";
    }
}
?>
<script>
document.getElementById('oth_amount').addEventListener('input', function() {
    var baseAmount = parseFloat(<?php echo $data['req_amount']; ?>) || 0;
    var otherCharge = parseFloat(this.value) || 0;
    document.getElementById('total_requested_amount').value = (baseAmount + otherCharge).toFixed(2);
});
</script>