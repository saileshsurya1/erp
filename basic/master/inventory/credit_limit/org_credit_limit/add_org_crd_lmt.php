<?php
    require_once('../../../../auth.php');
    require_once('../../../../config.php');
    require_once('../../../../new_header.php');
    include_once('../../../../workflownotif.php');
    include('../../../../approvalmatrixfunction.php');
    include_once "../../../../erp_reports/all_activity/function.php";
?>

<title>Add Organization Credit Limit Form : Suryam Group</title>
<link href="<?php echo SITE_URL; ?>/basic/letter/panel/common_css/common_css.css" rel="stylesheet">

<?php
    $created_by = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER["REMOTE_ADDR"];
    $id = $_GET['id'];
    $is_update = isset($_GET['id']);

    if($is_update) {
        $allqry = mysqli_query($con,"SELECT invt_org_crdlmt.*, mstr_emp.fullname, prj_organisation.organisation FROM invt_org_crdlmt INNER JOIN mstr_emp ON invt_org_crdlmt.created_by = mstr_emp.id INNER JOIN prj_organisation ON invt_org_crdlmt.orgn_name = prj_organisation.id WHERE invt_org_crdlmt.id = '$id'");
        $ftcallq = mysqli_fetch_object($allqry);

        $mtrl_qry = mysqli_query($con,"SELECT * FROM invt_org_crdlmt_mtrl WHERE par_id = '$id'");
        $existing_materials = [];
        while($mtrl = mysqli_fetch_object($mtrl_qry)) {
            $existing_materials[] = $mtrl;
        }
    }

    if(isset($_POST['submit'])) {
        $orgn_id = $_POST['orgn_id'];
        $remark = $_POST['remark'];
        $created_on = date('Y-m-d H:i:s');

        // ---------------------------------------------------------------
        // Duplicate pending-request validation (server-side gate).
        // A material under the same organization cannot be re-raised while
        // an existing request for it is still in-process. It becomes
        // eligible again only when invt_org_crdlmt.status = 1 (Approved)
        // or = 6 (Rejected).
        // ---------------------------------------------------------------
        $dup_errors = [];
        $exclude_id = $is_update ? (int) $id : 0;
        $mtrl_count = isset($_POST['mtrl_nm']) ? count($_POST['mtrl_nm']) : 0;

        for($i = 0; $i < $mtrl_count; $i++) {
            if(!empty($_POST['mtrl_nm'][$i])) {
                $chk_mtrl_id = mysqli_real_escape_string($con, $_POST['mtrl_nm'][$i]);
                $chk_orgn_id = mysqli_real_escape_string($con, $orgn_id);

                $dup_qry = mysqli_query($con, "SELECT c.id
                                                FROM invt_org_crdlmt c
                                                INNER JOIN invt_org_crdlmt_mtrl m ON m.par_id = c.id
                                                WHERE c.orgn_name = '$chk_orgn_id'
                                                AND m.mtrl_name = '$chk_mtrl_id'
                                                AND c.status NOT IN (1,6)
                                                AND c.id != '$exclude_id'
                                                LIMIT 1");

                if($dup_qry && mysqli_num_rows($dup_qry) > 0) {
                    $dup_row = mysqli_fetch_assoc($dup_qry);
                    $dup_errors[] = "Material row ".($i+1)." already has a pending request (ORGCL".$dup_row['id'].") for this organization.";
                }
            }
        }

        // ---------------------------------------------------------------
        // Server-side Min/Max sanity check (mirrors the live client check).
        // ---------------------------------------------------------------
        for($i = 0; $i < $mtrl_count; $i++) {
            if(!empty($_POST['mtrl_nm'][$i])) {
                $min_val = isset($_POST['min_qty'][$i]) && $_POST['min_qty'][$i] !== '' ? (float) $_POST['min_qty'][$i] : null;
                $max_val = isset($_POST['max_qty'][$i]) && $_POST['max_qty'][$i] !== '' ? (float) $_POST['max_qty'][$i] : null;

                if($min_val !== null && $max_val !== null && $max_val < $min_val) {
                    $dup_errors[] = "Material row ".($i+1).": Maximum qty cannot be less than Minimum qty.";
                }
            }
        }

        if(!empty($dup_errors)) {
            $err_msg = implode("\\n", $dup_errors);
            echo '<script type="text/javascript">
                alert("Cannot Submit:\n\n' . $err_msg . '");
            </script>';
        } else {

        $get_emp_ser_regt_data = mysqli_fetch_assoc(mysqli_query($con,"SELECT prj_id AS project_id, subprj_id AS subproject_id FROM hr_employee_service_register WHERE emp_name = '$created_by'"));
        $prj_id = (int) $get_emp_ser_regt_data['project_id'];
        $subprj_id = (int) $get_emp_ser_regt_data['subproject_id'];
        if($is_update && $id) { 
            $update_qry = "UPDATE invt_org_crdlmt SET prj_name='$prj_id', sub_prj_name='$subprj_id', orgn_name='$orgn_id', status='0', stage='0' WHERE id='$id'";
            $query = mysqli_query($con, $update_qry);
            $req_no = "ORGCL".$id;
            if($query) {
                mysqli_query($con, "DELETE FROM `invt_org_crdlmt_mtrl` WHERE `par_id` = '$id'");
                $count = count($_POST['mtrl_nm']);
                for($i = 0; $i < $count; $i++){
                    if(!empty($_POST['mtrl_nm'][$i])) {
                        $sql1 = "INSERT INTO `invt_org_crdlmt_mtrl` (`par_id`, `mtrl_name`, `hsn_code`, `uom`, `min`, `max`, `sap`) VALUES ('$id','".$_POST['mtrl_nm'][$i]."','".$_POST['mtrl_hsn'][$i]."','".$_POST['mtrl_uom'][$i]."','".$_POST['min_qty'][$i]."','".$_POST['max_qty'][$i]."','".$_POST['stk_plan'][$i]."')";
                        mysqli_query($con, $sql1);
                    }
                }
                $remark_stat = "Updated";
                $status = 0;
                $stage_no = 0;
                $hold_days = 0;
                $hold_end_date = "0000-00-00";
                
                $sql_upd = "UPDATE `invt_org_crdlmt_hist` SET `status`='55' WHERE `par_id`='$id'";
                mysqli_query($con, $sql_upd);
                $sqlll = "INSERT INTO `invt_org_crdlmt_hist` (`par_id`, `created_by`, `created_on`, `remark`, `dtl_msg`, `status`, `stage`, `hold_days`, `hold_end_date`, `ip_address`, `group_id`) VALUES ('$id', '$created_by', '$created_on', '$remark_stat', '$remark', '$status', '$stage_no', '$hold_days', '$hold_end_date', '$ip_address', 1)";
                mysqli_query($con, $sqlll);

                $module = "Master Data";
                $sub_module = "Inventory";
                $sub_sub_module = "Credit Limit";
                $sub_sub_module2 = "Organization Credit Limit/My Request"; 
                $sts_dtls = "Updated";
                $module_dtls = "master/inventory/credit_limit/org_credit_limit/vw_org_crdlmt.php?id=" . $id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

                $page_url = "master/inventory/credit_limit/org_credit_limit/my_pending.php";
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

                $histrytable = "invt_org_crdlmt_hist"; //- history table 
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

                $notmsg = "Inventory Organization Credit Limit, Request Number: ".$req_no." is Updated by ".$_SESSION['ERP_SESS_FULLNAME'] ." and it is Pending For approval from Your side ";
                saveNotice($con, $main_id, "Organization Credit Limti", '', 'master/inventory/credit_limit/org_credit_limit/my_pending.php', $request_amount, $notmsg, $employeeid, $created_by, $approval_date);
                
                echo '<script type="text/javascript">
                    alert("Organization Credit Limit Request Updated Successfully");
                    window.location.href = "my_request.php";
                </script>';
            }
        }else{
            $insert_qry = "INSERT INTO invt_org_crdlmt (prj_name, sub_prj_name, orgn_name, created_by, created_on, status, stage) VALUES ('$prj_id','$subprj_id','$orgn_id','$created_by','$created_on','0','0')";
            $query = mysqli_query($con, $insert_qry);
            $last_id = mysqli_insert_id($con);
            $req_no = "ORGCL".$last_id;
            $remark_stat = "Request Raised";
            $status = 0;
            $stage_no = 0;
            $hold_days = 0;
            $hold_end_date = "0000-00-00";
            if($query){
                $req_qry = mysqli_query($con,"UPDATE `invt_org_crdlmt` SET `req_no`='$req_no' WHERE `id`='$last_id'");
                $count = count($_POST['mtrl_nm']);
                for($i = 0; $i < $count; $i++){
                    if(!empty($_POST['mtrl_nm'][$i])) {
                        $sql1 = "INSERT INTO `invt_org_crdlmt_mtrl` (`par_id`, `mtrl_name`, `hsn_code`, `uom`, `min`, `max`, `sap`) VALUES ('$last_id','".$_POST['mtrl_nm'][$i]."','".$_POST['mtrl_hsn'][$i]."','".$_POST['mtrl_uom'][$i]."','".$_POST['min_qty'][$i]."','".$_POST['max_qty'][$i]."','".$_POST['stk_plan'][$i]."')";
                        mysqli_query($con, $sql1);
                    }
                }

                $sqlll = "INSERT INTO `invt_org_crdlmt_hist` (`par_id`, `created_by`, `created_on`, `remark`, `dtl_msg`, `status`, `stage`, `hold_days`, `hold_end_date`, `ip_address`, `group_id`) VALUES ('$last_id', '$created_by', '$created_on', '$remark_stat', '$remark', '$status', '$stage_no', '$hold_days', '$hold_end_date', '$ip_address', 1)";
                mysqli_query($con, $sqlll);

                $module = "Master Data";
                $sub_module = "Inventory";
                $sub_sub_module = "Credit Limit";
                $sub_sub_module2 = "Organization Credit Limit/My Request"; 
                $sts_dtls = "Updated";
                $module_dtls = "master/inventory/credit_limit/org_credit_limit/vw_org_crdlmt.php?id=" . $last_id;
                storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);

                $page_url = "master/inventory/credit_limit/org_credit_limit/my_pending.php";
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

                $histrytable = "invt_org_crdlmt_hist"; //- history table 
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

                $notmsg = "Inventory Organization Credit Limit is Added by ".$_SESSION['ERP_SESS_FULLNAME'] ." and it is Pending For approval from Your side ";
                saveNotice($con, $main_id, "Organization Credit Limti", '', 'master/inventory/credit_limit/org_credit_limit/my_pending.php', $request_amount, $notmsg, $employeeid, $created_by, $approval_date);
                
                echo '<script type="text/javascript">
                    alert("Organization Credit Limit Request Added Successfully");
                    window.location.href = "my_request.php";
                </script>';
            }
        }

        } // closes duplicate-check else branch
    }
