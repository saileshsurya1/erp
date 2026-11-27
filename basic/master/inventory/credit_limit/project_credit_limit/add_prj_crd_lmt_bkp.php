<?php
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    require_once('../../../../new_header.php');
    include_once('../../../../workflownotif.php');
    include('../../../../approvalmatrixfunction.php');
    include_once "../../../../erp_reports/all_activity/function.php";
?>

<title>Add Project Credit Limit Form : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/letter/panel/common_css/common_css.css" rel="stylesheet">

<?php
    $created_by = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER["REMOTE_ADDR"];
    $id = $_GET['id'];
    $is_update = isset($_GET['id']);

    if($is_update) {
        $allqry = mysqli_query($con,"SELECT invt_prj_crdlmt.*, mstr_emp.fullname, prj_project.pname FROM invt_prj_crdlmt INNER JOIN mstr_emp ON invt_prj_crdlmt.created_by = mstr_emp.id INNER JOIN prj_project ON invt_prj_crdlmt.prj_name = prj_project.id WHERE invt_prj_crdlmt.id = '$id'");
        $ftcallq = mysqli_fetch_object($allqry);

        $mtrl_qry = mysqli_query($con,"SELECT * FROM invt_prj_crdlmt_mtrl WHERE par_id = '$id'");
        $existing_materials = [];
        while($mtrl = mysqli_fetch_object($mtrl_qry)) {
            $existing_materials[] = $mtrl;
        }
    }

    if(isset($_POST['submit'])) {
        $prj_id = $_POST['prj_id'];
        $remark = $_POST['remark'];
        $created_on = date('Y-m-d H:i:s');
        $get_emp_ser_regt_data = mysqli_fetch_assoc(mysqli_query($con,"SELECT org_nm AS org_id, prj_id AS project_id, subprj_id AS subproject_id FROM hr_employee_service_register WHERE emp_name = '$created_by'"));
        $orgn_id = (int) $get_emp_ser_regt_data['org_id'];
        $subprj_id = (int) $get_emp_ser_regt_data['subproject_id'];
        if($is_update && $id) { 
            $update_qry = "UPDATE invt_prj_crdlmt SET prj_name='$prj_id', sub_prj_name='$subprj_id', orgn_name='$orgn_id', status='0', stage='0' WHERE id='$id'";
            $query = mysqli_query($con, $update_qry);
            if($query) {
                mysqli_query($con, "DELETE FROM `invt_prj_crdlmt_mtrl` WHERE `par_id` = '$id'");
                $count = count($_POST['mtrl_nm']);
                for($i = 0; $i < $count; $i++){
                    if(!empty($_POST['mtrl_nm'][$i])) {
                        $sql1 = "INSERT INTO `invt_prj_crdlmt_mtrl` (`par_id`, `mtrl_name`, `hsn_code`, `uom`, `min`, `max`, `sap`) VALUES ('$id','".$_POST['mtrl_nm'][$i]."','".$_POST['mtrl_hsn'][$i]."','".$_POST['mtrl_uom'][$i]."','".$_POST['min_qty'][$i]."','".$_POST['max_qty'][$i]."','".$_POST['stk_plan'][$i]."')";
                        mysqli_query($con, $sql1);
                    }
                }
                $remark_stat = "Updated";
                $status = 0;
                $stage_no = 0;
                $hold_days = 0;
                $hold_end_date = "0000-00-00";

                $sql_upd = "UPDATE `invt_prj_crdlmt_hist` SET `status`='55' WHERE `par_id`='$id'";
                mysqli_query($con, $sql_upd);
                $sqlll = "INSERT INTO `invt_prj_crdlmt_hist` (`par_id`, `created_by`, `created_on`, `remark`, `dtl_msg`, `status`, `stage`, `hold_days`, `hold_end_date`, `ip_address`, `group_id`) VALUES ('$id', '$created_by', '$created_on', '$remark_stat', '$remark', '$status', '$stage_no', '$hold_days', '$hold_end_date', '$ip_address', 1)";
                mysqli_query($con, $sqlll);
                

                $module = "Master Data";
                $sub_module = "Inventory";
                $sub_sub_module = "Credit Limit";
                $sub_sub_module2 = "Project Credit Limit/My Request"; 
                $sts_dtls = "Updated";
                $module_dtls = "master/inventory/credit_limit/project_credit_limit/vw_prj_crdlmt.php?id=" . $id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

                $page_url = "master/inventory/credit_limit/project_credit_limit/my_pending.php";
                $menuid = getMenuById($con,$page_url); 
                $approval_date = date("Y-m-d H:i:s");

                $main_id = $id;
                $approve_status = '0';
                $stage_no = '0';
                $created_by = $_SESSION['ERP_SESS_ID'];

                $stat = '';
                $labelcolor = '';
                $style = '';
                $data = '';

                $histrytable = "invt_prj_crdlmt_hist"; //- history table 
                $history_fornid = "par_id";
                //$maintbl_id = $main_id; // - main table id
                $histry_apvlid = "created_by"; //= history table approve_status by id
                $histry_act_status = 'status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "stage"; //- history table stage no
                $request_amount = "";
                $main_id_name = 'id';
                $org = $orgn_id;
                $prj_id = $prj_id;
                $subprj_id = $subprj_id;

                $deptid = getdeptid($con, $created_by);
                $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, 'group_id', $histrytable, $where);

                $employeeid = $approver = getapprover($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stagenocol, $histry_apvlid, $org, 'group_id', $group_id);

                $notmsg = "Inventory Project Credit Limit is Updated by ".$_SESSION['ERP_SESS_FULLNAME'] ." and it is Pending For approval from Your side ";
                saveNotice($con, $main_id, "Project Credit Limti", '', 'master/inventory/credit_limit/project_credit_limit/my_pending.php', $request_amount, $notmsg, $employeeid, $created_by, $approval_date);
                
                echo '<script type="text/javascript">
                    alert("Project Credit Limit Request Updated Successfully");
                    window.location.href = "my_request.php";
                </script>';
            }
        }else{
            $insert_qry = "INSERT INTO invt_prj_crdlmt (prj_name, sub_prj_name, orgn_name, created_by, created_on, status, stage) VALUES ('$prj_id','$subprj_id','$orgn_id','$created_by','$created_on','0','0')";
            // echo $insert_qry;
            // exit;
            $query = mysqli_query($con, $insert_qry);
            $last_id = mysqli_insert_id($con);
            $remark_stat = "Request Raised";
            $status = 0;
            $stage_no = 0;
            $hold_days = 0;
            $hold_end_date = "0000-00-00";
            if($query){
                $count = count($_POST['mtrl_nm']);
                for($i = 0; $i < $count; $i++){
                    if(!empty($_POST['mtrl_nm'][$i])) {
                        $sql1 = "INSERT INTO `invt_prj_crdlmt_mtrl` (`par_id`, `mtrl_name`, `hsn_code`, `uom`, `min`, `max`, `sap`) VALUES ('$last_id','".$_POST['mtrl_nm'][$i]."','".$_POST['mtrl_hsn'][$i]."','".$_POST['mtrl_uom'][$i]."','".$_POST['min_qty'][$i]."','".$_POST['max_qty'][$i]."','".$_POST['stk_plan'][$i]."')";
                        mysqli_query($con, $sql1);
                    }
                }
               
                $sqlll = "INSERT INTO `invt_prj_crdlmt_hist` (`par_id`, `created_by`, `created_on`, `remark`, `dtl_msg`, `status`, `stage`, `hold_days`, `hold_end_date`, `ip_address`, `group_id`) VALUES ('$last_id', '$created_by', '$created_on', '$remark_stat', '$remark', '$status', '$stage_no', '$hold_days', '$hold_end_date', '$ip_address', 1)";
                mysqli_query($con, $sqlll);

                $module = "Master Data";
                $sub_module = "Inventory";
                $sub_sub_module = "Credit Limit";
                $sub_sub_module2 = "Project Credit Limit/My Request"; 
                $sts_dtls = "Updated";
                $module_dtls = "master/inventory/credit_limit/project_credit_limit/vw_prj_crdlmt.php?id=" . $last_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

                $page_url = "master/inventory/credit_limit/project_credit_limit/my_pending.php";
                $menuid = getMenuById($con,$page_url); 
                $approval_date = date("Y-m-d H:i:s");

                $main_id = $last_id;
                $approve_status = '0';
                $stage_no = '0';
                $created_by = $_SESSION['ERP_SESS_ID'];

                $stat = '';
                $labelcolor = '';
                $style = '';
                $data = '';

                $histrytable = "invt_prj_crdlmt_hist"; //- history table 
                $history_fornid = "par_id";
                //$maintbl_id = $main_id; // - main table id
                $histry_apvlid = "created_by"; //= history table approve_status by id
                $histry_act_status = 'status'; //= history table where approve_status status store
                $histry_remrk = "remark"; //history table 
                $stagenocol = "stage"; //- history table stage no
                $request_amount = "";
                $main_id_name = 'id';
                $org = $orgn_id;
                $prj_id = $prj_id;
                $subprj_id = $subprj_id;

                $deptid = getdeptid($con, $created_by);
                $where = "$history_fornid = '$main_id' ORDER BY `id` DESC LIMIT 1";
                $group_id = getDbResult($con, 'group_id', $histrytable, $where);

                $employeeid = $approver = getapprover($con, $menuid, $stage_no, $approve_status, $prj_id, $subprj_id, $deptid, $request_amount, $created_by, $histrytable, $history_fornid, $main_id, $histry_act_status, $stagenocol, $histry_apvlid, $org, 'group_id', $group_id);

                $notmsg = "Inventory Project Credit Limit is Added by ".$_SESSION['ERP_SESS_FULLNAME'] ." and it is Pending For approval from Your side ";
                saveNotice($con, $main_id, "Project Credit Limti", '', 'master/inventory/credit_limit/project_credit_limit/my_pending.php', $request_amount, $notmsg, $employeeid, $created_by, $approval_date);
                
                echo '<script type="text/javascript">
                    alert("Project Credit Limit Request Added Successfully");
                    window.location.href = "my_request.php";
                </script>';
            }

        }
    }
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    <?php echo $is_update ? 'Update' : 'Add'; ?> Project Credit Limit
                    <span class="float-right list_icon mt-1">
                        <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="prj_id">Project</label>
                                            <span style="color: red; font-size: 20px; vertical-align: sub;"> *</span>
                                            <select name="prj_id" id="prj_id" class="form-control select2">
                                                <option value="">Select Project Name</option>
                                                <?php
                                                    $prj_qry = mysqli_query($con,"SELECT * FROM `prj_project` WHERE status ='1'");
                                                    while ($prj = mysqli_fetch_array($prj_qry)) {
                                                        $selected = ($is_update && $ftcallq->prj_name == $prj['id']) ? 'selected' : '';
                                                        echo "<option value='" . $prj['id'] ."' $selected>" . $prj['pname']."</option>";
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-12">
                                    <table class="table table-bordered table-hover table-responsive" style="border: 3px double darkgrey;" id="nw_tbl2">
                                        <thead>
                                            <tr>
                                                <th>Material Name</th>
                                                <th>HSN Code</th>
                                                <th>UOM</th>
                                                <th>Minimum</th>
                                                <th>Maximum</th>
                                                <th>Stock Availability Planing</th>
                                                <th></th>
                                            </tr>
                                        </thead>
                                        <tbody id="mtrl_tbody">
                                            <?php if($is_update && !empty($existing_materials)): ?>
                                                <?php 
                                                $row_count = 0;
                                                foreach($existing_materials as $mtrl): 
                                                    $row_count++;
                                                ?>
                                                    <tr>
                                                        <td>
                                                            <select name="mtrl_nm[]" class="form-control select2 mtrl">
                                                                <option value="">Select Material</option>
                                                                <?php
                                                                    $mtrl_qry2 = mysqli_query($con,"SELECT m.id, m.material_name 
                                                                                                    FROM prj_material m
                                                                                                    WHERE m.status='1'");
                                                                    while ($mat = mysqli_fetch_object($mtrl_qry2)) {
                                                                        $selected = ($mtrl->mtrl_name == $mat->id) ? 'selected' : '';
                                                                        echo "<option value='".$mat->id."' $selected>".$mat->material_name."</option>";
                                                                    }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td><input type="text" name="mtrl_hsn[]" class="form-control mtrl_hsn" readonly></td>
                                                        <td><input type="text" name="mtrl_uom[]" class="form-control mtrl_uom" readonly></td>
                                                        <td><input type="number" name="min_qty[]" class="form-control" min="0" step="any" 
                                                            value="<?php echo $mtrl->min; ?>" placeholder="Min" required></td>
                                                        <td><input type="number" name="max_qty[]" class="form-control" min="0" step="any" 
                                                            value="<?php echo $mtrl->max; ?>" placeholder="Max" required></td>
                                                        <td><input type="number" name="stk_plan[]" class="form-control" min="0" step="any" 
                                                            value="<?php echo $mtrl->sap; ?>" placeholder="SAP" required></td>
                                                        <td style="text-align:center;">
                                                            <?php if($row_count == 1): ?>
                                                                <button type="button" class="btn btn-info btn-xs" id="add_mtrl_row">+</button>
                                                            <?php else: ?>
                                                                <button type="button" class="btn btn-danger btn-xs remove_row2">X</button>
                                                            <?php endif; ?>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td>
                                                        <select name="mtrl_nm[]" class="form-control select2 mtrl">
                                                            <option value="">Select Material</option>
                                                        </select>
                                                    </td>
                                                    <td><input type="text" name="mtrl_hsn[]" class="form-control mtrl_hsn" readonly></td>
                                                    <td><input type="text" name="mtrl_uom[]" class="form-control mtrl_uom" readonly></td>
                                                    <td><input type="number" name="min_qty[]" class="form-control" min="0" step="any" placeholder="Min" required></td>
                                                    <td><input type="number" name="max_qty[]" class="form-control" min="0" step="any" placeholder="Max" required></td>
                                                    <td><input type="number" name="stk_plan[]" class="form-control" min="0" step="any" placeholder="SAP" required></td>
                                                    <td style="text-align:center;">
                                                        <button type="button" class="btn btn-info btn-xs" id="add_mtrl_row" disabled>+</button>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-4">
                                    <div class="form-group">
                                        <label>Remark</label>
                                        <textarea class="form-control" name="remark" id="remark"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12">
                                <input type="submit" name="submit" id="strsbmt" 
                                    value="<?php echo $is_update ? 'UPDATE' : 'SUBMIT'; ?>" 
                                    class="btn btn-success mr-2" style="float:right;">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../../../new_footer.php'); ?>

<!-- <script>
    $(document).ready(function () {
        $('.select2').select2();

        var projectMaterials = [];

        // ── On update: load project materials into array & load HSN/UOM ──
        <?php if($is_update): ?>
            var prj_id = "<?php echo $ftcallq->prj_name; ?>";

            $.ajax({
                url: "get_project_materials.php",
                method: "POST",
                data: { prj_id: prj_id },
                dataType: "html",
                success: function (optionsHtml) {
                    projectMaterials = [];
                    $("<select>" + optionsHtml + "</select>").find("option").each(function () {
                        if ($(this).val()) {
                            projectMaterials.push({
                                id:   $(this).val(),
                                name: $(this).text()
                            });
                        }
                    });

                    updateAllDropdowns();

                    // Load HSN & UOM for each existing row
                    $("#mtrl_tbody tr").each(function () {
                        var $row   = $(this);
                        var mat_id = $row.find(".mtrl").val();
                        if (mat_id) {
                            loadHsnUom($row, mat_id);
                        }
                    });
                }
            });
        <?php endif; ?>

        // ── Project changes (insert mode) ────────────────────────────────
        $("#prj_id").on("change", function () {
            var prj_id = $(this).val();

            // Reset
            projectMaterials = [];
            $("#mtrl_tbody tr").each(function () {
                $(this).find(".mtrl").empty().append('<option value="">Select Material</option>');
                $(this).find(".mtrl_hsn").val("");
                $(this).find(".mtrl_uom").val("");
            });
            $("#add_mtrl_row").prop("disabled", true);

            if (!prj_id) return;

            $.ajax({
                url: "get_project_materials.php",
                method: "POST",
                data: { prj_id: prj_id },
                dataType: "html",
                success: function (optionsHtml) {
                    projectMaterials = [];
                    $("<select>" + optionsHtml + "</select>").find("option").each(function () {
                        if ($(this).val()) {
                            projectMaterials.push({
                                id:   $(this).val(),
                                name: $(this).text()
                            });
                        }
                    });

                    if (projectMaterials.length > 0) {
                        $("#add_mtrl_row").prop("disabled", false);
                        updateAllDropdowns();
                    }
                }
            });
        });

        // ── Load HSN & UOM via AJAX ───────────────────────────────────────
        function loadHsnUom($row, mat_id) {
            $.ajax({
                url: "getuomnew.php",
                type: "POST",
                data: { m_id: mat_id },
                success: function (response) {
                    $row.find(".mtrl_uom").val(response.trim());
                }
            });

            $.ajax({
                url: "gethsnnew.php",
                type: "POST",
                data: { m_id: mat_id },
                success: function (response) {
                    $row.find(".mtrl_hsn").val(response.trim());
                }
            });
        }

        // ── Material dropdown change ──────────────────────────────────────
        $("#nw_tbl2").on("change", ".mtrl", function () {
            var $select = $(this);
            var mat_id  = $select.val();
            var $row    = $select.closest("tr");

            $row.find(".mtrl_hsn").val("");
            $row.find(".mtrl_uom").val("");

            if (mat_id) {
                loadHsnUom($row, mat_id);
            }

            updateAllDropdowns();
        });

        // ── Get already selected material IDs ────────────────────────────
        function getSelectedMaterials() {
            var selected = [];
            $("#mtrl_tbody tr").each(function () {
                var val = $(this).find(".mtrl").val();
                if (val) selected.push(val);
            });
            return selected;
        }

        // ── Rebuild all dropdowns (exclude already selected) ─────────────
        function updateAllDropdowns() {
            var selectedMaterials = getSelectedMaterials();

            $("#mtrl_tbody tr").each(function () {
                var $select    = $(this).find(".mtrl");
                var currentVal = $select.val();

                $select.empty().append('<option value="">Select Material</option>');

                projectMaterials.forEach(function (mat) {
                    var alreadyUsed = selectedMaterials.includes(mat.id) && mat.id !== currentVal;
                    if (!alreadyUsed) {
                        var $opt = $("<option>", {
                            value: mat.id,
                            text:  mat.name
                        });
                        if (mat.id === currentVal) $opt.prop("selected", true);
                        $select.append($opt);
                    }
                });

                $select.trigger("change.select2");
            });

            // Disable + if all materials used
            if (getSelectedMaterials().length >= projectMaterials.length) {
                $("#add_mtrl_row").prop("disabled", true);
            } else {
                $("#add_mtrl_row").prop("disabled", false);
            }
        }

        // ── Add row ───────────────────────────────────────────────────────
        function addRow() {
            var newRow = `<tr>
                <td>
                    <select name="mtrl_nm[]" class="form-control select2 mtrl">
                        <option value="">Select Material</option>
                    </select>
                </td>
                <td><input type="text" name="mtrl_hsn[]" class="form-control mtrl_hsn" readonly></td>
                <td><input type="text" name="mtrl_uom[]" class="form-control mtrl_uom" readonly></td>
                <td><input type="number" name="min_qty[]" class="form-control" min="0" step="any" placeholder="Min" required></td>
                <td><input type="number" name="max_qty[]" class="form-control" min="0" step="any" placeholder="Max" required></td>
                <td><input type="number" name="stk_plan[]" class="form-control" min="0" step="any" placeholder="SAP" required></td>
                <td style="text-align:center;">
                    <button type="button" class="btn btn-danger btn-xs remove_row2">X</button>
                </td>
            </tr>`;

            $("#mtrl_tbody").append(newRow);
            $("#mtrl_tbody tr:last .mtrl").select2();
            updateAllDropdowns();
        }

        // ── + button ──────────────────────────────────────────────────────
        $(document).on("click", "#add_mtrl_row", function () {
            addRow();
        });

        // ── Remove row ────────────────────────────────────────────────────
        $(document).on("click", ".remove_row2", function () {
            $(this).closest("tr").remove();
            updateAllDropdowns();
        });

        // ── Form validation ───────────────────────────────────────────────
        $("form[name='form']").on("submit", function (e) {
            var invalid = false;
            var errors  = [];

            if (!$("#prj_id").val()) {
                $("#prj_id").css("border", "2px solid #ec1313").focus();
                errors.push("Please select a Project");
                invalid = true;
            } else {
                $("#prj_id").css("border", "");
            }

            if ($("#mtrl_tbody tr").length === 0) {
                errors.push("Please add at least one material row");
                invalid = true;
            }

            $("#mtrl_tbody tr").each(function (i) {
                var $row     = $(this);
                var material = $row.find(".mtrl").val();
                var min_qty  = $row.find("input[name='min_qty[]']").val();
                var max_qty  = $row.find("input[name='max_qty[]']").val();
                var stk_plan = $row.find("input[name='stk_plan[]']").val();

                if (!material) {
                    $row.find(".mtrl").css("border", "2px solid #ec1313");
                    errors.push("Row " + (i+1) + ": Please select a material");
                    invalid = true;
                } else {
                    $row.find(".mtrl").css("border", "");
                }

                if (min_qty === "" || parseFloat(min_qty) < 0) {
                    $row.find("input[name='min_qty[]']").css("border", "2px solid #ec1313");
                    errors.push("Row " + (i+1) + ": Enter valid Minimum qty");
                    invalid = true;
                } else {
                    $row.find("input[name='min_qty[]']").css("border", "");
                }

                if (max_qty === "" || parseFloat(max_qty) < 0) {
                    $row.find("input[name='max_qty[]']").css("border", "2px solid #ec1313");
                    errors.push("Row " + (i+1) + ": Enter valid Maximum qty");
                    invalid = true;
                } else {
                    $row.find("input[name='max_qty[]']").css("border", "");
                }

                if (stk_plan === "" || parseFloat(stk_plan) < 0) {
                    $row.find("input[name='stk_plan[]']").css("border", "2px solid #ec1313");
                    errors.push("Row " + (i+1) + ": Enter valid Stock Availability Planning qty");
                    invalid = true;
                } else {
                    $row.find("input[name='stk_plan[]']").css("border", "");
                }
            });

            if (invalid) {
                alert("Validation Errors:\n\n" + errors.join("\n"));
                e.preventDefault();
                return false;
            }

            return true;
        });

    });
</script> -->

<script>
    $(document).ready(function () {

        $('.select2').select2();

        var projectMaterials = [];
        <?php if($is_update): ?>
            setTimeout(function () {

                var prj_id = "<?php echo $ftcallq->prj_name; ?>";
                $.ajax({
                    url: "get_project_materials.php",
                    method: "POST",
                    data: { prj_id: prj_id },
                    dataType: "html",
                    success: function (optionsHtml) {

                        projectMaterials = [];

                        var temp = $("<div>").html(optionsHtml);

                        temp.find("option").each(function () {
                            var val  = $(this).attr("value");
                            var text = $(this).text();
                            if (val && val !== "") {
                                projectMaterials.push({
                                    id:   val.toString(),
                                    name: text
                                });
                            }
                        });
                        updateAllDropdowns();
                        $("#mtrl_tbody tr").each(function () {
                            var $row   = $(this);
                            var mat_id = $row.find(".mtrl").val();
                            if (mat_id) {
                                loadHsnUom($row, mat_id);
                            }
                        });
                        if (projectMaterials.length > getSelectedMaterials().length) {
                            $("#add_mtrl_row").prop("disabled", false);
                        }
                    }
                });

            }, 300);
        <?php endif; ?>


        // ── Project changes ───────────────────────────────────────────────
        $("#prj_id").on("change", function () {

            var prj_id = $(this).val();

            projectMaterials = [];

            $("#mtrl_tbody tr").each(function () {
                $(this).find(".mtrl")
                    .empty()
                    .append('<option value="">Select Material</option>')
                    .trigger("change.select2");

                $(this).find(".mtrl_hsn").val("");
                $(this).find(".mtrl_uom").val("");
            });

            $("#add_mtrl_row").prop("disabled", true);

            if (!prj_id) return;

            $.ajax({
                url: "get_project_materials.php",
                method: "POST",
                data: { prj_id: prj_id },
                dataType: "html",
                success: function (optionsHtml) {

                    if (!optionsHtml || optionsHtml.trim() === "") {
                        $("#mtrl_tbody .mtrl")
                            .html('<option value="">No Materials Found</option>')
                            .trigger("change.select2");
                        return;
                    }

                    var temp = $("<div>").html(optionsHtml);

                    temp.find("option").each(function () {
                        var val  = $(this).attr("value");
                        var text = $(this).text();
                        if (val && val !== "") {
                            projectMaterials.push({
                                id:   val.toString(),
                                name: text
                            });
                        }
                    });

                    if (projectMaterials.length > 0) {
                        $("#add_mtrl_row").prop("disabled", false);
                        updateAllDropdowns();
                    } else {
                        $("#mtrl_tbody .mtrl")
                            .html('<option value="">No Materials Found</option>')
                            .trigger("change.select2");
                    }
                },
                error: function (xhr, status, error) {
                    console.log("AJAX Error:", error);
                }
            });
        });


        // ── Load HSN & UOM via AJAX ───────────────────────────────────────
        function loadHsnUom($row, mat_id) {
            $.ajax({
                url: "getuomnew.php",
                type: "POST",
                data: { m_id: mat_id },
                success: function (response) {
                    $row.find(".mtrl_uom").val(response.trim());
                }
            });

            $.ajax({
                url: "gethsnnew.php",
                type: "POST",
                data: { m_id: mat_id },
                success: function (response) {
                    $row.find(".mtrl_hsn").val(response.trim());
                }
            });
        }


        // ── Material dropdown change ──────────────────────────────────────
        $("#nw_tbl2").on("change", ".mtrl", function () {

            var $select = $(this);
            var mat_id  = $select.val();
            var $row    = $select.closest("tr");

            $row.find(".mtrl_hsn").val("");
            $row.find(".mtrl_uom").val("");

            if (mat_id) {
                loadHsnUom($row, mat_id);
            }

            updateAllDropdowns();
        });


        // ── Get already selected material IDs ────────────────────────────
        function getSelectedMaterials() {
            var selected = [];
            $("#mtrl_tbody tr").each(function () {
                var val = $(this).find(".mtrl").val();
                if (val) selected.push(val.toString());
            });
            return selected;
        }


        // ── Rebuild all dropdowns (exclude already selected) ─────────────
        function updateAllDropdowns() {

            var selectedMaterials = getSelectedMaterials();

            $("#mtrl_tbody tr").each(function () {

                var $select    = $(this).find(".mtrl");
                var currentVal = $select.val(); // save current before wiping

                $select.empty().append('<option value="">Select Material</option>');

                projectMaterials.forEach(function (mat) {
                    // only exclude if used in ANOTHER row, not this one
                    var alreadyUsed =
                        selectedMaterials.includes(mat.id) &&
                        mat.id !== currentVal;

                    if (!alreadyUsed) {
                        var $opt = $("<option>", {
                            value: mat.id,
                            text:  mat.name
                        });
                        if (mat.id === currentVal) {
                            $opt.prop("selected", true);
                        }
                        $select.append($opt);
                    }
                });

                // ✅ Restore the selected value explicitly after rebuild
                if (currentVal) {
                    $select.val(currentVal);
                }

                $select.trigger("change.select2");
            });

            // Enable/disable + button
            if (projectMaterials.length > 0 &&
                getSelectedMaterials().length >= projectMaterials.length) {
                $("#add_mtrl_row").prop("disabled", true);
            } else if (projectMaterials.length > 0) {
                $("#add_mtrl_row").prop("disabled", false);
            }
        }


        // ── Add row ───────────────────────────────────────────────────────
        function addRow() {

            var newRow = `<tr>
                <td>
                    <select name="mtrl_nm[]" class="form-control select2 mtrl">
                        <option value="">Select Material</option>
                    </select>
                </td>
                <td><input type="text" name="mtrl_hsn[]" class="form-control mtrl_hsn" readonly></td>
                <td><input type="text" name="mtrl_uom[]" class="form-control mtrl_uom" readonly></td>
                <td><input type="number" name="min_qty[]" class="form-control" min="0" step="any" placeholder="Min" required></td>
                <td><input type="number" name="max_qty[]" class="form-control" min="0" step="any" placeholder="Max" required></td>
                <td><input type="number" name="stk_plan[]" class="form-control" min="0" step="any" placeholder="SAP" required></td>
                <td style="text-align:center;">
                    <button type="button" class="btn btn-danger btn-xs remove_row2">X</button>
                </td>
            </tr>`;

            $("#mtrl_tbody").append(newRow);
            $("#mtrl_tbody tr:last .mtrl").select2();
            updateAllDropdowns();
        }


        // ── + button ──────────────────────────────────────────────────────
        $(document).on("click", "#add_mtrl_row", function () {
            addRow();
        });


        // ── Remove row ────────────────────────────────────────────────────
        $(document).on("click", ".remove_row2", function () {
            $(this).closest("tr").remove();
            updateAllDropdowns();
        });


        // ── Form validation ───────────────────────────────────────────────
        $("form[name='form']").on("submit", function (e) {

            var invalid = false;
            var errors  = [];

            if (!$("#prj_id").val()) {
                $("#prj_id").css("border", "2px solid #ec1313").focus();
                errors.push("Please select a Project");
                invalid = true;
            } else {
                $("#prj_id").css("border", "");
            }

            if ($("#mtrl_tbody tr").length === 0) {
                errors.push("Please add at least one material row");
                invalid = true;
            }

            $("#mtrl_tbody tr").each(function (i) {

                var $row = $(this);

                // ✅ Read value directly — bypasses any select2 rendering issue
                var $select  = $row.find(".mtrl");
                var material = $select.val();
                if (!material) material = $select.find("option:selected").attr("value");

                var min_qty  = $row.find("input[name='min_qty[]']").val();
                var max_qty  = $row.find("input[name='max_qty[]']").val();
                var stk_plan = $row.find("input[name='stk_plan[]']").val();

                if (!material || material === "") {
                    $row.find(".mtrl").css("border", "2px solid #ec1313");
                    errors.push("Row " + (i+1) + ": Please select a material");
                    invalid = true;
                } else {
                    $row.find(".mtrl").css("border", "");
                }

                if (min_qty === "" || isNaN(min_qty) || parseFloat(min_qty) < 0) {
                    $row.find("input[name='min_qty[]']").css("border", "2px solid #ec1313");
                    errors.push("Row " + (i+1) + ": Enter valid Minimum qty");
                    invalid = true;
                } else {
                    $row.find("input[name='min_qty[]']").css("border", "");
                }

                if (max_qty === "" || isNaN(max_qty) || parseFloat(max_qty) < 0) {
                    $row.find("input[name='max_qty[]']").css("border", "2px solid #ec1313");
                    errors.push("Row " + (i+1) + ": Enter valid Maximum qty");
                    invalid = true;
                } else {
                    $row.find("input[name='max_qty[]']").css("border", "");
                }

                if (stk_plan === "" || isNaN(stk_plan) || parseFloat(stk_plan) < 0) {
                    $row.find("input[name='stk_plan[]']").css("border", "2px solid #ec1313");
                    errors.push("Row " + (i+1) + ": Enter valid Stock Availability Planning qty");
                    invalid = true;
                } else {
                    $row.find("input[name='stk_plan[]']").css("border", "");
                }

                if (min_qty !== "" && max_qty !== "" &&
                    !isNaN(min_qty) && !isNaN(max_qty) &&
                    parseFloat(max_qty) < parseFloat(min_qty)) {
                    $row.find("input[name='max_qty[]']").css("border", "2px solid #ec1313");
                    errors.push("Row " + (i+1) + ": Maximum qty must be >= Minimum qty");
                    invalid = true;
                }
            });

            if (invalid) {
                alert("Validation Errors:\n\n" + errors.join("\n"));
                e.preventDefault();
                return false;
            }

            return true;
        });

    });
</script>