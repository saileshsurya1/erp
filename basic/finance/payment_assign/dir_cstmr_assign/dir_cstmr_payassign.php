<?php include("../../../config.php"); ?>

<script>
    $(document).ready(function () {
        $('#expns_for').select2();
        $('#prjct').select2(); 
        $('#sub_prjct').select2();
        $('#bmsnm').select2();
    });
</script>

<script type="text/javascript">
    $(document).ready(function(){
        $("#expns_for").change(function(){
            var emid = $("#expns_for").val();
            if (emid != "") {
                $.ajax({
                    url:"<?php echo SITE_URL; ?>/basic/finance/payment_assign/dir_cstmr_assign/get_empcode.php",
                    data:{empnm:emid},
                    type:'POST',
                    success:function(response) {
                        var rslt = $.trim(response);
                        document.getElementById("exp_for_empcode").value = rslt;
                    }
                });
            }
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function(){
        $("#prjct").change(function(){
            var prjctid = $(this).val();
            if (prjctid != "") {
                $.ajax({
                    url:"<?php echo SITE_URL; ?>/basic/finance/payment_assign/dir_cstmr_assign/get_subprj_bms.php",
                    data:{prjctnm:prjctid},
                    type:'POST',
                    success:function(response) {
                        var resp = JSON.parse(response);
                        $("#sub_prjct").html(resp.sbprjnm);
                        $("#bmsnm").html(resp.blng_ms);
                    }
                });
            } else {
                $("#sub_prjct").html("<option value=''>Pick A Valid Project</option>");
                $("#bmsnm").html("<option value=''>Pick A Valid Project</option>");
            }
        });
    });
</script>

<script type="text/javascript">
    $(document).ready(function(){

        // Payment Preference toggle
        $('input[name="taxprefer"]').change(function(){
            var selected = $(this).val();
            if(selected === 'Bank Finance'){
                $('#fn_bnkr_name').removeAttr('readonly');
                $('#ref_no').removeAttr('readonly');
            } else {
                $('#fn_bnkr_name').attr('readonly', true).val('');
                $('#ref_no').attr('readonly', true).val('');
            }
        });

        // Add new document row on plus button click
        $(document).on('click', '.add_field_button', function(){
            var newRow = `
                <div class="col-lg-12 document-row" style="margin-top:8px;">
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                        <div class="form-group">
                            <input type="text" class="form-control" name="sup_doc_name[]" placeholder="Supporting Document Name">
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                        <div class="form-group">
                            <input type="file" class="form-control" name="sup_doc_file[]">
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                        <div class="form-group">
                            <button type="button" class="btn btn-danger btn-xs remove_field_button" style="margin-top:7px;">
                                <i class="fa fa-times fa-fw"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
            $('#document_rows_wrapper').append(newRow);
        });

        // Remove document row
        $(document).on('click', '.remove_field_button', function(){
            $(this).closest('.document-row').remove();
        });

    });
</script>
<!-- End of Scripts -->

<!-- Direct Customer Field Validation -->
<!--
    Bound with $(document).on('submit', ...) so it works no matter when this
    AJAX fragment lands in the DOM relative to the parent form's own load -
    avoids the same timing issue seen with #trnscto change handler elsewhere.
    Runs alongside payassign.php's validForm() (bound via the onsubmit attribute);
    both must return true / not preventDefault for the form to actually submit.
-->
<script type="text/javascript">
    $(document).off('submit.dirCstmrValidate').on('submit.dirCstmrValidate', 'form[name="form"]', function(e){

        // Only run this validation when Direct Customer is the active transaction type
        if ($('#trnscto').val() !== 'Direct_Customer') {
            return true;
        }

        var invalid = false;
        var errors = [];

        // Reset borders from any previous attempt
        $('#expns_for, #prjct, #sub_prjct, #bmsnm').each(function(){
            $(this).siblings('.select2-container').find('.select2-selection').css('border', '');
        });
        $('#fn_bnkr_name, #ref_no').css('border', '');
        $('input[name="sup_doc_name[]"], input[name="sup_doc_file[]"]').css('border', '');

        // 1. Customer Name
        if (!$('#expns_for').val()) {
            errors.push('Please select Customer Name.');
            $('#expns_for').siblings('.select2-container').find('.select2-selection').css('border', '1px solid #ec1313');
            invalid = true;
        }

        // 2. Project
        if (!$('#prjct').val()) {
            errors.push('Please select Project.');
            $('#prjct').siblings('.select2-container').find('.select2-selection').css('border', '1px solid #ec1313');
            invalid = true;
        }

        // 3. Sub-Project
        if (!$('#sub_prjct').val()) {
            errors.push('Please select Sub-Project.');
            $('#sub_prjct').siblings('.select2-container').find('.select2-selection').css('border', '1px solid #ec1313');
            invalid = true;
        }

        // 4. Billing Milestone
        if (!$('#bmsnm').val()) {
            errors.push('Please select Billing Milestone.');
            $('#bmsnm').siblings('.select2-container').find('.select2-selection').css('border', '1px solid #ec1313');
            invalid = true;
        }

        // 5. Payment Preference
        var taxprefer = $('input[name="taxprefer"]:checked').val();
        if (!taxprefer) {
            errors.push('Please select Payment Preference.');
            invalid = true;
        }

        // 6. Bank Finance requires Financer Bank Name + Reference No
        if (taxprefer === 'Bank Finance') {
            if ($('#fn_bnkr_name').val().trim() === '') {
                errors.push('Please enter Financer Bank Name.');
                $('#fn_bnkr_name').css('border', '1px solid #ec1313');
                invalid = true;
            }
            if ($('#ref_no').val().trim() === '') {
                errors.push('Please enter Reference No.');
                $('#ref_no').css('border', '1px solid #ec1313');
                invalid = true;
            }
        }

        // 7. Supporting document rows - name/file must be provided together, and validate type/size
        $('.document-row').each(function(index){
            var $row = $(this);
            var $nameInput = $row.find('input[name="sup_doc_name[]"]');
            var $fileInput = $row.find('input[name="sup_doc_file[]"]');
            var docName = $nameInput.val();
            var fileEl = $fileInput[0];
            var hasName = docName && docName.trim() !== '';
            var hasFile = fileEl && fileEl.files && fileEl.files.length > 0;

            if (hasName && !hasFile) {
                errors.push('Please choose a file for document row ' + (index + 1) + '.');
                $fileInput.css('border', '1px solid #ec1313');
                invalid = true;
            } else if (!hasName && hasFile) {
                errors.push('Please enter a document name for document row ' + (index + 1) + '.');
                $nameInput.css('border', '1px solid #ec1313');
                invalid = true;
            }

            if (hasFile) {
                var fileName = fileEl.files[0].name;
                var allowedExtensions = /(\.pdf|\.jpg|\.jpeg|\.png)$/i;
                if (!allowedExtensions.exec(fileName)) {
                    errors.push('Invalid file type in document row ' + (index + 1) + '. Only PDF, JPG, JPEG, PNG are allowed.');
                    $fileInput.css('border', '1px solid #ec1313');
                    invalid = true;
                } else {
                    var fileSizeMB = fileEl.files[0].size / 1024 / 1024;
                    if (fileSizeMB > 5) {
                        errors.push('File in document row ' + (index + 1) + ' exceeds the 5MB limit.');
                        $fileInput.css('border', '1px solid #ec1313');
                        invalid = true;
                    }
                }
            }
        });

        if (invalid) {
            alert(errors.join('\n'));
            e.preventDefault();
            return false;
        }

        return true;
    });
</script>
<!-- End of Direct Customer Field Validation -->

<div class="row" style="margin-top: 20px;">
    <center><h4 style="text-decoration: underline; font-weight: bold; color: #37909e;">Expense Payment Details</h4></center>
    <div class="col-lg-12">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="expns_for">Expense for</label>
                <select class="form-control" name="expns_for" id="expns_for">
                    <option value="">--- Customer Name ---</option>
                    <?php
                    $sqlemp = "SELECT * FROM tbl_dc_customer WHERE status = '1'";
                    $empqr = mysqli_query($con, $sqlemp);
                    while($data = mysqli_fetch_object($empqr)) {
                        $optionName = ($data->id == '0') ? "Other" : $data->pri_cnt_name;
                        echo "<option value='".$data->id."'>".$optionName."</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="exp_for_empcode">Customer Code</label>
                <input type="text" class="form-control" name="exp_for_empcode" id="exp_for_empcode" placeholder="Unique Customer Code" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="prjct">Project</label>
                <select class="form-control" name="prjct" id="prjct">
                    <option value="">--- Project Name ---</option>
                    <?php
                    $prjqr = mysqli_query($con, "SELECT id,pname FROM `prj_project` WHERE `status`='1' ORDER BY `pname` ASC");
                    while ($fthprj = mysqli_fetch_object($prjqr)) {
                        echo "<option value='".$fthprj->id."'>".$fthprj->pname."</option>";
                    }
                    ?>
                </select>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="sub_prjct">Sub-Project</label>
                <select class="form-control" name="sub_prjct" id="sub_prjct">
                    <option value="">--- Sub-Project Name ---</option>
                </select>
            </div>
        </div>
    </div>

    <div class="col-lg-12">
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="bmsnm">Billing Milestone</label>
                <select class="form-control" name="bmsnm" id="bmsnm">
                    <option value="">--- BMS Name ---</option>
                </select>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label>Payment Preference</label><br>
                <input type="radio" name="taxprefer" value="Bank Finance"> Bank Finance &nbsp;&nbsp;
                <input type="radio" name="taxprefer" value="Direct Payment"> Direct Payment
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="fn_bnkr_name">Financer Bank Name</label>
                <input type="text" class="form-control" name="fn_bnkr_name" id="fn_bnkr_name" placeholder="Enter Financer Bank Name" readonly>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
            <div class="form-group">
                <label for="ref_no">Reference No (If any)</label>
                <input type="text" class="form-control" name="ref_no" id="ref_no" placeholder="Enter Reference No" readonly>
            </div>
        </div>
    </div>

    <!-- Document Rows Wrapper -->
    <div id="document_rows_wrapper">
        <!-- First default document row -->
        <div class="col-lg-12 document-row">
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                <div class="form-group">
                    <label>Supporting Document Name</label>
                    <input type="text" class="form-control" name="sup_doc_name[]" placeholder="Supporting Document Name">
                </div>
            </div>
            <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6">
                <div class="form-group">
                    <label>Supporting Document File</label>
                    <input type="file" class="form-control" name="sup_doc_file[]">
                </div>
            </div>
            <div class="col-lg-3 col-md-12 col-sm-12 col-xs-12">
                <div class="form-group">
                    <label>&nbsp;</label><br>
                    <button type="button" class="btn btn-primary btn-xs add_field_button">
                        <i class="fa fa-plus fa-fw"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <!-- End Document Rows Wrapper -->
</div>