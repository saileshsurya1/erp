<?php
require_once('../../../auth.php');
require_once('../../../config.php');
?>
<link rel="stylesheet" href="fnf_pay_assign/fnf_details.css">
<div class="patty-cash-container">
    <h4 class="patty-header">Full and Final (FnF) Settlement Request</h4>
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Employee Name <span class="text-danger">*</span></label>
                <select class="form-control select2" name="emp_id" id="emp_id">
                    <option value="">Select Employee</option>
                    <?php
                    $emp_query = mysqli_query($con, "SELECT h.id,h.emp_id,m.fullname AS emp_name
                        FROM hr_fnf_settlements h
                        LEFT JOIN mstr_emp m ON h.emp_id = m.id
                        WHERE h.settlement_app_status = '1'");
                    while($row = mysqli_fetch_assoc($emp_query)) {
                        echo "<option value='".$row['emp_id']."'>".$row['emp_name']."</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Department</label>
                <input type="text" class="form-control" id="emp_dept" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Joining Date</label>
                <input type="text" class="form-control" id="emp_join_date" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Last Working Date</label>
                <input type="text" class="form-control" id="emp_lastwork_date" readonly>
            </div>
        </div>      
    </div>

    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Organisation</label>
                <input type="text" class="form-control" id="emp_org" readonly>
                <input type="hidden" name="org_id" id="org_id_hidden">
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Project</label>
                <input type="text" class="form-control" id="emp_prj" readonly>
                <input type="hidden" name="project_id" id="project_id_hidden">
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Sub Project</label>
                <input type="text" class="form-control" id="emp_subprj" readonly>
                <input type="hidden" name="subproject_id" id="subproject_id_hidden">
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Payment Type <span class="text-danger">*</span></label>
                <select class="form-control select2" name="payment_type">
                    <option value="1">Normal</option>                 
                </select>
            </div>
        </div>     
    </div>
    <div class="row">
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Request Amount <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-addon">₹</span>
                    <input type="text" class="form-control" name="req_amount" id="req_amount">
                </div>
            </div>
        </div>
        <div class="col-lg-3 col-md-6">
            <div class="form-group">
                <label>Attachment</label>
                <input type="file" name="attachment" class="form-control">
                <small class="text-muted">Max 5MB (PDF/JPG/PNG)</small>
            </div>
        </div>
        <div class="col-lg-3 col-md-12">
            <div class="form-group">
                <label>Remark <span class="text-danger">*</span></label>
                <textarea class="form-control" name="fnf_remark"></textarea>
            </div>
        </div>
    </div>
</div>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script>
document.getElementById('req_amount').addEventListener('input', function () {
    this.value = this.value
        .replace(/[^0-9.]/g, '')     
        .replace(/(\..*)\./g, '$1'); 
});
$(document).ready(function() {
    $('.select2').select2();
    $('#emp_id').on('change', function() {
        var empId = $(this).val();       
        if(empId !== "") {
            $.ajax({
                url: "fnf_pay_assign/fetch_emp_details.php",
                type: "POST",
                data: { emp_id: empId },
                dataType: "json",
                success: function(data) {
                    if(data.error) {
                        alert(data.error);
                    } else {
                        $('#emp_dept').val(data.dept);
                        $('#emp_join_date').val(data.join_date);
                        $('#emp_lastwork_date').val(data.lastdt);
                        $('#emp_org').val(data.org_name);
                        $('#emp_prj').val(data.prj_name);
                        $('#emp_subprj').val(data.subprj_name);
                        $('#org_id_hidden').val(data.org_id);
                        $('#project_id_hidden').val(data.project_id);
                        $('#subproject_id_hidden').val(data.subproject_id);

                    }
                },
                error: function(xhr, status, error) {
                    console.log("AJAX Error: " + error);
                    console.log("Response: " + xhr.responseText);
                }
            });
        }
    });
});
</script>