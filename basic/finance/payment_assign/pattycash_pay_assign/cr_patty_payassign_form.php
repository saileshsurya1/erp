<?php
require_once('../../../auth.php');
require_once('../../../config.php');
include("../../payment/pattycash/get_head.php");
// Assuming you have connection $con from config.php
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
    /* Style for required asterisks */
    .text-danger { color: red; }
</style>

<div class="patty-cash-container">
   
        <h4 class="patty-header">Patty Cash Request Details</h4>

        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label>Organisation <span class="text-danger">*</span></label>
                    <select class="form-control select2" name="org_id" id="org_id" onchange="loadProjects(this.value)" >
                        <option value="">Select Organisation</option>
                        <?php
                        $org_query = mysqli_query($con, "SELECT id, organisation FROM prj_organisation WHERE status='1' ORDER BY organisation ASC");
                        while($row = mysqli_fetch_assoc($org_query)) {
                            echo "<option value='".$row['id']."'>".$row['organisation']."</option>";
                        }
                        ?>
                    </select>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label>Project <span class="text-danger">*</span></label>
                    <select class="form-control select2" name="prj_id" id="prj_id" onchange="loadSubProjects(this.value)">
                        <option value="">Select Project</option>
                    </select>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label>Sub Project <span class="text-danger">*</span></label>
                    <select class="form-control select2" name="subprj_id" id="subprj_id" >
                        <option value="">Select Sub Project</option>
                    </select>
                </div>
            </div>

            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label>Payment Type <span class="text-danger">*</span></label>
                    <select class="form-control select2" name="payment_type" id="payment_type">
                        <option value="1">Normal</option>
                    </select>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label>Head <span class="text-danger">*</span></label>
                    <select class="form-control select2" name="othrhead" id="othrhead"  >
                        <option value="">Select Head</option>
                        <?php echo getHeadDropdown($con, $fetch->head_id); ?>
                    </select>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <label class="required-label">Payment Credited To<span class="text-danger">*</span></label>
                <select class="form-control select2" id="credit_to" name="payment_creditor" >
                    <option value="">--- Select ---</option>
                </select>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label>Request Amount <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-addon">₹</span>
                        <input type="text" class="form-control"  name="req_amount" id="req_amount">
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
        </div>
        <div class="row">
            <div class="col-lg-3 col-md-6">
                <div class="form-group">
                    <label>Remark <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="patty_remark" rows="3" placeholder="Enter remark" id="patty_remark"></textarea>
                </div>  
            </div> 
        </div>
</div>
<script>
$(document).ready(function() {
    // Initialize Select2 on all dropdowns with the class .select2
    $('.select2').select2({
        width: '100%',
        placeholder: "Select an option"
    });
});

   //head change get creaditor name
    $("#othrhead").change(function() {
    let headId = $(this).val();

        if (headId !== "") {
            $.ajax({
                url: "<?php echo SITE_URL; ?>/basic/finance/payment/pattycash/fetch_payee_name.php",
                type: "POST",
                data: { othrhead: headId },
                success: function(response) {
                    //console.log("AJAX response:", response); // Debug output
                    $("#credit_to").html(response);
                    $("#credit_to").trigger('change.select2');
                },
                error: function(xhr, status, error) {
                    $("#credit_to").html("<option value=''>Error loading payee list</option>");
                }
            });
        } else {
            $("#credit_to").html("<option value=''>--- Select ---</option>");
        }
    });

// Function to load Projects based on Organisation
function loadProjects(orgId) {
    if (orgId !== '') {
        $('#prj_id').html('<option value="">Loading...</option>');
        $('#subprj_id').html('<option value="">Select Sub Project</option>'); // Reset subproject

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/get_payee_list.php",
            type: 'POST',
            data: { organisation: orgId },
            dataType: 'json',
            success: function(response) {
                // Using response.tprj based on your reference code
                $('#prj_id').html(response.tprj || '<option value="">No Projects Found</option>');
                $('#prj_id').trigger('change.select2');
            },
            error: function() {
                $('#prj_id').html('<option value="">Error loading projects</option>');
            }
        });
    } else {
        $('#prj_id').html('<option value="">Select Project</option>');
        $('#subprj_id').html('<option value="">Select Sub Project</option>');
    }
}

// Function to load Sub Projects based on Project
function loadSubProjects(projectId) {
    if (projectId !== '') {
        $('#subprj_id').html('<option value="">Loading...</option>');

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment/single_bank_upload/get_payee_list.php",
            type: 'POST',
            data: { project_id: projectId },
            dataType: 'json',
            success: function(response) {
                // Using response.subprj based on your reference code
                $('#subprj_id').html(response.subprj || '<option value="">No Sub Projects Found</option>');
                $('#subprj_id').trigger('change.select2');
            },
            error: function() {
                $('#subprj_id').html('<option value="">Error loading sub projects</option>');
            }
        });
    } else {
        $('#subprj_id').html('<option value="">Select Sub Project</option>');
    }
}
</script>
<!--<script>-->
<!--    $(document).ready(function () {-->
<!--        $('#req_amount').on('input', function () {-->
<!--            let value = $(this).val();-->
<!--            value = value.replace(/[^0-9]/g, '');-->
<!--            $(this).val(value);-->
<!--        });-->

<!--        $('#req_amount').on('paste', function (e) {-->
<!--            let pastedData = e.originalEvent.clipboardData.getData('text');-->
<!--            if (!/^\d+$/.test(pastedData)) {-->
<!--                e.preventDefault();-->
<!--            }-->
<!--        });-->

<!--    });-->
<!--</script>-->