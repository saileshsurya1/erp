<?php

include("../../../config.php");

$org_id    = isset($_POST['org_id']) ? $_POST['org_id'] : '';
$client_nm = isset($_POST['client_nm']) ? $_POST['client_nm'] : '';
$transaction_for = isset($_POST['transaction_for']) ? $_POST['transaction_for'] : '';
$trnsc_type      = isset($_POST['trnsc_type']) ? $_POST['trnsc_type'] : '';
$dbtr_typ        = isset($_POST['dbtr_typ']) ? $_POST['dbtr_typ'] : '';

?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
<style>
    .multiple-project-box {
        border: 1px solid #d9d9d9;
        border-radius: 6px;
        /* margin-top: 15px; */
        background: #fff;
    }
    .multiple-project-header {
        background: #f5f5f5;
        border-bottom: 1px solid #d9d9d9;
        padding: 10px 15px;
        font-size: 16px;
    }

    .multiple-project-body {
        padding: 15px;
    }
    .multiple-project-row {
        border: 1px solid #ddd;
        border-radius: 5px;
        padding: 15px;
        margin-bottom: 2px;
        background: #fafafa;
    }
    .multiple-subproject-box {
        border: 1px solid #bfc7cd;
        border-radius: 5px;
        /* margin-top: 15px; */
        background: #fff;
    }
    .multiple-subproject-header {
        background: #eef3f5;
        border-bottom: 1px solid #bfc7cd;
        padding: 8px 12px;
        font-weight: bold;
        color: #37909e;
    }

    .multiple-subproject-body {
        padding: 15px;
    }
    .multiple-subproject-row {
        margin-bottom: 2px;
    }

    .multiple-subproject-row:last-child {
        margin-bottom: 0;
    }
    .add-project-btn {
        margin-top: 25px;
    }
    .add-subproject-btn {
        margin-top: 25px;
    }
    .remove-subproject-btn {
        margin-top: 25px;
    }
    

</style>

