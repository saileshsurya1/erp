<?php
    require_once('../../auth.php');
    require_once('../../config.php');
    require_once('../../new_header.php'); 
    include_once('../../workflownotif.php');
    include_once('../../approvalmatrixfunction.php');
    include_once "../../erp_reports/all_activity/function.php";
    
    $menulink_url = 'maintenance/cmc_project/cmc_prj_apprv_list.php';
    $menuid = getMenuById($con, $menulink_url); // provide menu id
    $sessionid = $_SESSION['ERP_SESS_ID'];
    $ip_address = $_SERVER['REMOTE_ADDR'];
    $deptid = getdeptid($con, $sessionid);
    $created_on = date('Y-m-d H:i:s');

    $prj_id = $_GET['pid'];
    $subprj_id = $_GET['sub_id'];
?>
<title>Update CMC Project </title>
<?php
    $id = $_GET['id'];

    $data = mysqli_query($con,"SELECT x.id,x.organisation,x.project_id,x.subprj_id,x.sid,x.start_date,x.present_date,x.create_by,x.approval_by,x.apval_status,x.apval_stage,p.pname,sp.spname,o.organisation AS org_nm,ps.sname,c.dtlmsg FROM main_cmc_prj x LEFT JOIN prj_organisation o ON o.id = x.organisation LEFT JOIN prj_project p ON p.id = x.project_id LEFT JOIN prj_subproject sp ON sp.id = x.subprj_id LEFT JOIN prj_state ps ON ps.id = x.sid LEFT JOIN main_cmc_approval c ON c.prjm_id = x.id WHERE x.id = '$id'");
    $fetch = mysqli_fetch_object($data);
