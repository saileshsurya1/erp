<?php
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    require_once('../../../../new_header.php');
    include_once('../../../../workflownotif.php');
    include('../../../../approvalmatrixfunction.php');
    include_once "../../../../erp_reports/all_activity/function.php";
?>

<title>Add Material Credit Limit Form : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/letter/panel/common_css/common_css.css" rel="stylesheet">

<?php
    $today = date('Y-m-d');
    $created_by = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER["REMOTE_ADDR"];
    $id = $_GET['id'];
    $is_update = isset($_GET['id']);

    if($is_update) {
        $allqry = mysqli_query($con,"SELECT invt_mtrl_unlock.*, mstr_emp.fullname FROM invt_mtrl_unlock INNER JOIN mstr_emp ON invt_mtrl_unlock.created_by = mstr_emp.id WHERE invt_mtrl_unlock.id = '$id'");
        $ftcallq = mysqli_fetch_object($allqry);
    }
    if(isset($_POST['submit'])) {
        $remark = $_POST['remark'];
        $created_on = date('Y-m-d H:i:s');
        $get_emp_ser_regt_data = mysqli_fetch_assoc(mysqli_query($con,"SELECT org_nm AS org_id, prj_id AS project_id, subprj_id AS subproject_id FROM hr_employee_service_register WHERE emp_name = '$created_by'"));
        $orgn_id = (int) $get_emp_ser_regt_data['org_id'];
        $prj_id = (int) $get_emp_ser_regt_data['project_id'];
        $subprj_id = (int) $get_emp_ser_regt_data['subproject_id'];
        if($is_update && $id) {
            $unq_id = "MTUL".$id; 
            $mtrl_nm = $_POST['mtrl_nm'];
            $mtrl_hsn = $_POST['mtrl_hsn'];
            $mtrl_uom = $_POST['mtrl_uom'];
            $effective_date = $_POST['effective_date'];
            $update_qry = "UPDATE invt_mtrl_unlock SET mtrl_name='$mtrl_nm', hsn_code='$mtrl_hsn', uom='$mtrl_uom', eff_date='$effective_date', prj_name='$prj_id', sub_prj_name='$subprj_id', orgn_name='$orgn_id', status='0', stage='0' WHERE id='$id'";
            $query = mysqli_query($con, $update_qry);
            if($query) {
                $remark_stat = "Updated";
                $status = 0;
                $stage_no = 0;
                $hold_days = 0;
                $hold_end_date = "0000-00-00";

                $sql_upd = "UPDATE `invt_mtrl_unlock_hist` SET `status`='55' WHERE `par_id`='$id'";
                mysqli_query($con, $sql_upd);
                $sqlll = "INSERT INTO `invt_mtrl_unlock_hist` (`par_id`, `created_by`, `created_on`, `remark`, `dtl_msg`, `status`, `stage`, `hold_days`, `hold_end_date`, `ip_address`, `group_id`) VALUES ('$id', '$created_by', '$created_on', '$remark_stat', '$remark', '$status', '$stage_no', '$hold_days', '$hold_end_date', '$ip_address', 1)";
                mysqli_query($con, $sqlll);

                $module = "Master Data";
                $sub_module = "Inventory";
                $sub_sub_module = "Lock";
                $sub_sub_module2 = "Material Unlock/My Request"; 
                $sts_dtls = "Updated";
                $module_dtls = "master/inventory/lock/mtrl_unlock/vw_mtrl_lock.php?id=" . $id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

                $page_url = "master/inventory/lock/mtrl_unlock/my_pending.php";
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

                $histrytable = "invt_mtrl_unlock_hist"; //- history table 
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

                $notmsg = "Inventory Material Unlock Request, Unique ID: ".$unq_id." is Updated by ".$_SESSION['ERP_SESS_FULLNAME'] ." and it is Pending For approval from Your side ";
                saveNotice($con, $main_id, "Material Unlock", '', 'master/inventory/lock/mtrl_unlock/my_pending.php', $request_amount, $notmsg, $employeeid, $created_by, $approval_date);
                
                echo '<script type="text/javascript">
                    alert("Material Unlock Request Updated Successfully");
                    window.location.href = "my_request.php";
                </script>';
            }
        }else{
            $count = count($_POST['mtrl_nm']);
            for($i = 0; $i < $count; $i++){
                if(!empty($_POST['mtrl_nm'][$i])) {
                    $insert_qry = "INSERT INTO invt_mtrl_unlock (mtrl_name, hsn_code, uom, eff_date, prj_name, sub_prj_name, orgn_name, created_by, created_on, status, stage) VALUES ('".$_POST['mtrl_nm'][$i]."','".$_POST['mtrl_hsn'][$i]."','".$_POST['mtrl_uom'][$i]."','".$_POST['effective_date'][$i]."','$prj_id','$subprj_id','$orgn_id','$created_by','$created_on','0','0')";
                    $query = mysqli_query($con, $insert_qry);
                    $last_id = mysqli_insert_id($con);
                    $unq_id = "MTUL".$last_id;
                    if($query){
                        $upd_sql = mysqli_query($con, "UPDATE `invt_mtrl_unlock` SET `unq_id`='$unq_id' WHERE `id`='$last_id'");
                        $remark_stat = "Request Raised";
                        $status = 0;
                        $stage_no = 0;
                        $hold_days = 0;
                        $hold_end_date = "0000-00-00";

                        $sqlll = "INSERT INTO `invt_mtrl_unlock_hist` (`par_id`, `created_by`, `created_on`, `remark`, `dtl_msg`, `status`, `stage`, `hold_days`, `hold_end_date`, `ip_address`, `group_id`) VALUES ('$last_id', '$created_by', '$created_on', '$remark_stat', '$remark', '$status', '$stage_no', '$hold_days', '$hold_end_date', '$ip_address', 1)";
                        mysqli_query($con, $sqlll);

                        $module = "Master Data";
                        $sub_module = "Inventory";
                        $sub_sub_module = "Lock";
                        $sub_sub_module2 = "Material Unlock/My Request"; 
                        $sts_dtls = "Updated";
                        $module_dtls = "master/inventory/lock/mtrl_unlock/vw_mtrl_lock.php?id=" . $last_id;
                        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

                        $page_url = "master/inventory/lock/mtrl_unlock/my_pending.php";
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

                        $histrytable = "invt_mtrl_unlock_hist"; //- history table 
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

                        $notmsg = "Inventory Material Unlock Request, Unique ID: ".$unq_id." is Added by ".$_SESSION['ERP_SESS_FULLNAME'] ." and it is Pending For approval from Your side ";
                        saveNotice($con, $main_id, "Material Unlock", '', 'master/inventory/lock/mtrl_unlock/my_pending.php', $request_amount, $notmsg, $employeeid, $created_by, $approval_date);

                    }
                }
            }
            echo '<script type="text/javascript">
                    alert("Material Unlock Request Added Successfully");
                    window.location.href = "my_request.php";
                </script>';
        }
    }
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    <?php echo $is_update ? 'Update' : 'Add'; ?> Material Unlock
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
                                <div class="col-lg-12">
                                    <table class="table table-bordered table-hover table-responsive" style="border: 3px double darkgrey;" id="nw_tbl2">
                                        <thead>
                                            <tr>
                                                <th>Material Name<span style="color: red; font-size: 20px; vertical-align: sub;"> *</span></th>
                                                <th>HSN Code<span style="color: red; font-size: 20px; vertical-align: sub;"> </span></th>
                                                <th>UOM<span style="color: red; font-size: 20px; vertical-align: sub;"> </span></th>
                                                <th>Effective Date<span style="color: red; font-size: 20px; vertical-align: sub;"> *</span></th>
                                                <?php if(! $is_update): ?>
                                                <th></th>
                                                <?php endif; ?>
                                            </tr>
                                        </thead>
                                        <tbody id="mtrl_tbody">
                                            <?php if($is_update): ?>
                                                <tr>
                                                    <td>
                                                        <select name="mtrl_nm" class="form-control select2 mtrl">
                                                            <option value="">Select Material</option>
                                                            <?php
                                                            $current_mtrl = $ftcallq->mtrl_name;

                                                            $mtrl_qry2 = mysqli_query($con,"SELECT m.id, m.material_name FROM prj_material m INNER JOIN (SELECT mtrl_name, act_status, id as lock_id FROM invt_mtrl_lock WHERE id = (SELECT MAX(id) FROM invt_mtrl_lock i2 WHERE i2.mtrl_name = invt_mtrl_lock.mtrl_name)) latest_lock ON latest_lock.mtrl_name = m.id AND latest_lock.act_status = '1' LEFT JOIN (SELECT mtrl_name, status, id as unlock_id FROM invt_mtrl_unlock WHERE id = (SELECT MAX(id) FROM invt_mtrl_unlock i2 WHERE i2.mtrl_name = invt_mtrl_unlock.mtrl_name)) latest_unlock ON latest_unlock.mtrl_name = m.id WHERE m.status = '1' AND (latest_unlock.mtrl_name IS NULL OR latest_unlock.status = '6' OR latest_lock.lock_id > latest_unlock.unlock_id OR m.id = '$current_mtrl')");

                                                            while($mat = mysqli_fetch_object($mtrl_qry2)){
                                                                $selected = ($ftcallq->mtrl_name == $mat->id) ? 'selected' : '';
                                                                echo "<option value='".$mat->id."' ".$selected.">".$mat->material_name."</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </td>

                                                    <td>
                                                        <input type="text" name="mtrl_hsn" class="form-control mtrl_hsn" readonly>
                                                    </td>

                                                    <td>
                                                        <input type="text" name="mtrl_uom" class="form-control mtrl_uom" readonly>
                                                    </td>

                                                    <?php
                                                        $existing_eff_date = !empty($ftcallq->eff_date) ? date('Y-m-d', strtotime($ftcallq->eff_date)) : '';
                                                        $is_past_date = ($existing_eff_date != '' && $existing_eff_date < $today);
                                                    ?>
                                                    <td>
                                                        <input type="date"
                                                            name="effective_date"
                                                            class="form-control effective_date"
                                                            value="<?php echo $existing_eff_date; ?>"
                                                            <?php echo $is_past_date ? 'readonly' : 'min="'.$today.'"'; ?>
                                                            required>
                                                    </td>
                                                </tr>
                                            <?php else: ?>
                                                <tr>
                                                    <td>
                                                        <select name="mtrl_nm[]" class="form-control select2 mtrl">
                                                            <option value="">Select Material</option>
                                                            <?php
                                                            $mtrl_qry2 = mysqli_query($con,"SELECT m.id, m.material_name FROM prj_material m INNER JOIN (SELECT mtrl_name, act_status, id as lock_id FROM invt_mtrl_lock WHERE id = (SELECT MAX(id) FROM invt_mtrl_lock i2 WHERE i2.mtrl_name = invt_mtrl_lock.mtrl_name)) latest_lock ON latest_lock.mtrl_name = m.id AND latest_lock.act_status = '1' LEFT JOIN (SELECT mtrl_name, status, id as unlock_id FROM invt_mtrl_unlock WHERE id = (SELECT MAX(id) FROM invt_mtrl_unlock i2 WHERE i2.mtrl_name = invt_mtrl_unlock.mtrl_name)) latest_unlock ON latest_unlock.mtrl_name = m.id WHERE m.status = '1' AND (latest_unlock.mtrl_name IS NULL OR latest_unlock.status = '6' OR latest_lock.lock_id > latest_unlock.unlock_id )");
                                                            while($mat = mysqli_fetch_object($mtrl_qry2)){
                                                                echo "<option value='".$mat->id."'>".$mat->material_name."</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </td>

                                                    <td>
                                                        <input type="text" name="mtrl_hsn[]" class="form-control mtrl_hsn" readonly>
                                                    </td>

                                                    <td>
                                                        <input type="text" name="mtrl_uom[]" class="form-control mtrl_uom" readonly>
                                                    </td>

                                                    <td>
                                                        <input type="date" name="effective_date[]" class="form-control effective_date" min="<?php echo $today; ?>" onkeydown="return false;" onpaste="return false;" required>
                                                    </td>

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
                                        <label>Remark</label><span style="color: red; font-size: 20px; vertical-align: sub;"> *</span>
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

<script>
    $(document).ready(function () {

        var todayDate = "<?php echo $today; ?>";

        $('.select2').select2();

        var allMaterials = [];

        $("#mtrl_tbody tr:first .mtrl option").each(function () {
            var val  = $(this).attr("value");
            var text = $(this).text();
            if (val && val !== "") {
                allMaterials.push({ id: val.toString(), name: text });
            }
        });

        updateAllDropdowns();

        <?php if($is_update): ?>
        
        $("#mtrl_tbody tr").each(function () {
            var $row   = $(this);
            var mat_id = $row.find(".mtrl").val();
            if (mat_id) {
                loadHsnUom($row, mat_id);
            }
        });
        <?php endif; ?>

        if (allMaterials.length > getSelectedMaterials().length) {
            $("#add_mtrl_row").prop("disabled", false);
        }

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

        function getSelectedMaterials() {
            var selected = [];
            $("#mtrl_tbody tr").each(function () {
                var val = $(this).find(".mtrl").val();
                if (val) selected.push(val.toString());
            });
            return selected;
        }

        function updateAllDropdowns() {
            var selectedMaterials = getSelectedMaterials();

            $("#mtrl_tbody tr").each(function () {
                var $select    = $(this).find(".mtrl");
                var currentVal = $select.val();

                $select.empty().append('<option value="">Select Material</option>');

                allMaterials.forEach(function (mat) {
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

                if (currentVal) {
                    $select.val(currentVal);
                }

                $select.trigger("change.select2");
            });

            // Enable/disable + button
            if (allMaterials.length > 0 &&
                getSelectedMaterials().length >= allMaterials.length) {
                $("#add_mtrl_row").prop("disabled", true);
            } else if (allMaterials.length > 0) {
                $("#add_mtrl_row").prop("disabled", false);
            }
        }

        function addRow() {

            var newRow = `<tr>
                <td>
                    <select name="mtrl_nm[]" class="form-control select2 mtrl">
                        <option value="">Select Material</option>
                    </select>
                </td>

                <td>
                    <input type="text" name="mtrl_hsn[]" class="form-control mtrl_hsn" readonly>
                </td>

                <td>
                    <input type="text" name="mtrl_uom[]" class="form-control mtrl_uom" readonly>
                </td>

                <td>
                    <input type="date" name="effective_date[]" class="form-control effective_date" min="${todayDate}" onkeydown="return false;" onpaste="return false;" required>
                </td>

                <td style="text-align:center;">
                    <button type="button" class="btn btn-danger btn-xs remove_row2">X</button>
                </td>
            </tr>`;

            $("#mtrl_tbody").append(newRow);
            $("#mtrl_tbody tr:last .mtrl").select2();

            updateAllDropdowns();
        }

        $(document).on("click", "#add_mtrl_row", function () {
            addRow();
        });

        $(document).on("click", ".remove_row2", function () {
            $(this).closest("tr").remove();
            updateAllDropdowns();
        });

        $("form[name='form']").on("submit", function (e) {

            var invalid = false;
            var errors = [];
            var remark = $("#remark").val().trim();

            if (!remark || remark === "") {
                $("#remark").css("border", "2px solid #ec1313");
                errors.push("Please Enter Remark");
                invalid = true;
            } else {
                $("#remark").css("border", "");
            }

            if ($("#mtrl_tbody tr").length === 0) {
                errors.push("Please add at least one material");
                invalid = true;
            }

            $("#mtrl_tbody tr").each(function (i) {

                var $row = $(this);

                var material = $row.find(".mtrl").val();
                var effective_date = $row.find("input[name='effective_date[]']").val();

                if (!material) {
                    $row.find(".mtrl").css("border","2px solid #ec1313");
                    errors.push("Row " + (i + 1) + " : Please select material");
                    invalid = true;
                } else {
                    $row.find(".mtrl").css("border","");
                }

                var $effDate = $row.find("input[name='effective_date[]']");

                if (effective_date == "") {
                    $effDate.css("border","2px solid #ec1313");
                    errors.push("Row " + (i + 1) + " : Please select effective date");
                    invalid = true;
                } else if (!$effDate.prop("readonly") && effective_date < todayDate) {
                    $effDate.css("border","2px solid #ec1313");
                    errors.push("Row " + (i + 1) + " : Effective date cannot be before today");
                    invalid = true;
                } else {
                    $effDate.css("border","");
                }
            });

            if (invalid) {
                alert("Validation Errors\n\n" + errors.join("\n"));
                e.preventDefault();
                return false;
            }

            return true;
        });

    });
</script>