<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
        <div class="multiple-project-box">
            <div class="multiple-project-header"> 
                <strong>Multiple Project Details</strong>
            </div>
            <div class="multiple-project-body">
                <div id="multiple_project_container">
                    <div class="multiple-project-row">

                        <div class="row">
                            <!-- Project Name -->
                            <div class="col-lg-3 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label>Project Name <span style="color:red"> *</span></label>
                                    <select class="form-control multiple_project_select" name="multiple_project_ids[]">
                                        <option value="">--- Select Project ---</option>
                                    
                                    </select>
                                </div>
                            </div>
                            <!-- Multiple Sub Project -->
                            <div class="col-lg-3 col-md-4 col-sm-12">
                                <div class="form-group">
                                    <label>Multiple Sub Project<span style="color:red"> *</span></label>
                                    <div>
                                        <label style="font-weight:normal;">
                                            <input type="radio" name="multiple_subproject[0]" class="multiple_subproject_radio" value="Yes">
                                            &nbsp;Yes
                                        </label>
                                        &nbsp;&nbsp;
                                        <label style="font-weight:normal;">
                                            <input type="radio" name="multiple_subproject[0]"class="multiple_subproject_radio" value="No" checked>
                                            &nbsp;No
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Add Project -->
                            <div class="col-lg-6 col-md-2 col-sm-12">
                                <button type="button" class="btn btn-success add_multiple_project add-project-btn">
                                    <i class="fa fa-plus"></i> Add Project
                                </button>
                            </div>
                        </div>
                        <!-- ============SUB PROJECT DETAILS Initially hidden ============================= -->
                        <div class="multiple-subproject-box multiple_subproject_area">
                            <!-- Sub Project Header -->
                            <div class="multiple-subproject-header">
                                <i class="fa fa-list"></i>&nbsp;Sub Project Details
                            </div>
                            <!-- Sub Project Body -->
                            <div class="multiple-subproject-body">
                                <div class="multiple_subproject_container">
                                    <div class="row multiple-subproject-row">
                                        <div class="col-lg-3 col-md-5 col-sm-12">
                                            <div class="form-group">
                                                <label>Sub Project<span style="color:red"> *</span>
                                                </label>
                                                <select class="form-control multiple_subproject_select" name="multiple_subproject_ids[0][]">
                                                    <option value="">--- Select Sub Project ---</option>
                                                </select>
                                            </div>
                                        </div>
                                        <!-- Amount -->
                                        <div class="col-lg-3 col-md-5 col-sm-12">
                                            <div class="form-group">
                                                <label>Amount<span style="color:red"> *</span>
                                                </label>
                                                <input type="number" step="0.01"class="form-control"name="multiple_subproject_amounts[0][]" placeholder="Enter Amount">
                                            </div>
                                        </div>

                                        <!-- Add Sub Project -->
                                        <div class="col-lg-6 col-md-2 col-sm-12">
                                            <button type="button"class="btn btn-success add_multiple_subproject add-subproject-btn" style="display:none;">
                                                <i class="fa fa-plus"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function () {
    var projectOptions = '';
    
    // ================= SELECT2 INITIALIZATION =================
    function initializeProjectSelect($select) {
        if ($select.hasClass("select2-hidden-accessible")) {
            $select.select2("destroy");
        }
        $select.select2({
            width: "100%",
            placeholder: "--- Select Project ---",
            allowClear: true
        });
    }

    function initializeSubProjectSelect($select) {
        if ($select.hasClass("select2-hidden-accessible")) {
            $select.select2("destroy");
        }
        $select.select2({
            width: "100%",
            placeholder: "--- Select Sub Project ---",
            allowClear: true
        });
    }

    // ================= GET PROJECT LIST =================
    function loadMultipleProject() {
        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/colctn_pay_assign/get_unit_data.php",
            type: "POST",
            data: {
                transaction_for: "<?php echo $transaction_for; ?>",
                org_id: "<?php echo $org_id; ?>",
                trnsc_type: "<?php echo $trnsc_type; ?>"
            },
            success: function (response) {                
                 projectOptions = $.trim(response);
                $(".multiple_project_select").each(function () {    
                     var $select = $(this);
                    $select.html(projectOptions);
                    initializeProjectSelect($select);            
                });
            },
            error: function (xhr, status, error) {
                console.log("Project AJAX Error:", error);
            }
        });

    }
    loadMultipleProject();
    // ================= GET SUB PROJECT LIST =================
    function loadMultipleSubProject($projectSelect) {
        var prjid = $projectSelect.val();
        var projectRow = $projectSelect.closest(".multiple-project-row");
        var subProjectSelects =
            projectRow.find(".multiple_subproject_select");
        if (!prjid) {
            subProjectSelects.each(function () {
                $(this).html(
                    '<option value="">--- Select Sub Project ---</option>'
                );
            });
            return;
        }

        $.ajax({
            url: "<?php echo SITE_URL; ?>/basic/finance/payment_assign/other_pay_assign/get_data.php",
            type: "POST",
            data: {prjid: prjid,type: "prjnm"
            },
            success: function (response) {
                console.log("Sub Project Response:", response);
                projectRow.data("rawSubProjectOptions", response); 
                subProjectSelects.each(function () {
                    var $select = $(this);
                    $select.html(response);
                    initializeSubProjectSelect($select);

                });

            },
            error: function (xhr, status, error) {
                console.log("Sub Project AJAX Error:", error);
            }

        });
    }
    // ================= PROJECT CHANGE =================
    $(document).on("change",".multiple_project_select",
        function () {
            var $projectSelect = $(this);
            var prjid = $projectSelect.val();
            console.log("Selected Project ID:", prjid);
            loadMultipleSubProject($projectSelect);
        }
    );
   // =============== YES / NO MULTIPLE SUB PROJECT =================
    $(document).on("change", ".multiple_subproject_radio", function () {

        var radio = $(this);
        var projectRow = radio.closest(".multiple-project-row");
        var container = projectRow.find(".multiple_subproject_container");

        var selectedValue = projectRow .find(".multiple_subproject_radio:checked").val();
        console.log("Multiple Sub Project:", selectedValue);

        if (selectedValue === "Yes") {
            container.find(".add_multiple_subproject").show();

        } else {
            container.find(".multiple-subproject-row").not(":first").remove();
            container.find(".add_multiple_subproject").hide();
            // Clear selected sub-project
            container.find(".multiple_subproject_select:first").val("") .trigger("change");
            // Clear amount
            container.find("input[name*='amounts']:first").val("");
        }

    });
    // ============ADD NEW SUB PROJECT ROW===================================
    $(document).on("click",
        ".add_multiple_subproject",
        function () {
            var projectRow = $(this).closest(".multiple-project-row");
            var container = projectRow.find(".multiple_subproject_container");
            var projectIndex = $("#multiple_project_container .multiple-project-row").index(projectRow);
            //var rowCount = container.find(".multiple-subproject-row").length;

            var rawOptions = projectRow.data("rawSubProjectOptions") ||
                      '<option value="">--- Select Sub Project ---</option>';
            var newRow = `
                <div class="row multiple-subproject-row">
                    <div class="col-lg-3 col-md-5 col-sm-12">
                        <div class="form-group">
                            <label>Sub Project <span style="color:red"> *</span></label>
                            <select class="form-control multiple_subproject_select" name="multiple_subproject_ids[${projectIndex}][]">
                                <option value="">
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Amount -->
                    <div class="col-lg-3 col-md-5 col-sm-12">
                        <div class="form-group">
                            <label>Amount<span style="color:red"> *</span>
                            </label>
                            <input type="number"step="0.01" class="form-control" name="multiple_subproject_amounts[${projectIndex}][]" placeholder="Enter Amount">
                        </div>
                    </div>
                    <!-- Remove -->
                    <div class="col-lg-6 col-md-2 col-sm-12">
                        <button type="button" class="btn btn-danger remove_multiple_subproject remove-subproject-btn">
                            <i class="fa fa-times"></i>
                        </button>
                    </div>
                </div>
            `;

            container.append(newRow);
           var lastSubProject = container.find(".multiple_subproject_select:last");
            lastSubProject.html(rawOptions);
            initializeSubProjectSelect(lastSubProject);
       
        }
    );
    // ===========REMOVE SUB PROJECT ROW==============================================
    $(document).on("click", ".remove_multiple_subproject",
        function () {
            var row = $(this).closest(".multiple-subproject-row");
            row.remove();
        }
    );

    // ===============ADD NEW PROJECT========================================
    $(document).on("click",".add_multiple_project",
        function () {
            var $projectContainer = $("#multiple_project_container");
            var projectCount = $projectContainer.find(".multiple-project-row").length;
            var newProject = `
                <div class="multiple-project-row">
                    <div class="row">
                        <div class="col-lg-3 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label>Project Name<span style="color:red">*</span></label>
                                <select class="form-control multiple_project_select" name="multiple_project_ids[]">
                                    ${projectOptions}
                                </select>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-4 col-sm-12">
                            <div class="form-group">
                                <label>Multiple Sub Project <span style="color:red">*</span></label>
                                <div>
                                    <label style="font-weight:normal;">
                                        <input type="radio" name="multiple_subproject[${projectCount}]"class="multiple_subproject_radio"
                                            value="Yes">&nbsp;Yes
                                        &nbsp;&nbsp;
                                        <input type="radio" name="multiple_subproject[${projectCount}]"
                                            class="multiple_subproject_radio" value="No"checked>
                                        &nbsp;No
                                   </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-2 col-sm-12">
                            <button type="button" class="btn btn-danger remove_multiple_project add-project-btn">
                                <i class="fa fa-times"></i> Remove
                            </button>
                        </div>
                    </div>
                    <div class="multiple-subproject-box multiple_subproject_area">
                        <div class="multiple-subproject-header">
                            <i class="fa fa-list"></i>&nbsp;Sub Project Details
                        </div>
                        <div class="multiple-subproject-body">
                            <div class="multiple_subproject_container">
                                <div class="row multiple-subproject-row">
                                    <div class="col-lg-3 col-md-5 col-sm-12">
                                        <div class="form-group">
                                            <label>Sub Project<span style="color:red">*</span>
                                            </label>
                                            <select class="form-control multiple_subproject_select" name="multiple_subproject_ids[${projectCount}][]">
                                                <option value=""> --- Select Sub Project ---</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-lg-3 col-md-5 col-sm-12">
                                        <div class="form-group">
                                            <label> Amount <span style="color:red">*</span></label>
                                            <input type="number" step="0.01" class="form-control" name="multiple_subproject_amounts[${projectCount}][]"
                                                placeholder="Enter Amount">
                                        </div>
                                    </div>

                                    <div class="col-lg-6 col-md-2 col-sm-12">
                                        <button type="button"
                                            class="btn btn-success add_multiple_subproject add-subproject-btn" style="display:none;">
                                            <i class="fa fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            `;

            $projectContainer.append(newProject);
            var $lastProject = $projectContainer.find(".multiple_project_select:last");
                
            initializeProjectSelect($lastProject);
            var $lastSubProject = $projectContainer.find(".multiple-project-row:last").find(".multiple_subproject_select:first");
            initializeSubProjectSelect($lastSubProject);
        }
    );

    // ================ REMOVE PROJECT==========================================
    $(document).on("click", ".remove_multiple_project",
        function () {
            $(this).closest(".multiple-project-row").remove();
        }
    );
});

</script>