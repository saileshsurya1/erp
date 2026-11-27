<?php include("../../../config.php"); ?>

<!-- Start of Scripts -->
<script>
    $(document).ready(function () {
        $('#expns_for').select2();
        $('#prjct').select2(); 
        $('#sub_prjct').select2();
        $('#bmsnm').select2();
    });
</script>

<!-- Get Employee Code As Per Employee Selection -->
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
<!-- End of Get Employee Code As Per Employee Selection -->

<!-- Get Sub-Project & BMS As Per Project Selection -->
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
<!-- End of Sub-Project & BMS As Per Project Selection -->

<!-- Payment Preference Toggle & Dynamic Document Rows -->
<script type="text/javascript">
    $(document).ready(function(){

        // Payment Preference toggle
        $('input[name="taxprefer"]').change(function(){
            var selected = $(this).val();
            if(selected === 'Bank Fatching'){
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
                <input type="radio" name="taxprefer" value="Bank Fatching"> Bank Fatching &nbsp;&nbsp;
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