?>
<?php
    if(isset($_POST['update'])){
        $id = $_GET['id'];
        $org_id = $_POST['org'];
        $sid = $_POST['sid'];
        $session_id = $_SESSION['ERP_SESS_ID'];
        $start_date = $_POST['stdate'];
        $apprv_sts = 0;
        $apprv_stage = 0;
        $apprvl_by = 0;
        $remark = 'Request Updated';
        $msg_his = $_POST['remark'];
        $total = count($_POST['did']);

        if($total < 1){
            echo "<script>
                alert('At least 1 record required!');
                window.history.back();
            </script>";
            exit;
        }
        
        $success_count = 0;
       
        $upd_sql = mysqli_query($con, "UPDATE `main_cmc_prj` SET `organisation` = '$org_id', `project_id` = '$prj_id', `subprj_id` = '$subprj_id',`sid` = '$sid',  `start_date` = '$start_date', `status` = '1', `create_by` = '$session_id', `approval_by` = '$apprvl_by', `apval_status` = '$apprv_sts' WHERE `id`='$id'");

        $existing_ids = [];
        $get_exist = mysqli_query($con,"SELECT id FROM main_prj_add WHERE cmprj_id = '$id'");
        while($ex = mysqli_fetch_assoc($get_exist)){
           $existing_ids[] = $ex['id']; 
        }
        $posted_ids =[];   


        for($i = 0; $i < $total; $i++) {
            $row_id = isset($_POST['row_id'][$i]) ? $_POST['row_id'][$i] : ''; 

            $did = mysqli_real_escape_string($con, $_POST['did'][$i]);
            $bid = mysqli_real_escape_string($con, $_POST['bid'][$i]);
            $gid = mysqli_real_escape_string($con, $_POST['gid'][$i]);
            $vid = mysqli_real_escape_string($con, $_POST['vid'][$i]);
            $habitat = mysqli_real_escape_string($con, $_POST['habitatname'][$i]);
            $qty = mysqli_real_escape_string($con, $_POST['qty'][$i]);
 
            if(!empty($row_id)){
               
                $sql = mysqli_query($con, "UPDATE `main_prj_add` SET `sid` = '$sid', `did` = '$did', `bid` = '$bid', `gid` = '$gid', `vid` = '$vid',`habitatname` =  '$habitat', `qty` = '$qty' WHERE `id`='$row_id' AND cmprj_id = '$id'");

                $posted_ids[] = $row_id;
            }else{
                
                $sql = mysqli_query($con, "INSERT INTO `main_prj_add`(`cmprj_id`,`organisation`, `project_id`, `subprj_id`, `sid`, `did`, `bid`, `gid`, `vid`, 
                 `raise_unit`, `habitatname`, `qty`, `start_date`, `status`, `present_date`, `create_by`, `first_stage_approve`) 
                VALUES ('$id','$org_id', '$prj_id', '$subprj_id', '$sid', '$did', '$bid', '$gid', '$vid','$qty', '$habitat', '$qty', '$start_date', '1', '$created_on', '$session_id', '1')");
               
            }
            if($sql){
              $success_count++;
            }
        }

        // ---------- DELETE REMOVED ROWS ----------
        if(!empty($existing_ids)){

            foreach($existing_ids as $exid){

                if(!in_array($exid, $posted_ids)){

                    mysqli_query($con,"DELETE FROM main_prj_add WHERE id = '$exid' AND cmprj_id = '$id'");

                }
            }
        }
        
        $sql_hist = mysqli_query($con,"INSERT INTO `main_cmc_approval`(`prjm_id`,`approve_by`,`status`,`approve_date`,`dtlmsg`,`stage_no`,`remarks`,`ip_address`,`group_id`,`hold_days`,`hold_end_date`) VALUES('$id','$sessionid','$apprv_sts','$created_on','$msg_his','$apprv_stage','$remark','$ip_address','1','','')");

        $ordmsg_sql =  "UPDATE `main_cmc_approval` SET `status`='94'  WHERE `prjm_id` =  '$id'";
        $sqlmsg = mysqli_query($con, $ordmsg_sql);
    
        //---- Notification ------
        $get_tbl = "main_cmc_approval";
        $frngky = "prjm_id";
        $main_id = "id";
        $frntbl_app = "approve_by";
        $frntbl_sts = "status";
        $frntbl_stg = "stage_no";
        $req_amount = '';
        $group_idcol = 'group_id';
        $group_id = '1';
        $getprj = mysqli_query($con, "SELECT pname FROM `prj_project` WHERE `id`=" . $prj_id);
        $prj = mysqli_fetch_object($getprj);
        $prj_nm = $prj->pname;

        $employeeid = getapprover($con, $menuid, $apprv_stage, $apprv_sts, $prj_id, $subprj_id, $deptid, $req_amount, $sessionid, $get_tbl, $frngky, $main_id,  $frntbl_sts, $frntbl_stg, $frntbl_app, $org_id,$group_idcol,$group_id);
        $approver_ids = explode(',', $employeeid);

        $notificationmsg = "CMC Project - : " . $prj_nm . " is Updated By " . $_SESSION['ERP_SESS_FULLNAME'] . " and is Pending for Approval from your Side";

        foreach ($approver_ids as $approver_id) {
            saveNotice($con, $main_id, "CMC Project", "", $menulink_url, "", $notificationmsg, $approver_id, $sessionid, $created_on);
        }
             
        // Store activity
        $module = "Maintenance";
        $sub_module = "CMC Project Updated";
        $sts_dtls = "Updated";
        $module_dtls = "maintenance/cmc_project/view_cmc_prj.php.php?id=" . $id;
        storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $session_id);
        
        if($success_count > 0){
            echo '<script>
                alert("'.$success_count.' CMC Project Unit(s) Updated successfully!");
                window.location.href="cmc_prj_req_list.php";
            </script>';
        } else {
            echo '<script>
                alert("Failed to add CMC Project Units. Please try again.");
                window.history.back();
            </script>';
        }
    }