?>

<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center">
                    <?php echo $is_update ? 'Update' : 'Add'; ?> Organization Credit Limit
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
                            <input type="hidden" id="current_req_id" value="<?php echo $is_update ? (int) $id : 0; ?>">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="form-row">
                                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                        <div class="form-group">
                                            <label for="orgn_id">Organization</label>
                                            <span style="color: red; font-size: 20px; vertical-align: sub;"> *</span>
                                            <select name="orgn_id" id="orgn_id" class="form-control select2">
                                                <option value="">Select Organization Name</option>
                                                <?php
                                                    $org_qry = mysqli_query($con,"SELECT * FROM `prj_organisation` WHERE status ='1'");
                                                    while ($org = mysqli_fetch_array($org_qry)) {
                                                        $selected = ($is_update && $ftcallq->orgn_name == $org['id']) ? 'selected' : '';
                                                        echo "<option value='" . $org['id'] ."' $selected>" . $org['organisation']."</option>";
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
                                                <th>Material Name<span style="color: red; font-size: 20px; vertical-align: sub;"> *</span></th>
                                                <th>HSN Code<span style="color: red; font-size: 20px; vertical-align: sub;"> </span></th>
                                                <th>UOM<span style="color: red; font-size: 20px; vertical-align: sub;"> </span></th>
                                                <th>Minimum<span style="color: red; font-size: 20px; vertical-align: sub;"> *</span></th>
                                                <th>Maximum<span style="color: red; font-size: 20px; vertical-align: sub;"> *</span></th>
                                                <th>Stock Availability Planing<span style="color: red; font-size: 20px; vertical-align: sub;"> *</span></th>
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
                                                                    $mtrl_qry2 = mysqli_query($con,"SELECT x.id, x.material_name 
                                                                                                    FROM prj_material x
                                                                                                    LEFT JOIN `invt_mtrl_lock` l ON l.`mtrl_name` = x.`id` AND l.`id` = (SELECT MAX(l2.`id`) FROM `invt_mtrl_lock` l2 WHERE l2.`mtrl_name` = x.`id`)
                                                                                                    LEFT JOIN `invt_mtrl_unlock` u ON u.`mtrl_name` = x.`id` AND u.`id` = (SELECT MAX(u2.`id`) FROM `invt_mtrl_unlock` u2 WHERE u2.`mtrl_name` = x.`id`)
                                                                                                    WHERE x.status='1' AND (l.`id` IS NULL OR (l.`act_status` = 1 AND l.`eff_date` > CURDATE()) OR (l.`act_status` = 0 AND (u.`id` IS NULL OR u.`eff_date` <= CURDATE())))");
                                                                    while ($mat = mysqli_fetch_object($mtrl_qry2)) {
                                                                        $selected = ($mtrl->mtrl_name == $mat->id) ? 'selected' : '';
                                                                        echo "<option value='".$mat->id."' $selected>".$mat->material_name."</option>";
                                                                    }
                                                                ?>
                                                            </select>
                                                        </td>
                                                        <td><input type="text" name="mtrl_hsn[]" class="form-control mtrl_hsn" readonly></td>
                                                        <td><input type="text" name="mtrl_uom[]" class="form-control mtrl_uom" readonly></td>
                                                        <td><input type="number" name="min_qty[]" class="form-control min_qty" min="0" step="any" 
                                                            value="<?php echo $mtrl->min; ?>" placeholder="Min" required></td>
                                                        <td><input type="number" name="max_qty[]" class="form-control max_qty" min="0" step="any" 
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
                                                            <?php
                                                                $mtrl_qry2 = mysqli_query($con,"SELECT x.id, x.material_name 
                                                                                                FROM prj_material x
                                                                                                LEFT JOIN `invt_mtrl_lock` l ON l.`mtrl_name` = x.`id` AND l.`id` = (SELECT MAX(l2.`id`) FROM `invt_mtrl_lock` l2 WHERE l2.`mtrl_name` = x.`id`)
                                                                                                LEFT JOIN `invt_mtrl_unlock` u ON u.`mtrl_name` = x.`id` AND u.`id` = (SELECT MAX(u2.`id`) FROM `invt_mtrl_unlock` u2 WHERE u2.`mtrl_name` = x.`id`)
                                                                                                WHERE x.status='1' AND (l.`id` IS NULL OR (l.`act_status` = 1 AND l.`eff_date` > CURDATE()) OR (l.`act_status` = 0 AND (u.`id` IS NULL OR u.`eff_date` <= CURDATE())))");
                                                                while ($mat = mysqli_fetch_object($mtrl_qry2)) {                                                                 
                                                                    echo "<option value='".$mat->id."'>".$mat->material_name."</option>";
                                                                }
                                                            ?>
                                                        </select>
                                                    </td>
                                                    <td><input type="text" name="mtrl_hsn[]" class="form-control mtrl_hsn" readonly></td>
                                                    <td><input type="text" name="mtrl_uom[]" class="form-control mtrl_uom" readonly></td>
                                                    <td><input type="number" name="min_qty[]" class="form-control min_qty" min="0" step="any" placeholder="Min" required></td>
                                                    <td><input type="number" name="max_qty[]" class="form-control max_qty" min="0" step="any" placeholder="Max" required></td>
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
                                        <span style="color: red; font-size: 20px; vertical-align: sub;"> *</span>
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

        $('.select2').select2();

        var allMaterials = [];
        var currentReqId = $("#current_req_id").val() || 0;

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
                checkDuplicateMaterial($row, mat_id);
            }
            validateMinMax($row);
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

        function checkDuplicateMaterial($row, mat_id) {
            var orgn_id = $("#orgn_id").val();

            $row.find(".mtrl_dup_msg").remove();
            $row.attr("data-duplicate", "0");
            $row.find(".mtrl").css("border", "");

            if (!orgn_id || !mat_id) return;

            $.ajax({
                url: "check_mtrl_dup_org.php",
                type: "POST",
                dataType: "json",
                data: { orgn_id: orgn_id, mtrl_id: mat_id, exclude_id: currentReqId },
                success: function (resp) {
                    if (resp && resp.duplicate) {
                        $row.find(".mtrl").css("border", "2px solid #ec1313");
                        $row.find(".mtrl").closest("td").append(
                            '<div class="mtrl_dup_msg text-danger" style="font-size:11px;">Pending request already exists (' + resp.req_id + ')</div>'
                        );
                        $row.attr("data-duplicate", "1");
                    }
                }
            });
        }

        // ---------------------------------------------------------------
        // Live Min/Max validation - fires regardless of fill order.
        // ---------------------------------------------------------------
        function validateMinMax($row) {
            var $min = $row.find(".min_qty");
            var $max = $row.find(".max_qty");

            var minVal = $min.val();
            var maxVal = $max.val();

            $row.find(".minmax_err_msg").remove();
            $min.css("border", "");
            $max.css("border", "");
            $row.attr("data-minmax-invalid", "0");

            if (minVal === "" || maxVal === "" || isNaN(minVal) || isNaN(maxVal)) {
                return true;
            }

            if (parseFloat(maxVal) < parseFloat(minVal)) {
                $min.css("border", "2px solid #ec1313");
                $max.css("border", "2px solid #ec1313");
                $max.closest("td").append(
                    '<div class="minmax_err_msg text-danger" style="font-size:11px;">Maximum qty cannot be less than Minimum qty</div>'
                );
                $row.attr("data-minmax-invalid", "1");
                alert("Maximum quantity cannot be less than Minimum quantity.");
                return false;
            }

            return true;
        }

        $("#orgn_id").on("change", function () {
            $("#mtrl_tbody tr").each(function () {
                var $row   = $(this);
                var mat_id = $row.find(".mtrl").val();
                if (mat_id) {
                    checkDuplicateMaterial($row, mat_id);
                }
            });
        });

        $("#nw_tbl2").on("change", ".mtrl", function () {
            var $select = $(this);
            var mat_id  = $select.val();
            var $row    = $select.closest("tr");

            $row.find(".mtrl_hsn").val("");
            $row.find(".mtrl_uom").val("");
            $row.find(".mtrl_dup_msg").remove();
            $row.attr("data-duplicate", "0");

            if (mat_id) {
                loadHsnUom($row, mat_id);
                checkDuplicateMaterial($row, mat_id);
            }

            updateAllDropdowns();
        });

        $("#nw_tbl2").on("blur", ".min_qty, .max_qty", function () {
            var $row = $(this).closest("tr");
            validateMinMax($row);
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
                <td><input type="text" name="mtrl_hsn[]" class="form-control mtrl_hsn" readonly></td>
                <td><input type="text" name="mtrl_uom[]" class="form-control mtrl_uom" readonly></td>
                <td><input type="number" name="min_qty[]" class="form-control min_qty" min="0" step="any" placeholder="Min" required></td>
                <td><input type="number" name="max_qty[]" class="form-control max_qty" min="0" step="any" placeholder="Max" required></td>
                <td><input type="number" name="stk_plan[]" class="form-control" min="0" step="any" placeholder="SAP" required></td>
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
            var errors  = [];

            var orgn_id = $("#orgn_id").val();
            var remark = $("#remark").val().trim();
            if (!orgn_id || orgn_id === "") {
                $("#orgn_id").css("border", "2px solid #ec1313");
                errors.push("Please select an Organization");
                invalid = true;
            } else {
                $("#orgn_id").css("border", "");
            }

            if ($("#mtrl_tbody tr").length === 0) {
                errors.push("Please add at least one material row");
                invalid = true;
            }

            if (!remark || remark === "") {
                $("#remark").css("border", "2px solid #ec1313");
                errors.push("Please Enter Remark");
                invalid = true;
            } else {
                $("#remark").css("border", "");
            }

            var hasDuplicate = false;
            var hasMinMaxErr = false;

            $("#mtrl_tbody tr").each(function (i) {
                var $row = $(this);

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
                    $row.find("input[name='min_qty[]']").css("border", "2px solid #ec1313");
                    errors.push("Row " + (i+1) + ": Maximum qty must be >= Minimum qty");
                    invalid = true;
                    hasMinMaxErr = true;
                }

                if ($row.attr("data-duplicate") === "1") {
                    hasDuplicate = true;
                }
            });

            if (hasDuplicate) {
                errors.push("One or more materials already have a pending request for this organization. Please remove them or wait for approval/rejection.");
                invalid = true;
            }

            if (invalid) {
                if (hasMinMaxErr) {
                    alert("Maximum quantity cannot be less than Minimum quantity.\n\n" + errors.join("\n"));
                } else {
                    alert("Validation Errors:\n\n" + errors.join("\n"));
                }
                e.preventDefault();
                return false;
            }

            return true;
        });

    });
</script>