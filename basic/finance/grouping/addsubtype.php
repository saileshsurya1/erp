<?php
    require_once('../../auth.php');
    require_once('../../authadmin.php');
    require_once('../../config.php');
    require_once('../../new_header.php');
    include('../../approvalmatrixfunction.php');
    include_once('../../workflownotif.php');
    include_once("../../erp_reports/all_activity/function.php");
?>
<?php
    if(isset($_POST['grpsbmt']))// Add query
    {
        $undergrp = mysqli_real_escape_string($con, $_POST['undergrp']);
        $grptypnm = mysqli_real_escape_string($con, $_POST['grptypnm']);
        $link = mysqli_real_escape_string($con, $_POST['lnkwith']);
        $subtype_nm = mysqli_real_escape_string($con, $_POST['subtype_nm']);
        $created_on = date('Y-m-d H:i:s');
        $created_by = $_SESSION['ERP_SESS_ID'];
        $check=mysqli_query($con,"SELECT `subtypenm`,`status` FROM fin_grouping_subtype WHERE subtypenm ='$subtype_nm' AND status != 6");
        $checkrows=mysqli_num_rows($check);
        if($checkrows>0) {
            $msg="Sub Type Already Exists....";
        }else{
            if ($link == "Indivisual") {
                $lnkwith = $link;
                $col_nm = '';
                $mstr_tbl_id='';
            }
            else {
                $mstr_tbl_id=$link;
                $sql2 = mysqli_query($con, "SELECT master_tbl_name,column_name FROM all_master_tables WHERE id=$mstr_tbl_id");
                while($ress=mysqli_fetch_assoc($sql2)){
                    $lnkwith=$ress['master_tbl_name'];
                    $col_nm=$ress['column_name'];
                }
            }

            $query="INSERT INTO `fin_grouping_subtype` (`subtypenm`, `undergrp`, `grptypnm`, `mstr_tbl_id`, `lnkwith`, `col_nm`, `created_by`, `created_on`, `status`,`stage_no`) VALUES ('$subtype_nm', '$undergrp', '$grptypnm', '$mstr_tbl_id', '$lnkwith', '$col_nm', '$created_by', '$created_on', '0','0')";
            $sql = mysqli_query($con , $query);
            if($sql){
                $last_inserted_id = mysqli_insert_id($con);
                $message = "Sub Type Name: $subtype_nm added successfully.";
                $hold_days = 0; 
                $remark = "Request Raised"; 
                $stage_no = 0; 
                $hold_end_date = "0000-00-00"; 
                $approve_status = 0; 
                $created_at = date("Y-m-d H:i:s");
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $history_query = "INSERT INTO `fin_grouping_subtype_hstry_dtls`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$last_inserted_id','$message','$hold_days','$created_at','$created_by','$remark','$stage_no','$hold_end_date','$approve_status','$ip_address')";
                $history_sql = mysqli_query($con, $history_query); 
                if($history_sql){
                    ///*******notification add*********///
                    $page_url = "finance/grouping/mngsubtype.php";
                    $menuid = getMenuById($con,$page_url); 
                    $empid = $_SESSION['ERP_SESS_ID']; 
                    $dept_id = getdeptid($con,$empid);
                    $stage_no = '0';
                    $status = '0';
                    $projectid = '';
                    $subprojectid = '';
                    $reqstamnt = '';
                    $refdata1 = $last_inserted_id;
                    $approval_date = date("Y-m-d H:i:s");
                    $employeeid = getapprover($con,$menuid,$stage_no ,$status ,$projectid,$subprojectid,$dept_id,$reqstamnt,$empid);
                    $status_type = "Added";
                    $notmsg = "Sub Type Name :". $subtype_nm ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." is awaiting for First Stage Approval";
                    saveNotice($con, $refdata1, "New Sub Type ", '', $page_url, $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                    // All Activity Details Santosh
                    $module = "Finance";
                    $sub_module = "Grouping";
                    $sub_sub_module = "Manage Sub Type";
                    $sub_sub_module2 = "Add Sub Type Details";
                    $sts_dtls = "Raised"; // put action status details
                    $module_dtls = "finance/grouping/vw_subtype.php?id=" . $last_inserted_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
                    // End of all activity

                    echo "<script>alert('Sub Type Name Added Successfully.')</script>";
                    echo "<script>window.location='mngsubtype.php';</script>";
                }
            }
        }
    }
?>
<?php
    if($_POST['upgrpsbmt'])// Update query
    {
        $id = mysqli_real_escape_string($con, $_GET['id']);
        $undergrp = mysqli_real_escape_string($con, $_POST['undergrp']);
        $grptypnm = mysqli_real_escape_string($con, $_POST['grptypnm']);
        $link = mysqli_real_escape_string($con, $_POST['lnkwith']);
        $subtype_nm = mysqli_real_escape_string($con, $_POST['subtype_nm']);
        $check=mysqli_query($con,"SELECT `subtypenm`,`status` FROM fin_grouping_subtype WHERE subtypenm ='$subtype_nm' AND status != 6");
        $checkrows=mysqli_num_rows($check);
        if($checkrows>0) {
            $msg="Sub Type Already Exists....";
        }else{
            if ($link == "Indivisual") {
                $lnkwith = $link;
                $col_nm = '';
                $mstr_tbl_id='';
            }
            else {
                $mstr_tbl_id=$link;
                $sql2 = mysqli_query($con, "SELECT master_tbl_name,column_name FROM all_master_tables WHERE id=$mstr_tbl_id");
                while($ress=mysqli_fetch_assoc($sql2)){
                    $lnkwith=$ress['master_tbl_name'];
                    $col_nm=$ress['column_name'];
                }
            }
            $up_subtype= "UPDATE `fin_grouping_subtype` SET `subtypenm`='$subtype_nm', `undergrp`='$undergrp', `grptypnm`='$grptypnm', `mstr_tbl_id`='$mstr_tbl_id', `lnkwith`='$lnkwith', `col_nm`='$col_nm',           `status`='0',`stage_no`='0' WHERE `id`='$id'";
            $up_sbtype_sql = mysqli_query($con, $up_subtype);
            if($up_sbtype_sql){
                $last_inserted_id =$id;
                $message = "Sub Type Name: ".$subtype_nm." updated successfully. ";
                $created_at = date("Y-m-d H:i:s");
                $created_by = $_SESSION['ERP_SESS_ID'];
                $stage_no = '0';
                $approve_status = '0';
                $parent_id = $id;
                $remark = "Updated"; 
                $created_by = $_SESSION['ERP_SESS_ID'];
                $ip_address = $_SERVER['REMOTE_ADDR'];
                $hold_end_date = "0000-00-00"; 
                $hold_days = 0; 

                $up_subtype_history_details = "INSERT INTO `fin_grouping_subtype_hstry_dtls`(`parent_id`, `message`, `hold_days`, `created_at`, `created_by`, `remark`, `stage_no`, `hold_end_date`, `approve_status`, `ip_address`) VALUES ('$last_inserted_id','$message','$hold_days','$created_at','$created_by','$remark','$stage_no','$hold_end_date','$approve_status','$ip_address')";
                $up_subtype_history_details_sql = mysqli_query($con, $up_subtype_history_details);
                
                if($up_sbtype_sql && $up_subtype_history_details_sql) {
                    ///*******notification add*********///
                    $page_url = "finance/grouping/mngsubtype.php";
                    $menuid = getMenuById($con,$page_url); 
                    $empid = $_SESSION['ERP_SESS_ID']; 
                    $dept_id = getdeptid($con,$empid);
                    $stage_no = '0';
                    $status = '0';
                    $projectid = '';
                    $subprojectid = '';
                    $reqstamnt = '';
                    $refdata1 = $last_inserted_id;
                    $approval_date = date("Y-m-d H:i:s");
                    $employeeid = getapprover($con,$menuid,$stage_no ,$status ,$projectid,$subprojectid,$dept_id,$reqstamnt,$empid);
                    $status_type = "Updated";
                    $notmsg = "Sub Type Name :". $subtype_nm ." ". $status_type . " By ".$_SESSION['ERP_SESS_FULLNAME']." is awaiting for First Stage Approval";
                    saveNotice($con, $refdata1, "New Sub Type ", '', $page_url, $reqstamnt, $notmsg, $employeeid, $empid, $approval_date);
                    // All Activity Details Santosh
                    $module = "Finance";
                    $sub_module = "Grouping";
                    $sub_sub_module = "Manage Sub Type";
                    $sub_sub_module2 = "Update Sub Type Details";
                    $sts_dtls = "Updated"; // put action status details
                    $module_dtls = "finance/grouping/vw_subtype.php?id=" . $last_inserted_id;
                    storeAllActivity($con, $module, $sub_module, $module_dtls, $sts_dtls, $ip_address, $created_by, $sub_sub_module, $sub_sub_module2);
                    //End of all activity
                    echo "<script>alert('Sub Type Name Updated Successfully.')</script>";
                    echo "<script>window.location='mngsubtype.php';</script>";
                }
            }
        }
    }
?>
<?php
    if(isset($_GET['id'])) // Fetch query w.r.t `id` 
    {
        $id = $_GET['id'];
        $fetch = mysqli_query($con,"SELECT `id`, `subtypenm`, `undergrp`, `grptypnm`, `mstr_tbl_id`, `lnkwith`, `col_nm`, `created_by`, `created_on`, `status`, `stage_no` FROM `fin_grouping_subtype` WHERE `id`='$id'");
        $row = mysqli_fetch_array($fetch);
    }
    
    $fetch2 = mysqli_query($con,"SELECT subtypenm FROM `fin_grouping_subtype`");
    while($row2 = mysqli_fetch_assoc($fetch2)){
      $subtypenmarray[]=ucwords(strtolower($row2['subtypenm']));
    }
?>
<title><?php if(isset($_GET['id'])) { echo "Update Sub Type Details"; } else { echo "Add Sub Type Details" ;} ?> : Suryam Group</title>
<script type="text/javascript">
    $(document).ready(function() {
        $("#undergrp").change(function() {
            var ungrp = $(this).val();
            if (ungrp != '') {
                $.ajax({
                    url: "get_grp_names.php",
                    data: { undergrp: ungrp },
                    type: 'POST',
                    success: function(response) {
                        var resp = $.trim(response);
                        $("#grptypnm").html(resp);
                    }
                });
            } else {
                $("#grptypnm").html('<option value="">Select A Valid Grouping Under</option>');
            }
        });

        <?php if (isset($_GET['id'])) { ?>
            getNames();
            function getNames() {
                var ungrp = $("#undergrp").val();
                var grptypid = <?php echo $row['grptypnm']; ?>;
                $.ajax({
                    url: "get_grp_names.php",
                    data: { undergrp: ungrp, grptypid: grptypid },
                    type: 'POST',
                    success: function(response) {
                        var resp = $.trim(response);
                        $("#grptypnm").html(resp);
                    }
                });
            }
        <?php } ?>
    });
</script>
<div id="page-wrapper">
    <section class="top-sec">
        <div class="row">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <h4 class="alert-success p-3 fw-bolder text-center"><?php if(isset($_GET['id'])) { echo "Update Sub Type Details"; } else { echo "Add Sub Type Details" ;} ?>
                    <span class="float-right list_icon mt-1">
                        <a href="javascript: history.go(-1)"><i class="fa-solid fa-square-left fa-2xl"></i></a>
                    </span>
                </h4>
            </div>
        </div>
        <div class="row">
            <?php if(isset($msg)) { echo "<i style=color:#33D15B;>".$msg."</i>"; } ?>
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="panel panel-default">
                    <div class="panel-body p-1">
                        <form name="form" method="post" class="forms-sample" enctype="multipart/form-data" autocomplete="off" onsubmit="return validateForm();">
                            <div class="form-row">
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="undergrp">Groupping Under:</label>
                                        <select name="undergrp" id="undergrp" class="form-control select2">
                                            <?php
                                                if (isset($_GET['id'])){
                                                    echo "<option value='".$row['undergrp']."'>".$row['undergrp']."</option>";
                                                }
                                            ?>
                                            <option value="">--- Select Under Grouping ---</option>
                                            <option value="Head">Head</option>
                                            <option value="Group">Group</option>
                                            <option value="Sub Group">Sub Group</option>
                                            <option value="Type">Type</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="grptypnm">Under Groupping Type Name:</label>
                                        <select class="form-control select2" name="grptypnm" id="grptypnm">
                                            <option value="">--- Select Under Name ---</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="lnkwith">Indivisual/Link With Master Table:</label>
                                        <?php
                                            $edit_master_id=$row['mstr_tbl_id'];
                                            $lnkwith=$row['lnkwith'];
                                            $tblsqr = mysqli_query($con, "SELECT id,purpose_for FROM `all_master_tables` WHERE `status`='1'");
                                        ?>
                                        <select class="form-control select2" name="lnkwith" id="lnkwith">
                                            <option value="">--- Select ---</option>
                                                <option value="Indivisual" <?php if($lnkwith=="Indivisual")echo'selected'; ?>>Indivisual</option>
                                                <?php 
                                                    while ($gettbls = mysqli_fetch_object($tblsqr)) {
                                                        $id=$gettbls->id;
                                                        $purpose_for=$gettbls->purpose_for;
                                                        if(isset($edit_master_id) && $edit_master_id==$id)$sel='selected';
                                                        else $sel='';
                                                        ?><option value="<?=$id?>" <?=$sel?>><?=$purpose_for?></option><?php
                                                    } 
                                                ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <label for="subtype_nm">Sub Type Name:</label>
                                        <input type="text" class="form-control" name="subtype_nm" id="subtype_nm" value="<?php if (isset($_GET['id'])) { echo $row['subtypenm']; } ?>" placeholder="Enter the sub type name..." autocomplete="off">
                                    </div>
                                </div>
                                <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                                    <div class="form-group">
                                        <input type="submit" name="<?php if(isset($_GET['id'])) { echo "upgrpsbmt"; } else { echo "grpsbmt" ;} ?>" id="grpsbmt" value="<?php if(isset($_GET['id'])) { echo "UPDATE"; } else { echo "ADD" ;} ?>" class="btn btn-success mr-2" style="margin-top: 24px;">
                                    </div>
                                </div>     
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
    function validateForm(){
        var undergrp = document.getElementById('undergrp').value;
        var grptypnm = document.getElementById('grptypnm').value;
        var lnkwith = document.getElementById('lnkwith').value;
        var subtype_nm = document.getElementById('subtype_nm').value;
        var alphaRegex = /^[a-zA-Z0-9\s\-\(\)&\/',\.\*\[\]\{\}\_\+\=\!\@\#\$\%\^\:\;\?\>\<\|]+$/;

        if (undergrp == '') {
            showError('undergrp', 'Please fill in the Select Groupping field.');
            return false;
        }
        if(grptypnm ==''){
            showError('grptypnm', 'Please fill in the Select Groupping Type field.');
            return false;
        }
        if(lnkwith == ''){
            showError('lnkwith', 'Please fill in the Select Master Table field.');
            return false;
        }
        if(!alphaRegex.test(subtype_nm)){
            showError('subtype_nm', 'Please enter sub type name.');
            return false;
        }
        return true;
    }
    function showError(fieldId, errorMessage) {
        var field = document.getElementById(fieldId);
        field.style.borderColor = 'red';
        field.focus();
        
        var errorContainer = field.parentNode.querySelector('.error-message');
        if (errorContainer) {
            field.parentNode.removeChild(errorContainer);
        }
        
        errorContainer = document.createElement('span');
        errorContainer.className = 'error-message';
        errorContainer.style.color = 'red';
        errorContainer.innerHTML = errorMessage;
        field.parentNode.appendChild(errorContainer);
    }
    function clearError(fieldId) {
        var field = document.getElementById(fieldId);
        field.style.borderColor = '';
        
        
        var errorContainer = field.parentNode.querySelector('.error-message');
        if (errorContainer) {
            field.parentNode.removeChild(errorContainer);
        }
    }

    $('#undergrp,#grptypnm, #lnkwith,#subtype_nm').on('input', function() {
        var fieldId = $(this).attr('id');
        clearError(fieldId);
    });
</script>