?>
<div id="page-wrapper">
    <section class="top-sec" id="pageContent">
        <div class="row">
            <div class="col-lg-12">
                <h4 class="alert-success my-1 p-1 text-center">Update Unit
                    <span class="pull-right">
                        <a href="cmc_prj_req_list.php">
                            <i class="fa-lg fa-duotone fa-square-left"></i>
                        </a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" id="addUnitForm">
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="org">Organisation Name: <span class="text-danger">*</span></label>
                                        <select name="org" id="org" class="form-control select2" required>
                                            <option value="">--Select Organization--</option>
                                            <?php
                                                $getorg = mysqli_query($con, "SELECT id, organisation FROM `prj_organisation` WHERE `status`='1' ORDER BY `organisation` ASC");
                                                while ($ftch_org = $getorg->fetch_object()) {
                                                       $select = ($ftch_org->id == $fetch->organisation)? "selected" : "";
                                                    echo "<option value='" . $ftch_org->id . "'$select>" . htmlspecialchars($ftch_org->organisation) . "</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="sid">State Name: <span class="text-danger">*</span></label>
                                        <select name="sid" id="sid" class="form-control select2" required>
                                            <option value="">--Select State--</option>
                                            <?php
                                                $getst = mysqli_query($con, "SELECT id, sname FROM `prj_state` WHERE `status`='1' ORDER BY `sname` ASC");
                                                while ($ftch_st = $getst->fetch_object()) {
                                                    $select = ($ftch_st->id == $fetch->sid)? "selected" : "";
                                                    echo "<option value='" . $ftch_st->id . "'$select>" . htmlspecialchars($ftch_st->sname) . "</option>";
                                                }
                                            ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="stdate">Start Date: <span class="text-danger">*</span></label>
                                        <input type="date" id="stdate" name="stdate" class="form-control" value="<?php echo date('Y-m-d', strtotime($fetch->start_date)); ?>" required>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">  
                                    <div class="form-group"> 
                                        <label for="remark">Message: <span class="text-danger">*</span></label>
                                        <textarea id="remark" name="remark" class="form-control" placeholder="Enter Message" required><?php echo $fetch->dtlmsg;?></textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                <div class="table-responsive">
                                    <table class="table table-bordered text-center" id="mtntbl">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="text-center">District <span class="text-danger">*</span></th>
                                                <th class="text-center">Block <span class="text-danger">*</span></th>
                                                <th class="text-center">Grama Panchayat <span class="text-danger">*</span></th>
                                                <th class="text-center">Village <span class="text-danger">*</span></th>
                                                <th class="text-center">Habitat <span class="text-danger">*</span></th>
                                                <th class="text-center">QTY <span class="text-danger">*</span></th>
                                                <th class="text-center"><button type="button" id="addrow" class="btn btn-sm btn-primary">+</button></th>
                                            </tr>
                                        </thead>
                                        <tbody id="tableBody">
                                            <?php
                                                $mult_data = mysqli_query($con,"SELECT y.id,y.did,y.bid,y.gid,y.vid,y.habitatname,y.qty,c.sid FROM main_prj_add y LEFT JOIN main_cmc_prj c ON c.id = y.cmprj_id WHERE y.cmprj_id = '$id'");
                                                if(mysqli_num_rows($mult_data)>0){
                                                    while($fetchup = mysqli_fetch_object($mult_data)){ 
                                                        ?>
                                                            <tr data-row="1">
                                                                <input type="hidden" name="row_id[]" value="<?php echo $fetchup->id; ?>">
                                                                <td>
                                                                    <select name="did[]" class="form-control select2 dist-select" id="dist1" data-row="1" required>              
                                                                        <option value="">--Select State First--</option>
                                                                        <?php
                                                                            $getdist = mysqli_query($con,"SELECT id, distname FROM prj_district  WHERE sid='$fetchup->sid' AND status='1'");

                                                                            while ($d = $getdist->fetch_object()) {

                                                                                $select = ($d->id == $fetchup->did) ? "selected" : "";

                                                                                echo "<option value='".$d->id."' $select>".htmlspecialchars($d->distname)."</option>";
                                                                            }
                                                                        ?>   
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="bid[]" class="form-control select2 block-select" id="block1" data-row="1" required>
                                                                        <option value="">--Select District First--</option>
                                                                        <?php
                                                                            $getblock = mysqli_query($con,"SELECT id, blockname FROM prj_block WHERE did='$fetchup->did'");

                                                                            while ($b = $getblock->fetch_object()) {

                                                                                $select = ($b->id == $fetchup->bid) ? "selected" : "";

                                                                                echo "<option value='".$b->id."' $select>".htmlspecialchars($b->blockname)."</option>";
                                                                            }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="gid[]" class="form-control select2 gp-select" id="gp1" data-row="1" required>
                                                                        <option value="">--Select Block First--</option>
                                                                        <?php
                                                                        
                                                                            $getgp = mysqli_query($con,"SELECT id, gpname FROM prj_gpanchayat  WHERE bid='$fetchup->bid'");

                                                                            while ($g = $getgp->fetch_object()) {

                                                                                $select = ($g->id == $fetchup->gid) ? "selected" : "";

                                                                                echo "<option value='".$g->id."' $select>".htmlspecialchars($g->gpname). "</option>";
                                                                            }
                                                                        ?>
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <select name="vid[]" class="form-control select2 village-select" id="village1" data-row="1" required>
                                                                        <option value="">--Select GP First--</option>     
                                                                        <?php
                                                                            $getv = mysqli_query($con,"SELECT id, villagename FROM prj_village WHERE gid='$fetchup->gid'");

                                                                            while ($v = $getv->fetch_object()) {

                                                                                $select = ($v->id == $fetchup->vid) ? "selected" : "";

                                                                                echo "<option value='".$v->id."' $select>".htmlspecialchars($v->villagename)."</option>";
                                                                            }
                                                                        ?>                 
                                                                    </select>
                                                                </td>
                                                                <td>
                                                                    <input type="text" class="form-control habitatname" name="habitatname[]" value="<?php echo $fetchup->habitatname;?>" autocomplete='off' required>
                                                                </td>
                                                                <td>
                                                                    <input type="number" class="form-control qty" name="qty[]" min="1" value="<?php echo $fetchup->qty;?>" autocomplete="off" required>
                                                                </td>
                                                                <td>
                                                                    <button type="button" class="btn btn-sm btn-danger removeRow">X</button>
                                                                </td>
                                                            </tr>
                                                        <?php
                                                    }
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div> 
                            </div>
                            <div class="col-lg-12">
                                <button type="submit" name="update" id="submit" class="btn btn-success pull-right" style="margin-right: 20px;">
                                    <i class="fa fa-save"></i> Update
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php require_once('../../new_footer.php'); ?>

<script>
$(document).ready(function(){
    var rowCount = 1;
    
    // ==================== STATE CHANGE - UPDATE ALL DISTRICT DROPDOWNS ====================
    $('#sid').on('change', function(){
        var state = $(this).val();
        
        if(state != ''){
            // Update all existing district dropdowns
            $('.dist-select').each(function(){
                var rowNum = $(this).data('row');
                var distSelect = $(this);
                
                $.ajax({
                    url: 'get_district_ajax.php',
                    type: 'POST',
                    dataType: 'json',
                    data: { state_id: state },
                    success: function(response){
                        distSelect.html(response.district);
                        
                        // Reset dependent dropdowns
                        $('#block' + rowNum).html('<option value="">--Select District First--</option>');
                        $('#gp' + rowNum).html('<option value="">--Select Block First--</option>');
                        $('#village' + rowNum).html('<option value="">--Select GP First--</option>');
                    },
                    error: function(){
                        alert('Error loading districts');
                    }
                });
            });
        } else {
            $('.dist-select').html('<option value="">--Select State First--</option>');
            $('.block-select').html('<option value="">--Select District First--</option>');
            $('.gp-select').html('<option value="">--Select Block First--</option>');
            $('.village-select').html('<option value="">--Select GP First--</option>');
        }
    });

    // ==================== DISTRICT CHANGE - LOAD BLOCKS ====================
    $(document).on('change', '.dist-select', function(){
        var district = $(this).val();
        var rowNum = $(this).data('row');
        
        if(district != ''){
            $.ajax({
                url: 'get_block_ajax.php',
                type: 'POST',
                dataType: 'json',
                data: { dist: district },
                success: function(response){
                    $('#block' + rowNum).html(response.block);
                    $('#gp' + rowNum).html('<option value="">--Select Block First--</option>');
                    $('#village' + rowNum).html('<option value="">--Select GP First--</option>');
                },
                error: function(){
                    alert('Error loading blocks');
                }
            });
        } else {
            $('#block' + rowNum).html('<option value="">--Select District First--</option>');
            $('#gp' + rowNum).html('<option value="">--Select Block First--</option>');
            $('#village' + rowNum).html('<option value="">--Select GP First--</option>');
        }
    });

    // ==================== BLOCK CHANGE - LOAD GPS ====================
    $(document).on('change', '.block-select', function(){
        var block = $(this).val();
        var rowNum = $(this).data('row');
        
        if(block != ''){
            $.ajax({
                url: 'get_gp_ajax.php',
                type: 'POST',
                dataType: 'json',
                data: { block_id: block },
                success: function(response){
                    $('#gp' + rowNum).html(response.gp);
                    $('#village' + rowNum).html('<option value="">--Select GP First--</option>');
                },
                error: function(){
                    alert('Error loading gram panchayats');
                }
            });
        } else {
            $('#gp' + rowNum).html('<option value="">--Select Block First--</option>');
            $('#village' + rowNum).html('<option value="">--Select GP First--</option>');
        }
    });

    // ==================== GP CHANGE - LOAD VILLAGES ====================
    $(document).on('change', '.gp-select', function(){
        var gp = $(this).val();
        var rowNum = $(this).data('row');
        
        if(gp != ''){
            $.ajax({
                url: 'get_village_ajax.php',
                type: 'POST',
                dataType: 'json',
                data: { gp_id: gp },
                success: function(response){
                    $('#village' + rowNum).html(response.village);
                },
                error: function(){
                    alert('Error loading villages');
                }
            });
        } else {
            $('#village' + rowNum).html('<option value="">--Select GP First--</option>');
        }
    });

    // ==================== ADD NEW ROW ====================
    $('#addrow').on('click', function(e){
        e.preventDefault();
        
        var state = $('#sid').val();
        if(state == '' || state == null){
            alert('Please select a state first!');
            $('#sid').focus();
            return false;
        }
        
        rowCount++;
        
        var newRow = `
        <tr data-row="${rowCount}">
            <td>
                <select name="did[]" class="form-control select2 dist-select" id="dist${rowCount}" data-row="${rowCount}" required>              
                    <option value="">--Loading...--</option>   
                </select>
            </td>
            <td>
                <select name="bid[]" class="form-control select2 block-select" id="block${rowCount}" data-row="${rowCount}" required>
                    <option value="">--Select District First--</option>
                </select>
            </td>
            <td>
                <select name="gid[]" class="form-control select2 gp-select" id="gp${rowCount}" data-row="${rowCount}" required>
                    <option value="">--Select Block First--</option>
                </select>
            </td>
            <td>
                <select name="vid[]" class="form-control select2 village-select" id="village${rowCount}" data-row="${rowCount}" required>
                    <option value="">--Select GP First--</option>                      
                </select>
            </td>
            <td>
                <input type="text" class="form-control habitatname" name="habitatname[]" autocomplete='off' required>
            </td>
            <td>
                <input type="number" class="form-control qty" name="qty[]" min="1" autocomplete="off" required>
            </td>
            <td>
                <button type="button" class="btn btn-sm btn-danger removeRow">X</button>
            </td>
        </tr>`;
        
        $('#tableBody').append(newRow);
        
        // Initialize select2 for the new row
        $('#dist' + rowCount + ', #block' + rowCount + ', #gp' + rowCount + ', #village' + rowCount).select2();
        
        // Load districts for the new row based on selected state
        $.ajax({
            url: 'get_district_ajax.php',
            type: 'POST',
            dataType: 'json',
            data: { state_id: state },
            success: function(response){
                $('#dist' + rowCount).html(response.district);
            },
            error: function(){
                alert('Error loading districts for new row');
            }
        });
    });

    // ==================== REMOVE ROW ====================
    $(document).on('click', '.removeRow', function(){
        $(this).closest('tr').remove();
        rowCount--;
    });

    // ==================== FORM VALIDATION ====================
    $('#addUnitForm').on('submit', function(e){
        var org = $('#org').val();
        var state = $('#sid').val();
        var startdate = $('#stdate').val();
        
        if(!org || org == ''){
            e.preventDefault();
            alert('Please select an organisation');
            $('#org').focus();
            return false;
        }
        
        if(!state || state == ''){
            e.preventDefault();
            alert('Please select a state');
            $('#sid').focus();
            return false;
        }
        
        if(!startdate || startdate == ''){
            e.preventDefault();
            alert('Please select a start date');
            $('#stdate').focus();
            return false;
        }
        
        // Check if at least one row is filled
        var hasValidRow = false;
        $('#tableBody tr').each(function(){
            var dist = $(this).find('.dist-select').val();
            var block = $(this).find('.block-select').val();
            var gp = $(this).find('.gp-select').val();
            var village = $(this).find('.village-select').val();
            var habitat = $(this).find('.habitatname').val();
            var qty = $(this).find('.qty').val();
            
            if(dist && block && gp && village && habitat && qty){
                hasValidRow = true;
            }
        });
        
        if(!hasValidRow){
            e.preventDefault();
            alert('Please fill all fields in at least one row');
            return false;
        }
        
        return true;
    });
});
</script>

<style>
.select2-container {
    width: 100% !important;
}
.table td {
    vertical-align: middle !important;
}
</style>